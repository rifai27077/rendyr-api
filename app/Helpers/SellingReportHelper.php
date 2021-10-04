<?php

namespace App\Helpers;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Payment;
use App\Models\PaymentMethod;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class SellingReportHelper
{

    public static function getTodaySelling($outlet_id)
    {
        // return Order::where([
        //     ['outlet_id', $outlet_id],
        //     ['workstate_id', 2],
        //     ['transaction_date', date('Y-m-d')]
        // ])->get()->transform(function($item) {
        //     $item->customer_id == 1 ? $email = '-' : $email = $item->customer->email;
        //     $item->orderType->id == 1 ? $orderTypeName = 'Dine-in' : $orderTypeName = $item->orderType->name;
        //     $item['customer_email'] = $email;
        //     $item['order_type_name'] = $orderTypeName;
        //     return $item;
        // });

        return OrderDetail::where('outlet_id', $outlet_id)->has('product')->whereHas('order', function (Builder $query) {
            $query->where([
                ['workstate_id', 2],
                ['transaction_date', date('Y-m-d')]
            ]);
        })->get();
    }

    public static function getMaxOrMinProduct($dateType, $dateStart, $dateEnd, $outlet_id)
    {
        $top = new OrderDetail;
        $bottom = new OrderDetail;
        $order = new Payment;

        if ($dateType == 'days') { // Sum last 7 days
            $dateStart = Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->format('Y-m-d H:i:s');
        } else if ($dateType == 'thisDay') { // Sum this Day

            $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
        } else if ($dateType == 'yesterday') { // Sum this Day

            $dateStart = Carbon::now()->subDay()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->subDay()->endOfDay()->format('Y-m-d H:i:s');
        } else if ($dateType == 'thisMonth') { // Sum this month

            $dateStart = Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->format('Y-m-d H:i:s');
        } else if ($dateType == 'lastMonth') { // Sum last month

            $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->subMonth(1)->endOfMonth()->format('Y-m-d H:i:s');
        } else if ($dateType == 'year') { // Sum this year

            $dateStart = Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->endOfYear()->format('Y-m-d H:i:s');
        } else if ($dateType == 'custom') { // Sum custom date

            $dateStart = Carbon::parse($dateStart)
                ->startOfDay()
                ->toDateTimeString();
            $dateEnd = Carbon::parse($dateEnd)
                ->endOfDay()
                ->toDateTimeString();
        }

        $order = $order->whereBetween('created_at', [$dateStart, $dateEnd])->where([
            ['outlet_id', $outlet_id],
            ['is_void', 0]
        ]);

        // $top = $top->where('outlet_id', $outlet_id)->whereBetween('created_at', [$dateStart, $dateEnd]);
        $top = $top->where('outlet_id', $outlet_id)->where('created_at','>=', $dateStart)->where('created_at','<=', $dateEnd);
        $bottom = $bottom->where('outlet_id', $outlet_id)->whereBetween('created_at', [$dateStart, $dateEnd]);

        $topCountAmount = 0;
        $top = $top->whereHas('order', function (Builder $query) {
            $query->where('workstate_id', 2);
        })->select('product_name', 'product_id')->groupBy('product_id')->orderByRaw('COUNT(*) DESC')->where('deleted_at', null)->limit(1)->first();

        if (isset($top->product_id)) {
            $topCount = OrderDetail::where('product_id', $top->product_id)->whereHas('order', function (Builder $query) {
                $query->where('workstate_id', 2);
            })->where('deleted_at', null)->count();
            $topCountAmount = $top->product->sales_price * $topCount;
        } else {
            $topCount = 0;
        }

        $bottomCountAmount = 0;
        $bottom = $bottom->whereHas('order', function (Builder $query) {
            $query->where('workstate_id', 2);
        })->select('product_name', 'product_id')->groupBy('product_id')->orderByRaw('COUNT(*) ASC')->limit(1)->first();
        if (isset($bottom->product_id)) {
            $bottomCount = OrderDetail::where('product_id', $bottom->product_id)->whereHas('order', function (Builder $query) {
                $query->where('workstate_id', 2);
            })->where('deleted_at', null)->count();
            $bottomCountAmount = $bottom->product->sales_price * $bottomCount;
        } else {
            $bottomCount = 0;
        }

        $result = [
            'topOrder' => intval($order->max('final_amount')),
            'topCount' => $topCount,
            'topCountAmount' => $topCountAmount,
            'bottomOrder' => intval($order->min('final_amount')),
            'bottomCount' => $bottomCount,
            'bottomCountAmount' => $bottomCountAmount,
            'top' => $top,
            'bottom' => $bottom,
        ];
        return $result;
    }

    public static function getClosingReport($outlet_id)
    {
        $paymentMethod = PaymentMethod::whereIn('is_e_wallet', [1, 2, 3])->get();
        $arr['date'] = date('d-m-Y H:i');
        $arr['order_details'] = OrderDetail::where('outlet_id', $outlet_id)->whereHas('order', function (Builder $query) {
            $query->where('workstate_id', 2);
            $query->whereDate("transaction_date", date('Y-m-d'));
        })->get()->transform(function ($item) {
            return collect($item)->forget('order');
        });
        $arr['total_amount'] = intval(Order::selectRaw('SUM(final_amount) as final_amount')
            ->whereDate("transaction_date", date('Y-m-d'))->first()->final_amount ?? 0);
        $arr['cash_amount'] = intval(Order::selectRaw('SUM(final_amount) as final_amount')
        ->whereDate("transaction_date", date('Y-m-d'))
            ->whereHas('payment', function(Builder $query) {
                $query->where('payment_method_id', 1);
            })->first()->final_amount ?? 0);
        $arr['cash_label'] = "cash";
        foreach ($paymentMethod as $key => $value) {
            $arr[str_replace(' ', '_', strtolower($value->name)) . '_label'] = str_replace('_', ' ', strtolower($value->name));
            $arr[str_replace(' ', '_', strtolower($value->name)) . '_amount'] = intval(Order::selectRaw('SUM(final_amount) as final_amount')
                ->whereDate('transaction_date', date('Y-m-d'))
                ->whereHas('payment', function(Builder $query) {
                    $query->where('payment_method_id', 1);
                })
                ->first()->final_amount ?? 0);
        }
        return $arr;
    }

}
