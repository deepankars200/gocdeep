<?php

namespace App\Http\Controllers;

use App\Models\GocCart;
use App\Models\GocEventParticipants;
use App\Models\GocOrder;
use App\Models\GocOrderActivityLogs;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use App\Models\Transactions;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Razorpay\Api\Api;
use App\Http\Controllers\EmailController;
use App\Models\GocLoyalityBonus;

class RazorpayController extends Controller
{
    public function index(): View
    {
        try {
            return view('frontend.pages.razorpay_payment');
        } catch (\Throwable $th) {
            Log::error('PAYMENT_INDEX_ERROR' . $th->getMessage());
        }
    }

    public function store(Request $request): JsonResponse
    {
        DB::beginTransaction();

        try {

            $paymentResponse = $request->input('response', []);
            if (count($paymentResponse) > 0 && empty($paymentResponse['razorpay_payment_id'])) {
                Session::put('error', 'No Payment ID Found');

                return redirect()->back();
            }
            // return response()->json(['request'=>$request->request]);
            $checkoutProducts = $request->checkoutProductData;

            $api = new Api(env('RAZORPAY_API_KEY'), env('RAZORPAY_API_SECRET'));
            $payment = $api->payment->fetch($paymentResponse['razorpay_payment_id']);
            $response = $payment->capture(['amount' => $payment['amount']]);
            $last_transaction_id = Transactions::latest('t_id') // Sort by latest ID
                ->value('transaction_order_id'); // Get only the column value
            if (!empty($last_transaction_id)) {
                $transactions_order_id = intval($last_transaction_id) + 1;
            } else {
                $transactions_order_id = 1000000000;
            }
            $couponData = isset($request->couponData) ? $request->couponData : [];
            $couponApplicableProductData = isset($request->couponApplicableProductData) ? $request->couponApplicableProductData : [];
            $totalCouponDiscount = isset($request->totalCouponDiscount) ? $request->totalCouponDiscount : 0;
            $applicableProductIds = [];
            if (!empty($couponApplicableProductData)) {
                foreach ($couponApplicableProductData as $item) {
                    $applicableProductIds[] = $item['item_type'] . $item['item_id'];
                }
            }
            $paymentResponse = Transactions::create([
                'transaction_id' => $response->id,
                'transaction_order_id' => $transactions_order_id,
                'platform_name' => 'razorpay',
                'method' => $response->method,
                'currency' => $response->currency,
                'u_id' => auth()->user()->u_id,
                'role_id' => auth()->user()->role_id,
                'module_id' => auth()->user()->module_id,
                'email' => $response->email,
                'phone' => $response->contact,
                'amount' => $response->amount / 100,
                'status' => 'success',
                'payment_status' => $response->status,
                'payment_order_id' => $response->order_id ?? null,
                'payment_invoice_id' => $response->invoice_id ?? null,
                'payment_international' => $response->international ?? false,
                'amount_refunded' => $response->amount_refunded ?? 0,
                'refund_status' => $response->refund_status ?? null,
                'captured' => $response->captured ?? false,
                'payment_description' => $response->description ?? null,
                'card_id' => $response->card_id ?? null,
                'bank' => $response->bank ?? null,
                'wallet' => $response->wallet ?? null,
                'vpa' => $response->vpa ?? null,
                'notes' => json_encode((array) $response->notes) ?? null,
                'fee' => $response->fee ?? null,
                'tax' => $response->tax ?? null,
                'json_response' => json_encode((array) $response),
                'coupon_id' => !empty($couponData) ? $couponData['coupon_id'] : null
            ]);
            $loyalityBonus = GocLoyalityBonus::where('user_id', auth()->user()->u_id)->first();

            if ($loyalityBonus) {
                // Increment the loyalty points by 1
                $loyalityBonus->increment('loyality_points', 1);
                GocOrderActivityLogs::create([
                    'u_id' => auth()->user()->u_id,
                    'role_id' => auth()->user()->role_id,
                    'module_id' => auth()->user()->module_id,
                    'user_name' => auth()->user()->name,
                    'activity_type' => 'Loyality Bonus Updated',
                    'activity_notes' => 'Loyality Bonus Increased',
                    'order_id' => $loyalityBonus->loyality_id,
                    'date' => today_date(),
                    'time' => today_time(),
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser()

                ]);
            } else {
                // Create a new record with 1 loyalty point
                $loyalityBonus = GocLoyalityBonus::create([
                    'user_id'            => auth()->user()->u_id,
                    'role_id'         => auth()->user()->role_id,
                    'module_id'       => auth()->user()->module_id,
                    'loyality_points' => 1,
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ]);
                GocOrderActivityLogs::create([
                    'u_id' => auth()->user()->u_id,
                    'role_id' => auth()->user()->role_id,
                    'module_id' => auth()->user()->module_id,
                    'user_name' => auth()->user()->name,
                    'activity_type' => 'Loyality Created',
                    'activity_notes' => 'Loyality Bonus Added',
                    'order_id' => $loyalityBonus->loyality_id,
                    'date' => today_date(),
                    'time' => today_time(),
                    'ip' => get_client_ip(),
                    'browser' => get_client_browser()

                ]);
            }

            Session::put('success', 'Payment Successful');
            DB::commit();
            $selectedGst = json_decode($request->selectedGst, true);
            foreach ($checkoutProducts as $item) {
                // dd($item['product']->product_mrp);
                if ($item['item_type'] == "product") {
                    $item_coupon_discount = 0;
                    $coupon_id = null;
                    $coupon_code = null;
                    $coupon_discount_type = null;
                    $coupon_discount_value = null;
                    $coupon_total_discount = null;
                    if (in_array($item['item_type'] . $item['item_id'], $applicableProductIds)) {
                        if (!empty($couponData)) {
                            if ($couponData['discount_type'] == "flat") {
                                $item_coupon_discount = round($totalCouponDiscount / count($couponApplicableProductData));
                            } else if ($couponData['discount_type'] == "percentage") {
                                $item_coupon_discount = $item['product']['our_price'] * ($couponData['discount_value'] / 100);
                            }
                            $coupon_id = !empty($couponData) ? $couponData['coupon_id'] : null;
                            $coupon_code = !empty($couponData) ? $couponData['coupon_code'] : null;
                            $coupon_discount_type = !empty($couponData) ? $couponData['discount_type'] : null;
                            $coupon_discount_value = !empty($couponData) ? $couponData['discount_value'] : null;
                            $coupon_total_discount = $totalCouponDiscount ? $totalCouponDiscount : null;
                        }
                    }
                    $per = ($item['product']['product_mrp'] - $item['product']['our_price']) / $item['product']['product_mrp'] * 100;
                    $discount = round($per, 0, PHP_ROUND_HALF_UP);
                    $order = GocOrder::create([
                        'u_id' => auth()->user()->u_id,
                        'role_id' => auth()->user()->role_id,
                        'module_id' => auth()->user()->module_id,
                        'item_type' => $item['item_type'],
                        'item_id' => $item['item_id'],
                        'quantity' => $item['quantity'],
                        'total_price' => $request->totalOurPrice,
                        'gst_number' => $selectedGst['gst_number'] ?? null,
                        'gst_company_name' => $selectedGst['company_name'] ?? null,
                        'transaction_id' => $paymentResponse->transaction_id,
                        'transaction_order_id' => $paymentResponse->transaction_order_id,
                        'order_date' => today_date(),
                        'order_time' => today_time(),
                        'payment_method' => $paymentResponse->method,
                        'ship_address' => isset($request->delivery_address['add_u_name']) ? $request->delivery_address['add_u_name'] . ',' . $request->delivery_address['add_ph_no'] . ',' . $request->delivery_address['add_pincode'] . ',' . $request->delivery_address['add_locality'] . ',' . $request->delivery_address['add_area_street'] . ',' . $request->delivery_address['add_dtcity'] . ',' . $request->delivery_address['add_state'] . ',' . $request->delivery_address['add_landmark'] : null,
                        'status' => 'order placed', // Add your status logic here
                        'discount' => $discount,
                        'price' => $item['product']['our_price'],
                        'delivery_date' => "NA",
                        'delivery_status' => "NA",
                        'delivery_charges' => "NA",
                        'ip' => get_client_ip(),
                        'browser' => get_client_browser(),
                        'coupon_id' => $coupon_id,
                        'coupon_code' => $coupon_code,
                        'coupon_discount_type' => $coupon_discount_type,
                        'coupon_discount_value' => $coupon_discount_value,
                        'coupon_total_discount' => $coupon_total_discount,
                        'coupon_discount_on_this_order' => $item_coupon_discount
                    ]);
                } elseif ($item['item_type'] == "event") {
                    $order = GocOrder::create([
                        'u_id' => auth()->user()->u_id,
                        'role_id' => auth()->user()->role_id,
                        'module_id' => auth()->user()->module_id,
                        'item_type' => $item['item_type'],
                        'item_id' => $item['item_id'],
                        'quantity' => $item['quantity'],
                        'total_price' => $request->totalOurPrice,
                        'gst_number' => $selectedGst['gst_number'] ?? null,
                        'gst_company_name' => $selectedGst['company_name'] ?? null,
                        'transaction_id' => $paymentResponse->transaction_id,
                        'transaction_order_id' => $paymentResponse->transaction_order_id,
                        'order_date' => today_date(),
                        'order_time' => today_time(),
                        'payment_method' => $paymentResponse->method,
                        'ship_address' => isset($request->delivery_address['add_u_name']) ? $request->delivery_address['add_u_name'] . ',' . $request->delivery_address['add_ph_no'] . ',' . $request->delivery_address['add_pincode'] . ',' . $request->delivery_address['add_locality'] . ',' . $request->delivery_address['add_area_street'] . ',' . $request->delivery_address['add_dtcity'] . ',' . $request->delivery_address['add_state'] . ',' . $request->delivery_address['add_landmark'] : null,
                        'status' => 'order placed', // Add your status logic here
                        'discount' => $item['event']['discount_amount'],
                        'price' => $item['event']['ticket_price'],
                        'delivery_date' => "NA",
                        'delivery_status' => "NA",
                        'delivery_charges' => "NA",
                        'ip' => get_client_ip(),
                        'browser' => get_client_browser(),

                    ]);
                }

                // dd('test after order create');
                if ($order) {
                    if ($order->item_type == "event") {
                        // Prepare the participant data
                        $participantData = [
                            'p_event_id' => $item['item_id'],
                            'p_user_id' => auth()->user()->u_id,
                            'p_f_name' => auth()->user()->first_name,
                            'p_l_name' => auth()->user()->last_name,
                            'p_email' => auth()->user()->email,
                            'p_gender' => auth()->user()->gender,
                            'p_dob' => auth()->user()->dob,
                            'p_is_participant' => 1,
                            'p_approval_status'=>"Approved"
                        ];

                        // Create a new participant record
                        $eventParticipant = GocEventParticipants::create($participantData);
                        $emailController = app(EmailController::class);
                        $emailController->sendEventEmail(auth()->user()->email, 'You are now an participant of  event', 'Thank you for choosing Godsownchild. You are Invited to an Event.');
                    }
                    GocOrderActivityLogs::create([
                        'u_id' => auth()->user()->u_id,
                        'role_id' => auth()->user()->role_id,
                        'module_id' => auth()->user()->module_id,
                        'user_name' => auth()->user()->name,
                        'activity_type' => 'Order Placed',
                        'activity_notes' => 'Order  placed successfully',
                        'order_id' => $order->order_id,
                        'date' => today_date(),
                        'time' => today_time(),
                        'ip' => get_client_ip(),
                        'browser' => get_client_browser()

                    ]);
                    GocCart::where('cart_id', $item['cart_id'])->delete();
                }
            }

            return response()->json(['success' => true, 'message' => 'Payment successfully recorded']);
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error('PAYMENT_STORE_ERROR' . $th->getMessage());
            Session::put('error', $th->getMessage());

            return response()->json(['success' => false, 'error' => 'Internal Server Error', 'error_msg' => $th->getMessage()], 500);
        }
    }

    public function failure(Request $request): JsonResponse
    {
        DB::beginTransaction();

        try {
            $responseData = $request->input('response', []);
            $errorData = $responseData['error'] ?? [];
            Transactions::create([
                'transaction_id' => $errorData['metadata']['payment_id'] ?? null,
                'method' => $errorData['source'] ?? null,
                'currency' => 'INR',
                'email' => '', //email id for the the user
                'phone' => '', // mobile number for the user,
                'status' => 'failed',
                'payment_description' => $errorData['description'] ?? null,
                'json_response' => json_encode($responseData)
            ]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Payment failure recorded']);
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error('PAYMENT_FAILURE_ERROR: ' . $th->getMessage());
            return response()->json(['success' => false, 'error' => 'Internal Server Error'], 500);
        }
    }
}
