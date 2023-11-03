<?php

namespace App\Http\Controllers;

use App\Helpers\Constant;
use App\Helpers\OrderHelper;
use App\Helpers\StorageHelper;
use App\Http\Requests\PickupOrderRequest;
use App\Models\Customer;
use App\Models\PickupOrder;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;
use Intervention\Image\ImageManagerStatic as Image;

class PickupOrderController extends Controller
{

    protected $defaultFilePath;

    public function __construct()
    {
        $this->defaultFilePath = Constant::$PICKUP_DEFAULT_FILEPATH;
    }

    // datatable
    public function datatable(Request $req)
    {
        $data = PickupOrder::where('outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0)
            ->with('workstate:id,name', 'itemType:id,name', 'order', 'customer:id,customer_type_id,name,phone', 'customer.membership')
            ->select('pickup_orders.*');
        // pickup date
        if ($req->has('start_date') && $req->has('end_date') && $req->start_date != '' && $req->end_date != '')
            $data = $data->whereBetween('pickup_orders.created_at', [$req->start_date, $req->end_date]);
        // customer id
        if ($req->has('customer_id') && $req->customer_id != '')
            $data = $data->where('pickup_orders.customer_id', $req->customer_id);
        // user id
        if ($req->has('user_id') && $req->user_id != '')
            $data = $data->where('pickup_orders.user_id', $req->user_id);
        // item type
        if ($req->has('item_type_id') && $req->item_type_id != '')
            $data = $data->where('pickup_orders.item_type_id', $req->item_type_id);
        // workstate id
        if ($req->has('workstate_id') && $req->workstate_id != '')
            $data = $data->where('pickup_orders.workstate_id', $req->workstate_id);
        // default order
        if (!$req->has('order'))
            $data = $data->orderBy('pickup_orders.created_at', 'DESC');
        $dataTable = DataTables::eloquent($data)->addIndexColumn();
        // add items column
        if ($req->has('with_items') && $req->with_items == 'true')
            $dataTable->addColumn('items', function ($data) {
                $arr = [];
                if ($data->order) {
                    foreach ($data->order->orderDetails as $index => $value) {
                        array_push($arr, "$value->quantity x $value->product_name");
                    }
                }
                return $arr;
            });
        return $dataTable->make(true);
    }

    // fetch
    public function fetch(Request $req)
    {
        $data = PickupOrder::with('workstate:id,name', 'order', 'itemType:id,name')->where('outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0);
        // filter time
        if ($req->has('time_filter_id') && $req->time_filter_id != Constant::$ORDER_CUSTOM_CALENDAR && (!$req->has('startDate') || !$req->has('endDate'))) {
            $timeFilter = $req->time_filter_id;
            if ($timeFilter == Constant::$ORDER_TODAY) {
                $data->whereDate('pickup_date', date('Y-m-d'));
            } else if ($timeFilter == Constant::$ORDER_YESTERDAY) {
                $data->whereDate('pickup_date', date('Y-m-d', strtotime('-1 days')));
            } else if ($timeFilter == Constant::$ORDER_THIS_WEEK) {
                $data->whereDate('pickup_date', '>=', date('Y-m-d', strtotime('-7 days')))
                    ->whereDate('pickup_date', '<=', date('Y-m-d'));
            } else if ($timeFilter == Constant::$ORDER_THIS_MONTH) {
                $data->whereDate('pickup_date', '>=', Carbon::now()->firstOfMonth()->format('Y-m-d'))
                    ->whereDate('pickup_date', '<=', date('Y-m-d'));
            }
        }
        // filter custom date
        if ($req->has('startDate') && $req->startDate != '')
            $data->whereDate('pickup_date', '>=', $req->startDate);
        if ($req->has('endDate') && $req->endDate != '')
            $data->whereDate('pickup_date', '<=', $req->endDate);
        // customer id
        if ($req->has('customer_id') && $req->customer_id != '')
            $data = $data->where('customer_id', $req->customer_id);
        // user id
        if ($req->has('user_id') && $req->user_id != '')
            $data = $data->where('user_id', $req->user_id);
        // item type id
        if ($req->has('item_type_id') && $req->item_type_id != '')
            $data = $data->where('item_type_id', $req->item_type_id);
        // workstate id
        if ($req->has('workstate_id') && $req->workstate_id != '' && $req->workstate_id != 0)
            $data = $data->where('workstate_id', $req->workstate_id);
        // get count
        $count = $data->count();
        // paginate
        $req->page == 1 ? $skip = 0 : $skip = ($req->page - 1) * $req->limit;
        $data = $data->skip($skip)->take($req->limit);
        $data = $data->get()->transform(function ($item) {
            if ($item->order)
                $item['order_items'] = OrderHelper::getOrderItems($item->order);
            return $item;
        });
        return response()->json([
            'total_row' => $count,
            'data' => $data
        ]);
    }

    // get
    public function get(Request $req, $id)
    {
        $data = PickupOrder::with('workstate:id,name', 'itemType:id,name', 'vehicle:id,name', 'user:id,name')->find($id);
        if (!$data)
            return response()->make('', 204);
        $data->pickup_date = date('Y-m-d', strtotime($data->pickup_date));
        return response()->json($data);
    }

    // store    
    public function store(PickupOrderRequest $req)
    {
        return DB::transaction(function () use ($req) {
            $data = new PickupOrder();
            $filePath = $this->defaultFilePath;
            $data->outlet_id = $req->outlet_id;
            if ($req->has('order_id') && $req->order_id != null) $data->order_id = $req->order_id;
            $data->workstate_id = $req->workstate_id;
            if ($req->has('user_id') && $req->user_id != null) $data->user_id = $req->user_id;
            if ($req->has('customer_id') && $req->customer_id != null) $data->customer_id = $req->customer_id;
            if ($req->has('vehicle_id') && $req->vehicle_id != null) $data->vehicle_id = $req->vehicle_id;
            $data->customer_name = $req->customer_name;
            $data->customer_phone = $req->customer_phone;
            $data->customer_address = $req->customer_address;
            $pickupDateTime = date('Y-m-d H:i:s', strtotime($req->pickup_date . $req->pickup_time));
            $data->pickup_date = $pickupDateTime;
            if ($req->has('vehicle_name')) $data->vehicle_name = $req->vehicle_name;
            if ($req->has('user_name')) $data->user_name = $req->user_name;
            if ($req->has('image')) {
                $image = $req->file('image');
                $imageName = time() . Str::slug("penjemputan-" . $data->pickup_date) . '.' . $image->getClientOriginalExtension();
                $compressedImg = Image::make($image->getRealPath());
                $compressedImg->resize(null, 211, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })->encode('jpg', 50);
                try {
                    // upload image s3
                    $filePath = StorageHelper::store("/images/pickup-list/", $imageName, $compressedImg, true);
                } catch (\Exception $e) {
                    return response()->json([
                        'title' => 'warning',
                        'message' => 'Proses upload gambar gagal, harap coba lagi atau hubungi developer',
                        'exception' => $e->getMessage()
                    ], 422);
                }
            }
            $data->image = $filePath;
            $data->item_type_id = $req->item_type_id;
            $data->description = $req->description;
            if ($req->has('save_customer') && $req->save_customer == 1) {
                $customer = new Customer();
                $customer->outlet_id = $data->outlet_id;
                $customer->name = $data->customer_name;
                $customer->phone = $data->customer_phone;
                $customer->address = $data->customer_address;
                $customer->save();
                $data->customer_id = $customer->id;
            }
            $data->save();
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Penjemputan!'
            ]);
        });
    }

    // update
    public function update(PickupOrderRequest $req, $id)
    {
        return DB::transaction(function () use ($req, $id) {
            $data = PickupOrder::find($id);
            if (!$data)
                return response()->make('', 204);
            $filePath = $this->defaultFilePath;
            if ($req->has('order_id') && $req->order_id != null) $data->order_id = $req->order_id;
            $data->workstate_id = $req->workstate_id;
            if ($req->has('user_id') && $req->user_id != null) $data->user_id = $req->user_id;
            if ($req->has('customer_id') && $req->customer_id != null) $data->customer_id = $req->customer_id;
            if ($req->has('vehicle_id') && $req->vehicle_id != null) $data->vehicle_id = $req->vehicle_id;
            $data->customer_name = $req->customer_name;
            $data->customer_phone = $req->customer_phone;
            $data->customer_address = $req->customer_address;
            $pickupDateTime = date('Y-m-d H:i:s', strtotime($req->pickup_date . $req->pickup_time));
            $data->pickup_date = $pickupDateTime;
            if ($req->has('vehicle_name')) $data->vehicle_name = $req->vehicle_name;
            if ($req->has('user_name')) $data->user_name = $req->user_name;
            if ($req->hasFile('image')) {
                // delete old image
                if ($data->image !== $this->defaultFilePath) {
                    if (Storage::disk('s3')->exists($data->image)) {
                        Storage::disk('s3')->delete($data->image);
                    }
                }
                $image = $req->file('image');
                $imageName = time() . Str::slug($req->name) . '.' . $image->getClientOriginalExtension();
                $compressedImg = Image::make($image->getRealPath());
                $compressedImg->resize(null, 211, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })->encode('jpg', 50);
                try {
                    // upload image s3
                    $filePath = StorageHelper::store("/images/pickup-list/", $imageName, $compressedImg, true);
                } catch (\Exception $e) {
                    return response()->json([
                        'title' => 'warning',
                        'message' => 'Proses upload gambar gagal, harap coba lagi atau hubungi developer',
                        'exception' => $e->getMessage()
                    ], 422);
                }
            }
            $data->image = $filePath;
            $data->item_type_id = $req->item_type_id;
            $data->description = $req->description;
            $data->save();
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Penjemputan!'
            ]);
        });
    }

    // delete
    public function delete($id)
    {
        $data = PickupOrder::find($id);
        if (!$data)
            return response()->make('', 204);
        // delete image
        if ($data->image != $this->defaultFilePath) {
            if (Storage::disk('s3')->exists($data->image)) {
                Storage::disk('s3')->delete($data->image);
            }
        }
        // delete data
        $data->delete();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menghapus Penjemputan'
        ]);
    }
}
