<?php

namespace App\Http\Controllers;

use App\Helpers\AlatWaHelper;
use App\Helpers\ProductHelper;
use App\Imports\ProductsImport;
use App\Imports\ProductsImportCollection;
use App\Rules\ProductCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\HeadingRowImport;

class TestController extends Controller
{
    public function index(Request $req)
    {
        DB::enableQueryLog();
        return DB::transaction(function () use ($req) {
            $file = $req->file('file');
            $array = [];
            if ($file) {
                $messages = [];
                $array = (new ProductsImport(2, "kasair/image/product/default-product.svg"))->toArray($file)[0];
                $array = array_map(function ($row) {
                    return array_map('trim', $row);
                }, $array);
                foreach ($array as $key => $val) {
                    $position = $key + 1;
                    $messages["$key.nama.required"] = "Kolom nama tidak ditemukan di baris $key";
                    $messages["$key.harga_jual.required"] = "Kolom harga jual tidak ditemukan di baris $key";
                    $messages["$key.kategori.required"] = "Kolom kategori jual tidak ditemukan di baris $key";
                    $messages["$key.satuan.required"] = "Kolom satuan tidak ditemukan di baris $key";
                    $messages["$key.barcode.distinct"] = "Kolom barcode harus unik, harap periksa kembali file excel anda di baris " . $array[$key];
                }
                $validator = Validator::make($array, [
                    '*.nama' => 'required',
                    '*.harga_jual' => 'required',
                    '*.barcode' => ['nullable', new ProductCode(2), 'distinct:strict'],
                    '*.kategori' => 'required',
                    '*.satuan' => 'required'
                ], $messages);
                if ($validator->fails())
                    return response()->json($validator->errors());
            }
            return response()->json($array);
        });
    }

    public function excel(Request $req)
    {        
        $file = $req->file('file');
        if ($file)
            return ProductHelper::validateExcel($file);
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
