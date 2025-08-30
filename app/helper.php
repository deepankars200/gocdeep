<?php

use App\Models\GocActivityLogs;
use App\Models\GocBlog;
use App\Models\GocBlogActivityLogs;
use App\Models\GocBlogComment;
use App\Models\GocCart;
use App\Models\GocCouponTermAndCondition;
use App\Models\GocCustomerGstDetails;
use App\Models\GocEventHostReviewAndRating;
use App\Models\GocEventReviewAndRating;
use App\Models\GocHealthForumAnswer;
use App\Models\GocHelpful;
use App\Models\GocLikeActivity;
use App\Models\GocListsGallery;
use App\Models\GocOrder;
use App\Models\GocProduct;
use App\Models\GocProductActivityLogs;
use App\Models\GocProductAdditionalInfo;
use App\Models\GocProductBullets;
use App\Models\GocProductCustom;
use App\Models\GocProductGallery;
use App\Models\GocProductSpecification;
use App\Models\GocProductStyle;
use App\Models\GocProductVariant;
use App\Models\GocProfessionalAndBussinessCategory;
use App\Models\GocResource;
use App\Models\GocResourceReviewAndRating;
use App\Models\GocResourcesActivitylogs;
use App\Models\GocReviewAndRatingGallery;
use App\Models\GocReviewAndRatings;
use App\Models\Gocshort;
use App\Models\GocStories;
use App\Models\GocUserAddress;
use App\Models\GocWishList;
use App\Models\User;
use App\Models\UserProfile;
use App\Models\ZBadgeConfig;
use App\Models\ZBlogCategoryConfig;
use App\Models\ZBrandConfig;
use App\Models\ZCategoryConfig;
use App\Models\ZConfigCity;
use App\Models\ZConfigColor;
use App\Models\ZConfigPickupAddress;
use App\Models\ZConfigSafety;
use App\Models\ZConfigSize;
use App\Models\ZHsnSacConfig;
use App\Models\ZInterestConfig;
use App\Models\ZInterventionConfig;
use App\Models\ZResourceCategoryConfig;
use App\Models\ZRoleConfig;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Intervention\Image\Facades\Image;
// $nowDateTime = now_date_and_time();
// echo $nowDateTime;
// $scheduledProducts = GocProduct::where('product_status','Scheduled')->get();
// print_r($scheduledProducts);
// $allProducts = GocProduct::all();
// print_r($allProducts);

function productAdminInfo()
{
    return [
        'project_fullname'         => "Gods Own Child",
        'project_fullname_compact' => "Godsownchild",
        'project_shortname'        => "GOC",
        'project_page_title'       => "GOC Admin",
        'primary_domain'           => "https://godsownchild.com",
        'website_domain'           => "http://127.0.0.1:6500/",
    ];
}
function generate_key()
{
    $chars = "123456789abcdefghijklmnopqrstuvwxyz";
    $res   = "";
    for ($i = 0; $i < 10; $i++) {
        $res .= $chars[mt_rand(0, strlen($chars) - 1)];
    }
    return strtoupper($res);
}
function today_date_flat()
{
    return date('d M Y');
}
function today_date()
{
    $timezone = new DateTimeZone("Asia/Kolkata");
    $date     = new DateTime();
    $date->setTimezone($timezone);
    return date('Y-m-d');
}
function createDateTime($dateString)
{
    return DateTime::createFromFormat('d M Y H:i', $dateString);
}
function human_formated_date($date)
{
    $date = date_create($date);
    return date_format($date, "d M Y");
}
function now_date_and_time()
{
    $timezone = new DateTimeZone("Asia/Kolkata");
    $date     = new DateTime();
    $date->setTimezone($timezone);
    return $date->format('d M Y H:i');
}
function today_time()
{
    $timezone = new DateTimeZone("Asia/Kolkata");
    $date     = new DateTime();
    $date->setTimezone($timezone);
    return $date->format('H:i:s a');
}
function today_time_short()
{
    $timezone = new DateTimeZone("Asia/Kolkata");
    $date     = new DateTime();
    $date->setTimezone($timezone);
    return $date->format('H:i');
}
function get_client_ip()
{
    if (! empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    }
    //whether ip is from the proxy
    elseif (! empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    }
    //whether ip is from the remote address
    else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}
function get_ip_detail($ip)
{
    // $ip = '168.192.0.1'; // your ip address here
    $query = @unserialize(file_get_contents('http://ip-api.com/php/' . $ip));
    if ($query && $query['status'] == 'success') {
        return [
            'city'    => $query['city'],
            'state'   => $query['regionName'],
            'country' => $query['country'],
            'zipcode' => $query['zip'],
            'cor-x'   => $query['lat'],
            'cor-y'   => $query['lon'],
        ];
    } else {
        return [
            'city'    => "Unkown City",
            'state'   => "Unkown State",
            'country' => "Unkown Country",
            'zipcode' => "Unkown Zip",
            'cor-x'   => "Unkown Longitude",
            'cor-y'   => "Unkown Latitude",
        ];
    }
}
function get_client_browser()
{
    $u_agent  = $_SERVER['HTTP_USER_AGENT'];
    $bname    = 'Unknown';
    $platform = 'Unknown';
    $version  = "";

    //First get the platform?
    if (preg_match('/linux/i', $u_agent)) {
        $platform = 'linux';
    } elseif (preg_match('/macintosh|mac os x/i', $u_agent)) {
        $platform = 'mac';
    } elseif (preg_match('/windows|win32/i', $u_agent)) {
        $platform = 'windows';
    }

    // Next get the name of the useragent yes seperately and for good reason
    if (preg_match('/MSIE/i', $u_agent) && ! preg_match('/Opera/i', $u_agent)) {
        $bname = 'Internet Explorer';
        $ub    = "MSIE";
    } elseif (preg_match('/Firefox/i', $u_agent)) {
        $bname = 'Mozilla Firefox';
        $ub    = "Firefox";
    } elseif (preg_match('/Chrome/i', $u_agent)) {
        $bname = 'Google Chrome';
        $ub    = "Chrome";
    } elseif (preg_match('/Safari/i', $u_agent)) {
        $bname = 'Apple Safari';
        $ub    = "Safari";
    } elseif (preg_match('/Opera/i', $u_agent)) {
        $bname = 'Opera';
        $ub    = "Opera";
    } elseif (preg_match('/Netscape/i', $u_agent)) {
        $bname = 'Netscape';
        $ub    = "Netscape";
    }

    // finally get the correct version number
    $known   = ['Version', $ub, 'other'];
    $pattern = '#(?<browser>' . join('|', $known) .
        ')[/ ]+(?<version>[0-9.|a-zA-Z.]*)#';
    if (! preg_match_all($pattern, $u_agent, $matches)) {
        // we have no matching number just continue
    }

    // see how many we have
    $i = count($matches['browser']);

    if ($i != 1) {
        //we will have two since we are not using 'other' argument yet
        //see if version is before or after the name
        if (strripos($u_agent, "Version") < strripos($u_agent, $ub)) {
            $version = $matches['version'][0];
        } else {
            $version = $matches['version'][1];
        }
    } else {
        $version = $matches['version'][0];
    }

    // check if we have a number
    if ($version == null || $version == "") {
        $version = "?";
    }
    return $bname;
}
function getOS()
{
    $u_agent          = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '';
    $operating_system = 'Unknown Operating System';

    //Get the operating_system name
    if ($u_agent) {
        if (preg_match('/linux/i', $u_agent)) {
            $operating_system = 'Linux';
        } elseif (preg_match('/macintosh|mac os x|mac_powerpc/i', $u_agent)) {
            $operating_system = 'Mac';
        } elseif (preg_match('/windows|win32|win98|win95|win16/i', $u_agent)) {
            $operating_system = 'Windows';
        } elseif (preg_match('/ubuntu/i', $u_agent)) {
            $operating_system = 'Ubuntu';
        } elseif (preg_match('/iphone/i', $u_agent)) {
            $operating_system = 'IPhone';
        } elseif (preg_match('/ipod/i', $u_agent)) {
            $operating_system = 'IPod';
        } elseif (preg_match('/ipad/i', $u_agent)) {
            $operating_system = 'IPad';
        } elseif (preg_match('/android/i', $u_agent)) {
            $operating_system = 'Android';
        } elseif (preg_match('/blackberry/i', $u_agent)) {
            $operating_system = 'Blackberry';
        } elseif (preg_match('/webos/i', $u_agent)) {
            $operating_system = 'Mobile';
        }
    } else {
        $operating_system = php_uname('s');
    }

    return $operating_system;
}
function profile_img_error()
{
    return "onerror=this.onerror=null;this.src='" . url("assets/images/no_user.png") . "';";
}

function get_config_role()
{
    $get_data = ZRoleConfig::where('module_id', '!=', 2)->get();
    return $get_data;
}
function get_role_name($role_id)
{
    $get_data = ZRoleConfig::where('role_id', $role_id)->select('role_name')->first();
    return $get_data->role_name;
}
function checkRoleHasUsers($role_id)
{
    $get_data = User::where('role_id', $role_id)->whereNotIn('del_hide', ['Yes'])->get();
    return $get_data;
}

function get_badge_color($status)
{
    if ($status == "Draft") {
        return "badge rounded-pill bg-danger";
    } else if ($status == "Scheduled") {
        return "badge rounded-pill bg-primary";
    } else if ($status == "Published") {
        return "badge rounded-pill bg-success";
    } else if ($status == "Yes") {
        return "badge rounded-pill bg-primary";
    } else if ($status == "No") {
        return "badge rounded-pill bg-danger";
    } else if ($status == "Published0") {
        return "badge rounded-pill bg-success";
    } else if ($status == "Published1") {
        return "badge rounded-pill bg-danger";
    } else if ($status == "Published2") {
        return "badge rounded-pill bg-warning";
    } else if ($status == "Published3") {
        return "badge rounded-pill bg-primary";
    } else if ($status == "Cat0") {
        return "badge rounded-pill bg-danger";
    } else if ($status == "Cat1") {
        return "badge rounded-pill bg-secondary";
    } else if ($status == "Cat2") {
        return "badge rounded-pill bg-success";
    } else if ($status == "Cat3") {
        return "badge rounded-pill bg-warning";
    } else if ($status == "Cat4") {
        return "badge rounded-pill bg-danger";
    } else if ($status == "Cat5") {
        return "badge rounded-pill bg-secondary";
    } else if ($status == "publish") {
        return "badge rounded-pill bg-success";
    } else if ($status == "scheduled") {
        return "badge rounded-pill bg-warning";
    } else if ($status == "draft") {
        return "badge rounded-pill bg-danger";
    } else if ($status == "subscribed") {
        return "badge rounded-pill bg-success";
    } else if ($status == "unsubscribed") {
        return "badge rounded-pill bg-danger";
    } else if ($status == "Rejected") {
        return "badge rounded-pill bg-danger";
    } else if ($status == "Approved") {
        return "badge rounded-pill bg-success";
    } else if ($status == "Pending") {
        return "badge rounded-pill bg-primary";
    } else if ($status == "backend") {
        return "badge rounded-pill bg-primary";
    } else if ($status == "Unpublished") {
        return "badge rounded-pill bg-secondary";
    } else if ($status == "Free") {
        return "badge rounded-pill bg-primary";
    } else if ($status == "Paid") {
        return "badge rounded-pill bg-secondary";
    } else if ($status == "registered") {
        return "badge rounded-pill bg-success";
    } else if ($status == "unregistered") {
        return "badge rounded-pill bg-primary";
    } else if ($status == "Work") {
        return "badge rounded-pill bg-warning";
    } else if ($status == "Home") {
        return "badge rounded-pill bg-primary";
    } else if ($status == "Warehouse") {
        return "badge rounded-pill bg-success";
    } else {
        return "badge rounded-pill bg-warning";
    }
}
function checkCategoryHasProduct($category_id)
{
    // $get_data = GocProduct::where('category_id', $category_id)->count();
    $get_data = GocProduct::whereRaw("FIND_IN_SET($category_id, category_id)")->count();
    // $get_data = GocProduct::join('z_category_config', 'goc_product.category_id', '=', 'z_category_config.category_id')->whereRaw("FIND_IN_SET('category_id','$category_id' )")->count();
    // dd($get_data);
    return $get_data;
}
function get_all_category()
{
    $get_category = ZCategoryConfig::all();
    return $get_category;
}
function get_category_name($parent_category_id)
{
    $get_category = ZCategoryConfig::where("category_id", $parent_category_id)->select("category_name")->first();
    return $get_category->category_name;
}

function checkBrandHasProduct($brand_id)
{
    $get_data = GocProduct::where('brand_id', $brand_id)->count();
    return $get_data;
}
function get_all_brand()
{
    $get_brand = ZBrandConfig::all();
    return $get_brand;
}
function get_brand_name($parent_brand_id)
{
    $get_brand = ZBrandConfig::where("brand_id", $parent_brand_id)->select("brand_name")->first();
    return $get_brand->brand_name;
}
function checkBadgeHasProduct($badge_id)
{
    $tmp_arr    = [];
    $sort_badge = GocProduct::select('badge_id')->pluck('badge_id')->toArray();
    $list       = implode(",", $sort_badge);
    $cnv_list   = explode(",", $list);
    $result     = count(array_keys($cnv_list, $badge_id));
    return $result;
}
function get_all_badge()
{
    $get_badge = ZBadgeConfig::all();
    return $get_badge;
}
function get_badge_name($parent_badge_id)
{
    $get_badge = ZBadgeConfig::where("badge_id", $parent_badge_id)->select("badge_name")->first();
    return $get_badge->badge_name;
}
function checkInterventionHasProduct($intervention_id)
{
    $tmp_arr           = [];
    $sort_intervention = GocProduct::select('intervention_id')->pluck('intervention_id')->toArray();
    $list              = implode(",", $sort_intervention);
    $cnv_list          = explode(",", $list);
    $result            = count(array_keys($cnv_list, $intervention_id));
    return $result;
}
function checkInterventionHasProductFrontend($intervention_id)
{
    $nowDateTime       = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
    $tmp_arr           = [];
    $sort_intervention = GocProduct::whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->select('intervention_id')->pluck('intervention_id')->toArray();
    $list              = implode(",", $sort_intervention);
    $cnv_list          = explode(",", $list);
    $result            = count(array_keys($cnv_list, $intervention_id));
    return $result;
}
function get_all_intervention()
{
    $get_intervention = ZInterventionConfig::all();
    return $get_intervention;
}
function get_intervention_name($parent_intervention_id)
{
    $get_intervention = ZInterventionConfig::where("intervention_id", $parent_intervention_id)->select("intervention_name")->first();
    return $get_intervention->intervention_name;
}
function checkHSNSACHasProduct($hsn_sac_id)
{
    $get_data = GocProduct::where('hsn_sac_id', $hsn_sac_id)->count();
    return $get_data;
}
function get_all_hsn_sac()
{
    $get_hsn_sac = ZHsnSacConfig::all();
    return $get_hsn_sac;
}
function get_hsn_sac_name($parent_hsn_sac_id)
{
    $get_hsn_sac = ZHsnSacConfig::where("hsn_sac_id", $parent_hsn_sac_id)->select("hsn_sac_code")->first();
    return $get_hsn_sac->hsn_sac_code;
}
function checkSafetyHasProduct($safety_id)
{
    $get_data = GocProduct::where('safety_id', $safety_id)->count();
    return $get_data;
}
function get_all_safety()
{
    $get_brand = ZConfigSafety::all();
    return $get_brand;
}
function get_safety_name($parent_safety_id)
{
    $get_safety = ZConfigSafety::where("safety_id", $parent_safety_id)->select("safety_name")->first();
    return $get_safety->safety_name;
}
function get_product_details($product_id)
{
    $get_product_image = GocProductGallery::where("product_id", $product_id)->first();
    return $get_product_image;
}
function get_list_details($list_id)
{
    $get_list_image = GocListsGallery::where("list_id", $list_id)->first();
    return $get_list_image;
}
function get_list_addinfo($list_id)
{
    $data = GocListsGallery::where('list_id', $list_id)->get();
    return $data;
}
function checkColorHasProduct($color_id)
{
    $tmp_arr    = [];
    $sort_color = GocProduct::select('color_id')->pluck('color_id')->toArray();
    $list       = implode(",", $sort_color);
    $cnv_list   = explode(",", $list);
    $result     = count(array_keys($cnv_list, $color_id));
    return $result;
}
function get_all_color()
{
    $get_color = ZConfigColor::all();
    return $get_color;
}
function get_product_color($product_id)
{
    $get_color = ZConfigColor::where('product_id', $product_id)->get();
    return $get_color;
}
function get_color_name($parent_color_id)
{
    $get_color = ZConfigColor::where("color_id", $parent_color_id)->select("color_name")->first();
    return $get_color->color_name;
}
function checkSizeHasProduct($size_id)
{
    $tmp_arr   = [];
    $sort_size = GocProduct::select('size_id')->pluck('size_id')->toArray();
    $list      = implode(",", $sort_size);
    $cnv_list  = explode(",", $list);
    $result    = count(array_keys($cnv_list, $size_id));
    return $result;
}
function get_all_size()
{
    $get_size = ZConfigSize::all();
    return $get_size;
}
function get_product_size($product_id)
{
    $get_size = ZConfigSize::where('product_id', $product_id)->get();
    return $get_size;
}
function get_size_name($parent_size_id)
{
    $get_size = ZConfigSize::where("size_id", $parent_size_id)->select("size_name")->first();
    return $get_size->size_name;
}
// category_parant_id
function get_all_publish_category()
{
    $get_category = ZCategoryConfig::where('category_status', 'Published')->get();
    return $get_category;
}
function get_all_publish_parent_category()
{
    $get_category = ZCategoryConfig::where('category_status', 'Published')->where('category_parant_id', '0')->get();
    return $get_category;
}
function get_all_publish_brand()
{
    $get_brand = ZBrandConfig::where('brand_status', 'Published')->get();
    return $get_brand;
}
function get_all_publish_product()
{
    $get_product = GocProduct::where('product_status', 'Published')->with(['galleries'])->get();
    return $get_product;
}
function get_all_publish_badge()
{
    $get_badge = ZBadgeConfig::where('badge_status', 'Published')->get();
    return $get_badge;
}
function get_all_publish_intervention()
{
    $get_intervention = ZInterventionConfig::where('intervention_status', 'Published')->get();
    return $get_intervention;
}
function get_all_publish_safety()
{
    $get_safety = ZConfigSafety::where('safety_status', 'Published')->get();
    return $get_safety;
}
function get_all_simple_product()
{
    $get_product = GocProduct::where('product_type', 'Simple')->orderByRaw('CONCAT(create_date, " ", create_time) DESC')->get();
    return $get_product;
}
function get_all_digital_product()
{
    $get_product = GocProduct::where('product_type', 'Digital')->get();
    return $get_product;
}
function get_product_bullet($product_id)
{
    $data = GocProductBullets::where('product_id', $product_id)->get();
    return $data;
}
function get_product_specification($product_id)
{
    $data = GocProductSpecification::where('product_id', $product_id)->get();
    return $data;
}
function get_product_addinfo($product_id)
{
    $data = GocProductAdditionalInfo::where('product_id', $product_id)->get();
    return $data;
}
function get_product_variant($product_id)
{
    $data = GocProductVariant::where('product_id', $product_id)->get();
    return $data;
}
// For Website
function get_product_images($product_id)
{
    $get_product_image = GocProductGallery::where("product_id", $product_id)->get();
    return $get_product_image;
}
function get_product_bullets($product_id)
{
    $data = GocProductBullets::where("product_id", $product_id)->get();
    return $data;
}
function get_product_badge($badge_id)
{
    $data = ZBadgeConfig::whereIN("badge_id", explode(",", $badge_id))->get();
    return $data;
}
function get_product_intervention($intervention_id)
{
    $data = ZinterventionConfig::whereIN("intervention_id", explode(",", $intervention_id))->get();
    return $data;
}

function get_product_safety($safety_id)
{
    $data = ZConfigSafety::whereIN("safety_id", explode(",", $safety_id))->first();
    return $data;
}
function get_product_variant_color($color_id)
{
    $data = ZConfigColor::whereIN("color_id", explode(",", $color_id))->get();
    return $data;
}
function get_product_style($product_id)
{
    $data = GocProductStyle::where("product_id", $product_id)->get();
    return $data;
}
function get_product_custom($product_id)
{
    $data = GocProductCustom::where("product_id", $product_id)->get();
    return $data;
}
function calculate_percentage($mrp, $sale)
{
    // $per = ($mrp - $sale) / $mrp * 100;
    $per = ($mrp > 0) ? (($mrp - $sale) / $mrp) * 100 : 0;;
    return round($per, 0, PHP_ROUND_HALF_UP);
}
function calculate_realize_amount($ourprice, $tax)
{
    $preTaxAmount = $ourprice / (1 + ($tax / 100));
    return number_format($preTaxAmount, 2);
}
function all_product()
{
    $nowDateTime = now_date_and_time();
    $allProduct  = GocProduct::where('product_publish_date', '<=', $nowDateTime)->orderByRaw('CONCAT(create_date, " ", create_time) DESC')->take(8)->get();
    // dd($allProduct);
    return $allProduct;
}
function prod_images($id)
{
    $pImage = GocProductGallery::where("product_id", $id)->first();
    return $pImage;
}

if (! function_exists('resizeImage')) {
    function resizeImage($imagePath, $width = 1200, $height = 630, $destination = 'resized')
    {
        $sourcePath      = public_path($imagePath);
        $destinationPath = public_path("$destination/" . basename($imagePath));

        if (! file_exists($sourcePath)) {
            return null; // Return null if file doesn't exist
        }

        // Ensure the directory exists
        if (! file_exists(public_path($destination))) {
            mkdir(public_path($destination), 0777, true);
        }

        // Resize and save image
        $image = Image::make($sourcePath)->resize($width, $height);
        $image->save($destinationPath);

        return asset("$destination/" . basename($imagePath)); // Return public URL
    }
}

function getAddress()
{
    return [
        'company_name' => 'One Life Technology Pvt Ltd',
        'address'      => '1124/6255, Sai Complex, 3rd Lane, ITER College Road, Bhubaneswar - 751030.',
        'call'         => '+919124368566',
        'email'        => 'contact@godsownchild.com',
    ];
}
function get_reCat()
{
    // $rCat = ZCategoryConfig::orderByRaw('CONCAT(date," ",time) DESC')->take(5)->get();
    // return $rCat;

    // $cat_Data = ZCategoryConfig::select('z_category_config.*',ZCategoryConfig::raw('COUNT(goc_product.product_id) as product_count'))
    // ->leftJoin('goc_product', 'z_category_config.category_id', '=', 'goc_product.category_id')->groupBy('z_category_config.category_id')->having('product_count', '>', 3)->orderByRaw('CONCAT(z_category_config.date, " ", z_category_config.time) DESC')
    // ->take(5)->get();
    // return $cat_Data;

    // $averageProductCount = ZCategoryConfig::leftJoin('goc_product', 'z_category_config.category_id', '=', 'goc_product.category_id')
    // ->groupBy('z_category_config.category_id')
    // ->selectRaw('AVG(COUNT(goc_product.product_id)) as average_product_count')
    // ->first()
    // ->average_product_count;

    // $categoriesAboveAverage = ZCategoryConfig::select('z_category_config.*',ZCategoryConfig::raw('COUNT(goc_product.product_id) as product_count'))
    // ->leftJoin('goc_product', 'z_category_config.category_id', '=', 'goc_product.category_id')
    // ->groupBy('z_category_config.category_id')
    // ->having('product_count', '>', $averageProductCount)
    // ->orderByRaw('CONCAT(z_category_config.date, " ", z_category_config.time) DESC')
    // ->get();

    $averageProductCountSubquery = ZCategoryConfig::leftJoin('goc_product', 'z_category_config.category_id', '=', 'goc_product.category_id')
        ->groupBy('z_category_config.category_id')
        ->selectRaw('COUNT(goc_product.product_id) as product_count')
        ->toSql();

    $averageProductCount = ZCategoryConfig::from(ZCategoryConfig::raw("($averageProductCountSubquery) as sub"))
        ->selectRaw('AVG(sub.product_count) as average_product_count')
        ->first()
        ->average_product_count;
    // dd($averageProductCount);

    $categoriesAboveAverage = ZCategoryConfig::select('z_category_config.*')
        ->leftJoin('goc_product', 'z_category_config.category_id', '=', 'goc_product.category_id')
        ->groupBy('z_category_config.category_id')
        ->havingRaw('COUNT(goc_product.product_id) > ?', [$averageProductCount])
        ->orderByRaw('CONCAT(z_category_config.date, " ", z_category_config.time) DESC')
        ->take(5)
        ->get();
    return $categoriesAboveAverage;
}
function get_cat_rel_product($id)
{
    $cProd = GocProduct::where("category_id", $id)->get();
    return $cProd;
}

function auto_Generate_Text()
{
    $text = "EPM200";
    return $text;
}

function product_get_intervention_name($ids)
{
    if (strpos($ids, ',') !== false) {
        $ids = explode(',', $ids);
    } else {
        $ids = [$ids];
    }
    $interventions = [];
    foreach ($ids as $id) {
        $interventions = array_merge($interventions, ZInterventionConfig::whereRaw("FIND_IN_SET('$id', intervention_id)")->get()->toArray());
    }
    return $interventions;
}
function product_get_category_name($ids)
{
    if (strpos($ids, ',') !== false) {
        $ids = explode(',', $ids);
    } else {
        $ids = [$ids];
    }
    $cats = [];
    foreach ($ids as $id) {
        $cats = array_merge($cats, ZCategoryConfig::whereRaw("FIND_IN_SET('$id', category_id)")->get()->toArray());
    }
    return $cats;
}
function get_wishlist_product($id)
{
    $result = GocWishList::where('u_id', $id)->get();
    return $result;
}
function all_WishList_Product($ids)
{
    $products = GocProduct::whereIn('product_id', $ids)->get();
    return $products;
}
function cartCountHelper()
{
    // Initialize cart count
    $cartCount = 0;
    if (auth()->check()) {
        $cartCount = GocCart::where('user_id', auth()->user()->u_id)->count();
    } else {
        $cartSession = session()->get('cart', []);
        $cartCount   = count($cartSession);
    }
    return $cartCount;
}

function wishlistCountHelper()
{
    // Initialize wishlist count
    $wishlistCount = 0;
    if (auth()->check()) {
        $wishlistCount = GocWishList::where('user_id', auth()->user()->u_id)->count();
    } else {
        $wishlistSession = session()->get('wishlist', []);
        $wishlistCount   = count($wishlistSession);
    }
    return $wishlistCount;
}
function checkoutDataStore($allProduct)
{
    Session::put('checkout_products', $allProduct);
    return;
}
function getDeliveryAddress()
{
    $deliveryAddress = GocUserAddress::where('u_id', auth()->user()->u_id)->where('is_delivery_address', true)->first();
    return $deliveryAddress;
}
function checkBlogCategoryHasProduct($id)
{
    $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
    $get_data    = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->whereRaw("FIND_IN_SET($id, category_id)")->count();
    return $get_data;
}
function checkBlogCategoryHasProductfrontend($id)
{
    $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
    $get_data    = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('review', '!=', 'Rejected')->whereRaw("FIND_IN_SET($id, category_id)")->count();
    return $get_data;
}
function checkResourceCategoryHasProductfrontend($id)
{
    $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
    $get_data    = GocResource::whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->whereRaw("FIND_IN_SET($id, res_category_id)")->count();
    return $get_data;
}
function get_blog_category_name($parent_category_id)
{
    $get_category = ZBlogCategoryConfig::where("category_id", $parent_category_id)->pluck("category_name")->first();
    // dd($get_category);
    return $get_category;
}
function get_all_blog_category()
{
    $get_category = ZBlogCategoryConfig::where('category_status', 'Published')->get();
    return $get_category;
}
function get_blog_category_name1($id)
{
    $get_blog_category = ZBlogCategoryConfig::where("category_id", $id)->select("category_name")->first();
    return $get_blog_category;
}
function calculateReadingTime($text)
{
    $wordsPerMinute = 80;
    $wordCount      = str_word_count($text);
    $readingTime    = ceil($wordCount / $wordsPerMinute);
    return $readingTime;
}
function gettingRelated($tagArray, $id)
{
    $nowDateTime  = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
    $relatedBlogs = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('blog_id', '!=', $id)->where(function ($query) use ($tagArray) {
        foreach ($tagArray as $tag) {
            $query->orWhere('tags', 'LIKE', '%' . $tag . '%');
        }
    })->take(6)->distinct()->get();
    // dd(count($relatedBlogs));
    if (count($relatedBlogs) < 4) {
        $additionalBlogs = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
            ->where('blog_id', '!=', $id)
            ->where(function ($query) use ($tagArray) {
                foreach ($tagArray as $tag) {
                    $query->where('tags', 'NOT LIKE', '%' . $tag . '%');
                }
            })
            ->take(4 - count($relatedBlogs))->get();
        $relatedBlogs = $relatedBlogs->merge($additionalBlogs);
    } else {
        $relatedBlogs = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('blog_id', '!=', $id)->where(function ($query) use ($tagArray) {
            foreach ($tagArray as $tag) {
                $query->orWhere('tags', 'LIKE', '%' . $tag . '%');
            }
        })->take(6)->distinct()->get();
    }

    return $relatedBlogs;
}
function getBlogCat($id)
{
    $data = ZBlogCategoryConfig::where('category_id', $id)->first();
    return $data;
}
function get_all_interest()
{
    $get_interest = ZInterestConfig::where('interest_status', 'Published')->get();
    return $get_interest;
}
function get_all_publish_interest()
{
    $get_interest = ZInterestConfig::where('interest_status', 'Published')->get();
    return $get_interest;
}
function get_Author_name($id)
{
    $get_name = User::where('u_id', $id)->pluck('name')->first();
    return $get_name;
}
function checkInterestHasProduct($id)
{
    $get_data = GocBlog::whereRaw("FIND_IN_SET($id, interest_id)")->count();
    return $get_data;
}
function get_all_Author()
{
    $currentUserId = Auth::user()->u_id;
    $get_author    = User::whereIn('role_id', [1, 3])->whereIn('del_hide', ['No'])->where('u_id', '!=', $currentUserId)->get();
    return $get_author;
}
function get_all_AuthorEdit()
{
    $get_author = User::whereIn('role_id', [1, 3])->get();
    return $get_author;
}
function articleCount($id)
{
    $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
    $noOfArticle = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('blog_author_id', $id)->get();
    // count($noOfArticle);
    return $noOfArticle;
}
function GetPubBlogData($id)
{
    $data = GocBlog::where('blog_id', $id)->with('author')->first();
    return $data;
}
function get_all_resource_category()
{
    $get_category = ZResourceCategoryConfig::where('res_category_status', 'Published')->get();
    return $get_category;
}

function checkResourceCategoryHasProduct($id)
{
    $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
    $get_data    = GocResource::whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->whereRaw("FIND_IN_SET($id, res_category_id)")->count();
    return $get_data;
}

function get_resource_category_name($parent_category_id)
{
    $get_category = ZResourceCategoryConfig::where("res_category_id", $parent_category_id)->select("res_category_name")->first();
    return $get_category->res_category_name;
}
function get_contributer_name($id)
{
    $name = User::where('u_id', $id)->pluck('name')->first();
    return $name;
}
function categoryName($id)
{
    $name = ZBlogCategoryConfig::where('category_id', $id)->pluck('category_name')->first();
    return $name;
}
function getReviwerName($id)
{
    $reviewer_name = GocActivityLogs::where('activity_type', 'Blog Review Status Updated')->where('id', $id)->pluck('user_name')->first();
    return $reviewer_name;
}
function get_city()
{
    $city = ZConfigCity::get();
    return $city;
}

function get_city_by_state($state_id)
{
    // $city = DB::table('z_config_city')
    //     ->where('z_config_city.parent_state_id', $state_id)
    //     ->get();
    $city = ZConfigCity::where('parent_state_id', $state_id)->get();
    return $city;
}
function get_country()
{
    $country = DB::table('z_config_city')
        ->where('z_config_city.parent_state_id', 0)
        ->where('z_config_city.parent_country_id', 0)
        ->get();
    // $country =
    return $country;
}
function get_all_state()
{
    $allState = ZConfigCity::where('parent_country_id', 100)->where('parent_state_id', 0)->get();
    return $allState;
}
function getState($id)
{
    $state = ZConfigCity::where('loc_id', $id)->pluck('loc_name')->first();
    return $state;
}
function getListImage($id)
{
    $lImage = GocListsGallery::where("list_id", $id)->first();
    return $lImage;
}
function getListAllImage($id)
{
    // dd($id);
    $lImages = GocListsGallery::where("list_id", $id)->get();
    return $lImages;
}
function getAuthorName($id)
{
    $name = User::where('u_id', $id)->pluck('name');
    return $name;
}
function getListFirstImageDesc($id)
{
    $lImage = GocListsGallery::where("list_id", $id)->first();
    return $lImage;
}
function GetPubShortsData($id)
{
    $data = Gocshort::where('shorts_id', $id)->first();
    return $data;
}
function getResCategoryName($id)
{
    $data = ZResourceCategoryConfig::where('res_category_id', $id)->pluck('res_category_name')->first();
    return $data;
}
function getListicleImage($id)
{
    $get_first_list_image = GocListsGallery::where('list_id', $id)->first();
    return $get_first_list_image;
}
function get_tc_bullet($id)
{
    $allTc = GocCouponTermAndCondition::where('tc_coupon_id', $id)->get();
    return $allTc;
}
function getUserName($id)
{
    $userName = User::where('u_id', $id)->first();
    return $userName;
}
function checkUserProfileDetails($id)
{
    // dd($id);
    $userDetails = UserProfile::where('user_id', $id)->first();
    // dd($userDetails);
    return $userDetails;
}
function get_productDetails($id)
{
    $details = GocProduct::where('product_id', $id)->first(['prod_name', 'product_slug', 'product_key', 'our_price', 'product_mrp']);
    return $details;
}
function get_review_details($id)
{
    $details = GocReviewAndRatings::where('u_id', Auth::user()->u_id)->where('prod_id', $id)->first();
    return $details;
}
function get_review_media($id)
{
    $media = GocReviewAndRatingGallery::where('rimg_r_id', $id)->get();
    return $media;
}

function get_InnerCmt($parentId)
{
    $innerCmt = GocBlogComment::where('parent_cmt_id', $parentId)->orderBy('cmt_id', 'DESC')->get();
    foreach ($innerCmt as $comment) {
        $comment->children = get_InnerCmt($comment->cmt_id);
    }
    return $innerCmt;
}
function get_CmtReply($parentId)
{
    // dd($parentId);
    $innerCmt = GocBlogComment::where('parent_cmt_id', $parentId)->orderBy('cmt_id', 'DESC')->get();
    return $innerCmt;
}
function get_InnerHealthQueryAns($parentId)
{
    $innerHealthQueryAns = GocHealthForumAnswer::where('parent_ans_id', $parentId)->orderBy('ans_id', 'DESC')->get();
    foreach ($innerHealthQueryAns as $comment) {
        $comment->children = get_InnerHealthQueryAns($comment->cmt_id);
    }
    return $innerHealthQueryAns;
}
function checkLikeByUser($shots_id)
{
    // dd($shots_id);
    $checkLike = GocLikeActivity::where('source', 'Shorts')->where('source_id', $shots_id)->where('u_id', Auth::user()->u_id)->exists();
    // dd($checkLike);
    return $checkLike;
}
function checkListicleLikeByUser($list_id)
{
    $checkLike = GocLikeActivity::where('source', 'Listicle')->where('source_id', $list_id)->where('u_id', Auth::user()->u_id)->exists();
    return $checkLike;
}
function checkListicleLikeCategory($list_id)
{
    $likeCat = GocLikeActivity::where('source', 'Listicle')->where('source_id', $list_id)->where('u_id', Auth::user()->u_id)->first(['l_category']);
    // dd($likeCat);
    return $likeCat;
}
function checkLikeCategory($shots_id)
{
    $likeCat = GocLikeActivity::where('source', 'Shorts')->where('source_id', $shots_id)->where('u_id', Auth::user()->u_id)->first(['l_category']);
    // dd($likeCat);
    return $likeCat;
}
function checkInfoLikeByUser($info_id)
{
    $checkLike = GocLikeActivity::where('source', 'Infographics')->where('source_id', $info_id)->where('u_id', Auth::user()->u_id)->exists();
    return $checkLike;
}
function getTotalInfoLike($info_id)
{
    // Fetch likes for the given info ID
    $likes = GocLikeActivity::where('source', 'Infographics')
        ->where('source_id', $info_id)
        ->get();

    // Extract all unique user IDs from the likes
    $userIds = $likes->pluck('u_id')->unique();

    // Fetch user details for these user IDs
    $users = User::whereIn('u_id', $userIds)->get()->keyBy('u_id');

    // Attach user data to each like
    $likes->transform(function ($like) use ($users) {
        $like->user = $users->get($like->u_id); // Attach the user data
        return $like;
    });

    return $likes;
}
function getTotalShortsLike($shorts_id)
{
    // Fetch likes for the given shorts ID
    $likes = GocLikeActivity::where('source', 'Shorts')
        ->where('source_id', $shorts_id)
        ->get();
    // dd($shorts_id);

    // Extract all unique user IDs from the likes
    $userIds = $likes->pluck('u_id')->unique();

    // Fetch user details for these user IDs
    $users = User::whereIn('u_id', $userIds)->get()->keyBy('u_id');

    // Attach user data to each like
    $likes->transform(function ($like) use ($users) {
        $like->user = $users->get($like->u_id); // Attach the user data
        return $like;
    });

    return $likes;
}
function getTotalListicleLike($list_id)
{
    $likes = GocLikeActivity::where('source', 'Listicle')
        ->where('source_id', $list_id)
        ->get();
    // dd($list_id);
    $userIds = $likes->pluck('u_id')->unique();
    $users   = User::whereIn('u_id', $userIds)->get()->keyBy('u_id');

    $likes->transform(function ($like) use ($users) {
        $like->user = $users->get($like->u_id);
        return $like;
    });

    return $likes;
}

function checkInfoLikeCategory($info_id)
{
    $likeCat = GocLikeActivity::where('source', 'Infographics')->where('source_id', $info_id)->where('u_id', Auth::user()->u_id)->first(['l_category']);
    // dd($likeCat);
    return $likeCat;
}
function checkListLikebyUser($list_id)
{
    $checkLike = GocLikeActivity::where('source', 'Listicle')->where('source_id', $list_id)->where('u_id', Auth::user()->u_id)->exists();
    return $checkLike;
}
function checkListLikeCategory($list_id)
{
    $likeCat = GocLikeActivity::where('source', 'Listicle')->where('source_id', $list_id)->where('u_id', Auth::user()->u_id)->first(['l_category']);
    return $likeCat;
}
function checkResourcesLikeByUser($res_id)
{
    $checkLike = GocLikeActivity::where('source', 'Resources')->where('source_id', $res_id)->where('u_id', Auth::user()->u_id)->exists();
    return $checkLike;
}
function checkResourcesLikeCategory($res_id)
{
    $likeCat = GocLikeActivity::where('source', 'Resources')->where('source_id', $res_id)->where('u_id', Auth::user()->u_id)->first(['l_category']);
    return $likeCat;
}
function checkBlogLikeByUser($blog_id)
{
    $checkLike = GocLikeActivity::where('source', 'Blogs')->where('source_id', $blog_id)->where('u_id', Auth::user()->u_id)->exists();
    return $checkLike;
}
function checkBlogLikeCategory($blog_id)
{
    $likeCat = GocLikeActivity::where('source', 'Blogs')->where('source_id', $blog_id)->where('u_id', Auth::user()->u_id)->first(['l_category']);
    return $likeCat;
}
function countBlogComment($blog_id)
{
    $count = GocBlogComment::where('blog_id', $blog_id)->where('cmt_visibility', 'Show')->count();
    return $count;
}
function blogLikedList($blog_id)
{
    $likeDetails = GocLikeActivity::where('source', 'Blogs')->where('source_id', $blog_id)->get();
    return $likeDetails;
}
function blogLikedfirstLike($blog_id)
{
    $likeDetails = GocLikeActivity::where('source', 'Blogs')->where('source_id', $blog_id)->where('l_category', '1')->get();
    return $likeDetails;
}
function blogLikedsecLike($blog_id)
{
    $likeDetails = GocLikeActivity::where('source', 'Blogs')->where('source_id', $blog_id)->where('l_category', '2')->get();
    return $likeDetails;
}
function blogLikedthirdLike($blog_id)
{
    $likeDetails = GocLikeActivity::where('source', 'Blogs')->where('source_id', $blog_id)->where('l_category', '3')->get();
    return $likeDetails;
}
function blogLikedfourthLike($blog_id)
{
    $likeDetails = GocLikeActivity::where('source', 'Blogs')->where('source_id', $blog_id)->where('l_category', '4')->get();
    return $likeDetails;
}
function blogLikedfifthLike($blog_id)
{
    $likeDetails = GocLikeActivity::where('source', 'Blogs')->where('source_id', $blog_id)->where('l_category', '5')->get();
    return $likeDetails;
}
function author_details($author_id)
{
    $userDetails = UserProfile::where('user_id', $author_id)->first();
    return $userDetails;
}
function get_modified_product_history($id)
{
    $user_id = GocProductActivityLogs::where('id', $id)->where('activity_type', 'Update Intervention')->orderBy('product_activity_log_id', 'DESC')->first(['date', 'time']);
    if ($user_id !== null) {
        $timeComponents  = explode(':', $user_id['time']);
        $hour            = $timeComponents[0];
        $minute          = $timeComponents[1];
        $ampm            = substr($timeComponents[2], -2);
        $dateWithoutTime = \DateTime::createFromFormat(
            'Y-m-d',
            $user_id['date'],
        )->format('d M Y');
        $merge = $dateWithoutTime . ' ' . $hour . ':' . $minute . ' ' . $ampm;
        return $merge;
    } else {
        $merge = 'NA';
        return $merge;
    }
}
function get_modified_product_price_history($id)
{
    $user_id = GocProductActivityLogs::where('id', $id)->where('activity_type', 'Update Product Price')->orderBy('product_activity_log_id', 'DESC')->first(['date', 'time']);
    if ($user_id !== null) {
        $timeComponents  = explode(':', $user_id['time']);
        $hour            = $timeComponents[0];
        $minute          = $timeComponents[1];
        $ampm            = substr($timeComponents[2], -2);
        $dateWithoutTime = \DateTime::createFromFormat(
            'Y-m-d',
            $user_id['date'],
        )->format('d M Y');
        $merge = $dateWithoutTime . ' ' . $hour . ':' . $minute . ' ' . $ampm;
        return $merge;
    } else {
        $merge = 'NA';
        return $merge;
    }
}
function get_Author_id_product_history($id)
{
    $user_id = GocProductActivityLogs::where('id', $id)->where('activity_type', 'Update Intervention')->orderBy('product_activity_log_id', 'DESC')->first(['u_id']);
    if ($user_id !== null) {
        $user_id   = $user_id['u_id'];
        $user_name = User::where('u_id', $user_id)->first(['name']);
        $user_name = $user_name['name'];
        return $user_name;
    } else {
        $user_name = 'NA';
        return $user_name;
    }
}
function get_hsn_sac_name_by_id($id)
{
    if ($id === 0) {
        $get_name = "NA";
    } else {
        $get_name = ZHsnSacConfig::where('hsn_sac_id', $id)->value('hsn_sac_code');
    }
    return $get_name;
}
function get_modified_update_product_history($id)
{
    $user_id = GocProductActivityLogs::where('id', $id)->where('activity_type', 'Update Product HSN Code')->orderBy('product_activity_log_id', 'DESC')->first(['date', 'time']);
    if ($user_id !== null) {
        $timeComponents  = explode(':', $user_id['time']);
        $hour            = $timeComponents[0];
        $minute          = $timeComponents[1];
        $ampm            = substr($timeComponents[2], -2);
        $dateWithoutTime = \DateTime::createFromFormat(
            'Y-m-d',
            $user_id['date'],
        )->format('d M Y');
        $merge = $dateWithoutTime . ' ' . $hour . ':' . $minute . ' ' . $ampm;
        return $merge;
    } else {
        $merge = 'NA';
        return $merge;
    }
}
function get_Author_id_for_update_product_history($id)
{
    $user_id = GocProductActivityLogs::where('id', $id)->where('activity_type', 'Update Product HSN Code')->orderBy('product_activity_log_id', 'DESC')->first(['u_id']);
    if ($user_id !== null) {
        $user_id   = $user_id['u_id'];
        $user_name = User::where('u_id', $user_id)->first(['name']);
        $user_name = $user_name['name'];
        return $user_name;
    } else {
        $user_name = 'NA';
        return $user_name;
    }
}
function getResCategoryNameForFrontend($id)
{
    $ids  = explode(',', $id);
    $data = ZResourceCategoryConfig::whereIn('res_category_id', $ids)
        ->pluck('res_category_name')
        ->toArray();

    return implode(', ', $data);
}
function getProductImage($prod_id)
{
    $image = GocProductGallery::where("product_id", $prod_id)->first();
    return $image;
}
function getRelatedProductByCategory($cat_ids)
{
    if (! is_array($cat_ids)) {
        $cat_ids = [$cat_ids];
    }
    $products = GocProduct::where(function ($query) use ($cat_ids) {
        foreach ($cat_ids as $cat_id) {
            $query->orWhere('category_id', 'LIKE', "%,$cat_id,%")
                ->orWhere('category_id', 'LIKE', "$cat_id,%")
                ->orWhere('category_id', 'LIKE', "%,$cat_id")
                ->orWhere('category_id', $cat_id);
        }
    })->get()
        ->unique('product_id')
        ->take(7);
    if ($products->count() < 7) {
        $additionalProducts = GocProduct::whereNotIn('product_id', $products->pluck('id'))
            ->take(7 - $products->count())
            ->get();
        $products = $products->merge($additionalProducts);
    }
    return $products;
}
function getProductBuyOrNot($u_Id, $prod_id)
{
    $check = GocOrder::where('u_id', $u_Id)->where('item_id', $prod_id)->exists();
    return $check;
}
function getResDownloadOrNot($u_Id, $res_id)
{
    $check = GocResourcesActivitylogs::where('u_id', $u_Id)->where('id', $res_id)->where('activity_type', 'Resource Downloaded')->exists();
    return $check;
}
function productRelatedBrand($brand_id)
{
    $product = GocProduct::where('brand_id', $brand_id)->get()->unique('product_id')->take(9);
    if ($product->count() < 9) {
        $additionalProducts = GocProduct::whereNotIn('product_id', $product->pluck('id'))
            ->take(7 - $product->count())
            ->get();
        $products = $product->merge($additionalProducts);
    }
    return $product;
}
function Relatedinterventions($intervention_id)
{
    $intervention_ids  = explode(',', $intervention_id);
    $countIntervention = count($intervention_ids);

    $neededCount         = 3 - $countIntervention;
    $interventionsToShow = [];
    foreach ($intervention_ids as $id) {
        if (checkInterventionHasProductFrontend($id) > 5) {
            $interventionsToShow[] = $id;
        }
    }
    if ($neededCount > 0) {
        $additionalInterventions = ZInterventionConfig::where('intervention_status', 'Published')
            ->where('is_visible', 'Yes')
            ->get(['intervention_id'])
            ->filter(function ($intervention) use ($interventionsToShow) {
                return ! in_array($intervention->intervention_id, $interventionsToShow) &&
                    checkInterventionHasProductFrontend($intervention->intervention_id) > 5;
            })
            ->take($neededCount);
        $interventionsToShow = array_merge(
            $interventionsToShow,
            $additionalInterventions->pluck('intervention_id')->toArray()
        );
    }
    return $interventionsToShow;
}

function getUpsellingProductById($prod_id)
{
    $upId = explode(',', (GocProduct::where('product_id', $prod_id)->first(['prod_upselling']))->prod_upselling);
    return $upId;
}
function getProductDetailsById($prod_id)
{
    $product = GocProduct::where('product_id', $prod_id)->first();
    return $product;
}
function get_intervention_From_Intervention_Id($intervention_id)
{
    $data = ZInterventionConfig::where('intervention_id', $intervention_id)->first();
    return $data;
}
function get_all_product_from_intervention($intervention_id)
{
    $nowDateTime  = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
    $product_list = GocProduct::whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
        ->whereRaw('FIND_IN_SET(?, intervention_id)', [$intervention_id])
        ->pluck('product_id')
        ->toArray();
    return $product_list;
}
function get_min_percentage_from_product_list($product_list)
{
    $products = GocProduct::whereIn('product_id', $product_list)
        ->get(['product_id', 'product_mrp', 'our_price']);
    // return $products;
    $percentages = $products->map(function ($product) {
        if ($product->product_mrp > 0) {
            return (int) floor((($product->product_mrp - $product->our_price) / $product->product_mrp) * 100);
        }
        return 0;
    })->toArray();
    $min_percentage = ! empty($percentages) ? min($percentages) : null;
    return $min_percentage === 0 ? 1 : $min_percentage;
}
function get_Random_product_images_from_product_id($product_ids)
{
    $product_images = GocProductGallery::whereIn("product_id", $product_ids)
        ->pluck('image_name', 'product_id')
        ->toArray();
    return $product_images;
}
function get_customers_gst_details($auth_id)
{
    $data = GocCustomerGstDetails::where('u_id', $auth_id)->orderBy('gst_id', 'DESC')->get();
    return $data;
}
function checInfokLikeByUser($info_id)
{
    $checkLike = GocLikeActivity::where('source', 'Infographics')->where('source_id', $info_id)->where('u_id', Auth::user()->u_id)->exists();
    // dd($checkLike);
    return $checkLike;
}
function checkListicleCategory($list_id)
{
    $likeCat = GocLikeActivity::where('source', 'Listicle')->where('source_id', $list_id)->where('u_id', Auth::user()->u_id)->first(['l_category']);
    // dd($likeCat);
    return $likeCat;
}
function all_published_Category()
{
    $data = ZCategoryConfig::where('category_status', 'Published')->get();
    return $data;
}
function get_Author_image($id)
{
    $image = User::where('u_id', $id)->first(['profile_image']);
    return $image;
}
function get_author_data($id)
{
    $data = User::where('u_id', $id)->first();
    return $data;
}
function getTotalBlogLike($blog_id)
{
    $likes = GocLikeActivity::where('source', 'Blogs')
        ->where('source_id', $blog_id)
        ->get();
    $userIds = $likes->pluck('u_id')->unique();

    $users = User::whereIn('u_id', $userIds)->get()->keyBy('u_id');

    $likes->transform(function ($like) use ($users) {
        $like->user = $users->get($like->u_id);
        return $like;
    });

    return $likes;
}

function get_blogData_By_catgeory($id)
{
    $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
    $data        = GocBlog::where('category_id', $id)
        ->whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
        ->where('review', '!=', 'Rejected')
        ->where('blog_visibility', '<>', 'Hide')->with('author')
        ->get();
    return $data;
}
function get_author_blog_count($uid)
{
    $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
    $count       = GocBlog::where('blog_author_id', $uid)
        ->whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
        ->where('review', '!=', 'Rejected')
        ->where('blog_visibility', '<>', 'Hide')
        ->count();
    return $count;
}
function get_all_published_blog_category()
{
    $get_category = ZBlogCategoryConfig::where('category_status', 'Published')->get(['category_id', 'category_name']);
    return $get_category;
}
function all_history_data_blog($blog_id)
{
    $get_history = GocBlogActivityLogs::where('id', $blog_id)->whereNot('activity_type', 'Blog Comment Added')->whereNot('activity_type', 'Liked')->get();
    return $get_history;
}
function get_all_published_blog_interest()
{
    $get_interest = ZInterestConfig::where('interest_status', 'Published')->get(['interest_id', 'interest_name']);
    return $get_interest;
}
function retrive_nextprevious_blog($blog_id)
{
    $currentBlog = GocBlog::find($blog_id);
    if (! $currentBlog) {
        return null;
    }
    $nowDateTime  = \Carbon\Carbon::createFromFormat('d M Y H:i', $currentBlog->blogs_publish_dt);
    $previousBlog = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt, "%d %b %Y %H:%i") < ?', [$nowDateTime])
        ->where('review', '!=', 'Rejected')
        ->where('blog_visibility', '<>', 'Hide')
        ->orderByRaw('STR_TO_DATE(blogs_publish_dt, "%d %b %Y %H:%i") DESC')
        ->first(['blog_slug']);
    $nextBlog = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt, "%d %b %Y %H:%i") > ?', [$nowDateTime])
        ->where('review', '!=', 'Rejected')
        ->where('blog_visibility', '<>', 'Hide')
        ->orderByRaw('STR_TO_DATE(blogs_publish_dt, "%d %b %Y %H:%i") ASC')
        ->first(['blog_slug']);

    return [
        'previous' => $previousBlog,
        'next'     => $nextBlog,
    ];
}
function get_all_helpfulData_count($msg_id, $source)
{
    $count = GocHelpful::where('hf_msg_source', $source)
        ->where('hf_msg_id', $msg_id)->count();
    return $count;
}
function getStoriesReviwerName($id)
{
    $name = GocActivityLogs::where('activity_type', 'User Story Status Updated Successfully')->where('id', $id)->pluck('user_name')->first();
    return $name;
}
function get_yes_helpfulData_count($msg_id, $source)
{
    $yesCount = GocHelpful::where('hf_msg_source', $source)
        ->where('hf_msg_id', $msg_id)->where('hf_msg_rsponse', 'Yes')->count();
    return $yesCount;
}
function getStorySlug($id)
{
    $getData = GocStories::where('u_id', $id)->first(['story_slug']);
    return $getData;
}
function formatOrderDateTime($date, $time)
{
    // $dateTime = Carbon::createFromFormat('Y-m-d H:i:s ', $date . ' ' . $time);
    $time     = preg_replace('/\s?(am|pm)/i', '', $time);
    $dateTime = Carbon::createFromFormat('Y-m-d H:i:s', $date . ' ' . $time);
    return $dateTime->format('d M, Y') . ', <small class="text-muted">' . $dateTime->format('h:i A') . '</small>';
}
function formatOrderDateTimeShipping($dt)
{
    // $dateTime = Carbon::createFromFormat('Y-m-d H:i:s ', $date . ' ' . $time);
    $dateTime = Carbon::createFromFormat('Y-m-d\TH:i', $dt);
    return $dateTime->format('d M, Y') . ', <small class="text-muted">' . $dateTime->format('h:i A') . '</small>';
}
function formatOnlyOrderDateTimeShipping($dt)
{
    // $dateTime = Carbon::createFromFormat('Y-m-d H:i:s ', $date . ' ' . $time);
    $dateTime = Carbon::createFromFormat('Y-m-d\TH:i', $dt);
    return $dateTime->format('d M, Y') . ' ' . $dateTime->format('h:i A');
}
function getRetirveOrderTransaction($transId)
{
    $order = GocOrder::where('transaction_order_id', $transId)->where('status', 'order placed')->orderby('order_id', 'DESC')->get();
    return $order;
}
function getRetirveOrderTransactions($transId)
{
    $order = GocOrder::where('transaction_order_id', $transId)->where('status', 'order approved')->orderby('order_id', 'DESC')->get();
    return $order;
}
function get_all_rto_address()
{
    $add = ZConfigPickupAddress::all();
    return $add;
}
// function getProductOnlyRating($pId)
// {
//     $data = GocReviewAndRatings::where('prod_id', $pId)->where('r_title', null)->where('r_msg', null)->orderBy('r_id', 'DESC')->with('rgalleries')->get();
//     return $data;
// }
// function getProductOnlyReview($pId)
// {
//     $data = GocReviewAndRatings::where('prod_id', $pId)->where('r_rating', null)->orderBy('r_id', 'DESC')->with('rgalleries')->get();
//     return $data;
// }

function getProductRatingsCount($pId)
{
    return GocReviewAndRatings::where('prod_id', $pId)
        ->whereNotNull('r_rating')
        ->where('r_rating', '!=', '')
        ->count();
}
function getResourceRatingsCount($pId)
{
    return GocResourceReviewAndRating::where('res_id', $pId)
        ->whereNotNull('r_rating')
        ->where('r_rating', '!=', '')
        ->count();
}

function getProductReviewsCount($pId)
{
    return GocReviewAndRatings::where('prod_id', $pId)
        ->where(function ($query) {
            $query->whereNotNull('r_title')->orWhere('r_title', '!=', '')
                ->orWhereNotNull('r_msg')->orWhere('r_msg', '!=', '');
        })
        ->count();
}
function getResourceReviewsCount($pId)
{
    return GocResourceReviewAndRating::where('res_id', $pId)
        ->where(function ($query) {
            $query->whereNotNull('r_title')->orWhere('r_title', '!=', '')
                ->orWhereNotNull('r_msg')->orWhere('r_msg', '!=', '');
        })
        ->count();
}

function getProductreviewRating($pId)
{
    $data = GocReviewAndRatings::where('prod_id', $pId)->orderBy('r_id', 'DESC')->with('rgalleries')->get();
    return $data;
}

function getResourcereviewRating($rId)
{
    $data = GocResourceReviewAndRating::where('res_id', $rId)->orderBy('r_id', 'DESC')->get();
    return $data;
}
function getStarCount($pId, $rating)
{
    return GocReviewAndRatings::where('prod_id', $pId)->where('r_rating', $rating)->count();
}
function getResourceStarCount($pId, $rating)
{
    return GocResourceReviewAndRating::where('res_id', $pId)->where('r_rating', $rating)->count();
}
function getProductReviewGivenOrNot($uId, $pId)
{
    $checkGiven = GocReviewAndRatings::where('u_id', $uId)->where('prod_id', $pId)->with('rgalleries')->get();
    return $checkGiven;
}
function getResourceReviewGivenOrNot($uId, $rId)
{
    $checkGiven = GocResourceReviewAndRating::where('u_id', $uId)->where('res_id', $rId)->get();
    return $checkGiven;
}
function checkUserBuyProduct($uid, $pId)
{
    $checkBuy = GocOrder::where('u_id', $uid)->where('item_id', $pId)->exists();
    return $checkBuy;
}
function get_all_endros_category()
{
    $data = GocProfessionalAndBussinessCategory::select('pb_cat_id', 'pb_category')
        ->where('pb_parent_role', 'Professional')
        ->get();
    $dataArray = $data->toArray();
    return $data;
}
function reviewCheck($uId, $eventId)
{
    $data = GocEventReviewAndRating::where('event_id', $eventId)->where('u_id', $uId)->first();
    return $data;
}
function hostReviewCheck($uId, $eventId)
{
    $data = GocEventHostReviewAndRating::where('event_id', $eventId)->where('u_id', $uId)->get();
    return $data;
}


function timeAgo($date, $time)
{
    // Remove any accidental "am"/"pm" if already in 24-hour format
    $time = preg_replace('/\s*(am|pm)$/i', '', trim($time));

    try {
        $datetime = new DateTime("$date $time");
    } catch (Exception $e) {
        return 'Invalid date';
    }

    $now = new DateTime();
    $seconds = $now->getTimestamp() - $datetime->getTimestamp();

    if ($seconds < 60) {
        return "$seconds seconds ago";
    } elseif ($seconds < 3600) {
        $minutes = floor($seconds / 60);
        return "$minutes minute" . ($minutes > 1 ? "s" : "") . " ago";
    } elseif ($seconds < 86400) {
        $hours = floor($seconds / 3600);
        return "$hours hour" . ($hours > 1 ? "s" : "") . " ago";
    } elseif ($seconds < 604800) {
        $days = floor($seconds / 86400);
        return "$days day" . ($days > 1 ? "s" : "") . " ago";
    } elseif ($seconds < 2592000) {
        $weeks = floor($seconds / 604800);
        return "$weeks week" . ($weeks > 1 ? "s" : "") . " ago";
    } elseif ($seconds < 31536000) {
        $months = floor($seconds / 2592000);
        return "$months month" . ($months > 1 ? "s" : "") . " ago";
    } else {
        $years = floor($seconds / 31536000);
        return "$years year" . ($years > 1 ? "s" : "") . " ago";
    }
}

function get_top_5_blog_interests(): Collection
{
    $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
    $interests = ZInterestConfig::where('interest_status', 'Published')
        ->get(['interest_id', 'interest_name']);
    $interestsWithCounts = $interests->map(function ($interest) use ($nowDateTime) {
        $blogCount = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->whereNotIn('review', ['Rejected', 'No update'])->where('blog_visibility', '<>', 'Hide')->whereRaw("FIND_IN_SET(?, interest_id)", [$interest->interest_id])->count();
        return [
            'interest_id' => $interest->interest_id,
            'interest_name' => $interest->interest_name,
            'blog_count' => $blogCount,
        ];
    });
    $top5 = $interestsWithCounts->sortByDesc('blog_count')->take(5)->values();

    return $top5;
}
