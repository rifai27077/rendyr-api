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

        //================ Inside Menu ======================
        DB::table('menus')->insert([
            'name' => 'Kasir',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'is_master' => 0,
            'navigation_to' => 'http://localhost/kasair-app/cashier/',
            'icon_url' => 'fa-cash-register',
            'order' => 1
        ]);

        DB::table('menus')->insert([
            'name' => 'Pelanggan',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'is_master' => 0,
            'navigation_to' => 'http://localhost/kasair-app/customer/',
            'icon_url' => 'fa-users',
            'order' => 2
        ]);

        DB::table('menus')->insert([
            'name' => 'Produk',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'is_master' => 0,
            'navigation_to' => 'http://localhost/kasair-app/product/',
            'icon_url' => 'fa-shopping-basket',
            'order' => 3
        ]);

        DB::table('menus')->insert([
            'name' => 'Pembelian',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'is_master' => 0,
            'navigation_to' => 'http://localhost/kasair-app/po/',
            'icon_url' => 'fa-box',
            'order' => 4
        ]);

        DB::table('menus')->insert([
            'name' => 'Penjualan Lain',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'is_master' => 0,
            'navigation_to' => 'http://localhost/kasair-app/#',
            'icon_url' => 'fa-shopping-cart',
            'order' => 5
        ]);

        DB::table('menus')->insert([
            'name' => 'Kas Kasir',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'is_master' => 0,
            'navigation_to' => 'http://localhost/kasair-app/#',
            'icon_url' => 'fa-money-bill-wave',
            'order' => 6
        ]);

        DB::table('menus')->insert([
            'name' => 'Stok Inventori',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'is_master' => 0,
            'navigation_to' => 'http://localhost/kasair-app/inventory/',
            'icon_url' => 'fa-boxes',
            'order' => 7
        ]);

        DB::table('menus')->insert([
            'name' => 'Absensi',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'is_master' => 0,
            'navigation_to' => 'http://localhost/kasair-app/#',
            'icon_url' => 'fa-user-check',
            'order' => 8
        ]);

        DB::table('menus')->insert([
            'name' => 'Laporan',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'is_master' => 0,
            'navigation_to' => 'http://localhost/kasair-app/#',
            'icon_url' => 'fa-user-check',
            'order' => 8
        ]);

        DB::table('menus')->insert([
            'name' => 'Pengaturan',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'is_master' => 0,
            'navigation_to' => 'http://localhost/kasair-app/payment-method',
            'icon_url' => 'fa-cog',
            'order' => 9
        ]);


        //===================== Inside Setting ===========================
        DB::table('menus')->insert([
            'name' => 'Info Outlet',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'is_master' => 1,
            'navigation_to' => 'http://localhost/kasair-app/#',
            'icon_url' => 'fa-store',
            'order' => 1
        ]);

        DB::table('menus')->insert([
            'name' => 'Daftar Pengguna',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'is_master' => 1,
            'navigation_to' => 'http://localhost/kasair-app/#',
            'icon_url' => 'fa-users',
            'order' => 2
        ]);

        DB::table('menus')->insert([
            'name' => 'Struk dan Biaya',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'is_master' => 1,
            'navigation_to' => 'http://localhost/kasair-app/#',
            'icon_url' => 'fa-file-invoice',
            'order' => 3
        ]);

        DB::table('menus')->insert([
            'name' => 'Printer',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'is_master' => 1,
            'navigation_to' => 'http://localhost/kasair-app/#',
            'icon_url' => 'fa-print',
            'order' => 4
        ]);

        DB::table('menus')->insert([
            'name' => 'Metode Pembayaran',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'is_master' => 1,
            'navigation_to' => 'http://localhost/kasair-app/payment-method/',
            'icon_url' => 'fa-credit-card',
            'order' => 5
        ]);

        DB::table('menus')->insert([
            'name' => 'Promo',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'is_master' => 1,
            'navigation_to' => 'http://localhost/kasair-app/promo/',
            'icon_url' => 'fa-tags',
            'order' => 6
        ]);

        // DB::table('menus')->insert([
        //     'name' => 'Tipe Promo',
        //     'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
        //     'is_master' => 1,
        //     'navigation_to' => 'http://localhost/kasair-app/promo-type/',
        //     'icon_url' => 'fa-tag',
        //     'order' => 7
        // ]);

        DB::table('menus')->insert([
            'name' => 'Kupon',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'is_master' => 1,
            'navigation_to' => 'http://localhost/kasair-app/coupon/',
            'icon_url' => 'fa-percent',
            'order' => 8
        ]);

        DB::table('menus')->insert([
            'name' => 'Kendaraan',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'is_master' => 1,
            'navigation_to' => 'http://localhost/kasair-app/vehicle/',
            'icon_url' => 'fa-truck',
            'order' => 9
        ]);

        // DB::table('menus')->insert([
        //     'name' => 'Tipe Kendaraan',
        //     'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
        //     'is_master' => 1,
        //     'navigation_to' => 'http://localhost/kasair-app/vehicle-type/',
        //     'icon_url' => 'fa-truck',
        //     'order' => 10
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Tipe Pelanggan',
        //     'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
        //     'is_master' => 1,
        //     'navigation_to' => 'http://localhost/kasair-app/customer-type/',
        //     'icon_url' => 'fa-users',
        //     'order' => 11 
        // ]);

        // DB::table('menus')->insert([
        //     'name' => 'Kategori Produk',
        //     'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
        //     'is_master' => 1,
        //     'navigation_to' => 'http://localhost/kasair-app/product-category/',
        //     'icon_url' => 'fa-clipboard-list',
        //     'order' => 12
        // ]);
        
        DB::table('menus')->insert([
            'name' => 'Jenis Penjualan',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'is_master' => 1,
            'navigation_to' => 'http://localhost/kasair-app/selling-type/',
            'icon_url' => 'fa-ticket-alt',
            'order' => 13
        ]);

        DB::table('menus')->insert([
            'name' => 'Lainnya',
            'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
            'is_master' => 1,
            'navigation_to' => 'http://localhost/kasair-app/#',
            'icon_url' => 'fa-th-list',
            'order' => 13
        ]);


        

        //================= Data Master For Backup =========================
        // DB::table('menus')->insert([
        //     'name' => 'Master Tipe Pelanggan',
        //     'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
        //     'is_master' => 1,
        //     'navigation_to' => 'http://localhost/kasair-app/customer-type/',
        //     'icon_url' => 'fa-users',
        //     'order' => 
        // ]);
        // DB::table('menus')->insert([
        //     'name' => 'Master Produk',
        //     'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
        //     'is_master' => 1,
        //     'navigation_to' => 'http://localhost/kasair-app/product/',
        //     'icon_url' => 'fa-shopping-basket',
        //     'order' => 
        // ]);
        // DB::table('menus')->insert([
        //     'name' => 'Master Kategori',
        //     'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
        //     'is_master' => 1,
        //     'navigation_to' => 'http://localhost/kasair-app/product-category/',
        //     'icon_url' => 'fa-clipboard-list',
        //     'order' =>
        // ]);
        // DB::table('menus')->insert([
        //     'name' => 'Master Promo',
        //     'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
        //     'is_master' => 1,
        //     'navigation_to' => 'http://localhost/kasair-app/promo/',
        //     'icon_url' => 'fa-tags',
        //     'order' =>
        // ]);
        // DB::table('menus')->insert([
        //     'name' => 'Master Tipe Promo',
        //     'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
        //     'is_master' => 1,
        //     'navigation_to' => 'http://localhost/kasair-app/promo-type/',
        //     'icon_url' => 'fa-tag',
        //     'order' =>
        // ]);
        // DB::table('menus')->insert([
        //     'name' => 'Master Kupon',
        //     'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
        //     'is_master' => 1,
        //     'navigation_to' => 'http://localhost/kasair-app/coupon/',
        //     'icon_url' => 'fa-percent',
        //     'order' =>
        // ]);
        // DB::table('menus')->insert([
        //     'name' => 'Master Kendaraan',
        //     'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
        //     'is_master' => 1,
        //     'navigation_to' => 'http://localhost/kasair-app/vehicle/',
        //     'icon_url' => 'fa-truck',
        //     'order' =>
        // ]);
        // DB::table('menus')->insert([
        //     'name' => 'Master Tipe Kendaraan',
        //     'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
        //     'is_master' => 1,
        //     'navigation_to' => 'http://localhost/kasair-app/vehicle-type/',
        //     'icon_url' => 'fa-truck',
        //     'order' =>
        // ]);
        // DB::table('menus')->insert([
        //     'name' => 'Master Tipe Pembayaran',
        //     'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
        //     'is_master' => 1,
        //     'navigation_to' => 'http://localhost/kasair-app/Payment-type/',
        //     'icon_url' => 'fa-credit-card',
        //     'order' =>
        // ]);
        // DB::table('menus')->insert([
        //     'name' => 'Master Metode Pembayaran',
        //     'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
        //     'is_master' => 1,
        //     'navigation_to' => 'http://localhost/kasair-app/payment-method/',
        //     'icon_url' => 'fa-credit-card',
        //     'order' =>
        // ]);
        // DB::table('menus')->insert([
        //     'name' => 'Master Pre Order',
        //     'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Illum iste earum commodi itaque, nemo ipsa aut optio iusto eum, quasi laboriosam velit porro nihil accusantium deserunt, saepe officiis quo rerum!',
        //     'is_master' => 1,
        //     'navigation_to' => 'http://localhost/kasair-app/po/',
        //     'icon_url' => 'fa-box',
        //     'order' =>

        // ]);
            
    }
}
