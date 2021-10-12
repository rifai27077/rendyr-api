<?php

namespace App\Http\Controllers;

use App\Models\QuotationDetail;
use Illuminate\Http\Request;

class QuotationDetailController extends Controller
{

    // get by quotation id
    public function getByQuotationId(Request $req, $quotationId)
    {
        $data = QuotationDetail::where('quotation_id', $quotationId)->with('product')->get();
        return response()->json(['data' => $data], 200);
    }

}
