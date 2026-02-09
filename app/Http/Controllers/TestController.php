<?php

namespace App\Http\Controllers;

use App\Helpers\AlatWaHelper;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;

class TestController extends Controller
{
    public function index()
    {
        return response()->json('Test');        
    }

    public function testSend(Request $req)
    {
        $pin_outlet = "";
        if($req->has('pin_outlet')){
            Crypt::decrypt($pin_outlet);
        }

        $message = "lorem ipsum dolor sit amet, constecturer";
        $header = array(
            "Content-Type: application/json",
            "Authorization: " . env("ALATWA_API_KEY")
        );
        $data = array(
            // "device" => env("ALATWA_DEVICE"),
            "device" => env("ALATWA_DEVICE_2"),
            "type" => "text",
            "phone" => "6285173180492",
            "message" => $message
        );
        $param_post = json_encode($data, JSON_PRETTY_PRINT);
        $post = curl_init("https://app.alatwa.com/api/send/message/text");
        curl_setopt($post, CURLOPT_HTTPHEADER, $header);
        curl_setopt($post, CURLOPT_POST, 1);
        curl_setopt($post, CURLOPT_POSTFIELDS, $param_post);
        curl_setopt($post, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($post, CURLOPT_CONNECTTIMEOUT, 0);
        curl_setopt($post, CURLOPT_TIMEOUT, 5);
        $response = curl_exec($post);
        curl_close($post);
        // return $response;

        return response()->json(['wa' => $response, 'pin_outlet' => $pin_outlet]);
        // dd($response);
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

    public static function createPinOutlet(Request $req)
    {
        return Crypt::encrypt($req->new_password);
    }

    public static function generatePassword(Request $req)
    {
        return Hash::make($req->password);
    }    
}