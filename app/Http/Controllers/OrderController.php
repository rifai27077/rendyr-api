<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\OrderDetail;
use App\Models\OrderTable;
use Illuminate\Database\Eloquent\Builder;
use Yajra\DataTables\Facades\DataTables;

class OrderController extends Controller
{

    // Get Previously Saved Orders List - Cashier Page
    public function getSavedOrder(Request $req)
    {
        $data = Order::has('workstate')->whereHas('orderDetails.product', function (Builder $query) {
            $query->where('selling_type_id', 1);
        });

        if ($req->startDate && $req->endDate) {
            $data->whereBetween('transaction_date', [$req->startDate, $req->endDate]);
        }

        return DataTables::of($data->orderBy('workstate_id')->get())
            ->addIndexColumn()
            ->removeColumn('id')
            ->editColumn('customer_name', function ($data) {
                return $data->customer_name;
            })
            ->addColumn('customer_phone', function ($data) {
                $data->customer_id == 1 ? $phone = '-' : $phone = $data->customer->phone;
                return $phone;
            })
            ->addColumn('customer_email', function ($data) {
                $data->customer_id == 1 ? $email = '-' : $email = $data->customer->email;
                return $email;
            })
            ->addColumn('order_type_name', function ($data) {
                $data->orderType->id == 1 ? $orderTypeName = 'Dine-in' : $orderTypeName = $data->orderType->name;
                return $orderTypeName;
            })
            ->addColumn('action', function ($data) {
                $modal = 'order';
                return view('component.cashier_modal_table_action_column', compact('data', 'modal'))->render();
            })
            ->editColumn('transaction_date', function ($data) {
                return date('d-m-Y H:i', strtotime($data->transaction_date));
            })
            ->make(true);
    }


    // Get Previously Saved Order Details
    public function getSavedOrderDetail($orderId)
    {
        return OrderDetail::whereHas('order', function (Builder $query) use ($orderId) {
            $query->where('id', $orderId);
        })->whereHas('product.productXProductMaterials', function (Builder $query) {
            $query->where('is_default', 1);
        })->get()->map(function ($item) {
            $arr = [];
            foreach ($item->product->productXProductMaterials as $productXProductMaterial) {
                $stock = floor($productXProductMaterial->productMaterial->inventory->quantity / $productXProductMaterial->quantity);
                array_push($arr, $stock);
            }
            $item['stock'] = $arr;
            return $item;
        });
    }


    // Get Order Table Data
    public function getOrderTableData($id)
    {
        return OrderTable::where('order_id', $id)->with('table')->get();
    }

}
