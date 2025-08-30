<?php
namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\GocActivityLogs;
use App\Models\GocOrder;
use App\Models\GocOrderActivityLogs;
use App\Models\GocReturnReplacementGallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Image;

class OrderDashboardController extends Controller
{
    public function index()
    {
        $orders = GocOrder::where('u_id', auth()->user()->u_id)->orderBy('order_id', 'DESC')
            ->get()
            ->map(function ($order) {
                if ($order->item_type == 'product') {
                    $order->load('product.galleries', 'product.brand');
                } elseif ($order->item_type == 'event') {
                    $order->load('event');
                }
                return $order;
            })->groupBy('transaction_order_id');
        // return response()->json([$orders]);
        return view('frontend.pages.user-order', compact('orders'));
    }
    public function order_details($transaction_order_id)
    {
        $transaction_order_id = Crypt::decryptString($transaction_order_id);

        // Fetch all orders with the same transaction_order_id
        $orders = GocOrder::where('u_id', auth()->user()->u_id)
            ->where('transaction_order_id', $transaction_order_id)
            ->get();

        // Load related data based on item_type for each order
        if ($orders->isNotEmpty()) {
            $orders->map(function ($order) {
                if ($order->item_type == 'product') {
                    $order->load('product.galleries', 'product.brand', 'history');
                } elseif ($order->item_type == 'event') {
                    $order->load('event');
                }
                return $order;
            });
        }

        // Return orders in a single-level array
        // return response()->json($orders);
        return view('frontend.pages.order-details', compact('orders'));

    }
    public function add_return_details_post(Request $goc)
    {
        // dd($goc);
        if (request()->hasFile('media')) {
            $mediaFiles = [];
            foreach ($goc->file('media') as $file) {
                $ext        = $file->getClientOriginalExtension();
                $filename   = $file->getClientOriginalName();
                $uniqueName = Str::random(10) . "_" . str_replace('-', '_', today_date()) . "_" . str_replace(":", "", str_replace(' ', '', today_time())) . "." . $ext;
                // $fileType   = $this->getFileType($file);

                $file->move(public_path('assets/return_replace_image'), $uniqueName);
                $thumb = Image::make(public_path('assets/return_replace_image') . "/" . $uniqueName)->resize(200, 100, function ($constraint) {
                    $constraint->aspectRatio();
                });
                $thumb->save(public_path('assets/return_replace_image_thumbnails') . "/" . $uniqueName);

                $mediaFiles[] = [
                    'filename' => $uniqueName,
                ];
                $add_images = GocReturnReplacementGallery::create([
                    'u_id'       => Auth::user()->u_id,
                    'role_id'    => Auth::user()->role_id,
                    'module_id'  => Auth::user()->module_id,
                    'order_id'   => $goc->order_id,
                    'product_id' => $goc->product_id,
                    'rr_image'   => $uniqueName,
                    'date'       => today_date(),
                    'time'       => today_time(),
                    'ip'         => get_client_ip(),
                    'browser'    => get_client_browser(),
                ]);
            }
        }
        $replace_reason = null;
        if($goc->return_type == 'replace'){
            $status          = "order replace requested";
            $activity_notes = 'Your order replace is requested by user successfully';
            $replace_reason = $goc->replace_requirement;
        }else if($goc->return_type == 'return'){
            $status = 'order return requested';
            $activity_notes = 'Your order return is requested by user successfully';
        }
        $orderDataUpdate = GocOrder::where('order_id', $goc->order_id)->update([
            'status'                   => $status,
            'order_return_reason'      => $goc->reason,
            'order_return_reason_desc' => $goc->returnExplanation,
            'replace_require_description' => $replace_reason,
        ]);
        // $data= GocOrder::where('order_id', $goc->order_id)->first();
        // dd($data);
        if ($orderDataUpdate) {
            GocOrderActivityLogs::create([
                'u_id'           => auth()->user()->u_id,
                'role_id'        => auth()->user()->role_id,
                'module_id'      => auth()->user()->module_id,
                'user_name'      => auth()->user()->name,
                'activity_type'  => $status,
                'activity_notes' => $activity_notes,
                'order_id'       => $goc->order_id,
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
                'activity_type'  => $status,
                'activity_notes' => $activity_notes,
                'id'             => $goc->order_id,
                'id_source'      => 'Order',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            // dd($orderDataUpdate);
            return response()->json([
                'status'  => 200,
                'message' => $activity_notes,
            ]);
        } else {
            return response()->json([
                'status'  => 400,
                'message' => "Order Return Request failed. Try After sometime.",
            ]);
        }
    }
}
