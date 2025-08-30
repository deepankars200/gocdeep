<?php
namespace App\Http\Controllers;

use App\Models\GocActivityLogs;
use App\Models\GocStories;
use App\Models\GocStoriesHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Image;

class StoryController extends Controller
{
    public function manage_stories(Request $goc)
    {
        if (Auth::check() && in_array("articleW", request()->user_right)) {
            $tab = $goc->get('tab', 'pending');
            if (! $goc->has('page')) {
                $currentPage = 1;
            } else {
                $currentPage = $goc->get('page', 1);
            }
            $allStories           = GocStories::where('story_publish', 'Yes')->count();
            $pendingStories       = GocStories::where('story_publish', 'Yes')->where('story_review', 'Pending')->paginate(20);
            $pendingStoriesCount  = GocStories::where('story_publish', 'Yes')->where('story_review', 'Pending')->count();
            $approveStories       = GocStories::where('story_publish', 'Yes')->where('story_review', 'Approve')->paginate(20);
            $approveStoriesCount  = GocStories::where('story_publish', 'Yes')->where('story_review', 'Approve')->count();
            $rejectedStories      = GocStories::where('story_publish', 'Yes')->where('story_review', 'Rejected')->paginate(20);
            $rejectedStoriesCount = GocStories::where('story_publish', 'Yes')->where('story_review', 'Rejected')->count();
            return view('pages.Blogs.stories.manage_stories', compact('allStories', 'pendingStories', 'pendingStoriesCount', 'approveStories', 'approveStoriesCount', 'rejectedStories', 'rejectedStoriesCount','tab'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_stories($story_id, string $source = null)
    {
        if (Auth::check() && in_array("articleW", request()->user_right)) {
            $story  = GocStories::where('stories_id', Crypt::decryptString($story_id))->first();
            $source = $source;
            return view('pages.Blogs.stories.edit_stories', compact('story', 'source'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function update_story_status_post(Request $goc)
    {
        if (Auth::check() && in_array("articleW", request()->user_right)) {
            // dd($goc);
            // image_upload
            $story_image = '';
            $ext         = '';
            $story       = GocStories::where('stories_id', Crypt::decryptString($goc->edit_story_id))->first();
            $story_title = $story->story_title;
            if (request()->hasFile('image_upload')) {
                $file        = $goc->file('image_upload');
                $ext         = $file->getClientOriginalExtension();
                $filename    = $file->getClientOriginalName();
                $story_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                $file->move(public_path('assets/story_image'), $story_image);
                $thumb = Image::make(public_path('assets/story_image') . "/" . $story_image)->resize(200, 100, function ($constraint) {
                    $constraint->aspectRatio();
                });
                $thumb->save(public_path('assets/story_image_thumbnails') . "/" . $story_image);
            } else {
                $story_image = $story->story_thumbnail;
                $ext         = $story->image_type;
            }
            // dd($story);
            $update_stories = GocStories::where('stories_id', Crypt::decryptString($goc->edit_story_id))->update([
                'story_title'         => $goc->story_title,
                'story_slug'          => $goc->story_slug,
                'story_description'   => $goc->story_description,
                'story_thumbnail'     => $story_image,
                'image_type'          => $ext,
                'story_publish'       => $story->story_publish,
                'stories_boiler_text' => $goc->boiler_text,
                'story_review'        => $goc->review_status,
                'update_date'         => today_date(),
                'update_time'         => today_time(),
                'ip'                  => get_client_ip(),
                'browser'             => get_client_browser(),
            ]);
            $truncated_story_name = substr($goc->story_title, 0, 20);
            $add_history          = GocStoriesHistory::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'User Story Status Updated',
                'activity_notes' => $truncated_story_name . ' story status has been successfully Updated.',
                'id'             => Crypt::decryptString($goc->edit_story_id),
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
                'activity_type'  => 'User Story Status Updated Successfully',
                'activity_notes' => $truncated_story_name . "story status has been successfully Updated.",
                'id'             => Crypt::decryptString($goc->edit_story_id),
                'id_source'      => 'User Story',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            if ($update_stories && $add_history && $add_logs) {
                return response()->json([
                    'status'  => 200,
                    'message' => 'story status successfully updated.',
                ]);
            } else {
                return response()->json([
                    'status'  => 502,
                    'message' => 'story status Failed to updated.',
                ]);
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
}
