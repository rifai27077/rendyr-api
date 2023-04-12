<?php

namespace App\Http\Controllers;

use App\Models\DeliveryOrder;
use App\Models\Inventory;
use App\Models\InventoryXReset;
use App\Models\Invoice;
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
    public function reset($outlet_id)
    {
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

        DB::transaction(function () use ($outlet_id) {
            // initialize master data reset
            $reset = new Reset();
            $reset->outlet_id = $outlet_id;
            $reset->start_reset_date = Carbon::now()->format('Y-m-d H:i:s');
            $order = Order::where('outlet_id', $outlet_id)->get();
            $orderId = $order->pluck('id');

            // soft delete
            Order::where('outlet_id', $outlet_id)->delete();
            OrderDetail::where('outlet_id', $outlet_id)->delete();
            PickupOrder::where('outlet_id', $outlet_id)->delete();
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
            Invoice::where('outlet_id', $outlet_id)->delete();
            Tables::where('outlet_id', $outlet_id)->update(['is_available' => 1]);

            // save reset
            $reset->end_reset_date = Carbon::now()->format('Y-m-d H:i:s');
            $reset->save();

            // bulk insert to inventory_x_reset
            $inventory = Inventory::select('id', 'quantity', 'created_at', 'updated_at')->where('outlet_id', $outlet_id);
            $inventoryResult = $inventory->get()->transform(function ($item) use ($reset) {
                $item->inventory_id = $item->id;
                $item->reset_id = $reset->id;
                return $item;
            })->toArray();
            InventoryXReset::insert($inventoryResult);

            // update inventory quantity to 0
            $inventory->update(['quantity' => 0]);

            // set reset id
            Order::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
            OrderDetail::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
            PickupOrder::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
            OrderService::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
            OrderTable::whereIn('order_id', $orderId)->onlyTrashed()->update(['reset_id' => $reset->id]);
            OrderDelivery::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
            OrderReservation::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
            Payment::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
            StockJournal::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
            Po::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
            Quotation::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
            QuotationDetail::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
            SaleOrder::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
            DeliveryOrder::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
            Invoice::where('outlet_id', $outlet_id)->onlyTrashed()->update(['reset_id' => $reset->id]);
        });
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Mereset Data!'
        ]);
    }

    // rollback reset
    public function rollback($outlet_id, $reset_id)
    {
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

        $reset = Reset::where([
            ['id', $reset_id],
            ['outlet_id', $outlet_id]
        ])->first();
        if (!$reset)
            return response()->make('', 204);
        DB::transaction(function () use ($reset) {
            // rollback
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
