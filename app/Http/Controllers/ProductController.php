<?php
namespace App\Http\Controllers;

use App\Models\GocActivityLogs;
use App\Models\GocBlog;
use App\Models\GocBlogActivityLogs;
use App\Models\GocBlogComment;
use App\Models\GocContactUs;
use App\Models\GocEvents;
use App\Models\GocNewsletter;
use App\Models\GocOrder;
use App\Models\GocOrderActivityLogs;
use App\Models\GocProduct;
use App\Models\GocProductActivityLogs;
use App\Models\GocProductAdditionalInfo;
use App\Models\GocProductBullets;
use App\Models\GocProductCustom;
use App\Models\GocProductGallery;
use App\Models\GocProductSpecification;
use App\Models\GocProductStyle;
use App\Models\GocProductVariant;
use App\Models\GocWhatsapp;
use App\Models\ZBrandConfig;
use App\Models\ZConfigSafety;
use App\Models\ZInterestConfig;
use App\Models\ZResourceCategoryConfig;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Image;

class ProductController extends Controller
{

    public function manage_product(?string $id = null, $filter_form = '')
    {
        // return $id;
        if (Auth::check()) {
            if ($filter_form != '') {
                $whereFilterClause = "";
                if ($filter_form == 'Intervention') {
                    $whereFilterClause = "intervention_id";
                } else if ($filter_form == 'Category') {
                    $whereFilterClause = "goc_product.category_id";
                } else if ($filter_form == 'Brand') {
                    $whereFilterClause = "brand_id";
                } else if ($filter_form == 'Badge') {
                    $whereFilterClause = "badge_id";
                }

                if ($id) {
                    $decrypt_id  = Crypt::decryptString($id);
                    $status      = '';
                    $Pstatus     = '';
                    $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());

                    if ($filter_form == 'Badge' || $filter_form == 'Category' || $filter_form == 'Intervention') {
                        $query = GocProduct::whereRaw("FIND_IN_SET('$decrypt_id', $whereFilterClause)");
                        // dd($query);
                    } else {
                        $query = GocProduct::where($whereFilterClause, $decrypt_id);
                    }
                    $pub_product_query   = clone $query;
                    $sch_product_query   = clone $query;
                    $draft_product_query = clone $query;
                    $pub_product         = $pub_product_query->whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('product_id', 'DESC')->paginate(250);
                    $sch_product         = $sch_product_query->whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('product_id', 'DESC')->paginate(250);
                    $draft_product       = $draft_product_query->where('product_status', 'Draft')->orderBy('product_id', 'DESC')->paginate(250);
                    // dd($draft_product);
                    $hidden            = $query->where('product_visibility', 'No')->orderBy('product_id', 'DESC')->paginate(250);
                    $pub_product_all   = $pub_product_query->whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->count();
                    $sch_product_all   = $sch_product_query->whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])->count();
                    $draft_product_all = $draft_product_query->where('product_status', 'Draft')->count();
                    $hidden_prod_all   = $hidden->count();
                    return view('pages.Products.manage_products', compact('status', 'Pstatus', 'pub_product', 'pub_product_all', 'sch_product', 'sch_product_all', 'draft_product', 'draft_product_all', 'hidden', 'hidden_prod_all'));
                }
            }
            $status  = '';
            $Pstatus = '';
            // $pub_product = GocProduct::join('z_category_config', 'goc_product.category_id', '=', 'z_category_config.category_id')->where('product_status', 'Published')->orderBy('product_id', 'DESC')->paginate(50);
            // $nowDateTime = now_date_and_time();
            $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
            // dd($nowDateTime);
            // echo $nowDateTime;
            // $pub_product = GocProduct::join('z_category_config', 'goc_product.category_id', '=', 'z_category_config.category_id')->where('product_publish_date', '<=', $nowDateTime)->orderBy('product_id', 'DESC')->paginate(250);

            // $pub_product = GocProduct::join('z_category_config', 'goc_product.category_id', '=', 'z_category_config.category_id')
            // ->whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
            // ->orderBy('product_id', 'DESC')
            // ->paginate(250);
            $pub_product = GocProduct::whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->orderBy('product_id', 'DESC')
                ->paginate(250);

            // dd($pub_product);
            // var_dump($pub_product[0]['product_publish_date']);
            // $sch_product = GocProduct::join('z_category_config', 'goc_product.category_id', '=', 'z_category_config.category_id')->where('product_status', 'Scheduled')->orderBy('product_id', 'DESC')->paginate(50);
            $sch_product = GocProduct::whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->orderBy('product_id', 'DESC')->paginate(250);
            // dd($sch_product);
            $draft_product = GocProduct::where('product_status', 'Draft')->orderBy('product_id', 'DESC')->paginate(250);
            // dd($draft_product);
            $hidden            = GocProduct::join('z_category_config', 'goc_product.category_id', '=', 'z_category_config.category_id')->where('product_visibility', 'No')->orderBy('product_id', 'DESC')->paginate(250);
            $pub_product_all   = GocProduct::whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->count();
            $sch_product_all   = GocProduct::whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])->count();
            $draft_product_all = GocProduct::where('product_status', 'Draft')->count();
            $hidden_prod_all   = GocProduct::where('product_visibility', 'No')->count();
            return view('pages.Products.manage_products', compact('status', 'Pstatus', 'pub_product', 'pub_product_all', 'sch_product', 'sch_product_all', 'draft_product', 'draft_product_all', 'hidden', 'hidden_prod_all'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function product_filter(Request $goc)
    {
        if (Auth::check()) {
            $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
            // $nowDateTime = now_date_and_time();
            if (strpos($goc->product_name, 'EPM200') === 0) {
                $product_name = $goc->product_name;
                // dd("data exist");
                $Pstatus      = 'Null';
                $restOfDigits = substr($goc->product_name, 6);
                // dd($restOfDigits);
                $pub_product        = GocProduct::where('product_id', $restOfDigits)->whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('product_id', 'DESC')->paginate(250);
                $sch_product        = GocProduct::where('product_id', $restOfDigits)->whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('product_id', 'DESC')->paginate(250);
                $draft_product      = GocProduct::where('product_id', $restOfDigits)->where('product_status', 'Draft')->orderBy('product_id', 'DESC')->paginate(250);
                $hidden             = GocProduct::where('product_id', $restOfDigits)->where('product_visibility', 'No')->orderBy('product_id', 'DESC')->paginate(250);
                $pub_product_all    = $pub_product->count();
                $sch_product_all    = $sch_product->count();
                $draft_product_all  = $draft_product->count();
                $hidden_product_all = $hidden->count();
                if ($pub_product_all > 0 && $sch_product_all == 0 && $draft_product_all == 0 && $hidden_product_all == 0) {
                    $status = 'Published';
                    return view('pages.Products.manage_products', compact('pub_product', 'sch_product', 'draft_product', 'product_name', 'pub_product_all', 'sch_product_all', 'draft_product_all', 'status', 'hidden', 'hidden_product_all'));
                } elseif ($pub_product_all == 0 && $sch_product_all > 0 && $draft_product_all == 0 && $hidden_product_all == 0) {
                    $status = 'Scheduled';
                    return view('pages.Products.manage_products', compact('pub_product', 'sch_product', 'draft_product', 'product_name', 'pub_product_all', 'sch_product_all', 'draft_product_all', 'status', 'hidden', 'hidden_product_all'));
                } elseif ($pub_product_all == 0 && $sch_product_all == 0 && $draft_product_all > 0 && $hidden_product_all == 0) {
                    $status = 'Draft';
                    return view('pages.Products.manage_products', compact('pub_product', 'sch_product', 'draft_product', 'product_name', 'pub_product_all', 'sch_product_all', 'draft_product_all', 'status', 'hidden', 'hidden_product_all'));
                } elseif ($pub_product_all == 0 && $sch_product_all == 0 && $draft_product_all == 0 && $hidden_product_all > 0) {
                    $status = '';
                    return view('pages.Products.manage_products', compact('pub_product', 'sch_product', 'draft_product', 'product_name', 'pub_product_all', 'sch_product_all', 'draft_product_all', 'status', 'hidden', 'hidden_product_all'));
                } elseif ($pub_product_all > 0 && $sch_product_all > 0 && $draft_product_all == 0 && $hidden_product_all == 0) {
                    $status = ['Published', 'Scheduled'];
                    return view('pages.Products.manage_products', compact('pub_product', 'sch_product', 'product_name', 'draft_product', 'pub_product_all', 'sch_product_all', 'draft_product_all', 'status', 'hidden', 'hidden_product_all'));
                } elseif ($pub_product_all > 0 && $sch_product_all == 0 && $draft_product_all > 0 && $hidden_product_all == 0) {
                    $status = ['Published', 'Draft'];
                    return view('pages.Products.manage_products', compact('pub_product', 'product_name', 'sch_product', 'draft_product', 'pub_product_all', 'sch_product_all', 'draft_product_all', 'status', 'hidden', 'hidden_product_all'));
                } elseif ($pub_product_all > 0 && $sch_product_all == 0 && $draft_product_all == 0 && $hidden_product_all > 0) {
                    $status = ['', 'Published'];
                    return view('pages.Products.manage_products', compact('pub_product', 'product_name', 'sch_product', 'draft_product', 'pub_product_all', 'sch_product_all', 'draft_product_all', 'status', 'hidden', 'hidden_product_all'));
                } elseif ($pub_product_all == 0 && $sch_product_all > 0 && $draft_product_all > 0 && $hidden_product_all == 0) {
                    $status = ['Scheduled', 'Draft'];
                    return view('pages.Products.manage_products', compact('draft_product', 'product_name', 'sch_product', 'pub_product', 'pub_product_all', 'sch_product_all', 'draft_product_all', 'status', 'hidden', 'hidden_product_all'));
                } elseif ($pub_product_all == 0 && $sch_product_all > 0 && $draft_product_all > 0 && $hidden_product_all > 0) {
                    $status = ['', 'Scheduled', 'Draft'];
                    return view('pages.Products.manage_products', compact('draft_product', 'product_name', 'sch_product', 'pub_product', 'pub_product_all', 'sch_product_all', 'draft_product_all', 'status', 'hidden', 'hidden_product_all'));
                } elseif ($pub_product_all > 0 && $sch_product_all > 0 && $draft_product_all > 0 && $hidden_product_all == 0) {
                    $status = ['Published', 'Scheduled', 'Draft'];
                    return view('pages.Products.manage_products', compact('pub_product', 'product_name', 'sch_product', 'draft_product', 'pub_product_all', 'sch_product_all', 'draft_product_all', 'status', 'hidden', 'hidden_product_all'));
                } elseif ($pub_product_all > 0 && $sch_product_all > 0 && $draft_product_all > 0 && $hidden_product_all > 0) {
                    $status = ['Published', 'Scheduled', 'Draft', ''];
                    return view('pages.Products.manage_products', compact('pub_product', 'product_name', 'sch_product', 'draft_product', 'pub_product_all', 'sch_product_all', 'draft_product_all', 'status', 'hidden', 'hidden_product_all'));
                } elseif ($pub_product_all == 0 && $sch_product_all == 0 && $draft_product_all == 0 && $hidden_product_all == 0) {
                    $status = '';
                    return view('pages.Products.manage_products', compact('pub_product', 'product_name', 'sch_product', 'draft_product', 'pub_product_all', 'sch_product_all', 'draft_product_all', 'status', 'hidden', 'hidden_product_all'));
                } else {
                    $status = '';
                }
            } else {
                // dd(strpos($goc->product_name, 'EPM21A') === 0);
                if (! empty($goc->product_name) && ! empty($goc->product_status)) {
                    if ($goc->product_status == "Published") {
                        $product_name = ucwords(strtolower(str_replace(' ', '', $goc->product_name)));
                        // $pub_product = GocProduct::join('z_category_config', 'goc_product.category_id', '=', 'z_category_config.category_id')->whereRaw('LOWER(REPLACE(prod_name," ","")) LIKE ?', ['%' . $product_name . '%'])->where('product_status', 'Published')->orderBy('product_id', 'DESC')->paginate(50);
                        $pub_product       = GocProduct::whereRaw('LOWER(REPLACE(prod_name," ","")) LIKE ?', ['%' . $product_name . '%'])->whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('product_id', 'DESC')->paginate(250);
                        $sch_product       = [];
                        $draft_product     = [];
                        $pub_product_all   = $pub_product->count();
                        $sch_product_all   = 0;
                        $draft_product_all = 0;
                        $status            = "Published";
                        return view('pages.Products.manage_products', compact('pub_product', 'sch_product', 'draft_product', 'product_name', 'pub_product_all', 'sch_product_all', 'draft_product_all', 'status'));
                    } elseif ($goc->product_status == "Scheduled") {
                        $product_name      = ucwords(strtolower(str_replace(' ', '', $goc->product_name)));
                        $sch_product       = GocProduct::whereRaw('LOWER(REPLACE(prod_name," ","")) LIKE ?', ['%' . $product_name . '%'])->whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('product_id', 'DESC')->paginate(250);
                        $pub_product       = [];
                        $draft_product     = [];
                        $pub_product_all   = 0;
                        $sch_product_all   = $sch_product->count();
                        $draft_product_all = 0;
                        $status            = "Scheduled";
                        return view('pages.Products.manage_products', compact('pub_product', 'sch_product', 'draft_product', 'product_name', 'pub_product_all', 'sch_product_all', 'draft_product_all', 'status'));
                    } elseif ($goc->product_status == "Draft") {

                        $product_name      = ucwords(strtolower(str_replace(' ', '', $goc->product_name)));
                        $draft_product     = GocProduct::whereRaw('LOWER(REPLACE(prod_name," ","")) LIKE ?', ['%' . $product_name . '%'])->where('product_status', 'Draft')->orderBy('product_id', 'DESC')->paginate(250);
                        $pub_product       = [];
                        $sch_product       = [];
                        $pub_product_all   = 0;
                        $sch_product_all   = 0;
                        $draft_product_all = $draft_product->count();
                        $status            = "Draft";
                        return view('pages.Products.manage_products', compact('pub_product', 'sch_product', 'draft_product', 'product_name', 'pub_product_all', 'sch_product_all', 'draft_product_all', 'status'));
                    }
                } elseif (! empty($goc->product_name) && empty($goc->product_status)) {
                    $Pstatus            = 'Null';
                    $product_name       = ucwords(strtolower(str_replace(' ', '', $goc->product_name)));
                    $pub_product        = GocProduct::whereRaw('LOWER(REPLACE(prod_name," ","")) LIKE ?', ['%' . $product_name . '%'])->whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('product_id', 'DESC')->paginate(250);
                    $sch_product        = GocProduct::whereRaw('LOWER(REPLACE(prod_name," ","")) LIKE ?', ['%' . $product_name . '%'])->whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('product_id', 'DESC')->paginate(250);
                    $draft_product      = GocProduct::whereRaw('LOWER(REPLACE(prod_name," ","")) LIKE ?', ['%' . $product_name . '%'])->where('product_status', 'Draft')->orderBy('product_id', 'DESC')->paginate(250);
                    $hidden             = GocProduct::whereRaw('LOWER(REPLACE(prod_name," ","")) LIKE ?', ['%' . $product_name . '%'])->where('product_visibility', 'No')->orderBy('product_id', 'DESC')->paginate(250);
                    $pub_product_all    = $pub_product->count();
                    $sch_product_all    = $sch_product->count();
                    $draft_product_all  = $draft_product->count();
                    $hidden_product_all = $hidden->count();
                    if ($pub_product_all > 0 && $sch_product_all == 0 && $draft_product_all == 0 && $hidden_product_all == 0) {
                        $status = 'Published';
                        return view('pages.Products.manage_products', compact('pub_product', 'sch_product', 'draft_product', 'product_name', 'pub_product_all', 'sch_product_all', 'draft_product_all', 'status', 'hidden', 'hidden_product_all'));
                    } elseif ($pub_product_all == 0 && $sch_product_all > 0 && $draft_product_all == 0 && $hidden_product_all == 0) {
                        $status = 'Scheduled';
                        return view('pages.Products.manage_products', compact('pub_product', 'sch_product', 'draft_product', 'product_name', 'pub_product_all', 'sch_product_all', 'draft_product_all', 'status', 'hidden', 'hidden_product_all'));
                    } elseif ($pub_product_all == 0 && $sch_product_all == 0 && $draft_product_all > 0 && $hidden_product_all == 0) {
                        $status = 'Draft';
                        return view('pages.Products.manage_products', compact('pub_product', 'sch_product', 'draft_product', 'product_name', 'pub_product_all', 'sch_product_all', 'draft_product_all', 'status', 'hidden', 'hidden_product_all'));
                    } elseif ($pub_product_all == 0 && $sch_product_all == 0 && $draft_product_all == 0 && $hidden_product_all > 0) {
                        $status = '';
                        return view('pages.Products.manage_products', compact('pub_product', 'sch_product', 'draft_product', 'product_name', 'pub_product_all', 'sch_product_all', 'draft_product_all', 'status', 'hidden', 'hidden_product_all'));
                    } elseif ($pub_product_all > 0 && $sch_product_all > 0 && $draft_product_all == 0 && $hidden_product_all == 0) {
                        $status = ['Published', 'Scheduled'];
                        return view('pages.Products.manage_products', compact('pub_product', 'sch_product', 'product_name', 'draft_product', 'pub_product_all', 'sch_product_all', 'draft_product_all', 'status', 'hidden', 'hidden_product_all'));
                    } elseif ($pub_product_all > 0 && $sch_product_all == 0 && $draft_product_all > 0 && $hidden_product_all == 0) {
                        $status = ['Published', 'Draft'];
                        return view('pages.Products.manage_products', compact('pub_product', 'product_name', 'sch_product', 'draft_product', 'pub_product_all', 'sch_product_all', 'draft_product_all', 'status', 'hidden', 'hidden_product_all'));
                    } elseif ($pub_product_all > 0 && $sch_product_all == 0 && $draft_product_all == 0 && $hidden_product_all > 0) {
                        $status = ['', 'Published'];
                        return view('pages.Products.manage_products', compact('pub_product', 'product_name', 'sch_product', 'draft_product', 'pub_product_all', 'sch_product_all', 'draft_product_all', 'status', 'hidden', 'hidden_product_all'));
                    } elseif ($pub_product_all == 0 && $sch_product_all > 0 && $draft_product_all > 0 && $hidden_product_all == 0) {
                        $status = ['Scheduled', 'Draft'];
                        return view('pages.Products.manage_products', compact('draft_product', 'product_name', 'sch_product', 'pub_product', 'pub_product_all', 'sch_product_all', 'draft_product_all', 'status', 'hidden', 'hidden_product_all'));
                    } elseif ($pub_product_all == 0 && $sch_product_all > 0 && $draft_product_all > 0 && $hidden_product_all > 0) {
                        $status = ['', 'Scheduled', 'Draft'];
                        return view('pages.Products.manage_products', compact('draft_product', 'product_name', 'sch_product', 'pub_product', 'pub_product_all', 'sch_product_all', 'draft_product_all', 'status', 'hidden', 'hidden_product_all'));
                    } elseif ($pub_product_all > 0 && $sch_product_all > 0 && $draft_product_all > 0 && $hidden_product_all == 0) {
                        $status = ['Published', 'Scheduled', 'Draft'];
                        return view('pages.Products.manage_products', compact('pub_product', 'product_name', 'sch_product', 'draft_product', 'pub_product_all', 'sch_product_all', 'draft_product_all', 'status', 'hidden', 'hidden_product_all'));
                    } elseif ($pub_product_all > 0 && $sch_product_all > 0 && $draft_product_all > 0 && $hidden_product_all > 0) {
                        $status = ['Published', 'Scheduled', 'Draft', ''];
                        return view('pages.Products.manage_products', compact('pub_product', 'product_name', 'sch_product', 'draft_product', 'pub_product_all', 'sch_product_all', 'draft_product_all', 'status', 'hidden', 'hidden_product_all'));
                    } elseif ($pub_product_all == 0 && $sch_product_all == 0 && $draft_product_all == 0 && $hidden_product_all == 0) {
                        $status = '';
                        return view('pages.Products.manage_products', compact('pub_product', 'product_name', 'sch_product', 'draft_product', 'pub_product_all', 'sch_product_all', 'draft_product_all', 'status', 'hidden', 'hidden_product_all'));
                    } else {
                        $status = '';
                    }
                } elseif (empty($goc->product_name) && ! empty($goc->product_status)) {
                    $status = 'Null';
                    if ($goc->product_status == "Published") {
                        $Pstatus           = $goc->product_status;
                        $pub_product       = GocProduct::whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('product_id', 'DESC')->paginate(250);
                        $sch_product       = GocProduct::whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('product_id', 'DESC')->paginate(250);
                        $draft_product     = GocProduct::where('product_status', 'Draft')->orderBy('product_id', 'DESC')->paginate(250);
                        $pub_product_all   = $pub_product->count();
                        $sch_product_all   = $sch_product->count();
                        $draft_product_all = $draft_product->count();
                        return view('pages.Products.manage_products', compact('pub_product', 'sch_product', 'draft_product', 'pub_product_all', 'sch_product_all', 'draft_product_all', 'Pstatus'));
                    } elseif ($goc->product_status == "Scheduled") {
                        $Pstatus           = $goc->product_status;
                        $pub_product       = GocProduct::whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('product_id', 'DESC')->paginate(250);
                        $sch_product       = GocProduct::whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('product_id', 'DESC')->paginate(250);
                        $draft_product     = GocProduct::where('product_status', 'Draft')->orderBy('product_id', 'DESC')->paginate(250);
                        $pub_product_all   = $pub_product->count();
                        $sch_product_all   = $sch_product->count();
                        $draft_product_all = $draft_product->count();
                        return view('pages.Products.manage_products', compact('pub_product', 'sch_product', 'draft_product', 'pub_product_all', 'sch_product_all', 'draft_product_all', 'Pstatus'));
                    } elseif ($goc->product_status == "Draft") {
                        $Pstatus           = $goc->product_status;
                        $pub_product       = GocProduct::whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('product_id', 'DESC')->paginate(250);
                        $sch_product       = GocProduct::whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('product_id', 'DESC')->paginate(250);
                        $draft_product     = GocProduct::where('product_status', 'Draft')->orderBy('product_id', 'DESC')->paginate(250);
                        $pub_product_all   = $pub_product->count();
                        $sch_product_all   = $sch_product->count();
                        $draft_product_all = $draft_product->count();
                        return view('pages.Products.manage_products', compact('pub_product', 'sch_product', 'draft_product', 'pub_product_all', 'sch_product_all', 'draft_product_all', 'Pstatus'));
                    } else {
                        return redirect()->route('manage_product');
                    }
                } elseif (empty($goc->product_name) && empty($goc->product_status)) {
                    // dd("both data empty");
                    return redirect()->route('manage_product');
                } else {
                    return redirect()->route('manage_product');
                }
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function update_filter_sch(Request $goc)
    {
        if (Auth::check()) {
            $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
            // $nowDateTime = now_date_and_time();
            // return $goc;
            // exit();
            $Pstatus           = "Scheduled";
            $pubQuery          = GocProduct::whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')]);
            $schQuery          = GocProduct::whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')]);
            $draftQuery        = GocProduct::where('product_status', 'Draft');
            $hiddenQuery       = GocProduct::where('product_visibility', 'No');
            $pub_product       = $pubQuery->orderBy('product_id', 'DESC')->paginate(250);
            $sch_product       = $schQuery->orderBy('product_id', 'DESC')->paginate(250);
            $draft_product     = $draftQuery->orderBy('product_id', 'DESC')->paginate(250);
            $hidden            = $hiddenQuery->orderBy('product_id', 'DESC')->paginate(250);
            $hidden_prod_all   = $hiddenQuery->count();
            $pub_product_all   = $pubQuery->count();
            $sch_product_all   = $schQuery->count();
            $draft_product_all = $draftQuery->count();
            return view('pages.Products.manage_products', compact('sch_product', 'pub_product_all', 'sch_product_all', 'draft_product_all', 'Pstatus', 'hidden', 'hidden_prod_all'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function update_filter_pub(Request $goc)
    {
        if (Auth::check()) {
            // $nowDateTime = now_date_and_time();
            $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
            // return $goc;
            // exit();
            $Pstatus           = "Published";
            $pubQuery          = GocProduct::whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')]);
            $schQuery          = GocProduct::whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')]);
            $draftQuery        = GocProduct::where('product_status', 'Draft');
            $hidenQuery        = GocProduct::where('product_visibility', 'No');
            $pub_product       = $pubQuery->orderBy('product_id', 'DESC')->paginate(50);
            $sch_product       = $schQuery->orderBy('product_id', 'DESC')->paginate(50);
            $draft_product     = $draftQuery->orderBy('product_id', 'DESC')->paginate(50);
            $hidden            = $hidenQuery->orderBy('product_id', 'DESC')->paginate(50);
            $hidden_prod_all   = $hidenQuery->count();
            $pub_product_all   = $pubQuery->count();
            $sch_product_all   = $schQuery->count();
            $draft_product_all = $draftQuery->count();
            return view('pages.Products.manage_products', compact('pub_product', 'pub_product_all', 'sch_product_all', 'draft_product_all', 'Pstatus', 'hidden', 'hidden_prod_all'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function update_filter_drf(Request $goc)
    {
        if (Auth::check()) {
            // $nowDateTime = now_date_and_time();
            $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
            // return $goc;
            $Pstatus           = "Draft";
            $pubQuery          = GocProduct::whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')]);
            $schQuery          = GocProduct::whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')]);
            $draftQuery        = GocProduct::where('product_status', 'Draft');
            $hiddenQuery       = GocProduct::where('product_visibility', 'No');
            $pub_product       = $pubQuery->paginate(50);
            $sch_product       = $schQuery->orderBy('product_id', 'DESC')->paginate(50);
            $draft_product     = $draftQuery->orderBy('product_id', 'DESC')->paginate(50);
            $hidden            = $hiddenQuery->orderBy('product_id', 'DESC')->paginate(50);
            $hidden_prod_all   = $hiddenQuery->count();
            $pub_product_all   = $pubQuery->count();
            $sch_product_all   = $schQuery->count();
            $draft_product_all = $draftQuery->count();
            return view('pages.Products.manage_products', compact('draft_product', 'pub_product_all', 'sch_product_all', 'draft_product_all', 'Pstatus', 'hidden', 'hidden_prod_all'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function update_filter_hidden(Request $goc)
    {
        if (Auth::check()) {
            // $nowDateTime = now_date_and_time();
            $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
            // return $goc;
            $Pstatus           = "Hidden";
            $pub_product       = GocProduct::whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('product_id', 'DESC')->paginate(50);
            $sch_product       = GocProduct::whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('product_id', 'DESC')->paginate(50);
            $draft_product     = GocProduct::where('product_status', 'Draft')->orderBy('product_id', 'DESC')->paginate(50);
            $hidden            = GocProduct::where('product_visibility', 'No')->orderBy('product_id', 'DESC')->paginate(50);
            $hidden_prod_all   = GocProduct::where('product_visibility', 'No')->count();
            $pub_product_all   = $pub_product->count();
            $sch_product_all   = $sch_product->count();
            $draft_product_all = $draft_product->count();
            return view('pages.Products.manage_products', compact('draft_product', 'pub_product_all', 'sch_product_all', 'draft_product_all', 'Pstatus', 'hidden', 'hidden_prod_all'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_simple_product()
    {
        if (Auth::check()) {
            return view('pages.Products.add_simple_product');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    // public function clone_data(Request $goc){
    //     return $goc;
    // }
    public function check_product_slug(Request $goc)
    {
        // dd($goc);
        $slug         = $goc->input('slug');
        $existingSlug = GocProduct::where('product_slug', $slug)->exists();
        return response()->json(['exists' => $existingSlug]);
    }
    public function fetch_product_details($id)
    {
        // dd($id);
        if ($id == 0) {
            // dd($id);
            return response()->json([
                'data'           => '',
                'brandId'        => '',
                'bullets'        => '',
                'brandImage'     => '',
                'badgeId'        => '',
                'categoryId'     => '',
                'interventionId' => '',
                'hsn_sacId '     => '',
                'rr_field'       => '',
                'rr_timeline'    => '',
            ]);
        } else {
            $p_details = GocProduct::where('product_id', $id)->get();
            $brand_id  = $p_details[0]['brand_id'];
            $safety_id = $p_details[0]['safety_id'];
            // dd($safety_id);
            $safety = ZConfigSafety::where('safety_id', $safety_id)->get();
            // dd($safety);
            $bImage = ZBrandConfig::where('brand_id', $brand_id)->get();
            // dd($bImage[0]->brand_thumbnail);
            $badge_id  = $p_details[0]['badge_id'];
            $bullet_id = GocProductBullets::where('product_id', $id)->get();
            // dd($bullet_id);
            $bullets = $bullet_id->pluck('bullet_point')->toArray();
            // dd($bullets);
            $prod_Spec = GocProductSpecification::where('product_id', $id)->get();
            // dd($prod_Spec);
            // $specifications = $prod_Spec->pluck('specification_description','specification_name')->toArray();
            $specifications = $prod_Spec->map(function ($spec) {
                return [
                    'name'        => $spec->specification_name,
                    'description' => $spec->specification_description,
                ];
            })->toArray();
            // dd($specifications);
            $prod_Add = GocProductAdditionalInfo::where('product_id', $id)->get();
            // dd($prod_Add);
            // $addInfos = $prod_Add->pluck('addi_info_description','addi_info_name')->toArray(); addi_info_name
            $addInfos = $prod_Add->map(function ($info) {
                return [
                    'addInfo'     => $info->addi_info_name,
                    'description' => $info->addi_info_description,
                ];
            });
            // dd($addInfos);
            $category_id          = $p_details[0]['category_id'];
            $intervention_id      = $p_details[0]['intervention_id'];
            $hsn_sac_id           = $p_details[0]['hsn_sac_id'];
            $stock                = $p_details[0]['stock_amount'];
            $back_order           = $p_details[0]['back_order'];
            $zero_stock_action    = $p_details[0]['zero_stock_action'];
            $show_available_stock = $p_details[0]['show_available_stock'];
            $product_visibility   = $p_details[0]['product_visibility'];
            $product_hsn_sac_id   = $p_details[0]['hsn_sac_id'];
            $rr_field             = $p_details[0]['return_replace'];
            $rr_timeline          = $p_details[0]['rr_timeline'];
            // dd($p_details[0]);
            // dd($p_details);
            return response()->json([
                'data'                 => $p_details,
                'brandId'              => $brand_id,
                'safetyId'             => $safety_id,
                'bullets'              => $bullets,
                'spec'                 => $specifications,
                'addinfo'              => $addInfos,
                'brandImage'           => $bImage[0]->brand_thumbnail,
                'badgeId'              => $badge_id,
                'categoryId'           => $category_id,
                'interventionId'       => $intervention_id,
                'hsn_sacId '           => $hsn_sac_id,
                'stock'                => $stock,
                'back_order'           => $back_order,
                'zero_stock_action'    => $zero_stock_action,
                'show_available_stock' => $show_available_stock,
                'product_visibility'   => $product_visibility,
                'hsn_sac_id'           => $product_hsn_sac_id,
                'rr_field'             => $rr_field,
                'rr_timeline'          => $rr_timeline,
            ]);
        }
    }
    public function check_validate_sku_code(Request $goc)
    {
        $skuCode = $goc->query('input');
        // dd($skuCode);
        $checkSKuCOdeExistOrNot = GocProduct::where('sku_code', $skuCode)->exists();
        // dd($checkSKuCOdeExistOrNot);
        return response()->json([
            'check' => $checkSKuCOdeExistOrNot,
        ]);
    }
    public function check_validate_sku_code_edit_product(Request $goc)
    {
        $skuCode = $goc->query('input');
        $id      = $goc->query('pid');
        // dd($skuCode);
        $checkSKuCOdeExistOrNot = GocProduct::whereNot('product_id', $id)->where('sku_code', $skuCode)->exists();
        // dd($checkSKuCOdeExistOrNot);
        return response()->json([
            'check' => $checkSKuCOdeExistOrNot,
        ]);
    }
    public function check_validate_ean_code_edit_product(Request $goc)
    {
        $eanCode = $goc->query('input');
        $id      = $goc->query('pid');
        // dd($eanCode);
        $checkEanCOdeExistOrNot = GocProduct::whereNot('product_id', $id)->where('ean_code', $eanCode)->exists();
        // dd($checkEanCOdeExistOrNot);
        return response()->json([
            'check' => $checkEanCOdeExistOrNot,
        ]);
    }
    public function check_validate_ean_code(Request $goc)
    {
        $eanCode = $goc->query('input');
        // dd($eanCode);
        $checkEanCOdeExistOrNot = GocProduct::where('ean_code', $eanCode)->exists();
        // dd($checkEanCOdeExistOrNot);
        return response()->json([
            'check' => $checkEanCOdeExistOrNot,
        ]);
    }

    public function add_simple_product_post(Request $goc)
    {
        // dd($goc);
        // return $_FILES['product_image'];
        if (Auth::check()) {
            if (isset($goc->upselling_select1) && is_array($goc->upselling_select1) && $goc->upselling_select1 !== ['NA']) {
                $upsellingSelectString = implode(',', $goc->upselling_select1);
            } else {
                $upsellingSelectString = 'NA';
            }
            // dd($goc);
            $product_key        = generate_key();
            $product_dimension  = $goc->product_weight . "," . $goc->product_weight_unit . "," . $goc->product_length . "," . $goc->product_width . "," . $goc->product_height . "," . $goc->product_dimension_unit;
            $shipping_dimension = $goc->shipping_weight . "," . $goc->shipping_weight_unit . "," . $goc->shipping_length . "," . $goc->shipping_width . "," . $goc->shipping_height . "," . $goc->shipping_dimension_unit;
            $product_type       = "Simple";
            $add_product        = GocProduct::create([
                'product_key'          => $product_key,
                'prod_name'            => ucwords($goc->product_name),
                'product_slug'         => strtolower($goc->product_slug),
                'prod_description'     => $goc->product_description,
                'product_type'         => $product_type,
                'category_id'          => implode(",", $goc->category_id),
                'brand_id'             => $goc->brand_id,
                'badge_id'             => implode(",", $goc->badge_id),
                'intervention_id'      => implode(",", $goc->intervention_id),
                'hsn_sac_id'           => $goc->hsn_sac_code,
                'safety_id'            => $goc->safety_id,
                'product_visibility'   => $goc->product_visibility,
                'product_status'       => $goc->product_status,
                'product_publish_date' => $goc->product_publish_date,
                'product_mrp'          => $goc->product_mrp,
                'our_price'            => $goc->our_price,
                'sale_price'           => $goc->sale_price,
                'sale_start_date'      => $goc->sale_start_date,
                'sale_end_date'        => $goc->sale_end_date,
                'product_dimension'    => $product_dimension,
                'shipping_dimension'   => $shipping_dimension,
                'sku_code'             => $goc->sku_code,
                'ean_code'             => $goc->ean_code,
                'gtin_code'            => $goc->gtin_code,
                'max_qty_order'        => $goc->max_qty_order,
                'stock_amount'         => 0,
                'is_gift_message'      => isset($goc->is_gift_message) ? $goc->is_gift_message : "No",
                'is_gift_wrap'         => isset($goc->is_gift_wrap) ? $goc->is_gift_wrap : "No",
                'is_customization'     => isset($goc->is_customization) ? $goc->is_customization : "No",
                'return_replace'       => isset($goc->return_replace) ? $goc->return_replace : null,
                'rr_timeline'          => isset($goc->rr_timeline) ? $goc->rr_timeline : 0,
                'prod_upselling'       => $upsellingSelectString,
                'page_title'           => $goc->page_title,
                'meta_keywords'        => implode(",", $goc->meta_keywords),
                'meta_description'     => $goc->meta_description,
                'create_date'          => today_date(),
                'create_time'          => today_time(),
                'update_date'          => today_date(),
                'update_time'          => today_time(),
                'ip'                   => get_client_ip(),
                'browser'              => get_client_browser(),
            ]);
            if (isset($goc->bullets_name)) {
                foreach ($goc->bullets_name as $bullets) {
                    # code...
                    $add_bullet = GocProductBullets::create([
                        'product_id'   => $add_product->product_id,
                        'bullet_point' => $bullets,
                        'date'         => today_date(),
                        'time'         => today_time(),
                        'ip'           => get_client_ip(),
                        'browser'      => get_client_browser(),
                    ]);
                }
            }
            if (isset($goc->prod_specificaiton)) {
                $i = 0;
                // Save Specification
                foreach ($goc->prod_specificaiton as $specificaiton) {
                    # code...
                    $add_specification = GocProductSpecification::create([
                        'product_id'                => $add_product->product_id,
                        'specification_name'        => $specificaiton,
                        'specification_description' => $goc->prod_specificaiton_desc[$i],
                        'date'                      => today_date(),
                        'time'                      => today_time(),
                        'ip'                        => get_client_ip(),
                        'browser'                   => get_client_browser(),
                    ]);
                    $i++;
                }
            }
            if (isset($goc->prod_add_info)) {
                $i = 0;
                // Save Specification
                foreach ($goc->prod_add_info as $addi_info) {
                    # code...
                    $add_specification = GocProductAdditionalInfo::create([
                        'product_id'            => $add_product->product_id,
                        'addi_info_name'        => $addi_info,
                        'addi_info_description' => $goc->prod_add_info_desc[$i],
                        'date'                  => today_date(),
                        'time'                  => today_time(),
                        'ip'                    => get_client_ip(),
                        'browser'               => get_client_browser(),
                    ]);
                    $i++;
                }
            }
            if (isset($goc->product_image1)) {
                $i = 0;
                // dd();
                foreach ($goc->product_image1 as $images) {
                    if ($images != "undefined") {
                        $product_image = "";
                        $ext           = $images->getClientOriginalExtension();
                        $product_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                        $images->move(public_path('assets/product_image'), $product_image);
                        $thumb = Image::make(public_path('assets/product_image') . "/" . $product_image)->resize(200, 100, function ($constraint) {
                            $constraint->aspectRatio();
                        });
                        $thumb->save(public_path('assets/product_image_thumbnails') . "/" . $product_image);
                        $add_gallery = GocProductGallery::create([
                            'product_id' => $add_product->product_id,
                            'image_name' => $product_image,
                            'image_type' => $ext,
                            'date'       => today_date(),
                            'time'       => today_time(),
                            'ip'         => get_client_ip(),
                            'browser'    => get_client_browser(),
                        ]);
                    }
                }
            }
            $add_product_logs = GocProductActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => "Create simple product",
                'activity_notes' => substr($add_product['prod_name'], 0, 18) . ' Created simple product',
                'id'             => $add_product->product_id,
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
    // public function edit_simple_product(Request $goc, $product_id){
    //     if (Auth::check()) {
    //         $product_id = Crypt::decryptString($product_id);
    //         $product = GocProduct::where('product_id', $product_id)->first();
    //         return view('pages.Products.edit_simple_product', compact('product'));
    //     } else {
    //         return redirect("/")->with('login_error', 'Login details are not valid');
    //     }
    // }
    public function add_digital_product()
    {
        if (Auth::check()) {
            return view('pages.Products.add_digital_product');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_digital_product_post(Request $goc)
    {
        if (Auth::check()) {
            // return $goc;
            // dd($goc);
            if (isset($goc->upselling_select1) && is_array($goc->upselling_select1) && $goc->upselling_select1 !== ['NA']) {
                $upsellingSelectString = implode(',', $goc->upselling_select1);
            } else {
                $upsellingSelectString = 'NA';
            }
            $product_key        = generate_key();
            $product_dimension  = $goc->product_weight . "," . $goc->product_weight_unit . "," . $goc->product_length . "," . $goc->product_width . "," . $goc->product_height . "," . $goc->product_dimension_unit;
            $shipping_dimension = $goc->shipping_weight . "," . $goc->shipping_weight_unit . "," . $goc->shipping_length . "," . $goc->shipping_width . "," . $goc->shipping_height . "," . $goc->shipping_dimension_unit;
            $product_type       = "Digital";
            $add_product        = GocProduct::create([
                'product_key'          => $product_key,
                'prod_name'            => ucwords($goc->product_name),
                'product_slug'         => strtolower($goc->product_slug),
                'prod_description'     => $goc->product_description,
                'product_type'         => $product_type,
                'category_id'          => implode(",", $goc->category_id),
                'brand_id'             => $goc->brand_id,
                'badge_id'             => implode(",", $goc->badge_id),
                'intervention_id'      => implode(",", $goc->intervention_id),
                'hsn_sac_id'           => $goc->hsn_sac_code,
                'safety_id'            => $goc->safety_id,
                'product_visibility'   => $goc->product_visibility,
                'product_status'       => $goc->product_status,
                'product_publish_date' => $goc->product_publish_date,
                'product_mrp'          => $goc->product_mrp,
                'our_price'            => $goc->our_price,
                'sale_price'           => $goc->sale_price,
                'sale_start_date'      => $goc->sale_start_date,
                'sale_end_date'        => $goc->sale_end_date,
                'sku_code'             => $goc->sku_code,
                'ean_code'             => $goc->ean_code,
                'gtin_code'            => $goc->gtin_code,
                'stock_amount'         => 0,
                'prod_upselling'       => $upsellingSelectString,
                'page_title'           => $goc->page_title,
                'meta_keywords'        => implode(",", $goc->meta_keywords),
                'meta_description'     => $goc->meta_description,
                'create_date'          => today_date(),
                'create_time'          => today_time(),
                'update_date'          => today_date(),
                'update_time'          => today_time(),
                'ip'                   => get_client_ip(),
                'browser'              => get_client_browser(),
            ]);
            // Save Bullets
            if (isset($goc->bullets_name)) {
                foreach ($goc->bullets_name as $bullets) {
                    # code...
                    $add_bullet = GocProductBullets::create([
                        'product_id'   => $add_product->product_id,
                        'bullet_point' => $bullets,
                        'date'         => today_date(),
                        'time'         => today_time(),
                        'ip'           => get_client_ip(),
                        'browser'      => get_client_browser(),
                    ]);
                }
            }
            if (isset($goc->prod_specificaiton)) {
                $i = 0;
                // Save Specification
                foreach ($goc->prod_specificaiton as $specificaiton) {
                    # code...
                    $add_specification = GocProductSpecification::create([
                        'product_id'                => $add_product->product_id,
                        'specification_name'        => $specificaiton,
                        'specification_description' => $goc->prod_specificaiton_desc[$i],
                        'date'                      => today_date(),
                        'time'                      => today_time(),
                        'ip'                        => get_client_ip(),
                        'browser'                   => get_client_browser(),
                    ]);
                    $i++;
                }
            }
            if (isset($goc->prod_add_info)) {
                $i = 0;
                // Save Specification
                foreach ($goc->prod_add_info as $addi_info) {
                    # code...
                    $add_specification = GocProductAdditionalInfo::create([
                        'product_id'            => $add_product->product_id,
                        'addi_info_name'        => $addi_info,
                        'addi_info_description' => $goc->prod_add_info_desc[$i],
                        'date'                  => today_date(),
                        'time'                  => today_time(),
                        'ip'                    => get_client_ip(),
                        'browser'               => get_client_browser(),
                    ]);
                    $i++;
                }
            }
            if (isset($goc->product_image1)) {
                //  Save Product Images
                $i = 0;
                foreach ($goc->product_image1 as $images) {
                    if ($images != "undefined") {
                        $product_image = "";
                        $ext           = $images->getClientOriginalExtension();
                        $product_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                        $images->move(public_path('assets/product_image'), $product_image);
                        $thumb = Image::make(public_path('assets/product_image') . "/" . $product_image)->resize(200, 100, function ($constraint) {
                            $constraint->aspectRatio();
                        });
                        $path = public_path('assets/product_image_thumbnails');
                        if (! file_exists($path)) {
                            mkdir($path, 0777, true);
                        }
                        $thumb->save($path . "/" . $product_image);
                        // $thumb->save(public_path('assets/product_image_thumbnails') . "/" . $product_image);
                        $add_gallery = GocProductGallery::create([
                            'product_id' => $add_product->product_id,
                            'image_name' => $product_image,
                            'image_type' => $ext,
                            'date'       => today_date(),
                            'time'       => today_time(),
                            'ip'         => get_client_ip(),
                            'browser'    => get_client_browser(),
                        ]);
                    }
                }
            }
            $add_product_logs = GocProductActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => "Create Digital product",
                'activity_notes' => substr($add_product['prod_name'], 0, 18) . ' Created digital product',
                'id'             => $add_product->product_id,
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
    //
    public function preview()
    {
        return view('pages.Products.preview_demo');
    }
    //
    // public function add_product()
    // {
    //     if (Auth::check()) {
    //         return view('pages.Products.add_product');
    //     } else {
    //         return redirect("/")->with('login_error', 'Login details are not valid');
    //     }
    // }
    public function add_product_post(Request $goc)
    {
        if (Auth::check()) {
            // dd($goc);
            $product_key        = generate_key();
            $product_dimension  = $goc->product_weight . "," . $goc->product_weight_unit . "," . $goc->product_length . "," . $goc->product_width . "," . $goc->product_height . "," . $goc->product_dimension_unit;
            $shipping_dimension = $goc->shipping_weight . "," . $goc->shipping_weight_unit . "," . $goc->shipping_length . "," . $goc->shipping_width . "," . $goc->shipping_height . "," . $goc->shipping_dimension_unit;
            if (isset($goc->product_variant)) {
                $product_type = "Variant";
            } else if (isset($goc->product_digital)) {
                $product_type = "Digital";
            } else {
                $product_type = "Simple";
            }
            $add_product = GocProduct::create([
                'product_key'          => $product_key,
                'prod_name'            => ucwords($goc->product_name),
                'product_slug'         => strtolower($goc->product_slug),
                'prod_description'     => $goc->product_description,
                'product_type'         => $product_type,
                'category_id'          => implode(",", $goc->category_id),
                'brand_id'             => $goc->brand_id,
                'badge_id'             => implode(",", $goc->badge_id),
                'intervention_id'      => implode(",", $goc->intervention_id),
                'text_input'           => isset($goc->text_input) ? "Yes" : "",
                'color_id'             => $goc->color_id,
                'color_shape'          => $goc->color_shape,
                'size_id'              => isset($goc->size_id) ? implode(",", $goc->size_id) : null,
                'hsn_sac_id'           => $goc->hsn_sac_code,
                'safety_id'            => $goc->safety_id,
                'product_visibility'   => $goc->product_visibility,
                'product_status'       => $goc->product_status,
                'product_publish_date' => $goc->product_publish_date,
                'product_mrp'          => $goc->product_mrp,
                'our_price'            => $goc->our_price,
                'sale_price'           => $goc->sale_price,
                'sale_start_date'      => $goc->sale_start_date,
                'sale_end_date'        => $goc->sale_end_date,
                'product_dimension'    => $product_dimension,
                'shipping_dimension'   => $shipping_dimension,
                'sku_code'             => $goc->sku_code,
                'ean_code'             => $goc->ean_code,
                'gtin_code'            => $goc->gtin_code,
                'stock_status'         => $goc->stock_status,
                'max_qty_order'        => $goc->max_qty_order,
                'is_gift_message'      => isset($goc->is_gift_message) ? $goc->is_gift_message : "No",
                'is_gift_wrap'         => isset($goc->is_gift_wrap) ? $goc->is_gift_wrap : "No",
                'is_customization'     => isset($goc->is_customization) ? $goc->is_customization : "No",
                'return_replace'       => isset($goc->return_replace) ? $goc->return_replace : null,
                'rr_timeline'          => isset($goc->rr_timeline) ? $goc->rr_timeline : 0,
                'page_title'           => $goc->page_title,
                'meta_keywords'        => $goc->meta_keywords,
                'meta_description'     => $goc->meta_description,
                'create_date'          => today_date(),
                'create_time'          => today_time(),
                'update_date'          => today_date(),
                'update_time'          => today_time(),
                'ip'                   => get_client_ip(),
                'browser'              => get_client_browser(),
            ]);
            // Save Bullets
            foreach ($goc->bullets_name as $bullets) {
                # code...
                $add_bullet = GocProductBullets::create([
                    'product_id'   => $add_product->product_id,
                    'bullet_point' => $bullets,
                    'date'         => today_date(),
                    'time'         => today_time(),
                    'ip'           => get_client_ip(),
                    'browser'      => get_client_browser(),
                ]);
            }
            $i = 0;
            // Save Specification
            foreach ($goc->prod_specificaiton as $specificaiton) {
                # code...
                $add_specification = GocProductSpecification::create([
                    'product_id'                => $add_product->product_id,
                    'specification_name'        => $specificaiton,
                    'specification_description' => $goc->prod_specificaiton_desc[$i],
                    'date'                      => today_date(),
                    'time'                      => today_time(),
                    'ip'                        => get_client_ip(),
                    'browser'                   => get_client_browser(),
                ]);
                $i++;
            }
            $i = 0;
            // Save Specification
            foreach ($goc->prod_add_info as $addi_info) {
                # code...
                $add_specification = GocProductAdditionalInfo::create([
                    'product_id'            => $add_product->product_id,
                    'addi_info_name'        => $addi_info,
                    'addi_info_description' => $goc->prod_add_info_desc[$i],
                    'date'                  => today_date(),
                    'time'                  => today_time(),
                    'ip'                    => get_client_ip(),
                    'browser'               => get_client_browser(),
                ]);
                $i++;
            }
            //  Save Product Images
            $i = 0;
            foreach ($goc->product_image1 as $images) {
                $product_image = "";
                $ext           = $images->getClientOriginalExtension();
                $product_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                $images->move(public_path('assets/product_image'), $product_image);
                $thumb = Image::make(public_path('assets/product_image') . "/" . $product_image)->resize(200, 100, function ($constraint) {
                    $constraint->aspectRatio();
                });
                $thumb->save(public_path('assets/product_image_thumbnails') . "/" . $product_image);
                $add_gallery = GocProductGallery::create([
                    'product_id' => $add_product->product_id,
                    'image_name' => $product_image,
                    'image_type' => $ext,
                    'date'       => today_date(),
                    'time'       => today_time(),
                    'ip'         => get_client_ip(),
                    'browser'    => get_client_browser(),
                ]);
            }
            //  Save Product Images
            $i = 0;
            if (isset($goc->style_image)) {
                foreach ($goc->style_image as $images_style) {
                    $style_image = "";
                    $ext         = $images_style->getClientOriginalExtension();
                    $style_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                    $images_style->move(public_path('assets/style_image'), $style_image);
                    $thumb = Image::make(public_path('assets/style_image') . "/" . $style_image)->resize(200, 100, function ($constraint) {
                        $constraint->aspectRatio();
                    });
                    $thumb->save(public_path('assets/style_image_thumbnails') . "/" . $style_image);
                    $add_style = GocProductStyle::create([
                        'product_id'   => $add_product->product_id,
                        'style_name'   => $goc->style_name[$i],
                        'style_images' => $style_image,
                        'date'         => today_date(),
                        'time'         => today_time(),
                        'ip'           => get_client_ip(),
                        'browser'      => get_client_browser(),
                    ]);
                    $i++;
                }
            }
            //  Save Custom Attributes
            $i = 0;
            if (isset($goc->custom_attribute) && $goc->custom_attribute[0] != "") {
                foreach ($goc->custom_attribute as $attributes) {
                    $add_style = GocProductCustom::create([
                        'product_id'       => $add_product->product_id,
                        'custom_attribute' => $attributes,
                        'custom_value'     => $goc->custom_value[$i],
                        'date'             => today_date(),
                        'time'             => today_time(),
                        'ip'               => get_client_ip(),
                        'browser'          => get_client_browser(),
                    ]);
                    $i++;
                }
            }
            return response()->json([
                'status' => 200,
            ]);
            // return redirect()->to(route('manage_product', ['success' => 'added']))->with('success', 'product added');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_product(Request $goc, $product_id)
    {
        // return $goc->product_type;
        if (Auth::check()) {
            if ($goc->product_type == 'Simple') {
                $product_id = Crypt::decryptString($product_id);
                $product    = GocProduct::where('product_id', $product_id)->first();
                $images     = GocProductGallery::where('product_id', $product_id)->get();
                // return $images[0]['image_name'];
                // dd($product);
                // return $product['create_date'];
                return view('pages.Products.edit_simple_product', compact('product', 'images'));
            } elseif ($goc->product_type == 'Digital') {
                $product_id = Crypt::decryptString($product_id);
                $product    = GocProduct::where('product_id', $product_id)->first();
                $images     = GocProductGallery::where('product_id', $product_id)->get();

                // return $product;
                return view('pages.Products.edit_digital_product', compact('product', 'images'));
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }

    public function edit_simple_product_post(Request $goc)
    {
        // dd();
        // dd($goc);
        if (Auth::check()) {
            // return "edit simple product post";
            // return $goc;
            // dd($goc);
            if (isset($goc->upselling_select1) && is_array($goc->upselling_select1) && $goc->upselling_select1 !== ['NA']) {
                $upsellingSelectString = implode(',', $goc->upselling_select1);
            } else {
                $upsellingSelectString = 'NA';
            }
            $product             = GocProduct::where('product_id', $goc->product_id)->first();
            $product_dimension   = $goc->product_weight . "," . $goc->product_weight_unit . "," . $goc->product_length . "," . $goc->product_width . "," . $goc->product_height . "," . $goc->product_dimension_unit;
            $shipping_dimension  = $goc->shipping_weight . "," . $goc->shipping_weight_unit . "," . $goc->shipping_length . "," . $goc->shipping_width . "," . $goc->shipping_height . "," . $goc->shipping_dimension_unit;
            $product_type        = "Simple";
            $product_create_date = $product['create_date'];
            $product_create_time = $product['create_time'];
            $update_product      = GocProduct::where("product_id", $goc->product_id)->update([
                'prod_name'            => ucwords($goc->product_name),
                'product_slug'         => strtolower($goc->product_slug),
                'prod_description'     => $goc->product_description,
                'product_type'         => $product_type,
                'category_id'          => implode(",", $goc->category_id),
                'brand_id'             => $goc->brand_id,
                'badge_id'             => implode(",", $goc->badge_id),
                'intervention_id'      => implode(",", $goc->intervention_id),
                'hsn_sac_id'           => $goc->hsn_sac_code,
                'safety_id'            => $goc->safety_id,
                'product_visibility'   => $goc->product_visibility,
                'product_status'       => $goc->product_status,
                'product_publish_date' => $goc->product_publish_date,
                'product_mrp'          => $goc->product_mrp,
                'our_price'            => $goc->our_price,
                'sale_price'           => $goc->sale_price,
                'sale_start_date'      => $goc->sale_start_date,
                'sale_end_date'        => $goc->sale_end_date,
                'product_dimension'    => $product_dimension,
                'shipping_dimension'   => $shipping_dimension,
                'sku_code'             => $goc->sku_code,
                'ean_code'             => $goc->ean_code,
                'gtin_code'            => $goc->gtin_code,
                'max_qty_order'        => $goc->max_qty_order,
                'is_gift_message'      => isset($goc->is_gift_message) ? $goc->is_gift_message : "No",
                'is_gift_wrap'         => isset($goc->is_gift_wrap) ? $goc->is_gift_wrap : "No",
                'is_customization'     => isset($goc->is_customization) ? $goc->is_customization : "No",
                'return_replace'       => isset($goc->return_replace) ? $goc->return_replace : null,
                'rr_timeline'          => isset($goc->rr_timeline) ? $goc->rr_timeline : 0,
                'prod_upselling'       => $upsellingSelectString,
                'page_title'           => $goc->page_title,
                'meta_keywords'        => implode(",", $goc->meta_keywords),
                'meta_description'     => $goc->meta_description,
                'create_date'          => $product_create_date,
                'create_time'          => $product_create_time,
                'update_date'          => today_date(),
                'update_time'          => today_time(),
                'ip'                   => get_client_ip(),
                'browser'              => get_client_browser(),
            ]);
            if (isset($goc->bullets_name)) {
                $existingBullets = GocProductBullets::where('product_id', $goc->product_id)->get();
                foreach ($existingBullets as $existingBullets) {
                    $existingBullets->delete();
                }
                $i = 0;
                foreach ($goc->bullets_name as $bullets) {
                    $update_bullet = GocProductBullets::create([
                        'product_id'   => $goc->product_id,
                        'bullet_point' => $bullets,
                        'date'         => today_date(),
                        'time'         => today_time(),
                        'ip'           => get_client_ip(),
                        'browser'      => get_client_browser(),
                    ]);
                    $i++;
                }
            }
            if (isset($goc->prod_specificaiton)) {
                $existingProdSpecification = GocProductSpecification::where('product_id', $goc->product_id)->get();
                foreach ($existingProdSpecification as $existingProdSpecification) {
                    $existingProdSpecification->delete();
                }
                $i = 0;
                // Save Specification
                foreach ($goc->prod_specificaiton as $specificaiton) {
                    # code...
                    $add_specification = GocProductSpecification::create([
                        'product_id'                => $goc->product_id,
                        'specification_name'        => $specificaiton,
                        'specification_description' => $goc->prod_specificaiton_desc[$i],
                        'date'                      => today_date(),
                        'time'                      => today_time(),
                        'ip'                        => get_client_ip(),
                        'browser'                   => get_client_browser(),
                    ]);
                    $i++;
                }
            }
            if (isset($goc->prod_add_info)) {
                $existingAddInfo = GocProductAdditionalInfo::where('product_id', $goc->product_id)->get();
                foreach ($existingAddInfo as $existingAddInfo) {
                    $existingAddInfo->delete();
                }
                $i = 0;
                // Save Specification
                foreach ($goc->prod_add_info as $addi_info) {
                    # code...
                    $add_specification = GocProductAdditionalInfo::create([
                        'product_id'            => $goc->product_id,
                        'addi_info_name'        => $addi_info,
                        'addi_info_description' => $goc->prod_add_info_desc[$i],
                        'date'                  => today_date(),
                        'time'                  => today_time(),
                        'ip'                    => get_client_ip(),
                        'browser'               => get_client_browser(),
                    ]);
                    $i++;
                }
            }
            if (isset($goc->product_image1)) {
                $existingImages = GocProductGallery::where('product_id', $goc->product_id)->get();

                foreach ($existingImages as $existingImage) {
                    $imagePath     = public_path('assets/product_image') . '/' . $existingImage->image_name;
                    $thumbnailPath = public_path('assets/product_image_thumbnails') . '/' . $existingImage->image_name;
                    if (file_exists($imagePath)) {
                        unlink($imagePath);
                    }
                    if (file_exists($thumbnailPath)) {
                        unlink($thumbnailPath);
                    }
                    $existingImage->delete();
                }
                $i = 0;
                foreach ($goc->product_image1 as $images) {
                    if ($images != "undefined") {
                        $product_image = "";
                        $ext           = $images->getClientOriginalExtension();
                        $product_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                        $images->move(public_path('assets/product_image'), $product_image);
                        $thumb = Image::make(public_path('assets/product_image') . "/" . $product_image)->resize(200, 100, function ($constraint) {
                            $constraint->aspectRatio();
                        });
                        $thumb->save(public_path('assets/product_image_thumbnails') . "/" . $product_image);

                        $add_gallery = GocProductGallery::create([
                            'product_id' => $goc->product_id,
                            'image_name' => $product_image,
                            'image_type' => $ext,
                            'date'       => today_date(),
                            'time'       => today_time(),
                            'ip'         => get_client_ip(),
                            'browser'    => get_client_browser(),
                        ]);
                        $i++;
                    }
                }
            }
            $add_logs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Product Modified',
                'activity_notes' => ucwords($goc->product_name) . "product has been modified.",
                'id'             => $goc->product_id,
                'id_source'      => 'Simple Product',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            return response()->json([
                'status' => 200,
            ]);
            // return redirect()->to(route('manage_product', ['success' => 'modified']))->with('success', 'product modified');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }

    public function edit_digital_product_post(Request $goc)
    {
        // $product = GocProduct::where('product_id', $goc->product_id)->first();
        // return $product;
        // dd($product['create_date']);
        if (Auth::check()) {
            // return $goc;
            if (isset($goc->upselling_select1) && is_array($goc->upselling_select1) && $goc->upselling_select1 !== ['NA']) {
                $upsellingSelectString = implode(',', $goc->upselling_select1);
            } else {
                $upsellingSelectString = 'NA';
            }
            $product             = GocProduct::where('product_id', $goc->product_id)->first();
            $product_dimension   = $goc->product_weight . "," . $goc->product_weight_unit . "," . $goc->product_length . "," . $goc->product_width . "," . $goc->product_height . "," . $goc->product_dimension_unit;
            $shipping_dimension  = $goc->shipping_weight . "," . $goc->shipping_weight_unit . "," . $goc->shipping_length . "," . $goc->shipping_width . "," . $goc->shipping_height . "," . $goc->shipping_dimension_unit;
            $product_type        = "Digital";
            $product_create_date = $product['create_date'];
            $product_create_time = $product['create_time'];
            $update_product      = GocProduct::where("product_id", $goc->product_id)->update([
                'prod_name'            => ucwords($goc->product_name),
                'product_slug'         => strtolower($goc->product_slug),
                'prod_description'     => $goc->product_description,
                'product_type'         => $product_type,
                'category_id'          => implode(",", $goc->category_id),
                'brand_id'             => $goc->brand_id,
                'badge_id'             => implode(",", $goc->badge_id),
                'intervention_id'      => implode(",", $goc->intervention_id),
                'hsn_sac_id'           => $goc->hsn_sac_code,
                'safety_id'            => $goc->safety_id,
                'product_visibility'   => $goc->product_visibility,
                'product_status'       => $goc->product_status,
                'product_publish_date' => $goc->product_publish_date,
                'product_mrp'          => $goc->product_mrp,
                'our_price'            => $goc->our_price,
                'sale_price'           => $goc->sale_price,
                'sale_start_date'      => $goc->sale_start_date,
                'sale_end_date'        => $goc->sale_end_date,
                'sku_code'             => $goc->sku_code,
                'ean_code'             => $goc->ean_code,
                'gtin_code'            => $goc->gtin_code,
                'prod_upselling'       => $upsellingSelectString,
                'page_title'           => $goc->page_title,
                'meta_keywords'        => implode(",", $goc->meta_keywords),
                'meta_description'     => $goc->meta_description,
                'create_date'          => $product_create_date,
                'create_time'          => $product_create_time,
                'update_date'          => today_date(),
                'update_time'          => today_time(),
                'ip'                   => get_client_ip(),
                'browser'              => get_client_browser(),
            ]);
            if (isset($goc->bullets_name)) {
                $existingBullets = GocProductBullets::where('product_id', $goc->product_id)->get();
                foreach ($existingBullets as $existingBullets) {
                    $existingBullets->delete();
                }
                $i = 0;
                foreach ($goc->bullets_name as $bullets) {
                    # code...
                    $update_bullet = GocProductBullets::create([
                        'product_id'   => $goc->product_id,
                        'bullet_point' => $bullets,
                        'date'         => today_date(),
                        'time'         => today_time(),
                        'ip'           => get_client_ip(),
                        'browser'      => get_client_browser(),
                    ]);
                }
            }
            if (isset($goc->prod_specificaiton)) {
                $existingProdSpecification = GocProductSpecification::where('product_id', $goc->product_id)->get();
                foreach ($existingProdSpecification as $existingProdSpecification) {
                    $existingProdSpecification->delete();
                }
                $i = 0;
                // Save Specification
                foreach ($goc->prod_specificaiton as $specificaiton) {
                    # code...
                    $add_specification = GocProductSpecification::create([
                        'product_id'                => $goc->product_id,
                        'specification_name'        => $specificaiton,
                        'specification_description' => $goc->prod_specificaiton_desc[$i],
                        'date'                      => today_date(),
                        'time'                      => today_time(),
                        'ip'                        => get_client_ip(),
                        'browser'                   => get_client_browser(),
                    ]);
                    $i++;
                }
            }
            if (isset($goc->prod_add_info)) {
                $existingAddInfo = GocProductAdditionalInfo::where('product_id', $goc->product_id)->get();
                foreach ($existingAddInfo as $existingAddInfo) {
                    $existingAddInfo->delete();
                }
                $i = 0;
                // Save Specification
                foreach ($goc->prod_add_info as $addi_info) {
                    # code...
                    $add_specification = GocProductAdditionalInfo::create([
                        'product_id'            => $goc->product_id,
                        'addi_info_name'        => $addi_info,
                        'addi_info_description' => $goc->prod_add_info_desc[$i],
                        'date'                  => today_date(),
                        'time'                  => today_time(),
                        'ip'                    => get_client_ip(),
                        'browser'               => get_client_browser(),
                    ]);
                    $i++;
                }
            }
            if (isset($goc->product_image1)) {
                $existingImages = GocProductGallery::where('product_id', $goc->product_id)->get();

                foreach ($existingImages as $existingImage) {
                    // Delete image file
                    $imagePath     = public_path('assets/product_image') . '/' . $existingImage->image_name;
                    $thumbnailPath = public_path('assets/product_image_thumbnails') . '/' . $existingImage->image_name;

                    if (file_exists($imagePath)) {
                        unlink($imagePath);
                    }

                    if (file_exists($thumbnailPath)) {
                        unlink($thumbnailPath);
                    }

                    // Delete record from the GocProductGallery
                    $existingImage->delete();
                }
                $i = 0;
                foreach ($goc->product_image1 as $images) {
                    if ($images != "undefined") {
                        $product_image = "";
                        $ext           = $images->getClientOriginalExtension();
                        $product_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                        $images->move(public_path('assets/product_image'), $product_image);
                        $thumb = Image::make(public_path('assets/product_image') . "/" . $product_image)->resize(200, 100, function ($constraint) {
                            $constraint->aspectRatio();
                        });
                        $thumb->save(public_path('assets/product_image_thumbnails') . "/" . $product_image);

                        $add_gallery = GocProductGallery::create([
                            'product_id' => $goc->product_id,
                            'image_name' => $product_image,
                            'image_type' => $ext,
                            'date'       => today_date(),
                            'time'       => today_time(),
                            'ip'         => get_client_ip(),
                            'browser'    => get_client_browser(),
                        ]);
                        $i++;
                    }
                }
            }
            $add_logs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Product Modified',
                'activity_notes' => ucwords($goc->product_name) . " product has been modified.",
                'id'             => $goc->product_id,
                'id_source'      => 'Digital Product',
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

    // public function delete_drf_product_post(Request $goc)
    // {
    //     if (Auth::check()) {
    //         $nowDateTime    = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
    //         $delete_prod_id = explode(",", $goc->selected_prod_id);
    //         foreach ($delete_prod_id as $delete_prod) {
    //             $get_product_name = GocProduct::where('product_id', $delete_prod)->select('prod_name')->first();
    //             $add_logs         = GocActivityLogs::create([
    //                 'u_id'           => Auth::user()->u_id,
    //                 'role_id'        => Auth::user()->role_id,
    //                 'module_id'      => Auth::user()->module_id,
    //                 'user_name'      => Auth::user()->name,
    //                 'activity_type'  => 'Product Deleted',
    //                 'activity_notes' => ucwords($get_product_name->prod_name) . " product has been deleted.",
    //                 'id'             => $delete_prod,
    //                 'id_source'      => 'Product',
    //                 'date'           => today_date(),
    //                 'time'           => today_time(),
    //                 'ip'             => get_client_ip(),
    //                 'browser'        => get_client_browser(),
    //             ]);
    //         }

    //         $type = GocProduct::where('product_id', $delete_prod_id)->select('product_status')->first();

    //         $delete_product = GocProduct::whereIn('product_id', $delete_prod_id)->delete();

    //         $deleted = "Yes";
    //         if ($type["product_status"] == "Draft") {
    //             $Pstatus = "Draft";
    //             // dd($type);
    //             $pub_product       = GocProduct::whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('product_id', 'DESC')->paginate(50);
    //             $sch_product       = GocProduct::whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('product_id', 'DESC')->paginate(50);
    //             $draft_product     = GocProduct::where('product_status', 'Draft')->orderBy('product_id', 'DESC')->paginate(50);
    //             $pub_product_all   = $pub_product->count();
    //             $sch_product_all   = $sch_product->count();
    //             $draft_product_all = $draft_product->count();
    //             return view('pages.Products.manage_products', compact('pub_product', 'sch_product', 'draft_product', 'pub_product_all', 'sch_product_all', 'draft_product_all', 'Pstatus', 'deleted'));
    //         } else if ($type["product_status"] == "Published") {
    //             $Pstatus = "Published";
    //             // dd($type);
    //             $pub_product       = GocProduct::whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('product_id', 'DESC')->paginate(50);
    //             $sch_product       = GocProduct::whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('product_id', 'DESC')->paginate(50);
    //             $draft_product     = GocProduct::where('product_status', 'Draft')->orderBy('product_id', 'DESC')->paginate(50);
    //             $pub_product_all   = $pub_product->count();
    //             $sch_product_all   = $sch_product->count();
    //             $draft_product_all = $draft_product->count();
    //             return view('pages.Products.manage_products', compact('pub_product', 'pub_product_all', 'sch_product_all', 'draft_product_all', 'Pstatus', 'deleted'));
    //         } else if ($type["product_status"] == "Scheduled") {
    //             $Pstatus = "Scheduled";
    //             // dd($type);
    //             $pub_product       = GocProduct::whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('product_id', 'DESC')->paginate(50);
    //             $sch_product       = GocProduct::whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") > ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('product_id', 'DESC')->paginate(50);
    //             $draft_product     = GocProduct::where('product_status', 'Draft')->orderBy('product_id', 'DESC')->paginate(50);
    //             $pub_product_all   = $pub_product->count();
    //             $sch_product_all   = $sch_product->count();
    //             $draft_product_all = $draft_product->count();
    //             return view('pages.Products.manage_products', compact('sch_product', 'pub_product_all', 'sch_product_all', 'draft_product_all', 'Pstatus', 'deleted'));
    //         }
    //         // return redirect()->route('drf_Filter')->with('success', 'Product deleted');
    //     } else {
    //         return redirect("/")->with('login_error', 'Login details are not valid');
    //     }
    // }
    public function delete_drf_product_post(Request $goc)
    {
        if (Auth::check()) {
            $nowDateTime    = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
            $delete_prod_id = explode(",", $goc->selected_prod_id);
            $pStatus        = null; // Initialize the variable

            foreach ($delete_prod_id as $delete_prod) {
                $get_product = GocProduct::where('product_id', $delete_prod)
                    ->select('prod_name', 'product_status', 'product_publish_date')
                    ->first();

                if ($get_product) {
                    // Check if product publish date is in the past or if status is 'draft'
                    if ($get_product->product_status === 'Draft') {
                        $pStatus = 'Draft';
                    } elseif (Carbon::createFromFormat('d M Y H:i', $get_product->product_publish_date) <= $nowDateTime) {
                        $pStatus = 'Published';
                    } else {
                        $pStatus = 'Scheduled';
                    }

                    // Log the activity
                    GocActivityLogs::create([
                        'u_id'           => Auth::user()->u_id,
                        'role_id'        => Auth::user()->role_id,
                        'module_id'      => Auth::user()->module_id,
                        'user_name'      => Auth::user()->name,
                        'activity_type'  => 'Product Deleted',
                        'activity_notes' => ucwords($get_product->prod_name) . " product has been deleted.",
                        'id'             => $delete_prod,
                        'id_source'      => 'Product',
                        'date'           => today_date(),
                        'time'           => today_time(),
                        'ip'             => get_client_ip(),
                        'browser'        => get_client_browser(),
                    ]);
                }
            }

            // Delete the products
            GocProduct::whereIn('product_id', $delete_prod_id)->delete();

            // Redirect to manage_product with status
            return redirect()->route('manage_product')->with([
                'success' => 'Product deleted successfully.',
                'pStatus' => $pStatus,
            ]);
        }

        return redirect("/")->with('login_error', 'Login details are not valid');
    }

    public function update_status_product_post(Request $goc)
    {
        if (Auth::check()) {
            // dd($goc);
            $nowDateTime      = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
            $get_product_name = GocProduct::where('product_id', $goc->selected_prod_id)->select('prod_name')->first();
            $add_logs         = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Product Status Update',
                'activity_notes' => ucwords($get_product_name->prod_name) . " product status has been update.",
                'id'             => $goc->selected_prod_id,
                'id_source'      => 'Product',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            $update_product = GocProduct::where('product_id', $goc->selected_prod_id)->update([
                'product_status' => $goc->selected_prod_status,
                'update_date'    => today_date(),
                'update_time'    => today_time(),
            ]);
            if ($add_logs && $update_product) {
                return redirect()->to(route('manage_product', ['success' => 'modified']))->with('success', 'product modified');
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }

    public function get_product_variant(Request $goc, $product_id)
    {
        if (Auth::check()) {
            $product_color_variant = GocProductVariant::where('product_id', $product_id)->where('variant_type', 'Color')->get();
            $product_color_size    = GocProductVariant::where('product_id', $product_id)->where('variant_type', 'Size')->get();
            $product_color_text    = GocProductVariant::where('product_id', $product_id)->where('variant_type', 'Text Input')->first();
            return response()->json([
                'status'        => 200,
                'color_variant' => $product_color_variant,
                'size_variant'  => $product_color_size,
                'text_variant'  => $product_color_text,
            ]);
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function get_product_gallery(Request $goc, $product_id)
    {
        if (Auth::check()) {
            $product_gallery = GocProductGallery::where('product_id', $product_id)->get();
            return response()->json([
                'status'  => 200,
                'gallery' => $product_gallery,
            ]);
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    // public function retrive_tags(){
    //     if (Auth::check() && in_array("articleW", request()->user_right)) {
    //         $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
    //         $allTags = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->pluck('tags')
    //         ->flatMap(function ($tagString) {
    //             return explode(',', $tagString);
    //         })
    //         ->map(function ($tag) {
    //             return trim($tag);
    //         })
    //         ->unique()
    //         ->map(function ($tag) {
    //             return [
    //                 'value' => $tag,
    //                 'label' => $tag
    //             ];
    //         })
    //         ->values();
    //         return response()->json($allTags);
    //         // dd($allTags);
    //     }else{
    //         return redirect("/")->with('login_error', 'Login details are not valid');
    //     }
    // }

    public function manage_publish_blogs()
    {
        if (Auth::check() && in_array("settingC", request()->user_right)) {
            $data = GocBlog::where('blog_status', 'publish')->get();
            return view('pages.Blogs.blogs.PublishBlogs.manage_publish_blogs', compact('data'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_pending_blogs()
    {
        if (Auth::check() && in_array("settingC", request()->user_right)) {
            $data = GocBlog::where('blog_status', 'pending')->get();
            return view('pages.Blogs.blogs.PendingBlogs.manage_pending_blogs', compact('data'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_comments()
    {
        if (Auth::check() && in_array("settingC", request()->user_right)) {
            $allCmt = GocBlogComment::orderBy('cmt_id', 'DESC')->get();
            return view('pages.Blogs.comments.manage_comment', compact('allCmt'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_publish_comments()
    {
        if (Auth::check() && in_array("settingC", request()->user_right)) {
            return view('pages.Blogs.comments.PublishComments.manage_publish_comments');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_pending_comments()
    {
        if (Auth::check() && in_array("settingC", request()->user_right)) {
            return view('pages.Blogs.comments.PendingComments.manage_pending_comments');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }

    public function update_comment_visibilty(Request $goc)
    {
        if (Auth::check() && in_array("articleR", request()->user_right)) {
            // dd($goc);
            $data = GocBlogComment::where('cmt_id', $goc->id)->first();
            // dd($data->cmt_msg);
            $update_cmt_field = GocBlogComment::where('cmt_id', $goc->id)->update([
                'cmt_visibility' => $goc->status,
            ]);
            $add_logs_specific = GocBlogActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Blog Comment visibility update',
                'activity_notes' => substr($data->cmt_msg, 0, 15) . "Blog Comment visibility update.",
                'id'             => $goc->id,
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
                'activity_type'  => 'Blog Comment visibility update',
                'activity_notes' => substr($data->cmt_msg, 0, 15) . "Blog Comment visibility update.",
                'id'             => $goc->id,
                'id_source'      => 'Blog comment',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            if ($update_cmt_field && $add_logs_specific && $add_logs) {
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

    public function manage_interest()
    {
        if (Auth::check() && in_array("articleR", request()->user_right)) {
            $allInt = ZInterestConfig::orderBy('interest_id', 'DESC')->paginate(50);
            return view('pages.Blogs.interest.manage_interest', compact('allInt'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_interest()
    {
        if (Auth::check() && in_array("articleW", request()->user_right)) {
            return view('pages.Blogs.interest.add_interest');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_interest_post(Request $goc)
    {
        if (Auth::check() && in_array("articleW", request()->user_right)) {
            // dd($goc);
            $interest_image = "";
            $ext            = "null";
            if (request()->hasFile('interest_image')) {
                $file           = $goc->file('interest_image');
                $ext            = $file->getClientOriginalExtension();
                $filename       = $file->getClientOriginalName();
                $interest_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                $file->move(public_path('assets/interest_image'), $interest_image);
                $thumb = Image::make(public_path('assets/interest_image') . "/" . $interest_image)->resize(200, 100, function ($constraint) {
                    $constraint->aspectRatio();
                });
                $thumb->save(public_path('assets/interest_image_thumbnails') . "/" . $interest_image);
            }
            $add_interest = ZInterestConfig::create([
                'interest_name'          => ucwords($goc->interest_name),
                'interest_slug'          => strtolower($goc->interest_slug),
                'interest_desc'          => $goc->interest_description,
                'interest_thumbnail'     => $interest_image,
                'thumbnail_alt_name'     => $goc->alt_name,
                'image_source'           => $goc->img_source,
                'interest_parent_id'     => $goc->parent_interest_id,
                'interest_is_visible'    => 'Yes',
                'interest_status'        => $goc->interest_status,
                'interest_publish_date'  => $goc->interest_publish_date,
                'interest_page_title'    => ucwords($goc->page_title),
                'interest_meta_keywords' => $goc->meta_keywords,
                'interest_meta_desc'     => $goc->meta_description,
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
                'activity_type'  => 'Interest Added',
                'activity_notes' => ucwords($goc->interest_name) . " interest has been created",
                'id'             => $add_interest->interest_id,
                'id_source'      => 'Interest',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            // return redirect()->to(route('manage_interest', ['success' => 'added']))->with('success', 'interest added');
            return response()->json([
                'status' => 200,
            ]);
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_interest($id)
    {
        if (Auth::check() && in_array("articleW", request()->user_right)) {
            $uId = Crypt::decryptString($id);
            // dd($uId);
            $interest = ZInterestConfig::where('interest_id', $uId)->first();
            return view('pages.Blogs.interest.edit_interest', compact('interest'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_interest_post(Request $goc)
    {
        if (Auth::check() && in_array("articleW", request()->user_right)) {
            // dd($goc);
            $interest_image = "";
            $get_interest   = ZInterestConfig::where('interest_id', Crypt::decryptString($goc->edit_interest_id))->first();
            // dd($get_interest);
            $pub_date = $get_interest->interest_publish_date;
            if (request()->hasFile('interest_image')) {
                $file           = $goc->file('interest_image');
                $ext            = $file->getClientOriginalExtension();
                $filename       = $file->getClientOriginalName();
                $interest_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                $file->move(public_path('assets/interest_image'), $interest_image);
                $thumb = Image::make(public_path('assets/interest_image') . "/" . $interest_image)->resize(200, 100, function ($constraint) {
                    $constraint->aspectRatio();
                });
                $thumb->save(public_path('assets/interest_image_thumbnails') . "/" . $interest_image);
            } else {
                $interest_image = $get_interest->interest_thumbnail;
            }
            // dd(Crypt::decryptString($goc->edit_interest_id));
            $update_interest = ZInterestConfig::where('interest_id', Crypt::decryptString($goc->edit_interest_id))->update([
                'interest_name'          => ucwords($goc->interest_name),
                'interest_slug'          => strtolower($goc->interest_slug),
                'interest_desc'          => $goc->interest_description,
                'interest_thumbnail'     => $interest_image,
                'thumbnail_alt_name'     => $goc->alt_name,
                'image_source'           => $goc->img_source,
                'interest_parent_id'     => $goc->parent_interest_id,
                'interest_is_visible'    => 'Yes',
                'interest_status'        => $goc->interest_status,
                'interest_publish_date'  => $pub_date,
                'interest_page_title'    => ucwords($goc->page_title),
                'interest_meta_keywords' => $goc->meta_keywords,
                'interest_meta_desc'     => $goc->meta_description,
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
                'activity_type'  => 'Interest Updated',
                'activity_notes' => ucwords($goc->interest_name) . " interest has been Updated",
                'id'             => Crypt::decryptString($goc->edit_interest_id),
                'id_source'      => 'Interest',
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
    public function delete_interest_post(Request $goc)
    {
        if (Auth::check() && in_array("articleW", request()->user_right)) {
            // dd($goc);
            $delete_cat_id = explode(",", $goc->selected_cat_id);
            foreach ($delete_cat_id as $delete_category) {
                $get_interest_name = ZInterestConfig::where('interest_id', $delete_category)->select('interest_name')->first();
                $get_interest_name = $get_interest_name->interest_name;
                $interest_name     = substr($get_interest_name, 0, 30);
                $add_logs          = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'interest Deleted',
                    'activity_notes' => ucwords($interest_name) . " interest has been deleted.",
                    'id'             => $delete_category,
                    'id_source'      => 'Interest',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                $delete_category = ZInterestConfig::whereIn("interest_id", $delete_cat_id)->delete();
            }
            return redirect()->to(route('manage_interest', ['success' => 'deleted']))->with('success', 'Interest Deleted');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');

        }
    }

    public function manage_newsletter()
    {
        if (Auth::check() && in_array("subscriptionR", request()->user_right)) {
            $subscriber     = GocNewsletter::orderBy('news_scriber_id', 'DESC')->paginate(50);
            $subscriber_all = GocNewsletter::all();
            $sub_all_count  = $subscriber_all->count();
            return view('pages.Subscription.Newsletter.manage_newsletter', compact('subscriber', 'sub_all_count'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function delete_News_sub(Request $goc)
    {
        // dd($goc);
        if (Auth::check() && in_array("subscriptionD", request()->user_right)) {
            $delete_cat_id = explode(",", $goc->sub_id);
            foreach ($delete_cat_id as $delete_category) {
                $get_email = GocNewsletter::where('news_scriber_id', $delete_category)->select('news_email')->first();
                // dd($delete_category);
                $add_logs = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Newsletter Subscriber Deleted',
                    'activity_notes' => ucwords($get_email->news_email) . " subscriber has been deleted.",
                    'id'             => $delete_category,
                    'id_source'      => 'Newsletter Subscriber',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                $delete_sub = GocNewsletter::whereIn("news_scriber_id", $delete_cat_id)->delete();
            }
            return redirect()->to(route('manage_newsletter', ['success' => 'deleted']))->with('success', 'Subscriber deleted');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_whatapp()
    {
        if (Auth::check() && in_array("subscriptionR", request()->user_right)) {
            $subscriber = GocWhatsapp::orderBy('wa_scriber_id', 'DESC')->paginate(50);
            // dd($subscriber);
            $subscriber_all = GocWhatsapp::all();
            $sub_all_count  = $subscriber_all->count();
            return view('pages.Subscription.whatsapp.manage_whatsapp', compact('subscriber', 'subscriber_all', 'sub_all_count'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function delete_wp_sub(Request $goc)
    {
        if (Auth::check() && in_array("subscriptionD", request()->user_right)) {
            // dd($goc);
            $delete_cat_id = explode(",", $goc->wp_id);
            // dd($delete_cat_id);
            foreach ($delete_cat_id as $delete_category) {
                $get_number = GocWhatsapp::where('wa_scriber_id', $delete_category)->select('wa_mobile_number')->first();
                // dd($get_number->wa_mobile_number);
                $add_logs = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Whatsapp Subscriber Deleted',
                    'activity_notes' => ucwords($get_number->wa_mobile_number) . " subscriber has been deleted.",
                    'id'             => $delete_category,
                    'id_source'      => 'Whatapp Subscriber',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                $delete_sub = GocWhatsapp::whereIn("wa_scriber_id", $delete_cat_id)->delete();
            }
            return redirect()->to(route('manage_whatapp', ['success' => 'deleted']))->with('success', 'Subscriber deleted');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function update_news_status(Request $goc)
    {
        // dd($goc);
        if (Auth::check() && in_array("subscriptionW", request()->user_right)) {
            $subscriber = GocNewsletter::where('news_scriber_id', $goc->id)->first();
            // dd($subscriber->news_email);
            if ($subscriber) {
                if ($goc->status == 'unsubscribed') {
                    $subscriber->update(['news_status' => 'unsubscribed']);
                } else {
                    $subscriber->update(['news_status' => 'subscribed']);
                }
                $add_logs = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Newsletter Subscriber Status Update',
                    'activity_notes' => ucwords($subscriber->news_email) . " subscriber status has been Updated.",
                    'id'             => $goc->id,
                    'id_source'      => 'Newsletter Subscriber',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                return response()->json(['message' => 'Subscription status updated successfully'], 200);
            } else {
                return response()->json(['error' => 'Subscriber not found'], 404);
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function check_email_with_type(Request $goc)
    {
        if (Auth::check() && in_array("subscriptionW", request()->user_right)) {
            // dd($goc);
            $check = GocNewsletter::where('news_email', $goc->email)->where('news_type', $goc->type)->exists();
            return response()->json(['exists' => $check]);
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function check_number_with_type(Request $goc)
    {
        if (Auth::check() && in_array("subscriptionW", request()->user_right)) {
            // dd($goc);
            $check = GocWhatsapp::where('wa_country_code', $goc->code)->where('wa_mobile_number', $goc->number)->where('wa_type', $goc->type)->exists();
            return response()->json(['exists' => $check]);
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function update_wp_status(Request $goc)
    {
        // dd($goc);
        if (Auth::check() && in_array("subscriptionW", request()->user_right)) {
            $subscriber = GocWhatsapp::where('wa_scriber_id', $goc->id)->first();
            if ($subscriber) {
                if ($goc->status == 'unsubscribed') {
                    $subscriber->update(['wa_status' => 'unsubscribed']);
                } else {
                    $subscriber->update(['wa_status' => 'subscribed']);
                }
                $add_logs = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Whatapp Subscriber Status Update',
                    'activity_notes' => $subscriber->wa_mobile_number . " subscriber status has been Updated.",
                    'id'             => $goc->id,
                    'id_source'      => 'Whatapp Subscriber',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                return response()->json(['message' => 'Subscription status updated successfully'], 200);
            } else {
                return response()->json(['error' => 'Subscriber not found'], 404);
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }

    public function add_newsletter()
    {
        if (Auth::check() && in_array("subscriptionW", request()->user_right)) {
            return view('pages.Subscription.Newsletter.add_newsletter');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_whatapp()
    {
        if (Auth::check() && in_array("subscriptionW", request()->user_right)) {
            return view('pages.Subscription.whatsapp.add_whatappNumber');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function sub_by_number_admin(Request $goc)
    {
        if (Auth::check() && in_array("subscriptionW", request()->user_right)) {
            // dd($goc);
            $i = 0;
            foreach ($goc->country_code as $number) {
                # code...
                $add_whatapp = GocWhatsapp::create([
                    'u_id'             => Auth::user()->u_id,
                    'role_id'          => Auth::user()->role_id,
                    'module_id'        => Auth::user()->module_id,
                    'wa_country_code'  => $number,
                    'wa_mobile_number' => $goc->wp_number[$i],
                    'wa_type'          => $goc->email_type[$i],
                    'wa_status'        => 'Subscribed',
                    'wa_source'        => 'Backend',
                    'reg_status'       => 'Unregistered',
                    'wa_date'          => today_date(),
                    'wa_time'          => today_time(),
                    'wa_ip'            => get_client_ip(),
                    'wa_browser'       => get_client_browser(),
                ]);
                $add_logs = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Whatapp Subscription Added',
                    'activity_notes' => $goc->wp_number[$i] . "Whatapp Subscription has been created",
                    'id'             => $add_whatapp->wa_scriber_id,
                    'id_source'      => 'Whatapp Subscription',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                $i++;
            }
            if ($add_whatapp) {
                return response()->json(['status' => 200]);
            } else {
                return response()->json(['error' => 'Subscription failed'], 500);
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function sub_by_email_admin(Request $goc)
    {
        if (Auth::check() && in_array("subscriptionW", request()->user_right)) {
            // dd($goc);
            $i = 0;
            foreach ($goc->newsletterEmail as $email) {
                $add_email = GocNewsletter::create([
                    'u_id'         => Auth::user()->u_id,
                    'role_id'      => Auth::user()->role_id,
                    'module_id'    => Auth::user()->module_id,
                    'news_email'   => $email,
                    'news_type'    => $goc->email_type[$i],
                    'news_status'  => 'Subscribed',
                    'news_source'  => 'Backend',
                    'reg_status'   => 'Unregistered',
                    'news_date'    => today_date(),
                    'news_time'    => today_time(),
                    'news_ip'      => get_client_ip(),
                    'news_browser' => get_client_browser(),
                ]);
                $i++;
                $add_logs = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Email Subscription Added',
                    'activity_notes' => ucwords($email) . "Email Subscription has been created",
                    'id'             => $add_email->news_scriber_id,
                    'id_source'      => 'Email Subscription',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
            }
            if ($add_email) {
                return response()->json(['status' => 200]);
            } else {
                return response()->json(['error' => 'Subscription failed'], 500);
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }

    public function manage_resource_category()
    {
        if (Auth::check() && in_array("resourceR", request()->user_right)) {
            $get_category = ZResourceCategoryConfig::orderBy('res_category_id', 'DESC')->paginate(50);
            return view('pages.Resource.Category.manage_resource_category', compact('get_category'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function resource_category_filter_post(Request $goc)
    {
        if (Auth::check() && in_array("resourceR", request()->user_right)) {
            // dd($goc);
            // $goc->resource_name
            if (! empty($goc->resource_name)) {
                $get_category = ZResourceCategoryConfig::whereRaw('LOWER(REPLACE(res_category_name," ","")) LIKE ?', ['%' . $goc->resource_name . '%'])->orderBy('res_category_id', 'DESC')->paginate(50);
                $name         = $goc->resource_name;
                return view('pages.Resource.Category.manage_resource_category', compact('get_category', 'name'));
            } else {
                $get_category = ZResourceCategoryConfig::orderBy('res_category_id', 'DESC')->paginate(50);
                return view('pages.Resource.Category.manage_resource_category', compact('get_category'));
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }

    public function add_category_resource()
    {
        if (Auth::check() && in_array("resourceW", request()->user_right)) {
            return view('pages.Resource.Category.add_resource_category');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function add_category_resource_post(Request $goc)
    {
        if (Auth::check() && in_array("resourceW", request()->user_right)) {
            // dd($goc);
            if (request()->hasFile('category_image')) {
                $file           = $goc->file('category_image');
                $ext            = $file->getClientOriginalExtension();
                $filename       = $file->getClientOriginalName();
                $category_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                $file->move(public_path('assets/resource_category_image'), $category_image);
                $thumb = Image::make(public_path('assets/resource_category_image') . "/" . $category_image)->resize(200, 100, function ($constraint) {
                    $constraint->aspectRatio();
                });
                $thumb->save(public_path('assets/resource_category_image_thumbnails') . "/" . $category_image);
            }
            $add_resource_category = ZResourceCategoryConfig::create([
                'res_category_name'          => ucwords($goc->category_name),
                'res_category_slug'          => strtolower($goc->category_slug),
                'res_category_description'   => $goc->category_description,
                'res_category_thumbnail'     => $category_image,
                'res_thumbnail_alt_name'     => $goc->alt_name,
                'res_image_source'           => $goc->img_source,
                'res_category_parant_id'     => $goc->parent_category_id,
                'is_visible'                 => $goc->category_visibility,
                'res_category_status'        => $goc->category_status,
                'res_category_publish_date'  => $goc->category_publish_date,
                'res_category_page_title'    => ucwords($goc->page_title),
                'res_category_meta_keywords' => $goc->meta_keywords,
                'res_category_meta_desc'     => $goc->meta_description,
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
                'activity_type'  => 'Resource Category Added',
                'activity_notes' => ucwords($goc->category_name) . "resource category has been created",
                'id'             => $add_resource_category->res_category_id,
                'id_source'      => 'Resource Category',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            return redirect()->to(route('manage_resource_category', ['success' => 'added']))->with('success', 'resource category added');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_resource_category($resource_category_id)
    {
        if (Auth::check() && in_array("resourceW", request()->user_right)) {
            $category = ZResourceCategoryConfig::where('res_category_id', Crypt::decryptString($resource_category_id))->first();
            return view('pages.Resource.Category.edit_resource_category', compact('category'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function edit_category_resource_post(Request $goc)
    {
        // dd($goc);
        if (Auth::check() && in_array("resourceW", request()->user_right)) {
            $category_image = "";
            $get_category   = ZResourceCategoryConfig::where("res_category_id", Crypt::decryptString($goc->edit_resource_category_id))->first();
            if (request()->hasFile('category_image')) {
                $file           = $goc->file('category_image');
                $ext            = $file->getClientOriginalExtension();
                $filename       = $file->getClientOriginalName();
                $category_image = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                $file->move(public_path('assets/resource_category_image'), $category_image);
                $thumb = Image::make(public_path('assets/resource_category_image') . "/" . $category_image)->resize(200, 100, function ($constraint) {
                    $constraint->aspectRatio();
                });
                $thumb->save(public_path('assets/resource_category_image_thumbnails') . "/" . $category_image);
            } else {
                $category_image = $get_category->res_category_thumbnail;
            }
            $udpate_resource_category = ZResourceCategoryConfig::where("res_category_id", Crypt::decryptString($goc->edit_resource_category_id))->update([
                'res_category_name'          => ucwords($goc->category_name),
                'res_category_slug'          => strtolower($goc->category_slug),
                'res_category_description'   => $goc->category_description,
                'res_category_thumbnail'     => $category_image,
                'res_thumbnail_alt_name'     => $goc->alt_name,
                'res_image_source'           => $goc->img_source,
                'res_category_parant_id'     => $goc->parent_category_id,
                'is_visible'                 => $goc->category_visibility,
                'res_category_status'        => $goc->category_status,
                'res_category_publish_date'  => $goc->category_publish_date,
                'res_category_page_title'    => ucwords($goc->page_title),
                'res_category_meta_keywords' => $goc->meta_keywords,
                'res_category_meta_desc'     => $goc->meta_description,
                'date'                       => today_date(),
                'time'                       => today_time(),
                'ip'                         => get_client_ip(),
                'browser'                    => get_client_browser(),
            ]);
            // dd($get_category->res_category_id);
            $add_logs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Resource Category Added',
                'activity_notes' => ucwords($goc->res_category_name) . "resource category has been created",
                'id'             => $get_category->res_category_id,
                'id_source'      => 'Resource Category',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            return redirect()->to(route('manage_resource_category', ['success' => 'modified']))->with('success', 'resource category modified');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function delete_category_resource_post(Request $goc)
    {
        // dd($goc);
        if (Auth::check() && in_array("resourceD", request()->user_right)) {
            $delete_cat_id = explode(",", $goc->selected_cat_id);
            foreach ($delete_cat_id as $delete_category) {
                // dd($delete_category);
                $get_category_name = ZResourceCategoryConfig::where('res_category_id', $delete_category)->select('res_category_name')->first();
                // dd($get_category_name);
                $add_logs = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Resource Category Deleted',
                    'activity_notes' => ucwords($get_category_name->res_category_name) . " resource category has been deleted.",
                    'id'             => $delete_category,
                    'id_source'      => 'Resource Category',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                $delete_category = ZResourceCategoryConfig::whereIn("res_category_id", $delete_cat_id)->delete();
            }
            return redirect()->to(route('manage_resource_category', ['success' => 'deleted']))->with('success', 'resource category deleted');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }

    public function manage_resource_contributers()
    {
        if (Auth::check() && in_array("resourceR", request()->user_right)) {
            return view('pages.Resource.Contributor.manage_contributor');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_resource_comments()
    {
        if (Auth::check() && in_array("resourceR", request()->user_right)) {
            return view('pages.Resource.Comment.manage_comment');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_resource_setting()
    {
        if (Auth::check() && in_array("resourceR", request()->user_right)) {
            return view('pages.Resource.Config.manage_resource_config');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
  
    public function newsletter_filter(Request $goc)
    {
        if (Auth::check() && in_array("subscriptionR", request()->user_right)) {
            $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
            if (! empty($goc->emailInput)) {
                $name          = $goc->emailInput;
                $email         = ucwords(strtolower(str_replace(' ', '', $goc->emailInput)));
                $subscriber    = GocNewsletter::whereRaw('LOWER(REPLACE(news_email," ","")) LIKE ?', ['%' . $email . '%'])->orderBy('news_scriber_id', 'DESC')->paginate(50);
                $sub_all_count = GocNewsletter::whereRaw('LOWER(REPLACE(news_email," ","")) LIKE ?', ['%' . $email . '%'])->orderBy('news_scriber_id', 'DESC')->count();
                return view('pages.Subscription.Newsletter.manage_newsletter', compact('subscriber', 'name', 'sub_all_count'));
            } else {
                $subscriber    = GocNewsletter::orderBy('news_scriber_id', 'DESC')->paginate(50);
                $sub_all_count = GocNewsletter::orderBy('news_scriber_id', 'DESC')->count();
                return view('pages.Subscription.Newsletter.manage_newsletter', compact('subscriber', 'sub_all_count'));
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function whatapp_filter(Request $goc)
    {
        if (Auth::check() && in_array("subscriptionR", request()->user_right)) {
            $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
            if (! empty($goc->numberInput)) {
                $number        = $goc->numberInput;
                $subscriber    = GocWhatsapp::whereraw('wa_mobile_number LIKE ?', ['%' . $number . '%'])->orderBy('wa_scriber_id', 'DESC')->paginate(50);
                $sub_all_count = GocWhatsapp::whereraw('wa_mobile_number LIKE ?', ['%' . $number . '%'])->orderBy('wa_scriber_id', 'DESC')->count();
                return view('pages.Subscription.whatsapp.manage_whatsapp', compact('subscriber', 'number', 'sub_all_count'));
            } else {
                $subscriber    = GocWhatsapp::orderBy('wa_scriber_id', 'DESC')->paginate(50);
                $sub_all_count = GocWhatsapp::orderBy('wa_scriber_id', 'DESC')->count();
                return view('pages.Subscription.whatsapp.manage_whatsapp', compact('subscriber', 'sub_all_count'));
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_contactus_form()
    {
        if (Auth::check() && in_array("settingR", request()->user_right)) {
            $contact_data = GocContactUs::all();
            return view('pages.manage_contact_us', compact('contact_data'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function contactus_message(string $id = null)
    {
        if (Auth::check() && in_array("settingR", request()->user_right)) {
            $id = Crypt::decryptString($id);
            // dd($id);
            $data = GocContactUs::where('contact_id', $id)->get();
            // dd($data[0]->contact_name);
            if (! $data) {
                return response()->json(['message' => 'Data not found'], 404);
            }
            return response()->json([
                'name'   => $data[0]->contact_name,
                'number' => $data[0]->contact_phone,
                'email'  => $data[0]->contact_email,
                'msg'    => $data[0]->contact_comment,
                'date'   => $data[0]->contact_date,
                'time'   => $data[0]->contact_time,

            ]);
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function delete_conatctus_data_post(Request $goc)
    {
        if (Auth::check() && in_array("settingR", request()->user_right)) {
            //    dd($goc);
            $delete_cat_id = explode(",", $goc->selected_cat_id);
            foreach ($delete_cat_id as $delete_category) {
                $get_res_name = GocContactUs::where('contact_id', $delete_category)->select('contact_name')->first();
                $get_res_name = $get_res_name->contact_name;

                //    dd($blog_name);
                $add_logs = GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Contact Message Deleted',
                    'activity_notes' => ucwords($get_res_name) . " Contact Message has been deleted.",
                    'id'             => $delete_category,
                    'id_source'      => 'Contact Message',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                $delete_category = GocContactUs::where("contact_id", $delete_cat_id)->delete();
            }
            return redirect()->to(route('manage_contactus_form', ['success' => 'deleted']))->with('success', 'Contact deleted');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function manage_event()
    {
        if (Auth::check()) {
            $allEvents = GocEvents::orderBy('event_id', 'DESC')->paginate(50);
            return view('pages.Events.manage_events', compact('allEvents'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function approve_order_status_post(Request $goc)
    {
        if (Auth::check()) {
            $approve_order_id = explode(",", $goc->ordId);
            // dd($approve_order_id);
            foreach ($approve_order_id as $ordId) {
                $data              = GocOrder::where('order_id', $ordId)->first();
                $updateOrderStatus = GocOrder::where('order_id', $ordId)->update([
                    'status' => 'order approved',
                ]);
                // dd($updateOrderStatus);
                if ($updateOrderStatus) {
                    GocOrderActivityLogs::create([
                        'u_id'           => auth()->user()->u_id,
                        'role_id'        => auth()->user()->role_id,
                        'module_id'      => auth()->user()->module_id,
                        'user_name'      => auth()->user()->name,
                        'activity_type'  => 'Order Approved',
                        'activity_notes' => 'Your order status is Approved successfully',
                        'order_id'       => $ordId,
                        'date'           => today_date(),
                        'time'           => today_time(),
                        'ip'             => get_client_ip(),
                        'browser'        => get_client_browser(),
                    ]);
                    GocActivityLogs::create([
                        'u_id'           => Auth::user()->u_id,
                        'role_id'        => Auth::user()->role_id,
                        'module_id'      => Auth::user()->module_id,
                        'user_name'      => Auth::user()->name,
                        'activity_type'  => 'Order Approved',
                        'activity_notes' => 'Your order status is Approved successfully',
                        'id'             => $ordId,
                        'id_source'      => 'Order',
                        'date'           => today_date(),
                        'time'           => today_time(),
                        'ip'             => get_client_ip(),
                        'browser'        => get_client_browser(),
                    ]);
                }
                // return response()->json(['status' => 200]);
            }
            return redirect()->to(route('manage_orders', ['success' => 'modified']))->with('success', 'Status Update');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }

    }
    public function reject_order_status_post(Request $goc)
    {
        if (Auth::check()) {
            // dd($goc);
            $reject_order_id = explode(",", $goc->order_id);
            foreach ($reject_order_id as $ordId) {
                $data              = GocOrder::where('order_id', $ordId)->first();
                $updateOrderStatus = GocOrder::where('order_id', $ordId)->update([
                    'status'                   => 'rejected',
                    'reject_response_category' => $goc->reject_msg_category,
                    'reject_response_msg'      => $goc->reject_msg,
                ]);
                // dd($updateOrderStatus);
                if ($updateOrderStatus) {
                    GocOrderActivityLogs::create([
                        'u_id'           => auth()->user()->u_id,
                        'role_id'        => auth()->user()->role_id,
                        'module_id'      => auth()->user()->module_id,
                        'user_name'      => auth()->user()->name,
                        'activity_type'  => 'Order Rejected',
                        'activity_notes' => 'Your order status is Rejected successfully',
                        'order_id'       => $ordId,
                        'date'           => today_date(),
                        'time'           => today_time(),
                        'ip'             => get_client_ip(),
                        'browser'        => get_client_browser(),
                    ]);
                    GocActivityLogs::create([
                        'u_id'           => Auth::user()->u_id,
                        'role_id'        => Auth::user()->role_id,
                        'module_id'      => Auth::user()->module_id,
                        'user_name'      => Auth::user()->name,
                        'activity_type'  => 'Order Rejected',
                        'activity_notes' => 'Your order status is Rejected successfully',
                        'id'             => $ordId,
                        'id_source'      => 'Order',
                        'date'           => today_date(),
                        'time'           => today_time(),
                        'ip'             => get_client_ip(),
                        'browser'        => get_client_browser(),
                    ]);
                }
            }
            return redirect()->to(route('manage_orders', ['success' => 'modified']))->with('success', 'Status Update');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function approve_return_order_request_status_post(Request $goc)
    {
        if (Auth::check()) {
            $approve_order_id = explode(",", $goc->ordId);
            // dd($approve_order_id);
            foreach ($approve_order_id as $ordId) {
                $data              = GocOrder::where('order_id', $ordId)->first();
                $updateOrderStatus = GocOrder::where('order_id', $ordId)->update([
                    'status' => 'return request approved',
                ]);
                // dd($updateOrderStatus);
                if ($updateOrderStatus) {
                    GocOrderActivityLogs::create([
                        'u_id'           => auth()->user()->u_id,
                        'role_id'        => auth()->user()->role_id,
                        'module_id'      => auth()->user()->module_id,
                        'user_name'      => auth()->user()->name,
                        'activity_type'  => 'order return request approved',
                        'activity_notes' => 'Your return order request is Approved successfully',
                        'order_id'       => $ordId,
                        'date'           => today_date(),
                        'time'           => today_time(),
                        'ip'             => get_client_ip(),
                        'browser'        => get_client_browser(),
                    ]);
                    GocActivityLogs::create([
                        'u_id'           => Auth::user()->u_id,
                        'role_id'        => Auth::user()->role_id,
                        'module_id'      => Auth::user()->module_id,
                        'user_name'      => Auth::user()->name,
                        'activity_type'  => 'order return request approved',
                        'activity_notes' => 'Your return order request is Approved successfully',
                        'id'             => $ordId,
                        'id_source'      => 'Order',
                        'date'           => today_date(),
                        'time'           => today_time(),
                        'ip'             => get_client_ip(),
                        'browser'        => get_client_browser(),
                    ]);
                }
                // return response()->json(['status' => 200]);
            }
            return redirect()->to(route('manage_returns', ['success' => 'modified']))->with('success', 'Status Update');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function approve_replace_order_request_status_post(Request $goc)
    {
        if (Auth::check()) {
            $approve_order_id = explode(",", $goc->ordId);
            // dd($approve_order_id);
            foreach ($approve_order_id as $ordId) {
                $data              = GocOrder::where('order_id', $ordId)->first();
                $updateOrderStatus = GocOrder::where('order_id', $ordId)->update([
                    'status' => 'replace order approved',
                ]);
                // dd($updateOrderStatus);
                if ($updateOrderStatus) {
                    GocOrderActivityLogs::create([
                        'u_id'           => auth()->user()->u_id,
                        'role_id'        => auth()->user()->role_id,
                        'module_id'      => auth()->user()->module_id,
                        'user_name'      => auth()->user()->name,
                        'activity_type'  => 'order replace request approved',
                        'activity_notes' => 'Your replace order request is Approved successfully',
                        'order_id'       => $ordId,
                        'date'           => today_date(),
                        'time'           => today_time(),
                        'ip'             => get_client_ip(),
                        'browser'        => get_client_browser(),
                    ]);
                    GocActivityLogs::create([
                        'u_id'           => Auth::user()->u_id,
                        'role_id'        => Auth::user()->role_id,
                        'module_id'      => Auth::user()->module_id,
                        'user_name'      => Auth::user()->name,
                        'activity_type'  => 'order replace request approved',
                        'activity_notes' => 'Your replace order request is Approved successfully',
                        'id'             => $ordId,
                        'id_source'      => 'Order',
                        'date'           => today_date(),
                        'time'           => today_time(),
                        'ip'             => get_client_ip(),
                        'browser'        => get_client_browser(),
                    ]);
                }
                // return response()->json(['status' => 200]);
            }
            return redirect()->to(route('manage_replacements', ['success' => 'modified']))->with('success', 'Status Update');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function reject_return_order_request_status_post(Request $goc)
    {
        if (Auth::check()) {
            // dd($goc);
            $reject_order_id = explode(",", $goc->order_id);
            foreach ($reject_order_id as $ordId) {
                $data              = GocOrder::where('order_id', $ordId)->first();
                $updateOrderStatus = GocOrder::where('order_id', $ordId)->update([
                    'status'                   => 'return request rejected',
                    'reject_response_category' => $goc->reject_msg_category,
                    'reject_response_msg'      => $goc->reject_msg,
                ]);
                // dd($updateOrderStatus);
                if ($updateOrderStatus) {
                    GocOrderActivityLogs::create([
                        'u_id'           => auth()->user()->u_id,
                        'role_id'        => auth()->user()->role_id,
                        'module_id'      => auth()->user()->module_id,
                        'user_name'      => auth()->user()->name,
                        'activity_type'  => 'order return request Rejected',
                        'activity_notes' => 'Your order status is Rejected successfully',
                        'order_id'       => $ordId,
                        'date'           => today_date(),
                        'time'           => today_time(),
                        'ip'             => get_client_ip(),
                        'browser'        => get_client_browser(),
                    ]);
                    GocActivityLogs::create([
                        'u_id'           => Auth::user()->u_id,
                        'role_id'        => Auth::user()->role_id,
                        'module_id'      => Auth::user()->module_id,
                        'user_name'      => Auth::user()->name,
                        'activity_type'  => 'order return request Rejected',
                        'activity_notes' => 'Your order status is Rejected successfully',
                        'id'             => $ordId,
                        'id_source'      => 'Order',
                        'date'           => today_date(),
                        'time'           => today_time(),
                        'ip'             => get_client_ip(),
                        'browser'        => get_client_browser(),
                    ]);
                }
            }
            return redirect()->to(route('manage_returns', ['success' => 'modified']))->with('success', 'Status Update');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function reject_replace_order_request_status_post(Request $goc)
    {
        if (Auth::check()) {
            // dd($goc);
            $reject_order_id = explode(",", $goc->order_id);
            foreach ($reject_order_id as $ordId) {
                $data              = GocOrder::where('order_id', $ordId)->first();
                $updateOrderStatus = GocOrder::where('order_id', $ordId)->update([
                    'status'                   => 'replace order rejected',
                    'reject_response_category' => $goc->reject_msg_category,
                    'reject_response_msg'      => $goc->reject_msg,
                ]);
                // dd($updateOrderStatus);
                if ($updateOrderStatus) {
                    GocOrderActivityLogs::create([
                        'u_id'           => auth()->user()->u_id,
                        'role_id'        => auth()->user()->role_id,
                        'module_id'      => auth()->user()->module_id,
                        'user_name'      => auth()->user()->name,
                        'activity_type'  => 'order replace request Rejected',
                        'activity_notes' => 'Your order status is Rejected successfully',
                        'order_id'       => $ordId,
                        'date'           => today_date(),
                        'time'           => today_time(),
                        'ip'             => get_client_ip(),
                        'browser'        => get_client_browser(),
                    ]);
                    GocActivityLogs::create([
                        'u_id'           => Auth::user()->u_id,
                        'role_id'        => Auth::user()->role_id,
                        'module_id'      => Auth::user()->module_id,
                        'user_name'      => Auth::user()->name,
                        'activity_type'  => 'order replace request Rejected',
                        'activity_notes' => 'Your order status is Rejected successfully',
                        'id'             => $ordId,
                        'id_source'      => 'Order',
                        'date'           => today_date(),
                        'time'           => today_time(),
                        'ip'             => get_client_ip(),
                        'browser'        => get_client_browser(),
                    ]);
                }
            }
            return redirect()->to(route('manage_replacements', ['success' => 'modified']))->with('success', 'Status Update');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
}
