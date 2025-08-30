<?php

namespace App\Http\Controllers;

use App\Models\GocActivityLogs;
use App\Models\GocDependants;
use App\Models\GocDevelopmentalPlanCollaborater;
use App\Models\GocDevelopmentalPlans;
use App\Models\GocDevelopmentalPlansComments;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;


class DevelopmentalPlansController extends Controller
{
    public function development_adl_goals(Request $request)
    {
        $filter = $request->query('filter', 'all'); // Default to 'all'
        $userId = auth()->user()->u_id;
        $dependants = GocDependants::where('u_id', $userId)->get();

        if ($filter === 'collaborated') {
            // Fetch only collaborated health records
            $developmentalPlans = GocdevelopmentalPlans::where('is_deleted', false)
                ->whereHas('collaboraters', function ($q) use ($userId) {
                    $q->where('dpc_collaborater_id', $userId)
                        ->where('dpc_is_accepted', true);
                })
                ->with(['userPlan', 'dependantPlan', 'uploadedUser'])
                ->get();
        } else {
            // For all other filters: fetch based on user's own records
            $developmentQuery = GocDevelopmentalPlans::where('is_deleted', false)
                ->where('u_id', $userId);

            // Handle specific dependant filters like "Dependant1", "Dependant2"
            if (Str::startsWith($filter, 'Dependant')) {
                $index = (int) Str::after($filter, 'Dependant') - 1;
                if (isset($dependants[$index])) {
                    $developmentQuery->where('dp_for', $dependants[$index]->dependant_id);
                } else {
                    // If dependant index doesn't exist, return empty collection
                    $developmentalPlans = collect();
                }
            } else {
                // Default case: "all" or unknown filters – fetch user’s own records
                $developmentQuery->where('dp_for', $userId);
            }

            $developmentalPlans = $developmentalPlans ?? $developmentQuery
                ->with(['userPlan', 'dependantPlan', 'uploadedUser','acceptedCollaboraters.collaborater'])
                ->get();
        }
        return view('frontend.pages.development-adl-goals', compact('dependants', 'developmentalPlans'));
    }

    public function addDevelopmentalPlans(Request $request)
    {
        try {
            // Insert into DB
            $newHealtRecord = GocDevelopmentalPlans::create([
                'dp_type' => $request->dp_type,
                'dp_adl_categroy' => $request->dp_adl_categroy,
                'dp_adl_list' => $request->dp_adl_list,
                'dp_others' => $request->dp_others,
                'dp_activities_planned' => $request->dp_activities_planned,
                'dp_comments' => $request->dp_comments,
                'dp_tracking_frequency' => $request->dp_tracking_frequency,
                'dp_current_status' => $request->dp_current_status,
                'dp_for' => $request->dp_for,
                'dp_for_resource' => $request->dp_for_resource, // if exists
                'is_for_self' => $request->boolean('is_for_self'),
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
                'message' => 'Devlopmental Plan added successfully.'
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

    public function softDeleteDevelopmentalPlans(Request $request, $dpId)
    {
        GocDevelopMentalPlans::where('dp_id', $dpId)->update(['is_deleted' => true]);
        $userId = auth()->user()->u_id;
        $filter = $request->query('filter', 'all');

        $dependants = GocDependants::where('u_id', $userId)->get();

        if ($filter === 'collaborated') {
            $developmentalPlans = GocDevelopmentalPlans::where('is_deleted', false)
                ->whereHas('collaboraters', function ($q) use ($userId) {
                    $q->where('dpc_collaborater_id', $userId)
                        ->where('dpc_is_accepted', true);
                })
                ->with(['userPlan', 'dependantPlan', 'uploadedUser'])
                ->get();
        } else {
            // For all other filters: fetch based on user's own records
            $developmentQuery = GocDevelopmentalPlans::where('is_deleted', false)
                ->where('u_id', $userId);

            // Handle specific dependant filters like "Dependant1", "Dependant2"
            if (Str::startsWith($filter, 'Dependant')) {
                $index = (int) Str::after($filter, 'Dependant') - 1;
                if (isset($dependants[$index])) {
                    $developmentQuery->where('dp_for', $dependants[$index]->dependant_id);
                } else {
                    // If dependant index doesn't exist, return empty collection
                    $developmentalPlans = collect();
                }
            } else {
                // Default case: "all" or unknown filters – fetch user’s own records
                $developmentQuery->where('dp_for', $userId);
            }

            $developmentalPlans = $developmentalPlans ?? $developmentQuery
                ->with(['userPlan', 'dependantPlan', 'uploadedUser','acceptedCollaboraters.collaborater'])
                ->get();
        }

        $tableHtml = view('frontend.Partials.developmental_plans.table_developmental_plans', compact('developmentalPlans'))->render();
        return response()->json(["message" => "Developmental plans deleted successfully", "tableHtml" => $tableHtml]);
    }

    public function findDevelopmentalPlanById(Request $request)
    {
        $dpId = $request->input('dpId');

        $developmentalPlan = GocDevelopmentalPlans::with(['userPlan', 'dependantPlan', 'uploadedUser'])->find($dpId); // even simpler


        // Get dependants for the current user (assuming auth user)
        $dependants = GocDependants::where('u_id', auth()->user()->u_id)->get();
        // Pass both variables to the view
        $developmentalPlanHtml = view('frontend.Partials.developmental_plans.edit_developmental_plan', compact('developmentalPlan', 'dependants'))->render();

        return response()->json([
            'status' => 200,
            'message' => 'Record Found Successfully',
            'developmentalPlanHtml' => $developmentalPlanHtml,
            'editCategory' => $developmentalPlan->dp_adl_categroy,
            'editSkill' => $developmentalPlan->dp_adl_list,
        ], 201);
    }

    public function updateDevelopmentalPlans(Request $request)
    {

        try {
            // Decrypt the primary key
            $decryptedId = Crypt::decryptString($request->dp_id);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            return response()->json(['error' => 'Invalid or corrupted ID.'], 400);
        }

        $plan = GocDevelopmentalPlans::find($decryptedId);

        // Fields to ignore during update
        $excludedFields = [
            'dp_id',
            'dp_for',
            'dp_for_resource',
            'is_for_self',
            'u_id',
            'role_id',
            'module_id',
            'date',
            'time',
            'ip',
            'browser',
            'created_at',
            'is_deleted',
        ];

        $updated = false;

        foreach ($request->all() as $key => $value) {
            if (!in_array($key, $excludedFields) && $plan->$key !== $value) {
                $plan->$key = $value;
                $updated = true;
            }
        }

        if ($updated) {
            $plan->save();
            return response()->json(['message' => 'Developmental Plan updated successfully.']);
        }

        return response()->json(['message' => 'No changes detected.'], 200);
    }


    public function developmentalPlanCollaboraterSearch(Request $request)
    {
        $query = $request->input('query');
        $dpId = $request->input('dpId');

        // Get all user IDs who are accepted collaborators for this health record
        $acceptedCollaboratorIds = GocDevelopmentalPlanCollaborater::where('dpc_dp_id', $dpId)
            ->where('dpc_is_accepted', true)
            ->pluck('dpc_collaborater_id')
            ->toArray();

        $allCollaborater = User::where('email', 'like', '%' . $query . '%')
            ->get()
            ->map(function ($user) use ($acceptedCollaboratorIds, $dpId) {
                $user->is_collaborater = in_array($user->u_id, $acceptedCollaboratorIds);
                $user->dp_id = $dpId;
                return $user;
            });

        return response()->json($allCollaborater);
    }

    public function addDevelopmentalPlanCollaborater(Request $request)
    {
        $userId = $request->input('userId');
        $dpId = $request->input('dpId');

        // Check if the collaborator already exists
        $exists = GocDevelopmentalPlanCollaborater::where('dpc_dp_id', $dpId)
            ->where('dpc_collaborater_id', $userId)
            ->exists();

        if ($exists) {
            return response()->json([
                'status' => 201,
                'message' => 'User already invited as collaborator'
            ], 200);
        }

        // If not exists, create a new collaborator entry
        GocDevelopmentalPlanCollaborater::create([
            'dpc_dp_id' => $dpId,
            'dpc_collaborater_id' => $userId,
            'dpc_is_accepted' => false,
            'dpc_acceptance_status' => 'Pending',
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

    // collaborations
    public function developmentalCollaborations()
    {
        $recievedCollaborations = GocDevelopmentalPlanCollaborater::where('dpc_collaborater_id', auth()->user()->u_id)->with(['developmentalPlan.userPlan', 'developmentalPlan.dependantPlan', 'invitedByUser','developmentalPlan.acceptedCollaboraters.collaborater'])->get();
        $sentCollaborations = GocDevelopmentalPlanCollaborater::where('u_id', auth()->user()->u_id)->with(['developmentalPlan.userPlan', 'developmentalPlan.dependantPlan', 'collaborater', 'invitedByUser','developmentalPlan.acceptedCollaboraters.collaborater'])->get();
        // dd($sentCollaborations);
        return view('frontend.pages.developmental-collaboration', compact('recievedCollaborations', 'sentCollaborations'));
    }

    public function collaborationStatusUpdate(Request $request)
    {
        $dpcId = $request->dpcId;
        $acceptanceStatus = $request->acceptanceStatus;
        if (!$dpcId) {
            return response()->json([
                'message' => 'Collaborater id not found'
            ], 500);
        }

        $developmentalPlanCollaborater = GocDevelopmentalPlanCollaborater::find($dpcId);

        if (!$developmentalPlanCollaborater) {
            return response()->json([
                'message' => 'Provide a valid collaborater id'
            ], 500);
        }

        if ($acceptanceStatus == "Approved") {
            $developmentalPlanCollaborater->dpc_acceptance_status = $acceptanceStatus;
            $developmentalPlanCollaborater->dpc_is_accepted = true;
        } else {
            $developmentalPlanCollaborater->dpc_acceptance_status = $acceptanceStatus;
            $developmentalPlanCollaborater->dpc_is_accepted = false;
        }

        $developmentalPlanCollaborater->save();

        $recievedCollaborations = GocDevelopmentalPlanCollaborater::where('dpc_collaborater_id', auth()->user()->u_id)->with(['developmentalPlan.userPlan', 'developmentalPlan.dependantPlan','invitedByUser','developmentalPlan.acceptedCollaboraters.collaborater'])->get();
        $sentCollaborations = GocDevelopmentalPlanCollaborater::where('u_id', auth()->user()->u_id)->with(['developmentalPlan.userPlan', 'developmentalPlan.dependantPlan', 'collaborater', 'invitedByUser','developmentalPlan.acceptedCollaboraters.collaborater'])->get();
        $recievedCollaborationsHtml = view('frontend.Partials.developmental_plans.collaborations-received-table', compact('recievedCollaborations'))->render();
        return response()->json([
            'message' => 'Collaboration status updated successfully',
            'data' => $developmentalPlanCollaborater,
            'recievedCollaborationsHtml' => $recievedCollaborationsHtml
        ], 200);
    }

    private function buildNestedCollaborators($collaborators)
    {
        $byId = [];
        $tree = [];

        foreach ($collaborators as $collaborator) {
            $collaborator->children = [];
            $byId[$collaborator->dpc_id] = $collaborator;
        }

        foreach ($collaborators as $collaborator) {
            $parentId = $collaborator->dpc_collaborater_id;

            if (!empty($parentId) && isset($byId[$parentId])) {
                $byId[$parentId]->children[] = $collaborator;
            } else {
                $tree[] = $collaborator;
            }
        }

        return $tree;
    }

    public function getCollaborationsDevelopmentalPlans(Request $request)
    {
        $dpId = $request->dpId;
        $collaborators = GocDevelopmentalPlanCollaborater::where('dpc_dp_id', $dpId)->where('dpc_acceptance_status', 'Approved')->with('collaborater')->get();
        // Build a nested structure
        $collaboratorTree = $this->buildNestedCollaborators($collaborators);
        $collaboratorsModalBodyHtml = view('frontend.Partials.health_records.collaborators-modal-body', compact('collaboratorTree'))->render();
        $collaboratorsModalHeaderHtml = view('frontend.Partials.health_records.collaborators-modal-header', compact('collaborators'))->render();
        return response()->json(["message" => "Developmental Plan collaboraters fetched successfully", "collaboratorsModalBodyHtml" => $collaboratorsModalBodyHtml, "collaboratorsModalHeaderHtml" => $collaboratorsModalHeaderHtml]);
    }

    public function getDevelopmentalPlanComments(string $dpId)
    {
        $dpId = Crypt::decryptString($dpId);

        $collaboraterCount = GocDevelopmentalPlanCollaborater::where('dpc_dp_id', $dpId)->where('dpc_acceptance_status', 'Approved')->count();

        // Get all comments for this health record, eager load user and repliedTo
        $allComments = GocDevelopmentalPlansComments::where('dp_id', $dpId)
            ->with(['user', 'repliedTo.user'])
            ->get();

        // Group comments by their parent ID
        $grouped = $allComments->groupBy('dpcmt_parent_id');

        // Parent comments (main thread starters)
        $parentComments = $grouped->get(null, collect());

        // Attach replies to each parent comment
        $structuredComments = $parentComments->map(function ($comment) use ($grouped) {
            // Replies where dpcmt_parent_id == this comment's ID
            $comment->replies = $grouped->get($comment->dpcmt_id, collect());
            return $comment;
        });
        // Pass to view
        $commentsHtml = view('frontend.Partials.developmental_plans.comments-body', [
            'comments' => $structuredComments,
        ])->render();

        return response()->json([
            'message' => 'Comments loaded successfully',
            'commentsHtml' => $commentsHtml,
            'collaboraterCount' => $collaboraterCount
        ], 200);
    }


    public function addDevelopmentalPlanComments(Request $request, string $dpId)
    {
        $dpId = Crypt::decryptString($dpId);
        $replyToId = $request->reply_to_id ? Crypt::decryptString($request->reply_to_id) : null;
        $parentCommentId = $request->parent_id ? Crypt::decryptString($request->parent_id) : null;
        $dp_comment = GocDevelopmentalPlansComments::create([
            'dp_id' => $dpId,
            'dpcmt_parent_id' => $parentCommentId,
            'dpcmt_replied_to_id' => $replyToId,
            'u_id'         => Auth::user()->u_id,
            'role_id'      => Auth::user()->role_id,
            'module_id'    => Auth::user()->module_id,
            'dpcmt_desc'     => $request->dpcmt_desc,
            'dpcmt_date'     => today_date(),
            'dpcmt_time'     => today_time(),
            'dpcmt_ip'       => get_client_ip(),
            'dpcmt_browser'  => get_client_browser(),
        ]);
        if ($dp_comment) {
            $collaboraterCount = GocDevelopmentalPlanCollaborater::where('dpc_dp_id', $dpId)->where('dpc_acceptance_status', 'Approved')->count();

            // Get all comments for this developmental plan, eager load user and repliedTo
            $allComments = GocDevelopmentalPlansComments::where('dp_id', $dpId)
                ->with(['user', 'repliedTo.user'])
                ->get();

            // Group comments by their parent ID
            $grouped = $allComments->groupBy('dpcmt_parent_id');

            // Parent comments (main thread starters)
            $parentComments = $grouped->get(null, collect());

            // Attach replies to each parent comment
            $structuredComments = $parentComments->map(function ($comment) use ($grouped) {
                // Replies where dpcmt_parent_id == this comment's ID
                $comment->replies = $grouped->get($comment->dpcmt_id, collect());
                return $comment;
            });
            // Pass to view
            $commentsHtml = view('frontend.Partials.developmental_plans.comments-body', [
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
