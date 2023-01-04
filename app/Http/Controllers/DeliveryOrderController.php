<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\DeliveryOrder;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class DeliveryOrderController extends Controller
{

    // Validations
    public function validation($req)
    {
        return Validator::make($req->all(), [
            'outlet_id' => 'required|exists:App\Models\Outlet,id',
            'order_id' => 'required',
            // 'order_number' => 'required',
            // 'order_date' => 'required',
            // 'invoice_id' => 'required',
            // 'invoice_number' => 'required',
            // 'invoice_date' => 'required',
            // 'customer_id' => 'required',
            'store_staff' => 'nullable',
            'delivery_staff' => 'nullable',
            'customer_address' => 'nullable',
            'do_number' => 'nullable',
            'remarks' => 'nullable'
        ], [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'min' => 'Kolom :attribute minimal 3 digit',
            'numeric' => 'Kolom :attribute harus berupa angka'
        ], [
            'order_id' => 'Order',
            'remarks' => 'Keterangan',
            'invoice_id' => 'Invoice',
            'customer_id' => 'Pelanggan',
            'store_staff' => 'Staf Gudang',
            'delivery_staff' => 'Staf Pengirim'
        ]);
    }

    // Index Page
    public function index(Request $req)
    {
        $data = new DeliveryOrder();
        $data = DeliveryOrder::where('outlet_id', $req->outlet_id);

        // Return DataTable
        return DataTables::of($data->orderBy('created_at', 'DESC')->get())
            ->addIndexColumn()
            ->addColumn('status_display', function ($data) {
                $status_display = "";
                if ($data->status == 0) {
                    $status_display = "Belum Terkirim";
                } else if ($data->status == 1) {
                    $status_display = "Sedang Dikirm";
                } else if ($data->status == 2) {
                    $status_display = "Terkirim";
                }

                return $status_display;
            })
            ->addColumn('action', function ($data) use ($req) {
                $url = 'delivery-order';
                $outlet_id = $req->outlet_id;
                return view('component.delivery_order_action_column', compact('data', 'url', 'outlet_id'))->render();
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    // Get All DeliveryOrder Data
    public function fetch(Request $req)
    {
        try {

            // Query Data
            $data = DeliveryOrder::whereId($req->outlet_id)->get();

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Get 1 Row Data
    public function get($id)
    {
        try {
            // Query Data
            $data = DeliveryOrder::find($id);
            if ($data) {
                $order_details = OrderDetail::where('order_id', $data->order_id)->join('products', 'products.id', '=', 'order_details.product_id')->get();
                $data->order_item_list = $order_details;
                $data->invoice_date_display = Carbon::parse($data->invoice_date)->format('d F Y');
                $data->outlet_address = $data->outlet->address ?? '';
                $data->outlet_image = $data->outlet->image ?? '';
            }
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get 1 Row Data
    public function getInvoiceByOrder($orderId)
    {
        try {
            // Query Data
            $data = Invoice::where('order_id', $orderId)->first();

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get 1 Row Data
    public function printCounter($id)
    {
        try {
            // Query Data
            $data = DeliveryOrder::whereId($id)->first();
            if ($data) {
                $data->printed_count = $data->printed_count + 1;
                $data->save();
            }
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Store Data
    public function store(Request $req)
    {
        // Validasi Data
        $validator = $this->validation($req);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
        try {
            $doNumber = "";

            $delivery_order = DeliveryOrder::where('outlet_id', $req->outlet_id)->whereDate('created_at', Carbon::today())->orderBy('created_at', 'DESC')->first();
            if ($delivery_order) {
                $lastDoNumber = substr($delivery_order->do_number, -3);
                $doNumber = "DO-" . Carbon::now()->format('Y') . Carbon::now()->format('m') . Carbon::now()->format('d') . str_pad($lastDoNumber + 1, 3, "0", STR_PAD_LEFT);
            } else {
                $doNumber = "DO-" . Carbon::now()->format('Y') . Carbon::now()->format('m') . Carbon::now()->format('d') . str_pad(1, 3, "0", STR_PAD_LEFT);
            }

            // Query Insert Data
            $item = new DeliveryOrder();
            // order
            $order = Order::find($req->order_id);
            $item->order_id = $req->order_id;
            $item->order_number = $order->code;
            $item->order_date = $order->transaction_date;

            // invoice
            $invoice = Invoice::where('order_id', $req->order_id)->first();
            $item->invoice_id = $invoice->id;
            $item->invoice_number = $invoice->invoice_number;
            $item->invoice_date = $invoice->invoice_date;

            // customer
            $customer = Customer::find($order->customer_id);
            $item->customer_id = $order->customer_id;
            $item->customer_name = $customer->name;
            $item->customer_address = $req->has('customer_address') ? $req->customer_address : null;
            $item->store_staff = $req->has('store_staff') ? $req->store_staff : null;
            $item->delivery_staff = $req->has('delivery_staff') ? $req->delivery_staff : null;
            $item->outlet_id = $req->outlet_id;
            $item->remarks = $req->remarks;
            $item->status = $req->status;
            $item->do_number = $doNumber;
            $item->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $item->id
            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Update Data
    public function update(Request $req, $id)
    {
        // Validasi Data
        $validator = $this->validation($req);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
        try {

        $item = DB::transaction(function () use($req, $id){
        
            // Query Insert Data
            $item = DeliveryOrder::whereId($id)->first();
            // order
            $order = Order::find($req->order_id);
            $item->order_id = $req->order_id;
            $item->order_number = $order->code;
            $item->order_date = $order->transaction_date;

            // invoice
            $invoice = Invoice::where('order_id', $req->order_id)->first();
            $item->invoice_id = $invoice->id;
            $item->invoice_number = $invoice->invoice_number;
            $item->invoice_date = $invoice->invoice_date;

            // customer
            $customer = Customer::find($order->customer_id);
            $item->customer_id = $order->customer_id;
            $item->customer_name = $customer->name;
            $item->customer_address = $req->has('customer_address') ? $req->customer_address : $item->customer_address;
            $item->store_staff = $req->has('store_staff') ? $req->store_staff : $item->store_staff;
            $item->delivery_staff = $req->has('delivery_staff') ? $req->delivery_staff : $item->delivery_staff;
            $item->outlet_id = $req->outlet_id;
            $item->remarks = $req->remarks;
            $item->status = $req->status;
            // $item->do_number = $item->do_number;

            $item->save();

            // update invoice status
            if($item->status == 2){
                $invoice = Invoice::find($item->invoice_id);
                if(!$invoice)
                        return null;
    
                $invoice->delivery_status = 1;
                $invoice->save();
            }
            return $item;
        });

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $item->id
            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Delete Data
    public function delete($id)
    {
        try {

            // Delete Data
            DeliveryOrder::whereId($id)->delete();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Data!'
            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function generateDoNumber(Request $req, $outletId)
    {
        $doNumber = "";
        $delivery_order = DeliveryOrder::where('outlet_id', $outletId)->whereDate('created_at', Carbon::today())->orderBy('created_at', 'DESC')->first();
        if ($delivery_order) {
            $lastDoNumber = substr($delivery_order->do_number, -3);
            $doNumber = "DO-" . Carbon::now()->format('Y') . Carbon::now()->format('m') . Carbon::now()->format('d') . str_pad($lastDoNumber + 1, 3, "0", STR_PAD_LEFT);
        } else {
            $doNumber = "DO-" . Carbon::now()->format('Y') . Carbon::now()->format('m') . Carbon::now()->format('d') . str_pad(1, 3, "0", STR_PAD_LEFT);
        }

        // return $doNumber;
        return response()->json([
            'do_number' => $doNumber
        ]);
    }
}
