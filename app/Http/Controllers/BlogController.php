<?php
namespace App\Http\Controllers;

use App\Models\GocActivityLogs;
use App\Models\GocBlog;
use App\Models\GocBlogActivityLogs;
use App\Models\ZBlogCategoryConfig;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Image;

class BlogController extends Controller
{
    public function manage_blogs(string $id = null)
    {
        if (Auth::check() && in_array("articleR", request()->user_right)) {
            $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
            // dd($Nstatus);
            if ($id) {
                $status     = '';
                $decrypt_id = Crypt::decryptString($id);
                // dd($decrypt_id);
                $data         = GocBlog::where('category_id', $decrypt_id)->orderBy('blog_id', 'DESC')->get();
                $publish_data = GocBlog::where('category_id', $decrypt_id)->whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->whereNotIn('review', ['No update'])->orderBy('blog_id', 'DESC')->paginate(50);
                $sch_data     = GocBlog::where('category_id', $decrypt_id)->whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])->whereNotIn('review', ['No update'])->orderBy('blog_id', 'DESC')->paginate(50);
                $draft_data   = GocBlog::where('blog_status', 'draft')->where('category_id', $decrypt_id)->orderBy('blog_id', 'DESC')->paginate(50);
                $pub_count    = GocBlog::where('category_id', $decrypt_id)->whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->whereNotIn('review', ['No update'])->orderBy('blog_id', 'DESC')->count();
                $sch_count    = GocBlog::where('category_id', $decrypt_id)->whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])->whereNotIn('review', ['No update'])->orderBy('blog_id', 'DESC')->count();
                $draft_count  = GocBlog::where('blog_status', 'draft')->where('category_id', $decrypt_id)->orderBy('blog_id', 'DESC')->count();
                return view('pages.Blogs.blogs.manage_blogs', compact('status', 'data', 'pub_count', 'draft_count', 'sch_count', 'publish_data', 'sch_data', 'draft_data'));
            } else {
                $status       = '';
                $data         = GocBlog::whereNotIn('review', ['No update'])->get();
                $publish_data = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->whereNotIn('review', ['No update'])->orderBy('blog_id', 'DESC')->paginate(10);
                $sch_data     = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])->whereNotIn('review', ['No update'])->orderBy('blog_id', 'DESC')->paginate(50);
                // $publish_data = GocBlog::where('blog_status', 'publish')->orderBy('blog_id', 'DESC')->paginate(50);
                // $sch_data = GocBlog::where('blog_status', 'scheduled')->orderBy('blog_id', 'DESC')->paginate(50);
                $draft_data = GocBlog::where('blog_status', 'draft')->orderBy('blog_id', 'DESC')->paginate(50);
                // dd($data);
                $pub_count   = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->whereNotIn('review', ['No update'])->orderBy('blog_id', 'DESC')->count();
                $sch_count   = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])->whereNotIn('review', ['No update'])->orderBy('blog_id', 'DESC')->count();
                $draft_count = GocBlog::where('blog_status', 'draft')->orderBy('blog_id', 'DESC')->count();
                return view('pages.Blogs.blogs.manage_blogs', compact('status', 'data', 'pub_count', 'draft_count', 'sch_count', 'sch_data', 'publish_data', 'draft_data'));
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_blog(string $Nstatus = null)
    {
        if (Auth::check() && in_array("articleR", request()->user_right)) {
            $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
            // dd($Nstatus);
            $status       = $Nstatus ? $Nstatus : '';
            $data         = GocBlog::whereNotIn('review', ['No update'])->get();
            $publish_data = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->whereNotIn('review', ['No update'])->orderBy('blog_id', 'DESC')->paginate(50);
            $sch_data     = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])->whereNotIn('review', ['No update'])->orderBy('blog_id', 'DESC')->paginate(50);
            // $publish_data = GocBlog::where('blog_status', 'publish')->orderBy('blog_id', 'DESC')->paginate(50);
            // $sch_data = GocBlog::where('blog_status', 'scheduled')->orderBy('blog_id', 'DESC')->paginate(50);
            $draft_data = GocBlog::where('blog_status', 'draft')->orderBy('blog_id', 'DESC')->paginate(50);
            // dd($data);
            $pub_count   = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->whereNotIn('review', ['No update'])->orderBy('blog_id', 'DESC')->count();
            $sch_count   = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])->whereNotIn('review', ['No update'])->orderBy('blog_id', 'DESC')->count();
            $draft_count = GocBlog::where('blog_status', 'draft')->orderBy('blog_id', 'DESC')->count();
            return view('pages.Blogs.blogs.manage_blogs', compact('status', 'data', 'pub_count', 'draft_count', 'sch_count', 'sch_data', 'publish_data', 'draft_data'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_review_blogs(string $id = null)
    {
        if (Auth::check() && in_array("articleR", request()->user_right)) {
            $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
            if ($id) {
                $status     = '';
                $decrypt_id = Crypt::decryptString($id);
                // dd($decrypt_id);
                $data         = GocBlog::where('category_id', $decrypt_id)->whereNotIn('review', ['No update'])->get();
                $publish_data = GocBlog::where('category_id', $decrypt_id)->whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->whereNotIn('review', ['No update'])->orderBy('blog_id', 'DESC')->paginate(50);
                $sch_data     = GocBlog::where('category_id', $decrypt_id)->whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])->whereNotIn('review', ['No update'])->orderBy('blog_id', 'DESC')->paginate(50);
                $pub_count    = GocBlog::where('category_id', $decrypt_id)->whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->whereNotIn('review', ['No update'])->orderBy('blog_id', 'DESC')->count();
                $sch_count    = GocBlog::where('category_id', $decrypt_id)->whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])->whereNotIn('review', ['No update'])->orderBy('blog_id', 'DESC')->count();
                return view('pages.Blogs.review.manage_review', compact('status', 'data', 'pub_count', 'sch_count', 'publish_data', 'sch_data'));
            } else {
                $status = '';
                $data   = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->whereNotIn('review', ['No update'])->get();
                // $publish_data = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('blog_id', 'DESC')->paginate(50);
                $pending_data  = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('review', 'Pending')->orderBy('blog_id', 'DESC')->paginate(50);
                $approved_data = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('review', 'Approved')->orderBy('blog_id', 'DESC')->paginate(50);
                $rejected_data = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('review', 'Rejected')->orderBy('blog_id', 'DESC')->paginate(50);
                $pub_count     = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('review', 'Pending')->orderBy('blog_id', 'DESC')->count();
                $apv_count     = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('review', 'Approved')->orderBy('blog_id', 'DESC')->count();
                $rej_count     = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('review', 'Rejected')->orderBy('blog_id', 'DESC')->count();
                return view('pages.Blogs.review.manage_review', compact('status', 'data', 'pub_count', 'apv_count', 'rej_count', 'pending_data', 'approved_data', 'rejected_data'));
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_user_published_blogs(string $id = null)
    {
        if (Auth::check() && in_array("articleR", request()->user_right)) {
            $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
            if ($id) {
                $upBlog = GocBlog::where('review', 'No update')->orderBy('blog_id', 'DESC')->paginate(50);
                return view('pages.Blogs.userPublishedBlogs.manage_userPublishedBlog', compact('upBlog'));
            } else {
                $upBlog = GocBlog::where('review', 'No update')->orderBy('blog_id', 'DESC')->paginate(50);
                return view('pages.Blogs.userPublishedBlogs.manage_userPublishedBlog', compact('upBlog'));
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_review_blogs_tab(string $Nstatus = null)
    {
        if (Auth::check() && in_array("articleR", request()->user_right)) {
            $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
            $status      = $Nstatus ? $Nstatus : '';
            $data        = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->whereNotIn('review', ['No update'])->get();
            // $publish_data = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('blog_id', 'DESC')->paginate(50);
            $pending_data  = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('review', 'Pending')->orderBy('blog_id', 'DESC')->paginate(50);
            $approved_data = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('review', 'Approved')->orderBy('blog_id', 'DESC')->paginate(50);
            $rejected_data = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('review', 'Rejected')->orderBy('blog_id', 'DESC')->paginate(50);
            $pub_count     = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('review', 'Pending')->orderBy('blog_id', 'DESC')->count();
            $apv_count     = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('review', 'Approved')->orderBy('blog_id', 'DESC')->count();
            $rej_count     = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('review', 'Rejected')->orderBy('blog_id', 'DESC')->count();
            return view('pages.Blogs.review.manage_review', compact('status', 'data', 'pub_count', 'apv_count', 'rej_count', 'pending_data', 'approved_data', 'rejected_data'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function update_blog_status(Request $goc)
    {
        if (Auth::check() && in_array("articleW", request()->user_right)) {
            // dd($goc->blog_id);
            // dd($goc);
            $blog_image = "";
            $ext        = "null";
            $get_blog   = GocBlog::where("blog_id", Crypt::decryptString($goc->edit_blog_id))->first();
            // dd($get_blog->blogs_publish_dt);
            // dd($get_blog);
            $publish_date = $get_blog->blogs_publish_dt;
            $create_date  = $get_blog->date;
            $create_time  = $get_blog->time;
            if (request()->hasFile('blog_image')) {
                $file       = $goc->file('blog_image');
                $ext        = $file->getClientOriginalExtension();
                $filename   = $file->getClientOriginalName();
                $blog_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                $file->move(public_path('assets/blog_image'), $blog_image);
                $thumb = Image::make(public_path('assets/blog_image') . "/" . $blog_image)->resize(200, 100, function ($constraint) {
                    $constraint->aspectRatio();
                });
                $thumb->save(public_path('assets/blog_image_thumbnails') . "/" . $blog_image);
            } else {
                $blog_image = $get_blog->blog_thumbnail;
                $ext        = $get_blog->image_type;
            }
            $blog = GocBlog::where('blog_id', Crypt::decryptString($goc->edit_blog_id))->update([
                'blog_name'                   => ucwords($goc->blog_name),
                'blog_slug'                   => strtolower($goc->blog_slug),
                'blog_description'            => $goc->blog_description,
                'blog_thumbnail'              => $blog_image,
                'image_type'                  => $ext,
                'thumbnail_alt_name'          => $goc->alt_name ? $goc->alt_name : null,
                'blog_author_id'              => $goc->author_id,
                'image_source'                => $goc->img_source,
                'blog_reference_description'  => $goc->reference_description,
                'blog_disclaimer_description' => $goc->disclaimer_description,
                'blog_meta_title'             => $goc->page_title,
                'blog_meta_keywords'          => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : 'null',
                'blog_meta_description'       => $goc->meta_description,
                'blog_allow_comments'         => $goc->allow_comments,
                'blog_approve_comments'       => $goc->approve_comments,
                'blog_status'                 => $goc->category_visibility,
                'interest_id'                 => $goc->interest_id ? implode(",", $goc->interest_id) : 'null',
                'category_id'                 => $goc->category_id,
                'tags'                        => $goc->tags,
                'header'                      => $goc->header,
                'feature'                     => $goc->feature,
                'blogs_top_read'              => $goc->top_read,
                'blogs_publish_dt'            => $publish_date,
                'date'                        => $create_date,
                'time'                        => $create_time,
                'blogs_update_date'           => today_date(),
                'blogs_update_time'           => today_time(),
                'ip'                          => get_client_ip(),
                'browser'                     => get_client_browser(),
                'review'                      => $goc->review_status,
                'endrosment_by'               => $goc->endros_category ? implode(",", $goc->endros_category) : null,
            ]);
            // dd($blog);
            // $blog::update([
            //     'review' => $goc->review_status,
            // ]);
            $truncated_blog_name = substr($goc->blog_name, 0, 20);
            $add_logs            = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Blog Review Status Updated',
                'activity_notes' => $truncated_blog_name . " blog review has been Updated",
                'id'             => Crypt::decryptString($goc->edit_blog_id),
                'id_source'      => 'Articles',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            $add_logs_specific = GocBlogActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Blog Review Status Updated',
                'activity_notes' => $truncated_blog_name . " blog review has been Updated",
                'id'             => Crypt::decryptString($goc->edit_blog_id),
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            if ($goc->source_name == "review_page") {
                return response()->json([
                    'status' => 201,
                ]);
            } else if ($goc->source_name == "userPreview_page") {
                return response()->json([
                    'status' => 202,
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
    public function review_blog_filter(Request $goc)
    {
        if (Auth::check()) {
            $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
            if (! empty($goc->blog_name)) {
                $status        = "Search";
                $pending_data  = [];
                $approved_data = [];
                $rejected_data = [];
                $pub_count     = 0;
                $apv_count     = 0;
                $rej_count     = 0;
                $name          = $goc->blog_name;
                $blog_name     = ucwords(strtolower(str_replace(' ', '', $goc->blog_name)));
                $result        = GocBlog::whereRaw('LOWER(REPLACE(blog_name," ","")) LIKE ?', ['%' . $blog_name . '%'])->orderBy('blog_id', 'DESC')->paginate(50);
                $data          = $result;
                $result_count  = $result->count();
                // dd($name);
                return view('pages.Blogs.review.manage_review', compact('status', 'data', 'result', 'name', 'blog_name', 'result_count', 'pub_count', 'apv_count', 'rej_count', 'pending_data', 'approved_data', 'rejected_data'));
            } else {
                $status = '';
                $data   = GocBlog::all();
                // $publish_data = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('blog_id', 'DESC')->paginate(250);
                $pending_data  = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('review', 'Pending')->orderBy('blog_id', 'DESC')->paginate(50);
                $approved_data = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('review', 'Approved')->orderBy('blog_id', 'DESC')->paginate(50);
                $rejected_data = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('review', 'Rejected')->orderBy('blog_id', 'DESC')->paginate(50);
                $pub_count     = $pending_data->count();
                $apv_count     = $approved_data->count();
                $rej_count     = $rejected_data->count();
                return view('pages.Blogs.review.manage_review', compact('status', 'data', 'pub_count', 'apv_count', 'rej_count', 'pending_data', 'approved_data', 'rejected_data'));
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_blog()
    {
        if (Auth::check() && in_array("articleW", request()->user_right)) {
            return view('pages.Blogs.blogs.add_blogs');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_blog_post(Request $goc)
    {
        // dd(Auth::user());
        // dd($goc);
        if (Auth::check() && in_array("articleW", request()->user_right)) {
            $blog_image = "";
            $ext        = "null";
            if (request()->hasFile('blog_image')) {
                $file       = $goc->file('blog_image');
                $ext        = $file->getClientOriginalExtension();
                $filename   = $file->getClientOriginalName();
                $blog_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                $file->move(public_path('assets/blog_image'), $blog_image);
                $thumb = Image::make(public_path('assets/blog_image') . "/" . $blog_image)->resize(200, 100, function ($constraint) {
                    $constraint->aspectRatio();
                });
                $thumb->save(public_path('assets/blog_image_thumbnails') . "/" . $blog_image);
            }
            // if (Auth::user()->role_id == 1) {
            // $status = 'pending';
            if ($goc->category_visibility == 'publish') {
                if ($goc->feature == '0' && $goc->header == '0') {
                    $add_blog = GocBlog::create([
                        'blog_name'                   => ucwords($goc->blog_name),
                        'blog_slug'                   => strtolower($goc->blog_slug),
                        'blog_description'            => $goc->blog_description,
                        'blog_boiler_text'            => $goc->boiler_text ? $goc->boiler_text : null,
                        'blog_thumbnail'              => $blog_image,
                        'image_type'                  => $ext,
                        'thumbnail_alt_name'          => $goc->alt_name ? $goc->alt_name : null,
                        'blog_author_id'              => $goc->author_id,
                        'image_source'                => $goc->img_source,
                        'blog_reference_description'  => $goc->reference_description,
                        'blog_disclaimer_description' => $goc->disclaimer_description,
                        'blog_meta_title'             => $goc->page_title,
                        'blog_meta_keywords'          => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                        'blog_meta_description'       => $goc->meta_description,
                        'blog_allow_comments'         => $goc->allow_comments,
                        'blog_approve_comments'       => $goc->approve_comments,
                        'blog_status'                 => $goc->category_visibility,
                        'interest_id'                 => $goc->interest_id ? implode(",", $goc->interest_id) : null,
                        'category_id'                 => $goc->category_id,
                        'tags'                        => $goc->tags ? implode(",", $goc->tags) : null,
                        'header'                      => $goc->header,
                        'feature'                     => $goc->feature,
                        'blogs_top_read'              => $goc->top_read,
                        'blogs_publish_dt'            => $goc->blog_publish_date,
                        'date'                        => today_date(),
                        'time'                        => today_time(),
                        'blogs_update_date'           => today_date(),
                        'blogs_update_time'           => today_time(),
                        'ip'                          => get_client_ip(),
                        'browser'                     => get_client_browser(),
                        'endrosment_by'               => $goc->endros_category ? implode(",", $goc->endros_category) : null,
                    ]);
                } elseif ($goc->feature == '0' && $goc->header == '1') {
                    $check = GocBlog::where('header', '1')->update([
                        'header' => 0,
                    ]);
                    $add_blog = GocBlog::create([
                        'blog_name'                   => ucwords($goc->blog_name),
                        'blog_slug'                   => strtolower($goc->blog_slug),
                        'blog_description'            => $goc->blog_description,
                        'blog_boiler_text'            => $goc->boiler_text ? $goc->boiler_text : null,
                        'blog_thumbnail'              => $blog_image,
                        'image_type'                  => $ext,
                        'thumbnail_alt_name'          => $goc->alt_name ? $goc->alt_name : null,
                        'blog_author_id'              => $goc->author_id,
                        'image_source'                => $goc->img_source,
                        'blog_reference_description'  => $goc->reference_description,
                        'blog_disclaimer_description' => $goc->disclaimer_description,
                        'blog_meta_title'             => $goc->page_title,
                        'blog_meta_keywords'          => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                        'blog_meta_description'       => $goc->meta_description,
                        'blog_allow_comments'         => $goc->allow_comments,
                        'blog_approve_comments'       => $goc->approve_comments,
                        'blog_status'                 => $goc->category_visibility,
                        'interest_id'                 => $goc->interest_id ? implode(",", $goc->interest_id) : null,
                        'category_id'                 => $goc->category_id,
                        'tags'                        => $goc->tags ? implode(",", $goc->tags) : null,
                        'header'                      => $goc->header,
                        'feature'                     => $goc->feature,
                        'blogs_top_read'              => $goc->top_read,
                        'blogs_publish_dt'            => $goc->blog_publish_date,
                        'date'                        => today_date(),
                        'time'                        => today_time(),
                        'blogs_update_date'           => today_date(),
                        'blogs_update_time'           => today_time(),
                        'ip'                          => get_client_ip(),
                        'browser'                     => get_client_browser(),
                        'endrosment_by'               => $goc->endros_category ? implode(",", $goc->endros_category) : null,
                    ]);
                } elseif ($goc->feature == '0' && $goc->header == '2') {
                    $check = GocBlog::where('header', '2')->update([
                        'header' => 0,
                    ]);
                    $add_blog = GocBlog::create([
                        'blog_name'                   => ucwords($goc->blog_name),
                        'blog_slug'                   => strtolower($goc->blog_slug),
                        'blog_description'            => $goc->blog_description,
                        'blog_boiler_text'            => $goc->boiler_text ? $goc->boiler_text : null,
                        'blog_thumbnail'              => $blog_image,
                        'image_type'                  => $ext,
                        'thumbnail_alt_name'          => $goc->alt_name ? $goc->alt_name : null,
                        'blog_author_id'              => $goc->author_id,
                        'image_source'                => $goc->img_source,
                        'blog_reference_description'  => $goc->reference_description,
                        'blog_disclaimer_description' => $goc->disclaimer_description,
                        'blog_meta_title'             => $goc->page_title,
                        'blog_meta_keywords'          => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                        'blog_meta_description'       => $goc->meta_description,
                        'blog_allow_comments'         => $goc->allow_comments,
                        'blog_approve_comments'       => $goc->approve_comments,
                        'blog_status'                 => $goc->category_visibility,
                        'interest_id'                 => $goc->interest_id ? implode(",", $goc->interest_id) : null,
                        'category_id'                 => $goc->category_id,
                        'tags'                        => $goc->tags ? implode(",", $goc->tags) : null,
                        'header'                      => $goc->header,
                        'feature'                     => $goc->feature,
                        'blogs_top_read'              => $goc->top_read,
                        'blogs_publish_dt'            => $goc->blog_publish_date,
                        'date'                        => today_date(),
                        'time'                        => today_time(),
                        'blogs_update_date'           => today_date(),
                        'blogs_update_time'           => today_time(),
                        'ip'                          => get_client_ip(),
                        'browser'                     => get_client_browser(),
                        'endrosment_by'               => $goc->endros_category ? implode(",", $goc->endros_category) : null,
                    ]);
                } elseif ($goc->feature == '0' && $goc->header == '3') {
                    $check = GocBlog::where('header', '3')->update([
                        'header' => 0,
                    ]);
                    $add_blog = GocBlog::create([
                        'blog_name'                   => ucwords($goc->blog_name),
                        'blog_slug'                   => strtolower($goc->blog_slug),
                        'blog_description'            => $goc->blog_description,
                        'blog_boiler_text'            => $goc->boiler_text ? $goc->boiler_text : null,
                        'blog_thumbnail'              => $blog_image,
                        'image_type'                  => $ext,
                        'thumbnail_alt_name'          => $goc->alt_name ? $goc->alt_name : null,
                        'blog_author_id'              => $goc->author_id,
                        'image_source'                => $goc->img_source,
                        'blog_reference_description'  => $goc->reference_description,
                        'blog_disclaimer_description' => $goc->disclaimer_description,
                        'blog_meta_title'             => $goc->page_title,
                        'blog_meta_keywords'          => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                        'blog_meta_description'       => $goc->meta_description,
                        'blog_allow_comments'         => $goc->allow_comments,
                        'blog_approve_comments'       => $goc->approve_comments,
                        'blog_status'                 => $goc->category_visibility,
                        'interest_id'                 => $goc->interest_id ? implode(",", $goc->interest_id) : null,
                        'category_id'                 => $goc->category_id,
                        'tags'                        => $goc->tags ? implode(",", $goc->tags) : null,
                        'header'                      => $goc->header,
                        'feature'                     => $goc->feature,
                        'blogs_top_read'              => $goc->top_read,
                        'blogs_publish_dt'            => $goc->blog_publish_date,
                        'date'                        => today_date(),
                        'time'                        => today_time(),
                        'blogs_update_date'           => today_date(),
                        'blogs_update_time'           => today_time(),
                        'ip'                          => get_client_ip(),
                        'browser'                     => get_client_browser(),
                        'endrosment_by'               => $goc->endros_category ? implode(",", $goc->endros_category) : null,
                    ]);
                } elseif ($goc->feature == '0' && $goc->header == '4') {
                    $check = GocBlog::where('header', '4')->update([
                        'header' => 0,
                    ]);
                    $add_blog = GocBlog::create([
                        'blog_name'                   => ucwords($goc->blog_name),
                        'blog_slug'                   => strtolower($goc->blog_slug),
                        'blog_description'            => $goc->blog_description,
                        'blog_boiler_text'            => $goc->boiler_text ? $goc->boiler_text : null,
                        'blog_thumbnail'              => $blog_image,
                        'image_type'                  => $ext,
                        'thumbnail_alt_name'          => $goc->alt_name ? $goc->alt_name : null,
                        'blog_author_id'              => $goc->author_id,
                        'image_source'                => $goc->img_source,
                        'blog_reference_description'  => $goc->reference_description,
                        'blog_disclaimer_description' => $goc->disclaimer_description,
                        'blog_meta_title'             => $goc->page_title,
                        'blog_meta_keywords'          => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                        'blog_meta_description'       => $goc->meta_description,
                        'blog_allow_comments'         => $goc->allow_comments,
                        'blog_approve_comments'       => $goc->approve_comments,
                        'blog_status'                 => $goc->category_visibility,
                        'interest_id'                 => $goc->interest_id ? implode(",", $goc->interest_id) : null,
                        'category_id'                 => $goc->category_id,
                        'tags'                        => $goc->tags ? implode(",", $goc->tags) : null,
                        'header'                      => $goc->header,
                        'feature'                     => $goc->feature,
                        'blogs_top_read'              => $goc->top_read,
                        'blogs_publish_dt'            => $goc->blog_publish_date,
                        'date'                        => today_date(),
                        'time'                        => today_time(),
                        'blogs_update_date'           => today_date(),
                        'blogs_update_time'           => today_time(),
                        'ip'                          => get_client_ip(),
                        'browser'                     => get_client_browser(),
                        'endrosment_by'               => $goc->endros_category ? implode(",", $goc->endros_category) : null,
                    ]);
                } elseif ($goc->feature == '0' && $goc->header == '5') {
                    $check = GocBlog::where('header', '5')->update([
                        'header' => 0,
                    ]);
                    $add_blog = GocBlog::create([
                        'blog_name'                   => ucwords($goc->blog_name),
                        'blog_slug'                   => strtolower($goc->blog_slug),
                        'blog_description'            => $goc->blog_description,
                        'blog_boiler_text'            => $goc->boiler_text ? $goc->boiler_text : null,
                        'blog_thumbnail'              => $blog_image,
                        'image_type'                  => $ext,
                        'thumbnail_alt_name'          => $goc->alt_name ? $goc->alt_name : null,
                        'blog_author_id'              => $goc->author_id,
                        'image_source'                => $goc->img_source,
                        'blog_reference_description'  => $goc->reference_description,
                        'blog_disclaimer_description' => $goc->disclaimer_description,
                        'blog_meta_title'             => $goc->page_title,
                        'blog_meta_keywords'          => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                        'blog_meta_description'       => $goc->meta_description,
                        'blog_allow_comments'         => $goc->allow_comments,
                        'blog_approve_comments'       => $goc->approve_comments,
                        'blog_status'                 => $goc->category_visibility,
                        'interest_id'                 => $goc->interest_id ? implode(",", $goc->interest_id) : null,
                        'category_id'                 => $goc->category_id,
                        'tags'                        => $goc->tags ? implode(",", $goc->tags) : null,
                        'header'                      => $goc->header,
                        'feature'                     => $goc->feature,
                        'blogs_top_read'              => $goc->top_read,
                        'blogs_publish_dt'            => $goc->blog_publish_date,
                        'date'                        => today_date(),
                        'time'                        => today_time(),
                        'blogs_update_date'           => today_date(),
                        'blogs_update_time'           => today_time(),
                        'ip'                          => get_client_ip(),
                        'browser'                     => get_client_browser(),
                        'endrosment_by'               => $goc->endros_category ? implode(",", $goc->endros_category) : null,
                    ]);
                } elseif ($goc->feature == '1' && $goc->header == '0') {
                    $check = GocBlog::where('feature', '1')->update([
                        'feature' => 0,
                    ]);
                    $add_blog = GocBlog::create([
                        'blog_name'                   => ucwords($goc->blog_name),
                        'blog_slug'                   => strtolower($goc->blog_slug),
                        'blog_description'            => $goc->blog_description,
                        'blog_boiler_text'            => $goc->boiler_text ? $goc->boiler_text : null,
                        'blog_thumbnail'              => $blog_image,
                        'image_type'                  => $ext,
                        'thumbnail_alt_name'          => $goc->alt_name ? $goc->alt_name : null,
                        'blog_author_id'              => $goc->author_id,
                        'image_source'                => $goc->img_source,
                        'blog_reference_description'  => $goc->reference_description,
                        'blog_disclaimer_description' => $goc->disclaimer_description,
                        'blog_meta_title'             => $goc->page_title,
                        'blog_meta_keywords'          => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                        'blog_meta_description'       => $goc->meta_description,
                        'blog_allow_comments'         => $goc->allow_comments,
                        'blog_approve_comments'       => $goc->approve_comments,
                        'blog_status'                 => $goc->category_visibility,
                        'interest_id'                 => $goc->interest_id ? implode(",", $goc->interest_id) : null,
                        'category_id'                 => $goc->category_id,
                        'tags'                        => $goc->tags ? implode(",", $goc->tags) : null,
                        'header'                      => $goc->header,
                        'feature'                     => $goc->feature,
                        'blogs_top_read'              => $goc->top_read,
                        'blogs_publish_dt'            => $goc->blog_publish_date,
                        'date'                        => today_date(),
                        'time'                        => today_time(),
                        'blogs_update_date'           => today_date(),
                        'blogs_update_time'           => today_time(),
                        'ip'                          => get_client_ip(),
                        'browser'                     => get_client_browser(),
                        'endrosment_by'               => $goc->endros_category ? implode(",", $goc->endros_category) : null,
                    ]);
                } elseif ($goc->feature == '1' && $goc->header == '1') {
                    $check1 = GocBlog::where('feature', '1')->update([
                        'feature' => 0,
                    ]);
                    $check2 = GocBlog::where('header', '1')->update([
                        'feature' => 0,
                    ]);
                    $add_blog = GocBlog::create([
                        'blog_name'                   => ucwords($goc->blog_name),
                        'blog_slug'                   => strtolower($goc->blog_slug),
                        'blog_description'            => $goc->blog_description,
                        'blog_boiler_text'            => $goc->boiler_text ? $goc->boiler_text : null,
                        'blog_thumbnail'              => $blog_image,
                        'image_type'                  => $ext,
                        'thumbnail_alt_name'          => $goc->alt_name ? $goc->alt_name : null,
                        'blog_author_id'              => $goc->author_id,
                        'image_source'                => $goc->img_source,
                        'blog_reference_description'  => $goc->reference_description,
                        'blog_disclaimer_description' => $goc->disclaimer_description,
                        'blog_meta_title'             => $goc->page_title,
                        'blog_meta_keywords'          => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                        'blog_meta_description'       => $goc->meta_description,
                        'blog_allow_comments'         => $goc->allow_comments,
                        'blog_approve_comments'       => $goc->approve_comments,
                        'blog_status'                 => $goc->category_visibility,
                        'interest_id'                 => $goc->interest_id ? implode(",", $goc->interest_id) : null,
                        'category_id'                 => $goc->category_id,
                        'tags'                        => $goc->tags ? implode(",", $goc->tags) : null,
                        'header'                      => $goc->header,
                        'feature'                     => $goc->feature,
                        'blogs_top_read'              => $goc->top_read,
                        'blogs_publish_dt'            => $goc->blog_publish_date,
                        'date'                        => today_date(),
                        'time'                        => today_time(),
                        'blogs_update_date'           => today_date(),
                        'blogs_update_time'           => today_time(),
                        'ip'                          => get_client_ip(),
                        'browser'                     => get_client_browser(),
                        'endrosment_by'               => $goc->endros_category ? implode(",", $goc->endros_category) : null,
                    ]);
                } elseif ($goc->feature == '1' && $goc->header == '2') {
                    $check1 = GocBlog::where('feature', '1')->update([
                        'feature' => 0,
                    ]);
                    $check2 = GocBlog::where('header', '2')->update([
                        'feature' => 0,
                    ]);
                    $add_blog = GocBlog::create([
                        'blog_name'                   => ucwords($goc->blog_name),
                        'blog_slug'                   => strtolower($goc->blog_slug),
                        'blog_description'            => $goc->blog_description,
                        'blog_boiler_text'            => $goc->boiler_text ? $goc->boiler_text : null,
                        'blog_thumbnail'              => $blog_image,
                        'image_type'                  => $ext,
                        'thumbnail_alt_name'          => $goc->alt_name ? $goc->alt_name : null,
                        'blog_author_id'              => $goc->author_id,
                        'image_source'                => $goc->img_source,
                        'blog_reference_description'  => $goc->reference_description,
                        'blog_disclaimer_description' => $goc->disclaimer_description,
                        'blog_meta_title'             => $goc->page_title,
                        'blog_meta_keywords'          => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                        'blog_meta_description'       => $goc->meta_description,
                        'blog_allow_comments'         => $goc->allow_comments,
                        'blog_approve_comments'       => $goc->approve_comments,
                        'blog_status'                 => $goc->category_visibility,
                        'interest_id'                 => $goc->interest_id ? implode(",", $goc->interest_id) : null,
                        'category_id'                 => $goc->category_id,
                        'tags'                        => $goc->tags ? implode(",", $goc->tags) : null,
                        'header'                      => $goc->header,
                        'feature'                     => $goc->feature,
                        'blogs_top_read'              => $goc->top_read,
                        'blogs_publish_dt'            => $goc->blog_publish_date,
                        'date'                        => today_date(),
                        'time'                        => today_time(),
                        'blogs_update_date'           => today_date(),
                        'blogs_update_time'           => today_time(),
                        'ip'                          => get_client_ip(),
                        'browser'                     => get_client_browser(),
                        'endrosment_by'               => $goc->endros_category ? implode(",", $goc->endros_category) : null,
                    ]);
                } elseif ($goc->feature == '1' && $goc->header == '3') {
                    $check1 = GocBlog::where('feature', '1')->update([
                        'feature' => 0,
                    ]);
                    $check2 = GocBlog::where('header', '3')->update([
                        'feature' => 0,
                    ]);
                    $add_blog = GocBlog::create([
                        'blog_name'                   => ucwords($goc->blog_name),
                        'blog_slug'                   => strtolower($goc->blog_slug),
                        'blog_description'            => $goc->blog_description,
                        'blog_boiler_text'            => $goc->boiler_text ? $goc->boiler_text : null,
                        'blog_thumbnail'              => $blog_image,
                        'image_type'                  => $ext,
                        'thumbnail_alt_name'          => $goc->alt_name ? $goc->alt_name : null,
                        'blog_author_id'              => $goc->author_id,
                        'image_source'                => $goc->img_source,
                        'blog_reference_description'  => $goc->reference_description,
                        'blog_disclaimer_description' => $goc->disclaimer_description,
                        'blog_meta_title'             => $goc->page_title,
                        'blog_meta_keywords'          => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                        'blog_meta_description'       => $goc->meta_description,
                        'blog_allow_comments'         => $goc->allow_comments,
                        'blog_approve_comments'       => $goc->approve_comments,
                        'blog_status'                 => $goc->category_visibility,
                        'interest_id'                 => $goc->interest_id ? implode(",", $goc->interest_id) : null,
                        'category_id'                 => $goc->category_id,
                        'tags'                        => $goc->tags ? implode(",", $goc->tags) : null,
                        'header'                      => $goc->header,
                        'feature'                     => $goc->feature,
                        'blogs_top_read'              => $goc->top_read,
                        'blogs_publish_dt'            => $goc->blog_publish_date,
                        'date'                        => today_date(),
                        'time'                        => today_time(),
                        'blogs_update_date'           => today_date(),
                        'blogs_update_time'           => today_time(),
                        'ip'                          => get_client_ip(),
                        'browser'                     => get_client_browser(),
                        'endrosment_by'               => $goc->endros_category ? implode(",", $goc->endros_category) : null,
                    ]);
                } elseif ($goc->feature == '1' && $goc->header == '4') {
                    $check1 = GocBlog::where('feature', '1')->update([
                        'feature' => 0,
                    ]);
                    $check2 = GocBlog::where('header', '4')->update([
                        'feature' => 0,
                    ]);
                    $add_blog = GocBlog::create([
                        'blog_name'                   => ucwords($goc->blog_name),
                        'blog_slug'                   => strtolower($goc->blog_slug),
                        'blog_description'            => $goc->blog_description,
                        'blog_boiler_text'            => $goc->boiler_text ? $goc->boiler_text : null,
                        'blog_thumbnail'              => $blog_image,
                        'image_type'                  => $ext,
                        'thumbnail_alt_name'          => $goc->alt_name ? $goc->alt_name : null,
                        'blog_author_id'              => $goc->author_id,
                        'image_source'                => $goc->img_source,
                        'blog_reference_description'  => $goc->reference_description,
                        'blog_disclaimer_description' => $goc->disclaimer_description,
                        'blog_meta_title'             => $goc->page_title,
                        'blog_meta_keywords'          => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                        'blog_meta_description'       => $goc->meta_description,
                        'blog_allow_comments'         => $goc->allow_comments,
                        'blog_approve_comments'       => $goc->approve_comments,
                        'blog_status'                 => $goc->category_visibility,
                        'interest_id'                 => $goc->interest_id ? implode(",", $goc->interest_id) : null,
                        'category_id'                 => $goc->category_id,
                        'tags'                        => $goc->tags ? implode(",", $goc->tags) : null,
                        'header'                      => $goc->header,
                        'feature'                     => $goc->feature,
                        'blogs_top_read'              => $goc->top_read,
                        'blogs_publish_dt'            => $goc->blog_publish_date,
                        'date'                        => today_date(),
                        'time'                        => today_time(),
                        'blogs_update_date'           => today_date(),
                        'blogs_update_time'           => today_time(),
                        'ip'                          => get_client_ip(),
                        'browser'                     => get_client_browser(),
                        'endrosment_by'               => $goc->endros_category ? implode(",", $goc->endros_category) : null,
                    ]);
                } elseif ($goc->feature == '1' && $goc->header == '5') {
                    $check1 = GocBlog::where('feature', '1')->update([
                        'feature' => 0,
                    ]);
                    $check2 = GocBlog::where('header', '5')->update([
                        'feature' => 0,
                    ]);
                    $add_blog = GocBlog::create([
                        'blog_name'                   => ucwords($goc->blog_name),
                        'blog_slug'                   => strtolower($goc->blog_slug),
                        'blog_description'            => $goc->blog_description,
                        'blog_boiler_text'            => $goc->boiler_text ? $goc->boiler_text : null,
                        'blog_thumbnail'              => $blog_image,
                        'image_type'                  => $ext,
                        'thumbnail_alt_name'          => $goc->alt_name ? $goc->alt_name : null,
                        'blog_author_id'              => $goc->author_id,
                        'image_source'                => $goc->img_source,
                        'blog_reference_description'  => $goc->reference_description,
                        'blog_disclaimer_description' => $goc->disclaimer_description,
                        'blog_meta_title'             => $goc->page_title,
                        'blog_meta_keywords'          => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                        'blog_meta_description'       => $goc->meta_description,
                        'blog_allow_comments'         => $goc->allow_comments,
                        'blog_approve_comments'       => $goc->approve_comments,
                        'blog_status'                 => $goc->category_visibility,
                        'interest_id'                 => $goc->interest_id ? implode(",", $goc->interest_id) : null,
                        'category_id'                 => $goc->category_id,
                        'tags'                        => $goc->tags ? implode(",", $goc->tags) : null,
                        'header'                      => $goc->header,
                        'feature'                     => $goc->feature,
                        'blogs_top_read'              => $goc->top_read,
                        'blogs_publish_dt'            => $goc->blog_publish_date,
                        'date'                        => today_date(),
                        'time'                        => today_time(),
                        'blogs_update_date'           => today_date(),
                        'blogs_update_time'           => today_time(),
                        'ip'                          => get_client_ip(),
                        'browser'                     => get_client_browser(),
                        'endrosment_by'               => $goc->endros_category ? implode(",", $goc->endros_category) : null,
                    ]);
                } else {
                    dd('Add publish conflict');
                }
            } elseif ($goc->category_visibility == 'scheduled') {
                if ($goc->feature == '0' && $goc->header == '0') {
                    $add_blog = GocBlog::create([
                        'blog_name'                   => ucwords($goc->blog_name),
                        'blog_slug'                   => strtolower($goc->blog_slug),
                        'blog_description'            => $goc->blog_description,
                        'blog_boiler_text'            => $goc->boiler_text ? $goc->boiler_text : null,
                        'blog_thumbnail'              => $blog_image,
                        'image_type'                  => $ext ? $ext : null,
                        'thumbnail_alt_name'          => $goc->alt_name ? $goc->alt_name : null,
                        'blog_author_id'              => $goc->author_id,
                        'image_source'                => $goc->img_source,
                        'blog_reference_description'  => $goc->reference_description,
                        'blog_disclaimer_description' => $goc->disclaimer_description,
                        'blog_meta_title'             => $goc->page_title,
                        'blog_meta_keywords'          => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                        'blog_meta_description'       => $goc->meta_description,
                        'blog_allow_comments'         => $goc->allow_comments,
                        'blog_approve_comments'       => $goc->approve_comments,
                        'blog_status'                 => $goc->category_visibility,
                        'interest_id'                 => $goc->interest_id ? implode(",", $goc->interest_id) : null,
                        'category_id'                 => $goc->category_id,
                        'tags'                        => $goc->tags ? implode(",", $goc->tags) : null,
                        'header'                      => 0,
                        'feature'                     => 0,
                        'blogs_top_read'              => 'No',
                        'blogs_publish_dt'            => $goc->blog_publish_date,
                        'date'                        => today_date(),
                        'time'                        => today_time(),
                        'blogs_update_date'           => today_date(),
                        'blogs_update_time'           => today_time(),
                        'ip'                          => get_client_ip(),
                        'browser'                     => get_client_browser(),
                        'endrosment_by'               => $goc->endros_category ? implode(",", $goc->endros_category) : null,
                    ]);
                } elseif ($goc->feature == '0' && $goc->header == '1') {
                    $add_blog = GocBlog::create([
                        'blog_name'                   => ucwords($goc->blog_name),
                        'blog_slug'                   => strtolower($goc->blog_slug),
                        'blog_description'            => $goc->blog_description,
                        'blog_boiler_text'            => $goc->boiler_text ? $goc->boiler_text : null,
                        'blog_thumbnail'              => $blog_image,
                        'image_type'                  => $ext ? $ext : null,
                        'thumbnail_alt_name'          => $goc->alt_name ? $goc->alt_name : null,
                        'blog_author_id'              => $goc->author_id,
                        'image_source'                => $goc->img_source,
                        'blog_reference_description'  => $goc->reference_description,
                        'blog_disclaimer_description' => $goc->disclaimer_description,
                        'blog_meta_title'             => $goc->page_title,
                        'blog_meta_keywords'          => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                        'blog_meta_description'       => $goc->meta_description,
                        'blog_allow_comments'         => $goc->allow_comments,
                        'blog_approve_comments'       => $goc->approve_comments,
                        'blog_status'                 => $goc->category_visibility,
                        'interest_id'                 => $goc->interest_id ? implode(",", $goc->interest_id) : null,
                        'category_id'                 => $goc->category_id,
                        'tags'                        => $goc->tags ? implode(",", $goc->tags) : null,
                        'header'                      => 0,
                        'feature'                     => 0,
                        'blogs_top_read'              => 'No',
                        'blogs_publish_dt'            => $goc->blog_publish_date,
                        'date'                        => today_date(),
                        'time'                        => today_time(),
                        'blogs_update_date'           => today_date(),
                        'blogs_update_time'           => today_time(),
                        'ip'                          => get_client_ip(),
                        'browser'                     => get_client_browser(),
                        'endrosment_by'               => $goc->endros_category ? implode(",", $goc->endros_category) : null,
                    ]);
                } elseif ($goc->feature == '0' && $goc->header == '2') {
                    $add_blog = GocBlog::create([
                        'blog_name'                   => ucwords($goc->blog_name),
                        'blog_slug'                   => strtolower($goc->blog_slug),
                        'blog_description'            => $goc->blog_description,
                        'blog_boiler_text'            => $goc->boiler_text ? $goc->boiler_text : null,
                        'blog_thumbnail'              => $blog_image,
                        'image_type'                  => $ext ? $ext : null,
                        'thumbnail_alt_name'          => $goc->alt_name ? $goc->alt_name : null,
                        'blog_author_id'              => $goc->author_id,
                        'image_source'                => $goc->img_source,
                        'blog_reference_description'  => $goc->reference_description,
                        'blog_disclaimer_description' => $goc->disclaimer_description,
                        'blog_meta_title'             => $goc->page_title,
                        'blog_meta_keywords'          => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                        'blog_meta_description'       => $goc->meta_description,
                        'blog_allow_comments'         => $goc->allow_comments,
                        'blog_approve_comments'       => $goc->approve_comments,
                        'blog_status'                 => $goc->category_visibility,
                        'interest_id'                 => $goc->interest_id ? implode(",", $goc->interest_id) : null,
                        'category_id'                 => $goc->category_id,
                        'tags'                        => $goc->tags ? implode(",", $goc->tags) : null,
                        'header'                      => 0,
                        'feature'                     => 0,
                        'blogs_top_read'              => 'No',
                        'blogs_publish_dt'            => $goc->blog_publish_date,
                        'date'                        => today_date(),
                        'time'                        => today_time(),
                        'blogs_update_date'           => today_date(),
                        'blogs_update_time'           => today_time(),
                        'ip'                          => get_client_ip(),
                        'browser'                     => get_client_browser(),
                        'endrosment_by'               => $goc->endros_category ? implode(",", $goc->endros_category) : null,
                    ]);
                } elseif ($goc->feature == '0' && $goc->header == '3') {
                    $add_blog = GocBlog::create([
                        'blog_name'                   => ucwords($goc->blog_name),
                        'blog_slug'                   => strtolower($goc->blog_slug),
                        'blog_description'            => $goc->blog_description,
                        'blog_boiler_text'            => $goc->boiler_text ? $goc->boiler_text : null,
                        'blog_thumbnail'              => $blog_image,
                        'image_type'                  => $ext ? $ext : null,
                        'thumbnail_alt_name'          => $goc->alt_name ? $goc->alt_name : null,
                        'blog_author_id'              => $goc->author_id,
                        'image_source'                => $goc->img_source,
                        'blog_reference_description'  => $goc->reference_description,
                        'blog_disclaimer_description' => $goc->disclaimer_description,
                        'blog_meta_title'             => $goc->page_title,
                        'blog_meta_keywords'          => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                        'blog_meta_description'       => $goc->meta_description,
                        'blog_allow_comments'         => $goc->allow_comments,
                        'blog_approve_comments'       => $goc->approve_comments,
                        'blog_status'                 => $goc->category_visibility,
                        'interest_id'                 => $goc->interest_id ? implode(",", $goc->interest_id) : null,
                        'category_id'                 => $goc->category_id,
                        'tags'                        => $goc->tags ? implode(",", $goc->tags) : null,
                        'header'                      => 0,
                        'feature'                     => 0,
                        'blogs_top_read'              => 'No',
                        'blogs_publish_dt'            => $goc->blog_publish_date,
                        'date'                        => today_date(),
                        'time'                        => today_time(),
                        'blogs_update_date'           => today_date(),
                        'blogs_update_time'           => today_time(),
                        'ip'                          => get_client_ip(),
                        'browser'                     => get_client_browser(),
                        'endrosment_by'               => $goc->endros_category ? implode(",", $goc->endros_category) : null,
                    ]);
                } elseif ($goc->feature == '0' && $goc->header == '4') {
                    $add_blog = GocBlog::create([
                        'blog_name'                   => ucwords($goc->blog_name),
                        'blog_slug'                   => strtolower($goc->blog_slug),
                        'blog_description'            => $goc->blog_description,
                        'blog_boiler_text'            => $goc->boiler_text ? $goc->boiler_text : null,
                        'blog_thumbnail'              => $blog_image,
                        'image_type'                  => $ext ? $ext : null,
                        'thumbnail_alt_name'          => $goc->alt_name ? $goc->alt_name : null,
                        'blog_author_id'              => $goc->author_id,
                        'image_source'                => $goc->img_source,
                        'blog_reference_description'  => $goc->reference_description,
                        'blog_disclaimer_description' => $goc->disclaimer_description,
                        'blog_meta_title'             => $goc->page_title,
                        'blog_meta_keywords'          => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                        'blog_meta_description'       => $goc->meta_description,
                        'blog_allow_comments'         => $goc->allow_comments,
                        'blog_approve_comments'       => $goc->approve_comments,
                        'blog_status'                 => $goc->category_visibility,
                        'interest_id'                 => $goc->interest_id ? implode(",", $goc->interest_id) : null,
                        'category_id'                 => $goc->category_id,
                        'tags'                        => $goc->tags ? implode(",", $goc->tags) : null,
                        'header'                      => 0,
                        'feature'                     => 0,
                        'blogs_top_read'              => 'No',
                        'blogs_publish_dt'            => $goc->blog_publish_date,
                        'date'                        => today_date(),
                        'time'                        => today_time(),
                        'blogs_update_date'           => today_date(),
                        'blogs_update_time'           => today_time(),
                        'ip'                          => get_client_ip(),
                        'browser'                     => get_client_browser(),
                        'endrosment_by'               => $goc->endros_category ? implode(",", $goc->endros_category) : null,
                    ]);
                } elseif ($goc->feature == '0' && $goc->header == '5') {
                    $add_blog = GocBlog::create([
                        'blog_name'                   => ucwords($goc->blog_name),
                        'blog_slug'                   => strtolower($goc->blog_slug),
                        'blog_description'            => $goc->blog_description,
                        'blog_boiler_text'            => $goc->boiler_text ? $goc->boiler_text : null,
                        'blog_thumbnail'              => $blog_image,
                        'image_source'                => $goc->img_source,
                        'blog_reference_description'  => $goc->reference_description,
                        'blog_disclaimer_description' => $goc->disclaimer_description,
                        'image_type'                  => $ext ? $ext : null,
                        'thumbnail_alt_name'          => $goc->alt_name ? $goc->alt_name : null,
                        'blog_author_id'              => $goc->author_id,
                        'blog_meta_title'             => $goc->page_title,
                        'blog_meta_keywords'          => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                        'blog_meta_description'       => $goc->meta_description,
                        'blog_allow_comments'         => $goc->allow_comments,
                        'blog_approve_comments'       => $goc->approve_comments,
                        'blog_status'                 => $goc->category_visibility,
                        'interest_id'                 => $goc->interest_id ? implode(",", $goc->interest_id) : null,
                        'category_id'                 => $goc->category_id,
                        'tags'                        => $goc->tags ? implode(",", $goc->tags) : null,
                        'header'                      => 0,
                        'feature'                     => 0,
                        'blogs_top_read'              => 'No',
                        'blogs_publish_dt'            => $goc->blog_publish_date,
                        'date'                        => today_date(),
                        'time'                        => today_time(),
                        'blogs_update_date'           => today_date(),
                        'blogs_update_time'           => today_time(),
                        'ip'                          => get_client_ip(),
                        'browser'                     => get_client_browser(),
                        'endrosment_by'               => $goc->endros_category ? implode(",", $goc->endros_category) : null,
                    ]);
                } elseif ($goc->feature == '1' && $goc->header == '0') {
                    $add_blog = GocBlog::create([
                        'blog_name'                   => ucwords($goc->blog_name),
                        'blog_slug'                   => strtolower($goc->blog_slug),
                        'blog_description'            => $goc->blog_description,
                        'blog_boiler_text'            => $goc->boiler_text ? $goc->boiler_text : null,
                        'blog_thumbnail'              => $blog_image,
                        'image_type'                  => $ext ? $ext : null,
                        'thumbnail_alt_name'          => $goc->alt_name ? $goc->alt_name : null,
                        'blog_author_id'              => $goc->author_id,
                        'image_source'                => $goc->img_source,
                        'blog_reference_description'  => $goc->reference_description,
                        'blog_disclaimer_description' => $goc->disclaimer_description,
                        'blog_meta_title'             => $goc->page_title,
                        'blog_meta_keywords'          => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                        'blog_meta_description'       => $goc->meta_description,
                        'blog_allow_comments'         => $goc->allow_comments,
                        'blog_approve_comments'       => $goc->approve_comments,
                        'blog_status'                 => $goc->category_visibility,
                        'interest_id'                 => $goc->interest_id ? implode(",", $goc->interest_id) : null,
                        'category_id'                 => $goc->category_id,
                        'tags'                        => $goc->tags ? implode(",", $goc->tags) : null,
                        'header'                      => 0,
                        'feature'                     => 0,
                        'blogs_top_read'              => 'No',
                        'blogs_publish_dt'            => $goc->blog_publish_date,
                        'date'                        => today_date(),
                        'time'                        => today_time(),
                        'blogs_update_date'           => today_date(),
                        'blogs_update_time'           => today_time(),
                        'ip'                          => get_client_ip(),
                        'browser'                     => get_client_browser(),
                        'endrosment_by'               => $goc->endros_category ? implode(",", $goc->endros_category) : null,
                    ]);
                } elseif ($goc->feature == '1' && $goc->header == '1') {
                    $add_blog = GocBlog::create([
                        'blog_name'                   => ucwords($goc->blog_name),
                        'blog_slug'                   => strtolower($goc->blog_slug),
                        'blog_description'            => $goc->blog_description,
                        'blog_boiler_text'            => $goc->boiler_text ? $goc->boiler_text : null,
                        'blog_thumbnail'              => $blog_image,
                        'image_type'                  => $ext ? $ext : null,
                        'thumbnail_alt_name'          => $goc->alt_name ? $goc->alt_name : null,
                        'blog_author_id'              => $goc->author_id,
                        'image_source'                => $goc->img_source,
                        'blog_reference_description'  => $goc->reference_description,
                        'blog_disclaimer_description' => $goc->disclaimer_description,
                        'blog_meta_title'             => $goc->page_title,
                        'blog_meta_keywords'          => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                        'blog_meta_description'       => $goc->meta_description,
                        'blog_allow_comments'         => $goc->allow_comments,
                        'blog_approve_comments'       => $goc->approve_comments,
                        'blog_status'                 => $goc->category_visibility,
                        'interest_id'                 => $goc->interest_id ? implode(",", $goc->interest_id) : null,
                        'category_id'                 => $goc->category_id,
                        'tags'                        => $goc->tags ? implode(",", $goc->tags) : null,
                        'header'                      => 0,
                        'feature'                     => 0,
                        'blogs_top_read'              => 'No',
                        'blogs_publish_dt'            => $goc->blog_publish_date,
                        'date'                        => today_date(),
                        'time'                        => today_time(),
                        'blogs_update_date'           => today_date(),
                        'blogs_update_time'           => today_time(),
                        'ip'                          => get_client_ip(),
                        'browser'                     => get_client_browser(),
                        'endrosment_by'               => $goc->endros_category ? implode(",", $goc->endros_category) : null,
                    ]);
                } elseif ($goc->feature == '1' && $goc->header == '2') {
                    $add_blog = GocBlog::create([
                        'blog_name'                   => ucwords($goc->blog_name),
                        'blog_slug'                   => strtolower($goc->blog_slug),
                        'blog_description'            => $goc->blog_description,
                        'blog_boiler_text'            => $goc->boiler_text ? $goc->boiler_text : null,
                        'blog_thumbnail'              => $blog_image,
                        'image_type'                  => $ext ? $ext : null,
                        'thumbnail_alt_name'          => $goc->alt_name ? $goc->alt_name : null,
                        'blog_author_id'              => $goc->author_id,
                        'image_source'                => $goc->img_source,
                        'blog_reference_description'  => $goc->reference_description,
                        'blog_disclaimer_description' => $goc->disclaimer_description,
                        'blog_meta_title'             => $goc->page_title,
                        'blog_meta_keywords'          => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                        'blog_meta_description'       => $goc->meta_description,
                        'blog_allow_comments'         => $goc->allow_comments,
                        'blog_approve_comments'       => $goc->approve_comments,
                        'blog_status'                 => $goc->category_visibility,
                        'interest_id'                 => $goc->interest_id ? implode(",", $goc->interest_id) : null,
                        'category_id'                 => $goc->category_id,
                        'tags'                        => $goc->tags ? implode(",", $goc->tags) : null,
                        'header'                      => 0,
                        'feature'                     => 0,
                        'blogs_top_read'              => 'No',
                        'blogs_publish_dt'            => $goc->blog_publish_date,
                        'date'                        => today_date(),
                        'time'                        => today_time(),
                        'blogs_update_date'           => today_date(),
                        'blogs_update_time'           => today_time(),
                        'ip'                          => get_client_ip(),
                        'browser'                     => get_client_browser(),
                        'endrosment_by'               => $goc->endros_category ? implode(",", $goc->endros_category) : null,
                    ]);
                } elseif ($goc->feature == '1' && $goc->header == '3') {
                    $add_blog = GocBlog::create([
                        'blog_name'                   => ucwords($goc->blog_name),
                        'blog_slug'                   => strtolower($goc->blog_slug),
                        'blog_description'            => $goc->blog_description,
                        'blog_boiler_text'            => $goc->boiler_text ? $goc->boiler_text : null,
                        'blog_thumbnail'              => $blog_image,
                        'image_type'                  => $ext ? $ext : null,
                        'thumbnail_alt_name'          => $goc->alt_name ? $goc->alt_name : null,
                        'blog_author_id'              => $goc->author_id,
                        'image_source'                => $goc->img_source,
                        'blog_reference_description'  => $goc->reference_description,
                        'blog_disclaimer_description' => $goc->disclaimer_description,
                        'blog_meta_title'             => $goc->page_title,
                        'blog_meta_keywords'          => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                        'blog_meta_description'       => $goc->meta_description,
                        'blog_allow_comments'         => $goc->allow_comments,
                        'blog_approve_comments'       => $goc->approve_comments,
                        'blog_status'                 => $goc->category_visibility,
                        'interest_id'                 => $goc->interest_id ? implode(",", $goc->interest_id) : null,
                        'category_id'                 => $goc->category_id,
                        'tags'                        => $goc->tags ? implode(",", $goc->tags) : null,
                        'header'                      => 0,
                        'feature'                     => 0,
                        'blogs_top_read'              => 'No',
                        'blogs_publish_dt'            => $goc->blog_publish_date,
                        'date'                        => today_date(),
                        'time'                        => today_time(),
                        'blogs_update_date'           => today_date(),
                        'blogs_update_time'           => today_time(),
                        'ip'                          => get_client_ip(),
                        'browser'                     => get_client_browser(),
                        'endrosment_by'               => $goc->endros_category ? implode(",", $goc->endros_category) : null,
                    ]);
                } elseif ($goc->feature == '1' && $goc->header == '4') {
                    $add_blog = GocBlog::create([
                        'blog_name'                   => ucwords($goc->blog_name),
                        'blog_slug'                   => strtolower($goc->blog_slug),
                        'blog_description'            => $goc->blog_description,
                        'blog_boiler_text'            => $goc->boiler_text ? $goc->boiler_text : null,
                        'blog_thumbnail'              => $blog_image,
                        'image_type'                  => $ext ? $ext : null,
                        'thumbnail_alt_name'          => $goc->alt_name ? $goc->alt_name : null,
                        'blog_author_id'              => $goc->author_id,
                        'image_source'                => $goc->img_source,
                        'blog_reference_description'  => $goc->reference_description,
                        'blog_disclaimer_description' => $goc->disclaimer_description,
                        'blog_meta_title'             => $goc->page_title,
                        'blog_meta_keywords'          => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                        'blog_meta_description'       => $goc->meta_description,
                        'blog_allow_comments'         => $goc->allow_comments,
                        'blog_approve_comments'       => $goc->approve_comments,
                        'blog_status'                 => $goc->category_visibility,
                        'interest_id'                 => $goc->interest_id ? implode(",", $goc->interest_id) : null,
                        'category_id'                 => $goc->category_id,
                        'tags'                        => $goc->tags ? implode(",", $goc->tags) : null,
                        'header'                      => 0,
                        'feature'                     => 0,
                        'blogs_top_read'              => 'No',
                        'blogs_publish_dt'            => $goc->blog_publish_date,
                        'date'                        => today_date(),
                        'time'                        => today_time(),
                        'blogs_update_date'           => today_date(),
                        'blogs_update_time'           => today_time(),
                        'ip'                          => get_client_ip(),
                        'browser'                     => get_client_browser(),
                        'endrosment_by'               => $goc->endros_category ? implode(",", $goc->endros_category) : null,
                    ]);
                } elseif ($goc->feature == '1' && $goc->header == '5') {
                    $add_blog = GocBlog::create([
                        'blog_name'                   => ucwords($goc->blog_name),
                        'blog_slug'                   => strtolower($goc->blog_slug),
                        'blog_description'            => $goc->blog_description,
                        'blog_boiler_text'            => $goc->boiler_text ? $goc->boiler_text : null,
                        'blog_thumbnail'              => $blog_image,
                        'image_type'                  => $ext ? $ext : null,
                        'thumbnail_alt_name'          => $goc->alt_name ? $goc->alt_name : null,
                        'blog_author_id'              => $goc->author_id,
                        'image_source'                => $goc->img_source,
                        'blog_reference_description'  => $goc->reference_description,
                        'blog_disclaimer_description' => $goc->disclaimer_description,
                        'blog_meta_title'             => $goc->page_title,
                        'blog_meta_keywords'          => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                        'blog_meta_description'       => $goc->meta_description,
                        'blog_allow_comments'         => $goc->allow_comments,
                        'blog_approve_comments'       => $goc->approve_comments,
                        'blog_status'                 => $goc->category_visibility,
                        'interest_id'                 => $goc->interest_id ? implode(",", $goc->interest_id) : null,
                        'category_id'                 => $goc->category_id,
                        'tags'                        => $goc->tags ? implode(",", $goc->tags) : null,
                        'header'                      => 0,
                        'feature'                     => 0,
                        'blogs_top_read'              => 'No',
                        'blogs_publish_dt'            => $goc->blog_publish_date,
                        'date'                        => today_date(),
                        'time'                        => today_time(),
                        'blogs_update_date'           => today_date(),
                        'blogs_update_time'           => today_time(),
                        'ip'                          => get_client_ip(),
                        'browser'                     => get_client_browser(),
                        'endrosment_by'               => $goc->endros_category ? implode(",", $goc->endros_category) : null,
                    ]);
                } else {
                    dd('Add sch/drft conflict');
                }
            } elseif ($goc->category_visibility == 'draft') {
                $add_blog = GocBlog::create([
                    'blog_name'                   => ucwords($goc->blog_name),
                    'blog_slug'                   => strtolower($goc->blog_slug),
                    'blog_description'            => $goc->blog_description,
                    'blog_boiler_text'            => $goc->boiler_text ? $goc->boiler_text : null,
                    'blog_thumbnail'              => $blog_image,
                    'image_type'                  => $ext ? $ext : null,
                    'thumbnail_alt_name'          => $goc->alt_name ? $goc->alt_name : null,
                    'blog_author_id'              => $goc->author_id,
                    'image_source'                => $goc->img_source,
                    'blog_reference_description'  => $goc->reference_description ? $goc->reference_description : null,
                    'blog_disclaimer_description' => $goc->disclaimer_description ? $goc->disclaimer_description : null,
                    'blog_meta_title'             => $goc->page_title,
                    'blog_meta_keywords'          => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                    'blog_meta_description'       => $goc->meta_description,
                    'blog_allow_comments'         => $goc->allow_comments,
                    'blog_approve_comments'       => $goc->approve_comments,
                    'blog_status'                 => 'draft',
                    'interest_id'                 => $goc->interest_id ? implode(",", $goc->interest_id) : null,
                    'category_id'                 => $goc->category_id,
                    'tags'                        => $goc->tags ? implode(",", $goc->tags) : null,
                    'header'                      => 0,
                    'feature'                     => 0,
                    'blogs_top_read'              => 'No',
                    'blogs_publish_dt'            => null,
                    'date'                        => today_date(),
                    'time'                        => today_time(),
                    'blogs_update_date'           => today_date(),
                    'blogs_update_time'           => today_time(),
                    'ip'                          => get_client_ip(),
                    'browser'                     => get_client_browser(),
                    'endrosment_by'               => $goc->endros_category ? implode(",", $goc->endros_category) : null,
                ]);
            }
            // } else {
            // $add_blog = GocBlog::create([
            //     'blog_name' => ucwords($goc->blog_name),
            //     'blog_slug' => strtolower($goc->blog_slug),
            //     'blog_description' => $goc->blog_description,
            //     'blog_boiler_text' => $goc->boiler_text ? $goc->boiler_text : null,
            //     'blog_thumbnail' => $blog_image,
            //     'image_type' => $ext ? $ext : null,
            //     'thumbnail_alt_name' => $goc->alt_name ? $goc->alt_name : null,
            //     'blog_author_id' => Auth::user()->u_id,
            //     'image_source' => $goc->img_source,
            //     'blog_reference_description' => $goc->reference_description ? $goc->reference_description : null,
            //     'blog_disclaimer_description' => $goc->disclaimer_description ? $goc->disclaimer_description : null,
            //     'blog_meta_title' => $goc->page_title,
            //     'blog_meta_keywords' => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
            //     'blog_meta_description' => $goc->meta_description,
            //     'blog_allow_comments' => $goc->allow_comments,
            //     'blog_approve_comments' => $goc->approve_comments,
            //     'blog_status' => 'draft',
            //     'interest_id' => $goc->interest_id ? implode(",", $goc->interest_id) : null,
            //     'category_id' => $goc->category_id,
            //     'tags' => $goc->tags ? implode(",", $goc->tags) : null,
            //     'header' => 0,
            //     'feature' => 0,
            //     'blogs_top_read' => 'No',
            //     'blogs_publish_dt' => null,
            //     'date' => today_date(),
            //     'time' => today_time(),
            //     'blogs_update_date' => today_date(),
            //     'blogs_update_time' => today_time(),
            //     'ip' => get_client_ip(),
            //     'browser' => get_client_browser(),
            // ]);
            // }
            $truncated_blog_name = substr($goc->blog_name, 0, 20);
            $add_logs            = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Blog Added',
                'activity_notes' => $truncated_blog_name . "blog has been created",
                'id'             => $add_blog->blog_id,
                'id_source'      => 'Blog',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            $add_logs_specific = GocBlogActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Blog Added',
                'activity_notes' => $truncated_blog_name . "blog has been created",
                'id'             => $add_blog->blog_id,
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);

            // return redirect()->to(route('manage_blogs', ['success' => 'added']))->with('success', 'blog added');
            return response()->json([
                'status' => 200,
            ]);
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function delete_blog_post(Request $goc, $status)
    {
        if (Auth::check() && in_array("articleD", request()->user_right)) {
            $delete_cat_id = explode(",", $goc->selected_cat_id);
            foreach ($delete_cat_id as $delete_category) {
                $get_blog_name = GocBlog::where('blog_id', $delete_category)->select('blog_name')->first();
                $get_blog_name = $get_blog_name->blog_name;
                $blog_name     = substr($get_blog_name, 0, 30);
                //    dd($blog_name);
                $add_logs = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Blog Deleted',
                    'activity_notes' => ucwords($blog_name) . " blog has been deleted.",
                    'id'             => $delete_category,
                    'id_source'      => 'Blog',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                $add_logs_specific = GocBlogActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Blog Deleted',
                    'activity_notes' => ucwords($blog_name) . " blog has been deleted.",
                    'id'             => $delete_category,
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                $delete_category = GocBlog::whereIn("blog_id", $delete_cat_id)->delete();
            }
            return redirect()->to(route('manage_blogs', ['success' => 'deleted']))->with('success', 'Pending blog deleted');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function get_blog_details(Request $goc, $category_id)
    {
        if (Auth::check()) {
            // dd($category_id);
            $get_blog    = GocBlog::where('blog_id', Crypt::decryptString($category_id))->first();
            $get_history = GocActivityLogs::where('id', Crypt::decryptString($category_id))->where('id_source', "Blog")->get();
            return response()->json([
                'status'           => 200,
                'category'         => $get_blog,
                'category_history' => $get_history,
            ]);
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_blog($blog_id, string $source = null)
    {
        if (Auth::check() && in_array("articleW", request()->user_right)) {
            // dd($blog_id);
            $blog = GocBlog::where('blog_id', Crypt::decryptString($blog_id))->first();
            // dd($source);
            $source = $source;
            return view('pages.Blogs.blogs.edit_blogs', compact('blog', 'source'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_blog_post(Request $goc)
    {
        // dd($goc);
        if (Auth::check() && in_array("articleW", request()->user_right)) {
            // dd(today_date());
            $blog_image = "";
            $ext        = "null";
            $get_blog   = GocBlog::where("blog_id", Crypt::decryptString($goc->edit_blog_id))->first();
            // dd($get_blog->blogs_publish_dt);
            // dd($get_blog);
            $author_id    = $get_blog->blog_author_id;
            $publish_date = $get_blog->blog_publish_dt;
            $create_date  = $get_blog->date;
            $create_time  = $get_blog->time;
            if (request()->hasFile('blog_image')) {
                $file       = $goc->file('blog_image');
                $ext        = $file->getClientOriginalExtension();
                $filename   = $file->getClientOriginalName();
                $blog_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                $file->move(public_path('assets/blog_image'), $blog_image);
                $thumb = Image::make(public_path('assets/blog_image') . "/" . $blog_image)->resize(200, 100, function ($constraint) {
                    $constraint->aspectRatio();
                });
                $thumb->save(public_path('assets/blog_image_thumbnails') . "/" . $blog_image);
            } else {
                $blog_image = $get_blog->blog_thumbnail;
                $ext        = $get_blog->image_type;
            }
            // if (Auth::user()->role_id == 1) {
            if ($goc->category_visibility == 'publish' && $get_blog->blog_status == "publish") {
                $publish_date = $get_blog->blogs_publish_dt ? $get_blog->blogs_publish_dt : $goc->today_date;
                $update_blog  = GocBlog::where("blog_id", Crypt::decryptString($goc->edit_blog_id))->update([
                    'blog_name'                   => ucwords($goc->blog_name),
                    'blog_slug'                   => strtolower($goc->blog_slug),
                    'blog_description'            => $goc->blog_description,
                    'blog_boiler_text'            => $goc->boiler_text ? $goc->boiler_text : null,
                    'blog_thumbnail'              => $blog_image,
                    'image_type'                  => $ext,
                    'thumbnail_alt_name'          => $goc->alt_name ? $goc->alt_name : null,
                    'blog_author_id'              => $goc->author_id,
                    'image_source'                => $goc->img_source,
                    'blog_reference_description'  => $goc->reference_description,
                    'blog_disclaimer_description' => $goc->disclaimer_description,
                    'blog_meta_title'             => $goc->page_title,
                    'blog_meta_keywords'          => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                    'blog_meta_description'       => $goc->meta_description,
                    'blog_allow_comments'         => $goc->allow_comments,
                    'blog_approve_comments'       => $goc->approve_comments,
                    'blog_status'                 => $goc->category_visibility,
                    'interest_id'                 => $goc->interest_id ? implode(",", $goc->interest_id) : null,
                    'category_id'                 => $goc->category_id,
                    'tags'                        => $goc->tags,
                    'header'                      => $goc->header,
                    'feature'                     => $goc->feature,
                    'blogs_top_read'              => $goc->top_read,
                    'blogs_publish_dt'            => $publish_date,
                    'date'                        => $create_date,
                    'time'                        => $create_time,
                    'blogs_update_date'           => today_date(),
                    'blogs_update_time'           => today_time(),
                    'review'                      => 'Pending',
                    'ip'                          => get_client_ip(),
                    'browser'                     => get_client_browser(),
                    'endrosment_by'               => $goc->endros_category ? implode(",", $goc->endros_category) : null,
                ]);
            } else if ($goc->category_visibility == 'publish' && $get_blog->blog_status == "scheduled") {
                $publish_date = $get_blog->blogs_publish_dt ? $get_blog->blogs_publish_dt : $goc->today_date;
                $update_blog  = GocBlog::where("blog_id", Crypt::decryptString($goc->edit_blog_id))->update([
                    'blog_name'                   => ucwords($goc->blog_name),
                    'blog_slug'                   => strtolower($goc->blog_slug),
                    'blog_description'            => $goc->blog_description,
                    'blog_boiler_text'            => $goc->boiler_text ? $goc->boiler_text : null,
                    'blog_thumbnail'              => $blog_image,
                    'image_type'                  => $ext,
                    'thumbnail_alt_name'          => $goc->alt_name ? $goc->alt_name : null,
                    'blog_author_id'              => $goc->author_id,
                    'image_source'                => $goc->img_source,
                    'blog_reference_description'  => $goc->reference_description,
                    'blog_disclaimer_description' => $goc->disclaimer_description,
                    'blog_meta_title'             => $goc->page_title,
                    'blog_meta_keywords'          => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                    'blog_meta_description'       => $goc->meta_description,
                    'blog_allow_comments'         => $goc->allow_comments,
                    'blog_approve_comments'       => $goc->approve_comments,
                    'blog_status'                 => $goc->category_visibility,
                    'interest_id'                 => $goc->interest_id ? implode(",", $goc->interest_id) : null,
                    'category_id'                 => $goc->category_id,
                    'tags'                        => $goc->tags,
                    'header'                      => $goc->header,
                    'feature'                     => $goc->feature,
                    'blogs_top_read'              => $goc->top_read,
                    'blogs_publish_dt'            => $goc->today_date,
                    'date'                        => $create_date,
                    'time'                        => $create_time,
                    'blogs_update_date'           => today_date(),
                    'blogs_update_time'           => today_time(),
                    'review'                      => 'Pending',
                    'ip'                          => get_client_ip(),
                    'browser'                     => get_client_browser(),
                    'endrosment_by'               => $goc->endros_category ? implode(",", $goc->endros_category) : null,
                ]);
            } else if ($goc->category_visibility == 'publish' && $get_blog->blog_status == "draft") {
                $publish_date = $get_blog->blogs_publish_dt ? $get_blog->blogs_publish_dt : $goc->today_date;
                $update_blog  = GocBlog::where("blog_id", Crypt::decryptString($goc->edit_blog_id))->update([
                    'blog_name'                   => ucwords($goc->blog_name),
                    'blog_slug'                   => strtolower($goc->blog_slug),
                    'blog_description'            => $goc->blog_description,
                    'blog_boiler_text'            => $goc->boiler_text ? $goc->boiler_text : null,
                    'blog_thumbnail'              => $blog_image,
                    'image_type'                  => $ext,
                    'thumbnail_alt_name'          => $goc->alt_name ? $goc->alt_name : null,
                    'blog_author_id'              => $goc->author_id,
                    'image_source'                => $goc->img_source,
                    'blog_reference_description'  => $goc->reference_description,
                    'blog_disclaimer_description' => $goc->disclaimer_description,
                    'blog_meta_title'             => $goc->page_title,
                    'blog_meta_keywords'          => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                    'blog_meta_description'       => $goc->meta_description,
                    'blog_allow_comments'         => $goc->allow_comments,
                    'blog_approve_comments'       => $goc->approve_comments,
                    'blog_status'                 => $goc->category_visibility,
                    'interest_id'                 => $goc->interest_id ? implode(",", $goc->interest_id) : null,
                    'category_id'                 => $goc->category_id,
                    'tags'                        => $goc->tags,
                    'header'                      => $goc->header,
                    'feature'                     => $goc->feature,
                    'blogs_top_read'              => $goc->top_read,
                    'blogs_publish_dt'            => $goc->today_date,
                    'date'                        => $create_date,
                    'time'                        => $create_time,
                    'blogs_update_date'           => today_date(),
                    'blogs_update_time'           => today_time(),
                    'review'                      => 'Pending',
                    'ip'                          => get_client_ip(),
                    'browser'                     => get_client_browser(),
                    'endrosment_by'               => $goc->endros_category ? implode(",", $goc->endros_category) : null,
                ]);
            } elseif ($goc->category_visibility == 'scheduled') {
                $publish_date = $publish_date ? $publish_date : $goc->blogs_publish_dt;
                $update_blog  = GocBlog::where("blog_id", Crypt::decryptString($goc->edit_blog_id))->update([
                    'blog_name'                   => ucwords($goc->blog_name),
                    'blog_slug'                   => strtolower($goc->blog_slug),
                    'blog_description'            => $goc->blog_description,
                    'blog_boiler_text'            => $goc->boiler_text ? $goc->boiler_text : null,
                    'blog_thumbnail'              => $blog_image,
                    'image_type'                  => $ext ? $ext : null,
                    'thumbnail_alt_name'          => $goc->alt_name ? $goc->alt_name : null,
                    'blog_author_id'              => $goc->author_id,
                    'image_source'                => $goc->img_source,
                    'blog_reference_description'  => $goc->reference_description,
                    'blog_disclaimer_description' => $goc->disclaimer_description,
                    'blog_meta_title'             => $goc->page_title,
                    'blog_meta_keywords'          => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                    'blog_meta_description'       => $goc->meta_description,
                    'blog_allow_comments'         => $goc->allow_comments,
                    'blog_approve_comments'       => $goc->approve_comments,
                    'blog_status'                 => $goc->category_visibility,
                    'interest_id'                 => $goc->interest_id ? implode(",", $goc->interest_id) : null,
                    'category_id'                 => $goc->category_id,
                    'tags'                        => $goc->tags,
                    'header'                      => 0,
                    'feature'                     => 0,
                    'blogs_publish_dt'            => $goc->blog_publish_date,
                    'date'                        => $create_date,
                    'time'                        => $create_time,
                    'blogs_update_date'           => today_date(),
                    'blogs_update_time'           => today_time(),
                    'review'                      => 'Pending',
                    'ip'                          => get_client_ip(),
                    'browser'                     => get_client_browser(),
                    'endrosment_by'               => $goc->endros_category ? implode(",", $goc->endros_category) : null,
                ]);
            } elseif ($goc->category_visibility == 'draft') {
                $update_blog = GocBlog::where("blog_id", Crypt::decryptString($goc->edit_blog_id))->update([
                    'blog_name'                   => ucwords($goc->blog_name),
                    'blog_slug'                   => strtolower($goc->blog_slug),
                    'blog_description'            => $goc->blog_description,
                    'blog_boiler_text'            => $goc->boiler_text ? $goc->boiler_text : null,
                    'blog_thumbnail'              => $blog_image,
                    'image_type'                  => $ext ? $ext : null,
                    'thumbnail_alt_name'          => $goc->alt_name ? $goc->alt_name : null,
                    'blog_author_id'              => $goc->author_id,
                    'image_source'                => $goc->img_source,
                    'blog_reference_description'  => $goc->reference_description ? $goc->reference_description : null,
                    'blog_disclaimer_description' => $goc->disclaimer_description ? $goc->disclaimer_description : null,
                    'blog_meta_title'             => $goc->page_title,
                    'blog_meta_keywords'          => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                    'blog_meta_description'       => $goc->meta_description,
                    'blog_allow_comments'         => $goc->allow_comments,
                    'blog_approve_comments'       => $goc->approve_comments,
                    'blog_status'                 => 'draft',
                    'interest_id'                 => $goc->interest_id ? implode(",", $goc->interest_id) : null,
                    'category_id'                 => $goc->category_id,
                    'tags'                        => $goc->tags,
                    'header'                      => 0,
                    'feature'                     => 0,
                    'blogs_top_read'              => 'No',
                    'blogs_publish_dt'            => null,
                    'date'                        => $create_date,
                    'time'                        => $create_time,
                    'blogs_update_date'           => today_date(),
                    'blogs_update_time'           => today_time(),
                    'review'                      => 'Pending',
                    'ip'                          => get_client_ip(),
                    'browser'                     => get_client_browser(),
                    'endrosment_by'               => $goc->endros_category ? implode(",", $goc->endros_category) : null,
                ]);
            }
            // } else {
            // $update_blog = GocBlog::where("blog_id", Crypt::decryptString($goc->edit_blog_id))->update([
            //     'blog_name' => ucwords($goc->blog_name),
            //     'blog_slug' => strtolower($goc->blog_slug),
            //     'blog_description' => $goc->blog_description,
            //     'blog_boiler_text' => $goc->boiler_text? $goc->boiler_text:null,
            //     'blog_thumbnail' => $blog_image,
            //     'image_type' => $ext ? $ext : null,
            //     'thumbnail_alt_name' => $goc->alt_name ? $goc->alt_name : null,
            //     'blog_author_id' => $goc->author_id,
            //     'image_source' => $goc->img_source,
            //     'blog_reference_description' => $goc->reference_description ? $goc->reference_description : null,
            //     'blog_disclaimer_description' => $goc->disclaimer_description ? $goc->disclaimer_description : null,
            //     'blog_meta_title' => $goc->page_title,
            //     'blog_meta_keywords' => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
            //     'blog_meta_description' => $goc->meta_description,
            //     'blog_allow_comments' => $goc->allow_comments,
            //     'blog_approve_comments' => $goc->approve_comments,
            //     'blog_status' => 'draft',
            //     'interest_id' => $goc->interest_id ? implode(",", $goc->interest_id) : null,
            //     'category_id' => $goc->category_id,
            //     'tags' => $goc->tags,
            //     'header' => 0,
            //     'feature' => 0,
            //     'blogs_top_read' => 'No',
            //     'blogs_publish_dt' => null,
            //     'date' => $create_date,
            //     'time' => $create_time,
            //     'blogs_update_date' => today_date(),
            //     'blogs_update_time' => today_time(),
            //     'review'=>'Pending',
            //     'ip' => get_client_ip(),
            //     'browser' => get_client_browser(),
            // ]);
            // }
            // dd($status);
            $truncated_blog_name = substr($goc->blog_name, 0, 20);
            $add_logs            = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Blog Modified',
                'activity_notes' => $truncated_blog_name . "blog has been modified",
                'id'             => Crypt::decryptString($goc->edit_blog_id),
                'id_source'      => 'Blog',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            $add_logs_specific = GocBlogActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Blog Modified',
                'activity_notes' => $truncated_blog_name . "blog has been modified",
                'id'             => Crypt::decryptString($goc->edit_blog_id),
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            // dd($goc->source_name);
            if ($goc->source_name == "review_page") {
                return response()->json([
                    'status' => 201,
                ]);
            } else if ($goc->source_name == "userPreview_page") {
                return response()->json([
                    'status' => 202,
                ]);
            } else {
                return response()->json([
                    'status' => 200,
                ]);
            }

            // return redirect()->to(route('manage_blogs', ['success' => 'modified']))->with('success', 'blog modified');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function blog_filter(Request $goc)
    {
        if (Auth::check()) {
            $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
            // dd($goc->blog_name);
            if (! empty($goc->blog_name)) {
                $status       = "Search";
                $publish_data = [];
                $sch_data     = [];
                $draft_data   = [];
                $pub_count    = 0;
                $sch_count    = 0;
                $draft_count  = 0;
                $name         = $goc->blog_name;
                $blog_name    = ucwords(strtolower(str_replace(' ', '', $goc->blog_name)));
                $result       = GocBlog::whereRaw('LOWER(REPLACE(blog_name," ","")) LIKE ?', ['%' . $blog_name . '%'])->whereNotIn('review', ['No update'])->orderBy('blog_id', 'DESC')->paginate(50);
                $data         = $result;
                $result_count = GocBlog::whereRaw('LOWER(REPLACE(blog_name," ","")) LIKE ?', ['%' . $blog_name . '%'])->whereNotIn('review', ['No update'])->orderBy('blog_id', 'DESC')->count();
                // dd($name);
                return view('pages.Blogs.blogs.manage_blogs', compact('status', 'data', 'result', 'name', 'blog_name', 'result_count', 'pub_count', 'draft_count', 'sch_count', 'sch_data', 'publish_data', 'draft_data'));
            } else {
                $status       = '';
                $data         = GocBlog::all();
                $publish_data = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->whereNotIn('review', ['No update'])->orderBy('blog_id', 'DESC')->paginate(50);
                $sch_data     = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])->whereNotIn('review', ['No update'])->orderBy('blog_id', 'DESC')->paginate(50);
                // $publish_data = GocBlog::where('blog_status', 'publish')->orderBy('blog_id', 'DESC')->paginate(50);
                // $sch_data = GocBlog::where('blog_status', 'scheduled')->orderBy('blog_id', 'DESC')->paginate(50);
                $draft_data = GocBlog::where('blog_status', 'draft')->orderBy('blog_id', 'DESC')->paginate(50);
                // dd($data);
                $pub_count   = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->whereNotIn('review', ['No update'])->orderBy('blog_id', 'DESC')->count();
                $sch_count   = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])->whereNotIn('review', ['No update'])->orderBy('blog_id', 'DESC')->count();
                $draft_count = GocBlog::where('blog_status', 'draft')->orderBy('blog_id', 'DESC')->count();
                return view('pages.Blogs.blogs.manage_blogs', compact('status', 'data', 'pub_count', 'draft_count', 'sch_count', 'sch_data', 'publish_data', 'draft_data'));
            }
            return view('pages.Blogs.blogs.manage_blogs');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function check_slug(Request $goc)
    {
        // dd($goc->input('slug'));
        $slug         = $goc->input('slug');
        $existingSlug = GocBlog::where('blog_slug', $slug)->exists();
        return response()->json(['exists' => $existingSlug]);
    }
    public function update_blog_visibilty(Request $goc)
    {
        if (Auth::check() && in_array("articleR", request()->user_right)) {
            // dd($goc);
            $blog = GocBlog::where('blog_id', $goc->id)->first();
            if ($blog) {
                if ($goc->status == 'Hide') {
                    $blog->update(['blog_visibility' => 'Hide']);
                } else {
                    $blog->update(['blog_visibility' => 'Show']);
                }
                $truncated_blog_name = substr($blog->blog_name, 0, 20);
                $add_logs            = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Blog visibility Update',
                    'activity_notes' => ucwords($truncated_blog_name) . " Blog has been Updated.",
                    'id'             => $goc->id,
                    'id_source'      => 'Blog',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                $add_logs_specific = GocBlogActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Blog visibility Update',
                    'activity_notes' => ucwords($truncated_blog_name) . " Blog has been Updated.",
                    'id'             => $goc->id,
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                return response()->json(['message' => 'Blog status updated successfully'], 200);
            } else {
                return response()->json(['error' => 'Blog not found'], 404);
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }

    public function manage_blog_category()
    {
        if (Auth::check() && in_array("articleR", request()->user_right)) {
            $get_category = ZBlogCategoryConfig::paginate(50);
            return view('pages.Blogs.blogCategory.manage_blog_category', compact('get_category'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_blog_category()
    {
        if (Auth::check() && in_array("articleW", request()->user_right)) {
            return view('pages.Blogs.blogCategory.add_blogcategory');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_blog_category_post(Request $goc)
    {
        // dd($goc);
        if (Auth::check() && in_array("articleW", request()->user_right)) {
            $category_image = "";
            if (request()->hasFile('category_image')) {
                $file           = $goc->file('category_image');
                $ext            = $file->getClientOriginalExtension();
                $filename       = $file->getClientOriginalName();
                $category_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                $file->move(public_path('assets/blog_category_image'), $category_image);
                $thumb = Image::make(public_path('assets/blog_category_image') . "/" . $category_image)->resize(200, 100, function ($constraint) {
                    $constraint->aspectRatio();
                });
                $thumb->save(public_path('assets/blog_category_image_thumbnails') . "/" . $category_image);
            }
            $add_blog_category = ZBlogCategoryConfig::create([
                'category_name'          => ucwords($goc->category_name),
                'category_slug'          => strtolower($goc->category_slug),
                'category_description'   => $goc->category_description,
                'category_thumbnail'     => $category_image,
                'thumbnail_alt_name'     => $goc->alt_name,
                'image_source'           => $goc->img_source,
                'category_parant_id'     => $goc->parent_category_id,
                'is_visible'             => $goc->category_visibility,
                'category_status'        => $goc->category_status,
                'category_publish_date'  => $goc->category_publish_date,
                'category_page_title'    => ucwords($goc->page_title),
                'category_meta_keywords' => $goc->meta_keywords,
                'category_meta_desc'     => $goc->meta_description,
                'date'                   => today_date(),
                'time'                   => today_time(),
                'ip'                     => get_client_ip(),
                'browser'                => get_client_browser(),
            ]);
            $add_logs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Blog Category Added',
                'activity_notes' => ucwords($goc->category_name) . "blog category has been created",
                'id'             => $add_blog_category->category_id,
                'id_source'      => 'Blog Category',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            return redirect()->to(route('manage_blog_category', ['success' => 'added']))->with('success', 'blog category added');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function get_blog_category_details(Request $goc, $category_id)
    {
        if (Auth::check()) {
            // dd($category_id);
            $get_blog_category = ZBlogCategoryConfig::where('category_id', Crypt::decryptString($category_id))->first();
            $get_history       = GocActivityLogs::where('id', Crypt::decryptString($category_id))->where('id_source', "Category")->get();
            $get_blog_count    = GocBlog::where('category_id', Crypt::decryptString($category_id))->count();
            return response()->json([
                'status'           => 200,
                'category'         => $get_blog_category,
                'total_product'    => $get_blog_count,
                'category_history' => $get_history,
            ]);
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function delete_blog_category_post(Request $goc)
    {
        // dd($goc);
        if (Auth::check() && in_array("articleD", request()->user_right)) {
            $delete_cat_id = explode(",", $goc->selected_cat_id);
            $catcher       = false;
            foreach ($delete_cat_id as $delete_category) {
                $checkIfChildCategoryExist = ZBlogCategoryConfig::where("category_parant_id", $delete_cat_id)->first();
                if (! $checkIfChildCategoryExist) {
                    $get_category_name = ZBlogCategoryConfig::where('category_id', $delete_category)->select('category_name')->first();
                    $add_logs          = GocActivityLogs::create([
                        'u_id'           => Auth::user()->u_id,
                        'role_id'        => Auth::user()->role_id,
                        'module_id'      => Auth::user()->module_id,
                        'user_name'      => Auth::user()->name,
                        'activity_type'  => 'Blog Category Deleted',
                        'activity_notes' => ucwords($get_category_name->category_name) . " blog category has been deleted.",
                        'id'             => $delete_category,
                        'id_source'      => 'Blog Category',
                        'date'           => today_date(),
                        'time'           => today_time(),
                        'ip'             => get_client_ip(),
                        'browser'        => get_client_browser(),
                    ]);
                    $delete_category = ZBlogCategoryConfig::whereIn("category_id", $delete_cat_id)->delete();
                } else {
                    $catcher = true;
                }
            }
            if ($catcher && count($delete_cat_id) == 1) {
                return redirect()->to(route('manage_blog_category', ['success' => 'deleted']))->with('success', 'blog category deleted');
            }
            if ($catcher) {
                return redirect()->to(route('manage_blog_category', ['success' => 'partialdeleted']))->with('success', 'blog category deleted');
            } else {
                return redirect()->to(route('manage_blog_category', ['success' => 'deleted']))->with('success', 'blog category deleted');
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_blog_category($blog_category_id)
    {
        if (Auth::check() && in_array("articleW", request()->user_right)) {
            $category = ZBlogCategoryConfig::where('category_id', Crypt::decryptString($blog_category_id))->first();
            return view('pages.Blogs.blogCategory.edit_blogcategory', compact('category'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_blog_category_post(Request $goc)
    {
        // dd($goc);
        if (Auth::check() && in_array("articleW", request()->user_right)) {
            $category_image = "";
            $get_category   = ZBlogCategoryConfig::where("category_id", Crypt::decryptString($goc->edit_category_id))->first();
            if (request()->hasFile('category_image')) {
                $file           = $goc->file('category_image');
                $ext            = $file->getClientOriginalExtension();
                $filename       = $file->getClientOriginalName();
                $category_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                $file->move(public_path('assets/blog_category_image'), $category_image);
                $thumb = Image::make(public_path('assets/blog_category_image') . "/" . $category_image)->resize(200, 100, function ($constraint) {
                    $constraint->aspectRatio();
                });
                $thumb->save(public_path('assets/blog_category_image_thumbnails') . "/" . $category_image);
            } else {
                $category_image = $get_category->category_thumbnail;
            }
            $udpate_blog_category = ZBlogCategoryConfig::where("category_id", Crypt::decryptString($goc->edit_category_id))->update([
                'category_name'          => ucwords($goc->category_name),
                'category_slug'          => strtolower($goc->category_slug),
                'category_description'   => $goc->category_description,
                'category_thumbnail'     => $category_image,
                'thumbnail_alt_name'     => $goc->alt_name,
                'image_source'           => $goc->img_source,
                'category_parant_id'     => $goc->parent_category_id,
                'is_visible'             => $goc->category_visibility,
                'category_status'        => $goc->category_status,
                'category_publish_date'  => $goc->category_publish_date,
                'category_page_title'    => ucwords($goc->page_title),
                'category_meta_keywords' => $goc->meta_keywords,
                'category_meta_desc'     => $goc->meta_description,
                'date'                   => today_date(),
                'time'                   => today_time(),
                'ip'                     => get_client_ip(),
                'browser'                => get_client_browser(),
            ]);
            $add_logs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Blog Category Modified',
                'activity_notes' => ucwords($goc->category_name) . " blog category has been modified.",
                'id'             => Crypt::decryptString($goc->edit_category_id),
                'id_source'      => 'Blog Category',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            return redirect()->to(route('manage_blog_category', ['success' => 'modified']))->with('success', 'blog category modified');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }

}
