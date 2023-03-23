<?php

namespace App\Helpers;

class AlatWaHelper
{
    public function testSend(){
        $header = array(
            "Content-Type: application/json",
            "Authorization: " . env("ALATWA_API_KEY")
        );
        $data = array(
            "device" => env("ALATWA_DEVICE"),
            "type" => "text",
            "phone" => "082111055961",
            "message" => "Ini pesan testing"
        );

        $param_post = json_encode($data, JSON_PRETTY_PRINT);
        $post        = curl_init("https://app.alatwa.com/api/send/message/text");
        curl_setopt($post, CURLOPT_HTTPHEADER, $header);
        curl_setopt($post, CURLOPT_POST, 1);
        curl_setopt($post, CURLOPT_POSTFIELDS, $param_post);
        curl_setopt($post, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($post, CURLOPT_CONNECTTIMEOUT, 0);
        curl_setopt($post, CURLOPT_TIMEOUT, 5);
        curl_close($post);
    }

    public function sendText($phone){
        $header = array(
            "Content-Type: application/json",
            "Authorization: " . env("ALATWA_API_KEY")
        );
        $data = array(
            "device" => env("ALATWA_DEVICE"),
            "type" => "text",
            "phone" => $phone,
            "message" => "Ini pesan testing"
        );

        $param_post = json_encode($data, JSON_PRETTY_PRINT);
        $post        = curl_init("https://app.alatwa.com/api/send/message/text");
        curl_setopt($post, CURLOPT_HTTPHEADER, $header);
        curl_setopt($post, CURLOPT_POST, 1);
        curl_setopt($post, CURLOPT_POSTFIELDS, $param_post);
        curl_setopt($post, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($post, CURLOPT_CONNECTTIMEOUT, 0);
        curl_setopt($post, CURLOPT_TIMEOUT, 5);
        curl_close($post);
    }
}
