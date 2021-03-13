<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use Illuminate\Http\Request;
use App\Models\Outlet;
use App\Models\PaymentMethod;
use App\Models\Struct;

class StructController extends Controller
{

    public function getStruct(Request $req)
    {
        try {

            $structs = Struct::all();
            $structUsedByOutlet = Outlet::whereId($req->outlet_id)->first()->struct_id;
            $outlet = Outlet::whereId($req->outlet_id)->first();
            $outletImage = $outlet->image;

            $arr = [
                'data' => [],
            ];
            $draft = null;

            $imgDir = $req->img_dir;
            foreach ($structs as $struct) {
                $data['name'] = $struct->name;
                $data['id'] = $struct->id;
                $data['dom'] = view('struct.' . $struct->name, compact('outletImage', 'imgDir', 'draft'))->render();
                array_push($arr['data'], $data);
            }
            $arr['usedStruct'] = $structUsedByOutlet;

            return response()->json($arr);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    public function changeStruct(Request $req)
    {

        try {

            $data = Outlet::whereId($req->outlet_id)->first();
            $data->struct_id = $req->struct_id;
            $data->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menerapkan Struk!',
                'id' => $data->id
            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    public function printStruct(Request $req)
    {
        try {
            if ($req->changeAmount == 'Tidak Cukup') {
                $req->changeAmount = 0;
            }
            $outlet = Outlet::whereId($req->outlet_id)->first();
            $structName = $outlet->struct->name;
            $outletImage = $outlet->image;
            $request = $req;
            $draft = $req->draft;
            $imgDir = $req->img_dir;
            $bankName = '';
            $eWalletName = '';
            $otherPaymentName = '';
            if ($req->paymentMethodName == 'EDC') {
                $bankName = Bank::whereId($req->bank_id)->first()->name;
            } else if ($req->paymentMethodName == 'E-Wallet') {
                $eWalletName = PaymentMethod::where([
                    ['is_e_wallet', 1],
                    ['id', $req->e_wallet_id],
                ])->first()->name;
            } else if ($req->paymentMethodName == 'Lainnya') {
                $otherPaymentName = PaymentMethod::whereId($req->other_payment_method)->first()->name;
            }
            return view('struct.' . $structName, compact('request', 'outletImage', 'imgDir', 'bankName', 'eWalletName', 'otherPaymentName', 'draft'));
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }
}
