<?php

namespace App\Http\Controllers;

use App\Helpers\AlatWaHelper;
use App\Models\ProductMaterial;
use App\Models\ProductXProductMaterial;

class TestController extends Controller
{
    public function index()
    {
        return response()->json('Test');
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

    public function testUpsert()
    {
        $productMaterialIds = ProductMaterial::select('id', 'name')
            ->where('outlet_id', 511)
            ->orderBy('id', 'desc')
            ->limit(5)
            ->lockForUpdate()
            ->get()
            ->sortBy('id');

        $productMaterialIdsArr =  $productMaterialIds->pluck('id');
        $ProductXProductMaterialExist = ProductXProductMaterial::select('total_unit_price', 'quantity')->whereIn('product_material_id', $productMaterialIdsArr)->get();
        // $newUpdateProductXProductMaterialExist = [];
        // foreach()

        return $productMaterialIdsArr;
    }
}
