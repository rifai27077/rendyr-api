<?php

namespace App\Helpers;

use App\Models\CashFlow;

class CashflowHelper {

    // get filtered data by date
    public static function getFilteredData($outletId, $startDate = null, $endDate = null)
    {
        if ($startDate == null && $endDate == null) {
            $startDate = date('Y-m-d');
            $endDate = date('Y-m-d');
        }
        $kredit = collect(CashFlow::where([
            ['is_debit', 0],
            ['outlet_id', $outletId]
        ])->whereDate('transaction_date', '>=', $startDate)->whereDate('transaction_date', '<=', $endDate)->orderBy('transaction_date', 'ASC')->get())->map(function ($item) {
            $item['kredit'] = $item->amount;
            $item['debit'] = 0;
            return $item;
        });
        $debit = collect(CashFlow::where([
            ['is_debit', 1],
            ['outlet_id', $outletId]
        ])->whereDate('transaction_date', '>=', $startDate)->whereDate('transaction_date', '<=', $endDate)->orderBy('transaction_date', 'ASC')->get())->map(function ($item) {
            $item['debit'] = $item->amount;
            $item['kredit'] = 0;
            return $item;
        });
        return $kredit->merge($debit)->sortByDesc('transaction_date');
    }

}
