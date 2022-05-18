<?php

namespace Database\Seeders;

use App\Models\XenditText;
use Illuminate\Database\Seeder;

class XenditTextSeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        XenditText::truncate();

        // Seed Table
        
        // bank
        // ========================= BCA ===================
        $db = new XenditText;
        $db->code = 'BCA';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Masukkan Kartu ATM BCA';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BCA';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Masukkan PIN';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BCA';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Pilih menu "Transaksi Lainnya"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BCA';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Pilih menu "Transfer"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BCA';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Pilih menu "ke Rekening BCA Virtual Account"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BCA';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Masukkan Nomor Virtual Account Anda. Tekan "Benar" untuk melanjutkan';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BCA';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Di halaman konfirmasi, pastikan detil pembayaran sudah sesuai seperti No VA, Nama, Perus/Produk dan Total Tagihan, tekan "Benar" untuk melanjutkan';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BCA';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Pastikan nama kamu dan Total Tagihannya benar';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BCA';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Tekan "Ya" jika sudah benar';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BCA';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Transaksi Anda telah selesai';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BCA';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Setelah transaksi anda selesai, invoice ini akan diupdate secara otomatis. Proses ini mungkin memakan waktu hingga 5 menit';
        $db->save();
        
        // -------------------------------------
        
        $db = new XenditText;
        $db->code = 'BCA';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Lakukan log in pada aplikasi KlikBCA Individual (https://ibank.klikbca.com)';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BCA';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Masukkan User ID dan PIN';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BCA';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Pilih "Transfer Dana", kemudian pilih "Transfer ke BCA Virtual Account"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BCA';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Masukkan Nomor Virtual Account anda';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BCA';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Pilih "Lanjutkan"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BCA';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Masukkan "RESPON KEYBCA APPLI 1" yang muncul pada Token BCA anda, kemudian tekan tombol "Kirim"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BCA';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Transaksi Anda telah selesai';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BCA';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Setelah transaksi anda selesai, invoice ini akan diupdate secara otomatis. Proses ini mungkin memakan waktu hingga 5 menit';
        $db->save();
        
        // ------------------------------
        
        $db = new XenditText;
        $db->code = 'BCA';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Buka aplikasi BCA Mobile';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BCA';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Masukkan User ID dan PIN';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BCA';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Pilih "Transfer Dana", kemudian pilih "Transfer ke BCA Virtual Account"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BCA';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Masukkan Nomor Virtual Account anda';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BCA';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Pilih "Lanjutkan"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BCA';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Masukkan "RESPON KEYBCA APPLI 1" yang muncul pada Token BCA anda, kemudian tekan tombol "Kirim"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BCA';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Transaksi Anda telah selesai';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BCA';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Setelah transaksi anda selesai, invoice ini akan diupdate secara otomatis. Proses ini mungkin memakan waktu hingga 5 menit';
        $db->save();
        
        // ========================= BRI ===================
        $db = new XenditText;
        $db->code = 'BRI';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Masukkan kartu, kemudian pilih bahasa dan masukkan PIN anda';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BRI';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Pilih "Transaksi Lain" dan pilih "Pembayaran"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BRI';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Pilih menu "Lainnya" dan pilih "Briva"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BRI';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Masukkan Nomor Virtual Account dan jumlah yang ingin anda bayarkan';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BRI';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Periksa data transaksi dan tekan "YA"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BRI';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Setelah transaksi anda selesai, invoice ini akan diupdate secara otomatis. Proses ini mungkin memakan waktu hingga 5 menit';
        $db->save();
        
        // -------------------------------------
        
        $db = new XenditText;
        $db->code = 'BRI';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Buka situs https://ib.bri.co.id/ib-bri/, dan masukkan USER ID dan PASSWORD anda';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BRI';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Pilih "Pembayaran" dan pilih "Briva"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BRI';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Masukkan Nomor Virtual Account dan jumlah yang ingin anda bayarkan';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BRI';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Masukkan password anda kemudian masukkan mToken internet banking';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BRI';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Setelah transaksi anda selesai, invoice ini akan diupdate secara otomatis. Proses ini mungkin memakan waktu hingga 5 menit';
        $db->save();
        
        // ------------------------------
        
        $db = new XenditText;
        $db->code = 'BRI';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Buka aplikasi BRI Mobile Banking, masukkan USER ID dan PIN anda';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BRI';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Pilih "Pembayaran" dan pilih "Briva"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BRI';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Masukkan Nomor Virtual Account anda dan jumlah yang ingin anda bayarkan';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BRI';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Masukkan PIN Mobile Banking BRI';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BRI';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Transaksi Anda telah selesai';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BRI';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Setelah transaksi anda selesai, invoice ini akan diupdate secara otomatis. Proses ini mungkin memakan waktu hingga 5 menit';
        $db->save();
        
        // ========================= MANDIRI ===================
        $db = new XenditText;
        $db->code = 'MANDIRI';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Masukkan ATM dan tekan "Bahasa Indonesia"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'MANDIRI';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Masukkan PIN, lalu tekan "Benar"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'MANDIRI';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Pilih "Pembayaran", lalu pilih "Multi Payment"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'MANDIRI';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Masukkan kode perusahaan "88908" (88908 XENDIT), lalu tekan "BENAR"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'MANDIRI';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Masukkan Nomor Virtual Account, lalu tekan "BENAR"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'MANDIRI';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Masukkan nominal yang ingin di transfer, lalu tekan "BENAR"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'MANDIRI';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Informasi pelanggan akan ditampilkan, pilih nomor 1 sesuai dengan nominal pembayaran kemudian tekan "YA"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'MANDIRI';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Konfirmasi pembayaran akan muncul, tekan "YES", untuk melanjutkan';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'MANDIRI';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Simpan bukti transaksi anda';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'MANDIRI';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Transaksi anda berhasil';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'MANDIRI';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Setelah transaksi anda selesai, invoice ini akan diupdate secara otomatis. Proses ini mungkin memakan waktu hingga 5 menit';
        $db->save();
        
        // -------------------------------------
        
        $db = new XenditText;
        $db->code = 'MANDIRI';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Buka situs Mandiri Internet Banking https://ibank.bankmandiri.co.id';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'MANDIRI';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Masuk menggunakan USER ID dan PASSWORD anda';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'MANDIRI';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Buka halaman beranda, kemudian pilih "Pembayaran"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'MANDIRI';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Pilih "Multi Payment"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'MANDIRI';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Pilih 88908 XENDIT sebagai penyedia jasa';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'MANDIRI';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Masukkan Nomor Virtual Account anda';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'MANDIRI';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Lalu pilih Lanjut';
        $db->save();

        $db = new XenditText;
        $db->code = 'MANDIRI';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Apabila semua detail benar tekan "KONFIRMASI"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'MANDIRI';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Masukkan PIN / Challenge Code Token';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'MANDIRI';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Setelah transaksi pembayaran Anda selesai, simpan bukti pembayaran';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'MANDIRI';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Setelah transaksi anda selesai, invoice ini akan diupdate secara otomatis. Proses ini mungkin memakan waktu hingga 5 menit';
        $db->save();
        
        // ------------------------------
        
        $db = new XenditText;
        $db->code = 'MANDIRI';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Buka aplikasi Livin by Mandiri, masukkan PASSWORD atau lakukan verifikasi wajah';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'MANDIRI';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Pilih "Bayar"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'MANDIRI';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Cari "Xendit 88908"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'MANDIRI';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Pilih Xendit 88908 sebagai penyedia jasa';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'MANDIRI';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Masukkan Nomor Virtual Account';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'MANDIRI';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Nominal pembayaran akan terisi secara otomatis';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'MANDIRI';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Tinjau dan konfirmasi detail transaksi anda, lalu tekan Konfirmasi';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'MANDIRI';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Selesaikan transaksi dengan memasukkan MPIN anda';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'MANDIRI';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Setelah transaksi pembayaran Anda selesai, simpan bukti pembayaran';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'MANDIRI';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Setelah transaksi anda selesai, invoice ini akan diupdate secara otomatis. Proses ini mungkin memakan waktu hingga 5 menit';
        $db->save();
        
        // ========================= BNI ===================
        $db = new XenditText;
        $db->code = 'BNI';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Masukkan ATM dan tekan "Bahasa Indonesia"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BNI';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Masukkan PIN, lalu tekan "Benar"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BNI';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Pilih "Menu Lainnya"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BNI';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Pilih "Transfer"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BNI';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Pilih jenis rekening yang akan anda gunakan (contoh: "Dari Rekening Tabungan")';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BNI';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Pilih "Virtual Account Billing"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BNI';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Tagihan yang harus dibayarkan akan muncul pada layar konfirmasi';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BNI';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Konfirmasi, apabila telah sesuai, lanjutkan transaksi';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BNI';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Simpan bukti transaksi anda';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BNI';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Transaksi anda berhasil';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BNI';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Setelah transaksi anda selesai, invoice ini akan diupdate secara otomatis. Proses ini mungkin memakan waktu hingga 5 menit';
        $db->save();
        
        // -------------------------------------
        
        $db = new XenditText;
        $db->code = 'BNI';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Buka situs https://ibank.bni.co.id';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BNI';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Masuk menggunakan USER ID dan PASSWORD anda';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BNI';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Pilih menu "Transfer"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BNI';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Pilih menu "Virtual Account Billing"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BNI';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Masukkan Nomor Virtual Account anda';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BNI';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Lalu pilih rekening debet yang akan digunakan. Kemudian tekan "Lanjut"';
        $db->save();

        $db = new XenditText;
        $db->code = 'BNI';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Tagihan yang harus dibayarkan akan muncul pada layar konfirmasi';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BNI';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Masukkan Kode Otentikasi Token';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BNI';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Setelah transaksi anda selesai, invoice ini akan diupdate secara otomatis. Proses ini mungkin memakan waktu hingga 5 menit';
        $db->save();
        
        // ------------------------------
        
        $db = new XenditText;
        $db->code = 'BNI';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Akses BNI Mobile Banking melalui handphone';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BNI';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Masukkan User ID dan Password';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BNI';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Pilih menu "Transfer"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BNI';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Pilih menu "Virtual Account Billing", lalu pilih rekening debet';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BNI';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Masukkan Nomor Virtual Account';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BNI';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Nominal pembayaran akan terisi secara otomatis';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BNI';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Tinjau dan konfirmasi detail transaksi anda, lalu tekan Konfirmasi';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BNI';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Selesaikan transaksi dengan memasukkan Password anda';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BNI';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Setelah transaksi pembayaran Anda selesai, simpan bukti pembayaran';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BNI';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Setelah transaksi anda selesai, invoice ini akan diupdate secara otomatis. Proses ini mungkin memakan waktu hingga 5 menit';
        $db->save();
       
        // ========================= PERMATA ===================
        $db = new XenditText;
        $db->code = 'PERMATA';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Masukkan ATM dan tekan "Bahasa Indonesia"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'PERMATA';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Masukkan PIN, lalu tekan "Benar"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'PERMATA';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Pilih "Transaksi Lainnya"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'PERMATA';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Pilih "Pembayaran"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'PERMATA';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Pilih menu "Pembayaran Lainnya"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'PERMATA';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Pilih "Virtual Account"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'PERMATA';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Masukkan "Virtual Account" , lalu pilih rekening';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'PERMATA';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Tagihan yang harus dibayarkan akan muncul pada layar konfirmasi';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'PERMATA';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Konfirmasi, apabila telah sesuai, lanjutkan transaksi';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'PERMATA';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Simpan bukti transaksi anda';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'PERMATA';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Transaksi anda berhasil';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'PERMATA';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Setelah transaksi anda selesai, invoice ini akan diupdate secara otomatis. Proses ini mungkin memakan waktu hingga 5 menit';
        $db->save();
        
        // -------------------------------------
        
        $db = new XenditText;
        $db->code = 'PERMATA';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Buka situs https://new.permatanet.com';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'PERMATA';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Masuk menggunakan USER ID dan PASSWORD anda';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'PERMATA';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Pilih "Pembayaran Tagihan"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'PERMATA';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Pilih menu "Virtual Account"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'PERMATA';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Masukkan Nomor Virtual Account anda';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'PERMATA';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Periksa kembali detail pembayaran anda';
        $db->save();

        $db = new XenditText;
        $db->code = 'PERMATA';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Tagihan yang harus dibayarkan akan muncul pada layar konfirmasi';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'PERMATA';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Masukkan Kode Otentikasi Token';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'PERMATA';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Setelah transaksi anda selesai, invoice ini akan diupdate secara otomatis. Proses ini mungkin memakan waktu hingga 5 menit';
        $db->save();
        
        // ------------------------------
        
        $db = new XenditText;
        $db->code = 'PERMATA';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Buka aplikasi PermataMobile Internet';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'PERMATA';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Masukkan User ID dan Password';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'PERMATA';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Pilih "Pembayaran Tagihan"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'PERMATA';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Pilih menu "Virtual Account"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'PERMATA';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Nominal pembayaran akan terisi secara otomatis';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'PERMATA';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Tinjau dan konfirmasi detail transaksi anda, lalu tekan Konfirmasi';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'PERMATA';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Selesaikan transaksi dengan memasukkan otentikasi token anda';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'PERMATA';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Setelah transaksi pembayaran Anda selesai, simpan bukti pembayaran';
        $db->save();
        
        // ========================= BSI ===================
        $db = new XenditText;
        $db->code = 'BSI';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Masukkan ATM dan tekan "Bahasa Indonesia"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BSI';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Masukkan PIN, lalu tekan "Benar"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BSI';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Pilih menu "Pembayaran/Pembelian"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BSI';
        $db->type_payment = '1'; // atm
        $db->text_display = ' Pilih menu "Institusi"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BSI';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Masukkan "Virtual Account"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BSI';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Tagihan yang harus dibayarkan akan muncul pada layar konfirmasi';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BSI';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Konfirmasi, apabila telah sesuai, lanjutkan transaksi';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BSI';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Simpan bukti transaksi anda';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BSI';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Transaksi anda berhasil';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BSI';
        $db->type_payment = '1'; // atm
        $db->text_display = 'Setelah transaksi anda selesai, invoice ini akan diupdate secara otomatis. Proses ini mungkin memakan waktu hingga 5 menit';
        $db->save();
        
        // -------------------------------------
        
        $db = new XenditText;
        $db->code = 'BSI';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Buka situs https://bsinet.bankbsi.co.id';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BSI';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Masuk menggunakan USER ID dan PASSWORD anda';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BSI';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Pilih "Pembayaran"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BSI';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Pilih Nomor Rekening BSI Anda';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BSI';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Pilih menu "Institusi"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BSI';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Masukkan nama institusi Xendit (kode 9347)';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BSI';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Masukkan Nomor Virtual Account tanpa diikuti kode institusi (tanpa 4 digit pertama)';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BSI';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Periksa kembali detail pembayaran anda';
        $db->save();

        $db = new XenditText;
        $db->code = 'BSI';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Tagihan yang harus dibayarkan akan muncul pada layar konfirmasi';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BSI';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Masukkan Kode Otentikasi Token';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BSI';
        $db->type_payment = '2'; // Ibanking
        $db->text_display = 'Setelah transaksi anda selesai, invoice ini akan diupdate secara otomatis. Proses ini mungkin memakan waktu hingga 5 menit';
        $db->save();
        
        // ------------------------------
        
        $db = new XenditText;
        $db->code = 'BSI';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Buka aplikasi BSI Mobile';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BSI';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Masukkan User ID dan Password';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BSI';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Pilih "Pembayaran"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BSI';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Pilih Nomor Rekening BSI Anda';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BSI';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Pilih menu "Institusi"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BSI';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Masukkan nama institusi Xendit (kode 9347)';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BSI';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Masukkan Nomor Virtual Account tanpa diikuti kode institusi (tanpa 4 digit pertama)';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BSI';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Konfirmasi detail transaksi anda';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'BSI';
        $db->type_payment = '3'; // Mbanking
        $db->text_display = 'Masukkan otentikasi transaksi/token';
        $db->save();
       
        // =================== ALFAMART =====================    
       
        $db = new XenditText;
        $db->code = 'ALFAMART';
        $db->type_payment = '1'; // Mbanking
        $db->text_display = 'Kunjungi Alfamart or Alfamidi terdekat sebelum invoice kadaluarsa';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'ALFAMART';
        $db->type_payment = '1'; // Mbanking
        $db->text_display = 'Sebutkan pembayaran melalui "Wellmagic Media Digital" ke kasir, atau berikan kode barcode untuk di scan oleh kasir.';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'ALFAMART';
        $db->type_payment = '1'; // Mbanking
        $db->text_display = 'Berikan kode pembayaran yang ada di invoice, dan pastikan nominal yang akan dibayarkan sudah benar';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'ALFAMART';
        $db->type_payment = '1'; // Mbanking
        $db->text_display = 'Lanjutkan pembayaran anda dengan nominal yang disebutkan di invoice';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'ALFAMART';
        $db->type_payment = '1'; // Mbanking
        $db->text_display = ' Terima bukti pembayaran anda dari kasir';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'ALFAMART';
        $db->type_payment = '1'; // Mbanking
        $db->text_display = 'Pembayaran anda berhasil';
        $db->save();

        // =================== QRIS =====================    
       
        $db = new XenditText;
        $db->code = 'ALFAMART';
        $db->type_payment = '1'; // Mbanking
        $db->text_display = 'Buka Aplikasi E-Wallet Anda';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'ALFAMART';
        $db->type_payment = '1'; // Mbanking
        $db->text_display = 'Pilih bagian scan code QR';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'ALFAMART';
        $db->type_payment = '1'; // Mbanking
        $db->text_display = 'Scan Code QR diatas dengan cara mengarahkan kamera scan pada code QR';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'ALFAMART';
        $db->type_payment = '1'; // Mbanking
        $db->text_display = 'Nominal tagihan akan ditampilkan , kemudia klik "BAYAR"';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'ALFAMART';
        $db->type_payment = '1'; // Mbanking
        $db->text_display = 'Masukkan PIN otentikasi anda';
        $db->save();
        
        $db = new XenditText;
        $db->code = 'ALFAMART';
        $db->type_payment = '1'; // Mbanking
        $db->text_display = 'Pembayaran anda selesai';
        $db->save();
        
        
        
    }
}
