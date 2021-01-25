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

        return DataTables::of($data->where('outlet_id', $req->outlet_id)->orderBy('created_at', 'DESC')->get())
            ->addIndexColumn()
            ->removeColumn('id')
            ->editColumn('customer_name', function ($data) {
                return $data->customer_name;
            })
            ->editColumn('final_amount', function ($data) {
                return 'Rp ' .  number_format($data->final_amount, null, null, '.');
            })
            ->editColumn('customer_email', function ($data) {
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
        })->has('product.productXProductMaterials')->get()->map(function ($item) {
            $arr = [];
            $isExpired = false;
            $expiredDate = null;
            foreach ($item->product->productXProductMaterials as $productXProductMaterial) {
                $stock = floor($productXProductMaterial->productMaterial->inventory->quantity / $productXProductMaterial->quantity);
                array_push($arr, $stock);
                $currentExpiredDate = $productXProductMaterial->productMaterial->expired_date;                    
                if ($currentExpiredDate != null) {
                    $expiredDate = date('d-m-Y', strtotime($currentExpiredDate));
                    $isExpired = true;
                }
            }
            if (date('Y-m-d') > date('Y-m-d', strtotime($item->product->promo->end_date))) {
                $promoExpired = true;
                // $item->promo->amount = 0;
            } else {
                $promoExpired = false;
            }
            $item['is_promo_expired'] = $promoExpired;
            $item['is_expired'] = $isExpired;
            $item['expired_date'] = round((strtotime($expiredDate) - strtotime(date('Y-m-d'))) / (60 * 60 * 24));
            $item['stock'] = min($arr);
            return $item;
        });
    }


    // Get Order Table Data
    public function getOrderTableData($id)
    {
        return OrderTable::where('order_id', $id)->with('table')->get();
    }

}
