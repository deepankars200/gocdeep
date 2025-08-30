<?php

namespace App\Http\Middleware;

use App\Models\ZRoleConfig;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class UserAccessMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(Auth::check()){
            $user_right = [];
            $check_right = ZRoleConfig::where('role_id',Auth::user()->role_id)->first();

            $article_management = explode(',',$check_right->article_management);
            $article_management[0]=="1"?array_push($user_right,'articleR'):"";
            $article_management[1]=="1"?array_push($user_right,'articleW'):"";
            $article_management[2]=="1"?array_push($user_right,'articleC'):"";
            $article_management[3]=="1"?array_push($user_right,'articleD'):"";

            $subscription_management = explode(',',$check_right->subscription_management);
            $subscription_management[0]=="1"?array_push($user_right,'subscriptionR'):"";
            $subscription_management[1]=="1"?array_push($user_right,'subscriptionW'):"";
            $subscription_management[2]=="1"?array_push($user_right,'subscriptionC'):"";
            $subscription_management[3]=="1"?array_push($user_right,'subscriptionD'):"";

            $resource_management = explode(',',$check_right->resource_management);
            $resource_management[0]=="1"?array_push($user_right,'resourceR'):"";
            $resource_management[1]=="1"?array_push($user_right,'resourceW'):"";
            $resource_management[2]=="1"?array_push($user_right,'resourceC'):"";
            $resource_management[3]=="1"?array_push($user_right,'resourceD'):"";

            $product_management = explode(',',$check_right->product_management);
            $product_management[0]=="1"?array_push($user_right,'productR'):"";
            $product_management[1]=="1"?array_push($user_right,'productW'):"";
            $product_management[2]=="1"?array_push($user_right,'productC'):"";
            $product_management[3]=="1"?array_push($user_right,'productD'):"";

            $order_management = explode(',',$check_right->order_management);
            $order_management[0]=="1"?array_push($user_right,'orderR'):"";
            $order_management[1]=="1"?array_push($user_right,'orderW'):"";
            $order_management[2]=="1"?array_push($user_right,'orderC'):"";
            $order_management[3]=="1"?array_push($user_right,'orderD'):"";

            $review_management = explode(',',$check_right->review_management);
            $review_management[0]=="1"?array_push($user_right,'reviewR'):"";
            $review_management[1]=="1"?array_push($user_right,'reviewW'):"";
            $review_management[2]=="1"?array_push($user_right,'reviewC'):"";
            $review_management[3]=="1"?array_push($user_right,'reviewD'):"";

            $q_a_management = explode(',',$check_right->q_a_management);
            $q_a_management[0]=="1"?array_push($user_right,'qaR'):"";
            $q_a_management[1]=="1"?array_push($user_right,'qaW'):"";
            $q_a_management[2]=="1"?array_push($user_right,'qaC'):"";
            $q_a_management[3]=="1"?array_push($user_right,'qaD'):"";

            $gift_card_management = explode(',',$check_right->gift_card_management);
            $gift_card_management[0]=="1"?array_push($user_right,'giftR'):"";
            $gift_card_management[1]=="1"?array_push($user_right,'giftW'):"";
            $gift_card_management[2]=="1"?array_push($user_right,'giftC'):"";
            $gift_card_management[3]=="1"?array_push($user_right,'giftD'):"";

            $prom_disc_management = explode(',',$check_right->prom_disc_management);
            $prom_disc_management[0]=="1"?array_push($user_right,'promotionR'):"";
            $prom_disc_management[1]=="1"?array_push($user_right,'promotionW'):"";
            $prom_disc_management[2]=="1"?array_push($user_right,'promotionC'):"";
            $prom_disc_management[3]=="1"?array_push($user_right,'promotionD'):"";

            $inventory_management = explode(',',$check_right->inventory_management);
            $inventory_management[0]=="1"?array_push($user_right,'inventoryR'):"";
            $inventory_management[1]=="1"?array_push($user_right,'inventoryW'):"";
            $inventory_management[2]=="1"?array_push($user_right,'inventoryC'):"";
            $inventory_management[3]=="1"?array_push($user_right,'inventoryD'):"";

            $recomm_engine_management = explode(',',$check_right->recomm_engine_management);
            $recomm_engine_management[0]=="1"?array_push($user_right,'engineR'):"";
            $recomm_engine_management[1]=="1"?array_push($user_right,'engineW'):"";
            $recomm_engine_management[2]=="1"?array_push($user_right,'engineC'):"";
            $recomm_engine_management[3]=="1"?array_push($user_right,'engineD'):"";

            $user_management = explode(',',$check_right->user_management);
            $user_management[0]=="1"?array_push($user_right,'userR'):"";
            $user_management[1]=="1"?array_push($user_right,'userW'):"";
            $user_management[2]=="1"?array_push($user_right,'userC'):"";
            $user_management[3]=="1"?array_push($user_right,'userD'):"";

            $logistics_management = explode(',',$check_right->logistics_management);
            $logistics_management[0]=="1"?array_push($user_right,'logisticR'):"";
            $logistics_management[1]=="1"?array_push($user_right,'logisticW'):"";
            $logistics_management[2]=="1"?array_push($user_right,'logisticC'):"";
            $logistics_management[3]=="1"?array_push($user_right,'logisticD'):"";

            $setting_management = explode(',',$check_right->setting_management);
            $setting_management[0]=="1"?array_push($user_right,'settingR'):"";
            $setting_management[1]=="1"?array_push($user_right,'settingW'):"";
            $setting_management[2]=="1"?array_push($user_right,'settingC'):"";
            $setting_management[3]=="1"?array_push($user_right,'settingD'):"";
            $request->merge(['user_right' => $user_right]);
            return $next($request);
        }else{
            // dd("catch");
            return redirect()->to(url("/"));
        }
    }
}
