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

        //================ Vendor Menu ======================
        DB::table('menus')->insert([
            'name' => 'Billing / Tagihan',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 1,
            'navigation_to' => '/cashier/',
            'icon_url' => 'fa-cash-register',
            'order' => 1
        ]);

        DB::table('menus')->insert([
            'name' => 'Pesan',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 1,
            'navigation_to' => '/cashier/',
            'icon_url' => 'fa-cash-register',
            'order' => 2
        ]);

        DB::table('menus')->insert([
            'name' => 'Suspend Outlet',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 1,
            'navigation_to' => '/cashier/',
            'icon_url' => 'fa-cash-register',
            'order' => 3
        ]);

        DB::table('menus')->insert([
            'name' => 'Login Image',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 1,
            'navigation_to' => '/cashier/',
            'icon_url' => 'fa-cash-register',
            'order' => 4
        ]);

        //================ Inside Menu ======================
        DB::table('menus')->insert([
            'name' => 'Kasir',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 2,
            'navigation_to' => '/cashier/',
            'icon_url' => 'fa-cash-register',
            'order' => 1
        ]);

        DB::table('menus')->insert([
            'name' => 'Pelanggan',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 2,
            'navigation_to' => '/customer/',
            'icon_url' => 'fa-users',
            'order' => 2
        ]);

        DB::table('menus')->insert([
            'name' => 'Produk',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 2,
            'navigation_to' => '/product/',
            'icon_url' => 'fa-shopping-basket',
            'order' => 3
        ]);

        DB::table('menus')->insert([
            'name' => 'Pembelian',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 2,
            'navigation_to' => '/po/',
            'icon_url' => 'fa-box',
            'order' => 4
        ]);

        DB::table('menus')->insert([
            'name' => 'Penjualan Non Utama',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 2,
            'navigation_to' => '/other-transaction/',
            'icon_url' => 'fa-shopping-cart',
            'order' => 5
        ]);

        DB::table('menus')->insert([
            'name' => 'Kas Kasir',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 2,
            'navigation_to' => '/cashflow/',
            'icon_url' => 'fa-money-bill-wave',
            'order' => 6
        ]);

        DB::table('menus')->insert([
            'name' => 'Stok Inventori',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 2,
            'navigation_to' => '/inventory/',
            'icon_url' => 'fa-boxes',
            'order' => 7
        ]);

        DB::table('menus')->insert([
            'name' => 'Material Produk',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 2,
            'navigation_to' => '/product-material/',
            'icon_url' => 'fa-archive',
            'order' => 8
        ]);

        DB::table('menus')->insert([
            'name' => 'Absensi',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 2,
            'navigation_to' => '/absence/',
            'icon_url' => 'fa-user-check',
            'order' => 9
        ]);

        DB::table('menus')->insert([
            'name' => 'Laporan',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 2,
            'navigation_to' => '/reporting/',
            'icon_url' => 'fa-file-pdf',
            'order' => 10
        ]);

        DB::table('menus')->insert([
            'name' => 'Pesan',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 2,
            'navigation_to' => '/message/',
            'icon_url' => 'fa-envelope',
            'order' => 11
        ]);

        DB::table('menus')->insert([
            'name' => 'Pengaturan',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 2,
            'navigation_to' => '/outlet/',
            'icon_url' => 'fa-cog',
            'order' => 12
        ]);


        //===================== Inside Setting ===========================
        DB::table('menus')->insert([
            'name' => 'Info Outlet',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 3,
            'navigation_to' => '/outlet/',
            'icon_url' => 'fa-store',
            'order' => 1
        ]);

        DB::table('menus')->insert([
            'name' => 'Daftar Pengguna',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 3,
            'navigation_to' => '/user-management/',
            'icon_url' => 'fa-users',
            'order' => 2
        ]);

        DB::table('menus')->insert([
            'name' => 'Profile Akun',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 3,
            'navigation_to' => '/profile-management/',
            'icon_url' => 'fa-user-tie',
            'order' => 3
        ]);

        DB::table('menus')->insert([
            'name' => 'Struk dan Biaya',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 3,
            'navigation_to' => '/struct/',
            'icon_url' => 'fa-file-invoice',
            'order' => 3
        ]);

        DB::table('menus')->insert([
            'name' => 'Printer',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 3,
            'navigation_to' => '/#',
            'icon_url' => 'fa-print',
            'order' => 4
        ]);

        DB::table('menus')->insert([
            'name' => 'Metode Pembayaran',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 3,
            'navigation_to' => '/payment-method/',
            'icon_url' => 'fa-credit-card',
            'order' => 5
        ]);

        DB::table('menus')->insert([
            'name' => 'Promo',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 3,
            'navigation_to' => '/promo/',
            'icon_url' => 'fa-tags',
            'order' => 6
        ]);

        // DB::table('menus')->insert([
        //     'name' => 'Tipe Promo',
        //     'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
        //     'menu_type_id' => 3,
        //     'navigation_to' => '/promo-type/',
        //     'icon_url' => 'fa-tag',
        //     'order' => 7
        // ]);

        DB::table('menus')->insert([
            'name' => 'Kupon',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 3,
            'navigation_to' => '/coupon/',
            'icon_url' => 'fa-percent',
            'order' => 8
        ]);

        DB::table('menus')->insert([
            'name' => 'Kendaraan',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 3,
            'navigation_to' => '/vehicle/',
            'icon_url' => 'fa-truck',
            'order' => 9
        ]);

        // DB::table('menus')->insert([
        //     'name' => 'Tipe Kendaraan',
        //     'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
        //     'menu_type_id' => 3,
        //     'navigation_to' => '/vehicle-type/',
        //     'icon_url' => 'fa-truck',
        //     'order' => 10
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Tipe Pelanggan',
        //     'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
        //     'menu_type_id' => 3,
        //     'navigation_to' => '/customer-type/',
        //     'icon_url' => 'fa-users',
        //     'order' => 11 
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Kategori Produk',
        //     'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
        //     'menu_type_id' => 3,
        //     'navigation_to' => '/product-category/',
        //     'icon_url' => 'fa-clipboard-list',
        //     'order' => 12
        // ]);

        DB::table('menus')->insert([
            'name' => 'Jenis Penjualan',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 3,
            'navigation_to' => '/selling-type/',
            'icon_url' => 'fa-ticket-alt',
            'order' => 13
        ]);

        DB::table('menus')->insert([
            'name' => 'Meja',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 3,
            'navigation_to' => '/meja/',
            'icon_url' => 'fa-chair',
            'order' => 14
        ]);

        DB::table('menus')->insert([
            'name' => 'Lainnya',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 3,
            'navigation_to' => '/#',
            'icon_url' => 'fa-th-list',
            'order' => 15
        ]);


        // =============== Menu Laporan =====================
        DB::table('menus')->insert([
            'name' => 'Laporan Penjualan',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 4,
            'navigation_to' => 'http://localhost/kasair-app/report/selling-report.php',
            'icon_url' => 'fa-file-pdf',
            'order' => 1
        ]);

        DB::table('menus')->insert([
            'name' => 'Laporan Pengeluaran',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 4,
            'navigation_to' => 'http://localhost/kasair-app/#',
            'icon_url' => 'fa-file-pdf',
            'order' => 2
        ]);

        DB::table('menus')->insert([
            'name' => 'Laporan Laba & Rugi',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 4,
            'navigation_to' => 'http://localhost/kasair-app/#',
            'icon_url' => 'fa-file-pdf',
            'order' => 3
        ]);

        DB::table('menus')->insert([
            'name' => 'Laporan Pemakaian Kas Kasir',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 4,
            'navigation_to' => 'http://localhost/kasair-app/#',
            'icon_url' => 'fa-file-pdf',
            'order' => 4
        ]);

        DB::table('menus')->insert([
            'name' => 'Laporan Rekapitulasi Absen',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 4,
            'navigation_to' => 'http://localhost/kasair-app/#',
            'icon_url' => 'fa-file-pdf',
            'order' => 5
        ]);

        // Menu Pesan
        DB::table('menus')->insert([
            'name' => 'Outlet',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 5,
            'navigation_to' => '',
            'icon_url' => 'fa-users',
            'order' => 1
        ]);

        DB::table('menus')->insert([
            'name' => 'Kasair Support',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 5,
            'navigation_to' => '',
            'icon_url' => 'fa-phone',
            'order' => 2
        ]);

        //================== Menu Table ====================
        DB::table('menus')->insert([
            'name' => 'Gabung Meja',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 6,
            'navigation_to' => '',
            'icon_url' => 'fa-couch',
            'order' => 1
        ]);

        DB::table('menus')->insert([
            'name' => 'Pisah Meja',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 6,
            'navigation_to' => '',
            'icon_url' => 'fa-object-ungroup',
            'order' => 2
        ]);

        DB::table('menus')->insert([
            'name' => 'Pindah Meja',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 6,
            'navigation_to' => '',
            'icon_url' => 'fa-expand-arrows-alt',
            'order' => 3
        ]);

        DB::table('menus')->insert([
            'name' => 'Reset',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'menu_type_id' => 6,
            'navigation_to' => '',
            'icon_url' => 'fa-redo',
            'order' => 4
        ]);

    }
}