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

    public function testSend()
    {
        $message = "lorem ipsum dolor sit amet, constecturer";
        $header = array(
            "Content-Type: application/json",
            "Authorization: " . env("ALATWA_API_KEY")
        );
        $data = array(
            "device" => env("ALATWA_DEVICE"),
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

        $data2 = array(
            "device" => env("ALATWA_DEVICE_2"),
            "type" => "text",
            "phone" => "6285173180492",
            "message" => $message
        );
        $param_post2 = json_encode($data2, JSON_PRETTY_PRINT);
        $post2 = curl_init("https://app.alatwa.com/api/send/message/text");
        curl_setopt($post2, CURLOPT_HTTPHEADER, $header);
        curl_setopt($post2, CURLOPT_POST, 1);
        curl_setopt($post2, CURLOPT_POSTFIELDS, $param_post2);
        curl_setopt($post2, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($post2, CURLOPT_CONNECTTIMEOUT, 0);
        curl_setopt($post2, CURLOPT_TIMEOUT, 5);
        $response2 = curl_exec($post2);
        curl_close($post2);

        return response()->json(['response_wa_cs' => $response, 'response_wa_qc' => $response2]);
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