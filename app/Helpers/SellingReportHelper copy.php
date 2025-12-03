<?php

namespace App\Helpers;

use App\Models\CashFlow;
use App\Models\ClosingReport;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Payment;
use App\Models\PaymentMethod;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class SellingReportHelper
{

    public static function getTodaySelling($outlet_id)
    {
        // TODO harus dicek lagi nominal nya
        return OrderDetail::where('outlet_id', $outlet_id)->has('product')->whereHas('order', function (Builder $query) {
            $query->where('workstate_id', 2)
                ->whereDate('transaction_date', date('Y-m-d'));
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

        $top = $top->where('outlet_id', $outlet_id)->whereBetween('created_at', [$dateStart, $dateEnd]);
        $bottom = $bottom->where('outlet_id', $outlet_id)->whereBetween('created_at', [$dateStart, $dateEnd]);

        $topCountAmount = 0;
        $top = $top->whereHas('order', function (Builder $query) {
            $query->where('workstate_id', 2);
        // })->select('product_name', 'final_amount', 'product_id' )->groupBy('product_id')->orderByRaw('COUNT(*) DESC')->where('deleted_at', null)->limit(1)->first();
        })->selectRaw('SUM(quantity) as quantity ,product_name ,SUM(final_amount) as final_amount ,product_id')->groupBy('product_id')->orderByRaw('COUNT(*) DESC')->where('deleted_at', null)->limit(1)->first();

        // if (isset($top->product_id)) {
        //     $topCount = OrderDetail::where('product_id', $top->product_id)->whereHas('order', function (Builder $query) {
        //         $query->where('workstate_id', 2);
        //     })->where('deleted_at', null)->whereBetween('created_at', [$dateStart, $dateEnd])->count();
        //     $topCountAmount = $top->product->sales_price * $topCount;
        // } else {
        //     $topCount = 0;
        // }

        // if (isset($top->product_id)) {
        //     $topCount = OrderDetail::where('product_id', $top->product_id)->whereHas('order', function (Builder $query) {
        //         $query->where('workstate_id', 2);
        //     })->where('deleted_at', null)->whereBetween('created_at', [$dateStart, $dateEnd])->count();
        //     $topCountAmount = $top->final_amount * $topCount;
        // } else {
        //     $topCount = 0;
        // }

        $bottomCountAmount = 0;
        $bottom = $bottom->whereHas('order', function (Builder $query) {
            $query->where('workstate_id', 2);
        // })->select('product_name', 'final_amount', 'product_id')->groupBy('product_id')->orderByRaw('COUNT(*) ASC')->limit(1)->first();
        })->selectRaw('SUM(quantity) as quantity ,product_name ,SUM(final_amount) as final_amount,product_id')->groupBy('product_id')->orderByRaw('COUNT(*) ASC')->where('deleted_at', null)->limit(1)->first();

        // if (isset($bottom->product_id)) {
        //     $bottomCount = OrderDetail::where('product_id', $bottom->product_id)->whereHas('order', function (Builder $query) {
        //         $query->where('workstate_id', 2);
        //     })->where('deleted_at', null)->whereBetween('created_at', [$dateStart, $dateEnd])->count();
        //     $bottomCountAmount = $bottom->product->sales_price * $bottomCount;
        // } else {
        //     $bottomCount = 0;
        // }
        if (isset($bottom->product_id)) {
            $bottomCount = OrderDetail::where('product_id', $bottom->product_id)->whereHas('order', function (Builder $query) {
                $query->where('workstate_id', 2);
            })->where('deleted_at', null)->whereBetween('created_at', [$dateStart, $dateEnd])->count();
            $bottomCountAmount = $bottom->final_amount * $bottomCount;
        } else {
            $bottomCount = 0;
        }

        $result = [
            'topOrder' => intval($order->max('final_amount')),
            // 'topCount' => $topCount,
            'topCount' => $top['quantity'],
            // 'topCountAmount' => $topCountAmount,
            'topCountAmount' => $top['final_amount'],
            'bottomOrder' => intval($order->min('final_amount')),
            // 'bottomCount' => $bottomCount,
            'bottomCount' => $bottom['quantity'],
            // 'bottomCountAmount' => $bottomCountAmount,
            'bottomCountAmount' => $bottom['final_amount'],
            'top' => $top,
            'bottom' => $bottom,
            'countOrder' => $order->count(),
            'totalItem' => $order->sum('quantity'),
        ];
        return $result;
    }

    public static function getClosingReport($outletId)
    {
        $data = ClosingReport::where('outlet_id', $outletId)->orderBy('time_open', 'DESC')->first();
        if (!$data) {
            return null;
        }
        $paymentMethod = PaymentMethod::where('id', '!=', Constant::$PAYMENT_TRANSFER)->whereIn('is_e_wallet', [1, 2, 3])->get();
        // order details
        $arr['order_details'] = OrderDetail::selectRaw('SUM(quantity) as quantity, order_details.*')->where('outlet_id', $outletId)->whereHas('order', function (Builder $query) use ($data) {
            $query->where('workstate_id', 2);
            $query->where("transaction_date", ">=", $data->time_open);
            $query->where("transaction_date", "<=", $data->time_close);
        })->groupBy('product_id')->get()->transform(function ($item) {
            return collect($item)->forget('order');
        });
        // total amount
        $arr['total_amount'] = intval(Order::selectRaw('SUM(final_amount) as final_amount')
            ->where("transaction_date", ">=", $data->time_open)->first()->final_amount ?? 0);
        // total non cash detail
        $arr['edc_label'] = "EDC";
        $arr['edc_amount'] = intval(Order::selectRaw('SUM(final_amount) as final_amount')
            ->where("transaction_date", ">=", $data->time_open)
            ->whereHas('payment', function (Builder $query) {
                $query->where('payment_method_id', Constant::$PAYMENT_EDC);
            })
            ->first()->final_amount ?? 0);
        // total transfer detail
        $arr['transfer_label'] = 'Transfer';
        $arr['transfer_amount'] = intval(Order::selectRaw('SUM(final_amount) as final_amount')
            ->where("transaction_date", ">=", $data->time_open)
            ->whereHas('payment.paymentMethod', function (Builder $query) {
                $query->where('outlet_id', '!=', 0);
            })
            ->first()->final_amount ?? 0);
        foreach ($paymentMethod as $value) {
            $arr[str_replace(' ', '_', strtolower($value->name)) . '_label'] = str_replace('_', ' ', strtolower($value->name));
            $arr[str_replace(' ', '_', strtolower($value->name)) . '_amount'] = intval(Order::selectRaw('SUM(final_amount) as final_amount')
                ->where("transaction_date", ">=", $data->time_open)
                ->whereHas('payment', function (Builder $query) use ($value) {
                    $query->where('payment_method_id', $value->id);
                })
                ->first()->final_amount ?? 0);
        }
        return [
            'closing_data' => $data,
            'details' => $arr
        ];
    }

    public static function getClosingData($outletId, $closingId)
    {
        $data = ClosingReport::find($closingId);
        if (!$data) {
            return null;
        }
        $paymentMethod = PaymentMethod::where('id', '!=', Constant::$PAYMENT_TRANSFER)->whereIn('is_e_wallet', [1, 2, 3])->get();
        // order details
        $arr['order_details'] = OrderDetail::selectRaw('SUM(quantity) as quantity, order_details.*')->where('outlet_id', $outletId)->whereHas('order', function (Builder $query) use ($data) {
            $query->where('workstate_id', 2);
            $query->where("transaction_date", ">=", $data->time_open);
            $query->where("transaction_date", "<=", $data->time_close);
        })->groupBy('product_id')->get()->transform(function ($item) {
            return collect($item)->forget('order');
        });
        // total amount
        $arr['total_amount'] = intval(Order::selectRaw('SUM(final_amount) as final_amount')
            ->where("transaction_date", ">=", $data->time_open)->first()->final_amount ?? 0);
        // total non cash detail
        $arr['edc_label'] = "EDC";
        $arr['edc_amount'] = intval(Order::selectRaw('SUM(final_amount) as final_amount')
            ->where("transaction_date", ">=", $data->time_open)
            ->whereHas('payment', function (Builder $query) {
                $query->where('payment_method_id', Constant::$PAYMENT_EDC);
            })
            ->first()->final_amount ?? 0);
        // total transfer detail
        $arr['transfer_label'] = 'Transfer';
        $arr['transfer_amount'] = intval(Order::selectRaw('SUM(final_amount) as final_amount')
            ->where("transaction_date", ">=", $data->time_open)
            ->whereHas('payment.paymentMethod', function (Builder $query) {
                $query->where('outlet_id', '!=', 0);
            })
            ->first()->final_amount ?? 0);
        foreach ($paymentMethod as $value) {
            $arr[str_replace(' ', '_', strtolower($value->name)) . '_label'] = str_replace('_', ' ', strtolower($value->name));
            $arr[str_replace(' ', '_', strtolower($value->name)) . '_amount'] = intval(Order::selectRaw('SUM(final_amount) as final_amount')
                ->where("transaction_date", ">=", $data->time_open)
                ->whereHas('payment', function (Builder $query) use ($value) {
                    $query->where('payment_method_id', $value->id);
                })
                ->first()->final_amount ?? 0);
        }
        return [
            'closing_data' => $data,
            'details' => $arr
        ];
    }

    public static function getTodayCashSelling($outletId, $timeOpen)
    {
        return intval(Order::selectRaw('SUM(final_amount) as final_amount')
            ->where([
                ['outlet_id', $outletId],
                ['workstate_id', Constant::$ORDER_PAID]
            ])->where("transaction_date", ">=", $timeOpen)
            ->whereHas('payment', function (Builder $query) {
                $query->where('payment_method_id', Constant::$PAYMENT_CASH);
            })->first()->final_amount ?? 0);
    }

    public static function getTodayNonCashSelling($outletId, $timeOpen)
    {
        return intval(Order::selectRaw('SUM(final_amount) as final_amount')
            ->where([
                ['outlet_id', $outletId],
                ['workstate_id', Constant::$ORDER_PAID]
            ])->where("transaction_date", ">=", $timeOpen)
            ->whereHas('payment', function (Builder $query) {
                $query->where('payment_method_id', '!=', Constant::$PAYMENT_CASH);
            })->first()->final_amount ?? 0);
    }

    public static function getTodayPaidTransactionCount($outletId, $timeOpen)
    {
        return Payment::where('outlet_id', $outletId)
            ->where("created_at", ">=", $timeOpen)->count();
    }

    public static function getTodayUnpaidTransactionCount($outletId, $timeOpen)
    {
        return Order::where([
            ['outlet_id', $outletId],
            ['workstate_id', Constant::$ORDER_UNPAID]
        ])->where("created_at", ">=", $timeOpen)->count();
    }

    public static function getTodayUnpaidOrderAmount($outletId, $timeOpen)
    {
        $unpaidOrder = Order::where([
            ['outlet_id', $outletId],
            ['workstate_id', Constant::$ORDER_UNPAID]
        ])->where("created_at", ">=", $timeOpen)->get();
        $amount = 0;
        foreach ($unpaidOrder as $value) {
            $amount += $value->final_amount;
        }
        return $amount;
    }

    public static function getTodayRefundAmount($outletId, $timeOpen)
    {
        return Payment::where([
            ['outlet_id', $outletId],
            ['created_at', '>=', $timeOpen],
            ['is_void', 1],
        ])->sum('final_amount');
    }

    public static function getTodayVoidCount($outletId, $timeOpen) {
        return Order::where([
            ['outlet_id', $outletId],
            ['created_at', '>=', $timeOpen],
            ['workstate_id', Constant::$ORDER_VOID],
        ])->count();
    }

    public static function insertOpeningReport(Request $req, $outletId)
    {
        $startingCash = $req->starting_cash != '' ? str_replace([',', '.'], ['', ''], $req->starting_cash) : 0;
        $report = new ClosingReport();
        $report->outlet_id = $outletId;
        $report->staff_id = $req->staff_id;
        $report->staff_name = $req->staff_name;
        $report->time_open = Carbon::now();
        $report->starting_cash = $startingCash;
        $report->save();
    }

    public static function insertClosingReport(Request $req, $outletId)
    {
        $cashFlow = CashFlow::where([
            ['outlet_id', $outletId],
        ])->whereDate('created_at', Carbon::now())->get();
        $actualTotalAmount = $req->actual_cash != '' ? str_replace([',', '.'], ['', ''], $req->actual_cash) : 0;
        $cashFlowDebit = 0;
        $cashFlowKredit = 0;
        $cashFlowBalance = 0;
        $iterator = 1;
        foreach ($cashFlow as $value) {
            if ($value->is_debit == 1) $cashFlowDebit += $value->amount;
            else $cashFlowKredit += $value->amount;
            if (count($cashFlow) == $iterator) {
                $cashFlowBalance = $value->account_balance;
            }
            $iterator++;
        }
        $report = ClosingReport::where('outlet_id', $outletId)
            ->whereDate('time_open', Carbon::now()->format('Y-m-d'))->orderBy('created_at', 'DESC')->first();
        if ($report == null) {
            $report = new ClosingReport();
            $report->time_open = Carbon::now()->format('Y-m-d') . '07:00:00';
        }
        $report->time_close = Carbon::now();
        $report->cash_flow_debit = $cashFlowDebit;
        $report->cash_flow_kredit = $cashFlowKredit;
        $report->cash_flow_balance = $cashFlowBalance;
        $report->total_cash_selling = SellingReportHelper::getTodayCashSelling($outletId, $report->time_open);
        $report->total_non_cash_selling = SellingReportHelper::getTodayNonCashSelling($outletId, $report->time_open);
        $report->total_cash_balance = $report->total_cash_selling + $report->starting_cash;
        $report->total_balance = $report->total_cash_balance + $report->total_non_cash_selling;
        $report->total_selling_amount = $report->total_cash_selling + $report->total_non_cash_selling;
        $report->refund_amount = SellingReportHelper::getTodayRefundAmount($outletId, $report->time_open);
        $report->void_count = SellingReportHelper::getTodayVoidCount($outletId, $report->time_open);
        $report->paid_transaction_count = SellingReportHelper::getTodayPaidTransactionCount($outletId, $report->time_open);
        $report->unpaid_transaction_count = SellingReportHelper::getTodayUnpaidTransactionCount($outletId, $report->time_open);
        $report->unpaid_order_amount = SellingReportHelper::getTodayUnpaidOrderAmount($outletId, $report->time_open);
        $report->system_total_amount = $report->total_cash_balance;
        $report->actual_total_amount = $actualTotalAmount;
        $report->difference = abs($report->system_total_amount - $report->actual_total_amount);
        $report->save();
    }

}
