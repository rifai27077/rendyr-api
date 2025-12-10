<?php

namespace App\Http\Controllers;

use App\Models\Commission;
use App\Models\CommissionXEmployee;
use App\Models\CommissionXOnlineReseller;
use App\Models\CommissionXProduct;
use App\Models\Coupon;
use App\Models\Customer;
use App\Models\CustomerType;
use App\Models\DeliveryOrder;
use App\Models\Inventory;
use App\Models\InventoryXReset;
use App\Models\Invoice;
use App\Models\Membership;
use App\Models\MembershipType;
use App\Models\Order;
use App\Models\OrderDelivery;
use App\Models\OrderDetail;
use App\Models\OrderReservation;
use App\Models\OrderService;
use App\Models\OrderTable;
use App\Models\Payment;
use App\Models\PickupOrder;
use App\Models\Po;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductMaterial;
use App\Models\ProductVariance;
use App\Models\ProductXBundle;
use App\Models\ProductXProductMaterial;
use App\Models\ProductXProductVariance;
use App\Models\Promo;
use App\Models\PromoType;
use App\Models\Quotation;
use App\Models\QuotationDetail;
use App\Models\Reset;
use App\Models\SaleOrder;
use App\Models\StockJournal;
use App\Models\Supplier;
use App\Models\Tables;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class ResetController extends Controller
{

    // TRANSACTIONAL TABLE
    // - orders
    // - order_details
    // - pickup_orders
    // - order_services
    // - order_tables
    // - order_deliveries
    // - order_reservations
    // - payments
    // - stock_journals
    // - po
    // - quotation
    // - quotation_details
    // - sale_orders
    // - delivery_orders
    // - invoices
    // - tables
    // - inventories (bukan di hapus, tapi set semua quantity nya jadi 0)

    // MASTER TABLE
    /*
     * customers
     * customer_types
     * memberships
     * membership_types
     * promos
     * promo_types
     * coupons
     * products
     * product_categories
     * product_variances
     * product_x_product_variance
     * product_materials
     * inventories
     * product_x_product_material
     * product_x_bundle
     * commissions
     * commission_x_product
     * commission_x_employee
     * commission_x_online_reseller
     * suppliers
     * vehicles
     */

    // datatable
    public function index(Request $req)
    {
        $data = new Reset();
        // Return DataTable
        return DataTables::of($data->orderBy('id', 'DESC')->get())
            ->addIndexColumn()
            ->addColumn('action', function ($data) use ($req) {
                $url = 'manage-reset';
                $outlet_id = '';
                return view('component.reset_action_column', compact('data', 'url', 'outlet_id'))->render();
            })
            ->addColumn('outlet_name', function ($data) {
                return $data->outlet->name ?? '';
            })
            ->addColumn('status_display', function ($data) {
                return $data->status_id ? "Rollback" : "Open";
            })
            ->editColumn('show_time', function ($data) {
                return date('d-m-Y H:i:s', strtotime($data->show_time));
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    // reset
    public function reset(Request $req, $outlet_id)
    {
        DB::transaction(function () use ($req, $outlet_id) {
            // initialize master data reset
            $reset = new Reset();
            $reset->outlet_id = $outlet_id;
            $reset->start_reset_date = Carbon::now()->format('Y-m-d H:i:s');
            $order = Order::where('outlet_id', $outlet_id)->get();
            $orderId = $order->pluck('id');

            // soft delete transactional data
            Order::where('outlet_id', $outlet_id)->delete();
            OrderDetail::where('outlet_id', $outlet_id)->delete();
            PickupOrder::where('outlet_id', $outlet_id)->delete();
            OrderService::where('outlet_id', $outlet_id)->delete();
            OrderTable::whereIn('order_id', $orderId)->delete();
            OrderDelivery::where('outlet_id', $outlet_id)->delete();
            OrderReservation::where('outlet_id', $outlet_id)->delete();
            Payment::where('outlet_id', $outlet_id)->delete();
            Quotation::where('outlet_id', $outlet_id)->delete();
            QuotationDetail::where('outlet_id', $outlet_id)->delete();
            DeliveryOrder::where('outlet_id', $outlet_id)->delete();
            Invoice::where('outlet_id', $outlet_id)->delete();
            Tables::where('outlet_id', $outlet_id)->update(['is_available' => 1]);

            StockJournal::where('outlet_id', $outlet_id)->delete();
            Po::where('outlet_id', $outlet_id)->delete();
            SaleOrder::where('outlet_id', $outlet_id)->delete();

            // save reset
            $reset->end_reset_date = Carbon::now()->format('Y-m-d H:i:s');
            $reset->save();

            // bulk insert to inventory_x_reset
            $inventory = Inventory::select('id', 'quantity', 'created_at', 'updated_at')->where('outlet_id', $outlet_id);
            $inventoryResult = $inventory->get()->transform(function ($item) use ($reset) {
                $item->inventory_id = $item->id;
                $item->reset_id = $reset->id;
                return collect($item)->forget('id');
            })->toArray();
            InventoryXReset::insert($inventoryResult);

            // // update inventory quantity to 0
            $inventory->update(['quantity' => 0]);

            // soft delete master data
            if ($req->has('reset_master') && $req->reset_master == "true") {
                Customer::where('outlet_id', $outlet_id)->delete();
                CustomerType::where('outlet_id', $outlet_id)->delete();
                Membership::where('outlet_id', $outlet_id)->delete();
                MembershipType::where('outlet_id', $outlet_id)->delete();
                Promo::where('outlet_id', $outlet_id)->delete();
                PromoType::where('outlet_id', $outlet_id)->delete();
                Coupon::where('outlet_id', $outlet_id)->delete();
                Product::where('outlet_id', $outlet_id)->delete();
                ProductCategory::where('outlet_id', $outlet_id)->delete();
                ProductVariance::where('outlet_id', $outlet_id)->delete();
                ProductXProductVariance::where('outlet_id', $outlet_id)->delete();
                ProductMaterial::where('outlet_id', $outlet_id)->delete();
                Inventory::where('outlet_id', $outlet_id)->delete();
                ProductXProductMaterial::where('outlet_id', $outlet_id)->delete();
                ProductXBundle::where('outlet_id', $outlet_id)->delete();
                Commission::where('outlet_id', $outlet_id)->delete();
                CommissionXProduct::where('outlet_id', $outlet_id)->delete();
                CommissionXEmployee::where('outlet_id', $outlet_id)->delete();
                CommissionXOnlineReseller::where('outlet_id', $outlet_id)->delete();
                Supplier::where('outlet_id', $outlet_id)->delete();
                Vehicle::where('outlet_id', $outlet_id)->delete();

                // set reset id
                Customer::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
                CustomerType::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
                Membership::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
                MembershipType::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
                Promo::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
                PromoType::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
                Coupon::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
                Product::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
                ProductCategory::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
                ProductVariance::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
                ProductXProductVariance::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
                ProductMaterial::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
                Inventory::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
                ProductXProductMaterial::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
                ProductXBundle::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
                Commission::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
                CommissionXProduct::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
                CommissionXEmployee::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
                CommissionXOnlineReseller::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
                Supplier::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
                Vehicle::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
            }

            // set reset id
            Order::where('outlet_id', $outlet_id)->where('reset_id', 0)->onlyTrashed()->update(['reset_id' => $reset->id]);
            OrderDetail::where('outlet_id', $outlet_id)->where('reset_id', 0)->onlyTrashed()->update(['reset_id' => $reset->id]);
            PickupOrder::where('outlet_id', $outlet_id)->where('reset_id', 0)->onlyTrashed()->update(['reset_id' => $reset->id]);
            OrderService::where('outlet_id', $outlet_id)->where('reset_id', 0)->onlyTrashed()->update(['reset_id' => $reset->id]);
            OrderTable::whereIn('order_id', $orderId)->onlyTrashed()->update(['reset_id' => $reset->id]);
            OrderDelivery::where('outlet_id', $outlet_id)->where('reset_id', 0)->onlyTrashed()->update(['reset_id' => $reset->id]);
            OrderReservation::where('outlet_id', $outlet_id)->where('reset_id', 0)->onlyTrashed()->update(['reset_id' => $reset->id]);
            Payment::where('outlet_id', $outlet_id)->where('reset_id', 0)->onlyTrashed()->update(['reset_id' => $reset->id]);
            Quotation::where('outlet_id', $outlet_id)->where('reset_id', 0)->onlyTrashed()->update(['reset_id' => $reset->id]);
            QuotationDetail::where('outlet_id', $outlet_id)->where('reset_id', 0)->onlyTrashed()->update(['reset_id' => $reset->id]);
            DeliveryOrder::where('outlet_id', $outlet_id)->where('reset_id', 0)->onlyTrashed()->update(['reset_id' => $reset->id]);
            Invoice::where('outlet_id', $outlet_id)->where('reset_id', 0)->onlyTrashed()->update(['reset_id' => $reset->id]);
            StockJournal::where('outlet_id', $outlet_id)->where('reset_id', 0)->onlyTrashed()->update(['reset_id' => $reset->id]);
            Po::where('outlet_id', $outlet_id)->where('reset_id', 0)->onlyTrashed()->update(['reset_id' => $reset->id]);
            SaleOrder::where('outlet_id', $outlet_id)->where('reset_id', 0)->onlyTrashed()->update(['reset_id' => $reset->id]);
        });
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Mereset Data!'
        ]);
    }

    public function resetOnlyProduct(Request $req, $outlet_id)
    {
        DB::transaction(function () use ($req, $outlet_id) {
            Product::where('outlet_id', $outlet_id)->delete();
            // ProductCategory::where('outlet_id', $outlet_id)->delete();
            // ProductVariance::where('outlet_id', $outlet_id)->delete();
            ProductXProductVariance::where('outlet_id', $outlet_id)->delete();
            ProductMaterial::where('outlet_id', $outlet_id)->delete();
            Inventory::where('outlet_id', $outlet_id)->delete();
            ProductXProductMaterial::where('outlet_id', $outlet_id)->delete();
            ProductXBundle::where('outlet_id', $outlet_id)->delete();
            Commission::where('outlet_id', $outlet_id)->delete();
            CommissionXProduct::where('outlet_id', $outlet_id)->delete();
            CommissionXEmployee::where('outlet_id', $outlet_id)->delete();
            CommissionXOnlineReseller::where('outlet_id', $outlet_id)->delete();
        });

        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Mereset Data!'
        ]);
    }

    // rollback reset
    public function rollback($outlet_id, $reset_id)
    {
        $reset = Reset::where([
            ['id', $reset_id],
            ['outlet_id', $outlet_id]
        ])->first();
        if (!$reset)
            return response()->make('', 204);
        DB::transaction(function () use ($reset) {
            // rollback master data
            Customer::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
            CustomerType::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
            Membership::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
            MembershipType::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
            Promo::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
            PromoType::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
            Coupon::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
            Product::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
            ProductCategory::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
            ProductVariance::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
            ProductXProductVariance::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
            ProductMaterial::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
            Inventory::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
            ProductXProductMaterial::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
            ProductXBundle::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
            Commission::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
            CommissionXProduct::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
            CommissionXEmployee::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
            CommissionXOnlineReseller::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
            Supplier::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
            Vehicle::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
            // rollback transactional data
            Order::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
            OrderDetail::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
            PickupOrder::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
            OrderService::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
            OrderTable::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
            OrderDelivery::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
            OrderReservation::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
            Payment::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
            StockJournal::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
            Po::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
            Quotation::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
            QuotationDetail::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
            SaleOrder::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
            DeliveryOrder::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
            Invoice::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
            // rollback inventory
            $inventoryXReset = InventoryXReset::where('reset_id', $reset->id)->get();
            foreach ($inventoryXReset as $value) {
                $inventory = Inventory::where('id', $value->inventory_id)->withTrashed()->first();
                if ($inventory) {
                    $inventory->quantity = $inventory->quantity + $value->quantity;
                    $inventory->deleted_at = null;
                    $inventory->save();
                }
            }
            // update reset status
            $reset->status_id = 1;
            $reset->save();
        });
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Rollback Data!'
        ]);
    }
}
