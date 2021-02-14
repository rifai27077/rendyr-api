<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class MenuBackupSeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        Menu::truncate();

        // Seed Table

        //================ Vendor Menu ======================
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

        DB::table('menus')->insert([
            'name' => 'Pengaturan',
            'menu_type_id' => 1,
            'navigation_to' => '/outlet/',
            'icon_url' => 'fa-cog',
            'order' => 6
        ]);

        //================ Inside Menu ======================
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
            'name' => 'Pelanggan',
            'menu_type_id' => 2,
            'navigation_to' => '/customer/',
            'icon_url' => 'fa-users',
            'order' => 4
        ]);

        DB::table('menus')->insert([
            'name' => 'Produk',
            'menu_type_id' => 2,
            'navigation_to' => '/product/',
            'icon_url' => 'fa-shopping-basket',
            'order' => 6
        ]);

        DB::table('menus')->insert([
            'name' => 'Pembelian',
            'menu_type_id' => 2,
            'navigation_to' => '/po/',
            'icon_url' => 'fa-box',
            'order' => 10
        ]);

        DB::table('menus')->insert([
            'name' => 'Penjualan Lain',
            'menu_type_id' => 2,
            'navigation_to' => '/other-transaction/',
            'icon_url' => 'fa-shopping-cart',
            'order' => 3
        ]);

        DB::table('menus')->insert([
            'name' => 'Kas Kasir',
            'menu_type_id' => 2,
            'navigation_to' => '/cashflow/',
            'icon_url' => 'fa-money-bill-wave',
            'order' => 9
        ]);

        DB::table('menus')->insert([
            'name' => 'Stok Inventori',
            'menu_type_id' => 2,
            'navigation_to' => '/inventory/',
            'icon_url' => 'fa-boxes',
            'order' => 8
        ]);

        DB::table('menus')->insert([
            'name' => 'Material Produk',
            'menu_type_id' => 2,
            'navigation_to' => '/product-material/',
            'icon_url' => 'fa-archive',
            'order' => 7
        ]);

        DB::table('menus')->insert([
            'name' => 'Absensi',
            'menu_type_id' => 2,
            'navigation_to' => '/absence/',
            'icon_url' => 'fa-user-check',
            'order' => 13
        ]);

        DB::table('menus')->insert([
            'name' => 'Laporan',
            'menu_type_id' => 2,
            'navigation_to' => '/reporting/selling-report.php',
            'icon_url' => 'fa-file-pdf',
            'order' => 11
        ]);

        DB::table('menus')->insert([
            'name' => 'Pesan',
            'menu_type_id' => 2,
            'navigation_to' => '/message/',
            'icon_url' => 'fa-envelope',
            'order' => 5
        ]);

        DB::table('menus')->insert([
            'name' => 'Pengaturan',
            'menu_type_id' => 2,
            'navigation_to' => '/outlet/',
            'icon_url' => 'fa-cog',
            'order' => 14
        ]);

        DB::table('menus')->insert([
            'name' => 'Bantuan',
            'menu_type_id' => 2,
            'navigation_to' => '/help/',
            'icon_url' => 'fa-question-circle',
            'order' => 15
        ]);

        //===================== Inside Setting ===========================
        DB::table('menus')->insert([
            'name' => 'Info Outlet',
            'menu_type_id' => 3,
            'navigation_to' => '/outlet/',
            'icon_url' => 'fa-store',
            'order' => 1
        ]);

        DB::table('menus')->insert([
            'name' => 'Daftar Pengguna',
            'menu_type_id' => 3,
            'navigation_to' => '/user-management/',
            'icon_url' => 'fa-users',
            'order' => 2
        ]);

        DB::table('menus')->insert([
            'name' => 'Profile Akun',
            'menu_type_id' => 3,
            'navigation_to' => '/profile-management/',
            'icon_url' => 'fa-user-tie',
            'order' => 3
        ]);

        DB::table('menus')->insert([
            'name' => 'Struk dan Biaya',
            'menu_type_id' => 3,
            'navigation_to' => '/struct/',
            'icon_url' => 'fa-file-invoice',
            'order' => 3
        ]);

        DB::table('menus')->insert([
            'name' => 'Metode Pembayaran',
            'menu_type_id' => 3,
            'navigation_to' => '/payment-method/',
            'icon_url' => 'fa-credit-card',
            'order' => 5
        ]);

        DB::table('menus')->insert([
            'name' => 'Promo',
            'menu_type_id' => 3,
            'navigation_to' => '/promo/',
            'icon_url' => 'fa-tags',
            'order' => 6
        ]);

        // hide
        DB::table('menus')->insert([
            'name' => 'Tipe Promo',
            'menu_type_id' => 3,
            'navigation_to' => '/promo-type/',
            'icon_url' => 'fa-tag',
            'order' => 7
        ]);
        // end hide

        DB::table('menus')->insert([
            'name' => 'Kupon',
            'menu_type_id' => 3,
            'navigation_to' => '/coupon/',
            'icon_url' => 'fa-percent',
            'order' => 8
        ]);

        DB::table('menus')->insert([
            'name' => 'Kendaraan',
            'menu_type_id' => 3,
            'navigation_to' => '/vehicle/',
            'icon_url' => 'fa-truck',
            'order' => 9
        ]);

        // hide
        DB::table('menus')->insert([
            'name' => 'Tipe Kendaraan',
            'menu_type_id' => 3,
            'navigation_to' => '/vehicle-type/',
            'icon_url' => 'fa-truck',
            'order' => 10
        ]);

        DB::table('menus')->insert([
            'name' => 'Tipe Pelanggan',
            'menu_type_id' => 3,
            'navigation_to' => '/customer-type/',
            'icon_url' => 'fa-users',
            'order' => 11 
        ]);
        
        DB::table('menus')->insert([
            'name' => 'Kategori Produk',
            'menu_type_id' => 3,
            'navigation_to' => '/product-category/',
            'icon_url' => 'fa-clipboard-list',
            'order' => 12
        ]);
        // End hide
        
        DB::table('menus')->insert([
            'name' => 'Jenis Penjualan',
            'menu_type_id' => 3,
            'navigation_to' => '/selling-type/',
            'icon_url' => 'fa-ticket-alt',
            'order' => 13
        ]);

        DB::table('menus')->insert([
            'name' => 'Meja',
            'menu_type_id' => 3,
            'navigation_to' => '/table/',
            'icon_url' => 'fa-chair',
            'order' => 14
        ]);

        DB::table('menus')->insert([
            'name' => 'Bank',
            'menu_type_id' => 3,
            'navigation_to' => '/bank/',
            'icon_url' => 'fa-credit-card',
            'order' => 15
        ]);

        DB::table('menus')->insert([
            'name' => 'Satuan Ukur',
            'menu_type_id' => 3,
            'navigation_to' => '/unit-of-measurement/',
            'icon_url' => 'fa-balance-scale',
            'order' => 16
        ]);

        // =============== Menu Laporan =====================
        DB::table('menus')->insert([
            'name' => 'Laporan Penjualan',
            'menu_type_id' => 4,
            'navigation_to' => '/reporting/selling-report.php',
            'icon_url' => 'fa-file-pdf',
            'order' => 1
        ]);

        DB::table('menus')->insert([
            'name' => 'Laporan Pengeluaran',
            'menu_type_id' => 4,
            'navigation_to' => '/reporting/expense-report.php',
            'icon_url' => 'fa-file-pdf',
            'order' => 2
        ]);

        DB::table('menus')->insert([
            'name' => 'Laporan Laba Rugi',
            'menu_type_id' => 4,
            'navigation_to' => '/reporting/profit-defisit-report.php',
            'icon_url' => 'fa-file-pdf',
            'order' => 3
        ]);

        DB::table('menus')->insert([
            'name' => 'Laporan Bahan Baku',
            'menu_type_id' => 4,
            'navigation_to' => '/reporting/product-material-report.php',
            'icon_url' => 'fa-file-pdf',
            'order' => 4
        ]);

        DB::table('menus')->insert([
            'name' => 'Laporan Rekapitulasi Absen',
            'menu_type_id' => 4,
            'navigation_to' => '/reporting/absence-report.php',
            'icon_url' => 'fa-file-pdf',
            'order' => 5
        ]);

         // =============== Vendor Setting ===================
         DB::table('menus')->insert([
            'name' => 'Info Outlet',
            'menu_type_id' => 5,
            'navigation_to' => '/outlet/',
            'icon_url' => 'fa-store',
            'order' => 1
        ]);
        
        DB::table('menus')->insert([
            'name' => 'Profile Akun',
            'menu_type_id' => 5,
            'navigation_to' => '/profile-management/',
            'icon_url' => 'fa-user-tie',
            'order' => 2
        ]);

        DB::table('menus')->insert([
            'name' => 'Metode Pembayaran',
            'menu_type_id' => 5,
            'navigation_to' => '/payment-method/',
            'icon_url' => 'fa-money-bill-wave',
            'order' => 3
        ]);

        DB::table('menus')->insert([
            'name' => 'Bank',
            'menu_type_id' => 5,
            'navigation_to' => '/bank/',
            'icon_url' => 'fa-credit-card',
            'order' => 4
        ]);

        DB::table('menus')->insert([
            'name' => 'Satuan Ukur',
            'menu_type_id' => 5,
            'navigation_to' => '/unit-of-measurement/',
            'icon_url' => 'fa-balance-scale',
            'order' => 5
        ]);


        // Menu Tambahan Vendor
        DB::table('menus')->insert([
            'name' => 'Paket Langganan',
            'menu_type_id' => 1,
            'navigation_to' => '/subscription-package/',
            'icon_url' => 'fa-tags',
            'order' => 5
        ]);


        // Menu Tambahan Pengaturan
        DB::table('menus')->insert([
            'name' => 'Berlangganan',
            'menu_type_id' => 3,
            'navigation_to' => '/subscription-bill/',
            'icon_url' => 'fa-handshake',
            'order' => 2
        ]);

        DB::table('menus')->insert([
            'name' => 'Pengeluaran',
            'menu_type_id' => 2,
            'navigation_to' => '/expense/',
            'icon_url' => 'fa-receipt',
            'order' => 11
        ]);

        DB::table('menus')->insert([
            'name' => 'Penggajian',
            'menu_type_id' => 2,
            'navigation_to' => '/payroll/',
            'icon_url' => 'fa-money-check-alt',
            'order' => 12
        ]);

        DB::table('menus')->insert([
            'name' => 'Billing',
            'menu_type_id' => 3,
            'navigation_to' => '/billing/',
            'icon_url' => 'fa-receipt',
            'order' => 3
        ]);

    }
}