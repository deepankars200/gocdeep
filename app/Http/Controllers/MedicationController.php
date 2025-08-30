<?php

namespace App\Http\Controllers;

use App\Models\GocDependants;
use App\Models\GocHealthRecords;
use App\Models\GocMedicationCollaborater;
use App\Models\GocMedication;
use App\Models\GocMedicationComments;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

class MedicationController extends Controller
{
    public function medication(Request $request)
    {
        $filter = $request->query('filter', 'all'); // Default to 'all'
        $status_filter = $request->query('status_filter', 'Ongoing');
        $sort = $request->query('sort', 'Latest');
        $userId = auth()->user()->u_id;
        $dependants = GocDependants::where('u_id', $userId)->get();

        $healthRecords = GocHealthRecords::where('is_deleted', false)
            ->where(function ($query) use ($userId) {
                $query->where('u_id', $userId)
                    ->orWhereHas('collaboraters', function ($q) use ($userId) {
                        $q->where('hrc_collaborater_id', $userId)
                            ->where('hrc_is_accepted', true);
                    });
            })
            ->with(['userRecord', 'dependantRecord', 'uploadedUser'])
            ->get();

        // Medication query base
        $medicationQuery = GocMedication::where('is_deleted', false);

        // Apply collaboration filter
        if ($filter === 'collaborated') {
            $medicationQuery->whereHas('collaboraters', function ($q) use ($userId) {
                $q->where('mdc_collaborater_id', $userId)
                    ->where('mdc_is_accepted', true);
            });
        } else {
            $medicationQuery->where('u_id', $userId);

            // Specific dependant filtering
            if (Str::startsWith($filter, 'Dependant')) {
                $index = (int) Str::after($filter, 'Dependant') - 1;
                if (isset($dependants[$index])) {
                    $medicationQuery->where('md_for', $dependants[$index]->dependant_id);
                } else {
                    $medications = collect(); // return empty if no dependant matched
                    return view('frontend.pages.medications', compact('healthRecords', 'dependants', 'medications'));
                }
            } else {
                $medicationQuery->where('md_for', $userId);
            }
        }

        // Apply status_filter: Ongoing or Past
        $today = now()->toDateString();
        if ($status_filter === 'Ongoing') {
            $medicationQuery->where(function ($query) use ($today) {
                $query->whereNull('md_end_date')
                    ->orWhere('md_end_date', '>=', $today);
            });
        } elseif ($status_filter === 'Past') {
            $medicationQuery->whereNotNull('md_end_date')
                ->where('md_end_date', '<', $today);
        }

        if ($sort === 'Latest') {
            $medicationQuery = $medicationQuery->orderByDesc('md_start_date');
        }


        $medications = $medicationQuery->with(['userMedication', 'dependantMedication', 'uploadedUser','acceptedCollaboraters.collaborater'])->get();

        return view('frontend.pages.medications', compact('healthRecords', 'dependants', 'medications'));
    }


    public function addMedication(Request $request)
    {
        // dd($request);
        try {
            // Insert into DB
            $mdIsOngoing = $request->md_is_ongoing === 'true' || $request->boolean('md_is_ongoing');

            $newMedication = GocMedication::create([
                'md_hr_id' => $request->md_hr_id ?? null,
                'md_prescribing_doctor' => $request->md_prescribing_doctor ?? null,
                'md_medication_name' => $request->md_medication_name ?? null,
                'md_purpose' => $request->md_purpose ?? null,
                'md_start_date' => $request->md_start_date ?? null,
                'md_is_ongoing' => $mdIsOngoing,
                'md_end_date' => $mdIsOngoing ? null : ($request->md_end_date ?? null), // ← condition applied here
                'md_expected_results' => $request->md_expected_results ?? null,
                'md_side_effect_suggestions' => $request->md_side_effect_suggestions ?? null,
                'md_for' => $request->md_for ?? null,
                'md_for_resource' => $request->md_for_resource ?? null,
                'is_for_self' => $request->has('is_for_self') ? $request->boolean('is_for_self') : null,
                'u_id' => auth()->check() ? auth()->user()->u_id : null,
                'role_id' => auth()->user()->role_id ?? null,
                'module_id' => auth()->user()->module_id ?? null,
                'date' => function_exists('today_date') ? today_date() : now()->toDateString(),
                'time' => function_exists('today_time') ? today_time() : now()->toTimeString(),
                'ip' => function_exists('get_client_ip') ? get_client_ip() : request()->ip(),
                'browser' => function_exists('get_client_browser') ? get_client_browser() : null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);


            return response()->json([
                'status' => true,
                'message' => 'Medication added successfully.'
            ], 200);
        } catch (\Exception $e) {
            // Catch any errors
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong!',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function softDeleteMedications(Request $request, $mdId)
    {
        GocMedication::where('md_id', $mdId)->update(['is_deleted' => true]);
        $userId = auth()->user()->u_id;
        $filter = $request->query('filter', 'all');

        $dependants = GocDependants::where('u_id', $userId)->get();

        if ($filter === 'collaborated') {
            $medications = GocMedication::where('is_deleted', false)
                ->whereHas('collaboraters', function ($q) use ($userId) {
                    $q->where('mdc_collaborater_id', $userId)
                        ->where('mdc_is_accepted', true);
                })
                ->with(['userMedication', 'dependantMedication', 'uploadedUser'])
                ->get();
        } else {
            // For all other filters: fetch based on user's own records
            $medicationQuery = GocMedication::where('is_deleted', false)
                ->where('u_id', $userId);

            // Handle specific dependant filters like "Dependant1", "Dependant2"
            if (Str::startsWith($filter, 'Dependant')) {
                $index = (int) Str::after($filter, 'Dependant') - 1;
                if (isset($dependants[$index])) {
                    $medicationQuery->where('md_for', $dependants[$index]->dependant_id);
                } else {
                    // If dependant index doesn't exist, return empty collection
                    $medications = collect();
                }
            } else {
                // Default case: "all" or unknown filters – fetch user’s own records
                $medicationQuery->where('md_for', $userId);
            }

            $medications = $medications ?? $medicationQuery
                ->with(['userMedication', 'dependantMedication', 'uploadedUser','acceptedCollaboraters.collaborater'])
                ->get();
        }

        $tableHtml = view('frontend.Partials.medications.table_medications', compact('medications'))->render();
        return response()->json(["message" => "Developmental plans deleted successfully", "tableHtml" => $tableHtml]);
    }

    public function dailyActivityCollaboration(Request $request)
    {

        $sort = $request->query('sort', 'Latest');
        $recievedCollaborationsQuery = GocMedicationCollaborater::where('mdc_collaborater_id', auth()->user()->u_id);
        $sentCollaborationsQuery = GocMedicationCollaborater::where('u_id', auth()->user()->u_id);
        if ($sort === 'Latest') {
            $recievedCollaborationsQuery = $recievedCollaborationsQuery->orderByDesc('create_date');
            $sentCollaborationsQuery = $sentCollaborationsQuery->orderByDesc('create_date');
        }
        $recievedCollaborations = $recievedCollaborationsQuery->with(['Medication.userMedication', 'Medication.dependantMedication', 'invitedByUser','Medication.acceptedCollaboraters.collaborater'])->get();
        $sentCollaborations = $sentCollaborationsQuery->with(['Medication.userMedication', 'Medication.dependantMedication', 'collaborater', 'invitedByUser','Medication.acceptedCollaboraters.collaborater'])->get();
        // dd($sentCollaborations);
        return view('frontend.pages.medication-collaboration', compact('recievedCollaborations', 'sentCollaborations'));
    }

    public function medicationCollaboraterSearch(Request $request)
    {
        $query = $request->input('query');
        $mdId = $request->input('mdId');

        // Get all user IDs who are accepted collaborators for this health record
        $acceptedCollaboratorIds = GocMedicationCollaborater::where('mdc_md_id', $mdId)
            ->where('mdc_is_accepted', true)
            ->pluck('mdc_collaborater_id')
            ->toArray();

        $allCollaborater = User::where('email', 'like', '%' . $query . '%')
            ->get()
            ->map(function ($user) use ($acceptedCollaboratorIds, $mdId) {
                $user->is_collaborater = in_array($user->u_id, $acceptedCollaboratorIds);
                $user->md_id = $mdId;
                return $user;
            });

        return response()->json($allCollaborater);
    }

    public function addMedicationCollaborater(Request $request)
    {
        $userId = $request->input('userId');
        $mdId = $request->input('mdId');

        // Check if the collaborator already exists
        $exists = GocMedicationCollaborater::where('mdc_md_id', $mdId)
            ->where('mdc_collaborater_id', $userId)
            ->exists();

        if ($exists) {
            return response()->json([
                'status' => 201,
                'message' => 'User already invited as collaborator'
            ], 200);
        }

        // If not exists, create a new collaborator entry
        GocMedicationCollaborater::create([
            'mdc_md_id' => $mdId,
            'mdc_collaborater_id' => $userId,
            'mdc_is_accepted' => false,
            'mdc_acceptance_status' => 'Pending',
            'u_id' => auth()->user()->u_id, // or null if not logged in
            'role_id' => auth()->user()->role_id ?? null,
            'module_id' => auth()->user()->module_id, // if you send it
            'date' => today_date(),
            'time' => today_time(),
            'ip' => get_client_ip(),
            'browser' => get_client_browser(),
            'create_date' => now(),
            'update_date' => now(),
        ]);

        return response()->json([
            'status' => 200,
            'message' => 'Collaborator added successfully'
        ], 201);
    }


    public function collaborationStatusUpdate(Request $request)
    {
        $mdcId = $request->mdcId;
        $acceptanceStatus = $request->acceptanceStatus;
        if (!$mdcId) {
            return response()->json([
                'message' => 'Collaborater id not found'
            ], 500);
        }

        $medicationCollaborater = GocMedicationCollaborater::find($mdcId);

        if (!$medicationCollaborater) {
            return response()->json([
                'message' => 'Provide a valid collaborater id'
            ], 500);
        }

        if ($acceptanceStatus == "Approved") {
            $medicationCollaborater->mdc_acceptance_status = $acceptanceStatus;
            $medicationCollaborater->mdc_is_accepted = true;
        } else {
            $medicationCollaborater->mdc_acceptance_status = $acceptanceStatus;
            $medicationCollaborater->mdc_is_accepted = false;
        }

        $medicationCollaborater->save();

        $recievedCollaborations = GocMedicationCollaborater::where('mdc_collaborater_id', auth()->user()->u_id)->with(['Medication.userMedication', 'Medication.dependantMedication', 'invitedByUser','Medication.acceptedCollaboraters.collaborater'])->get();
        $sentCollaborations = GocMedicationCollaborater::where('u_id', auth()->user()->u_id)->with(['Medication.userMedication', 'Medication.dependantMedication', 'collaborater', 'invitedByUser','Medication.acceptedCollaboraters.collaborater'])->get();
        $recievedCollaborationsHtml = view('frontend.Partials.medications.collaborations-received-table', compact('recievedCollaborations'))->render();
        return response()->json([
            'message' => 'Collaboration status updated successfully',
            'data' => $medicationCollaborater,
            'recievedCollaborationsHtml' => $recievedCollaborationsHtml
        ], 200);
    }

    private function buildNestedCollaborators($collaborators)
    {
        $byId = [];
        $tree = [];

        foreach ($collaborators as $collaborator) {
            $collaborator->children = [];
            $byId[$collaborator->mdc_id] = $collaborator;
        }

        foreach ($collaborators as $collaborator) {
            $parentId = $collaborator->mdc_collaborater_id;

            if (!empty($parentId) && isset($byId[$parentId])) {
                $byId[$parentId]->children[] = $collaborator;
            } else {
                $tree[] = $collaborator;
            }
        }

        return $tree;
    }

    public function getCollaborationsMedication(Request $request)
    {
        $mdId = $request->mdId;
        $collaborators = GocMedicationCollaborater::where('mdc_md_id', $mdId)->where('mdc_acceptance_status', 'Approved')->with('collaborater')->get();
        // Build a nested structure
        $collaboratorTree = $this->buildNestedCollaborators($collaborators);
        $collaboratorsModalBodyHtml = view('frontend.Partials.health_records.collaborators-modal-body', compact('collaboratorTree'))->render();
        $collaboratorsModalHeaderHtml = view('frontend.Partials.health_records.collaborators-modal-header', compact('collaborators'))->render();
        return response()->json(["message" => "Developmental Plan collaboraters fetched successfully", "collaboratorsModalBodyHtml" => $collaboratorsModalBodyHtml, "collaboratorsModalHeaderHtml" => $collaboratorsModalHeaderHtml]);
    }

    public function getMedicationComments(string $mdId)
    {
        $mdId = Crypt::decryptString($mdId);

        $collaboraterCount = GocMedicationCollaborater::where('mdc_md_id', $mdId)->where('mdc_acceptance_status', 'Approved')->count();

        // Get all comments for this health record, eager load user and repliedTo
        $allComments = GocMedicationComments::where('md_id', $mdId)
            ->with(['user', 'repliedTo.user'])
            ->get();

        // Group comments by their parent ID
        $grouped = $allComments->groupBy('mdcmt_parent_id');

        // Parent comments (main thread starters)
        $parentComments = $grouped->get(null, collect());

        // Attach replies to each parent comment
        $structuredComments = $parentComments->map(function ($comment) use ($grouped) {
            // Replies where mdcmt_parent_id == this comment's ID
            $comment->replies = $grouped->get($comment->mdcmt_id, collect());
            return $comment;
        });
        // Pass to view
        $commentsHtml = view('frontend.Partials.medications.comments-body', [
            'comments' => $structuredComments,
        ])->render();

        return response()->json([
            'message' => 'Comments loaded successfully',
            'commentsHtml' => $commentsHtml,
            'collaboraterCount' => $collaboraterCount
        ], 200);
    }


    public function addMedicationComments(Request $request, string $mdId)
    {
        $mdId = Crypt::decryptString($mdId);
        $replyToId = $request->reply_to_id ? Crypt::decryptString($request->reply_to_id) : null;
        $parentCommentId = $request->parent_id ? Crypt::decryptString($request->parent_id) : null;
        $md_comment = GocMedicationComments::create([
            'md_id' => $mdId,
            'mdcmt_parent_id' => $parentCommentId,
            'mdcmt_replied_to_id' => $replyToId,
            'u_id'         => Auth::user()->u_id,
            'role_id'      => Auth::user()->role_id,
            'module_id'    => Auth::user()->module_id,
            'mdcmt_desc'     => $request->mdcmt_desc,
            'mdcmt_date'     => today_date(),
            'mdcmt_time'     => today_time(),
            'mdcmt_ip'       => get_client_ip(),
            'mdcmt_browser'  => get_client_browser(),
        ]);
        if ($md_comment) {
            $collaboraterCount = GocMedicationCollaborater::where('mdc_md_id', $mdId)->where('mdc_acceptance_status', 'Approved')->count();

            // Get all comments for this developmental plan, eager load user and repliedTo
            $allComments = GocMedicationComments::where('md_id', $mdId)
                ->with(['user', 'repliedTo.user'])
                ->get();

            // Group comments by their parent ID
            $grouped = $allComments->groupBy('mdcmt_parent_id');

            // Parent comments (main thread starters)
            $parentComments = $grouped->get(null, collect());

            // Attach replies to each parent comment
            $structuredComments = $parentComments->map(function ($comment) use ($grouped) {
                // Replies where mdcmt_parent_id == this comment's ID
                $comment->replies = $grouped->get($comment->mdcmt_id, collect());
                return $comment;
            });
            // Pass to view
            $commentsHtml = view('frontend.Partials.medications.comments-body', [
                'comments' => $structuredComments,
            ])->render();
            return response()->json([
                'status' => 200,
                'commentsHtml' => $commentsHtml,
                'collaboraterCount' => $collaboraterCount
            ]);
        } else {
            return response()->json([
                'status' => 400,
            ]);
        }
    }
}
