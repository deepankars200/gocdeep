<?php

namespace App\Http\Controllers;
use App\Models\GocActivityLogs;
use App\Models\GocBreakingNews;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Image;

class BreakingNewsController extends Controller
{
    public function manage_breakingNews()
    {
        if (Auth::check() && in_array("articleR", request()->user_right)) {
            $allNews = GocBreakingNews::orderBy('news_id', 'DESC')->get();
            return view('pages.Blogs.breakingNews.manage_breakingnews', compact('allNews'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_news()
    {
        if (Auth::check() && in_array("articleR", request()->user_right)) {
            return view('pages.Blogs.breakingNews.add_breakingnews');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_news_post(Request $goc)
    {
        if (Auth::check() && in_array("articleR", request()->user_right)) {
            // dd($goc);
            $goc->validate([
                'news_name' => 'required|string|max:255',
                'news_slug' => 'required|string',
                // 'news_description' => 'required|string',
                // 'page_title' => 'required|string',
                // 'meta_keywords' => 'required|array',
                // 'meta_description' => 'required|string',
            ]);
            $news_image = null;
            $ext = null;
            if (request()->hasFile('news_image')) {
                $file = $goc->file('news_image');
                $ext = $file->getClientOriginalExtension();
                $fileName = $file->getClientOriginalName();
                $news_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                $file->move(public_path('assets/news_image'), $news_image);
                $thumb = Image::make(public_path('assets/news_image') . "/" . $news_image)->resize(200, 100, function ($constraint) {
                    $constraint->aspectRatio();
                });
                $thumb->save(public_path('assets/news_image_thumbnails') . "/" . $news_image);
            }
            $newsCreate = GocBreakingNews::create([
                'news_title' => $goc->news_name,
                'news_title_link' => $goc->news_title_link,
                'news_slug' => $goc->news_slug,
                'news_description' => $goc->news_description ? $goc->news_description : null,
                'news_thumbnails' => $news_image,
                'news_thumbnails_alt_name' => $goc->alt_name,
                'news_source' => $goc->img_source,
                'news_source_link' => $goc->img_source_link,
                'news_meta_title' => $goc->page_title ? $goc->page_title : null,
                'news_meta_keywords' => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                'news_meta_description' => $goc->meta_description ? $goc->meta_description : null,
                'author_id' => Auth::user()->u_id,
                'publish_date' => today_date(),
                'publish_time' => today_time(),
                'update_date' => today_date(),
                'update_time' => today_time(),
                'news_ip' => get_client_ip(),
                'news_browser' => get_client_browser(),
            ]);
            $truncated_news_name = substr($goc->news_name, 0, 20);
            $add_logs = GocActivityLogs::create([
                'u_id' => Auth::user()->u_id,
                'role_id' => Auth::user()->role_id,
                'module_id' => Auth::user()->module_id,
                'user_name' => Auth::user()->name,
                'activity_type' => 'Breaking News Added',
                'activity_notes' => $truncated_news_name . "News has been created",
                'id' => $newsCreate->news_id,
                'id_source' => 'News',
                'date' => today_date(),
                'time' => today_time(),
                'ip' => get_client_ip(),
                'browser' => get_client_browser(),
            ]);
            if ($newsCreate && $add_logs) {
                return response()->json([
                    'status' => 200,
                ]);
            } else {
                return response()->json([
                    'status' => 200,
                ]);
            }

        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function check_news_slug(Request $goc)
    {
        if (Auth::check() && in_array("articleR", request()->user_right)) {
            $slug = $goc->input('slug');
            $existingSlug = GocBreakingNews::where('news_slug', $slug)->exists();
            return response()->json(['exists' => $existingSlug]);
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_news($news_id)
    {
        if (Auth::check() && in_array("articleR", request()->user_right)) {
            // dd($news_id);
            $news = GocBreakingNews::where('news_id', Crypt::decryptString($news_id))->first();
            return view('pages.Blogs.breakingNews.edit_breakingnews', compact('news'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_news_post(Request $goc)
    {
        if (Auth::check() && in_array("articleR", request()->user_right)) {
            // dd($goc);
            $goc->validate([
                'news_name' => 'required|string|max:255',
                'news_slug' => 'required|string',
                // 'news_description' => 'required|string',
                // 'page_title' => 'required|string',
                // 'meta_keywords' => 'required|array',
                // 'meta_description' => 'required|string',
            ]);
            $data = GocBreakingNews::where('news_id', $goc->edit_news_id)->first();
            // dd($data);
            $news_image = $data->news_thumbnails ? $data->news_thumbnails : null;
            $publish_date = $data->publish_date;
            $publish_time = $data->publish_time;
            if (request()->hasFile('news_image')) {
                $file = $goc->file('news_image');
                $ext = $file->getClientOriginalExtension();
                $fileName = $file->getClientOriginalName();
                $news_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                $file->move(public_path('assets/news_image'), $news_image);
                $thumb = Image::make(public_path('assets/news_image') . "/" . $news_image)->resize(200, 100, function ($constraint) {
                    $constraint->aspectRatio();
                });
                $thumb->save(public_path('assets/news_image_thumbnails') . "/" . $news_image);
            }
            $updateNews = GocBreakingNews::where('news_id', $goc->edit_news_id)->update([
                'news_title' => $goc->news_name,
                'news_title_link' => $goc->news_title_link,
                'news_slug' => $goc->news_slug,
                'news_description' => $goc->news_description ? $goc->news_description : null,
                'news_thumbnails' => $news_image,
                'news_thumbnails_alt_name' => $goc->alt_name,
                'news_source' => $goc->img_source,
                'news_source_link' => $goc->img_source_link,
                'news_meta_title' => $goc->page_title ? $goc->page_title : null,
                'news_meta_keywords' => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                'news_meta_description' => $goc->meta_description ? $goc->meta_description : null,
                'author_id' => Auth::user()->u_id,
                'publish_date' => $publish_date,
                'publish_time' => $publish_time,
                'update_date' => today_date(),
                'update_time' => today_time(),
                'news_ip' => get_client_ip(),
                'news_browser' => get_client_browser(),
            ]);
            $truncated_news_name = substr($goc->news_name, 0, 20);
            $add_logs = GocActivityLogs::create([
                'u_id' => Auth::user()->u_id,
                'role_id' => Auth::user()->role_id,
                'module_id' => Auth::user()->module_id,
                'user_name' => Auth::user()->name,
                'activity_type' => 'Breaking News Update',
                'activity_notes' => $truncated_news_name . "News has been update",
                'id' => $goc->edit_news_id,
                'id_source' => 'News',
                'date' => today_date(),
                'time' => today_time(),
                'ip' => get_client_ip(),
                'browser' => get_client_browser(),
            ]);
            if ($updateNews && $add_logs) {
                return response()->json([
                    'status' => 200,
                ]);
            } else {
                return response()->json([
                    'status' => 200,
                ]);
            }

        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function delete_news_post(Request $goc)
    {
        if (Auth::check() && in_array("articleD", request()->user_right)) {
            // dd($goc);
            $delete_cat_id = explode(",", $goc->selected_cat_id);
            foreach ($delete_cat_id as $delete_category) {
                $get_news_title = GocBreakingNews::where('news_id', $delete_category)->select('news_title')->first();
                $get_news_title = $get_news_title->news_title;
                $news_title = substr($get_news_title, 0, 30);
                $add_logs = GocActivityLogs::create([
                    'u_id' => Auth::user()->u_id,
                    'role_id' => Auth::user()->role_id,
                    'module_id' => Auth::user()->module_id,
                    'user_name' => Auth::user()->name,
                    'activity_type' => 'News Deleted',
                    'activity_notes' => ucwords($news_title) . " news has been deleted.",
                    'id' => $delete_category,
                    'id_source' => 'News',
                    'date' => today_date(),
                    'time' => today_time(),
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
                $delete_category = GocBreakingNews::whereIn("news_id", $delete_cat_id)->delete();
            }
            return redirect()->to(route('manage_breakingNews', ['success' => 'deleted']))->with('success', 'Breaking News Deleted');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
}
