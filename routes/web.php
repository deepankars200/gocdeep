<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BreakingNewsController;
use App\Http\Controllers\Dashboard\OrderDashboardController;
use App\Http\Controllers\Events\EventController;
use App\Http\Controllers\GlossaryController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\HealthCareRecordsController;
use App\Http\Controllers\DevelopmentalPlansController;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\InfoGraphicsController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\LinkedinAuthController;
use App\Http\Controllers\ListicleController;
use App\Http\Controllers\MedicalControllers\MedicalController;
use App\Http\Controllers\MedicationController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RazorpayController;
use App\Http\Controllers\ResourcesController;
use App\Http\Controllers\ShortsController;
use App\Http\Controllers\StoryController;
use App\Http\Controllers\UserDependantsController;
use Illuminate\Support\Facades\Crypt;
/*
|--------------------------------------------------------------------------
| Web Routesorder_details
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
 */
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['userAuthAccess', 'backfire']], function () {
    Route::get("/dashboard", [AdminController::class, "intial_dashboard"])->name("intial_dashboard");
    Route::get("/user-dashboard", [AdminController::class, "user_dashboard"])->name("user_dashboard");
    Route::get("/user-order", [OrderDashboardController::class, "index"])->name("user_order");
    Route::get("/user-order-details/{order_id}", [OrderDashboardController::class, "order_details"])->name("user_order_details");
    Route::post("/add-return-details-post", [OrderDashboardController::class, "add_return_details_post"])->name("add_return_details_post");
    Route::get("/user-profile", [AdminController::class, "user_profile"])->name("user_profile");
    Route::get("/knowledge-article", [AdminController::class, "knowledge_article"])->name("knowledge_article");
    Route::get("/knowledge-resources", [AdminController::class, "knowledge_resources"])->name("knowledge_resources");

    Route::get("/update-profile", [AdminController::class, "update_profile"])->name("update_profile");
    Route::get("/user-manage-address", [AdminController::class, "user_manage_address"])->name("user_manage_address");
    Route::post("/add-address-post", [AdminController::class, "add_address_post"])->name("add_address_post");
    Route::get("/edit-manage-address/{useraddress_id}", [AdminController::class, "edit_user_address"])->name("edit_user_address");
    Route::post("/edit-user-adddress-post", [AdminController::class, "edit_user_adddress_post"])->name("edit_user_adddress_post");
    Route::post("/delete-adddress-post", [AdminController::class, "delete_address_post"])->name("delete_address_post");
    Route::get("/user-pancard-details", [AdminController::class, "user_pan_details"])->name("user_pan_details");
    Route::get("/edit-user-pancard-details/{pan_id}", [AdminController::class, "edit_user_pan_details"])->name("edit_user_pan_details");
    Route::post("/user-pan-details-submit-post", [AdminController::class, "pan_details_submit_post"])->name("pan_details_submit_post");
    Route::post("/edit-user-pan-details-submit-post", [AdminController::class, "edit_pan_details_submit_post"])->name("edit_pan_details_submit_post");
    Route::post("/delete-user-pancard-details-post", [AdminController::class, "delete_user_pancard_details_post"])->name("delete_user_pancard_details_post");
    Route::get("/user-giftcard", [AdminController::class, "user_giftcard"])->name("user_giftcard");
    Route::get("/user-upi-details", [AdminController::class, "user_upiDetails"])->name("user_upiDetails");
    Route::post("/delete-user-upi-details", [AdminController::class, "deleteUpiDetails"])->name("deleteUpiDetails");
    Route::get("/user-saved-cards", [AdminController::class, "user_savedCards"])->name("user_savedCards");
    Route::get("/retrive-SavedCard-Data", [AdminController::class, "retrive_SavedCard_Data"])->name("retrive_SavedCard_Data");
    Route::post("/edit-saved-card", [AdminController::class, "edit_saved_card"])->name("edit_saved_card");
    Route::post("/delete-saved-card", [AdminController::class, "delete_saved_card"])->name("delete_saved_card");
    Route::get("/user-mycoupon", [AdminController::class, "user_myCoupon"])->name("user_myCoupon");
    Route::get("/user-review-rating", [AdminController::class, "user_review_rating"])->name("user_review_rating");
    Route::get("/user-review-rating2/{product_id}", [AdminController::class, "user_review_rating2"])->name("user_review_rating2");
    Route::get("/edit-user-review-rating2/{product_id}/{review_id}", [AdminController::class, "edit_user_review_rating2"])->name("edit_user_review_rating2");
    Route::post("/edit-user-review-rating2-post", [AdminController::class, "edit_user_review_rating2_post"])->name("edit_user_review_rating2_post");
    Route::post("/delete-user-review-post", [AdminController::class, "delete_user_review_post"])->name("delete_user_review_post");
    Route::post("/user-review-added", [AdminController::class, "review_added"])->name("review_added");
    Route::post("/resource-review-post", [AdminController::class, "resource_review_added"])->name("resource_review_added");
    Route::post("/product-question-post", [AdminController::class, "product_question_post"])->name("product_question_post");
    Route::post("/product-answer-question-post", [AdminController::class, "user_answer_question_post"])->name("user_answer_question_post");
    Route::post("/user-review-edited-post", [AdminController::class, "review_edited_post"])->name("review_edited_post");
    Route::post("/resource-review-edited-post", [AdminController::class, "resource_review_edited_post"])->name("resource_review_edited_post");
    Route::get('/get-rating-section', [AdminController::class, 'get_rating_section'])->name('get_rating_section');
    Route::get("/user-notification", [AdminController::class, "user_notification"])->name("user_notification");
    Route::get("/user-stories", [AdminController::class, "user_stories"])->name("user_stories");
    Route::get("/user-add-stories", [AdminController::class, "user_add_stories"])->name("user_add_stories");
    Route::post("/user-delete-stories-post", [AdminController::class, "user_delete_stories_post"])->name("user_delete_stories_post");
    Route::get("/user-my-wishlist", [AdminController::class, "user_myWishlist"])->name("user_myWishlist");
    Route::post("/delete-wishlist-product-post", [AdminController::class, "delete_wishlist_product_post"])->name("delete_wishlist_product_post");
    Route::get("/user-mycomments", [AdminController::class, "user_comment"])->name("user_comment");
    Route::get("/user-my-article", [AdminController::class, "user_article"])->name("user_article");
    Route::get("/edit-user-stories/{story_id}", [AdminController::class, "edit_user_stories"])->name("edit_user_stories");
    Route::get("/user-add-article", [AdminController::class, "user_add_article"])->name("user_add_article");
    Route::post("/bio-details-post", [AdminController::class, "bio_details_post"])->name("bio_details_post");
    Route::post("/user-bio-update-post", [AdminController::class, "user_bio_update_post"])->name("user_bio_update_post");
    Route::post("/user-add-stories-post", [AdminController::class, "user_add_stories_post"])->name("user_add_stories_post");
    Route::post("/user-update-stories-publish-post", [AdminController::class, "user_update_stories_publish_post"])->name("user_update_stories_publish_post");
    Route::post("/user-edit-stories-post", [AdminController::class, "user_edit_stories_post"])->name("user_edit_stories_post");
    Route::post("/user-add-article-post", [AdminController::class, "user_add_article_post"])->name("user_add_article_post");
    Route::get("/user-check-slug", [AdminController::class, "user_check_slug"])->name("user_check_slug");
    Route::get("/user-story-check-slug", [AdminController::class, "user_story_check_slug"])->name("user_story_check_slug");
    Route::get("/fetch-userProfile-id", [AdminController::class, "fetch_userProfile_id"])->name("fetch_userProfile_id");
    Route::get("/fetch-userBioProfile-id", [AdminController::class, "fetch_userBioProfile_id"])->name("fetch_userBioProfile_id");
    Route::post("/update-userProfile-id", [AdminController::class, "update_userProfile_id"])->name("update_userProfile_id");
    Route::post("/update-userProfile-email", [AdminController::class, "update_userProfile_email"])->name("update_userProfile_email");
    Route::post("/update-userProfile-number", [AdminController::class, "update_userProfile_number"])->name("update_userProfile_number");
    Route::post("/add-healthforum-query-post", [AdminController::class, "add_health_forum_query"])->name("add_health_forum_query");
    Route::post("/user-blog-cmt-post", [AdminController::class, "user_blog_cmt_post"])->name("user_blog_cmt_post");
    Route::post("/update-user-profileimg-post", [AdminController::class, "update_user_profileimg_post"])->name("update_user_profileimg_post");
    Route::post("/user-dashboard-blog-cmt-post", [AdminController::class, "user_dashboard_blog_cmt_post"])->name("user_dashboard_blog_cmt_post");
    Route::post("/edit-user-blog-cmt-post", [AdminController::class, "edit_user_blog_cmt_post"])->name("edit_user_blog_cmt_post");
    Route::post("/like-action-shorts-post", [AdminController::class, "like_action_shorts_post"])->name("like_action_shorts_post");
    Route::get("/shorts-update-reaction", [AdminController::class, "shorts_Update_Reaction"])->name("shorts_Update_Reaction");
    Route::get("/get-shorts-like-details", [AdminController::class, "get_shorts_like_details"])->name("get_shorts_like_details");
    Route::get("/get-info-like-details", [AdminController::class, "get_info_like_details"])->name("get_info_like_details");
    Route::get("/get-listicle-like-details", [AdminController::class, "get_listicle_like_details"])->name("get_listicle_like_details");
    Route::post("/like-action-infographics-post", [AdminController::class, "like_action_infographics_post"])->name("like_action_infographics_post");
    Route::post("/like-action-listicle-post", [AdminController::class, "like_action_listicle_post"])->name("like_action_listicle_post");
    Route::post("/like-action-resource-post", [AdminController::class, "like_action_resource_post"])->name("like_action_resource_post");
    Route::post("/like-action-blog-post", [AdminController::class, "like_action_blog_post"])->name("like_action_blog_post");
    Route::get("/get-blog-likes/{blogId}", [AdminController::class, "get_blog_likes"])->name("get_blog_likes");
    Route::get("/system-generated", [AdminController::class, "system_generated"])->name("system_generated");
    Route::get("/get-helpful-data-count", [AdminController::class, "get_helpful_data_count"])->name("get_helpful_data_count");
    Route::post("/user-healthforum-ans-cmt-post", [AdminController::class, "user_healthforum_ans_cmt_post"])->name("user_healthforum_ans_cmt_post");
    Route::post("/helpful-action-post", [AdminController::class, "helpful_action_post"])->name("helpful_action_post");
    Route::get("/gloassary", [AdminController::class, "gloassary_index"])->name("gloassary");
    Route::get("/ongoing-medication", [AdminController::class, "ongoing_medication"])->name("ongoing_medication");
    Route::get("/activity-log", [AdminController::class, "activity_log"])->name("activity_log");
    // Route::get("/critical-incident-reporting",[AdminController::class, "critical_incident_reporting"])->name("critical_incident_reporting");
    Route::get("/retrive-cmt-data", [AdminController::class, "retrive_cmt_data"])->name("retrive_cmt_data");
    Route::get("/retrive-endo-data", [AdminController::class, "retrive_endo_data"])->name("retrive_endo_data");
    Route::post("/endrosment-post", [AdminController::class, "endrosment_action_post"])->name("endrosment_action_post");
    Route::post("/undrosment-post", [AdminController::class, "undrosment_action_post"])->name("undrosment_action_post");
    Route::get("/retrive-endose-list", [AdminController::class, "retrive_endose_list"])->name("retrive_endose_list");
    Route::post("add-user-resources-post", [ResourcesController::class, "add_user_resources_post"])->name("add_user_resources_post");
});

Route::group(['middleware' => ['user.loginredirect', 'backfire']], function () {
    Route::get("/godsownchild-login", [AdminController::class, "homepage_login"])->name("homepage_login");
    Route::get("/godsownchild-signup", [AdminController::class, "homepage_signup"])->name("homepage_signup");
    Route::get("/user-forgot-password", [AdminController::class, "user_forgot_password"])->name("user_forgot_password");
    Route::get("/retrive-no-data", [AdminController::class, "retrive_no_data"])->name("retrive_no_data");
    Route::get("/retrive-email-data", [AdminController::class, "retrive_email_data"])->name("retrive_email_data");
    Route::get("/user-forgot-password-success", [AdminController::class, "user_forgot_password_success"])->name("user_forgot_password_success");
    Route::post("/user-forgot-password-otp-post", [AdminController::class, "user_forgot_password_otp_post"])->name("user_forgot_password_otp_post");
    Route::get("/user-forgot-password-otp", [AdminController::class, "user_forgot_password_otp"])->name("user_forgot_password_otp");
    Route::post("/user-forgot-otp-verification", [AdminController::class, "forgot_otp_verification"])->name("forgot_otp_verification");
    Route::get("/user-reset-password", [AdminController::class, "user_reset_password"])->name("user_reset_password");
    Route::post("/user-reset-password-post", [AdminController::class, "user_reset_password_post"])->name("user_reset_password_post");
    Route::get("/user-reset-password-success", [AdminController::class, "user_reset_password_success"])->name("user_reset_password_success");
    Route::post("/user-login-post/{source?}", [AdminController::class, "homepage_login_post"])->name("homepage_login_post");
});

Route::group(['middleware' => ['user.logoutredirect', 'backfire']], function () {
    Route::get("/user-logout-post", [AdminController::class, "homepage_logout_post"])->name("homepage_logout_post");
});
Route::group(['middleware' => ['user.loginsessionredirect']], function () {
    Route::post('/resend-otp', [AdminController::class, 'resendOtp'])->name('resend_otp');
    Route::post('/resend-user-otp', [AdminController::class, 'resendUserOtp'])->name('resend_user_otp');
    Route::post('/update-temp-otp-status', [AdminController::class, 'update_temp_otp_status'])->name('update_temp_otp_status');
    Route::post('/update-user-otp-status', [AdminController::class, 'update_user_otp_status'])->name('update_user_otp_status');
    Route::post('/verify-otp', [AdminController::class, 'verifyOtp'])->name('verifyOtp');
    Route::get('/get-otp-resend-time', [AdminController::class, 'getOtpResendTime'])->name('getOtpResendTime');
    Route::get("/user-details-form", [AdminController::class, "user_details_form"])->name("user_details_form");
    Route::post("/user-details-form-post", [AdminController::class, "user_details_form_post"])->name("user_details_form_post");

    // Route::get("/otp-verification", [AdminController::class, "homepage_login_otp"])->name("homepage_login_otp");
});

// Frontend view route start
Route::group(['middleware' => ['user.redirect', 'backfire']], function () {
    // myprofile
    Route::post('/update-delivery-address', [HomepageController::class, 'updateDeliveryAddress']);
    Route::post("/user-add-address-post", [HomepageController::class, "user_add_address_post"])->name("user_add_address_post");
    Route::post("/user-update-address-post", [HomepageController::class, "user_update_address_post"])->name("user_update_address_post");
    Route::get("/get-checkout-products", [HomepageController::class, "getCheckoutProducts"])->name("get_checkout_products");

    Route::get("/my-profile/{tab?}", [HomepageController::class, "my_profile"])->name("my_profile");
    Route::get("/health-forum", [AdminController::class, "homepage_health_forum"])->name("homepage_health_forum");
    Route::get("/health-forum-list", [AdminController::class, "health_forum"])->name("health_forum");
    Route::get('/health-forum-details/{query_id?}', [AdminController::class, "health_forum_details"])->name("health_forum_details");
    Route::post('/add-query-answer-post', [AdminController::class, "add_query_answer_post"])->name("add_query_answer_post");

    // Route::get("/signup", [AdminController::class, "homepage_signup"])->name("homepage_signup");
    // Route::post("/signup-post", [AdminController::class, "homepage_signup_post"])->name("homepage_signup_post");
    Route::get('/', [HomepageController::class, "index"])->name("Index");
    Route::get('/blog-details/{tags}/{id}', [HomepageController::class, "blog_details"])->name("blog_details");
    Route::get('/shop-by-category', [HomepageController::class, "shop_by_category"])->name("sCategory");
    Route::get('/shop-by-intervention', [HomepageController::class, "shop_by_intervention"])->name("sIntervention");
    Route::get('/product-by-category/{product_id}', [HomepageController::class, "product_category"])->name('product_category');
    Route::get('/product-by-intervention/{product_id}', [HomepageController::class, "product_intervention"])->name('product_intervention');
    // Adding product to wishlist
    Route::post('/add-to-wishlist/{product_id}', [HomepageController::class, "add_to_wishlist"])->name("add_to_wishlist");
    Route::post('/remove_from_wishlist/{product_id}', [HomepageController::class, "remove_from_wishlist"])->name("remove_from_wishlist");
    // author writer route
    Route::get("/contributors", [HomepageController::class, "homepage_all_author"])->name("homepage_all_author");
    Route::get("/contributor/{aid}", [HomepageController::class, "single_author"])->name("single_author");
    Route::match(['get', 'post'], "/all-article", [HomepageController::class, "homepage_artical"])->name("homepage_artical");
    Route::get("/searchresult", [HomepageController::class, "homepage_searchresult"])->name("homepage_searchresult");
    Route::get("/contact", [HomepageController::class, "homepage_contact"])->name("homepage_contact");
    Route::get("/privacy", [HomepageController::class, "homepage_privacy"])->name("homepage_privacy");
    Route::get("/termconditions", [HomepageController::class, "homepage_termconditions"])->name("homepage_termconditions");
    Route::get("/shorts", [HomepageController::class, "homepage_shorts"])->name("homepage_shorts");
    // web.php
    Route::get("/resources-details/{resources_name?}", [AdminController::class, "resources_details"])->name("resources_details");
    Route::get('/short-details-internal/{short_id}', [HomepageController::class, 'short_details_internal'])->name('short_details_internal');
    Route::get('/listicle-details-internal/{listicle_id}', [HomepageController::class, 'listicle_details_internal'])->name('listicle_details_internal');
    Route::get('/infographics-details-internal/{infographics_id}', [HomepageController::class, 'infographics_details_internal'])->name('infographics_details_internal');
    Route::match(['get', 'post'], "/shorts-search", [HomepageController::class, "shorts_search_filter"])->name("shorts_search_filter");
    Route::match(['get', 'post'], "/infographics-search", [HomepageController::class, "infographics_search_filter"])->name("infographics_search_filter");
    Route::match(['get', 'post'], "/resources-search", [HomepageController::class, "resources_search_filter"])->name("resources_search_filter");
    Route::match(['get', 'post'], '/search-listicles', [HomepageController::class, 'search_listicles'])->name('search_listicles');
    Route::get("/short-filter", [HomepageController::class, "homepage_shorts_filter"])->name("homepage_shorts_filter");
    Route::get("/info-filter", [HomepageController::class, "homepage_info_filter"])->name("homepage_info_filter");
    Route::get("/listicle-filter", [HomepageController::class, "homepage_listicle_filter"])->name("homepage_listicle_filter");
    Route::match(['get', 'post'], "/search-page/{source?}", [HomepageController::class, "homepage_search_page"])->name("homepage_search_page");
    Route::get('/frontend-error-page', [HomepageController::class, 'frontend_error_page'])->name('frontend_error_page');
    Route::get('/coming-soon-page-p', [HomepageController::class, 'coming_soon_page_p'])->name('coming_soon_page_p');
    Route::get('/coming-soon-page-e', [HomepageController::class, 'coming_soon_page_e'])->name('coming_soon_page_e');
    Route::get('/stories', [HomepageController::class, 'all_stories'])->name('stories');
    Route::get('/all-stories', [HomepageController::class, 'all_stories_list'])->name('all_stories_list');
    Route::get('/story/{story_slug}', [HomepageController::class, 'story_details'])->name('story_details');
    Route::get('/newstories', [HomepageController::class, 'new_stories'])->name('newstories');
    Route::get('/newallstories', [HomepageController::class, 'new_all_stories'])->name('newallstories');
    Route::get('/newstoriesinner', [HomepageController::class, 'new_story_details_static'])->name('newstoriesinner_static');
    Route::get('/newstories/{story_slug}', [HomepageController::class, 'new_story_details'])->name('newstoriesinner');
    Route::get('/demo-page', [HomepageController::class, 'demo_page'])->name('demo_page');
    Route::get('/get-states-by-country/{id}', [HomepageController::class, 'get_states_by_country']);
    Route::get('/get-country', [HomepageController::class, 'get_country']);
    Route::get('/get-state', [HomepageController::class, 'get_states']);
    Route::get('/get-city-by-state/{id}', [HomepageController::class, 'get_city_by_state']);
    Route::get('/info-graphics', [HomepageController::class, 'info_graphics'])->name('info_graphics');
    Route::get('/listicles', [HomepageController::class, 'listicles'])->name('listicles');
    Route::post('/add-user-form', [HomepageController::class, 'add_user_form'])->name('add_user_form');
    Route::post('/check-email-exist', [HomepageController::class, 'check_email_exist'])->name('check_email_exist');
    Route::post("/subscribe-by-email", [HomepageController::class, "sub_by_email"])->name("sub_by_email");
    Route::post('/check-number-exist', [HomepageController::class, 'check_number_exist'])->name('check_number_exist');
    Route::post("/sub-by-number", [HomepageController::class, "sub_by_number"])->name("sub_by_number");
    Route::get("/success-page", [HomepageController::class, "success_page"])->name("success_page");
    Route::get("/form-success-page", [HomepageController::class, "form_success_page"])->name("form_success_page");
    Route::post("/contact-form", [HomepageController::class, "contact_form"])->name("contact_form");
    Route::get("/help-center", [HomepageController::class, "help_center"])->name("help_center");
    Route::get("/payments", [HomepageController::class, "payments"])->name("payments");
    Route::get("/journals", [HomepageController::class, "journals"])->name("journals");
    Route::get("/idea-vault", [HomepageController::class, "ideavault"])->name("idea_vault");
    Route::get("/scheduler", [HomepageController::class, "scheduler"])->name("scheduler");
    Route::get("/cancellation-returns", [HomepageController::class, "cancellation_returns"])->name("cancellation_returns");

    // Route::get("/resources", [HomepageController::class, "homepage_resources_new"])->name("homepage_resources");
    Route::get("/downloadables", [HomepageController::class, "homepage_landing_resources"])->name("homepage_resources");
    Route::get("/all-downloadables", [HomepageController::class, "downloadables_resource"])->name("downloadables_resource");
    Route::post('/download-resource', [HomepageController::class, 'downloadResource'])->name('download_resource');
    Route::get('/download-resource-check', [HomepageController::class, 'download_resource_check'])->name('download_resource_check');

    Route::get("/resource-option-filter", [HomepageController::class, "resource_option_filter"])->name("resource_option_filter");
    Route::match(['get', 'post'], "/resource-by-category", [HomepageController::class, "resource_by_category"]);
    // Route::match(['get', 'post'], '/resource-by-category', 'YourController@resource_by_category')->name('resource_by_category');

    // Route for update all the blog to draft with set publish date is null.
    Route::get('/update-data', [HomepageController::class, "updateData"]);
    Route::get('/Join-the-community', [HomepageController::class, "user_Form"])->name('user_From');
    Route::get('/check-name-slug', [HomepageController::class, 'check_name_slug'])->name('check_name_slug');
    Route::get('/check-email-form', [HomepageController::class, 'check_email_form'])->name('check_email_form');
    Route::get('/getUserReg-Data', [HomepageController::class, 'get_User_Reg_Data'])->name('get_User_Reg_Data');

    Route::get('/update-id', [HomepageController::class, "updateAuthorId"]);
    Route::get('/update-time', [HomepageController::class, "updateTime"]);
    Route::get('/about-us', [HomepageController::class, "about_us"])->name('about_us');
    Route::get('/get-image-description', [HomepageController::class, "get_image_description"]);

    Route::match(['get', 'post'], "/article-search", [HomepageController::class, "blog_search"])->name("blog_search");

    // view product
    Route::get('/product/{product_name?}/{product_key?}', [HomepageController::class, "view_product"])->name("view_product");
    Route::get('/get-product-review-rating', [HomepageController::class, "get_product_review_rating"])->name("get_product_review_rating");
    // view article
    Route::get('article/{article_name?}', [HomepageController::class, "view_blog"])->name("view_blogs");

    // json return for frontend start

    // return all product list
    Route::get('/products', [HomepageController::class, "product_homepage"])->name("product_homepage");
    Route::get('/all-product', [HomepageController::class, "all_product"])->name("all_product");
    Route::get('/intervention/{intervention_id}', [HomepageController::class, "product_related_intervention"])->name("product_related_intervention");

    // search products
    Route::match(['get', 'post'], "/all-product-search", [HomepageController::class, "all_product_search_filter"])->name("all_product_search_filter");

    //single product by product key
    Route::get('/single-product/{product_key?}', [HomepageController::class, "single_product"]);
    // single product image by product key
    Route::get('/single-product-images/{product_id}', [HomepageController::class, "single_product_images"]);
    // return all category list
    Route::get('/category', [HomepageController::class, "all_category"]);
    // return all intervention list
    Route::get('/intervention', [HomepageController::class, "all_intervention"]);
    // return all product image from db
    Route::get('/product-images', [HomepageController::class, "all_prod_images"]);
    // return main product image of the product (single image)
    Route::get('/product-images/{product_id}', [HomepageController::class, "prod_images_id"]);
    //return single product bullets
    Route::get('/single-product-bullets/{product_id}', [HomepageController::class, "single_product_bullets"]);
    // return single product badges
    Route::get('/single-product-badge/{product_id}', [HomepageController::class, "single_product_badge"]);
    // return single product intervention
    Route::get('/single-product-intervention/{product_id}', [HomepageController::class, "single_product_intervention"]);
    // json return for frontend end
    // Adding Cart route
    Route::get('/cart', [HomepageController::class, "cart_page"])->name("cart_page");
    Route::get('/cart-count-fetch', [HomepageController::class, "cartCountFetch"])->name("cart_count_fetch");
    Route::post('/add-to-cart/{item_id}/{item_type}', [HomepageController::class, "add_to_cart"])->name("add_to_cart");
    Route::post('/add-to-cart-update-offcanvas/{item_id}/{item_type}', [HomepageController::class, "add_to_cart_update_offcanvas"])->name("add_to_cart_update_offcanvas");
    Route::post('/delete-from-cart/{id}/{item_type?}', [HomepageController::class, "delete_from_cart"])->name("delete_from_cart");
    Route::post('/add-to-cartsaveforlater/{cart_id}', [HomepageController::class, "add_to_cartsaveforlater"])->name("add_to_cartsaveforlater");
    Route::post('/move-back-to-cart/{csfl_id}', [HomepageController::class, "move_back_to_cart"])->name("move_back_to_cart");
    Route::post('/delete-cart-save-for-later/{csfl_id}', [HomepageController::class, "delete_cart_save_for_later"])->name("delete_cart_save_for_later");

    Route::post('/update-product-quantity', [HomepageController::class, "update_product_quantity"])->name("update_product_quantity");
    Route::get('/product-checkout/{item_id?}/{item_type?}', [HomepageController::class, "product_checkout_page"])->name("product_checkout_page");
    Route::get('/order-success', [HomepageController::class, "order_success"])->name("order_success");

    // adding filter Route
    Route::post('/search-filter', [HomepageController::class, "search_filter"])->name("search_filter");
    Route::post('/gst-details-submit-post', [HomepageController::class, "gst_details_submit_post"])->name("gst_details_submit_post");
    Route::post('/gst-details-update', [HomepageController::class, "gst_details_update"])->name("gst_details_update");
    // front end coupon 
    Route::post('apply-coupon', [HomePageController::class, "applyCoupon"])->name("apply_coupon");
    Route::post('remove-coupon', [HomePageController::class, "removeCoupon"])->name("remove_coupon");


    // User Dependants Controller
    Route::get("/user-dependants", [UserDependantsController::class, "userDependants"])->name("user_dependants");
    Route::post('/dependant-personal-info', [UserDependantsController::class, "dependantPersonalInfo"])->name("dependant_personal_info");
    Route::post('/dependant-emergency-contacts', [UserDependantsController::class, "dependantEmergencyContact"])->name("dependant_emergency_contacts");
    Route::post('/dependant-govt-id', [UserDependantsController::class, "dependantGovtId"])->name("dependant_govt_id");
    Route::post('/dependant-special-challenges', [UserDependantsController::class, "dependantSpecialChallenges"])->name("dependant_special_challenges");
    Route::post('/dependant-allergies', [UserDependantsController::class, "dependantsAllergies"])->name("dependant_allergies");
    Route::post('/dependant-profile-image-upload', [UserDependantsController::class, "dependantImageUpdate"])->name("dependant_profile_image_upload");

    Route::get("/health-care-records", [HealthCareRecordsController::class, "healthCareRecords"])->name("health_care_records");
    Route::post("/add-health-care-records", [HealthCareRecordsController::class, "addHealthCareRecords"])->name("add_health_care_records");
    Route::post("/delete-health-care-records/{hrId}", [HealthCareRecordsController::class, "softDeleteHealthRecords"])->name("delete_health_care_records");
    Route::get('/health-record-collaborater-search', [HealthCareRecordsController::class, 'healthRecordCollaboraterSearch'])->name('health_record_collaborater_search');
    Route::post('/add-health-record-collaborater', [HealthCareRecordsController::class, 'addHealthRecordCollaborater'])->name('add_health_record_collaborater');
    Route::get("/find-health-record-by-id", [HealthCareRecordsController::class, "findHealthRecordById"])->name("find_health_record_by_id");
    Route::post('/update-health-records', [HealthCareRecordsController::class, 'updateHealthCareRecords'])->name('update_health_care_records');
    Route::get("/track-collaborations", [HealthCareRecordsController::class, "trackCollaborations"])->name("track_collaborations");
    Route::post("/collaboration-status-update", [HealthCareRecordsController::class, "collaborationStatusUpdate"])->name("collaboration_status_update");
    Route::get("/get-collaborations", [HealthCareRecordsController::class, "getCollaborations"])->name("get_collaborations");
    Route::post("/add-health-record-comments/{hrId}", [HealthCareRecordsController::class, "addHealthRecordComments"])->name("add-health-record_comments");
    Route::get("/get-health-record-comments/{hrId}", [HealthCareRecordsController::class, "getHealthRecordComments"])->name("get-health-record_comments");


    // All the routes of development plan
    Route::get("/development-adl-goals", [DevelopmentalPlansController::class, "development_adl_goals"])->name("development_adl_goals");
    Route::post("/add-developmental-plan", [DevelopmentalPlansController::class, "addDevelopmentalPlans"])->name("add_developmental_plan");
    Route::post("/delete-developmental-plan/{dpId}", [DevelopmentalPlansController::class, "softDeleteDevelopmentalPlans"])->name("delete_developmental_plan");
    Route::get("/find-developmental-plan-by-id", [DevelopmentalPlansController::class, "findDevelopmentalPlanById"])->name("find_developmental_plan_by_id");
    Route::post('/update-developmental-plans', [DevelopmentalPlansController::class, 'updateDevelopmentalPlans'])->name('update_developmental_plans');
    Route::get('/developmental-plan-collaborater-search', [DevelopmentalPlansController::class, 'developmentalPlanCollaboraterSearch'])->name('developmental_plan_collaborater_search');
    Route::post('/add-developmental-plan-collaborater', [DevelopmentalPlansController::class, 'addDevelopmentalPlanCollaborater'])->name('add_developmental_plan_collaborater');
    Route::get("/development-collaborations", [DevelopmentalPlansController::class, "developmentalCollaborations"])->name("development_collaborations");
    Route::post("/developmental-plan-collaboration-status-update", [DevelopmentalPlansController::class, "collaborationStatusUpdate"])->name("developmental_plan_collaboration_status_update");
    Route::get("/get-collaborations-developmental-plan", [DevelopmentalPlansController::class, "getCollaborationsDevelopmentalPlans"])->name("get_collaborations_developmental_plan");
    Route::post("/add-developmental-plan-comments/{dpId}", [DevelopmentalPlansController::class, "addDevelopmentalPlanComments"])->name("add_developmental_plan_comments");
    Route::get("/get-developmental-plan-comments/{dpId}", [DevelopmentalPlansController::class, "getDevelopmentalPlanComments"])->name("get_developmental_plan_comments");


    // All the routes of Medication
    Route::get("/medication", [MedicationController::class, "medication"])->name("medication");
    Route::post("/add-medication", [MedicationController::class, "addMedication"])->name("add_medication");
    Route::post("/delete-medication/{mdId}", [MedicationController::class, "softDeleteMedications"])->name("delete_medication");
    Route::get("/daily-activity-collaboration", [MedicationController::class, "dailyActivityCollaboration"])->name("daily_activity_collaboration");
    Route::get('/medication-collaborater-search', [MedicationController::class, 'medicationCollaboraterSearch'])->name('medication_collaborater_search');
    Route::post('/add-medication-collaborater', [MedicationController::class, 'addMedicationCollaborater'])->name('add_medication_collaborater');
    Route::post("/medication-collaboration-status-update", [MedicationController::class, "collaborationStatusUpdate"])->name("medication_collaboration_status_update");
    Route::get("/get-collaborations-medication", [MedicationController::class, "getCollaborationsMedication"])->name("get_collaborations_medication");
    Route::post("/add-medication-comments/{mdId}", [MedicationController::class, "addMedicationComments"])->name("add_medication_comments");
    Route::get("/get-medication-comments/{mdId}", [MedicationController::class, "getMedicationComments"])->name("get_medication_comments");

});

// Authenticate::routes();
Route::get("/admin", [AdminController::class, "index"])->name("index");
Route::post("/login-post", [AdminController::class, "login_post"])->name("login_post");
Route::get("/log-off", [AdminController::class, "log_off"])->name("log_off");
// Outer Auth::routes();
Route::get("/forgot-password", [AdminController::class, "forgot_password"])->name("forgot_password");
Route::get("/reset-password", [AdminController::class, "reset_password"])->name("reset_password");
Route::get("/reset-success", [AdminController::class, "reset_success"])->name("reset_success");

Route::group(['middleware' => ['userAccess', 'admin.redirect'], 'prefix' => "admin"], function () {

    // Dashboard Routes
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    // Manage Blogs All Route
    // New added start
    Route::get('/manage-blogs/{id?}', [BlogController::class, 'manage_blogs'])->name('manage_blogs');
    Route::get('/manage-blog/{Nstatus?}', [BlogController::class, 'manage_blog'])->name('manage_blog');
    Route::get('/manage-review-blogs/{id?}', [BlogController::class, 'manage_review_blogs'])->name('manage_review_blogs');
    Route::get('/manage-user-published-blogs/{id?}', [BlogController::class, 'manage_user_published_blogs'])->name('manage_user_published_blogs');
    Route::get('/manage-review-blogs-tabs/{Nstatus?}', [BlogController::class, 'manage_review_blogs_tab'])->name('manage_review_blogs_tab');
    Route::post('/update-blog-status', [BlogController::class, 'update_blog_status'])->name('update_blog_status');
    Route::post('/review-blog-filter', [BlogController::class, 'review_blog_filter'])->name('review_blog_filter');

    // New added end
    // Manage Stories All Route   edit_stories
    Route::get('/manage-stories', [StoryController::class, 'manage_stories'])->name('manage_stories');
    Route::get('/edit-stories/{story_id}/{source?}', [StoryController::class, 'edit_stories'])->name('edit_stories');
    Route::post('/update-story-status-post', [StoryController::class, 'update_story_status_post'])->name('update_story_status_post');

    // Manage Comments All Route
    // New added start
    Route::get('/manage-comments', [ProductController::class, 'manage_comments'])->name('manage_comments');
    // New added end
    Route::get('/manage-shorts/{Nstatus?}', [ShortsController::class, 'manage_shorts'])->name('manage_shorts');
    Route::get('/manage-interest', [ProductController::class, 'manage_interest'])->name('manage_interest');
    // manage Breaking News All Route
    Route::get('/manage-news', [BreakingNewsController::class, 'manage_breakingNews'])->name('manage_breakingNews');
    Route::get('/add-news', [BreakingNewsController::class, 'add_news'])->name('add_news');
    Route::get('/check-news-slug', [BreakingNewsController::class, 'check_news_slug'])->name('check_news_slug');
    Route::post('/add-news-post', [BreakingNewsController::class, 'add_news_post'])->name('add_news_post');
    Route::get('/edit-news/{news_id}', [BreakingNewsController::class, 'edit_news'])->name('edit_news');
    Route::post('/edit-news-post', [BreakingNewsController::class, 'edit_news_post'])->name('edit_news_post');
    Route::post('/delete-news-post', [BreakingNewsController::class, 'delete_news_post'])->name('delete_news_post');

    // New added end
    // Manage Blog Category All Route
    Route::get('/manage-blog-category', [BlogController::class, 'manage_blog_category'])->name('manage_blog_category');
    Route::get('/add-blog-category', [BlogController::class, 'add_blog_category'])->name('add_blog_category');
    Route::post('/add-blog-category-post', [BlogController::class, 'add_blog_category_post'])->name('add_blog_category_post');
    Route::get('/get-blog-category-details/{blogcategory_id}', [BlogController::class, 'get_blog_category_details'])->name('get_blog_category_details');
    Route::post('/delete-blog-category-post', [BlogController::class, 'delete_blog_category_post'])->name('delete_blog_category_post');
    Route::get('/edit-blog-category/{blog_category_id}', [BlogController::class, 'edit_blog_category'])->name('edit_blog_category');
    Route::post('/edit-blog-category-post', [BlogController::class, 'edit_blog_category_post'])->name('edit_blog_category_post');

    //Manage Blogs all Routes
    Route::get('/add-blog', [BlogController::class, 'add_blog'])->name('add_blog');
    Route::get('/api-tags', [ProductController::class, 'retrive_tags'])->name('retrive_tags');
    Route::post('/add-blog-post', [BlogController::class, 'add_blog_post'])->name('add_blog_post');
    Route::post('/delete-blog-post/{status}', [BlogController::class, 'delete_blog_post'])->name('delete_blog_post');
    Route::get('/get-blog-details/{blog_id}', [BlogController::class, 'get_blog_details'])->name('get_blog_details');
    Route::get('/edit-blog/{blog_id}/{source?}', [BlogController::class, 'edit_blog'])->name('edit_blog');
    Route::post('/edit-blog-post', [BlogController::class, 'edit_blog_post'])->name('edit_blog_post');
    Route::post('/blog-filter', [BlogController::class, 'blog_filter'])->name('blog_filter');
    Route::get('/check-slug', [BlogController::class, 'check_slug'])->name('check_slug');
    Route::post('/update-blog-visibilty', [BlogController::class, 'update_blog_visibilty']);
    Route::post('/update-comment-visibilty', [ProductController::class, 'update_comment_visibilty']);

    // Manage Short's All Route
    Route::get('/add-shorts', [ShortsController::class, 'add_shorts'])->name('add_shorts');
    Route::post('/add-shorts-post', [ShortsController::class, 'add_shorts_post'])->name('add_shorts_post');
    Route::get('/edit-shorts/{shorts_id}', [ShortsController::class, 'edit_shorts'])->name('edit_shorts');
    Route::post('/edit-shorts-post', [ShortsController::class, 'edit_shorts_post'])->name('edit_shorts_post');
    Route::post('/delete-shorts-post', [ShortsController::class, 'delete_shorts_post'])->name('delete_shorts_post');
    Route::post('/shorts-filter', [ShortsController::class, 'shorts_filter'])->name('shorts_filter');
    Route::post('/update-shots-visibilty', [ShortsController::class, 'update_shots_visibilty']);

    // Manage interest's All Route
    Route::get('/add-interest', [ProductController::class, 'add_interest'])->name('add_interest');
    Route::post('/add-interest-post', [ProductController::class, 'add_interest_post'])->name('add_interest_post');
    Route::get('/edit-interest/{interest_id}', [ProductController::class, 'edit_interest'])->name('edit_interest');
    Route::post('/edit-interest-post', [ProductController::class, 'edit_interest_post'])->name('edit_interest_post');
    Route::post('/delete-interest-post', [ProductController::class, 'delete_interest_post'])->name('delete_interest_post');

    // Manage Glossary's All Route
    Route::get('/manage-glossary', [GlossaryController::class, 'manage_glossary'])->name('manage_glossary');
    Route::get('/add-gloassary', [GlossaryController::class, 'add_gloassary'])->name('add_gloassary');
    Route::post('/add-gloassary-post', [GlossaryController::class, 'add_gloassary_post'])->name('add_gloassary_post');
    Route::get('/edit-gloassary/{gloassary_id}', [GlossaryController::class, 'edit_gloassary'])->name('edit_gloassary');
    Route::post('/edit-gloassary-post', [GlossaryController::class, 'edit_gloassary_post'])->name('edit_gloassary_post');
    Route::post('/delete-gloassary-post', [GlossaryController::class, 'delete_gloassary_post'])->name('delete_gloassary_post');

    // Manage Newsletter All Routes delete_News_sub
    Route::get('/manage-newsletter', [ProductController::class, 'manage_newsletter'])->name('manage_newsletter');
    Route::get('/add-newsletter', [ProductController::class, 'add_newsletter'])->name('add_newsletter');
    Route::post('/newsletter-filter', [ProductController::class, 'newsletter_filter'])->name('newsletter_filter');
    Route::post('/subscribe-by-email-admin', [ProductController::class, 'sub_by_email_admin'])->name('sub_by_email_admin');
    Route::post('/delete-News-sub', [ProductController::class, 'delete_News_sub'])->name('delete_News_sub');
    Route::post('/update-news-subscription-status', [ProductController::class, 'update_news_status']);
    Route::post('/check-email-with-type', [ProductController::class, 'check_email_with_type'])->name('check_email_with_type');

    // Manage List All Routes
    Route::get('/manage-list/{Nstatus?}', [ListicleController::class, 'manage_list'])->name('manage_list');
    Route::get('/add-list', [ListicleController::class, 'add_lists'])->name('add_lists');
    Route::post('/add-list-post', [ListicleController::class, 'add_lists_post'])->name('add_lists_post');
    Route::get('/edit-list/{list_id}', [ListicleController::class, 'edit_list'])->name('edit_list');
    Route::post('/edit-list-post', [ListicleController::class, 'edit_list_post'])->name('edit_list_post');
    Route::post('/delete-list-post', [ListicleController::class, 'delete_list_post'])->name('delete_list_post');
    Route::post('/list-filter', [ListicleController::class, 'list_filter'])->name('list_filter');
    Route::get('/get-list-gallery/{list_id}', [ListicleController::class, 'get_list_gallery'])->name('get_list_gallery');
    Route::post('/update-list-visibilty', [ListicleController::class, 'update_list_visibilty']);

    // Manage List All Routes
    Route::get('/manage-info-graphics/{Nstatus?}', [InfoGraphicsController::class, 'manage_info_graphics'])->name('manage_info_graphics');
    Route::get('/add-info-graphics', [InfoGraphicsController::class, 'add_info_graphics'])->name('add_info_graphics');
    Route::post('/add-info-graphics-post', [InfoGraphicsController::class, 'add_info_graphics_post'])->name('add_info_graphics_post');
    Route::get('/edit-info-graphics/{info_id}', [InfoGraphicsController::class, 'edit_info_graphics'])->name('edit_info_graphics');
    Route::post('/edit-info-graphics-post', [InfoGraphicsController::class, 'edit_info_graphics_post'])->name('edit_info_graphics_post');
    Route::post('/delete-infographics-post', [InfoGraphicsController::class, 'delete_infographics_post'])->name('delete_infographics_post');
    Route::post('/info-filter', [InfoGraphicsController::class, 'info_filter'])->name('info_filter');
    Route::post('/update-info-graphics-visibilty', [InfoGraphicsController::class, 'update_info_graphics_visibilty']);

    // Manage Whatapp All Routes
    Route::get('/manage-whatapp', [ProductController::class, 'manage_whatapp'])->name('manage_whatapp');
    Route::get('/add-whatapp', [ProductController::class, 'add_whatapp'])->name('add_whatapp');
    Route::post('/whatapp-filter', [ProductController::class, 'whatapp_filter'])->name('whatapp_filter');
    Route::post('/subscribe-by-number-admin', [ProductController::class, 'sub_by_number_admin'])->name('sub_by_number_admin');
    Route::post('/delete-wp-sub', [ProductController::class, 'delete_wp_sub'])->name('delete_wp_sub');
    Route::post('/update-wp-subscription-status', [ProductController::class, 'update_wp_status']);
    Route::post('/check-number-with-type', [ProductController::class, 'check_number_with_type'])->name('check_number_with_type');

    // Manage Event All Routes
    Route::get('/manage-admin-event', [ProductController::class, 'manage_event'])->name('manage_admin_event');

    // Manage resource All Routes
    Route::get('/manage-resource/{id?}', [ResourcesController::class, 'manage_resource'])->name('manage_resource');
    Route::post('/resource-category-filter-post', [ProductController::class, 'resource_category_filter_post'])->name('resource_category_filter_post');
    Route::get('/add-resource', [ResourcesController::class, 'add_resource'])->name('add_resource');
    Route::post('/add-resource-post', [ResourcesController::class, 'add_resource_post'])->name('add_resource_post');
    Route::get('/edit-resource/{res_id}', [ResourcesController::class, 'edit_resource'])->name('edit_resource');
    Route::post('/edit-resource-post', [ResourcesController::class, 'edit_resource_post'])->name('edit_resource_post');
    Route::post('/delete-resource-post', [ResourcesController::class, 'delete_resource_post'])->name('delete_resource_post');
    Route::post('/resource-filter', [ResourcesController::class, 'resource_filter'])->name('resource_filter');
    Route::post('/update-resource-visibilty', [ResourcesController::class, 'update_resource_visibilty']);

    Route::get('/manage-resource-category', [ProductController::class, 'manage_resource_category'])->name('manage_resource_category');
    Route::get('/add-category-resource', [ProductController::class, 'add_category_resource'])->name('add_category_resource');
    Route::post('/add-category-resource-post', [ProductController::class, 'add_category_resource_post'])->name('add_category_resource_post');
    Route::get('/edit-category-resource/{resource_category_id}', [ProductController::class, 'edit_resource_category'])->name('edit_resource_category');
    Route::post('/edit-category-resource-post', [ProductController::class, 'edit_category_resource_post'])->name('edit_category_resource_post');
    Route::post('/delete-category-resource-post', [ProductController::class, 'delete_category_resource_post'])->name('delete_category_resource_post');

    Route::get('/manage-resource-contributers', [ProductController::class, 'manage_resource_contributers'])->name('manage_resource_contributers');
    Route::get('/manage-resource-comments', [ProductController::class, 'manage_resource_comments'])->name('manage_resource_comments');
    Route::get('/manage-resource-setting', [ProductController::class, 'manage_resource_setting'])->name('manage_resource_setting');
    Route::get('/manage-user-resource/{Nstatus?}', [ResourcesController::class, 'manage_user_resource'])->name('manage_user_resource');
    Route::get('/manage-user-resource-tabs/{Nstatus?}', [ResourcesController::class, 'manage_user_resource_tab'])->name('manage_user_resource_tab');
    Route::get('/edit-user-resource/{resource_id}/{source?}', [ResourcesController::class, 'edit_user_resource'])->name('edit_user_resource');

    Route::get('/manage-contactus-Form', [ProductController::class, 'manage_contactus_form'])->name('manage_contactus_form');
    Route::get('/contactus-message/{id}', [ProductController::class, 'contactus_message']);
    Route::post('/delete-contactus-data', [ProductController::class, 'delete_conatctus_data_post'])->name('delete_conatctus_data_post');

    // Manage Gloassary All Route
    Route::get("/manage-gloassary", [AdminController::class, "manage_gloassary"])->name("manage_gloassary");


    // Manage Product All Route
    // Route::get('/manage-product', [ProductController::class, 'manage_product'])->name('manage_product');
    Route::get('/manage-product/{id?}/{filter_form?}', [ProductController::class, 'manage_product'])->name('manage_product');

    Route::post('/product-filter', [ProductController::class, 'product_filter'])->name('product_filter');

    Route::post('/product-pub-filter', [ProductController::class, 'update_filter_pub'])->name('pub_Filter');
    Route::post('/product-sch-filter', [ProductController::class, 'update_filter_sch'])->name('sch_Filter');
    Route::post('/product-drf-filter', [ProductController::class, 'update_filter_drf'])->name('drf_Filter');
    Route::post('/product-hidden-filter', [ProductController::class, 'update_filter_hidden'])->name('hidden_Filter');

    // Route::get('/add-product', [ProductController::class, 'add_product'])->name('add_product');
    // Route::post('/add-product-post', [ProductController::class, 'add_product_post'])->name('add_product_post');
    Route::get('/add-simple-product', [ProductController::class, 'add_simple_product'])->name('add_simple_product');
    Route::get('/check-product-slug', [ProductController::class, 'check_product_slug'])->name('check_product_slug');
    Route::post('/add-simple-product-post', [ProductController::class, 'add_simple_product_post'])->name('add_simple_product_post');
    Route::get('/check-validate-sku-code', [ProductController::class, 'check_validate_sku_code'])->name('check_validate_sku_code');
    Route::get('/check-validate-ean-code', [ProductController::class, 'check_validate_ean_code'])->name('check_validate_ean_code');
    Route::get('/check-validate-sku-code-edit', [ProductController::class, 'check_validate_sku_code_edit_product'])->name('check_validate_sku_code_edit_product');
    Route::get('/check-validate-ean-code-edit', [ProductController::class, 'check_validate_ean_code_edit_product'])->name('check_validate_ean_code_edit_product');
    // Route::get('/edit-simple-product/{product_id}', [ProductController::class, 'edit_simple_product'])->name('edit_simple_product');route('clone_data')

    // Route::post('/clone-data', [ProductController::class, 'clone_data'])->name('clone_data');
    Route::get('/fetch-product-details/{productId}', [ProductController::class, 'fetch_product_details'])->name('fetch_product_details');

    Route::get('/add-digital-product', [ProductController::class, 'add_digital_product'])->name('add_digital_product');
    Route::post('/add-digital-product-post', [ProductController::class, 'add_digital_product_post'])->name('add_digital_product_post');

    Route::get('/edit-product/{product_id}', [ProductController::class, 'edit_product'])->name('edit_product');

    Route::post('/edit-sproduct-post', [ProductController::class, 'edit_simple_product_post'])->name('edit_simple_product_post');
    Route::post('/edit-dproduct-post', [ProductController::class, 'edit_digital_product_post'])->name('edit_digital_product_post');

    // Route::post('/edit-product-post', [ProductController::class, 'edit_product_post'])->name('edit_product_post');
    // Route::post('/delete-product-post', [ProductController::class, 'delete_product_post'])->name('delete_product_post');
    Route::post('/delete-drf-product-post', [ProductController::class, 'delete_drf_product_post'])->name('delete_drf_product_post');
    Route::post('update-status-product-post', [ProductController::class, 'update_status_product_post'])->name('update_status_product_post');

    Route::get('/get-product-details/{product_id}', [ProductController::class, 'get_product_details'])->name('get_product_details');
    Route::get('/get-product-variant/{product_id}', [ProductController::class, 'get_product_variant'])->name('get_product_variant');
    Route::get('/get-product-gallery/{product_id}', [ProductController::class, 'get_product_gallery'])->name('get_product_gallery');
    //order status 
    Route::post('/approve-order-status-post', [ProductController::class, 'approve_order_status_post'])->name('approve_order_status_post');
    Route::post('/reject-order-status-post', [ProductController::class, 'reject_order_status_post'])->name('reject_order_status_post');
    Route::post('/approve-return-order-request-status-post', [ProductController::class, 'approve_return_order_request_status_post'])->name('approve_return_order_request_status_post');
    Route::post('/reject-return-order-request-status-post', [ProductController::class, 'reject_return_order_request_status_post'])->name('reject_return_order_request_status_post');

    Route::post('/approve-replace-order-request-status-post', [ProductController::class, 'approve_replace_order_request_status_post'])->name('approve_replace_order_request_status_post');
    Route::post('/reject-replace-order-request-status-post', [ProductController::class, 'reject_replace_order_request_status_post'])->name('reject_replace_order_request_status_post');

    // Manage Category All Route
    Route::get('/manage-category', [AdminController::class, 'manage_category'])->name('manage_category');
    Route::post('/category-filter', [AdminController::class, 'category_filter'])->name('category_filter');
    Route::get('/add-category', [AdminController::class, 'add_category'])->name('add_category');
    Route::post('/add-category-post', [AdminController::class, 'add_category_post'])->name('add_category_post');
    Route::get('/edit-category/{category_id}', [AdminController::class, 'edit_category'])->name('edit_category');
    Route::post('/edit-category-post', [AdminController::class, 'edit_category_post'])->name('edit_category_post');
    Route::post('/delete-category-post', [AdminController::class, 'delete_category_post'])->name('delete_category_post');
    Route::get('/get-category-details/{category_id}', [AdminController::class, 'get_category_details'])->name('get_category_details');

    // Manage Brand All Route
    Route::get('/manage-brand', [AdminController::class, 'manage_brand'])->name('manage_brand');
    Route::post('/brand-filter', [AdminController::class, 'brand_filter'])->name('brand_filter');
    Route::get('/add-brand', [AdminController::class, 'add_brand'])->name('add_brand');
    Route::post('/add-brand-post', [AdminController::class, 'add_brand_post'])->name('add_brand_post');
    Route::get('/edit-brand/{brand_id}', [AdminController::class, 'edit_brand'])->name('edit_brand');
    Route::post('/edit-brand-post', [AdminController::class, 'edit_brand_post'])->name('edit_brand_post');
    Route::post('/delete-brand-post', [AdminController::class, 'delete_brand_post'])->name('delete_brand_post');
    Route::get('/get-brand-details/{brand_id}', [AdminController::class, 'get_brand_details'])->name('get_brand_details');

    // Manage Badge All Route
    Route::get('/manage-badge', [AdminController::class, 'manage_badge'])->name('manage_badge');
    Route::get('/add-badge', [AdminController::class, 'add_badge'])->name('add_badge');
    Route::post('/badge-filter', [AdminController::class, 'badge_filter'])->name('badge_filter');
    Route::post('/add-badge-post', [AdminController::class, 'add_badge_post'])->name('add_badge_post');
    Route::get('/edit-badge/{badge_id}', [AdminController::class, 'edit_badge'])->name('edit_badge');
    Route::post('/edit-badge-post', [AdminController::class, 'edit_badge_post'])->name('edit_badge_post');
    Route::post('/delete-badge-post', [AdminController::class, 'delete_badge_post'])->name('delete_badge_post');
    Route::get('/get-badge-details/{badge_id}', [AdminController::class, 'get_badge_details'])->name('get_badge_details');

    // Manage Intervention All Route
    Route::get('/manage-intervention', [AdminController::class, 'manage_intervention'])->name('manage_intervention');
    Route::post('/intervention-filter', [AdminController::class, 'intervention_filter'])->name('intervention_filter');
    Route::get('/add-intervention', [AdminController::class, 'add_intervention'])->name('add_intervention');
    Route::post('/add-intervention-post', [AdminController::class, 'add_intervention_post'])->name('add_intervention_post');
    Route::get('/edit-intervention/{intervention_id}', [AdminController::class, 'edit_intervention'])->name('edit_intervention');
    Route::post('/edit-intervention-post', [AdminController::class, 'edit_intervention_post'])->name('edit_intervention_post');
    Route::post('/delete-intervention-post', [AdminController::class, 'delete_intervention_post'])->name('delete_intervention_post');
    Route::get('/get-intervention-details/{intervention_id}', [AdminController::class, 'get_intervention_details'])->name('get_intervention_details');

    // Manage HSN/SAC All Route
    Route::get('/manage-hsn-sac', [AdminController::class, 'manage_hsn_sac'])->name('manage_hsn_sac');
    Route::post('/hsn-sac-filter', [AdminController::class, 'hsn_sac_filter'])->name('hsn_sac_filter');
    Route::get('/add-hsn-sac', [AdminController::class, 'add_hsn_sac'])->name('add_hsn_sac');
    Route::post('/add-hsn-sac-post', [AdminController::class, 'add_hsn_sac_post'])->name('add_hsn_sac_post');
    Route::get('/edit-hsn-sac/{hsn_sac_id}', [AdminController::class, 'edit_hsn_sac'])->name('edit_hsn_sac');
    Route::post('/edit-hsn-sac-post', [AdminController::class, 'edit_hsn_sac_post'])->name('edit_hsn_sac_post');
    Route::post('/delete-hsn-sac-post', [AdminController::class, 'delete_hsn_sac_post'])->name('delete_hsn_sac_post');
    Route::get('/get-hsn-sac-details/{hsn_sac_id}', [AdminController::class, 'get_hsn_sac_details'])->name('get_hsn_sac_details');
    Route::get('/get-all-hsn-sac', [AdminController::class, 'get_all_hsn_sac'])->name('get_all_hsn_sac');

    // Manage Safety All Route
    Route::get('/manage-safety', [AdminController::class, 'manage_safety'])->name('manage_safety');
    Route::post('/safety-filter', [AdminController::class, 'safety_filter'])->name('safety_filter');
    Route::get('/add-safety', [AdminController::class, 'add_safety'])->name('add_safety');
    Route::post('/add-safety-post', [AdminController::class, 'add_safety_post'])->name('add_safety_post');
    Route::get('/edit-safety/{safety_id}', [AdminController::class, 'edit_safety'])->name('edit_safety');
    Route::post('/edit-safety-post', [AdminController::class, 'edit_safety_post'])->name('edit_safety_post');
    Route::post('/delete-safety-post', [AdminController::class, 'delete_safety_post'])->name('delete_safety_post');
    Route::get('/get-safety-details/{safety_id}', [AdminController::class, 'get_safety_details'])->name('get_safety_details');
    Route::get('/get-safety-detail/{safety_id}', [AdminController::class, 'get_safety_detail'])->name('get_safety_detail');

    // Manage Color All Route
    Route::get('/manage-color', [AdminController::class, 'manage_color'])->name('manage_color');
    Route::post('/color-filter', [AdminController::class, 'color_filter'])->name('color_filter');
    Route::get('/add-color', [AdminController::class, 'add_color'])->name('add_color');
    Route::post('/add-color-post', [AdminController::class, 'add_color_post'])->name('add_color_post');
    Route::get('/edit-color/{color_id}', [AdminController::class, 'edit_color'])->name('edit_color');
    Route::post('/edit-color-post', [AdminController::class, 'edit_color_post'])->name('edit_color_post');
    Route::post('/delete-color-post', [AdminController::class, 'delete_color_post'])->name('delete_color_post');
    Route::get('/get-color-details/{color_id}', [AdminController::class, 'get_color_details'])->name('get_color_details');
    Route::get('/get-color-detail/{color_id}', [AdminController::class, 'get_color_detail'])->name('get_color_detail');

    // Manage Size All Route
    Route::get('/manage-size', [AdminController::class, 'manage_size'])->name('manage_size');
    Route::post('/size-filter', [AdminController::class, 'size_filter'])->name('size_filter');
    Route::get('/add-size', [AdminController::class, 'add_size'])->name('add_size');
    Route::post('/add-size-post', [AdminController::class, 'add_size_post'])->name('add_size_post');
    Route::get('/edit-size/{size_id}', [AdminController::class, 'edit_size'])->name('edit_size');
    Route::post('/edit-size-post', [AdminController::class, 'edit_size_post'])->name('edit_size_post');
    Route::post('/delete-size-post', [AdminController::class, 'delete_size_post'])->name('delete_size_post');
    Route::get('/get-size-details/{size_id}', [AdminController::class, 'get_size_details'])->name('get_size_details');
    Route::get('/get-size-detail/{size_id}', [AdminController::class, 'get_size_detail'])->name('get_size_detail');

    // Manage Coupons All Route
    Route::get('/manage-coupons/{Nstatus?}', [AdminController::class, 'manage_coupons'])->name('manage_coupons');
    Route::get('/add-product-coupons', [AdminController::class, 'add_product_coupons'])->name('add_product_coupons');
    Route::get('/add-event-coupons', [AdminController::class, 'add_event_coupons'])->name('add_event_coupons');
    Route::post('/add-coupons-post', [AdminController::class, 'add_coupons_post'])->name('add_coupons_post');
    Route::get('/edit-coupon/{coupon_id}', [AdminController::class, 'edit_coupon'])->name('edit_coupon');
    Route::post('/edit-coupons-post', [AdminController::class, 'edit_coupons_post'])->name('edit_coupons_post');
    Route::get('/fetch-subcategories', [AdminController::class, 'fetch_subcategories'])->name('fetch-subcategories');
    Route::post('/delete-coupons-post', [AdminController::class, 'delete_coupon_post'])->name('delete_coupon_post');

    // Manage Notification All Route
    Route::get('/manage-notification', [AdminController::class, 'manage_notification'])->name('manage_notification');
    Route::get('/add-notification', [AdminController::class, 'add_notification'])->name('add_notification');
    Route::post('/add-notification-post', [AdminController::class, 'add_notification_post'])->name('add_notification_post');
    Route::get('/edit-notification/{notf_id}', [AdminController::class, 'edit_notification'])->name('edit_notification');
    Route::post('/edit-notification-post', [AdminController::class, 'edit_notification_post'])->name('edit_notification_post');
    Route::post('/delete-notification-post', [AdminController::class, 'delete_notification_post'])->name('delete_notification_post');
    Route::post('/resend-notification', [AdminController::class, 'resend_notification'])->name('resend_notification');
    // Route::get('/add-product-demo', [AdminController::class, 'add_product_demo']);
    Route::get('/manage-inventory', [InventoryController::class, 'manage_inventory'])->name('manage_inventory');
    Route::post('/update-product-stock-amount', [InventoryController::class, 'update_product_stock_amount'])->name('update_product_stock_amount');
    Route::post('/update-product-intervention', [InventoryController::class, 'update_Product_Intervention'])->name('update_Product_Intervention');
    Route::post('/update-product-hsn-intervention-post', [InventoryController::class, 'update_product_hsn_intervention_post'])->name('update_product_hsn_intervention_post');
    Route::post('/update-product-price', [InventoryController::class, 'update_product_price'])->name('update_product_price');
    Route::get('/manage-price', [InventoryController::class, 'manage_price'])->name('manage_price');
    Route::get('/manage-hsnsac-code', [InventoryController::class, 'manage_hsn_sac_code'])->name('manage_hsn_sac_code');
    Route::get('/manage-gstcodes', [InventoryController::class, 'manage_gst_codes'])->name('manage_gst_codes');
    Route::get('/update-product', [InventoryController::class, 'update_product'])->name('update_product');
    // To be defined
    Route::get('/manage-orders', [AdminController::class, 'manage_orders'])->name('manage_orders');
    Route::get('/manage-returns', [AdminController::class, 'manage_returns'])->name('manage_returns');
    Route::get('/manage-replacements', [AdminController::class, 'manage_replacements'])->name('manage_replacements');
    Route::get('/manage-qc-check', [AdminController::class, 'manage_qc_check'])->name('manage_qc_check');
    Route::get('/manage-damage', [AdminController::class, 'manage_damage'])->name('manage_damage');
    Route::get('/manage-demo-orders', [AdminController::class, 'manage_demo_orders'])->name('manage_demo_orders');

    Route::get('/manage-pickup-address', [AdminController::class, 'manage_pickup_address'])->name('manage_pickup_address');
    Route::get('/get-pickup-address-details/{add_id}', [AdminController::class, 'get_pickup_address_details'])->name('get_pickup_address_details');
    Route::get('/add-pickup-address', [AdminController::class, 'add_pickup_add'])->name('add_pickup_add');
    Route::post('/add-pickup-address-post', [AdminController::class, 'add_pickup_address_post'])->name('add_pickup_address_post');
    Route::get('/edit-pickup-address/{pickup_address_id}', [AdminController::class, 'edit_pickup_address'])->name('edit_pickup_address');
    Route::post('/edit-pickup-address-post', [AdminController::class, 'edit_pickup_address_post'])->name('edit_pickup_address_post');
    Route::post('/delete-pickup-address-post', [AdminController::class, 'delete_pickup_address_post'])->name('delete_pickup_address_post');
    Route::get('/fetch-orders', [AdminController::class, 'fetchOrders'])->name('fetch_orders');
    Route::get('/fetch-return-orders', [AdminController::class, 'fetchReturnOrders'])->name('fetch_return_orders');
    Route::get('/fetch-replace-orders', [AdminController::class, 'fetchReplaceOrders'])->name('fetch_replace_orders');
    Route::get('/fetch-rto-order', [AdminController::class, 'fetchRToOrders'])->name('fetch_rto_orders');
    Route::get('/fetch-rto-orders', [AdminController::class, 'fetchDamageOrders'])->name('fetch_damage_orders');
    Route::post('/shipping-status-update', [AdminController::class, 'shipping_status_update'])->name('shipping_status_update');
    Route::post('/return-shipping-status-update', [AdminController::class, 'return_shipping_status_update'])->name('return_shipping_status_update');
    Route::post('/replace-shipping-status-update', [AdminController::class, 'replace_shipping_status_update'])->name('replace_shipping_status_update');
    Route::post('/rto-status-update-post', [AdminController::class, 'rto_status_update_post'])->name('rto_status_update_post');

    Route::get('/add-shipping-address-form/{order_id}', [AdminController::class, 'shipping_address_form'])->name('shipping_address_form');
    Route::post('/add-shipping-details', [AdminController::class, 'add_shipping_details'])->name('add_shipping_details');
    Route::post('/add-pickup-details', [AdminController::class, 'add_pickup_details'])->name('add_pickup_details');
    Route::post('/add-replace-pickup-details', [AdminController::class, 'add_replace_pickup_details'])->name('add_replace_pickup_details');
    Route::match(['get', 'post'], '/manage-customers', [AdminController::class, 'manage_customers'])->name('manage_customers');
    Route::get('/manage-reviews', [AdminController::class, 'manage_reviews'])->name('manage_reviews');
    Route::get('/manage-question-answer', [AdminController::class, 'manage_question_answer'])->name('manage_question_answer');
    Route::post('/delete-question-answer', [AdminController::class, 'delete_question_post'])->name('delete_question_post');
    Route::post('/question-ans-addpost', [AdminController::class, 'question_ans_add_post'])->name('question_ans_add_post');
    Route::get('/manage-users', [AdminController::class, 'manage_users'])->name('manage_users');
    Route::post('/user-filter', [AdminController::class, 'user_filter'])->name('user_filter');
    Route::post('/manage-users-post', [AdminController::class, 'manage_users_post'])->name('manage_users_post');
    Route::post('/edit-users-post', [AdminController::class, 'edit_users_post'])->name('edit_users_post');
    Route::get('/fetch-users/{user_id}', [AdminController::class, 'fetch_users'])->name('fetch_users');
    Route::post('/user_profile_details_update_post', [AdminController::class, 'user_profile_details_update_post'])->name('user_profile_details_update_post');
    Route::get('/fetch-users-details/{user_id}', [AdminController::class, 'fetch_users_details'])->name('fetch_users_details');
    Route::get('/delete-users/{user_id}', [AdminController::class, 'delete_users'])->name('delete_users');
    Route::get('/manage-roles', [AdminController::class, 'manage_roles'])->name('manage_roles');
    Route::get('/manage-professional-roles', [AdminController::class, 'manage_professional_roles'])->name('manage_professional_roles');
    Route::get('/manage-professional-category', [AdminController::class, 'manage_professional_category'])->name('manage_professional_category');
    Route::get('/manage-professional-subcategory', [AdminController::class, 'manage_professional_subcategory'])->name('manage_professional_subcategory');
    Route::get('/fetch-all-roles', [AdminController::class, 'fetch_all_roles'])->name('fetch_all_roles');
    Route::post('/manage-roles-post', [AdminController::class, 'manage_roles_post'])->name('manage_roles_post');
    Route::post('/edit-roles-post', [AdminController::class, 'edit_roles_post'])->name('edit_roles_post');
    Route::post('/clone-roles-post', [AdminController::class, 'clone_roles_post'])->name('clone_roles_post');
    Route::get('/delete-role/{role_id}', [AdminController::class, 'delete_roles_post'])->name('delete_roles_post');
    Route::get('/fetch-roles/{role_id}', [AdminController::class, 'fetch_roles'])->name('fetch_roles');


    Route::post('/add-professional-user-category', [AdminController::class, 'add_professional_user_category'])->name('add_professional_user_category');
    Route::post('/edit-professional-user-category', [AdminController::class, 'edit_professional_user_category'])->name('edit_professional_user_category');
    Route::post('/get-primary-categories', [AdminController::class, 'get_primary_categories'])->name('get_primary_categories_by_user');
    Route::get('/get-professional-category-details', [AdminController::class, 'get_professional_category_details'])->name('get_professional_category_details');
    Route::get('/get-professional-sub-category-details', [AdminController::class, 'get_professional_sub_category_details'])->name('get_professional_sub_category_details');
    Route::post('/add-professional-user-sub-category', [AdminController::class, 'add_professional_user_sub_category'])->name('add_professional_user_sub_category');
    Route::post('/edit-professional-user-sub-category', [AdminController::class, 'edit_professional_user_sub_category'])->name('edit_professional_user_sub_category');
});

// Route::get('/demo', [AdminController::class, 'demo']);

//Medical Routes

Route::get('/search-result', [MedicalController::class, 'index'])->name('search_result');
Route::get('/event-participant-search', [EventController::class, 'eventParticipantSearch'])->name('event_participant_search');
Route::get('/medical-view', [MedicalController::class, 'medicalView'])->name('medical_view');
Route::get('/select-package', [MedicalController::class, 'selectPackage'])->name('select_package');
Route::get('/book-appointment', [MedicalController::class, 'bookAppointment'])->name('book_appointment');
Route::get('/patient-details', [MedicalController::class, 'patientDetails'])->name('patient_details');
Route::get('/consultation-page', [MedicalController::class, 'consultation'])->name('consultation_page');
Route::get('/payment-page', [MedicalController::class, 'payment'])->name('payment_page');
Route::get('/medical-success-page', [MedicalController::class, 'success'])->name('msuccess_page');
Route::get('/checkout', [MedicalController::class, 'checkout'])->name('checkout_page');
Route::get('/error-page', [MedicalController::class, 'error_page'])->name('error_page');

//Events Routes

Route::group(['prefix' => "events"], function () {
    Route::get('/', [EventController::class, 'index'])->name('events_search');
    Route::match(['get', 'post'], "/events-search-filter", [EventController::class, "eventsSearchFilter"])->name("events_search_filter");
    Route::post('/update-invite-status', [EventController::class, 'updateInviteStatus'])->name('update_invite_status');
    Route::post('/add-invite-emails', [EventController::class, 'addBulkInviteEmails'])->name('add_invite_emails');
    Route::get('/checkin-guest/{eventId}', [EventController::class, 'checkinGuestPage'])->name('checkin_guest_page');
    Route::get('/all-guests/{eventId}', [EventController::class, 'allGuests'])->name('all_guests');
    Route::post('/guest-checkin', [EventController::class, 'checkinGuest'])->name('guest_checkin');
    Route::get('/event-details/{eventId}', [EventController::class, 'eventDetails'])->name('event_details');
    Route::get('/event-edit/{eventId}', [EventController::class, 'eventEdit'])->name('event_edit');
    Route::post('/event-cancel', [EventController::class, 'cancelEvent'])->name('event_cancel');
    Route::post('/event-registration-close', [EventController::class, 'closeEventRegistration'])->name('event_registration_close');
    Route::post('/add-event-host', [EventController::class, 'addEventHost'])->name('add_event_host');
    Route::post('/invite-host-status-update', [EventController::class, 'inviteHostStatusUpdate'])->name('invite_host_status_update');
    Route::post('/update-event/{eventId}', [EventController::class, 'updateEvent'])->name('update_event');
    Route::post('/update-image', [EventController::class, 'updateImage'])->name('update_image');
    Route::get('/event-lists', [EventController::class, 'eventListing'])->name('event_listing');
    Route::get('/event-participating', [EventController::class, 'event_participating'])->name('event_participating');
    Route::get('/event-hosting-invitations', [EventController::class, 'event_hosting_invitations'])->name('event_hosting_invitations');
    Route::get('/rating-and-reviews', [EventController::class, 'rating_and_reviews'])->name('rating_and_reviews');
    Route::get('/event-participating-details/{participantId}', [EventController::class, 'event_participation_details'])->name('event_participation_details');
    Route::get('/past-event-managment', [EventController::class, 'past_event_managment'])->name('past_event_managment');
    Route::get('/setting-events', [EventController::class, 'settingEvents'])->name('setting_events');
    Route::get('/guests-list/{eventId}', [EventController::class, 'guestsList'])->name('guests_list');
    Route::get('/create-event', [EventController::class, 'createEventPage'])->name('create_event');
    Route::post('/store-new-event', [EventController::class, 'createNewEvent'])->name('store_new_event');
    Route::post('/add-participant', [EventController::class, 'addParticipant'])->name('add_participant');
    Route::put('/participant-approval', [EventController::class, 'participantApprovalStatus'])->name('participant_approval_status');
    Route::get('/manage-event/{eventId}', [Eventcontroller::class, 'manageEvent'])->name('manage_event');
    Route::post('/load-more-participants', [EventController::class, 'loadMoreParticipants'])->name('event_load_more_participants');
    Route::get('/generate-csv', [Eventcontroller::class, 'generateCsv'])->name('generate_csv');
    Route::put('/event-approval-toggle', [EventController::class, 'updateApprovalRequiredStatus'])->name('event_approval_toggle');
    Route::post('/event-rating-review-post', [EventController::class, 'event_rating_review_post'])->name('event_rating_review_post');
    Route::post('/event-host-rating-review-post', [EventController::class, 'event_host_rating_review_post'])->name('event_host_rating_review_post');
    Route::post('/edit-event-rating-review-post', [EventController::class, 'edit_event_rating_review_post'])->name('edit_event_rating_review_post');
    Route::post('/edit-event-host-rating-review-post', [EventController::class, 'edit_event_host_rating_review_post'])->name('edit_event_host_rating_review_post');
});

// Id encription
Route::get('/encrypt-id/{id}', function ($id) {
    return Crypt::encryptString($id);
})->name('encrypt_id');

Route::get("/gloassary", [GlossaryController::class, "gloassary_index"])->name("gloassary");
Route::get("/retrive-title-gloassary", [GlossaryController::class, "retrive_title_gloassary"])->name("retrive_title_gloassary");


// Google Auth
Route::get('auth/google', [GoogleAuthController::class, 'redirect'])->name('google_auth');
Route::get('auth/google/call-back', [GoogleAuthController::class, 'callbackGoogle']);

// Linkedin Auth
Route::get('auth/linkedin', [LinkedinAuthController::class, 'redirect'])->name('linkedin_auth');
Route::get('auth/linkedin/call-back', [LinkedinAuthController::class, 'callbackLinkedin']);

// Rozerpay Payment
Route::get('payment', [RazorpayController::class, 'index']);
Route::post('payment/create', [RazorpayController::class, 'store'])->name('razorpay.payment.store');
Route::post('payment/failure', [RazorpayController::class, 'failure'])->name('razorpay.payment.failure');

Route::get('/newstorydetails', [HomepageController::class, 'new_story_details_static'])->name('newstorydetails');
Route::get('/productlanding', [HomepageController::class, 'product_landing'])->name('productlanding');
Route::get('/newforum', [HomepageController::class, 'new_forum'])->name('newforum');
Route::get('/resourceslanding', [HomepageController::class, 'resources_landing'])->name('resourceslanding');
Route::get('/resourcedetail', [HomepageController::class, 'resource_detail'])->name('resourcedetail');
Route::get('/forumlanding', [HomepageController::class, 'forum_landing'])->name('forumlanding');
Route::get('/newallproducts', [HomepageController::class, 'new_all_products'])->name('newallproducts');
Route::get('/allstories', [HomepageController::class, 'all_stories_new'])->name('allstories');
Route::get('/allresources', [HomepageController::class, 'all_resources_new'])->name('allresources');
Route::get('/all-events', [HomepageController::class, 'events_landing'])->name('events_landing');
Route::get('/event-list', [HomepageController::class, 'event_list'])->name('event_list');
Route::get('/event-details', [HomepageController::class, 'event_details'])->name('event_details');
Route::get('/knowledge', [HomepageController::class, 'knowledge_landing'])->name('knowledge_landing');

Route::get('/help-center-inner', [HomepageController::class, 'help_center_inner'])->name('help_center_inner');
Route::get('/career', [HomepageController::class, 'career_page'])->name('career_page');
Route::get('/join-our-community', [HomepageController::class, 'join_our_community'])->name('join_our_community');
Route::get('/report-infringement', [HomepageController::class, 'report_infringement'])->name('report_infringement');
Route::get('/intervention-list', [HomepageController::class, 'intervention_list'])->name('intervention_list');
Route::get('/categories-list', [HomepageController::class, 'categories_list'])->name('categories_list');
Route::get('/our-driving-principle', [HomepageController::class, 'our_driving_principle'])->name('our_driving_principle');
Route::get('/un-sdg', [HomepageController::class, 'un_sdg'])->name('un_sdg');
Route::get('/for-parents', [HomepageController::class, 'for_parents'])->name('for_parents');
Route::get('/for-business', [HomepageController::class, 'for_business'])->name('for_business');
Route::get('/for-professional', [HomepageController::class, 'for_professional'])->name('for_professional');
Route::get('/disclaimer', [HomepageController::class, 'disclaimer'])->name('disclaimer');
Route::get('/no-data-found', [HomepageController::class, 'noDataFound'])->name('no_data_found');
Route::get('/publish-stories', [HomepageController::class, 'publishStories'])->name('publish_stories');
Route::get('/the-autism-challenge', [HomepageController::class, 'theAutismChallenge'])->name('the_autism_challenge');
