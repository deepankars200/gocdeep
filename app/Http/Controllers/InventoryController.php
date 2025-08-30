<?php
namespace App\Http\Controllers;

use App\Models\GocActivityLogs;
use App\Models\GocProduct;
use App\Models\GocProductActivityLogs;
use App\Models\ZHsnSacConfig;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InventoryController extends Controller
{
    //
    public function manage_inventory()
    {
        if (Auth::check()) {
            $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
            $products    = GocProduct::whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->orderBy('product_id', 'DESC')
                ->paginate(100);
            $productCount = GocProduct::whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->orderBy('product_id', 'DESC')
                ->count();
            return view('pages.Inventory.manage_inventory', compact('products', 'productCount'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function update_product_stock_amount(Request $goc)
    {
        if (Auth::check()) {
            // dd($goc);
            $validatedData = $goc->validate([
                'dataId' => 'required|integer',
                'type'   => 'required|in:up,down',
            ]);
            if ($goc->type == "up") {
                $product = GocProduct::where('product_id', $goc->dataId)->first('stock_amount');
                // dd($product['stock_amount']);
                $product = GocProduct::where('product_id', $goc->dataId)->update([
                    'stock_amount' => $product['stock_amount'] + 1,
                ]);
                $product      = GocProduct::where('product_id', $goc->dataId)->first('stock_amount');
                $stock_amount = $product['stock_amount'];
                return response()->json([
                    'status'       => 200,
                    'message'      => "Increase stock amount",
                    'stock_amount' => $stock_amount,
                ]);
            } else if ($goc->type == "down") {
                $product = GocProduct::where('product_id', $goc->dataId)->first('stock_amount');
                // dd($product['stock_amount']);
                if ($product['stock_amount'] !== 0) {
                    $product = GocProduct::where('product_id', $goc->dataId)->update([
                        'stock_amount' => $product['stock_amount'] - 1,
                    ]);
                }
                $product      = GocProduct::where('product_id', $goc->dataId)->first('stock_amount');
                $stock_amount = $product['stock_amount'];
                return response()->json([
                    'status'       => 200,
                    'message'      => "Decrease stock amount",
                    'stock_amount' => $stock_amount,
                ]);
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function update_Product_Intervention(Request $goc)
    {
        if (Auth::check()) {
            // dd($goc);
            $product = GocProduct::where('product_id', $goc->product_id)->first();
            // dd($product);
            $updateProduct = GocProduct::where('product_id', $goc->product_id)->update([
                'stock_amount'         => $product['stock_amount'] + $goc->add_stock,
                'back_order'           => $goc->back_order,
                'zero_stock_action'    => $goc->zero_stock_action,
                'show_available_stock' => $goc->show_availible_stock,
                'number_input'         => $goc->number_input,
                'product_visibility'   => $goc->product_visbility,
                'return_replace'       => $goc->return_replace,
                'rr_timeline'          => $goc->rr_timeline,
            ]);
            $add_product_logs = GocProductActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => "Update Intervention",
                'activity_notes' => substr($product['prod_name'], 0, 18) . 'Updated product Intervention',
                'id'             => $goc->product_id,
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
                'activity_type'  => 'Updated Product Intervention',
                'activity_notes' => substr($product['prod_name'], 0, 18) . " Updated product Intervention.",
                'id'             => $goc->product_id,
                'id_source'      => 'Intervention',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            if ($updateProduct) {
                return redirect()->route('manage_inventory', ['success' => 'modified'])->with('success', 'Product intervention updated successfully.');
            }
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function hsnSacConfig()
    {
        return $this->belongsTo(ZHsnSacConfig::class, 'hsn_sac_id', 'hsn_sac_id');
    }
    public function manage_price()
    {
        if (Auth::check()) {
            $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());

            // Fetch paginated products
            $productPagination = GocProduct::whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->orderBy('product_id', 'DESC')
                ->paginate(250);

                                                                            // Get unique HSN/SAC IDs from products
            $hsnSacIds = $productPagination->pluck('hsn_sac_id')->filter(); // Filter to exclude null values

            // Fetch HSN/SAC tax slab data
            $hsnSacData = ZHsnSacConfig::whereIn('hsn_sac_id', $hsnSacIds)
                ->select('hsn_sac_id', 'hsn_sac_tax')
                ->get()
                ->keyBy('hsn_sac_id'); // Group by HSN/SAC ID for efficient lookup

            // Get product IDs for logs
            $productIds = $productPagination->pluck('product_id');

            // Fetch logs for modification history
            $lastModifiedLogs = GocActivityLogs::where(function ($query) {
                $query->where('activity_type', 'Product Added')
                    ->orWhere('activity_type', 'Product Modified');
            })
                ->whereIn('id', $productIds)
                ->select('id', 'user_name as modified_by', 'date as modified_at', 'time')
                ->get()
                ->keyBy('id'); // Group by `id` for efficient lookup

            // Add tax slab and last modified details to each product
            $productsWithDetails = $productPagination->getCollection()->map(function ($product) use ($hsnSacData, $lastModifiedLogs) {
                // Add tax slab
                $product->hsn_sac_tax = $hsnSacData->get($product->hsn_sac_id)->hsn_sac_tax ?? 'N/A';

                // Add last modified details
                $log                    = $lastModifiedLogs->get($product->product_id);
                $product->last_modified = $log ? $log->toArray() : null;

                return $product;
            });

            // Update the pagination collection
            $productPagination->setCollection($productsWithDetails);

            return view('pages.Inventory.manage_price', ['product' => $productPagination]);
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }

    }
    public function manage_hsn_sac_code()
    {
        if (Auth::check()) {
            $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());

            // Fetch HSN/SAC codes
            $hsnsac_code = ZHsnSacConfig::whereRaw('STR_TO_DATE(hsn_sac_publish_date, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->orderBy('hsn_sac_id', 'DESC')
                ->paginate(250);

            // Extract HSN/SAC IDs
            $hsnsacIds = $hsnsac_code->pluck('hsn_sac_id');

            // Fetch SKU codes grouped by HSN/SAC IDs
            $productSkuCodes = GocProduct::whereIn('hsn_sac_id', $hsnsacIds)
                ->select('hsn_sac_id', 'sku_code')
                ->get()
                ->groupBy('hsn_sac_id')
                ->map(function ($items) {
                    return $items->pluck('sku_code')->all();
                });

            // Fetch last modified details from GocActivityLogs
            $lastModifiedLogs = GocActivityLogs::where(function ($query) {
                $query->where('activity_type', 'HSN/SAC Added')
                    ->orWhere('activity_type', 'HSN/SAC Modified');
            })
                ->whereIn('id', $hsnsacIds)
                ->select('id', 'user_name as modified_by', 'date as modified_at', 'time')
                ->get()
                ->keyBy('id'); // Group by `id` for easy lookup

            // Add SKU codes and last modified details to the pagination collection
            $hsnsac_code->getCollection()->transform(function ($item) use ($productSkuCodes, $lastModifiedLogs) {
                $item->sku_codes = $productSkuCodes->get($item->hsn_sac_id, []); // Default to empty array if no SKU codes

                // Add last modified details
                $log               = $lastModifiedLogs->get($item->hsn_sac_id);
                $item->modified_by = $log->modified_by ?? 'N/A'; // Default to 'N/A' if not found
                $item->modified_at = $log->modified_at ?? 'N/A'; // Default to 'N/A' if not found

                return $item;
            });

            $hsnsacCount = $hsnsac_code->total(); // Total items across all pages
            return view('pages.Inventory.manage_hsnsac', compact('hsnsac_code', 'hsnsacCount'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }

    public function manage_gst_codes()
    {
        if (Auth::check()) {
            $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
            $product     = GocProduct::whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->orderBy('product_id', 'DESC')
                ->paginate(250);
            $productCount = $product->count();
            return view('pages.Inventory.manage_gst', compact('product', 'productCount'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function update_product()
    {
        if (Auth::check()) {
            $nowDateTime = Carbon::createFromFormat('d M Y H:i', now_date_and_time());
            $product     = GocProduct::whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->orderBy('product_id', 'DESC')
                ->paginate(20);
            $withOutHSNproduct = GocProduct::whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->where(function ($query) {
                    $query->whereNull('hsn_sac_id')
                        ->orWhere('hsn_sac_id', '=', 0);
                })
                ->orderBy('product_id', 'DESC')
                ->paginate(20);
            $productCount = GocProduct::whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->orderBy('product_id', 'DESC')->count();
            $withOutHSNproductCount = GocProduct::whereRaw('STR_TO_DATE(product_publish_date, "%d %b %Y %H:%i") <= ?', [$nowDateTime->format('Y-m-d H:i:s')])
                ->where(function ($query) {
                    $query->whereNull('hsn_sac_id')
                        ->orWhere('hsn_sac_id', '=', 0);
                })
                ->orderBy('product_id', 'DESC')->count();
            return view('pages.Inventory.update_product', compact('withOutHSNproduct', 'withOutHSNproductCount', 'product', 'productCount'));
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
    public function update_product_hsn_intervention_post(Request $goc)
    {
        if (Auth::check()) {
            // dd($goc);
            // hsn_sac_code
            // product_id
            $searchProduct = GocProduct::where('product_id', $goc->product_id)->first(['prod_name']);
            // dd($searchProduct->prod_name);
            $updateProductHSN = GocProduct::where('product_id', $goc->product_id)->update([
                'hsn_sac_id' => $goc->hsn_sac_code,
            ]);
            $add_logs = GocActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => 'Updated Product HSN Code',
                'activity_notes' => substr($searchProduct->prod_name, 0, 18) . " Updated Product HSN Code.",
                'id'             => $goc->product_id,
                'id_source'      => 'Intervention',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            $add_product_logs = GocProductActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => "Update Product HSN Code",
                'activity_notes' => substr($searchProduct->prod_name, 0, 18) . 'Updated Product HSN Code',
                'id'             => $goc->product_id,
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            return redirect()->route('update_product', ['success' => 'modified'])->with('success', 'Product intervention updated successfully.');
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }

    public function update_product_price(Request $goc)
    {
        // dd($goc);
        if (Auth::check()) {
            $product              = GocProduct::where('product_id', $goc->product_id)->first();
            $product->product_mrp = isset($goc->update_mrp) ? $goc->update_mrp : null;
            $product->our_price   = isset($goc->update_our_price) ? $goc->update_our_price : null;
            $product->save();
            $add_product_logs = GocProductActivityLogs::create([
                'u_id'           => Auth::user()->u_id,
                'role_id'        => Auth::user()->role_id,
                'module_id'      => Auth::user()->module_id,
                'user_name'      => Auth::user()->name,
                'activity_type'  => "Update Product Price",
                'activity_notes' => substr($product->prod_name, 0, 18) . 'Updated Product Price',
                'id'             => $goc->product_id,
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
                'activity_type'  => 'Update Product Price',
                'activity_notes' => substr($product['prod_name'], 0, 18) . " Update Product Price.",
                'id'             => $goc->product_id,
                'id_source'      => 'Intervention',
                'date'           => today_date(),
                'time'           => today_time(),
                'ip'             => get_client_ip(),
                'browser'        => get_client_browser(),
            ]);
            return response()->json([
                'message' => 'Product price updated successfully.',
                'host'    => $product,
                'status'  => 200,
            ]);
        } else {
            return redirect("/")->with('login_error', 'Login details are not valid');
        }
    }
}
