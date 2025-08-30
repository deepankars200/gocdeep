<?php

namespace App\Http\Controllers\Events;

use App\Http\Controllers\Controller;
use App\Http\Controllers\EmailController;
use App\Models\GocActivityLogs;
use App\Models\GocCart;
use App\Models\GocEventHostInvites;
use App\Models\GocEventHostReviewAndRating;
use App\Models\GocEventInvites;
use App\Models\GocEventParticipants;
use App\Models\GocEventReviewAndRating;
use App\Models\GocEvents;
use App\Models\GocEventsActivityLogs;
use App\Models\GocInfoGraphics;
use App\Models\GocProduct;
use App\Models\GocTheme;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class EventController extends Controller
{
    public function index()
    {
        $allEvent = GocEvents::where('is_cancelled', false)
            ->with(['participants.user']) // Fetch participants and their users
            ->get();

        return view('frontend.pages.events.events-search', compact('allEvent'));
    }

    public function eventsSearchFilter(Request $request)
    {
        $searchText = $request->input('searchText');
        $dateRange  = $request->input('dateRange'); // Example: "17-12-2024 to 20-12-2024"

        // Base query with the mandatory condition
        $query = GocEvents::with('participants')->where('is_cancelled', false);

        // Add condition for searchText if it is present and valid
        if ($searchText && strlen($searchText) >= 3) {
            $query->where('event_title', 'like', '%' . $searchText . '%');
        }

        // Add condition for event_start_timing if $dateRange is provided
        if (! empty($dateRange) && $dateRange != "Select a Date") {
            // Split the range into start and end dates
            [$startDate, $endDate] = explode(' to ', $dateRange);

            // Convert dates to the correct format (YYYY-MM-DD)
            $startDate = \Carbon\Carbon::createFromFormat('d-m-Y', trim($startDate))->format('Y-m-d');
            $endDate   = \Carbon\Carbon::createFromFormat('d-m-Y', trim($endDate))->format('Y-m-d');

            // Apply inclusive date range filter
            $query->whereDate('event_start_timing', '>=', $startDate)
                ->whereDate('event_start_timing', '<=', $endDate);
        }

        // Execute the query to get the results
        $allEvent = $query->get();

        return view('frontend.pages.events.events-search', compact('allEvent', 'searchText', 'dateRange'));
    }

    public function allGuests($eventId)
    {
        $eventId = Crypt::decryptString($eventId);
        return view('frontend.pages.events.all-guests');
    }

    // check the email already invited or not update the invited value in all docs of array
    public function updateInviteStatus(Request $request)
    {
        $eventId = $request->eventId;
        $invites = $request->invites;

        // Prepare the response array
        $updatedInvites = [];
        foreach ($invites as $invite) {
            // Check if the email exists for the given event
            $existingInvite = GocEventInvites::where('event_id', $eventId)
                ->where('invite_email', $invite['email'])
                ->first();

            // If the email exists, set invited to true in the response array
            if ($existingInvite) {
                $invite['invited'] = true; // Update the local array
            } else {
                $invite['invited'] = false; // Ensure invited is false if not found
            }
            // Add to the response array
            $updatedInvites[] = $invite;
        }

        // Return the updated array as a response
        return response()->json($updatedInvites);
    }

    // download csv file example
    public function generateCsv()
    {
        // Define the CSV headers
        $headers = [
            'Content-type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="template.csv"',
        ];

        // Define the CSV data
        $data = [
            ['Email', 'Name'],                       // Header row
            ['example@example.com', 'Example Name'], // Example data
            // Add more rows as needed
        ];

        return response()->stream(function () use ($data) {
            $handle = fopen('php://output', 'w');

            foreach ($data as $row) {
                // Manually join the fields with commas
                $line = implode(',', $row);
                fwrite($handle, $line . "\n"); // Write each line to output without extra quotes
            }

            fclose($handle);
        }, 200, $headers);
    }

    // Add bulk insert invites
    public function addBulkInviteEmails(Request $request)
    {
        $eventId    = $request->eventId;
        $emailArray = $request->emailArray;

        // Prepare an array to hold the data to be inserted
        $invitations = [];

        // Loop through the emailArray to prepare each invitation
        foreach ($emailArray as $entry) {
            // Check if the email already exists for the given event
            $exists = GocEventInvites::where('event_id', $eventId)
                ->where('invite_email', $entry['email'])
                ->exists();

            // If the email does not exist, add it to the invitations array
            if (! $exists) {
                $invitations[] = [
                    'event_id'     => $eventId, // Assuming you have an event_id field
                    'invite_email' => $entry['email'],
                    'invite_name'  => $entry['name'],
                    'invite_date'  => now(), // Assuming you want to timestamp the creation
                ];
                $emailController = app(EmailController::class);
                $emailController->sendEventEmail($entry['email'], 'You are invited to an event', 'Thank you for choosing Godsownchild. You are Invited to an Event.');
            }
        }
        $invitationsCount = 0;
        // Insert all unique invitations into the event_invite table
        if (! empty($invitations)) {
            $invitationsCount = count($invitations);
            GocEventInvites::insert($invitations);
        }

        // Optionally return a response or message
        return response()->json(['message' => $invitationsCount . ' Invitations sent successfully.']);
    }

    //Add or Update participant status to Host

    public function addEventHost(Request $request)
    {
        $userId          = $request->userId;
        $eventId         = $request->eventId;
        $showHostOnEvent = $request->showHostOnEvent;
        $p_role          = $request->p_role;
        $showHostOnEvent = ($showHostOnEvent === "true" || $showHostOnEvent === true) ? true : false;

        $inviteSentAlready = GocEventHostInvites::where('h_event_id', $eventId)->where('h_invited_u_id', $userId)->first();

        // Check if the user with userId exists as a participant for the event with eventId
        $existingParticipant = GocEventParticipants::where('p_user_id', $userId)
            ->where('p_event_id', $eventId)
            ->first();

        if ($existingParticipant) {
            // If the participant exists, return the participant data
            $existingParticipant->p_role             = $p_role;
            $existingParticipant->p_is_host          = true;
            $existingParticipant->show_host_on_event = $showHostOnEvent;
            $existingParticipant->save();
            GocEventsActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Host Created',
                'activity_notes' => ucwords(Auth::user()->name) . " made the participant host.",
                'id'             => $existingParticipant->p_id,
                'id_source'      => 'Event Participant',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            $emailController = app(EmailController::class);
            $emailController->sendEventEmail($existingParticipant->p_email, 'You are a host of an event', 'Thank you for choosing Godsownchild. You are a host of an Event.');
            return response()->json([
                'message' => 'Host Updated successfully',
                'host'    => $existingParticipant,
                'status'  => 200,
            ]);
        } else {
            // Check if the host invite already exists
            $existingInvite = GocEventHostInvites::where('h_event_id', $eventId)
                ->where('h_invited_u_id', $userId)
                ->first();

            if ($existingInvite) {
                return response()->json([
                    'message' => 'Host invite already exists.',
                    'host'    => $existingInvite,
                    'status'  => 409, // Conflict
                ]);
            }
            // If no participant exists, create a new one
            $gocUser                = User::where('u_id', $userId)->first();
            $invitedByParticipantId = GocEventParticipants::where('p_event_id', $eventId)->where('p_user_id', auth()->user()->u_id)->value('p_id');
            $newHostInfo            = GocEventHostInvites::create([
                'h_event_id'                 => $eventId,
                'h_invited_u_id'             => $userId,
                'h_invite_by_u_id'           => auth()->user()->u_id,
                'h_invite_by_participant_id' => $invitedByParticipantId,
                'h_invite_status'            => "Pending",
                'h_show_host_on_event'       => $showHostOnEvent,
                'h_role'                     => $p_role,
            ]);
            GocEventsActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Host Invite Created',
                'activity_notes' => ucwords(Auth::user()->name) . " sent host invite to " . ucwords($gocUser->name),
                'id'             => $newHostInfo->h_id,
                'id_source'      => 'Event Host Invite',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            $emailController = app(EmailController::class);
            $emailController->sendEventEmail($gocUser->email, 'You are a host of an event', 'Thank you for choosing Godsownchild. You are a host of an Event.');
            return response()->json([
                'message' => 'Host invite sent successfully',
                'host'    => $newHostInfo,
                'status'  => 200,
            ]);
        }
    }

    //CheckIn guests page should be accessible by hosts
    public function checkinGuestPage($eventId)
    {
        $eventId           = Crypt::decryptString($eventId);
        $eventParticipants = GocEvents::with(['participants' => function ($query) {
            $query->where('p_is_participant', true);
        }])->findOrFail($eventId);
        $eventDetails    = GocEvents::with('participants')->findOrFail($eventId);
        $hostParticipant = $eventDetails->participants->where('p_is_host', 1);
        // Check if the authenticated user is one of the hosts
        if (! $hostParticipant->contains('p_user_id', auth()->id())) {
            // Redirect or abort with a 403 error if the user is not a host
            return view('errors.404');
            // Alternatively, you can use:
            // abort(403, 'Unauthorized access to this event.');
        }
        return view('frontend.pages.events.checkin-guest', compact('eventParticipants'));
    }
    public function checkinGuest(Request $request)
    {
        $eventId       = $request->eventId;
        $participantId = $request->participantId;
        // Retrieve the event
        $participant = GocEventParticipants::with(['user', 'event'])->where('p_event_id', $eventId)->where('p_id', $participantId)->firstOrFail();

        // Update the event cancellation status
        if ($participant->is_checkedin) {
            $participant->is_checkedin = false; // Set to `true` to indicate cancellation
            $participant->save();
            if ($participantId == Auth::user()->u_id) {
                GocEventsActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Participant Undo Checkin',
                    'activity_notes' => ucwords(Auth::user()->name) . " have undo self checkin",
                    'id'             => $participantId,
                    'id_source'      => 'Event Participant',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
            } else {
                GocEventsActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Participant Undo  Checkin',
                    'activity_notes' => ucwords(Auth::user()->name) . " undo checkin to " . ucwords($participant->user->name),
                    'id'             => $participantId,
                    'id_source'      => 'Event Participant',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
            }

            $allRegistration = GocEventParticipants::with('user')
                ->where('p_event_id', $eventId)
                ->paginate(1, ['*'], 'allRegistrationPage');

            $approvedEventParticipant = GocEventParticipants::with('user')
                ->where('p_event_id', $eventId)
                ->where('p_approval_status', 'Approved')
                ->where('is_checkedin', 0)
                ->paginate(1, ['*'], 'approvedPage');

            $eventCheckedInParticipant = GocEventParticipants::with('user')
                ->where('p_event_id', $eventId)
                ->where('is_checkedin', 1)
                ->paginate(1, ['*'], 'checkedInPage');


            $eventDetails                    = GocEvents::where('event_id', $participant->p_event_id)->first();
            $manageEventAllRegistrationsHtml = view('frontend.Partials.event_partials.manage_event_all_registrations', compact('eventDetails'))->render();
            $allRegistrationsHtml            = view('frontend.Partials.event_partials.all_registrations', compact('eventDetails', 'allRegistration'))->render();
            $approvedRegistrationsHtml       = view('frontend.Partials.event_partials.approved_registrations', compact('eventDetails', 'approvedEventParticipant'))->render();
            $participantsHtml                = view('frontend.Partials.event_partials.participants', compact('eventDetails', 'eventCheckedInParticipant'))->render();

            return response()->json([
                'message'                         => 'Undo Guest CheckeIn Successfully!',
                'event'                           => $participant,
                'status'                          => 200,
                'manageEventAllRegistrationsHtml' => $manageEventAllRegistrationsHtml,
                'allRegistrationsHtml'            => $allRegistrationsHtml,
                'approvedRegistrationsHtml'       => $approvedRegistrationsHtml,
                'participantsHtml'                => $participantsHtml,
            ]);
        } else {
            $participant->is_checkedin = true; // Set to `true` to indicate cancellation
            $participant->save();
            if ($participantId == Auth::user()->u_id) {
                GocEventsActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Participant Checkin',
                    'activity_notes' => ucwords(Auth::user()->name) . " have done self checkin",
                    'id'             => $participantId,
                    'id_source'      => 'Event Participant',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
            } else {
                GocEventsActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Participant Checkin',
                    'activity_notes' => ucwords(Auth::user()->name) . " marked checkedin to " . ucwords($participant->user->name),
                    'id'             => $participantId,
                    'id_source'      => 'Event Participant',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
            }
            $allRegistration = GocEventParticipants::with('user')
                ->where('p_event_id', $eventId)
                ->paginate(1, ['*'], 'allRegistrationPage');

            $approvedEventParticipant = GocEventParticipants::with('user')
                ->where('p_event_id', $eventId)
                ->where('p_approval_status', 'Approved')
                ->where('is_checkedin', 0)
                ->paginate(1, ['*'], 'approvedPage');

            $eventCheckedInParticipant = GocEventParticipants::with('user')
                ->where('p_event_id', $eventId)
                ->where('is_checkedin', 1)
                ->paginate(1, ['*'], 'checkedInPage');


            $eventDetails                    = GocEvents::where('event_id', $participant->p_event_id)->first();
            $manageEventAllRegistrationsHtml = view('frontend.Partials.event_partials.manage_event_all_registrations', compact('eventDetails'))->render();
            $allRegistrationsHtml            = view('frontend.Partials.event_partials.all_registrations', compact('eventDetails', 'allRegistration'))->render();
            $approvedRegistrationsHtml       = view('frontend.Partials.event_partials.approved_registrations', compact('eventDetails', 'approvedEventParticipant'))->render();
            $participantsHtml                = view('frontend.Partials.event_partials.participants', compact('eventDetails', 'eventCheckedInParticipant'))->render();

            return response()->json([
                'message'                         => 'Guest CheckedIn Successfully!',
                'event'                           => $participant,
                'status'                          => 200,
                'manageEventAllRegistrationsHtml' => $manageEventAllRegistrationsHtml,
                'allRegistrationsHtml'            => $allRegistrationsHtml,
                'approvedRegistrationsHtml'       => $approvedRegistrationsHtml,
                'participantsHtml'                => $participantsHtml,
            ]);
        }
    }

    public function eventParticipantSearch(Request $request)
    {
        $query   = $request->input('query');
        $eventId = $request->input('eventId');

        $allParticipant = User::select('users.*')
            ->where('users.email', 'like', '%' . $query . '%')
            ->get()
            ->map(function ($user) use ($eventId) {
                // Check if the user is a host for the given event
                $isHost = GocEventParticipants::where('p_user_id', $user->u_id) // Assuming user ID is 'id'
                    ->where('p_event_id', $eventId)
                    ->where('p_is_host', true)
                    ->exists();

                // Add the is_host key based on the check
                $user->is_host = $isHost;
                return $user;
            });

        return response()->json($allParticipant); // Return JSON if the request is AJAX

    }

    public function eventListing(Request $request)
    {
        $userId            = auth()->user()->u_id;
        $filter            = $request->query('filter', 'all');              // Default filter: "all"
        $eventLocationType = $request->query('event_location_type', 'all'); // Default: all types
        $ticketType        = $request->query('ticket_type', 'all');
        $search            = $request->query('search', '');
        // Define time ranges
        $today        = Carbon::now();
        $startOfWeek  = $today->copy()->startOfWeek();
        $endOfWeek    = $today->copy()->endOfWeek();
        $startOfMonth = $today->copy()->startOfMonth();
        $endOfMonth   = $today->copy()->endOfMonth();

        // Base queries
        $allEventsQuery = GocEvents::whereHas('participants', function ($query) use ($userId) {
            $query->where('p_user_id', $userId)
                ->where('p_is_host', true);
        });
        $upcomingEventsQuery = GocEvents::whereHas('participants', function ($query) use ($userId) {
            $query->where('p_user_id', $userId)
                ->where('p_is_host', true);
        })->where('event_end_timing', '>=', $today);
        $pastEventsQuery = GocEvents::whereHas('participants', function ($query) use ($userId) {
            $query->where('p_user_id', $userId)
                ->where('p_is_host', true);
        })->where('event_end_timing', '<', $today);

        // Apply time filters
        if ($filter === 'week') {
            $allEventsQuery->whereBetween('event_start_timing', [$startOfWeek, $endOfWeek]);
            $upcomingEventsQuery->whereBetween('event_start_timing', [$startOfWeek, $endOfWeek]);
            $pastEventsQuery->whereBetween('event_start_timing', [$startOfWeek, $endOfWeek]);
        } elseif ($filter === 'month') {
            $allEventsQuery->whereBetween('event_start_timing', [$startOfMonth, $endOfMonth]);
            $upcomingEventsQuery->whereBetween('event_start_timing', [$startOfMonth, $endOfMonth]);
            $pastEventsQuery->whereBetween('event_start_timing', [$startOfMonth, $endOfMonth]);
        }

        // Apply event_location_type filter
        if (in_array($eventLocationType, ['virtual', 'physical'])) {
            $allEventsQuery->where('event_location_type', $eventLocationType);
            $upcomingEventsQuery->where('event_location_type', $eventLocationType);
            $pastEventsQuery->where('event_location_type', $eventLocationType);
        }

        if (in_array($ticketType, ['Free', 'Paid'])) {
            $allEventsQuery->where('ticket_type', $ticketType);
            $upcomingEventsQuery->where('ticket_type', $ticketType);
            $pastEventsQuery->where('ticket_type', $ticketType);
        }

        if (! empty($search)) {
            $allEventsQuery->where(function ($query) use ($search) {
                $query->where('event_title', 'LIKE', "%{$search}%")
                    ->orWhere('event_description', 'LIKE', "%{$search}%");
            });

            $upcomingEventsQuery->where(function ($query) use ($search) {
                $query->where('event_title', 'LIKE', "%{$search}%")
                    ->orWhere('event_description', 'LIKE', "%{$search}%");
            });

            $pastEventsQuery->where(function ($query) use ($search) {
                $query->where('event_title', 'LIKE', "%{$search}%")
                    ->orWhere('event_description', 'LIKE', "%{$search}%");
            });
        }

        // Clone queries for counts before pagination
        $totalEventsCount    = (clone $allEventsQuery)->count();
        $upcomingEventsCount = (clone $upcomingEventsQuery)->count();
        $pastEventsCount     = (clone $pastEventsQuery)->count();

        // Apply pagination
        $allEvent       = $allEventsQuery->orderBy('event_start_timing', 'desc')->paginate(9);
        $upcomingEvents = $upcomingEventsQuery->orderBy('event_start_timing', 'desc')->paginate(9, ['*'], 'upcomingPage');
        $pastEvents     = $pastEventsQuery->orderBy('event_start_timing', 'desc')->paginate(9, ['*'], 'pastPage');

        // Fetch event participants separately with their own filters
        $participantSort         = $request->query('participant_sort', 'desc');
        $participationTicketType = $request->query('participation_ticket_type', 'all');
        $participantSearch       = $request->query('participant_search', '');

        // Step 1: Get all event IDs where the user is the host
        $hostedEventIds = GocEventParticipants::where('p_user_id', $userId)
            ->where('p_is_host', true)
            ->pluck('p_event_id'); // Extract only event IDs

        // Step 2: Get all participants of those events who are not hosts
        $allEventsRegistrations = GocEventParticipants::with(['event', 'user']) // Load event & user data
            ->whereIn('p_event_id', $hostedEventIds)                                // Only for events hosted by user
            ->where('p_is_host', false);                                            // Exclude other hosts

        if ($participationTicketType !== 'all') {
            $allEventsRegistrations = $allEventsRegistrations->whereHas('event', function ($query) use ($participationTicketType) {
                $query->where('ticket_type', $participationTicketType);
            });
        }
        // Apply search filter
        if (! empty($participantSearch)) {
            $allEventsRegistrations = $allEventsRegistrations->where(function ($query) use ($participantSearch) {
                $query->whereHas('event', function ($q) use ($participantSearch) {
                    $q->where('event_title', 'LIKE', "%$participantSearch%");
                })
                    ->orWhereHas('user', function ($q) use ($participantSearch) {
                        $q->where('u_id', 'LIKE', "%$participantSearch%")
                            ->orWhere('name', 'LIKE', "%$participantSearch%");
                    });
            });
        }
        $allEventsRegistrations = $allEventsRegistrations
            ->orderBy('created_at', $participantSort)
            ->paginate(1, ['*'], 'allRegistrationPage');

        return view('frontend.pages.events.events-list', compact(
            'allEvent',
            'upcomingEvents',
            'pastEvents',
            'totalEventsCount',
            'upcomingEventsCount',
            'pastEventsCount',
            'filter',
            'eventLocationType',
            'search',
            'allEventsRegistrations'
        ));
    }

    public function settingEvents()
    {
        return view('frontend.pages.events.events-setting');
    }
    public function event_participating(Request $request)
    {
        $userId            = auth()->user()->u_id;
        $filter            = $request->query('filter', 'all');              // Default filter: "all"
        $eventLocationType = $request->query('event_location_type', 'all'); // Default: all types
        $ticketType        = $request->query('ticket_type', 'all');
        $search            = $request->query('search', '');
        // Define time ranges
        $today        = Carbon::now();
        $startOfWeek  = $today->copy()->startOfWeek();
        $endOfWeek    = $today->copy()->endOfWeek();
        $startOfMonth = $today->copy()->startOfMonth();
        $endOfMonth   = $today->copy()->endOfMonth();
        // Base queries
        $allEventsQuery = GocEvents::whereHas('participants', function ($query) use ($userId) {
            $query->where('p_user_id', $userId)
                ->where('p_is_participant', true)
                ->where('p_is_host', false);
        });

        $upcomingEventsQuery = GocEvents::whereHas('participants', function ($query) use ($userId) {
            $query->where('p_user_id', $userId)
                ->where('p_is_participant', true)
                ->where('p_is_host', false);
        })->where('event_end_timing', '>=', $today);

        $pastEventsQuery = GocEvents::whereHas('participants', function ($query) use ($userId) {
            $query->where('p_user_id', $userId)
                ->where('p_is_participant', true)
                ->where('p_is_host', false);
        })->where('event_end_timing', '<', $today);

        // dd($allEventsQuery->get()[0]);
        // Apply time filters
        if ($filter === 'week') {
            $allEventsQuery->whereBetween('event_start_timing', [$startOfWeek, $endOfWeek]);
            $upcomingEventsQuery->whereBetween('event_start_timing', [$startOfWeek, $endOfWeek]);
            $pastEventsQuery->whereBetween('event_start_timing', [$startOfWeek, $endOfWeek]);
        } elseif ($filter === 'month') {
            $allEventsQuery->whereBetween('event_start_timing', [$startOfMonth, $endOfMonth]);
            $upcomingEventsQuery->whereBetween('event_start_timing', [$startOfMonth, $endOfMonth]);
            $pastEventsQuery->whereBetween('event_start_timing', [$startOfMonth, $endOfMonth]);
        }

        // Apply event_location_type filter
        if (in_array($eventLocationType, ['virtual', 'physical'])) {
            $allEventsQuery->where('event_location_type', $eventLocationType);
            $upcomingEventsQuery->where('event_location_type', $eventLocationType);
            $pastEventsQuery->where('event_location_type', $eventLocationType);
        }

        if (in_array($ticketType, ['Free', 'Paid'])) {
            $allEventsQuery->where('ticket_type', $ticketType);
            $upcomingEventsQuery->where('ticket_type', $ticketType);
            $pastEventsQuery->where('ticket_type', $ticketType);
        }

        if (! empty($search)) {
            $allEventsQuery->where(function ($query) use ($search) {
                $query->where('event_title', 'LIKE', "%{$search}%")
                    ->orWhere('event_description', 'LIKE', "%{$search}%");
            });

            $upcomingEventsQuery->where(function ($query) use ($search) {
                $query->where('event_title', 'LIKE', "%{$search}%")
                    ->orWhere('event_description', 'LIKE', "%{$search}%");
            });

            $pastEventsQuery->where(function ($query) use ($search) {
                $query->where('event_title', 'LIKE', "%{$search}%")
                    ->orWhere('event_description', 'LIKE', "%{$search}%");
            });
        }

        // Clone queries for counts before pagination
        $totalEventsCount    = (clone $allEventsQuery)->count();
        $upcomingEventsCount = (clone $upcomingEventsQuery)->count();
        $pastEventsCount     = (clone $pastEventsQuery)->count();

        // Apply pagination
        $allEvent       = $allEventsQuery->orderBy('event_start_timing', 'desc')->paginate(9);
        $upcomingEvents = $upcomingEventsQuery->orderBy('event_start_timing', 'desc')->paginate(9, ['*'], 'upcomingPage');
        $pastEvents     = $pastEventsQuery->orderBy('event_start_timing', 'desc')->paginate(9, ['*'], 'pastPage');

        // Fetch event participants separately with their own filters
        $participantSort         = $request->query('participant_sort', 'desc');
        $participationTicketType = $request->query('participation_ticket_type', 'all');
        $participantSearch       = $request->query('participant_search', '');

        // Step 1: Get all event IDs where the user is the host
        // $hostedEventIds = GocEventParticipants::where('p_user_id', $userId)
        //     ->where('p_is_host', true)
        //     ->pluck('p_event_id'); // Extract only event IDs

        // Step 2: Get all participants of those events who are not hosts
        $allEventsParticipations = GocEventParticipants::with(['event', 'user']) // Load event & user data
            ->where('p_is_participant', true)                                        // Exclude other
            ->where('p_is_host', false)
            ->where('p_user_id', $userId);

        if ($participationTicketType !== 'all') {
            $allEventsParticipations = $allEventsParticipations->whereHas('event', function ($query) use ($participationTicketType) {
                $query->where('ticket_type', $participationTicketType);
            });
        }
        // Apply search filter
        if (! empty($participantSearch)) {
            $allEventsParticipations = $allEventsParticipations->where(function ($query) use ($participantSearch) {
                $query->whereHas('event', function ($q) use ($participantSearch) {
                    $q->where('event_title', 'LIKE', "%$participantSearch%");
                })
                    ->orWhereHas('user', function ($q) use ($participantSearch) {
                        $q->where('u_id', 'LIKE', "%$participantSearch%")
                            ->orWhere('name', 'LIKE', "%$participantSearch%");
                    });
            });
        }
        $allEventsParticipations = $allEventsParticipations
            ->orderBy('created_at', $participantSort)
            ->paginate(1, ['*'], 'allParticipationPage');
        return view('frontend.pages.events.events-participating', compact(
            'allEvent',
            'upcomingEvents',
            'pastEvents',
            'totalEventsCount',
            'upcomingEventsCount',
            'pastEventsCount',
            'filter',
            'eventLocationType',
            'search',
            'allEventsParticipations'
        ));
    }
    public function event_hosting_invitations(Request $request)
    {
        $inviteSort = $request->query('invite_sort', 'desc');

        // Sent Invitations with pagination
        $sentHostinvites = GocEventHostInvites::where('h_invite_by_u_id', auth()->user()->u_id)
            ->with('event', 'invited_user', 'invited_by_user')
            ->orderBy('created_at', $inviteSort)
            ->paginate(1, ['*'], 'sentPage'); // 'sentPage' is the unique page name

        // Received Invitations with pagination
        $receivedHostinvites = GocEventHostInvites::where('h_invited_u_id', auth()->user()->u_id)
            ->with('event', 'invited_user', 'invited_by_user')
            ->orderBy('created_at', $inviteSort)
            ->paginate(1, ['*'], 'receivedPage'); // 'receivedPage' is the unique page name

        return view('frontend.pages.events.event-hosting-invitations', compact('sentHostinvites', 'receivedHostinvites'));
    }

    public function rating_and_reviews()
    {
        $userId            = auth()->user()->u_id;
        $today        = Carbon::now();
        // $pastEventsQuery = GocEvents::with('reviewrating')->where('event_end_timing', '<', $today)->get();
        // $pastEventsQuery = GocEventReviewAndRating::with('event')->where('u_id',Auth::user()->u_id)->get();
        // dd($pastEventsQuery);
        $pastEventsQuery = GocEventParticipants::with(['event.participants', 'reviewrating'])->where('p_user_id', Auth::user()->u_id)->where('p_role', 'participant')->get();
        $pastEventsWithReview = $pastEventsQuery->filter(function ($data) {
            return ! is_null($data->reviewrating);
        });
        $pastEventsWithOutReview = $pastEventsQuery->filter(function ($data) {
            return  is_null($data->reviewrating);
        });
        // $pastEventsHosted = GocEvents::where('event_end_timing', '<', $today)->where('created_by',Auth::user()->u_id)->with('user','hostReviewRating')->orderBy('event_id','DESC')->get();
        $pastEventsHosted = [];
        // dd($pastEventsWithReview);
        // dd($pastEventsWithOutReview);
        return view('frontend.pages.events.rating-and-reviews', compact('pastEventsWithReview', 'pastEventsWithOutReview', 'pastEventsHosted'));
    }
    public function event_participation_details($participantId)
    {
        $participantId        = Crypt::decryptString($participantId);
        $participationDetails = GocEventParticipants::with(['event.participants', 'user'])->where('p_id', $participantId)->first();
        $hostParticipant      = $participationDetails->event->participants->where('p_is_host', 1);
        return view('frontend.pages.events.events-participating-details', compact('participationDetails', 'hostParticipant'));
    }
    public function past_event_managment()
    {
        return view('frontend.pages.events.past-event-managment');
    }
    public function guestsList($id)
    {
        // Fetch a specific event by its ID and load its participants along with user data
        $event = GocEvents::with('participants.user') // Eager load participants and their user details
            ->findOrFail($id);

        return view('frontend.pages.events.guests-list', compact('event'));
    }
    public function cancelEvent(Request $request)
    {
        $eventId = $request->eventId;
        // Retrieve the event
        $event = GocEvents::where('event_id', $eventId)->firstOrFail();

        // Update the event cancellation status
        $event->is_cancelled = true; // Set to `true` to indicate cancellation
        $event->save();
        GocEventsActivityLogs::create([
            'u_id'           => Auth::user()->u_id,
            'role_id'        => Auth::user()->role_id,
            'module_id'      => Auth::user()->module_id,
            'user_name'      => Auth::user()->name,
            'activity_type'  => 'Event Cancelled',
            'activity_notes' => ucwords(Auth::user()->name) . " cancelled the event. ",
            'id'             => $eventId,
            'id_source'      => 'Event',
            'date'           => today_date(),
            'time'           => today_time(),
            'ip'             => get_client_ip(),
            'browser'        => get_client_browser(),
        ]);

        return response()->json([
            'message' => 'Event Cancelled Successfully!',
            'event'   => $event,
            'status'  => 200,
        ]);
    }

    public function closeEventRegistration(Request $request)
    {
        $eventId = $request->eventId;
        // Retrieve the event
        $event = GocEvents::where('event_id', $eventId)->firstOrFail();

        // Update the event cancellation status
        $event->is_registration_closed = true; // Set to `true` to indicate cancellation
        $event->save();

        return response()->json([
            'message' => 'Registration Closed Successfully!',
            'event'   => $event,
            'status'  => 200,
        ]);
    }

    public function createEventPage()
    {

        $files  = File::files(public_path('assets/event_images/event_default_banners'));
        $themes = GocTheme::all();
        // Pick a random file if there are any files present
        $randomImage = null;
        if (count($files) > 0) {
            $randomImage = $files[array_rand($files)]->getFilename();
        }
        return view('frontend.pages.events.create-event', compact('randomImage', 'themes'));
    }
    public function createNewEvent(Request $request)
    {
        if ($request->has('is_default_banner')) {
            $request->merge([
                'is_default_banner' => filter_var($request->input('is_default_banner'), FILTER_VALIDATE_BOOLEAN),
            ]);
        }
        // Validate the incoming request
        $validatedData = $request->validate([
            'event_title'          => 'sometimes|string|max:255',
            'event_banner'         => 'sometimes|file|image|mimes:jpeg,png,jpg,gif|max:2048',
            'event_description'    => 'sometimes|string',
            'event_timezone'       => 'required|string',
            'event_start_timing'   => 'required',
            'event_end_timing'     => 'required',
            'ticket_type'          => 'nullable|string|in:Paid,Free', // Added 'string' to ensure it's a string
            'ticket_price'         => 'nullable|numeric|min:0',       // ticket_price is not required, default to 0
            'discount_amount'      => 'nullable|numeric|min:0',       // ticket_price is not required, default to 0
            'capacity'             => 'nullable|integer|min:0',       // capacity can be "" and will be handled later
            'is_approval_required' => 'sometimes|string|in:on,off',   // approval is boolean
            'is_default_banner'    => "sometimes|boolean",
            'event_privacy'        => "required|in:true,false",
            'event_location_type'  => 'sometimes|string|in:on,off', //off for physical event , on for virtual event
            'event_platform'       => 'sometimes|string|in:Zoom,Google Meet',
            'target_audience'      => 'sometimes|string',
        ]);

        $validatedData['event_platform'] = isset($validatedData['event_location_type']) && $validatedData['event_location_type'] == "on" ? null : $validatedData['event_platform'];
        // Set default values if not provided
        $validatedData['ticket_price']    = $validatedData['ticket_price'] ?? 0;
        $validatedData['discount_amount'] = $validatedData['discount_amount'] ?? 0;

        if ($validatedData['ticket_type'] == 'Free') {
            $validatedData['event_payment'] = 'Free';
        } else {
            $validatedData['event_payment'] = $validatedData['ticket_price'] - $validatedData['discount_amount'];
        }

        if (request()->hasFile('event_banner')) {
            $file = $request->file('event_banner');
            $ext  = $file->getClientOriginalExtension();
            // dd($file->getRealPath());
            if ($validatedData['is_default_banner']) {
                // if Default image is uploaded then don't save the file
                $filename = $file->getClientOriginalName();

                $validatedData['event_banner']        = $filename;
                $validatedData['event_banner_folder'] = $request->event_banner_folder;
            } else {
                $event_banner = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                $file->move(public_path('assets/event_images/event_custom_banners'), $event_banner);
                $validatedData['event_banner']        = $event_banner;
                $validatedData['event_banner_folder'] = 'event_custom_banners';
            }
        }
        if (! isset($validatedData['capacity']) || $validatedData['capacity'] === null) {
            $validatedData['capacity'] = "unlimited";
        }
        if (! empty($validatedData['is_approval_required']) && $validatedData['is_approval_required'] == "on") {
            $validatedData['is_approval_required'] = true;
        }
        if ($request->theme_name) {
            $validatedData['theme_name'] = $request->theme_name;
        }
        if ($request->theme_color_code) {
            $validatedData['theme_color_code'] = $request->theme_color_code;
        }
        if ($request->theme_font_family) {
            $validatedData['theme_font_family'] = $request->theme_font_family;
        }
        if ($request->theme_font_family) {
            $validatedData['theme_font_size'] = $request->theme_font_size;
        }
        if ($request->theme_display_type) {
            $validatedData['theme_display_type'] = $request->theme_display_type;
        }
        if ($request->event_privacy) {
            $validatedData['event_privacy'] = $request->event_privacy;
        }
        if (empty($request->event_location_type) || $request->event_location_type == 'off') {
            $validatedData['event_location_type'] = 'virtual';
            if ($request->virtual_event_link) {
                $validatedData['virtual_event_link'] = $request->virtual_event_link;
            }
        } else {
            $validatedData['event_location_type'] = 'physical';
            if ($request->event_address) {
                $validatedData['event_address'] = $request->event_address;
            }
            if ($request->event_city) {
                $validatedData['event_city'] = $request->event_city;
            }
            if ($request->event_state) {

                $validatedData['event_state'] = $request->event_state;
            }
            if ($request->event_country) {
                $validatedData['event_country'] = $request->event_country;
            }
            if ($request->event_pincode) {
                $validatedData['event_pincode'] = $request->event_pincode;
            }
        }

        // Set default status to 'Pending'
        $validatedData['status'] = 'Pending';

        // Get created_by from authenticated user instead of request
        $validatedData['created_by'] = auth()->user()->u_id;

        // Create a new event
        $event             = GocEvents::create($validatedData);
        $eventParticipants = GocEventParticipants::create([
            'p_event_id' => $event['event_id'],
            'p_user_id'  => auth()->user()->u_id,
            'p_f_name'   => auth()->user()->first_name,
            'p_l_name'   => auth()->user()->last_name,
            'p_email'    => auth()->user()->email,
            'p_gender'   => auth()->user()->gender,
            'p_dob'      => auth()->user()->dob,
            'p_is_host'  => true,
            'p_role'     => "manager",
        ]);

        GocEventsActivityLogs::create([
            'u_id'           => Auth::user()->u_id,
            'role_id'        => Auth::user()->role_id,
            'module_id'      => Auth::user()->module_id,
            'user_name'      => Auth::user()->name,
            'activity_type'  => 'Event Created',
            'activity_notes' => ucwords(Auth::user()->name) . " created the event.",
            'id'             => $event->event_id,
            'id_source'      => 'Event Host Invite',
            'date'           => today_date(),
            'time'           => today_time(),
            'ip'             => get_client_ip(),
            'browser'        => get_client_browser(),
        ]);
        GocEventsActivityLogs::create([
            'u_id'           => Auth::user()->u_id,
            'role_id'        => Auth::user()->role_id,
            'module_id'      => Auth::user()->module_id,
            'user_name'      => Auth::user()->name,
            'activity_type'  => 'Host Created',
            'activity_notes' => ucwords(Auth::user()->name) . " made the participant host.",
            'id'             => $eventParticipants->p_id,
            'id_source'      => 'Event Participant',
            'date'           => today_date(),
            'time'           => today_time(),
            'ip'             => get_client_ip(),
            'browser'        => get_client_browser(),
        ]);

        return response()->json([
            'message'   => 'Event created successfully!',
            'event'     => $event,
            'eventhost' => $eventParticipants,
            'status'    => 200,
        ]);
    }
    //this function will only update the image
    public function updateImage(Request $request)
    {
        if ($request->has('is_default_banner')) {
            $request->merge([
                'is_default_banner' => filter_var($request->input('is_default_banner'), FILTER_VALIDATE_BOOLEAN),
            ]);
        }
        // Validate incoming request data
        $validatedData = $request->validate([
            'eventId'             => 'required|exists:goc_events,event_id',
            'file'                => 'nullable|file|mimes:jpg,jpeg,png,gif',
            'is_default_banner'   => 'required|boolean',
            'event_banner_folder' => 'nullable|string',
        ]);
        // Find the event by ID
        $event = GocEvents::where('event_id', $validatedData['eventId'])->firstOrFail();

        // Check if a file is uploaded
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $ext  = $file->getClientOriginalExtension();

            if ($validatedData['is_default_banner']) {
                // Handle default image case
                $filename                   = $file->getClientOriginalName();
                $event->event_banner        = $filename;
                $event->event_banner_folder = $validatedData['event_banner_folder'];
            } else {
                // Generate a unique name for custom banner
                $event_banner = Str::random(10) . "_" . now()->format('Ymd_His') . "." . $ext;
                $file->move(public_path('assets/event_images/event_custom_banners'), $event_banner);

                // Update event with custom banner path and folder name
                $event->event_banner        = $event_banner;
                $event->event_banner_folder = 'event_custom_banners';
            }

            // Save the event changes
            $event->save();
            GocEventsActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Event Updated',
                'activity_notes' => ucwords(Auth::user()->name) . " changed the event banner.",
                'id'             => $event->event_id,
                'id_source'      => 'Event',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);

            return response()->json(['status' => 'success', 'message' => 'Image updated successfully']);
        }

        return response()->json(['status' => 'error', 'message' => 'No file uploaded'], 400);
    }

    // Edit event should be accessible by hosts
    public function eventEdit($eventId)
    {

        $eventId         = Crypt::decryptString($eventId);
        $eventDetails    = GocEvents::findOrFail($eventId);
        $hostParticipant = $eventDetails->participants->where('p_is_host', 1);
        // Check if the authenticated user is one of the hosts
        if (! $hostParticipant->contains('p_user_id', auth()->id())) {
            // Redirect or abort with a 403 error if the user is not a host
            return view('errors.404');
            // Alternatively, you can use:
            // abort(403, 'Unauthorized access to this event.');
        }
        $themes = GocTheme::all();

        return view('frontend.pages.events.edit-event', compact('eventDetails', 'themes'));
    }

    /**
     * Update the specified event in storage.
     */
    public function updateEvent(Request $request, $eventId)
    {
        $event = GocEvents::findOrFail($eventId);

        if ($request->has('is_default_banner')) {
            $request->merge([
                'is_default_banner' => filter_var($request->input('is_default_banner'), FILTER_VALIDATE_BOOLEAN),
            ]);
        }

        // Validate incoming request with optional fields for updating
        $validatedData = $request->validate([
            'event_title'          => 'sometimes|string|max:255',
            'event_banner'         => 'sometimes|file|image|mimes:jpeg,png,jpg,gif|max:2048',
            'event_description'    => 'sometimes|string',
            'event_timezone'       => 'sometimes|string',
            'event_start_timing'   => 'sometimes',
            'event_end_timing'     => 'sometimes',
            'ticket_type'          => 'nullable|string|in:Paid,Free', // Added 'string' to ensure it's a string
            'ticket_price'         => 'nullable|numeric|min:0',       // ticket_price is not required, default to 0
            'discount_amount'      => 'nullable|numeric|min:0',       // ticket_price is not required, default to 0
            'capacity'             => 'nullable|integer|min:0',
            'is_approval_required' => 'sometimes|string|in:on,off',
            'is_default_banner'    => "sometimes|boolean",
            'event_privacy'        => "sometimes|in:true,false",
            'event_location_type'  => 'sometimes|string|in:on,off', //off for physical event , on for virtual event
            'event_platform'       => 'sometimes|string|in:Zoom,Google Meet',
            'target_audience'      => 'sometimes|string',
        ]);

        $validatedData['event_platform'] = isset($validatedData['event_location_type']) && $validatedData['event_location_type'] == "on" ? null : $validatedData['event_platform'];
        // Set default values for fields if not present
        $validatedData['ticket_price']         = $validatedData['ticket_price'] ?? $event->ticket_price ?? 0;
        $validatedData['discount_amount']      = $validatedData['discount_amount'] ?? 0;
        $validatedData['capacity']             = $validatedData['capacity'] ?? $event->capacity ?? "unlimited";
        $validatedData['ticket_type']          = $validatedData['ticket_type'] ?? $event->ticket_type ?? 'Free';
        $validatedData['is_approval_required'] = ($validatedData['is_approval_required'] ?? 'off') === 'on';

        // Handle file upload for event_banner if provided
        if ($request->hasFile('event_banner')) {
            $file     = $request->file('event_banner');
            $ext      = $file->getClientOriginalExtension();
            $filename = $file->getClientOriginalName();
            if (! empty($validatedData['is_default_banner'])) {
                $validatedData['event_banner']        = $filename;
                $validatedData['event_banner_folder'] = $request->event_banner_folder ?? $event->event_banner_folder;
            } else {
                $event_banner = Str::random(10) . "_" . date('Ymd_His') . "." . $ext;
                $file->move(public_path('assets/event_images/event_custom_banners'), $event_banner);
                $validatedData['event_banner']        = $event_banner;
                $validatedData['event_banner_folder'] = 'event_custom_banners';
            }
        }

        // Update theme-related fields if provided
        $validatedData['theme_name']         = $request->theme_name ?? $event->theme_name;
        $validatedData['theme_color_code']   = $request->theme_color_code ?? $event->theme_color_code;
        $validatedData['theme_font_family']  = $request->theme_font_family ?? $event->theme_font_family;
        $validatedData['theme_font_size']    = $request->theme_font_size ?? $event->theme_font_size;
        $validatedData['theme_display_type'] = $request->theme_display_type ?? $event->theme_display_type;
        $validatedData['event_privacy']      = $request->event_privacy ?? $event->event_privacy;

        // Handle event location type and populate fields accordingly
        if (empty($request->event_location_type) || $request->event_location_type == 'off') {
            $validatedData['event_location_type'] = 'virtual';
            if ($request->virtual_event_link) {
                $validatedData['virtual_event_link'] = $request->virtual_event_link;
            }
        } else if (($validatedData['event_location_type'] ?? $event->event_location_type) === 'on') {
            // Location is physical
            $validatedData['event_location_type'] = 'physical';
            $validatedData['event_address']       = $request->event_address ?? $event->event_address;
            $validatedData['event_city']          = $request->event_city ?? $event->event_city;
            $validatedData['event_state']         = $request->event_state ?? $event->event_state;
            $validatedData['event_country']       = $request->event_country ?? $event->event_country;
            $validatedData['event_pincode']       = $request->event_pincode ?? $event->event_pincode;
        } else {
            // Location is virtual
            $validatedData['virtual_event_link'] = $request->virtual_event_link ?? $event->virtual_event_link;
        }

        // Update the event with validated data
        $event->update($validatedData);

        GocEventsActivityLogs::create([
            'u_id'           => Auth::user()->u_id,
            'role_id'        => Auth::user()->role_id,
            'module_id'      => Auth::user()->module_id,
            'user_name'      => Auth::user()->name,
            'activity_type'  => 'Event Updated',
            'activity_notes' => ucwords(Auth::user()->name) . " updated the event.",
            'id'             => $event->event_id,
            'id_source'      => 'Event',
            'date'           => today_date(),
            'time'           => today_time(),
            'ip'             => get_client_ip(),
            'browser'        => get_client_browser(),
        ]);
        return response()->json([
            'message' => 'Event updated successfully!',
            'event'   => $event,
            'status'  => 200,
        ]);
    }

    public function updateApprovalRequiredStatus(Request $request)
    {
        $event = GocEvents::findOrFail($request->eventId);

        $validatedData = $request->validate([
            'is_approval_required' => 'nullable|string|in:on,off',
        ]);

        // Convert 'on' to true and 'off' to false
        $event->is_approval_required = isset($validatedData['is_approval_required']) && $validatedData['is_approval_required'] === 'on';

        $event->save();
        GocEventsActivityLogs::create([
            'u_id'           => Auth::user()->u_id,
            'role_id'        => Auth::user()->role_id,
            'module_id'      => Auth::user()->module_id,
            'user_name'      => Auth::user()->name,
            'activity_type'  => 'Event Updated',
            'activity_notes' => ucwords(Auth::user()->name) . " updated the event.",
            'id'             => $event->event_id,
            'id_source'      => 'Event',
            'date'           => today_date(),
            'time'           => today_time(),
            'ip'             => get_client_ip(),
            'browser'        => get_client_browser(),
        ]);

        return response()->json([
            'message' => 'Event updated successfully!',
            'event'   => $event,
        ], 200); // Use 200 for success
    }

    /**
     * Remove the specified event from storage.
     */
    public function destroy($id)
    {
        // Find the event and delete it
        $event = GocEvents::findOrFail($id);
        $event->delete();
        GocEventsActivityLogs::create([
            'u_id'           => Auth::user()->u_id,
            'role_id'        => Auth::user()->role_id,
            'module_id'      => Auth::user()->module_id,
            'user_name'      => Auth::user()->name,
            'activity_type'  => 'Event Deleted',
            'activity_notes' => ucwords(Auth::user()->name) . " deleted the event.",
            'id'             => $id,
            'id_source'      => 'Event',
            'date'           => today_date(),
            'time'           => today_time(),
            'ip'             => get_client_ip(),
            'browser'        => get_client_browser(),
        ]);

        return response()->json([
            'message' => 'Event deleted successfully!',
        ], 200);
    }
    public function participantApprovalStatus(Request $request)
    {
        $participantId = $request->participantId; // Expecting p_id from the request
        $status        = $request->status;

        // Validate that the status is one of the allowed values: 'Pending', 'Approved', 'Rejected'
        if (! in_array($status, ['Pending', 'Approved', 'Rejected'])) {
            return response()->json(['message' => 'Invalid status provided'], 400);
        }

        // Find the participant by their p_id instead of event_id
        $participant = GocEventParticipants::with(['user', 'event'])->where('p_id', $participantId)->firstOrFail();

        // Update the approval status
        if ($status == "Pending") {
            $participant->p_approval_status = $status;
            $participant->p_is_participant  = false;
            $participant->save();
            GocEventsActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Participation Status Update',
                'activity_notes' => ucwords(Auth::user()->name) . " marked participation pending of " . ucwords($participant->user->name),
                'id'             => $participant->p_id,
                'id_source'      => 'Event Participant',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            $emailSubject = 'Joining Request Sent';
            $emailMsg     = 'Thank you for choosing Godsownchild. Your joining request sent to the event host.';
        } else if ($status == "Approved") {
            $participant->p_approval_status = $status;
            $participant->p_is_participant  = true;
            $participant->save();
            GocEventsActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Participation Status Update',
                'activity_notes' => ucwords(Auth::user()->name) . " approved participation of " . ucwords($participant->user->name),
                'id'             => $participant->p_id,
                'id_source'      => 'Event Participant',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            $emailSubject = 'Participation Approved';
            $emailMsg     = 'Thank you for choosing Godsownchild. Your participation approved by the host.';
        } else if ($status == "Rejected") {
            $participant->p_approval_status = $status;
            $participant->p_is_participant  = false;
            $participant->save();
            GocEventsActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Participation Status Update',
                'activity_notes' => ucwords(Auth::user()->name) . " rejected participation of " . ucwords($participant->user->name),
                'id'             => $participant->p_id,
                'id_source'      => 'Event Participant',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            $emailSubject = 'Participation Rejected';
            $emailMsg     = 'Thank you for choosing Godsownchild. Your participation rejected by the host.';
        }

        $allRegistration = GocEventParticipants::with('user')
            ->where('p_event_id', $participant->p_event_id)
            ->paginate(1, ['*'], 'allRegistrationPage');
        $approvedEventParticipant = GocEventParticipants::with('user')
            ->where('p_event_id', $participant->p_event_id)
            ->where('p_approval_status', 'Approved')
            ->where('is_checkedin', 0)
            ->paginate(1, ['*'], 'approvedPage');

        $eventCheckedInParticipant = GocEventParticipants::with('user')
            ->where('p_event_id', $participant->p_event_id)
            ->where('is_checkedin', 1)
            ->paginate(1, ['*'], 'checkedInPage');


        $eventDetails                    = GocEvents::where('event_id', $participant->p_event_id)->first();
        $manageEventAllRegistrationsHtml = view('frontend.Partials.event_partials.manage_event_all_registrations', compact('eventDetails'))->render();
        $allRegistrationsHtml            = view('frontend.Partials.event_partials.all_registrations', compact('eventDetails', 'allRegistration'))->render();
        $approvedRegistrationsHtml       = view('frontend.Partials.event_partials.approved_registrations', compact('eventDetails', 'approvedEventParticipant'))->render();
        $participantsHtml                = view('frontend.Partials.event_partials.participants', compact('eventDetails', 'eventCheckedInParticipant'))->render();

        $emailController = app(EmailController::class);
        $emailController->sendEventEmail($participant['p_email'], $emailSubject, $emailMsg);

        // Return a success response
        return response()->json(['message' => 'Approval status updated successfully', 'status' => $status, 'manageEventAllRegistrationsHtml' => $manageEventAllRegistrationsHtml, 'allRegistrationsHtml' => $allRegistrationsHtml, 'approvedRegistrationsHtml' => $approvedRegistrationsHtml, 'participantsHtml' => $participantsHtml, 'eventDetails' => $eventDetails]);
    }
    public function addParticipant(Request $request)
    {
        // Validate the incoming request data
        $request->validate([
            'eventId' => 'required|integer|exists:goc_events,event_id', // Ensure eventId exists in the goc_events table
        ]);

        $eventId = $request->eventId;
        $userId  = auth()->user()->u_id;

        // Check if the participant already exists for the given event and user
        $existingParticipant = GocEventParticipants::with(['event', 'user'])->where('p_event_id', $eventId)
            ->where('p_user_id', $userId)
            ->first();
        // dd($existingParticipant);
        if ($existingParticipant) {
            if ($existingParticipant->p_is_participant) {
                // If already participating, return with a message
                return response()->json(['message' => 'You have already joined this event.'], 400);
            } else {
                // Update existing record to set p_is_participant to true
                $existingParticipant->p_is_participant = 1;
                $existingParticipant->save();
                $emailController = app(EmailController::class);
                $emailController->sendEventEmail($existingParticipant['p_email'], 'You are now an participant of  event', 'Thank you for choosing Godsownchild. You are Invited to an Event.');
                GocEventsActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Participant Added',
                    'activity_notes' => ucwords(Auth::user()->name) . " Added as a Participant of event " . ucwords($existingParticipant->event->event_title),
                    'id'             => $existingParticipant->p_id,
                    'id_source'      => 'Event Participant',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                return response()->json([
                    'message' => 'Your participation has been reactivated.',
                    'data'    => $existingParticipant,
                    'status'  => 200,
                ]);
            }
        }

        // Prepare the participant data
        $participantData = [
            'p_event_id'       => $eventId,
            'p_user_id'        => $userId,
            'p_f_name'         => auth()->user()->first_name,
            'p_l_name'         => auth()->user()->last_name,
            'p_email'          => auth()->user()->email,
            'p_gender'         => auth()->user()->gender,
            'p_dob'            => auth()->user()->dob,
            'p_is_participant' => 1,
        ];

        // Create a new participant record
        $eventParticipant = GocEventParticipants::create($participantData);
        $emailController  = app(EmailController::class);
        $emailController->sendEventEmail($eventParticipant['p_email'], 'You are now an participant of  event', 'Thank you for choosing Godsownchild. You are Invited to an Event.');

        return response()->json(['message' => 'Participant added successfully.', 'data' => $eventParticipant, 'status' => 200]);
    }

    public function eventDetails($eventId)
    {
        $eventId = Crypt::decryptString($eventId);

        // Fetch the event details along with participants in a single query
        $eventDetails = GocEvents::with(['participants'])
            ->findOrFail($eventId);

        // Fetch the host participant directly
        $hostParticipant = $eventDetails->participants->firstWhere('p_is_host', 1);

        // Initialize the query for hosted events and similar events
        $query = GocEvents::with('participants');

        if ($hostParticipant) {
            $hostUserId = $hostParticipant->p_user_id;

            // Query events by the host user (exclude the current event)
            $eventsByHostQuery = $query
                ->whereHas('participants', function ($query) use ($hostUserId) {
                    $query->where('p_user_id', $hostUserId)
                        ->where('p_is_host', 1);
                })
                ->where('event_id', '!=', $eventDetails->event_id)
                ->limit(8);

            $eventsByHost = $eventsByHostQuery->get();
        } else {
            $eventsByHost = collect();
        }

        // Fetch similar events only if no events by host exist
        $similarEvents = collect();
        if ($eventsByHost->isEmpty()) {
            $similarEvents = GocEvents::where(function ($query) use ($eventDetails) {
                $query->where('event_city', $eventDetails->event_city)
                    ->orWhere('event_state', $eventDetails->event_state)
                    ->orWhere('event_country', $eventDetails->event_country);
            })
                ->where('event_id', '!=', $eventDetails->event_id)
                ->limit(8)
                ->get();
        }

        // Fetch recent 5 events that are happening in the future
        $recentFutureEvents = GocEvents::where('event_start_timing', '>=', now())
            ->orderBy('event_start_timing', 'asc')
            ->limit(5)
            ->get();

        // Fetch related events by type
        $relatedEvents = GocEvents::where('event_type', $eventDetails->event_type)
            ->where('event_id', '!=', $eventDetails->event_id)
            ->limit(8)
            ->get();

        // Fetch infographics only if no related events are found
        $infographics = collect();
        if ($relatedEvents->isEmpty()) {
            $infographics = GocInfoGraphics::limit(8)->get();
        }
        $cart        = [];    // Initialize the cart variable
        $eventInCart = false; // Initialize the productInCart flag

        if (Auth::check()) {
            // Authenticated user: Fetch the cart from the database
            $userId = Auth::user()->u_id;
            $cart   = GocCart::where('user_id', $userId)->get()->map(function ($item) {
                $itemDetails = null;
                if ($item->item_type === 'product') {
                    $itemDetails = GocProduct::with(['galleries', 'brand'])->find($item->item_id);
                } elseif ($item->item_type === 'event') {
                    $itemDetails = GocEvents::find($item->item_id);
                }
                return [
                    'cart_id'      => $item->cart_id,
                    'user_id'      => $item->user_id,
                    'role_id'      => $item->role_id,
                    'module_id'    => $item->module_id,
                    'item_id'      => $item->item_id,
                    'item_type'    => $item->item_type,
                    'quantity'     => $item->quantity,
                    'date'         => $item->date,
                    'time'         => $item->time,
                    'ip'           => $item->ip,
                    'browser'      => $item->browser,
                    'item_details' => $itemDetails, // Include item details if applicable
                ];
            })->toArray();

            // Check if the product is in the user's cart
            $eventInCart = collect($cart)->where('item_id', $eventId)->where('item_type', 'event')->isNotEmpty();
        } else {
            // Unauthenticated user: Fetch the cart from the session
            $cartSession = session()->get('cart', []);
            $cart        = collect($cartSession)->map(function ($item, $key) {
                $itemDetails = null;
                if ($item['item_type'] === 'product') {
                    $itemDetails = GocProduct::with(['galleries', 'brand'])->find($item['item_id']);
                } elseif ($item['item_type'] === 'event') {
                    $itemDetails = GocEvents::find($item['item_id']);
                }
                return [
                    'cart_id'      => null, // No cart ID for session data
                    'user_id'      => null, // No user ID for session data
                    'role_id'      => null, // No role ID for session data
                    'module_id'    => null, // No module ID for session data
                    'item_id'      => $item['item_id'] ?? null,
                    'item_type'    => $item['item_type'] ?? null,
                    'quantity'     => $item['quantity'] ?? 1,
                    'date'         => $item['date'] ?? null,
                    'time'         => $item['time'] ?? null,
                    'ip'           => $item['ip'] ?? null,
                    'browser'      => $item['browser'] ?? null,
                    'item_details' => $itemDetails, // Include item details if applicable
                ];
            })->values()->toArray();

            // Check if the product is in the session cart
            $key         = "{$eventId}_event"; // Construct the cart key
            $eventInCart = isset($cartSession[$key]);
        }

        // Pass everything to the view in a single return
        return view('frontend.pages.events.event-details', compact(
            'eventDetails',
            'hostParticipant',
            'eventsByHost',
            'relatedEvents',
            'similarEvents',
            'infographics',
            'recentFutureEvents', // Include recent 5 future events
            'eventInCart',
            'cart'
        ));
    }

    // Manage Event should be accessible by the hosts

    public function manageEvent($eventId)
    {
        $eventId         = Crypt::decryptString($eventId);
        $eventDetails    = GocEvents::with('participants.user')->findOrFail($eventId);
        $hostParticipant = $eventDetails->participants->where('p_is_host', 1);
        // dd($hostParticipant);
        // Check if the authenticated user is one of the hosts
        if (! $hostParticipant->contains('p_user_id', auth()->id())) {
            // Redirect or abort with a 403 error if the user is not a host
            return view('errors.404');
            // Alternatively, you can use:
            // abort(403, 'Unauthorized access to this event.');
        }

        $eventParticipant = $eventDetails->participants->where('p_is_participant', 1);

        // Count total participants with p_is_participant as 1
        $totalParticipants = $eventParticipant->count();

        $eventInvitesCount = GocEventInvites::where('event_id', $eventId)->count();

        // Count participants where is_invited_participant is true
        // $invitedParticipants = $eventParticipant->filter(function ($participant) {
        //     return $participant->is_invited_participant == true;
        // })->count();
        $allRegistration = GocEventParticipants::with('user')
            ->where('p_event_id', $eventId)
            ->paginate(1, ['*'], 'allRegistrationPage');

        $eventCheckedInParticipant = GocEventParticipants::with('user')
            ->where('p_event_id', $eventId)
            ->where('is_checkedin', 1)
            ->paginate(1, ['*'], 'checkedInPage');

        $approvedEventParticipant = GocEventParticipants::with('user')
            ->where('p_event_id', $eventId)
            ->where('p_approval_status', 'Approved')
            ->where('is_checkedin', 0)
            ->paginate(1, ['*'], 'approvedPage');

        // Pass the event details, host participant, and hosted events to the view
        $eventRating = GocEventReviewAndRating::where('event_id', $eventId)->with('user')->get();
        return view('frontend.pages.events.manage-event', compact('eventDetails', 'hostParticipant', 'eventParticipant', 'totalParticipants', 'eventInvitesCount', 'allRegistration', 'eventCheckedInParticipant', 'approvedEventParticipant', 'eventRating'));
    }
    public function loadMoreParticipants(Request $goc)
    {
        $eventId = $goc->event_id;
        $offset  = $goc->offset;
        $limit   = $goc->limit;
        $filter  = $goc->input('filter', null);

        $eventDetails = GocEvents::with('participants.user')->findOrFail($eventId);

        // Get all participants
        $participants = $eventDetails->participants;

        // Apply filter if provided
        if (! is_null($filter)) {
            $participants = $participants->filter(function ($participant) use ($filter) {
                if ($filter === 'Approved') {
                    return $participant->p_approval_status === 'Approved' && ! $participant->is_checkedin;
                } elseif ($filter === 'Participants') {
                    return $participant->is_checkedin == true;
                }
                return true; // fallback (optional)
            });
        }

        // Paginate the results
        $eventParticipant = $participants->slice($offset, $limit)->values(); // reset keys

        // Return rendered HTML
        $html = view('frontend.Partials.event_partials.registration_rows', compact('eventParticipant', 'eventDetails'))->render();

        return response()->json(['html' => $html]);
    }

    public function inviteHostStatusUpdate(Request $request)
    {
        // Find the host invite by ID
        $hostInvite = GocEventHostInvites::with('event', 'invited_user', 'invited_by_user')->find($request->hId);

        // Update the status
        if ($request->status == "Approved") {
            $newHostInfo = GocEventParticipants::create([
                'p_event_id'         => $hostInvite->h_event_id,
                'p_user_id'          => $hostInvite->h_invited_u_id,
                'p_f_name'           => $hostInvite->invited_user->first_name,
                'p_l_name'           => $hostInvite->invited_user->last_name,
                'p_email'            => $hostInvite->invited_user->email,
                'p_gender'           => $hostInvite->invited_user->gender,
                'p_dob'              => $hostInvite->invited_user->dob,
                'p_is_host'          => true,
                'p_role'             => $hostInvite->h_role,
                'show_host_on_event' => $hostInvite->h_show_host_on_event,
            ]);
            if ($newHostInfo) {
                $hostInvite->h_invited_participant_id = $newHostInfo->p_id;
                GocEventsActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Host Created',
                    'activity_notes' => ucwords(Auth::user()->name) . " approved host invitation for the event " . ucwords($hostInvite->event->event_title),
                    'id'             => $newHostInfo->p_id,
                    'id_source'      => 'Event Participant',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
            }
        }
        $hostInvite->h_invite_status = $request->status;
        $hostInvite->save();
        GocEventsActivityLogs::create([
            'u_id'           => Auth::user()->u_id,
            'role_id'        => Auth::user()->role_id,
            'module_id'      => Auth::user()->module_id,
            'user_name'      => Auth::user()->name,
            'activity_type'  => 'Host Invite Status Update',
            'activity_notes' => ucwords(Auth::user()->name) . " approved host invitation for the event " . ucwords($hostInvite->event->event_title),
            'id'             => $hostInvite->h_id,
            'id_source'      => 'Event Participant',
            'date'           => today_date(),
            'time'           => today_time(),
            'ip'             => get_client_ip(),
            'browser'        => get_client_browser(),
        ]);
        $receivedHostinvites = GocEventHostInvites::where('h_invited_u_id', auth()->user()->u_id)->with('event', 'invited_user', 'invited_by_user')->orderBy('created_at', 'desc')->get();
        $recivedHostHtml     = view('frontend.Partials.event_partials.recieved_host_invites', compact('receivedHostinvites'))->render();

        // Optional: return response
        return response()->json([
            'message'         => 'Invite status updated successfully.',
            'data'            => $hostInvite,
            'approvalStatus'  => $request->status,
            'recivedHostHtml' => $recivedHostHtml,
            'status'          => 200,
        ]);
    }
    public function event_rating_review_post(Request $goc)
    {
        // dd($goc);
        $add_data = GocEventReviewAndRating::create([
            'u_id'        => $goc->user_id,
            'role_id'     => Auth::user()->role_id,
            'module_id'   => Auth::user()->module_id,
            'event_id'    => $goc->event_id,
            'e_rating'    => $goc->star_rating1,
            'e_msg'       => $goc->review_description,
            'create_date' => now_date_and_time(),
            'update_date' => now_date_and_time(),
            'e_ip'        => get_client_ip(),
            'e_browser'   => get_client_browser(),
        ]);
        if ($add_data) {
            $add_event_logs = GocEventsActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Event Review Rating Added',
                'activity_notes' => ucwords(Auth::user()->name) . " event review rating added.",
                'id'             => $add_data->er_id,
                'id_source'      => 'Event Review',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            $add_logs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Event Review Rating Added',
                'activity_notes' => ucwords(Auth::user()->name) . " event review rating added.",
                'id'             => $add_data->er_id,
                'id_source'      => 'Event Review',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            return response()->json([
                'status'  => 200,
                'message' => 'Review Successfully Added',
            ]);
        } else {
            return response()->json([
                'status'  => 400,
                'message' => 'Review Submit Failed',
            ]);
        }
    }
    public function edit_event_rating_review_post(Request $goc)
    {
        // dd($goc);
        $reviewData = GocEventReviewAndRating::where('er_id', $goc->review_id)->get();
        if ($reviewData) {
            $update_review = GocEventReviewAndRating::where('er_id', $goc->review_id)->update([
                'u_id'        => Auth::user()->u_id,
                'role_id'     => Auth::user()->role_id,
                'module_id'   => Auth::user()->module_id,
                'event_id'    => $goc->event_id,
                'e_rating'    => $goc->star_rating1,
                'e_msg'       => $goc->review_description,
                'update_date' => now_date_and_time(),
            ]);
            if ($update_review) {
                $add_event_logs = GocEventsActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Event Review Rating Updated',
                    'activity_notes' => ucwords(Auth::user()->name) . " event review rating updated.",
                    'id'             => $goc->review_id,
                    'id_source'      => 'Event Review',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                $add_logs = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Event Review Rating Updated',
                    'activity_notes' => ucwords(Auth::user()->name) . " event review rating updated.",
                    'id'             => $goc->review_id,
                    'id_source'      => 'Event Review',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                return response()->json([
                    'status'  => 200,
                    'message' => 'Review Successfully Updated',
                ]);
            } else {
                return response()->json([
                    'status'  => 400,
                    'message' => 'Review Updated Failed',
                ]);
            }
        } else {
            return response()->json([
                'status'  => 400,
                'message' => 'Review Updated Failed',
            ]);
        }
    }
    public function event_host_rating_review_post(Request $goc)
    {
        // dd($goc);
        $input = $goc->all();

        $groupedData = [];
        foreach ($input as $key => $value) {
            if (preg_match('/^([a-zA-Z_]+?)(\d*)$/', $key, $matches)) {
                $field = rtrim($matches[1], '_');
                $index = $matches[2] ?: 0;

                $groupedData[$index][$field] = $value;
            }
        }
        foreach ($groupedData as $index => $group) {
            if (! empty($group['host_user_id']) && ! empty($group['star_rating'])) {
                $add_data = GocEventHostReviewAndRating::create([
                    'u_id'        => $group['user_id'],
                    'role_id'     => Auth::user()->role_id,
                    'module_id'   => Auth::user()->module_id,
                    'event_id'    => $group['event_id'],
                    'host_id'     => $group['host_user_id'],
                    'ehr_rating'  => $group['star_rating'],
                    'ehr_msg'     => $group['review_description'] ?? '',
                    'create_date' => now_date_and_time(),
                    'update_date' => now_date_and_time(),
                    'ehr_ip'      => get_client_ip(),
                    'ehr_browser' => get_client_browser(),
                ]);
                if ($add_data) {
                    $add_event_logs = GocEventsActivityLogs::create([
                        'u_id'           => Auth::user()->u_id,
                        'role_id'        => Auth::user()->role_id,
                        'module_id'      => Auth::user()->module_id,
                        'user_name'      => Auth::user()->name,
                        'activity_type'  => 'Event Host Review Rating Added',
                        'activity_notes' => ucwords(Auth::user()->name) . " event host review rating added.",
                        'id'             => $add_data->ehr_id,
                        'id_source'      => 'Event Host Review',
                        'date'           => today_date(),
                        'time'           => today_time(),
                        'ip'             => get_client_ip(),
                        'browser'        => get_client_browser(),
                    ]);
                    $add_logs = GocActivityLogs::create([
                        'u_id'           => Auth::user()->u_id,
                        'role_id'        => Auth::user()->role_id,
                        'module_id'      => Auth::user()->module_id,
                        'user_name'      => Auth::user()->name,
                        'activity_type'  => 'Event Host Review Rating Added',
                        'activity_notes' => ucwords(Auth::user()->name) . " event host review rating added.",
                        'id'             => $add_data->ehr_id,
                        'id_source'      => 'Event Host Review',
                        'date'           => today_date(),
                        'time'           => today_time(),
                        'ip'             => get_client_ip(),
                        'browser'        => get_client_browser(),
                    ]);
                }
            }
        }
        if ($add_data && $add_event_logs && $add_logs) {
            return response()->json([
                'status'  => 200,
                'message' => 'Host Review Successfully Added',
            ]);
        } else {
            return response()->json([
                'status'  => 400,
                'message' => 'Host Review Submit Failed',
            ]);
        }
        // -----------------------------------------------------
        // $add_data = GocEventHostReviewAndRating::create([
        //     'u_id'        => $goc->user_id,
        //     'role_id'     => Auth::user()->role_id,
        //     'module_id'   => Auth::user()->module_id,
        //     'event_id'    => $goc->event_id,
        //     'host_id'     => $goc->host_user_id,
        //     'ehr_rating'  => $goc->star_rating1,
        //     'ehr_msg'     => $goc->review_description,
        //     'create_date' => now_date_and_time(),
        //     'update_date' => now_date_and_time(),
        //     'ehr_ip'      => get_client_ip(),
        //     'ehr_browser' => get_client_browser(),
        // ]);
        // if ($add_data) {
        //     $add_event_logs = GocEventsActivityLogs::create([
        //         'u_id'           => Auth::user()->u_id,
        //         'role_id'        => Auth::user()->role_id,
        //         'module_id'      => Auth::user()->module_id,
        //         'user_name'      => Auth::user()->name,
        //         'activity_type'  => 'Event Host Review Rating Added',
        //         'activity_notes' => ucwords(Auth::user()->name) . " event host review rating added.",
        //         'id'             => $add_data->ehr_id,
        //         'id_source'      => 'Event Host Review',
        //         'date'           => today_date(),
        //         'time'           => today_time(),
        //         'ip'             => get_client_ip(),
        //         'browser'        => get_client_browser(),
        //     ]);
        //     $add_logs = GocActivityLogs::create([
        //         'u_id'           => Auth::user()->u_id,
        //         'role_id'        => Auth::user()->role_id,
        //         'module_id'      => Auth::user()->module_id,
        //         'user_name'      => Auth::user()->name,
        //         'activity_type'  => 'Event Host Review Rating Added',
        //         'activity_notes' => ucwords(Auth::user()->name) . " event host review rating added.",
        //         'id'             => $add_data->ehr_id,
        //         'id_source'      => 'Event Host Review',
        //         'date'           => today_date(),
        //         'time'           => today_time(),
        //         'ip'             => get_client_ip(),
        //         'browser'        => get_client_browser(),
        //     ]);
        //     return response()->json([
        //         'status'  => 200,
        //         'message' => 'Host Review Successfully Added',
        //     ]);
        // } else {
        //     return response()->json([
        //         'status'  => 400,
        //         'message' => 'Host Review Submit Failed',
        //     ]);
        // }
    }
    public function edit_event_host_rating_review_post(Request $goc)
    {
        // dd($goc);
        $input = $goc->all();

        $groupedData = [];
        foreach ($input as $key => $value) {
            if (preg_match('/^([a-zA-Z_]+?)(\d*)$/', $key, $matches)) {
                $field = rtrim($matches[1], '_');
                $index = $matches[2] ?: 0;

                $groupedData[$index][$field] = $value;
            }
        }
        // dd($groupedData);
        $update_data       = false;
        $update_event_logs = false;
        $update_logs       = false;
        foreach ($groupedData as $index => $group) {
            if (! empty($group['host_user_id']) && ! empty($group['star_rating'])) {
                // dd($group);
                if (! empty($group['review_id'])) {
                    $update_data = GocEventHostReviewAndRating::where('ehr_id', $group['review_id'])->update([
                        'u_id'        => $group['user_id'],
                        'role_id'     => Auth::user()->role_id,
                        'module_id'   => Auth::user()->module_id,
                        'event_id'    => $group['event_id'],
                        'host_id'     => $group['host_user_id'],
                        'ehr_rating'  => $group['star_rating'],
                        'ehr_msg'     => $group['review_description'] ?? '',
                        'update_date' => now_date_and_time(),
                        'ehr_ip'      => get_client_ip(),
                        'ehr_browser' => get_client_browser(),
                    ]);
                    if ($update_data) {
                        $update_event_logs = GocEventsActivityLogs::create([
                            'u_id'           => Auth::user()->u_id,
                            'role_id'        => Auth::user()->role_id,
                            'module_id'      => Auth::user()->module_id,
                            'user_name'      => Auth::user()->name,
                            'activity_type'  => 'Event Host Review Rating Edited',
                            'activity_notes' => ucwords(Auth::user()->name) . " event host review rating Edited.",
                            'id'             => $group['review_id'],
                            'id_source'      => 'Event Host Review',
                            'date'           => today_date(),
                            'time'           => today_time(),
                            'ip'             => get_client_ip(),
                            'browser'        => get_client_browser(),
                        ]);
                        $update_logs = GocActivityLogs::create([
                            'u_id'           => Auth::user()->u_id,
                            'role_id'        => Auth::user()->role_id,
                            'module_id'      => Auth::user()->module_id,
                            'user_name'      => Auth::user()->name,
                            'activity_type'  => 'Event Host Review Rating Edited',
                            'activity_notes' => ucwords(Auth::user()->name) . " event host review rating Edited.",
                            'id'             => $group['review_id'],
                            'id_source'      => 'Event Host Review',
                            'date'           => today_date(),
                            'time'           => today_time(),
                            'ip'             => get_client_ip(),
                            'browser'        => get_client_browser(),
                        ]);
                    }
                } else {
                    $update_data = GocEventHostReviewAndRating::create([
                        'u_id'        => $group['user_id'],
                        'role_id'     => Auth::user()->role_id,
                        'module_id'   => Auth::user()->module_id,
                        'event_id'    => $group['event_id'],
                        'host_id'     => $group['host_user_id'],
                        'ehr_rating'  => $group['star_rating'],
                        'ehr_msg'     => $group['review_description'] ?? '',
                        'create_date' => now_date_and_time(),
                        'update_date' => now_date_and_time(),
                        'ehr_ip'      => get_client_ip(),
                        'ehr_browser' => get_client_browser(),
                    ]);
                    if ($update_data) {
                        $update_event_logs = GocEventsActivityLogs::create([
                            'u_id'           => Auth::user()->u_id,
                            'role_id'        => Auth::user()->role_id,
                            'module_id'      => Auth::user()->module_id,
                            'user_name'      => Auth::user()->name,
                            'activity_type'  => 'Event Host Review Rating Added',
                            'activity_notes' => ucwords(Auth::user()->name) . " event host review rating added.",
                            'id'             => $update_data->ehr_id,
                            'id_source'      => 'Event Host Review',
                            'date'           => today_date(),
                            'time'           => today_time(),
                            'ip'             => get_client_ip(),
                            'browser'        => get_client_browser(),
                        ]);
                        $update_logs = GocActivityLogs::create([
                            'u_id'           => Auth::user()->u_id,
                            'role_id'        => Auth::user()->role_id,
                            'module_id'      => Auth::user()->module_id,
                            'user_name'      => Auth::user()->name,
                            'activity_type'  => 'Event Host Review Rating Added',
                            'activity_notes' => ucwords(Auth::user()->name) . " event host review rating added.",
                            'id'             => $update_data->ehr_id,
                            'id_source'      => 'Event Host Review',
                            'date'           => today_date(),
                            'time'           => today_time(),
                            'ip'             => get_client_ip(),
                            'browser'        => get_client_browser(),
                        ]);
                    }
                }
            }
        }
        if ($update_data && $update_event_logs && $update_logs) {
            return response()->json([
                'status'  => 200,
                'message' => 'Host Review Successfully Edited',
            ]);
        } else {
            return response()->json([
                'status'  => 400,
                'message' => 'Host Review Submit Failed',
            ]);
        }
    }
}
