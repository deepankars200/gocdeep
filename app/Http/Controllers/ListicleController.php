<?php

namespace App\Http\Controllers;

use App\Models\GocActivityLogs;
use App\Models\GocList;
use App\Models\GocListsGallery;
use App\Models\GocListActivityLogs;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Image;

class ListicleController extends Controller
{
    public function manage_list(string $Nstatus = null)
    {
        if (Auth::check() && in_array("articleR", request()->user_right)) {
            $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
            $status = $Nstatus ? $Nstatus : '';
            $data = GocList::all();
            $publish_data = GocList::whereRaw('STR_TO_DATE(list_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('list_id', 'DESC')->paginate(50);
            $sch_data = GocList::whereRaw('STR_TO_DATE(list_publish_dt , "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('list_id', 'DESC')->paginate(50);
            // $publish_data = GocList::where('list_status', 'publish')->orderBy('list_id', 'DESC')->paginate(250);
            // $sch_data = GocList::where('list_status', 'scheduled')->orderBy('list_id', 'DESC')->paginate(250);
            $draft_data = GocList::where('list_status', 'Draft')->orderBy('list_id', 'DESC')->paginate(50);
            // dd($data);
            $pub_count = $publish_data->count();
            $sch_count = $sch_data->count();
            $draft_count = $draft_data->count();
            return view('pages.Blogs.lists.manage_lists', compact('status', 'data', 'publish_data', 'sch_data', 'draft_data', 'pub_count', 'sch_count', 'draft_count'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_lists()
    {
        if (Auth::check() && in_array("articleR", request()->user_right)) {
            return view('pages.Blogs.lists.add_lists');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_lists_post(Request $goc)
    {
        if (Auth::check() && in_array("articleW", request()->user_right)) {
            // dd($goc);
            if ($goc->list_status == "Draft") {
                $add_lists = GocList::create([
                    'list_title' => $goc->list_name,
                    'list_slug' => $goc->list_slug,
                    'list_page_title' => $goc->page_title,
                    'list_meta_keywords' => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : '',
                    'list_meta_description' => $goc->meta_description,
                    'list_status' => $goc->list_status,
                    'list_publish_dt' => null,
                    'list_author_id' => Auth::user()->u_id,
                    'list_create_date' => today_date(),
                    'list_create_time' => today_time(),
                    'list_update_date' => today_date(),
                    'list_update_time' => today_time(),
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
                $i = 0;
                foreach ($goc->list_image1 as $images) {
                    if ($images != "undefined") {
                        $list_image = "";
                        $ext = $images->getClientOriginalExtension();
                        $list_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                        $images->move(public_path('assets/list_image'), $list_image);
                        $thumb = Image::make(public_path('assets/list_image') . "/" . $list_image)->resize(200, 100, function ($constraint) {
                            $constraint->aspectRatio();
                        });
                        $thumb->save(public_path('assets/list_image_thumbnails') . "/" . $list_image);
                        $add_gallery = GocListsGallery::create([
                            'list_id' => $add_lists->list_id,
                            'gallery_sl_no' => $i,
                            'gallery_image' => $list_image,
                            'gallery_ext' => $ext,
                            'gallery_img_desc' => $goc->image_description[$i],
                            'gallery_alt_name' => $goc->alt_name[$i],
                            'gallery_source' => $goc->img_source[$i],
                            'date' => today_date(),
                            'time' => today_time(),
                            'ip' => get_client_ip(),
                            'browser' => get_client_browser(),
                        ]);
                        $i++;
                    }
                }
                $truncated_list_name = substr($goc->list_name, 0, 20);
                $add_logs = GocActivityLogs::create([
                    'u_id' => Auth::user()->u_id,
                    'role_id' => Auth::user()->role_id,
                    'module_id' => Auth::user()->module_id,
                    'user_name' => Auth::user()->name,
                    'activity_type' => 'List Added',
                    'activity_notes' => $truncated_list_name . "list has been created",
                    'id' => $add_lists->list_id,
                    'id_source' => 'List',
                    'date' => today_date(),
                    'time' => today_time(),
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
                $add_logs_specific = GocListActivityLogs::create([
                    'u_id' => Auth::user()->u_id,
                    'role_id' => Auth::user()->role_id,
                    'module_id' => Auth::user()->module_id,
                    'user_name' => Auth::user()->name,
                    'activity_type' => 'List Added',
                    'activity_notes' => $truncated_list_name . "list has been created",
                    'id' => $add_lists->list_id,
                    'date' => today_date(),
                    'time' => today_time(),
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
                return response()->json([
                    'status' => 200,
                ]);
            } else if ($goc->list_status == "Published") {
                $add_lists = GocList::create([
                    'list_title' => $goc->list_name,
                    'list_slug' => $goc->list_slug,
                    'list_page_title' => $goc->page_title,
                    'list_meta_keywords' => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : '',
                    'list_meta_description' => $goc->meta_description,
                    'list_status' => $goc->list_status,
                    'list_publish_dt' => $goc->list_publish_date,
                    'list_author_id' => Auth::user()->u_id,
                    'list_create_date' => today_date(),
                    'list_create_time' => today_time(),
                    'list_update_date' => today_date(),
                    'list_update_time' => today_time(),
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
                $i = 0;
                foreach ($goc->list_image1 as $images) {
                    if ($images != "undefined") {
                        $list_image = "";
                        $ext = $images->getClientOriginalExtension();
                        $list_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                        $images->move(public_path('assets/list_image'), $list_image);
                        $thumb = Image::make(public_path('assets/list_image') . "/" . $list_image)->resize(200, 100, function ($constraint) {
                            $constraint->aspectRatio();
                        });
                        $thumb->save(public_path('assets/list_image_thumbnails') . "/" . $list_image);
                        $add_gallery = GocListsGallery::create([
                            'list_id' => $add_lists->list_id,
                            'gallery_sl_no' => $i,
                            'gallery_image' => $list_image,
                            'gallery_ext' => $ext,
                            'gallery_img_desc' => $goc->image_description[$i],
                            'gallery_alt_name' => $goc->alt_name[$i],
                            'gallery_source' => $goc->img_source[$i],
                            'date' => today_date(),
                            'time' => today_time(),
                            'ip' => get_client_ip(),
                            'browser' => get_client_browser(),
                        ]);
                        $i++;
                    }
                }
                $truncated_list_name = substr($goc->list_name, 0, 20);
                $add_logs = GocActivityLogs::create([
                    'u_id' => Auth::user()->u_id,
                    'role_id' => Auth::user()->role_id,
                    'module_id' => Auth::user()->module_id,
                    'user_name' => Auth::user()->name,
                    'activity_type' => 'List Added',
                    'activity_notes' => $truncated_list_name . "list has been created",
                    'id' => $add_lists->list_id,
                    'id_source' => 'List',
                    'date' => today_date(),
                    'time' => today_time(),
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
                $add_logs_specific = GocListActivityLogs::create([
                    'u_id' => Auth::user()->u_id,
                    'role_id' => Auth::user()->role_id,
                    'module_id' => Auth::user()->module_id,
                    'user_name' => Auth::user()->name,
                    'activity_type' => 'List Added',
                    'activity_notes' => $truncated_list_name . "list has been created",
                    'id' => $add_lists->list_id,
                    'date' => today_date(),
                    'time' => today_time(),
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
                return response()->json([
                    'status' => 200,
                ]);
            } else if ($goc->list_status == "Scheduled") {
                $add_lists = GocList::create([
                    'list_title' => $goc->list_name,
                    'list_slug' => $goc->list_slug,
                    'list_page_title' => $goc->page_title,
                    'list_meta_keywords' => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : '',
                    'list_meta_description' => $goc->meta_description,
                    'list_status' => $goc->list_status,
                    'list_publish_dt' => $goc->list_publish_date,
                    'list_author_id' => Auth::user()->u_id,
                    'list_create_date' => today_date(),
                    'list_create_time' => today_time(),
                    'list_update_date' => today_date(),
                    'list_update_time' => today_time(),
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
                $i = 0;
                foreach ($goc->list_image1 as $images) {
                    if ($images != "undefined") {
                        $list_image = "";
                        $ext = $images->getClientOriginalExtension();
                        $list_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                        $images->move(public_path('assets/list_image'), $list_image);
                        $thumb = Image::make(public_path('assets/list_image') . "/" . $list_image)->resize(200, 100, function ($constraint) {
                            $constraint->aspectRatio();
                        });
                        $thumb->save(public_path('assets/list_image_thumbnails') . "/" . $list_image);
                        $add_gallery = GocListsGallery::create([
                            'list_id' => $add_lists->list_id,
                            'gallery_sl_no' => $i,
                            'gallery_image' => $list_image,
                            'gallery_ext' => $ext,
                            'gallery_img_desc' => $goc->image_description[$i],
                            'gallery_alt_name' => $goc->alt_name[$i],
                            'gallery_source' => $goc->img_source[$i],
                            'date' => today_date(),
                            'time' => today_time(),
                            'ip' => get_client_ip(),
                            'browser' => get_client_browser(),
                        ]);
                        $i++;
                    }
                }
                $truncated_list_name = substr($goc->list_name, 0, 20);
                $add_logs = GocActivityLogs::create([
                    'u_id' => Auth::user()->u_id,
                    'role_id' => Auth::user()->role_id,
                    'module_id' => Auth::user()->module_id,
                    'user_name' => Auth::user()->name,
                    'activity_type' => 'List Added',
                    'activity_notes' => $truncated_list_name . "list has been created",
                    'id' => $add_lists->list_id,
                    'id_source' => 'List',
                    'date' => today_date(),
                    'time' => today_time(),
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
                $add_logs_specific = GocListActivityLogs::create([
                    'u_id' => Auth::user()->u_id,
                    'role_id' => Auth::user()->role_id,
                    'module_id' => Auth::user()->module_id,
                    'user_name' => Auth::user()->name,
                    'activity_type' => 'List Added',
                    'activity_notes' => $truncated_list_name . "list has been created",
                    'id' => $add_lists->list_id,
                    'date' => today_date(),
                    'time' => today_time(),
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
                return response()->json([
                    'status' => 200,
                ]);
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_list($list_id)
    {
        if (Auth::check() && in_array("articleW", request()->user_right)) {
            $list = GocList::where('list_id', Crypt::decryptString($list_id))->first();
            $images = GocListsGallery::where('list_id', Crypt::decryptString($list_id))->get();
            return view('pages.Blogs.lists.edit_lists', compact('list', 'images'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_list_post(Request $goc)
    {
        if (Auth::check() && in_array("articleW", request()->user_right)) {
            // dd($goc);
            $get_list = GocList::where("list_id", Crypt::decryptString($goc->edit_list_id))->first();
            // dd($get_list);
            $pub_dt = $get_list->list_publish_dt;
            $create_date = $get_list->list_create_date;
            $create_time = $get_list->list_create_time;
            if ($goc->list_status == "Draft") {
                $update_list = GocList::where("list_id", Crypt::decryptString($goc->edit_list_id))->update([
                    'list_title' => $goc->list_name,
                    'list_slug' => $goc->list_slug,
                    'list_page_title' => $goc->page_title,
                    'list_meta_keywords' => implode(",", $goc->meta_keywords),
                    'list_meta_description' => $goc->meta_description,
                    'list_status' => $goc->list_status,
                    'list_publish_dt' => null,
                    'list_author_id' => Auth::user()->u_id,
                    'list_create_date' => $create_date,
                    'list_create_time' => $create_time,
                    'list_update_date' => today_date(),
                    'list_update_time' => today_time(),
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
                $existingImages = GocListsGallery::where('list_id', Crypt::decryptString($goc->edit_list_id))->get();
                foreach ($existingImages as $existingImage) {
                    $imagePath = public_path('assets/list_image') . '/' . $existingImage->gallery_image;
                    $thumbnailPath = public_path('assets/list_image_thumbnails') . '/' . $existingImage->gallery_image;
                    if (file_exists($imagePath)) {
                        unlink($imagePath);
                    }
                    if (file_exists($thumbnailPath)) {
                        unlink($thumbnailPath);
                    }
                    $existingImage->delete();
                }
                $i = 0;
                foreach ($goc->list_image1 as $images) {
                    if ($images != "undefined") {
                        $list_image = "";
                        $ext = $images->getClientOriginalExtension();
                        $list_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                        $images->move(public_path('assets/list_image'), $list_image);
                        $thumb = Image::make(public_path('assets/list_image') . "/" . $list_image)->resize(200, 100, function ($constraint) {
                            $constraint->aspectRatio();
                        });
                        $thumb->save(public_path('assets/list_image_thumbnails') . "/" . $list_image);
                        $add_gallery = GocListsGallery::create([
                            'list_id' => Crypt::decryptString($goc->edit_list_id),
                            'gallery_sl_no' => $i,
                            'gallery_image' => $list_image,
                            'gallery_ext' => $ext,
                            'gallery_img_desc' => $goc->image_description[$i],
                            'gallery_alt_name' => $goc->alt_name[$i],
                            'gallery_source' => $goc->img_source[$i],
                            'date' => today_date(),
                            'time' => today_time(),
                            'ip' => get_client_ip(),
                            'browser' => get_client_browser(),
                        ]);
                        $i++;
                    }
                }
                $truncated_list_name = substr($goc->list_name, 0, 20);
                $add_logs = GocActivityLogs::create([
                    'u_id' => Auth::user()->u_id,
                    'role_id' => Auth::user()->role_id,
                    'module_id' => Auth::user()->module_id,
                    'user_name' => Auth::user()->name,
                    'activity_type' => 'List Modified',
                    'activity_notes' => $truncated_list_name . "list has been modified",
                    'id' => Crypt::decryptString($goc->edit_list_id),
                    'id_source' => 'List',
                    'date' => today_date(),
                    'time' => today_time(),
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
                $add_logs_specific = GocListActivityLogs::create([
                    'u_id' => Auth::user()->u_id,
                    'role_id' => Auth::user()->role_id,
                    'module_id' => Auth::user()->module_id,
                    'user_name' => Auth::user()->name,
                    'activity_type' => 'List Modified',
                    'activity_notes' => $truncated_list_name . "list has been modified",
                    'id' => Crypt::decryptString($goc->edit_list_id),
                    'date' => today_date(),
                    'time' => today_time(),
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
                return response()->json([
                    'status' => 200,
                ]);
            } else if ($goc->list_status == "Published" && $get_list->list_status == "Published") {
                $update_list = GocList::where("list_id", Crypt::decryptString($goc->edit_list_id))->update([
                    'list_title' => $goc->list_name,
                    'list_slug' => $goc->list_slug,
                    'list_page_title' => $goc->page_title,
                    'list_meta_keywords' => implode(",", $goc->meta_keywords),
                    'list_meta_description' => $goc->meta_description,
                    'list_status' => $goc->list_status,
                    'list_publish_dt' => $pub_dt,
                    'list_author_id' => Auth::user()->u_id,
                    'list_create_date' => $create_date,
                    'list_create_time' => $create_time,
                    'list_update_date' => today_date(),
                    'list_update_time' => today_time(),
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
                $existingImages = GocListsGallery::where('list_id', Crypt::decryptString($goc->edit_list_id))->get();
                foreach ($existingImages as $existingImage) {
                    $imagePath = public_path('assets/list_image') . '/' . $existingImage->gallery_image;
                    $thumbnailPath = public_path('assets/list_image_thumbnails') . '/' . $existingImage->gallery_image;
                    if (file_exists($imagePath)) {
                        unlink($imagePath);
                    }
                    if (file_exists($thumbnailPath)) {
                        unlink($thumbnailPath);
                    }
                    $existingImage->delete();
                }
                $i = 0;
                foreach ($goc->list_image1 as $images) {
                    if ($images != "undefined") {
                        $list_image = "";
                        $ext = $images->getClientOriginalExtension();
                        $list_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                        $images->move(public_path('assets/list_image'), $list_image);
                        $thumb = Image::make(public_path('assets/list_image') . "/" . $list_image)->resize(200, 100, function ($constraint) {
                            $constraint->aspectRatio();
                        });
                        $thumb->save(public_path('assets/list_image_thumbnails') . "/" . $list_image);
                        $add_gallery = GocListsGallery::create([
                            'list_id' => Crypt::decryptString($goc->edit_list_id),
                            'gallery_sl_no' => $i,
                            'gallery_image' => $list_image,
                            'gallery_ext' => $ext,
                            'gallery_img_desc' => $goc->image_description[$i],
                            'gallery_alt_name' => $goc->alt_name[$i],
                            'gallery_source' => $goc->img_source[$i],
                            'date' => today_date(),
                            'time' => today_time(),
                            'ip' => get_client_ip(),
                            'browser' => get_client_browser(),
                        ]);
                        $i++;
                    }
                }
                $truncated_list_name = substr($goc->list_name, 0, 20);
                $add_logs = GocActivityLogs::create([
                    'u_id' => Auth::user()->u_id,
                    'role_id' => Auth::user()->role_id,
                    'module_id' => Auth::user()->module_id,
                    'user_name' => Auth::user()->name,
                    'activity_type' => 'List Modified',
                    'activity_notes' => $truncated_list_name . "list has been modified",
                    'id' => Crypt::decryptString($goc->edit_list_id),
                    'id_source' => 'List',
                    'date' => today_date(),
                    'time' => today_time(),
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
                $add_logs_specific = GocListActivityLogs::create([
                    'u_id' => Auth::user()->u_id,
                    'role_id' => Auth::user()->role_id,
                    'module_id' => Auth::user()->module_id,
                    'user_name' => Auth::user()->name,
                    'activity_type' => 'List Modified',
                    'activity_notes' => $truncated_list_name . "list has been modified",
                    'id' => Crypt::decryptString($goc->edit_list_id),
                    'date' => today_date(),
                    'time' => today_time(),
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
                return response()->json([
                    'status' => 200,
                ]);
            } else if ($goc->list_status == "Published" && $get_list->list_status == "Scheduled") {
                $update_list = GocList::where("list_id", Crypt::decryptString($goc->edit_list_id))->update([
                    'list_title' => $goc->list_name,
                    'list_slug' => $goc->list_slug,
                    'list_page_title' => $goc->page_title,
                    'list_meta_keywords' => implode(",", $goc->meta_keywords),
                    'list_meta_description' => $goc->meta_description,
                    'list_status' => $goc->list_status,
                    'list_publish_dt' => $goc->today_date,
                    'list_author_id' => Auth::user()->u_id,
                    'list_create_date' => $create_date,
                    'list_create_time' => $create_time,
                    'list_update_date' => today_date(),
                    'list_update_time' => today_time(),
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
                $existingImages = GocListsGallery::where('list_id', Crypt::decryptString($goc->edit_list_id))->get();
                foreach ($existingImages as $existingImage) {
                    $imagePath = public_path('assets/list_image') . '/' . $existingImage->gallery_image;
                    $thumbnailPath = public_path('assets/list_image_thumbnails') . '/' . $existingImage->gallery_image;
                    if (file_exists($imagePath)) {
                        unlink($imagePath);
                    }
                    if (file_exists($thumbnailPath)) {
                        unlink($thumbnailPath);
                    }
                    $existingImage->delete();
                }
                $i = 0;
                foreach ($goc->list_image1 as $images) {
                    if ($images != "undefined") {
                        $list_image = "";
                        $ext = $images->getClientOriginalExtension();
                        $list_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                        $images->move(public_path('assets/list_image'), $list_image);
                        $thumb = Image::make(public_path('assets/list_image') . "/" . $list_image)->resize(200, 100, function ($constraint) {
                            $constraint->aspectRatio();
                        });
                        $thumb->save(public_path('assets/list_image_thumbnails') . "/" . $list_image);
                        $add_gallery = GocListsGallery::create([
                            'list_id' => Crypt::decryptString($goc->edit_list_id),
                            'gallery_sl_no' => $i,
                            'gallery_image' => $list_image,
                            'gallery_ext' => $ext,
                            'gallery_img_desc' => $goc->image_description[$i],
                            'gallery_alt_name' => $goc->alt_name[$i],
                            'gallery_source' => $goc->img_source[$i],
                            'date' => today_date(),
                            'time' => today_time(),
                            'ip' => get_client_ip(),
                            'browser' => get_client_browser(),
                        ]);
                        $i++;
                    }
                }
                $truncated_list_name = substr($goc->list_name, 0, 20);
                $add_logs = GocActivityLogs::create([
                    'u_id' => Auth::user()->u_id,
                    'role_id' => Auth::user()->role_id,
                    'module_id' => Auth::user()->module_id,
                    'user_name' => Auth::user()->name,
                    'activity_type' => 'List Modified',
                    'activity_notes' => $truncated_list_name . "list has been modified",
                    'id' => Crypt::decryptString($goc->edit_list_id),
                    'id_source' => 'List',
                    'date' => today_date(),
                    'time' => today_time(),
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
                $add_logs_specific = GocListActivityLogs::create([
                    'u_id' => Auth::user()->u_id,
                    'role_id' => Auth::user()->role_id,
                    'module_id' => Auth::user()->module_id,
                    'user_name' => Auth::user()->name,
                    'activity_type' => 'List Modified',
                    'activity_notes' => $truncated_list_name . "list has been modified",
                    'id' => Crypt::decryptString($goc->edit_list_id),
                    'date' => today_date(),
                    'time' => today_time(),
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
                return response()->json([
                    'status' => 200,
                ]);
            } else if ($goc->list_status == "Published" && $get_list->list_status == "Draft") {
                $update_list = GocList::where("list_id", Crypt::decryptString($goc->edit_list_id))->update([
                    'list_title' => $goc->list_name,
                    'list_slug' => $goc->list_slug,
                    'list_page_title' => $goc->page_title,
                    'list_meta_keywords' => implode(",", $goc->meta_keywords),
                    'list_meta_description' => $goc->meta_description,
                    'list_status' => $goc->list_status,
                    'list_publish_dt' => $goc->today_date,
                    'list_create_date' => $create_date,
                    'list_create_time' => $create_time,
                    'list_update_date' => today_date(),
                    'list_update_time' => today_time(),
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
                $existingImages = GocListsGallery::where('list_id', Crypt::decryptString($goc->edit_list_id))->get();
                foreach ($existingImages as $existingImage) {
                    $imagePath = public_path('assets/list_image') . '/' . $existingImage->gallery_image;
                    $thumbnailPath = public_path('assets/list_image_thumbnails') . '/' . $existingImage->gallery_image;
                    if (file_exists($imagePath)) {
                        unlink($imagePath);
                    }
                    if (file_exists($thumbnailPath)) {
                        unlink($thumbnailPath);
                    }
                    $existingImage->delete();
                }
                $i = 0;
                foreach ($goc->list_image1 as $images) {
                    if ($images != "undefined") {
                        $list_image = "";
                        $ext = $images->getClientOriginalExtension();
                        $list_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                        $images->move(public_path('assets/list_image'), $list_image);
                        $thumb = Image::make(public_path('assets/list_image') . "/" . $list_image)->resize(200, 100, function ($constraint) {
                            $constraint->aspectRatio();
                        });
                        $thumb->save(public_path('assets/list_image_thumbnails') . "/" . $list_image);
                        $add_gallery = GocListsGallery::create([
                            'list_id' => Crypt::decryptString($goc->edit_list_id),
                            'gallery_sl_no' => $i,
                            'gallery_image' => $list_image,
                            'gallery_ext' => $ext,
                            'gallery_img_desc' => $goc->image_description[$i],
                            'gallery_alt_name' => $goc->alt_name[$i],
                            'gallery_source' => $goc->img_source[$i],
                            'date' => today_date(),
                            'time' => today_time(),
                            'ip' => get_client_ip(),
                            'browser' => get_client_browser(),
                        ]);
                        $i++;
                    }
                }
                $truncated_list_name = substr($goc->list_name, 0, 20);
                $add_logs = GocActivityLogs::create([
                    'u_id' => Auth::user()->u_id,
                    'role_id' => Auth::user()->role_id,
                    'module_id' => Auth::user()->module_id,
                    'user_name' => Auth::user()->name,
                    'activity_type' => 'List Modified',
                    'activity_notes' => $truncated_list_name . "list has been modified",
                    'id' => Crypt::decryptString($goc->edit_list_id),
                    'id_source' => 'List',
                    'date' => today_date(),
                    'time' => today_time(),
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
                $add_logs_specific = GocListActivityLogs::create([
                    'u_id' => Auth::user()->u_id,
                    'role_id' => Auth::user()->role_id,
                    'module_id' => Auth::user()->module_id,
                    'user_name' => Auth::user()->name,
                    'activity_type' => 'List Modified',
                    'activity_notes' => $truncated_list_name . "list has been modified",
                    'id' => Crypt::decryptString($goc->edit_list_id),
                    'date' => today_date(),
                    'time' => today_time(),
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
                return response()->json([
                    'status' => 200,
                ]);
            } else if ($goc->list_status == "Scheduled") {
                $update_list = GocList::where("list_id", Crypt::decryptString($goc->edit_list_id))->update([
                    'list_title' => $goc->list_name,
                    'list_slug' => $goc->list_slug,
                    'list_page_title' => $goc->page_title,
                    'list_meta_keywords' => implode(",", $goc->meta_keywords),
                    'list_meta_description' => $goc->meta_description,
                    'list_status' => $goc->list_status,
                    'list_publish_dt' => $goc->list_publish_date,
                    'list_author_id' => Auth::user()->u_id,
                    'list_create_date' => $create_date,
                    'list_create_time' => $create_time,
                    'list_update_date' => today_date(),
                    'list_update_time' => today_time(),
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
                $existingImages = GocListsGallery::where('list_id', Crypt::decryptString($goc->edit_list_id))->get();
                foreach ($existingImages as $existingImage) {
                    $imagePath = public_path('assets/list_image') . '/' . $existingImage->gallery_image;
                    $thumbnailPath = public_path('assets/list_image_thumbnails') . '/' . $existingImage->gallery_image;
                    if (file_exists($imagePath)) {
                        unlink($imagePath);
                    }
                    if (file_exists($thumbnailPath)) {
                        unlink($thumbnailPath);
                    }
                    $existingImage->delete();
                }
                $i = 0;
                foreach ($goc->list_image1 as $images) {
                    if ($images != "undefined") {
                        $list_image = "";
                        $ext = $images->getClientOriginalExtension();
                        $list_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                        $images->move(public_path('assets/list_image'), $list_image);
                        $thumb = Image::make(public_path('assets/list_image') . "/" . $list_image)->resize(200, 100, function ($constraint) {
                            $constraint->aspectRatio();
                        });
                        $thumb->save(public_path('assets/list_image_thumbnails') . "/" . $list_image);
                        $add_gallery = GocListsGallery::create([
                            'list_id' => Crypt::decryptString($goc->edit_list_id),
                            'gallery_sl_no' => $i,
                            'gallery_image' => $list_image,
                            'gallery_ext' => $ext,
                            'gallery_img_desc' => $goc->image_description[$i],
                            'gallery_alt_name' => $goc->alt_name[$i],
                            'gallery_source' => $goc->img_source[$i],
                            'date' => today_date(),
                            'time' => today_time(),
                            'ip' => get_client_ip(),
                            'browser' => get_client_browser(),
                        ]);
                        $i++;
                    }
                }
                $truncated_list_name = substr($goc->list_name, 0, 20);
                $add_logs = GocActivityLogs::create([
                    'u_id' => Auth::user()->u_id,
                    'role_id' => Auth::user()->role_id,
                    'module_id' => Auth::user()->module_id,
                    'user_name' => Auth::user()->name,
                    'activity_type' => 'List Modified',
                    'activity_notes' => $truncated_list_name . "list has been modified",
                    'id' => Crypt::decryptString($goc->edit_list_id),
                    'id_source' => 'List',
                    'date' => today_date(),
                    'time' => today_time(),
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
                $add_logs_specific = GocListActivityLogs::create([
                    'u_id' => Auth::user()->u_id,
                    'role_id' => Auth::user()->role_id,
                    'module_id' => Auth::user()->module_id,
                    'user_name' => Auth::user()->name,
                    'activity_type' => 'List Modified',
                    'activity_notes' => $truncated_list_name . "list has been modified",
                    'id' => Crypt::decryptString($goc->edit_list_id),
                    'date' => today_date(),
                    'time' => today_time(),
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
                return response()->json([
                    'status' => 200,
                ]);
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function delete_list_post(Request $goc)
    {
        if (Auth::check() && in_array("articleD", request()->user_right)) {
            // dd($goc);
            $delete_cat_id = explode(",", $goc->selected_cat_id);
            foreach ($delete_cat_id as $delete_category) {
                $get_list_name = GocList::where('list_id', $delete_category)->select('list_title')->first();
                $get_list_name = $get_list_name->list_title;
                $list_name = substr($get_list_name, 0, 30);
                //    dd($blog_name);
                $add_logs = GocActivityLogs::create([
                    'u_id' => Auth::user()->u_id,
                    'role_id' => Auth::user()->role_id,
                    'module_id' => Auth::user()->module_id,
                    'user_name' => Auth::user()->name,
                    'activity_type' => 'List Deleted',
                    'activity_notes' => ucwords($get_list_name) . " list has been deleted.",
                    'id' => $delete_category,
                    'id_source' => 'List',
                    'date' => today_date(),
                    'time' => today_time(),
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
                $add_logs_specific = GocListActivityLogs::create([
                    'u_id' => Auth::user()->u_id,
                    'role_id' => Auth::user()->role_id,
                    'module_id' => Auth::user()->module_id,
                    'user_name' => Auth::user()->name,
                    'activity_type' => 'List Deleted',
                    'activity_notes' => ucwords($get_list_name) . " list has been deleted.",
                    'id' => $delete_category,
                    'date' => today_date(),
                    'time' => today_time(),
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
                $delete_category = GocList::whereIn("list_id", $delete_cat_id)->delete();
                $delete_img = GocListsGallery::where("list_id", $delete_cat_id)->delete();
                return redirect()->to(route('manage_list', ['success' => 'deleted']))->with('success', 'list deleted');
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function list_filter(Request $goc)
    {
        // dd($goc);
        if (Auth::check()) {
            $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
            if (!empty($goc->list_name)) {
                $status = "Search";
                $publish_data = [];
                $sch_data = [];
                $draft_data = [];
                $pub_count = 0;
                $sch_count = 0;
                $draft_count = 0;
                $name = $goc->list_name;
                $list_name = ucwords(strtolower(str_replace(' ', '', $goc->list_name)));
                $result = GocList::whereRaw('LOWER(REPLACE(list_title," ","")) LIKE ?', ['%' . $list_name . '%'])->orderBy('list_id', 'DESC')->paginate(50);
                $data = $result;
                $result_count = $result->count();
                return view('pages.Blogs.lists.manage_lists', compact('status', 'data', 'result', 'name', 'list_name', 'result_count', 'pub_count', 'draft_count', 'sch_count', 'sch_data', 'publish_data', 'draft_data'));
            } else {
                $status = '';
                $data = GocList::all();
                $publish_data = GocList::whereRaw('STR_TO_DATE(list_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('list_id', 'DESC')->paginate(50);
                $sch_data = GocList::whereRaw('STR_TO_DATE(list_publish_dt , "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('list_id', 'DESC')->paginate(50);
                // $publish_data = GocList::where('list_status', 'publish')->orderBy('list_id', 'DESC')->paginate(250);
                // $sch_data = GocList::where('list_status', 'scheduled')->orderBy('list_id', 'DESC')->paginate(250);
                $draft_data = GocList::where('list_status', 'Draft')->orderBy('list_id', 'DESC')->paginate(50);
                // dd($data);
                $pub_count = $publish_data->count();
                $sch_count = $sch_data->count();
                $draft_count = $draft_data->count();
                return view('pages.Blogs.lists.manage_lists', compact('status', 'data', 'publish_data', 'sch_data', 'draft_data', 'pub_count', 'sch_count', 'draft_count'));
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function get_list_gallery(Request $goc, $list_id)
    {
        if (Auth::check()) {
            $list_gallery = GocListsGallery::where('list_id', $list_id)->get();
            // dd($list_gallery);
            return response()->json([
                'status' => 200,
                'gallery' => $list_gallery,
            ]);
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function update_list_visibilty(Request $goc)
    {
        if (Auth::check() && in_array("articleR", request()->user_right)) {
            $list = GocList::where('list_id', $goc->id)->first();
            if ($list) {
                if ($goc->status == 'Hide') {
                    $list->update(['list_visibility' => 'Hide']);
                } else {
                    $list->update(['list_visibility' => 'Show']);
                }
                $truncated_list_name = substr($list->list_title, 0, 20);
                $add_logs = GocActivityLogs::create([
                    'u_id' => Auth::user()->u_id,
                    'role_id' => Auth::user()->role_id,
                    'module_id' => Auth::user()->module_id,
                    'user_name' => Auth::user()->name,
                    'activity_type' => 'List visibility Update',
                    'activity_notes' => ucwords($truncated_list_name) . " List has been Updated.",
                    'id' => $goc->id,
                    'id_source' => 'List',
                    'date' => today_date(),
                    'time' => today_time(),
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
                $add_logs_specific = GocListActivityLogs::create([
                    'u_id' => Auth::user()->u_id,
                    'role_id' => Auth::user()->role_id,
                    'module_id' => Auth::user()->module_id,
                    'user_name' => Auth::user()->name,
                    'activity_type' => 'List visibility Update',
                    'activity_notes' => ucwords($truncated_list_name) . " List has been Updated.",
                    'id' => $goc->id,
                    'date' => today_date(),
                    'time' => today_time(),
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser(),
                ]);
                return response()->json(['message' => 'List status updated successfully'], 200);
            } else {
                return response()->json(['error' => 'List not found'], 404);
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
}
