<?php

namespace App\Http\Controllers;
use App\Models\GocActivityLogs;
use App\Models\Gocshort;
use App\Models\GocShortsActivityLogs;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Image;

class ShortsController extends Controller
{
    public function manage_shorts(string $Nstatus = null)
    {
        if (Auth::check() && in_array("articleR", request()->user_right)) {
            $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
            // dd($Nstatus);
            $status = $Nstatus ? $Nstatus : '';
            // $status = '';
            $data = Gocshort::all();
            $publish_data = Gocshort::whereRaw('STR_TO_DATE(shorts_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('shorts_id', 'DESC')->paginate(50);
            $sch_data = Gocshort::whereRaw('STR_TO_DATE(shorts_publish_dt , "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('shorts_id', 'DESC')->paginate(50);
            $draft_data = Gocshort::where('shorts_status', 'draft')->orderBy('shorts_id', 'DESC')->paginate(50);
            $pub_count = Gocshort::whereRaw('STR_TO_DATE(shorts_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('shorts_id', 'DESC')->count();
            $sch_count = Gocshort::whereRaw('STR_TO_DATE(shorts_publish_dt , "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('shorts_id', 'DESC')->count();
            $draft_count = Gocshort::where('shorts_status', 'draft')->orderBy('shorts_id', 'DESC')->count();
            return view('pages.Blogs.shorts.manage_shorts', compact('status', 'data', 'pub_count', 'draft_count', 'sch_count', 'sch_data', 'publish_data', 'draft_data'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function shorts_filter(Request $goc)
    {
        if (Auth::check()) {
            $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
            if (!empty($goc->shorts_name)) {
                $status = "Search";
                $publish_data = [];
                $sch_data = [];
                $draft_data = [];
                $pub_count = 0;
                $sch_count = 0;
                $draft_count = 0;
                $name = $goc->shorts_name;
                $shorts_name = ucwords(strtolower(str_replace(' ', '', $goc->shorts_name)));
                $result = Gocshort::whereRaw('LOWER(REPLACE(shorts_description," ","")) LIKE ?', ['%' . $shorts_name . '%'])->orderBy('shorts_id', 'DESC')->paginate(50);
                $data = $result;
                $result_count = $result->count();
                // dd($name);
                return view('pages.Blogs.shorts.manage_shorts', compact('status', 'data', 'result', 'name', 'pub_count', 'draft_count', 'sch_count', 'sch_data', 'publish_data', 'draft_data', 'result_count'));
            } else {
                $status = '';
                $data = Gocshort::all();
                $publish_data = Gocshort::whereRaw('STR_TO_DATE(shorts_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('shorts_id', 'DESC')->paginate(50);
                $sch_data = Gocshort::whereRaw('STR_TO_DATE(shorts_publish_dt , "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('shorts_id', 'DESC')->paginate(50);
                $draft_data = Gocshort::where('shorts_status', 'draft')->orderBy('shorts_id', 'DESC')->paginate(50);
                $pub_count = $publish_data->count();
                $sch_count = $sch_data->count();
                $draft_count = $draft_data->count();
                return view('pages.Blogs.shorts.manage_shorts', compact('status', 'data', 'pub_count', 'draft_count', 'sch_count', 'sch_data', 'publish_data', 'draft_data'));
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function update_shots_visibilty(Request $goc)
    {
        if (Auth::check() && in_array("articleR", request()->user_right)) {
            // dd($goc);
            $shots = Gocshort::where('shorts_id', $goc->id)->first();
            if ($shots) {
                if ($goc->status == 'Hide') {
                    $shots->update(['shots_visibility' => 'Hide']);
                } else {
                    $shots->update(['shots_visibility' => 'Show']);
                }
                $truncated_shots_desc = substr($shots->shorts_description, 0, 20);
                $add_logs = GocActivityLogs::create([
                    'u_id' => Auth::user()->u_id,
                    'role_id' => Auth::user()->role_id,
                    'module_id' => Auth::user()->module_id,
                    'user_name' => Auth::user()->name,
                    'activity_type' => 'Shots visibility Update',
                    'activity_notes' => ucwords($truncated_shots_desc) . " Shots has been Updated.",
                    'id' => $goc->id,
                    'id_source' => 'Shots',
                    'date' => today_date(),
                    'time' => today_time(),
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
                $add_logs_specific = GocShortsActivityLogs::create([
                    'u_id' => Auth::user()->u_id,
                    'role_id' => Auth::user()->role_id,
                    'module_id' => Auth::user()->module_id,
                    'user_name' => Auth::user()->name,
                    'activity_type' => 'Shots visibility Update',
                    'activity_notes' => ucwords($truncated_shots_desc) . " Shots has been Updated.",
                    'id' => $goc->id,
                    'date' => today_date(),
                    'time' => today_time(),
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
                return response()->json(['message' => 'Shots status updated successfully'], 200);
            } else {
                return response()->json(['error' => 'Shots not found'], 404);
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_shorts()
    {
        if (Auth::check() && in_array("articleW", request()->user_right)) {
            return view('pages.Blogs.shorts.add_shorts');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_shorts_post(Request $goc)
    {
        if (Auth::check() && in_array("articleW", request()->user_right)) {
            // dd($goc);
            $shorts_image = "";
            if (request()->hasFile('shorts_image')) {
                $file = $goc->file('shorts_image');
                $ext = $file->getClientOriginalExtension();
                $filename = $file->getClientOriginalName();
                $shorts_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                $file->move(public_path('assets/shorts_image'), $shorts_image);
                $thumb = Image::make(public_path('assets/shorts_image') . "/" . $shorts_image)->resize(200, 100, function ($constraint) {
                    $constraint->aspectRatio();
                });
                $thumb->save(public_path('assets/shorts_image_thumbnails') . "/" . $shorts_image);
            }
            // if (Auth::user()->role_id == 1) {
                if ($goc->shorts_visibility == 'publish') {

                    $add_shorts = Gocshort::create([
                        'shorts_thumbnail' => $shorts_image,
                        'thumbnail_alt_name' => $goc->alt_name,
                        'image_source' => $goc->img_source,
                        'shorts_description' => $goc->shorts_description,
                        'shorts_page_title' => $goc->page_title,
                        'shorts_meta_keywords' => implode(",", $goc->meta_keywords),
                        'shorts_meta_description' => $goc->meta_description,
                        'shorts_status' => 'publish',
                        'shorts_publish_dt' => $goc->shorts_publish_date,
                        'date' => today_date(),
                        'time' => today_time(),
                        'shorts_update_date' => today_date(),
                        'shorts_update_time' => today_time(),
                        'author_id' => Auth::user()->u_id,
                        'ip' => get_client_ip(),
                        'browser' => get_client_browser(),
                    ]);
                } elseif ($goc->shorts_visibility == 'scheduled') {
                    $add_shorts = Gocshort::create([
                        'shorts_thumbnail' => $shorts_image,
                        'thumbnail_alt_name' => $goc->alt_name,
                        'image_source' => $goc->img_source,
                        'shorts_description' => $goc->shorts_description,
                        'shorts_page_title' => $goc->page_title,
                        'shorts_meta_keywords' => implode(",", $goc->meta_keywords),
                        'shorts_meta_description' => $goc->meta_description,
                        'shorts_status' => 'scheduled',
                        'shorts_publish_dt' => $goc->shorts_publish_date,
                        'date' => today_date(),
                        'time' => today_time(),
                        'shorts_update_date' => today_date(),
                        'shorts_update_time' => today_time(),
                        'author_id' => Auth::user()->u_id,
                        'ip' => get_client_ip(),
                        'browser' => get_client_browser(),
                    ]);
                } elseif ($goc->shorts_visibility == 'draft') {
                    // dd($goc->shorts_visibility);
                    $add_shorts = Gocshort::create([
                        'shorts_thumbnail' => $shorts_image,
                        'thumbnail_alt_name' => $goc->alt_name,
                        'image_source' => $goc->img_source,
                        'shorts_description' => $goc->shorts_description,
                        'shorts_page_title' => $goc->page_title,
                        'shorts_meta_keywords' => (isset($goc->meta_keywords) && ($goc->meta_keywords)) ? implode(",", $goc->meta_keywords) : null,
                        'shorts_meta_description' => $goc->meta_description,
                        'shorts_status' => $goc->shorts_visibility,
                        'shorts_publish_dt' => null,
                        'date' => today_date(),
                        'time' => today_time(),
                        'shorts_update_date' => today_date(),
                        'shorts_update_time' => today_time(),
                        'author_id' => Auth::user()->u_id,
                        'ip' => get_client_ip(),
                        'browser' => get_client_browser(),
                    ]);
                }
            // } else {
            //     $add_shorts = Gocshort::create([
            //         'shorts_thumbnail' => $shorts_image,
            //         'thumbnail_alt_name' => $goc->alt_name,
            //         'image_source' => $goc->img_source,
            //         'shorts_description' => $goc->shorts_description,
            //         'shorts_page_title' => $goc->page_title,
            //         'shorts_meta_keywords' => (isset($goc->meta_keywords) && ($goc->meta_keywords)) ? implode(",", $goc->meta_keywords) : null,
            //         'shorts_meta_description' => $goc->meta_description,
            //         'shorts_status' => 'draft',
            //         'shorts_publish_dt' => null,
            //         'date' => today_date(),
            //         'time' => today_time(),
            //         'shorts_update_date' => today_date(),
            //         'shorts_update_time' => today_time(),
            //         'author_id' => Auth::user()->u_id,
            //         'ip' => get_client_ip(),
            //         'browser' => get_client_browser(),
            //     ]);
            // }
            $truncated_shorts_description = substr($goc->shorts_description, 0, 20);
            $add_logs = GocActivityLogs::create([
                'u_id' => Auth::user()->u_id,
                'role_id' => Auth::user()->role_id,
                'module_id' => Auth::user()->module_id,
                'user_name' => Auth::user()->name,
                'activity_type' => 'Shots Added',
                'activity_notes' => $truncated_shorts_description . "shots has been created",
                'id' => $add_shorts->shorts_id,
                'id_source' => 'Shots',
                'date' => today_date(),
                'time' => today_time(),
                'ip' => get_client_ip(),
                'browser' => get_client_browser(),
            ]);
            $add_logs_specific = GocShortsActivityLogs::create([
                'u_id' => Auth::user()->u_id,
                'role_id' => Auth::user()->role_id,
                'module_id' => Auth::user()->module_id,
                'user_name' => Auth::user()->name,
                'activity_type' => 'Shots Added',
                'activity_notes' => $truncated_shorts_description . "shots has been created",
                'id' => $add_shorts->shorts_id,
                'date' => today_date(),
                'time' => today_time(),
                'ip' => get_client_ip(),
                'browser' => get_client_browser(),
            ]);
            return response()->json([
                'status' => 200,
            ]);
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_shorts($shorts_id)
    {
        // dd($shorts_id);
        if (Auth::check() && in_array("articleW", request()->user_right)) {
            $short = Gocshort::where('shorts_id', Crypt::decryptString($shorts_id))->first();
            return view('pages.Blogs.shorts.edit_shorts', compact('short'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_shorts_post(Request $goc)
    {
        if (Auth::check() && in_array("articleW", request()->user_right)) {
            // dd($goc);
            $shorts_image = "";
            $get_shorts = Gocshort::where("shorts_id", Crypt::decryptString($goc->edit_shorts_id))->first();
            // dd($get_shorts);
            if (request()->hasFile('shorts_image')) {
                $file = $goc->file('shorts_image');
                $ext = $file->getClientOriginalExtension();
                $filename = $file->getClientOriginalName();
                $shorts_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                $file->move(public_path('assets/shorts_image'), $shorts_image);
                $thumb = Image::make(public_path('assets/shorts_image') . "/" . $shorts_image)->resize(200, 100, function ($constraint) {
                    $constraint->aspectRatio();
                });
                $thumb->save(public_path('assets/shorts_image_thumbnails') . "/" . $shorts_image);
            } else {
                $shorts_image = $get_shorts->shorts_thumbnail;
            }
            $publish_date = $get_shorts->shorts_publish_dt;
            // dd($publish_date);
            $author_id = $get_shorts->author_id;
            $create_date = $get_shorts->date;
            // dd($create_date);
            $create_time = $get_shorts->time;

            if ($goc->shorts_visibility == 'publish' && $get_shorts->shorts_status == 'publish') {
                $update_shorts = Gocshort::where("shorts_id", Crypt::decryptString($goc->edit_shorts_id))->update([
                    'shorts_thumbnail' => $shorts_image,
                    'thumbnail_alt_name' => $goc->alt_name,
                    'image_source' => $goc->img_source,
                    'shorts_description' => $goc->shorts_description,
                    'shorts_page_title' => $goc->page_title,
                    'shorts_meta_keywords' => implode(",", $goc->meta_keywords),
                    'shorts_meta_description' => $goc->meta_description,
                    'shorts_status' => 'publish',
                    'shorts_publish_dt' => $publish_date,
                    'date' => $create_date,
                    'time' => $create_time,
                    'shorts_update_date' => today_date(),
                    'shorts_update_time' => today_time(),
                    'author_id' => $author_id,
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
            } else if ($goc->shorts_visibility == 'publish' && $get_shorts->shorts_status == 'scheduled') {
                $update_shorts = Gocshort::where("shorts_id", Crypt::decryptString($goc->edit_shorts_id))->update([
                    'shorts_thumbnail' => $shorts_image,
                    'thumbnail_alt_name' => $goc->alt_name,
                    'image_source' => $goc->img_source,
                    'shorts_description' => $goc->shorts_description,
                    'shorts_page_title' => $goc->page_title,
                    'shorts_meta_keywords' => implode(",", $goc->meta_keywords),
                    'shorts_meta_description' => $goc->meta_description,
                    'shorts_status' => 'publish',
                    'shorts_publish_dt' => $goc->shorts_publish_date,
                    'date' => $create_date,
                    'time' => $create_time,
                    'shorts_update_date' => today_date(),
                    'shorts_update_time' => today_time(),
                    'author_id' => $author_id,
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
            } else if ($goc->shorts_visibility == 'publish' && $get_shorts->shorts_status == 'draft') {
                $update_shorts = Gocshort::where("shorts_id", Crypt::decryptString($goc->edit_shorts_id))->update([
                    'shorts_thumbnail' => $shorts_image,
                    'thumbnail_alt_name' => $goc->alt_name,
                    'image_source' => $goc->img_source,
                    'shorts_description' => $goc->shorts_description,
                    'shorts_page_title' => $goc->page_title,
                    'shorts_meta_keywords' => implode(",", $goc->meta_keywords),
                    'shorts_meta_description' => $goc->meta_description,
                    'shorts_status' => 'publish',
                    'shorts_publish_dt' => $goc->shorts_publish_date,
                    'date' => $create_date,
                    'time' => $create_time,
                    'shorts_update_date' => today_date(),
                    'shorts_update_time' => today_time(),
                    'author_id' => $author_id,
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
            } else if ($goc->shorts_visibility == 'scheduled' && $get_shorts->shorts_status == 'publish') {
                $update_shorts = Gocshort::where("shorts_id", Crypt::decryptString($goc->edit_shorts_id))->update([
                    'shorts_thumbnail' => $shorts_image,
                    'thumbnail_alt_name' => $goc->alt_name,
                    'image_source' => $goc->img_source,
                    'shorts_description' => $goc->shorts_description,
                    'shorts_page_title' => $goc->page_title,
                    'shorts_meta_keywords' => implode(",", $goc->meta_keywords),
                    'shorts_meta_description' => $goc->meta_description,
                    'shorts_status' => 'scheduled',
                    'shorts_publish_dt' => $goc->shorts_publish_date,
                    'date' => $create_date,
                    'time' => $create_time,
                    'shorts_update_date' => today_date(),
                    'shorts_update_time' => today_time(),
                    'author_id' => $author_id,
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
            } else if ($goc->shorts_visibility == 'scheduled' && $get_shorts->shorts_status == 'scheduled') {
                $update_shorts = Gocshort::where("shorts_id", Crypt::decryptString($goc->edit_shorts_id))->update([
                    'shorts_thumbnail' => $shorts_image,
                    'thumbnail_alt_name' => $goc->alt_name,
                    'image_source' => $goc->img_source,
                    'shorts_description' => $goc->shorts_description,
                    'shorts_page_title' => $goc->page_title,
                    'shorts_meta_keywords' => implode(",", $goc->meta_keywords),
                    'shorts_meta_description' => $goc->meta_description,
                    'shorts_status' => 'scheduled',
                    'shorts_publish_dt' => $goc->shorts_publish_date,
                    'date' => $create_date,
                    'time' => $create_time,
                    'shorts_update_date' => today_date(),
                    'shorts_update_time' => today_time(),
                    'author_id' => $author_id,
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
            } else if ($goc->shorts_visibility == 'scheduled' && $get_shorts->shorts_status == 'draft') {
                $update_shorts = Gocshort::where("shorts_id", Crypt::decryptString($goc->edit_shorts_id))->update([
                    'shorts_thumbnail' => $shorts_image,
                    'thumbnail_alt_name' => $goc->alt_name,
                    'image_source' => $goc->img_source,
                    'shorts_description' => $goc->shorts_description,
                    'shorts_page_title' => $goc->page_title,
                    'shorts_meta_keywords' => implode(",", $goc->meta_keywords),
                    'shorts_meta_description' => $goc->meta_description,
                    'shorts_status' => 'scheduled',
                    'shorts_publish_dt' => $goc->shorts_publish_date,
                    'date' => $create_date,
                    'time' => $create_time,
                    'shorts_update_date' => today_date(),
                    'shorts_update_time' => today_time(),
                    'author_id' => $author_id,
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
            } else if ($goc->shorts_visibility == 'draft') {
                $update_shorts = Gocshort::where("shorts_id", Crypt::decryptString($goc->edit_shorts_id))->update([
                    'shorts_thumbnail' => $shorts_image,
                    'thumbnail_alt_name' => $goc->alt_name,
                    'image_source' => $goc->img_source,
                    'shorts_description' => $goc->shorts_description,
                    'shorts_page_title' => $goc->page_title,
                    'shorts_meta_keywords' => (isset($goc->meta_keywords) && ($goc->meta_keywords)) ? implode(",", $goc->meta_keywords) : null,
                    'shorts_meta_description' => $goc->meta_description,
                    'shorts_status' => 'draft',
                    'shorts_publish_dt' => null,
                    'date' => $create_date,
                    'time' => $create_time,
                    'shorts_update_date' => today_date(),
                    'shorts_update_time' => today_time(),
                    'author_id' => $author_id,
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
            }
            $truncated_shorts_description = substr($goc->shorts_description, 0, 20);
            $add_logs = GocActivityLogs::create([
                'u_id' => Auth::user()->u_id,
                'role_id' => Auth::user()->role_id,
                'module_id' => Auth::user()->module_id,
                'user_name' => Auth::user()->name,
                'activity_type' => 'Blog Added',
                'activity_notes' => $truncated_shorts_description . "shorts has been created",
                'id' => Crypt::decryptString($goc->edit_shorts_id),
                'id_source' => 'Shorts',
                'date' => today_date(),
                'time' => today_time(),
                'ip' => get_client_ip(),
                'browser' => get_client_browser(),
            ]);
            $add_logs_specific = GocShortsActivityLogs::create([
                'u_id' => Auth::user()->u_id,
                'role_id' => Auth::user()->role_id,
                'module_id' => Auth::user()->module_id,
                'user_name' => Auth::user()->name,
                'activity_type' => 'Blog Added',
                'activity_notes' => $truncated_shorts_description . "shorts has been created",
                'id' => Crypt::decryptString($goc->edit_shorts_id),
                'date' => today_date(),
                'time' => today_time(),
                'ip' => get_client_ip(),
                'browser' => get_client_browser(),
            ]);
            return response()->json([
                'status' => 200,
            ]);
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function delete_shorts_post(Request $goc)
    {
        if (Auth::check() && in_array("articleD", request()->user_right)) {
            $delete_short_id = explode(",", $goc->selected_shorts_id);
            foreach ($delete_short_id as $delete_short) {
                $get_shorts_name = Gocshort::where('shorts_id', $delete_short)->select('shorts_description')->first();

                // Check if $get_shorts_name is not null
                if ($get_shorts_name) {
                    $shorts_name = $get_shorts_name->shorts_description;
                    $name = substr($shorts_name, 0, 20);
                    $add_logs = GocActivityLogs::create([
                        'u_id' => Auth::user()->u_id,
                        'role_id' => Auth::user()->role_id,
                        'module_id' => Auth::user()->module_id,
                        'user_name' => Auth::user()->name,
                        'activity_type' => 'Shorts Deleted',
                        'activity_notes' => ucwords($name) . " shorts has been deleted.",
                        'id' => $delete_short,
                        'id_source' => 'Shorts',
                        'date' => today_date(),
                        'time' => today_time(),
                        'ip' => get_client_ip(),
                        'browser' => get_client_browser(),
                    ]);
                    $add_logs_specific = GocShortsActivityLogs::create([
                        'u_id' => Auth::user()->u_id,
                        'role_id' => Auth::user()->role_id,
                        'module_id' => Auth::user()->module_id,
                        'user_name' => Auth::user()->name,
                        'activity_type' => 'Shorts Deleted',
                        'activity_notes' => ucwords($name) . " shorts has been deleted.",
                        'id' => $delete_short,
                        'date' => today_date(),
                        'time' => today_time(),
                        'ip' => get_client_ip(),
                        'browser' => get_client_browser(),
                    ]);
                    // Delete the shorts
                    Gocshort::where('shorts_id', $delete_short)->delete();
                }
            }
            return redirect()->to(route('manage_shorts', ['success' => 'deleted']))->with('success', 'Shorts deleted');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
}
