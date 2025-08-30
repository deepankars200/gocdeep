<?php

namespace App\Http\Controllers;

use App\Models\GocActivityLogs;
use App\Models\GocDependants;
use App\Models\GocHealthRecordCollaborater;
use App\Models\GocHealthRecords;
use App\Models\GocHealthRecordsComments;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

class HealthCareRecordsController extends Controller
{
    public function healthCareRecords(Request $request)
    {
        $filter = $request->query('filter', 'all'); // Default to 'all'
        $sort = $request->query('sort', 'Latest'); // Default to 'Latest'
        $userId = auth()->user()->u_id;
        $dependants = GocDependants::where('u_id', $userId)->get();

        if ($filter === 'collaborated') {
            // Fetch only collaborated health records
            $healthQuery = GocHealthRecords::where('is_deleted', false)
                ->whereHas('collaboraters', function ($q) use ($userId) {
                    $q->where('hrc_collaborater_id', $userId)
                        ->where('hrc_is_accepted', true);
                });
        } else {
            // For all other filters: fetch based on user's own records
            $healthQuery = GocHealthRecords::where('is_deleted', false)
                ->where('u_id', $userId);

            // Handle specific dependant filters like "Dependant1", "Dependant2"
            if (Str::startsWith($filter, 'Dependant')) {
                $index = (int) Str::after($filter, 'Dependant') - 1;
                if (isset($dependants[$index])) {
                    $healthQuery->where('hr_for', $dependants[$index]->dependant_id);
                } else {
                    // If dependant index doesn't exist, return empty collection
                    $healthRecords = collect();
                    return view('frontend.pages.health-care-records', compact('healthRecords', 'dependants'));
                }
            } else {
                // Default case: "all" or unknown filters – fetch user’s own records
                $healthQuery->where('hr_for', $userId);
            }
        }

        // ✅ Apply sort
        if ($sort === 'Latest') {
            $healthQuery->orderByDesc('created_at'); // Change this to your date column
        }

        // ✅ Final execution
        $healthRecords = $healthQuery
            ->with(['userRecord', 'dependantRecord', 'uploadedUser', 'acceptedCollaboraters.collaborater'])
            ->get();

        return view('frontend.pages.health-care-records', compact('healthRecords', 'dependants'));
    }


    public function addHealthCareRecords(Request $request)
    {
        try {
            // Handle file upload if present
            $fileName = null;

            if ($request->hasFile('hr_file')) {
                $file = $request->file('hr_file');
                $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('assets/health_records_file'), $fileName);
            } else {
                return response()->json(['message' => 'No file found'], 403);
            }
            // Insert into DB
            $newHealtRecord = GocHealthRecords::create([
                'hr_title' => $request->hr_title,
                'hr_for' => $request->hr_for,
                'hr_for_resource' => $request->hr_for_resource, // if exists
                'hr_type' => $request->hr_type,
                'hr_comments' => $request->hr_comments,
                'hr_file' => $fileName,
                'u_id' => auth()->user()->u_id, // or null if not logged in
                'role_id' => auth()->user()->role_id ?? null,
                'module_id' => auth()->user()->module_id, // if you send it
                'date' => today_date(),
                'time' => today_time(),
                'ip' => get_client_ip(),
                'browser' => get_client_browser(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Health record added successfully.'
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

    public function updateHealthCareRecords(Request $request)
    {
        try {
            $request->validate([
                'hr_title' => 'required|string|max:255',
                'hr_file' => 'nullable|file|max:4096', // Optional file, max 4MB
            ]);

            $record = GocHealthRecords::findOrFail($request->hrId);

            // If a new file is uploaded
            if ($request->hasFile('hr_file')) {
                // Optionally delete the old file
                if ($record->hr_file && file_exists(public_path('assets/health_records_file/' . $record->hr_file))) {
                    unlink(public_path('assets/health_records_file/' . $record->hr_file));
                }

                // Save new file
                $file = $request->file('hr_file');
                $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('assets/health_records_file'), $fileName);
                $record->hr_file = $fileName;
            }

            // Update other fields
            $record->hr_title = $request->hr_title;
            $record->hr_for = $request->hr_for;
            $record->hr_for_resource = $request->hr_for_resource;
            $record->hr_type = $request->hr_type;
            $record->hr_comments = $request->hr_comments;
            $record->updated_at = now();
            $record->save();

            return response()->json([
                'status' => true,
                'message' => 'Health record updated successfully.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Update failed!',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function softDeleteHealthRecords(Request $request, $hrId)
    {
        GocHealthRecords::where('hr_id', $hrId)->update(['is_deleted' => true]);
        $userId = auth()->user()->u_id;
        $filter = $request->query('filter', 'all');

        $dependants = GocDependants::where('u_id', $userId)->get();

        if ($filter === 'collaborated') {
            $healthRecords = GocHealthRecords::where('is_deleted', false)
                ->whereHas('collaboraters', function ($q) use ($userId) {
                    $q->where('hrc_collaborater_id', $userId)
                        ->where('hrc_is_accepted', true);
                })
                ->with(['userRecord', 'dependantRecord', 'uploadedUser'])
                ->get();
        } else {
            $healthQuery = GocHealthRecords::where('is_deleted', false)
                ->where('u_id', $userId);

            if (Str::startsWith($filter, 'Dependant')) {
                $index = (int) Str::after($filter, 'Dependant') - 1;
                if (isset($dependants[$index])) {
                    $healthQuery->where('hr_for', $dependants[$index]->dependant_id);
                } else {
                    $healthRecords = collect();
                }
            } else {
                $healthQuery->where('hr_for', $userId);
            }

            $healthRecords = $healthRecords ?? $healthQuery
                ->with(['userRecord', 'dependantRecord', 'uploadedUser', 'acceptedCollaboraters.collaborater'])
                ->get();
        }

        $tableHtml = view('frontend.Partials.health_records.table_health_records', compact('healthRecords'))->render();

        return response()->json([
            "message" => "Health record deleted successfully",
            "tableHtml" => $tableHtml
        ]);
    }



    public function healthRecordCollaboraterSearch(Request $request)
    {
        $query = $request->input('query');
        $hrId = $request->input('hrId');

        // Get all user IDs who are accepted collaborators for this health record
        $acceptedCollaboratorIds = GocHealthRecordCollaborater::where('hrc_hr_id', $hrId)
            ->where('hrc_is_accepted', true)
            ->pluck('hrc_collaborater_id')
            ->toArray();

        $allCollaborater = User::where('email', 'like', '%' . $query . '%')
            ->get()
            ->map(function ($user) use ($acceptedCollaboratorIds, $hrId) {
                $user->is_collaborater = in_array($user->u_id, $acceptedCollaboratorIds);
                $user->hr_id = $hrId;
                return $user;
            });

        return response()->json($allCollaborater);
    }

    public function addHealthRecordCollaborater(Request $request)
    {
        $userId = $request->input('userId');
        $hrId = $request->input('hrId');

        // Check if the collaborator already exists
        $exists = GocHealthRecordCollaborater::where('hrc_hr_id', $hrId)
            ->where('hrc_collaborater_id', $userId)
            ->exists();

        if ($exists) {
            return response()->json([
                'status' => 201,
                'message' => 'User already invited as collaborator'
            ], 200);
        }

        // If not exists, create a new collaborator entry
        GocHealthRecordCollaborater::create([
            'hrc_hr_id' => $hrId,
            'hrc_collaborater_id' => $userId,
            'hrc_is_accepted' => false,
            'hrc_acceptance_status' => 'Pending',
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

    private function buildNestedCollaborators($collaborators)
    {
        $byId = [];
        $tree = [];

        foreach ($collaborators as $collaborator) {
            $collaborator->children = [];
            $byId[$collaborator->hrc_id] = $collaborator;
        }

        foreach ($collaborators as $collaborator) {
            $parentId = $collaborator->hrc_collaborater_id;

            if (!empty($parentId) && isset($byId[$parentId])) {
                $byId[$parentId]->children[] = $collaborator;
            } else {
                $tree[] = $collaborator;
            }
        }

        return $tree;
    }


    public function getCollaborations(Request $request)
    {
        $hrId = $request->hrId;
        $collaborators = GocHealthRecordCollaborater::where('hrc_hr_id', $hrId)->where('hrc_acceptance_status', 'Approved')->with('collaborater')->get();
        // Build a nested structure
        $collaboratorTree = $this->buildNestedCollaborators($collaborators);
        $collaboratorsModalBodyHtml = view('frontend.Partials.health_records.collaborators-modal-body', compact('collaboratorTree'))->render();
        $collaboratorsModalHeaderHtml = view('frontend.Partials.health_records.collaborators-modal-header', compact('collaborators'))->render();
        return response()->json(["message" => "Health record collaboraters fetched successfully", "collaboratorsModalBodyHtml" => $collaboratorsModalBodyHtml, "collaboratorsModalHeaderHtml" => $collaboratorsModalHeaderHtml]);
    }

    public function findHealthRecordById(Request $request)
    {
        $hrId = $request->input('hrId');

        $healthRecord = GocHealthRecords::with(['userRecord', 'dependantRecord', 'uploadedUser'])->find($hrId); // even simpler


        // Get dependants for the current user (assuming auth user)
        $dependants = GocDependants::where('u_id', auth()->user()->u_id)->get();
        // Pass both variables to the view
        $healthRecordHtml = view('frontend.Partials.health_records.edit_health_record', compact('healthRecord', 'dependants'))->render();

        return response()->json([
            'status' => 200,
            'message' => 'Record Found Successfully',
            'healthRecordHtml' => $healthRecordHtml,
            'fileName' => asset('assets/health_records_file/' . $healthRecord->hr_file)
        ], 201);
    }


    public function trackCollaborations()
    {
        $recievedCollaborations = GocHealthRecordCollaborater::where('hrc_collaborater_id', auth()->user()->u_id)->with(['healthRecord.userRecord', 'healthRecord.dependantRecord', 'invitedByUser', 'healthRecord.acceptedCollaboraters.collaborater'])->get();
        $sentCollaborations = GocHealthRecordCollaborater::where('u_id', auth()->user()->u_id)->with(['healthRecord.userRecord', 'healthRecord.dependantRecord', 'collaborater', 'invitedByUser', 'healthRecord.acceptedCollaboraters.collaborater'])->get();
        // dd($sentCollaborations);
        return view('frontend.pages.track-collaborations', compact('recievedCollaborations', 'sentCollaborations'));
    }
    public function collaborationStatusUpdate(Request $request)
    {
        $hrcId = $request->hrcId;
        $acceptanceStatus = $request->acceptanceStatus;
        if (!$hrcId) {
            return response()->json([
                'message' => 'Collaborater id not found'
            ], 500);
        }

        $healthRecordCollaborater = GocHealthRecordCollaborater::find($hrcId);

        if (!$healthRecordCollaborater) {
            return response()->json([
                'message' => 'Provide a valid collaborater id'
            ], 500);
        }

        if ($acceptanceStatus == "Approved") {
            $healthRecordCollaborater->hrc_acceptance_status = $acceptanceStatus;
            $healthRecordCollaborater->hrc_is_accepted = true;
        } else {
            $healthRecordCollaborater->hrc_acceptance_status = $acceptanceStatus;
            $healthRecordCollaborater->hrc_is_accepted = false;
        }

        $healthRecordCollaborater->save();

        $recievedCollaborations = GocHealthRecordCollaborater::where('hrc_collaborater_id', auth()->user()->u_id)->with(['healthRecord.userRecord', 'healthRecord.dependantRecord', 'invitedByUser', 'healthRecord.acceptedCollaboraters.collaborater'])->get();
        $sentCollaborations = GocHealthRecordCollaborater::where('u_id', auth()->user()->u_id)->with(['healthRecord.userRecord', 'healthRecord.dependantRecord', 'collaborater', 'invitedByUser', 'healthRecord.acceptedCollaboraters.collaborater'])->get();
        $recievedCollaborationsHtml = view('frontend.Partials.health_records.collaborations-received-table', compact('recievedCollaborations'))->render();
        return response()->json([
            'message' => 'Collaboration status updated successfully',
            'data' => $healthRecordCollaborater,
            'recievedCollaborationsHtml' => $recievedCollaborationsHtml
        ], 200);
    }

    public function getHealthRecordComments(string $hrId)
    {
        $hrId = Crypt::decryptString($hrId);

        $collaboraterCount = GocHealthRecordCollaborater::where('hrc_hr_id', $hrId)->where('hrc_acceptance_status', 'Approved')->count();

        // Get all comments for this health record, eager load user and repliedTo
        $allComments = GocHealthRecordsComments::where('hr_id', $hrId)
            ->with(['user', 'repliedTo.user'])
            ->get();

        // Group comments by their parent ID
        $grouped = $allComments->groupBy('hrcmt_parent_id');

        // Parent comments (main thread starters)
        $parentComments = $grouped->get(null, collect());

        // Attach replies to each parent comment
        $structuredComments = $parentComments->map(function ($comment) use ($grouped) {
            // Replies where hrcmt_parent_id == this comment's ID
            $comment->replies = $grouped->get($comment->hrcmt_id, collect());
            return $comment;
        });
        // Pass to view
        $commentsHtml = view('frontend.Partials.health_records.comments-body', [
            'comments' => $structuredComments,
        ])->render();

        return response()->json([
            'message' => 'Comments loaded successfully',
            'commentsHtml' => $commentsHtml,
            'collaboraterCount' => $collaboraterCount
        ], 200);
    }


    public function addHealthRecordComments(Request $request, string $hrId)
    {
        $hrId = Crypt::decryptString($hrId);
        $replyToId = $request->reply_to_id ? Crypt::decryptString($request->reply_to_id) : null;
        $parentCommentId = $request->parent_id ? Crypt::decryptString($request->parent_id) : null;
        $hr_comment = GocHealthRecordsComments::create([
            'hr_id' => $hrId,
            'hrcmt_parent_id' => $parentCommentId,
            'hrcmt_replied_to_id' => $replyToId,
            'u_id'         => Auth::user()->u_id,
            'role_id'      => Auth::user()->role_id,
            'module_id'    => Auth::user()->module_id,
            'hrcmt_desc'     => $request->hrcmt_desc,
            'hrcmt_date'     => today_date(),
            'hrcmt_time'     => today_time(),
            'hrcmt_ip'       => get_client_ip(),
            'hrcmt_browser'  => get_client_browser(),
        ]);
        if ($hr_comment) {
            $collaboraterCount = GocHealthRecordCollaborater::where('hrc_hr_id', $hrId)->where('hrc_acceptance_status', 'Approved')->count();

            // Get all comments for this health record, eager load user and repliedTo
            $allComments = GocHealthRecordsComments::where('hr_id', $hrId)
                ->with(['user', 'repliedTo.user'])
                ->get();

            // Group comments by their parent ID
            $grouped = $allComments->groupBy('hrcmt_parent_id');

            // Parent comments (main thread starters)
            $parentComments = $grouped->get(null, collect());

            // Attach replies to each parent comment
            $structuredComments = $parentComments->map(function ($comment) use ($grouped) {
                // Replies where hrcmt_parent_id == this comment's ID
                $comment->replies = $grouped->get($comment->hrcmt_id, collect());
                return $comment;
            });
            // Pass to view
            $commentsHtml = view('frontend.Partials.health_records.comments-body', [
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
