<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        Menu::truncate();

        // Seed Table

        DB::table('menus')->insert([
            'name' => 'Dashboard',
            'menu_type_id' => 2,
            'navigation_to' => '/dashboard/',
            'icon_url' => 'fa-tachometer-alt',
            'order' => 1
        ]);

        DB::table('menus')->insert([
            'name' => 'Kasir',
            'menu_type_id' => 2,
            'navigation_to' => '/cashier/',
            'icon_url' => 'fa-cash-register',
            'order' => 2
        ]);

        DB::table('menus')->insert([
            'name' => 'Penjualan Lain',
            'menu_type_id' => 2,
            'navigation_to' => '/other-transaction/',
            'icon_url' => 'fa-shopping-cart',
            'order' => 3
        ]);

        DB::table('menus')->insert([
            'name' => 'Pelanggan',
            'menu_type_id' => 2,
            'navigation_to' => '/customer/',
            'icon_url' => 'fa-users',
            'order' => 3
        ]);

        DB::table('menus')->insert([
            'name' => 'Pesan',
            'menu_type_id' => 2,
            'navigation_to' => '/message/',
            'icon_url' => 'fa-envelope',
            'order' => 6
        ]);

        DB::table('menus')->insert([
            'name' => 'Produk',
            'menu_type_id' => 2,
            'navigation_to' => '/product/',
            'icon_url' => 'fa-shopping-basket',
            'order' => 12
        ]);

        DB::table('menus')->insert([
            'name' => 'Bahan Baku (Ingredients)',
            'menu_type_id' => 2,
            'navigation_to' => '/product-material/',
            'icon_url' => 'fa-archive',
            'order' => 15
        ]);

        DB::table('menus')->insert([
            'name' => 'Stok Bahan Baku',
            'menu_type_id' => 2,
            'navigation_to' => '/inventory/',
            'icon_url' => 'fa-boxes',
            'order' => 16
        ]);

        DB::table('menus')->insert([
            'name' => 'Promo',
            'menu_type_id' => 2,
            'navigation_to' => '/promo/',
            'icon_url' => 'fa-tags',
            'order' => 4
        ]);

        // hide
        DB::table('menus')->insert([
            'name' => 'Atur Tipe Promo',
            'menu_type_id' => 2,
            'navigation_to' => '/promo-type/',
            'icon_url' => 'fa-tag',
            'order' => 37
        ]);
        // end hide

        DB::table('menus')->insert([
            'name' => 'Kupon',
            'menu_type_id' => 2,
            'navigation_to' => '/coupon/',
            'icon_url' => 'fa-percent',
            'order' => 5
        ]);

        DB::table('menus')->insert([
            'name' => 'Kas Kecil',
            'menu_type_id' => 2,
            'navigation_to' => '/cashflow/',
            'icon_url' => 'fa-money-bill-wave',
            'order' => 23
        ]);

        DB::table('menus')->insert([
            'name' => 'Pembelian Bahan Baku',
            'menu_type_id' => 2,
            'navigation_to' => '/po/',
            'icon_url' => 'fa-box',
            'order' => 17
        ]);

        DB::table('menus')->insert([
            'name' => 'Pengeluaran',
            'menu_type_id' => 2,
            'navigation_to' => '/expense/',
            'icon_url' => 'fa-receipt',
            'order' => 24
        ]);

        DB::table('menus')->insert([
            'name' => 'Penggajian',
            'menu_type_id' => 2,
            'navigation_to' => '/payroll/',
            'icon_url' => 'fa-money-check-alt',
            'order' => 25
        ]);

        DB::table('menus')->insert([
            'name' => 'Absensi Karyawan',
            'menu_type_id' => 2,
            'navigation_to' => '/absence/',
            'icon_url' => 'fa-user-check',
            'order' => 8
        ]);

        DB::table('menus')->insert([
            'name' => 'Laporan Penjualan',
            'menu_type_id' => 2,
            'navigation_to' => '/reporting/selling-report-variance.php',
            'icon_url' => 'fa-file',
            'order' => 26
        ]);

        // DB::table('menus')->insert([
        //     'name' => 'Laporan Penjualan',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/reporting/selling-report.php',
        //     'icon_url' => 'fa-file',
        //     'order' => 17
        // ]);

        DB::table('menus')->insert([
            'name' => 'Laporan Pengeluaran',
            'menu_type_id' => 2,
            'navigation_to' => '/reporting/expense-report.php',
            'icon_url' => 'fa-file',
            'order' => 27
        ]);

        DB::table('menus')->insert([
            'name' => 'Laporan Laba Rugi',
            'menu_type_id' => 2,
            'navigation_to' => '/reporting/profit-defisit-report.php',
            'icon_url' => 'fa-file',
            'order' => 28
        ]);

        DB::table('menus')->insert([
            'name' => 'Laporan Bahan Baku',
            'menu_type_id' => 2,
            'navigation_to' => '/reporting/product-material-report.php',
            'icon_url' => 'fa-file',
            'order' => 29
        ]);

        DB::table('menus')->insert([
            'name' => 'Laporan Absensi Karyawan',
            'menu_type_id' => 2,
            'navigation_to' => '/reporting/absence-report.php',
            'icon_url' => 'fa-file',
            'order' => 30
        ]);

        DB::table('menus')->insert([
            'name' => 'Info Outlet',
            'menu_type_id' => 2,
            'navigation_to' => '/outlet/',
            'icon_url' => 'fa-store',
            'order' => 31
        ]);

        DB::table('menus')->insert([
            'name' => 'Berlangganan Kasair',
            'menu_type_id' => 2,
            'navigation_to' => '/subscription-bill/',
            'icon_url' => 'fa-handshake',
            'order' => 32
        ]);

        DB::table('menus')->insert([
            'name' => 'Tagihan Berlangganan',
            'menu_type_id' => 2,
            'navigation_to' => '/billing/',
            'icon_url' => 'fa-receipt',
            'order' => 33
        ]);

        DB::table('menus')->insert([
            'name' => 'Daftar Karyawan',
            'menu_type_id' => 2,
            'navigation_to' => '/user-management/',
            'icon_url' => 'fa-users',
            'order' => 34
        ]);

        DB::table('menus')->insert([
            'name' => 'Atur Struk',
            'menu_type_id' => 2,
            'navigation_to' => '/struct/',
            'icon_url' => 'fa-file-invoice',
            'order' => 35
        ]);

        DB::table('menus')->insert([
            'name' => 'Atur Meja',
            'menu_type_id' => 2,
            'navigation_to' => '/table/',
            'icon_url' => 'fa-chair',
            'order' => 36
        ]);

        DB::table('menus')->insert([
            'name' => 'Satuan Ukur',
            'menu_type_id' => 1,
            'navigation_to' => '/unit-of-measurement/',
            'icon_url' => 'fa-balance-scale',
            'order' => 28
        ]);

        DB::table('menus')->insert([
            'name' => 'Bank',
            'menu_type_id' => 1,
            'navigation_to' => '/bank/',
            'icon_url' => 'fa-credit-card',
            'order' => 29
        ]);

        DB::table('menus')->insert([
            'name' => 'Jenis Penjualan',
            'menu_type_id' => 1,
            'navigation_to' => '/selling-type/',
            'icon_url' => 'fa-ticket-alt',
            'order' => 30
        ]);

        DB::table('menus')->insert([
            'name' => 'Kategori Produk',
            'menu_type_id' => 2,
            'navigation_to' => '/product-category/',
            'icon_url' => 'fa-clipboard-list',
            'order' => 14
        ]);

        DB::table('menus')->insert([
            'name' => 'Atur Kendaraan',
            'menu_type_id' => 2,
            'navigation_to' => '/vehicle/',
            'icon_url' => 'fa-truck',
            'order' => 38
        ]);

        DB::table('menus')->insert([
            'name' => 'Tipe Kendaraan',
            'menu_type_id' => 1,
            'navigation_to' => '/vehicle-type/',
            'icon_url' => 'fa-truck',
            'order' => 33
        ]);

        DB::table('menus')->insert([
            'name' => 'Tipe Pelanggan',
            'menu_type_id' => 1,
            'navigation_to' => '/customer-type/',
            'icon_url' => 'fa-users',
            'order' => 34
        ]);

        DB::table('menus')->insert([
            'name' => 'Metode Pembayaran',
            'menu_type_id' => 1,
            'navigation_to' => '/payment-method/',
            'icon_url' => 'fa-money-bill-wave',
            'order' => 35
        ]);

        DB::table('menus')->insert([
            'name' => 'Profile Akun',
            'menu_type_id' => 2,
            'navigation_to' => '/profile-management/',
            'icon_url' => 'fa-user-tie',
            'order' => 39
        ]);

        DB::table('menus')->insert([
            'name' => 'Bantuan',
            'menu_type_id' => 2,
            'navigation_to' => '/help/',
            'icon_url' => 'fa-question-circle',
            'order' => 40
        ]);

        // vendor menu

        DB::table('menus')->insert([
            'name' => 'Billing Outlet',
            'menu_type_id' => 1,
            'navigation_to' => '/manage-billing/',
            'icon_url' => 'fa-file-invoice-dollar',
            'order' => 1
        ]);

        DB::table('menus')->insert([
            'name' => 'Pesan',
            'menu_type_id' => 1,
            'navigation_to' => '/message-vendor/',
            'icon_url' => 'fa-envelope',
            'order' => 3
        ]);

        DB::table('menus')->insert([
            'name' => 'Manage Outlet',
            'menu_type_id' => 1,
            'navigation_to' => '/manage-outlet/',
            'icon_url' => 'fa-store-alt',
            'order' => 2
        ]);

        DB::table('menus')->insert([
            'name' => 'Login Image',
            'menu_type_id' => 1,
            'navigation_to' => '/splash-screen-image/',
            'icon_url' => 'fa-file-image',
            'order' => 4
        ]);
        // ============== setting vendor ================
        DB::table('menus')->insert([
            'name' => 'Info Outlet',
            'menu_type_id' => 1,
            'navigation_to' => '/outlet/',
            'icon_url' => 'fa-store',
            'order' => 5
        ]);

        DB::table('menus')->insert([
            'name' => 'Profile Akun',
            'menu_type_id' => 1,
            'navigation_to' => '/profile-management/',
            'icon_url' => 'fa-user-tie',
            'order' => 6
        ]);

        DB::table('menus')->insert([
            'name' => 'Bank',
            'menu_type_id' => 1,
            'navigation_to' => '/bank/',
            'icon_url' => 'fa-credit-card',
            'order' => 7
        ]);

        // ============== Bisnis Buka Tutup Outlet ================
        DB::table('menus')->insert([
            'name' => 'Buka & Tutup Outlet',
            'menu_type_id' => 2,
            'navigation_to' => '/open-close-outlet/',
            'icon_url' => 'fa-store',
            'order' => 7
        ]);

        DB::table('menus')->insert([
            'name' => 'Daftar Pengiriman',
            'menu_type_id' => 2,
            'navigation_to' => '/delivery-list/',
            'icon_url' => 'fa-shipping-fast',
            'order' => 9
        ]);

        // Master Supplier
        DB::table('menus')->insert([
            'name' => 'Supplier',
            'menu_type_id' => 2,
            'navigation_to' => '/supplier/',
            'icon_url' => 'fa-people-carry',
            'order' => 19
        ]);

        // Master Membership
        DB::table('menus')->insert([
            'name' => 'Daftar Membership',
            'menu_type_id' => 2,
            'navigation_to' => '/membership/',
            'icon_url' => 'fa-id-card-alt',
            'order' => 20
        ]);

        // Order Status
        DB::table('menus')->insert([
            'name' => 'Pesanan produksi',
            'menu_type_id' => 2,
            'navigation_to' => '/product-status/',
            'icon_url' => 'fa-tasks',
            'order' => 22
        ]);

        // Order Status
        DB::table('menus')->insert([
            'name' => 'Split Printer',
            'menu_type_id' => 2,
            'navigation_to' => '/split-printer/',
            'icon_url' => 'fa-print',
            'order' => 21
        ]);

        DB::table('menus')->insert([
            'name' => 'Varian Produk',
            'menu_type_id' => 2,
            'navigation_to' => '/product-variance/',
            'icon_url' => 'fa-shopping-basket',
            'order' => 13
        ]);

        DB::table('menus')->insert([
            'name' => 'Pengeluaran Bahan Baku',
            'menu_type_id' => 2,
            'navigation_to' => '/sale-order/',
            'icon_url' => 'fa-box-tissue',
            'order' => 18
        ]);

        DB::table('menus')->insert([
            'name' => 'Laporan Penjualan',
            'menu_type_id' => 2,
            'navigation_to' => '/reporting/selling-report-variance.php',
            'icon_url' => 'fa-file',
            'order' => 10
        ]);

        DB::table('menus')->insert([
            'name' => 'Laporan Pengeluaran',
            'menu_type_id' => 2,
            'navigation_to' => '/reporting/expense-report.php',
            'icon_url' => 'fa-file',
            'order' => 11
        ]);

        // Master Referal Code
        DB::table('menus')->insert([
            'name' => 'Kode Referal Pemasaran',
            'menu_type_id' => 2,
            'navigation_to' => '/referal-code/',
            'icon_url' => 'fa-ad',
            'order' => 20
        ]);

        // Master Marketing Partner
        DB::table('menus')->insert([
            'name' => 'Mitra Pemasaran',
            'menu_type_id' => 2,
            'navigation_to' => '/marketing-partner/',
            'icon_url' => 'fa-handshake',
            'order' => 20
        ]);

        // // Truncate Table
        // Menu::truncate();

        // // Seed Table

        // DB::table('menus')->insert([
        //     'name' => 'Dashboard',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/dashboard/',
        //     'icon_url' => 'fa-tachometer-alt',
        //     'order' => 1
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Kasir',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/cashier/',
        //     'icon_url' => 'fa-cash-register',
        //     'order' => 2
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Penjualan Lain',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/other-transaction/',
        //     'icon_url' => 'fa-shopping-cart',
        //     'order' => 3
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Pelanggan',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/customer/',
        //     'icon_url' => 'fa-users',
        //     'order' => 3
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Pesan',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/message/',
        //     'icon_url' => 'fa-envelope',
        //     'order' => 6
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Produk',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/product/',
        //     'icon_url' => 'fa-shopping-basket',
        //     'order' => 8
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Bahan Baku (Ingredients)',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/product-material/',
        //     'icon_url' => 'fa-archive',
        //     'order' => 9
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Stok Inventori',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/inventory/',
        //     'icon_url' => 'fa-boxes',
        //     'order' => 10
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Promo',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/promo/',
        //     'icon_url' => 'fa-tags',
        //     'order' => 4
        // ]);

        // // hide
        // DB::table('menus')->insert([
        //     'name' => 'Tipe Promo',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/promo-type/',
        //     'icon_url' => 'fa-tag',
        //     'order' => 32
        // ]);
        // // end hide

        // DB::table('menus')->insert([
        //     'name' => 'Kupon',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/coupon/',
        //     'icon_url' => 'fa-percent',
        //     'order' => 5
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Kas Kecil',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/cashflow/',
        //     'icon_url' => 'fa-money-bill-wave',
        //     'order' => 15
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Pembelian Stok',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/po/',
        //     'icon_url' => 'fa-box',
        //     'order' => 11
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Pengeluaran',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/expense/',
        //     'icon_url' => 'fa-receipt',
        //     'order' => 16
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Penggajian',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/payroll/',
        //     'icon_url' => 'fa-money-check-alt',
        //     'order' => 17
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Absensi',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/absence/',
        //     'icon_url' => 'fa-user-check',
        //     'order' => 26
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Laporan Penjualan',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/reporting/selling-report-variance.php',
        //     'icon_url' => 'fa-file',
        //     'order' => 17
        // ]);

        // // DB::table('menus')->insert([
        // //     'name' => 'Laporan Penjualan',
        // //     'menu_type_id' => 2,
        // //     'navigation_to' => '/reporting/selling-report.php',
        // //     'icon_url' => 'fa-file',
        // //     'order' => 17
        // // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Laporan Pengeluaran',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/reporting/expense-report.php',
        //     'icon_url' => 'fa-file',
        //     'order' => 18
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Laporan Laba Rugi',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/reporting/profit-defisit-report.php',
        //     'icon_url' => 'fa-file',
        //     'order' => 19
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Laporan Bahan Baku',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/reporting/product-material-report.php',
        //     'icon_url' => 'fa-file',
        //     'order' => 20
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Rekapitulasi Absen',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/reporting/absence-report.php',
        //     'icon_url' => 'fa-file',
        //     'order' => 21
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Info Outlet',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/outlet/',
        //     'icon_url' => 'fa-store',
        //     'order' => 22
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Berlangganan',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/subscription-bill/',
        //     'icon_url' => 'fa-handshake',
        //     'order' => 23
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Tagihan Berlangganan',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/billing/',
        //     'icon_url' => 'fa-receipt',
        //     'order' => 24
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Daftar Karyawan',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/user-management/',
        //     'icon_url' => 'fa-users',
        //     'order' => 25
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Atur Struk',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/struct/',
        //     'icon_url' => 'fa-file-invoice',
        //     'order' => 26
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Atur Meja',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/table/',
        //     'icon_url' => 'fa-chair',
        //     'order' => 27
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Satuan Ukur',
        //     'menu_type_id' => 1,
        //     'navigation_to' => '/unit-of-measurement/',
        //     'icon_url' => 'fa-balance-scale',
        //     'order' => 28
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Bank',
        //     'menu_type_id' => 1,
        //     'navigation_to' => '/bank/',
        //     'icon_url' => 'fa-credit-card',
        //     'order' => 29
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Jenis Penjualan',
        //     'menu_type_id' => 1,
        //     'navigation_to' => '/selling-type/',
        //     'icon_url' => 'fa-ticket-alt',
        //     'order' => 30
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Kategori Produk',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/product-category/',
        //     'icon_url' => 'fa-clipboard-list',
        //     'order' => 31
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Kendaraan',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/vehicle/',
        //     'icon_url' => 'fa-truck',
        //     'order' => 32
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Tipe Kendaraan',
        //     'menu_type_id' => 1,
        //     'navigation_to' => '/vehicle-type/',
        //     'icon_url' => 'fa-truck',
        //     'order' => 33
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Tipe Pelanggan',
        //     'menu_type_id' => 1,
        //     'navigation_to' => '/customer-type/',
        //     'icon_url' => 'fa-users',
        //     'order' => 34
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Metode Pembayaran',
        //     'menu_type_id' => 1,
        //     'navigation_to' => '/payment-method/',
        //     'icon_url' => 'fa-money-bill-wave',
        //     'order' => 35
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Profile Akun',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/profile-management/',
        //     'icon_url' => 'fa-user-tie',
        //     'order' => 36
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Bantuan',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/help/',
        //     'icon_url' => 'fa-question-circle',
        //     'order' => 37
        // ]);

        // // vendor menu

        // DB::table('menus')->insert([
        //     'name' => 'Billing Outlet',
        //     'menu_type_id' => 1,
        //     'navigation_to' => '/manage-billing/',
        //     'icon_url' => 'fa-file-invoice-dollar',
        //     'order' => 1
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Pesan',
        //     'menu_type_id' => 1,
        //     'navigation_to' => '/message-vendor/',
        //     'icon_url' => 'fa-envelope',
        //     'order' => 3
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Manage Outlet',
        //     'menu_type_id' => 1,
        //     'navigation_to' => '/manage-outlet/',
        //     'icon_url' => 'fa-store-alt',
        //     'order' => 2
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Login Image',
        //     'menu_type_id' => 1,
        //     'navigation_to' => '/splash-screen-image/',
        //     'icon_url' => 'fa-file-image',
        //     'order' => 4
        // ]);
        // // ============== setting vendor ================
        // DB::table('menus')->insert([
        //     'name' => 'Info Outlet',
        //     'menu_type_id' => 1,
        //     'navigation_to' => '/outlet/',
        //     'icon_url' => 'fa-store',
        //     'order' => 5
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Profile Akun',
        //     'menu_type_id' => 1,
        //     'navigation_to' => '/profile-management/',
        //     'icon_url' => 'fa-user-tie',
        //     'order' => 6
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Bank',
        //     'menu_type_id' => 1,
        //     'navigation_to' => '/bank/',
        //     'icon_url' => 'fa-credit-card',
        //     'order' => 7
        // ]);

        // // ============== Bisnis Buka Tutup Outlet ================
        // DB::table('menus')->insert([
        //     'name' => 'Buka & Tutup Outlet',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/open-close-outlet/',
        //     'icon_url' => 'fa-store',
        //     'order' => 7
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Daftar Pengiriman',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/delivery-list/',
        //     'icon_url' => 'fa-shipping-fast',
        //     'order' => 3
        // ]);

        // // Master Supplier
        // DB::table('menus')->insert([
        //     'name' => 'Supplier',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/supplier/',
        //     'icon_url' => 'fa-people-carry',
        //     'order' => 32
        // ]);

        // // Master Membership
        // DB::table('menus')->insert([
        //     'name' => 'Daftar Membership',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/membership/',
        //     'icon_url' => 'fa-id-card-alt',
        //     'order' => 12
        // ]);

        // // Order Status
        // DB::table('menus')->insert([
        //     'name' => 'Daftar Pesanan',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/product-status/',
        //     'icon_url' => 'fa-tasks',
        //     'order' => 13
        // ]);

        // // Order Status
        // DB::table('menus')->insert([
        //     'name' => 'Split Printer',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/split-printer/',
        //     'icon_url' => 'fa-print',
        //     'order' => 14
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Varian Produk',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/product-variance/',
        //     'icon_url' => 'fa-shopping-basket',
        //     'order' => 9
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Pengeluaran Stok',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/sale-order/',
        //     'icon_url' => 'fa-box-tissue',
        //     'order' => 11
        // ]);

    }
}
