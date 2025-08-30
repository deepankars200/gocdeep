<?php

namespace App\Http\Controllers;

use App\Models\GocActivityLogs;
use App\Models\GocInfoGraphics;
use App\Models\GocInfographicsActivitylogs;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Image;

class InfoGraphicsController extends Controller
{
    public function manage_info_graphics(string $Nstatus = null)
    {
        if (Auth::check() && in_array("articleR", request()->user_right)) {
            $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
            $status = $Nstatus ? $Nstatus : '';
            $data = GocInfoGraphics::all();
            $publish_data = GocInfoGraphics::whereRaw('STR_TO_DATE(info_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('info_id', 'DESC')->paginate(50);
            $sch_data = GocInfoGraphics::whereRaw('STR_TO_DATE(info_publish_dt , "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('info_id', 'DESC')->paginate(50);
            $draft_data = GocInfoGraphics::where('info_status', 'draft')->orderBy('info_id', 'DESC')->paginate(50);
            $pub_count = GocInfoGraphics::whereRaw('STR_TO_DATE(info_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('info_id', 'DESC')->count();
            $sch_count = GocInfoGraphics::whereRaw('STR_TO_DATE(info_publish_dt , "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('info_id', 'DESC')->count();
            $draft_count = GocInfoGraphics::where('info_status', 'draft')->orderBy('info_id', 'DESC')->count();
            return view('pages.Blogs.infoGraphics.manage_info_graphics', compact('status', 'data', 'pub_count', 'draft_count', 'sch_count', 'sch_data', 'publish_data', 'draft_data'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_info_graphics()
    {
        if (Auth::check() && in_array("articleR", request()->user_right)) {
            return view('pages.Blogs.infoGraphics.add_info_graphics');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_info_graphics_post(Request $goc)
    {
        if (Auth::check() && in_array("articleW", request()->user_right)) {
            // dd($goc);
            $info_image = "";
            if (request()->hasFile('info_image')) {
                $file = $goc->file('info_image');
                $ext = $file->getClientOriginalExtension();
                $filename = $file->getClientOriginalName();
                $info_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                $file->move(public_path('assets/infographic_image'), $info_image);
                $thumb = Image::make(public_path('assets/infographic_image') . "/" . $info_image)->resize(200, 100, function ($constraint) {
                    $constraint->aspectRatio();
                });
                $thumb->save(public_path('assets/infographic_image_thumbnails') . "/" . $info_image);
            }
            if ($goc->info_visibility == 'Draft') {
                $add_info = GocInfoGraphics::create([
                    'info_thumbnail' => $info_image,
                    'thumbnail_alt_name' => $goc->alt_name,
                    'image_source' => $goc->img_source,
                    'info_description' => $goc->info_description,
                    'info_page_title' => $goc->page_title,
                    'info_meta_keywords' => implode(",", $goc->meta_keywords),
                    'info_meta_description' => $goc->meta_description,
                    'info_status' => 'Draft',
                    'info_publish_dt' => null,
                    'date' => today_date(),
                    'time' => today_time(),
                    'info_update_date' => today_date(),
                    'info_update_time' => today_time(),
                    'author_id' => Auth::user()->u_id,
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
            } else if ($goc->info_visibility == 'Published') {
                $add_info = GocInfoGraphics::create([
                    'info_thumbnail' => $info_image,
                    'thumbnail_alt_name' => $goc->alt_name,
                    'image_source' => $goc->img_source,
                    'info_description' => $goc->info_description,
                    'info_page_title' => $goc->page_title,
                    'info_meta_keywords' => implode(",", $goc->meta_keywords),
                    'info_meta_description' => $goc->meta_description,
                    'info_status' => 'Published',
                    'info_publish_dt' => $goc->info_publish_date,
                    'date' => today_date(),
                    'time' => today_time(),
                    'info_update_date' => today_date(),
                    'info_update_time' => today_time(),
                    'author_id' => Auth::user()->u_id,
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
            } else if ($goc->info_visibility == 'Scheduled') {
                $add_info = GocInfoGraphics::create([
                    'info_thumbnail' => $info_image,
                    'thumbnail_alt_name' => $goc->alt_name,
                    'image_source' => $goc->img_source,
                    'info_description' => $goc->info_description,
                    'info_page_title' => $goc->page_title,
                    'info_meta_keywords' => implode(",", $goc->meta_keywords),
                    'info_meta_description' => $goc->meta_description,
                    'info_status' => 'Scheduled',
                    'info_publish_dt' => $goc->info_publish_date,
                    'date' => today_date(),
                    'time' => today_time(),
                    'info_update_date' => today_date(),
                    'info_update_time' => today_time(),
                    'author_id' => Auth::user()->u_id,
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
            }
            $truncated_info_description = substr($goc->info_description, 0, 20);
            $add_logs = GocActivityLogs::create([
                'u_id' => Auth::user()->u_id,
                'role_id' => Auth::user()->role_id,
                'module_id' => Auth::user()->module_id,
                'user_name' => Auth::user()->name,
                'activity_type' => 'Info Graphics Added',
                'activity_notes' => $truncated_info_description . "Info Graphics has been created",
                'id' => $add_info->info_id,
                'id_source' => 'Info Graphics',
                'date' => today_date(),
                'time' => today_time(),
                'ip' => get_client_ip(),
                'browser' => get_client_browser(),
            ]);
            $add_logs_specific = GocInfographicsActivitylogs::create([
                'u_id' => Auth::user()->u_id,
                'role_id' => Auth::user()->role_id,
                'module_id' => Auth::user()->module_id,
                'user_name' => Auth::user()->name,
                'activity_type' => 'Info Graphics Added',
                'activity_notes' => $truncated_info_description . "Info Graphics has been created",
                'id' => $add_info->info_id,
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
    public function edit_info_graphics($info_id)
    {
        if (Auth::check() && in_array("articleW", request()->user_right)) {
            $info = GocInfoGraphics::where('info_id', Crypt::decryptString($info_id))->first();
            return view('pages.Blogs.infoGraphics.edit_info_graphics', compact('info'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_info_graphics_post(Request $goc)
    {
        if (Auth::check() && in_array("articleW", request()->user_right)) {
            // $data = GocInfoGraphics::where("info_id",Crypt::decryptString($goc->edit_info_id))->first();
            // dd($goc);
            $info_image = "";
            $get_info = GocInfoGraphics::where("info_id", Crypt::decryptString($goc->edit_info_id))->first();
            // dd($get_info);
            $create_date = $get_info->date;
            $create_time = $get_info->time;
            if (request()->hasFile('info_image')) {
                $file = $goc->file('info_image');
                $ext = $file->getClientOriginalExtension();
                $filename = $file->getClientOriginalName();
                $info_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                $file->move(public_path('assets/infographic_image'), $info_image);
                $thumb = Image::make(public_path('assets/infographic_image') . "/" . $info_image)->resize(200, 100, function ($constraint) {
                    $constraint->aspectRatio();
                });
                $thumb->save(public_path('assets/infographic_image_thumbnails') . "/" . $info_image);
            } else {
                $info_image = $get_info->info_thumbnail;
            }
            if ($goc->info_visibility == 'Draft') {
                $update_info = GocInfoGraphics::where("info_id", Crypt::decryptString($goc->edit_info_id))->update([
                    'info_thumbnail' => $info_image,
                    'thumbnail_alt_name' => $goc->alt_name,
                    'image_source' => $goc->img_source,
                    'info_description' => $goc->info_description,
                    'info_page_title' => $goc->page_title,
                    'info_meta_keywords' => implode(",", $goc->meta_keywords),
                    'info_meta_description' => $goc->meta_description,
                    'info_status' => 'Draft',
                    'info_publish_dt' => null,
                    'date' => $create_date,
                    'time' => $create_time,
                    'info_update_date' => today_date(),
                    'info_update_time' => today_time(),
                    'author_id' => Auth::user()->u_id,
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
            } else if ($goc->info_visibility == 'Published' && $get_info->info_status == 'Published') {
                $update_info = GocInfoGraphics::where("info_id", Crypt::decryptString($goc->edit_info_id))->update([
                    'info_thumbnail' => $info_image,
                    'thumbnail_alt_name' => $goc->alt_name,
                    'image_source' => $goc->img_source,
                    'info_description' => $goc->info_description,
                    'info_page_title' => $goc->page_title,
                    'info_meta_keywords' => implode(",", $goc->meta_keywords),
                    'info_meta_description' => $goc->meta_description,
                    'info_status' => 'Published',
                    'info_publish_dt' => $get_info->info_publish_dt,
                    'date' => $create_date,
                    'time' => $create_time,
                    'info_update_date' => today_date(),
                    'info_update_time' => today_time(),
                    'author_id' => Auth::user()->u_id,
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
            } else if ($goc->info_visibility == 'Published' && $get_info->info_status == 'Scheduled') {
                $update_info = GocInfoGraphics::where("info_id", Crypt::decryptString($goc->edit_info_id))->update([
                    'info_thumbnail' => $info_image,
                    'thumbnail_alt_name' => $goc->alt_name,
                    'image_source' => $goc->img_source,
                    'info_description' => $goc->info_description,
                    'info_page_title' => $goc->page_title,
                    'info_meta_keywords' => implode(",", $goc->meta_keywords),
                    'info_meta_description' => $goc->meta_description,
                    'info_status' => 'Published',
                    'info_publish_dt' => $goc->info_publish_date,
                    'date' => $create_date,
                    'time' => $create_time,
                    'info_update_date' => today_date(),
                    'info_update_time' => today_time(),
                    'author_id' => Auth::user()->u_id,
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
            } else if ($goc->info_visibility == 'Published' && $get_info->info_status == 'Draft') {
                $update_info = GocInfoGraphics::where("info_id", Crypt::decryptString($goc->edit_info_id))->update([
                    'info_thumbnail' => $info_image,
                    'thumbnail_alt_name' => $goc->alt_name,
                    'image_source' => $goc->img_source,
                    'info_description' => $goc->info_description,
                    'info_page_title' => $goc->page_title,
                    'info_meta_keywords' => implode(",", $goc->meta_keywords),
                    'info_meta_description' => $goc->meta_description,
                    'info_status' => 'Published',
                    'info_publish_dt' => $goc->info_publish_date,
                    'date' => $create_date,
                    'time' => $create_time,
                    'info_update_date' => today_date(),
                    'info_update_time' => today_time(),
                    'author_id' => Auth::user()->u_id,
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
            } else if ($goc->info_visibility == 'Scheduled' && $get_info->info_status == 'Published') {
                $update_info = GocInfoGraphics::where("info_id", Crypt::decryptString($goc->edit_info_id))->update([
                    'info_thumbnail' => $info_image,
                    'thumbnail_alt_name' => $goc->alt_name,
                    'image_source' => $goc->img_source,
                    'info_description' => $goc->info_description,
                    'info_page_title' => $goc->page_title,
                    'info_meta_keywords' => implode(",", $goc->meta_keywords),
                    'info_meta_description' => $goc->meta_description,
                    'info_status' => 'Scheduled',
                    'info_publish_dt' => $goc->info_publish_date,
                    'date' => $create_date,
                    'time' => $create_time,
                    'info_update_date' => today_date(),
                    'info_update_time' => today_time(),
                    'author_id' => Auth::user()->u_id,
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
            } else if ($goc->info_visibility == 'Scheduled' && $get_info->info_status == 'Scheduled') {
                $update_info = GocInfoGraphics::where("info_id", Crypt::decryptString($goc->edit_info_id))->update([
                    'info_thumbnail' => $info_image,
                    'thumbnail_alt_name' => $goc->alt_name,
                    'image_source' => $goc->img_source,
                    'info_description' => $goc->info_description,
                    'info_page_title' => $goc->page_title,
                    'info_meta_keywords' => implode(",", $goc->meta_keywords),
                    'info_meta_description' => $goc->meta_description,
                    'info_status' => 'Scheduled',
                    'info_publish_dt' => $goc->info_publish_date,
                    'date' => $create_date,
                    'time' => $create_time,
                    'info_update_date' => today_date(),
                    'info_update_time' => today_time(),
                    'author_id' => Auth::user()->u_id,
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
            } else if ($goc->info_visibility == 'Scheduled' && $get_info->info_status == 'Draft') {
                $update_info = GocInfoGraphics::where("info_id", Crypt::decryptString($goc->edit_info_id))->update([
                    'info_thumbnail' => $info_image,
                    'thumbnail_alt_name' => $goc->alt_name,
                    'image_source' => $goc->img_source,
                    'info_description' => $goc->info_description,
                    'info_page_title' => $goc->page_title,
                    'info_meta_keywords' => implode(",", $goc->meta_keywords),
                    'info_meta_description' => $goc->meta_description,
                    'info_status' => 'Scheduled',
                    'info_publish_dt' => $goc->info_publish_date,
                    'date' => $create_date,
                    'time' => $create_time,
                    'info_update_date' => today_date(),
                    'info_update_time' => today_time(),
                    'author_id' => Auth::user()->u_id,
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
            }
            $truncated_info_description = substr($goc->info_description, 0, 20);
            $add_logs = GocActivityLogs::create([
                'u_id' => Auth::user()->u_id,
                'role_id' => Auth::user()->role_id,
                'module_id' => Auth::user()->module_id,
                'user_name' => Auth::user()->name,
                'activity_type' => 'Info Graphics Modified',
                'activity_notes' => $truncated_info_description . "Info Graphics has been modified",
                'id' => Crypt::decryptString($goc->edit_info_id),
                'id_source' => 'Info Graphics',
                'date' => today_date(),
                'time' => today_time(),
                'ip' => get_client_ip(),
                'browser' => get_client_browser(),
            ]);
            $add_logs_specific = GocInfographicsActivitylogs::create([
                'u_id' => Auth::user()->u_id,
                'role_id' => Auth::user()->role_id,
                'module_id' => Auth::user()->module_id,
                'user_name' => Auth::user()->name,
                'activity_type' => 'Info Graphics Modified',
                'activity_notes' => $truncated_info_description . "Info Graphics has been modified",
                'id' => Crypt::decryptString($goc->edit_info_id),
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
    public function delete_infographics_post(Request $goc)
    {
        if (Auth::check() && in_array("articleD", request()->user_right)) {
            $delete_short_id = explode(",", $goc->selected_shorts_id);
            foreach ($delete_short_id as $delete_short) {
                $get_info_name = GocInfoGraphics::where('info_id', $delete_short)->select('info_description')->first();

                // Check if $get_shorts_name is not null
                if ($get_info_name) {
                    $info_name = $get_info_name->info_description;
                    $name = substr($info_name, 0, 20);
                    $add_logs = GocActivityLogs::create([
                        'u_id' => Auth::user()->u_id,
                        'role_id' => Auth::user()->role_id,
                        'module_id' => Auth::user()->module_id,
                        'user_name' => Auth::user()->name,
                        'activity_type' => 'Info Graphics Deleted',
                        'activity_notes' => ucwords($name) . " Info Graphics has been deleted.",
                        'id' => $delete_short,
                        'id_source' => 'Info Graphics',
                        'date' => today_date(),
                        'time' => today_time(),
                        'ip' => get_client_ip(),
                        'browser' => get_client_browser(),
                    ]);
                    $add_logs = GocInfographicsActivitylogs::create([
                        'u_id' => Auth::user()->u_id,
                        'role_id' => Auth::user()->role_id,
                        'module_id' => Auth::user()->module_id,
                        'user_name' => Auth::user()->name,
                        'activity_type' => 'Info Graphics Deleted',
                        'activity_notes' => ucwords($name) . " Info Graphics has been deleted.",
                        'id' => $delete_short,
                        'date' => today_date(),
                        'time' => today_time(),
                        'ip' => get_client_ip(),
                        'browser' => get_client_browser(),
                    ]);

                    // Delete the shorts
                    GocInfoGraphics::where('info_id', $delete_short)->delete();
                }
            }
            return redirect()->to(route('manage_info_graphics', ['success' => 'deleted']))->with('success', 'Info Graphics deleted');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function info_filter(Request $goc)
    {
        if (Auth::check() && in_array("articleR", request()->user_right)) {
            $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
            // dd($goc->info_name);
            if (!empty($goc->info_name)) {
                $status = "Search";
                $publish_data = [];
                $sch_data = [];
                $draft_data = [];
                $pub_count = 0;
                $sch_count = 0;
                $draft_count = 0;
                $name = $goc->info_name;
                $info_name = ucwords(strtolower(str_replace(' ', '', $goc->info_name)));
                $result = GocInfoGraphics::whereRaw('LOWER(REPLACE(info_description," ","")) LIKE ?', ['%' . $info_name . '%'])->orderBy('info_id', 'DESC')->paginate(50);
                $data = $result;
                $result_count = $result->count();
                // dd($name);
                return view('pages.Blogs.infoGraphics.manage_info_graphics', compact('status', 'data', 'result', 'name', 'pub_count', 'draft_count', 'sch_count', 'sch_data', 'publish_data', 'draft_data', 'result_count'));
            } else {
                $status = '';
                $data = GocInfoGraphics::all();
                $publish_data = GocInfoGraphics::whereRaw('STR_TO_DATE(info_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('info_id', 'DESC')->paginate(50);
                $sch_data = GocInfoGraphics::whereRaw('STR_TO_DATE(info_publish_dt , "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('info_id', 'DESC')->paginate(50);
                $draft_data = GocInfoGraphics::where('info_status', 'draft')->orderBy('info_id', 'DESC')->paginate(50);
                $pub_count = $publish_data->count();
                $sch_count = $sch_data->count();
                $draft_count = $draft_data->count();
                return view('pages.Blogs.infoGraphics.manage_info_graphics', compact('status', 'data', 'pub_count', 'draft_count', 'sch_count', 'sch_data', 'publish_data', 'draft_data'));
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function update_info_graphics_visibilty(Request $goc)
    {
        if (Auth::check() && in_array("articleR", request()->user_right)) {
            // dd($goc);
            $info = GocInfoGraphics::where('info_id', $goc->id)->first();
            // dd($info);
            if ($info) {
                if ($goc->status == 'Hide') {
                    $info->update(['info_visibility' => 'Hide']);
                } else {
                    $info->update(['info_visibility' => 'Show']);
                }
                $truncated_info_name = substr($info->info_description, 0, 30);
                $add_logs = GocActivityLogs::create([
                    'u_id' => Auth::user()->u_id,
                    'role_id' => Auth::user()->role_id,
                    'module_id' => Auth::user()->module_id,
                    'user_name' => Auth::user()->name,
                    'activity_type' => 'Info-Graphics visibility Update',
                    'activity_notes' => ucwords($truncated_info_name) . " Info-Graphics has been Updated.",
                    'id' => $goc->id,
                    'id_source' => 'Info-Graphics',
                    'date' => today_date(),
                    'time' => today_time(),
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
                $add_logs = GocInfographicsActivitylogs::create([
                    'u_id' => Auth::user()->u_id,
                    'role_id' => Auth::user()->role_id,
                    'module_id' => Auth::user()->module_id,
                    'user_name' => Auth::user()->name,
                    'activity_type' => 'Info-Graphics visibility Update',
                    'activity_notes' => ucwords($truncated_info_name) . " Info-Graphics has been Updated.",
                    'id' => $goc->id,
                    'date' => today_date(),
                    'time' => today_time(),
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
                return response()->json(['message' => 'Info-Graphics status updated successfully'], 200);
            } else {
                return response()->json(['error' => 'Info-Graphics not found'], 404);
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
}
