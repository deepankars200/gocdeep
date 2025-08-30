<?php
namespace App\Http\Controllers;

use App\Models\GocActivityLogs;
use App\Models\GocResource;
use App\Models\GocResourcesActivitylogs;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Image;

class ResourcesController extends Controller
{
    public function manage_resource(string $id = null)
    {
        if (Auth::check() && in_array("resourceR", request()->user_right)) {
            $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
            // dd($id);
            if ($id) {
                // dd("search by id from category");
                $status       = '';
                $decrypt_id   = Crypt::decryptString($id);
                $data         = GocResource::where('res_category_id', $decrypt_id)->where('uploaded_by', 'Admin')->get();
                $publish_data = GocResource::where('res_category_id', $decrypt_id)->whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('uploaded_by', 'Admin')->orderBy('res_id', 'DESC')->paginate(50);
                $sch_data     = GocResource::where('res_category_id', $decrypt_id)->whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('uploaded_by', 'Admin')->orderBy('res_id', 'DESC')->paginate(50);
                $draft_data   = GocResource::where('res_category_id', $decrypt_id)->where('res_status', 'draft')->orderBy('res_id', 'DESC')->where('uploaded_by', 'Admin')->paginate(50);
                $pub_count    = GocResource::where('res_category_id', $decrypt_id)->whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('uploaded_by', 'Admin')->count();
                $sch_count    = GocResource::where('res_category_id', $decrypt_id)->whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('uploaded_by', 'Admin')->count();
                $draft_count  = GocResource::where('res_category_id', $decrypt_id)->where('res_status', 'draft')->where('uploaded_by', 'Admin')->count();
                return view('pages.Resource.Resource.manage_resource', compact('status', 'data', 'pub_count', 'draft_count', 'sch_count', 'sch_data', 'publish_data', 'draft_data'));
            } else {
                $status       = '';
                $data         = GocResource::where('uploaded_by', 'Admin')->get();
                $publish_data = GocResource::whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('uploaded_by', 'Admin')->orderBy('res_id', 'DESC')->paginate(50);
                $sch_data     = GocResource::whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('uploaded_by', 'Admin')->orderBy('res_id', 'DESC')->paginate(50);
                $draft_data   = GocResource::where('res_status', 'draft')->orderBy('res_id', 'DESC')->where('uploaded_by', 'Admin')->paginate(50);
                $pub_count    = GocResource::whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('uploaded_by', 'Admin')->count();
                $sch_count    = GocResource::whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('uploaded_by', 'Admin')->count();
                $draft_count  = GocResource::where('res_status', 'draft')->where('uploaded_by', 'Admin')->count();
                return view('pages.Resource.Resource.manage_resource', compact('status', 'data', 'pub_count', 'draft_count', 'sch_count', 'sch_data', 'publish_data', 'draft_data'));
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_resource()
    {
        if (Auth::check() && in_array("resourceR", request()->user_right)) {
            return view('pages.Resource.Resource.add_resource');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_resource_post(Request $goc)
    {
        if (Auth::check() && in_array("resourceW", request()->user_right)) {
            // dd($goc);
            // $file = $goc->file('file');
            // $fileSize = $file->getSize();
            // $fileSizeInMB = $fileSize / 1048576;
            // dd($fileSizeInMB);
            $resource_file  = "";
            $ext            = "null";
            $resource_image = "";
            $file_ext       = "null";
            $fileSizeInMB   = "";
            if (request()->hasFile('resource_image')) {
                $file           = $goc->file('resource_image');
                $ext            = $file->getClientOriginalExtension();
                $filename       = $file->getClientOriginalName();
                $resource_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                $file->move(public_path('assets/resource_image'), $resource_image);
                $thumb = Image::make(public_path('assets/resource_image') . "/" . $resource_image)->resize(200, 100, function ($constraint) {
                    $constraint->aspectRatio();
                });
                $thumb->save(public_path('assets/resource_image_thumbnails') . "/" . $resource_image);
            }
            if (request()->hasFile('file')) {
                $file          = $goc->file('file');
                $fileSize      = $file->getSize();
                $fileSizeInMB  = $fileSize / 1048576;
                $file_ext      = $file->getClientOriginalExtension();
                $resource_file = Str::random(6) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $file_ext;
                $file->move(public_path('assets/resource_file'), $resource_file);
            }
            if ($goc->resource_visibility == 'published') {
                $add_resource = GocResource::create([
                    'res_title'            => $goc->resource_name,
                    'res_slug'             => $goc->resource_slug,
                    'res_description'      => $goc->resource_description,
                    'res_thumbnail'        => $resource_image,
                    'image_type'           => $ext,
                    'res_alt_name'         => $goc->alt_name,
                    'res_img_source'       => $goc->img_source,
                    // 'res_category_id' => $goc->category_id ? implode(",", $goc->category_id) : null,
                    'res_category_id'      => is_array($goc->category_id) ? implode(",", $goc->category_id) : null,
                    'file'                 => $resource_file,
                    'file_type'            => $file_ext,
                    'file_size'            => $fileSizeInMB,
                    'res_file_name'        => $goc->file_name,
                    'res_attributes'       => $goc->resource_attribute ? $goc->resource_attribute : null,
                    'res_page_count'       => $goc->page_count ? $goc->page_count : 0,
                    'res_meta_title'       => $goc->page_title,
                    'res_meta_keywords'    => implode(",", $goc->meta_keywords),
                    'res_meta_description' => $goc->meta_description,
                    'res_status'           => 'published',
                    'res_publish_dt'       => $goc->resource_publish_date,
                    'res_contributor'      => Auth::user()->u_id,
                    'date'                 => today_date(),
                    'time'                 => today_time(),
                    'res_update_date'      => today_date(),
                    'res_update_time'      => today_time(),
                    'ip'                   => get_client_ip(),
                    'browser'              => get_client_browser(),
                ]);
            } else if ($goc->resource_visibility == 'scheduled') {
                $add_resource = GocResource::create([
                    'res_title'            => $goc->resource_name,
                    'res_slug'             => $goc->resource_slug,
                    'res_description'      => $goc->resource_description,
                    'res_thumbnail'        => $resource_image,
                    'image_type'           => $ext,
                    'res_alt_name'         => $goc->alt_name,
                    'res_img_source'       => $goc->img_source,
                    // 'res_category_id' => $goc->category_id ? implode(",", $goc->category_id) : null,
                    'res_category_id'      => is_array($goc->category_id) ? implode(",", $goc->category_id) : null,
                    'file'                 => $resource_file,
                    'file_type'            => $file_ext,
                    'file_size'            => $fileSizeInMB,
                    'res_file_name'        => $goc->file_name,
                    'res_attributes'       => $goc->resource_attribute ? $goc->resource_attribute : null,
                    'res_page_count'       => $goc->page_count ? $goc->page_count : 0,
                    'res_meta_title'       => $goc->page_title,
                    'res_meta_keywords'    => implode(",", $goc->meta_keywords),
                    'res_meta_description' => $goc->meta_description,
                    'res_status'           => 'scheduled',
                    'res_publish_dt'       => $goc->resource_publish_date,
                    'res_contributor'      => Auth::user()->u_id,
                    'date'                 => today_date(),
                    'time'                 => today_time(),
                    'res_update_date'      => today_date(),
                    'res_update_time'      => today_time(),
                    'ip'                   => get_client_ip(),
                    'browser'              => get_client_browser(),
                ]);
            } else if ($goc->resource_visibility == 'draft') {
                $add_resource = GocResource::create([
                    'res_title'            => $goc->resource_name,
                    'res_slug'             => $goc->resource_slug,
                    'res_description'      => $goc->resource_description ? $goc->resource_description : null,
                    'res_thumbnail'        => $resource_image,
                    'image_type'           => $ext,
                    'res_alt_name'         => $goc->alt_name ? $goc->alt_name : null,
                    'res_img_source'       => $goc->img_source ? $goc->img_source : null,
                    // 'res_category_id' => $goc->category_id ? $goc->category_id : null,
                    'res_category_id'      => is_array($goc->category_id) ? implode(",", $goc->category_id) : null,
                    'file'                 => $resource_file,
                    'file_type'            => $file_ext,
                    'file_size'            => $fileSizeInMB,
                    'res_file_name'        => $goc->file_name ? $goc->file_name : null,
                    'res_attributes'       => $goc->resource_attribute ? $goc->resource_attribute : null,
                    'res_page_count'       => $goc->page_count ? $goc->page_count : 0,
                    'res_meta_title'       => $goc->page_title ? $goc->page_title : null,
                    'res_meta_keywords'    => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                    'res_meta_description' => $goc->meta_description ? $goc->meta_description : null,
                    'res_status'           => 'draft',
                    'res_publish_dt'       => null,
                    'res_contributor'      => Auth::user()->u_id,
                    'date'                 => today_date(),
                    'time'                 => today_time(),
                    'res_update_date'      => today_date(),
                    'res_update_time'      => today_time(),
                    'ip'                   => get_client_ip(),
                    'browser'              => get_client_browser(),
                ]);
            }
            $truncated_resource_name = substr($goc->resource_name, 0, 20);
            $add_logs                = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Resource Added',
                'activity_notes' => $truncated_resource_name . "resource has been created",
                'id'             => $add_resource->res_id,
                'id_source'      => 'Resource',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            $add_logs_specific = GocResourcesActivitylogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Resource Added',
                'activity_notes' => $truncated_resource_name . "resource has been created",
                'id'             => $add_resource->res_id,
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            return response()->json([
                'status' => 200,
            ]);
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_resource($res_id)
    {
        if (Auth::check() && in_array("resourceW", request()->user_right)) {
            $resource = GocResource::where('res_id', Crypt::decryptString($res_id))->first();
            return view('pages.Resource.Resource.edit_resource', compact('resource'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_resource_post(Request $goc)
    {
        if (Auth::check() && in_array("resourceW", request()->user_right)) {
            // dd($goc);
            $resource_file  = "";
            $ext            = "null";
            $resource_image = "";
            $file_ext       = "null";
            $get_resource   = GocResource::where("res_id", Crypt::decryptString($goc->edit_resource_id))->first();
            // dd($get_resource);
            $contributor_id = $get_resource->res_contributor;
            $date           = $get_resource->date;
            $time           = $get_resource->time;
            $publish_dt     = $get_resource->res_publish_dt ? $get_resource->res_publish_dt : $goc->resource_publish_date;
            if (request()->hasFile('resource_image')) {
                $file           = $goc->file('resource_image');
                $ext            = $file->getClientOriginalExtension();
                $filename       = $file->getClientOriginalName();
                $resource_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                $file->move(public_path('assets/resource_image'), $resource_image);
                $thumb = Image::make(public_path('assets/resource_image') . "/" . $resource_image)->resize(200, 100, function ($constraint) {
                    $constraint->aspectRatio();
                });
                $thumb->save(public_path('assets/resource_image_thumbnails') . "/" . $resource_image);
            } else {
                $resource_image = $get_resource->res_thumbnail;
                $ext            = $get_resource->image_type;
            }
            if (request()->hasFile('file')) {
                $file          = $goc->file('file');
                $fileSize      = $file->getSize();
                $fileSizeInMB  = $fileSize / 1048576;
                $file_ext      = $file->getClientOriginalExtension();
                $resource_file = Str::random(6) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $file_ext;
                $file->move(public_path('assets/resource_file'), $resource_file);
            } else {
                $resource_file = $get_resource->file;
                $file_ext      = $get_resource->file_type;
                $fileSizeInMB  = $get_resource->file_size;
            }
            // dd($get_resource);
            if ($goc->resource_visibility == 'published' && $get_resource->res_status == 'scheduled') {
                $update_resource = GocResource::where("res_id", Crypt::decryptString($goc->edit_resource_id))->update([
                    'res_title'            => $goc->resource_name,
                    'res_slug'             => $goc->resource_slug,
                    'res_description'      => $goc->resource_description,
                    'res_thumbnail'        => $resource_image,
                    'image_type'           => $ext,
                    'res_alt_name'         => $goc->alt_name,
                    'res_img_source'       => $goc->img_source,
                    'res_category_id'      => is_array($goc->category_id) ? implode(",", $goc->category_id) : null,
                    'file'                 => $resource_file,
                    'file_type'            => $file_ext,
                    'file_size'            => $fileSizeInMB,
                    'res_file_name'        => $goc->file_name,
                    'res_attributes'       => $goc->resource_attribute ? $goc->resource_attribute : $get_resource->res_attributes,
                    'res_page_count'       => $goc->page_count ? $goc->page_count : $get_resource->res_page_count,
                    'res_meta_title'       => $goc->page_title,
                    'res_meta_keywords'    => implode(",", $goc->meta_keywords),
                    'res_meta_description' => $goc->meta_description,
                    'res_status'           => 'published',
                    'res_publish_dt'       => $goc->resource_publish_date,
                    'res_contributor'      => $contributor_id,
                    'date'                 => $date,
                    'time'                 => $time,
                    'res_update_date'      => today_date(),
                    'res_update_time'      => today_time(),
                    'ip'                   => get_client_ip(),
                    'browser'              => get_client_browser(),
                ]);
                $truncated_resource_name = substr($goc->resource_name, 0, 20);
                $add_logs                = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Resource Modified',
                    'activity_notes' => $truncated_resource_name . "resource has been modified",
                    'id'             => Crypt::decryptString($goc->edit_resource_id),
                    'id_source'      => 'Resource',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                $add_logs_specific = GocResourcesActivitylogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Resource Modified',
                    'activity_notes' => $truncated_resource_name . "resource has been modified",
                    'id'             => Crypt::decryptString($goc->edit_resource_id),
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                if ($goc->source_name == "userResource_page") {
                    return response()->json([
                        'status' => 201,
                    ]);
                } else {
                    return response()->json([
                        'status' => 200,
                    ]);
                }
            } else if ($goc->resource_visibility == 'published' && $get_resource->res_status == 'draft') {
                $update_resource = GocResource::where("res_id", Crypt::decryptString($goc->edit_resource_id))->update([
                    'res_title'            => $goc->resource_name,
                    'res_slug'             => $goc->resource_slug,
                    'res_description'      => $goc->resource_description,
                    'res_thumbnail'        => $resource_image,
                    'image_type'           => $ext,
                    'res_alt_name'         => $goc->alt_name,
                    'res_img_source'       => $goc->img_source,
                    'res_category_id'      => is_array($goc->category_id) ? implode(",", $goc->category_id) : null,
                    'file'                 => $resource_file,
                    'file_type'            => $file_ext,
                    'file_size'            => $fileSizeInMB,
                    'res_file_name'        => $goc->file_name,
                    'res_attributes'       => $goc->resource_attribute ? $goc->resource_attribute : $get_resource->res_attributes,
                    'res_page_count'       => $goc->page_count ? $goc->page_count : $get_resource->res_page_count,
                    'res_meta_title'       => $goc->page_title,
                    'res_meta_keywords'    => implode(",", $goc->meta_keywords),
                    'res_meta_description' => $goc->meta_description,
                    'res_status'           => 'published',
                    'res_publish_dt'       => $publish_dt,
                    'res_contributor'      => $contributor_id,
                    'date'                 => $date,
                    'time'                 => $time,
                    'res_update_date'      => today_date(),
                    'res_update_time'      => today_time(),
                    'ip'                   => get_client_ip(),
                    'browser'              => get_client_browser(),
                ]);
                $truncated_resource_name = substr($goc->resource_name, 0, 20);
                $add_logs                = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Resource Modified',
                    'activity_notes' => $truncated_resource_name . "resource has been modified",
                    'id'             => Crypt::decryptString($goc->edit_resource_id),
                    'id_source'      => 'Resource',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                $add_logs_specific = GocResourcesActivitylogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Resource Modified',
                    'activity_notes' => $truncated_resource_name . "resource has been modified",
                    'id'             => Crypt::decryptString($goc->edit_resource_id),
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                if ($goc->source_name == "userResource_page") {
                    return response()->json([
                        'status' => 201,
                    ]);
                } else {
                    return response()->json([
                        'status' => 200,
                    ]);
                }
            }
            if ($goc->resource_visibility == 'published' && $get_resource->res_status == 'published') {
                $update_resource = GocResource::where("res_id", Crypt::decryptString($goc->edit_resource_id))->update([
                    'res_title'            => $goc->resource_name,
                    'res_slug'             => $goc->resource_slug,
                    'res_description'      => $goc->resource_description,
                    'res_thumbnail'        => $resource_image,
                    'image_type'           => $ext,
                    'res_alt_name'         => $goc->alt_name,
                    'res_img_source'       => $goc->img_source,
                    'res_category_id'      => is_array($goc->category_id) ? implode(",", $goc->category_id) : null,
                    'file'                 => $resource_file,
                    'file_type'            => $file_ext,
                    'file_size'            => $fileSizeInMB,
                    'res_file_name'        => $goc->file_name,
                    'res_attributes'       => $goc->resource_attribute ? $goc->resource_attribute : $get_resource->res_attributes,
                    'res_page_count'       => $goc->page_count ? $goc->page_count : $get_resource->res_page_count,
                    'res_meta_title'       => $goc->page_title,
                    'res_meta_keywords'    => implode(",", $goc->meta_keywords),
                    'res_meta_description' => $goc->meta_description,
                    'res_status'           => 'published',
                    'res_publish_dt'       => $publish_dt,
                    'res_contributor'      => $contributor_id,
                    'date'                 => $date,
                    'time'                 => $time,
                    'res_update_date'      => today_date(),
                    'res_update_time'      => today_time(),
                    'ip'                   => get_client_ip(),
                    'browser'              => get_client_browser(),
                ]);
                $truncated_resource_name = substr($goc->resource_name, 0, 20);
                $add_logs                = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Resource Modified',
                    'activity_notes' => $truncated_resource_name . "resource has been modified",
                    'id'             => Crypt::decryptString($goc->edit_resource_id),
                    'id_source'      => 'Resource',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                $add_logs_specific = GocResourcesActivitylogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Resource Modified',
                    'activity_notes' => $truncated_resource_name . "resource has been modified",
                    'id'             => Crypt::decryptString($goc->edit_resource_id),
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                if ($goc->source_name == "userResource_page") {
                    return response()->json([
                        'status' => 201,
                    ]);
                } else {
                    return response()->json([
                        'status' => 200,
                    ]);
                }
            } else if ($goc->resource_visibility == 'scheduled') {
                // dd($goc);
                $update_resource = GocResource::where("res_id", Crypt::decryptString($goc->edit_resource_id))->update([
                    'res_title'            => $goc->resource_name,
                    'res_slug'             => $goc->resource_slug,
                    'res_description'      => $goc->resource_description,
                    'res_thumbnail'        => $resource_image,
                    'image_type'           => $ext,
                    'res_alt_name'         => $goc->alt_name,
                    'res_img_source'       => $goc->img_source,
                    'res_category_id'      => is_array($goc->category_id) ? implode(",", $goc->category_id) : null,
                    'file'                 => $resource_file,
                    'file_type'            => $file_ext,
                    'file_size'            => $fileSizeInMB,
                    'res_file_name'        => $goc->file_name,
                    'res_attributes'       => $goc->resource_attribute ? $goc->resource_attribute : $get_resource->res_attributes,
                    'res_page_count'       => $goc->page_count ? $goc->page_count : $get_resource->res_page_count,
                    'res_meta_title'       => $goc->page_title,
                    'res_meta_keywords'    => implode(",", $goc->meta_keywords),
                    'res_meta_description' => $goc->meta_description,
                    'res_status'           => 'scheduled',
                    'res_publish_dt'       => $goc->resource_publish_date,
                    'res_contributor'      => $contributor_id,
                    'date'                 => $date,
                    'time'                 => $time,
                    'res_update_date'      => today_date(),
                    'res_update_time'      => today_time(),
                    'ip'                   => get_client_ip(),
                    'browser'              => get_client_browser(),
                ]);
                $truncated_resource_name = substr($goc->resource_name, 0, 20);
                $add_logs                = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Resource Modified',
                    'activity_notes' => $truncated_resource_name . "resource has been modified",
                    'id'             => Crypt::decryptString($goc->edit_resource_id),
                    'id_source'      => 'Resource',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                $add_logs_specific = GocResourcesActivitylogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Resource Modified',
                    'activity_notes' => $truncated_resource_name . "resource has been modified",
                    'id'             => Crypt::decryptString($goc->edit_resource_id),
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                if ($goc->source_name == "userResource_page") {
                    return response()->json([
                        'status' => 201,
                    ]);
                } else {
                    return response()->json([
                        'status' => 200,
                    ]);
                }
            } else if ($goc->resource_visibility == 'draft') {
                $update_resource = GocResource::where("res_id", Crypt::decryptString($goc->edit_resource_id))->update([
                    'res_title'            => $goc->resource_name,
                    'res_slug'             => $goc->resource_slug,
                    'res_description'      => $goc->resource_description,
                    'res_thumbnail'        => $resource_image,
                    'image_type'           => $ext,
                    'res_alt_name'         => $goc->alt_name,
                    'res_img_source'       => $goc->img_source,
                    'res_category_id'      => is_array($goc->category_id) ? implode(",", $goc->category_id) : null,
                    'file'                 => $resource_file,
                    'file_type'            => $file_ext,
                    'file_size'            => $fileSizeInMB,
                    'res_file_name'        => $goc->file_name,
                    'res_attributes'       => $goc->resource_attribute ? $goc->resource_attribute : $get_resource->res_attributes,
                    'res_page_count'       => $goc->page_count ? $goc->page_count : $get_resource->res_page_count,
                    'res_meta_title'       => $goc->page_title,
                    'res_meta_keywords'    => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                    'res_meta_description' => $goc->meta_description,
                    'res_status'           => 'draft',
                    'res_publish_dt'       => null,
                    'res_contributor'      => $contributor_id,
                    'date'                 => $date,
                    'time'                 => $time,
                    'res_update_date'      => today_date(),
                    'res_update_time'      => today_time(),
                    'ip'                   => get_client_ip(),
                    'browser'              => get_client_browser(),
                ]);
                $truncated_resource_name = substr($goc->resource_name, 0, 20);
                $add_logs                = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Resource Modified',
                    'activity_notes' => $truncated_resource_name . "resource has been modified",
                    'id'             => Crypt::decryptString($goc->edit_resource_id),
                    'id_source'      => 'Resource',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                $add_logs_specific = GocResourcesActivitylogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Resource Modified',
                    'activity_notes' => $truncated_resource_name . "resource has been modified",
                    'id'             => Crypt::decryptString($goc->edit_resource_id),
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                if ($goc->source_name == "userResource_page") {
                    return response()->json([
                        'status' => 201,
                    ]);
                } else {
                    return response()->json([
                        'status' => 200,
                    ]);
                }
            } else if($goc->resource_visibility == 'published' && $get_resource->res_status == 'unpublished'){
                $update_resource = GocResource::where("res_id", Crypt::decryptString($goc->edit_resource_id))->update([
                    'res_title'            => $goc->resource_name,
                    'res_slug'             => $goc->resource_slug,
                    'res_description'      => $goc->resource_description,
                    'res_thumbnail'        => $resource_image,
                    'image_type'           => $ext,
                    'res_alt_name'         => $goc->alt_name,
                    'res_img_source'       => $goc->img_source,
                    'res_category_id'      => is_array($goc->category_id) ? implode(",", $goc->category_id) : null,
                    'file'                 => $resource_file,
                    'file_type'            => $file_ext,
                    'file_size'            => $fileSizeInMB,
                    'res_file_name'        => $goc->file_name,
                    'res_attributes'       => $goc->resource_attribute ? $goc->resource_attribute : $get_resource->res_attributes,
                    'res_page_count'       => $goc->page_count ? $goc->page_count : $get_resource->res_page_count,
                    'res_meta_title'       => $goc->page_title,
                    'res_meta_keywords'    => implode(",", $goc->meta_keywords),
                    'res_meta_description' => $goc->meta_description,
                    'res_status'           => 'published',
                    'res_publish_dt'       => $publish_dt,
                    'res_contributor'      => $contributor_id,
                    'date'                 => $date,
                    'time'                 => $time,
                    'res_update_date'      => today_date(),
                    'res_update_time'      => today_time(),
                    'ip'                   => get_client_ip(),
                    'browser'              => get_client_browser(),
                ]);
                $truncated_resource_name = substr($goc->resource_name, 0, 20);
                $add_logs                = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Resource Modified',
                    'activity_notes' => $truncated_resource_name . "resource has been modified",
                    'id'             => Crypt::decryptString($goc->edit_resource_id),
                    'id_source'      => 'Resource',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                $add_logs_specific = GocResourcesActivitylogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Resource Modified',
                    'activity_notes' => $truncated_resource_name . "resource has been modified",
                    'id'             => Crypt::decryptString($goc->edit_resource_id),
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                if ($goc->source_name == "userResource_page") {
                    return response()->json([
                        'status' => 201,
                    ]);
                } else {
                    return response()->json([
                        'status' => 200,
                    ]);
                }
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function delete_resource_post(Request $goc)
    {
        // dd($goc);
        if (Auth::check() && in_array("resourceD", request()->user_right)) {
            $delete_cat_id = explode(",", $goc->selected_cat_id);
            foreach ($delete_cat_id as $delete_category) {
                $get_res_name = GocResource::where('res_id', $delete_category)->select('res_title')->first();
                $get_res_name = $get_res_name->res_title;
                $res_name     = substr($get_res_name, 0, 30);
                //    dd($blog_name);
                $add_logs = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Resource Deleted',
                    'activity_notes' => ucwords($res_name) . " resource has been deleted.",
                    'id'             => $delete_category,
                    'id_source'      => 'Resource',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                $add_logs_specific = GocResourcesActivitylogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Resource Deleted',
                    'activity_notes' => ucwords($res_name) . " resource has been deleted.",
                    'id'             => $delete_category,
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                $delete_category = GocResource::where("res_id", $delete_cat_id)->delete();
            }
            return redirect()->to(route('manage_resource', ['success' => 'deleted']))->with('success', 'Resource deleted');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function resource_filter(Request $goc)
    {
        if (Auth::check()) {
            $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
            if (! empty($goc->resource_name)) {
                $status        = "Search";
                $publish_data  = [];
                $sch_data      = [];
                $draft_data    = [];
                $pub_count     = 0;
                $sch_count     = 0;
                $draft_count   = 0;
                $name          = $goc->resource_name;
                $resource_name = ucwords(strtolower(str_replace(' ', '', $goc->resource_name)));
                $result        = GocResource::whereRaw('LOWER(REPLACE(res_title," ","")) LIKE ?', ['%' . $resource_name . '%'])->orderBy('res_id', 'DESC')->paginate(50);
                $data          = $result;
                $result_count  = $result->count();
                return view('pages.Resource.Resource.manage_resource', compact('status', 'data', 'result', 'result_count', 'name', 'pub_count', 'draft_count', 'sch_count', 'sch_data', 'publish_data', 'draft_data'));
            } else {
                $status       = '';
                $data         = GocResource::all();
                $publish_data = GocResource::whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('res_id', 'DESC')->paginate(50);
                $sch_data     = GocResource::whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('res_id', 'DESC')->paginate(50);
                $draft_data   = GocResource::where('res_status', 'draft')->orderBy('res_id', 'DESC')->paginate(50);
                $pub_count    = $publish_data->count();
                $sch_count    = $sch_data->count();
                $draft_count  = $draft_data->count();
                return view('pages.Resource.Resource.manage_resource', compact('status', 'data', 'pub_count', 'draft_count', 'sch_count', 'sch_data', 'publish_data', 'draft_data'));
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function update_resource_visibilty(Request $goc)
    {
        if (Auth::check() && in_array("resourceR", request()->user_right)) {
            $res = GocResource::where('res_id', $goc->id)->first();
            if ($res) {
                if ($goc->status == 'Hide') {
                    $res->update(['res_visibility' => 'Hide']);
                } else {
                    $res->update(['res_visibility' => 'Show']);
                }
                $truncated_res_name = substr($res->res_title, 0, 20);
                $add_logs           = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Resource visibility Update',
                    'activity_notes' => ucwords($truncated_res_name) . " Resource has been Updated.",
                    'id'             => $goc->id,
                    'id_source'      => 'Resource',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                $add_logs_specific = GocResourcesActivitylogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Resource visibility Update',
                    'activity_notes' => ucwords($truncated_res_name) . " Resource has been Updated.",
                    'id'             => $goc->id,
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                return response()->json(['message' => 'Resource status updated successfully'], 200);
            } else {
                return response()->json(['error' => 'Resource not found'], 404);
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_user_resources_post(Request $goc)
    {
        if (Auth::check()) {
            $resource_file  = "";
            $ext            = "null";
            $resource_image = "";
            $file_ext       = "null";
            $fileSizeInMB   = "";
            // dd($goc);
            if (request()->hasFile('file_upload')) {
                $file          = $goc->file('file_upload');
                $fileSize      = $file->getSize();
                $fileSizeInMB  = $fileSize / 1048576;
                $file_ext      = $file->getClientOriginalExtension();
                $resource_file = Str::random(6) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $file_ext;
                $file->move(public_path('assets/resource_file'), $resource_file);
            }
            $add_resource = GocResource::create([
                'res_title'            => null,
                'res_slug'             => null,
                'res_description'      => $goc->resource_description ? $goc->resource_description : null,
                'res_thumbnail'        => $resource_image,
                'image_type'           => $ext,
                'res_alt_name'         => null,
                'res_img_source'       => null,
                'res_category_id'      => null,
                'file'                 => $resource_file,
                'file_type'            => $file_ext,
                'file_size'            => $fileSizeInMB,
                'res_file_name'        => $goc->file_name,
                'res_attributes'       => $goc->res_attribute ? $goc->res_attribute : null,
                'res_page_count'       => 0,
                'res_meta_title'       => null,
                'res_meta_keywords'    => null,
                'res_meta_description' => null,
                'res_status'           => 'unpublished',
                'res_publish_dt'       => null,
                'res_contributor'      => Auth::user()->u_id,
                'uploaded_by'          => 'User',
                'date'                 => today_date(),
                'time'                 => today_time(),
                'res_update_date'      => today_date(),
                'res_update_time'      => today_time(),
                'ip'                   => get_client_ip(),
                'browser'              => get_client_browser(),
            ]);
            $truncated_resource_user_name = substr(Auth::user()->name, 0, 20);
            $add_logs                     = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Resource Added',
                'activity_notes' => $truncated_resource_user_name . " has been created a resource",
                'id'             => $add_resource->res_id,
                'id_source'      => 'Resource',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            $add_logs_specific = GocResourcesActivitylogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Resource Added',
                'activity_notes' => $truncated_resource_user_name . " has been created a resource",
                'id'             => $add_resource->res_id,
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            if ($add_resource && $add_logs && $add_logs_specific) {
                return response()->json([
                    'status'  => 200,
                    'message' => 'Resources uploaded By User Successfully',
                ]);
            } else {
                return response()->json([
                    'status'  => 420,
                    'message' => 'Resources uploaded By User Successfully',
                ]);
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_user_resource($Nstatus = null)
    {
        if (Auth::check() && in_array("resourceR", request()->user_right)) {
            $nowDateTime   = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
            $status        = $Nstatus ? $Nstatus : '';
            $data          = GocResource::where('uploaded_by', 'User')->get();
            $publish_data  = GocResource::whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('uploaded_by', 'User')->orderBy('res_id', 'DESC')->with('getAuthorName')->paginate(50);
            $pending_data  = GocResource::where('res_status', 'unpublished')->where('uploaded_by', 'User')->orderBy('res_id', 'DESC')->with('getAuthorName')->paginate(50);
            $pub_count     = GocResource::whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('uploaded_by', 'User')->count();
            $pending_count = GocResource::where('res_status', 'unpublished')->where('uploaded_by', 'User')->count();
            return view('pages.Resource.UserUpload.manage_user_resource', compact('status', 'data', 'pub_count', 'pending_count', 'pending_data', 'publish_data'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_user_resource_tab($Nstatus = null)
    {
        if (Auth::check() && in_array("resourceR", request()->user_right)) {
            $nowDateTime   = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
            $status        = $Nstatus ? $Nstatus : '';
            $data          = GocResource::where('uploaded_by', 'User')->get();
            $publish_data  = GocResource::whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('uploaded_by', 'User')->orderBy('res_id', 'DESC')->with('getAuthorName')->paginate(50);
            $pending_data  = GocResource::where('res_status', 'unpublished')->where('uploaded_by', 'User')->orderBy('res_id', 'DESC')->with('getAuthorName')->paginate(50);
            $pub_count     = GocResource::whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('uploaded_by', 'User')->count();
            $pending_count = GocResource::where('res_status', 'unpublished')->where('uploaded_by', 'User')->count();
            return view('pages.Resource.UserUpload.manage_user_resource', compact('status', 'data', 'pub_count', 'pending_count', 'pending_data', 'publish_data'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_user_resource($resource_id, $source = null)
    {
        if (Auth::check() && in_array("resourceW", request()->user_right)) {
            $resource = GocResource::where('res_id', Crypt::decryptString($resource_id))->first();
            $source   = $source;
            return view('pages.Resource.Resource.edit_resource', compact('resource', 'source'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
}
