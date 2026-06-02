<?php

namespace App\Helpers;

use App\Models\Billing;
use App\Models\Outlet;
use App\Models\SubscriptionPackage;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class AlatWaHelper
{
    public function testSend()
    {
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
        $post = curl_init("https://app.alatwa.com/api/send/message/text");
        curl_setopt($post, CURLOPT_HTTPHEADER, $header);
        curl_setopt($post, CURLOPT_POST, 1);
        curl_setopt($post, CURLOPT_POSTFIELDS, $param_post);
        curl_setopt($post, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($post, CURLOPT_CONNECTTIMEOUT, 0);
        curl_setopt($post, CURLOPT_TIMEOUT, 5);
        curl_close($post);
    }

    public static function sendMessage($phone, $message, $device_id = null)
    {
        $device = $device_id != null ? $device_id : config('app.alat_wa.device');
        $apiKey = config('app.alat_wa.api_key');
        $header = array(
            "Content-Type: application/json",
            "Authorization: " . $apiKey
        );
        $data = array(
            "device" => $device,
            "type" => "text",
            "phone" => $phone,
            "message" => $message
        );

        $param_post = json_encode($data, JSON_PRETTY_PRINT);
        $post = curl_init("https://app.alatwa.com/api/send/message/text");
        curl_setopt($post, CURLOPT_HTTPHEADER, $header);
        curl_setopt($post, CURLOPT_POST, 1);
        curl_setopt($post, CURLOPT_POSTFIELDS, $param_post);
        curl_setopt($post, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($post, CURLOPT_CONNECTTIMEOUT, 10);
        curl_setopt($post, CURLOPT_TIMEOUT, 15);
        $response = curl_exec($post);
        $httpCode = curl_getinfo($post, CURLINFO_HTTP_CODE);
        $curlError = curl_error($post);
        curl_close($post);

        Log::info('[AlatWA] sendMessage', [
            'phone'      => $phone,
            'device'     => $device,
            'http_code'  => $httpCode,
            'curl_error' => $curlError ?: null,
            'response'   => $response,
        ]);

        return $response;
    }

    // Ucapan Terima Kasih - Pendaftar Baru (tanpa invoice)
    public static function sendWaAfterRegister($outlet_id)
    {
        $outlet = Outlet::find($outlet_id);
        // $firstOutlet = Outlet::where('company_id', $data->company_id)->orderBy('id', 'ASC')->first();
        $owner = User::where([
            ['is_owner', 1],
            ['outlet_id', $outlet->company_id]
        ])->first();
        $ownerPhone = $owner->phone != "" ? $owner->phone : $outlet->phone;
        $ownerEmail = $owner->email ?? '';
        $message = "Halo..Kakak👋, terimakasih dan selamat telah mendaftar aplikasi kasir online Kasair POS *_#UrusBisnisBisaSantai_*\n\nBerikut data yang terdaftar:\nEmail: *$ownerEmail*\nNo. HP: *$ownerPhone*\n\*Langganan Rp. 20.000 utk bulan pertama dan cuma Rp.45.000/bulan utk bulan berikutnya, akses ke semua fitur tanpa batas dan biaya tambahan.* \n\nSilahkan lanjutkan ke pembayaran https://app.kasair.id, bisa bayar pakai QRIS, GoPay, OVO, ShopeePay, LinkAja, DANA, BCA, Mandiri, BRI, BNI, dan Alfamart.\nIngin tanya-tanya dulu tentang fitur Kasair POS? bisa langsung reply ke nomor whatsapp ini\n\nSalam Sukses & Sehat Selalu Kakak !\n\nwww.kasair.id\nlink bio ➡️  https://bit.ly/m/aplikasikasirmurah";
        $header = array(
            "Content-Type: application/json",
            "Authorization: " . config('app.alat_wa.api_key')
        );
        $data = array(
            "device" => config('app.alat_wa.device'),
            "type" => "text",
            "phone" => $ownerPhone,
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
        $outlet->is_sent_wa_after_register = 1;
        $outlet->save();
        return $response;
    }

    // Ucapan Terima Kasih - Pendaftar Baru (tanpa invoice)
    public static function newSendWaAfterRegister(User $owner, Outlet $outlet)
    {
        $ownerPhone = $owner->phone != "" ? $owner->phone : $outlet->phone;
        $ownerEmail = $owner->email ?? '';
        $message = "Halo..Kakak👋, terimakasih dan selamat telah mendaftar aplikasi kasir online Kasair POS *_#UrusBisnisBisaSantai_*\n\nBerikut data yang terdaftar:\nEmail: *$ownerEmail*\nNo. HP: *$ownerPhone*\n\*Langganan Rp. 20.000 utk bulan pertama dan cuma Rp.45.000/bulan utk bulan berikutnya , akses ke semua fitur tanpa batas dan biaya tambahan.*\n\nSilahkan lanjutkan ke pembayaran https://app.kasair.id, bisa bayar pakai QRIS, GoPay, OVO, ShopeePay, LinkAja, DANA, BCA, Mandiri, BRI, BNI, dan Alfamart.\n\nIngin tanya-tanya dulu tentang fitur Kasair POS? bisa langsung reply ke nomor whatsapp ini\nSalam Sukses & Sehat Selalu Kakak !\n\nwww.kasair.id\nlink bio ➡️  https://bit.ly/m/aplikasikasirmurah";
        $header = array(
            "Content-Type: application/json",
            "Authorization: " . config('app.alat_wa.api_key')
        );
        $data = array(
            "device" => config('app.alat_wa.device'),
            "type" => "text",
            "phone" => $ownerPhone,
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
        curl_exec($post);
        curl_close($post);
        $outlet->is_sent_wa_after_register = 1;
        $outlet->save();
    }

    // Ucapan Terima Kasih - Pendaftar Baru (invoice)
    public static function sendWaAfterCreateInvoice($outlet_id, $subscription_package_id, $billing_id)
    {
        $outlet = Outlet::select('id', 'company_id', 'phone')->find($outlet_id);
        $primaryOutlet = Outlet::select('id', 'name')
            ->where('company_id', $outlet->company_id)
            ->first();
        $owner = User::where([
            ['is_owner', 1],
            ['outlet_id', $primaryOutlet->id]
        ])->first();
        $subscriptionPackage = SubscriptionPackage::find($subscription_package_id);
        $billing = Billing::find($billing_id);
        $subscriptionPackageName = $subscriptionPackage->name ?? '';
        $subscriptionPackagePrice = $subscriptionPackage->price_before ? number_format(intval($subscriptionPackage->price_before), 0, ",", ".") : '';
        // $ownerPhone = $owner->phone != "" ? $owner->phone : $outlet->phone;
        $ownerPhone = (!empty($owner) && !empty($owner->phone))
            ? $owner->phone
            : (!empty($outlet) && !empty($outlet->phone)
                ? $outlet->phone
                : '');
        $ownerEmail = $owner->email ?? '';
        $paymentMethod = $billing->payment_method ?? '';
        $message = "Halo..Kakak👋 , Selangkah lagi kakak bisa menikmati fitur-fitur Kasair POS untuk mendukung operasional bisnis toko/outlet kakak.\n\nBerikut data yang terdaftar:\nEmail: *$ownerEmail*\nNo. HP: *$ownerPhone*\nPaket Langganan: *$subscriptionPackageName, Rp.$subscriptionPackagePrice*\nMetode bayar: *$paymentMethod*\n\nSilahkan lanjutkan ke pembayaran https://app.kasair.id , bisa bayar pakai QRIS, GoPay, OVO, ShopeePay, LinkAja, DANA, BCA, Mandiri, BRI, BNI, dan Alfamart.\n\nIngin tanya-tanya dulu tentang fitur Kasair POS? bisa langsung reply ke nomor whatsapp ini\n\nSalam Sukses & Sehat Selalu Kakak !\n\nwww.kasair.id\nlink bio ➡️ https://bit.ly/m/aplikasikasirmurah\n_*#UrusBisnisBisaSantai*_";
        $header = array(
            "Content-Type: application/json",
            "Authorization: " . config('app.alat_wa.api_key')
        );
        $data = array(
            "device" => config('app.alat_wa.device'),
            "type" => "text",
            "phone" => $ownerPhone,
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
        return $response;
    }

    // Ucapan Terima Kasih - Pendaftar Baru Pada Special Event (invoice)
    public static function sendWaAfterRegisterOnSpecialEvent($outlet_id, $subscription_package_id, $billing_id)
    {
        $outlet = Outlet::select('id', 'company_id', 'phone')->find($outlet_id);
        $primaryOutlet = Outlet::select('id', 'name')
            ->where('company_id', $outlet->company_id)
            ->first();
        $owner = User::where([
            ['is_owner', 1],
            ['outlet_id', $primaryOutlet->id]
        ])->first();
        $subscriptionPackage = SubscriptionPackage::find($subscription_package_id);
        $billing = Billing::find($billing_id);
        $subscriptionPackageName = $subscriptionPackage->name ?? '';
        $ownerPhone = $owner->phone != "" ? $owner->phone : $outlet->phone;
        $ownerEmail = $owner->email ?? '';
        $noInvoice = $billing->invoice_id ? str_replace(env('XENDIT_INV'), "", $billing->invoice_id) : '';
        $message = "Halo..Kakak👋 *$ownerEmail*\n\nTerimakasih telah memilih untuk menggunakan aplikasi KASAIR POS dan selamat kakak berhasil mendapatkan paket berlangganan GRATIS selama 1 bulan. Nomor Invoice kamu adalah *$noInvoice*\n\nPaket Langganan: *$subscriptionPackageName*\n\n dan juga selamat sekarang kakak bisa menikmati fitur-fitur Kasair POS untuk mendukung operasional bisnis toko/outlet kakak 😊 \n\nSalam Sukses & Sehat Selalu Kakak !\n\nAkses www.kasair.id atau download aplikasi di https://play.google.com/store/apps/details?id=id.kasair.app\n\n_*#UrusBisnisBisaSantai*_";
        $header = array(
            "Content-Type: application/json",
            "Authorization: " . config('app.alat_wa.api_key')
        );
        $data = array(
            "device" => config('app.alat_wa.device'),
            "type" => "text",
            "phone" => $ownerPhone,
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
        return $response;
    }


    // Ucapan Terima Kasih Sudah Melakukan Pembayaran
    public static function sendWaAfterInvoicePaid($outlet_id, $subscription_package_id, $billing_id)
    {
        $outlet = Outlet::select('id', 'company_id', 'phone')->find($outlet_id);
        $primaryOutlet = Outlet::select('id', 'name')
            ->where('company_id', $outlet->company_id)
            ->first();
        $owner = User::where([
            ['is_owner', 1],
            ['outlet_id', $primaryOutlet->id]
        ])->first();
        $subscriptionPackage = SubscriptionPackage::find($subscription_package_id);
        $billing = Billing::find($billing_id);
        $subscriptionPackageName = $subscriptionPackage->name ?? '';
        $subscriptionPackagePrice = $subscriptionPackage->price_before ? number_format(intval($subscriptionPackage->price_before), 0, ",", ".") : '';
        $ownerPhone = $owner->phone != "" ? $owner->phone : $outlet->phone;
        $ownerEmail = $owner->email ?? '';
        $noInvoice = $billing->invoice_id ? str_replace(env('XENDIT_INV'), "", $billing->invoice_id) : '';
        $message = "Halo..Kakak👋 *$ownerEmail*\n\nTerimakasih telah melakukan pembayaran paket langganan aplikasi KASAIR POS. Nomor Invoice kamu adalah *$noInvoice*\n\nPaket Langganan: *$subscriptionPackageName, Rp.$subscriptionPackagePrice*\n\n Selamat sekarang kakak bisa menikmati fitur-fitur Kasair POS untuk mendukung operasional bisnis toko/outlet kakak 😊\n\nSalam Sukses & Sehat Selalu Kakak !\n\nAkses www.kasair.id atau download aplikasi di https://play.google.com/store/apps/details?id=id.kasair.app\n\n_*#UrusBisnisBisaSantai*_";
        $header = array(
            "Content-Type: application/json",
            "Authorization: " . config('app.alat_wa.api_key')
        );
        $data = array(
            "device" => config('app.alat_wa.device'),
            "type" => "text",
            "phone" => $ownerPhone,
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
        return $response;
    }
}
