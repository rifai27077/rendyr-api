<?php

namespace App\Http\Controllers;

use App\Models\DeliveryOrder;
use App\Models\Inventory;
use App\Models\InventoryXReset;
use App\Models\Order;
use App\Models\OrderDelivery;
use App\Models\OrderDetail;
use App\Models\OrderReservation;
use App\Models\OrderService;
use App\Models\OrderTable;
use App\Models\Payment;
use App\Models\PickupOrder;
use App\Models\Po;
use App\Models\Quotation;
use App\Models\QuotationDetail;
use App\Models\Reset;
use App\Models\SaleOrder;
use App\Models\StockJournal;
use App\Models\Tables;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class ResetController extends Controller
{
    // Index Page
    public function index(Request $req)
    {
        $data = new Reset();

        // Return DataTable
        return DataTables::of($data->orderBy('id', 'DESC')->get())
            ->addIndexColumn()
            ->addColumn('action', function ($data) use ($req) {
                $url = 'manage-reset';
                // $outlet_id = $req->outlet_id;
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

    // Reset Data
    public function reset($outlet_id)
    {
        try {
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
            // - quotations
            // - sale_orders
            // - inventories (bukan di hapus, tapi set semua quantity nya jadi 0)
            $response = DB::transaction(function () use ($outlet_id) {
                // initialize master data reset
                $reset = new Reset();
                $reset->outlet_id = $outlet_id;
                $reset->start_reset_date = Carbon::now()->format('Y-m-d H:i:s');

                $order = Order::where('outlet_id', $outlet_id)->get();
                $orderId = $order->pluck('id');

                // soft delete
                PickupOrder::where('outlet_id', $outlet_id)->delete();
                OrderDetail::where('outlet_id', $outlet_id)->delete();
                OrderService::where('outlet_id', $outlet_id)->delete();
                OrderTable::whereIn('order_id', $orderId)->delete();
                OrderDelivery::where('outlet_id', $outlet_id)->delete();
                OrderReservation::where('outlet_id', $outlet_id)->delete();
                Payment::where('outlet_id', $outlet_id)->delete();
                StockJournal::where('outlet_id', $outlet_id)->delete();
                Po::where('outlet_id', $outlet_id)->delete();
                Quotation::where('outlet_id', $outlet_id)->delete();
                QuotationDetail::where('outlet_id', $outlet_id)->delete();
                SaleOrder::where('outlet_id', $outlet_id)->delete();
                DeliveryOrder::where('outlet_id', $outlet_id)->delete();

                Order::where('outlet_id', $outlet_id)->delete();

                Tables::where('outlet_id', $outlet_id)->update(['is_available' => 1]);

                // save reset
                $reset->end_reset_date = Carbon::now()->format('Y-m-d H:i:s');
                $reset->save();

                // // set inventory
                // $inventory = Inventory::where('outlet_id', $outlet_id)->get();
                // $inventory = $inventory->transform(function ($item) use ($reset) {

                //     $inventoryXreset = new InventoryXReset();
                //     $inventoryXreset->reset_id = $reset->id;
                //     $inventoryXreset->inventory_id = $item->id;
                //     $inventoryXreset->quantity = $item->quantity;
                //     $inventoryXreset->save();

                //     $item['quantity'] = 0;
                //     $item->save();

                //     return $item;
                // });

                //    set reset id
                // PickupOrder::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
                // OrderDetail::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
                // OrderService::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
                // OrderDelivery::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
                // OrderReservation::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
                // Payment::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
                // StockJournal::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
                // Po::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
                // Quotation::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
                // QuotationDetail::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
                // SaleOrder::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
                // DeliveryOrder::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
                // Order::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
                // OrderTable::whereIn('order_id', $orderId)->onlyTrashed()->update(['reset_id' => $reset->id]);

                return $reset;
            });

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mereset Data!'
            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Rollback Data
    public function rollback($outlet_id, $reset_id)
    {
        try {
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
            // - quotations
            // - sale_orders
            // - inventories (bukan di hapus, tapi set semua quantity nya jadi 0)

            $reset = Reset::where('id', $reset_id)->where('outlet_id', $outlet_id)->first();
            if(!$reset)
                return null;


            $response = DB::transaction(function () use ($reset) {
                
                PickupOrder::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
                OrderDetail::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
                OrderService::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
                OrderDelivery::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
                OrderReservation::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
                Payment::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
                // StockJournal::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
                Po::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
                Quotation::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
                QuotationDetail::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
                SaleOrder::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
                DeliveryOrder::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);

                Order::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);
                // $order = Order::where('reset_id', $reset->id)->onlyTrashed()->get();
                // $orderId = $order->pluck('id');
                OrderTable::where('reset_id', $reset->id)->onlyTrashed()->update(['deleted_at' => null]);

                // dd($order);

                $reset->status_id = 1;
                $reset->save();

                return $reset;
            });

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Rollback Data!'
            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }
}
