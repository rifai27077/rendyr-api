<?php

namespace App\Helpers;

use App\Models\MarketingFeeHistory;

class MarketingFeeHistoryHelper
{

    // get marketing partner total balance
    public static function getMarketingPartnerBalance($marketingPartnerId)
    {
        return MarketingFeeHistory::select('saldo')->where('marketing_partner_id', $marketingPartnerId)
            ->orderBy('created_at', 'DESC')
            ->first()->saldo ?? 0;
    }

}
