<?php

namespace App\Http\Controllers;

use App\Models\GocActivityLogs;
use App\Models\GocBlog;
use App\Models\GocBlogComment;
use App\Models\GocCart;
use App\Models\GocCartSaveForLater;
use App\Models\GocContactUs;
use App\Models\GocCoupon;
use App\Models\GocCustomerGstDetails;
use App\Models\GocEvents;
use App\Models\GocInfoGraphics;
use App\Models\GocBreakingNews;
use App\Models\GocJoinCommunityUsers;
use App\Models\GocList;
use App\Models\GocListsGallery;
use App\Models\GocNewsletter;
use App\Models\GocOrder;
use App\Models\GocProduct;
use App\Models\GocProductBullets;
use App\Models\GocProductGallery;
use App\Models\GocResource;
use App\Models\GocResourcesActivitylogs;
use App\Models\Gocshort;
use App\Models\GocStories;
use App\Models\GocUserAddress;
use App\Models\GocWhatsapp;
use App\Models\GocWishList;
use App\Models\User;
use App\Models\UserProfile;
use App\Models\ZBadgeConfig;
use App\Models\ZBlogCategoryConfig;
use App\Models\ZCategoryConfig;
use App\Models\ZCommonConfig;
use App\Models\ZConfigCity;
use App\Models\ZInterventionConfig;
use App\Models\ZResourceCategoryConfig;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class HomepageController extends Controller
{
    // public function index(Request $request)
    // {
    //     $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
    //     $headers     = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->whereNotIn('review', ['Rejected', 'No update'])->where('blog_visibility', '<>', 'Hide')
    //         ->pluck('blog_id')->shuffle()->take(5)->toArray();

    //     $feature = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->whereNotIn('review', ['Rejected', 'No update'])->where('blog_visibility', '<>', 'Hide')
    //         ->pluck('blog_id')->shuffle()->take(1)->toArray();
    //     $lastestPost = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->whereNotIn('review', ['Rejected', 'No update'])->where('blog_visibility', '<>', 'Hide')->orderBy('blog_id', 'DESC')->take(2)->get();

    //     $latestPostIds = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
    //         ->whereNotIn('review', ['Rejected', 'No update'])
    //         ->where('blog_visibility', '<>', 'Hide')
    //         ->orderBy('blog_id', 'DESC')
    //         ->take(2)
    //         ->pluck('blog_id')
    //         ->toArray();
    //     $excludeIds = array_unique(array_merge($headers, $feature, $latestPostIds));
    //     $allPost    = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
    //         ->whereNotIn('review', ['Rejected', 'No update'])
    //         ->where('blog_visibility', '<>', 'Hide')
    //         ->whereNotIn('blog_id', $excludeIds)
    //         ->orderBy('blog_id', 'DESC')
    //         ->take(10)->get();
    //     $FirstCategory = ZBlogCategoryConfig::whereRaw(
    //         'STR_TO_DATE(category_publish_date , "%d %b %Y %H:%i") <= ?',
    //         [$nowDateTime->format('Y-m-d H:i:s')]
    //     )
    //         ->where('category_status', 'Published')
    //         ->get()
    //         ->filter(function ($category) use ($nowDateTime) {
    //             return GocBlog::where('category_id', $category->category_id)
    //                 ->whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
    //                 ->where('review', '!=', 'Rejected')
    //                 ->where('blog_visibility', '<>', 'Hide')
    //                 ->count() >= 6;
    //         })
    //         ->pluck('category_id')
    //         ->toArray();

    //     $SecondCategory = ZBlogCategoryConfig::whereRaw(
    //         'STR_TO_DATE(category_publish_date , "%d %b %Y %H:%i") <= ?',
    //         [$nowDateTime->format('Y-m-d H:i:s')]
    //     )
    //         ->where('category_status', 'Published')
    //         ->get()
    //         ->filter(function ($category) use ($nowDateTime) {
    //             return GocBlog::where('category_id', $category->category_id)
    //                 ->whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
    //                 ->where('review', '!=', 'Rejected')
    //                 ->where('blog_visibility', '<>', 'Hide')
    //                 ->count() >= 9;
    //         })
    //         ->pluck('category_id')
    //         ->toArray();

    //     $ThirdCategory = ZBlogCategoryConfig::whereRaw(
    //         'STR_TO_DATE(category_publish_date , "%d %b %Y %H:%i") <= ?',
    //         [$nowDateTime->format('Y-m-d H:i:s')]
    //     )
    //         ->where('category_status', 'Published')
    //         ->get()
    //         ->filter(function ($category) use ($nowDateTime) {
    //             return GocBlog::where('category_id', $category->category_id)
    //                 ->whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
    //                 ->where('review', '!=', 'Rejected')
    //                 ->where('blog_visibility', '<>', 'Hide')
    //                 ->count() >= 12;
    //         })
    //         ->pluck('category_id')
    //         ->toArray();

    //     $allCategories = array_unique(array_merge($FirstCategory, $SecondCategory, $ThirdCategory));
    //     $breakingNews = GocBreakingNews::orderBy('news_id', 'DESC')->take(4)->get();
    //     return response()
    //         ->view('frontend.pages.homepage2', compact('headers', 'feature', 'lastestPost', 'allPost', 'breakingNews', 'allCategories'))
    //         ->header('Cache-Control', 'no-store, no-cache, must-revalidate, post-check=0, pre-check=0')
    //         ->header('Pragma', 'no-cache')
    //         ->header('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
    // }

    // public function index(Request $request)
    // {
    //     $nowDateTime  = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
    //     $formattedNow = $nowDateTime->format('Y-m-d H:i:s');
    //     $blogQuery    = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt, "%d %b %Y %H:%i") <= ?', [$formattedNow])
    //         ->whereNotIn('review', ['Rejected', 'No update'])
    //         ->where('blog_visibility', '<>', 'Hide');
    //     $headers        = $blogQuery->pluck('blog_id')->shuffle()->take(5)->toArray();
    //     $feature        = $blogQuery->pluck('blog_id')->shuffle()->take(1)->toArray();
    //     $lastestPost    = $blogQuery->orderBy('blog_id', 'DESC')->take(2)->get();
    //     $lastestPostIds = $lastestPost->pluck('blog_id')->toArray();
    //     $excludeIds     = array_unique(array_merge($headers, $feature, $lastestPostIds));
    //     $allPost        = $blogQuery
    //         ->whereNotIn('blog_id', $excludeIds)
    //         ->orderBy('blog_id', 'DESC')
    //         ->take(10)
    //         ->get();
    //     $getCategoriesByBlogCount = function ($threshold) use ($formattedNow) {
    //         return ZBlogCategoryConfig::whereRaw('STR_TO_DATE(category_publish_date , "%d %b %Y %H:%i") <= ?', [$formattedNow])
    //             ->where('category_status', 'Published')
    //             ->get()
    //             ->filter(function ($category) use ($formattedNow, $threshold) {
    //                 return GocBlog::where('category_id', $category->category_id)
    //                     ->whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$formattedNow])
    //                     ->where('review', '!=', 'Rejected')
    //                     ->where('blog_visibility', '<>', 'Hide')
    //                     ->count() >= $threshold;
    //             })
    //             ->pluck('category_id')
    //             ->toArray();
    //     };
    //     $firstCategory  = $getCategoriesByBlogCount(6);
    //     $secondCategory = $getCategoriesByBlogCount(9);
    //     $thirdCategory  = $getCategoriesByBlogCount(12);
    //     $allCategories  = array_unique(array_merge($firstCategory, $secondCategory, $thirdCategory));
    //     $breakingNews   = GocBreakingNews::orderBy('news_id', 'DESC')->take(4)->get();
    //     return response()
    //         ->view('frontend.pages.homepage2', compact('headers', 'feature', 'lastestPost', 'allPost', 'breakingNews', 'allCategories'))
    //         ->header('Cache-Control', 'no-store, no-cache, must-revalidate, post-check=0, pre-check=0')
    //         ->header('Pragma', 'no-cache')
    //         ->header('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
    // }
    // public function index(Request $request)
    // {
    //     $nowDateTime  = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
    //     $formattedNow = $nowDateTime->format('Y-m-d H:i:s');

    //     $baseQuery = GocBlog::query()
    //         ->whereRaw('STR_TO_DATE(blogs_publish_dt, "%d %b %Y %H:%i") <= ?', [$formattedNow])
    //         ->whereNotIn('review', ['Rejected', 'No update'])->with('author')
    //         ->where('blog_visibility', '<>', 'Hide');

    //     $blogQuery = (clone $baseQuery);

    //     $allIds = $blogQuery->pluck('blog_id')->toArray();
    //     shuffle($allIds);

    //     $headers = array_slice($allIds, 0, 5);
    //     $feature = array_slice($allIds, 5, 1);

    //     $lastestPost = (clone $baseQuery)
    //         ->orderByDesc('blog_id')
    //         ->take(2)
    //         ->get();

    //     $lastestPostIds = $lastestPost->pluck('blog_id')->toArray();

    //     $excludeIds = array_unique(array_merge($headers, $feature, $lastestPostIds));

    //     $allPost = (clone $baseQuery)
    //         ->whereNotIn('blog_id', $excludeIds)
    //         ->orderByDesc('blog_id')
    //         ->take(10)
    //         ->get();

    //     $publishedCategories = ZBlogCategoryConfig::whereRaw('STR_TO_DATE(category_publish_date , "%d %b %Y %H:%i") <= ?', [$formattedNow])
    //         ->where('category_status', 'Published')
    //         ->get();

    //     $categoryCounts = GocBlog::select('category_id')
    //         ->whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$formattedNow])
    //         ->where('review', '!=', 'Rejected')
    //         ->where('blog_visibility', '<>', 'Hide')
    //         ->get()
    //         ->groupBy('category_id')
    //         ->map->count();

    //     $firstCategory = $publishedCategories->filter(fn($cat) => ($categoryCounts[$cat->category_id] ?? 0) >= 6)
    //         ->pluck('category_id')
    //         ->toArray();

    //     $secondCategory = $publishedCategories->filter(fn($cat) => ($categoryCounts[$cat->category_id] ?? 0) >= 9)
    //         ->pluck('category_id')
    //         ->toArray();

    //     $thirdCategory = $publishedCategories->filter(fn($cat) => ($categoryCounts[$cat->category_id] ?? 0) >= 12)
    //         ->pluck('category_id')
    //         ->toArray();

    //     $allCategories = array_unique(array_merge($firstCategory, $secondCategory, $thirdCategory));

    //     $breakingNews = Cache::remember('breaking_news', 60, function () {
    //         return GocBreakingNews::orderByDesc('news_id')->take(4)->get();
    //     });
    //     DB::disconnect();
    //     return response()
    //         ->view('frontend.pages.homepage2', compact(
    //             'headers', 'feature', 'lastestPost', 'allPost', 'breakingNews', 'allCategories'
    //         ))
    //         ->header('Cache-Control', 'no-store, no-cache, must-revalidate, post-check=0, pre-check=0')
    //         ->header('Pragma', 'no-cache')
    //         ->header('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
    // }

    public function index()
    {
        $nowDateTime  = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
        $formattedNow = $nowDateTime->format('Y-m-d H:i:s');

        $baseQuery = GocBlog::query()
            ->whereRaw('STR_TO_DATE(blogs_publish_dt, "%d %b %Y %H:%i") <= ?', [$formattedNow])
            ->whereNotIn('review', ['Rejected', 'No update'])
            ->where('blog_visibility', '<>', 'Hide')
            ->with('author');

        $limitedBlogs = $baseQuery->get();

        $trendingBlogs = $limitedBlogs->shuffle()->take(3);

        $productCategory = ZCategoryConfig::select('z_category_config.*')
            ->leftJoin('goc_product', function ($join) {
                $join->on(DB::raw('FIND_IN_SET(z_category_config.category_id, goc_product.category_id)'), '>', DB::raw('0'));
            })
            ->groupBy(
                'z_category_config.category_id',
                'z_category_config.category_name',
                'z_category_config.category_description',
                'z_category_config.date',
                'z_category_config.time'
            )
            ->havingRaw('COUNT(goc_product.product_id) > ?', [1])
            ->orderByRaw('COALESCE(CONCAT(z_category_config.date, " ", z_category_config.time), "1970-01-01 00:00:00") DESC')
            ->get()
            ->shuffle()
            ->take(6);

        $intervention = ZInterventionConfig::select('z_intervention_config.*')
            ->leftJoin('goc_product', function ($join) {
                $join->on(DB::raw('FIND_IN_SET(z_intervention_config.intervention_id, goc_product.intervention_id)'), '>', DB::raw('0'));
            })
            ->groupBy(
                'z_intervention_config.intervention_id',
                'z_intervention_config.intervention_name',
                'z_intervention_config.intervention_slug',
                'z_intervention_config.date',
                'z_intervention_config.time'
            )
            ->havingRaw('COUNT(goc_product.product_id) > 1')
            ->orderByRaw('COALESCE(CONCAT(z_intervention_config.date, " ", z_intervention_config.time), "1970-01-01 00:00:00") DESC')
            ->get()
            ->shuffle()
            ->take(5);
        $resourceArticle = (clone $baseQuery)
            ->whereHas('blogCategory', function ($q) {
                $q->where('category_name', 'Autism Research And Latest Findings');
            })->get()->shuffle()->take(4);
        return response()
            ->view('frontend.pages.homepage2', compact(
                'trendingBlogs',
                'resourceArticle',
                'productCategory',
                'intervention'
            ))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, post-check=0, pre-check=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
    }

    protected function isUserSpecificSatisfies($coupon)
    {
        if ($coupon->user_specific == "Not Applicable") {
            return true;
        } else if ($coupon->user_specific == "First Time User") {
            $userOrder = GocOrder::where('u_id', auth()->user()->u_id)->first();
            if (! $userOrder) {
                return true;
            }
        } else if ($coupon->user_specific == "Corporate") {
            return true;
        } else if ($coupon->user_specific == "Partner") {
            return true;
        } else {
            return false;
        }
    }

    protected function isOccassionTypeSatiesfies($coupon)
    {
        if ($coupon->occassion_type == "Not Applicable") {
            return true;
        } else if ($coupon->occassion_type == "Birthday") {
            $dob          = auth()->user()->dob;
            $dobMonth     = date('F', strtotime($dob)); // Extract month from DOB (e.g., "January")
            $currentMonth = date('F');                  // Get current month (e.g., "March")

            if ($dobMonth === $currentMonth) {
                return true;
            }
        } else if ($coupon->occassion_type == "Anniversary") {
            return true;
        } else {
            return false;
        }
    }

    protected function isSubscriptionTypeSatiesfies($coupon)
    {
        if ($coupon->subscription_type == "Not Applicable") {
            return true;
        } else if ($coupon->subscription_type == "Monthly") {
            return true;
        } else if ($coupon->subscription_type == "Annually") {
            return true;
        } else {
            return false;
        }
    }

    public function applyCoupon(Request $goc)
    {
        try {
            $coupon_code = $goc->coupon_code;
            // Check if the coupon exists in the GocCoupon model
            $coupon = GocCoupon::where('coupon_code', $coupon_code)->first();
            // if coupon code not found then the if block will execute else else block
            if (! $coupon) {
                throw new \Exception('Invalid coupon code');
            } else {
                if (! $coupon->coupon_publish_date || $coupon->coupon_publish_date->lte(Carbon::tday())) {
                    // coupon expiry date added and less than today then if block will execute
                    if ($coupon->expiry_date == null || Carbon::parse($coupon->expiry_date)->gte(Carbon::today())) {
                        // if coupon limit is not set and usage count is less than usage limit
                        if (! $coupon->usage_limit || ($coupon->usage_limit > $coupon->usage_count)) {
                            // if loyality_points required is 0 or if the user have same or more loyality points required to use this coupon
                            if (! $coupon->loyality_point_required || ($coupon->loyality_point_required && isset(auth()->user()->loyaltyBonuses) && auth()->user()->loyaltyBonuses->loyality_points >= $coupon->loyality_point_required)) {
                                if ($this->isUserSpecificSatisfies($coupon)) {
                                    if ($this->isOccassionTypeSatiesfies($coupon)) {
                                        if ($this->isSubscriptionTypeSatiesfies($coupon)) {
                                            $selectedBrands     = $coupon->selected_brand ? explode(',', $coupon->selected_brand) : [];
                                            $selectedProducts   = $coupon->selected_products ? explode(',', $coupon->selected_products) : [];
                                            $selectedCategories = $coupon->selected_category ? explode(',', $coupon->selected_category) : [];
                                            $allEmpty           = empty($selectedBrands) && empty($selectedProducts) && empty($selectedCategories);

                                            $applicableCartProducts = GocCart::where('user_id', Auth::user()->u_id)
                                                ->when($goc->item_id && $goc->item_type, function ($query) use ($goc) {
                                                    return $query->where('item_id', $goc->item_id)
                                                        ->where('item_type', $goc->item_type);
                                                })
                                                ->where('item_type', $coupon->item_category)
                                                ->get()
                                                ->filter(function ($item) use ($selectedBrands, $selectedProducts, $selectedCategories, $allEmpty) {
                                                    // If the item is not a product, include it without filtering
                                                    if ($item->item_type !== 'product') {
                                                        return true;
                                                    }

                                                    // If all filters are empty, include all products
                                                    if ($allEmpty) {
                                                        return true;
                                                    }

                                                    $item->load(['product.galleries', 'product.brand']);

                                                    $isValid = true;

                                                    // Apply filtering only if the respective array is not empty
                                                    if (! empty($selectedBrands)) {
                                                        $isValid = $isValid && in_array($item->product->brand->brand_id, $selectedBrands);
                                                    }
                                                    if (! empty($selectedProducts)) {
                                                        $isValid = $isValid && in_array($item->product->product_id, $selectedProducts);
                                                    }
                                                    if (! empty($selectedCategories)) {
                                                        $itemCategories = explode(',', $item->product->category_id);
                                                        $isValid        = $isValid && ! empty(array_intersect($itemCategories, $selectedCategories));
                                                    }

                                                    return $isValid;
                                                });
                                            if (! $applicableCartProducts->count()) {
                                                throw new \Exception('Your items are not applicable for this coupon.');
                                            }
                                            $totalCouponApplicableItemsValue = 0;

                                            foreach ($applicableCartProducts as $item) {
                                                if ($item->item_type == "product") {
                                                    $totalCouponApplicableItemsValue += $item->product->our_price * $item->quantity; // Adjust based on your price structure
                                                } else if ($item->item_type == "event") {
                                                    $totalCouponApplicableItemsValue += $item->event->ticket_price * $item->quantity; // Adjust based on your price structure
                                                }
                                            }

                                            if (! $coupon->minimum_cart_value || $totalCouponApplicableItemsValue >= $coupon->minimum_cart_value) {
                                                $totalDiscount = 0;
                                                if ($coupon->discount_type == "flat") {
                                                    $totalDiscount = $coupon->discount_value;
                                                } else if ($coupon->discount_type == "percentage") {
                                                    $totalDiscount = round($totalCouponApplicableItemsValue * ($coupon->discount_value / 100));
                                                }
                                                $cartResult = GocCart::where('user_id', auth()->user()->u_id)->get();
                                                $cartCount  = $cartResult->count();
                                                $allProduct = $cartResult->each(function ($item) {
                                                    if ($item->item_type === 'product') {
                                                        $item->load(['product.galleries', 'product.brand']);
                                                    }
                                                    if ($item->item_type === 'event') {
                                                        $item->load(['event']);
                                                    }
                                                });

                                                $itemCount       = $allProduct->count();
                                                $totalMrp        = $allProduct->sum(fn($item) => $item->item_type === 'product' ? $item->product->product_mrp * $item->quantity : $item->event->ticket_price * $item->quantity);
                                                $totalOurprice   = $allProduct->sum(fn($item) => $item->item_type === 'product' ? $item->product->our_price * $item->quantity : ($item->event->ticket_price - $item->event->discount_amount) * $item->quantity);
                                                $totalOurprice   = $totalOurprice - $totalDiscount;
                                                $deliveryAddress = GocUserAddress::where('u_id', auth()->user()->u_id)->where('is_delivery_address', true)->first();
                                                session()->put('coupon_applicable_products', $applicableCartProducts);
                                                session()->put('coupon_data', $coupon);
                                                session()->put('total_discount', $totalDiscount);

                                                $priceHtml    = view('frontend.Partials.cart_price', compact('totalMrp', 'totalOurprice', 'itemCount', 'totalDiscount', 'coupon'))->render();
                                                $razorpayForm = view('frontend.Partials.razorpay_form', compact('totalOurprice', 'deliveryAddress'))->render();

                                                return response()->json(['success' => true, 'applicableCartProducts' => $applicableCartProducts, 'totalDiscount' => $totalDiscount, 'discountType' => $coupon->discount_type, 'priceHtml' => $priceHtml, 'coupon' => $coupon, 'razorpayForm' => $razorpayForm], 200);
                                            } else {
                                                throw new \Exception('Your coupon applicabel products total is less than ' . $coupon->minimum_cart_value);
                                            }
                                        } else {
                                            throw new \Exception('You are not eligible for the coupon');
                                        }
                                    } else {
                                        throw new \Exception('You are not eligible for the coupon');
                                    }
                                } else {
                                    throw new \Exception('You are not eligible for the coupon');
                                }
                            } else {
                                throw new \Exception('You dont have enough loyality points');
                            }
                        } else {
                            throw new \Exception('Usage Limit Exceeded');
                        }
                    } else {
                        throw new \Exception('Coupon code expired');
                    }
                } else {
                    throw new \Exception('Coupon code expired');
                }
            }

            // If the coupon exists, return success response
            // return response()->json(['success' => true, 'coupon' => $coupon], 200);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 400);
        }
    }

    public function removeCoupon(Request $goc)
    {
        $cartResult = GocCart::where('user_id', auth()->user()->u_id)->get();
        $cartCount  = $cartResult->count();
        $allProduct = $cartResult->each(function ($item) {
            if ($item->item_type === 'product') {
                $item->load(['product.galleries', 'product.brand']);
            }
            if ($item->item_type === 'event') {
                $item->load(['event']);
            }
        });

        $parentPage      = 'cart';
        $itemCount       = $allProduct->count();
        $totalMrp        = $allProduct->sum(fn($item) => $item->item_type === 'product' ? $item->product->product_mrp * $item->quantity : $item->event->ticket_price * $item->quantity);
        $totalOurprice   = $allProduct->sum(fn($item) => $item->item_type === 'product' ? $item->product->our_price * $item->quantity : ($item->event->ticket_price - $item->event->discount_amount) * $item->quantity);
        $totalOurprice   = $totalOurprice;
        $deliveryAddress = GocUserAddress::where('u_id', auth()->user()->u_id)->where('is_delivery_address', true)->first();
        $razorpayForm    = view('frontend.Partials.razorpay_form', compact('totalOurprice', 'deliveryAddress'))->render();
        session()->forget(['coupon_applicable_products', 'coupon_data', 'total_discount']);
        $orderSummaryProduct = view('frontend.Partials.order_summary_product', compact('allProduct'))->render();
        $priceHtml           = view('frontend.Partials.cart_price', compact('totalMrp', 'totalOurprice', 'itemCount'))->render();
        return response()->json(['success' => true, 'priceHtml' => $priceHtml, 'razorpayForm' => $razorpayForm, 'orderSummaryProduct' => $orderSummaryProduct], 200);
    }

    // public function index(Request $request)
    // {
    //     if(Auth::check()){
    //         $product = GocProduct::all();
    //         $pCategory = ZCategoryConfig::all();
    //         $pIntervention = ZInterventionConfig::all();
    //         $userId = Auth::id();
    //         $wishlistProducts = GocWishList::where('u_id', $userId)->pluck('product_id')->toArray();
    //         return view('frontend.pages.homepage1', compact('pCategory', 'pIntervention','wishlistProducts'));
    //     }else{
    //         $product = GocProduct::all();
    //         $pCategory = ZCategoryConfig::all();
    //         $pIntervention = ZInterventionConfig::all();
    //         return view('frontend.pages.homepage1', compact('pCategory', 'pIntervention'));
    //     }
    // }
    public function blog_details(string $tags, string $id)
    {
        // dd(Crypt::decryptString($id));
        $blog = GocBlog::where('blog_id', Crypt::decryptString($id))->first();
        // dd($blog);
        return view('frontend.pages.blog-details', compact('blog'));
    }
    public function view_blog(Request $req, $article_name = "")
    {
        // dd($article_name);
        if ($article_name == '') {
            return redirect()->route('homepage_artical');
        } else {
            $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
            $blog        = GocBlog::where('blog_slug', $article_name)->first();
            if ($blog) {
                $blog_count = GocBlog::where('blog_slug', $article_name)->update([
                    'blog_view_count' => $blog->blog_view_count + 1,
                ]);
                $blog         = GocBlog::where('blog_slug', $article_name)->first();
                $relatedBlogs = GocBlog::where('blog_id', '!=', $blog->blog_id)
                    ->whereRaw('STR_TO_DATE(blogs_publish_dt, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i')]) // Ensure only published blogs are included
                    ->whereNotIn('review', ['Rejected', 'No update'])
                    ->where('blog_visibility', '<>', 'Hide')
                    ->whereNot('blog_status', 'draft')
                    ->orderByRaw('STR_TO_DATE(blogs_publish_dt, "%d %b %Y %H:%i") DESC')
                    ->limit(5)
                    ->get();

                // dd($blog);
                $comment = GocBlogComment::where('blog_id', $blog->blog_id)->where('parent_cmt_id', 0)->where('cmt_visibility', 'Show')->orderBy('cmt_id', 'DESC')->get();
                if ($blog) {
                    $auth_id = $blog->blog_author_id;
                    // dd($auth_id);
                    $auth_name = User::where('u_id', $auth_id)->first();
                    // dd($auth_name);
                    $auth_dtls = UserProfile::where('user_id', $auth_id)->first();
                    // dd($auth_dtls);
                    return view('frontend.pages.blog-details', compact('blog', 'auth_dtls', 'auth_name', 'auth_id', 'comment', 'relatedBlogs'));
                } else {
                    return view('errors.frontend_404');
                    // dd("error page");
                }
            } else {
                return view('errors.frontend_404');
            }
        }
        // $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
        // $blog        = GocBlog::where('blog_slug', $article_name)->first();
        // if($blog){
        //     $blog_count  = GocBlog::where('blog_slug', $article_name)->update([
        //         'blog_view_count' => $blog->blog_view_count + 1,
        //     ]);
        //     $blog         = GocBlog::where('blog_slug', $article_name)->first();
        //     $relatedBlogs = GocBlog::where('blog_author_id', $blog->blog_author_id)
        //         ->where('blog_id', '!=', $blog->blog_id)
        //         ->whereRaw('STR_TO_DATE(blogs_publish_dt, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i')]) // Ensure only published blogs are included
        //         ->whereNotIn('review', ['Rejected', 'No update'])
        //         ->where('blog_visibility', '<>', 'Hide')
        //         ->whereNot('blog_status', 'draft')
        //         ->orderByRaw('STR_TO_DATE(blogs_publish_dt, "%d %b %Y %H:%i") DESC')
        //         ->limit(5)
        //         ->get();

        //     // dd($blog);
        //     $comment = GocBlogComment::where('blog_id', $blog->blog_id)->where('parent_cmt_id', 0)->where('cmt_visibility', 'Show')->orderBy('cmt_id', 'DESC')->get();
        //     if ($blog) {
        //         $auth_id = $blog->blog_author_id;
        //         // dd($auth_id);
        //         $auth_name = User::where('u_id', $auth_id)->first();
        //         // dd($auth_name);
        //         $auth_dtls = UserProfile::where('user_id', $auth_id)->first();
        //         // dd($auth_dtls);
        //         return view('frontend.pages.blog-details', compact('blog', 'auth_dtls', 'auth_name', 'auth_id', 'comment', 'relatedBlogs'));
        //     } else {
        //         return view('errors.frontend_404');
        //         // dd("error page");
        //     }
        // }else{
        //     return view('errors.frontend_404');
        // }
    }
    // public function view_product(Request $request, $product_name = "", $product_key = "")
    // {
    //     // If product injected to this page
    //     // dd(GocProduct::all());
    //     if (! Auth::check()) {
    //         $product = GocProduct::join('z_brand_config', 'goc_product.brand_id', '=', 'z_brand_config.brand_id')->where('product_key', $product_key)->first();
    //         // dd($product);
    //         // $userId = Auth::user()->u_id;
    //         $product_id = $product->product_id;
    //         return view('frontend.pages.view_product', compact('product'));
    //     } else {
    //         if ($product_key != "") {
    //             $product = GocProduct::join('z_brand_config', 'goc_product.brand_id', '=', 'z_brand_config.brand_id')->where('product_key', $product_key)->first();
    //             // dd($product);
    //             $userId     = Auth::user()->u_id;
    //             $product_id = $product->product_id;
    //             return view('frontend.pages.view_product', compact('product'));
    //         } else {
    //         }
    //     }
    // }

    public function view_product(Request $request, $product_name = "", $product_key = "")
    {
        $product = GocProduct::join('z_brand_config', 'goc_product.brand_id', '=', 'z_brand_config.brand_id')->with('question.answer.author')
            ->where('product_key', $product_key)
            ->first();
        // dd($product);
        if (! $product) {
            return abort(404, 'Product not found');
        }

        $cart          = [];    // Initialize the cart variable
        $productInCart = false; // Initialize the productInCart flag

        if (Auth::check()) {
            // Authenticated user: Fetch the cart from the database
            $userId = Auth::user()->u_id;
            $cart   = GocCart::where('user_id', $userId)->get()->map(function ($item) {
                $itemDetails = null;
                if ($item->item_type === 'product') {
                    $itemDetails = GocProduct::with(['galleries', 'brand'])->find($item->item_id);
                } elseif ($item->item_type === 'event') {
                    $itemDetails = GocEvents::find($item->item_id);
                }
                return [
                    'cart_id'      => $item->cart_id,
                    'user_id'      => $item->user_id,
                    'role_id'      => $item->role_id,
                    'module_id'    => $item->module_id,
                    'item_id'      => $item->item_id,
                    'item_type'    => $item->item_type,
                    'quantity'     => $item->quantity,
                    'date'         => $item->date,
                    'time'         => $item->time,
                    'ip'           => $item->ip,
                    'browser'      => $item->browser,
                    'item_details' => $itemDetails, // Include item details if applicable
                ];
            })->toArray();

            // Check if the product is in the user's cart
            $productInCart = collect($cart)->where('item_id', $product->product_id)->where('item_type', 'product')->isNotEmpty();
        } else {
            // Unauthenticated user: Fetch the cart from the session
            $cartSession = session()->get('cart', []);
            $cart        = collect($cartSession)->map(function ($item, $key) {
                $itemDetails = null;
                if ($item['item_type'] === 'product') {
                    $itemDetails = GocProduct::with(['galleries', 'brand'])->find($item['item_id']);
                } elseif ($item['item_type'] === 'event') {
                    $itemDetails = GocProduct::find($item['item_id']);
                }
                return [
                    'cart_id'      => null, // No cart ID for session data
                    'user_id'      => null, // No user ID for session data
                    'role_id'      => null, // No role ID for session data
                    'module_id'    => null, // No module ID for session data
                    'item_id'      => $item['item_id'] ?? null,
                    'item_type'    => $item['item_type'] ?? null,
                    'quantity'     => $item['quantity'] ?? 1,
                    'date'         => $item['date'] ?? null,
                    'time'         => $item['time'] ?? null,
                    'ip'           => $item['ip'] ?? null,
                    'browser'      => $item['browser'] ?? null,
                    'item_details' => $itemDetails, // Include item details if applicable
                ];
            })->values()->toArray();

            // Check if the product is in the session cart
            $key           = "{$product->product_id}_product"; // Construct the cart key
            $productInCart = isset($cartSession[$key]);
        }

        // return response()->json($cart);
        // Pass the product, cart, and productInCart status to the view
        // dd("product cobtroller");
        return view('frontend.pages.view_product', compact('product', 'cart', 'productInCart'));
    }
    public function get_product_review_rating(Request $goc)
    {
        dd($goc);
    }
    public function shop_by_category()
    {
        $pCategory = ZCategoryConfig::all();
        return view('frontend.pages.shop_by_category_page', compact('pCategory'));
    }
    public function shop_by_intervention()
    {
        $pIntervention = ZInterventionConfig::all();
        return view('frontend.pages.shop_by_intervention', compact('pIntervention'));
    }

    public function cart_page()
    {
        $allProduct              = collect(); // Initialize an empty collection for all products and events
        $cartSaveForLaterProduct = collect(); // Initialize an empty collection for save-for-later products

        if (auth()->check()) {
            // Fetch cart items for authenticated users
            $allProduct = GocCart::where('user_id', Auth::user()->u_id)
                ->get()
                ->each(function ($item) {
                    // Handle product type items
                    if ($item->item_type === 'product') {
                        $item->load(['product.galleries', 'product.brand']);
                    }
                });

            // Fetch save-for-later items for authenticated users
            $cartSaveForLaterProduct = GocCartSaveForLater::where('user_id', Auth::user()->u_id)
                ->get()
                ->each(function ($item) {
                    // Handle product type items
                    if ($item->item_type == 'product') {
                        $item->load(['product.galleries', 'product.brand']);
                    } elseif ($item->item_type == 'event') {
                        $item->load(['event']);
                    }
                });
        } else {
            // Handle cart items for guest users from session
            $sessionCart = session()->get('cart', []);
            // dd($sessionCart);

            foreach ($sessionCart as $cartItem) {
                // Add both product and event items to the collection
                if ($cartItem['item_type'] === 'product') {
                    $allProduct->push((object) [
                        'item_id'   => $cartItem['item_id'],
                        'item_type' => $cartItem['item_type'],
                        'quantity'  => $cartItem['quantity'],
                        'date'      => $cartItem['date'],
                        'time'      => $cartItem['time'],
                        'ip'        => $cartItem['ip'],
                        'browser'   => $cartItem['browser'],
                        // Mock product relation loading for session cart
                        'product'   => $this->mockProduct($cartItem['item_id']),
                    ]);
                } elseif ($cartItem['item_type'] === 'event') {
                    $allProduct->push((object) [
                        'item_id'   => $cartItem['item_id'],
                        'item_type' => $cartItem['item_type'],
                        'quantity'  => $cartItem['quantity'],
                        'date'      => $cartItem['date'],
                        'time'      => $cartItem['time'],
                        'ip'        => $cartItem['ip'],
                        'browser'   => $cartItem['browser'],
                        // Mock event relation loading for session cart
                        'event'     => $this->mockEvent($cartItem['item_id']), // Mock event data, implement as needed
                    ]);
                }
            }
        }

        $itemCount = $allProduct->count(); // Count all items in the cart (both products and events)

        // Return the cart page view with the combined products and events collection
        return view('frontend.pages.cart', compact('allProduct', 'cartSaveForLaterProduct', 'itemCount'));
    }

    private function mockProduct($itemId)
    {
        return GocProduct::with(['galleries', 'brand'])->find($itemId);
    }

    private function mockEvent($itemId)
    {
        return GocEvents::find($itemId);
    }

    public function cartCountFetch()
    {
        // Initialize cart count
        $cartCount = 0;
        if (auth()->check()) {
            $cartCount = GocCart::where('user_id', auth()->user()->u_id)->count();
        } else {
            $cartSession = session()->get('cart', []);
            $cartCount   = count($cartSession);
        }
        return response()->json([
            'status'    => 200,
            'message'   => 'Cart count fetched successfully',
            'cartCount' => $cartCount,
        ]);
    }

    public function add_to_cart($id, $item_type)
    {
        if (auth()->check()) {
            // For authenticated users
            $rid    = $id;
            $userid = auth()->user()->u_id;

            $cartResult = GocCart::where('item_id', $id)->where('user_id', $userid)->where('item_type', $item_type)->first();

            // Check if the product is already in the cart
            if ($cartResult) {
                return response()->json([
                    'status'  => 400,
                    'message' => "Product already present in cart",
                ]);
            } else {
                // Add the product to the cart
                GocCart::create([
                    'user_id'   => $userid,
                    'item_id'   => $rid,
                    'item_type' => $item_type,
                    'quantity'  => 1,
                    'role_id'   => auth()->user()->role_id,
                    'module_id' => auth()->user()->module_id,
                    'date'      => today_date(),
                    'time'      => today_time(),
                    'ip'        => get_client_ip(),
                    'browser'   => get_client_browser(),
                ]);
                $cartCount = GocCart::where('user_id', $userid)->get()->count();

                return response()->json([
                    'status'    => 200,
                    'message'   => "Successfully Added",
                    'cartCount' => $cartCount,
                ]);
            }
        } else {
            // For guest users
            $cartSession = session()->get('cart', []);

            // Check if the product already exists in the session cart
            $key = "{$id}_{$item_type}";
            if (isset($cartSession[$key])) {
                $cartSession[$key]['quantity']++;
            } else {
                // Add the product to the session cart
                $cartSession[$key] = [
                    'item_id'   => $id,
                    'item_type' => $item_type,
                    'quantity'  => 1,
                    'date'      => today_date(),
                    'time'      => today_time(),
                    'ip'        => get_client_ip(),
                    'browser'   => get_client_browser(),
                ];
            }

            // Save the updated session cart
            session()->put('cart', $cartSession);
            // Calculate total items in the cart
            $cartCount = count($cartSession);

            return response()->json([
                'status'    => 200,
                'message'   => "Successfully Added to Session Cart",
                'cart'      => $cartSession,
                'cartCount' => $cartCount,
            ]);
        }
    }

    public function add_to_cart_update_offcanvas($id, $item_type)
    {
        if (auth()->check()) {
            // For authenticated users
            $rid    = $id;
            $userid = auth()->user()->u_id;

            $cartResult = GocCart::where('item_id', $id)->where('user_id', $userid)->where('item_type', $item_type)->first();

            // Check if the product is already in the cart
            if ($cartResult) {
                return response()->json([
                    'status'  => 400,
                    'message' => "Product already present in cart",
                ]);
            } else {
                // Add the product to the cart
                GocCart::create([
                    'user_id'   => $userid,
                    'item_id'   => $rid,
                    'item_type' => $item_type,
                    'quantity'  => 1,
                    'role_id'   => auth()->user()->role_id,
                    'module_id' => auth()->user()->module_id,
                    'date'      => today_date(),
                    'time'      => today_time(),
                    'ip'        => get_client_ip(),
                    'browser'   => get_client_browser(),
                ]);
            }

            $cart = GocCart::where('user_id', $userid)->get()->map(function ($item) {
                $itemDetails = null;
                if ($item->item_type === 'product') {
                    $itemDetails = GocProduct::with(['galleries', 'brand'])->find($item->item_id);
                } elseif ($item->item_type === 'event') {
                    $itemDetails = GocEvents::find($item->item_id);
                }
                return [
                    'cart_id'      => $item->cart_id,
                    'user_id'      => $item->user_id,
                    'role_id'      => $item->role_id,
                    'module_id'    => $item->module_id,
                    'item_id'      => $item->item_id,
                    'item_type'    => $item->item_type,
                    'quantity'     => $item->quantity,
                    'date'         => $item->date,
                    'time'         => $item->time,
                    'ip'           => $item->ip,
                    'browser'      => $item->browser,
                    'item_details' => $itemDetails, // Include item details if applicable
                ];
            })->toArray();

            // Check if the product is in the user's cart
            if ($item_type == 'product') {
                $productInCart = collect($cart)->where('item_id', $id)->isNotEmpty();
            }
        } else {
            // For guest users
            $cartSession = session()->get('cart', []);

            // Check if the product already exists in the session cart
            $key = "{$id}_{$item_type}";
            if (isset($cartSession[$key])) {
                $cartSession[$key]['quantity']++;
            } else {
                // Add the product to the session cart
                $cartSession[$key] = [
                    'item_id'   => $id,
                    'item_type' => $item_type,
                    'quantity'  => 1,
                    'date'      => today_date(),
                    'time'      => today_time(),
                    'ip'        => get_client_ip(),
                    'browser'   => get_client_browser(),
                ];
            }
            // Save the updated session cart
            session()->put('cart', $cartSession);
            $cart = collect($cartSession)->map(function ($item, $key) {
                $itemDetails = null;
                if ($item['item_type'] === 'product') {
                    $itemDetails = GocProduct::with(['galleries', 'brand'])->find($item['item_id']);
                }
                return [
                    'cart_id'      => null, // No cart ID for session data
                    'user_id'      => null, // No user ID for session data
                    'role_id'      => null, // No role ID for session data
                    'module_id'    => null, // No module ID for session data
                    'item_id'      => $item['item_id'] ?? null,
                    'item_type'    => $item['item_type'] ?? null,
                    'quantity'     => $item['quantity'] ?? 1,
                    'date'         => $item['date'] ?? null,
                    'time'         => $item['time'] ?? null,
                    'ip'           => $item['ip'] ?? null,
                    'browser'      => $item['browser'] ?? null,
                    'item_details' => $itemDetails, // Include item details if applicable
                ];
            })->values()->toArray();

            // Check if the product is in the session cart
            $key           = "{$id}_{$item_type}"; // Construct the cart key
            $productInCart = isset($cartSession[$key]);
        }
        $cartCount     = count($cart);
        $offCanvasHtml = view('frontend.Partials.cart_offcanvas_partial', compact('cart'))->render();
        return response()->json([
            'status'        => 200,
            'message'       => "Successfully Added",
            'offCanvasHtml' => $offCanvasHtml,
            'cartCount'     => $cartCount,
        ]);
    }

    public function delete_from_cart(Request $request, $id, $item_type = null)
    {
        if (auth()->check()) {
            // For authenticated users
            $userId = auth()->user()->u_id;

            $cartItem = GocCart::where('cart_id', $id)->where('user_id', $userId)->first();

            if ($cartItem) {
                $cartItem->delete();

                // Fetch updated cart data
                $cartResult = GocCart::where('user_id', $userId)->get();
                $cartCount  = $cartResult->count();
                $allProduct = $cartResult->each(function ($item) {
                    if ($item->item_type === 'product') {
                        $item->load(['product.galleries', 'product.brand']);
                    }
                    if ($item->item_type === 'event') {
                        $item->load(['event']);
                    }
                });

                $itemCount       = $allProduct->count();
                $totalMrp        = $allProduct->sum(fn($item) => $item->item_type === 'product' ? $item->product->product_mrp * $item->quantity : $item->event->ticket_price * $item->quantity);
                $totalOurprice   = $allProduct->sum(fn($item) => $item->item_type === 'product' ? $item->product->our_price * $item->quantity : ($item->event->ticket_price - $item->event->discount_amount) * $item->quantity);
                $deliveryAddress = GocUserAddress::where('u_id', auth()->user()->u_id)->where('is_delivery_address', true)->first();

                // $parentPage          = 'cart';
                $parentPage          = $request->pageSource ? $request->pageSource : 'cart';
                $productHtml         = view('frontend.Partials.cart_product', compact('allProduct'))->render();
                $razorpayForm        = view('frontend.Partials.razorpay_form', compact('totalOurprice', 'deliveryAddress'))->render();
                $orderSummaryProduct = view('frontend.Partials.order_summary_product', compact('allProduct'))->render();
                $priceHtml           = view('frontend.Partials.cart_price', compact('totalMrp', 'totalOurprice', 'parentPage', 'itemCount'))->render();

                return response()->json([
                    'status'              => 200,
                    'message'             => 'Item successfully removed from the cart.',
                    'productHtml'         => $productHtml,
                    'priceHtml'           => $priceHtml,
                    'orderSummaryProduct' => $orderSummaryProduct,
                    'cartCount'           => $cartCount,
                    'razorpayForm'        => $razorpayForm,
                ]);
            } else {
                return response()->json([
                    'status'  => 404,
                    'message' => 'Item not found in the cart.',
                ]);
            }
        } else {
            // For guest users
            $cartSession = session()->get('cart', []);
            $key         = "{$id}_{$item_type}";

            // Debug log for session cart
            // \Log::info("Current Session Cart:", $cartSession);
            // \Log::info("Looking for Key: $key");

            if (isset($cartSession[$key])) {
                unset($cartSession[$key]); // Remove the item from the session cart
                session()->put('cart', $cartSession);
                $cartCount  = count($cartSession);
                $allProduct = collect(); // Initialize an empty collection for all products

                foreach ($cartSession as $cartItem) {
                    // Add session cart items to the collection
                    $allProduct->push((object) [
                        'item_id'   => $cartItem['item_id'],
                        'item_type' => $cartItem['item_type'],
                        'quantity'  => $cartItem['quantity'],
                        'date'      => $cartItem['date'],
                        'time'      => $cartItem['time'],
                        'ip'        => $cartItem['ip'],
                        'browser'   => $cartItem['browser'],
                        // Mock product relation loading for session cart
                        'product'   => $this->mockProduct($cartItem['item_id']),
                    ]);
                }
                $itemCount     = $allProduct->count();
                $totalMrp      = $allProduct->sum(fn($item) => $item->item_type === 'product' ? $item->product->product_mrp * $item->quantity : $item->event->ticket_price * $item->quantity);
                $totalOurprice = $allProduct->sum(fn($item) => $item->item_type === 'product' ? $item->product->our_price * $item->quantity : ($item->event->ticket_price - $item->event->discount_amount) * $item->quantity);

                $parentPage  = 'cart';
                $productHtml = view('frontend.Partials.cart_product', compact('allProduct'))->render();
                $priceHtml   = view('frontend.Partials.cart_price', compact('totalMrp', 'totalOurprice', 'parentPage', 'itemCount'))->render();

                return response()->json([
                    'status'      => 200,
                    'message'     => 'Item successfully removed from the cart.',
                    'productHtml' => $productHtml,
                    'priceHtml'   => $priceHtml,
                    'cartCount'   => $cartCount,
                ]);
            } else {
                return response()->json([
                    'status'  => 404,
                    'message' => 'Item not found in session cart.',
                ]);
            }
        }
    }

    public function update_product_quantity(Request $request)
    {
        $cartId     = $request->cart_id;
        $quantity   = (int) $request->quantity;
        $parentPage = $request->pageSource ? $request->pageSource : 'cart';

        if ($quantity < 1) {
            return response()->json([
                'status'  => 400,
                'message' => 'Quantity must be at least 1.',
            ]);
        }

        if (auth()->check()) {
            // For authenticated users
            $userId = auth()->user()->u_id;

            $cartItem = GocCart::where('cart_id', $cartId)
                ->where('user_id', $userId)
                ->first();

            if ($cartItem) {
                $cartItem->update(['quantity' => $quantity]);

                if (isset($request->isBuyNow) && $request->isBuyNow) {
                    // Fetch updated cart data for the updated product
                    $allProduct = GocCart::where('cart_id', $cartItem->cart_id)
                        ->get()
                        ->each(function ($item) {
                            if ($item->item_type === 'product') {
                                $item->load(['product.galleries', 'product.brand']);
                            }
                            if ($item->item_type === 'event') {
                                $item->load(['event']);
                            }
                        });
                    $itemCount       = $allProduct->count();
                    $totalMrp        = $allProduct->sum(fn($item) => $item->item_type === 'product' ? $item->product->product_mrp * $item->quantity : $item->event->ticket_price * $item->quantity);
                    $totalOurprice   = $allProduct->sum(fn($item) => $item->item_type === 'product' ? $item->product->our_price * $item->quantity : ($item->event->ticket_price - $item->event->discount_amount) * $item->quantity);
                    $deliveryAddress = GocUserAddress::where('u_id', auth()->user()->u_id)->where('is_delivery_address', true)->first();
                    session()->put('checkout_products', $allProduct);
                    $productHtml  = view('frontend.Partials.cart_product', compact('allProduct'))->render();
                    $razorpayForm = view('frontend.Partials.razorpay_form', compact('totalOurprice', 'deliveryAddress'))->render();
                    $priceHtml    = view('frontend.Partials.cart_price', compact('totalMrp', 'totalOurprice', 'parentPage', 'itemCount'))->render();

                    return response()->json([
                        'status'       => 200,
                        'message'      => 'Quantity updated successfully.',
                        'productHtml'  => $productHtml,
                        'priceHtml'    => $priceHtml,
                        'razorpayForm' => $razorpayForm,
                    ]);
                }

                // Fetch updated cart data
                $allProduct = GocCart::where('user_id', $userId)
                    ->get()
                    ->each(function ($item) {
                        if ($item->item_type === 'product') {
                            $item->load(['product.galleries', 'product.brand']);
                        }
                    });

                $itemCount       = $allProduct->count();
                $totalMrp        = $allProduct->sum(fn($item) => $item->item_type === 'product' ? $item->product->product_mrp * $item->quantity : $item->event->ticket_price * $item->quantity);
                $totalOurprice   = $allProduct->sum(fn($item) => $item->item_type === 'product' ? $item->product->our_price * $item->quantity : ($item->event->ticket_price - $item->event->discount_amount) * $item->quantity);
                $deliveryAddress = GocUserAddress::where('u_id', auth()->user()->u_id)->where('is_delivery_address', true)->first();

                session()->put('checkout_products', $allProduct);
                $productHtml  = view('frontend.Partials.cart_product', compact('allProduct'))->render();
                $razorpayForm = view('frontend.Partials.razorpay_form', compact('totalOurprice', 'deliveryAddress'))->render();
                $priceHtml    = view('frontend.Partials.cart_price', compact('totalMrp', 'totalOurprice', 'parentPage', 'itemCount'))->render();

                return response()->json([
                    'status'       => 200,
                    'message'      => 'Quantity updated successfully.',
                    'productHtml'  => $productHtml,
                    'priceHtml'    => $priceHtml,
                    'razorpayForm' => $razorpayForm,
                ]);
            } else {
                return response()->json([
                    'status'  => 404,
                    'message' => 'Cart item not found.',
                ]);
            }
        } else {
            // For guest users
            $cartSession = session()->get('cart', []);
            $key         = "{$cartId}_{$request->item_type}";

            if (isset($cartSession[$key])) {
                $cartSession[$key]['quantity'] = $quantity;
                session()->put('cart', $cartSession);

                $allProduct = collect();

                foreach ($cartSession as $cartItem) {
                    $allProduct->push((object) [
                        'item_id'   => $cartItem['item_id'],
                        'item_type' => $cartItem['item_type'],
                        'quantity'  => $cartItem['quantity'],
                        'date'      => $cartItem['date'],
                        'time'      => $cartItem['time'],
                        'ip'        => $cartItem['ip'],
                        'browser'   => $cartItem['browser'],
                        'product'   => $this->mockProduct($cartItem['item_id']),
                    ]);
                }
                $itemCount     = $allProduct->count();
                $totalMrp      = $allProduct->sum(fn($item) => $item->item_type === 'product' ? $item->product->product_mrp * $item->quantity : $item->event->ticket_price * $item->quantity);
                $totalOurprice = $allProduct->sum(fn($item) => $item->item_type === 'product' ? $item->product->our_price * $item->quantity : ($item->event->ticket_price - $item->event->discount_amount) * $item->quantity);

                $productHtml = view('frontend.Partials.cart_product', compact('allProduct'))->render();
                $priceHtml   = view('frontend.Partials.cart_price', compact('totalMrp', 'totalOurprice', 'parentPage', 'itemCount'))->render();

                return response()->json([
                    'status'      => 200,
                    'message'     => 'Quantity updated successfully.',
                    'productHtml' => $productHtml,
                    'priceHtml'   => $priceHtml,
                ]);
            } else {
                return response()->json([
                    'status'  => 404,
                    'message' => 'Cart item not found in session cart.',
                ]);
            }
        }
    }

    public function add_to_cartsaveforlater($cart_id)
    {
        try {
            // Decrypt the cart ID
            $cartId = Crypt::decryptString($cart_id);

            // Retrieve the cart item
            $cartItem = GocCart::where('cart_id', $cartId)->first();

            // Check if the cart item exists
            if (! $cartItem) {
                return response()->json(['error' => 'Cart item not found.'], 404);
            }

            // Create the save-for-later record
            GocCartSaveForLater::create([
                'user_id'   => $cartItem->user_id,
                'item_id'   => $cartItem->item_id,
                'item_type' => $cartItem->item_type,
                'quantity'  => $cartItem->quantity,
                'role_id'   => $cartItem->role_id,
                'module_id' => $cartItem->module_id,
                'date'      => today_date(),
                'time'      => today_time(),
                'ip'        => get_client_ip(),
                'browser'   => get_client_browser(),
            ]);

            // Delete the cart item
            $cartItem->delete();
            $cartCount = $cartItem->count();

            $allProduct = GocCart::where('user_id', Auth::user()->u_id)
                ->get()
                ->each(function ($item) {
                    // Conditionally load the 'product.galleries' and 'product.brand' if item_type is 'product'
                    if ($item->item_type === 'product') {
                        $item->load(['product.galleries', 'product.brand']);
                    }
                });

            $cartSaveForLaterProduct = GocCartSaveForLater::where('user_id', Auth::user()->u_id)
                ->get()
                ->each(function ($item) {
                    // Conditionally load the 'product.galleries' and 'product.brand' if item_type is 'product'
                    if ($item->item_type === 'product') {
                        $item->load(['product.galleries', 'product.brand']);
                    }
                });
            $itemCount     = $allProduct->count();
            $totalMrp      = $allProduct->sum(fn($item) => $item->item_type === 'product' ? $item->product->product_mrp * $item->quantity : $item->event->ticket_price * $item->quantity);
            $totalOurprice = $allProduct->sum(fn($item) => $item->item_type === 'product' ? $item->product->our_price * $item->quantity : ($item->event->ticket_price - $item->event->discount_amount) * $item->quantity);
            $parentPage    = 'cart';

            $productHtml         = view('frontend.Partials.cart_product', compact('allProduct'))->render();
            $orderSummaryProduct = view('frontend.Partials.order_summary_product', compact('allProduct'))->render();
            $saveForLaterHtml    = view('frontend.Partials.cart_save_for_later_partial', compact('cartSaveForLaterProduct'))->render();
            $priceHtml           = view('frontend.Partials.cart_price', compact('totalMrp', 'totalOurprice', 'parentPage', 'itemCount'))->render();

            // Return a success response
            return response()->json([
                'status'              => 200,
                'message'             => 'Item successfully moved to save for later.',
                'productHtml'         => $productHtml,
                'orderSummaryProduct' => $orderSummaryProduct,
                'saveForLaterHtml'    => $saveForLaterHtml,
                'priceHtml'           => $priceHtml,
                'cartCount'           => $cartCount,
            ]);
        } catch (\Exception $e) {
            // Handle errors and exceptions
            return response()->json(['error' => 'An error occurred while processing your request.', 'details' => $e->getMessage()], 500);
        }
    }

    public function move_back_to_cart($csfl_id)
    {
        try {
            // Decrypt the cart ID
            $csflId = Crypt::decryptString($csfl_id);

            // Retrieve the cart item
            $cartItem = GocCartSaveForLater::where('csfl_id', $csflId)->first();

            // Check if the cart item exists
            if (! $cartItem) {
                return response()->json(['error' => 'Cart item not found.'], 404);
            }

            // Create the save-for-later record
            GocCart::create([
                'user_id'   => $cartItem->user_id,
                'item_id'   => $cartItem->item_id,
                'item_type' => $cartItem->item_type,
                'quantity'  => $cartItem->quantity,
                'role_id'   => $cartItem->role_id,
                'module_id' => $cartItem->module_id,
                'date'      => today_date(),
                'ip'        => get_client_ip(),
                'browser'   => get_client_browser(),
            ]);

            // Delete the cart item
            $cartItem->delete();
            $productResult = GocCart::where('user_id', Auth::user()->u_id)->get();
            $allProduct    = $productResult->each(function ($item) {
                // Conditionally load the 'product.galleries' and 'product.brand' if item_type is 'product'
                if ($item->item_type == 'product') {
                    $item->load(['product.galleries', 'product.brand']);
                }
                if ($item->item_type == 'event') {
                    $item->load(['event']);
                }
            });
            $cartCount               = $productResult->count();
            $cartSaveForLaterProduct = GocCartSaveForLater::where('user_id', Auth::user()->u_id)
                ->get()
                ->each(function ($item) {
                    // Conditionally load the 'product.galleries' and 'product.brand' if item_type is 'product'
                    if ($item->item_type == 'product') {
                        $item->load(['product.galleries', 'product.brand']);
                    }
                    if ($item->item_type == 'event') {
                        $item->load(['event']);
                    }
                });
            $itemCount           = $allProduct->count();
            $totalMrp            = $allProduct->sum(fn($item) => $item->item_type === 'product' ? $item->product->product_mrp * $item->quantity : $item->event->ticket_price * $item->quantity);
            $totalOurprice       = $allProduct->sum(fn($item) => $item->item_type === 'product' ? $item->product->our_price * $item->quantity : ($item->event->ticket_price - $item->event->discount_amount) * $item->quantity);
            $parentPage          = 'cart';
            $productHtml         = view('frontend.Partials.cart_product', compact('allProduct'))->render();
            $orderSummaryProduct = view('frontend.Partials.order_summary_product', compact('allProduct'))->render();
            $saveForLaterHtml    = view('frontend.Partials.cart_save_for_later_partial', compact('cartSaveForLaterProduct'))->render();
            $priceHtml           = view('frontend.Partials.cart_price', compact('totalMrp', 'totalOurprice', 'parentPage', 'itemCount'))->render();
            // Return a success response
            return response()->json([
                'status'              => 200,
                'message'             => 'Item successfully moved to save for later.',
                'productHtml'         => $productHtml,
                'orderSummaryProduct' => $orderSummaryProduct,
                'saveForLaterHtml'    => $saveForLaterHtml,
                'priceHtml'           => $priceHtml,
                'cartCount'           => $cartCount,
            ]);
        } catch (\Exception $e) {
            // Handle errors and exceptions
            return response()->json(['error' => 'An error occurred while processing your request.', 'details' => $e->getMessage()], 500);
        }
    }

    public function delete_cart_save_for_later($csfl_id)
    {
        try {
            // Decrypt the cart ID
            $csflId = Crypt::decryptString($csfl_id);

            // Retrieve the cart item
            $cartItem = GocCartSaveForLater::where('csfl_id', $csflId)->delete();

            $cartSaveForLaterProduct = GocCartSaveForLater::where('user_id', Auth::user()->u_id)
                ->get()
                ->each(function ($item) {
                    // Conditionally load the 'product.galleries' and 'product.brand' if item_type is 'product'
                    if ($item->item_type === 'product') {
                        $item->load(['product.galleries', 'product.brand']);
                    }
                });

            $saveForLaterHtml = view('frontend.Partials.cart_save_for_later_partial', compact('cartSaveForLaterProduct'))->render();
            // Return a success response
            return response()->json([
                'status'           => 200,
                'message'          => 'Item successfully removed from save for later.',
                'saveForLaterHtml' => $saveForLaterHtml,
            ]);
        } catch (\Exception $e) {
            // Handle errors and exceptions
            return response()->json(['error' => 'An error occurred while processing your request.', 'details' => $e->getMessage()], 500);
        }
    }

    // checkout page

    public function product_checkout_page($item_id = null, $item_type = null)
    {
        session()->forget(['coupon_applicable_products', 'coupon_data', 'total_discount']);
        $item_id = $item_id ? Crypt::decryptString($item_id) : null;
        if (auth()->check()) {
            $userId = Auth::user()->u_id;
            // Check if the item exists in the cart (for product or event)
            if ($item_id && $item_type) {
                $cartItem = GocCart::where('user_id', $userId)
                    ->where('item_id', $item_id)
                    ->where('item_type', $item_type)
                    ->first();

                // If the item does not exist, add it to the cart
                if (! $cartItem) {
                    GocCart::create([
                        'user_id'   => $userId,
                        'item_id'   => $item_id,
                        'item_type' => $item_type,
                        'quantity'  => 1,
                        'role_id'   => auth()->user()->role_id,
                        'module_id' => auth()->user()->module_id,
                        'date'      => today_date(),
                        'time'      => today_time(),
                        'ip'        => get_client_ip(),
                        'browser'   => get_client_browser(),
                    ]);
                }
            }

            // Fetch the items in the cart, conditionally loading product or event data
            $allProduct = GocCart::with([
                'product' => function ($query) {
                    $query->with(['galleries', 'brand']);
                },
            ])
                ->where('user_id', $userId)
                ->when($item_id && $item_type, function ($query) use ($item_id, $item_type) {
                    $query->where('item_id', $item_id)
                        ->where('item_type', $item_type);
                })
                ->get()
                ->map(function ($cartItem) {
                    // If item_type is 'product', load product galleries and brand
                    if ($cartItem->item_type === 'product') {
                        // Load product galleries and brand
                        $cartItem->load(['product.galleries', 'product.brand']);
                    } elseif ($cartItem->item_type === 'event') {
                        // Manually fetch event data since no foreign key
                        $event           = GocEvents::find($cartItem->item_id); // Assuming Event is the model name
                        $cartItem->event = $event;                              // Add event data to the cart item
                    }
                    return $cartItem;
                });

            // Fetch user addresses
            $allAddress = GocUserAddress::where('u_id', $userId)
                ->orderByDesc('is_delivery_address') // Place the ones with `true` (1) first
                ->orderByDesc('add_id')              // Then sort by `add_id` in descending order
                ->get();
            $deliveryAddress = GocUserAddress::where('u_id', $userId)->where('is_delivery_address', true)->first();

            // Calculate totals for product items and event items separately
            [$totalMrp, $totalOurprice, $itemDeliveryType] = $allProduct->reduce(function ($totals, $item) {
                [$totalMrp, $totalOurprice, $itemDeliveryType] = $totals;

                if ($item->item_type == 'product') {
                    $totalMrp += $item->product->product_mrp * $item->quantity;
                    $totalOurprice += $item->product->our_price * $item->quantity;

                    if ($item->product->product_type == "Simple") {
                        $itemDeliveryType['physcial'] += 1;
                    } else {
                        $itemDeliveryType['virtual'] += 1;
                    }
                } elseif ($item->item_type == 'event') {
                    $totalMrp += $item->event->ticket_price * $item->quantity;
                    $totalOurprice += ($item->event->ticket_price - $item->event->discount_amount) * $item->quantity;
                    $itemDeliveryType['virtual'] += 1;
                }

                return [$totalMrp, $totalOurprice, $itemDeliveryType];
            }, [0, 0, ['physcial' => 0, 'virtual' => 0]]);
            $deliveryType = "";
            // Determine delivery type
            $deliveryType = match (true) {
                $itemDeliveryType['physcial'] > 0 && $itemDeliveryType['virtual'] > 0 => "both",
                $itemDeliveryType['physcial'] > 0 => "only-physical",
                $itemDeliveryType['virtual'] > 0 => "only-virtual",
            };

            $buyNow    = $item_id ? true : false;
            $itemCount = $allProduct->count();
            // Return the view
            return view('frontend.pages.product-checkout', compact('allProduct', 'allAddress', 'totalMrp', 'totalOurprice', 'deliveryAddress', 'buyNow', 'itemCount', 'deliveryType', 'item_id', 'item_type'));
        } else {
            return view('frontend.pages.product-checkout');
        }
    }

    // getCheckoutProducts from session
    public function getCheckoutProducts()
    {
        $productData                 = session()->get('checkout_products', []);
        $couponData                  = session()->get('coupon_data', []);
        $couponApplicableProductData = session()->get('coupon_applicable_products', []);
        $totalCouponDiscount         = session()->get('total_discount', 0);
        $totalOurPrice               = $productData->sum(fn($item) => $item->item_type === 'product' ? $item->product->our_price * $item->quantity : ($item->event->ticket_price - $item->event->discount_amount) * $item->quantity);
        $totalOurPrice               = $totalOurPrice - $totalCouponDiscount;
        return response()->json(['status' => 200, 'message' => 'Product Fetched Successfully', 'productData' => $productData, 'totalOurPrice' => $totalOurPrice, 'couponData' => $couponData, 'couponApplicableProductData' => $couponApplicableProductData, 'totalCouponDiscount' => $totalCouponDiscount]);
    }
    public function order_success()
    {
        return view('frontend.pages.order-success');
    }

    public function updateDeliveryAddress(Request $request)
    {
        GocUserAddress::where('u_id', Auth::user()->u_id)->where('is_delivery_address', true)->update(['is_delivery_address' => false]);
        // Find the address by ID
        $address = GocUserAddress::find($request->address_id);

        if ($address) {
            // Update the address to set it as the delivery address
            $address->is_delivery_address = true;

            // Optionally, set all other addresses' `is_delivery_address` to false
            // GocUserAddress::where('u_id', Auth::user()->u_id)->update(['is_delivery_address' => false]);

            $address->save();

            return response()->json(['success' => true, 'message' => 'Address updated successfully']);
        }

        return response()->json(['success' => false, 'message' => 'Address not found']);
    }
    public function user_add_address_post(Request $goc)
    {
        // dd($goc);
        GocUserAddress::where('u_id', Auth::user()->u_id)->update([
            'is_delivery_address' => false,
        ]);
        if ($goc->primary_address === "on") {
            GocUserAddress::where('u_id', Auth::user()->u_id)->update([
                'set_as_primary' => 'False',
            ]);
        }
        $address = GocUserAddress::create([
            'u_id'                => Auth::user()->u_id,
            'role_id'             => Auth::user()->role_id,
            'module_id'           => Auth::user()->module_id,
            'add_u_name'          => $goc->u_name,
            'add_ph_no'           => $goc->ph_number,
            'add_pincode'         => $goc->pincode,
            'add_locality'        => $goc->locality,
            'add_area_street'     => $goc->areaStreet,
            'add_dtcity'          => $goc->districtCT,
            'add_state'           => $goc->state ?? null,
            'email'               => $goc->email ?? null,
            'is_delivery_address' => true,
            'set_as_primary'      => ($goc->primary_address === "on") ? 'True' : 'False',
            'add_landmark'        => $goc->landMark,
            'add_alt_phone'       => $goc->alt_phone ?? null,
            'add_type'            => $goc->addressType,
            'add_create_date'     => today_date(),
            'add_create_time'     => today_time(),
            'add_update_date'     => today_date(),
            'add_update_time'     => today_time(),
            'add_ip'              => get_client_ip(),
            'add_browser'         => get_client_browser(),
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
        $allAddress = GocUserAddress::where('u_id', auth()->user()->u_id)
            ->orderByDesc('is_delivery_address') // Place the ones with `true` (1) first
            ->orderByDesc('add_id')              // Then sort by `add_id` in descending order
            ->get();
        $allAddressCount = $allAddress->count();

        $allAddressHtml = view('frontend.Partials.display_address', compact('allAddress'))->render();

        if ($address) {
            return response()->json(['status' => 200, 'allAddressHtml' => $allAddressHtml, 'allAddressCount' => $allAddressCount]);
        } else {
            return response()->json(['status' => 400]);
        }
    }

    public function user_update_address_post(Request $goc)
    {
        // dd($goc);
        $addressId = $goc->add_id;
        // Find the address by ID and ensure it belongs to the authenticated user
        $address = GocUserAddress::where('u_id', Auth::user()->u_id)->where('add_id', $addressId)->first();

        if (! $address) {
            return response()->json(['status' => 404, 'message' => 'Address not found']);
        }

        try {
            // Update the address details
            $address->update([
                'add_u_name'      => $goc->u_name,
                'add_ph_no'       => $goc->ph_number,
                'add_pincode'     => $goc->pincode,
                'add_locality'    => $goc->locality,
                'add_area_street' => $goc->areaStreet,
                'add_dtcity'      => $goc->districtCT,
                'add_state'       => $goc->state ?? $address->add_state,
                'email'           => $goc->email ?? $address->email,
                'add_landmark'    => $goc->landMark,
                'add_alt_phone'   => $goc->alt_phone ?? $address->add_alt_phone,
                'add_type'        => $goc->addressType,
                'add_update_date' => today_date(),
                'add_update_time' => today_time(),
                'add_ip'          => get_client_ip(),
                'add_browser'     => get_client_browser(),
            ]);

            // Optionally update the delivery address flag
            if ($goc->is_delivery_address) {
                // Reset all addresses for the user
                GocUserAddress::where('u_id', Auth::user()->u_id)->update(['is_delivery_address' => false]);
                // Set the current address as the delivery address
                $address->update(['is_delivery_address' => true]);
            }
            if ($goc->primary_address === "on") {
                GocUserAddress::where('u_id', Auth::user()->u_id)->update([
                    'set_as_primary' => 'False',
                ]);
                $address->update(['set_as_primary' => 'True']);
            }

            // Log the activity
            GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Address Updated',
                'activity_notes' => ucwords(Auth::user()->name) . " updated the address.",
                'id'             => $address->add_id,
                'id_source'      => 'Address',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            if ($goc->primary_address === "on") {
                return response()->json(['status' => 200, 'message' => 'Address updated successfully', 'updatedAddress' => $address, 'set' => $goc->primary_address]);
            } else {
                return response()->json(['status' => 200, 'message' => 'Address updated successfully', 'updatedAddress' => $address, 'set' => 'off']);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'Error updating address', 'error' => $e->getMessage()]);
        }
    }

    public function search_filter(Request $goc)
    {
        return view('frontend.pages.search-filter');
    }
    public function gst_details_submit_post(Request $goc)
    {
        if (Auth::user()) {
            // dd($goc);
            $add_gst_data = GocCustomerGstDetails::create([
                'u_id'         => Auth::user()->u_id,
                'role_id'      => Auth::user()->role_id,
                'module_id'    => Auth::user()->module_id,
                'gst_number'   => $goc->gstin_number,
                'company_name' => $goc->company_name,
                'date'         => today_date(),
                'time'         => today_time(),
                'ip'           => get_client_ip(),
                'browser'      => get_client_browser(),
            ]);
            $add_history = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'GST Added',
                'activity_notes' => ucwords(Auth::user()->name) . " User created a GST.",
                'id'             => $add_gst_data->gst_id,
                'id_source'      => 'User GST',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            $GSTDetails          = GocCustomerGstDetails::where('u_id', Auth::user()->u_id)->orderBy('gst_id', 'DESC')->get();
            $gstListingHtml      = view('frontend.Partials.gst_listing', compact('GSTDetails'))->render();
            $gstModalListingHtml = view('frontend.Partials.selectgst_modal_partial', compact('GSTDetails'))->render();

            if ($add_gst_data && $add_history) {
                return response()->json(['status' => 200, 'message' => "GSTIN successfully added", 'gstListingHtml' => $gstListingHtml, 'gstModalListingHtml' => $gstModalListingHtml]);
            } else {
                return response()->json(['status' => 400, 'message' => "GSTIN failed to create"]);
            }
        } else {
            return redirect()->to(route('Index'));
        }
    }
    public function gst_details_update(Request $goc)
    {
        if (Auth::user()) {
            $gstId = $goc->gst_id;

            // Find the GST record by gst_id
            $gstData = GocCustomerGstDetails::where('gst_id', $gstId)->where('u_id', Auth::user()->u_id)->first();

            if ($gstData) {
                // Update the GST record
                $gstData->update([
                    'gst_number'   => $goc->gst_number,
                    'company_name' => $goc->company_name,
                    'date'         => today_date(),
                    'time'         => today_time(),
                    'ip'           => get_client_ip(),
                    'browser'      => get_client_browser(),
                ]);

                // Log the update in activity history
                GocActivityLogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'GST Updated',
                    'activity_notes' => ucwords(Auth::user()->name) . " User updated a GST.",
                    'id'             => $gstId,
                    'id_source'      => 'User GST',
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);

                // Fetch updated GST details for rendering
                $GSTDetails          = GocCustomerGstDetails::where('u_id', Auth::user()->u_id)->orderBy('gst_id', 'DESC')->get();
                $gstListingHtml      = view('frontend.Partials.gst_listing', compact('GSTDetails'))->render();
                $gstModalListingHtml = view('frontend.Partials.selectgst_modal_partial', compact('GSTDetails'))->render();

                return response()->json(['status' => 200, 'message' => "GSTIN successfully updated", 'gstListingHtml' => $gstListingHtml, 'gstModalListingHtml' => $gstModalListingHtml]);
            } else {
                return response()->json(['status' => 404, 'message' => "GST record not found"]);
            }
        } else {
            return redirect()->to(route('Index'));
        }
    }
    public function product_homepage()
    {
        $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
        $categories  = ZCategoryConfig::select('z_category_config.*')
            ->leftJoin('goc_product', 'z_category_config.category_id', '=', 'goc_product.category_id')
            ->groupBy('z_category_config.category_id')
            ->havingRaw('COUNT(goc_product.product_id) > ?', [0])
            ->orderByRaw('CONCAT(z_category_config.date, " ", z_category_config.time) DESC')
            ->get()
            ->shuffle()
            ->take(6);
        // dd($categories);
        $allTrending = GocProduct::with(['galleries', 'brand'])
            ->whereRaw(
                'STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") <= ?',
                [$nowDateTime->format('Y-m-d H:i:s')]
            )
            ->orderByRaw('CONCAT(create_date, " ", create_time) DESC')
            ->get()
            ->shuffle();

        $trendingProduct          = $allTrending->take(4);
        $secondaryTrendingProduct = $allTrending->slice(4, 3);
        // dd($trendingProduct);
        return view('frontend.pages.product-homepage', compact('categories', 'trendingProduct', 'secondaryTrendingProduct'));
    }
    public function all_product()
    {
        // $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());

        // $productsQuery = GocProduct::with(['galleries'])
        //     ->whereRaw(
        //         'STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") <= ?',
        //         [$nowDateTime->format('Y-m-d H:i:s')]
        //     )
        //     ->orderByRaw('CONCAT(create_date, " ", create_time) DESC');

        // $user = Auth::user();

        // if ($user) {
        //     $products = $productsQuery->with(['wishlist', 'cart'])->paginate(9);
        // } else {
        //     $cartSession = session()->get('cart', []);
        //     $products    = $productsQuery->get()->map(function ($product) use ($cartSession) {
        //         $key = "{$product->product_id}_product";

        //         $productArray = $product->toArray();

        //         $productArray['wishlist'] = [];
        //         $productArray['cart']     = isset($cartSession[$key])
        //         ? [(object) $cartSession[$key]]
        //         : [];

        //         return $productArray;
        //     });

        //     $currentPage = request()->get('page', 1);
        //     $products    = $products->forPage($currentPage, 9);
        // }

        // $totalProduct = $products instanceof \Illuminate\Support\Collection  ? $products->count() : $products->total();
        // $currentPage  = $products instanceof \Illuminate\Support\Collection  ? request('page', 1) : $products->currentPage();
        // $allProduct   = $products;
        // return view('frontend.pages.all-product', compact('allProduct', 'currentPage', 'totalProduct'));

        $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());

        $productsQuery = GocProduct::with(['galleries'])
            ->whereRaw(
                'STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") <= ?',
                [$nowDateTime->format('Y-m-d H:i:s')]
            )->whereNot('product_mrp', null)->whereNot('our_price', null)->whereNot('product_status', 'Unpublished')
            ->orderByRaw('CONCAT(create_date, " ", create_time) DESC');

        $user = Auth::user();

        if ($user) {
            // Authenticated users: use Eloquent pagination
            $products     = $productsQuery->with(['wishlist', 'cart'])->paginate(9);
            $totalProduct = $products->total();
            $currentPage  = $products->currentPage();
            $allProduct   = $products;
        } else {
            // For unauthenticated users, manually attach session cart data
            $cartSession        = session()->get('cart', []);
            $productsCollection = $productsQuery->get()->map(function ($product) use ($cartSession) {
                $key               = "{$product->product_id}_product"; // Construct the key
                $product->wishlist = [];                               // Empty wishlist for unauthenticated users
                $product->cart     = isset($cartSession[$key]) ? [(object) $cartSession[$key]] : [];

                return $product; // Already an object, no need to cast
            });

            // Manual Pagination Fix
            $currentPage  = request()->get('page', 1);
            $perPage      = 9;
            $totalProduct = $productsCollection->count();
            $allProduct   = new LengthAwarePaginator(
                $productsCollection->forPage($currentPage, $perPage),
                $totalProduct,
                $perPage,
                $currentPage,
                ['path' => request()->url(), 'query' => request()->query()]
            );
        }

        $categories = ZCategoryConfig::select('z_category_config.*')
            ->leftJoin('goc_product', 'z_category_config.category_id', '=', 'goc_product.category_id')
            ->groupBy('z_category_config.category_id')
            ->havingRaw('COUNT(goc_product.product_id) > ?', [0])
            ->orderByRaw('CONCAT(z_category_config.date, " ", z_category_config.time) DESC')
            ->get();
        $intervention = ZInterventionConfig::whereRaw('STR_TO_DATE(intervention_publish_date, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->orderBy('intervention_id', 'DESC')->get();
        // dd($intervention);
        // Return view with proper pagination
        return view('frontend.pages.all-product', compact('totalProduct', 'currentPage', 'allProduct', 'categories', 'intervention'));
    }

    public function product_related_intervention($id)
    {
        // dd($id);
        $id = Crypt::decryptString($id);
        // dd($id);
        $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
        $products    = GocProduct::whereRaw('FIND_IN_SET(?, intervention_id)', [$id])->whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->with(['galleries', 'cart'])->orderByRaw('CONCAT(create_date, " ", create_time) DESC');
        $user        = Auth::user();
        // Check if user is logged in and attach wishlist if available
        if ($user) {
            // Eager load the wishlist relationship for the logged-in user
            $products->with('wishlist');
        }
        $totalProduct = $products->count();
        $allProduct   = $products->paginate(9);
        $currentPage  = $allProduct->currentPage();
        // dd($allProduct);
        // return response()->json($allProduct);
        return view('frontend.pages.all-product', compact('allProduct', 'currentPage', 'totalProduct'));
    }
    public function all_product_search_filter(Request $goc)
    {
        $sortParam = $goc->sortParam;
        $products  = GocProduct::with(['galleries', 'cart']); // Initialize the query for products

        if (! isset($sortParam) || $sortParam == "" || $sortParam == "latestfirst") {
            $products->orderByRaw('CONCAT(create_date, " ", create_time) DESC');
        } elseif ($sortParam == "oldestfirst") {
            $products->orderByRaw('CONCAT(create_date, " ", create_time) ASC');
        } elseif ($sortParam == "hightolow") {
            $products->orderByRaw('CAST(our_price AS UNSIGNED) DESC');
        } elseif ($sortParam == "lowtohigh") {
            $products->orderByRaw('CAST(our_price AS UNSIGNED) ASC');
        }

        $user = Auth::user();

        // Check if user is logged in and attach wishlist if available
        if ($user) {
            // Eager load the wishlist relationship for the logged-in user
            $products->with('wishlist');
        }

        $totalProduct = $products->count();
        $allProduct   = $products->paginate(9);
        $currentPage  = $allProduct->currentPage();
        // dd($allProduct);
        // return response()->json($allProduct);
        return view('frontend.pages.all-product', compact('allProduct', 'currentPage', 'totalProduct', 'sortParam'));
    }
    public function all_category()
    {
        $allCategory = ZCategoryConfig::all();
        return response()->json($allCategory);
    }
    public function all_intervention()
    {
        $pIntervention = ZInterventionConfig::all();
        return response()->json($pIntervention);
    }
    public function all_prod_images()
    {
        $pImages = GocProductGallery::all();
        return response()->json($pImages);
    }
    public function prod_images_id($id)
    {
        $pImage = GocProductGallery::where("product_id", $id)->first();
        return response()->json($pImage);
    }
    public function single_product_images($id)
    {
        $images = GocProductGallery::where("product_id", $id)->get();
        return response()->json($images);
    }
    public function single_product($product_key = "")
    {
        $product = GocProduct::join('z_brand_config', 'goc_product.brand_id', '=', 'z_brand_config.brand_id')->where('product_key', $product_key)->first();
        return response()->json($product);
    }
    public function single_product_bullets($product_id)
    {
        $data = GocProductBullets::where("product_id", $product_id)->get();
        return response()->json($data);
    }
    public function single_product_badge($id)
    {
        $data = ZBadgeConfig::whereIN("badge_id", explode(",", $id))->get();
        return $data;
    }
    public function single_product_intervention($id)
    {
        $data = ZinterventionConfig::whereIN("intervention_id", explode(",", $id))->get();
        return $data;
    }
    public function product_category($id)
    {
        $pCategory     = ZCategoryConfig::all();
        $pIntervention = ZInterventionConfig::all();
        $data          = GocProduct::where("category_id", $id)->paginate(9);
        // dd($data);
        // dd(Auth::user());
        $userId           = Auth::user()->u_id;
        $wishlistProducts = GocWishList::where('u_id', $userId)->pluck('product_id')->toArray();
        return view('frontend.pages.product-category', compact('data', 'pCategory', 'pIntervention', 'wishlistProducts'));
    }
    public function product_intervention($id)
    {
        $pCategory     = ZCategoryConfig::all();
        $pIntervention = ZInterventionConfig::all();
        $data          = GocProduct::where("intervention_id", $id)->paginate(9);
        // dd($data);
        return view('frontend.pages.product-intervention', compact('data', 'pCategory', 'pIntervention'));
    }
    public function my_profile(string $tab = "")
    {
        if (Auth::check()) {
            if ($tab) {
                $userId           = Auth::user()->u_id;
                $wishlistProducts = GocWishList::where('u_id', $userId)->pluck('product_id')->toArray();
                return view('frontend.pages.my-profile', compact('tab', 'wishlistProducts'));
            } else {
                $userId           = Auth::user()->u_id;
                $wishlistProducts = GocWishList::where('u_id', $userId)->pluck('product_id')->toArray();
                return view('frontend.pages.my-profile', compact('wishlistProducts'));
            }
        } else {
            return redirect('/login');
        }
    }
    public function add_to_wishlist($id)
    {
        // dd($id);
        $rid             = $id;
        $update_wishlist = GocWishList::create([
            'u_id'       => Auth::user()->u_id,
            'role_id'    => Auth::user()->role_id,
            'module_id'  => Auth::user()->module_id,
            'product_id' => $rid,
            'date'       => today_date(),
            'time'       => today_time(),
            'ip'         => get_client_ip(),
            'browser'    => get_client_browser(),
        ]);
        return response()->json([
            'status'  => 200,
            'message' => "Successfully Added",
        ]);
    }
    public function remove_from_wishlist($id)
    {
        $rid             = $id;
        $user_id         = Auth::user()->u_id;
        $update_wishlist = GocWishList::where('u_id', $user_id)->where('product_id', $rid)->delete();
        return response()->json([
            'status'  => 200,
            'message' => "Successfully Removed",
        ]);
    }
    public function updateData()
    {
        // $update = GocBlog::all();
        // foreach ($update as $data) {
        //     $update = GocBlog::where('blog_id', $data->blog_id)->update([
        //         'blog_author_id' => '1',
        //         'blogs_update_date' => $data['date'],
        //         'blogs_update_time' => $data['time']
        //     ]);
        // }
        $update = GocBlog::all();
        foreach ($update as $data) {
            $update = GocBlog::where('blog_id', $data->blog_id)->update([
                'blogs_publish_dt' => null,
                'blog_status'      => 'draft',
            ]);
        }
    }
    public function user_Form()
    {
        return view('frontend.pages.user-form');
    }
    public function check_name_slug(Request $goc)
    {
        // dd($goc);
        $slug         = $goc->input('slug');
        $existingSlug = GocJoinCommunityUsers::where('user_slug', $slug)->exists();
        return response()->json(['exists' => $existingSlug]);
    }
    public function check_email_form(Request $goc)
    {
        $email         = $goc->input('email');
        $existingEmail = GocJoinCommunityUsers::where('user_email', $email)->exists();
        // dd($existingEmail);
        return response()->json(['isValid' => $existingEmail]);
    }
    public function get_User_Reg_Data(Request $goc)
    {
        // dd($goc);
        $userInfo = GocJoinCommunityUsers::where('user_id', $goc->id)->get();
        return $userInfo;
    }
    public function updateAuthorId()
    {
        $update = Gocshort::all();
        foreach ($update as $data) {
            $update = Gocshort::where('shorts_id', $data->shorts_id)->update([
                'author_id' => '1',
            ]);
        }
    }
    public function about_us()
    {
        return view('frontend.pages.aboutus');
    }
    public function get_image_description(Request $goc)
    {
        // dd($goc);
        $ImgDesc = GocListsGallery::where('gallery_id', $goc->id)->get();
        // dd($ImgDesc);
        return $ImgDesc;
    }
    public function updateTime()
    {
        $update = GocBlog::where('blog_status', 'publish')->get();
        foreach ($update as $data) {
            $date            = $data->blogs_update_date;
            $time            = $data->blogs_update_time;
            $timeComponents  = explode(':', $time);
            $hour            = $timeComponents[0];
            $minute          = $timeComponents[1];
            $dateWithoutTime = \DateTime::createFromFormat(
                'Y-m-d',
                $date,
            )->format('d M Y');
            $update = GocBlog::where('blog_id', $data->blog_id)->update([
                'blogs_publish_dt' => $dateWithoutTime . ' ' . $hour . ':' . $minute,
            ]);
        }
        // $publishDate = $dateWithoutTime.' '.$hour.':'.$minute;
        //     dd($publishDate);
        // dd($update[0]->blogs_update_time);
    }
    public function homepage_all_author()
    {
        $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
        $all_author  = DB::table(function ($query) use ($nowDateTime) {
            $query->select('blog_author_id as author_id')
                ->distinct()
                ->from('goc_blogs')
                ->whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->whereNotIn('review', ['Rejected', 'No update'])
                ->where('blog_visibility', '<>', 'Hide')

                ->union(
                    GocResource::select('res_contributor as author_id')
                        ->distinct()
                        ->where('res_status', 'published')
                        ->whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                );
        }, 'authors')
            ->groupBy('author_id')
            ->orderBy('author_id', 'DESC')
            ->paginate(20);
        return view('frontend.pages.all-author', compact('all_author'));
    }
    public function single_author($aid)
    {
        $nowDateTime      = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
        $author_details   = UserProfile::where('user_id', Crypt::decryptString($aid))->first();
        $interestedShorts = Gocshort::whereRaw('STR_TO_DATE(shorts_publish_dt, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('shots_visibility', '<>', 'Hide')
            ->orderBy('shorts_id', 'DESC')->take(4)->get();
        $blog = GocBlog::whereRaw(
            'STR_TO_DATE(CONCAT(date, " ", time), "%Y-%m-%d %H:%i:%s") <= ?',
            [$nowDateTime->format('Y-m-d H:i:s')]
        )
            ->where('blog_author_id', Crypt::decryptString($aid))
            ->whereNotIn('review', ['Rejected', 'No update'])
            ->where('blog_visibility', '<>', 'Hide')
            ->where('blog_status', '<>', 'draft')
            ->orderBy('blog_id', 'DESC')
            ->paginate(3);
        $authorId = Crypt::decryptString($aid);

        $collectionBlog = GocBlog::select('blog_author_id', 'blog_name', 'blog_slug', 'blog_description', 'blog_thumbnail', 'blogs_publish_dt')
            ->whereRaw(
                'STR_TO_DATE(CONCAT(date, " ", time), "%Y-%m-%d %H:%i:%s") <= ?',
                [$nowDateTime->format('Y-m-d H:i:s')]
            )
            ->where('blog_author_id', '<>', $authorId)
            ->whereNotIn('review', ['Rejected', 'No update'])
            ->where('blog_visibility', '<>', 'Hide')
            ->where('blog_status', '<>', 'draft')
            ->groupBy('blog_author_id')
            ->take(3)
            ->get();
        return view('frontend.pages.author-details', compact('author_details', 'interestedShorts', 'blog', 'collectionBlog'));
    }
    public function homepage_artical(Request $goc)
    {
        // dd($goc->sortOption);
        $sortOrder = "DESC";
        if ($goc->sortOption === "oldestFirst") {
            $sortOrder = "ASC";
        } elseif ($goc->sortOption === "latestFirst") {
            $sortOrder = "DESC";
        }
        // $sortOrder = ($goc->sortOption && $goc->sortOption == "oldestFirst") ? "ASC" : "DESC";
        // $sortOrder = ($goc->sortOption && $goc->sortOption == "latestFirst") ? "DESC" : "ASC";

        $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
        $allPost     = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
            ->whereNotIn('review', ['Rejected', 'No update'])
            ->where('blog_visibility', '<>', 'Hide')
            ->orderBy('blog_id', $sortOrder)
            ->paginate(9);
        // dd($allPost);
        // $collectionListcles = Goclist::whereRaw('STR_TO_DATE(list_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
        //     ->where('list_visibility', '<>', 'Hide')
        //     ->orderBy('list_id', 'DESC')
        //     ->get()
        //     ->take(2);
        // $interestedShorts = Gocshort::whereRaw('STR_TO_DATE(shorts_publish_dt, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('shots_visibility', '<>', 'Hide')
        //     ->orderBy('shorts_id', 'DESC')->take(4)->get();
        // return view('frontend.pages.artical', compact('allPost', 'collectionListcles', 'interestedShorts', 'sortOrder'));
        return view('frontend.pages.artical', compact('allPost', 'sortOrder'));
    }
    public function homepage_searchresult()
    {
        return view('frontend.pages.searchresult');
    }
    public function homepage_contact()
    {
        return view('frontend.pages.contact');
    }
    public function homepage_privacy()
    {
        return view('frontend.pages.privacy');
    }
    public function homepage_termconditions()
    {
        return view('frontend.pages.termconditions');
    }

    public function homepage_shorts()
    {
        $formattedNow = Carbon::createFromFormat('d M Y H:i', now_date_and_time())->format('Y-m-d H:i:s');

        $commonShortsQuery = Gocshort::whereRaw('STR_TO_DATE(shorts_publish_dt, "%d %b %Y %H:%i") <= ?', [$formattedNow])
            ->where('shots_visibility', '<>', 'Hide');

        $shots       = (clone $commonShortsQuery)->orderByDesc('shorts_id')->paginate(18);
        $currentPage = $shots->currentPage();
        $allShorts   = (clone $commonShortsQuery)->count();

        $collectionBlog = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt, "%d %b %Y %H:%i") <= ?', [$formattedNow])
            ->whereNotIn('review', ['Rejected', 'No update'])
            ->where('blog_visibility', '<>', 'Hide')
            ->orderByDesc('blog_id')
            ->take(3)
            ->get();

        $collectionInfo = GocInfoGraphics::whereRaw('STR_TO_DATE(info_publish_dt, "%d %b %Y %H:%i") <= ?', [$formattedNow])
            ->where('info_visibility', '<>', 'Hide')
            ->get()
            ->shuffle()
            ->take(5);

        $collectionListcles = Goclist::whereRaw('STR_TO_DATE(list_publish_dt, "%d %b %Y %H:%i") <= ?', [$formattedNow])
            ->where('list_visibility', '<>', 'Hide')
            ->orderByDesc('list_id')->with('images')
            ->take(2)
            ->get();
        $breakingNews = GocBreakingNews::inRandomOrder()->take(1)->get();
        return view('frontend.pages.shorts', compact(
            'shots',
            'currentPage',
            'allShorts',
            'collectionBlog',
            'collectionInfo',
            'collectionListcles',
            'breakingNews'
        ));
    }

    public function shorts_search_filter(Request $goc)
    {
        // dd($goc);
        $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
        $sortOrder = ($goc->sortOrder && $goc->sortOrder == "oldestFirst") ? "ASC" : "DESC";
        if (! empty($goc->searchText)) {
            $variable = "search";
            // dd("only text phase");
            $textInput      = $goc->searchText;
            $nowDateTime    = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
            $textInput1     = ucwords(strtolower(str_replace(' ', '', $goc->searchText)));
            $shotsRes       = Gocshort::whereRaw('LOWER(REPLACE(shorts_description," ","")) LIKE ?', ['%' . $textInput1 . '%'])->whereRaw('STR_TO_DATE(shorts_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('shots_visibility', '<>', 'Hide')->orderBy('shorts_id', $sortOrder);
            $allPostCount = $shotsRes->count();
            $shots          = $shotsRes->paginate(18);
            $currentPage    = $shots->currentPage();
            $breakingNews = GocBreakingNews::inRandomOrder()->take(1)->get();
            // dd($shotsRes->count());
            $allShorts      = $allPostCount;
            if ($goc->ajax()) {
                $resHtml        = view('frontend.Partials.shorts', compact('shots'))->render();
                $paginationHtml = view('frontend.Partials.shorts_pagination', compact('shots'))->render();
                return response()->json([
                    'shots'       => $resHtml,
                    'pagination'  => $paginationHtml,
                    'allShorts'   => $allShorts,
                    'currentPage' => $currentPage,
                    'sortOrder'   => $sortOrder,
                    'allPostCount' => $allPostCount,
                ]);
            }
            return view('frontend.pages.shorts', compact('shots', 'allShorts', 'currentPage', 'textInput', 'variable', 'sortOrder', 'allPostCount', 'breakingNews'));
        } else {
            return redirect()->route('homepage_shorts');
        }
    }
    public function short_details_internal($short_id)
    {
        $short_id = Crypt::decryptString($short_id);
        $short    = Gocshort::where('shorts_id', $short_id)->first();
        return view('frontend.pages.shorts_details', compact('short'));
    }
    public function listicle_details_internal($listicle_id)
    {
        $listicle_id    = Crypt::decryptString($listicle_id);
        $listicle       = GocList::where('list_id', $listicle_id)->first();
        $listicle_image = GocListsGallery::where('list_id', $listicle_id)->first();
        return view('frontend.pages.listicle_details', compact('listicle', 'listicle_image'));
    }
    public function infographics_details_internal($infographics_id)
    {
        $infographics_id = Crypt::decryptString($infographics_id);
        $infographics    = GocInfoGraphics::where('info_id', $infographics_id)->first();
        return view('frontend.pages.infographics_details', compact('infographics'));
    }
    public function infographics_search_filter(Request $goc)
    {
        $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
        // dd($goc);
        $sortOrder = ($goc->sortOrder && $goc->sortOrder == "oldestFirst") ? "ASC" : "DESC";
        $sortOrder = ($goc->sortOrder && $goc->sortOrder == "oldestFirst") ? "ASC" : "DESC";
        // if (! empty($goc->searchText) && (! empty($goc->dateRange) && $goc->dateRange != "Select a Date")) {
        //     $variable   = "search";
        //     $textInput  = $goc->searchText;
        //     $textInput1 = ucwords(strtolower(str_replace(' ', '', $goc->searchText)));
        //     $inputDate  = $goc->dateRange;
        //     $dates      = explode(' to ', $goc->dateRange);
        //     if (count($dates) === 2) {
        //         $fromDate = Carbon::createFromFormat('d-m-Y', trim($dates[0]));
        //         $toDate   = Carbon::createFromFormat('d-m-Y', trim($dates[1]));
        //     } else {
        //         $fromDate = Carbon::createFromFormat('d-m-Y', trim($inputDate));
        //         $toDate   = Carbon::createFromFormat('d-m-Y', trim($inputDate));
        //     }
        //     $fromDateFormatted = $fromDate->format('Y-m-d');
        //     $toDateFormatted   = $toDate->format('Y-m-d');
        //     $allInfo           = GocInfoGraphics::whereRaw('STR_TO_DATE(info_publish_dt , "%d %b %Y") BETWEEN ? AND ?', [$fromDateFormatted, $toDateFormatted])->whereRaw('LOWER(REPLACE(info_description," ","")) LIKE ?', ['%' . $textInput1 . '%'])->where('info_visibility', '<>', 'Hide')->orderBy('info_id', $sortOrder)->paginate(12);
        //     $currentPage       = $allInfo->currentPage();
        //     $allInfoCount      = GocInfoGraphics::whereRaw('STR_TO_DATE(info_publish_dt , "%d %b %Y") BETWEEN ? AND ?', [$fromDateFormatted, $toDateFormatted])->whereRaw('LOWER(REPLACE(info_description," ","")) LIKE ?', ['%' . $textInput1 . '%'])->where('info_visibility', '<>', 'Hide')->orderBy('info_id', 'DESC')->count();
        //     $interestedShorts  = Gocshort::whereRaw('STR_TO_DATE(shorts_publish_dt, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('shots_visibility', '<>', 'Hide')
        //         ->orderBy('shorts_id', 'DESC')->take(4)->get();
        //     $collectionBlog = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
        //         ->whereNotIn('review', ['Rejected', 'No update'])
        //         ->where('blog_visibility', '<>', 'Hide')
        //         ->orderBy('blog_id', 'DESC')
        //         ->take(3)
        //         ->get();
        //     $collectionListcles = Goclist::whereRaw('STR_TO_DATE(list_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
        //         ->where('list_visibility', '<>', 'Hide')
        //         ->get()
        //         ->shuffle()
        //         ->take(5);

        //     if ($goc->ajax()) {
        //         $resHtml        = view('frontend.Partials.infographics', compact('allInfo'))->render();
        //         $paginationHtml = view('frontend.Partials.infographics_pagination', compact('allInfo'))->render();
        //         return response()->json([
        //             'allInfo'      => $resHtml,
        //             'pagination'   => $paginationHtml,
        //             'allInfoCount' => $allInfoCount,
        //             'currentPage'  => $currentPage,
        //             'sortOrder'    => $sortOrder,
        //         ]);
        //     }
        //     return view('frontend.pages.infographics', compact('allInfo', 'interestedShorts', 'currentPage', 'allInfoCount', 'textInput', 'inputDate', 'variable', 'sortOrder', 'collectionBlog', 'collectionListcles'));
        // } elseif (! empty($goc->searchText) && ($goc->dateRange == "Select a Date")) {
        //     $variable         = "search";
        //     $textInput        = $goc->searchText;
        //     $textInput1       = ucwords(strtolower(str_replace(' ', '', $goc->searchText)));
        //     $allInfo          = GocInfoGraphics::whereRaw('LOWER(REPLACE(info_description," ","")) LIKE ?', ['%' . $textInput1 . '%'])->whereRaw('STR_TO_DATE(info_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('info_visibility', '<>', 'Hide')->orderBy('info_id', $sortOrder)->paginate(12);
        //     $currentPage      = $allInfo->currentPage();
        //     $allInfoCount     = GocInfoGraphics::whereRaw('LOWER(REPLACE(info_description," ","")) LIKE ?', ['%' . $textInput1 . '%'])->whereRaw('STR_TO_DATE(info_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('info_visibility', '<>', 'Hide')->orderBy('info_id', 'DESC')->count();
        //     $interestedShorts = Gocshort::whereRaw('STR_TO_DATE(shorts_publish_dt, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('shots_visibility', '<>', 'Hide')
        //         ->orderBy('shorts_id', 'DESC')->take(4)->get();
        //     $collectionBlog = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
        //         ->whereNotIn('review', ['Rejected', 'No update'])
        //         ->where('blog_visibility', '<>', 'Hide')
        //         ->orderBy('blog_id', 'DESC')
        //         ->take(3)
        //         ->get();
        //     $collectionListcles = Goclist::whereRaw('STR_TO_DATE(list_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
        //         ->where('list_visibility', '<>', 'Hide')
        //         ->get()
        //         ->shuffle()
        //         ->take(5);
        //     if ($goc->ajax()) {
        //         $resHtml        = view('frontend.Partials.infographics', compact('allInfo'))->render();
        //         $paginationHtml = view('frontend.Partials.infographics_pagination', compact('allInfo'))->render();
        //         return response()->json([
        //             'allInfo'      => $resHtml,
        //             'pagination'   => $paginationHtml,
        //             'allInfoCount' => $allInfoCount,
        //             'currentPage'  => $currentPage,
        //             'sortOrder'    => $sortOrder,
        //         ]);
        //     }
        //     return view('frontend.pages.infographics', compact('allInfo', 'interestedShorts', 'currentPage', 'allInfoCount', 'textInput', 'sortOrder', 'variable', 'collectionBlog', 'collectionListcles'));
        // } elseif (empty($goc->searchText) && (($goc->dateRange != "Select a Date") && (! empty($goc->dateRange)))) {
        //     $variable  = "search";
        //     $inputDate = $goc->dateRange;
        //     $dates     = explode(' to ', $goc->dateRange);
        //     if (count($dates) === 2) {
        //         $fromDate = Carbon::createFromFormat('d-m-Y', trim($dates[0]));
        //         $toDate   = Carbon::createFromFormat('d-m-Y', trim($dates[1]));
        //     } else {
        //         $fromDate = Carbon::createFromFormat('d-m-Y', trim($inputDate));
        //         $toDate   = Carbon::createFromFormat('d-m-Y', trim($inputDate));
        //     }
        //     // dd($fromDate);
        //     $fromDateFormatted = $fromDate->format('Y-m-d');
        //     $toDateFormatted   = $toDate->format('Y-m-d');
        //     $allInfo           = GocInfoGraphics::whereRaw('STR_TO_DATE(info_publish_dt , "%d %b %Y") BETWEEN ? AND ?', [$fromDateFormatted, $toDateFormatted])->where('info_visibility', '<>', 'Hide')->orderBy('info_id', $sortOrder)->paginate(12);
        //     $currentPage       = $allInfo->currentPage();
        //     $allInfoCount      = GocInfoGraphics::whereRaw('STR_TO_DATE(info_publish_dt , "%d %b %Y") BETWEEN ? AND ?', [$fromDateFormatted, $toDateFormatted])->where('info_visibility', '<>', 'Hide')->orderBy('info_id', 'DESC')->count();
        //     $interestedShorts  = Gocshort::whereRaw('STR_TO_DATE(shorts_publish_dt, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('shots_visibility', '<>', 'Hide')
        //         ->orderBy('shorts_id', 'DESC')->take(4)->get();
        //     $collectionBlog = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
        //         ->whereNotIn('review', ['Rejected', 'No update'])
        //         ->where('blog_visibility', '<>', 'Hide')
        //         ->orderBy('blog_id', 'DESC')
        //         ->take(3)
        //         ->get();
        //     $collectionListcles = Goclist::whereRaw('STR_TO_DATE(list_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
        //         ->where('list_visibility', '<>', 'Hide')
        //         ->get()
        //         ->shuffle()
        //         ->take(5);
        //     if ($goc->ajax()) {
        //         $resHtml        = view('frontend.Partials.infographics', compact('allInfo'))->render();
        //         $paginationHtml = view('frontend.Partials.infographics_pagination', compact('allInfo'))->render();
        //         return response()->json([
        //             'allInfo'      => $resHtml,
        //             'pagination'   => $paginationHtml,
        //             'allInfoCount' => $allInfoCount,
        //             'currentPage'  => $currentPage,
        //             'sortOrder'    => $sortOrder,
        //         ]);
        //     }
        //     return view('frontend.pages.infographics', compact('allInfo', 'interestedShorts', 'currentPage', 'allInfoCount', 'inputDate', 'variable', 'collectionBlog', 'collectionListcles', 'sortOrder'));
        // } else {
        //     $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
        //     $allInfo     = GocInfoGraphics::whereRaw('STR_TO_DATE(info_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
        //         ->orderBy('info_id', $sortOrder)->where('info_visibility', '<>', 'Hide')->paginate(12);
        //     $currentPage  = $allInfo->currentPage();
        //     $allInfoCount = GocInfoGraphics::whereRaw('STR_TO_DATE(info_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
        //         ->orderBy('info_id', 'DESC')->where('info_visibility', '<>', 'Hide')->count();
        //     $interestedShorts = Gocshort::whereRaw('STR_TO_DATE(shorts_publish_dt, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('shots_visibility', '<>', 'Hide')
        //         ->orderBy('shorts_id', 'DESC')->take(4)->get();
        //     $collectionBlog = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
        //         ->whereNotIn('review', ['Rejected', 'No update'])
        //         ->where('blog_visibility', '<>', 'Hide')
        //         ->orderBy('blog_id', 'DESC')
        //         ->take(3)
        //         ->get();
        //     $collectionListcles = Goclist::whereRaw('STR_TO_DATE(list_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
        //         ->where('list_visibility', '<>', 'Hide')
        //         ->get()
        //         ->shuffle()
        //         ->take(5);
        //     return view('frontend.pages.infographics', compact('allInfo', 'interestedShorts', 'interestedShorts', 'allInfoCount', 'collectionBlog', 'collectionListcles', 'currentPage', 'sortOrder'));
        // }

        // new search code start
        if (!empty($goc->searchText)) {
            $variable   = "search";
            $textInput  = $goc->searchText;
            $textInput1 = ucwords(strtolower(str_replace(' ', '', $goc->searchText)));
            $allInfo    = GocInfoGraphics::whereRaw('LOWER(REPLACE(info_description," ","")) LIKE ?', ['%' . $textInput1 . '%'])
                ->whereRaw('STR_TO_DATE(info_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->where('info_visibility', '<>', 'Hide')
                ->orderBy('info_id', $sortOrder)
                ->paginate(12);
            $currentPage = $allInfo->currentPage();
            $allInfoCount = GocInfoGraphics::whereRaw('LOWER(REPLACE(info_description," ","")) LIKE ?', ['%' . $textInput1 . '%'])
                ->whereRaw('STR_TO_DATE(info_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->where('info_visibility', '<>', 'Hide')
                ->orderBy('info_id', 'DESC')
                ->count();
            if ($goc->ajax()) {
                $resHtml        = view('frontend.Partials.infographics', compact('allInfo'))->render();
                $paginationHtml = view('frontend.Partials.infographics_pagination', compact('allInfo'))->render();
                return response()->json([
                    'allInfo'      => $resHtml,
                    'pagination'   => $paginationHtml,
                    'allInfoCount' => $allInfoCount,
                    'currentPage'  => $currentPage,
                    'sortOrder'    => $sortOrder,
                ]);
            }
            return view('frontend.pages.infographics', compact(
                'allInfo',
                'currentPage',
                'allInfoCount',
                'textInput',
                'variable',
                'sortOrder'
            ));
        } else {
            return redirect()->route('info_graphics');
        }
        // new search code end
    }
    // public function resources_search_filter(Request $request)
    // {
    //     $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());

    //     $textInput = $request->searchText;
    //     $inputDate = $request->dateRange;
    //     $variable = "search";

    //     $query = GocResource::query()
    //         ->where('res_visibility', '<>', 'Hide')
    //         ->whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')]);

    //     if (!empty($textInput)) {
    //         $textInput1 = ucwords(strtolower(str_replace(' ', '', $textInput)));
    //         $query->whereRaw('LOWER(REPLACE(res_title," ","")) LIKE ?', ['%' . $textInput1 . '%']);
    //     }

    //     if (!empty($inputDate) && $inputDate != "Select a Date") {
    //         $dates = explode(' to ', $inputDate);
    //         try {
    //             if (count($dates) === 2) {
    //                 $fromDate = Carbon::createFromFormat('d-m-Y', trim($dates[0]))->format('Y-m-d');
    //                 $toDate = Carbon::createFromFormat('d-m-Y', trim($dates[1]))->format('Y-m-d');
    //             } else {
    //                 $fromDate = Carbon::createFromFormat('d-m-Y', trim($inputDate))->format('Y-m-d');
    //                 $toDate = $fromDate;
    //             }
    //             $query->whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y") BETWEEN ? AND ?', [$fromDate, $toDate]);
    //         } catch (\Exception $e) {
    //             return response()->json(['error' => 'Invalid date format'], 400);
    //         }
    //     }

    //     $resourceData = $query->orderBy('res_id', 'DESC')->paginate(30);
    //     $AllresourceCount = $query->count();
    //     $currentPage = $resourceData->currentPage();
    //     $interestedShorts = Gocshort::whereRaw('STR_TO_DATE(shorts_publish_dt, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
    //         ->where('shots_visibility', '<>', 'Hide')
    //         ->pluck('shorts_id')->shuffle()->take(4)->toArray();
    //     $collectionBlog = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
    //          ->whereNotIn('review', ['Rejected', 'No update'])
    //         ->where('blog_visibility', '<>', 'Hide')
    //         ->get()
    //         ->shuffle()
    //         ->take(5);
    //     $collectionInfo = GocInfoGraphics::whereRaw('STR_TO_DATE(info_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
    //         ->where('info_visibility', '<>', 'Hide')
    //         ->get()
    //         ->shuffle()
    //         ->take(5);
    //     if ($request->ajax()) {
    //         $resHtml = view('frontend.Partials.partial_downloadable', compact('resourceData'))->render();
    //         $paginationHtml = view('frontend.Partials.partial_downloadable_paginatior', compact('resourceData'))->render();
    //         return response()->json([
    //             'resourceData' => $resHtml,
    //             'pagination' => $paginationHtml,
    //             'AllresourceCount' => $AllresourceCount,
    //             'currentPage' => $resourceData->currentPage()
    //         ]);
    //     }

    //     return view('frontend.pages.downloadables', compact('resourceData', 'AllresourceCount', 'interestedShorts', 'textInput', 'inputDate', 'variable', 'currentPage','collectionBlog', 'collectionInfo'));
    // }
    public function resources_search_filter(Request $request)
    {
        // dd($request);
        $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());

        if (! empty($request->searchText) && (! empty($request->dateRange) && $request->dateRange != "Select a Date Range")) {
            $variable   = "search";
            $textInput  = $request->searchText;
            $textInput1 = ucwords(strtolower(str_replace(' ', '', $request->searchText)));
            $inputDate  = $request->dateRange;
            $dates      = explode(' to ', $request->dateRange);
            if (count($dates) === 2) {
                $fromDate = Carbon::createFromFormat('d-m-Y', trim($dates[0]));
                $toDate   = Carbon::createFromFormat('d-m-Y', trim($dates[1]));
            } else {
                $fromDate = Carbon::createFromFormat('d-m-Y', trim($inputDate));
                $toDate   = Carbon::createFromFormat('d-m-Y', trim($inputDate));
            }
            // $fromDateFormatted = $fromDate->format('Y-m-d');
            // $toDateFormatted   = $toDate->format('Y-m-d');
            $fromDateFormatted = $fromDate->format('d M Y H:i');
            $toDateFormatted   = $toDate->format('d M Y H:i');
            $resCategory       = ZResourceCategoryConfig::orderByRaw('CONCAT(date, " ",time) DESC')->get();
            $resourceData      = GocResource::where('res_visibility', '<>', 'Hide')
                ->whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") BETWEEN ? AND ?', [$fromDateFormatted, $toDateFormatted])
                ->whereRaw('LOWER(REPLACE(res_title," ","")) LIKE ?', ['%' . $textInput1 . '%'])
                ->orderBy('res_id', 'DESC')
                ->paginate(30);
            $AllresourceCount = GocResource::where('res_visibility', '<>', 'Hide')
                ->whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") BETWEEN ? AND ?', [$fromDateFormatted, $toDateFormatted])
                ->whereRaw('LOWER(REPLACE(res_title," ","")) LIKE ?', ['%' . $textInput1 . '%'])
                ->count();
            $currentPage      = $resourceData->currentPage();
            $interestedShorts = Gocshort::whereRaw('STR_TO_DATE(shorts_publish_dt, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('shots_visibility', '<>', 'Hide')
                ->orderBy('shorts_id', 'DESC')->take(4)->get();
            $collectionBlog = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->whereNotIn('review', ['Rejected', 'No update'])
                ->where('blog_visibility', '<>', 'Hide')
                ->get()
                ->shuffle()
                ->take(5);
            $collectionInfo = GocInfoGraphics::whereRaw('STR_TO_DATE(info_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->where('info_visibility', '<>', 'Hide')
                ->get()
                ->shuffle()
                ->take(5);

            if ($request->ajax()) {
                $resHtml        = view('frontend.Partials.partial_downloadable', compact('resourceData'))->render();
                $paginationHtml = view('frontend.Partials.partial_downloadable_paginatior', compact('resourceData'))->render();
                return response()->json([
                    'resourceData'     => $resHtml,
                    'pagination'       => $paginationHtml,
                    'AllresourceCount' => $AllresourceCount,
                    'currentPage'      => $resourceData->currentPage(),
                ]);
            }

            return view('frontend.pages.downloadables', compact('resourceData', 'resCategory', 'AllresourceCount', 'interestedShorts', 'textInput', 'inputDate', 'variable', 'currentPage', 'collectionBlog', 'collectionInfo'));
        } elseif (! empty($request->searchText) && ($request->dateRange == "Select a Date Range")) {
            $variable     = "search";
            $textInput    = $request->searchText;
            $textInput1   = ucwords(strtolower(str_replace(' ', '', $request->searchText)));
            $resCategory  = ZResourceCategoryConfig::orderByRaw('CONCAT(date, " ",time) DESC')->get();
            $resourceData = GocResource::where('res_visibility', '<>', 'Hide')
                ->whereRaw('LOWER(REPLACE(res_title," ","")) LIKE ?', ['%' . $textInput1 . '%'])
                ->whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->orderBy('res_id', 'DESC')
                ->paginate(30);
            $AllresourceCount = GocResource::where('res_visibility', '<>', 'Hide')
                ->whereRaw('LOWER(REPLACE(res_title," ","")) LIKE ?', ['%' . $textInput1 . '%'])
                ->whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->count();
            $currentPage      = $resourceData->currentPage();
            $interestedShorts = Gocshort::whereRaw('STR_TO_DATE(shorts_publish_dt, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('shots_visibility', '<>', 'Hide')
                ->orderBy('shorts_id', 'DESC')->take(4)->get();
            $collectionBlog = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->whereNotIn('review', ['Rejected', 'No update'])
                ->where('blog_visibility', '<>', 'Hide')
                ->get()
                ->shuffle()
                ->take(5);
            $collectionInfo = GocInfoGraphics::whereRaw('STR_TO_DATE(info_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->where('info_visibility', '<>', 'Hide')
                ->get()
                ->shuffle()
                ->take(5);

            if ($request->ajax()) {
                $resHtml        = view('frontend.Partials.partial_downloadable', compact('resourceData'))->render();
                $paginationHtml = view('frontend.Partials.partial_downloadable_paginatior', compact('resourceData'))->render();
                return response()->json([
                    'resourceData'     => $resHtml,
                    'pagination'       => $paginationHtml,
                    'AllresourceCount' => $AllresourceCount,
                    'currentPage'      => $resourceData->currentPage(),
                ]);
            }

            return view('frontend.pages.downloadables', compact('resourceData', 'resCategory', 'AllresourceCount', 'interestedShorts', 'textInput', 'variable', 'currentPage', 'collectionBlog', 'collectionInfo'));
            // } elseif (empty($request->searchText) && (($request->dateRange != "Select a Date Range") && (! empty($goc->dateRange)))) {
        } elseif (empty($request->searchText) && ! empty($request->dateRange) && $request->dateRange !== "Select a Date Range") {
            // dd('search by only date');
            $variable  = "search";
            $inputDate = $request->dateRange;
            $dates     = explode(' to ', $request->dateRange);
            if (count($dates) === 2) {
                $fromDate = Carbon::createFromFormat('d-m-Y', trim($dates[0]));
                $toDate   = Carbon::createFromFormat('d-m-Y', trim($dates[1]));
            } else {
                $fromDate = Carbon::createFromFormat('d-m-Y', trim($inputDate))->startOfDay();
                $toDate   = Carbon::createFromFormat('d-m-Y', trim($inputDate))->endOfDay();
            }
            $fromDateFormatted = $fromDate->format('Y-m-d H:i:s');
            $toDateFormatted   = $toDate->format('Y-m-d H:i:s');
            // dd($fromDateFormatted . ',' . $toDateFormatted);
            $resCategory  = ZResourceCategoryConfig::orderByRaw('CONCAT(date, " ",time) DESC')->get();
            $resourceData = GocResource::where('res_visibility', '<>', 'Hide')
                ->whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") BETWEEN ? AND ?', [$fromDateFormatted, $toDateFormatted])
                ->orderBy('res_id', 'DESC')
                ->paginate(30);
            $AllresourceCount = GocResource::where('res_visibility', '<>', 'Hide')
                ->whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") BETWEEN ? AND ?', [$fromDateFormatted, $toDateFormatted])
                ->count();
            $currentPage      = $resourceData->currentPage();
            $interestedShorts = Gocshort::whereRaw('STR_TO_DATE(shorts_publish_dt, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('shots_visibility', '<>', 'Hide')
                ->orderBy('shorts_id', 'DESC')->take(4)->get();
            $collectionBlog = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->whereNotIn('review', ['Rejected', 'No update'])
                ->where('blog_visibility', '<>', 'Hide')
                ->get()
                ->shuffle()
                ->take(5);
            $collectionInfo = GocInfoGraphics::whereRaw('STR_TO_DATE(info_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->where('info_visibility', '<>', 'Hide')
                ->get()
                ->shuffle()
                ->take(5);

            if ($request->ajax()) {
                $resHtml        = view('frontend.Partials.partial_downloadable', compact('resourceData'))->render();
                $paginationHtml = view('frontend.Partials.partial_downloadable_paginatior', compact('resourceData'))->render();
                return response()->json([
                    'resourceData'     => $resHtml,
                    'pagination'       => $paginationHtml,
                    'AllresourceCount' => $AllresourceCount,
                    'currentPage'      => $resourceData->currentPage(),
                ]);
            }

            return view('frontend.pages.downloadables', compact('resourceData', 'resCategory', 'AllresourceCount', 'interestedShorts', 'inputDate', 'variable', 'currentPage', 'collectionBlog', 'collectionInfo'));
        } else {
            $resourceData = GocResource::where('res_visibility', '<>', 'Hide')
                ->whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->orderBy('res_id', 'DESC')
                ->paginate(30);
            $AllresourceCount = GocResource::where('res_visibility', '<>', 'Hide')
                ->whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->count();

            $currentPage      = $resourceData->currentPage();
            $resCategory      = ZResourceCategoryConfig::orderByRaw('CONCAT(date, " ",time) DESC')->get();
            $interestedShorts = Gocshort::whereRaw('STR_TO_DATE(shorts_publish_dt, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('shots_visibility', '<>', 'Hide')
                ->orderBy('shorts_id', 'DESC')->take(4)->get();
            $collectionBlog = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->whereNotIn('review', ['Rejected', 'No update'])
                ->where('blog_visibility', '<>', 'Hide')
                ->get()
                ->shuffle()
                ->take(5);
            $collectionInfo = GocInfoGraphics::whereRaw('STR_TO_DATE(info_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->where('info_visibility', '<>', 'Hide')
                ->get()
                ->shuffle()
                ->take(5);

            if ($request->ajax()) {
                $resHtml        = view('frontend.Partials.partial_downloadable', compact('resourceData'))->render();
                $paginationHtml = view('frontend.Partials.partial_downloadable_paginatior', compact('resourceData'))->render();
                return response()->json([
                    'resourceData'     => $resHtml,
                    'pagination'       => $paginationHtml,
                    'AllresourceCount' => $AllresourceCount,
                    'currentPage'      => $resourceData->currentPage(),
                ]);
            }

            return view('frontend.pages.downloadables', compact('resourceData', 'resCategory', 'AllresourceCount', 'interestedShorts', 'currentPage', 'collectionBlog', 'collectionInfo'));
        }
    }

    public function homepage_shorts_filter(Request $goc)
    {
        // dd($goc);
        $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
        if ($goc->sortOption == "latestFirst") {
            // $shots     = Gocshort::whereRaw('STR_TO_DATE(shorts_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('shots_visibility', '<>', 'Hide')->orderBy('shorts_id', 'DESC')->paginate(16);
            $shots     = Gocshort::whereRaw('STR_TO_DATE(shorts_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('shots_visibility', '<>', 'Hide')->orderBy('shorts_id', 'DESC')->paginate(18);
            $allShorts = Gocshort::whereRaw('STR_TO_DATE(shorts_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('shots_visibility', '<>', 'Hide')->orderBy('shorts_id', 'DESC')->count();
        } elseif ($goc->sortOption == "oldestFirst") {
            // $shots     = Gocshort::whereRaw('STR_TO_DATE(shorts_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('shots_visibility', '<>', 'Hide')->orderBy('shorts_id', 'ASC')->paginate(16);
            $shots     = Gocshort::whereRaw('STR_TO_DATE(shorts_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('shots_visibility', '<>', 'Hide')->orderBy('shorts_id', 'ASC')->paginate(18);
            $allShorts = Gocshort::whereRaw('STR_TO_DATE(shorts_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('shots_visibility', '<>', 'Hide')->orderBy('shorts_id', 'ASC')->count();
        } else {
            $shots     = Gocshort::whereRaw('STR_TO_DATE(shorts_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('shots_visibility', '<>', 'Hide')->orderBy('shorts_id', 'DESC')->paginate(16);
            $allShorts = Gocshort::whereRaw('STR_TO_DATE(shorts_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('shots_visibility', '<>', 'Hide')->orderBy('shorts_id', 'DESC')->count();
        }

        // return response()->json([
        //     'shots' => $shots,
        //     'allShorts' => $allShorts,
        // ]);
        // dd($shots);
        $shotsHtml      = view('frontend.Partials.shorts', compact('shots'))->render();
        $paginationHtml = view('frontend.Partials.shorts_pagination', compact('shots'))->render();

        return response()->json([
            'shots'      => $shotsHtml,
            'pagination' => $paginationHtml,
            'allShorts'  => $allShorts,
        ]);
    }
    public function homepage_info_filter(Request $goc)
    {
        $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
        if ($goc->sortOption == "latestFirst") {
            $allInfo      = GocInfoGraphics::whereRaw('STR_TO_DATE(info_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('info_visibility', '<>', 'Hide')->orderBy('info_id', 'DESC')->paginate(12);
            $allInfoCount = GocInfoGraphics::whereRaw('STR_TO_DATE(info_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('info_visibility', '<>', 'Hide')->orderBy('info_id', 'DESC')->count();
        } elseif ($goc->sortOption == "oldestFirst") {
            $allInfo      = GocInfoGraphics::whereRaw('STR_TO_DATE(info_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('info_visibility', '<>', 'Hide')->orderBy('info_id', 'ASC')->paginate(12);
            $allInfoCount = GocInfoGraphics::whereRaw('STR_TO_DATE(info_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('info_visibility', '<>', 'Hide')->orderBy('info_id', 'ASC')->count();
        } else {
            $allInfo      = GocInfoGraphics::whereRaw('STR_TO_DATE(info_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('info_visibility', '<>', 'Hide')->orderBy('info_id', 'DESC')->paginate(12);
            $allInfoCount = GocInfoGraphics::whereRaw('STR_TO_DATE(info_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('info_visibility', '<>', 'Hide')->orderBy('info_id', 'DESC')->count();
        }
        $resHtml        = view('frontend.Partials.infographics', compact('allInfo'))->render();
        $paginationHtml = view('frontend.Partials.infographics_pagination', compact('allInfo'))->render();
        return response()->json([
            'allInfo'      => $resHtml,
            'pagination'   => $paginationHtml,
            'allInfoCount' => $allInfoCount,
        ]);
    }
    public function homepage_listicle_filter(Request $goc)
    {
        // dd($goc->sortOption);
        $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
        if ($goc->sortOption == "latestFirst") {
            $listData = GocList::with(['images'])->whereRaw('STR_TO_DATE(list_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->orderBy('list_id', 'DESC')->where('list_visibility', '<>', 'Hide')->paginate(10);
            $allListDataCount = GocList::with(['images'])->whereRaw('STR_TO_DATE(list_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->orderBy('list_id', 'DESC')->where('list_visibility', '<>', 'Hide')->count();
            $currentPage = $listData->currentPage();
        } elseif ($goc->sortOption == "oldestFirst") {
            $listData = GocList::with(['images'])->whereRaw('STR_TO_DATE(list_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->orderBy('list_id', 'ASC')->where('list_visibility', '<>', 'Hide')->paginate(10);
            $allListDataCount = GocList::with(['images'])->whereRaw('STR_TO_DATE(list_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->orderBy('list_id', 'ASC')->where('list_visibility', '<>', 'Hide')->count();
            $currentPage = $listData->currentPage();
        } else {
            $listData = GocList::with(['images'])->whereRaw('STR_TO_DATE(list_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->orderBy('list_id', 'DESC')->where('list_visibility', '<>', 'Hide')->paginate(10);
            $allListDataCount = GocList::with(['images'])->whereRaw('STR_TO_DATE(list_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->orderBy('list_id', 'DESC')->where('list_visibility', '<>', 'Hide')->count();
            $currentPage = $listData->currentPage();
        }
        $resHtml        = view('frontend.Partials.listicle', compact('listData'))->render();
        $paginationHtml = view('frontend.Partials.listicle_pagination', compact('listData'))->render();
        // dd
        return response()->json([
            'listData'         => $resHtml,
            'pagination'       => $paginationHtml,
            'allListDataCount' => $allListDataCount,
            'currentPage'      => $currentPage,
        ]);
    }
    public function homepage_search_page(Request $goc, string $source = null)
    {
        $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
        // dd($goc);
        $sortOrder = ($goc->sortOption === "oldestFirst") ? "ASC" : "DESC";
        if ($source === 'homepage_search') {
            if ($goc->searchText !== '') {
                $variable  = "search";
                $textInput = $goc->searchText;
                $data      = ucwords(strtolower(str_replace(' ', '', $goc->searchText)));
                $query     = GocBlog::query()
                    ->whereRaw('STR_TO_DATE(blogs_publish_dt, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                    ->whereNotIn('review', ['Rejected', 'No update'])
                    ->where('blog_visibility', '<>', 'Hide')
                    ->orderBy('blog_id', 'DESC');
                $titlePosts    = $query->clone()->whereRaw('LOWER(REPLACE(blog_name," ","")) LIKE ?', ['%' . $data . '%'])->pluck('blog_id')->toArray();
                $descPosts     = $query->clone()->whereRaw('LOWER(REPLACE(blog_description," ","")) LIKE ?', ['%' . $data . '%'])->pluck('blog_id')->toArray();
                $mergedPostIds = array_unique(array_merge($titlePosts, $descPosts));

                $allPostsQuery = GocBlog::query()
                    ->whereIn('blog_id', $mergedPostIds)
                    ->orderBy('blog_id', 'DESC');

                $allPostCount = $allPostsQuery->count();
                $allPost      = $allPostsQuery->paginate(9);

                return view('frontend.pages.search-page', compact('allPost', 'allPostCount', 'variable', 'textInput'));
            } else {
                return view('errors.frontend_404');
            }
        } else if ($source === 'search_page') {
            // dd($goc);
            // ----------------------original code started from here-----------------
            // if (! empty($goc->searchText) && (! empty($goc->dateRange) && $goc->dateRange != "Select a Date" && $goc->dateRange !== null)) {
            //     $variable   = "search";
            //     $textInput  = $goc->searchText;
            //     $textInput1 = ucwords(strtolower(str_replace(' ', '', $goc->searchText)));
            //     $inputDate  = $goc->dateRange;
            //     // dd($goc->dateRange);
            //     $dates = explode(' to ', $goc->dateRange);
            //     if (count($dates) === 2) {
            //         $fromDate = Carbon::createFromFormat('d-m-Y', trim($dates[0]));
            //         $toDate   = Carbon::createFromFormat('d-m-Y', trim($dates[1]));
            //     } else {
            //         $fromDate = Carbon::createFromFormat('d-m-Y', trim($inputDate));
            //         $toDate   = Carbon::createFromFormat('d-m-Y', trim($inputDate));
            //     }
            //     $fromDateFormatted = $fromDate->format('Y-m-d');
            //     $toDateFormatted   = $toDate->format('Y-m-d');
            //     $query             = GocBlog::query()
            //         ->whereRaw('STR_TO_DATE(blogs_publish_dt, "%d %b %Y") BETWEEN ? AND ?', [$fromDateFormatted, $toDateFormatted])
            //         ->whereNotIn('review', ['Rejected', 'No update'])
            //         ->where('blog_visibility', '<>', 'Hide')
            //         ->orderBy('blog_id', $sortOrder);
            //     $titlePosts    = $query->clone()->whereRaw('LOWER(REPLACE(blog_name," ","")) LIKE ?', ['%' . $textInput1 . '%'])->pluck('blog_id')->toArray();
            //     $descPosts     = $query->clone()->whereRaw('LOWER(REPLACE(blog_description," ","")) LIKE ?', ['%' . $textInput1 . '%'])->pluck('blog_id')->toArray();
            //     $mergedPostIds = array_unique(array_merge($titlePosts, $descPosts));
            //     $mergedPostIds = array_unique(array_merge($titlePosts, $descPosts));

            //     $allPostsQuery = GocBlog::query()
            //         ->whereIn('blog_id', $mergedPostIds)
            //         ->orderBy('blog_id', $sortOrder);

            //     $allPostCount = $allPostsQuery->count();
            //     $allPost      = $allPostsQuery->paginate(9);

            //     return view('frontend.pages.search-page', compact('allPost', 'allPostCount', 'variable', 'textInput', 'inputDate', 'sortOrder'));
            // } else if (! empty($goc->searchText) && ($goc->dateRange == "Select a Date" || $goc->dateRange === null)) {
            //     $variable = "search";
            //     // dd("only text phase");
            //     $textInput   = $goc->searchText;
            //     $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
            //     $textInput1  = ucwords(strtolower(str_replace(' ', '', $goc->searchText)));
            //     $query       = GocBlog::query()
            //         ->whereRaw('STR_TO_DATE(blogs_publish_dt, "%d %b %Y") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
            //         ->whereNotIn('review', ['Rejected', 'No update'])
            //         ->where('blog_visibility', '<>', 'Hide')
            //         ->orderBy('blog_id', $sortOrder);
            //     $titlePosts    = $query->clone()->whereRaw('LOWER(REPLACE(blog_name," ","")) LIKE ?', ['%' . $textInput1 . '%'])->pluck('blog_id')->toArray();
            //     $descPosts     = $query->clone()->whereRaw('LOWER(REPLACE(blog_description," ","")) LIKE ?', ['%' . $textInput1 . '%'])->pluck('blog_id')->toArray();
            //     $mergedPostIds = array_unique(array_merge($titlePosts, $descPosts));
            //     $mergedPostIds = array_unique(array_merge($titlePosts, $descPosts));

            //     $allPostsQuery = GocBlog::query()
            //         ->whereIn('blog_id', $mergedPostIds)
            //         ->orderBy('blog_id', $sortOrder);

            //     $allPostCount = $allPostsQuery->count();
            //     $allPost      = $allPostsQuery->paginate(9);

            //     return view('frontend.pages.search-page', compact('allPost', 'allPostCount', 'variable', 'textInput', 'sortOrder'));
            // } else if (empty($goc->searchText) && (($goc->dateRange != "Select a Date") && (! empty($goc->dateRange)))) {
            //     $variable  = "search";
            //     $inputDate = $goc->dateRange;
            //     $dates     = explode(' to ', $goc->dateRange);
            //     if (count($dates) === 2) {
            //         $fromDate = Carbon::createFromFormat('d-m-Y', trim($dates[0]));
            //         $toDate   = Carbon::createFromFormat('d-m-Y', trim($dates[1]));
            //     } else {
            //         $fromDate = Carbon::createFromFormat('d-m-Y', trim($inputDate));
            //         $toDate   = Carbon::createFromFormat('d-m-Y', trim($inputDate));
            //     }
            //     $fromDateFormatted = $fromDate->format('Y-m-d');
            //     $toDateFormatted   = $toDate->format('Y-m-d');
            //     $query             = GocBlog::query()
            //         ->whereRaw('STR_TO_DATE(blogs_publish_dt, "%d %b %Y") BETWEEN ? AND ?', [$fromDateFormatted, $toDateFormatted])
            //         ->whereNotIn('review', ['Rejected', 'No update'])
            //         ->where('blog_visibility', '<>', 'Hide')
            //         ->orderBy('blog_id', $sortOrder);
            //     $titlePosts    = $query->clone()->pluck('blog_id')->toArray();
            //     $descPosts     = $query->clone()->pluck('blog_id')->toArray();
            //     $mergedPostIds = array_unique(array_merge($titlePosts, $descPosts));
            //     $mergedPostIds = array_unique(array_merge($titlePosts, $descPosts));

            //     $allPostsQuery = GocBlog::query()
            //         ->whereIn('blog_id', $mergedPostIds)
            //         ->orderBy('blog_id', $sortOrder);

            //     $allPostCount = $allPostsQuery->count();
            //     $allPost      = $allPostsQuery->paginate(9);

            //     return view('frontend.pages.search-page', compact('allPost', 'allPostCount', 'variable', 'inputDate', 'sortOrder'));
            // } else if (empty($goc->searchText) && ($goc->dateRange == "Select a Date" || $goc->dateRange === null)) {
            //     // $allPostCount = 0;
            //     // $variable     = "search";
            //     // return view('frontend.pages.search-page', compact('allPostCount', 'variable'));
            //     return redirect()->route('homepage_artical');
            // }
            // --------------------original code ended here---------------------------
            if (!empty($goc->searchText)) {
                $variable   = "search";
                $textInput  = $goc->searchText;
                $textInput1 = ucwords(strtolower(str_replace(' ', '', $goc->searchText)));

                $query             = GocBlog::query()
                    ->whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                    ->whereNotIn('review', ['Rejected', 'No update'])
                    ->where('blog_visibility', '<>', 'Hide')
                    ->orderBy('blog_id', 'DESC');
                $titlePosts    = $query->clone()->whereRaw('LOWER(REPLACE(blog_name," ","")) LIKE ?', ['%' . $textInput1 . '%'])->pluck('blog_id')->toArray();
                $descPosts     = $query->clone()->whereRaw('LOWER(REPLACE(blog_description," ","")) LIKE ?', ['%' . $textInput1 . '%'])->pluck('blog_id')->toArray();
                $keywordPosts = $query->clone()->whereRaw('LOWER(REPLACE(blog_meta_keywords," ","")) LIKE ?', ['%' . $textInput1 . '%'])->pluck('blog_id')->toArray();
                $mergedPostIds = array_unique(array_merge($titlePosts, $descPosts, $keywordPosts));

                // dd($mergedPostIds);

                $allPostsQuery = GocBlog::query()
                    ->whereIn('blog_id', $mergedPostIds)
                    ->orderBy('blog_id', 'DESC');
                $allPostCount = $allPostsQuery->count();
                $allPost      = $allPostsQuery->paginate(9);
                // dd($textInput);
                return view('frontend.pages.search-page', compact('allPost', 'allPostCount', 'variable', 'textInput', 'sortOrder'));
                // } else if (empty($goc->searchText) && (($goc->dateRange != "Select a Date") && (! empty($goc->dateRange)))) {
                // dd($goc);
                // $variable  = "search";
                // $inputDate = $goc->dateRange;
                // $dates     = explode(' to ', $goc->dateRange);
                // if (count($dates) === 2) {
                //     $fromDate = Carbon::createFromFormat('d-m-Y', trim($dates[0]));
                //     $toDate   = Carbon::createFromFormat('d-m-Y', trim($dates[1]));
                // } else {
                //     $fromDate = Carbon::createFromFormat('d-m-Y', trim($inputDate));
                //     $toDate   = Carbon::createFromFormat('d-m-Y', trim($inputDate));
                // }
                // $fromDateFormatted = $fromDate->format('Y-m-d');
                // $toDateFormatted   = $toDate->format('Y-m-d');
                // $query             = GocBlog::query()
                //     ->whereRaw('STR_TO_DATE(blogs_publish_dt, "%d %b %Y") BETWEEN ? AND ?', [$fromDateFormatted, $toDateFormatted])
                //     ->whereNotIn('review', ['Rejected', 'No update'])
                //     ->where('blog_visibility', '<>', 'Hide')
                //     ->orderBy('blog_id', $sortOrder);
                // $titlePosts    = $query->clone()->pluck('blog_id')->toArray();
                // $descPosts     = $query->clone()->pluck('blog_id')->toArray();
                // $mergedPostIds = array_unique(array_merge($titlePosts, $descPosts));
                // $mergedPostIds = array_unique(array_merge($titlePosts, $descPosts));

                // $allPostsQuery = GocBlog::query()
                //     ->whereIn('blog_id', $mergedPostIds)
                //     ->orderBy('blog_id', $sortOrder);

                // $allPostCount = $allPostsQuery->count();
                // $allPost      = $allPostsQuery->paginate(9);

                // return view('frontend.pages.search-page', compact('allPost', 'allPostCount', 'variable', 'inputDate', 'sortOrder'));
            } else if (empty($goc->searchText)) {
                // if no data inserted to search
                return redirect()->route('homepage_artical');
            }
        } else if ($source === 'blog_category') {
            // dd($goc->data);
            $variable  = "search";
            $textInput = $goc->data;
            $query     = GocBlog::query()
                ->whereRaw('STR_TO_DATE(blogs_publish_dt, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->whereNotIn('review', ['Rejected', 'No update'])
                ->where('blog_visibility', '<>', 'Hide')
                ->where('category_id', $goc->id)
                ->orderBy('blog_id', 'DESC');
            $allPostCount = $query->count();
            $allPost      = $query->paginate(9);
            // dd($allPostCount);
            return view('frontend.pages.search-page', compact('allPost', 'allPostCount', 'variable', 'textInput'));
        } else if ($source === 'blog_tag') {
            // dd($goc->data);
            $variable  = "search";
            $textInput = $goc->data;
            $query     = GocBlog::query()
                ->whereRaw('STR_TO_DATE(blogs_publish_dt, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->whereNotIn('review', ['Rejected', 'No update'])
                ->where('blog_visibility', '<>', 'Hide')
                ->whereRaw('FIND_IN_SET(?, tags)', [$textInput])
                ->orderBy('blog_id', 'DESC');
            $allPostCount = $query->count();
            $allPost      = $query->paginate(9);
            return view('frontend.pages.search-page', compact('allPost', 'allPostCount', 'variable', 'textInput'));
        } else if ($source === 'blog_interest') {
            $variable  = "search";
            $textInput = $goc->data;
            $query     = GocBlog::query()
                ->whereRaw('STR_TO_DATE(blogs_publish_dt, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->whereNotIn('review', ['Rejected', 'No update'])
                ->where('blog_visibility', '<>', 'Hide')
                ->whereRaw('FIND_IN_SET(?, interest_id)', [$goc->id])
                ->orderBy('blog_id', 'DESC');
            $allPostCount = $query->count();
            $allPost      = $query->paginate(9);
            return view('frontend.pages.search-page', compact('allPost', 'allPostCount', 'variable', 'textInput'));
        } else if ($source === 'blog_archive') {
            // dd($goc);
            $variable  = "search";
            $inputDate = $goc->dateRange;
            $dates     = explode(' to ', $goc->dateRange);
            if (count($dates) === 2) {
                $fromDate = Carbon::createFromFormat('d-m-Y', trim($dates[0]));
                $toDate   = Carbon::createFromFormat('d-m-Y', trim($dates[1]));
            } else {
                $fromDate = Carbon::createFromFormat('d-m-Y', trim($inputDate));
                $toDate   = Carbon::createFromFormat('d-m-Y', trim($inputDate));
            }
            $fromDateFormatted = $fromDate->format('Y-m-d');
            $toDateFormatted   = $toDate->format('Y-m-d');
            $query             = GocBlog::query()
                ->whereRaw('STR_TO_DATE(blogs_publish_dt, "%d %b %Y") BETWEEN ? AND ?', [$fromDateFormatted, $toDateFormatted])
                ->whereNotIn('review', ['Rejected', 'No update'])
                ->where('blog_visibility', '<>', 'Hide')
                ->orderBy('blog_id', $sortOrder);
            $titlePosts    = $query->clone()->pluck('blog_id')->toArray();
            $descPosts     = $query->clone()->pluck('blog_id')->toArray();
            $mergedPostIds = array_unique(array_merge($titlePosts, $descPosts));
            $mergedPostIds = array_unique(array_merge($titlePosts, $descPosts));

            $allPostsQuery = GocBlog::query()
                ->whereIn('blog_id', $mergedPostIds)
                ->orderBy('blog_id', $sortOrder);

            $allPostCount = $allPostsQuery->count();
            $allPost      = $allPostsQuery->paginate(9);

            return view('frontend.pages.search-page', compact('allPost', 'allPostCount', 'variable', 'inputDate', 'sortOrder'));
        }
    }
    public function frontend_error_page()
    {
        return view('errors.frontend_404');
    }
    public function get_states_by_country($id)
    {
        $data = ZConfigCity::where('parent_country_id', $id)->where('parent_state_id', 0)->get(["loc_name", "loc_id"]);
        return $data;
    }
    public function get_states(Request $goc)
    {
        $state = ZConfigCity::where('loc_id', $goc->code)->get('loc_name');
        return $state;
    }
    public function get_country(Request $goc)
    {
        $country = ZConfigCity::where('loc_id', $goc->code)->get('loc_name');
        return $country;
    }
    public function get_city_by_state($id)
    {
        $data = ZConfigCity::where('parent_state_id', $id)->where('parent_id', 0)->get(["loc_name", "loc_id"]);
        return $data;
    }
    public function info_graphics()
    {
        $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
        $allInfo     = GocInfoGraphics::whereRaw('STR_TO_DATE(info_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
            ->orderBy('info_id', 'DESC')->where('info_visibility', '<>', 'Hide')->paginate(12);
        $currentPage  = $allInfo->currentPage();
        $allInfoCount = GocInfoGraphics::whereRaw('STR_TO_DATE(info_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
            ->orderBy('info_id', 'DESC')->where('info_visibility', '<>', 'Hide')->count();
        $breakingNews = GocBreakingNews::inRandomOrder()->take(1)->get();
        // $interestedShorts = Gocshort::whereRaw('STR_TO_DATE(shorts_publish_dt, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('shots_visibility', '<>', 'Hide')
        //     ->orderBy('shorts_id', 'DESC')->take(4)->get();
        // $collectionBlog = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
        //     ->whereNotIn('review', ['Rejected', 'No update'])
        //     ->where('blog_visibility', '<>', 'Hide')
        //     ->orderBy('blog_id', 'DESC')
        //     ->take(3)
        //     ->get();
        // $collectionListcles = Goclist::whereRaw('STR_TO_DATE(list_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
        //     ->where('list_visibility', '<>', 'Hide')
        //     ->get()
        //     ->shuffle()
        //     ->take(5);
        // return view('frontend.pages.infographics', compact('allInfo', 'currentPage', 'allInfoCount', 'interestedShorts', 'collectionBlog', 'collectionListcles'));
        return view('frontend.pages.infographics', compact('allInfo', 'currentPage', 'allInfoCount', 'breakingNews'));
    }
    public function listicles()
    {
        $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
        $listData    = GocList::whereRaw('STR_TO_DATE(list_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
            ->orderBy('list_id', 'DESC')->where('list_visibility', '<>', 'Hide')->paginate(10);
        $allListDataCount = GocList::whereRaw('STR_TO_DATE(list_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
            ->orderBy('list_id', 'DESC')->where('list_visibility', '<>', 'Hide')->count();
        // $interestedShorts = Gocshort::whereRaw('STR_TO_DATE(shorts_publish_dt, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('shots_visibility', '<>', 'Hide')
        //     ->orderBy('shorts_id', 'DESC')->take(4)->get();
        // $collectionBlog = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
        //     ->whereNotIn('review', ['Rejected', 'No update'])
        //     ->where('blog_visibility', '<>', 'Hide')
        //     ->orderBy('blog_id', 'DESC')
        //     ->take(3)
        //     ->get();
        // $collectionInfo = GocInfoGraphics::whereRaw('STR_TO_DATE(info_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
        //     ->where('info_visibility', '<>', 'Hide')
        //     ->get()
        //     ->shuffle()
        //     ->take(5);
        // return view('frontend.pages.listicles', compact('listData', 'allListDataCount', 'collectionBlog', 'collectionInfo', 'interestedShorts'));
        return view('frontend.pages.listicles', compact('listData', 'allListDataCount'));
    }
    public function search_listicles(Request $goc)
    {
        $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
        $sortOrder   = ($goc->sortOrder && $goc->sortOrder == "oldestFirst") ? "ASC" : "DESC";
        if (! empty($goc->searchText)) {
            $variable         = "search";
            $textInput        = $goc->searchText;
            $textInput1       = ucwords(strtolower(str_replace(' ', '', $goc->searchText)));
            $listData         = GocList::whereRaw('LOWER(REPLACE(list_title, " ", "")) LIKE ?', ['%' . $textInput1 . '%'])->whereRaw('STR_TO_DATE(list_publish_dt, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('list_visibility', '<>', 'Hide')->orderBy('list_id', $sortOrder)->paginate(10);
            $allListDataCount = GocList::whereRaw('LOWER(REPLACE(list_title, " ", "")) LIKE ?', ['%' . $textInput1 . '%'])->whereRaw('STR_TO_DATE(list_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('list_visibility', '<>', 'Hide')->orderBy('list_id', $sortOrder)->count();
            $currentPage      = $listData->currentPage();
            if ($goc->ajax()) {
                $resHtml        = view('frontend.Partials.shorts', compact('listData'))->render();
                $paginationHtml = view('frontend.Partials.shorts_pagination', compact('listData'))->render();
                return response()->json([
                    'listData'         => $resHtml,
                    'pagination'       => $paginationHtml,
                    'allListDataCount' => $allListDataCount,
                    'currentPage'      => $currentPage,
                ]);
            }
            return view('frontend.pages.listicles', compact('listData', 'allListDataCount', 'variable', 'sortOrder', 'textInput'));
        } else {
            return redirect()->route('listicles');
        }
    }
    // public function search_listicles(Request $goc)
    // {
    //     $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
    //     $sortOrder   = ($goc->sortOrder && $goc->sortOrder == "oldestFirst") ? "ASC" : "DESC";
    //     $sortOrder   = ($goc->sortOrder && $goc->sortOrder == "oldestFirst") ? "ASC" : "DESC";
    //     if (! empty($goc->searchText) && (! empty($goc->dateRange) && $goc->dateRange != "Select a Date")) {
    //         $variable   = "search";
    //         $textInput  = $goc->searchText;
    //         $textInput1 = ucwords(strtolower(str_replace(' ', '', $goc->searchText)));
    //         $inputDate  = $goc->dateRange;
    //         $dates      = explode(' to ', $goc->dateRange);
    //         if (count($dates) === 2) {
    //             $fromDate = Carbon::createFromFormat('d-m-Y', trim($dates[0]));
    //             $toDate   = Carbon::createFromFormat('d-m-Y', trim($dates[1]));
    //         } else {
    //             $fromDate = Carbon::createFromFormat('d-m-Y', trim($inputDate));
    //             $toDate   = Carbon::createFromFormat('d-m-Y', trim($inputDate));
    //         }
    //         $fromDateFormatted = $fromDate->format('Y-m-d');
    //         $toDateFormatted   = $toDate->format('Y-m-d');
    //         $listData          = GocList::whereRaw('STR_TO_DATE(list_publish_dt , "%d %b %Y") BETWEEN ? AND ?', [$fromDateFormatted, $toDateFormatted])->whereRaw('LOWER(REPLACE(list_title, " ", "")) LIKE ?', ['%' . $textInput1 . '%'])->where('list_visibility', '<>', 'Hide')->orderBy('list_id', $sortOrder)->paginate(10);
    //         $allListDataCount  = GocList::whereRaw('STR_TO_DATE(list_publish_dt , "%d %b %Y") BETWEEN ? AND ?', [$fromDateFormatted, $toDateFormatted])->whereRaw('LOWER(REPLACE(list_title, " ", "")) LIKE ?', ['%' . $textInput1 . '%'])->where('list_visibility', '<>', 'Hide')->orderBy('list_id', $sortOrder)->count();
    //         $currentPage       = $listData->currentPage();
    //         $interestedShorts  = Gocshort::whereRaw('STR_TO_DATE(shorts_publish_dt, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('shots_visibility', '<>', 'Hide')
    //             ->orderBy('shorts_id', 'DESC')->take(4)->get();
    //         $collectionBlog = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
    //             ->whereNotIn('review', ['Rejected', 'No update'])
    //             ->where('blog_visibility', '<>', 'Hide')
    //             ->get()
    //             ->shuffle()
    //             ->take(5);
    //         $collectionInfo = GocInfoGraphics::whereRaw('STR_TO_DATE(info_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
    //             ->where('info_visibility', '<>', 'Hide')
    //             ->get()
    //             ->shuffle()
    //             ->take(5);
    //         if ($goc->ajax()) {
    //             $resHtml        = view('frontend.Partials.shorts', compact('listData'))->render();
    //             $paginationHtml = view('frontend.Partials.shorts_pagination', compact('listData'))->render();
    //             return response()->json([
    //                 'listData'         => $resHtml,
    //                 'pagination'       => $paginationHtml,
    //                 'allListDataCount' => $allListDataCount,
    //                 'currentPage'      => $currentPage,
    //             ]);
    //         }
    //         return view('frontend.pages.listicles', compact('listData', 'allListDataCount', 'interestedShorts', 'variable', 'sortOrder', 'textInput', 'inputDate', 'collectionBlog', 'collectionInfo'));
    //     } elseif (! empty($goc->searchText) && ($goc->dateRange == "Select a Date")) {
    //         // dd("text exist");
    //         $variable         = "search";
    //         $textInput        = $goc->searchText;
    //         $textInput1       = ucwords(strtolower(str_replace(' ', '', $goc->searchText)));
    //         $listData         = GocList::whereRaw('LOWER(REPLACE(list_title, " ", "")) LIKE ?', ['%' . $textInput1 . '%'])->whereRaw('STR_TO_DATE(list_publish_dt, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('list_visibility', '<>', 'Hide')->orderBy('list_id', $sortOrder)->paginate(10);
    //         $allListDataCount = GocList::whereRaw('LOWER(REPLACE(list_title, " ", "")) LIKE ?', ['%' . $textInput1 . '%'])->whereRaw('STR_TO_DATE(list_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('list_visibility', '<>', 'Hide')->orderBy('list_id', $sortOrder)->count();
    //         $currentPage      = $listData->currentPage();
    //         $interestedShorts = Gocshort::whereRaw('STR_TO_DATE(shorts_publish_dt, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('shots_visibility', '<>', 'Hide')
    //             ->orderBy('shorts_id', 'DESC')->take(4)->get();
    //         $collectionBlog = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
    //             ->whereNotIn('review', ['Rejected', 'No update'])
    //             ->where('blog_visibility', '<>', 'Hide')
    //             ->get()
    //             ->shuffle()
    //             ->take(5);
    //         $collectionInfo = GocInfoGraphics::whereRaw('STR_TO_DATE(info_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
    //             ->where('info_visibility', '<>', 'Hide')
    //             ->get()
    //             ->shuffle()
    //             ->take(5);
    //         if ($goc->ajax()) {
    //             $resHtml        = view('frontend.Partials.shorts', compact('listData'))->render();
    //             $paginationHtml = view('frontend.Partials.shorts_pagination', compact('listData'))->render();
    //             return response()->json([
    //                 'listData'         => $resHtml,
    //                 'pagination'       => $paginationHtml,
    //                 'allListDataCount' => $allListDataCount,
    //                 'currentPage'      => $currentPage,
    //             ]);
    //         }
    //         return view('frontend.pages.listicles', compact('listData', 'allListDataCount', 'interestedShorts', 'variable', 'sortOrder', 'textInput', 'collectionBlog', 'collectionInfo'));
    //     } elseif (empty($goc->searchText) && ($goc->dateRange != "Select a Date")) {
    //         // dd("time exist");

    //         $variable  = "search";
    //         $inputDate = $goc->dateRange;
    //         $dates     = explode(' to ', $goc->dateRange);
    //         if (count($dates) === 2) {
    //             $fromDate = Carbon::createFromFormat('d-m-Y', trim($dates[0]));
    //             $toDate   = Carbon::createFromFormat('d-m-Y', trim($dates[1]));
    //         } else {
    //             $fromDate = Carbon::createFromFormat('d-m-Y', trim($inputDate));
    //             $toDate   = Carbon::createFromFormat('d-m-Y', trim($inputDate));
    //         }
    //         $fromDateFormatted = $fromDate->format('Y-m-d');
    //         $toDateFormatted   = $toDate->format('Y-m-d');
    //         $listData          = GocList::whereRaw('STR_TO_DATE(list_publish_dt , "%d %b %Y") BETWEEN ? AND ?', [$fromDateFormatted, $toDateFormatted])->where('list_visibility', '<>', 'Hide')->orderBy('list_id', $sortOrder)->paginate(10);
    //         $allListDataCount  = GocList::whereRaw('STR_TO_DATE(list_publish_dt , "%d %b %Y") BETWEEN ? AND ?', [$fromDateFormatted, $toDateFormatted])->where('list_visibility', '<>', 'Hide')->orderBy('list_id', $sortOrder)->count();
    //         $currentPage       = $listData->currentPage();
    //         $interestedShorts  = Gocshort::whereRaw('STR_TO_DATE(shorts_publish_dt, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('shots_visibility', '<>', 'Hide')
    //             ->orderBy('shorts_id', 'DESC')->take(4)->get();
    //         $collectionBlog = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
    //             ->whereNotIn('review', ['Rejected', 'No update'])
    //             ->where('blog_visibility', '<>', 'Hide')
    //             ->get()
    //             ->shuffle()
    //             ->take(5);
    //         $collectionInfo = GocInfoGraphics::whereRaw('STR_TO_DATE(info_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
    //             ->where('info_visibility', '<>', 'Hide')
    //             ->get()
    //             ->shuffle()
    //             ->take(5);
    //         if ($goc->ajax()) {
    //             $resHtml        = view('frontend.Partials.shorts', compact('listData'))->render();
    //             $paginationHtml = view('frontend.Partials.shorts_pagination', compact('listData'))->render();
    //             return response()->json([
    //                 'listData'         => $resHtml,
    //                 'pagination'       => $paginationHtml,
    //                 'allListDataCount' => $allListDataCount,
    //                 'currentPage'      => $currentPage,
    //             ]);
    //         }
    //         return view('frontend.pages.listicles', compact('listData', 'currentPage', 'allListDataCount', 'interestedShorts', 'sortOrder', 'inputDate', 'variable', 'collectionBlog', 'collectionInfo'));
    //     } else {
    //         $listData = GocList::whereRaw('STR_TO_DATE(list_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
    //             ->orderBy('list_id', $sortOrder)->where('list_visibility', '<>', 'Hide')->paginate(10);
    //         $allListDataCount = GocList::whereRaw('STR_TO_DATE(list_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
    //             ->orderBy('list_id', $sortOrder)->where('list_visibility', '<>', 'Hide')->count();
    //         $currentPage = $listData->currentPage();

    //         $interestedShorts = Gocshort::whereRaw('STR_TO_DATE(shorts_publish_dt, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('shots_visibility', '<>', 'Hide')
    //             ->orderBy('shorts_id', 'DESC')->take(4)->get();
    //         $collectionBlog = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
    //             ->whereNotIn('review', ['Rejected', 'No update'])
    //             ->where('blog_visibility', '<>', 'Hide')
    //             ->get()
    //             ->shuffle()
    //             ->take(5);
    //         $collectionInfo = GocInfoGraphics::whereRaw('STR_TO_DATE(info_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
    //             ->where('info_visibility', '<>', 'Hide')
    //             ->get()
    //             ->shuffle()
    //             ->take(5);
    //         return view('frontend.pages.listicles', compact('listData', 'currentPage', 'allListDataCount', 'interestedShorts', 'sortOrder', 'collectionBlog', 'collectionInfo'));
    //     }
    // }
    public function add_user_form(Request $goc)
    {
        // dd($goc);

        $state       = $goc->state;
        $state_parts = explode(',', $state);
        $user_state  = $state_parts[0];
        if ($goc->describe_best_value == "Parent") {
            $user = GocJoinCommunityUsers::create([
                'user_fullname'       => $goc->full_name,
                'user_slug'           => $goc->user_slug,
                'user_email'          => $goc->emailinput,
                'user_pcountryCode'   => $goc->mobileCode,
                'user_pnumber'        => $goc->mobileNumber,
                'user_wcountryCode'   => $goc->wpCode,
                'user_wnumber'        => $goc->wpNumber,
                'user_country'        => $goc->country,
                'user_pincode'        => $goc->pincode,
                'user_city'           => $goc->city,
                'user_state'          => $user_state,
                'user_describe_best'  => $goc->describe_best_value,
                'prof_profession'     => null,
                'prof_specialization' => null,
                'bus_business_name'   => null,
                'bus_business_type'   => null,
                'bus_service_offer'   => null,
                'bus_url'             => null,
                'user_Join_Adv_Panel' => $goc->checkJoinAdvInput,
                'user_contri_article' => $goc->checkContributeInput,
                'user_HowElseSupport' => $goc->checkHowElseSupportInput,
                'date'                => today_date(),
                'time'                => today_time(),
                'ip'                  => get_client_ip(),
                'browser'             => get_client_browser(),
            ]);
        } else if ($goc->describe_best_value == "Professional") {
            if ($goc->profession != "Other") {
                $user = GocJoinCommunityUsers::create([
                    'user_fullname'       => $goc->full_name,
                    'user_slug'           => $goc->user_slug,
                    'user_email'          => $goc->emailinput,
                    'user_pcountryCode'   => $goc->mobileCode,
                    'user_pnumber'        => $goc->mobileNumber,
                    'user_wcountryCode'   => $goc->wpCode,
                    'user_wnumber'        => $goc->wpNumber,
                    'user_country'        => $goc->country,
                    'user_pincode'        => $goc->pincode,
                    'user_city'           => $goc->city,
                    'user_state'          => $user_state,
                    'user_describe_best'  => $goc->describe_best_value,
                    'prof_profession'     => $goc->profession,
                    'prof_specialization' => $goc->ProfAreaExpert,
                    'bus_business_name'   => null,
                    'bus_business_type'   => null,
                    'bus_service_offer'   => null,
                    'bus_url'             => null,
                    'user_Join_Adv_Panel' => $goc->checkJoinAdvInput,
                    'user_contri_article' => $goc->checkContributeInput,
                    'user_HowElseSupport' => $goc->checkHowElseSupportInput,
                    'date'                => today_date(),
                    'time'                => today_time(),
                    'ip'                  => get_client_ip(),
                    'browser'             => get_client_browser(),
                ]);
            } else if ($goc->profession == "Other") {
                $user = GocJoinCommunityUsers::create([
                    'user_fullname'       => $goc->full_name,
                    'user_slug'           => $goc->user_slug,
                    'user_email'          => $goc->emailinput,
                    'user_pcountryCode'   => $goc->mobileCode,
                    'user_pnumber'        => $goc->mobileNumber,
                    'user_wcountryCode'   => $goc->wpCode,
                    'user_wnumber'        => $goc->wpNumber,
                    'user_country'        => $goc->country,
                    'user_pincode'        => $goc->pincode,
                    'user_city'           => $goc->city,
                    'user_state'          => $user_state,
                    'user_describe_best'  => $goc->describe_best_value,
                    'prof_profession'     => $goc->ProfOther,
                    'prof_specialization' => $goc->ProfAreaExpert,
                    'bus_business_name'   => null,
                    'bus_business_type'   => null,
                    'bus_service_offer'   => null,
                    'bus_url'             => null,
                    'user_Join_Adv_Panel' => $goc->checkJoinAdvInput,
                    'user_contri_article' => $goc->checkContributeInput,
                    'user_HowElseSupport' => $goc->checkHowElseSupportInput,
                    'date'                => today_date(),
                    'time'                => today_time(),
                    'ip'                  => get_client_ip(),
                    'browser'             => get_client_browser(),
                ]);
            }
        } else if ($goc->describe_best_value == "Business") {
            if ($goc->profession != "Other") {
                $user = GocJoinCommunityUsers::create([
                    'user_fullname'       => $goc->full_name,
                    'user_slug'           => $goc->user_slug,
                    'user_email'          => $goc->emailinput,
                    'user_pcountryCode'   => $goc->mobileCode,
                    'user_pnumber'        => $goc->mobileNumber,
                    'user_wcountryCode'   => $goc->wpCode,
                    'user_wnumber'        => $goc->wpNumber,
                    'user_country'        => $goc->country,
                    'user_pincode'        => $goc->pincode,
                    'user_city'           => $goc->city,
                    'user_state'          => $user_state,
                    'user_describe_best'  => $goc->describe_best_value,
                    'prof_profession'     => null,
                    'prof_specialization' => null,
                    'bus_business_name'   => $goc->business_name,
                    'bus_business_type'   => $goc->bussinessNgo,
                    'bus_service_offer'   => $goc->serviceOff,
                    'bus_url'             => $goc->busWebsiteUrl,
                    'user_Join_Adv_Panel' => $goc->checkJoinAdvInput,
                    'user_contri_article' => $goc->checkContributeInput,
                    'user_HowElseSupport' => $goc->checkHowElseSupportInput,
                    'date'                => today_date(),
                    'time'                => today_time(),
                    'ip'                  => get_client_ip(),
                    'browser'             => get_client_browser(),
                ]);
            } else if ($goc->profession == "Other") {
                $user = GocJoinCommunityUsers::create([
                    'user_fullname'       => $goc->full_name,
                    'user_slug'           => $goc->user_slug,
                    'user_email'          => $goc->emailinput,
                    'user_pcountryCode'   => $goc->mobileCode,
                    'user_pnumber'        => $goc->mobileNumber,
                    'user_wcountryCode'   => $goc->wpCode,
                    'user_wnumber'        => $goc->wpNumber,
                    'user_country'        => $goc->country,
                    'user_pincode'        => $goc->pincode,
                    'user_city'           => $goc->city,
                    'user_state'          => $user_state,
                    'user_describe_best'  => $goc->describe_best_value,
                    'prof_profession'     => null,
                    'prof_specialization' => null,
                    'bus_business_name'   => $goc->business_name,
                    'bus_business_type'   => $goc->BusOther,
                    'bus_service_offer'   => $goc->serviceOff,
                    'bus_url'             => $goc->busWebsiteUrl,
                    'user_Join_Adv_Panel' => $goc->checkJoinAdvInput,
                    'user_contri_article' => $goc->checkContributeInput,
                    'user_HowElseSupport' => $goc->checkHowElseSupportInput,
                    'date'                => today_date(),
                    'time'                => today_time(),
                    'ip'                  => get_client_ip(),
                    'browser'             => get_client_browser(),
                ]);
            }
        } else {
            $user = GocJoinCommunityUsers::create([
                'user_fullname'       => $goc->full_name,
                'user_slug'           => $goc->user_slug,
                'user_email'          => $goc->emailinput,
                'user_pcountryCode'   => $goc->mobileCode,
                'user_pnumber'        => $goc->mobileNumber,
                'user_wcountryCode'   => $goc->wpCode,
                'user_wnumber'        => $goc->wpNumber,
                'user_country'        => $goc->country,
                'user_pincode'        => $goc->pincode,
                'user_city'           => $goc->city,
                'user_state'          => $user_state,
                'user_describe_best'  => $goc->describe_best_value,
                'prof_profession'     => null,
                'prof_specialization' => null,
                'bus_business_name'   => null,
                'bus_business_type'   => null,
                'bus_service_offer'   => null,
                'bus_url'             => null,
                'user_Join_Adv_Panel' => $goc->checkJoinAdvInput,
                'user_contri_article' => $goc->checkContributeInput,
                'user_HowElseSupport' => $goc->checkHowElseSupportInput,
                'date'                => today_date(),
                'time'                => today_time(),
                'ip'                  => get_client_ip(),
                'browser'             => get_client_browser(),
            ]);
        }
        if ($user) {
            return response()->json(['status' => 200]);
        } else {
            return response()->json(['error' => 'user registration failed'], 500);
        }
    }
    public function check_email_exist(Request $goc)
    {
        // dd($goc->email);
        $checkEmail = GocNewsletter::where('news_email', $goc->email)->first();
        if ($checkEmail) {
            return response()->json(['status' => 400]);
        } else {
            return response()->json(['status' => 200]);
        }
    }
    public function sub_by_email(Request $goc)
    {
        // dd($goc);
        if (Auth::check()) {
            $newSubscription = GocNewsletter::create([
                'u_id'         => Auth::user()->u_id,
                'role_id'      => Auth::user()->role_id,
                'module_id'    => Auth::user()->module_id,
                'news_email'   => $goc->subEmail,
                'news_type'    => 'Subscriber',
                'news_status'  => 'subscribed',
                'news_source'  => 'Website',
                'reg_status'   => 'Registered',
                'news_date'    => today_date(),
                'news_time'    => today_time(),
                'news_ip'      => get_client_ip(),
                'news_browser' => get_client_browser(),
            ]);
        } else {
            $newSubscription = GocNewsletter::create([
                'u_id'         => 0,
                'role_id'      => 2,
                'module_id'    => 2,
                'news_email'   => $goc->subEmail,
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

        if ($newSubscription) {
            return response()->json(['status' => 200]);
        } else {
            return response()->json(['error' => 'Subscription failed'], 500);
        }
    }
    public function check_number_exist(Request $goc)
    {
        // dd($goc);
        $checkNumber = GocWhatsapp::where('wa_mobile_number', $goc->number)->first();
        if ($checkNumber) {
            return response()->json(['status' => 400]);
        } else {
            return response()->json(['status' => 200]);
        }
    }
    public function sub_by_number(Request $goc)
    {
        // dd($goc);
        $newSubscription = GocWhatsapp::create([
            'u_id'             => Auth::user()->u_id ? Auth::user()->u_id : null,
            'role_id'          => Auth::user()->role_id ? Auth::user()->role_id : null,
            'module_id'        => Auth::user()->module_id ? Auth::user()->module_id : null,
            'wa_country_code'  => $goc->country_code,
            'wa_mobile_number' => $goc->wpNumber,
            'wa_type'          => 'Subscriber',
            'wa_status'        => 'subscribed',
            'wa_source'        => 'Website',
            'reg_status'       => 'Registered',
            'wa_date'          => today_date(),
            'wa_time'          => today_time(),
            'wa_ip'            => get_client_ip(),
            'wa_browser'       => get_client_browser(),
        ]);
        if ($newSubscription) {
            return response()->json(['status' => 200]);
        } else {
            return response()->json(['error' => 'Subscription failed'], 500);
        }
    }
    public function success_page()
    {
        $nowDateTime   = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
        $headers       = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('blog_visibility', '<>', 'Hide')->whereIn('header', [1, 2, 3, 4, 5])->get();
        $feature       = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('blog_visibility', '<>', 'Hide')->whereIn('feature', ['1'])->get();
        $lastestPost   = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('blog_visibility', '<>', 'Hide')->orderBy('blog_id', 'DESC')->take(4)->get();
        $lastestShorts = Gocshort::orderByRaw('CONCAT(date, " ",time) DESC')->where('shorts_status', 'publish')->take(4)->get();
        $allPost       = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('blog_visibility', '<>', 'Hide')->paginate(6);
        $allTags       = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('blog_visibility', '<>', 'Hide')->pluck('tags');
        $tagsArray     = $allTags->toArray();
        // dd($allPost);
        $allCategory = ZBlogCategoryConfig::orderByRaw('CONCAT(date, " ",time) DESC')->take(7)->get();
        return view('frontend.pages.success-page', compact('headers', 'feature', 'lastestPost', 'allCategory', 'allPost', 'tagsArray', 'lastestShorts'));
    }
    public function form_success_page()
    {
        $nowDateTime   = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
        $headers       = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('blog_visibility', '<>', 'Hide')->whereIn('header', [1, 2, 3, 4, 5])->get();
        $feature       = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('blog_visibility', '<>', 'Hide')->whereIn('feature', ['1'])->get();
        $lastestPost   = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('blog_visibility', '<>', 'Hide')->orderBy('blog_id', 'DESC')->take(4)->get();
        $lastestShorts = Gocshort::orderByRaw('CONCAT(date, " ",time) DESC')->where('shorts_status', 'publish')->take(4)->get();
        $allPost       = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('blog_visibility', '<>', 'Hide')->paginate(6);
        $allTags       = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('blog_visibility', '<>', 'Hide')->pluck('tags');
        $tagsArray     = $allTags->toArray();
        // dd($allPost);
        $allCategory = ZBlogCategoryConfig::orderByRaw('CONCAT(date, " ",time) DESC')->take(7)->get();
        return view('frontend.pages.form-success-page', compact('headers', 'feature', 'lastestPost', 'allCategory', 'allPost', 'tagsArray', 'lastestShorts'));
    }

    public function contact_form(Request $goc)
    {
        // dd($goc);
        $AddContact = GocContactUs::create([
            'contact_name'    => $goc->fullName,
            'contact_email'   => $goc->InputEmail,
            'contact_phone'   => $goc->InputPhone,
            'contact_subject' => $goc->msg_subject ? $goc->msg_subject : null,
            'contact_comment' => $goc->comments,
            'contact_date'    => today_date(),
            'contact_time'    => today_time(),
            'contact_ip'      => get_client_ip(),
            'contact_browser' => get_client_browser(),
        ]);
        if ($AddContact) {
            return redirect()->to(route('homepage_contact', ['success' => 'added']))->with('success', 'added');
        } else {
            return redirect()->to(route('homepage_contact', ['success' => 'failed']))->with('success', 'failed');
        }
    }
    public function payments()
    {
        return view('frontend.pages.payment_page');
    }
    public function help_center()
    {
        return view('frontend.pages.help_center');
    }
    public function journals()
    {
        return view('frontend.pages.journals');
    }
    public function ideavault()
    {
        return view('frontend.pages.idea-vault');
    }
    public function scheduler()
    {
        return view('frontend.pages.scheduler');
    }
    public function cancellation_returns()
    {
        return view('frontend.pages.cancellation_returns_page');
    }
    public function homepage_resources()
    {
        $nowDateTime      = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
        $resourceData     = GocResource::whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('res_visibility', '<>', 'Hide')->orderBy('res_id', 'DESC')->paginate(30);
        $AllresourceCount = GocResource::whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('res_visibility', '<>', 'Hide')->orderBy('res_id', 'DESC')->count();
        $interestedShorts = Gocshort::whereRaw('STR_TO_DATE(shorts_publish_dt, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('shots_visibility', '<>', 'Hide')
            ->pluck('shorts_id')->shuffle()->take(4)->toArray();
        return view('frontend.pages.resources', compact('resourceData', 'AllresourceCount', 'interestedShorts'));
    }
    public function homepage_resources_new()
    {
        $nowDateTime      = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
        $resourceData     = GocResource::whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('res_visibility', '<>', 'Hide')->orderBy('res_id', 'DESC')->paginate(30);
        $AllresourceCount = GocResource::whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('res_visibility', '<>', 'Hide')->orderBy('res_id', 'DESC')->count();
        $interestedShorts = Gocshort::whereRaw('STR_TO_DATE(shorts_publish_dt, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('shots_visibility', '<>', 'Hide')
            ->pluck('shorts_id')->shuffle()->take(4)->toArray();
        return view('frontend.pages.newresources', compact('resourceData', 'AllresourceCount', 'interestedShorts'));
    }
    public function downloadables_resource(Request $goc)
    {
        $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
        $resCategory = ZResourceCategoryConfig::orderByRaw('CONCAT(date, " ",time) DESC')->get();
        // dd($resCategory);
        // dd($goc);
        $resourceData     = GocResource::with('category')->whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('res_visibility', '<>', 'Hide')->orderBy('res_id', 'DESC')->paginate(30);
        $AllresourceCount = $resourceData->count();
        $currentPage      = $resourceData->currentPage();
        $interestedShorts = Gocshort::whereRaw('STR_TO_DATE(shorts_publish_dt, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('shots_visibility', '<>', 'Hide')
            ->orderBy('shorts_id', 'DESC')->take(4)->get();
        $collectionBlog = GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
            ->whereNotIn('review', ['Rejected', 'No update'])
            ->where('blog_visibility', '<>', 'Hide')
            ->get()
            ->shuffle()
            ->take(5);
        $collectionInfo = GocInfoGraphics::whereRaw('STR_TO_DATE(info_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
            ->where('info_visibility', '<>', 'Hide')
            ->get()
            ->shuffle()
            ->take(5);
        return view('frontend.pages.downloadables', compact('resourceData', 'AllresourceCount', 'interestedShorts', 'resCategory', 'currentPage', 'collectionBlog', 'collectionInfo'));
    }
    public function homepage_landing_resources()
    {
        // controller for all listing resources page
        $nowDateTime     = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
        $featureResource = GocResource::whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('res_visibility', '<>', 'Hide')->with('getAuthorName')
            ->orderBy('res_id', 'DESC')
            ->get()
            ->shuffle()
            ->take(3);
        $resourceData = GocResource::whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->with('getAuthorName')->where('res_visibility', '<>', 'Hide')->orderBy('res_id', 'DESC')->get()->take(4);
        return view('frontend.pages.downloadables_landing', compact('featureResource', 'resourceData'));
    }
    public function downloadResource(Request $goc)
    {
        // dd($goc);
        $retriveData = GocResource::where('res_id', $goc->res_id)->first();
        // dd($retriveData);
        $file     = $retriveData->file;
        $filename = $retriveData->res_file_name;
        if (Auth::check()) {
            // dd(today_date());
            $date = today_date();
            $u_id = Auth::user()->u_id;
            // dd($date);
            $timeFromLogsCount = GocResourcesActivitylogs::where('date', $date)->where('u_id', Auth::user()->u_id)->where('activity_type', 'Resource Downloaded')->count();
            // dd($timeFromLogsCount);
            // Log::info($timeFromLogsCount);
            $limit = ZCommonConfig::where('cc_source', 'Resource')->get(['cc_limit']);
            $limit = $limit[0]['cc_limit'];
            // dd($limit);
            if ($timeFromLogsCount >= $limit) {
                return response()->json(['error' => 'Limit exceed', 'status' => 413]);
            }
            $filePath                = public_path('assets/resource_file/' . $file);
            $truncated_resource_name = substr($retriveData->res_title, 0, 20);
            if (file_exists($filePath)) {
                $countUpdate = GocResource::where('res_id', $goc->res_id)->update([
                    'download_count' => $retriveData->download_count + 1,
                ]);
                $resourcesLogs = GocResourcesActivitylogs::create([
                    'u_id'           => Auth::user()->u_id,
                    'role_id'        => Auth::user()->role_id,
                    'module_id'      => Auth::user()->module_id,
                    'user_name'      => Auth::user()->name,
                    'activity_type'  => 'Resource Downloaded',
                    'activity_notes' => $truncated_resource_name . " has been downloaded",
                    'id'             => $goc->res_id,
                    'date'           => today_date(),
                    'time'           => today_time(),
                    'ip'             => get_client_ip(),
                    'browser'        => get_client_browser(),
                ]);
                // return response()->download($filePath, $file);
                return response()->json(['status' => 200, 'filename' => $filename, 'filePath' => asset("assets/resource_file/$file")]);
            } else {
                return response()->json(['status' => 404, 'error' => 'File not found']);
            }
        } else {
            return response()->json(['status' => 401, 'error' => 'Unauthorized']);
        }
    }
    public function download_resource_check(Request $goc)
    {
        // dd($goc->query('res_id'));
        $retriveData = GocResource::where('res_id', $goc->query('res_id'))->first();
        $file        = $retriveData->file;
        if (Auth::check()) {
            $date              = today_date();
            $u_id              = Auth::user()->u_id;
            $timeFromLogsCount = GocResourcesActivitylogs::where('date', $date)->where('u_id', Auth::user()->u_id)->where('activity_type', 'Resource Downloaded')->count();
            $limit             = ZCommonConfig::where('cc_source', 'Resource')->get(['cc_limit']);
            $limit             = $limit[0]['cc_limit'];
            if ($timeFromLogsCount >= $limit) {
                return response()->json(['message' => 'Limit exceed', 'userlimit' => $timeFromLogsCount, 'status' => 413]);
            }
            return response()->json(['message' => 'Limit not exceed', 'userlimit' => $timeFromLogsCount, 'status' => 200]);
        } else {
            return response()->json(['status' => 401, 'error' => 'Unauthorized']);
        }
    }
    public function resource_by_category(Request $goc)
    {
        $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
        // dd($goc);
        if ($goc->res_id != 0) {
            // $resourceData     = GocResource::whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->whereRaw("FIND_IN_SET($goc->res_id, 'res_category_id')")->where('res_visibility', '<>', 'Hide')->orderBy('res_id', 'DESC')->paginate(30);
            // $AllresourceCount = GocResource::whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->whereRaw("FIND_IN_SET($goc->res_id, 'res_category_id')")->where('res_visibility', '<>', 'Hide')->orderBy('res_id', 'DESC')->count();
            $resourceData = GocResource::whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->whereRaw('FIND_IN_SET(?, res_category_id)', [$goc->res_id])
                ->where('res_visibility', '<>', 'Hide')
                ->orderBy('res_id', 'DESC')
                ->paginate(30);
            $AllresourceCount = GocResource::whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->whereRaw('FIND_IN_SET(?, res_category_id)', [$goc->res_id])
                ->where('res_visibility', '<>', 'Hide')
                ->orderBy('res_id', 'DESC')->count();
            // dd($resourceData);
            $currentPage    = $resourceData->currentPage();
            $resHtml        = view('frontend.Partials.partial_downloadable', compact('resourceData', 'currentPage'))->render();
            $paginationHtml = view('frontend.Partials.partial_downloadable_paginatior', compact('resourceData', 'currentPage'))->render();
            return response()->json([
                'resourceData'     => $resHtml,
                'pagination'       => $paginationHtml,
                'AllresourceCount' => $AllresourceCount,
                'currentPage'      => $currentPage,
            ]);
        } else {
            $resourceData     = GocResource::whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('res_visibility', '<>', 'Hide')->orderBy('res_id', 'DESC')->paginate(30);
            $AllresourceCount = GocResource::whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('res_visibility', '<>', 'Hide')->orderBy('res_id', 'DESC')->count();
            // dd($resourceData);
            $currentPage    = $resourceData->currentPage();
            $resHtml        = view('frontend.Partials.partial_downloadable', compact('resourceData', 'currentPage'))->render();
            $paginationHtml = view('frontend.Partials.partial_downloadable_paginatior', compact('resourceData', 'currentPage'))->render();
            return response()->json([
                'resourceData'     => $resHtml,
                'pagination'       => $paginationHtml,
                'AllresourceCount' => $AllresourceCount,
                'currentPage'      => $currentPage,
            ]);
        }
    }
    public function resource_option_filter(Request $goc)
    {
        // dd($goc->CategoryId);
        $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
        if ($goc->CategoryId == null) {
            if ($goc->sortOption == "latestFirst") {
                $resourceData   = GocResource::whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('res_visibility', '<>', 'Hide')->orderBy('res_id', 'DESC')->paginate(30);
                $currentPage    = $resourceData->currentPage();
                $resourceHtml   = view('frontend.Partials.partial_downloadable', compact('resourceData', 'currentPage'))->render();
                $paginationHtml = view('frontend.Partials.partial_downloadable_paginatior', compact('resourceData', 'currentPage'))->render();
            } elseif ($goc->sortOption == "oldestFirst") {
                $resourceData   = GocResource::whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('res_visibility', '<>', 'Hide')->orderBy('res_id', 'ASC')->paginate(30);
                $currentPage    = $resourceData->currentPage();
                $resourceHtml   = view('frontend.Partials.partial_downloadable', compact('resourceData', 'currentPage'))->render();
                $paginationHtml = view('frontend.Partials.partial_downloadable_paginatior', compact('resourceData', 'currentPage'))->render();
            } else {
                $resourceData   = GocResource::whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('res_visibility', '<>', 'Hide')->orderBy('res_id', 'DESC')->paginate(30);
                $currentPage    = $resourceData->currentPage();
                $resourceHtml   = view('frontend.Partials.partial_downloadable', compact('resourceData', 'currentPage'))->render();
                $paginationHtml = view('frontend.Partials.partial_downloadable_paginatior', compact('resourceData', 'currentPage'))->render();
            }
        } else if ($goc->CategoryId != null) {
            // dd($goc);
            if ($goc->sortOption == "latestFirst") {
                $resourceData   = GocResource::where('res_category_id', $goc->CategoryId)->whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('res_visibility', '<>', 'Hide')->orderBy('res_id', 'DESC')->paginate(30);
                $currentPage    = $resourceData->currentPage();
                $resourceHtml   = view('frontend.Partials.partial_downloadable', compact('resourceData', 'currentPage'))->render();
                $paginationHtml = view('frontend.Partials.partial_downloadable_paginatior', compact('resourceData', 'currentPage'))->render();
            } elseif ($goc->sortOption == "oldestFirst") {
                $resourceData   = GocResource::where('res_category_id', $goc->CategoryId)->whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('res_visibility', '<>', 'Hide')->orderBy('res_id', 'ASC')->paginate(30);
                $currentPage    = $resourceData->currentPage();
                $resourceHtml   = view('frontend.Partials.partial_downloadable', compact('resourceData', 'currentPage'))->render();
                $paginationHtml = view('frontend.Partials.partial_downloadable_paginatior', compact('resourceData', 'currentPage'))->render();
            } else {
                $resourceData   = GocResource::where('res_category_id', $goc->CategoryId)->whereRaw('STR_TO_DATE(res_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])->where('res_visibility', '<>', 'Hide')->orderBy('res_id', 'DESC')->paginate(30);
                $currentPage    = $resourceData->currentPage();
                $resourceHtml   = view('frontend.Partials.partial_downloadable', compact('resourceData', 'currentPage'))->render();
                $paginationHtml = view('frontend.Partials.partial_downloadable_paginatior', compact('resourceData', 'currentPage'))->render();
            }
        }
        return response()->json([
            'resourceData' => $resourceHtml,
            'pagination'   => $paginationHtml,
        ]);
    }
    public function blog_search(Request $goc)
    {
        // dd($goc);
        $section     = null;
        $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
        if (! empty($goc->textInput) && ($goc->textInput != '') && (! empty($goc->dateRange) && $goc->dateRange != "Select a Date")) {
            // dd("both data exist");
            $variable   = "search";
            $tagName    = $goc->textInput;
            $textInput1 = ucwords(strtolower(str_replace(' ', '', $goc->textInput)));
            $inputDate  = $goc->dateRange;
            $dates      = explode(' to ', $goc->dateRange);
            if (count($dates) === 2) {
                $fromDate = Carbon::createFromFormat('d-m-Y', trim($dates[0]));
                $toDate   = Carbon::createFromFormat('d-m-Y', trim($dates[1]));
            } else {
                $fromDate = Carbon::createFromFormat('d-m-Y', trim($inputDate));
                $toDate   = Carbon::createFromFormat('d-m-Y', trim($inputDate));
            }
            $fromDateFormatted = $fromDate->format('Y-m-d');
            $toDateFormatted   = $toDate->format('Y-m-d');

            $query = GocBlog::query()
                ->whereRaw('STR_TO_DATE(blogs_publish_dt, "%d %b %Y") BETWEEN ? AND ?', [$fromDateFormatted, $toDateFormatted])
                ->whereNotIn('review', ['Rejected', 'No update'])
                ->where('blog_visibility', '<>', 'Hide')
                ->orderBy('blog_id', 'DESC');

            $titlePosts = $query->clone()->whereRaw('LOWER(REPLACE(blog_name," ","")) LIKE ?', ['%' . $textInput1 . '%'])->pluck('blog_id')->toArray();
            // dd($textInput1);
            $descPosts = $query->clone()->whereRaw('LOWER(REPLACE(blog_description," ","")) LIKE ?', ['%' . $textInput1 . '%'])->pluck('blog_id')->toArray();

            $mergedPostIds = array_unique(array_merge($titlePosts, $descPosts));

            $allPostsQuery = GocBlog::query()
                ->whereIn('blog_id', $mergedPostIds)
                ->orderBy('blog_id', 'DESC');

            $allPost = $allPostsQuery->paginate(10);

            $allPostCount = $allPost->total();

            return view('frontend.pages.search-page', compact('tagName', 'section', 'allPost', 'allPostCount', 'variable', 'inputDate'));
        } elseif (! empty($goc->textInput) && ($goc->dateRange == "Select a Date")) {
            // dd("only text data exist");
            // dd($goc->textInput);
            $variable   = "search";
            $tagName    = $goc->textInput;
            $textInput1 = ucwords(strtolower(str_replace(' ', '', $goc->textInput)));
            $query      = GocBlog::query()
                ->whereRaw('STR_TO_DATE(blogs_publish_dt, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->whereNotIn('review', ['Rejected', 'No update'])
                ->where('blog_visibility', '<>', 'Hide')
                ->orderBy('blog_id', 'DESC');

            $titlePosts = $query->clone()->whereRaw('LOWER(REPLACE(blog_name," ","")) LIKE ?', ['%' . $textInput1 . '%'])->pluck('blog_id')->toArray();
            $descPosts  = $query->clone()->whereRaw('LOWER(REPLACE(blog_description," ","")) LIKE ?', ['%' . $textInput1 . '%'])->pluck('blog_id')->toArray();

            $mergedPostIds = array_unique(array_merge($titlePosts, $descPosts));

            $allPostsQuery = GocBlog::query()
                ->whereIn('blog_id', $mergedPostIds)
                ->orderBy('blog_id', 'DESC');

            $allPost = $allPostsQuery->paginate(10);

            $allPostCount = $allPost->total();

            return view('frontend.pages.search-page', compact('tagName', 'section', 'allPost', 'allPostCount', 'variable'));
        } elseif (empty($goc->textInput) && ($goc->dateRange != "Select a Date")) {
            // dd("only date data exist");
            $variable  = "search";
            $inputDate = $goc->dateRange;
            $dates     = explode(' to ', $goc->dateRange);
            if (count($dates) === 2) {
                $fromDate = Carbon::createFromFormat('d-m-Y', trim($dates[0]));
                $toDate   = Carbon::createFromFormat('d-m-Y', trim($dates[1]));
            } else {
                $fromDate = Carbon::createFromFormat('d-m-Y', trim($inputDate));
                $toDate   = Carbon::createFromFormat('d-m-Y', trim($inputDate));
            }
            $fromDateFormatted = $fromDate->format('Y-m-d');
            $toDateFormatted   = $toDate->format('Y-m-d');
            // $allPost =
            $allPost = GocBlog::query()
                ->whereRaw('STR_TO_DATE(blogs_publish_dt, "%d %b %Y") BETWEEN ? AND ?', [$fromDateFormatted, $toDateFormatted])
                ->whereNotIn('review', ['Rejected', 'No update'])
                ->where('blog_visibility', '<>', 'Hide')
                ->orderBy('blog_id', 'DESC');

            $allPostCount = $allPost->count();
            $allPost      = $allPost->paginate(10);
            return view('frontend.pages.search-page', compact('section', 'allPost', 'allPostCount', 'variable', 'inputDate'));
        } else {
        }
    }
    public function coming_soon_page_p()
    {
        return view('frontend.pages.coming-soon');
    }
    public function coming_soon_page_e()
    {
        return view('frontend.pages.coming-soon');
    }
    public function demo_page()
    {
        return view('frontend.pages.demo-page');
    }
    public function all_stories()
    {
        // $stories_uId = GocStories::where('story_publish', 'Yes')->where('story_review', 'Approve')->with('author')->paginate(12);
        $stories_uId = GocStories::where('story_publish', 'Yes')->where('story_review', 'Approve')->with('author')->orderBy('stories_id', 'DESC')->get();
        $topStories  = $stories_uId->take(4);

        $remainingStories = $stories_uId->slice(4, 4);
        // dd(count($stories_uId));

        return view('frontend.pages.all-stories', compact('stories_uId', 'topStories', 'remainingStories'));
    }
    public function all_stories_list()
    {
        $stories = GocStories::where('story_publish', 'Yes')->where('story_review', 'Approve')->with('author')->paginate(9);
        return view('frontend.pages.all_stories_listing', compact('stories'));
    }
    public function new_stories()
    {
        return view('frontend.pages.newstories');
    }

    public function new_story_details($story_slug)
    {
        $story = GocStories::where('story_slug', $story_slug)
            ->where('story_publish', 'Yes')
            ->where('story_review', 'Approve')
            ->firstOrFail();

        // Get author details
        $author        = User::where('u_id', $story->u_id)->first();
        $authorProfile = UserProfile::where('user_id', $story->u_id)->first();

        // Get related stories (stories from the same category or by the same author)
        $relatedStories = GocStories::where('story_publish', 'Yes')
            ->where('story_review', 'Approve')
            ->where('stories_id', '!=', $story->stories_id)
            ->where(function ($query) use ($story) {
                $query->where('u_id', $story->u_id)
                    ->orWhere('story_category', $story->story_category);
            })
            ->take(3)
            ->get();

        // Format the story data
        $storyData = (object) [
            'title'          => $story->story_title,
            'author_name'    => $author ? $author->name : 'Unknown Author',
            'author_image'   => $author && $author->profile_image ? 'assets/profile_image/' . $author->profile_image : 'assets-frontend/img/no-photo-available-icon.png',
            'published_date' => $story->create_date,
            'views'          => $story->story_views ?? 0,
            'likes'          => $story->story_likes ?? 0,
            'featured_image' => $story->story_thumbnail ? 'assets/story_image/' . $story->story_thumbnail : 'assets-frontend/img/no-photo-available-icon.png',
            'content'        => $story->story_description,
            'tags'           => explode(',', $story->story_tags ?? ''),
            'author_bio'     => $authorProfile ? $authorProfile->bio : 'No bio available',
        ];

        // Format related stories data
        $relatedStoriesData = $relatedStories->map(function ($relatedStory) {
            $author = User::where('u_id', $relatedStory->u_id)->first();
            return (object) [
                'thumbnail' => $relatedStory->story_thumbnail ? 'assets/story_image/' . $relatedStory->story_thumbnail : 'assets-frontend/img/no-photo-available-icon.png',
                'title'     => $relatedStory->story_title,
                'excerpt'   => Str::limit(strip_tags($relatedStory->story_description), 150),
                'slug'      => $relatedStory->story_slug,
            ];
        });

        return view('frontend.pages.newstorydetails', [
            'story'          => $storyData,
            'relatedStories' => $relatedStoriesData,
        ]);
    }

    public function story_details($story_slug)
    {
        $story_details = GocStories::where('story_slug', $story_slug)->with(['author', 'userdetails'])->first();
        if (! $story_details) {
            return redirect()->route('all_stories_list');
        }
        $relatedStories = GocStories::whereNot('story_slug', $story_slug)->where('story_publish', 'Yes')->where('story_review', 'Approve')->inRandomOrder()->limit(3)->get();
        return view('frontend.pages.story-details', compact('story_details', 'relatedStories'));
    }

    public function new_story_details_static()
    {
        // Static data for the story
        $storyData = (object) [
            'title'          => 'Story Title Goes Here',
            'author_name'    => 'Author Name',
            'author_image'   => 'assets-frontend/img/no-photo-available-icon.png',
            'published_date' => 'Jan 1, 2024',
            'views'          => 1200,
            'likes'          => 234,
            'featured_image' => 'https://via.placeholder.com/1920x800',
            'content'        => '<p class="lead mb-5">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>

            <div class="quote-block mb-5">
                <blockquote>"Success is not final, failure is not fatal: it is the courage to continue that counts."</blockquote>
                <cite>- Winston Churchill</cite>
            </div>

            <h2 class="h3 mb-4">The Beginning of the Journey</h2>
            <p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>

            <div class="image-gallery my-5">
                <div class="row g-3">
                    <div class="col-md-6">
                        <img src="https://via.placeholder.com/600x400" alt="Story Image" class="img-fluid rounded">
                    </div>
                    <div class="col-md-6">
                        <img src="https://via.placeholder.com/600x400" alt="Story Image" class="img-fluid rounded">
                    </div>
                </div>
            </div>

            <h2 class="h3 mb-4">Overcoming Challenges</h2>
            <p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo.</p>',
            'tags'           => ['Success', 'Inspiration', 'Journey', 'Motivation'],
            'author_bio'     => 'Author Bio goes here. This is a brief description about the author and their expertise.',
        ];

        // Static data for related stories
        $relatedStoriesData = [
            (object) [
                'thumbnail' => 'https://via.placeholder.com/400x250',
                'title'     => 'Related Story Title 1',
                'excerpt'   => 'Brief description of the related story goes here...',
                'slug'      => '#',
            ],
            (object) [
                'thumbnail' => 'https://via.placeholder.com/400x250',
                'title'     => 'Related Story Title 2',
                'excerpt'   => 'Brief description of the related story goes here...',
                'slug'      => '#',
            ],
            (object) [
                'thumbnail' => 'https://via.placeholder.com/400x250',
                'title'     => 'Related Story Title 3',
                'excerpt'   => 'Brief description of the related story goes here...',
                'slug'      => '#',
            ],
        ];

        return view('frontend.pages.newstorydetails', [
            'story'          => $storyData,
            'relatedStories' => $relatedStoriesData,
        ]);
    }

    public function new_all_stories()
    {
        $nowDateTime = \Carbon\Carbon::createFromFormat('d M Y H:i', now_date_and_time());
        $allPost     = \App\Models\GocBlog::whereRaw('STR_TO_DATE(blogs_publish_dt , "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
            ->whereNotIn('review', ['Rejected', 'No update'])
            ->where('blog_visibility', '<>', 'Hide')
            ->orderBy('blog_id', 'DESC')
            ->paginate(9);

        return view('frontend.pages.newallstories', compact('allPost'));
    }

    public function product_landing()
    {
        return view('frontend.pages.productlanding');
    }

    public function new_forum()
    {
        return view('frontend.pages.newforum');
    }

    public function resources_landing()
    {
        return view('frontend.pages.resourceslanding');
    }

    public function new_all_products()
    {
        return view('frontend.pages.newallproducts');
    }

    public function all_stories_new()
    {
        return view('frontend.pages.allstories');
    }
    
    public function all_resources_new()
    {
        return view('frontend.pages.allresources');
    }

    public function resource_detail()
    {
        return view('frontend.pages.resourcedetail');
    }

    public function forum_landing()
    {
        return view('frontend.pages.forumlanding');
    }
    public function help_center_inner()
    {
        return view('frontend.pages.help-center-inner');
    }
    public function career_page()
    {
        return view('frontend.pages.career');
    }

    public function events_landing()
    {
        return view('frontend.pages.events');
    }

    public function event_list()
    {
        return view('frontend.pages.event-list');
    }

    public function event_details()
    {
        return view('frontend.pages.event-details');
    }

    public function knowledge_landing()
    {
        return view('frontend.pages.knowledge-landing');
    }
    public function join_our_community()
    {
        return view('frontend.pages.join-our-community');
    }
    public function report_infringement()
    {
        return view('frontend.pages.report_infringement');
    }
    public function intervention_list()
    {
        $interventions = ZInterventionConfig::select('z_intervention_config.*')
            ->leftJoin('goc_product', function ($join) {
                $join->on(DB::raw('FIND_IN_SET(z_intervention_config.intervention_id, goc_product.intervention_id)'), '>', DB::raw('0'));
            })
            ->groupBy(
                'z_intervention_config.intervention_id',
                'z_intervention_config.intervention_name',
                'z_intervention_config.intervention_slug',
                'z_intervention_config.date',
                'z_intervention_config.time'
            )
            ->havingRaw('COUNT(goc_product.product_id) > 1')
            ->orderByRaw('COALESCE(CONCAT(z_intervention_config.date, " ", z_intervention_config.time), "1970-01-01 00:00:00") DESC')
            ->paginate(12);
        // dd($interventions);
        return view('frontend.pages.all-interventions', compact('interventions'));
    }
    public function categories_list()

    {
        $productCategory = ZCategoryConfig::select('z_category_config.*')
            ->leftJoin('goc_product', function ($join) {
                $join->on(DB::raw('FIND_IN_SET(z_category_config.category_id, goc_product.category_id)'), '>', DB::raw('0'));
            })
            ->groupBy(
                'z_category_config.category_id',
                'z_category_config.category_name',
                'z_category_config.category_description',
                'z_category_config.date',
                'z_category_config.time'
            )
            ->havingRaw('COUNT(goc_product.product_id) > ?', [1])
            ->orderByRaw('COALESCE(CONCAT(z_category_config.date, " ", z_category_config.time), "1970-01-01 00:00:00") DESC')
            ->paginate(12);
        // dd($productCategory);
        return view('frontend.pages.all-categories', compact('productCategory'));
    }
    public function disclaimer()
    {
        return view('frontend.pages.disclaimer');
    }
    public function noDataFound()
    {
        return view('frontend.pages.no-data-found');
    }
    public function publishStories()
    {
        return view('frontend.pages.publish-stories');
    }
    public function theAutismChallenge()
    {
        return view('frontend.pages.the-autism-challenge');
    }
    public function our_driving_principle()
    {
        return view('frontend.pages.our-driving-principle');
    }
    public function un_sdg()
    {
        return view('frontend.pages.un-sdg');
    }
    public function for_parents()
    {
        return view('frontend.pages.for-parents');
    }
    public function for_business()
    {
        return view('frontend.pages.for-business');
    }
    public function for_professional()
    {
        return view('frontend.pages.for-professional');
    }
}
