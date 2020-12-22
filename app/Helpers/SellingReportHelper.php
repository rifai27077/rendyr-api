<?php

namespace App\Helpers;

use App\Models\OrderDetail;
use App\Models\Payment;
use Illuminate\Support\Carbon;

class SellingReportHelper
{

    public static function getMaxOrMinProduct($dateType, $dateStart, $dateEnd, $outlet_id)
    {
        $top = new OrderDetail;
        $bottom = new OrderDetail;
        $order = new Payment;
        $top->where('outlet_id', $outlet_id);
        $bottom->where('outlet_id', $outlet_id);

        if ($dateType == 'days') { // Sum last 7 days
            
            $dateEnd = Carbon::now();
            $dateStart = Carbon::now()->subDays(7);
            $order = $order->whereBetween('created_at', [$dateStart, $dateEnd]);
            $top = $top->whereBetween('created_at', [$dateStart, $dateEnd]);
            $bottom = $bottom->whereBetween('created_at', [$dateStart, $dateEnd]);

        } else if ($dateType == 'thisMonth') { // Sum this month

            $month = Carbon::now()->format('m');
            $order = $order->whereMonth('created_at', $month);
            $top = $top->whereMonth('created_at', $month);
            $bottom = $bottom->whereMonth('created_at', $month);

        } else if ($dateType == 'lastMonth') { // Sum last month

            $lastMonth = Carbon::now()->subMonth()->format('m');
            $order = $order->whereMonth('created_at', $lastMonth);
            $top = $top->whereMonth('created_at', $lastMonth);
            $bottom = $bottom->whereMonth('created_at', $lastMonth);

        } else if ($dateType == 'year') { // Sum this year

            $year = Carbon::now()->format('Y');
            $order = $order->whereYear('created_at', $year);
            $top = $top->whereYear('created_at', $year);
            $bottom = $bottom->whereYear('created_at', $year);

        } else if ($dateType == 'lastYears') { // Sum last year

            $lastYear = Carbon::now()->subYear()->format('Y');
            $order = $order->whereYear('created_at', $lastYear);
            $top = $top->whereYear('created_at', $lastYear);
            $bottom = $bottom->whereYear('created_at', $lastYear);

        } else if ($dateType == 'custom') { // Sum custom date

            $top = $top->whereBetween('created_at', [$dateStart, $dateEnd]);
            $order = $order->whereBetween('created_at', [$dateStart, $dateEnd]);
            $bottom = $bottom->whereBetween('created_at', [$dateStart, $dateEnd]);

        }

        $top = $top->select('product_name', 'product_id')->groupBy('product_id')->orderByRaw('COUNT(*) DESC')->limit(1)->first();
        $topCount = OrderDetail::where('product_id', $top->product_id)->count();
        $bottom = $bottom->select('product_name', 'product_id')->groupBy('product_id')->orderByRaw('COUNT(*) ASC')->limit(1)->first();
        $bottomCount = OrderDetail::where('product_id', $bottom->product_id)->count();

        $result = [
            'topOrder' => intval($order->max('final_amount')),
            'topCount' => $topCount,
            'bottomOrder' => intval($order->min('final_amount')),
            'bottomCount' => $bottomCount,
            'top' => $top,
            'bottom' => $bottom
        ];
        return $result;
    }

}