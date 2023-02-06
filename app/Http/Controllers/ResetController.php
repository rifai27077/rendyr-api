<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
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
use App\Models\Reset;
use App\Models\SaleOrder;
use App\Models\StockJournal;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ResetController extends Controller
{
    // Delete Data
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
                SaleOrder::where('outlet_id', $outlet_id)->delete();
                Inventory::where('outlet_id', $outlet_id)->update(['quantity' => 0]);

                Order::where('outlet_id', $outlet_id)->delete();

                
                $reset->end_reset_date = Carbon::now()->format('Y-m-d H:i:s');
                $reset->save();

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
}
