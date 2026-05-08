<?php

namespace App\Helpers;

use App\Models\CashFlow;
use App\Models\ClosingReport;
use App\Models\OnlineReseller;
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

    public static function getSellingByClosingReport($outlet_id, $start_date, $end_date)
    {
        // TODO harus dicek lagi nominal nya
        return OrderDetail::where('outlet_id', $outlet_id)->has('product')->whereHas('order', function (Builder $query) use ($start_date, $end_date) {
            $query->where('workstate_id', 2)->where('transaction_date', '>=', $start_date)->where('transaction_date', '<=', $end_date);
        })->get();
    }

    public static function getMaxOrMinProduct($dateType, $dateStart, $dateEnd, $outlet_id, $user_id = null, $customer_id = null)
    {
        $top = new OrderDetail;
        $bottom = new OrderDetail;
        $orderDetail = OrderDetail::selectRaw('
            SUM(coupon_amount) as coupon,
            SUM(promo_amount * quantity) as promo,
            SUM(membership_discount_amount) as membership,
            SUM(quantity) as total_item
        ');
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
        } else if ($dateType == 'thisWeek') { // Sum this Day
            $dateStart = Carbon::now()->startOfWeek()->format('Y-m-d H:i:s');
            $dateEnd = Carbon::now()->endOfWeek()->format('Y-m-d H:i:s');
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
        $order = $order->whereHas('order', function (Builder $query) use ($dateStart, $dateEnd, $user_id, $customer_id) {
            $query = $query->whereBetween('transaction_date', [$dateStart, $dateEnd]);
            if ($user_id)
                $query = $query->where('user_id', $user_id);
            if ($customer_id)
                $query = $query->where('customer_id', $customer_id);
        })->where([
            ['outlet_id', $outlet_id],
            ['is_void', 0]
        ]);
        $topCountAmount = 0;
        $topCountQty = 0;
        $top = $top->where('outlet_id', $outlet_id)->whereHas('order', function (Builder $query) use ($dateStart, $dateEnd) {
            $query->where('workstate_id', 2)
                ->whereBetween('transaction_date', [$dateStart, $dateEnd]);
        })->selectRaw('SUM(quantity) as quantity, product_name, SUM(final_amount_after_quote - tax_amount) as final_amount, product_id')
            ->groupBy('product_id')
            ->orderByRaw('SUM(quantity) DESC')
            ->where('deleted_at', null);
        if ($user_id || $customer_id)
            $top = $top->whereHas('order', function (Builder $query) use ($user_id, $customer_id) {
                if ($user_id)
                    $query = $query->where('user_id', $user_id);
                if ($customer_id)
                    $query = $query->where('customer_id', $customer_id);
            });
        $top = $top->limit(1)
            ->first();
        if ($top !== null) {
            $topCountAmount = $top['final_amount'];
            $topCountQty = $top['quantity'];
        }
        $bottomCountAmount = 0;
        $bottomCountQty = 0;
        $bottom = $bottom
            ->where('outlet_id', $outlet_id)
            ->whereHas('order', function (Builder $query) use ($dateStart, $dateEnd, $user_id, $customer_id) {
                $query->where('workstate_id', 2)
                    ->whereBetween('transaction_date', [$dateStart, $dateEnd]);
                if ($user_id)
                    $query = $query->where('user_id', $user_id);
                if ($customer_id)
                    $query = $query->where('customer_id', $customer_id);
            })->selectRaw('SUM(quantity) as quantity, product_name, SUM(final_amount_after_quote - tax_amount) as final_amount, product_id')
            ->groupBy('product_id')
            ->orderByRaw('SUM(quantity) ASC')
            ->where('deleted_at', null)
            ->limit(1)
            ->first();
        if ($bottom !== null) {
            $bottomCountAmount = $bottom['final_amount'];
            $bottomCountQty = $bottom['quantity'];
        }
        // sum coupon_amount, promo, and membership_discount
        $orderDetail = $orderDetail->where('outlet_id', $outlet_id)
            ->whereHas('order', function (Builder $query) use ($dateStart, $dateEnd, $user_id, $customer_id) {
                $query->whereBetween('transaction_date', [$dateStart, $dateEnd])
                      ->where('workstate_id', 2);
                if ($user_id)
                    $query = $query->where('user_id', $user_id);
                if ($customer_id)
                    $query = $query->where('customer_id', $customer_id);
            })
            ->first();
        $orderCoupon = Order::selectRaw('SUM(coupon_amount) as coupon')->where('outlet_id', $outlet_id)
            ->whereBetween('transaction_date', [$dateStart, $dateEnd])
            ->where('workstate_id', 2);
        if ($user_id)
            $orderCoupon = $orderCoupon->where('user_id', $user_id);
        if ($customer_id)
            $orderCoupon = $orderCoupon->where('customer_id', $customer_id);
        $orderCoupon = $orderCoupon->first();

        $result = [
            'topOrder' => intval($order->max('total_amount')),
            'topCount' => $topCountQty,
            'topCountAmount' => $topCountAmount,
            'bottomOrder' => intval($order->min('total_amount')),
            'bottomCount' => $bottomCountQty,
            'bottomCountAmount' => $bottomCountAmount,
            'top' => $top,
            'bottom' => $bottom,
            'membership' => $orderDetail->membership ?? 0,
            'promo' => $orderDetail->promo ?? 0,
            'coupon' => round($orderCoupon->coupon),
            'totalOrder' => $order->count(),
            'totalItemSold' => $orderDetail->total_item ?? 0,
            'totalNominal' => intval($order->sum('final_amount_after_quote')),
        ];
        return $result;
    }

    public static function getMaxOrMinProductCommission($dateType, $dateStart, $dateEnd, $outlet_id)
    {
        $top = new OrderDetail;
        $bottom = new OrderDetail;
        $orderDetail = new OrderDetail;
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

        $order = $order->whereHas('order', function (Builder $query) use ($dateStart, $dateEnd) {
            $query->whereBetween('transaction_date', [$dateStart, $dateEnd]);
        })->where([
            ['outlet_id', $outlet_id],
            ['is_void', 0]
        ]);

        $top = $top->where('outlet_id', $outlet_id);
        $bottom = $bottom->where('outlet_id', $outlet_id);

        $topCountAmount = 0;
        $topCountQty = 0;
        $top = $top->where('outlet_id', $outlet_id)->whereHas('order', function (Builder $query) use ($dateStart, $dateEnd) {
            $query->where('workstate_id', 2)
                ->whereBetween('transaction_date', [$dateStart, $dateEnd]);
        })->selectRaw('SUM(quantity) as quantity ,product_name ,SUM(final_amount_after_quote - commission_amount) as final_amount_after_quote ,product_id')
            ->groupBy('product_id')
            ->orderByRaw('SUM(quantity) DESC')
            ->where('deleted_at', null)
            ->limit(1)
            ->first();

        if ($top !== null) {
            $topCountAmount = $top['final_amount_after_quote'];
            $topCountQty = $top['quantity'];
        }

        $bottomCountAmount = 0;
        $bottomCountQty = 0;
        $bottom = $bottom->where('outlet_id', $outlet_id)->whereHas('order', function (Builder $query) use ($dateStart, $dateEnd) {
            $query->where('workstate_id', 2)
                ->whereBetween('transaction_date', [$dateStart, $dateEnd]);
        })->selectRaw('SUM(quantity) as quantity ,product_name ,SUM(final_amount_after_quote - commission_amount) as final_amount_after_quote,product_id')
            ->groupBy('product_id')
            ->orderByRaw('SUM(quantity) ASC')
            ->where('deleted_at', null)
            ->limit(1)
            ->first();

        if ($bottom !== null) {
            $bottomCountAmount = $bottom['final_amount_after_quote'];
            $bottomCountQty = $bottom['quantity'];
        }

        $onlineReseller = OnlineReseller::get();
        $arr = [];
        foreach ($onlineReseller as $key => $value) {
            $amountArr = 0;
            $detail = OrderDetail::whereHas('order', function (Builder $query) use ($dateStart, $dateEnd) {
                $query->whereBetween('transaction_date', [$dateStart, $dateEnd])
                      ->where('workstate_id', 2);
            })
                ->where([
                    ['online_reseller_id', $value->id],
                    ['is_employee_commission', 1],
                    ['deleted_at', null],
                    ['outlet_id', $outlet_id]
                ])->get();
            foreach ($detail as $in => $val) {
                $amountArr = $amountArr + $val->commission_amount;
            }
            array_push($arr, $amountArr);
        }

        // promo , kupon and membership
        $orderDetail = $orderDetail->whereHas('order', function (Builder $query) use ($dateStart, $dateEnd) {
            $query->whereBetween('transaction_date', [$dateStart, $dateEnd])
                  ->where('workstate_id', 2);
        });
        $coupon = $orderDetail->selectRaw('SUM(coupon_amount) as coupon')->get();
        $promo = $orderDetail->selectRaw('SUM(promo_amount) as promo')->get();
        $membership = $orderDetail->selectRaw('SUM(membership_discount_amount) as membership')->get();

        $result = [
            'topOrder' => intval($order->max('final_amount_after_quote')),
            'topCount' => $topCountQty,
            'topCountAmount' => $topCountAmount,
            'bottomOrder' => intval($order->min('final_amount_after_quote')),
            'bottomCount' => $bottomCountQty,
            'bottomCountAmount' => $bottomCountAmount,
            'top' => $top,
            'bottom' => $bottom,
            'online_reseller' => $arr,
            'membership' => $membership,
            'promo' => $promo,
            'coupon' => $coupon
        ];
        return $result;
    }

    public static function getClosingReport($outletId, $data = null)
    {
        if (!$data)
            $data = ClosingReport::where('outlet_id', $outletId)
                ->whereDate('time_open', Carbon::now()->format('Y-m-d'))->orderBy('time_open', 'DESC')->first();
        if (!$data)
            return null;
        $paymentMethod = PaymentMethod::where('id', '!=', Constant::$PAYMENT_TRANSFER)->whereIn('is_e_wallet', [1, 2, 3])->get();
        // order details
        $orderDetails = OrderDetail::selectRaw('SUM(quantity) as total_quantity, SUM(final_amount_after_quote) final_total, order_details.*')
            ->where('outlet_id', $outletId)
            ->whereHas('order', function (Builder $query) use ($data) {
                $query->where([
                    ['workstate_id', 2],
                    ["transaction_date", ">=", $data->time_open],
                    ["transaction_date", "<=", $data->time_close]
                ]);
            })->groupBy('product_id')->get();
        $arr = [];
        // total non cash detail
        array_push($arr, [
            'label' => 'EDC',
            'amount' => intval(Order::selectRaw('SUM(final_amount) as final_amount')
                ->where([
                    ['outlet_id', $outletId],
                    ["transaction_date", ">=", $data->time_open]
                ])
                ->whereHas('payment', function (Builder $query) {
                    $query->where('payment_method_id', Constant::$PAYMENT_EDC);
                })
                ->first()->final_amount ?? 0)
        ]);
        // total transfer detail
        array_push($arr, [
            'label' => 'Transfer',
            'amount' => intval(Order::selectRaw('SUM(final_amount) as final_amount')
                ->where([
                    ['outlet_id', $outletId],
                    ["transaction_date", ">=", $data->time_open]
                ])
                ->whereHas('payment.paymentMethod', function (Builder $query) {
                    $query->where('outlet_id', '!=', 0);
                })
                ->first()->final_amount ?? 0)
        ]);
        foreach ($paymentMethod as $value) {
            array_push($arr, [
                'label' => str_replace('_', ' ', strtolower($value->name)),
                'amount' => intval(Order::selectRaw('SUM(final_amount) as final_amount')
                    ->where([
                        ['outlet_id', $outletId],
                        ["transaction_date", ">=", $data->time_open]
                    ])
                    ->whereHas('payment', function (Builder $query) use ($value) {
                        $query->where('payment_method_id', $value->id);
                    })
                    ->first()->final_amount ?? 0)
            ]);
        }
        return [
            'closing_data' => $data,
            'details' => $orderDetails,
            'payment_methods' => $arr,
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
        $orderDetails = OrderDetail::selectRaw('SUM(quantity) as total_quantity, SUM(final_amount_after_quote) final_total, order_details.*')
            ->where('outlet_id', $outletId)
            ->whereHas('order', function (Builder $query) use ($data) {
                $query->where([
                    ['workstate_id', 2],
                    ["transaction_date", ">=", $data->time_open],
                    ["transaction_date", "<=", $data->time_close]
                ]);
            })->groupBy('product_id')->get();
        $arr = [];
        array_push($arr, [
            'label' => 'EDC',
            'amount' => intval(Order::selectRaw('SUM(final_amount) as final_amount')
                ->where([
                    ['outlet_id', $outletId],
                    ["transaction_date", ">=", $data->time_open],
                    ["transaction_date", "<=", $data->time_close]
                ])
                ->whereHas('payment', function (Builder $query) {
                    $query->where('payment_method_id', Constant::$PAYMENT_EDC);
                })
                ->first()->final_amount ?? 0)
        ]);
        // total transfer detail
        array_push($arr, [
            'label' => 'Transfer',
            'amount' => intval(Order::selectRaw('SUM(final_amount) as final_amount')
                ->where([
                    ['outlet_id', $outletId],
                    ["transaction_date", ">=", $data->time_open],
                    ["transaction_date", "<=", $data->time_close]
                ])
                ->whereHas('payment.paymentMethod', function (Builder $query) {
                    $query->where('outlet_id', '!=', 0);
                })
                ->first()->final_amount ?? 0)
        ]);
        foreach ($paymentMethod as $value) {
            array_push($arr, [
                'label' => str_replace('_', ' ', strtolower($value->name)),
                'amount' => intval(Order::selectRaw('SUM(final_amount) as final_amount')
                    ->where([
                        ['outlet_id', $outletId],
                        ["transaction_date", ">=", $data->time_open],
                        ["transaction_date", "<=", $data->time_close]
                    ])
                    ->whereHas('payment', function (Builder $query) use ($value) {
                        $query->where('payment_method_id', $value->id);
                    })
                    ->first()->final_amount ?? 0)
            ]);
        }
        return [
            'closing_data' => $data,
            'details' => $orderDetails,
            'payment_methods' => $arr,
        ];
    }

    public static function getClosingDataPreview($outletId)
    {

        $data = ClosingReport::where('outlet_id', $outletId)->orderBy('id', 'DESC')->first();
        if (!$data) {
            return null;
        }
        $paymentMethod = PaymentMethod::where('id', '!=', Constant::$PAYMENT_TRANSFER)->whereIn('is_e_wallet', [1, 2, 3])->get();
        // order details
        $orderDetails = OrderDetail::selectRaw('SUM(quantity) as total_quantity, SUM(final_amount_after_quote) final_total, order_details.*')->where('outlet_id', $outletId)->whereHas('order', function (Builder $query) use ($data) {
            $query->where([
                ['workstate_id', 2],
                ["transaction_date", ">=", $data->time_open],
                ["transaction_date", "<=", Carbon::now()->format('Y-m-d H:i:s')]
            ]);
        })->groupBy('product_id')->get();
        $arr = [];
        // total amount
        // $arr['total_amount'] = intval(Order::selectRaw('SUM(final_amount) as final_amount')
        //     ->where("transaction_date", ">=", $data->time_open)->first()->final_amount ?? 0);
        // total non cash detail
        array_push($arr, [
            'label' => 'EDC',
            'amount' => intval(Order::selectRaw('SUM(final_amount) as final_amount')
                ->where([
                    ['outlet_id', $outletId],
                    ["transaction_date", ">=", $data->time_open],
                    ["transaction_date", "<=", Carbon::now()->format('Y-m-d H:i:s')]
                ])
                ->whereHas('payment', function (Builder $query) {
                    $query->where('payment_method_id', Constant::$PAYMENT_EDC);
                })
                ->first()->final_amount ?? 0)
        ]);
        // total transfer detail
        array_push($arr, [
            'label' => 'Transfer',
            'amount' => intval(Order::selectRaw('SUM(final_amount) as final_amount')
                ->where([
                    ['outlet_id', $outletId],
                    ["transaction_date", ">=", $data->time_open],
                    ["transaction_date", "<=", Carbon::now()->format('Y-m-d H:i:s')]
                ])
                ->whereHas('payment.paymentMethod', function (Builder $query) {
                    $query->where('outlet_id', '!=', 0);
                })
                ->first()->final_amount ?? 0)
        ]);
        foreach ($paymentMethod as $value) {
            array_push($arr, [
                'label' => str_replace('_', ' ', strtolower($value->name)),
                'amount' => intval(Order::selectRaw('SUM(final_amount) as final_amount')
                    ->where([
                        ['outlet_id', $outletId],
                        ["transaction_date", ">=", $data->time_open],
                        ["transaction_date", "<=", Carbon::now()->format('Y-m-d H:i:s')]
                    ])
                    ->whereHas('payment', function (Builder $query) use ($value) {
                        $query->where('payment_method_id', $value->id);
                    })
                    ->first()->final_amount ?? 0)
            ]);
        }
        return [
            'closing_data' => $data,
            'details' => $orderDetails,
            'payment_methods' => $arr,
        ];
    }

    public static function getTodayCashSelling($outletId, $timeOpen)
    {
        return intval(Order::selectRaw('SUM(final_amount_after_quote) as final_amount_after_quote')
            ->where([
                ['outlet_id', $outletId],
                ['workstate_id', Constant::$ORDER_PAID]
            ])->where("transaction_date", ">=", $timeOpen)
            ->whereHas('payment', function (Builder $query) {
                $query->where('payment_method_id', Constant::$PAYMENT_CASH);
            })->first()->final_amount_after_quote ?? 0);
    }

    public static function getTodayNonCashSelling($outletId, $timeOpen)
    {
        return intval(Order::selectRaw('SUM(final_amount_after_quote) as final_amount_after_quote')
            ->where([
                ['outlet_id', $outletId],
                ['workstate_id', Constant::$ORDER_PAID]
            ])->where("transaction_date", ">=", $timeOpen)
            ->whereHas('payment', function (Builder $query) {
                $query->where('payment_method_id', '!=', Constant::$PAYMENT_CASH);
            })->first()->final_amount_after_quote ?? 0);
    }

    public static function getTodayPaidTransactionCount($outletId, $timeOpen)
    {
        return Payment::whereHas('order', function (Builder $query) use ($timeOpen) {
            $query->where('transaction_date', '>=', $timeOpen);
        })
            ->where('outlet_id', $outletId)
            ->count();
    }

    public static function getTodayUnpaidTransactionCount($outletId, $timeOpen)
    {
        return Order::where([
            ['outlet_id', $outletId],
            ['workstate_id', Constant::$ORDER_UNPAID]
        ])->where("transaction_date", ">=", $timeOpen)->count();
    }

    public static function getTodayUnpaidOrderAmount($outletId, $timeOpen)
    {
        $unpaidOrder = Order::where([
            ['outlet_id', $outletId],
            ['workstate_id', Constant::$ORDER_UNPAID]
        ])->where("transaction_date", ">=", $timeOpen)->get();
        $amount = 0;
        foreach ($unpaidOrder as $value) {
            $amount += $value->final_amount;
        }
        return $amount;
    }

    public static function getTodayRefundAmount($outletId, $timeOpen)
    {
        return Payment::whereHas('order', function (Builder $query) use ($timeOpen) {
            $query->where('transaction_date', '>=', $timeOpen);
        })
            ->where([
                ['outlet_id', $outletId],
                ['is_void', 1],
            ])->sum('final_amount_after_quote');
    }

    public static function getTodayVoidCount($outletId, $timeOpen)
    {
        return Order::where([
            ['outlet_id', $outletId],
            ['transaction_date', '>=', $timeOpen],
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
        $report = ClosingReport::where('outlet_id', $outletId)->orderBy('time_open', 'DESC')->first();
        if ($report == null) {
            $report = new ClosingReport();
            $report->time_open = Carbon::now()->format('Y-m-d ') . '07:00:00';
            $report->outlet_id = $outletId;
            $report->staff_id = $req->staff_id;
            $report->staff_name = $req->staff_name;
        }
        $report->time_close = Carbon::now()->format('Y-m-d H:i:s');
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
        return $report;
    }
}
