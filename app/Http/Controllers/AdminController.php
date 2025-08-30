<?php

namespace App\Http\Controllers;

use App\Http\Controllers\EmailController;
use App\Http\Controllers\SmsController;
use App\Models\GocActivityLogs;
use App\Models\GocBlog;
use App\Models\GocBlogActivityLogs;
use App\Models\GocBlogComment;
use App\Models\GocCart;
use App\Models\GocCoupon;
use App\Models\GocCouponTermAndCondition;
use App\Models\GocHealthForumAnswer;
use App\Models\GocHealthForumQuery;
use App\Models\GocHelpful;
use App\Models\GocInfoGraphics;
use App\Models\GocInfographicsActivitylogs;
use App\Models\GocJoinCommunityUsers;
use App\Models\GocLikeActivity;
use App\Models\GocList;
use App\Models\GocListActivityLogs;
use App\Models\GocNewsletter;
use App\Models\GocNotification;
use App\Models\GocOrder;
use App\Models\GocOrderActivityLogs;
use App\Models\GocOrderShippingDetails;
use App\Models\GocProduct;
use App\Models\GocProductQuestion;
use App\Models\GocProductQuestionAnswer;
use App\Models\GocProfessionalAndBussinessCategory;
use App\Models\GocProfessionalAndBussinessSubCategory;
use App\Models\GocProfessionalUser;
use App\Models\GocResource;
use App\Models\GocResourceReviewAndRating;
use App\Models\GocResourcesActivitylogs;
use App\Models\GocReviewAndRatingGallery;
use App\Models\GocReviewAndRatings;
use App\Models\GocSavedCard;
use App\Models\GocSavedUPI;
use App\Models\Gocshort;
use App\Models\GocStories;
use App\Models\GocStoriesHistory;
use App\Models\GocTempUser;
use App\Models\GocUserAddress;
use App\Models\GocUserPanDetails;
use App\Models\GocWhatsapp;
use App\Models\GocWishList;
use App\Models\Transactions;
use App\Models\User;
use App\Models\UserBusinessProfile;
use App\Models\UserLoginHistory;
use App\Models\UserProfile;
use App\Models\ZBadgeConfig;
use App\Models\ZBlogCategoryConfig;
use App\Models\ZBrandConfig;
use App\Models\ZCategoryConfig;
use App\Models\ZConfigColor;
use App\Models\ZConfigPickupAddress;
use App\Models\ZConfigSafety;
use App\Models\ZConfigSize;
use App\Models\ZHsnSacConfig;
use App\Models\ZInterventionConfig;
use App\Models\ZRoleConfig;
use App\Rules\Recaptcha;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Image;

class AdminController extends Controller
{
    // public function demo(Request $request)
    // {
    //     return view('welcome');
    // }
    public function index()
    {
        if (Auth::check()) {
            return redirect()->to(route('dashboard'))->with('success', 'Successfull Login');
        } else {
            return view('pages.login');
        }
    }
    public function login_post(Request $request)
    {
        $request->validate([
            'email'    => 'required',
            'password' => 'required',
        ]);
        $credentials = $request->only('email', 'password');
        $user        = User::where('email', $credentials['email'])
            ->where('module_id', 1)
            ->first();
        if ($user && Hash::check($credentials['password'], $user->password)) {
            Auth::login($user);
            $user = Auth::user();
            // dd(request()->user()->createToken('access-token'));
            $token             = request()->user()->createToken('access-token');
            $update_crediantal = User::where('u_id', Auth::user()->u_id)->update(
                [
                    'last_login_date'  => today_date_flat(),
                    'last_login_time'  => today_time(),
                    'logged_in_status' => "Login",
                ]
            );
            $api_login           = get_ip_detail(get_client_ip());
            $update_login_status = UserLoginHistory::updateOrCreate(
                [
                    'login_ip' => get_client_ip(),
                ],
                [
                    'u_id'          => Auth::user()->u_id,
                    'login_browser' => get_client_browser(),
                    'login_ip'      => get_client_ip(),
                    'login_date'    => today_date(),
                    'login_time'    => today_time(),
                    'login_os'      => getOS(),
                    'login_city'    => $api_login['city'],
                    'login_state'   => $api_login['state'],
                    'login_country' => $api_login['country'],
                    'login_zipcode' => $api_login['zipcode'],
                    'coordinate_x'  => $api_login['cor-x'],
                    'coordinate_y'  => $api_login['cor-y'],
                    'login_status'  => '1',
                ]
            );
            return redirect()->to(route('dashboard'))->with('success', 'Successfull Login');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function dashboard()
    {
        if (Auth::check()) {
            return view('pages.dashboard');
        } else {
            return view('pages.forgot_password');
        }
    }

    public function forgot_password()
    {
        if (Auth::check()) {
            return redirect()->to(route('dashboard'))->with('success', 'Successfull Login');
        } else {
            return view('pages.forgot_password');
        }
    }
    public function reset_password()
    {
        if (Auth::check()) {
            return redirect()->to(route('dashboard'))->with('success', 'Successfull Login');
        } else {
            return view('pages.reset_password');
        }
    }
    public function reset_success()
    {
        if (Auth::check()) {
            return redirect()->to(route('dashboard'))->with('success', 'Successfull Login');
        } else {
            return view('pages.success_change_password');
        }
    }
    public function log_off()
    {
        if (Auth::check()) {
            $reset_prev_history = UserLoginHistory::where('u_id', Auth::user()->u_id)->where('login_ip', get_client_ip())->update([
                'login_status' => '0',
                'logout_date'  => today_date(),
                'logout_time'  => today_time(),
            ]);
            $user_logout = User::where('u_id', Auth::user()->u_id)->update(['logged_in_status' => 'Logout']);
            Session::flush();
            Auth::logout();
            return view('pages.log_off');
        } else {

            return redirect("/admin")->with('login_error', 'Login details are not valid');
        }
    }

    public function manage_category()
    {
        if (Auth::check() && in_array("settingR", request()->user_right)) {
            $get_category = ZCategoryConfig::orderBy('category_id', 'DESC')->paginate(50);
            return view('pages.manage_category', compact('get_category'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function category_filter(Request $goc)
    {
        if (Auth::check() && in_array("settingR", request()->user_right)) {
            if (! empty($goc->category_name) && ! empty($goc->category_status)) {
                $category_name   = ucwords(strtolower($goc->category_name));
                $get_category    = ZCategoryConfig::where('category_name', 'LIKE', '%' . $category_name . '%')->where('category_status', $goc->category_status)->paginate(10);
                $category_status = $goc->category_status;
                return view('pages.manage_category', compact('get_category', 'category_name', 'category_status'));
            } elseif (! empty($goc->category_name) && empty($goc->category_status)) {
                $category_name = ucwords(strtolower($goc->category_name));
                $get_category  = ZCategoryConfig::where('category_name', 'LIKE', '%' . $category_name . '%')->paginate(10);
                return view('pages.manage_category', compact('get_category', 'category_name'));
            } elseif (empty($goc->category_name) && ! empty($goc->category_status)) {
                $category_status = $goc->category_status;
                $get_category    = ZCategoryConfig::where('category_status', $goc->category_status)->paginate(10);
                return view('pages.manage_category', compact('get_category', 'category_status'));
            } else {
                return redirect("/admin/manage-category");
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_category()
    {
        if (Auth::check() && in_array("settingC", request()->user_right)) {
            return view('pages.Settings.add_category');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_category_post(Request $goc)
    {
        if (Auth::check() && in_array("settingC", request()->user_right)) {
            $category_image = "";
            if (request()->hasFile('category_image')) {
                $file           = $goc->file('category_image');
                $ext            = $file->getClientOriginalExtension();
                $filename       = $file->getClientOriginalName();
                $category_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                $file->move(public_path('assets/category_image'), $category_image);
                $thumb = Image::make(public_path('assets/category_image') . "/" . $category_image)->resize(200, 100, function ($constraint) {
                    $constraint->aspectRatio();
                });
                $thumb->save(public_path('assets/category_image_thumbnails') . "/" . $category_image);
            }
            $add_category = ZCategoryConfig::create([
                'category_name'          => ucwords($goc->category_name),
                'category_slug'          => strtolower($goc->category_slug),
                'category_description'   => $goc->category_description,
                'category_thumbnail'     => $category_image,
                'category_parant_id'     => $goc->parent_category_id,
                'is_visible'             => $goc->category_visibility,
                'category_status'        => $goc->category_status,
                'category_publish_date'  => $goc->category_publish_date,
                'category_page_title'    => ucwords($goc->page_title),
                'category_meta_keywords' => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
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
                'activity_type'  => 'Category Added',
                'activity_notes' => ucwords($goc->category_name) . " category has been created",
                'id'             => $add_category->category_id,
                'id_source'      => 'Category',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            return redirect()->to(route('manage_category', ['success' => 'added']))->with('success', 'category added');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_category($category_id)
    {
        if (Auth::check() && in_array("settingW", request()->user_right)) {
            $category = ZCategoryConfig::where('category_id', Crypt::decryptString($category_id))->first();
            return view('pages.Settings.edit_category', compact('category'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_category_post(Request $goc)
    {
        // dd($goc);
        if (Auth::check() && in_array("settingW", request()->user_right)) {
            $category_image = "";
            $get_category   = ZCategoryConfig::where("category_id", Crypt::decryptString($goc->edit_category_id))->first();
            if (request()->hasFile('category_image')) {
                $file           = $goc->file('category_image');
                $ext            = $file->getClientOriginalExtension();
                $filename       = $file->getClientOriginalName();
                $category_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                $file->move(public_path('assets/category_image'), $category_image);
                $thumb = Image::make(public_path('assets/category_image') . "/" . $category_image)->resize(200, 100, function ($constraint) {
                    $constraint->aspectRatio();
                });
                $thumb->save(public_path('assets/category_image_thumbnails') . "/" . $category_image);
            } else {
                $category_image = $get_category->category_thumbnail;
            }
            $udpate_category = ZCategoryConfig::where("category_id", Crypt::decryptString($goc->edit_category_id))->update([
                'category_name'          => ucwords($goc->category_name),
                'category_slug'          => strtolower($goc->category_slug),
                'category_description'   => $goc->category_description,
                'category_thumbnail'     => $category_image,
                'category_parant_id'     => $goc->parent_category_id,
                'is_visible'             => $goc->category_visibility,
                'category_status'        => $goc->category_status,
                'category_publish_date'  => $goc->category_publish_date,
                'category_page_title'    => ucwords($goc->page_title),
                'category_meta_keywords' => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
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
                'activity_type'  => 'Category Modified',
                'activity_notes' => ucwords($goc->category_name) . " category has been modified.",
                'id'             => Crypt::decryptString($goc->edit_category_id),
                'id_source'      => 'Category',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            return redirect()->to(route('manage_category', ['success' => 'modified']))->with('success', 'category modified');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function delete_category_post(Request $goc)
    {
        if (Auth::check()) {
            $delete_cat_id = explode(",", $goc->selected_cat_id);
            $catcher       = false;
            foreach ($delete_cat_id as $delete_category) {
                $checkIfChildCategoryExist = ZCategoryConfig::where("category_parant_id", $delete_cat_id)->first();
                if (! $checkIfChildCategoryExist) {
                    $get_category_name = ZCategoryConfig::where('category_id', $delete_category)->select('category_name')->first();
                    $add_logs          = GocActivityLogs::create([
                        'u_id'           => Auth::user()->u_id,
                        'role_id'        => Auth::user()->role_id,
                        'module_id'      => Auth::user()->module_id,
                        'user_name'      => Auth::user()->name,
                        'activity_type'  => 'Category Deleted',
                        'activity_notes' => ucwords($get_category_name->category_name) . " category has been deleted.",
                        'id'             => $delete_category,
                        'id_source'      => 'Category',
                        'date'           => today_date(),
                        'time'           => today_time(),
                        'ip'             => get_client_ip(),
                        'browser'        => get_client_browser(),
                    ]);
                    $delete_category = ZCategoryConfig::whereIn("category_id", $delete_cat_id)->delete();
                } else {
                    $catcher = true;
                }
            }
            if ($catcher && count($delete_cat_id) == 1) {
                return redirect()->to(route('manage_category', ['success' => 'partial']))->with('success', 'category deleted');
            }
            if ($catcher) {
                return redirect()->to(route('manage_category', ['success' => 'partialdeleted']))->with('success', 'category deleted');
            } else {
                return redirect()->to(route('manage_category', ['success' => 'deleted']))->with('success', 'category deleted');
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function get_category_details(Request $goc, $category_id)
    {
        if (Auth::check()) {
            $get_category      = ZCategoryConfig::where('category_id', Crypt::decryptString($category_id))->first();
            $get_history       = GocActivityLogs::where('id', Crypt::decryptString($category_id))->where('id_source', "Category")->get();
            $get_product_count = GocProduct::where('category_id', Crypt::decryptString($category_id))->count();
            return response()->json([
                'status'           => 200,
                'category'         => $get_category,
                'total_product'    => $get_product_count,
                'category_history' => $get_history,
            ]);
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_brand()
    {
        if (Auth::check() && in_array("settingR", request()->user_right)) {
            $get_brand = ZBrandConfig::paginate(50);
            return view('pages.manage_brand', compact('get_brand'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function brand_filter(Request $goc)
    {
        if (Auth::check() && in_array("settingR", request()->user_right)) {
            if (! empty($goc->brand_name) && ! empty($goc->brand_status)) {
                $brand_name   = ucwords(strtolower($goc->brand_name));
                $get_brand    = ZBrandConfig::where('brand_name', 'LIKE', '%' . $brand_name . '%')->where('brand_status', $goc->brand_status)->paginate(10);
                $brand_status = $goc->brand_status;
                return view('pages.manage_brand', compact('get_brand', 'brand_name', 'brand_status'));
            } elseif (! empty($goc->brand_name) && empty($goc->brand_status)) {
                $brand_name = ucwords(strtolower($goc->brand_name));
                $get_brand  = ZBrandConfig::where('brand_name', 'LIKE', '%' . $brand_name . '%')->paginate(10);
                return view('pages.manage_brand', compact('get_brand', 'brand_name'));
            } elseif (empty($goc->brand_name) && ! empty($goc->brand_status)) {
                $brand_status = $goc->brand_status;
                $get_brand    = ZBrandConfig::where('brand_status', $goc->brand_status)->paginate(10);
                return view('pages.manage_brand', compact('get_brand', 'brand_status'));
            } else {
                return redirect("/admin/manage-brand");
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_brand()
    {
        if (Auth::check() && in_array("settingC", request()->user_right)) {
            return view('pages.Settings.add_brand');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_brand_post(Request $goc)
    {
        if (Auth::check() && in_array("settingC", request()->user_right)) {
            $brand_image = "";
            if (request()->hasFile('brand_image')) {
                $file        = $goc->file('brand_image');
                $ext         = $file->getClientOriginalExtension();
                $filename    = $file->getClientOriginalName();
                $brand_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                $file->move(public_path('assets/brand_image'), $brand_image);
                $thumb = Image::make(public_path('assets/brand_image') . "/" . $brand_image)->resize(200, 100, function ($constraint) {
                    $constraint->aspectRatio();
                });
                $thumb->save(public_path('assets/brand_image_thumbnails') . "/" . $brand_image);
            }
            $add_brand = ZBrandConfig::create([
                'brand_name'          => ucwords($goc->brand_name),
                'brand_website'       => strtolower($goc->brand_website),
                'brand_slug'          => strtolower($goc->brand_slug),
                'brand_description'   => $goc->brand_description,
                'brand_thumbnail'     => $brand_image,
                'brand_parant_id'     => $goc->parent_brand_id,
                'is_visible'          => $goc->brand_visibility,
                'brand_status'        => $goc->brand_status,
                'brand_publish_date'  => $goc->brand_publish_date,
                'brand_page_title'    => ucwords($goc->page_title),
                'brand_meta_keywords' => $goc->meta_keywords,
                'brand_meta_desc'     => $goc->meta_description,
                'date'                => today_date(),
                'time'                => today_time(),
                'ip'                  => get_client_ip(),
                'browser'             => get_client_browser(),
            ]);
            $add_logs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Brand Added',
                'activity_notes' => ucwords($goc->brand_name) . " brand has been created",
                'id'             => $add_brand->brand_id,
                'id_source'      => 'Brand',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            return redirect()->to(route('manage_brand', ['success' => 'added']))->with('success', 'brand added');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_brand($brand_id)
    {
        if (Auth::check() && in_array("settingW", request()->user_right)) {
            $brand = ZBrandConfig::where('brand_id', Crypt::decryptString($brand_id))->first();
            return view('pages.Settings.edit_brand', compact('brand'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_brand_post(Request $goc)
    {
        if (Auth::check() && in_array("settingW", request()->user_right)) {
            $brand_image = "";
            $get_brand   = ZBrandConfig::where("brand_id", Crypt::decryptString($goc->edit_brand_id))->first();
            if (request()->hasFile('brand_image')) {
                $file        = $goc->file('brand_image');
                $ext         = $file->getClientOriginalExtension();
                $brand_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                $file->move(public_path('assets/brand_image'), $brand_image);
                $thumb = Image::make(public_path('assets/brand_image') . "/" . $brand_image)->resize(200, 100, function ($constraint) {
                    $constraint->aspectRatio();
                });
                $thumb->save(public_path('assets/brand_image_thumbnails') . "/" . $brand_image);
            } else {
                $brand_image = $get_brand->brand_thumbnail;
            }
            $udpate_brand = ZBrandConfig::where("brand_id", Crypt::decryptString($goc->edit_brand_id))->update([
                'brand_name'          => ucwords($goc->brand_name),
                'brand_website'       => strtolower($goc->brand_website),
                'brand_slug'          => strtolower($goc->brand_slug),
                'brand_description'   => $goc->brand_description,
                'brand_thumbnail'     => $brand_image,
                'brand_parant_id'     => $goc->parent_brand_id,
                'is_visible'          => $goc->brand_visibility,
                'brand_status'        => $goc->brand_status,
                'brand_publish_date'  => $goc->brand_publish_date,
                'brand_page_title'    => ucwords($goc->page_title),
                'brand_meta_keywords' => $goc->meta_keywords,
                'brand_meta_desc'     => $goc->meta_description,
                'date'                => today_date(),
                'time'                => today_time(),
                'ip'                  => get_client_ip(),
                'browser'             => get_client_browser(),
            ]);
            $add_logs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Brand Modified',
                'activity_notes' => ucwords($goc->brand_name) . " brand has been modified.",
                'id'             => Crypt::decryptString($goc->edit_brand_id),
                'id_source'      => 'Brand',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            return redirect()->to(route('manage_brand', ['success' => 'modified']))->with('success', 'brand modified');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function delete_brand_post(Request $goc)
    {
        if (Auth::check() && in_array("settingD", request()->user_right)) {
            $delete_brand_id = explode(",", $goc->selected_brand_id);
            $catcher         = false;
            foreach ($delete_brand_id as $delete_brand) {
                $checkIfChildBrandExist = ZBrandConfig::where("brand_parant_id", $delete_brand_id)->first();
                if (! $checkIfChildBrandExist) {
                    $get_brand_name = ZBrandConfig::where('brand_id', $delete_brand)->select('brand_name')->first();
                    $add_logs       = GocActivityLogs::create([
                        'u_id'           => Auth::user()->u_id,
                        'role_id'        => Auth::user()->role_id,
                        'module_id'      => Auth::user()->module_id,
                        'user_name'      => Auth::user()->name,
                        'activity_type'  => 'Brand Deleted',
                        'activity_notes' => ucwords($get_brand_name->brand_name) . " brand has been deleted.",
                        'id'             => $delete_brand,
                        'id_source'      => 'Brand',
                        'date'           => today_date(),
                        'time'           => today_time(),
                        'ip'             => get_client_ip(),
                        'browser'        => get_client_browser(),
                    ]);
                    $delete_brand = ZBrandConfig::whereIn("brand_id", $delete_brand_id)->delete();
                } else {
                    $catcher = true;
                }
            }
            if ($catcher && count($delete_brand_id) == 1) {
                return redirect()->to(route('manage_brand', ['success' => 'partial']))->with('success', 'brand deleted');
            }
            if ($catcher) {
                return redirect()->to(route('manage_brand', ['success' => 'partialdeleted']))->with('success', 'brand deleted');
            } else {
                return redirect()->to(route('manage_brand', ['success' => 'deleted']))->with('success', 'brand deleted');
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function get_brand_details(Request $goc, $brand_id)
    {
        if (Auth::check()) {
            $get_brand         = ZBrandConfig::where('brand_id', Crypt::decryptString($brand_id))->first();
            $get_history       = GocActivityLogs::where('id', Crypt::decryptString($brand_id))->where('id_source', "Brand")->get();
            $get_product_count = GocProduct::where('brand_id', Crypt::decryptString($brand_id))->count();
            return response()->json([
                'status'        => 200,
                'brand'         => $get_brand,
                'total_product' => $get_product_count,
                'brand_history' => $get_history,
            ]);
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_badge()
    {
        if (Auth::check() && in_array("settingR", request()->user_right)) {
            $get_badge = ZBadgeConfig::paginate(50);
            return view('pages.manage_badge', compact('get_badge'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function badge_filter(Request $goc)
    {
        if (Auth::check() && in_array("settingR", request()->user_right)) {
            if (! empty($goc->badge_name) && ! empty($goc->badge_status)) {
                $badge_name   = ucwords(strtolower($goc->badge_name));
                $get_badge    = ZBadgeConfig::where('badge_name', 'LIKE', '%' . $badge_name . '%')->where('badge_status', $goc->badge_status)->paginate(10);
                $badge_status = $goc->badge_status;
                return view('pages.manage_badge', compact('get_badge', 'badge_name', 'badge_status'));
            } elseif (! empty($goc->badge_name) && empty($goc->badge_status)) {
                $badge_name = ucwords(strtolower($goc->badge_name));
                $get_badge  = ZBadgeConfig::where('badge_name', 'LIKE', '%' . $badge_name . '%')->paginate(10);
                return view('pages.manage_badge', compact('get_badge', 'badge_name'));
            } elseif (empty($goc->badge_name) && ! empty($goc->badge_status)) {
                $badge_status = $goc->badge_status;
                $get_badge    = ZBadgeConfig::where('badge_status', $goc->badge_status)->paginate(10);
                return view('pages.manage_badge', compact('get_badge', 'badge_status'));
            } else {
                return redirect("/admin/manage-badge");
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_badge()
    {
        if (Auth::check() && in_array("settingC", request()->user_right)) {
            return view('pages.Settings.add_badge');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_badge_post(Request $goc)
    {
        if (Auth::check() && in_array("settingC", request()->user_right)) {
            $badge_image = "";
            if (request()->hasFile('badge_image')) {
                $file        = $goc->file('badge_image');
                $ext         = $file->getClientOriginalExtension();
                $filename    = $file->getClientOriginalName();
                $badge_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                $file->move(public_path('assets/badge_image'), $badge_image);
                $thumb = Image::make(public_path('assets/badge_image') . "/" . $badge_image)->resize(200, 100, function ($constraint) {
                    $constraint->aspectRatio();
                });
                $thumb->save(public_path('assets/badge_image_thumbnails') . "/" . $badge_image);
            }
            $add_badge = ZBadgeConfig::create([
                'badge_name'         => ucwords($goc->badge_name),
                'badge_description'  => $goc->badge_description,
                'badge_thumbnail'    => $badge_image,
                'is_visible'         => $goc->badge_visibility,
                'badge_status'       => $goc->badge_status,
                'badge_publish_date' => $goc->badge_publish_date,
                'date'               => today_date(),
                'time'               => today_time(),
                'ip'                 => get_client_ip(),
                'browser'            => get_client_browser(),
            ]);
            $add_logs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Badge Added',
                'activity_notes' => ucwords($goc->badge_name) . " badge has been created",
                'id'             => $add_badge->badge_id,
                'id_source'      => 'Badge',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            return redirect()->to(route('manage_badge', ['success' => 'added']))->with('success', 'badge added');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_badge($badge_id)
    {
        if (Auth::check() && in_array("settingW", request()->user_right)) {
            $badge = ZBadgeConfig::where('badge_id', Crypt::decryptString($badge_id))->first();
            return view('pages.Settings.edit_badge', compact('badge'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_badge_post(Request $goc)
    {
        if (Auth::check() && in_array("settingW", request()->user_right)) {
            $badge_image = "";
            $get_badge   = ZBadgeConfig::where("badge_id", Crypt::decryptString($goc->edit_badge_id))->first();
            if (request()->hasFile('badge_image')) {
                $file        = $goc->file('badge_image');
                $ext         = $file->getClientOriginalExtension();
                $badge_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                $file->move(public_path('assets/badge_image'), $badge_image);
                $thumb = Image::make(public_path('assets/badge_image') . "/" . $badge_image)->resize(200, 100, function ($constraint) {
                    $constraint->aspectRatio();
                });
                $thumb->save(public_path('assets/badge_image_thumbnails') . "/" . $badge_image);
            } else {
                $badge_image = $get_badge->badge_thumbnail;
            }
            $udpate_badge = ZBadgeConfig::where("badge_id", Crypt::decryptString($goc->edit_badge_id))->update([
                'badge_name'         => ucwords($goc->badge_name),
                'badge_description'  => $goc->badge_description,
                'badge_thumbnail'    => $badge_image,
                'is_visible'         => $goc->badge_visibility,
                'badge_status'       => $goc->badge_status,
                'badge_publish_date' => $goc->badge_publish_date,
                'date'               => today_date(),
                'time'               => today_time(),
                'ip'                 => get_client_ip(),
                'browser'            => get_client_browser(),
            ]);
            $add_logs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Badge Modified',
                'activity_notes' => ucwords($goc->badge_name) . " badge has been modified.",
                'id'             => Crypt::decryptString($goc->edit_badge_id),
                'id_source'      => 'Badge',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            return redirect()->to(route('manage_badge', ['success' => 'modified']))->with('success', 'badge modified');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function delete_badge_post(Request $goc)
    {
        if (Auth::check() && in_array("settingD", request()->user_right)) {
            $delete_badge_id = explode(",", $goc->selected_badge_id);
            foreach ($delete_badge_id as $delete_badge) {
                $get_badge_name = ZBadgeConfig::where('badge_id', $delete_badge)->select('badge_name')->first();
                $add_logs       = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Badge Deleted',
                    'activity_notes' => ucwords($get_badge_name->badge_name) . " badge has been deleted.",
                    'id'             => $delete_badge,
                    'id_source'      => 'Badge',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
            }
            $delete_badge = ZBadgeConfig::whereIn("badge_id", $delete_badge_id)->delete();
            return redirect()->to(route('manage_badge', ['success' => 'deleted']))->with('success', 'badge deleted');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function get_badge_details(Request $goc, $badge_id)
    {
        if (Auth::check()) {
            $get_badge         = ZBadgeConfig::where('badge_id', Crypt::decryptString($badge_id))->first();
            $get_history       = GocActivityLogs::where('id', Crypt::decryptString($badge_id))->where('id_source', "Badge")->get();
            $get_product_count = GocProduct::where('badge_id', Crypt::decryptString($badge_id))->count();
            return response()->json([
                'status'        => 200,
                'badge'         => $get_badge,
                'total_product' => $get_product_count,
                'badge_history' => $get_history,
            ]);
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_intervention()
    {
        if (Auth::check() && in_array("settingR", request()->user_right)) {
            $get_intervention = ZInterventionConfig::orderBy('intervention_id', 'DESC')->paginate(50);
            return view('pages.manage_intervention', compact('get_intervention'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function intervention_filter(Request $goc)
    {
        if (Auth::check() && in_array("settingR", request()->user_right)) {
            if (! empty($goc->intervention_name) && ! empty($goc->intervention_status)) {
                $intervention_name   = ucwords(strtolower($goc->intervention_name));
                $get_intervention    = ZInterventionConfig::where('intervention_name', 'LIKE', '%' . $intervention_name . '%')->where('intervention_status', $goc->intervention_status)->paginate(10);
                $intervention_status = $goc->intervention_status;
                return view('pages.manage_intervention', compact('get_intervention', 'intervention_name', 'intervention_status'));
            } elseif (! empty($goc->intervention_name) && empty($goc->intervention_status)) {
                $intervention_name = ucwords(strtolower($goc->intervention_name));
                $get_intervention  = ZInterventionConfig::where('intervention_name', 'LIKE', '%' . $intervention_name . '%')->paginate(10);
                return view('pages.manage_intervention', compact('get_intervention', 'intervention_name'));
            } elseif (empty($goc->intervention_name) && ! empty($goc->intervention_status)) {
                $intervention_status = $goc->intervention_status;
                $get_intervention    = ZInterventionConfig::where('intervention_status', $goc->intervention_status)->paginate(10);
                return view('pages.manage_intervention', compact('get_intervention', 'intervention_status'));
            } else {
                return redirect("/admin/manage-intervention");
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_intervention()
    {
        if (Auth::check() && in_array("settingC", request()->user_right)) {
            return view('pages.Settings.add_intervention');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_intervention_post(Request $goc)
    {
        if (Auth::check() && in_array("settingC", request()->user_right)) {
            $intervention_image = "";
            if (request()->hasFile('intervention_image')) {
                $file               = $goc->file('intervention_image');
                $ext                = $file->getClientOriginalExtension();
                $filename           = $file->getClientOriginalName();
                $intervention_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                $file->move(public_path('assets/intervention_image'), $intervention_image);
                $thumb = Image::make(public_path('assets/intervention_image') . "/" . $intervention_image)->resize(200, 100, function ($constraint) {
                    $constraint->aspectRatio();
                });
                $thumb->save(public_path('assets/intervention_image_thumbnails') . "/" . $intervention_image);
            }
            $add_intervention = ZInterventionConfig::create([
                'intervention_name'          => ucwords($goc->intervention_name),
                'intervention_slug'          => strtolower($goc->intervention_slug),
                'intervention_description'   => $goc->intervention_description,
                'intervention_thumbnail'     => $intervention_image,
                'is_visible'                 => $goc->intervention_visibility,
                'intervention_status'        => $goc->intervention_status,
                'intervention_publish_date'  => $goc->intervention_publish_date,
                'intervention_page_title'    => ucwords($goc->page_title),
                'intervention_meta_keywords' => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                'intervention_meta_desc'     => $goc->meta_description,
                'date'                       => today_date(),
                'time'                       => today_time(),
                'ip'                         => get_client_ip(),
                'browser'                    => get_client_browser(),
            ]);
            $add_logs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Intervention Added',
                'activity_notes' => ucwords($goc->intervention_name) . " intervention has been created",
                'id'             => $add_intervention->intervention_id,
                'id_source'      => 'Intervention',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            return redirect()->to(route('manage_intervention', ['success' => 'added']))->with('success', 'intervention added');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_intervention($intervention_id)
    {
        if (Auth::check() && in_array("settingW", request()->user_right)) {
            $intervention = ZInterventionConfig::where('intervention_id', Crypt::decryptString($intervention_id))->first();
            return view('pages.Settings.edit_intervention', compact('intervention'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_intervention_post(Request $goc)
    {
        if (Auth::check() && in_array("settingW", request()->user_right)) {
            $intervention_image = "";
            $get_intervention   = ZInterventionConfig::where("intervention_id", Crypt::decryptString($goc->edit_intervention_id))->first();
            if (request()->hasFile('intervention_image')) {
                $file               = $goc->file('intervention_image');
                $ext                = $file->getClientOriginalExtension();
                $intervention_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                $file->move(public_path('assets/intervention_image'), $intervention_image);
                $thumb = Image::make(public_path('assets/intervention_image') . "/" . $intervention_image)->resize(200, 100, function ($constraint) {
                    $constraint->aspectRatio();
                });
                $thumb->save(public_path('assets/intervention_image_thumbnails') . "/" . $intervention_image);
            } else {
                $intervention_image = $get_intervention->intervention_thumbnail;
            }
            $udpate_intervention = ZInterventionConfig::where("intervention_id", Crypt::decryptString($goc->edit_intervention_id))->update([
                'intervention_name'          => ucwords($goc->intervention_name),
                'intervention_slug'          => strtolower($goc->intervention_slug),
                'intervention_description'   => $goc->intervention_description,
                'intervention_thumbnail'     => $intervention_image,
                'is_visible'                 => $goc->intervention_visibility,
                'intervention_status'        => $goc->intervention_status,
                'intervention_publish_date'  => $goc->intervention_publish_date,
                'intervention_page_title'    => ucwords($goc->page_title),
                'intervention_meta_keywords' => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                'intervention_meta_desc'     => $goc->meta_description,
                'date'                       => today_date(),
                'time'                       => today_time(),
                'ip'                         => get_client_ip(),
                'browser'                    => get_client_browser(),
            ]);
            $add_logs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Intervention Modified',
                'activity_notes' => ucwords($goc->intervention_name) . " intervention has been modified.",
                'id'             => Crypt::decryptString($goc->edit_intervention_id),
                'id_source'      => 'Intervention',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            return redirect()->to(route('manage_intervention', ['success' => 'modified']))->with('success', 'intervention modified');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function delete_intervention_post(Request $goc)
    {
        if (Auth::check() && in_array("settingD", request()->user_right)) {
            $delete_intervention_id = explode(",", $goc->selected_intervention_id);
            foreach ($delete_intervention_id as $delete_intervention) {
                $get_intervention_name = ZInterventionConfig::where('intervention_id', $delete_intervention)->select('intervention_name')->first();
                $add_logs              = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Intervention Deleted',
                    'activity_notes' => ucwords($get_intervention_name->intervention_name) . " intervention has been deleted.",
                    'id'             => $delete_intervention,
                    'id_source'      => 'Intervention',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
            }
            $delete_intervention = ZInterventionConfig::whereIn("intervention_id", $delete_intervention_id)->delete();
            return redirect()->to(route('manage_intervention', ['success' => 'deleted']))->with('success', 'intervention deleted');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function get_intervention_details(Request $goc, $intervention_id)
    {
        if (Auth::check()) {
            $get_intervention  = ZInterventionConfig::where('intervention_id', Crypt::decryptString($intervention_id))->first();
            $get_history       = GocActivityLogs::where('id', Crypt::decryptString($intervention_id))->where('id_source', "Intervention")->get();
            $get_product_count = GocProduct::where('intervention_id', Crypt::decryptString($intervention_id))->count();
            return response()->json([
                'status'               => 200,
                'intervention'         => $get_intervention,
                'total_product'        => $get_product_count,
                'intervention_history' => $get_history,
            ]);
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_hsn_sac()
    {
        if (Auth::check() && in_array("settingR", request()->user_right)) {
            $get_hsn_sac = ZHsnSacConfig::paginate(50);
            return view('pages.manage_hsn_sac', compact('get_hsn_sac'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function hsn_sac_filter(Request $goc)
    {
        if (Auth::check() && in_array("settingR", request()->user_right)) {
            if (! empty($goc->hsn_sac_code) && ! empty($goc->hsn_sac_status)) {
                $hsn_sac_code   = ucwords(strtolower($goc->hsn_sac_code));
                $get_hsn_sac    = ZHsnSacConfig::where('hsn_sac_code', 'LIKE', '%' . $hsn_sac_code . '%')->where('hsn_sac_status', $goc->hsn_sac_status)->paginate(10);
                $hsn_sac_status = $goc->hsn_sac_status;
                return view('pages.manage_hsn_sac', compact('get_hsn_sac', 'hsn_sac_code', 'hsn_sac_status'));
            } elseif (! empty($goc->hsn_sac_code) && empty($goc->hsn_sac_status)) {
                $hsn_sac_code = ucwords(strtolower($goc->hsn_sac_code));
                $get_hsn_sac  = ZHsnSacConfig::where('hsn_sac_code', 'LIKE', '%' . $hsn_sac_code . '%')->paginate(10);
                return view('pages.manage_hsn_sac', compact('get_hsn_sac', 'hsn_sac_code'));
            } elseif (empty($goc->hsn_sac_code) && ! empty($goc->hsn_sac_status)) {
                $hsn_sac_status = $goc->hsn_sac_status;
                $get_hsn_sac    = ZHsnSacConfig::where('hsn_sac_status', $goc->hsn_sac_status)->paginate(10);
                return view('pages.manage_hsn_sac', compact('get_hsn_sac', 'hsn_sac_status'));
            } else {
                return redirect("/manage-hsn-sac");
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_hsn_sac()
    {
        if (Auth::check() && in_array("settingC", request()->user_right)) {
            return view('pages.Settings.add_hsn_sac');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_hsn_sac_post(Request $goc)
    {
        if (Auth::check() && in_array("settingC", request()->user_right)) {
            $add_hsn_sac = ZHsnSacConfig::create([
                'hsn_sac_code'         => ucwords($goc->hsn_sac_code),
                'hsn_sac_tax'          => $goc->hsn_sac_tax,
                'hsn_sac_description'  => $goc->hsn_sac_description,
                'is_visible'           => $goc->hsn_sac_visibility,
                'hsn_sac_status'       => $goc->hsn_sac_status,
                'hsn_sac_publish_date' => $goc->hsn_sac_publish_date,
                'date'                 => today_date(),
                'time'                 => today_time(),
                'ip'                   => get_client_ip(),
                'browser'              => get_client_browser(),
            ]);
            $add_logs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'HSN/SAC Added',
                'activity_notes' => ucwords($goc->hsn_sac_code) . " hsn/sac has been created",
                'id'             => $add_hsn_sac->hsn_sac_id,
                'id_source'      => 'HSN/SAC',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            if ($goc->ajax()) {
                return response()->json([
                    'status' => 200,
                ]);
            } else {
                return redirect()->to(route('manage_hsn_sac', ['success' => 'added']))->with('success', 'hsn_sac added');
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_hsn_sac($hsn_sac_id)
    {
        if (Auth::check() && in_array("settingW", request()->user_right)) {
            $hsn_sac = ZHsnSacConfig::where('hsn_sac_id', Crypt::decryptString($hsn_sac_id))->first();
            return view('pages.Settings.edit_hsn_sac', compact('hsn_sac'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_hsn_sac_post(Request $goc)
    {
        if (Auth::check() && in_array("settingW", request()->user_right)) {
            $udpate_intervention = ZHsnSacConfig::where("hsn_sac_id", Crypt::decryptString($goc->edit_hsn_sac_id))->update([
                'hsn_sac_code'         => ucwords($goc->hsn_sac_code),
                'hsn_sac_tax'          => $goc->hsn_sac_tax,
                'hsn_sac_description'  => $goc->hsn_sac_description,
                'is_visible'           => $goc->hsn_sac_visibility,
                'hsn_sac_status'       => $goc->hsn_sac_status,
                'hsn_sac_publish_date' => $goc->hsn_sac_publish_date,
                'date'                 => today_date(),
                'time'                 => today_time(),
                'ip'                   => get_client_ip(),
                'browser'              => get_client_browser(),
            ]);
            $add_logs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'HSN/SAC Modified',
                'activity_notes' => ucwords($goc->hsn_sac_code) . " HSN/SAC has been modified.",
                'id'             => Crypt::decryptString($goc->edit_hsn_sac_id),
                'id_source'      => 'HSN/SAC',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            return redirect()->to(route('manage_hsn_sac', ['success' => 'modified']))->with('success', 'hsn_sac modified');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function delete_hsn_sac_post(Request $goc)
    {
        if (Auth::check() && in_array("settingD", request()->user_right)) {
            $delete_hsn_sac_id = explode(",", $goc->selected_hsn_sac_id);
            foreach ($delete_hsn_sac_id as $delete_hsn_sac) {
                $get_hsn_sac_code = ZHsnSacConfig::where('hsn_sac_id', $delete_hsn_sac)->select('hsn_sac_code')->first();
                $add_logs         = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'HSN/SAC Deleted',
                    'activity_notes' => ucwords($get_hsn_sac_code->hsn_sac_code) . " hsn_sac has been deleted.",
                    'id'             => $delete_hsn_sac,
                    'id_source'      => 'HSN/SAC',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
            }
            $delete_hsn_sac = ZHsnSacConfig::whereIn("hsn_sac_id", $delete_hsn_sac_id)->delete();
            return redirect()->to(route('manage_hsn_sac', ['success' => 'deleted']))->with('success', 'hsn_sac deleted');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function get_hsn_sac_details(Request $goc, $hsn_sac_id)
    {
        if (Auth::check()) {
            $get_hsn_sac       = ZHsnSacConfig::where('hsn_sac_id', Crypt::decryptString($hsn_sac_id))->first();
            $get_history       = GocActivityLogs::where('id', Crypt::decryptString($hsn_sac_id))->where('id_source', "HSN/SAC")->get();
            $get_product_count = GocProduct::where('hsn_sac_id', Crypt::decryptString($hsn_sac_id))->count();
            return response()->json([
                'status'          => 200,
                'hsn_sac'         => $get_hsn_sac,
                'total_product'   => $get_product_count,
                'hsn_sac_history' => $get_history,
            ]);
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function get_all_hsn_sac(Request $goc)
    {
        if (Auth::check()) {
            $get_hsn_sac = ZHsnSacConfig::orderBy('hsn_sac_id', 'DESC')->get();
            return response()->json([
                'status'  => 200,
                'hsn_sac' => $get_hsn_sac,
            ]);
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_safety()
    {
        if (Auth::check() && in_array("settingR", request()->user_right)) {
            $get_safety = ZConfigSafety::paginate(50);
            return view('pages.manage_safety', compact('get_safety'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function safety_filter(Request $goc)
    {
        if (Auth::check() && in_array("settingR", request()->user_right)) {
            if (! empty($goc->safety_name) && ! empty($goc->safety_status)) {
                $safety_name   = strtolower(str_replace(' ', '', $goc->safety_name));
                $get_safety    = ZConfigSafety::whereRaw('LOWER(REPLACE(safety_name, " ", "")) LIKE ?', ['%' . $safety_name . '%'])->where('safety_status', $goc->safety_status)->paginate(10);
                $safety_status = $goc->safety_status;
                return view('pages.manage_safety', compact('get_safety', 'safety_name', 'safety_status'));
            } elseif (! empty($goc->safety_name) && empty($goc->safety_status)) {
                $safety_name = strtolower(str_replace(' ', '', $goc->safety_name));
                $get_safety  = ZConfigSafety::whereRaw('LOWER(REPLACE(safety_name, " ", "")) LIKE ?', ['%' . $safety_name . '%'])->paginate(10);
                return view('pages.manage_safety', compact('get_safety', 'safety_name'));
            } elseif (empty($goc->safety_name) && ! empty($goc->safety_status)) {
                $safety_status = $goc->safety_status;
                $get_safety    = ZConfigSafety::where('safety_status', $goc->safety_status)->paginate(10);
                return view('pages.manage_safety', compact('get_safety', 'safety_status'));
            } else {
                return redirect("/manage-safety");
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_safety()
    {
        if (Auth::check() && in_array("settingC", request()->user_right)) {
            return view('pages.Settings.add_safety');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_safety_post(Request $goc)
    {
        if (Auth::check() && in_array("settingC", request()->user_right)) {

            $add_safety = ZConfigSafety::create([
                'safety_name'         => ucwords($goc->safety_name),
                'safety_description'  => $goc->safety_description,
                'is_visible'          => $goc->safety_visibility,
                'safety_status'       => $goc->safety_status,
                'safety_publish_date' => $goc->safety_publish_date,
                'date'                => today_date(),
                'time'                => today_time(),
                'ip'                  => get_client_ip(),
                'browser'             => get_client_browser(),
            ]);
            $add_logs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Safety Added',
                'activity_notes' => ucwords($goc->safety_name) . " safety has been created",
                'id'             => $add_safety->safety_id,
                'id_source'      => 'Safety',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            return redirect()->to(route('manage_safety', ['success' => 'added']))->with('success', 'safety added');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_safety($safety_id)
    {
        if (Auth::check() && in_array("settingW", request()->user_right)) {
            $safety = ZConfigSafety::where('safety_id', Crypt::decryptString($safety_id))->first();
            return view('pages.Settings.edit_safety', compact('safety'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_safety_post(Request $goc)
    {
        if (Auth::check() && in_array("settingW", request()->user_right)) {

            $udpate_safety = ZConfigSafety::where("safety_id", Crypt::decryptString($goc->edit_safety_id))->update([
                'safety_name'         => ucwords($goc->safety_name),
                'safety_description'  => $goc->safety_description,
                'is_visible'          => $goc->safety_visibility,
                'safety_status'       => $goc->safety_status,
                'safety_publish_date' => $goc->safety_publish_date,
            ]);
            $add_logs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Safety Modified',
                'activity_notes' => ucwords($goc->safety_name) . " safety has been modified.",
                'id'             => Crypt::decryptString($goc->edit_safety_id),
                'id_source'      => 'Safety',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            return redirect()->to(route('manage_safety', ['success' => 'modified']))->with('success', 'safety modified');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function delete_safety_post(Request $goc)
    {
        if (Auth::check() && in_array("settingD", request()->user_right)) {
            $delete_safety_id = explode(",", $goc->selected_safety_id);
            foreach ($delete_safety_id as $delete_safety) {
                $get_safety_name = ZConfigSafety::where('safety_id', $delete_safety)->select('safety_name')->first();
                $add_logs        = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Safety Deleted',
                    'activity_notes' => ucwords($get_safety_name->safety_name) . " safety has been deleted.",
                    'id'             => $delete_safety,
                    'id_source'      => 'Safety',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
            }
            $delete_safety = ZConfigSafety::whereIn("safety_id", $delete_safety_id)->delete();
            return redirect()->to(route('manage_safety', ['success' => 'deleted']))->with('success', 'safety deleted');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function get_safety_details(Request $goc, $safety_id)
    {
        if (Auth::check()) {
            $get_safety        = ZConfigSafety::where('safety_id', Crypt::decryptString($safety_id))->first();
            $get_history       = GocActivityLogs::where('id', Crypt::decryptString($safety_id))->where('id_source', "Safety")->get();
            $get_product_count = GocProduct::where('safety_id', Crypt::decryptString($safety_id))->count();
            return response()->json([
                'status'         => 200,
                'safety'         => $get_safety,
                'total_product'  => $get_product_count,
                'safety_history' => $get_history,
            ]);
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function get_safety_detail(Request $goc, $safety_id)
    {
        if (Auth::check()) {
            $get_safety = ZConfigSafety::where('safety_id', $safety_id)->first();
            return response()->json([
                'status' => 200,
                'safety' => $get_safety,
            ]);
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_color()
    {
        if (Auth::check() && in_array("settingR", request()->user_right)) {
            $get_color = ZConfigColor::orderBy('color_id', 'DESC')->paginate(50);
            return view('pages.manage_color', compact('get_color'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function color_filter(Request $goc)
    {
        if (Auth::check() && in_array("settingR", request()->user_right)) {
            if (! empty($goc->color_name) && ! empty($goc->color_status)) {
                $color_name   = ucwords(strtolower($goc->color_name));
                $get_color    = ZConfigColor::where('color_name', 'LIKE', '%' . $color_name . '%')->where('color_status', $goc->color_status)->paginate(10);
                $color_status = $goc->color_status;
                return view('pages.manage_color', compact('get_color', 'color_name', 'color_status'));
            } elseif (! empty($goc->color_name) && empty($goc->color_status)) {
                $color_name = ucwords(strtolower($goc->color_name));
                $get_color  = ZConfigColor::where('color_name', 'LIKE', '%' . $color_name . '%')->paginate(10);
                return view('pages.manage_color', compact('get_color', 'color_name'));
            } elseif (empty($goc->color_name) && ! empty($goc->color_status)) {
                $color_status = $goc->color_status;
                $get_color    = ZConfigColor::where('color_status', $goc->color_status)->paginate(10);
                return view('pages.manage_color', compact('get_color', 'color_status'));
            } else {
                return redirect("/manage-color");
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_color()
    {
        if (Auth::check() && in_array("settingC", request()->user_right)) {
            return view('pages.Settings.add_color');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_color_post(Request $goc)
    {
        if (Auth::check() && in_array("settingC", request()->user_right)) {

            $add_color = ZConfigColor::create([
                'color_name'         => ucwords($goc->color_name),
                'color_code'         => $goc->color_code,
                'is_visible'         => $goc->color_visibility,
                'color_status'       => $goc->color_status,
                'color_publish_date' => $goc->color_publish_date,
                'date'               => today_date(),
                'time'               => today_time(),
                'ip'                 => get_client_ip(),
                'browser'            => get_client_browser(),
            ]);
            $add_logs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Color Added',
                'activity_notes' => ucwords($goc->color_name) . " color has been created",
                'id'             => $add_color->color_id,
                'id_source'      => 'Color',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            return redirect()->to(route('manage_color', ['success' => 'added']))->with('success', 'color added');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_color($color_id)
    {
        if (Auth::check() && in_array("settingW", request()->user_right)) {
            $color = ZConfigColor::where('color_id', Crypt::decryptString($color_id))->first();
            return view('pages.Settings.edit_color', compact('color'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_color_post(Request $goc)
    {
        if (Auth::check() && in_array("settingW", request()->user_right)) {

            $udpate_color = ZConfigColor::where("color_id", Crypt::decryptString($goc->edit_color_id))->update([
                'color_name'         => ucwords($goc->color_name),
                'color_code'         => $goc->color_code,
                'is_visible'         => $goc->color_visibility,
                'color_status'       => $goc->color_status,
                'color_publish_date' => $goc->color_publish_date,
            ]);
            $add_logs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Color Modified',
                'activity_notes' => ucwords($goc->color_name) . " color has been modified.",
                'id'             => Crypt::decryptString($goc->edit_color_id),
                'id_source'      => 'Color',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            return redirect()->to(route('manage_color', ['success' => 'modified']))->with('success', 'color modified');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function delete_color_post(Request $goc)
    {
        if (Auth::check() && in_array("settingD", request()->user_right)) {
            $delete_color_id = explode(",", $goc->selected_color_id);
            foreach ($delete_color_id as $delete_color) {
                $get_color_name = ZConfigColor::where('color_id', $delete_color)->select('color_name')->first();
                $add_logs       = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Color Deleted',
                    'activity_notes' => ucwords($get_color_name->color_name) . " color has been deleted.",
                    'id'             => $delete_color,
                    'id_source'      => 'Color',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
            }
            $delete_color = ZConfigColor::whereIn("color_id", $delete_color_id)->delete();
            return redirect()->to(route('manage_color', ['success' => 'deleted']))->with('success', 'color deleted');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_size()
    {
        if (Auth::check() && in_array("settingR", request()->user_right)) {
            $get_size = ZConfigSize::paginate(50);
            return view('pages.manage_size', compact('get_size'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function size_filter(Request $goc)
    {
        if (Auth::check() && in_array("settingR", request()->user_right)) {
            if (! empty($goc->size_name) && ! empty($goc->size_status)) {
                $size_name   = strtolower(str_replace(' ', '', $goc->size_name));
                $get_size    = ZConfigSize::whereRaw('LOWER(REPLACE(size_name, " ", "")) LIKE ?', ['%' . $size_name . '%'])->where('size_status', $goc->size_status)->paginate(10);
                $size_status = $goc->size_status;
                return view('pages.manage_size', compact('get_size', 'size_name', 'size_status'));
            } elseif (! empty($goc->size_name) && empty($goc->size_status)) {
                $size_name = strtolower(str_replace(' ', '', $goc->size_name));
                $get_size  = ZConfigSize::whereRaw('LOWER(REPLACE(size_name, " ", "")) LIKE ?', ['%' . $size_name . '%'])->paginate(10);
                return view('pages.manage_size', compact('get_size', 'size_name'));
            } elseif (empty($goc->size_name) && ! empty($goc->size_status)) {
                $size_status = $goc->size_status;
                $get_size    = ZConfigSize::where('size_status', $goc->size_status)->paginate(10);
                return view('pages.manage_size', compact('get_size', 'size_status'));
            } else {
                return redirect("/manage-size");
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_size()
    {
        if (Auth::check() && in_array("settingC", request()->user_right)) {
            return view('pages.Settings.add_size');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_size_post(Request $goc)
    {
        if (Auth::check() && in_array("settingC", request()->user_right)) {
            // dd($goc);
            $check_set_name = ZConfigSize::where('size_name', ucwords($goc->size_set_name))->first();
            if ($check_set_name) {
                return response()->json([
                    'status' => 300,
                ]);
            } else {
                $size_chart = "";
                if (request()->hasFile('size_chart')) {
                    $file       = $goc->file('size_chart');
                    $ext        = $file->getClientOriginalExtension();
                    $filename   = $file->getClientOriginalName();
                    $size_chart = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                    $file->move(public_path('assets/size_chart'), $size_chart);
                }
                $size_arr = [];
                foreach ($goc->size_name as $size) {
                    array_push($size_arr, $size);
                }
                $add_size = ZConfigSize::create([
                    'size_name'         => ucwords($goc->size_set_name),
                    'size_code'         => implode(",", $size_arr),
                    'size_chart'        => $size_chart,
                    'is_visible'        => $goc->size_visibility,
                    'size_status'       => $goc->size_status,
                    'size_publish_date' => $goc->size_publish_date,
                    'date'              => today_date(),
                    'time'              => today_time(),
                    'ip'                => get_client_ip(),
                    'browser'           => get_client_browser(),
                ]);
                $add_logs = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Size Added',
                    'activity_notes' => ucwords($goc->size_set_name) . " size has been created",
                    'id'             => $add_size->size_id,
                    'id_source'      => 'Size',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                return response()->json([
                    'status' => 200,
                ]);
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_size($size_id)
    {
        if (Auth::check() && in_array("settingW", request()->user_right)) {
            $size = ZConfigSize::where('size_id', Crypt::decryptString($size_id))->first();
            return view('pages.Settings.edit_size', compact('size'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_size_post(Request $goc)
    {
        if (Auth::check() && in_array("settingW", request()->user_right)) {
            $check_set_name = ZConfigSize::whereNotIn('size_id', [$goc->edit_size_id])->where('size_name', ucwords($goc->size_set_name))->first();
            if ($check_set_name) {
                return response()->json([
                    'status' => 300,
                ]);
            } else {

                $size_chart = "";
                $get_size   = ZConfigSize::where("size_id", $goc->edit_size_id)->first();
                if (request()->hasFile('size_chart')) {
                    $file       = $goc->file('size_chart');
                    $ext        = $file->getClientOriginalExtension();
                    $size_chart = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                    $file->move(public_path('assets/size_chart'), $size_chart);
                } else {
                    $size_chart = $get_size->size_chart;
                }
                $set_name    = $get_size->size_name;
                $delete_size = ZConfigSize::where('size_id', $goc->edit_size_id)->delete();
                $size_arr    = [];
                foreach ($goc->size_name as $size) {
                    array_push($size_arr, $size);
                }
                $add_size = ZConfigSize::create([
                    'size_name'         => ucwords($goc->size_set_name),
                    'size_code'         => implode(",", $size_arr),
                    'size_chart'        => $size_chart,
                    'is_visible'        => $goc->size_visibility,
                    'size_status'       => $goc->size_status,
                    'size_publish_date' => $goc->size_publish_date,
                    'date'              => today_date(),
                    'time'              => today_time(),
                    'ip'                => get_client_ip(),
                    'browser'           => get_client_browser(),
                ]);
                $add_logs = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Size Modified',
                    'activity_notes' => ucwords($set_name) . " size has been modified.",
                    'id'             => $add_size->size_id,
                    'id_source'      => 'Size',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                return response()->json([
                    'status' => 200,
                ]);
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function delete_size_post(Request $goc)
    {
        if (Auth::check() && in_array("settingD", request()->user_right)) {
            $delete_size_id = explode(",", $goc->selected_size_id);
            foreach ($delete_size_id as $delete_size) {
                $get_size_name = ZConfigSize::where('size_id', $delete_size)->select('size_name')->first();
                $add_logs      = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'SizeZConfigSize Deleted',
                    'activity_notes' => ucwords($get_size_name->size_name) . " size has been deleted.",
                    'id'             => $delete_size,
                    'id_source'      => 'SizeZConfigSize',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
            }
            $delete_size = ZConfigSize::whereIn("size_id", $delete_size_id)->delete();
            return redirect()->to(route('manage_size', ['success' => 'deleted']))->with('success', 'size deleted');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }

    public function manage_orders()
    {
        if (Auth::check()) {
            $allQuery      = GocOrder::where('status', 'order placed')->with('user')->with('product')->groupby('transaction_order_id')->orderBy('transaction_order_id', 'DESC');
            $allOrder      = $allQuery->paginate(20);
            $allOrderCount = (clone $allQuery)->get()->count();
            // dd($allOrder);
            // $allOrderCount    = $allQuery->count();
            // dd($allOrderCount);
            $readyToShipCount = GocOrder::where('status', 'order approved')->with('user')->with('product')->orderBy('order_id', 'DESC')->count();
            $rejectedCount    = GocOrder::where('status', 'rejected')->with('user', 'product')->orderBy('order_id', 'DESC')->count();
            $pickupCount      = GocOrderShippingDetails::where('status', 'pickup scheduled')->orderBy('shipping_order_id', 'DESC')->count();
            $dispatchedCount  = GocOrderShippingDetails::where('status', 'order dispatched')->orderBy('shipping_order_id', 'DESC')->count();
            $deliverCount     = GocOrderShippingDetails::where('status', 'order delivered')->orderBy('shipping_order_id', 'DESC')->count();
            $rtoCount         = GocOrderShippingDetails::where('status', 'return to origin')->orderBy('shipping_order_id', 'DESC')->count();
            return view('pages.Orders.manage_orders', compact('allOrder', 'allOrderCount', 'pickupCount', 'rejectedCount', 'readyToShipCount', 'dispatchedCount', 'deliverCount', 'rtoCount'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_returns()
    {
        if (Auth::check()) {
            $allQuery             = GocOrder::where('status', 'order return requested')->with('user')->with('product')->groupby('transaction_order_id')->orderBy('transaction_order_id', 'DESC');
            $allOrder             = $allQuery->paginate(20);
            $allOrderCount        = (clone $allQuery)->get()->count();
            $approvedCount        = GocOrder::where('status', 'return request approved')->with('user', 'product')->orderBy('order_id', 'DESC')->count();
            $rejectedCount        = GocOrder::where('status', 'return request rejected')->with('user', 'product')->orderBy('order_id', 'DESC')->count();
            $pickupScheduledCount = GocOrderShippingDetails::where('status', 'return pickup scheduled')->orderBy('transaction_order_id', 'DESC')->count();
            $pickedupCount        = GocOrderShippingDetails::where('status', 'return order pickedup')->orderBy('transaction_order_id', 'DESC')->count();
            $receivedCount        = GocOrderShippingDetails::where('status', 'return order received')->orderBy('transaction_order_id', 'DESC')->count();
            return view('pages.Orders.manage_returns', compact('allOrder', 'allOrderCount', 'approvedCount', 'rejectedCount', 'receivedCount', 'pickupScheduledCount', 'pickedupCount'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_replacements()
    {
        if (Auth::check()) {
            $allQuery             = GocOrder::where('status', 'order replace requested')->with('user')->with('product')->groupby('transaction_order_id')->orderBy('transaction_order_id', 'DESC');
            $allOrder             = $allQuery->paginate(20);
            $allOrderCount        = (clone $allQuery)->get()->count();
            $approvedCount        = GocOrder::where('status', 'replace order approved')->with('user')->with('product')->groupby('transaction_order_id')->orderBy('transaction_order_id', 'DESC')->count();
            $rejectedCount        = GocOrder::where('status', 'replace order rejected')->with('user')->with('product')->groupby('transaction_order_id')->orderBy('transaction_order_id', 'DESC')->count();
            $pickupScheduledCount = GocOrderShippingDetails::where('status', 'replace pickup scheduled')->orderBy('transaction_order_id', 'DESC')->count();
            $pickedupCount        = GocOrderShippingDetails::where('status', 'replace order pickedup')->orderBy('transaction_order_id', 'DESC')->count();
            $receivedCount        = GocOrderShippingDetails::where('status', 'replace order received')->orderBy('transaction_order_id', 'DESC')->count();
            return view('pages.Orders.manage_replacements', compact('allOrder', 'allOrderCount', 'approvedCount', 'pickupScheduledCount', 'pickedupCount', 'receivedCount', 'rejectedCount'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_qc_check()
    {
        if (Auth::check()) {
            $query            = GocOrderShippingDetails::where('status', 'return to origin')->orderBy('shipping_order_id', 'DESC');
            $rtoData          = $query->paginate(40);
            $rtoCount         = $query->count();
            $returnCount      = GocOrderShippingDetails::where('status', 'return order received')->orderBy('shipping_order_id', 'DESC')->count();
            $replacementCount = GocOrderShippingDetails::where('status', 'replace order received')->orderBy('shipping_order_id', 'DESC')->count();
            return view('pages.Orders.manage_qc_check', compact('rtoData', 'rtoCount', 'returnCount', 'replacementCount'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_damage()
    {
        if (Auth::check()) {
            $query                  = GocOrderShippingDetails::where('status', 'return rejected')->orderBy('shipping_order_id', 'DESC');
            $damageData             = $query->paginate(40);
            $rtoDamageCount         = $query->count();
            $litCount               = GocOrderShippingDetails::where('status', 'lost in transit')->orderBy('shipping_order_id', 'DESC')->count();
            $returnDamageCount      = GocOrderShippingDetails::where('status', 'return damage')->orderBy('shipping_order_id', 'DESC')->count();
            $replacementDamageCount = GocOrderShippingDetails::where('status', 'replacement damage')->orderBy('shipping_order_id', 'DESC')->count();
            return view('pages.Orders.manage_damage', compact('damageData', 'rtoDamageCount', 'litCount', 'returnDamageCount', 'replacementDamageCount'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_pickup_address()
    {
        if (Auth::check()) {
            $address = ZConfigPickupAddress::orderBy('pickup_id', 'DESC')->paginate(20);
            return view('pages.Orders.manage_pickup_address', compact('address'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function get_pickup_address_details($add_id)
    {
        if (Auth::check()) {
            // dd($add_id);
            $get_add     = ZConfigPickupAddress::where('pickup_id', Crypt::decryptString($add_id))->first();
            $get_history = GocActivityLogs::where('id', Crypt::decryptString($add_id))->where('id_source', "Pickup Address")->get();
            return response()->json([
                'status'          => 200,
                'address'         => $get_add,
                'address_history' => $get_history,
            ]);
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_pickup_add()
    {
        if (Auth::check()) {
            return view('pages.Orders.add_pickup_address');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_pickup_address_post(Request $goc)
    {
        if (Auth::check()) {
            // dd($goc);
            $addpickup_address = ZConfigPickupAddress::create([
                'pickup_add_type'       => $goc->address_type,
                'pcperson_name'         => $goc->contact_person_name,
                'pcperson_number'       => $goc->contact_person_phn_number,
                'pcperson_email'        => $goc->contact_person_email,
                'pcperson_alt_number'   => $goc->alt_number,
                'pcmp_address'          => $goc->cmpt_address,
                'pcmp_landmark'         => $goc->landmark_address,
                'pickup_pincode'        => $goc->pincode,
                'pickup_city'           => $goc->city,
                'pickup_state'          => $goc->state,
                'pickup_country'        => $goc->country,
                'pickup_add_date'       => today_date(),
                'pickup_add_time'       => today_time(),
                'pickup_update_date'    => today_date(),
                'pickup_update_time'    => today_time(),
                'pickup_add_supplier'   => $goc->supplier_check == 1 ? 'True' : 'False',
                'pickup_supplier_name'  => $goc->vendor_name,
                'pickup_supplier_gstin' => $goc->vendor_gstin,
                'pickup_add_rto_add'    => $goc->rto_check == 1 ? 'True' : 'False',
                'pickup_rto_add_id'     => $goc->rto_address_id,
                'pickup_ip'             => get_client_ip(),
                'pickup_browser'        => get_client_browser(),
            ]);
            $add_logs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Pickup address added',
                'activity_notes' => 'Pickup address is added successfully',
                'id'             => $addpickup_address->pickup_id,
                'id_source'      => 'Pickup Address',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            return response()->json(['status' => 200]);
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_pickup_address($pickup_address_id)
    {
        if (Auth::check()) {
            $add = ZConfigPickupAddress::where('pickup_id', Crypt::decryptString($pickup_address_id))->first();
            return view('pages.Orders.edit_pickup_address', compact('add'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_pickup_address_post(Request $goc)
    {
        if (Auth::check()) {
            // dd($goc);
            // $pickup_add = ZConfigPickupAddress::where('pickup_id',Crypt::decryptSting($goc->edit_pickup_add_id))->first();
            $update_pickup_add = ZConfigPickupAddress::where('pickup_id', Crypt::decryptString($goc->edit_pickup_add_id))->update([
                'pickup_add_type'       => $goc->address_type,
                'pcperson_name'         => $goc->contact_person_name,
                'pcperson_number'       => $goc->contact_person_phn_number,
                'pcperson_email'        => $goc->contact_person_email,
                'pcperson_alt_number'   => $goc->alt_number,
                'pcmp_address'          => $goc->cmpt_address,
                'pcmp_landmark'         => $goc->landmark_address,
                'pickup_pincode'        => $goc->pincode,
                'pickup_city'           => $goc->city,
                'pickup_state'          => $goc->state,
                'pickup_country'        => $goc->country,
                'pickup_update_date'    => today_date(),
                'pickup_update_time'    => today_time(),
                'pickup_add_supplier'   => $goc->supplier_check == 1 ? 'True' : 'False',
                'pickup_supplier_name'  => $goc->vendor_name,
                'pickup_supplier_gstin' => $goc->vendor_gstin,
                'pickup_add_rto_add'    => $goc->rto_check == 1 ? 'True' : 'False',
                'pickup_rto_add_id'     => $goc->rto_address_id,
                'pickup_ip'             => get_client_ip(),
                'pickup_browser'        => get_client_browser(),
            ]);
            $add_logs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Pickup address modified',
                'activity_notes' => 'Pickup address is modified successfully',
                'id'             => Crypt::decryptString($goc->edit_pickup_add_id),
                'id_source'      => 'Pickup Address',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            return response()->json(['status' => 200]);
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function delete_pickup_address_post(Request $goc)
    {
        if (Auth::check()) {
            // dd($goc);
            $delete_cat_id = explode(",", $goc->selected_cat_id);
            foreach ($delete_cat_id as $delete_category) {
                $add_logs = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Pickup Address Deleted',
                    'activity_notes' => "pickup address has been deleted.",
                    'id'             => $delete_category,
                    'id_source'      => 'Pickup Address',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                $deletePickupAddress = ZConfigPickupAddress::where('pickup_id', $delete_category)->delete();
            }
            return redirect()->to(route('manage_pickup_address', ['success' => 'deleted']))->with('success', 'pickup address deleted');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_demo_orders()
    {
        if (Auth::check()) {
            $allOrder            = GocOrder::with('user')->with('product')->orderBy('order_id', 'DESC')->paginate(20);
            $allOrderCount       = GocOrder::with('user')->with('product')->orderBy('order_id', 'DESC')->count();
            $deliveredOrderCount = GocOrder::where('status', 'delivered')->with('user')->with('product')->orderBy('order_id', 'DESC')->count();
            $acceptedOrderCount  = GocOrder::where('status', 'accepted')->with('user')->with('product')->orderBy('order_id', 'DESC')->count();
            $rejectedOrderCount  = GocOrder::where('status', 'rejected')->with('user')->with('product')->orderBy('order_id', 'DESC')->count();
            return view('pages.Orders.manage_demo_orders', compact('allOrder', 'allOrderCount', 'deliveredOrderCount', 'acceptedOrderCount', 'rejectedOrderCount'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function fetchOrders(Request $request)
    {
        $status = $request->status;

        if ($status == "all") {
            $orders = GocOrder::where('status', 'order placed')->with('user')->with('product')->groupby('transaction_order_id')->orderBy('transaction_order_id', 'DESC')->paginate(20);
        } else if ($status == "order approved") {
            $orders = GocOrder::where('status', 'order approved')->with('user')->with('product')->groupby('transaction_order_id')->orderBy('transaction_order_id', 'DESC')->paginate(20);
            // dd($orders);
        } else if ($status == "pickup scheduled") {
            $orders = GocOrderShippingDetails::where('status', $status)->orderBy('shipping_order_id', 'DESC')->paginate(10);
            // dd($orders);
        } else if ($status == 'rejected') {
            $orders = GocOrder::where('status', $status)->with('user', 'product')->orderBy('order_id', 'DESC')->paginate(10);
        } else if ($status == "order dispatched") {
            $orders = GocOrderShippingDetails::where('status', $status)->orderBy('shipping_order_id', 'DESC')->paginate(10);
        } else if ($status == "order delivered") {
            $orders = GocOrderShippingDetails::where('status', $status)->orderBy('shipping_order_id', 'DESC')->paginate(10);
        } else if ($status == "return to origin") {
            $orders = GocOrderShippingDetails::where('status', $status)->orderBy('shipping_order_id', 'DESC')->paginate(10);
        } else {
            $orders = GocOrder::where('status', 'order placed')->with('user')->with('product')->groupby('transaction_order_id')->orderBy('transaction_order_id', 'DESC')->paginate(20);
        }
        // $orders = GocOrder::where('status', $status)->with('user', 'product')->orderBy('order_id', 'DESC')->paginate(20);
        return view('partials.partial_manage_order', ['allOrder' => $orders, 'status' => $status]);
    }
    public function fetchReturnOrders(Request $request)
    {
        $status = $request->status;
        if ($status == "all") {
            $orders = GocOrder::where('status', 'order return requested')->with('user')->with('product')->groupby('transaction_order_id')->orderBy('transaction_order_id', 'DESC')->paginate(20);
        } else if ($status == 'rejected') {
            $orders = GocOrder::where('status', 'return request rejected')->with('user')->with('product')->groupby('transaction_order_id')->orderBy('transaction_order_id', 'DESC')->paginate(20);
        } else if ($status == 'return request approved') {
            $orders = GocOrder::where('status', 'return request approved')->with('user')->with('product')->groupby('transaction_order_id')->orderBy('transaction_order_id', 'DESC')->paginate(20);
        } else if ($status == 'return pickup scheduled') {
            $orders = GocOrderShippingDetails::where('status', 'return pickup scheduled')->orderBy('transaction_order_id', 'DESC')->paginate(20);
        } else if ($status == 'return order pickedup') {
            $orders = GocOrderShippingDetails::where('status', 'return order pickedup')->orderBy('transaction_order_id', 'DESC')->paginate(20);
        } else if ($status == 'return order received') {
            $orders = GocOrderShippingDetails::where('status', 'return order received')->orderBy('transaction_order_id', 'DESC')->paginate(20);
        }
        return view('partials.partial_manage_return_order', ['allOrder' => $orders, 'status' => $status]);
    }
    public function fetchReplaceOrders(Request $request)
    {
        $status = $request->status;
        // dd($status);
        if ($status == "all") {
            $orders = GocOrder::where('status', 'order replace requested')->with('user')->with('product')->groupby('transaction_order_id')->orderBy('transaction_order_id', 'DESC')->paginate(20);
        } else if ($status == 'rejected') {
            $orders = GocOrder::where('status', 'replace order rejected')->with('user')->with('product')->groupby('transaction_order_id')->orderBy('transaction_order_id', 'DESC')->paginate(20);
        } else if ($status == 'replace order approved') {
            $orders = GocOrder::where('status', 'replace order approved')->with('user')->with('product')->groupby('transaction_order_id')->orderBy('transaction_order_id', 'DESC')->paginate(20);
        } else if ($status == 'replace pickup scheduled') {
            $orders = GocOrderShippingDetails::where('status', 'replace pickup scheduled')->orderBy('transaction_order_id', 'DESC')->paginate(20);
        } else if ($status == 'replace order pickedup') {
            $orders = GocOrderShippingDetails::where('status', 'replace order pickedup')->orderBy('transaction_order_id', 'DESC')->paginate(20);
        } else if ($status == 'replace order received') {
            $orders = GocOrderShippingDetails::where('status', 'replace order received')->orderBy('transaction_order_id', 'DESC')->paginate(20);
        }
        // dd($orders);
        return view('partials.partial_manage_replace_order', ['allOrder' => $orders, 'status' => $status]);
    }
    public function fetchRToOrders(Request $request)
    {
        $status = $request->status;
        if ($status == 'return to origin') {
            $rtoData = GocOrderShippingDetails::where('status', 'return to origin')->orderBy('shipping_order_id', 'DESC')->paginate(40);
        } else if ($status == "return order received") {
            $rtoData = GocOrderShippingDetails::where('status', 'return order received')->orderBy('shipping_order_id', 'DESC')->paginate(40);
        } else if ($status == "replace order received") {
            $rtoData = GocOrderShippingDetails::where('status', 'replace order received')->orderBy('shipping_order_id', 'DESC')->paginate(40);
        } else {
            $rtoData = GocOrderShippingDetails::where('status', 'return to origin')->orderBy('shipping_order_id', 'DESC')->paginate(40);
        }
        // $orders = GocOrder::where('status', $status)->with('user', 'product')->orderBy('order_id', 'DESC')->paginate(20);
        return view('partials.partial_manage_qc_check', ['rtoData' => $rtoData, 'status' => $status]);
    }
    public function fetchDamageOrders(Request $request)
    {
        $status = $request->status;
        // dd($status);
        if ($status == 'return rejected') {
            $damageData = GocOrderShippingDetails::where('status', 'return rejected')->orderBy('shipping_order_id', 'DESC')->paginate(40);
        } else if ($status == 'lost in transit') {
            $damageData = GocOrderShippingDetails::where('status', 'lost in transit')->orderBy('shipping_order_id', 'DESC')->paginate(40);
        } else if ($status == 'return damage') {
            $damageData = GocOrderShippingDetails::where('status', 'return damage')->orderBy('shipping_order_id', 'DESC')->paginate(40);
        } else if ($status == 'replacement damage') {
            $damageData = GocOrderShippingDetails::where('status', 'replacement damage')->orderBy('shipping_order_id', 'DESC')->paginate(40);
        } else {
            $damageData = GocOrderShippingDetails::where('status', 'return rejected')->orderBy('shipping_order_id', 'DESC')->paginate(40);
        }
        return view('partials.partial_manage_damage', ['damageData' => $damageData, 'status' => $status]);
    }
    public function shipping_status_update(Request $goc)
    {
        // dd($goc);
        $status            = $goc->status;
        $shipping_order_id = $goc->shipping_order_id;
        // dd($shipping_order_id);
        $order_id = GocOrder::where('shipping_order_id', $shipping_order_id)->get(['order_id']);
        // foreach ($order_id as $id) {
        //     dd($shipping_order_id, ' ', $id->order_id);
        // }

        GocOrderShippingDetails::where('shipping_order_id', $shipping_order_id)->update(['status' => $status]);
        GocOrder::where('shipping_order_id', $shipping_order_id)->update(['status' => $status]);
        foreach ($order_id as $id) {

            $orderHistory = GocOrderActivityLogs::create([
                'u_id'           => auth()->user()->u_id,
                'role_id'        => auth()->user()->role_id,
                'module_id'      => auth()->user()->module_id,
                'user_name'      => auth()->user()->name,
                'activity_type'  => 'Order ' . $goc->status,
                'activity_notes' => 'Order ' . $goc->status . ' Status update',
                'order_id'       => $id->order_id,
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
                'activity_type'  => 'Order ' . $goc->status,
                'activity_notes' => 'Order ' . $goc->status . ' Status update',
                'id'             => $id->order_id,
                'id_source'      => 'Order',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
        }
        if ($status == "order delivered") {
            GocOrder::where('shipping_order_id', $shipping_order_id)->update([
                'delivery_date'   => $goc->dateTime,
                'delivery_status' => $status,
            ]);
        }
        // Call fetchOrders and pass the modified request
        return $this->fetchOrders($goc);
    }
    public function return_shipping_status_update(Request $goc)
    {
        $status            = $goc->status;
        $shipping_order_id = $goc->shipping_order_id;
        // dd($shipping_order_id);
        $order_id = GocOrder::where('shipping_order_id', $shipping_order_id)->get(['order_id']);
        // foreach ($order_id as $id) {
        //     dd($shipping_order_id, ' ', $id->order_id);
        // }

        GocOrderShippingDetails::where('shipping_order_id', $shipping_order_id)->update(['status' => $status]);
        GocOrder::where('shipping_order_id', $shipping_order_id)->update(['status' => $status]);
        foreach ($order_id as $id) {

            $orderHistory = GocOrderActivityLogs::create([
                'u_id'           => auth()->user()->u_id,
                'role_id'        => auth()->user()->role_id,
                'module_id'      => auth()->user()->module_id,
                'user_name'      => auth()->user()->name,
                'activity_type'  => 'Return Order ' . $goc->status,
                'activity_notes' => 'Return Order ' . $goc->status . ' Status update',
                'order_id'       => $id->order_id,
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
                'activity_type'  => 'Return Order ' . $goc->status,
                'activity_notes' => 'Return Order ' . $goc->status . ' Status update',
                'id'             => $id->order_id,
                'id_source'      => 'Order',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
        }
        // if ($status == "order delivered") {
        //     GocOrder::where('shipping_order_id', $shipping_order_id)->update([
        //         'delivery_date'   => $goc->dateTime,
        //         'delivery_status' => $status,
        //     ]);
        // }

        // Call fetchOrders and pass the modified request
        return $this->fetchReturnOrders($goc);
    }
    public function replace_shipping_status_update(Request $goc)
    {
        $status            = $goc->status;
        $shipping_order_id = $goc->shipping_order_id;
        $order_id          = GocOrder::where('shipping_order_id', $shipping_order_id)->get(['order_id']);
        GocOrderShippingDetails::where('shipping_order_id', $shipping_order_id)->update(['status' => $status]);
        GocOrder::where('shipping_order_id', $shipping_order_id)->update(['status' => $status]);
        foreach ($order_id as $id) {

            $orderHistory = GocOrderActivityLogs::create([
                'u_id'           => auth()->user()->u_id,
                'role_id'        => auth()->user()->role_id,
                'module_id'      => auth()->user()->module_id,
                'user_name'      => auth()->user()->name,
                'activity_type'  => 'Replace Order ' . $goc->status,
                'activity_notes' => 'Replace Order ' . $goc->status . ' Status update',
                'order_id'       => $id->order_id,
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
                'activity_type'  => 'Replace Order ' . $goc->status,
                'activity_notes' => 'Replace Order ' . $goc->status . ' Status update',
                'id'             => $id->order_id,
                'id_source'      => 'Order',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
        }
        return $this->fetchReplaceOrders($goc);
    }
    public function rto_status_update_post(Request $goc)
    {
        $status            = $goc->status;
        $shipping_order_id = $goc->shipping_order_id;
        // ...........................................................................................................................
        $product_id = GocOrder::where('shipping_order_id', $shipping_order_id)->get(['order_id', 'item_id', 'quantity', 'transaction_order_id']);
        // dd($product_id[0]);
        $tranaction_details = Transactions::where('transaction_order_id', $product_id[0]->transaction_order_id)->get();
        $order_details      = GocOrder::where('shipping_order_id', $shipping_order_id)->get();
        $auth_name          = User::where('u_id', $tranaction_details[0]->u_id)->get(['name']);
        // dd($auth_name[0]['name']);
        // dd($tranaction_details[0]);

        // dd('stop');
        // .................................................................................................................................
        if ($goc->status == 'rto qc check accepted') {
            $product_id = GocOrder::where('shipping_order_id', $shipping_order_id)->get(['order_id', 'item_id', 'quantity']);
            foreach ($product_id as $product) {
                GocProduct::where('product_id', $product->item_id)
                    ->increment('stock_amount', $product->quantity);
                $orderHistory = GocOrderActivityLogs::create([
                    'u_id'           => auth()->user()->u_id,
                    'role_id'        => auth()->user()->role_id,
                    'module_id'      => auth()->user()->module_id,
                    'user_name'      => auth()->user()->name,
                    'activity_type'  => 'RTO Qc Check Accepted',
                    'activity_notes' => 'RTO Qc Check has been accepted.',
                    'order_id'       => $product->order_id,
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
                    'activity_type'  => 'RTO Qc Check Accepted',
                    'activity_notes' => "RTO Qc Check has been accepted.",
                    'id'             => $product->order_id,
                    'id_source'      => 'Order RTO',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
            }
            GocOrderShippingDetails::where('shipping_order_id', $shipping_order_id)->update(['status' => $status]);
            GocOrder::where('shipping_order_id', $shipping_order_id)->update(['status' => $status]);
            return $this->fetchRToOrders($goc);
        } else if ($goc->status == 'rto qc check rejected') {
            $product_id = GocOrder::where('shipping_order_id', $shipping_order_id)->get(['order_id', 'item_id', 'quantity']);
            foreach ($product_id as $product) {
                GocProduct::where('product_id', $product->item_id)
                    ->increment('stock_amount', $product->quantity);
                GocOrder::where('order_id', $product->order_id)->update([
                    'reject_response_category' => $goc->reject_msg_category,
                    'reject_response_msg'      => $goc->reject_msg,
                ]);
                $orderHistory = GocOrderActivityLogs::create([
                    'u_id'           => auth()->user()->u_id,
                    'role_id'        => auth()->user()->role_id,
                    'module_id'      => auth()->user()->module_id,
                    'user_name'      => auth()->user()->name,
                    'activity_type'  => 'RTO Qc Check Rejected',
                    'activity_notes' => 'RTO Qc Check has been rejected.',
                    'order_id'       => $product->order_id,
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
                    'activity_type'  => 'RTO Qc Check Rejected',
                    'activity_notes' => "RTO Qc Check has been rejected.",
                    'id'             => $product->order_id,
                    'id_source'      => 'Order RTO',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
            }
            GocOrderShippingDetails::where('shipping_order_id', $shipping_order_id)->update(['status' => $status]);
            GocOrder::where('shipping_order_id', $shipping_order_id)->update(['status' => $status]);
            return $this->fetchRToOrders($goc);
        } else if ($goc->status == 'return qc check rejected') {
            $product_id = GocOrder::where('shipping_order_id', $shipping_order_id)->get(['order_id', 'item_id', 'quantity']);
            foreach ($product_id as $product) {
                GocProduct::where('product_id', $product->item_id)
                    ->increment('stock_amount', $product->quantity);
                GocOrder::where('order_id', $product->order_id)->update([
                    'reject_response_category' => $goc->reject_msg_category,
                    'reject_response_msg'      => $goc->reject_msg,
                ]);
                $orderHistory = GocOrderActivityLogs::create([
                    'u_id'           => auth()->user()->u_id,
                    'role_id'        => auth()->user()->role_id,
                    'module_id'      => auth()->user()->module_id,
                    'user_name'      => auth()->user()->name,
                    'activity_type'  => 'Return Order Qc Check Rejected',
                    'activity_notes' => 'Return order Qc Check has been rejected.',
                    'order_id'       => $product->order_id,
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
                    'activity_type'  => 'Return Order Qc Check Rejected',
                    'activity_notes' => "Return order Qc Check has been rejected.",
                    'id'             => $product->order_id,
                    'id_source'      => 'Order Return ',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
            }
            GocOrderShippingDetails::where('shipping_order_id', $shipping_order_id)->update(['status' => $status]);
            GocOrder::where('shipping_order_id', $shipping_order_id)->update(['status' => $status]);
            return $this->fetchRToOrders($goc);
        } else if ($goc->status == 'return qc check accepted') {
            $product_id = GocOrder::where('shipping_order_id', $shipping_order_id)->get(['order_id', 'item_id', 'quantity']);
            foreach ($product_id as $product) {
                GocProduct::where('product_id', $product->item_id)
                    ->increment('stock_amount', $product->quantity);
                $orderHistory = GocOrderActivityLogs::create([
                    'u_id'           => auth()->user()->u_id,
                    'role_id'        => auth()->user()->role_id,
                    'module_id'      => auth()->user()->module_id,
                    'user_name'      => auth()->user()->name,
                    'activity_type'  => 'Return Order Qc Check Accepted',
                    'activity_notes' => 'Return order Qc Check has been accepted.',
                    'order_id'       => $product->order_id,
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
                    'activity_type'  => 'Return Order Qc Check Accepted',
                    'activity_notes' => "Return order Qc Check has been accepted.",
                    'id'             => $product->order_id,
                    'id_source'      => 'Order Return',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
            }
            GocOrderShippingDetails::where('shipping_order_id', $shipping_order_id)->update(['status' => $status]);
            GocOrder::where('shipping_order_id', $shipping_order_id)->update(['status' => $status]);
            return $this->fetchRToOrders($goc);
        } else if ($goc->status == 'replace qc check accepted') {
            $product_id = GocOrder::where('shipping_order_id', $shipping_order_id)->get(['order_id', 'item_id', 'quantity']);
            foreach ($product_id as $product) {
                GocProduct::where('product_id', $product->item_id)
                    ->increment('stock_amount', $product->quantity);
                $orderHistory = GocOrderActivityLogs::create([
                    'u_id'           => auth()->user()->u_id,
                    'role_id'        => auth()->user()->role_id,
                    'module_id'      => auth()->user()->module_id,
                    'user_name'      => auth()->user()->name,
                    'activity_type'  => 'Replace Order Qc Check Accepted',
                    'activity_notes' => 'Replace order Qc Check has been accepted.',
                    'order_id'       => $product->order_id,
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
                    'activity_type'  => 'Replace Order Qc Check Accepted',
                    'activity_notes' => "Replace order Qc Check has been accepted.",
                    'id'             => $product->order_id,
                    'id_source'      => 'Order Replace',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);

                //
                //
            }
            GocOrderShippingDetails::where('shipping_order_id', $shipping_order_id)->update(['status' => $status]);
            GocOrder::where('shipping_order_id', $shipping_order_id)->update(['status' => $status]);
            // new order start

            $last_transaction_id = Transactions::latest('t_id')
                ->value('transaction_order_id');
            if (! empty($last_transaction_id)) {
                $transactions_order_id = intval($last_transaction_id) + 1;
            } else {
                $transactions_order_id = 1000000000;
            }
            $paymentResponse = Transactions::create([
                'transaction_id'        => $tranaction_details[0]->transaction_id,
                'transaction_order_id'  => $transactions_order_id,
                'platform_name'         => 'razorpay',
                'method'                => $tranaction_details[0]->method,
                'currency'              => $tranaction_details[0]->currency,
                'u_id'                  => $tranaction_details[0]->u_id,
                'role_id'               => $tranaction_details[0]->role_id,
                'module_id'             => $tranaction_details[0]->module_id,
                'email'                 => $tranaction_details[0]->email,
                'phone'                 => $tranaction_details[0]->phone,
                'amount'                => $tranaction_details[0]->amount,
                'status'                => 'success',
                'payment_status'        => $tranaction_details[0]->payment_status,
                'payment_order_id'      => $tranaction_details[0]->order_id ?? null,
                'payment_invoice_id'    => $tranaction_details[0]->invoice_id ?? null,
                'payment_international' => $tranaction_details[0]->international ?? false,
                'amount_refunded'       => $tranaction_details[0]->amount_refunded ?? 0,
                'refund_status'         => $tranaction_details[0]->refund_status ?? null,
                'captured'              => $tranaction_details[0]->captured ?? false,
                'payment_description'   => $tranaction_details[0]->payment_description ?? null,
                'card_id'               => $tranaction_details[0]->card_id ?? null,
                'bank'                  => $tranaction_details[0]->bank ?? null,
                'wallet'                => $tranaction_details[0]->wallet ?? null,
                'vpa'                   => $tranaction_details[0]->vpa ?? null,
                'notes'                 => json_encode((array) $tranaction_details[0]->notes) ?? null,
                'fee'                   => $tranaction_details[0]->fee ?? null,
                'tax'                   => $tranaction_details[0]->tax ?? null,
                'json_response'         => json_encode((array) $tranaction_details[0]),
                'coupon_id'             => $tranaction_details[0]->coupon_id,
                'date'                  => today_date(),
                'time'                  => today_time(),
                'ip'                    => get_client_ip(),
                'browser'               => get_client_browser(),
            ]);
            Session::forget('success');
            Session::put('success', 'Payment Successful');
            DB::commit();
            $order = GocOrder::create([
                'u_id'                          => $tranaction_details[0]->u_id,
                'role_id'                       => $tranaction_details[0]->role_id,
                'module_id'                     => $tranaction_details[0]->module_id,
                'item_type'                     => $order_details[0]->item_type,
                'item_id'                       => $order_details[0]->item_id,
                'quantity'                      => $order_details[0]->quantity,
                'total_price'                   => $order_details[0]->total_price,
                'gst_number'                    => $order_details[0]->gst_number,
                'gst_company_name'              => $order_details[0]->gst_company_name,
                'transaction_id'                => $paymentResponse->transaction_id,
                'transaction_order_id'          => $paymentResponse->transaction_order_id,
                'order_date'                    => today_date(),
                'order_time'                    => today_time(),
                'payment_method'                => $paymentResponse->method,
                'ship_address'                  => $order_details[0]->ship_address,
                'status'                        => 'order placed',
                'discount'                      => $order_details[0]->discount,
                'price'                         => $order_details[0]->price,
                'delivery_date'                 => "NA",
                'delivery_status'               => "NA",
                'delivery_charges'              => "NA",
                'ip'                            => get_client_ip(),
                'browser'                       => get_client_browser(),
                'coupon_id'                     => $order_details[0]->coupon_id,
                'coupon_code'                   => $order_details[0]->coupon_code,
                'coupon_discount_type'          => $order_details[0]->coupon_discount_type,
                'coupon_discount_value'         => $order_details[0]->coupon_discount_value,
                'coupon_total_discount'         => $order_details[0]->coupon_total_discount,
                'coupon_discount_on_this_order' => $order_details[0]->item_coupon_discount,
            ]);
            GocOrderActivityLogs::create([
                'u_id'           => $tranaction_details[0]->u_id,
                'role_id'        => $tranaction_details[0]->role_id,
                'module_id'      => $tranaction_details[0]->module_id,
                'user_name'      => $auth_name[0]['name'],
                'activity_type'  => 'Order Placed',
                'activity_notes' => 'Order  placed successfully',
                'order_id'       => $order->order_id,
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),

            ]);
            // new order end

            return $this->fetchRToOrders($goc);
        } else if ($goc->status == 'replace qc check rejected') {
            $product_id = GocOrder::where('shipping_order_id', $shipping_order_id)->get(['order_id', 'item_id', 'quantity']);
            foreach ($product_id as $product) {
                GocProduct::where('product_id', $product->item_id)
                    ->increment('stock_amount', $product->quantity);
                GocOrder::where('order_id', $product->order_id)->update([
                    'reject_response_category' => $goc->reject_msg_category,
                    'reject_response_msg'      => $goc->reject_msg,
                ]);
                $orderHistory = GocOrderActivityLogs::create([
                    'u_id'           => auth()->user()->u_id,
                    'role_id'        => auth()->user()->role_id,
                    'module_id'      => auth()->user()->module_id,
                    'user_name'      => auth()->user()->name,
                    'activity_type'  => 'REplace Order Qc Check Rejected',
                    'activity_notes' => 'REplace order Qc Check has been rejected.',
                    'order_id'       => $product->order_id,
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
                    'activity_type'  => 'REplace Order Qc Check Rejected',
                    'activity_notes' => "REplace order Qc Check has been rejected.",
                    'id'             => $product->order_id,
                    'id_source'      => 'Order REplace ',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
            }
            GocOrderShippingDetails::where('shipping_order_id', $shipping_order_id)->update(['status' => $status]);
            GocOrder::where('shipping_order_id', $shipping_order_id)->update(['status' => $status]);
            return $this->fetchRToOrders($goc);
        }
    }
    public function shipping_address_form(Request $goc, $order_id)
    {
        if (Auth::check()) {
            // $order_id=Crypt::decryptString($order_id);
            // $order=GocOrder::findOne($order_id);
            // dd($order);
            return view('pages.Orders.add_shipping_address');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_shipping_details(Request $goc)
    {
        if (Auth::check()) {
            $order_ids_to_ship = explode(",", $goc->order_id);
            // dd($order_ids_to_ship[0]);
            $data = GocOrder::where('order_id', $order_ids_to_ship[0])->first(['transaction_order_id']);
            // dd($data['transaction_order_id']);
            $orderShippingDetails = GocOrderShippingDetails::create([
                'transaction_order_id' => $data['transaction_order_id'],
                'shiprocket_id'        => $goc->shiprocket_id,
                'awb_number'           => $goc->awb_number,
                'pickup_partner_name'  => $goc->pickup_partner_name,
                'pickup_date_time'     => $goc->pickup_date_time,
                'status'               => 'pickup scheduled',
                'date'                 => today_date(),
                'time'                 => today_time(),
                'ip'                   => get_client_ip(),
                'browser'              => get_client_browser(),
            ]);
            if (isset($orderShippingDetails) && isset($goc->order_id)) {
                $order_ids_to_ship = explode(",", $goc->order_id);
                foreach ($order_ids_to_ship as $order_id) {
                    $order        = GocOrder::where('order_id', $order_id)->update(['shipping_order_id' => $orderShippingDetails->shipping_order_id, 'status' => 'pickup scheduled']);
                    $orderHistory = GocOrderActivityLogs::create([
                        'u_id'           => auth()->user()->u_id,
                        'role_id'        => auth()->user()->role_id,
                        'module_id'      => auth()->user()->module_id,
                        'user_name'      => auth()->user()->name,
                        'activity_type'  => 'Order Pickup Scheduled',
                        'activity_notes' => 'Order pickup Scheduled successfully',
                        'order_id'       => $order_id,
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
                        'activity_type'  => 'Order Pickup Scheduled',
                        'activity_notes' => 'Order pickup Scheduled successfully',
                        'id'             => $order_id,
                        'id_source'      => 'Order',
                        'date'           => today_date(),
                        'time'           => today_time(),
                        'ip'             => get_client_ip(),
                        'browser'        => get_client_browser(),
                    ]);
                }
            }
            if (isset($order) && isset($orderShippingDetails)) {
                return response()->json([
                    'status'               => 200,
                    'message'              => 'Shipping details saved successfully',
                    'transaction_order_id' => $data['transaction_order_id'],
                    'shipping_order_id'    => $orderShippingDetails->shipping_order_id,
                    'awb_no'               => $goc->awb_number,
                    'pickup_partner_name'  => $goc->pickup_partner_name,
                    'pickup_date_time'     => $goc->pickup_date_time,
                ]);
            } else {
                return response()->json([
                    'status'  => 400,
                    'message' => 'Failed to save shipping details',
                ], 400);
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_pickup_details(Request $goc)
    {
        if (Auth::check()) {
            $order_ids_to_ship = explode(",", $goc->order_id);
            // dd($order_ids_to_ship[0]);
            $data = GocOrder::where('order_id', $order_ids_to_ship[0])->first(['transaction_order_id']);
            // dd($data['transaction_order_id']);
            $orderShippingDetails = GocOrderShippingDetails::create([
                'transaction_order_id' => $data['transaction_order_id'],
                'shiprocket_id'        => $goc->shiprocket_id,
                'awb_number'           => $goc->awb_number,
                'pickup_partner_name'  => $goc->pickup_partner_name,
                'pickup_date_time'     => $goc->pickup_date_time,
                'status'               => 'return pickup scheduled',
                'date'                 => today_date(),
                'time'                 => today_time(),
                'ip'                   => get_client_ip(),
                'browser'              => get_client_browser(),
            ]);
            if (isset($orderShippingDetails) && isset($goc->order_id)) {
                $order_ids_to_ship = explode(",", $goc->order_id);
                foreach ($order_ids_to_ship as $order_id) {
                    $order        = GocOrder::where('order_id', $order_id)->update(['shipping_order_id' => $orderShippingDetails->shipping_order_id, 'status' => 'pickup scheduled']);
                    $orderHistory = GocOrderActivityLogs::create([
                        'u_id'           => auth()->user()->u_id,
                        'role_id'        => auth()->user()->role_id,
                        'module_id'      => auth()->user()->module_id,
                        'user_name'      => auth()->user()->name,
                        'activity_type'  => 'Return Order Pickup Scheduled',
                        'activity_notes' => 'Return Order pickup Scheduled successfully',
                        'order_id'       => $order_id,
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
                        'activity_type'  => 'Return Order Pickup Scheduled',
                        'activity_notes' => 'Return Order pickup Scheduled successfully',
                        'id'             => $order_id,
                        'id_source'      => 'Order',
                        'date'           => today_date(),
                        'time'           => today_time(),
                        'ip'             => get_client_ip(),
                        'browser'        => get_client_browser(),
                    ]);
                }
            }
            if (isset($order) && isset($orderShippingDetails)) {
                return response()->json([
                    'status'               => 200,
                    'message'              => 'Pickup details saved successfully',
                    'transaction_order_id' => $data['transaction_order_id'],
                    'shipping_order_id'    => $orderShippingDetails->shipping_order_id,
                    'awb_no'               => $goc->awb_number,
                    'pickup_partner_name'  => $goc->pickup_partner_name,
                    'pickup_date_time'     => $goc->pickup_date_time,
                ]);
            } else {
                return response()->json([
                    'status'  => 400,
                    'message' => 'Failed to save shipping details',
                ], 400);
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_replace_pickup_details(Request $goc)
    {
        if (Auth::check()) {
            $order_ids_to_ship = explode(",", $goc->order_id);
            // dd($order_ids_to_ship[0]);
            $data = GocOrder::where('order_id', $order_ids_to_ship[0])->first(['transaction_order_id']);
            // dd($data['transaction_order_id']);
            $orderShippingDetails = GocOrderShippingDetails::create([
                'transaction_order_id' => $data['transaction_order_id'],
                'shiprocket_id'        => $goc->shiprocket_id,
                'awb_number'           => $goc->awb_number,
                'pickup_partner_name'  => $goc->pickup_partner_name,
                'pickup_date_time'     => $goc->pickup_date_time,
                'status'               => 'replace pickup scheduled',
                'date'                 => today_date(),
                'time'                 => today_time(),
                'ip'                   => get_client_ip(),
                'browser'              => get_client_browser(),
            ]);
            if (isset($orderShippingDetails) && isset($goc->order_id)) {
                $order_ids_to_ship = explode(",", $goc->order_id);
                foreach ($order_ids_to_ship as $order_id) {
                    $order        = GocOrder::where('order_id', $order_id)->update(['shipping_order_id' => $orderShippingDetails->shipping_order_id, 'status' => 'replace pickup scheduled']);
                    $orderHistory = GocOrderActivityLogs::create([
                        'u_id'           => auth()->user()->u_id,
                        'role_id'        => auth()->user()->role_id,
                        'module_id'      => auth()->user()->module_id,
                        'user_name'      => auth()->user()->name,
                        'activity_type'  => 'Replace Order Pickup Scheduled',
                        'activity_notes' => 'Replace Order pickup Scheduled successfully',
                        'order_id'       => $order_id,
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
                        'activity_type'  => 'Replace Order Pickup Scheduled',
                        'activity_notes' => 'Replace Order pickup Scheduled successfully',
                        'id'             => $order_id,
                        'id_source'      => 'Order',
                        'date'           => today_date(),
                        'time'           => today_time(),
                        'ip'             => get_client_ip(),
                        'browser'        => get_client_browser(),
                    ]);
                }
            }
            if (isset($order) && isset($orderShippingDetails)) {
                return response()->json([
                    'status'               => 200,
                    'message'              => 'Pickup details saved successfully',
                    'transaction_order_id' => $data['transaction_order_id'],
                    'shipping_order_id'    => $orderShippingDetails->shipping_order_id,
                    'awb_no'               => $goc->awb_number,
                    'pickup_partner_name'  => $goc->pickup_partner_name,
                    'pickup_date_time'     => $goc->pickup_date_time,
                ]);
            } else {
                return response()->json([
                    'status'  => 400,
                    'message' => 'Failed to save shipping details',
                ], 400);
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_customers(Request $goc)
    {

        if (Auth::check()) {
            $searchData = $goc->input('searchValue');
            if ($searchData !== null) {
                dd($searchData);
            } else {
                // $allUser = GocUsers::paginate(250);
                $allUser = GocJoinCommunityUsers::paginate(250);
                return view('pages.Customers.manage_customers', compact('allUser'));
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_reviews()
    {
        if (Auth::check()) {
            $allReview  = GocReviewAndRatings::orderBy('r_id', 'DESC')->paginate(60);
            $allReviews = GocReviewAndRatings::all();
            return view('pages.ManageReviews.manage_reviews', compact('allReview', 'allReviews'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_question_answer()
    {
        if (Auth::check()) {
            $qn = GocProductQuestion::with(['product.galleries', 'answer.author', 'asker'])->orderBy('q_id', 'DESC')->paginate(30);
            return view('pages.QuestionAnswer.manage_question_answer', compact('qn'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function delete_question_post(Request $goc)
    {
        if (Auth::check()) {
            // dd($goc);
            $delete_brand_id = explode(",", $goc->selected_question_id);
            foreach ($delete_brand_id as $delete_brand) {
                $get_msg_name = GocProductQuestion::where('q_id', $delete_brand)->select('q_msg')->first();
                // dd($get_msg_name);
                $add_logs = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Question Deleted',
                    'activity_notes' => ucwords(substr($get_msg_name->q_msg, 0, 20)) . " message has been deleted.",
                    'id'             => $delete_brand,
                    'id_source'      => 'Question',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                $delete_brand = GocProductQuestion::where('q_id', $delete_brand)->delete();
                $delete_brand = GocProductQuestionAnswer::where('q_id', $delete_brand)->delete();
            }
            return redirect()->to(route('manage_question_answer', ['success' => 'deleted']))->with('success', 'Q&A deleted');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function question_ans_add_post(Request $goc)
    {
        if (Auth::check()) {
            // dd($goc);
            $add_ans = GocProductQuestionAnswer::create([
                'u_id'        => Auth::user()->u_id,
                'role_id'     => Auth::user()->role_id,
                'module_id'   => Auth::user()->module_id,
                'prod_id'     => $goc->product_id,
                'q_id'        => $goc->question_id,
                'ans_msg'     => $goc->qn_ans,
                'create_date' => today_date(),
                'create_time' => today_time(),
                'update_date' => today_date(),
                'update_time' => today_time(),
                'ip'          => get_client_ip(),
                'browser'     => get_client_browser(),
            ]);
            $add_logs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Question Answer Added',
                'activity_notes' => ucwords(substr($goc->question_text, 0, 30)) . " Answer is added.",
                'id'             => $add_ans->q_id,
                'id_source'      => 'Question Answer',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            if ($add_ans && $add_logs) {
                return redirect()->to(route('manage_question_answer', ['success' => 'Answer placed']))->with('success', 'Q&A Placed');
            } else {
                return redirect()->to(route('manage_question_answer', ['success' => 'error']))->with('success', 'Q&A failed');
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_users()
    {
        if (Auth::check() && in_array("userR", request()->user_right)) {
            $get_users = User::where('module_id', '1')->whereIn('del_hide', ['No'])->get();
            return view('pages.UserManagement.manage_users', compact('get_users'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }

    public function user_filter(Request $goc)
    {
        // return $goc;
        // $team_name
        if (Auth::check() && in_array("userR", request()->user_right)) {
            $user_name        = $goc->team_name;
            $update_user_name = strtolower(str_replace(' ', '', $user_name));
            $get_users        = User::whereRaw('LOWER(REPLACE(name, " ", "")) LIKE ?', ['%' . $update_user_name . '%'])->whereNotIn('del_hide', ['Yes'])->get();
            return view('pages.UserManagement.manage_users', compact('get_users', 'user_name'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }

    public function manage_users_post(Request $goc)
    {
        // dd($goc);
        if (Auth::check() && in_array("userC", request()->user_right)) {
            $profile_image = "";
            $password      = Hash::make($goc->password);

            $check_email_exist = User::where('email', $goc->email)->first();
            if ($check_email_exist) {
                return response()->json([
                    'status' => 300,
                ]);
            } else {
                if (request()->hasFile('profile_image')) {
                    $file          = $goc->file('profile_image');
                    $ext           = $file->getClientOriginalExtension();
                    $filename      = $file->getClientOriginalName();
                    $logo_basename = basename($filename, "." . $ext);
                    $profile_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                    $file->move(public_path('assets/profile_image'), $profile_image);
                }
                $user = User::create(
                    [
                        'name'             => ucwords($goc->first_name) . " " . ucwords($goc->last_name),
                        'first_name'       => ucwords($goc->first_name),
                        'last_name'        => ucwords($goc->last_name),
                        'email'            => strtolower($goc->email),
                        'gender'           => $goc->gender,
                        'phone'            => $goc->phone,
                        'password'         => $password,
                        'role_id'          => $goc->role_id,
                        'module_id'        => 1,
                        'designation'      => ucwords($goc->designation),
                        'dob'              => $goc->dob,
                        'profile_image'    => $profile_image,
                        'user_status'      => 'Active',
                        'logged_in_status' => 'Login',
                    ]
                );
                // dd($user->u_id);
                $AddUserProfile = UserProfile::create([
                    'user_id'   => $user->u_id,
                    'role_id'   => $goc->role_id,
                    'module_id' => 1,
                    'date'      => today_date(),
                    'time'      => today_time(),
                    'ip'        => get_client_ip(),
                    'browser'   => get_client_browser(),
                ]);
                $emailController = app(EmailController::class);
                $emailController->successfulRegistration($user->email, $user->name);
                return response()->json([
                    'status' => 200,
                ]);
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_users_post(Request $goc)
    {
        if (Auth::check() && in_array("userW", request()->user_right)) {
            // dd($goc);
            $profile_image     = "";
            $check_email_exist = User::where('email', $goc->email)->whereNotIn('u_id', [Crypt::decryptString($goc->edit_user_id)])->first();
            // dd($check_email_exist);

            if ($check_email_exist) {
                return response()->json([
                    'status' => 300,
                ]);
            } else {
                $userData = User::where('u_id', Crypt::decryptString($goc->edit_user_id))->first();
                if ($goc->password !== null) {
                    $password = Hash::make($goc->password);
                } else {
                    $password = $userData->password;
                }
                // dd($password);
                if (request()->hasFile('profile_image')) {
                    $file          = $goc->file('profile_image');
                    $ext           = $file->getClientOriginalExtension();
                    $filename      = $file->getClientOriginalName();
                    $logo_basename = basename($filename, "." . $ext);
                    $profile_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                    $file->move(public_path('assets/profile_image'), $profile_image);
                } else {
                    $check_user_profile = User::where('u_id', Crypt::decryptString($goc->edit_user_id))->first();
                    $profile_image      = $check_user_profile->profile_image;
                }
                $user = User::where('u_id', Crypt::decryptString($goc->edit_user_id))->update(
                    [
                        'name'          => ucwords($goc->first_name) . " " . ucwords($goc->last_name),
                        'first_name'    => ucwords($goc->first_name),
                        'last_name'     => ucwords($goc->last_name),
                        'email'         => strtolower($goc->email),
                        'gender'        => $goc->gender,
                        'phone'         => $goc->phone,
                        'role_id'       => $goc->role_id,
                        'module_id'     => 1,
                        'designation'   => ucwords($goc->designation),
                        'dob'           => $goc->dob,
                        'profile_image' => $profile_image,
                        'password'      => $password,
                    ]
                );
                $editUserProfile = UserProfile::where('user_id', Crypt::decryptString($goc->edit_user_id))->update(
                    [
                        'role_id' => $goc->role_id,
                    ]
                );
                return response()->json([
                    'status' => 200,
                ]);
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function fetch_users(Request $goc, $user_id)
    {
        if (Auth::check()) {
            $get_users = User::where('u_id', Crypt::decryptString($user_id))->first();
            return response()->json([
                'status' => 200,
                'users'  => $get_users,
            ]);
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function user_profile_details_update_post(Request $goc)
    {
        if (Auth::check()) {
            // dd($goc);
            $userProfile = UserProfile::where('user_id', Crypt::decryptString($goc->user_id))->update([
                'user_short_desc' => $goc->short_desc ? $goc->short_desc : null,
                'user_long_desc'  => $goc->long_description ? $goc->long_description : null,
                'facebook'        => $goc->facebook_link ? $goc->facebook_link : null,
                'instagram'       => $goc->instagram_link ? $goc->instagram_link : null,
                'twitter'         => $goc->twitter_link ? $goc->twitter_link : null,
                'linkedin'        => $goc->linkedin_link ? $goc->linkedin_link : null,
                'youtube'         => $goc->youtube_link ? $goc->youtube_link : null,
                'ip'              => get_client_ip(),
                'browser'         => get_client_browser(),
            ]);
            if ($userProfile) {
                $add_logs = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Bio Updated',
                    'activity_notes' => "User Bio Updated",
                    'id'             => Auth::user()->u_id,
                    'id_source'      => 'User Profile',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                return redirect()->route('manage_users')->with('modified', 'user profile update');
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function fetch_users_details(Request $rgoc, $user_id)
    {
        if (Auth::check()) {
            $get_users = UserProfile::where('user_id', Crypt::decryptString($user_id))->first();
            return response()->json([
                'status' => 200,
                'users'  => $get_users,
            ]);
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function delete_users(Request $goc, $user_id)
    {
        if (Auth::check() && in_array("userD", request()->user_right)) {
            $delete_users = User::where('u_id', Crypt::decryptString($user_id))->update([
                'del_hide' => 'Yes',
            ]);
            return response()->json([
                'status' => 200,
            ]);
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function fetch_all_roles(Request $goc)
    {
        if (Auth::check()) {
            $get_data = ZRoleConfig::where('module_id', '!=', 2)->get();
            return response()->json([
                'status' => 200,
                'roles'  => $get_data,
            ]);
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_roles()
    {
        if (Auth::check() && in_array("userR", request()->user_right)) {
            $get_role = ZRoleConfig::where('module_id', '!=', 2)->get();
            return view('pages.UserManagement.manage_roles', compact('get_role'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_professional_roles()
    {
        if (Auth::check() && in_array("userR", request()->user_right)) {
            return view('pages.UserManagement.manage_professional_roles');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_professional_category()
    {
        if (Auth::check() && in_array("userR", request()->user_right)) {
            $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
            $data        = GocProfessionalAndBussinessCategory::whereRaw('STR_TO_DATE(pb_cat_create_date , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('pb_cat_id', 'DESC')->paginate(50);
            return view('pages.UserManagement.manage_professional_category', compact('data'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_professional_subcategory()
    {
        if (Auth::check() && in_array("userR", request()->user_right)) {
            $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
            $data        = GocProfessionalAndBussinessSubCategory::whereRaw('STR_TO_DATE(pb_sub_cat_create_date , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('pb_sub_cat_id', 'DESC')->paginate(50);
            return view('pages.UserManagement.manage_professional_subcategory', compact('data'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }

    public function manage_roles_post(Request $goc)
    {
        // dd($goc);
        if (Auth::check() && in_array("userC", request()->user_right)) {
            $article_management_permission = [];
            $article_management_read       = isset($goc->article_management_read) ? "1" : "0";
            $article_management_write      = isset($goc->article_management_write) ? "1" : "0";
            $article_management_create     = isset($goc->article_management_create) ? "1" : "0";
            $article_management_delete     = isset($goc->article_management_delete) ? "1" : "0";
            array_push($article_management_permission, $article_management_read . "," . $article_management_write . "," . $article_management_create . "," . $article_management_delete);

            $subscription_management_permission = [];
            $subscription_management_read       = isset($goc->subscription_management_read) ? "1" : "0";
            $subscription_management_write      = isset($goc->subscription_management_write) ? "1" : "0";
            $subscription_management_create     = isset($goc->subscription_management_create) ? "1" : "0";
            $subscription_management_delete     = isset($goc->subscription_management_delete) ? "1" : "0";
            array_push($subscription_management_permission, $subscription_management_read . "," . $subscription_management_write . "," . $subscription_management_create . "," . $subscription_management_delete);

            $resource_management_permission = [];
            $resource_management_read       = isset($goc->resource_management_read) ? "1" : "0";
            $resource_management_write      = isset($goc->resource_management_write) ? "1" : "0";
            $resource_management_create     = isset($goc->resource_management_create) ? "1" : "0";
            $resource_management_delete     = isset($goc->resource_management_delete) ? "1" : "0";
            array_push($resource_management_permission, $resource_management_read . "," . $resource_management_write . "," . $resource_management_create . "," . $resource_management_delete);

            $prod_management_permission = [];
            $prod_management_read       = isset($goc->prod_management_read) ? "1" : "0";
            $prod_management_write      = isset($goc->prod_management_write) ? "1" : "0";
            $prod_management_create     = isset($goc->prod_management_create) ? "1" : "0";
            $prod_management_delete     = isset($goc->prod_management_delete) ? "1" : "0";
            array_push($prod_management_permission, $prod_management_read . "," . $prod_management_write . "," . $prod_management_create . "," . $prod_management_delete);

            $order_management_permission = [];
            $order_management_read       = isset($goc->order_management_read) ? "1" : "0";
            $order_management_write      = isset($goc->order_management_write) ? "1" : "0";
            $order_management_create     = isset($goc->order_management_create) ? "1" : "0";
            $order_management_delete     = isset($goc->order_management_delete) ? "1" : "0";
            array_push($order_management_permission, $order_management_read . "," . $order_management_write . "," . $order_management_create . "," . $order_management_delete);

            $customer_management_permission = [];
            $customer_management_read       = isset($goc->customer_management_read) ? "1" : "0";
            $customer_management_write      = isset($goc->customer_management_write) ? "1" : "0";
            $customer_management_create     = isset($goc->customer_management_create) ? "1" : "0";
            $customer_management_delete     = isset($goc->customer_management_delete) ? "1" : "0";
            array_push($customer_management_permission, $customer_management_read . "," . $customer_management_write . "," . $customer_management_create . "," . $customer_management_delete);

            $review_management_permission = [];
            $review_management_read       = isset($goc->review_management_read) ? "1" : "0";
            $review_management_write      = isset($goc->review_management_write) ? "1" : "0";
            $review_management_create     = isset($goc->review_management_create) ? "1" : "0";
            $review_management_delete     = isset($goc->review_management_delete) ? "1" : "0";
            array_push($review_management_permission, $review_management_read . "," . $review_management_write . "," . $review_management_create . "," . $review_management_delete);

            $qa_management_permission = [];
            $qa_management_read       = isset($goc->qa_management_read) ? "1" : "0";
            $qa_management_write      = isset($goc->qa_management_write) ? "1" : "0";
            $qa_management_create     = isset($goc->qa_management_create) ? "1" : "0";
            $qa_management_delete     = isset($goc->qa_management_delete) ? "1" : "0";
            array_push($qa_management_permission, $qa_management_read . "," . $qa_management_write . "," . $qa_management_create . "," . $qa_management_delete);

            $gift_management_permission = [];
            $gift_management_read       = isset($goc->gift_management_read) ? "1" : "0";
            $gift_management_write      = isset($goc->gift_management_write) ? "1" : "0";
            $gift_management_create     = isset($goc->gift_management_create) ? "1" : "0";
            $gift_management_delete     = isset($goc->gift_management_delete) ? "1" : "0";
            array_push($gift_management_permission, $gift_management_read . "," . $gift_management_write . "," . $gift_management_create . "," . $gift_management_delete);

            $pro_disc_management_permission = [];
            $pro_disc_management_read       = isset($goc->pro_disc_management_read) ? "1" : "0";
            $pro_disc_management_write      = isset($goc->pro_disc_management_write) ? "1" : "0";
            $pro_disc_management_create     = isset($goc->pro_disc_management_create) ? "1" : "0";
            $pro_disc_management_delete     = isset($goc->pro_disc_management_delete) ? "1" : "0";
            array_push($pro_disc_management_permission, $pro_disc_management_read . "," . $pro_disc_management_write . "," . $pro_disc_management_create . "," . $pro_disc_management_delete);

            $inventory_management_permission = [];
            $inventory_management_read       = isset($goc->inventory_management_read) ? "1" : "0";
            $inventory_management_write      = isset($goc->inventory_management_write) ? "1" : "0";
            $inventory_management_create     = isset($goc->inventory_management_create) ? "1" : "0";
            $inventory_management_delete     = isset($goc->inventory_management_delete) ? "1" : "0";
            array_push($inventory_management_permission, $inventory_management_read . "," . $inventory_management_write . "," . $inventory_management_create . "," . $inventory_management_delete);

            $recomm_engine_management_permission = [];
            $recomm_engine_management_read       = isset($goc->recomm_engine_management_read) ? "1" : "0";
            $recomm_engine_management_write      = isset($goc->recomm_engine_management_write) ? "1" : "0";
            $recomm_engine_management_create     = isset($goc->recomm_engine_management_create) ? "1" : "0";
            $recomm_engine_management_delete     = isset($goc->recomm_engine_management_delete) ? "1" : "0";
            array_push($recomm_engine_management_permission, $recomm_engine_management_read . "," . $recomm_engine_management_write . "," . $recomm_engine_management_create . "," . $recomm_engine_management_delete);

            $user_management_permission = [];
            $user_management_read       = isset($goc->user_management_read) ? "1" : "0";
            $user_management_write      = isset($goc->user_management_write) ? "1" : "0";
            $user_management_create     = isset($goc->user_management_create) ? "1" : "0";
            $user_management_delete     = isset($goc->user_management_delete) ? "1" : "0";
            array_push($user_management_permission, $user_management_read . "," . $user_management_write . "," . $user_management_create . "," . $user_management_delete);

            $logistic_management_permission = [];
            $logistic_management_read       = isset($goc->logistic_management_read) ? "1" : "0";
            $logistic_management_write      = isset($goc->logistic_management_write) ? "1" : "0";
            $logistic_management_create     = isset($goc->logistic_management_create) ? "1" : "0";
            $logistic_management_delete     = isset($goc->logistic_management_delete) ? "1" : "0";
            array_push($logistic_management_permission, $logistic_management_read . "," . $logistic_management_write . "," . $logistic_management_create . "," . $logistic_management_delete);

            if (isset($goc->admin_management_all)) {
                $setting_management_permission = "1,1,1,1";
            } else {
                $setting_management_permission = "0,0,0,0";
            }
            $add_role_permission = ZRoleConfig::create([
                "module_id"                => 1,
                "role_name"                => ucwords($goc->role_name),
                "article_management"       => implode(",", $article_management_permission),
                "subscription_management"  => implode(",", $subscription_management_permission),
                "resource_management"      => implode(",", $resource_management_permission),
                "product_management"       => implode(",", $prod_management_permission),
                "order_management"         => implode(",", $order_management_permission),
                "customer_management"      => implode(",", $customer_management_permission),
                "review_management"        => implode(",", $review_management_permission),
                "q_a_management"           => implode(",", $qa_management_permission),
                "gift_card_management"     => implode(",", $gift_management_permission),
                "prom_disc_management"     => implode(",", $pro_disc_management_permission),
                "inventory_management"     => implode(",", $inventory_management_permission),
                "recomm_engine_management" => implode(",", $recomm_engine_management_permission),
                "user_management"          => implode(",", $user_management_permission),
                "logistics_management"     => implode(",", $logistic_management_permission),
                "setting_management"       => $setting_management_permission,
                'date'                     => today_date(),
                'time'                     => today_time(),
                'ip'                       => get_client_ip(),
                'browser'                  => get_client_browser(),
            ]);
            return response()->json([
                'status' => 200,
            ]);
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_roles_post(Request $goc)
    {
        // dd($goc);
        if (Auth::check() && in_array("userW", request()->user_right)) {

            $article_management_permission = [];
            $article_management_read       = isset($goc->edit_article_management_read) ? "1" : "0";
            $article_management_write      = isset($goc->edit_article_management_write) ? "1" : "0";
            $article_management_create     = isset($goc->edit_article_management_create) ? "1" : "0";
            $article_management_delete     = isset($goc->edit_article_management_delete) ? "1" : "0";
            array_push($article_management_permission, $article_management_read . "," . $article_management_write . "," . $article_management_create . "," . $article_management_delete);

            $subscription_management_permission = [];
            $subscription_management_read       = isset($goc->edit_subscription_management_read) ? "1" : "0";
            $subscription_management_write      = isset($goc->edit_subscription_management_write) ? "1" : "0";
            $subscription_management_create     = isset($goc->edit_subscription_management_create) ? "1" : "0";
            $subscription_management_delete     = isset($goc->edit_subscription_management_delete) ? "1" : "0";
            array_push($subscription_management_permission, $subscription_management_read . "," . $subscription_management_write . "," . $subscription_management_create . "," . $subscription_management_delete);

            $resource_management_permission = [];
            $resource_management_read       = isset($goc->edit_resource_management_read) ? "1" : "0";
            $resource_management_write      = isset($goc->edit_resource_management_write) ? "1" : "0";
            $resource_management_create     = isset($goc->edit_resource_management_create) ? "1" : "0";
            $resource_management_delete     = isset($goc->edit_resource_management_delete) ? "1" : "0";
            array_push($resource_management_permission, $resource_management_read . "," . $resource_management_write . "," . $resource_management_create . "," . $resource_management_delete);

            $prod_management_permission = [];
            $prod_management_read       = isset($goc->edit_prod_management_read) ? "1" : "0";
            $prod_management_write      = isset($goc->edit_prod_management_write) ? "1" : "0";
            $prod_management_create     = isset($goc->edit_prod_management_create) ? "1" : "0";
            $prod_management_delete     = isset($goc->edit_prod_management_delete) ? "1" : "0";
            array_push($prod_management_permission, $prod_management_read . "," . $prod_management_write . "," . $prod_management_create . "," . $prod_management_delete);

            $order_management_permission = [];
            $order_management_read       = isset($goc->edit_order_management_read) ? "1" : "0";
            $order_management_write      = isset($goc->edit_order_management_write) ? "1" : "0";
            $order_management_create     = isset($goc->edit_order_management_create) ? "1" : "0";
            $order_management_delete     = isset($goc->edit_order_management_delete) ? "1" : "0";
            array_push($order_management_permission, $order_management_read . "," . $order_management_write . "," . $order_management_create . "," . $order_management_delete);

            $customer_management_permission = [];
            $customer_management_read       = isset($goc->edit_customer_management_read) ? "1" : "0";
            $customer_management_write      = isset($goc->edit_customer_management_write) ? "1" : "0";
            $customer_management_create     = isset($goc->edit_customer_management_create) ? "1" : "0";
            $customer_management_delete     = isset($goc->edit_customer_management_delete) ? "1" : "0";
            array_push($customer_management_permission, $customer_management_read . "," . $customer_management_write . "," . $customer_management_create . "," . $customer_management_delete);

            $review_management_permission = [];
            $review_management_read       = isset($goc->edit_review_management_read) ? "1" : "0";
            $review_management_write      = isset($goc->edit_review_management_write) ? "1" : "0";
            $review_management_create     = isset($goc->edit_review_management_create) ? "1" : "0";
            $review_management_delete     = isset($goc->edit_review_management_delete) ? "1" : "0";
            array_push($review_management_permission, $review_management_read . "," . $review_management_write . "," . $review_management_create . "," . $review_management_delete);

            $qa_management_permission = [];
            $qa_management_read       = isset($goc->edit_qa_management_read) ? "1" : "0";
            $qa_management_write      = isset($goc->edit_qa_management_write) ? "1" : "0";
            $qa_management_create     = isset($goc->edit_qa_management_create) ? "1" : "0";
            $qa_management_delete     = isset($goc->edit_qa_management_delete) ? "1" : "0";
            array_push($qa_management_permission, $qa_management_read . "," . $qa_management_write . "," . $qa_management_create . "," . $qa_management_delete);

            $gift_management_permission = [];
            $gift_management_read       = isset($goc->edit_gift_management_read) ? "1" : "0";
            $gift_management_write      = isset($goc->edit_gift_management_write) ? "1" : "0";
            $gift_management_create     = isset($goc->edit_gift_management_create) ? "1" : "0";
            $gift_management_delete     = isset($goc->edit_gift_management_delete) ? "1" : "0";
            array_push($gift_management_permission, $gift_management_read . "," . $gift_management_write . "," . $gift_management_create . "," . $gift_management_delete);

            $pro_disc_management_permission = [];
            $pro_disc_management_read       = isset($goc->edit_pro_disc_management_read) ? "1" : "0";
            $pro_disc_management_write      = isset($goc->edit_pro_disc_management_write) ? "1" : "0";
            $pro_disc_management_create     = isset($goc->edit_pro_disc_management_create) ? "1" : "0";
            $pro_disc_management_delete     = isset($goc->edit_pro_disc_management_delete) ? "1" : "0";
            array_push($pro_disc_management_permission, $pro_disc_management_read . "," . $pro_disc_management_write . "," . $pro_disc_management_create . "," . $pro_disc_management_delete);

            $inventory_management_permission = [];
            $inventory_management_read       = isset($goc->edit_inventory_management_read) ? "1" : "0";
            $inventory_management_write      = isset($goc->edit_inventory_management_write) ? "1" : "0";
            $inventory_management_create     = isset($goc->edit_inventory_management_create) ? "1" : "0";
            $inventory_management_delete     = isset($goc->edit_inventory_management_delete) ? "1" : "0";
            array_push($inventory_management_permission, $inventory_management_read . "," . $inventory_management_write . "," . $inventory_management_create . "," . $inventory_management_delete);

            $recomm_engine_management_permission = [];
            $recomm_engine_management_read       = isset($goc->edit_recomm_engine_management_read) ? "1" : "0";
            $recomm_engine_management_write      = isset($goc->edit_recomm_engine_management_write) ? "1" : "0";
            $recomm_engine_management_create     = isset($goc->edit_recomm_engine_management_create) ? "1" : "0";
            $recomm_engine_management_delete     = isset($goc->edit_recomm_engine_management_delete) ? "1" : "0";
            array_push($recomm_engine_management_permission, $recomm_engine_management_read . "," . $recomm_engine_management_write . "," . $recomm_engine_management_create . "," . $recomm_engine_management_delete);

            $user_management_permission = [];
            $user_management_read       = isset($goc->edit_user_management_read) ? "1" : "0";
            $user_management_write      = isset($goc->edit_user_management_write) ? "1" : "0";
            $user_management_create     = isset($goc->edit_user_management_create) ? "1" : "0";
            $user_management_delete     = isset($goc->edit_user_management_delete) ? "1" : "0";
            array_push($user_management_permission, $user_management_read . "," . $user_management_write . "," . $user_management_create . "," . $user_management_delete);

            $logistic_management_permission = [];
            $logistic_management_read       = isset($goc->edit_logistic_management_read) ? "1" : "0";
            $logistic_management_write      = isset($goc->edit_logistic_management_write) ? "1" : "0";
            $logistic_management_create     = isset($goc->edit_logistic_management_create) ? "1" : "0";
            $logistic_management_delete     = isset($goc->edit_logistic_management_delete) ? "1" : "0";
            array_push($logistic_management_permission, $logistic_management_read . "," . $logistic_management_write . "," . $logistic_management_create . "," . $logistic_management_delete);

            if (isset($goc->edit_admin_management_all)) {
                $setting_management_permission = "1,1,1,1";
            } else {
                $setting_management_permission = "0,0,0,0";
            }
            // dd($subscription_management_permission);
            $add_role_permission = ZRoleConfig::where('role_id', $goc->edit_role_id)->update([
                "module_id"                => 1,
                "role_name"                => ucwords($goc->edit_role_name),
                "article_management"       => implode(",", $article_management_permission),
                "subscription_management"  => implode(",", $subscription_management_permission),
                "resource_management"      => implode(",", $resource_management_permission),
                "product_management"       => implode(",", $prod_management_permission),
                "order_management"         => implode(",", $order_management_permission),
                "customer_management"      => implode(",", $customer_management_permission),
                "review_management"        => implode(",", $review_management_permission),
                "q_a_management"           => implode(",", $qa_management_permission),
                "gift_card_management"     => implode(",", $gift_management_permission),
                "prom_disc_management"     => implode(",", $pro_disc_management_permission),
                "inventory_management"     => implode(",", $inventory_management_permission),
                "recomm_engine_management" => implode(",", $recomm_engine_management_permission),
                "user_management"          => implode(",", $user_management_permission),
                "logistics_management"     => implode(",", $logistic_management_permission),
                "setting_management"       => $setting_management_permission,
                'date'                     => today_date(),
                'time'                     => today_time(),
                'ip'                       => get_client_ip(),
                'browser'                  => get_client_browser(),
            ]);
            return response()->json([
                'status' => 200,
            ]);
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function clone_roles_post(Request $goc)
    {
        // dd($goc->clone_article_management_read);
        if (Auth::check() && in_array("userC", request()->user_right)) {

            $article_management_permission = [];
            $article_management_read       = isset($goc->clone_article_management_read) ? "1" : "0";
            $article_management_write      = isset($goc->clone_article_management_write) ? "1" : "0";
            $article_management_create     = isset($goc->clone_article_management_create) ? "1" : "0";
            $article_management_delete     = isset($goc->clone_article_management_delete) ? "1" : "0";
            array_push($article_management_permission, $article_management_read . "," . $article_management_write . "," . $article_management_create . "," . $article_management_delete);

            $subscription_management_permission = [];
            $subscription_management_read       = isset($goc->clone_subscription_management_read) ? "1" : "0";
            $subscription_management_write      = isset($goc->clone_subscription_management_write) ? "1" : "0";
            $subscription_management_create     = isset($goc->clone_subscription_management_create) ? "1" : "0";
            $subscription_management_delete     = isset($goc->clone_subscription_management_delete) ? "1" : "0";
            array_push($subscription_management_permission, $subscription_management_read . "," . $subscription_management_write . "," . $subscription_management_create . "," . $subscription_management_delete);

            $resource_management_permission = [];
            $resource_management_read       = isset($goc->clone_resource_management_read) ? "1" : "0";
            $resource_management_write      = isset($goc->clone_resource_management_write) ? "1" : "0";
            $resource_management_create     = isset($goc->clone_resource_management_create) ? "1" : "0";
            $resource_management_delete     = isset($goc->clone_resource_management_delete) ? "1" : "0";
            array_push($resource_management_permission, $resource_management_read . "," . $resource_management_write . "," . $resource_management_create . "," . $resource_management_delete);

            $prod_management_permission = [];
            $prod_management_read       = isset($goc->clone_prod_management_read) ? "1" : "0";
            $prod_management_write      = isset($goc->clone_prod_management_write) ? "1" : "0";
            $prod_management_create     = isset($goc->clone_prod_management_create) ? "1" : "0";
            $prod_management_delete     = isset($goc->clone_prod_management_delete) ? "1" : "0";
            array_push($prod_management_permission, $prod_management_read . "," . $prod_management_write . "," . $prod_management_create . "," . $prod_management_delete);

            $order_management_permission = [];
            $order_management_read       = isset($goc->clone_order_management_read) ? "1" : "0";
            $order_management_write      = isset($goc->clone_order_management_write) ? "1" : "0";
            $order_management_create     = isset($goc->clone_order_management_create) ? "1" : "0";
            $order_management_delete     = isset($goc->clone_order_management_delete) ? "1" : "0";
            array_push($order_management_permission, $order_management_read . "," . $order_management_write . "," . $order_management_create . "," . $order_management_delete);

            $customer_management_permission = [];
            $customer_management_read       = isset($goc->clone_customer_management_read) ? "1" : "0";
            $customer_management_write      = isset($goc->clone_customer_management_write) ? "1" : "0";
            $customer_management_create     = isset($goc->clone_customer_management_create) ? "1" : "0";
            $customer_management_delete     = isset($goc->clone_customer_management_delete) ? "1" : "0";
            array_push($customer_management_permission, $customer_management_read . "," . $customer_management_write . "," . $customer_management_create . "," . $customer_management_delete);

            $review_management_permission = [];
            $review_management_read       = isset($goc->clone_review_management_read) ? "1" : "0";
            $review_management_write      = isset($goc->clone_review_management_write) ? "1" : "0";
            $review_management_create     = isset($goc->clone_review_management_create) ? "1" : "0";
            $review_management_delete     = isset($goc->clone_review_management_delete) ? "1" : "0";
            array_push($review_management_permission, $review_management_read . "," . $review_management_write . "," . $review_management_create . "," . $review_management_delete);

            $qa_management_permission = [];
            $qa_management_read       = isset($goc->clone_qa_management_read) ? "1" : "0";
            $qa_management_write      = isset($goc->clone_qa_management_write) ? "1" : "0";
            $qa_management_create     = isset($goc->clone_qa_management_create) ? "1" : "0";
            $qa_management_delete     = isset($goc->clone_qa_management_delete) ? "1" : "0";
            array_push($qa_management_permission, $qa_management_read . "," . $qa_management_write . "," . $qa_management_create . "," . $qa_management_delete);

            $gift_management_permission = [];
            $gift_management_read       = isset($goc->clone_gift_management_read) ? "1" : "0";
            $gift_management_write      = isset($goc->clone_gift_management_write) ? "1" : "0";
            $gift_management_create     = isset($goc->clone_gift_management_create) ? "1" : "0";
            $gift_management_delete     = isset($goc->clone_gift_management_delete) ? "1" : "0";
            array_push($gift_management_permission, $gift_management_read . "," . $gift_management_write . "," . $gift_management_create . "," . $gift_management_delete);

            $pro_disc_management_permission = [];
            $pro_disc_management_read       = isset($goc->clone_pro_disc_management_read) ? "1" : "0";
            $pro_disc_management_write      = isset($goc->clone_pro_disc_management_write) ? "1" : "0";
            $pro_disc_management_create     = isset($goc->clone_pro_disc_management_create) ? "1" : "0";
            $pro_disc_management_delete     = isset($goc->clone_pro_disc_management_delete) ? "1" : "0";
            array_push($pro_disc_management_permission, $pro_disc_management_read . "," . $pro_disc_management_write . "," . $pro_disc_management_create . "," . $pro_disc_management_delete);

            $inventory_management_permission = [];
            $inventory_management_read       = isset($goc->clone_inventory_management_read) ? "1" : "0";
            $inventory_management_write      = isset($goc->clone_inventory_management_write) ? "1" : "0";
            $inventory_management_create     = isset($goc->clone_inventory_management_create) ? "1" : "0";
            $inventory_management_delete     = isset($goc->clone_inventory_management_delete) ? "1" : "0";
            array_push($inventory_management_permission, $inventory_management_read . "," . $inventory_management_write . "," . $inventory_management_create . "," . $inventory_management_delete);

            $recomm_engine_management_permission = [];
            $recomm_engine_management_read       = isset($goc->clone_recomm_engine_management_read) ? "1" : "0";
            $recomm_engine_management_write      = isset($goc->clone_recomm_engine_management_write) ? "1" : "0";
            $recomm_engine_management_create     = isset($goc->clone_recomm_engine_management_create) ? "1" : "0";
            $recomm_engine_management_delete     = isset($goc->clone_recomm_engine_management_delete) ? "1" : "0";
            array_push($recomm_engine_management_permission, $recomm_engine_management_read . "," . $recomm_engine_management_write . "," . $recomm_engine_management_create . "," . $recomm_engine_management_delete);

            $user_management_permission = [];
            $user_management_read       = isset($goc->clone_user_management_read) ? "1" : "0";
            $user_management_write      = isset($goc->clone_user_management_write) ? "1" : "0";
            $user_management_create     = isset($goc->clone_user_management_create) ? "1" : "0";
            $user_management_delete     = isset($goc->clone_user_management_delete) ? "1" : "0";
            array_push($user_management_permission, $user_management_read . "," . $user_management_write . "," . $user_management_create . "," . $user_management_delete);

            $logistic_management_permission = [];
            $logistic_management_read       = isset($goc->clone_logistic_management_read) ? "1" : "0";
            $logistic_management_write      = isset($goc->clone_logistic_management_write) ? "1" : "0";
            $logistic_management_create     = isset($goc->clone_logistic_management_create) ? "1" : "0";
            $logistic_management_delete     = isset($goc->clone_logistic_management_delete) ? "1" : "0";
            array_push($logistic_management_permission, $logistic_management_read . "," . $logistic_management_write . "," . $logistic_management_create . "," . $logistic_management_delete);

            if (isset($goc->clone_admin_management_all)) {
                $setting_management_permission = "1,1,1,1";
            } else {
                $setting_management_permission = "0,0,0,0";
            }
            $add_role_permission = ZRoleConfig::create([
                "module_id"                => 1,
                "role_name"                => ucwords($goc->clone_role_name),
                "article_management"       => implode(",", $article_management_permission),
                "subscription_management"  => implode(",", $subscription_management_permission),
                "resource_management"      => implode(",", $resource_management_permission),
                "product_management"       => implode(",", $prod_management_permission),
                "order_management"         => implode(",", $order_management_permission),
                "customer_management"      => implode(",", $customer_management_permission),
                "review_management"        => implode(",", $review_management_permission),
                "q_a_management"           => implode(",", $qa_management_permission),
                "gift_card_management"     => implode(",", $gift_management_permission),
                "prom_disc_management"     => implode(",", $pro_disc_management_permission),
                "inventory_management"     => implode(",", $inventory_management_permission),
                "recomm_engine_management" => implode(",", $recomm_engine_management_permission),
                "user_management"          => implode(",", $user_management_permission),
                "logistics_management"     => implode(",", $logistic_management_permission),
                "setting_management"       => $setting_management_permission,
                'date'                     => today_date(),
                'time'                     => today_time(),
                'ip'                       => get_client_ip(),
                'browser'                  => get_client_browser(),
            ]);
            return response()->json([
                'status' => 200,
            ]);
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function delete_roles_post(Request $goc, $role_id)
    {
        if (Auth::check() && in_array("userD", request()->user_right)) {
            $role_id     = Crypt::decryptString($role_id);
            $delete_role = ZRoleConfig::where('role_id', $role_id)->delete();
            return response()->json([
                'status' => 200,
            ]);
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function fetch_roles(Request $goc, $role_id)
    {
        // dd("function called");
        if (Auth::check()) {
            $get_role = ZRoleConfig::where('role_id', Crypt::decryptString($role_id))->first();
            // dd(Crypt::decryptString($role_id));
            return response()->json([
                'status' => 200,
                'roles'  => $get_role,
            ]);
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_professional_user_category(Request $goc)
    {
        if (Auth::check()) {
            // dd($goc);
            $data = GocProfessionalAndBussinessCategory::create([
                'pb_parent_role'     => $goc->user_category,
                'pb_category'        => $goc->secondary_category,
                'pb_cat_create_date' => $goc->today_date,
                'pb_cat_update_date' => $goc->today_date,
                'pb_cat_ip'          => get_client_ip(),
                'pb_cat_browser'     => get_client_browser(),
            ]);
            // dd($data);
            $logs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Professional category created',
                'activity_notes' => ucwords($goc->secondary_category) . " Professional category has been added.",
                'id'             => $data->pb_cat_id,
                'id_source'      => 'Professional Roles',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            // if ($data && $logs) {
            //     return view('pages.UserManagement.manage_professional_roles');
            // }
            return redirect()->to(route('manage_professional_category'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_professional_user_category(Request $goc)
    {
        // dd($goc);
        $update_category = GocProfessionalAndBussinessCategory::where('pb_cat_id', $goc->cat_id)->update([
            'pb_parent_role'     => $goc->user_category,
            'pb_category'        => $goc->secondary_category,
            'pb_cat_update_date' => $goc->today_date,
            'pb_cat_ip'          => get_client_ip(),
            'pb_cat_browser'     => get_client_browser(),
        ]);
        $logs = GocActivityLogs::create([
            'u_id'           => Auth::user()->u_id,
            'role_id'        => Auth::user()->role_id,
            'module_id'      => Auth::user()->module_id,
            'user_name'      => Auth::user()->name,
            'activity_type'  => 'Professional category update',
            'activity_notes' => ucwords($goc->secondary_category) . " Professional category has been edited.",
            'id'             => $goc->cat_id,
            'id_source'      => 'Professional Roles',
            'date'           => today_date(),
            'time'           => today_time(),
            'ip'             => get_client_ip(),
            'browser'        => get_client_browser(),
        ]);
        return redirect()->to(route('manage_professional_category'));
    }
    public function edit_professional_user_sub_category(Request $goc)
    {
        // dd($goc);
        $data = GocProfessionalAndBussinessSubCategory::where('pb_sub_cat_id', $goc->cat_id)->update([
            'pb_sub_parent_role'     => $goc->user_category,
            'pb_category'            => $goc->primary_category,
            'pb_sub_category'        => $goc->secondary_category,
            'pb_sub_cat_update_date' => $goc->today_date,
            'pb_sub_cat_ip'          => get_client_ip(),
            'pb_sub_cat_browser'     => get_client_browser(),
        ]);
        $logs = GocActivityLogs::create([
            'u_id'           => Auth::user()->u_id,
            'role_id'        => Auth::user()->role_id,
            'module_id'      => Auth::user()->module_id,
            'user_name'      => Auth::user()->name,
            'activity_type'  => 'Professional sub category update',
            'activity_notes' => ucwords($goc->secondary_category) . " Professional sub category has been edited.",
            'id'             => $goc->cat_id,
            'id_source'      => 'Professional Roles',
            'date'           => today_date(),
            'time'           => today_time(),
            'ip'             => get_client_ip(),
            'browser'        => get_client_browser(),
        ]);
        return redirect()->to(route('manage_professional_subcategory'));
    }
    public function get_primary_categories(Request $goc)
    {
        $userCategory = $goc->user_category;
        // dd($userCategory);
        $data = GocProfessionalAndBussinessCategory::select('pb_cat_id', 'pb_category')
            ->where('pb_parent_role', $userCategory)
            ->get();
        $dataArray = $data->toArray();
        // dd($dataArray);
        return response()->json([
            'categories' => $data,
        ]);
    }
    public function get_professional_category_details(Request $goc)
    {
        // dd($goc->cat_id);
        $data = GocProfessionalAndBussinessCategory::where('pb_cat_id', $goc->cat_id)
            ->get();
        return response()->json([
            'data' => $data,
        ]);
    }
    public function get_professional_sub_category_details(Request $goc)
    {
        // dd($goc->cat_id);
        $data = GocProfessionalAndBussinessSubCategory::where('pb_sub_cat_id', $goc->cat_id)
            ->get();
        return response()->json([
            'data' => $data,
        ]);
    }
    public function add_professional_user_sub_category(Request $goc)
    {
        if (Auth::check()) {
            // dd($goc);
            $data = GocProfessionalAndBussinessSubCategory::create([
                'pb_sub_parent_role'     => $goc->user_category,
                'pb_category'            => $goc->primary_category,
                'pb_sub_category'        => $goc->secondary_category,
                'pb_sub_cat_create_date' => $goc->today_date,
                'pb_sub_cat_update_date' => $goc->today_date,
                'pb_sub_cat_ip'          => get_client_ip(),
                'pb_sub_cat_browser'     => get_client_browser(),
            ]);
            $logs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Professional Sub category created',
                'activity_notes' => ucwords($goc->secondary_category) . " Professional sub category has been added.",
                'id'             => $data->pb_sub_cat_id,
                'id_source'      => 'Professional Sub Roles',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            return redirect()->to(route('manage_professional_subcategory'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_coupons_old(?string $Nstatus = null)
    {
        if (Auth::check()) {
            $nowDateTime      = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
            $status           = $Nstatus ? $Nstatus : '';
            $availableCoupons = GocCoupon::whereRaw('STR_TO_DATE(coupon_publish_date , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->whereRaw('STR_TO_DATE(coupon_validity , "%d %b %Y %H:%i") >= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->orderby('coupon_id', 'DESC')
                ->paginate(50);

            // Upcoming coupons: Not yet published
            $upcomingCoupons = GocCoupon::whereRaw('STR_TO_DATE(coupon_publish_date , "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->orderby('coupon_id', 'DESC')
                ->paginate(50);

            // Expired coupons: Published but past validity
            $expiredCoupons = GocCoupon::whereRaw('STR_TO_DATE(coupon_validity , "%d %b %Y %H:%i") < ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->orderby('coupon_id', 'DESC')
                ->paginate(50);
            $allCoupon = GocCoupon::all();
            return view('pages.Promotion&Discount.Coupons.manage_coupons', compact('status', 'availableCoupons', 'upcomingCoupons', 'expiredCoupons', 'allCoupon'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }

    public function manage_coupons($Nstatus = null)
    {
        if (Auth::check()) {
            $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
            $status      = $Nstatus ? $Nstatus : '';
            // $availableCoupons = GocCoupon::whereRaw('STR_TO_DATE(coupon_publish_date , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
            //     ->whereRaw('STR_TO_DATE(coupon_validity , "%d %b %Y %H:%i") >= ?', [$nowDateTime->format('Y-m-d H:i:s')])
            //     ->orderby('coupon_id', 'DESC')
            //     ->paginate(50);

            $allCoupon        = GocCoupon::all();
            $availableCoupons = $allCoupon;

            // Upcoming coupons: Not yet published
            $upcomingCoupons = $allCoupon;

            // Expired coupons: Published but past validity
            $expiredCoupons = $allCoupon;
            return view('pages.Promotion&Discount.Coupons.manage_coupons', compact('status', 'availableCoupons', 'upcomingCoupons', 'expiredCoupons', 'allCoupon'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_product_coupons()
    {
        if (Auth::check()) {
            return view('pages.Promotion&Discount.Coupons.add_product_coupon');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_event_coupons()
    {
        if (Auth::check()) {
            return view('pages.Promotion&Discount.Coupons.add_event_coupon');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_coupons_post(Request $goc)
    {
        if (Auth::check()) {
            // dd($goc->termAndCondition);
            $add_coupon = GocCoupon::create([
                'item_category'           => $goc->item_category,
                'coupon_code'             => $goc->coupon_code,
                'coupon_slug'             => $goc->coupon_slug,
                'coupon_desc'             => $goc->coupon_desc ? $goc->coupon_desc : null,
                'discount_type'           => $goc->discount_type ? $goc->discount_type : null,
                'discount_value'          => $goc->discount_value ? $goc->discount_value : null,
                'expiry_date'             => $goc->expiry_date ? $goc->expiry_date : null,
                'selected_category'       => $goc->selected_category ? implode(",", $goc->selected_category) : null,
                'selected_brand'          => $goc->selected_brand ? implode(",", $goc->selected_brand) : null,
                'selected_products'       => $goc->selected_products ? implode(",", $goc->selected_products) : null,
                'usage_limit'             => $goc->usage_limit ? $goc->usage_limit : 0,
                'usage_count'             => $goc->usage_count ? $goc->usage_count : 0,
                'coupon_meta_title'       => $goc->coupon_meta_title ? $goc->coupon_meta_title : null,
                'coupon_meta_keywords'    => $goc->coupon_meta_keywords ? implode(",", $goc->coupon_meta_keywords) : null,
                'coupon_meta_description' => $goc->meta_description ? $goc->meta_description : 0,
                'minimum_cart_value'      => $goc->minimum_cart_value ? $goc->minimum_cart_value : 0,
                'location'                => $goc->location ? implode(",", $goc->location) : null,
                'loyality_point_required' => $goc->loyality_point_required ? $goc->loyality_point_required : 0,
                'subscription_type'       => $goc->subscription_type ? $goc->subscription_type : 'Not Applicable',
                'occassion_type'          => $goc->occassion_type ? $goc->occassion_type : 'Not Applicable',
                'user_specific'           => $goc->user_specific ? $goc->user_specific : 'Not Applicable',
                'auto_applicable'         => $goc->auto_applicable == "Yes" ? true : false,
                'created_by'              => auth()->user()->u_id,
                'date'                    => today_date(),
                'time'                    => today_time(),
                'ip'                      => get_client_ip(),
                'browser'                 => get_client_browser(),
            ]);
            // $i = 0;
            // foreach ($goc->termAndCondition as $tc) {
            //     // dd($tc);
            //     if ($tc != null) {
            //         $add_tc = GocCouponTermAndCondition::create([
            //             'tc_coupon_id' => $add_coupon->coupon_id,
            //             'tc_details'   => $tc,
            //             'tc_date'      => today_date(),
            //             'tc_time'      => today_time(),
            //             'tc_ip'        => get_client_ip(),
            //             'tc_browser'   => get_client_browser(),
            //         ]);
            //     }
            // }
            $add_logs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Coupon Added',
                'activity_notes' => ucwords($goc->coupon_name) . " Coupon has been added.",
                'id'             => $add_coupon->coupon_id,
                'id_source'      => 'Coupon',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            if ($add_coupon) {
                return response()->json([
                    'status' => 200,
                ]);
            } else {
                return response()->json([
                    'status' => 400,
                ]);
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_coupon($id)
    {
        if (Auth::check()) {
            // dd($id);
            $coupon = GocCoupon::where('coupon_id', Crypt::decryptString($id))->first();
            // dd($coupon);
            return view('pages.Promotion&Discount.Coupons.edit_coupon', compact('coupon'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_coupons_post(Request $goc)
    {
        if (Auth::check()) {
            // dd($goc);
            $oldCoupon           = GocCoupon::where('coupon_id', $goc->existingCouponId)->first();
            $oldCouponCreateDate = $oldCoupon['coupon_create_date'];
            $oldCouponCreateTime = $oldCoupon['coupon_create_time'];

            if ($goc->coupon_status == "publish") {
                $updateCoupon = GocCoupon::where('coupon_id', $goc->existingCouponId)->update([
                    'coupon_title'                   => $goc->coupon_name,
                    'coupon_slug'                    => $goc->coupon_slug,
                    'coupon_desc'                    => $goc->coupon_description ? $goc->coupon_description : null,
                    'coupon_off_type'                => $goc->coupon_off_type ? $goc->coupon_off_type : null,
                    'coupon_off_value'               => $goc->copuon_off_value ? $goc->copuon_off_value : null,
                    'coupon_validity'                => $goc->coupon_validity_date ? $goc->coupon_validity_date : null,
                    'coupon_code'                    => $goc->coupon_code_value ? $goc->coupon_code_value : null,
                    'coupon_applicable_category'     => $goc->category_id ? implode(",", $goc->category_id) : null,
                    'coupon_applicable_sub_category' => $goc->subcategory_id ? implode(",", $goc->subcategory_id) : null,
                    'coupon_auto_applicable'         => $goc->auto_applicable ? $goc->auto_applicable : null,
                    'coupon_applicable_limit'        => $goc->applicable_limit ? $goc->applicable_limit : null,
                    'coupon_meta_title'              => $goc->page_title ? $goc->page_title : null,
                    'coupon_meta_keywords'           => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                    'coupon_meta_description'        => $goc->meta_description ? $goc->meta_description : null,
                    'coupon_status'                  => $goc->coupon_status,
                    'coupon_publish_date'            => $goc->coupon_publish_date,
                    'coupon_create_date'             => $oldCouponCreateDate,
                    'coupon_create_time'             => $oldCouponCreateTime,
                    'coupon_update_date'             => today_date(),
                    'coupon_update_time'             => today_time(),
                    'coupon_ip'                      => get_client_ip(),
                    'coupon_browser'                 => get_client_browser(),
                ]);
            } else if ($goc->coupon_status == "scheduled") {
                $updateCoupon = GocCoupon::where('coupon_id', $goc->existingCouponId)->update([
                    'coupon_title'                   => $goc->coupon_name,
                    'coupon_slug'                    => $goc->coupon_slug,
                    'coupon_desc'                    => $goc->coupon_description ? $goc->coupon_description : null,
                    'coupon_off_type'                => $goc->coupon_off_type ? $goc->coupon_off_type : null,
                    'coupon_off_value'               => $goc->copuon_off_value ? $goc->copuon_off_value : null,
                    'coupon_validity'                => $goc->coupon_validity_date ? $goc->coupon_validity_date : null,
                    'coupon_code'                    => $goc->coupon_code_value ? $goc->coupon_code_value : null,
                    'coupon_applicable_category'     => $goc->category_id ? implode(",", $goc->category_id) : null,
                    'coupon_applicable_sub_category' => $goc->subcategory_id ? implode(",", $goc->subcategory_id) : null,
                    'coupon_auto_applicable'         => $goc->auto_applicable ? $goc->auto_applicable : null,
                    'coupon_applicable_limit'        => $goc->applicable_limit ? $goc->applicable_limit : null,
                    'coupon_meta_title'              => $goc->page_title ? $goc->page_title : null,
                    'coupon_meta_keywords'           => $goc->meta_keywords ? implode(",", $goc->meta_keywords) : null,
                    'coupon_meta_description'        => $goc->meta_description ? $goc->meta_description : null,
                    'coupon_status'                  => $goc->coupon_status,
                    'coupon_publish_date'            => $goc->coupon_publish_date,
                    'coupon_create_date'             => $oldCouponCreateDate,
                    'coupon_create_time'             => $oldCouponCreateTime,
                    'coupon_update_date'             => today_date(),
                    'coupon_update_time'             => today_time(),
                    'coupon_ip'                      => get_client_ip(),
                    'coupon_browser'                 => get_client_browser(),
                ]);
            }
            $existingCouponTC = GocCouponTermAndCondition::where('tc_coupon_id', $goc->existingCouponId)->get();
            foreach ($existingCouponTC as $Tc) {
                $Tc->delete();
            }
            foreach ($goc->termAndCondition as $tc) {
                // dd($tc);
                if ($tc != null) {
                    $add_tc = GocCouponTermAndCondition::create([
                        'tc_coupon_id' => $goc->existingCouponId,
                        'tc_details'   => $tc,
                        'tc_date'      => today_date(),
                        'tc_time'      => today_time(),
                        'tc_ip'        => get_client_ip(),
                        'tc_browser'   => get_client_browser(),
                    ]);
                }
            }
            $add_logs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Coupon Modified',
                'activity_notes' => ucwords($goc->coupon_name) . " Coupon has been modified.",
                'id'             => $goc->existingCouponId,
                'id_source'      => 'Coupon',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            if ($updateCoupon) {
                return response()->json([
                    'status' => 200,
                ]);
            } else {
                return response()->json([
                    'status' => 400,
                ]);
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function delete_coupon_post(Request $goc)
    {
        if (Auth::check()) {
            // dd($goc);
            $delete_cat_id = explode(",", $goc->selected_cat_id);
            // dd($delete_cat_id);
            foreach ($delete_cat_id as $delete_category) {
                $get_coupon_name = GocCoupon::where('coupon_id', $delete_category)->select('coupon_title')->first();
                $get_coupon_name = $get_coupon_name->coupon_title;
                // dd($get_coupon_name);
                $coupon_title = substr($get_coupon_name, 0, 30);
                $add_logs     = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Coupon Deleted',
                    'activity_notes' => ucwords($coupon_title) . " coupon has been deleted.",
                    'id'             => $delete_category,
                    'id_source'      => 'Coupon',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                // dd($delete_category);
                $delete_coupon = GocCoupon::whereIn('coupon_id', $delete_cat_id)->delete();
                $delete_tc     = GocCouponTermAndCondition::whereIn('tc_coupon_id', $delete_cat_id)->delete();
            }
            return redirect()->to(route('manage_coupons', ['success' => 'deleted']))->with('success', 'coupon deleted');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function fetch_subcategories(Request $goc)
    {
        if (Auth::check()) {
            // dd($goc);
            // category_id
            $all_subcategories = [];
            // $select_category_id = explode(",", $goc->category_id);
            foreach ($goc->category_id as $cat_id) {
                $sub_categorys = ZCategoryConfig::where('category_status', 'Published')->where('category_parant_id', $cat_id)->get();
                foreach ($sub_categorys as $subcategory) {
                    $subcategory->category_thumbnail_url = asset('assets/category_image_thumbnails/' . $subcategory->category_thumbnail);
                    $all_subcategories[]                 = $subcategory;
                }
            }
            return response()->json($all_subcategories);
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_notification()
    {
        if (Auth::check()) {
            $notification = GocNotification::orderBy('notf_id', 'desc')->paginate(20);
            return view('pages.Promotion&Discount.Notification.manage_notification', compact('notification'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_notification()
    {
        if (Auth::check()) {
            return view('pages.Promotion&Discount.Notification.add_notification');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_notification_post(Request $goc)
    {
        if (Auth::check()) {
            // dd($goc);
            $notification_image = "";
            if (request()->hasFile('notification_image')) {
                $file               = $goc->file('notification_image');
                $ext                = $file->getClientOriginalExtension();
                $filename           = $file->getClientOriginalName();
                $notification_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                $file->move(public_path('assets/notification_image'), $notification_image);
                $thumb = Image::make(public_path('assets/notification_image') . "/" . $notification_image)->resize(200, 100, function ($constraint) {
                    $constraint->aspectRatio();
                });
                $thumb->save(public_path('assets/notification_image_thumbnails') . "/" . $notification_image);
            }
            $add_notification = GocNotification::create([
                'notf_title'       => $goc->notification_title,
                'notf_slug'        => $goc->notification_slug,
                'notf_desc'        => $goc->notification_description,
                'notf_image'       => $notification_image,
                'notf_type'        => $goc->notification_type,
                'notf_create_date' => today_date(),
                'notf_create_time' => today_time(),
                'notf_update_date' => today_date(),
                'notf_update_time' => today_time(),
                'notf_resend_date' => today_date(),
                'notf_resend_time' => today_time(),
                'notf_ip'          => get_client_ip(),
                'notf_browser'     => get_client_browser(),
            ]);
            $truncated_notification = substr($goc->notification_title, 0, 20);
            $add_logs               = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Notification Added',
                'activity_notes' => $truncated_notification . "notification has been created",
                'id'             => $add_notification->notf_id,
                'id_source'      => 'Notification',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            if ($add_notification) {
                return response()->json([
                    'status' => 200,
                ]);
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_notification($notf_id)
    {
        if (Auth::check()) {
            // dd($notf_id);
            // $notification_id = Crypt::decryptString($notf_id);
            // dd($notification_id);
            $notf = GocNotification::where('notf_id', Crypt::decryptString($notf_id))->first();
            return view('pages.Promotion&Discount.Notification.edit_notification', compact('notf'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_notification_post(Request $goc)
    {
        if (Auth::check()) {
            // dd($goc);
            $notf_data = GocNotification::where('notf_id', Crypt::decryptString($goc->edit_notification_id))->first();
            // dd($notf_data);
            $notf_create_date = $notf_data->notf_create_date;
            $notf_create_time = $notf_data->notf_create_time;
            $notf_resend_date = $notf_data->notf_resend_date;
            $notf_resend_time = $notf_data->notf_resend_time;

            $notification_image = $notf_data->notf_image;
            if (request()->hasFile('notification_image')) {
                $file               = $goc->file('notification_image');
                $ext                = $file->getClientOriginalExtension();
                $filename           = $file->getClientOriginalName();
                $notification_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                $file->move(public_path('assets/notification_image'), $notification_image);
                $thumb = Image::make(public_path('assets/notification_image') . "/" . $notification_image)->resize(200, 100, function ($constraint) {
                    $constraint->aspectRatio();
                });
                $thumb->save(public_path('assets/notification_image_thumbnails') . "/" . $notification_image);
            }
            $update_notification = GocNotification::where('notf_id', Crypt::decryptString($goc->edit_notification_id))->update([
                'notf_title'       => $goc->notification_title,
                'notf_slug'        => $goc->notification_slug,
                'notf_desc'        => $goc->notification_description,
                'notf_image'       => $notification_image,
                'notf_type'        => $goc->notification_type,
                'notf_create_date' => $notf_create_date,
                'notf_create_time' => $notf_create_time,
                'notf_update_date' => today_date(),
                'notf_update_time' => today_time(),
                'notf_resend_date' => $notf_resend_date,
                'notf_resend_time' => $notf_resend_time,
                'notf_ip'          => get_client_ip(),
                'notf_browser'     => get_client_browser(),
            ]);
            $truncated_notification = substr($goc->notification_title, 0, 20);
            $add_logs               = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Notification Modified',
                'activity_notes' => $truncated_notification . "notification has been update",
                'id'             => Crypt::decryptString($goc->edit_notification_id),
                'id_source'      => 'Notification',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            if ($update_notification) {
                return response()->json([
                    'status' => 200,
                ]);
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function delete_notification_post(Request $goc)
    {
        if (Auth::check()) {
            // dd($goc);
            $delet_notification_id = explode(",", $goc->selected_info_id);
            foreach ($delet_notification_id as $delete_notf) {
                $get_notf_name = GocNotification::where('notf_id', $delete_notf)->select('notf_title')->first();
                $get_notf_name = $get_notf_name->notf_title;
                $notf_name     = substr($get_notf_name, 0, 30);
                //    dd($blog_name);
                $add_logs = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Notification Deleted',
                    'activity_notes' => ucwords($notf_name) . " notification has been deleted.",
                    'id'             => $delete_notf,
                    'id_source'      => 'Notification',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                $delete_category = GocNotification::whereIn("notf_id", $delet_notification_id)->delete();
            }
            return redirect()->to(route('manage_notification', ['success' => 'deleted']))->with('success', 'Notification deleted');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function resend_notification(Request $goc)
    {
        if (Auth::check()) {
            // dd($goc);
            $notfyId   = Crypt::decryptString($goc->notfId);
            $notf_data = GocNotification::where('notf_id', $notfyId)->update([
                'notf_resend_date' => today_date(),
                'notf_resend_time' => today_time(),
            ]);
            if ($notf_data) {
                return response()->json([
                    'status' => 200,
                ]);
            } else {
                return response()->json([
                    'status' => 400,
                ]);
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function homepage_login(Request $goc)
    {

        // dd(Crypt::decryptString($goc->query('via')));
        if ($goc->query('via') != null) {
            $via = Crypt::decryptstring(base64_decode($goc->query('via')));
            // dd($via);
            // $via = Crypt::decryptString(base64_decode($goc->query('via')));
            // dd($via);
            return view('frontend.pages.user-login', compact('via'));
        } else {
            return view('frontend.pages.user-login');
        }
        // return view('frontend.pages.homepage-login');
    }
    // public function homepage_signup()
    // {
    //     return view('frontend.pages.user-signup');
    // }
    public function user_forgot_password()
    {
        $updateTable = GocTempUser::query()->update([
            'temp_otp_status' => 'Unsent',
        ]);
        return view('frontend.pages.user-forgot-password');
    }
    public function retrive_no_data(Request $goc)
    {
        // dd($goc);
        // dd($goc->input('val'));
        $data    = $goc->input('val');
        $checkNo = User::where('phone', $data)->where('module_id', '2')->exists();
        // dd($checkNo);
        if ($checkNo == 'true') {
            return response()->json([
                'status' => 200,
            ]);
        } else {
            return response()->json([
                'status' => 400,
            ]);
        }
    }
    public function retrive_email_data(Request $goc)
    {
        $data    = $goc->input('val');
        $checkNo = User::where('email', $data)->where('module_id', '2')->exists();
        if ($checkNo == 'true') {
            return response()->json([
                'status' => 200,
            ]);
        } else {
            return response()->json([
                'status' => 400,
            ]);
        }
    }
    public function user_forgot_password_success()
    {
        // Retrieve the `reset_url` query parameter
        $resetUrl = request()->query('reset_url');

        if ($resetUrl) {
            // Parse the `reset_url` to extract the `via` parameter
            $queryParams = [];
            parse_str(parse_url($resetUrl, PHP_URL_QUERY), $queryParams);
            if (isset($queryParams['email'])) {
                // Decrypt the `email` parameter
                try {
                    $via             = Crypt::decryptString($queryParams['email']);
                    $emailController = app(EmailController::class);
                    $emailController->sendResetEmail($resetUrl, $via);
                } catch (\Exception $e) {
                    // Handle decryption failure
                    return response()->json(['error' => 'Invalid or corrupted data'], 400);
                }
            }
            return view('frontend.pages.user-forgot-password-success');
        }

        // Handle cases where `via` or `reset_url` is missing
        return response()->json(['error' => 'Invalid request'], 400);
    }
    public function user_forgot_password_otp_post(Request $goc)
    {
        // dd($goc);
        if ($goc->type == "number") {
            // dd($goc);
            Session::forget('msg');
            Session::forget('fpotp');
            Session::forget('fpphone');
            $otp = rand(1000, 9999);
            Session::put('fpotp', $otp);
            Session::put('fpphone', $goc->val);
            // return view('frontend.pages.user-forgot-password-otp');

            // $tempUserOtp = GocTempUser::where('signup_via', $goc->val)->update([
            //     'temp_otp' => $otp,
            // ]);
            $tempUserOtp = User::where('phone', $goc->val)->where('module_id', '2')->update([
                'temp_otp' => $otp,
            ]);

            $smscontroller = app(SmsController::class);
            $resp          = $smscontroller->sendSms([$goc->number], $otp);

            return response()->json([
                'status' => 200,
                'via'    => Crypt::encryptString($goc->val),
                'otp'    => $otp,
            ]);
        } else if ($goc->type == "email") {
            // dd('create a link send it with a variable');
            $encryptedEmail  = Crypt::encryptString($goc->val);
            $resetUrl        = route('user_reset_password') . '?email=' . urlencode($encryptedEmail);
            $emailController = app(EmailController::class);
            $emailController->sendResetEmail($resetUrl, $encryptedEmail);
            return response()->json([
                'status' => 200,
                'via'    => $encryptedEmail,
                'url'    => $resetUrl,
            ]);
        }
    }
    public function user_forgot_password_otp(Request $goc)
    {
        // dd($goc);
        // dd(Session::get('fpphone'));
        // $ph_no = Session::get('fpphone');
        $ph_no = $goc->input('via');
        // dd($ph_no);
        $via = Crypt::decryptString($ph_no);
        // dd($ph_no);
        // $data = GocTempUser::where('signup_via', $via)->first();
        $data = User::where('phone', $via)->where('module_id', '2')->first();
        // dd($data->temp_otp_status);
        if ($data->temp_otp_status == 'Sent') {
            Session::forget('otp');
            $msg = "Wait Until Timer Complete";
            Session::forget('msg');
            Session::put('msg', $msg);
            return view('frontend.pages.user-forgot-password-otp', compact('via', 'msg'));
        } else {
            // dd($data->temp_otp);
            $otpCode    = $data->temp_otp;
            $updateData = $data->update([
                'temp_otp_status' => 'Sent',
            ]);
            if (filter_var($via, FILTER_VALIDATE_EMAIL)) {
                $emailController = app(EmailController::class);
                $emailController->sendOtpEmail($otpCode, $via);
            } else {
                $smscontroller = app(SmsController::class);
                $resp          = $smscontroller->sendSms([$via], $otpCode);
            }
            return view('frontend.pages.user-forgot-password-otp', compact('otpCode', 'via'));
        }
    }
    public function forgot_otp_verification(Request $goc)
    {
        // dd(Session::get('fpotp'));
        // dd($goc);
        $sessionOtp = $goc->enterCode;
        $ph_no      = $goc->phone_no;
        // $otp        = GocTempUser::where('signup_via', $ph_no)->first();
        $otp      = User::where('phone', $ph_no)->where('module_id', '2')->first();
        $otpCode  = $otp->temp_otp;
        $formCode = $goc->enterCode;
        if ($otpCode == $formCode) {
            $encryptedNumber = Crypt::encryptString($ph_no);
            $resetUrl        = route('user_reset_password') . '?number=' . urlencode($encryptedNumber);
            User::where('phone', $ph_no)->where('module_id', '2')->update([
                'temp_otp_status' => 'Unsent',
            ]);
            return response()->json([
                'status' => 200,
                'via'    => Crypt::encryptString($ph_no),
                'url'    => $resetUrl,
            ]);
        } else {
            return response()->json([
                'status' => 400,
            ]);
        }
    }
    public function user_reset_password(Request $goc)
    {
        // dd($goc->query('email'));
        // dd($goc);
        if ($goc->query('email') != '') {
            $via = $goc->query('email');
        } else if ($goc->query('number') != '') {
            $via = $goc->query('number');
        }
        // $via = $goc->query('email');
        return view('frontend.pages.user-reset-password', compact('via'));
    }
    public function user_reset_password_post(Request $goc)
    {
        // dd($goc);
        $dVia = Crypt::decryptString($goc->via);
        // dd($dVia);
        if (filter_var($dVia, FILTER_VALIDATE_EMAIL)) {
            // dd('email');
            $userData = User::where('email', $dVia)->where('module_id', '2')->first();
            $changes  = User::where('email', $dVia)->where('module_id', '2')->update([
                'password' => Hash::make($goc->new_password),
            ]);
            // dd($changes);
            if ($changes) {
                // activity logs
                return response()->json([
                    'status' => 200,
                ]);
            } else {
                return response()->json([
                    'status' => 400,
                ]);
            }
        } else if (preg_match('/^[0-9]{10,15}$/', $dVia)) {
            // dd('number');
            $userData = User::where('phone', $dVia)->where('module_id', '2')->first();
            // dd($userData->u_id);
            $changes = User::where('phone', $dVia)->where('module_id', '2')->update([
                'password' => Hash::make($goc->new_password),
            ]);
            if ($changes) {
                // $add_logs = GocActivityLogs::create([
                //     'u_id' => $userData->u_id,
                //     'role_id' => $userData->role_id,
                //     'module_id' => $userData->module_id,
                //     'user_name' => $userData->name,
                //     'activity_type' => 'Reset Password',
                //     'activity_notes' => $userData->name . "'s Reset password Done.",
                //     'id' => $userData->u_id,
                //     'id_source' => 'Reset Password',
                //     'date' => today_date(),
                //     'time' => today_time(),
                //     'ip' => get_client_ip(),
                //     'browser' => get_client_browser(),
                // ]);
                return response()->json([
                    'status' => 200,
                ]);
            } else {
                return response()->json([
                    'status' => 400,
                ]);
            }
        } else {
            dd('invalid data entered');
        }
    }
    public function user_reset_password_success()
    {
        return view('frontend.pages.user-reset-password-success');
    }
    public function homepage_login_otp()
    {
        return view('frontend.pages.user-signup-otp');
    }
    public function update_temp_otp_status(Request $goc)
    {
        // dd($goc);
        $dataExist = GocTempUser::where('signup_via', $goc->phoneNum)->exists();
        if ($dataExist) {
            $updateData = GocTempUser::where('signup_via', $goc->phoneNum)->update([
                'temp_otp_status' => 'Unsent',
            ]);
        } else {
            dd("data not found");
        }
    }
    public function update_user_otp_status(Request $goc)
    {
        // dd($goc);
        $inputData = $goc->phoneNum;
        function isPhoneNumberUser($input)
        {
            return preg_match('/^\d{10}$/', $input);
        }
        function isEmailUser($input)
        {
            return filter_var($input, FILTER_VALIDATE_EMAIL);
        }
        $isEmail       = isEmailUser($inputData);
        $isPhoneNumber = isPhoneNumberUser($inputData);
        if ($isPhoneNumber) {
            $dataExist = User::where('phone', $goc->phoneNum)->where('module_id', '2')->exists();
            if ($dataExist) {
                $updateData = User::where('phone', $goc->phoneNum)->where('module_id', '2')->update([
                    'temp_otp_status' => 'Unsent',
                ]);
            } else {
                dd("data not found");
            }
        } else if ($isEmail) {
            $dataExist = User::where('email', $goc->phoneNum)->where('module_id', '2')->exists();
            if ($dataExist) {
                $updateData = User::where('email', $goc->phoneNum)->where('module_id', '2')->update([
                    'temp_otp_status' => 'Unsent',
                ]);
            } else {
                dd("data not found");
            }
        }
        // $dataExist = GocTempUser::where('signup_via', $goc->phoneNum)->exists();
        // if ($dataExist) {
        //     $updateData = GocTempUser::where('signup_via', $goc->phoneNum)->update([
        //         'temp_otp_status' => 'Unsent',
        //     ]);
        // } else {
        //     dd("data not found");
        // }
    }
    public function resendOtp(Request $goc)
    {
        // dd($goc);
        $checkTimer = GocTempUser::where('signup_via', $goc->number)->first(['temp_otp_status']);
        // dd($checkTimer['temp_otp_status']);
        if ($checkTimer['temp_otp_status'] == 'Sent') {
            return response()->json(['status' => 503, 'message' => "Wait until timer complete"]);
        } else {
            $otp_code = GocTempUser::where('signup_via', $goc->number)->first();
            // dd($otp_code->temp_otp);
            Session::forget('otp');
            Session::forget('phone');
            $otp = $otp_code->temp_otp;
            Session::put('otp', $otp);
            Session::put('phone', $goc->number);
            // $otp_status = GocTempUser::where('signup_via', session('phone'))->pluck('temp_otp_verified');
            // dd($otp_status);
            $tempUser = GocTempUser::where('signup_via', $goc->number)->update([
                'temp_otp'          => $otp,
                'temp_otp_status'   => 'Sent',
                'temp_otp_verified' => 'False',
                'user_created'      => 'False',
                'date'              => today_date(),
                'time'              => today_time(),
                'ip'                => get_client_ip(),
                'browser'           => get_client_browser(),
            ]);
            if (filter_var($goc->number, FILTER_VALIDATE_EMAIL)) {
                $emailController = app(EmailController::class);
                $emailController->sendOtpEmail($otp, $goc->number);
            } else {
                $smscontroller = app(SmsController::class);
                $resp          = $smscontroller->sendSms([$goc->number], $otp);
            }
            return response()->json(['otp' => $otp]);
        }
    }
    public function resendUserOtp(Request $goc)
    {
        $checkTimer = User::where('phone', $goc->number)->where('module_id', '2')->first(['temp_otp_status']);
        if ($checkTimer['temp_otp_status'] == 'Sent') {
            return response()->json(['status' => 503, 'message' => "Wait until timer complete"]);
        } else {
            $otp_code = User::where('phone', $goc->number)->where('module_id', '2')->first();
            Session::forget('otp');
            Session::forget('phone');
            $otp = $otp_code->temp_otp;
            Session::put('otp', $otp);
            Session::put('phone', $goc->number);
            $tempUser = User::where('phone', $goc->number)->where('module_id', '2')->update([
                'temp_otp'        => $otp,
                'temp_otp_status' => 'Sent',
            ]);
            if (filter_var($goc->number, FILTER_VALIDATE_EMAIL)) {
                $emailController = app(EmailController::class);
                $emailController->sendOtpEmail($otp, $goc->number);
            } else {
                $smscontroller = app(SmsController::class);
                $resp          = $smscontroller->sendSms([$goc->number], $otp);
            }
            return response()->json(['otp' => $otp]);
        }
    }
    public function verifyOtp(Request $goc)
    {
        $tempUser = GocTempUser::where('signup_via', $goc->phoneNum)->first();
        session::forget('InputData');
        session::forget('phone');
        if ($tempUser->temp_otp == $goc->enterCode) {
            $tempUser1 = GocTempUser::where('signup_via', $goc->phoneNum)->update([
                'temp_otp'          => $tempUser->temp_otp,
                'temp_otp_verified' => 'True',
                'user_created'      => 'False',
                'date'              => today_date(),
                'time'              => today_time(),
                'ip'                => get_client_ip(),
                'browser'           => get_client_browser(),
            ]);
            session::put('InputData', $goc->phoneNum);
            session::put('phone', $goc->phoneNum);
            return response()->json([
                'status' => 200,
            ]);
        } else {
            session::put('InputData', $goc->phoneNum);
            session::put('phone', $goc->phoneNum);
            return response()->json([
                'status' => 400,
            ]);
        }
    }
    public function getOtpResendTime()
    {
        $resendTime = Session::get('otp_resend_time');
        return response()->json([
            'resend_time'  => $resendTime,
            'current_time' => now(),
        ]);
    }
    public function user_details_form()
    {
        return view('frontend.pages.user-details-form');
    }
    public function user_dashboard()
    {
        return view('frontend.pages.user_dashboard');
    }
    public function intial_dashboard()
    {
        return view('frontend.pages.initial-dashboard');
    }
    public function user_order()
    {
        return view('frontend.pages.user-order');
    }
    public function user_profile()
    {
        return view('frontend.pages.user-profile');
    }
    public function knowledge_article()
    {
        $nowDateTime  = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
        $formattedNow = $nowDateTime->format('Y-m-d H:i:s');

        $articleCount = GocBlog::where('blog_author_id', Auth::user()->u_id)->count();
        $commentCount = GocBlogComment::where('u_id', Auth::user()->u_id)->count();
        // $blogCatgeory = ZBlogCategoryConfig::where('category_status', 'Published')->get();
        $categoriesWithCount = ZBlogCategoryConfig::where('category_status', 'Published')->get()->map(function ($category) use ($nowDateTime) {
            $count = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->where('review', '!=', 'Rejected')
                ->whereRaw("FIND_IN_SET(?, category_id)", [$category->category_id])
                ->count();

            return [
                'category' => $category->category_name,
                'count'    => $count,
            ];
        })->sortByDesc('count')->take(5)->values();
        $LatestBlogs = GocBlog::query()
            ->whereRaw('STR_TO_DATE(blogs_publish_dt, "%d %b %Y %H:%i") <= ?', [$formattedNow])
            ->whereNotIn('review', ['Rejected', 'No update'])->with(['author', 'latestEndorsers'])
            ->where('blog_visibility', '<>', 'Hide')->orderByDesc('blog_id')
            ->take(12)
            ->get();
        $userBlog = GocBlog::where('blog_author_id', Auth::user()->u_id)->orderBy('blog_id', 'DESC')->get();

        // $userCmt = GocBlogComment::where('u_id', Auth::user()->u_id)->with('blog')->orderBy('cmt_id', 'DESC')->get();
        // $blogByAuthUser = GocBlog::where('blog_author_id',Auth::user()->u_id)->with('comment')
        $userCmt = GocBlogComment::with('blog')
            ->where('u_id', Auth::user()->u_id)
            ->orderBy('cmt_id', 'DESC')
            ->get();
        $myBlogComments = GocBlog::where('blog_author_id', Auth::user()->u_id)
            ->with('comment.blog') // no need for closure now
            ->get()
            ->pluck('comment')
            ->flatten();
        $allComments = $userCmt->merge($myBlogComments)->sortByDesc('cmt_id');
        $page        = request('page', 1) ?? 1;
        $perPage     = 10;
        $offset      = ($page - 1) * $perPage;
        $allComments = new LengthAwarePaginator(
            $allComments->slice($offset, $perPage)->values(),
            $allComments->count(),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );
        $status = "new";
        return view('frontend.pages.knowledge-article', compact('articleCount', 'commentCount', 'categoriesWithCount', 'LatestBlogs', 'userBlog', 'allComments', 'status'));
    }
    public function knowledge_resources()
    {
        return view('frontend.pages.knowledge-resources');
    }

    public function update_profile()
    {
        return view('frontend.pages.update-profile');
    }
    public function resources_details(Request $req, $resources_name = "")
    {
        $resource = GocResource::where('res_slug', $resources_name)->first();
        if (! $resource) {
            return redirect()->route('download_resource');
        }
        $resource->increment('res_view_count');
        $resource->refresh();
        $author      = $resource->getAuthorName();
        $categories  = $resource->categories();
        $categoryIds = $categories->pluck('res_category_id')->toArray();
        // dd($categoryIds);
        $relatedResources = GocResource::where(function ($query) use ($categoryIds) {
            foreach ($categoryIds as $categoryId) {
                $query->orWhereRaw("FIND_IN_SET(?, res_category_id)", [$categoryId]);
            }
        })
            ->where('res_id', '!=', $resource->res_id)
            ->limit(4)
            ->get();
        if ($relatedResources->count() < 4) {
            $additional_res = GocResource::whereNotIn('res_id', $relatedResources->pluck('res_id'))
                ->take(4 - $relatedResources->count())->get();
            $relatedResources = $relatedResources->merge($additional_res);
        }
        // dd($relatedResources);
        return view('frontend.pages.resources-details', compact('resource', 'author', 'categories', 'relatedResources'));
    }
    public function development_collaboration()
    {
        return view('frontend.pages.developmental-collaboration');
    }
    public function user_manage_address()
    {
        $uAdd = GocUserAddress::where('u_id', Auth::user()->u_id)->orderby('add_id', 'DESC')->get();
        return view('frontend.pages.user-manage-address', compact('uAdd'));
    }
    public function add_address_post(Request $goc)
    {
        // dd($goc);
        $address = GocUserAddress::create([
            'u_id'            => Auth::user()->u_id,
            'role_id'         => Auth::user()->role_id,
            'module_id'       => Auth::user()->module_id,
            'add_u_name'      => $goc->u_name,
            'add_ph_no'       => $goc->ph_number,
            'add_pincode'     => $goc->pincode,
            'add_locality'    => $goc->locality,
            'add_area_street' => $goc->areaStreet,
            'add_dtcity'      => $goc->districtCT,
            'add_state'       => $goc->state ?? null,
            'email'           => $goc->email ?? null,
            'add_landmark'    => $goc->landMark,
            'add_alt_phone'   => $goc->alt_phone ?? null,
            'add_type'        => $goc->addressType,
            'add_create_date' => today_date(),
            'add_create_time' => today_time(),
            'add_update_date' => today_date(),
            'add_update_time' => today_time(),
            'add_ip'          => get_client_ip(),
            'add_browser'     => get_client_browser(),
        ]);
        $add_logs = GocActivityLogs::create([
            'u_id'           => Auth::user()->u_id,
            'role_id'        => Auth::user()->role_id,
            'module_id'      => Auth::user()->module_id,
            'user_name'      => Auth::user()->name,
            'activity_type'  => 'Address Added',
            'activity_notes' => ucwords(Auth::user()->name) . " User address is added.",
            'id'             => $address->add_id,
            'id_source'      => 'Address',
            'date'           => today_date(),
            'time'           => today_time(),
            'ip'             => get_client_ip(),
            'browser'        => get_client_browser(),
        ]);
        if ($address) {
            return response()->json(['status' => 200]);
        } else {
            return response()->json(['status' => 400]);
        }
    }
    public function edit_user_address(string $useraddress_id = null)
    {
        // dd($useraddress_id);
        $add_id = GocUserAddress::where('add_id', Crypt::decryptString($useraddress_id))->first();
        return view('frontend.pages.edit-manage-address', compact('add_id'));
    }
    public function edit_user_adddress_post(Request $goc)
    {
        // dd($goc);
        $address = GocUserAddress::where('add_id', Crypt::decryptString($goc->addressId))->first();
        // dd($address);
        $create_date   = $address->add_create_date;
        $create_time   = $address->add_create_time;
        $updateAddress = GocUserAddress::where('add_id', Crypt::decryptString($goc->addressId))->update([
            'u_id'            => Auth::user()->u_id,
            'role_id'         => Auth::user()->role_id,
            'module_id'       => Auth::user()->module_id,
            'add_u_name'      => $goc->u_name,
            'add_ph_no'       => $goc->ph_number,
            'add_pincode'     => $goc->pincode,
            'add_locality'    => $goc->locality,
            'add_area_street' => $goc->areaStreet,
            'add_dtcity'      => $goc->districtCT,
            'add_state'       => $goc->state,
            'add_landmark'    => $goc->landMark,
            'add_alt_phone'   => $goc->alt_phone,
            'add_type'        => $goc->addressType,
            'add_create_date' => $create_date,
            'add_create_time' => $create_time,
            'add_update_date' => today_date(),
            'add_update_time' => today_time(),
            'add_ip'          => get_client_ip(),
            'add_browser'     => get_client_browser(),
        ]);
        $add_logs = GocActivityLogs::create([
            'u_id'           => Auth::user()->u_id,
            'role_id'        => Auth::user()->role_id,
            'module_id'      => Auth::user()->module_id,
            'user_name'      => Auth::user()->name,
            'activity_type'  => 'Address Updated',
            'activity_notes' => ucwords(Auth::user()->name) . " User address is Updated.",
            'id'             => Crypt::decryptString($goc->addressId),
            'id_source'      => 'Address',
            'date'           => today_date(),
            'time'           => today_time(),
            'ip'             => get_client_ip(),
            'browser'        => get_client_browser(),
        ]);
        if ($address) {
            return response()->json(['status' => 200]);
        } else {
            return response()->json(['status' => 400]);
        }
    }
    public function delete_address_post(Request $goc)
    {
        // dd($goc);
        $address  = GocUserAddress::where('add_id', Crypt::decryptString($goc->addressId))->first();
        $add_logs = GocActivityLogs::create([
            'u_id'           => Auth::user()->u_id,
            'role_id'        => Auth::user()->role_id,
            'module_id'      => Auth::user()->module_id,
            'user_name'      => Auth::user()->name,
            'activity_type'  => 'Address Deleted',
            'activity_notes' => ucwords(Auth::user()->name) . " User address is Deleted.",
            'id'             => Crypt::decryptString($goc->addressId),
            'id_source'      => 'Address',
            'date'           => today_date(),
            'time'           => today_time(),
            'ip'             => get_client_ip(),
            'browser'        => get_client_browser(),
        ]);
        $delete_address = GocUserAddress::where('add_id', Crypt::decryptString($goc->addressId))->delete();
        if ($delete_address) {
            return response()->json(['status' => 200]);
        } else {
            return response()->json(['status' => 400]);
        }
    }
    public function user_pan_details()
    {
        $allCards = GocUserPanDetails::where('u_id', Auth::user()->u_id)->get();
        return view('frontend.pages.user-pancard-details', compact('allCards'));
    }
    public function edit_user_pan_details(string $pan_id)
    {
        // dd($pan_id);
        $pan_details = GocUserPanDetails::where('pan_id', Crypt::decryptString($pan_id))->first();
        // dd($pan_details);
        return view('frontend.pages.edit-pancard-details', compact('pan_details', 'pan_id'));
    }
    public function pan_details_submit_post(Request $goc)
    {
        // dd($goc->panCardNumber);
        if (request()->hasFile('uploadPAN')) {
            $file      = $goc->file('uploadPAN');
            $ext       = $file->getClientOriginalExtension();
            $filename  = $file->getClientOriginalName();
            $pan_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
            $file->move(public_path('assets/pancard_image'), $pan_image);
            $thumb = Image::make(public_path('assets/pancard_image') . "/" . $pan_image)->resize(200, 100, function ($constraint) {
                $constraint->aspectRatio();
            });
            $thumb->save(public_path('assets/pancard_image_thumbnails') . "/" . $pan_image);
        }
        $add_pancard = GocUserPanDetails::create([
            'u_id'            => Auth::user()->u_id,
            'role_id'         => Auth::user()->role_id,
            'module_id'       => Auth::user()->module_id,
            'pan_card_number' => $goc->panCardNumber,
            'pan_full_name'   => $goc->fullName,
            'pan_image'       => $pan_image,
            'pan_date'        => today_date(),
            'pan_time'        => today_time(),
            'pan_ip'          => get_client_ip(),
            'pan_browser'     => get_client_browser(),

        ]);
        $add_logs = GocActivityLogs::create([
            'u_id'           => Auth::user()->u_id,
            'role_id'        => Auth::user()->role_id,
            'module_id'      => Auth::user()->module_id,
            'user_name'      => Auth::user()->name,
            'activity_type'  => 'Pan Added',
            'activity_notes' => "Pan has been Added",
            'id'             => $add_pancard->pan_id,
            'id_source'      => 'User Pan',
            'date'           => today_date(),
            'time'           => today_time(),
            'ip'             => get_client_ip(),
            'browser'        => get_client_browser(),
        ]);
        if ($add_pancard) {
            return response()->json([
                'status' => 200,
            ]);
        } else {
            return response()->json([
                'status' => 400,
            ]);
        }
    }
    public function edit_pan_details_submit_post(Request $goc)
    {
        // dd($goc);
        $pan_card_details = GocUserPanDetails::where('pan_id', Crypt::decryptString($goc->edit_pan_id))->first();
        // dd($pan_card_details->pan_image);
        if (request()->hasFile('uploadPAN')) {
            $file      = $goc->file('uploadPAN');
            $ext       = $file->getClientOriginalExtension();
            $filename  = $file->getClientOriginalName();
            $pan_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
            $file->move(public_path('assets/pancard_image'), $pan_image);
            $thumb = Image::make(public_path('assets/pancard_image') . "/" . $pan_image)->resize(200, 100, function ($constraint) {
                $constraint->aspectRatio();
            });
            $thumb->save(public_path('assets/pancard_image_thumbnails') . "/" . $pan_image);
        } else {
            $pan_image = $pan_card_details->pan_image;
        }
        $update_pan_card_details = GocUserPanDetails::where('pan_id', Crypt::decryptString($goc->edit_pan_id))->update([
            'pan_card_number' => $goc->panCardNumber,
            'pan_full_name'   => $goc->fullName,
            'pan_image'       => $pan_image,
        ]);
        $add_logs = GocActivityLogs::create([
            'u_id'           => Auth::user()->u_id,
            'role_id'        => Auth::user()->role_id,
            'module_id'      => Auth::user()->module_id,
            'user_name'      => Auth::user()->name,
            'activity_type'  => 'Pan Details Update',
            'activity_notes' => Auth::user()->name . "'s Pan details has been Updated.",
            'id'             => Crypt::decryptString($goc->edit_pan_id),
            'id_source'      => 'User Pan',
            'date'           => today_date(),
            'time'           => today_time(),
            'ip'             => get_client_ip(),
            'browser'        => get_client_browser(),
        ]);
        return response()->json([
            'status' => 200,
        ]);
    }
    public function delete_user_pancard_details_post(Request $goc)
    {
        // dd($goc);
        $pan_card_details = GocUserPanDetails::where('pan_id', Crypt::decryptString($goc->selected_cat_id))->first();
        // dd($pan_card_details);
        $user_name      = $pan_card_details->pan_full_name;
        $card_number    = $pan_card_details->pan_card_number;
        $delete_pancard = GocUserPanDetails::where('pan_id', Crypt::decryptString($goc->selected_cat_id))->delete();
        $add_logs       = GocActivityLogs::create([
            'u_id'           => Auth::user()->u_id,
            'role_id'        => Auth::user()->role_id,
            'module_id'      => Auth::user()->module_id,
            'user_name'      => Auth::user()->name,
            'activity_type'  => 'Pan Details Deleted',
            'activity_notes' => $card_number . "'s Pan details has been deleted.",
            'id'             => Crypt::decryptString($goc->selected_cat_id),
            'id_source'      => 'User Pan',
            'date'           => today_date(),
            'time'           => today_time(),
            'ip'             => get_client_ip(),
            'browser'        => get_client_browser(),
        ]);
        // return redirect()->to(route('user_pan_details',['success' => 'deleted']))->with('success', 'deleted');
        if ($delete_pancard) {
            return response()->json([
                'status' => 200,
            ]);
        } else {
            return response()->json([
                'status' => 400,
            ]);
        }
    }
    public function user_giftcard()
    {
        return view('frontend.pages.user-giftcard');
    }
    public function user_upiDetails()
    {
        $allDetails = GocSavedUPI::where('u_id', Auth::user()->u_id)->orderby('upi_id', 'DESC')->get();
        return view('frontend.pages.user-upi-details', compact('allDetails'));
    }
    public function deleteUpiDetails(Request $goc)
    {
        // dd($goc);
        $deleteData = GocSavedUPI::where('upi_id', $goc->upi_payUpi_id)->select('upi_payUpi_id')->first();
        // dd($deleteData);
        $add_logs = GocActivityLogs::create([
            'u_id'           => Auth::user()->u_id,
            'role_id'        => Auth::user()->role_id,
            'module_id'      => Auth::user()->module_id,
            'user_name'      => Auth::user()->name,
            'activity_type'  => 'UPI Id Deleted',
            'activity_notes' => $deleteData->upi_payUpi_id . " upi id has been deleted.",
            'id'             => $goc->upi_payUpi_id,
            'id_source'      => 'UPI Id',
            'date'           => today_date(),
            'time'           => today_time(),
            'ip'             => get_client_ip(),
            'browser'        => get_client_browser(),
        ]);
        $delete_upiId = GocSavedUPI::where("upi_id", $goc->upi_payUpi_id)->delete();
        // dd($delete_upiId);
        // return redirect()->to(route('user_upiDetails', ['success'=>'deleted']))->with('success', 'UPI Id deleted');
        return response()->json(['success' => true, 'message' => 'UPI deleted successfully.']);
    }
    public function user_savedCards()
    {
        $cards = GocSavedCard::where('u_id', Auth::user()->u_id)->orderby('card_id', 'DESC')->get();
        return view('frontend.pages.user-savedCard', compact('cards'));
    }
    public function retrive_SavedCard_Data(Request $goc)
    {
        // dd($goc);
        // $id =  Crypt::decryptString($goc->id);
        $cardData = GocSavedCard::where('card_id', Crypt::decryptString($goc->id))->first();
        // dd($cardData);
        return response()->json(['data' => $cardData]);
    }
    public function edit_saved_card(Request $goc)
    {
        dd($goc);
    }
    public function delete_saved_card(Request $goc)
    {
        // dd($goc);
        $card     = GocSavedCard::where('card_id', Crypt::decryptString($goc->id))->first();
        $userName = User::where('u_id', $card->u_id)->first();
        // dd($userName->name);
        $add_logs = GocActivityLogs::create([
            'u_id'           => Auth::user()->u_id,
            'role_id'        => Auth::user()->role_id,
            'module_id'      => Auth::user()->module_id,
            'user_name'      => Auth::user()->name,
            'activity_type'  => 'Saved Card Deleted',
            'activity_notes' => $userName->name . "'s saved card has been deleted.",
            'id'             => Crypt::decryptString($goc->id),
            'id_source'      => 'Saved Card',
            'date'           => today_date(),
            'time'           => today_time(),
            'ip'             => get_client_ip(),
            'browser'        => get_client_browser(),
        ]);
        $delete_savedcard = GocSavedCard::where("card_id", Crypt::decryptString($goc->id))->delete();
        return response()->json(['success' => true, 'message' => 'Saved Card deleted successfully.']);
    }
    public function user_myCoupon()
    {
        $nowDateTime      = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
        $availableCoupons = GocCoupon::whereRaw('STR_TO_DATE(coupon_publish_date , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
            ->whereRaw('STR_TO_DATE(coupon_validity , "%d %b %Y %H:%i") >= ?', [$nowDateTime->format('Y-m-d H:i:s')])
            ->orderby('coupon_id', 'DESC')
            ->paginate(20);

        // Upcoming coupons: Not yet published
        $upcomingCoupons = GocCoupon::whereRaw('STR_TO_DATE(coupon_publish_date , "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])
            ->orderby('coupon_id', 'DESC')
            ->paginate(20);

        // Expired coupons: Published but past validity
        $expiredCoupons = GocCoupon::whereRaw('STR_TO_DATE(coupon_validity , "%d %b %Y %H:%i") < ?', [$nowDateTime->format('Y-m-d H:i:s')])
            ->orderby('coupon_id', 'DESC')
            ->paginate(10);

        return view('frontend.pages.user-my-coupons', compact('availableCoupons', 'upcomingCoupons', 'expiredCoupons'));
    }
    public function user_review_rating()
    {
        // $data = GocOrder::where('u_id',Auth::user()->u_id)->get(['product_id']);
        $orders = GocOrder::where('u_id', Auth::user()->u_id)
            ->with(['review' => function ($query) {
                $query->where('u_id', Auth::user()->u_id);
            }])->orderBy('order_id', 'DESC')
            ->get();
        // dd($orders);
        $ordersWithReviews = $orders->filter(function ($order) {
            return ! is_null($order->review);
        });
        // dd($ordersWithReviews);
        $ordersWithoutReviews = $orders->filter(function ($order) {
            return is_null($order->review);
        });
        return view('frontend.pages.user-review-rating2', compact('ordersWithReviews', 'ordersWithoutReviews'));
    }
    public function user_review_rating2($product_id = null)
    {
        // dd($product_id);
        $productD = GocProduct::where('product_id', Crypt::decryptString($product_id))->first(['product_id', 'prod_name', 'product_slug']);
        return view('frontend.pages.user-review-rating', compact('productD'));
    }
    public function edit_user_review_rating2($product_id = null, $review_id = null)
    {
        // dd($review_id);
        $productD   = GocProduct::where('product_id', Crypt::decryptString($product_id))->first(['product_id', 'prod_name', 'product_slug']);
        $reviewData = GocReviewAndRatings::where('r_id', Crypt::decryptString($review_id))->first();
        return view('frontend.pages.edit-user-review-rating', compact('productD', 'reviewData'));
    }
    public function edit_user_review_rating2_post(Request $goc)
    {
        // dd($goc);
        // dd(request()->hasFile('media'));
        $review_id  = $goc->review_id;
        $product_id = $goc->product_id;
        $all_media  = GocReviewAndRatingGallery::where('rimg_r_id', $review_id)->get();
        // dd($all_media);
        $edit_review = GocReviewAndRatings::where('r_id', $review_id)->update([
            'u_id'      => Auth::user()->u_id,
            'role_id'   => Auth::user()->role_id,
            'module_id' => Auth::user()->module_id,
            'prod_id'   => $product_id,
            'r_title'   => $goc->review_title,
            'r_msg'     => $goc->review_description,
            'r_rating'  => $goc->star_rating,
            'r_ip'      => get_client_ip(),
            'r_browser' => get_client_browser(),
        ]);
        if ($goc->input('existing_media')) {
            $existing_media            = $goc->input('existing_media', []);
            $existing_media_collection = collect($existing_media);
            foreach ($all_media as $media) {
                if (! $existing_media_collection->contains($media->rimg_media)) {
                    $media->delete();
                }
            }
        } else {
            foreach ($all_media as $media) {
                $media->delete();
            }
        }
        if (request()->hasFile('media')) {
            $mediaFiles = [];
            foreach ($goc->file('media') as $file) {
                $ext        = $file->getClientOriginalExtension();
                $filename   = $file->getClientOriginalName();
                $uniqueName = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                $fileType   = $this->getFileType($file);
                if ($fileType == 'image') {
                    $file->move(public_path('assets/review_image'), $uniqueName);
                    $thumb = Image::make(public_path('assets/review_image') . "/" . $uniqueName)->resize(200, 100, function ($constraint) {
                        $constraint->aspectRatio();
                    });
                    $thumb->save(public_path('assets/review_image_thumbnails') . "/" . $uniqueName);
                } elseif ($fileType == 'video') {
                    $file->move(public_path('assets/review_image'), $uniqueName);
                }
                $mediaFiles[] = [
                    'filename' => $uniqueName,
                    'type'     => $fileType,
                ];
                $add_reviewrating_gallery = GocReviewAndRatingGallery::create([
                    'rimg_r_id'    => $review_id,
                    'rimg_type'    => $fileType,
                    'rimg_media'   => $uniqueName,
                    'rimg_date'    => today_date(),
                    'rimg_time'    => today_time(),
                    'rimg_ip'      => get_client_ip(),
                    'rimg_browser' => get_client_browser(),
                ]);
            }
        }
        // if ($edit_review) {
        $add_logs = GocActivityLogs::create([
            'u_id'           => Auth::user()->u_id,
            'role_id'        => Auth::user()->role_id,
            'module_id'      => Auth::user()->module_id,
            'user_name'      => Auth::user()->name,
            'activity_type'  => 'Review Update',
            'activity_notes' => "Product Review has been Updated.",
            'id'             => $goc->review_id,
            'id_source'      => 'Product Review',
            'date'           => today_date(),
            'time'           => today_time(),
            'ip'             => get_client_ip(),
            'browser'        => get_client_browser(),
        ]);
        return response()->json([
            'status' => 200,
        ]);
        // } else {
        //     return response()->json([
        //         'status' => 400,
        //         'error' => $edit_review,
        //     ]);
        // }
    }
    public function delete_user_review_post(Request $goc)
    {
        // dd($goc);
        $review_id     = Crypt::decryptString($goc->selected_cat_id);
        $delete_review = GocReviewAndRatings::where('r_id', $review_id)->first();
        // dd($delete_review);
        $delete_text  = $delete_review->r_title;
        $review_title = substr($delete_text, 0, 25);
        $add_logs     = GocActivityLogs::create([
            'u_id'           => Auth::user()->u_id,
            'role_id'        => Auth::user()->role_id,
            'module_id'      => Auth::user()->module_id,
            'user_name'      => Auth::user()->name,
            'activity_type'  => 'Review Deleted',
            'activity_notes' => ucwords($review_title) . "Review has been deleted.",
            'id'             => $review_id,
            'id_source'      => 'Product Review',
            'date'           => today_date(),
            'time'           => today_time(),
            'ip'             => get_client_ip(),
            'browser'        => get_client_browser(),
        ]);
        $delete_Review         = GocReviewAndRatings::where('r_id', $review_id)->delete();
        $delete_review_gallery = GocReviewAndRatingGallery::where('rimg_r_id', $review_id)->delete();
        return redirect()->to(route('user_review_rating', ['success' => 'deleted']))->with('success', 'Review Deleted');
    }
    public function review_added(Request $goc)
    {
        // dd($goc);
        $add_review = GocReviewAndRatings::create([
            'u_id'          => Auth::user()->u_id,
            'role_id'       => Auth::user()->role_id,
            'module_id'     => Auth::user()->module_id,
            'prod_id'       => $goc->product_id,
            'r_title'       => $goc->review_title ? $goc->review_title : null,
            'r_msg'         => $goc->review_description,
            'r_rating'      => $goc->star_rating,
            'r_date'        => today_date(),
            'r_time'        => today_time(),
            'r_update_date' => today_date(),
            'r_update_time' => today_time(),
            'r_ip'          => get_client_ip(),
            'r_browser'     => get_client_browser(),
        ]);
        if (request()->hasFile('media')) {
            $mediaFiles = [];
            foreach ($goc->file('media') as $file) {
                $ext        = $file->getClientOriginalExtension();
                $filename   = $file->getClientOriginalName();
                $uniqueName = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                $fileType   = $this->getFileType($file);
                if ($fileType == 'image') {
                    $file->move(public_path('assets/review_image'), $uniqueName);
                    $thumb = Image::make(public_path('assets/review_image') . "/" . $uniqueName)->resize(200, 100, function ($constraint) {
                        $constraint->aspectRatio();
                    });
                    $thumb->save(public_path('assets/review_image_thumbnails') . "/" . $uniqueName);
                } elseif ($fileType == 'video') {
                    $file->move(public_path('assets/review_image'), $uniqueName);
                }
                $mediaFiles[] = [
                    'filename' => $uniqueName,
                    'type'     => $fileType,
                ];
                $add_reviewrating_gallery = GocReviewAndRatingGallery::create([
                    'rimg_r_id'    => $add_review->r_id,
                    'rimg_type'    => $fileType,
                    'rimg_media'   => $uniqueName,
                    'rimg_date'    => today_date(),
                    'rimg_time'    => today_time(),
                    'rimg_ip'      => get_client_ip(),
                    'rimg_browser' => get_client_browser(),
                ]);
            }
        }
        if ($add_review) {
            $add_logs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Review Added',
                'activity_notes' => "Product Review has been Uploaded.",
                'id'             => $add_review->r_id,
                'id_source'      => 'Product Review',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            return response()->json([
                'status' => 200,
            ]);
        } else {
            return response()->json([
                'status' => 400,
            ]);
        }
    }
    public function resource_review_added(Request $goc)
    {
        // dd($goc);
        $add_review = GocResourceReviewAndRating::create([
            'u_id'          => Auth::user()->u_id,
            'role_id'       => Auth::user()->role_id,
            'module_id'     => Auth::user()->module_id,
            'res_id'        => $goc->res_id,
            'r_title'       => $goc->review_title ? $goc->review_title : null,
            'r_msg'         => $goc->review_description ? $goc->review_description : null,
            'r_rating'      => $goc->star_rating,
            'r_date'        => today_date(),
            'r_time'        => today_time(),
            'r_update_date' => today_date(),
            'r_update_time' => today_time(),
            'r_ip'          => get_client_ip(),
            'r_browser'     => get_client_browser(),
        ]);
        if ($add_review) {
            $add_logs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Resource Review Added',
                'activity_notes' => "Resource Review has been Uploaded.",
                'id'             => $add_review->r_id,
                'id_source'      => 'Resource Review',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            $add_res_logs = GocResourcesActivitylogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Resource Review Added',
                'activity_notes' => "Resource Review has been Uploaded.",
                'id'             => $add_review->r_id,
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            return response()->json([
                'status' => 200,
            ]);
        } else {
            return response()->json([
                'status' => 400,
            ]);
        }
    }
    public function review_edited_post(Request $goc)
    {
        // dd($goc);
        $existingImage = GocReviewAndRatingGallery::where('rimg_r_id', $goc->review_id)->get();
        foreach ($existingImage as $image) {
            // dd($image->rimg_media);
            $imagePath     = public_path('assets/review_image') . '/' . $image->rimg_media;
            $thumbnailPath = public_path('assets/review_image_thumbnails') . '/' . $image->rimg_media;
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
            if (file_exists($thumbnailPath)) {
                unlink($thumbnailPath);
            }
            $image->delete();
        }
        $update_review = GocReviewAndRatings::where('r_id', $goc->review_id)->update([
            'u_id'          => Auth::user()->u_id,
            'role_id'       => Auth::user()->role_id,
            'module_id'     => Auth::user()->module_id,
            'prod_id'       => $goc->product_id,
            'r_title'       => $goc->review_title ? $goc->review_title : null,
            'r_msg'         => $goc->review_description ? $goc->review_description : null,
            'r_rating'      => $goc->star_rating1,
            'r_update_date' => today_date(),
            'r_update_time' => today_time(),
            'r_ip'          => get_client_ip(),
            'r_browser'     => get_client_browser(),
        ]);
        if (request()->hasFile('Emedia')) {
            $mediaFiles = [];
            foreach ($goc->file('Emedia') as $file) {
                $ext        = $file->getClientOriginalExtension();
                $filename   = $file->getClientOriginalName();
                $uniqueName = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                $fileType   = $this->getFileType($file);
                if ($fileType == 'image') {
                    $file->move(public_path('assets/review_image'), $uniqueName);
                    $thumb = Image::make(public_path('assets/review_image') . "/" . $uniqueName)->resize(200, 100, function ($constraint) {
                        $constraint->aspectRatio();
                    });
                    $thumb->save(public_path('assets/review_image_thumbnails') . "/" . $uniqueName);
                } elseif ($fileType == 'video') {
                    $file->move(public_path('assets/review_image'), $uniqueName);
                }
                $mediaFiles[] = [
                    'filename' => $uniqueName,
                    'type'     => $fileType,
                ];
                $add_reviewrating_gallery = GocReviewAndRatingGallery::create([
                    'rimg_r_id'    => $goc->review_id,
                    'rimg_type'    => $fileType,
                    'rimg_media'   => $uniqueName,
                    'rimg_date'    => today_date(),
                    'rimg_time'    => today_time(),
                    'rimg_ip'      => get_client_ip(),
                    'rimg_browser' => get_client_browser(),
                ]);
            }
        }
        if ($update_review) {
            $add_logs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Review Updated',
                'activity_notes' => "Product Review has been updated.",
                'id'             => $goc->review_id,
                'id_source'      => 'Product Review',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            return response()->json([
                'status' => 200,
            ]);
        } else {
            return response()->json([
                'status' => 400,
            ]);
        }
    }
    public function get_rating_section(Request $goc)
    {
        $resource = GocResource::find($goc->res_id);
        return response()->json([
            'html' => view('frontend.Partials.resource_rating_section', compact('resource'))->render(),
        ]);
    }
    public function resource_review_edited_post(Request $goc)
    {
        // dd($goc);
        $update_review = GocResourceReviewAndRating::where('r_id', $goc->review_id)->update([
            'u_id'          => Auth::user()->u_id,
            'role_id'       => Auth::user()->role_id,
            'module_id'     => Auth::user()->module_id,
            'res_id'        => $goc->res_id,
            'r_title'       => $goc->review_title ? $goc->review_title : null,
            'r_msg'         => $goc->review_description ? $goc->review_description : null,
            'r_rating'      => $goc->star_rating1,
            'r_update_date' => today_date(),
            'r_update_time' => today_time(),
            'r_ip'          => get_client_ip(),
            'r_browser'     => get_client_browser(),
        ]);
        if ($update_review) {
            $add_logs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Resource Review Updated',
                'activity_notes' => "Resource Review has been updated.",
                'id'             => $goc->review_id,
                'id_source'      => 'Resource Review',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            $add_res_logs = GocResourcesActivitylogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Resource Review Updated',
                'activity_notes' => "Resource Review has been updated.",
                'id'             => $goc->review_id,
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            return response()->json([
                'status' => 200,
            ]);
        } else {
            return response()->json([
                'status' => 400,
            ]);
        }
    }
    public function product_question_post(Request $goc)
    {
        // dd($goc);
        $addQuestion = GocProductQuestion::create([
            'u_id'        => Auth::user()->u_id,
            'role_id'     => Auth::user()->role_id,
            'module_id'   => Auth::user()->module_id,
            'prod_id'     => $goc->product_id,
            'q_msg'       => $goc->searchText,
            'create_date' => today_date(),
            'create_time' => today_time(),
            'update_date' => today_date(),
            'update_time' => today_time(),
            'ip'          => get_client_ip(),
            'browser'     => get_client_browser(),
        ]);
        $add_logs = GocActivityLogs::create([
            'u_id'           => Auth::user()->u_id,
            'role_id'        => Auth::user()->role_id,
            'module_id'      => Auth::user()->module_id,
            'user_name'      => Auth::user()->name,
            'activity_type'  => 'Questionnary added',
            'activity_notes' => "Product Questionnary has been added.",
            'id'             => $goc->review_id,
            'id_source'      => 'Product questions',
            'date'           => today_date(),
            'time'           => today_time(),
            'ip'             => get_client_ip(),
            'browser'        => get_client_browser(),
        ]);
        if ($addQuestion && $add_logs) {
            return response()->json([
                'status' => 200,
            ]);
        } else {
            return response()->json([
                'status' => 400,
            ]);
        }
    }
    public function user_answer_question_post(Request $goc)
    {
        // dd($goc);
        $add_ans = GocProductQuestionAnswer::create([
            'u_id'        => Auth::user()->u_id,
            'role_id'     => Auth::user()->role_id,
            'module_id'   => Auth::user()->module_id,
            'prod_id'     => $goc->product_id,
            'q_id'        => $goc->q_id,
            'ans_msg'     => $goc->ans_msg,
            'create_date' => today_date(),
            'create_time' => today_time(),
            'update_date' => today_date(),
            'update_time' => today_time(),
            'ip'          => get_client_ip(),
            'browser'     => get_client_browser(),
        ]);
        $add_logs = GocActivityLogs::create([
            'u_id'           => Auth::user()->u_id,
            'role_id'        => Auth::user()->role_id,
            'module_id'      => Auth::user()->module_id,
            'user_name'      => Auth::user()->name,
            'activity_type'  => 'Question Answer Added',
            'activity_notes' => ucwords(substr($goc->ans_msg, 0, 30)) . " Answer is added.",
            'id'             => $goc->q_id,
            'id_source'      => 'Question Answer',
            'date'           => today_date(),
            'time'           => today_time(),
            'ip'             => get_client_ip(),
            'browser'        => get_client_browser(),
        ]);
        if ($add_ans && $add_logs) {
            return response()->json([
                'status' => 200,
            ]);
        } else {
            return response()->json([
                'status' => 400,
            ]);
        }
    }
    private function getFileType($file)
    {
        $mimeType = $file->getMimeType();
        if (strstr($mimeType, "video/")) {
            return 'video';
        } elseif (strstr($mimeType, "image/")) {
            return 'image';
        }
        return 'unknown';
    }
    public function user_notification()
    {
        // $notf = GocNotification::orderBy('notf_id', 'DESC')->paginate(15);
        $notf = GocNotification::orderBy('notf_resend_date', 'DESC')
            ->orderBy('notf_resend_time', 'DESC')->paginate(15);
        return view('frontend.pages.user-notification', compact('notf'));
    }
    public function user_stories()
    {
        $userStory = GocStories::where('u_id', Auth::user()->u_id)->get();
        return view('frontend.pages.user-stories', compact('userStory'));
    }
    public function user_add_stories()
    {
        $userStory = GocStories::where('u_id', Auth::user()->u_id)->count();
        if ($userStory === 0) {
            return view('frontend.pages.user-add-stories');
        } else {
            return redirect()->route('user_stories');
        }
    }
    public function user_delete_stories_post(Request $goc)
    {
        $story = GocStories::where('stories_id', $goc->storiesId)->first();
        // dd($story['story_title']);
        $truncated_story_name = substr($story['story_title'], 0, 20);
        $add_history          = GocStoriesHistory::create([
            'u_id'           => Auth::user()->u_id,
            'role_id'        => Auth::user()->role_id,
            'module_id'      => Auth::user()->module_id,
            'user_name'      => Auth::user()->name,
            'activity_type'  => 'User Story Deleted',
            'activity_notes' => $truncated_story_name . ' story has been deleted.',
            'id'             => $goc->storiesId,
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
            'activity_type'  => 'User Story Deleted',
            'activity_notes' => $truncated_story_name . "story has been deleted",
            'id'             => $goc->storiesId,
            'id_source'      => 'User Story',
            'date'           => today_date(),
            'time'           => today_time(),
            'ip'             => get_client_ip(),
            'browser'        => get_client_browser(),
        ]);
        $action = $story->delete();
        if ($action) {
            return response()->json([
                'status'  => 200,
                'message' => "Deleted Successfully",
            ]);
        } else {
            return response()->json([
                'status'  => 400,
                'message' => "Deleted Action Failed",
            ]);
        }
    }
    public function user_myWishlist()
    {
        $allList = GocWishList::where('u_id', Auth::user()->u_id)->orderBy('id', 'DESC')->get();
        return view('frontend.pages.user-my-wishlist', compact('allList'));
    }
    public function delete_wishlist_product_post(request $goc)
    {
        // dd($goc);
        $delete_cat_id = explode(",", $goc->selected_prod_id);
        foreach ($delete_cat_id as $delete_prod) {
            $get_product_name = GocProduct::where('product_id', $delete_prod)->select('prod_name')->first();
            $add_logs         = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Wishlist Product Deleted',
                'activity_notes' => ucwords($get_product_name->prod_name) . " product has been deleted From Wishlist List.",
                'id'             => $delete_prod,
                'id_source'      => 'wishlist',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            $delete_product = GocWishList::where('product_id', $delete_prod)->delete();
        }
        if ($add_logs) {
            // return view('frontend.pages.user-my-wishlist');
            return response()->json([
                'status' => 200,
            ]);
        } else {
            return response()->json([
                'status' => 400,
            ]);
        }
    }
    public function user_comment()
    {
        $userCmt = GocBlogComment::where('u_id', Auth::user()->u_id)->orderBy('cmt_id', 'DESC')->paginate(10);
        return view('frontend.pages.user-my-comment', compact('userCmt'));
    }
    public function user_article()
    {
        $userBlog = GocBlog::where('blog_author_id', Auth::user()->u_id)->orderBy('blog_id', 'DESC')->paginate(10);
        return view('frontend.pages.user-my-article', compact('userBlog'));
    }
    public function edit_user_stories($story_id)
    {
        $userStory = GocStories::where('stories_id', Crypt::decryptString($story_id))->first();
        return view('frontend.pages.user-edit-stories', compact('userStory'));
    }
    public function user_add_article()
    {
        return view('frontend.pages.user-add-article');
    }
    public function user_add_stories_post(Request $goc)
    {
        // dd($goc->file('story_image'));
        $story_image = "";
        $ext         = "null";
        if (request()->hasFile('story_image')) {
            $file        = $goc->file('story_image');
            $ext         = $file->getClientOriginalExtension();
            $filename    = $file->getClientOriginalName();
            $story_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
            $file->move(public_path('assets/story_image'), $story_image);
            $thumb = Image::make(public_path('assets/story_image') . "/" . $story_image)->resize(200, 100, function ($constraint) {
                $constraint->aspectRatio();
            });
            $thumb->save(public_path('assets/story_image_thumbnails') . "/" . $story_image);
        }
        $add_user_stories = GocStories::create([
            'u_id'              => Auth::user()->u_id,
            'role_id'           => Auth::user()->role_id,
            'module_id'         => Auth::user()->module_id,
            'story_title'       => $goc->story_title,
            'story_slug'        => $goc->story_slug,
            'story_description' => $goc->story_description,
            'story_thumbnail'   => $story_image,
            'image_type'        => $ext,
            'story_publish'     => 'Yes',
            'story_review'      => 'Pending',
            'create_date'       => today_date(),
            'create_time'       => today_time(),
            'update_date'       => today_date(),
            'update_time'       => today_time(),
            'ip'                => get_client_ip(),
            'browser'           => get_client_browser(),
        ]);
        $truncated_story_name = substr($goc->story_title, 0, 20);
        $add_history          = GocStoriesHistory::create([
            'u_id'           => Auth::user()->u_id,
            'role_id'        => Auth::user()->role_id,
            'module_id'      => Auth::user()->module_id,
            'user_name'      => Auth::user()->name,
            'activity_type'  => 'User Story Added',
            'activity_notes' => $truncated_story_name . ' story has been created.',
            'id'             => $add_user_stories->stories_id,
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
            'activity_type'  => 'User Story Added',
            'activity_notes' => $truncated_story_name . "story has been created",
            'id'             => $add_user_stories->stories_id,
            'id_source'      => 'User Story',
            'date'           => today_date(),
            'time'           => today_time(),
            'ip'             => get_client_ip(),
            'browser'        => get_client_browser(),
        ]);
        if ($add_user_stories && $add_history && $add_logs) {
            return response()->json([
                'status' => 200,
            ]);
        } else {
            return response()->json([
                'status' => 400,
            ]);
        }
    }
    public function user_update_stories_publish_post(Request $goc)
    {
        // dd($goc);
        if ($goc->status === 'No') {
            $status = 'No';
        } else {
            $status = 'Yes';
        }
        $data                   = GocStories::where('stories_id', $goc->storiesId)->get(['story_title', 'story_review']);
        $review                 = $data[0]['story_review'];
        $story_title            = $data[0]['story_title'];
        $update_stories_publish = GocStories::where('stories_id', $goc->storiesId)->update([
            'story_publish' => $status,
            'story_review'  => $review,
            'update_date'   => today_date(),
            'update_time'   => today_time(),
            'ip'            => get_client_ip(),
            'browser'       => get_client_browser(),
        ]);
        $truncated_story_name = substr($story_title, 0, 20);
        $add_history          = GocStoriesHistory::create([
            'u_id'           => Auth::user()->u_id,
            'role_id'        => Auth::user()->role_id,
            'module_id'      => Auth::user()->module_id,
            'user_name'      => Auth::user()->name,
            'activity_type'  => 'User Story Publication Successfully Updated',
            'activity_notes' => $truncated_story_name . ' story has been modified successfully.',
            'id'             => $goc->storiesId,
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
            'activity_type'  => 'User Story Publication Successfully Updated',
            'activity_notes' => $truncated_story_name . "story has been modified successfully",
            'id'             => $goc->storiesId,
            'id_source'      => 'User Story',
            'date'           => today_date(),
            'time'           => today_time(),
            'ip'             => get_client_ip(),
            'browser'        => get_client_browser(),
        ]);
        return response()->json([
            'status'  => 200,
            'message' => 'story publication successfully updated.',
        ]);
    }
    public function get_helpful_data_count(Request $goc)
    {
        // dd($goc);
        $totalCount = GocHelpful::where('hf_msg_source', $goc->source)
            ->where('hf_msg_id', $goc->id)->count();
        $yesCount = GocHelpful::where('hf_msg_source', $goc->source)
            ->where('hf_msg_id', $goc->id)->where('hf_msg_rsponse', 'Yes')->count();
        // dd($totalCount);
        return response()->json([
            'totalCount' => $totalCount,
            'yesCount'   => $yesCount,
        ]);
    }
    public function manage_gloassary()
    {
        return view('pages.Gloassary.manage_gloassary');
    }
    public function user_edit_stories_post(Request $goc)
    {
        // dd($goc);
        // image_upload
        $story_image   = "";
        $ext           = "null";
        $get_story     = GocStories::where('stories_id', Crypt::decryptString($goc->story_id))->first();
        $story_publish = $get_story->story_publish;
        // dd($get_story);
        $create_date = $get_story->create_date;
        $create_time = $get_story->create_time;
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
            $story_image = $get_story->story_thumbnail;
            $ext         = $get_story->image_type;
        }
        $update_story = GocStories::where('stories_id', Crypt::decryptString($goc->story_id))->update([
            'u_id'              => Auth::user()->u_id,
            'role_id'           => Auth::user()->role_id,
            'module_id'         => Auth::user()->module_id,
            'story_title'       => $goc->story_title,
            'story_slug'        => $goc->story_slug,
            'story_description' => $goc->story_description,
            'story_thumbnail'   => $story_image,
            'image_type'        => $ext,
            'story_publish'     => $story_publish,
            'story_review'      => 'Pending',
            'create_date'       => $create_date,
            'create_time'       => $create_time,
            'update_date'       => today_date(),
            'update_time'       => today_time(),
            'ip'                => get_client_ip(),
            'browser'           => get_client_browser(),
        ]);
        $truncated_story_name = substr($get_story->story_title, 0, 20);
        $add_history          = GocStoriesHistory::create([
            'u_id'           => Auth::user()->u_id,
            'role_id'        => Auth::user()->role_id,
            'module_id'      => Auth::user()->module_id,
            'user_name'      => Auth::user()->name,
            'activity_type'  => 'User Story Modified',
            'activity_notes' => $truncated_story_name . ' story has been modified.',
            'id'             => Crypt::decryptString($goc->story_id),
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
            'activity_type'  => 'User Story Modified',
            'activity_notes' => $truncated_story_name . "story has been modified",
            'id'             => Crypt::decryptString($goc->story_id),
            'id_source'      => 'User Story',
            'date'           => today_date(),
            'time'           => today_time(),
            'ip'             => get_client_ip(),
            'browser'        => get_client_browser(),
        ]);
        if ($update_story && $add_history && $add_logs) {
            return response()->json([
                'status' => 200,
            ]);
        } else {
            return response()->json([
                'status' => 400,
            ]);
        }
    }
    public function user_add_article_post(Request $goc)
    {
        // dd($goc);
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
        $addUserBlog = GocBlog::create([
            'blog_name'                   => ucwords($goc->article_title),
            'blog_slug'                   => strtolower($goc->article_slug),
            'blog_description'            => $goc->article_description,
            'blog_thumbnail'              => $blog_image,
            'image_type'                  => $ext ? $ext : 'null',
            'blog_author_id'              => Auth::user()->u_id,
            'image_source'                => $goc->img_source,
            'blog_reference_description'  => $goc->reference_description,
            'blog_disclaimer_description' => null,
            'blog_meta_title'             => null,
            'blog_meta_keywords'          => null,
            'blog_meta_description'       => null,
            'blog_allow_comments'         => 'No',
            'blog_approve_comments'       => 'No',
            'blog_status'                 => 'pending',
            'interest_id'                 => null,
            'category_id'                 => 0,
            'tags'                        => null,
            'header'                      => 0,
            'feature'                     => 0,
            'blogs_top_read'              => 'No',
            'blogs_publish_dt'            => $goc->blog_publish_date,
            'review'                      => 'No update',
            'date'                        => today_date(),
            'time'                        => today_time(),
            'blogs_update_date'           => today_date(),
            'blogs_update_time'           => today_time(),
            'ip'                          => get_client_ip(),
            'browser'                     => get_client_browser(),
        ]);
        $truncated_blog_name = substr($goc->blog_name, 0, 20);
        $add_logs            = GocActivityLogs::create([
            'u_id'           => Auth::user()->u_id,
            'role_id'        => Auth::user()->role_id,
            'module_id'      => Auth::user()->module_id,
            'user_name'      => Auth::user()->name,
            'activity_type'  => 'User Blog Added',
            'activity_notes' => $truncated_blog_name . "blog has been created",
            'id'             => $addUserBlog->blog_id,
            'id_source'      => 'User Blog',
            'date'           => today_date(),
            'time'           => today_time(),
            'ip'             => get_client_ip(),
            'browser'        => get_client_browser(),
        ]);
        $add_logs = GocBlogActivityLogs::create([
            'u_id'           => Auth::user()->u_id,
            'role_id'        => Auth::user()->role_id,
            'module_id'      => Auth::user()->module_id,
            'user_name'      => Auth::user()->name,
            'activity_type'  => 'User Blog Added',
            'activity_notes' => $truncated_blog_name . "blog has been created",
            'id'             => $addUserBlog->blog_id,
            'date'           => today_date(),
            'time'           => today_time(),
            'ip'             => get_client_ip(),
            'browser'        => get_client_browser(),
        ]);
        return response()->json([
            'status' => 200,
        ]);
    }
    public function bio_details_post(Request $goc)
    {
        // dd($goc);
        $goc->validate([
            // 'profile_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'short_desc' => 'required|string|max:255',
            'long_desc'  => 'required|string',
            // 'facebook_link' => 'required|url',
            // 'instagram_link' => 'required|url',
            // 'twitter_link' => 'required|url',
            // 'linkedin_link' => 'required|url',
            // 'youtube_link' => 'required|url',
            'gender'     => 'required|in:female,male,transgender,prefer_not_to_say,prefer not to say',
        ]);
        $bio_profile_image = "";
        if (request()->hasFile('profile_image')) {
            $file              = $goc->file('profile_image');
            $ext               = $file->getClientOriginalExtension();
            $filename          = $file->getClientOriginalName();
            $logo_basename     = basename($filename, "." . $ext);
            $bio_profile_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
            $file->move(public_path('assets/profile_image'), $bio_profile_image);
        }
        $user = User::where('u_id', Auth::user()->u_id)->update([
            'gender'        => $goc->gender,
            'profile_image' => $bio_profile_image,
        ]);
        $user_profile = UserProfile::where('user_id', Auth::user()->u_id)->update([
            'user_short_desc' => $goc->short_desc,
            'user_long_desc'  => $goc->long_desc,
            'facebook'        => $goc->facebook_link,
            'instagram'       => $goc->instagram_link,
            'twitter'         => $goc->twitter_link,
            'linkedin'        => $goc->linkedin_link,
            'youtube'         => $goc->youtube_link,
            'date'            => today_date(),
            'time'            => today_time(),
            'ip'              => get_client_ip(),
            'browser'         => get_client_browser(),
        ]);
        if ($user && $user_profile) {
            $add_logs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Bio added',
                'activity_notes' => "User Bio Updated",
                'id'             => Auth::user()->u_id,
                'id_source'      => 'User Profile',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            return response()->json([
                'status' => 200,
            ]);
        }
    }
    public function user_bio_update_post(Request $goc)
    {
        // dd($goc);
        $user_profile = UserProfile::where('user_id', Auth::user()->u_id)->update([
            'user_short_desc' => $goc->short_desc,
            'user_long_desc'  => $goc->long_desc,
            'facebook'        => $goc->facebook_link ? $goc->facebook_link : null,
            'instagram'       => $goc->instagram_link ? $goc->instagram_link : null,
            'twitter'         => $goc->twitter_link ? $goc->twitter_link : null,
            'linkedin'        => $goc->linkedin_link ? $goc->linkedin_link : null,
            'youtube'         => $goc->youtube_link ? $goc->youtube_link : null,
            'ip'              => get_client_ip(),
            'browser'         => get_client_browser(),
        ]);
        if ($user_profile) {
            $add_logs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Bio Updated',
                'activity_notes' => "User Bio Updated",
                'id'             => Auth::user()->u_id,
                'id_source'      => 'User Profile',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            return response()->json([
                'status' => 200,
            ]);
        }
        return response()->json([
            'status' => 400,
        ]);
    }
    public function user_check_slug(Request $goc)
    {
        // dd($goc->input('slug'));
        // dd($goc);
        $slug         = $goc->input('slug');
        $existingSlug = GocBlog::where('blog_slug', $slug)->exists();
        return response()->json(['exists' => $existingSlug]);
    }
    public function user_story_check_slug(request $goc)
    {
        $slug         = $goc->input('slug');
        $existingSlug = GocStories::where('story_slug', $slug)->exists();
        return response()->json(['exists' => $existingSlug]);
    }
    public function fetch_userProfile_id(Request $goc)
    {
        // dd($goc);
        // $user= User::where('u_id',$goc->id)->first();
        $user = User::where('u_id', $goc->id)->get();
        // dd($user);
        return $user;
    }
    public function fetch_userBioProfile_id(Request $goc)
    {
        // dd($goc->query('id'));
        $details = UserProfile::where('user_id', $goc->query('id'))->get();
        // dd($details);
        return $details;
    }
    public function user_blog_cmt_post(Request $goc)
    {
        // dd($goc);
        $add_comment = GocBlogComment::create([
            'u_id'           => Auth::user()->u_id,
            'role_id'        => Auth::user()->role_id,
            'module_id'      => Auth::user()->module_id,
            'blog_id'        => $goc->blog_id,
            'parent_cmt_id'  => $goc->parent_cmt_id,
            'cmt_msg'        => $goc->blog_cmt,
            'cmt_visibility' => 'Show',
            'create_date'    => today_date(),
            'create_time'    => today_time(),
            'update_date'    => today_date(),
            'update_time'    => today_time(),
            'ip'             => get_client_ip(),
            'browser'        => get_client_browser(),
        ]);
        $add_logs_specific = GocBlogActivityLogs::create([
            'u_id'           => Auth::user()->u_id,
            'role_id'        => Auth::user()->role_id,
            'module_id'      => Auth::user()->module_id,
            'user_name'      => Auth::user()->name,
            'activity_type'  => 'Blog Comment Added',
            'activity_notes' => substr($goc->blog_cmt, 0, 15) . "Blog Comment Added.",
            'id'             => $goc->blog_id,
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
            'activity_type'  => 'Blog Comment Added',
            'activity_notes' => substr($goc->blog_cmt, 0, 15) . "Blog Comment Added.",
            'id'             => $add_comment->cmt_id,
            'id_source'      => 'Blog comment',
            'date'           => today_date(),
            'time'           => today_time(),
            'ip'             => get_client_ip(),
            'browser'        => get_client_browser(),
        ]);
        if ($add_comment && $add_logs_specific && $add_logs) {
            return response()->json([
                'status' => 200,
            ]);
        } else {
            return response()->json([
                'status' => 400,
            ]);
        }
    }
    public function gloassary_index()
    {
        return view('frontend.pages.gloassary');
    }
    public function ongoing_medication()
    {
        return view('frontend.pages.ongoingMedications');
    }
    public function activity_log()
    {
        return view('frontend.pages.daily-activities-log');
    }
    // public function critical_incident_reporting(){
    //     return view('frontend.pages.critical-incident-reporting');
    // }

    public function helpful_action_post(Request $goc)
    {
        if (Auth::check()) {
            // dd($goc);
            if ($goc->source === "blog comments") {
                $query = GocHelpful::where('u_id', Auth::user()->u_id)
                    ->where('hf_msg_source', $goc->source)
                    ->where('hf_msg_id', $goc->msg_id);
                $checkExist = $query->exists();
                // dd($checkExist);
                if ($checkExist) {
                    $update_helpful_action = $query->update([
                        'hf_msg_rsponse' => $goc->response,
                        'update_date'    => today_date(),
                        'update_time'    => today_time(),
                    ]);
                } else {
                    $helpful_action = GocHelpful::create([
                        'u_id'           => Auth::user()->u_id,
                        'role_id'        => Auth::user()->role_id,
                        'module_id'      => Auth::user()->module_id,
                        'hf_msg_id'      => $goc->msg_id,
                        'hf_msg_source'  => $goc->source,
                        'hf_msg_rsponse' => $goc->response,
                        'create_date'    => today_date(),
                        'create_time'    => today_time(),
                        'update_date'    => today_date(),
                        'update_time'    => today_time(),
                        'ip'             => get_client_ip(),
                        'browser'        => get_client_browser(),
                    ]);
                }
                return response()->json([
                    'status'  => 200,
                    'message' => "Helpful successfully Done",
                ]);
            } else if ($goc->source === "health forum comment") {
                // dd($goc);
                $query = GocHelpful::where('u_id', Auth::user()->u_id)
                    ->where('hf_msg_source', $goc->source)
                    ->where('hf_msg_id', $goc->msg_id);
                $checkExist = $query->exists();
                if ($checkExist) {
                    $update_helpful_action = $query->update([
                        'hf_msg_rsponse' => $goc->response,
                        'update_date'    => today_date(),
                        'update_time'    => today_time(),
                    ]);
                } else {
                    $helpful_action = GocHelpful::create([
                        'u_id'           => Auth::user()->u_id,
                        'role_id'        => Auth::user()->role_id,
                        'module_id'      => Auth::user()->module_id,
                        'hf_msg_id'      => $goc->msg_id,
                        'hf_msg_source'  => $goc->source,
                        'hf_msg_rsponse' => $goc->response,
                        'create_date'    => today_date(),
                        'create_time'    => today_time(),
                        'update_date'    => today_date(),
                        'update_time'    => today_time(),
                        'ip'             => get_client_ip(),
                        'browser'        => get_client_browser(),
                    ]);
                }
                return response()->json([
                    'status'  => 200,
                    'message' => "Helpful successfully Done",
                ]);
            } else {
            }
        } else {
            return response()->json([
                'status'  => 401,
                'message' => "User need to login Before This Action",
            ]);
        }
    }
    // public function retrive_cmt_data(Request $goc)
    // {
    //     // dd($goc->selectedData);
    //     if ($goc->selectedData == "allcmt") {
    //         $userCmt = GocBlogComment::with('blog')
    //             ->where('u_id', Auth::user()->u_id)
    //             ->orderBy('cmt_id', 'DESC')
    //             ->get();
    //         $myBlogComments = GocBlog::where('blog_author_id', Auth::user()->u_id)
    //             ->with('comment.blog')
    //             ->get()
    //             ->pluck('comment')
    //             ->flatten();
    //         $merged = $userCmt->merge($myBlogComments)->sortByDesc('cmt_id');
    //         //
    //         $page          = $goc->page ?? 1;
    //         $perPage       = 10;
    //         $offset        = ($page - 1) * $perPage;
    //         $allComments = new LengthAwarePaginator(
    //             $merged->slice($offset, $perPage)->values(),
    //             $merged->count(),
    //             $perPage,
    //             $page,
    //             ['path' => request()->url(), 'query' => request()->query()]
    //         );
    //         //
    //         // dd($allComments);
    //         $status         = "allCmt";
    //         $commentListing = view('frontend.Partials.knowledge_article_comment', compact('allComments', 'status'))->render();
    //         // dd($commentListing);
    //         return response()->json(['status' => 200, 'html' => $commentListing, 'message' => "view update successfully",
    //             'start'                           => 1,
    //             'end'                             => $allComments->count(),
    //             'total'                           => $allComments->total() ?? $allComments->count(),
    //         ]);

    //     } else if ($goc->selectedData == "cmtGiven") {
    //         $allComments = GocBlogComment::with('blog')
    //             ->where('u_id', Auth::user()->u_id)
    //             ->orderBy('cmt_id', 'DESC')
    //         // ->get();
    //             ->paginate(10);
    //         $status         = "cmtGiven";
    //         $commentListing = view('frontend.Partials.knowledge_article_comment', compact('allComments', 'status'))->render();
    //         return response()->json(['status' => 200, 'html' => $commentListing, 'message' => "view update successfully",
    //             'start'                           => 1,
    //             'end'                             => $allComments->count(),
    //             'total'                           => $allComments->total() ?? $allComments->count(),
    //         ]);
    //     } else if ($goc->selectedData == "cmtRecevied") {
    //         $myBlogComments = GocBlog::where('blog_author_id', Auth::user()->u_id)
    //             ->with('comment.blog')
    //             ->get()
    //             ->pluck('comment')
    //             ->flatten();
    //         $merged    = $myBlogComments->sortByDesc('cmt_id');
    //         //
    //         $page          = $goc->page ?? 1;
    //         $perPage       = 10;
    //         $offset        = ($page - 1) * $perPage;
    //         $allComments = new LengthAwarePaginator(
    //             $merged->slice($offset, $perPage)->values(),
    //             $merged->count(),
    //             $perPage,
    //             $page,
    //             ['path' => request()->url(), 'query' => request()->query()]
    //         );
    //         //
    //         $status         = "cmtRecevied";
    //         $commentListing = view('frontend.Partials.knowledge_article_comment', compact('allComments', 'status'))->render();
    //         return response()->json(['status' => 200, 'html' => $commentListing, 'message' => "view update successfully",
    //             'start'                           => 1,
    //             'end'                             => $allComments->count(),
    //             'total'                           => $allComments->total() ?? $allComments->count()]);
    //     }

    // }
    public function retrive_cmt_data(Request $goc)
    {
        $selectedData = $goc->selectedData;
        $userId       = Auth::user()->u_id;
        $perPage      = 10;
        $page         = $goc->page ?? 1;

        if ($selectedData === "allcmt") {
            // Given comments by user
            $givenComments = GocBlogComment::with('blog')
                ->where('u_id', $userId)
                ->get();

            // Received comments on user's blogs
            $receivedComments = GocBlog::where('blog_author_id', $userId)
                ->with('comment.blog')
                ->get()
                ->pluck('comment')
                ->flatten();

            // Merge and paginate manually
            $merged = $givenComments->merge($receivedComments)->sortByDesc('cmt_id')->values();

            $offset      = ($page - 1) * $perPage;
            $allComments = new LengthAwarePaginator(
                $merged->slice($offset, $perPage)->values(),
                $merged->count(),
                $perPage,
                $page,
                ['path' => request()->url(), 'query' => request()->query()]
            );

            $status = "allCmt";
        } else if ($selectedData === "cmtGiven") {
            $query       = GocBlogComment::with('blog')->where('u_id', $userId);
            $allComments = $query->orderByDesc('cmt_id')->paginate($perPage);
            $status      = "cmtGiven";
        } else if ($selectedData === "cmtRecevied") {
            $receivedComments = GocBlog::where('blog_author_id', $userId)
                ->with('comment.blog')
                ->get()
                ->pluck('comment')
                ->flatten()
                ->sortByDesc('cmt_id')
                ->values();

            $offset      = ($page - 1) * $perPage;
            $allComments = new LengthAwarePaginator(
                $receivedComments->slice($offset, $perPage)->values(),
                $receivedComments->count(),
                $perPage,
                $page,
                ['path' => request()->url(), 'query' => request()->query()]
            );

            $status = "cmtRecevied";
        }

        // Render blade partial
        $commentListing           = view('frontend.Partials.knowledge_article_comment', compact('allComments', 'status'))->render();
        $commentPaginationListing = view('frontend.Partials.knowledge_article_comment_pagination', compact('allComments', 'status'))->render();

        return response()->json([
            'status'     => 200,
            'html'       => $commentListing,
            'pagination' => $commentPaginationListing,
            'message'    => "view update successfully",
            'start'      => $allComments->firstItem() ?? 1,
            'end'        => $allComments->lastItem() ?? $allComments->count(),
            'total'      => $allComments->total() ?? $allComments->count(),
        ]);
    }

    public function retrive_endo_data(Request $goc)
    {
        $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
        // dd($goc->query()['selectedEndoData']);
        $userId  = Auth::user()->u_id;
        $perPage = 10;
        $page    = $goc->page ?? 1;
        // dd(Auth::user());
        if ($goc->query()['selectedEndoData'] == 'invitesEndo') {
            $category = GocProfessionalUser::where('u_id', Auth::user()->u_id)->first(['primary_category']);
            // dd(Auth::user()->u_id);
            $cat = $category['primary_category'];
            // dd(Auth::user()->designation);
            $endorsedBlogIds = GocBlogActivityLogs::where('u_id', $userId)
                ->where('activity_type', 'Blog Endrosed')
                ->pluck('id');
            $allEndo = GocBlog::whereRaw("FIND_IN_SET(?, endrosment_by)", [$category['primary_category']])
                ->whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->whereNotIn('review', ['No update'])->whereNotIn('blog_id', $endorsedBlogIds)->orderBy('blog_id', 'DESC')
                ->with(['blogCategory', 'author', 'latestEndorsers'])->get();
            // dd($allEndo);
            $offset  = ($page - 1) * $perPage;
            $allEndo = new LengthAwarePaginator(
                $allEndo->slice($offset, $perPage)->values(),
                $allEndo->count(),
                $perPage,
                $page,
                ['path' => request()->url(), 'query' => request()->query()]
            );
            $status = $goc->query()['selectedEndoData'];
        } else if ($goc->query()['selectedEndoData'] == "givenEndo") {
            $allEndo = GocBlogActivityLogs::where('u_id', $userId)->with(['getBlog.author', 'getBlog.latestEndorsers'])->where('activity_type', 'Blog Endrosed')->orderBy('blog_activity_log_id', 'DESC')->get();
            // dd($allEndo);
            $offset  = ($page - 1) * $perPage;
            $allEndo = new LengthAwarePaginator(
                $allEndo->slice($offset, $perPage)->values(),
                $allEndo->count(),
                $perPage,
                $page,
                ['path' => request()->url(), 'query' => request()->query()]
            );
            $status = $goc->query()['selectedEndoData'];
            // dd($allEndo);
        } else if ($goc->query()['selectedEndoData'] == "receivedEndo") {
            $userBlogIds = GocBlog::where('blog_author_id', $userId)
                ->pluck('blog_id');
            $endorsedByOthersBlogIds = GocBlogActivityLogs::whereIn('id', $userBlogIds)
                ->where('activity_type', 'Blog Endrosed')
                ->where('u_id', '!=', $userId) // ensure endorsed by others
                ->pluck('id');
            $allEndo = GocBlog::whereIn('blog_id', $endorsedByOthersBlogIds)
                ->whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->whereNotIn('review', ['No update'])
                ->orderBy('blog_id', 'DESC')
                ->with('latestEndorsers')
                ->get();
            $offset  = ($page - 1) * $perPage;
            $allEndo = new LengthAwarePaginator(
                $allEndo->slice($offset, $perPage)->values(),
                $allEndo->count(),
                $perPage,
                $page,
                ['path' => request()->url(), 'query' => request()->query()]
            );

            $status = $goc->query()['selectedEndoData'];

            // $allEndo = GocBlog::where('blog_author_id',$userId)->whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
            // ->whereNotIn('review', ['No update'])->orderBy('blog_id', 'DESC')->get();
            // $offset  = ($page - 1) * $perPage;
            // $allEndo = new LengthAwarePaginator(
            //     $allEndo->slice($offset, $perPage)->values(),
            //     $allEndo->count(),
            //     $perPage,
            //     $page,
            //     ['path' => request()->url(), 'query' => request()->query()]
            // );
            // $status = $goc->query()['selectedEndoData'];
        } else {
            dd("new selective data type");
        }
        $endoListing           = view('frontend.Partials.knowledge_article_endrosment_page', compact('allEndo', 'status'))->render();
        $endoPaginationListing = view('frontend.Partials.knowledge_article_endrosment_pagination', compact('allEndo', 'status'))->render();

        return response()->json([
            'status'     => 200,
            'html'       => $endoListing,
            'pagination' => $endoPaginationListing,
            'message'    => "endrosment view update successfully",
            'start'      => $allEndo->firstItem() ?? 1,
            'end'        => $allEndo->lastItem() ?? $allEndo->count(),
            'total'      => $allEndo->total() ?? $allEndo->count(),
        ]);
    }

    public function endrosment_action_post(Request $goc)
    {
        // dd($goc);
        $blog = GocBlog::where('blog_id', $goc->selected_cat_id)->first();
        // dd($blog);
        $truncated_blog_name = substr($blog->blog_name, 0, 30);
        // ////////////////////////////////////////////////////////
        $add_logs = GocActivityLogs::create([
            'u_id'           => Auth::user()->u_id,
            'role_id'        => Auth::user()->role_id,
            'module_id'      => Auth::user()->module_id,
            'user_name'      => Auth::user()->name,
            'activity_type'  => 'Blog Endrosed',
            'activity_notes' => $truncated_blog_name . " blog has been endrosed successfully",
            'id'             => $goc->selected_cat_id,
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
            'activity_type'  => 'Blog Endrosed',
            'activity_notes' => $truncated_blog_name . " blog has been endrosed successfully",
            'id'             => $goc->selected_cat_id,
            'date'           => today_date(),
            'time'           => today_time(),
            'ip'             => get_client_ip(),
            'browser'        => get_client_browser(),
        ]);
        return redirect()->route('knowledge_article')->with('success', 'successfully endrosed');
    }
    public function undrosment_action_post(Request $goc)
    {
        // dd($goc);
        $history             = GocBlogActivityLogs::where('activity_type', 'Blog Endrosed')->where('id', $goc->selected_cat_id)->delete();
        $blog                = GocBlog::where('blog_id', $goc->selected_cat_id)->first();
        $truncated_blog_name = substr($blog->blog_name, 0, 30);
        if ($history) {
            $add_logs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Blog Endrosed Reversed',
                'activity_notes' => $truncated_blog_name . " blog has been reverse endrosed successfully",
                'id'             => $goc->selected_cat_id,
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
                'activity_type'  => 'Blog Endrosed Reversed',
                'activity_notes' => $truncated_blog_name . " blog has been reverse endrosed successfully",
                'id'             => $goc->selected_cat_id,
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
        }
        return redirect()->route('knowledge_article')->with('success', 'successfully Reversed Action');
    }
    public function retrive_endose_list(Request $goc)
    {
        // dd($goc->query('id'));
        $data  = GocBlogActivityLogs::where('id', $goc->query('id'))->where('activity_type', 'Blog Endrosed')->with('profile')->orderBy('blog_activity_log_id', 'DESC')->get();
        $count = count($data);
        return response()->json([
            'data'    => $data,
            'count'   => $count,
            'message' => "data retrived successfully",
        ]);
    }
    public function user_healthforum_ans_cmt_post(Request $goc)
    {
        $validateData = $goc->validate([
            'query_id'      => 'required|integer',
            'parent_cmt_id' => 'required|integer',
            'queryAns_cmt'  => 'required|string|min:3|max:300',
        ], [
            'query_id.required'     => 'The query ID is required.',
            'queryAns_cmt.required' => 'Your comment is required.',
            'queryAns_cmt.min'      => 'Your comment must be at least 3 characters long.',
        ]);
        // dd($goc);
        $healthQueryAnsCmt = GocHealthForumAnswer::create([
            'u_id'          => Auth::user()->u_id,
            'role_id'       => Auth::user()->role_id,
            'module_id'     => Auth::user()->module_id,
            'qry_id'        => $goc->query_id,
            'ans_desc'      => $goc->queryAns_cmt,
            'parent_ans_id' => $goc->parent_cmt_id,
            'ans_date'      => today_date(),
            'ans_time'      => today_time(),
            'ans_ip'        => get_client_ip(),
            'ans_browser'   => get_client_browser(),
        ]);
        $add_logs = GocActivityLogs::create([
            'u_id'           => Auth::user()->u_id,
            'role_id'        => Auth::user()->role_id,
            'module_id'      => Auth::user()->module_id,
            'user_name'      => Auth::user()->name,
            'activity_type'  => 'Health Query comment Added',
            'activity_notes' => substr($goc->queryAns_cmt, 0, 20) . " Health Forum comment Added.",
            'id'             => $healthQueryAnsCmt->ans_id,
            'id_source'      => 'Health Forum Comment',
            'date'           => today_date(),
            'time'           => today_time(),
            'ip'             => get_client_ip(),
            'browser'        => get_client_browser(),
        ]);
        if ($healthQueryAnsCmt) {
            return response()->json([
                'status' => 200,
            ]);
        } else {
            return response()->json([
                'status' => 400,
            ]);
        }
    }
    public function user_dashboard_blog_cmt_post(Request $goc)
    {
        // dd($goc);
        $add_comment = GocBlogComment::create([
            'u_id'           => Auth::user()->u_id,
            'role_id'        => Auth::user()->role_id,
            'module_id'      => Auth::user()->module_id,
            'blog_id'        => $goc->blog_id,
            'parent_cmt_id'  => $goc->parent_cmt_id,
            'cmt_msg'        => $goc->blog_cmt,
            'cmt_visibility' => 'Show',
            'create_date'    => today_date(),
            'create_time'    => today_time(),
            'update_date'    => today_date(),
            'update_time'    => today_time(),
            'ip'             => get_client_ip(),
            'browser'        => get_client_browser(),
        ]);
        $add_logs_specific = GocBlogActivityLogs::create([
            'u_id'           => Auth::user()->u_id,
            'role_id'        => Auth::user()->role_id,
            'module_id'      => Auth::user()->module_id,
            'user_name'      => Auth::user()->name,
            'activity_type'  => 'Blog Comment Added',
            'activity_notes' => substr($goc->blog_cmt, 0, 15) . "Blog Comment Added.",
            'id'             => $goc->blog_id,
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
            'activity_type'  => 'Blog Comment Added',
            'activity_notes' => substr($goc->blog_cmt, 0, 15) . "Blog Comment Added.",
            'id'             => $add_comment->cmt_id,
            'id_source'      => 'Blog comment',
            'date'           => today_date(),
            'time'           => today_time(),
            'ip'             => get_client_ip(),
            'browser'        => get_client_browser(),
        ]);
        if ($add_comment && $add_logs_specific && $add_logs) {
            return response()->json([
                'status' => 200,
            ]);
        } else {
            return response()->json([
                'status' => 400,
            ]);
        }
    }
    public function update_user_profileimg_post(Request $goc)
    {
        // dd($goc);
        $user              = User::where('u_id', Auth::user()->u_id)->first();
        $bio_profile_image = '';
        if (request()->hasFile('profile_image')) {
            // dd('image uploaded successfully');
            $file              = $goc->file('profile_image');
            $ext               = $file->getClientOriginalExtension();
            $filename          = $file->getClientOriginalName();
            $logo_basename     = basename($filename, "." . $ext);
            $bio_profile_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
            $file->move(public_path('assets/profile_image'), $bio_profile_image);
        }
        $update_profile_image = User::where('u_id', Auth::user()->u_id)->update([
            'profile_image' => $bio_profile_image,
        ]);
        if ($user) {
            $add_logs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Bio Profile Image added',
                'activity_notes' => "User Bio Updated",
                'id'             => Auth::user()->u_id,
                'id_source'      => 'User Profile',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            return response()->json([
                'status' => 200,
            ]);
        } else {
            return response()->json([
                'status' => 400,
            ]);
        }
    }
    public function edit_user_blog_cmt_post(Request $goc)
    {
        // dd($goc);
        $cmt               = GocBlogComment::where('cmt_id', $goc->comment_reply_id)->first();
        $add_logs_specific = GocBlogActivityLogs::create([
            'u_id'           => Auth::user()->u_id,
            'role_id'        => Auth::user()->role_id,
            'module_id'      => Auth::user()->module_id,
            'user_name'      => Auth::user()->name,
            'activity_type'  => 'Blog Comment Updated',
            'activity_notes' => substr($goc->blog_cmt, 0, 15) . "Blog Comment updated.",
            'id'             => $goc->comment_reply_id,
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
            'activity_type'  => 'Blog Comment Updated',
            'activity_notes' => substr($goc->blog_cmt, 0, 15) . "Blog Comment Updated.",
            'id'             => $goc->comment_reply_id,
            'id_source'      => 'Blog comment',
            'date'           => today_date(),
            'time'           => today_time(),
            'ip'             => get_client_ip(),
            'browser'        => get_client_browser(),
        ]);
        $cmt = GocBlogComment::where('cmt_id', $goc->comment_reply_id)->update([
            'cmt_msg'     => $goc->blog_cmt,
            'update_date' => today_date(),
            'update_time' => today_time(),
        ]);
        // dd($cmt);
        if ($cmt && $add_logs && $add_logs_specific) {
            return response()->json([
                'status' => 200,
            ]);
        } else {
            return response()->json([
                'status' => 400,
            ]);
        }
    }
    // public function like_action_shorts_post(Request $goc)
    // {
    //     // dd($goc);
    //     $likeActionCheckExist = GocLikeActivity::where('u_id', Auth::user()->u_id)->where('source', 'Shorts')->where('source_id', $goc->shortId)->exists();
    //     // dd($likeActionCheckExist);
    //     if ($likeActionCheckExist) {
    //         // dd("existing like");
    //         $updateLike = GocLikeActivity::where('u_id', Auth::user()->u_id)->where('source', 'Shorts')->where('source_id', $goc->shortId)->update([
    //             'l_category' => $goc->likeCatNum,
    //         ]);
    //         $ShortData = Gocshort::where('shorts_id', $goc->shortId)->first();
    //         $name = substr($ShortData->shorts_description, 0, 20);
    //         $newCount = Gocshort::where('shorts_id', $goc->shortId)->first(['shots_like']);
    //         $shortsActivity = GocShortsActivityLogs::create([
    //             'u_id' => Auth::user()->u_id,
    //             'role_id' => Auth::user()->role_id,
    //             'module_id' => Auth::user()->module_id,
    //             'user_name' => Auth::user()->name,
    //             'activity_type' => 'Shorts Like Update',
    //             'activity_notes' => ucwords($name) . " shorts like action has been Updated.",
    //             'id' => $goc->shortId,
    //             'date' => today_date(),
    //             'time' => today_time(),
    //             'ip' => get_client_ip(),
    //             'browser' => get_client_browser(),
    //         ]);
    //         if ($updateLike && $shortsActivity) {
    //             return response()->json([
    //                 'status' => 200,
    //                 'message' => 'Like Updated Successfully.',
    //                 'count' => $newCount,
    //             ]);
    //         } else {
    //             return response()->json([
    //                 'status' => 400,
    //                 'message' => 'Like Update failed.',
    //                 'count' => $newCount,
    //             ]);
    //         }
    //     } else {
    //         // dd("new like");
    //         $ShortData = Gocshort::where('shorts_id', $goc->shortId)->first();
    //         // dd($ShortData->shots_like);
    //         $name = substr($ShortData->shorts_description, 0, 20);
    //         $count = $ShortData->shots_like;
    //         $updateShorts = Gocshort::where('shorts_id', $goc->shortId)->update([
    //             'shots_like' => $count + 1,
    //         ]);
    //         $newCount = Gocshort::where('shorts_id', $goc->shortId)->first(['shots_like']);
    //         $shortsActivity = GocShortsActivityLogs::create([
    //             'u_id' => Auth::user()->u_id,
    //             'role_id' => Auth::user()->role_id,
    //             'module_id' => Auth::user()->module_id,
    //             'user_name' => Auth::user()->name,
    //             'activity_type' => 'Shorts Liked',
    //             'activity_notes' => ucwords($name) . " shorts has been Liked.",
    //             'id' => $goc->shortId,
    //             'date' => today_date(),
    //             'time' => today_time(),
    //             'ip' => get_client_ip(),
    //             'browser' => get_client_browser(),
    //         ]);
    //         $likeActivity = GocLikeActivity::create([
    //             'u_id' => Auth::user()->u_id,
    //             'role_id' => Auth::user()->role_id,
    //             'module_id' => Auth::user()->module_id,
    //             'source' => 'Shorts',
    //             'source_id' => $goc->shortId,
    //             'l_category' => $goc->likeCatNum,
    //             'l_date' => today_date(),
    //             'l_time' => today_time(),
    //             'l_ip' => get_client_ip(),
    //             'l_browser' => get_client_browser(),
    //         ]);
    //         if ($updateShorts && $shortsActivity && $likeActivity) {
    //             return response()->json([
    //                 'status' => 200,
    //                 'message' => 'Liked Successfully.',
    //                 'count' => $newCount,
    //             ]);
    //         } else {
    //             return response()->json([
    //                 'status' => 400,
    //                 'message' => 'Liking failed.',
    //                 'count' => $newCount,
    //             ]);
    //         }
    //     }
    // }
    // public function like_action_shorts_post(Request $goc)
    // {
    //     $userId = Auth::user()->u_id;
    //     $shortId = $goc->shortId;
    //     $likeCategory = $goc->likeCatNum;

    //     $likeActionCheckExist = GocLikeActivity::where('u_id', $userId)
    //         ->where('source', 'Shorts')
    //         ->where('source_id', $shortId)
    //         ->exists();

    //     if ($likeActionCheckExist) {
    //         GocLikeActivity::where('u_id', $userId)
    //             ->where('source', 'Shorts')
    //             ->where('source_id', $shortId)
    //             ->update(['l_category' => $likeCategory]);

    //         $message = 'Like Updated Successfully.';
    //     } else {
    //         $shortData = Gocshort::where('shorts_id', $shortId)->first();
    //         $shortData->increment('shots_like');

    //         GocLikeActivity::create([
    //             'u_id' => $userId,
    //             'source' => 'Shorts',
    //             'source_id' => $shortId,
    //             'l_category' => $likeCategory,
    //             'l_date' => today_date(),
    //             'l_time' => today_time(),
    //             'l_ip' => get_client_ip(),
    //             'l_browser' => get_client_browser(),
    //         ]);

    //         $message = 'Liked Successfully.';
    //     }
    //     $reactions = GocLikeActivity::where('source', 'Shorts')
    //         ->where('source_id', $shortId)
    //         ->selectRaw('l_category, COUNT(*) as count') // Use selectRaw for count
    //         ->groupBy('l_category') // Group by category
    //         ->orderBy('count', 'desc') // Order by count
    //         ->get()
    //         ->map(function ($reaction) {
    //             $icons = [
    //                 1 => '<i class="icon-count fa fa-thumbs-up fa-lg"></i>',
    //                 2 => '<i class="icon-count fa fa-handshake-o fa-lg"></i>',
    //                 3 => '<i class="icon-count fa fa-heart fa-lg"></i>',
    //                 4 => '<i class="icon-count fa fa-bell-slash fa-lg"></i>',
    //                 5 => '<i class="icon-count fa fa-lightbulb-o fa-lg"></i>',
    //             ];
    //             return [
    //                 'icon' => $icons[$reaction->l_category] ?? '',
    //                 'count' => $reaction->count,
    //             ];
    //         });

    //     $newCount = Gocshort::where('shorts_id', $shortId)->value('shots_like');

    //     return response()->json([
    //         'status' => 200,
    //         'message' => $message,
    //         'count' => $newCount,
    //         'reactions' => $reactions,
    //     ]);
    // }
    public function like_action_shorts_post(Request $goc)
    {
        $userId       = Auth::user()->u_id;
        $shortId      = $goc->shortId;
        $likeCategory = $goc->likeCatNum;

        // Check if the user already reacted to this short
        $likeActionCheckExist = GocLikeActivity::where('u_id', $userId)
            ->where('source', 'Shorts')
            ->where('source_id', $shortId)
            ->exists();

        if ($likeActionCheckExist) {
            // Update existing reaction
            GocLikeActivity::where('u_id', $userId)
                ->where('source', 'Shorts')
                ->where('source_id', $shortId)
                ->update(['l_category' => $likeCategory]);

            $message = 'Like Updated Successfully.';
        } else {
            // Increment like count in the shorts table
            $shortData = Gocshort::where('shorts_id', $shortId)->first();
            $shortData->increment('shots_like');

            // Create a new reaction
            GocLikeActivity::create([
                'u_id'       => $userId,
                'role_id'    => Auth::user()->role_id,
                'module_id'  => Auth::user()->module_id,
                'source'     => 'Shorts',
                'source_id'  => $shortId,
                'l_category' => $likeCategory,
                'l_date'     => today_date(),
                'l_time'     => today_time(),
                'l_ip'       => get_client_ip(),
                'l_browser'  => get_client_browser(),
            ]);

            $message = 'Liked Successfully.';
        }

        // Fetch updated reactions with icons
        $reactions = GocLikeActivity::where('source', 'Shorts')
            ->where('source_id', $shortId)
            ->selectRaw('l_category, COUNT(*) as count') // Select category and count
            ->groupBy('l_category')                      // Group by category
            ->orderBy('count', 'desc')                   // Order by count descending
            ->get()
            ->map(function ($reaction) {
                $icons = [
                    1 => 'fa fa-thumbs-up',   // Thumbs up
                    2 => 'fa fa-handshake-o', // Handshake
                    3 => 'fa fa-heart',       // Heart
                    4 => 'fa fa-bell-slash',  // Bell slash
                    5 => 'fa fa-lightbulb-o', // Lightbulb
                ];
                return [
                    'iconClass' => $icons[$reaction->l_category] ?? '', // Icon class
                    'count'     => $reaction->count,                    // Count of reactions
                ];
            });

        // Fetch the updated like count for the short
        $newCount = Gocshort::where('shorts_id', $shortId)->value('shots_like');
        // dd($newCount);
        // Return the response
        return response()->json([
            'status'    => 200,
            'message'   => $message,
            'count'     => $newCount,  // Total likes count
            'reactions' => $reactions, // Updated reactions
        ]);
    }

    // public function shorts_Update_Reaction(Request $request)
    // {
    //     $shortId = $request->input('short_id');
    //     $reactionType = $request->input('reaction_type');

    //     // Update or create reaction for the user
    //     $userId = auth()->id(); // Assuming user authentication
    //     $existingReaction = GocLikeActivity::where('source', 'Shorts')
    //         ->where('source_id', $shortId)
    //         ->where('user_id', $userId)
    //         ->first();

    //     if ($existingReaction) {
    //         $existingReaction->update(['l_category' => $reactionType]);
    //     } else {
    //         GocLikeActivity::create([
    //             'source' => 'Shorts',
    //             'source_id' => $shortId,
    //             'user_id' => $userId,
    //             'l_category' => $reactionType,
    //         ]);
    //     }

    //     // Update total like count in Shorts table
    //     $shortData = GocShort::where('shorts_id', $shortId)->first();
    //     $shortData->increment('shots_like');

    //     // Fetch updated reactions
    //     $reactions = GocLikeActivity::where('source', 'Shorts')
    //         ->where('source_id', $shortId)
    //         ->selectRaw('l_category, COUNT(*) as count') // Use selectRaw for count
    //         ->groupBy('l_category') // Group by category
    //         ->orderBy('count', 'desc') // Order by count
    //         ->get()
    //         ->map(function ($reaction) {
    //             $icons = [
    //                 1 => 'fa fa-thumbs-up',
    //                 2 => 'fa fa-handshake-o',
    //                 3 => 'fa fa-heart',
    //                 4 => 'fa fa-bell-slash',
    //                 5 => 'fa fa-lightbulb-o',
    //             ];
    //             return [
    //                 'iconClass' => $icons[$reaction->l_category] ?? '',
    //                 'count' => $reaction->count,
    //             ];
    //         });

    //     return response()->json([
    //         'status' => 200,
    //         'count' => ['shots_like' => $shortData->shots_like],
    //         'reactions' => $reactions,
    //     ]);
    // }
    public function get_shorts_like_details(Request $goc)
    {

        $likesData = GocLikeActivity::with('user:u_id,name,profile_image')
            ->where('source', 'Shorts')
            ->where('source_id', $goc->query('shortId'))
            ->whereIn('l_category', [1, 2, 3, 4, 5])
            ->select('l_category', 'u_id', \DB::raw('COUNT(*) OVER (PARTITION BY l_category) as count'))
            ->get()
            ->map(function ($like) {
                return [
                    'l_category'    => $like->l_category,
                    'u_id'          => $like->user->u_id,
                    'user_name'     => $like->user->name ?? 'Unknown',
                    'profile_image' => $like->user->profile_image ?? 'No_Image',
                    'count'         => $like->count,
                ];
            });
        return response()->json([
            'data'   => $likesData,
            'status' => 200,
        ]);
    }
    public function get_info_like_details(Request $goc)
    {

        $likesData = GocLikeActivity::with('user:u_id,name,profile_image')
            ->where('source', 'Infographics')
            ->where('source_id', $goc->query('infoId'))
            ->whereIn('l_category', [1, 2, 3, 4, 5])
            ->select('l_category', 'u_id', \DB::raw('COUNT(*) OVER (PARTITION BY l_category) as count'))
            ->get()
            ->map(function ($like) {
                return [
                    'l_category'    => $like->l_category,
                    'u_id'          => $like->user->u_id,
                    'user_name'     => $like->user->name ?? 'Unknown',
                    'profile_image' => $like->user->profile_image ?? 'No_Image',
                    'count'         => $like->count,
                ];
            });
        return response()->json([
            'data'   => $likesData,
            'status' => 200,
        ]);
    }
    public function get_listicle_like_details(Request $goc)
    {
        $likesData = GocLikeActivity::with('user:u_id,name,profile_image')
            ->where('source', 'Listicle')
            ->where('source_id', $goc->query('listId'))
            ->whereIn('l_category', [1, 2, 3, 4, 5])
            ->select('l_category', 'u_id', \DB::raw('COUNT(*) OVER (PARTITION BY l_category) as count'))
            ->get()
            ->map(function ($like) {
                return [
                    'l_category'    => $like->l_category,
                    'u_id'          => $like->user->u_id,
                    'user_name'     => $like->user->name ?? 'Unknown',
                    'profile_image' => $like->user->profile_image ?? 'No_Image',
                    'count'         => $like->count,
                ];
            });
        return response()->json([
            'data'   => $likesData,
            'status' => 200,
        ]);
    }
    public function like_action_infographics_post(Request $goc)
    {
        // dd($goc);
        $likeActionCheckExist = GocLikeActivity::where('u_id', Auth::user()->u_id)->where('source', 'InfoGraphics')->where('source_id', $goc->infoId)->exists();
        if ($likeActionCheckExist) {
            $updateLike = GocLikeActivity::where('u_id', Auth::user()->u_id)->where('source', 'Infographics')->where('source_id', $goc->infoId)->update([
                'l_category' => $goc->likeCatNum,
            ]);
            $InfoData             = GocInfoGraphics::where('info_id', $goc->infoId)->first();
            $name                 = substr($InfoData->info_description, 0, 20);
            $newCount             = GocInfoGraphics::where('info_id', $goc->infoId)->first(['info_like']);
            $infographicsActivity = GocInfographicsActivitylogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Like Update',
                'activity_notes' => ucwords($name) . " Info Graphics like has been updated.",
                'id'             => $goc->infoId,
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            $reactions = GocLikeActivity::where('source', 'Infographics')
                ->where('source_id', $goc->infoId)
                ->selectRaw('l_category, COUNT(*) as count') // Select category and count
                ->groupBy('l_category')                      // Group by category
                ->orderBy('count', 'desc')                   // Order by count descending
                ->get()
                ->map(function ($reaction) {
                    $icons = [
                        1 => 'fa fa-thumbs-up',   // Thumbs up
                        2 => 'fa fa-handshake-o', // Handshake
                        3 => 'fa fa-heart',       // Heart
                        4 => 'fa fa-bell-slash',  // Bell slash
                        5 => 'fa fa-lightbulb-o', // Lightbulb
                    ];
                    return [
                        'iconClass' => $icons[$reaction->l_category] ?? '', // Icon class
                        'count'     => $reaction->count,                    // Count of reactions
                    ];
                });
            if ($updateLike && $infographicsActivity) {
                return response()->json([
                    'status'    => 200,
                    'message'   => 'Like Updated Successfully.',
                    'count'     => $newCount,
                    'reactions' => $reactions,
                ]);
            } else {
                return response()->json([
                    'status'  => 400,
                    'message' => 'Like Update failed.',
                    'count'   => $newCount,
                ]);
            }
        } else {
            $infoData   = GocInfoGraphics::where('info_id', $goc->infoId)->first();
            $info_desc  = substr($infoData->info_description, 0, 20);
            $count      = $infoData->info_like;
            $updateInfo = GocInfoGraphics::where('info_id', $goc->infoId)->update([
                'info_like' => $count + 1,
            ]);
            $newCount        = GocInfoGraphics::where('info_id', $goc->infoId)->first(['info_like']);
            $infoActivityLog = GocInfographicsActivitylogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Liked',
                'activity_notes' => ucwords($info_desc) . " Info Graphics has been Liked.",
                'id'             => $goc->infoId,
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            $likeActivity = GocLikeActivity::create([
                'u_id'       => Auth::user()->u_id,
                'role_id'    => Auth::user()->role_id,
                'module_id'  => Auth::user()->module_id,
                'source'     => 'Infographics',
                'source_id'  => $goc->infoId,
                'l_category' => $goc->likeCatNum,
                'l_date'     => today_date(),
                'l_time'     => today_time(),
                'l_ip'       => get_client_ip(),
                'l_browser'  => get_client_browser(),
            ]);
            $reactions = GocLikeActivity::where('source', 'Infographics')
                ->where('source_id', $goc->infoId)
                ->selectRaw('l_category, COUNT(*) as count') // Select category and count
                ->groupBy('l_category')                      // Group by category
                ->orderBy('count', 'desc')                   // Order by count descending
                ->get()
                ->map(function ($reaction) {
                    $icons = [
                        1 => 'fa fa-thumbs-up',   // Thumbs up
                        2 => 'fa fa-handshake-o', // Handshake
                        3 => 'fa fa-heart',       // Heart
                        4 => 'fa fa-bell-slash',  // Bell slash
                        5 => 'fa fa-lightbulb-o', // Lightbulb
                    ];
                    return [
                        'iconClass' => $icons[$reaction->l_category] ?? '', // Icon class
                        'count'     => $reaction->count,                    // Count of reactions
                    ];
                });

            if ($updateInfo && $infoActivityLog && $likeActivity) {
                return response()->json([
                    'status'    => 200,
                    'message'   => 'Liked Successfully.',
                    'count'     => $newCount,
                    'reactions' => $reactions,
                ]);
            } else {
                return response()->json([
                    'status'  => 400,
                    'message' => 'Liking failed.',
                    'count'   => $newCount,
                ]);
            }
        }
    }
    public function like_action_listicle_post(Request $goc)
    {
        // dd($goc);
        // $likeActionCheckExist = GocLikeActivity::where('u_id', Auth::user()->u_id)->where('source', 'Listicle')->where('source_id', $goc->listId)->exists();
        // if ($likeActionCheckExist) {
        //     $updateLike = GocLikeActivity::where('u_id', Auth::user()->u_id)->where('source', 'Listicle')->where('source_id', $goc->listId)->update([
        //         'l_category' => $goc->likeCatNum,
        //     ]);
        //     $listData = GocList::where('list_id', $goc->listId)->first();
        //     $list_title = substr($listData->list_title, 0, 20);
        //     $newCount = GocList::where('list_id', $goc->listId)->first(['list_like']);
        //     $listActivityLog = GocListActivityLogs::create([
        //         'u_id' => Auth::user()->u_id,
        //         'role_id' => Auth::user()->role_id,
        //         'module_id' => Auth::user()->module_id,
        //         'user_name' => Auth::user()->name,
        //         'activity_type' => 'Like update',
        //         'activity_notes' => $list_title . "list like has been update",
        //         'id' => $goc->listId,
        //         'date' => today_date(),
        //         'time' => today_time(),
        //         'ip' => get_client_ip(),
        //         'browser' => get_client_browser(),
        //     ]);
        //     if ($updateLike && $listActivityLog) {
        //         return response()->json([
        //             'status' => 200,
        //             'message' => 'Like Update',
        //             'count' => $newCount,
        //         ]);
        //     } else {
        //         return response()->json([
        //             'status' => 400,
        //             'message' => 'Liking failed.',
        //             'count' => $newCount,
        //         ]);
        //     }
        // } else {
        //     $listData = GocList::where('list_id', $goc->listId)->first();
        //     $list_title = substr($listData->list_title, 0, 20);
        //     $count = $listData->list_like;
        //     $updateLike = GocList::where('list_id', $goc->listId)->update([
        //         'list_like' => $count + 1,
        //     ]);
        //     $newCount = GocList::where('list_id', $goc->listId)->first(['list_like']);
        //     $listActivityLog = GocListActivityLogs::create([
        //         'u_id' => Auth::user()->u_id,
        //         'role_id' => Auth::user()->role_id,
        //         'module_id' => Auth::user()->module_id,
        //         'user_name' => Auth::user()->name,
        //         'activity_type' => 'Liked',
        //         'activity_notes' => $list_title . "list has been liked",
        //         'id' => $goc->listId,
        //         'date' => today_date(),
        //         'time' => today_time(),
        //         'ip' => get_client_ip(),
        //         'browser' => get_client_browser(),
        //     ]);
        //     $likeActivity = GocLikeActivity::create([
        //         'u_id' => Auth::user()->u_id,
        //         'role_id' => Auth::user()->role_id,
        //         'module_id' => Auth::user()->module_id,
        //         'source' => 'Listicle',
        //         'source_id' => $goc->listId,
        //         'l_category' => $goc->likeCatNum,
        //         'l_date' => today_date(),
        //         'l_time' => today_time(),
        //         'l_ip' => get_client_ip(),
        //         'l_browser' => get_client_browser(),
        //     ]);
        //     if ($updateLike && $listActivityLog && $likeActivity) {
        //         return response()->json([
        //             'status' => 200,
        //             'message' => 'Liked Successfully.',
        //             'count' => $newCount,
        //         ]);
        //     } else {
        //         return response()->json([
        //             'status' => 400,
        //             'message' => 'Liking failed.',
        //             'count' => $newCount,
        //         ]);
        //     }
        // }
        // dd($goc);
        $userId               = Auth::user()->u_id;
        $listId               = $goc->listId;
        $likeCategory         = $goc->likeCatNum;
        $listData             = GocList::where('list_id', $listId)->first();
        $list_title           = substr($listData->list_title, 0, 20);
        $likeActionCheckExist = GocLikeActivity::where('u_id', $userId)
            ->where('source', 'Listicle')
            ->where('source_id', $listId)
            ->exists();
        if ($likeActionCheckExist) {
            GocLikeActivity::where('u_id', $userId)
                ->where('source', 'Listicle')
                ->where('source_id', $listId)
                ->update(['l_category' => $likeCategory]);

            $message         = 'Like Updated Successfully.';
            $listActivityLog = GocListActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Like update',
                'activity_notes' => $list_title . "list like has been update",
                'id'             => $goc->listId,
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            $activityLogs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Like Action Update',
                'activity_notes' => $list_title . " Like Action Update.",
                'id'             => $listId,
                'id_source'      => 'Listicle',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
        } else {
            $listData->increment('list_like');

            GocLikeActivity::create([
                'u_id'       => $userId,
                'role_id'    => Auth::user()->role_id,
                'module_id'  => Auth::user()->module_id,
                'source'     => 'Listicle',
                'source_id'  => $listId,
                'l_category' => $likeCategory,
                'l_date'     => today_date(),
                'l_time'     => today_time(),
                'l_ip'       => get_client_ip(),
                'l_browser'  => get_client_browser(),
            ]);

            $message         = 'Liked Successfully.';
            $listActivityLog = GocListActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Like action Done',
                'activity_notes' => $list_title . "list like has been action Done",
                'id'             => $goc->listId,
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            $activityLogs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Like Action Done',
                'activity_notes' => $list_title . " Like Action Done.",
                'id'             => $listId,
                'id_source'      => 'Listicle',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
        }
        $reactions = GocLikeActivity::where('source', 'Listicle')
            ->where('source_id', $listId)
            ->selectRaw('l_category, COUNT(*) as count')
            ->groupBy('l_category')
            ->orderBy('count', 'desc')
            ->get()
            ->map(function ($reaction) {
                $icons = [
                    1 => 'fa fa-thumbs-up',
                    2 => 'fa fa-handshake-o',
                    3 => 'fa fa-heart',
                    4 => 'fa fa-bell-slash',
                    5 => 'fa fa-lightbulb-o',
                ];
                return [
                    'iconClass' => $icons[$reaction->l_category] ?? '',
                    'count'     => $reaction->count,
                ];
            });
        $newCount = GocList::where('list_id', $listId)->value('list_like');
        return response()->json([
            'status'    => 200,
            'message'   => $message,
            'count'     => $newCount,
            'reactions' => $reactions,
        ]);
    }
    public function like_action_resource_post(Request $goc)
    {
        // dd($goc);
        $likeActionCheckExist = GocLikeActivity::where('u_id', Auth::user()->u_id)->where('source', 'Resources')->where('source_id', $goc->resourceId)->exists();
        if ($likeActionCheckExist) {
            $updateLike = GocLikeActivity::where('u_id', Auth::user()->u_id)->where('source', 'Resources')->where('source_id', $goc->listId)->update([
                'l_category' => $goc->likeCatNum,
            ]);
            $resData         = GocResource::where('res_id', $goc->resourceId)->first();
            $res_title       = substr($resData->res_title, 0, 20);
            $newCount        = $resData->resource_like;
            $listActivityLog = GocListActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Like update',
                'activity_notes' => $res_title . "resources like has been update",
                'id'             => $goc->resourceId,
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            if ($updateLike && $listActivityLog) {
                return response()->json([
                    'status'  => 200,
                    'message' => 'Like Update',
                    'count'   => $newCount,
                ]);
            } else {
                return response()->json([
                    'status'  => 400,
                    'message' => 'Liking failed.',
                    'count'   => $newCount,
                ]);
            }
        } else {
            $resData    = GocResource::where('res_id', $goc->resourceId)->first();
            $res_title  = substr($resData->res_title, 0, 20);
            $count      = $resData->resource_like;
            $updateLike = GocResource::where('res_id', $goc->resourceId)->update([
                'resource_like' => $count + 1,
            ]);
            $newCount            = GocResource::where('res_id', $goc->resourceId)->first(['resource_like']);
            $resourceActivityLog = GocResourcesActivitylogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Liked',
                'activity_notes' => $res_title . "Resource has been liked",
                'id'             => $goc->resourceId,
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            $likeActivity = GocLikeActivity::create([
                'u_id'       => Auth::user()->u_id,
                'role_id'    => Auth::user()->role_id,
                'module_id'  => Auth::user()->module_id,
                'source'     => 'Resources',
                'source_id'  => $goc->resourceId,
                'l_category' => $goc->likeCatNum,
                'l_date'     => today_date(),
                'l_time'     => today_time(),
                'l_ip'       => get_client_ip(),
                'l_browser'  => get_client_browser(),
            ]);
            if ($updateLike && $resourceActivityLog && $likeActivity) {
                return response()->json([
                    'status'  => 200,
                    'message' => 'Liked Successfully.',
                    'count'   => $newCount,
                ]);
            } else {
                return response()->json([
                    'status'  => 400,
                    'message' => 'Liking failed.',
                    'count'   => $newCount,
                ]);
            }
        }
    }
    public function like_action_blog_post(Request $goc)
    {
        // dd($goc);
        $likeActionCheckExist = GocLikeActivity::where('u_id', Auth::user()->u_id)->where('source', 'Blogs')->where('source_id', $goc->blogId)->exists();
        if ($likeActionCheckExist) {
            $updateLike = GocLikeActivity::where('u_id', Auth::user()->u_id)->where('source', 'Blogs')->where('source_id', $goc->blogId)->update([
                'l_category' => $goc->likeCatNum,
            ]);
            $blogData     = GocBlog::where('blog_id', $goc->blogId)->first();
            $name         = substr($blogData, 0, 20);
            $newCount     = GocBlog::where('blog_id', $goc->blogId)->first(['blog_like']);
            $blogActivity = GocBlogActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Like update',
                'activity_notes' => ucwords($name) . " blog has been Like updated.",
                'id'             => $goc->blogId,
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            if ($updateLike && $blogActivity) {
                return response()->json([
                    'status'  => 200,
                    'message' => 'Like Updated Successfully.',
                    'count'   => $newCount,
                ]);
            } else {
                return response()->json([
                    'status'  => 400,
                    'message' => 'Like Update failed.',
                    'count'   => $newCount,
                ]);
            }
        } else {
            $blogData   = GocBlog::where('blog_id', $goc->blogId)->first();
            $name       = substr($blogData, 0, 20);
            $count      = $blogData->blog_like;
            $updateBlog = GocBlog::where('blog_id', $goc->blogId)->update([
                'blog_like' => $count + 1,
            ]);
            $newCount     = GocBlog::where('blog_id', $goc->blogId)->first(['blog_like']);
            $blogActivity = GocBlogActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Liked',
                'activity_notes' => ucwords($name) . " blog has been Liked.",
                'id'             => $goc->blogId,
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            $likeActivity = GocLikeActivity::create([
                'u_id'       => Auth::user()->u_id,
                'role_id'    => Auth::user()->role_id,
                'module_id'  => Auth::user()->module_id,
                'source'     => 'Blogs',
                'source_id'  => $goc->blogId,
                'l_category' => $goc->likeCatNum,
                'l_date'     => today_date(),
                'l_time'     => today_time(),
                'l_ip'       => get_client_ip(),
                'l_browser'  => get_client_browser(),
            ]);
            if ($updateBlog && $blogActivity && $likeActivity) {
                return response()->json([
                    'status'  => 200,
                    'message' => 'Liked Successfully.',
                    'count'   => $newCount,
                ]);
            } else {
                return response()->json([
                    'status'  => 400,
                    'message' => 'Liking failed.',
                    'count'   => $newCount,
                ]);
            }
        }
    }
    public function get_blog_likes($blogId)
    {
        // dd($blogId);
        $all           = blogLikedList($blogId);
        $allFirstLike  = blogLikedfirstLike($blogId);
        $allSecondLike = blogLikedsecLike($blogId);
        $allThirdLike  = blogLikedthirdLike($blogId);
        $allFourthLike = blogLikedfourthLike($blogId);
        $allFifthLike  = blogLikedfifthLike($blogId);
        return view('frontend.partials.blog_details_likes', compact('all', 'allFirstLike', 'allSecondLike', 'allThirdLike', 'allFourthLike', 'allFifthLike'));
    }

    public function system_generated()
    {
        return view('frontend.pages.system-generated');
    }
    public function homepage_health_forum(Request $req)
    {
        $source               = $req->query('source');
        $feature_health_query = GocHealthForumQuery::with(['user', 'userDetails'])->withCount('answers')->orderby('qry_id', 'DESC')->get()->shuffle()->take(3);
        return view('frontend.pages.health-forum2-homepage', compact('feature_health_query'));
    }
    public function health_forum(Request $req)
    {
        $source       = $req->query('source');
        $health_query = GocHealthForumQuery::with('user')->with('answers.user')->orderby('qry_id', 'DESC')->paginate(20);
        $currentPage  = $health_query->currentPage();
        $categories   = GocHealthForumQuery::whereNotNull('qry_category')
            ->where('qry_category', '!=', '')
            ->pluck('qry_category')
            ->unique()
            ->shuffle();
        // dd($categories);
        $topContributors = GocHealthForumQuery::select('u_id')
            ->whereNotNull('u_id')
            ->with('user')
            ->selectRaw('u_id, COUNT(*) as total_queries')
            ->groupBy('u_id')
            ->orderByDesc('total_queries')
            ->take(3)
            ->get();
        // dd($topContributors);
        return view('frontend.pages.health-forum2', compact('source', 'health_query', 'currentPage', 'categories', 'topContributors'));
    }
    public function add_health_forum_query(Request $goc)
    {
        // dd($goc);
        $add_hF_query = GocHealthForumQuery::create([
            'u_id'         => Auth::user()->u_id,
            'role_id'      => Auth::user()->role_id,
            'module_id'    => Auth::user()->module_id,
            'qry_title'    => $goc->query_title,
            'qry_desc'     => $goc->query_desc,
            'qry_category' => $goc->query_category,
            'qry_date'     => today_date(),
            'qry_time'     => today_time(),
            'qry_ip'       => get_client_ip(),
            'qry_browser'  => get_client_browser(),
        ]);
        $add_logs = GocActivityLogs::create([
            'u_id'           => Auth::user()->u_id,
            'role_id'        => Auth::user()->role_id,
            'module_id'      => Auth::user()->module_id,
            'user_name'      => Auth::user()->name,
            'activity_type'  => 'Health Query Added',
            'activity_notes' => substr($goc->query_title, 0, 15) . " Health Query Added.",
            'id'             => $add_hF_query->qry_id,
            'id_source'      => 'Health Forum Query',
            'date'           => today_date(),
            'time'           => today_time(),
            'ip'             => get_client_ip(),
            'browser'        => get_client_browser(),
        ]);
        if ($add_hF_query) {
            return response()->json([
                'status' => 200,
            ]);
        } else {
            return response()->json([
                'status' => 400,
            ]);
        }
    }
    public function health_forum_details(Request $req, string $query_id = null)
    {
        $source = $req->query('source');
        // dd($query_id);
        $query = GocHealthForumQuery::with('user')->where('qry_id', Crypt::decryptString($query_id))->first();
        // dd($query);
        $queryAns      = GocHealthForumAnswer::where('qry_id', Crypt::decryptString($query_id))->where('parent_ans_id', 0)->orderBy('ans_id', 'DESC')->paginate(3);
        $queryAnsCount = GocHealthForumAnswer::where('qry_id', Crypt::decryptString($query_id))->where('parent_ans_id', 0)->count();
        return view('frontend.pages.health-forum-details', compact('query', 'source', 'queryAns', 'queryAnsCount'));
    }
    public function add_query_answer_post(Request $goc)
    {
        // dd($goc);
        // Crypt::decryptString($goc->query_id)
        $add_answer = GocHealthForumAnswer::create([
            'u_id'          => Auth::user()->u_id,
            'role_id'       => Auth::user()->role_id,
            'module_id'     => Auth::user()->module_id,
            'qry_id'        => Crypt::decryptString($goc->query_id),
            'ans_desc'      => $goc->answer_area,
            'parent_ans_id' => 0,
            'ans_date'      => today_date(),
            'ans_time'      => today_time(),
            'ans_ip'        => get_client_ip(),
            'ans_browser'   => get_client_browser(),
        ]);
        $add_logs = GocActivityLogs::create([
            'u_id'           => Auth::user()->u_id,
            'role_id'        => Auth::user()->role_id,
            'module_id'      => Auth::user()->module_id,
            'user_name'      => Auth::user()->name,
            'activity_type'  => 'Health Query Answer Added',
            'activity_notes' => substr($goc->answer_area, 0, 20) . " Health Forum Answer Added.",
            'id'             => $add_answer->ans_id,
            'id_source'      => 'Health Forum Answer',
            'date'           => today_date(),
            'time'           => today_time(),
            'ip'             => get_client_ip(),
            'browser'        => get_client_browser(),
        ]);
        if ($add_answer) {
            return response()->json([
                'status' => 200,
            ]);
        } else {
            return response()->json([
                'status' => 400,
            ]);
        }
    }
    public function update_userProfile_id(Request $goc)
    {
        $designations = explode(',', $goc->profession_type);
        $designations = array_map('trim', $designations);

        $profile_type = null;

        if (in_array('Business Owner', $designations)) {
            $profile_type = 'Business';
        } elseif (in_array('Professional', $designations)) {
            $profile_type = 'Professional';
        }
        // dd($profile_type);
        if ($profile_type == 'Business') {
            $user = User::where('u_id', $goc->userId)->update([
                'role_id'     => 5,
                'module_id'   => 2,
                'name'        => $goc->firstName . ' ' . $goc->lastName,
                'first_name'  => $goc->firstName,
                'last_name'   => $goc->lastName,
                'gender'      => $goc->gender ? $goc->gender : null,
                'designation' => $goc->profession_type,
            ]);
            $add_logs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'User Business profile updated',
                'activity_notes' => substr(Auth::user()->name, 0, 20) . " User Business profile updated.",
                'id'             => Auth::user()->u_id,
                'id_source'      => 'User Business profile',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            $existBussinessUser = UserBusinessProfile::where('u_id', $goc->userId)->exists();
            if (! $existBussinessUser) {
                $BussinessUserProfile = UserBusinessProfile::create([
                    'u_id'       => $goc->userId,
                    'role_id'    => Auth::user()->role_id,
                    'module_id'  => Auth::user()->module_id,
                    'bus_name'   => '',
                    'bus_status' => 'Pending',
                    'date'       => today_date(),
                    'time'       => today_time(),
                    'ip'         => get_client_ip(),
                    'browser'    => get_client_browser(),
                ]);
                $add_logs = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'User Business profile created',
                    'activity_notes' => substr(Auth::user()->name, 0, 20) . " User Business profile created.",
                    'id'             => Auth::user()->u_id,
                    'id_source'      => 'User Business profile',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
            }
        } else if ($profile_type == 'Professional') {
            $user = User::where('u_id', $goc->userId)->update([
                'role_id'     => 5,
                'module_id'   => 2,
                'name'        => $goc->firstName . ' ' . $goc->lastName,
                'first_name'  => $goc->firstName,
                'last_name'   => $goc->lastName,
                'gender'      => $goc->gender ? $goc->gender : null,
                'designation' => $goc->profession_type,
            ]);
            $add_logs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'User Professional Profile Updated',
                'activity_notes' => substr(Auth::user()->name, 0, 20) . " User Professional profile Updated.",
                'id'             => Auth::user()->u_id,
                'id_source'      => 'User Professional profile',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            $existBussinessUser = UserBusinessProfile::where('u_id', $goc->userId)->exists();
            // dd($existBussinessUser);
            if ($existBussinessUser) {
                UserBusinessProfile::where('u_id', $goc->userId)->delete();
                $add_logs = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'User Business Profile Deleted',
                    'activity_notes' => substr(Auth::user()->name, 0, 20) . " User Business profile deleted.",
                    'id'             => Auth::user()->u_id,
                    'id_source'      => 'User Business profile',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
            }
        } else if ($profile_type !== 'Business' && $profile_type !== 'Professional') {
            $user = User::where('u_id', $goc->userId)->update([
                'role_id'     => 2,
                'module_id'   => 2,
                'name'        => $goc->firstName . ' ' . $goc->lastName,
                'first_name'  => $goc->firstName,
                'last_name'   => $goc->lastName,
                'gender'      => $goc->gender ? $goc->gender : null,
                'designation' => $goc->profession_type,
            ]);
            $add_logs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'User Profile Updated',
                'activity_notes' => substr(Auth::user()->name, 0, 20) . " User profile Updated.",
                'id'             => Auth::user()->u_id,
                'id_source'      => 'User profile',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            $existBussinessUser = UserBusinessProfile::where('u_id', $goc->userId)->exists();
            if ($existBussinessUser) {
                UserBusinessProfile::where('u_id', $goc->userId)->delete();
                $add_logs = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'User Business Profile Deleted',
                    'activity_notes' => substr(Auth::user()->name, 0, 20) . " User Business profile deleted.",
                    'id'             => Auth::user()->u_id,
                    'id_source'      => 'User Business profile',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
            }
        }
        // dd($user);
        if ($user) {
            return response()->json([
                'status' => 200,
            ]);
        } else {
            return response()->json([
                'status' => 400,
            ]);
        }
    }
    public function update_userProfile_email(Request $goc)
    {
        // dd($goc);
        $user = User::where('u_id', $goc->userId)->update([
            'email' => $goc->email,
        ]);
        if ($user) {
            return response()->json([
                'status' => 200,
            ]);
        } else {
            return response()->json([
                'status' => 400,
            ]);
        }
    }
    public function update_userProfile_number(Request $goc)
    {
        // dd($goc);
        $user = User::where('u_id', $goc->userId)->update([
            'phone' => $goc->mobile,
        ]);
        if ($user) {
            return response()->json([
                'status' => 200,
            ]);
        } else {
            return response()->json([
                'status' => 400,
            ]);
        }
    }
    public function user_details_form_post(Request $goc)
    {
        // dd($goc);
        // $checkNumberExist = GocWhatsapp::where('wa_mobile_number', $goc->user_phNumber)->exists();
        //     dd($checkNumberExist);
        if (Auth::check()) {
            dd('A user is already logged in');
        }
        if ($goc->user_email != '') {
            $checkExistingUserData = User::where('email', $goc->user_email)->where('module_id', 2)->exists();
            if ($checkExistingUserData == true) {
                return response()->json([
                    'status'  => 409,
                    'message' => 'This email is already associated with an existing user!',
                    'type'    => 'email',
                    'via'     => base64_encode(Crypt::encryptString($goc->user_email)),
                ]);
            }
        } else if ($goc->user_phNumber != '') {
            $checkExistingUserData = User::where('phone', $goc->user_phNumber)->where('module_id', 2)->exists();
            if ($checkExistingUserData == true) {
                return response()->json([
                    'status'  => 409,
                    'message' => 'This email is already associated with an existing user!',
                    'type'    => 'number',
                    'via'     => base64_encode(Crypt::encryptString($goc->user_phNumber)),
                ]);
            }
        }
        // $goc->user_email
        // $goc->user_phNumber
        // $checkExistingUserData = User::where
        $inputData = session('InputData');
        // dd($inputData);
        function isPhoneNumber($input)
        {
            return preg_match('/^\d{10}$/', $input);
        }
        function isEmail($input)
        {
            return filter_var($input, FILTER_VALIDATE_EMAIL);
        }

        $isEmail       = isEmail($inputData);
        $isPhoneNumber = isPhoneNumber($inputData);
        // dd($isEmail);
        // dd($isPhoneNumber);
        $method = "";
        if ($isPhoneNumber) {
            // dd("login by number");
            $method = "Number";
        } else if ($isEmail) {
            // dd("login by Email");
            $method = "Email";
        }
        // if($goc->user_desig =="Customer"){

        // }
        $profile_image  = " ";
        $name           = $goc->user_first_name . ' ' . $goc->user_last_name;
        $hashedPassword = Hash::make($goc->uPassword);
        $user           = User::create([
            'role_id'          => 2,
            'module_id'        => 2,
            'name'             => $name,
            'first_name'       => $goc->user_first_name,
            'last_name'        => $goc->user_last_name,
            'email'            => isset($goc->user_email) ? $goc->user_email : Session('InputData'),
            'gender'           => '',
            'phone'            => isset($goc->user_phNumber) ? $goc->user_phNumber : Session('InputData'),
            'password'         => $hashedPassword,
            'designation'      => $goc->user_desig,
            'dob'              => '',
            'profile_image'    => $profile_image,
            'user_status'      => 'Active',
            'logged_in_status' => 'Login',
            'last_login_date'  => today_date_flat(),
            'last_login_time'  => today_time(),
            'created_at'       => today_date(),
            'updated_at'       => today_date(),
        ]);
        $emailController = app(EmailController::class);
        $emailController->successfulRegistration($user->email, $user->name);
        $userProfile = UserProfile::create([
            'user_id'   => $user->u_id,
            'role_id'   => $user->role_id,
            'module_id' => $user->module_id,
            'date'      => today_date(),
            'time'      => today_time(),
            'ip'        => get_client_ip(),
            'browser'   => get_client_browser(),
        ]);
        if ($goc->user_desig == "PandBusiness") {
            $BussinessUserProfile = UserBusinessProfile::create([
                'u_id'       => $user->u_id,
                'role_id'    => $user->role_id,
                'module_id'  => $user->module_id,
                'bus_name'   => '',
                'bus_status' => 'Pending',
                'date'       => today_date(),
                'time'       => today_time(),
                'ip'         => get_client_ip(),
                'browser'    => get_client_browser(),
            ]);
        }

        if ($method == "Email") {
            $checkEmailExist = GocNewsletter::where('news_email', $inputData)->exists();
            if ($checkEmailExist == true) {
                $data = GocNewsletter::where('news_email', $inputData)->update([
                    'reg_status' => 'Registered',
                ]);
            } else {
                $newSubscription = GocNewsletter::create([
                    'u_id'         => $user->u_id,
                    'role_id'      => $user->role_id,
                    'module_id'    => $user->module_id,
                    'news_email'   => $inputData,
                    'news_type'    => 'Subscriber',
                    'news_status'  => 'subscribed',
                    'news_source'  => 'Website',
                    'reg_status'   => 'Registered',
                    'news_date'    => today_date(),
                    'news_time'    => today_time(),
                    'news_ip'      => get_client_ip(),
                    'news_browser' => get_client_browser(),
                ]);
            }
            $checkNumberExist = GocWhatsapp::where('wa_mobile_number', $goc->user_phNumber)->exists();
            if ($checkNumberExist == true) {
                $data = GocWhatsapp::where('wa_mobile_number', $goc->user_phNumber)->update([
                    'reg_status' => 'Registered',
                ]);
            } else {
                $newSubscription = GocWhatsapp::create([
                    'u_id'             => $user->u_id,
                    'role_id'          => $user->role_id,
                    'module_id'        => $user->module_id,
                    'wa_country_code'  => $goc->country_code ? $goc->country_code : '',
                    'wa_mobile_number' => $goc->user_phNumber,
                    'wa_type'          => 'Subscriber',
                    'wa_status'        => 'subscribed',
                    'wa_source'        => 'Website',
                    'reg_status'       => 'Registered',
                    'wa_date'          => today_date(),
                    'wa_time'          => today_time(),
                    'wa_ip'            => get_client_ip(),
                    'wa_browser'       => get_client_browser(),
                ]);
            }
            // dd('user created and inside the email login phase');
            // dd( $user->email);
            // dd( $password);
            $userCheck = User::where('email', $user->email);
            // dd($userCheck);
            if ($userCheck && Hash::check($goc->uPassword, $user->password)) {
                // dd($user);
                Auth::login($user);
                $token = request()->user()->createToken('access-token');
                // dd("login Success");
            } else {
                // dd("login failed");
            }
            $update_crediantal = User::where('u_id', Auth::user()->u_id)->update(
                [
                    'last_login_date'  => today_date_flat(),
                    'last_login_time'  => today_time(),
                    'user_status'      => 'Active',
                    'logged_in_status' => "Login",
                ]
            );
            $api_login           = get_ip_detail(get_client_ip());
            $update_login_status = UserLoginHistory::updateOrCreate(
                [
                    'login_ip' => get_client_ip(),
                ],
                [
                    'u_id'          => Auth::user()->u_id,
                    'login_browser' => get_client_browser(),
                    'login_ip'      => get_client_ip(),
                    'login_date'    => today_date(),
                    'login_time'    => today_time(),
                    'login_os'      => getOS(),
                    'login_city'    => $api_login['city'],
                    'login_state'   => $api_login['state'],
                    'login_country' => $api_login['country'],
                    'login_zipcode' => $api_login['zipcode'],
                    'coordinate_x'  => $api_login['cor-x'],
                    'coordinate_y'  => $api_login['cor-y'],
                    'login_status'  => '1',
                ]
            );
            $UpdateTempUser = GocTempUser::where('signup_via', $inputData)->update([
                'user_created' => 'True',
            ]);
            return response()->json([
                'status' => 200,
            ]);
            // dd("Login Done Successfully");
        } else if ($method == "Number") {
            // dd("by number" , $inputData);
            $checkEmailExist = GocNewsletter::where('news_email', $goc->user_email)->exists();
            // dd($checkEmailExist);
            if ($checkEmailExist == true) {
                $data = GocNewsletter::where('news_email', $goc->user_email)->update([
                    'reg_status' => 'Registered',
                ]);
            } else {
                $newSubscription = GocNewsletter::create([
                    'u_id'         => $user->u_id,
                    'role_id'      => $user->role_id,
                    'module_id'    => $user->module_id,
                    'news_email'   => $goc->user_email,
                    'news_type'    => 'Subscriber',
                    'news_status'  => 'subscribed',
                    'news_source'  => 'Website',
                    'reg_status'   => 'Registered',
                    'news_date'    => today_date(),
                    'news_time'    => today_time(),
                    'news_ip'      => get_client_ip(),
                    'news_browser' => get_client_browser(),
                ]);
            }
            $checkNumberExist = GocWhatsapp::where('wa_mobile_number', $inputData)->exists();
            // dd($checkNumberExist);
            if ($checkNumberExist == true) {
                $data = GocWhatsapp::where('wa_mobile_number', $inputData)->update([
                    'reg_status' => 'Registered',
                ]);
            } else {
                $newSubscription = GocWhatsapp::create([
                    'u_id'             => $user->u_id,
                    'role_id'          => $user->role_id,
                    'module_id'        => $user->module_id,
                    'wa_country_code'  => $goc->country_code ? $goc->country_code : '',
                    'wa_mobile_number' => $inputData,
                    'wa_type'          => 'Subscriber',
                    'wa_status'        => 'subscribed',
                    'wa_source'        => 'Website',
                    'reg_status'       => 'Registered',
                    'wa_date'          => today_date(),
                    'wa_time'          => today_time(),
                    'wa_ip'            => get_client_ip(),
                    'wa_browser'       => get_client_browser(),
                ]);
            }
            $userCheck = User::where('email', $user->email);

            if ($userCheck && Hash::check($goc->uPassword, $user->password)) {
                Auth::login($user);
                $token = request()->user()->createToken('access-token');
                // dd("login Success");
            } else {
                // dd("login failed");
            }
            $update_crediantal = User::where('u_id', Auth::user()->u_id)->update(
                [
                    'last_login_date'  => today_date_flat(),
                    'last_login_time'  => today_time(),
                    'user_status'      => 'Active',
                    'logged_in_status' => "Login",
                ]
            );
            $api_login           = get_ip_detail(get_client_ip());
            $update_login_status = UserLoginHistory::updateOrCreate(
                [
                    'login_ip' => get_client_ip(),
                ],
                [
                    'u_id'          => Auth::user()->u_id,
                    'login_browser' => get_client_browser(),
                    'login_ip'      => get_client_ip(),
                    'login_date'    => today_date(),
                    'login_time'    => today_time(),
                    'login_os'      => getOS(),
                    'login_city'    => $api_login['city'],
                    'login_state'   => $api_login['state'],
                    'login_country' => $api_login['country'],
                    'login_zipcode' => $api_login['zipcode'],
                    'coordinate_x'  => $api_login['cor-x'],
                    'coordinate_y'  => $api_login['cor-y'],
                    'login_status'  => '1',
                ]
            );
            $UpdateTempUser = GocTempUser::where('signup_via', $inputData)->update([
                'user_created' => 'True',
            ]);
            return response()->json([
                'status' => 200,
            ]);
        } else {
            dd('Wrong Method found');
        }
    }
    public function syncSessionCart()
    {
        if (auth()->check()) {
            $userid      = auth()->user()->u_id;
            $sessionCart = session()->get('cart', []);

            if (! empty($sessionCart)) {
                foreach ($sessionCart as $key => $cartItem) {
                    $existingCartItem = GocCart::where('user_id', $userid)
                        ->where('item_id', $cartItem['item_id'])
                        ->where('item_type', $cartItem['item_type'])
                        ->first();

                    if ($existingCartItem) {
                        // Update quantity if the item already exists in the cart
                        $existingCartItem->increment('quantity', $cartItem['quantity']);
                    } else {
                        // Insert the item into the database cart
                        GocCart::create([
                            'user_id'   => $userid,
                            'item_id'   => $cartItem['item_id'],
                            'item_type' => $cartItem['item_type'],
                            'quantity'  => $cartItem['quantity'],
                            'role_id'   => auth()->user()->role_id,
                            'module_id' => auth()->user()->module_id,
                            'date'      => today_date(),
                            'time'      => today_time(),
                            'ip'        => get_client_ip(),
                            'browser'   => get_client_browser(),
                        ]);
                    }
                }

                // Clear the session cart after syncing
                session()->forget('cart');
            }
        }
    }

    // public function homepage_login_post(Request $goc, string $source = null)
    // {
    //     if (auth()->check()) {
    //         $reset_prev_history = UserLoginHistory::where('u_id', Auth::user()->u_id)->where('login_ip', get_client_ip())->update([
    //             'login_status' => '0',
    //             'logout_date'  => today_date(),
    //             'logout_time'  => today_time(),
    //         ]);
    //         $user_logout = User::where('u_id', Auth::user()->u_id)->update(['logged_in_status' => 'Logout', 'user_status' => 'Inactive']);
    //         Session::flush();
    //         Auth::logout();
    //         // dd(auth()->check());
    //     }
    //     // dd($goc);
    //     $checkExistNumber = GocTempUser::where('signup_via', $goc->ph_number)->exists();
    //     // dd($checkExistNumber);
    //     if ($checkExistNumber == true) {
    //         // dd('entered');
    //         $userByNo = GocTempUser::where('signup_via', $goc->ph_number)->first();
    //         // dd($userByNo);
    //         if ($userByNo->temp_otp_verified == 'False') {
    //             if ($userByNo->temp_otp_status == "Sent") {
    //                 // dd('sent phase');
    //                 $phone_number = $goc->ph_number;
    //                 // dd("sent phase");
    //                 Session::forget('otp');
    //                 $msg = "Wait Until Timer Complete";
    //                 Session::forget('msg');
    //                 Session::put('msg', $msg);
    //                 return view('frontend.pages.user-signup-otp', compact('msg', 'phone_number'));
    //             } else {
    //                 // dd('unsent phase');
    //                 Session::forget('msg');
    //                 $otp = $userByNo->temp_otp;
    //                 Session::forget('phone');
    //                 Session::put('phone', $goc->ph_number);
    //                 $phone_number = $goc->ph_number;
    //                 Session::put('otp', $otp);
    //                 $tempUser = GocTempUser::where('signup_via', $goc->ph_number)->update([
    //                     'signup_via'        => $goc->ph_number,
    //                     'temp_otp'          => $otp,
    //                     'temp_otp_status'   => 'Sent',
    //                     'temp_otp_verified' => 'False',
    //                     'date'              => today_date(),
    //                     'time'              => today_time(),
    //                     'ip'                => get_client_ip(),
    //                     'browser'           => get_client_browser(),
    //                 ]);
    //                 if (filter_var($userByNo->signup_via, FILTER_VALIDATE_EMAIL)) {
    //                     $emailController = app(EmailController::class);
    //                     $emailController->sendOtpEmail($otp, $userByNo->signup_via);
    //                 } else {
    //                     $smscontroller = app(SmsController::class);
    //                     $resp          = $smscontroller->sendSms([$userByNo->signup_via], $otp);
    //                 }
    //                 return view('frontend.pages.user-signup-otp', compact('otp', 'phone_number'));
    //             }
    //         } else if ($userByNo->temp_otp_verified == 'True') {
    //             if ($userByNo->user_created == 'True') {
    //                 // dd('entered');
    //                 $inputData = $goc->ph_number;
    //                 function isPhoneNumber($input)
    //                 {
    //                     return preg_match('/^\d{10}$/', $input);
    //                 }
    //                 function isEmail($input)
    //                 {
    //                     return filter_var($input, FILTER_VALIDATE_EMAIL);
    //                 }
    //                 $isEmail       = isEmail($inputData);
    //                 $isPhoneNumber = isPhoneNumber($inputData);
    //                 $method        = "";
    //                 if ($isPhoneNumber) {
    //                     // dd("login by number");
    //                     $method    = "Number";
    //                     $userCheck = User::where('phone', $inputData)->where('module_id', '2')->first();
    //                     $formPass  = $goc->password;
    //                     // dd($userCheck);
    //                     if ($formPass) {
    //                         if ($userCheck && Hash::check($formPass, $userCheck->password)) {
    //                             Auth::login($userCheck);
    //                             $this->syncSessionCart();
    //                             $token             = request()->user()->createToken('access-token');
    //                             $update_crediantal = User::where('u_id', Auth::user()->u_id)->update(
    //                                 [
    //                                     'last_login_date'  => today_date_flat(),
    //                                     'last_login_time'  => today_time(),
    //                                     'user_status'      => 'Active',
    //                                     'logged_in_status' => "Login",
    //                                 ]
    //                             );
    //                             $api_login           = get_ip_detail(get_client_ip());
    //                             $update_login_status = UserLoginHistory::updateOrCreate(
    //                                 [
    //                                     'login_ip' => get_client_ip(),
    //                                 ],
    //                                 [
    //                                     'u_id'          => Auth::user()->u_id,
    //                                     'login_browser' => get_client_browser(),
    //                                     'login_ip'      => get_client_ip(),
    //                                     'login_date'    => today_date(),
    //                                     'login_time'    => today_time(),
    //                                     'login_os'      => getOS(),
    //                                     'login_city'    => $api_login['city'],
    //                                     'login_state'   => $api_login['state'],
    //                                     'login_country' => $api_login['country'],
    //                                     'login_zipcode' => $api_login['zipcode'],
    //                                     'coordinate_x'  => $api_login['cor-x'],
    //                                     'coordinate_y'  => $api_login['cor-y'],
    //                                     'login_status'  => '1',
    //                                 ]
    //                             );
    //                             if ($source == 'product_checkout') {
    //                                 return response()->json([
    //                                     'status' => 200,
    //                                     'source' => $source,
    //                                 ]);
    //                             } else if ($source == 'health_forum') {
    //                                 // dd('health forum section');
    //                                 return response()->json([
    //                                     'status' => 200,
    //                                 ]);
    //                                 // return redirect()->route('health_forum', ['source' => $source]);
    //                             } else if ($source == 'health_forum_details') {
    //                                 // dd('health forum details section');
    //                                 $query_id = $goc->query_id;
    //                                 // return redirect()->route('health_forum_details', ['query_id' => $query_id, 'source' => $source]);
    //                                 return response()->json([
    //                                     'status'   => 200,
    //                                     'query_id' => $query_id,
    //                                     'source'   => $source,
    //                                 ]);
    //                             } else if ($source == 'events_search') {
    //                                 // dd('health forum details section');
    //                                 $demo = true;
    //                                 Session::put('demo', $demo);
    //                                 $query_id = $goc->query_id;
    //                                 // return redirect()->route('health_forum_details', ['query_id' => $query_id, 'source' => $source]);
    //                                 return response()->json([
    //                                     'status'   => 200,
    //                                     'query_id' => $query_id,
    //                                     'source'   => $source,
    //                                 ]);
    //                             } else if ($source == 'event_join_request') {
    //                                 // dd('phone number event_join_request');
    //                                 Session::forget('demo');
    //                                 Session::put('demo', true);
    //                                 $query_id = $goc->query_id;
    //                                 return response()->json([
    //                                     'status' => 200,
    //                                     'source' => $source,
    //                                 ]);
    //                                 // return redirect()->route('health_forum_details', ['query_id' => $query_id, 'source' => $source]);
    //                             } else if ($source == 'blog_post') {
    //                                 return response()->json([
    //                                     'status'  => 200,
    //                                     'source'  => $source,
    //                                     'cmt_msg' => $goc->blog_cmt,
    //                                 ]);
    //                             } else if ($source == 'blog_post_comment') {
    //                                 return response()->json([
    //                                     'status' => 200,
    //                                     'source' => $source,
    //                                 ]);
    //                             } else if ($source == 'shorts') {
    //                                 return response()->json([
    //                                     'status' => 200,
    //                                     'source' => $source,
    //                                 ]);
    //                             } else if ($source == 'infographics') {
    //                                 return response()->json([
    //                                     'status' => 200,
    //                                     'source' => $source,
    //                                 ]);
    //                             } else if ($source == 'listicle') {
    //                                 return response()->json([
    //                                     'status' => 200,
    //                                     'source' => $source,
    //                                 ]);
    //                             } else if ($source == 'Resources') {
    //                                 return response()->json([
    //                                     'status' => 200,
    //                                     'source' => $source,
    //                                 ]);
    //                             } else if ($source == 'blog_details') {
    //                                 return response()->json([
    //                                     'status' => 200,
    //                                     'source' => $source,
    //                                 ]);
    //                             } else if ($source == 'all_product') {
    //                                 $product_id  = $goc->product_id;
    //                                 $action_type = $goc->action_type;
    //                                 $user_id     = Auth::user()->u_id;

    //                                 // Check if the wishlist entry already exists for the user and product
    //                                 $existingWishlist = GocWishList::where('u_id', $user_id)
    //                                     ->where('product_id', $product_id)
    //                                     ->first();

    //                                 if (! $existingWishlist) {
    //                                     // Create a new wishlist entry if not already present
    //                                     $update_wishlist = GocWishList::create([
    //                                         'u_id'       => $user_id,
    //                                         'role_id'    => Auth::user()->role_id,
    //                                         'module_id'  => Auth::user()->module_id,
    //                                         'product_id' => $product_id,
    //                                         'date'       => today_date(),
    //                                         'time'       => today_time(),
    //                                         'ip'         => get_client_ip(),
    //                                         'browser'    => get_client_browser(),
    //                                     ]);
    //                                 }

    //                                 // return redirect()->route('health_forum_details', ['query_id' => $query_id, 'source' => $source]);
    //                                 return response()->json([
    //                                     'status'      => 200,
    //                                     'action_type' => $action_type,
    //                                     'source'      => $source,
    //                                 ]);
    //                             } else {
    //                                 // dd('else part');
    //                                 // return redirect('user-dashboard');
    //                                 return response()->json([
    //                                     'status' => 200,
    //                                 ]);
    //                             }
    //                         } else {
    //                             if ($source == 'health_forum') {
    //                                 return response()->json([
    //                                     'status' => 400,
    //                                 ]);
    //                             } else if ($source == 'health_forum_details') {
    //                                 $query_id = $goc->query_id;
    //                                 return response()->json([
    //                                     'status'   => 400,
    //                                     'query_id' => $query_id,
    //                                     'source'   => $source,
    //                                 ]);
    //                             } else if ($source == 'all_product') {
    //                                 // dd('whishlisting without login email');
    //                                 $query_id = $goc->product_id;
    //                                 // return redirect()->route('health_forum_details', ['query_id' => $query_id, 'source' => $source]);
    //                                 return response()->json([
    //                                     'status'   => 200,
    //                                     'query_id' => $query_id,
    //                                     'source'   => $source,
    //                                 ]);
    //                             } else if ($source == 'blog_post') {
    //                                 return response()->json([
    //                                     'status' => 400,
    //                                     'source' => $source,
    //                                 ]);
    //                             } else if ($source == 'blog_post_comment') {
    //                                 return response()->json([
    //                                     'status' => 400,
    //                                     'source' => $source,
    //                                 ]);
    //                             } else if ($source == 'shorts') {
    //                                 return response()->json([
    //                                     'status' => 400,
    //                                     'source' => $source,
    //                                 ]);
    //                             } else if ($source == 'infographics') {
    //                                 return response()->json([
    //                                     'status' => 400,
    //                                     'source' => $source,
    //                                 ]);
    //                             } else if ($source == 'listicle') {
    //                                 return response()->json([
    //                                     'status' => 400,
    //                                     'source' => $source,
    //                                 ]);
    //                             } else if ($source == 'Resources') {
    //                                 return response()->json([
    //                                     'status' => 400,
    //                                     'source' => $source,
    //                                 ]);
    //                             } else if ($source == 'blog_details') {
    //                                 return response()->json([
    //                                     'status' => 400,
    //                                     'source' => $source,
    //                                 ]);
    //                             } else {
    //                                 // dd('login failed');
    //                                 return response()->json([
    //                                     'status' => 404,
    //                                 ]);
    //                             }
    //                         }
    //                     } else {
    //                         // dd("no password found");
    //                         $exist = true;
    //                         return view('frontend.pages.user-signup', compact('inputData', 'exist'));
    //                         // return redirect()->route('homepage_signup', [
    //                         //     'inputData' => $inputData,
    //                         //     'exist' => $exist
    //                         // ]);
    //                     }
    //                 } else if ($isEmail) {
    //                     // dd("login by Email");
    //                     $method    = "Email";
    //                     $userCheck = User::where('email', $inputData)->where('module_id', '2')->first();
    //                     // dd($userCheck);
    //                     // dd($goc);
    //                     $formPass = $goc->password;
    //                     // dd(Hash::check($formPass,$userCheck->password));
    //                     if ($formPass) {
    //                         if ($userCheck && Hash::check($formPass, $userCheck->password)) {
    //                             // dd($source);
    //                             Auth::login($userCheck);
    //                             $this->syncSessionCart();
    //                             $token = request()->user()->createToken('access-token');
    //                             // dd(Auth::user());
    //                             $update_crediantal = User::where('u_id', Auth::user()->u_id)->update(
    //                                 [
    //                                     'last_login_date'  => today_date_flat(),
    //                                     'last_login_time'  => today_time(),
    //                                     'user_status'      => 'Active',
    //                                     'logged_in_status' => "Login",
    //                                 ]
    //                             );
    //                             $api_login           = get_ip_detail(get_client_ip());
    //                             $update_login_status = UserLoginHistory::updateOrCreate(
    //                                 [
    //                                     'login_ip' => get_client_ip(),
    //                                 ],
    //                                 [
    //                                     'u_id'          => Auth::user()->u_id,
    //                                     'login_browser' => get_client_browser(),
    //                                     'login_ip'      => get_client_ip(),
    //                                     'login_date'    => today_date(),
    //                                     'login_time'    => today_time(),
    //                                     'login_os'      => getOS(),
    //                                     'login_city'    => $api_login['city'],
    //                                     'login_state'   => $api_login['state'],
    //                                     'login_country' => $api_login['country'],
    //                                     'login_zipcode' => $api_login['zipcode'],
    //                                     'coordinate_x'  => $api_login['cor-x'],
    //                                     'coordinate_y'  => $api_login['cor-y'],
    //                                     'login_status'  => '1',
    //                                 ]
    //                             );
    //                             if ($source == 'product_checkout') {
    //                                 return response()->json([
    //                                     'status' => 200,
    //                                     'source' => $source,
    //                                 ]);
    //                             } else if ($source == 'health_forum') {
    //                                 // dd('health forum section');
    //                                 // return redirect()->route('health_forum', ['source' => $source]);
    //                                 return response()->json([
    //                                     'status' => 200,
    //                                 ]);
    //                             } else if ($source == 'health_forum_details') {
    //                                 // dd('health forum details section');
    //                                 $query_id = $goc->query_id;
    //                                 // return redirect()->route('health_forum_details', ['query_id' => $query_id, 'source' => $source]);
    //                                 return response()->json([
    //                                     'status'   => 200,
    //                                     'query_id' => $query_id,
    //                                     'source'   => $source,
    //                                 ]);
    //                             } else if ($source == 'all_product') {
    //                                 // action_type,product_id
    //                                 $product_id  = $goc->product_id;
    //                                 $action_type = $goc->action_type;
    //                                 $user_id     = Auth::user()->u_id;

    //                                 // Check if the wishlist entry already exists for the user and product
    //                                 $existingWishlist = GocWishList::where('u_id', $user_id)
    //                                     ->where('product_id', $product_id)
    //                                     ->first();

    //                                 if (! $existingWishlist) {
    //                                     // Create a new wishlist entry if not already present
    //                                     $update_wishlist = GocWishList::create([
    //                                         'u_id'       => $user_id,
    //                                         'role_id'    => Auth::user()->role_id,
    //                                         'module_id'  => Auth::user()->module_id,
    //                                         'product_id' => $product_id,
    //                                         'date'       => today_date(),
    //                                         'time'       => today_time(),
    //                                         'ip'         => get_client_ip(),
    //                                         'browser'    => get_client_browser(),
    //                                     ]);
    //                                 }

    //                                 // return redirect()->route('health_forum_details', ['query_id' => $query_id, 'source' => $source]);
    //                                 return response()->json([
    //                                     'status'      => 200,
    //                                     'action_type' => $action_type,
    //                                     'source'      => $source,
    //                                 ]);
    //                             } else if ($source == 'events_search') {
    //                                 Session::put('demo', true);
    //                                 $query_id = $goc->query_id;
    //                                 // return redirect()->route('health_forum_details', ['query_id' => $query_id, 'source' => $source]);
    //                                 return response()->json([
    //                                     'status'   => 200,
    //                                     'query_id' => $query_id,
    //                                     'source'   => $source,
    //                                 ]);
    //                             } else if ($source == 'event_join_request') {
    //                                 // dd('email event_join_request');
    //                                 Session::forget('demo');
    //                                 Session::put('demo', true);
    //                                 $query_id = $goc->query_id;
    //                                 return response()->json([
    //                                     'status' => 200,
    //                                     'source' => $source,
    //                                 ]);
    //                                 // return redirect()->route('health_forum_details', ['query_id' => $query_id, 'source' => $source]);
    //                             } else if ($source == 'blog_post') {
    //                                 return response()->json([
    //                                     'status'  => 200,
    //                                     'source'  => $source,
    //                                     'cmt_msg' => $goc->blog_cmt,
    //                                 ]);
    //                             } else if ($source == 'blog_post_comment') {
    //                                 return response()->json([
    //                                     'status' => 200,
    //                                     'source' => $source,
    //                                 ]);
    //                             } else if ($source == 'shorts') {
    //                                 return response()->json([
    //                                     'status' => 200,
    //                                     'source' => $source,
    //                                 ]);
    //                             } else if ($source == 'infographics') {
    //                                 return response()->json([
    //                                     'status' => 200,
    //                                     'source' => $source,
    //                                 ]);
    //                             } else if ($source == 'listicle') {
    //                                 return response()->json([
    //                                     'status' => 200,
    //                                     'source' => $source,
    //                                 ]);
    //                             } else if ($source == 'Resources') {
    //                                 return response()->json([
    //                                     'status' => 200,
    //                                     'source' => $source,
    //                                 ]);
    //                             } else if ($source == 'blog_details') {
    //                                 return response()->json([
    //                                     'status' => 200,
    //                                     'source' => $source,
    //                                 ]);
    //                             } else {
    //                                 // dd('else part email');
    //                                 // return redirect('user-dashboard');
    //                                 return response()->json([
    //                                     'status' => 200,
    //                                 ]);
    //                             }
    //                         } else {
    //                             if ($source == 'health_forum') {
    //                                 return response()->json([
    //                                     'status' => 400,
    //                                 ]);
    //                             } else if ($source == 'health_forum_details') {
    //                                 $query_id = $goc->query_id;
    //                                 return response()->json([
    //                                     'status'   => 400,
    //                                     'query_id' => $query_id,
    //                                     'source'   => $source,
    //                                 ]);
    //                             } else if ($source == 'blog_post') {
    //                                 return response()->json([
    //                                     'status' => 400,
    //                                     'source' => $source,
    //                                 ]);
    //                             } else if ($source == 'blog_post_comment') {
    //                                 return response()->json([
    //                                     'status' => 400,
    //                                     'source' => $source,
    //                                 ]);
    //                             } else if ($source == 'shorts') {
    //                                 return response()->json([
    //                                     'status' => 400,
    //                                     'source' => $source,
    //                                 ]);
    //                             } else if ($source == 'infographics') {
    //                                 return response()->json([
    //                                     'status' => 400,
    //                                     'source' => $source,
    //                                 ]);
    //                             } else if ($source == 'listicle') {
    //                                 return response()->json([
    //                                     'status' => 400,
    //                                     'source' => $source,
    //                                 ]);
    //                             } else if ($source == 'Resources') {
    //                                 return response()->json([
    //                                     'status' => 400,
    //                                     'source' => $source,
    //                                 ]);
    //                             } else if ($source == 'blog_details') {
    //                                 return response()->json([
    //                                     'status' => 400,
    //                                     'source' => $source,
    //                                 ]);
    //                             } else {
    //                                 // dd('login failed');
    //                                 return response()->json([
    //                                     'status' => 404,
    //                                 ]);
    //                             }
    //                         }
    //                     } else {
    //                         // return response()->json([
    //                         //     'status' => 304
    //                         // ]);
    //                         // dd($inputData);
    //                         $exist = true;
    //                         return view('frontend.pages.user-signup', compact('inputData', 'exist'));
    //                     }
    //                 }
    //             } else {
    //                 // dd($userByNo->signup_via);
    //                 $loginData = $userByNo->signup_via;
    //                 session::forget('InputData');
    //                 session::put('InputData', $goc->ph_number);
    //                 // dd('move to user form');
    //                 return view('frontend.pages.user-details-form');
    //             }
    //         }
    //     } else if ($checkExistNumber == false && $source == 'login') {
    //         return response()->json([
    //             'status' => 404,
    //         ]);
    //     } else if ($checkExistNumber == false && $source == 'health_forum') {
    //         return response()->json([
    //             'status' => 404,
    //         ]);
    //     } else if ($checkExistNumber == false && $source == 'health_forum_details') {
    //         return response()->json([
    //             'status' => 404,
    //         ]);
    //     } else if ($checkExistNumber == false && $source == 'shorts') {
    //         return response()->json([
    //             'status' => 404,
    //         ]);
    //     } else if ($checkExistNumber == false && $source == 'infographics') {
    //         return response()->json([
    //             'status' => 404,
    //         ]);
    //     } else if ($checkExistNumber == false && $source == 'listicle') {
    //         return response()->json([
    //             'status' => 404,
    //         ]);
    //     } else if ($checkExistNumber == false && $source == 'Resources') {
    //         return response()->json([
    //             'status' => 404,
    //         ]);
    //     } else if ($checkExistNumber == false && $source == 'blog_details') {
    //         return response()->json([
    //             'status' => 404,
    //         ]);
    //     } else {
    //         // dd("not exist");
    //         $otp = rand(1000, 9999);
    //         Session::forget('phone');
    //         Session::forget('otp');
    //         Session::forget('msg');
    //         Session::put('phone', $goc->ph_number);
    //         $phone_number = $goc->ph_number;
    //         Session::put('otp', $otp);
    //         $tempUser = GocTempUser::create([
    //             'signup_via'        => $goc->ph_number,
    //             'temp_otp'          => $otp,
    //             'temp_otp_status'   => 'sent',
    //             'temp_otp_verified' => 'False',
    //             'user_created'      => 'False',
    //             'date'              => today_date(),
    //             'time'              => today_time(),
    //             'ip'                => get_client_ip(),
    //             'browser'           => get_client_browser(),
    //         ]);
    //         if ($tempUser) {
    //             if (filter_var($goc->ph_number, FILTER_VALIDATE_EMAIL)) {
    //                 $emailController = app(EmailController::class);
    //                 $emailController->sendOtpEmail($otp, $goc->ph_number);
    //             } else {
    //                 $smscontroller = app(SmsController::class);
    //                 $resp          = $smscontroller->sendSms([$goc->ph_number], $otp);
    //             }
    //             return view('frontend.pages.user-signup-otp', compact('otp', 'phone_number'));
    //         } else {
    //             dd("temprary user login failed");
    //         }
    //     }
    // }
    ////////////////////////////////start////////////////////////////////////////////////////
    private function handleTempUserLogin($goc, $inputData, $source)
    {
        // dd($goc);
        $checkExistNumber = GocTempUser::where('signup_via', $goc->ph_number)->exists();
        if ($checkExistNumber == true) {
            // dd('entered');
            $userByNo = GocTempUser::where('signup_via', $goc->ph_number)->first();
            // dd($userByNo);
            if ($userByNo->temp_otp_verified == 'False') {
                if ($userByNo->temp_otp_status == "Sent") {
                    // dd('sent phase');
                    $phone_number = $goc->ph_number;
                    // dd("sent phase");
                    Session::forget('otp');
                    $msg = "Wait Until Timer Complete";
                    Session::forget('msg');
                    Session::put('msg', $msg);
                    return view('frontend.pages.user-signup-otp', compact('msg', 'phone_number'));
                } else {
                    // dd('unsent phase');
                    Session::forget('msg');
                    $otp = $userByNo->temp_otp;
                    Session::forget('phone');
                    Session::put('phone', $goc->ph_number);
                    $phone_number = $goc->ph_number;
                    Session::put('otp', $otp);
                    $tempUser = GocTempUser::where('signup_via', $goc->ph_number)->update([
                        'signup_via'        => $goc->ph_number,
                        'temp_otp'          => $otp,
                        'temp_otp_status'   => 'Sent',
                        'temp_otp_verified' => 'False',
                        'date'              => today_date(),
                        'time'              => today_time(),
                        'ip'                => get_client_ip(),
                        'browser'           => get_client_browser(),
                    ]);
                    if (filter_var($userByNo->signup_via, FILTER_VALIDATE_EMAIL)) {
                        $emailController = app(EmailController::class);
                        $emailController->sendOtpEmail($otp, $userByNo->signup_via);
                    } else {
                        $smscontroller = app(SmsController::class);
                        $resp          = $smscontroller->sendSms([$userByNo->signup_via], $otp);
                    }
                    return view('frontend.pages.user-signup-otp', compact('otp', 'phone_number'));
                }
            } else if ($userByNo->temp_otp_verified == 'True') {
                if ($userByNo->user_created !== 'True') {
                    $loginData = $userByNo->signup_via;
                    session::forget('InputData');
                    session::put('InputData', $goc->ph_number);
                    return view('frontend.pages.user-details-form');
                }
            }
        } else if ($checkExistNumber == false && $source == 'login') {
            return response()->json([
                'status' => 404,
            ]);
        } else if ($checkExistNumber == false && $source == 'health_forum') {
            return response()->json([
                'status' => 404,
            ]);
        } else if ($checkExistNumber == false && $source == 'health_forum_details') {
            return response()->json([
                'status' => 404,
            ]);
        } else if ($checkExistNumber == false && $source == 'shorts') {
            return response()->json([
                'status' => 404,
            ]);
        } else if ($checkExistNumber == false && $source == 'infographics') {
            return response()->json([
                'status' => 404,
            ]);
        } else if ($checkExistNumber == false && $source == 'listicle') {
            return response()->json([
                'status' => 404,
            ]);
        } else if ($checkExistNumber == false && $source == 'Resources') {
            return response()->json([
                'status' => 404,
            ]);
        } else if ($checkExistNumber == false && $source == 'blog_details') {
            return response()->json([
                'status' => 404,
            ]);
        } else {
            // $goc->validate([
            //     'g-recaptcha-response'=> [new Recaptcha]
            // ]);

            // request()->validate([
            //     'g-recaptcha-response' => [new Recaptcha]
            // ]);

            $validator = Validator::make($goc->all(), [
                'g-recaptcha-response' => [new Recaptcha],
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors(['recaptcha' => $validator->errors()->first('g-recaptcha-response')])
                    ->withInput();
            }

            // $recaptchaResponse = request('g-recaptcha-response');
            // $secretKey         = env('GOOGLE_RECAPTCHA_SECRET_KEY');

            // $verifyResponse = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            //     'secret'   => $secretKey,
            //     'response' => $recaptchaResponse,
            //     'remoteip' => request()->ip(),
            // ]);

            // $responseData = $verifyResponse->json();

            // if (! $responseData['success']) {
            //     return back()->with('error', 'reCAPTCHA verification failed. Please try again.');
            // }
            // dd("not exist");
            $otp = rand(1000, 9999);
            Session::forget('phone');
            Session::forget('otp');
            Session::forget('msg');
            Session::put('phone', $goc->ph_number);
            $phone_number = $goc->ph_number;
            Session::put('otp', $otp);
            $tempUser = GocTempUser::create([
                'signup_via'        => $goc->ph_number,
                'temp_otp'          => $otp,
                'temp_otp_status'   => 'sent',
                'temp_otp_verified' => 'False',
                'user_created'      => 'False',
                'date'              => today_date(),
                'time'              => today_time(),
                'ip'                => get_client_ip(),
                'browser'           => get_client_browser(),
            ]);
            if ($tempUser) {
                if (filter_var($goc->ph_number, FILTER_VALIDATE_EMAIL)) {
                    $emailController = app(EmailController::class);
                    $emailController->sendOtpEmail($otp, $goc->ph_number);
                } else {
                    $smscontroller = app(SmsController::class);
                    $resp          = $smscontroller->sendSms([$goc->ph_number], $otp);
                }
                return view('frontend.pages.user-signup-otp', compact('otp', 'phone_number'));
            } else {
                dd("temprary user login failed");
            }
        }
    }
    public function homepage_login_post(Request $goc, string $source = null)
    {
        // dd($goc);
        if (auth()->check()) {
            $reset_prev_history = UserLoginHistory::where('u_id', Auth::user()->u_id)->where('login_ip', get_client_ip())->update([
                'login_status' => '0',
                'logout_date'  => today_date(),
                'logout_time'  => today_time(),
            ]);
            $user_logout = User::where('u_id', Auth::user()->u_id)->update(['logged_in_status' => 'Logout', 'user_status' => 'Inactive']);
            Session::flush();
            Auth::logout();
        }
        $inputData = $goc->ph_number;
        function isPhoneNumberCheck($input)
        {
            return preg_match('/^\d{10}$/', $input);
        }
        function isEmailCheck($input)
        {
            return filter_var($input, FILTER_VALIDATE_EMAIL);
        }
        $isEmail       = isEmailCheck($inputData);
        $isPhoneNumber = isPhoneNumberCheck($inputData);
        if ($isPhoneNumber) {
            $method    = "Number";
            $userCheck = User::where('phone', $inputData)->where('module_id', '2')->first();
            $formPass  = $goc->password;
            if ($formPass) {
                if ($userCheck && Hash::check($formPass, $userCheck->password)) {
                    Auth::login($userCheck);
                    $this->syncSessionCart();
                    $token             = request()->user()->createToken('access-token');
                    $update_crediantal = User::where('u_id', Auth::user()->u_id)->update(
                        [
                            'last_login_date'  => today_date_flat(),
                            'last_login_time'  => today_time(),
                            'user_status'      => 'Active',
                            'logged_in_status' => "Login",
                        ]
                    );
                    $api_login           = get_ip_detail(get_client_ip());
                    $update_login_status = UserLoginHistory::updateOrCreate(
                        [
                            'login_ip' => get_client_ip(),
                        ],
                        [
                            'u_id'          => Auth::user()->u_id,
                            'login_browser' => get_client_browser(),
                            'login_ip'      => get_client_ip(),
                            'login_date'    => today_date(),
                            'login_time'    => today_time(),
                            'login_os'      => getOS(),
                            'login_city'    => $api_login['city'],
                            'login_state'   => $api_login['state'],
                            'login_country' => $api_login['country'],
                            'login_zipcode' => $api_login['zipcode'],
                            'coordinate_x'  => $api_login['cor-x'],
                            'coordinate_y'  => $api_login['cor-y'],
                            'login_status'  => '1',
                        ]
                    );
                    if ($source == 'product_checkout') {
                        return response()->json([
                            'status' => 200,
                            'source' => $source,
                        ]);
                    } else if ($source == 'health_forum') {
                        return response()->json([
                            'status' => 200,
                        ]);
                    } else if ($source == 'health_forum_details') {
                        $query_id = $goc->query_id;
                        return response()->json([
                            'status'   => 200,
                            'query_id' => $query_id,
                            'source'   => $source,
                        ]);
                    } else if ($source == 'events_search') {
                        $demo = true;
                        Session::put('demo', $demo);
                        $query_id = $goc->query_id;
                        return response()->json([
                            'status'   => 200,
                            'query_id' => $query_id,
                            'source'   => $source,
                        ]);
                    } else if ($source == 'event_join_request') {
                        Session::forget('demo');
                        Session::put('demo', true);
                        $query_id = $goc->query_id;
                        return response()->json([
                            'status' => 200,
                            'source' => $source,
                        ]);
                    } else if ($source == 'blog_post') {
                        return response()->json([
                            'status'  => 200,
                            'source'  => $source,
                            'cmt_msg' => $goc->blog_cmt,
                        ]);
                    } else if ($source == 'blog_post_comment') {
                        return response()->json([
                            'status' => 200,
                            'source' => $source,
                        ]);
                    } else if ($source == 'shorts') {
                        return response()->json([
                            'status' => 200,
                            'source' => $source,
                        ]);
                    } else if ($source == 'infographics') {
                        return response()->json([
                            'status' => 200,
                            'source' => $source,
                        ]);
                    } else if ($source == 'listicle') {
                        return response()->json([
                            'status' => 200,
                            'source' => $source,
                        ]);
                    } else if ($source == 'Resources') {
                        return response()->json([
                            'status' => 200,
                            'source' => $source,
                        ]);
                    } else if ($source == 'blog_details') {
                        return response()->json([
                            'status' => 200,
                            'source' => $source,
                        ]);
                    } else if ($source == 'all_product') {
                        $product_id       = $goc->product_id;
                        $action_type      = $goc->action_type;
                        $user_id          = Auth::user()->u_id;
                        $existingWishlist = GocWishList::where('u_id', $user_id)
                            ->where('product_id', $product_id)
                            ->first();

                        if (! $existingWishlist) {
                            $update_wishlist = GocWishList::create([
                                'u_id'       => $user_id,
                                'role_id'    => Auth::user()->role_id,
                                'module_id'  => Auth::user()->module_id,
                                'product_id' => $product_id,
                                'date'       => today_date(),
                                'time'       => today_time(),
                                'ip'         => get_client_ip(),
                                'browser'    => get_client_browser(),
                            ]);
                        }
                        return response()->json([
                            'status'      => 200,
                            'action_type' => $action_type,
                            'source'      => $source,
                        ]);
                    } else {
                        return response()->json([
                            'status' => 200,
                        ]);
                    }
                } else {
                    if ($source == 'product_checkout') {
                        return response()->json([
                            'status' => 400,
                            'source' => $source,
                        ]);
                    } else if ($source == 'health_forum') {
                        return response()->json([
                            'status' => 400,
                        ]);
                    } else if ($source == 'health_forum_details') {
                        $query_id = $goc->query_id;
                        return response()->json([
                            'status'   => 400,
                            'query_id' => $query_id,
                            'source'   => $source,
                        ]);
                    } else if ($source == 'all_product') {
                        $query_id = $goc->product_id;
                        return response()->json([
                            'status'   => 200,
                            'query_id' => $query_id,
                            'source'   => $source,
                        ]);
                    } else if ($source == 'blog_post') {
                        return response()->json([
                            'status' => 400,
                            'source' => $source,
                        ]);
                    } else if ($source == 'blog_post_comment') {
                        return response()->json([
                            'status' => 400,
                            'source' => $source,
                        ]);
                    } else if ($source == 'shorts') {
                        return response()->json([
                            'status' => 400,
                            'source' => $source,
                        ]);
                    } else if ($source == 'infographics') {
                        return response()->json([
                            'status' => 400,
                            'source' => $source,
                        ]);
                    } else if ($source == 'listicle') {
                        return response()->json([
                            'status' => 400,
                            'source' => $source,
                        ]);
                    } else if ($source == 'Resources') {
                        return response()->json([
                            'status' => 400,
                            'source' => $source,
                        ]);
                    } else if ($source == 'blog_details') {
                        return response()->json([
                            'status' => 400,
                            'source' => $source,
                        ]);
                    } else if ($source == 'login') {
                        return response()->json([
                            'status' => 404,
                        ]);
                    } else {
                        return response()->json([
                            'status' => 404,
                        ]);
                    }
                }
            } else {
                if ($userCheck) {
                    $exist = true;
                    return view('frontend.pages.user-signup', compact('inputData', 'exist'));
                } else {
                    // dd("number going to another function");
                    return $this->handleTempUserLogin($goc, $inputData, $source);
                }
            }
        } else if ($isEmail) {
            $method    = "email";
            $userCheck = User::where('email', $inputData)->where('module_id', '2')->first();
            $formPass  = $goc->password;
            // dd(Hash::check($formPass, $userCheck->password));
            if ($formPass) {
                if ($userCheck && Hash::check($formPass, $userCheck->password)) {
                    Auth::login($userCheck);
                    $this->syncSessionCart();
                    $token             = request()->user()->createToken('access-token');
                    $update_crediantal = User::where('u_id', Auth::user()->u_id)->update(
                        [
                            'last_login_date'  => today_date_flat(),
                            'last_login_time'  => today_time(),
                            'user_status'      => 'Active',
                            'logged_in_status' => "Login",
                        ]
                    );
                    $api_login           = get_ip_detail(get_client_ip());
                    $update_login_status = UserLoginHistory::updateOrCreate(
                        [
                            'login_ip' => get_client_ip(),
                        ],
                        [
                            'u_id'          => Auth::user()->u_id,
                            'login_browser' => get_client_browser(),
                            'login_ip'      => get_client_ip(),
                            'login_date'    => today_date(),
                            'login_time'    => today_time(),
                            'login_os'      => getOS(),
                            'login_city'    => $api_login['city'],
                            'login_state'   => $api_login['state'],
                            'login_country' => $api_login['country'],
                            'login_zipcode' => $api_login['zipcode'],
                            'coordinate_x'  => $api_login['cor-x'],
                            'coordinate_y'  => $api_login['cor-y'],
                            'login_status'  => '1',
                        ]
                    );
                    if ($source == 'product_checkout') {
                        return response()->json([
                            'status' => 200,
                            'source' => $source,
                        ]);
                    } else if ($source == 'health_forum') {
                        return response()->json([
                            'status' => 200,
                        ]);
                    } else if ($source == 'health_forum_details') {
                        $query_id = $goc->query_id;
                        return response()->json([
                            'status'   => 200,
                            'query_id' => $query_id,
                            'source'   => $source,
                        ]);
                    } else if ($source == 'all_product') {
                        $product_id       = $goc->product_id;
                        $action_type      = $goc->action_type;
                        $user_id          = Auth::user()->u_id;
                        $existingWishlist = GocWishList::where('u_id', $user_id)
                            ->where('product_id', $product_id)
                            ->first();

                        if (! $existingWishlist) {
                            $update_wishlist = GocWishList::create([
                                'u_id'       => $user_id,
                                'role_id'    => Auth::user()->role_id,
                                'module_id'  => Auth::user()->module_id,
                                'product_id' => $product_id,
                                'date'       => today_date(),
                                'time'       => today_time(),
                                'ip'         => get_client_ip(),
                                'browser'    => get_client_browser(),
                            ]);
                        }
                        return response()->json([
                            'status'      => 200,
                            'action_type' => $action_type,
                            'source'      => $source,
                        ]);
                    } else if ($source == 'events_search') {
                        Session::put('demo', true);
                        $query_id = $goc->query_id;
                        return response()->json([
                            'status'   => 200,
                            'query_id' => $query_id,
                            'source'   => $source,
                        ]);
                    } else if ($source == 'event_join_request') {
                        Session::forget('demo');
                        Session::put('demo', true);
                        $query_id = $goc->query_id;
                        return response()->json([
                            'status' => 200,
                            'source' => $source,
                        ]);
                    } else if ($source == 'blog_post') {
                        return response()->json([
                            'status'  => 200,
                            'source'  => $source,
                            'cmt_msg' => $goc->blog_cmt,
                        ]);
                    } else if ($source == 'blog_post_comment') {
                        return response()->json([
                            'status' => 200,
                            'source' => $source,
                        ]);
                    } else if ($source == 'shorts') {
                        return response()->json([
                            'status' => 200,
                            'source' => $source,
                        ]);
                    } else if ($source == 'infographics') {
                        return response()->json([
                            'status' => 200,
                            'source' => $source,
                        ]);
                    } else if ($source == 'listicle') {
                        return response()->json([
                            'status' => 200,
                            'source' => $source,
                        ]);
                    } else if ($source == 'Resources') {
                        return response()->json([
                            'status' => 200,
                            'source' => $source,
                        ]);
                    } else if ($source == 'blog_details') {
                        return response()->json([
                            'status' => 200,
                            'source' => $source,
                        ]);
                    } else {
                        return response()->json([
                            'status' => 200,
                        ]);
                    }
                } else {
                    if ($source == 'product_checkout') {
                        return response()->json([
                            'status' => 400,
                            'source' => $source,
                        ]);
                    } else if ($source == 'health_forum') {
                        return response()->json([
                            'status' => 400,
                            'source' => $source,
                        ]);
                    } else if ($source == 'health_forum_details') {
                        $query_id = $goc->query_id;
                        return response()->json([
                            'status'   => 400,
                            'query_id' => $query_id,
                            'source'   => $source,
                        ]);
                    } else if ($source == 'blog_post') {
                        return response()->json([
                            'status' => 400,
                            'source' => $source,
                        ]);
                    } else if ($source == 'blog_post_comment') {
                        return response()->json([
                            'status' => 400,
                            'source' => $source,
                        ]);
                    } else if ($source == 'shorts') {
                        return response()->json([
                            'status' => 400,
                            'source' => $source,
                        ]);
                    } else if ($source == 'infographics') {
                        return response()->json([
                            'status' => 400,
                            'source' => $source,
                        ]);
                    } else if ($source == 'listicle') {
                        return response()->json([
                            'status' => 400,
                            'source' => $source,
                        ]);
                    } else if ($source == 'Resources') {
                        return response()->json([
                            'status' => 400,
                            'source' => $source,
                        ]);
                    } else if ($source == 'blog_details') {
                        return response()->json([
                            'status' => 400,
                            'source' => $source,
                        ]);
                    } else {
                        return response()->json([
                            'status' => 404,
                        ]);
                    }
                }
            } else {
                if ($userCheck) {
                    $exist = true;
                    return view('frontend.pages.user-signup', compact('inputData', 'exist'));
                } else {
                    // dd("number going to another function");
                    return $this->handleTempUserLogin($goc, $inputData, $source);
                }
            }
        }
    }
    ////////////////////////////////end////////////////////////////////////////////////////
    public function homepage_signup(Request $goc)
    {
        // dd("signup function");
        $inputData   = $goc->query('inputData');
        $exist       = $goc->query('exist');
        $updateTable = GocTempUser::query()->update([
            'temp_otp_status' => 'Unsent',
        ]);
        return view('frontend.pages.user-signup', compact('inputData', 'exist'));
        // return view('frontend.pages.user-signup');
        // Session::forget('phone');
        // Session::forget('otp');
        // Session::forget('InputData');
        // return view('frontend.pages.homepage-signup');
    }
    public function homepage_signup_post(Request $req)
    {
        // dd($req);
        // $req->validate([
        //     'email' => 'required',
        //     'password' => 'required',
        // ]);
        $name = $req->fname . ' ' . $req->lname;
        // dd($req->password);
        $hashedPassword = Hash::make($req->password);
        // dd($name);
        $user = User::create([
            'role_id'          => '2',
            'name'             => $name,
            'first_name'       => $req->fname,
            'last_name'        => $req->lname,
            'email'            => $req->email,
            'phone'            => $req->phone,
            'password'         => $hashedPassword,
            'user_status'      => 'Inactive',
            'logged_in_status' => 'Login',
        ]);
        $emailController = app(EmailController::class);
        $emailController->successfulRegistration($req->email, $name);
        return response()->json([
            'status' => 200,
        ]);
    }
    // public function homepage_login_post(Request $req)
    // {
    //     $email = $req->input('useremail');
    //     $password = $req->input('userpassword');
    //     $user = User::where('email', $email)->first();
    //     // dd($user);
    //     // dd(Hash::check($password, $user->password));
    //     if ($user && Hash::check($password, $user->password)) {
    //         Auth::login($user);
    //         $token = request()->user()->createToken('access-token');
    //         $update_crediantal = User::where('id', Auth::user()->u_id)->update(
    //             [
    //                 'last_login_date' => today_date_flat(),
    //                 'last_login_time' => today_time(),
    //                 'user_status' => 'active',
    //                 'logged_in_status' => "Login"
    //             ]
    //         );
    //         $api_login = get_ip_detail(get_client_ip());
    //         $update_login_status = UserLoginHistory::updateOrCreate(
    //             [
    //                 'login_ip' => get_client_ip()
    //             ],
    //             [
    //                 'u_id' => Auth::user()->u_id,
    //                 'login_browser' => get_client_browser(),
    //                 'login_ip' => get_client_ip(),
    //                 'login_date' => today_date(),
    //                 'login_time' => today_time(),
    //                 'login_os' => getOS(),
    //                 'login_city' => $api_login['city'],
    //                 'login_state' => $api_login['state'],
    //                 'login_country' => $api_login['country'],
    //                 'login_zipcode' => $api_login['zipcode'],
    //                 'coordinate_x' => $api_login['cor-x'],
    //                 'coordinate_y' => $api_login['cor-y'],
    //                 'login_status' => '1',
    //             ]
    //         );
    //         return response()->json([
    //             'status' => 200
    //         ]);
    //     } else {
    //         return response()->json([
    //             'status' => 500,
    //             'message' => 'login_error', 'Login details are not valid'
    //         ]);
    //         // dd('failed');
    //         // return redirect("/")->with('login_error', 'Login details are not valid');
    //     }
    // }
    public function homepage_logout_post()
    {
        // dd("logout function");
        // dd(Auth::user());
        $reset_prev_history = UserLoginHistory::where('u_id', Auth::user()->u_id)->where('login_ip', get_client_ip())->update([
            'login_status' => '0',
            'logout_date'  => today_date(),
            'logout_time'  => today_time(),
        ]);
        $user_logout = User::where('u_id', Auth::user()->u_id)->update(['logged_in_status' => 'Logout', 'user_status' => 'Inactive']);
        Session::flush();
        Auth::logout();
        return redirect('/');
    }
    public function add_product_demo()
    {
        if (Auth::check()) {
            return view('pages.Products.add_product');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
}
