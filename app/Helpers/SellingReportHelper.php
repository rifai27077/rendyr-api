<?php

namespace App\Helpers;

use App\Models\OrderDetail;
use App\Models\Payment;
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

        return OrderDetail::where('outlet_id', $outlet_id)->has('product')->whereHas('order', function(Builder $query) {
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

            $dateEnd = Carbon::now();
            $dateStart = Carbon::now()->subDays(7);
            $order = $order->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $outlet_id);
            $top = $top->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $outlet_id);
            $bottom = $bottom->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $outlet_id);

        } else if ($dateType == 'thisMonth') { // Sum this month

            $month = Carbon::now()->format('m');
            $order = $order->whereMonth('created_at', $month)->where('outlet_id', $outlet_id);
            $top = $top->whereMonth('created_at', $month)->where('outlet_id', $outlet_id);
            $bottom = $bottom->whereMonth('created_at', $month)->where('outlet_id', $outlet_id);

        } else if ($dateType == 'lastMonth') { // Sum last month

            $lastMonth = Carbon::now()->subMonth()->format('m');
            $order = $order->whereMonth('created_at', $lastMonth)->where('outlet_id', $outlet_id);
            $top = $top->whereMonth('created_at', $lastMonth)->where('outlet_id', $outlet_id);
            $bottom = $bottom->whereMonth('created_at', $lastMonth)->where('outlet_id', $outlet_id);

        } else if ($dateType == 'year') { // Sum this year

            $year = Carbon::now()->format('Y');
            $order = $order->whereYear('created_at', $year)->where('outlet_id', $outlet_id);
            $top = $top->whereYear('created_at', $year)->where('outlet_id', $outlet_id);
            $bottom = $bottom->whereYear('created_at', $year)->where('outlet_id', $outlet_id);

        } else if ($dateType == 'lastYears') { // Sum last year

            $lastYear = Carbon::now()->subYear()->format('Y');
            $order = $order->whereYear('created_at', $lastYear)->where('outlet_id', $outlet_id);
            $top = $top->whereYear('created_at', $lastYear)->where('outlet_id', $outlet_id);
            $bottom = $bottom->whereYear('created_at', $lastYear)->where('outlet_id', $outlet_id);

        } else if ($dateType == 'custom') { // Sum custom date

            $top = $top->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $outlet_id);
            $order = $order->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $outlet_id);
            $bottom = $bottom->whereBetween('created_at', [$dateStart, $dateEnd])->where('outlet_id', $outlet_id);

        }

        $top = $top->select('product_name', 'product_id')->groupBy('product_id')->orderByRaw('COUNT(*) DESC')->limit(1)->first();
        if (isset($top->product_id)) {
            $topCount = OrderDetail::where('product_id', $top->product_id)->count();
            $topCountAmount = $top->product->sales_price * $topCount;
        } else {
            $topCount = 0;
        }
        
        $bottom = $bottom->select('product_name', 'product_id')->groupBy('product_id')->orderByRaw('COUNT(*) ASC')->limit(1)->first();
        if (isset($bottom->product_id)) {
            $bottomCount = OrderDetail::where('product_id', $bottom->product_id)->count();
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
            'bottom' => $bottom
        ];
        return $result;
    }

}