<?php

namespace App\Http\Controllers;

use App\Helpers\AlatWaHelper;
use App\Helpers\ProductHelper;
use App\Http\Requests\ImportProductRequest;
use App\Imports\ProductsImportChunk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TestController extends Controller
{
    public function index(ImportProductRequest $req)
    {
        $file = $req->file('file');
        DB::enableQueryLog();
        if ($file) {
            $validate = ProductHelper::validateExcel($req);
            if (!empty($validate['errors']))
                return response()->json($validate['errors'], 422);
            (new ProductsImportChunk($req->outlet_id, ''))->import($file);
            return response()->json([
                'log' => DB::getQueryLog()
            ]);
        }
    }

    public function excel(Request $req)
    {
        $file = $req->file('file');
        if ($file)
            return ProductHelper::validateExcel($req);
    }

    public function testSendWaAfterRegister($outlet_id)
    {
        $sendwa = AlatWaHelper::sendWaAfterRegister($outlet_id);
        return $sendwa;
    }

    public function testSendWaAfterCreateInvoice($outlet_id, $subscription_package_id, $billing_id)
    {
        $sendwa = AlatWaHelper::sendWaAfterCreateInvoice($outlet_id, $subscription_package_id, $billing_id);
        return $sendwa;
    }

    public static function testSendWaAfterInvoicePaid($outlet_id, $subscription_package_id, $billing_id)
    {
        $sendwa = AlatWaHelper::sendWaAfterInvoicePaid($outlet_id, $subscription_package_id, $billing_id);
        return $sendwa;
    }
}
