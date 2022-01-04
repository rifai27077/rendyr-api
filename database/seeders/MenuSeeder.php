<?php

namespace Database\Seeders;

use App\Helpers\Constant;
use App\Models\Menu;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{

    // old seeder
    // public function run()
    // {
    //     // Truncate Table
    //     Menu::truncate();

    //     // Seed Table
    //     DB::table('menus')->insert([
    //         'name' => 'Dashboard',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/dashboard/',
    //         'icon_url' => 'fa-tachometer-alt',
    //         'android_icon' => '@drawable/ic_tachometer',
    //         'order' => 1
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Kasir',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/cashier/',
    //         'icon_url' => 'fa-cash-register',
    //         'android_icon' => '@drawable/ic_cash_register_solid',
    //         'order' => 2
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Penjualan Lain',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/other-transaction/',
    //         'icon_url' => 'fa-shopping-cart',
    //         'android_icon' => '@drawable/ic_cash_register_solid',
    //         'order' => 3
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Pelanggan',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/customer/',
    //         'icon_url' => 'fa-users',
    //         'android_icon' => '@drawable/ic_users_solid',
    //         'order' => 3
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Pesan',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/message/',
    //         'icon_url' => 'fa-envelope',
    //         'android_icon' => '',
    //         'order' => 6
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Produk',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/product/',
    //         'icon_url' => 'fa-shopping-basket',
    //         'android_icon' => '@drawable/ic_shopping_basket_solid',
    //         'order' => 11
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Bahan Baku',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/product-material/',
    //         'icon_url' => 'fa-archive',
    //         'android_icon' => '@drawable/ic_archive_solid',
    //         'order' => 17
    //     ]);

    //     // DB::table('menus')->insert([
    //     //     'name' => 'Stok Bahan Baku',
    //     //     'menu_type_id' => 2,
    //     //     'navigation_to' => '/inventory/',
    //     //     'icon_url' => 'fa-boxes',
    //     //     'order' => 16
    //     // ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Promo',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/promo/',
    //         'icon_url' => 'fa-tags',
    //         'android_icon' => '@drawable/ic_tags_solid',
    //         'order' => 4
    //     ]);

    //     // hide
    //     DB::table('menus')->insert([
    //         'name' => 'Atur Tipe Promo',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/promo-type/',
    //         'icon_url' => 'fa-tag',
    //         'android_icon' => '@drawable/ic_tag_solid',
    //         'order' => 44
    //     ]);
    //     // end hide

    //     DB::table('menus')->insert([
    //         'name' => 'Kupon',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/coupon/',
    //         'icon_url' => 'fa-percent',
    //         'android_icon' => '@drawable/ic_percent_solid',
    //         'order' => 5
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Kas Kecil',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/cashflow/',
    //         'icon_url' => 'fa-money-bill-wave',
    //         'android_icon' => '@drawable/ic_money_bill_wave_solid',
    //         'order' => 27
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Riwayat Stok Bahan Baku',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/po/',
    //         'icon_url' => 'fa-box',
    //         'android_icon' => '@drawable/ic_box_solid',
    //         'order' => 19
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Pengeluaran',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/expense/',
    //         'icon_url' => 'fa-receipt',
    //         'android_icon' => '@drawable/ic_receipt_solid',
    //         'order' => 28
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Penggajian',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/payroll/',
    //         'icon_url' => 'fa-money-check-alt',
    //         'android_icon' => '@drawable/ic_money_check_alt_solid',
    //         'order' => 29
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Absensi Karyawan',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/absence/',
    //         'icon_url' => 'fa-user-check',
    //         'android_icon' => '@drawable/ic_user_check_solid',
    //         'order' => 8
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Laporan Penjualan',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/reporting/selling-report-variance.php',
    //         'icon_url' => 'fa-file',
    //         'android_icon' => '@drawable/ic_file_solid',
    //         'order' => 32
    //     ]);

    //     // DB::table('menus')->insert([
    //     //     'name' => 'Laporan Penjualan',
    //     //     'menu_type_id' => 2,
    //     //     'navigation_to' => '/reporting/selling-report.php',
    //     //     'icon_url' => 'fa-file',
    //     //     'order' => 17
    //     // ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Laporan COGS',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/reporting/cogs-report.php',
    //         'icon_url' => 'fa-file',
    //         'android_icon' => '@drawable/ic_file_solid',
    //         'order' => 33
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Laporan Pengeluaran',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/reporting/expense-report.php',
    //         'icon_url' => 'fa-file',
    //         'android_icon' => '@drawable/ic_file_solid',
    //         'order' => 33
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Laporan Laba Rugi Operasional',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/reporting/profit-defisit-report.php',
    //         'icon_url' => 'fa-file',
    //         'android_icon' => '@drawable/ic_file_solid',
    //         'order' => 35
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Laporan Bahan Baku',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/reporting/product-material-report.php',
    //         'icon_url' => 'fa-file',
    //         'android_icon' => '@drawable/ic_file_solid',
    //         'order' => 34
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Laporan Absensi Karyawan',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/reporting/absence-report.php',
    //         'icon_url' => 'fa-file',
    //         'android_icon' => '@drawable/ic_file_solid',
    //         'order' => 36
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Info Outlet',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/outlet/',
    //         'icon_url' => 'fa-store',
    //         'android_icon' => '@drawable/ic_store_solid',
    //         'order' => 37
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Berlangganan Kasair',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/subscription-bill/',
    //         'icon_url' => 'fa-handshake',
    //         'android_icon' => '@drawable/ic_handshake_solid',
    //         'order' => 39
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Tagihan Berlangganan',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/billing/',
    //         'icon_url' => 'fa-receipt',
    //         'android_icon' => '@drawable/ic_receipt_solid',
    //         'order' => 40
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Daftar Karyawan',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/user-management/',
    //         'icon_url' => 'fa-users',
    //         'android_icon' => '@drawable/ic_users_solid',
    //         'order' => 38
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Atur Struk',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/struct/',
    //         'icon_url' => 'fa-file-invoice',
    //         'android_icon' => '@drawable/ic_file_invoice_solid',
    //         'order' => 42
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Atur Meja',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/table/',
    //         'icon_url' => 'fa-chair',
    //         'android_icon' => '@drawable/ic_chair_solid',
    //         'order' => 41
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Satuan Ukur',
    //         'menu_type_id' => 1,
    //         'navigation_to' => '/unit-of-measurement/',
    //         'icon_url' => 'fa-balance-scale',
    //         'android_icon' => '@drawable/ic_balance_scale_solid',
    //         'order' => 28
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Bank',
    //         'menu_type_id' => 1,
    //         'navigation_to' => '/bank/',
    //         'icon_url' => 'fa-credit-card',
    //         'android_icon' => '',
    //         'order' => 29
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Jenis Penjualan',
    //         'menu_type_id' => 1,
    //         'navigation_to' => '/selling-type/',
    //         'icon_url' => 'fa-ticket-alt',
    //         'android_icon' => '',
    //         'order' => 30
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Kategori Produk',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/product-category/',
    //         'icon_url' => 'fa-clipboard-list',
    //         'android_icon' => '@drawable/ic_clipboard_list_solid',
    //         'order' => 13
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Atur Kendaraan',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/vehicle/',
    //         'icon_url' => 'fa-truck',
    //         'android_icon' => '@drawable/ic_truck_solid',
    //         'order' => 46
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Tipe Kendaraan',
    //         'menu_type_id' => 1,
    //         'navigation_to' => '/vehicle-type/',
    //         'icon_url' => 'fa-truck',
    //         'android_icon' => '',
    //         'order' => 33
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Kategori Pelanggan',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/customer-type/',
    //         'icon_url' => 'fa-users',
    //         'android_icon' => '@drawable/ic_users_solid',
    //         'order' => 3
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Metode Pembayaran',
    //         'menu_type_id' => 1,
    //         'navigation_to' => '/payment-method/',
    //         'icon_url' => 'fa-money-bill-wave',
    //         'android_icon' => '',
    //         'order' => 35
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Profil Akun',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/profile-management/',
    //         'icon_url' => 'fa-user-tie',
    //         'android_icon' => '@drawable/ic_user_tie_solid',
    //         'order' => 48
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Helpdesk',
    //         'menu_type_id' => 2,
    //         'navigation_to' => 'https://api.whatsapp.com/send/?phone=6281211311926',
    //         'icon_url' => 'fab fa-whatsapp text-success',
    //         'android_icon' => '@drawable/ic_whatsapp_brands',
    //         'order' => 49
    //     ]);

    //     // vendor menu

    //     DB::table('menus')->insert([
    //         'name' => 'Billing Outlet',
    //         'menu_type_id' => 1,
    //         'navigation_to' => '/manage-billing/',
    //         'icon_url' => 'fa-file-invoice-dollar',
    //         'order' => 1
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Pesan',
    //         'menu_type_id' => 1,
    //         'navigation_to' => '/message-vendor/',
    //         'icon_url' => 'fa-envelope',
    //         'order' => 3
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Manage Outlet',
    //         'menu_type_id' => 1,
    //         'navigation_to' => '/manage-outlet/',
    //         'icon_url' => 'fa-store-alt',
    //         'order' => 2
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Login Image',
    //         'menu_type_id' => 1,
    //         'navigation_to' => '/splash-screen-image/',
    //         'icon_url' => 'fa-file-image',
    //         'order' => 4
    //     ]);
    //     // ============== setting vendor ================
    //     DB::table('menus')->insert([
    //         'name' => 'Info Outlet',
    //         'menu_type_id' => 1,
    //         'navigation_to' => '/outlet/',
    //         'icon_url' => 'fa-store',
    //         'order' => 5
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Profil Akun',
    //         'menu_type_id' => 1,
    //         'navigation_to' => '/profile-management/',
    //         'icon_url' => 'fa-user-tie',
    //         'order' => 6
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Bank',
    //         'menu_type_id' => 1,
    //         'navigation_to' => '/bank/',
    //         'icon_url' => 'fa-credit-card',
    //         'order' => 7
    //     ]);

    //     // ============== Bisnis Buka Tutup Outlet ================
    //     DB::table('menus')->insert([
    //         'name' => 'Buka & Tutup Outlet',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/open-close-outlet/',
    //         'icon_url' => 'fa-store',
    //         'android_icon' => '@drawable/ic_store_solid',
    //         'order' => 10
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Daftar Pengiriman',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/delivery-list/',
    //         'icon_url' => 'fa-shipping-fast',
    //         'android_icon' => '@drawable/ic_shipping_fast_solid',
    //         'order' => 6
    //     ]);

    //     // Master Supplier
    //     DB::table('menus')->insert([
    //         // 'name' => 'Supplier',
    //         // 'menu_type_id' => 2,
    //         // 'navigation_to' => '/supplier/',
    //         // 'icon_url' => 'fa-people-carry',
    //         // 'order' => 16
    //         'name' => 'Riwayat Pengeluaran Stok Produk',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/sale-order-material/',
    //         'icon_url' => 'fa-clipboard-list',
    //         'android_icon' => '@drawable/ic_clipboard_list_solid',
    //         'order' => 16
    //     ]);

    //     // Master Membership
    //     DB::table('menus')->insert([
    //         'name' => 'Daftar Keanggotaan',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/membership/',
    //         'icon_url' => 'fa-id-card-alt',
    //         'android_icon' => '@drawable/ic_id_card_alt_solid',
    //         'order' => 22
    //     ]);

    //     // Order Status
    //     DB::table('menus')->insert([
    //         'name' => 'Daftar Pesanan produksi',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/product-status/',
    //         'icon_url' => 'fa-tasks',
    //         'android_icon' => '@drawable/ic_tasks_solid',
    //         'order' => 25
    //     ]);

    //     // Order Status
    //     DB::table('menus')->insert([
    //         'name' => 'Atur Tujuan Print',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/split-printer/',
    //         'icon_url' => 'fa-print',
    //         'android_icon' => '@drawable/ic_baseline_print_24',
    //         'order' => 26
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Varian Produk',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/product-variance/',
    //         'icon_url' => 'fa-shopping-basket',
    //         'android_icon' => '@drawable/ic_shopping_basket_solid',
    //         'order' => 12
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Riwayat Bahan Baku',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/sale-order/',
    //         'icon_url' => 'fa-box-tissue',
    //         'android_icon' => '@drawable/ic_box_tissue_solid',
    //         'order' => 20
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Laporan Penjualan',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/reporting/selling-report-variance.php',
    //         'android_icon' => '@drawable/ic_file_solid',
    //         'icon_url' => 'fa-file',
    //         'order' => 9
    //     ]);

    //     // DB::table('menus')->insert([
    //     //     'name' => 'Laporan Pengeluaran',
    //     //     'menu_type_id' => 2,
    //     //     'navigation_to' => '/reporting/expense-report.php',
    //     //     'icon_url' => 'fa-file',
    //     //     'order' => 11
    //     // ]);

    //     // Master Referal Code
    //     DB::table('menus')->insert([
    //         'name' => 'Kode Referal Pemasaran',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/referal-code/',
    //         'icon_url' => 'fa-ad',
    //         'android_icon' => '@drawable/ic_ad_solid',
    //         'order' => 24
    //     ]);

    //     // Master Marketing Partner
    //     DB::table('menus')->insert([
    //         'name' => 'Mitra Pemasaran',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/marketing-partner/',
    //         'icon_url' => 'fa-handshake',
    //         'android_icon' => '@drawable/ic_handshake_solid',
    //         'order' => 23
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Stok Produk',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/product-stock/',
    //         'icon_url' => 'fa-boxes',
    //         'android_icon' => '@drawable/ic_boxes_solid',
    //         'order' => 14
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Riwayat Stok Produk',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/purchase-order-material/',
    //         'icon_url' => 'fa-clipboard-list',
    //         'android_icon' => '@drawable/ic_clipboard_list_solid',
    //         'order' => 15
    //     ]);

    //     DB::table('menus')->insert([
    //         // 'name' => 'Riwayat Pengeluaran Stok Produk',
    //         // 'menu_type_id' => 2,
    //         // 'navigation_to' => '/sale-order-material/',
    //         // 'icon_url' => 'fa-clipboard-list',
    //         // 'order' => 16
    //         'name' => 'Supplier',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/supplier/',
    //         'icon_url' => 'fa-people-carry',
    //         'android_icon' => '@drawable/ic_people_carry_solid',
    //         'order' => 16
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Resep',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/product-recipe/',
    //         'icon_url' => 'fa-clipboard-list',
    //         'android_icon' => '@drawable/ic_clipboard_list_solid',
    //         'order' => 18
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Kas Kecil',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/cashflow/',
    //         'icon_url' => 'fa-money-bill-wave',
    //         'android_icon' => '@drawable/ic_money_bill_wave_solid',
    //         'order' => 7
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Website Self Service',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/form-template/',
    //         'icon_url' => 'fa-pager',
    //         'android_icon' => '@drawable/ic_pager_solid',
    //         'order' => 30
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Cetak QR Code',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/print-qrcode/',
    //         'icon_url' => 'fa-qrcode',
    //         'android_icon' => '@drawable/ic_qrcode_solid',
    //         'order' => 31
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Atur Printer',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/printer-setting/',
    //         'icon_url' => 'fa-print',
    //         'android_icon' => '@drawable/ic_baseline_print_24',
    //         'order' => 43
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Atur Pin Outlet',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/outlet-pin/',
    //         'icon_url' => 'fa-lock',
    //         'android_icon' => '@drawable/ic_lock_solid',
    //         'order' => 45
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Atur Fitur Outlet',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/outlet-features/',
    //         'icon_url' => 'fa-cogs',
    //         'android_icon' => '@drawable/ic_cogs_solid',
    //         'order' => 47
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Interaksi',
    //         'menu_type_id' => 1,
    //         'navigation_to' => '/interaction/',
    //         'icon_url' => 'fa-headset',
    //         'order' => 2
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Quotation',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/quotation/',
    //         'icon_url' => 'fa-file-signature',
    //         'android_icon' => '@drawable/ic_file_signature_solid',
    //         'order' => 21
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Sales Order',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/order-transaction/',
    //         'icon_url' => 'fa-file-contract',
    //         'android_icon' => '@drawable/ic_file_contract_solid',
    //         'order' => 21
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Delivery Order',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/delivery-order/',
    //         'icon_url' => 'fa-file-invoice',
    //         'android_icon' => '@drawable/ic_file_invoice_solid',
    //         'order' => 21
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Invoice',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/invoice/',
    //         'icon_url' => 'fa-file-invoice-dollar',
    //         'android_icon' => '@drawable/ic_file_invoice_dollar_solid',
    //         'order' => 21
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Rekening Bank',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/bank-account/',
    //         'icon_url' => 'fa-money-bill-wave',
    //         'android_icon' => '@drawable/ic_file_invoice_dollar_solid',
    //         'order' => 29
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Komisi Karyawan',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/employee-commission/',
    //         'icon_url' => 'fa-file-invoice-dollar',
    //         'android_icon' => '@drawable/ic_file_invoice_dollar_solid',
    //         'order' => 40
    //     ]);

    //     DB::table('menus')->insert([
    //         'name' => 'Komisi Produk',
    //         'menu_type_id' => 2,
    //         'navigation_to' => '/product-commission/',
    //         'icon_url' => 'fa-file-invoice-dollar',
    //         'android_icon' => '@drawable/ic_file_invoice_dollar_solid',
    //         'order' => 12
    //     ]);
    // }

    // new seeder
    public function run()
    {
        // truncate
        Menu::truncate();

        DB::table('menus')->insert([
            'name' => 'Dashboard',
            'menu_group_id' => 1,
            'menu_type_id' => 2,
            'navigation_to' => '/dashboard/',
            'icon_url' => 'fa-tachometer-alt',
            'android_icon' => '@drawable/ic_tachometer',
            'order' => 2
        ]);

        DB::table('menus')->insert([
            'name' => 'Kasir',
            'menu_group_id' => 2,
            'menu_type_id' => 2,
            'navigation_to' => '/cashier/',
            'icon_url' => 'fa-cash-register',
            'android_icon' => '@drawable/ic_cash_register_solid',
            'order' => 1
        ]);

        DB::table('menus')->insert([
            'name' => 'Penjualan Lain',
            'menu_group_id' => 0,
            'menu_type_id' => 2,
            'navigation_to' => '/other-transaction/',
            'icon_url' => 'fa-shopping-cart',
            'android_icon' => '@drawable/ic_cash_register_solid',
            'order' => 0
        ]);

        DB::table('menus')->insert([
            'name' => 'Pelanggan',
            'menu_group_id' => 2,
            'menu_type_id' => 2,
            'navigation_to' => '/customer/',
            'icon_url' => 'fa-users',
            'android_icon' => '@drawable/ic_users_solid',
            'order' => 2
        ]);

        DB::table('menus')->insert([
            'name' => 'Pesan',
            'menu_group_id' => 0,
            'menu_type_id' => 2,
            'navigation_to' => '/message/',
            'icon_url' => 'fa-envelope',
            'android_icon' => '',
            'order' => 0
        ]);

        DB::table('menus')->insert([
            'name' => 'Produk',
            'menu_group_id' => 3,
            'menu_type_id' => 2,
            'navigation_to' => '/product/',
            'icon_url' => 'fa-shopping-basket',
            'android_icon' => '@drawable/ic_shopping_basket_solid',
            'order' => 1
        ]);

        DB::table('menus')->insert([
            'name' => 'Bahan Baku',
            'menu_group_id' => 4,
            'menu_type_id' => 2,
            'navigation_to' => '/product-material/',
            'icon_url' => 'fa-archive',
            'android_icon' => '@drawable/ic_archive_solid',
            'order' => 2
        ]);

        DB::table('menus')->insert([
            'name' => 'Promo',
            'menu_group_id' => 2,
            'menu_type_id' => 2,
            'navigation_to' => '/promo/',
            'icon_url' => 'fa-tags',
            'android_icon' => '@drawable/ic_tags_solid',
            'order' => 4
        ]);

        // hide
        DB::table('menus')->insert([
            'name' => 'Atur Tipe Promo',
            'menu_group_id' => 12,
            'menu_type_id' => 2,
            'navigation_to' => '/promo-type/',
            'icon_url' => 'fa-tag',
            'android_icon' => '@drawable/ic_tag_solid',
            'order' => 4
        ]);
        // end hide

        DB::table('menus')->insert([
            'name' => 'Kupon',
            'menu_group_id' => 2,
            'menu_type_id' => 2,
            'navigation_to' => '/coupon/',
            'icon_url' => 'fa-percent',
            'android_icon' => '@drawable/ic_percent_solid',
            'order' => 5
        ]);

        DB::table('menus')->insert([
            'name' => 'Kas Kecil',
            'menu_group_id' => 8,
            'menu_type_id' => 2,
            'navigation_to' => '/cashflow/',
            'icon_url' => 'fa-money-bill-wave',
            'android_icon' => '@drawable/ic_money_bill_wave_solid',
            'order' => 1
        ]);

        DB::table('menus')->insert([
            'name' => 'Riwayat Stok Bahan Baku',
            'menu_group_id' => 4,
            'menu_type_id' => 2,
            'navigation_to' => '/po/',
            'icon_url' => 'fa-box',
            'android_icon' => '@drawable/ic_box_solid',
            'order' => 4
        ]);

        DB::table('menus')->insert([
            'name' => 'Pengeluaran',
            'menu_group_id' => 8,
            'menu_type_id' => 2,
            'navigation_to' => '/expense/',
            'icon_url' => 'fa-receipt',
            'android_icon' => '@drawable/ic_receipt_solid',
            'order' => 2
        ]);

        DB::table('menus')->insert([
            'name' => 'Penggajian',
            'menu_group_id' => 8,
            'menu_type_id' => 2,
            'navigation_to' => '/payroll/',
            'icon_url' => 'fa-money-check-alt',
            'android_icon' => '@drawable/ic_money_check_alt_solid',
            'order' => 3
        ]);

        DB::table('menus')->insert([
            'name' => 'Absensi Karyawan',
            'menu_group_id' => 2,
            'menu_type_id' => 2,
            'navigation_to' => '/absence/',
            'icon_url' => 'fa-user-check',
            'android_icon' => '@drawable/ic_user_check_solid',
            'order' => 7
        ]);

        DB::table('menus')->insert([
            'name' => 'Laporan Penjualan',
            'menu_group_id' => 10,
            'menu_type_id' => 2,
            'navigation_to' => '/reporting/selling-report-variance.php',
            'icon_url' => 'fa-file',
            'android_icon' => '@drawable/ic_file_solid',
            'order' => 1
        ]);

        DB::table('menus')->insert([
            'name' => 'Laporan COGS',
            'menu_group_id' => 10,
            'menu_type_id' => 2,
            'navigation_to' => '/reporting/cogs-report.php',
            'icon_url' => 'fa-file',
            'android_icon' => '@drawable/ic_file_solid',
            'order' => 2
        ]);

        DB::table('menus')->insert([
            'name' => 'Laporan Pengeluaran',
            'menu_group_id' => 10,
            'menu_type_id' => 2,
            'navigation_to' => '/reporting/expense-report.php',
            'icon_url' => 'fa-file',
            'android_icon' => '@drawable/ic_file_solid',
            'order' => 3
        ]);

        DB::table('menus')->insert([
            'name' => 'Laporan Laba Rugi Operasional',
            'menu_group_id' => 10,
            'menu_type_id' => 2,
            'navigation_to' => '/reporting/profit-defisit-report.php',
            'icon_url' => 'fa-file',
            'android_icon' => '@drawable/ic_file_solid',
            'order' => 5
        ]);

        DB::table('menus')->insert([
            'name' => 'Laporan Bahan Baku',
            'menu_group_id' => 10,
            'menu_type_id' => 2,
            'navigation_to' => '/reporting/product-material-report.php',
            'icon_url' => 'fa-file',
            'android_icon' => '@drawable/ic_file_solid',
            'order' => 4
        ]);

        DB::table('menus')->insert([
            'name' => 'Laporan Absensi Karyawan',
            'menu_group_id' => 10,
            'menu_type_id' => 2,
            'navigation_to' => '/reporting/absence-report.php',
            'icon_url' => 'fa-file',
            'android_icon' => '@drawable/ic_file_solid',
            'order' => 6
        ]);

        DB::table('menus')->insert([
            'name' => 'Info Outlet',
            'menu_group_id' => 11,
            'menu_type_id' => 2,
            'navigation_to' => '/outlet/',
            'icon_url' => 'fa-store',
            'android_icon' => '@drawable/ic_store_solid',
            'order' => 1
        ]);

        DB::table('menus')->insert([
            'name' => 'Berlangganan Kasair',
            'menu_group_id' => 11,
            'menu_type_id' => 2,
            'navigation_to' => '/subscription-bill/',
            'icon_url' => 'fa-handshake',
            'android_icon' => '@drawable/ic_handshake_solid',
            'order' => 3
        ]);

        DB::table('menus')->insert([
            'name' => 'Tagihan Berlangganan',
            'menu_group_id' => 11,
            'menu_type_id' => 2,
            'navigation_to' => '/billing/',
            'icon_url' => 'fa-receipt',
            'android_icon' => '@drawable/ic_receipt_solid',
            'order' => 4
        ]);

        DB::table('menus')->insert([
            'name' => 'Daftar Karyawan',
            'menu_group_id' => 11,
            'menu_type_id' => 2,
            'navigation_to' => '/user-management/',
            'icon_url' => 'fa-users',
            'android_icon' => '@drawable/ic_users_solid',
            'order' => 2
        ]);

        DB::table('menus')->insert([
            'name' => 'Atur Struk',
            'menu_group_id' => 12,
            'menu_type_id' => 2,
            'navigation_to' => '/struct/',
            'icon_url' => 'fa-file-invoice',
            'android_icon' => '@drawable/ic_file_invoice_solid',
            'order' => 2
        ]);

        DB::table('menus')->insert([
            'name' => 'Atur Meja',
            'menu_group_id' => 12,
            'menu_type_id' => 2,
            'navigation_to' => '/table/',
            'icon_url' => 'fa-chair',
            'android_icon' => '@drawable/ic_chair_solid',
            'order' => 1
        ]);

        DB::table('menus')->insert([
            'name' => 'Satuan Ukur',
            'menu_type_id' => 1,
            'navigation_to' => '/unit-of-measurement/',
            'icon_url' => 'fa-balance-scale',
            'android_icon' => '@drawable/ic_balance_scale_solid',
            'order' => 28
        ]);

        DB::table('menus')->insert([
            'name' => 'Bank',
            'menu_type_id' => 1,
            'navigation_to' => '/bank/',
            'icon_url' => 'fa-credit-card',
            'android_icon' => '',
            'order' => 29
        ]);

        DB::table('menus')->insert([
            'name' => 'Jenis Penjualan',
            'menu_type_id' => 1,
            'navigation_to' => '/selling-type/',
            'icon_url' => 'fa-ticket-alt',
            'android_icon' => '',
            'order' => 30
        ]);

        DB::table('menus')->insert([
            'name' => 'Kategori Produk',
            'menu_group_id' => 3,
            'menu_type_id' => 2,
            'navigation_to' => '/product-category/',
            'icon_url' => 'fa-clipboard-list',
            'android_icon' => '@drawable/ic_clipboard_list_solid',
            'order' => 4
        ]);

        DB::table('menus')->insert([
            'name' => 'Atur Kendaraan',
            'menu_group_id' => 12,
            'menu_type_id' => 2,
            'navigation_to' => '/vehicle/',
            'icon_url' => 'fa-truck',
            'android_icon' => '@drawable/ic_truck_solid',
            'order' => 6
        ]);

        DB::table('menus')->insert([
            'name' => 'Tipe Kendaraan',
            'menu_type_id' => 1,
            'navigation_to' => '/vehicle-type/',
            'icon_url' => 'fa-truck',
            'android_icon' => '',
            'order' => 33
        ]);

        DB::table('menus')->insert([
            'name' => 'Kategori Pelanggan',
            'menu_group_id' => 2,
            'menu_type_id' => 2,
            'navigation_to' => '/customer-type/',
            'icon_url' => 'fa-users',
            'android_icon' => '@drawable/ic_users_solid',
            'order' => 3
        ]);

        DB::table('menus')->insert([
            'name' => 'Metode Pembayaran',
            'menu_type_id' => 1,
            'navigation_to' => '/payment-method/',
            'icon_url' => 'fa-money-bill-wave',
            'android_icon' => '',
            'order' => 35
        ]);

        DB::table('menus')->insert([
            'name' => 'Profil Akun',
            'menu_group_id' => 13,
            'menu_type_id' => 2,
            'navigation_to' => '/profile-management/',
            'icon_url' => 'fa-user-tie',
            'android_icon' => '@drawable/ic_user_tie_solid',
            'order' => 1
        ]);

        DB::table('menus')->insert([
            'name' => 'Helpdesk',
            'menu_group_id' => 13,
            'menu_type_id' => 2,
            'navigation_to' => 'https://api.whatsapp.com/send/?phone=6281211311926',
            'icon_url' => 'fab fa-whatsapp text-success',
            'android_icon' => '@drawable/ic_whatsapp_brands',
            'order' => 2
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
            'name' => 'Profil Akun',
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

        DB::table('menus')->insert([
            'name' => 'Buka & Tutup Outlet',
            'menu_group_id' => 2,
            'menu_type_id' => 2,
            'navigation_to' => '/open-close-outlet/',
            'icon_url' => 'fa-store',
            'android_icon' => '@drawable/ic_store_solid',
            'order' => 8
        ]);

        DB::table('menus')->insert([
            'name' => 'Daftar Pengiriman',
            'menu_group_id' => 2,
            'menu_type_id' => 2,
            'navigation_to' => '/delivery-list/',
            'icon_url' => 'fa-shipping-fast',
            'android_icon' => '@drawable/ic_shipping_fast_solid',
            'order' => 6
        ]);

        // Master Supplier
        DB::table('menus')->insert([
            'name' => 'Riwayat Pengeluaran Stok Produk',
            'menu_type_id' => 2,
            'navigation_to' => '/sale-order-material/',
            'icon_url' => 'fa-clipboard-list',
            'android_icon' => '@drawable/ic_clipboard_list_solid',
            'order' => 16
        ]);

        // Master Membership
        DB::table('menus')->insert([
            'name' => 'Daftar Keanggotaan',
            'menu_group_id' => 6,
            'menu_type_id' => 2,
            'navigation_to' => '/membership/',
            'icon_url' => 'fa-id-card-alt',
            'android_icon' => '@drawable/ic_id_card_alt_solid',
            'order' => 1
        ]);

        // Order Status
        DB::table('menus')->insert([
            'name' => 'Daftar Pesanan produksi',
            'menu_group_id' => 7,
            'menu_type_id' => 2,
            'navigation_to' => '/product-status/',
            'icon_url' => 'fa-tasks',
            'android_icon' => '@drawable/ic_tasks_solid',
            'order' => 1
        ]);

        // Order Status
        DB::table('menus')->insert([
            'name' => 'Atur Tujuan Print',
            'menu_group_id' => 7,
            'menu_type_id' => 2,
            'navigation_to' => '/split-printer/',
            'icon_url' => 'fa-print',
            'android_icon' => '@drawable/ic_baseline_print_24',
            'order' => 2
        ]);

        DB::table('menus')->insert([
            'name' => 'Varian Produk',
            'menu_group_id' => 3,
            'menu_type_id' => 2,
            'navigation_to' => '/product-variance/',
            'icon_url' => 'fa-shopping-basket',
            'android_icon' => '@drawable/ic_shopping_basket_solid',
            'order' => 2
        ]);

        DB::table('menus')->insert([
            'name' => 'Riwayat Bahan Baku',
            'menu_group_id' => 0,
            'menu_type_id' => 2,
            'navigation_to' => '/sale-order/',
            'icon_url' => 'fa-box-tissue',
            'android_icon' => '@drawable/ic_box_tissue_solid',
            'order' => 0
        ]);

        DB::table('menus')->insert([
            'name' => 'Laporan Penjualan',
            'menu_group_id' => 0,
            'menu_type_id' => 2,
            'navigation_to' => '/reporting/selling-report-variance.php',
            'android_icon' => '@drawable/ic_file_solid',
            'icon_url' => 'fa-file',
            'order' => 0
        ]);

        // DB::table('menus')->insert([
        //     'name' => 'Laporan Pengeluaran',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/reporting/expense-report.php',
        //     'icon_url' => 'fa-file',
        //     'order' => 11
        // ]);

        // Master Referal Code
        DB::table('menus')->insert([
            'name' => 'Kode Referal Pemasaran',
            'menu_group_id' => 6,
            'menu_type_id' => 2,
            'navigation_to' => '/referal-code/',
            'icon_url' => 'fa-ad',
            'android_icon' => '@drawable/ic_ad_solid',
            'order' => 3
        ]);

        // Master Marketing Partner
        DB::table('menus')->insert([
            'name' => 'Mitra Pemasaran',
            'menu_group_id' => 6,
            'menu_type_id' => 2,
            'navigation_to' => '/marketing-partner/',
            'icon_url' => 'fa-handshake',
            'android_icon' => '@drawable/ic_handshake_solid',
            'order' => 2
        ]);

        DB::table('menus')->insert([
            'name' => 'Stok Produk',
            'menu_group_id' => 3,
            'menu_type_id' => 2,
            'navigation_to' => '/product-stock/',
            'icon_url' => 'fa-boxes',
            'android_icon' => '@drawable/ic_boxes_solid',
            'order' => 5
        ]);

        DB::table('menus')->insert([
            'name' => 'Riwayat Stok Produk',
            'menu_group_id' => 3,
            'menu_type_id' => 2,
            'navigation_to' => '/purchase-order-material/',
            'icon_url' => 'fa-clipboard-list',
            'android_icon' => '@drawable/ic_clipboard_list_solid',
            'order' => 6
        ]);

        DB::table('menus')->insert([
            'name' => 'Supplier',
            'menu_group_id' => 4,
            'menu_type_id' => 2,
            'navigation_to' => '/supplier/',
            'icon_url' => 'fa-people-carry',
            'android_icon' => '@drawable/ic_people_carry_solid',
            'order' => 1
        ]);

        DB::table('menus')->insert([
            'name' => 'Resep',
            'menu_group_id' => 4,
            'menu_type_id' => 2,
            'navigation_to' => '/product-recipe/',
            'icon_url' => 'fa-clipboard-list',
            'android_icon' => '@drawable/ic_clipboard_list_solid',
            'order' => 3
        ]);

        DB::table('menus')->insert([
            'name' => 'Kas Kecil',
            'menu_group_id' => 0,
            'menu_type_id' => 2,
            'navigation_to' => '/cashflow/',
            'icon_url' => 'fa-money-bill-wave',
            'android_icon' => '@drawable/ic_money_bill_wave_solid',
            'order' => 0
        ]);

        DB::table('menus')->insert([
            'name' => 'Website Self Service',
            'menu_group_id' => 9,
            'menu_type_id' => 2,
            'navigation_to' => '/form-template/',
            'icon_url' => 'fa-pager',
            'android_icon' => '@drawable/ic_pager_solid',
            'order' => 1
        ]);

        DB::table('menus')->insert([
            'name' => 'Cetak QR Code',
            'menu_group_id' => 9,
            'menu_type_id' => 2,
            'navigation_to' => '/print-qrcode/',
            'icon_url' => 'fa-qrcode',
            'android_icon' => '@drawable/ic_qrcode_solid',
            'order' => 2
        ]);

        DB::table('menus')->insert([
            'name' => 'Atur Printer',
            'menu_group_id' => 12,
            'menu_type_id' => 2,
            'navigation_to' => '/printer-setting/',
            'icon_url' => 'fa-print',
            'android_icon' => '@drawable/ic_baseline_print_24',
            'order' => 3
        ]);

        DB::table('menus')->insert([
            'name' => 'Atur Pin Outlet',
            'menu_group_id' => 12,
            'menu_type_id' => 2,
            'navigation_to' => '/outlet-pin/',
            'icon_url' => 'fa-lock',
            'android_icon' => '@drawable/ic_lock_solid',
            'order' => 5
        ]);

        DB::table('menus')->insert([
            'name' => 'Atur Fitur Outlet',
            'menu_group_id' => 12,
            'menu_type_id' => 2,
            'navigation_to' => '/outlet-features/',
            'icon_url' => 'fa-cogs',
            'android_icon' => '@drawable/ic_cogs_solid',
            'order' => 7
        ]);

        DB::table('menus')->insert([
            'name' => 'Interaksi',
            'menu_type_id' => 1,
            'navigation_to' => '/interaction/',
            'icon_url' => 'fa-headset',
            'order' => 2
        ]);

        DB::table('menus')->insert([
            'name' => 'Quotation',
            'menu_group_id' => 5,
            'menu_type_id' => 2,
            'navigation_to' => '/quotation/',
            'icon_url' => 'fa-file-signature',
            'android_icon' => '@drawable/ic_file_signature_solid',
            'order' => 1
        ]);

        DB::table('menus')->insert([
            'name' => 'Sales Order',
            'menu_group_id' => 5,
            'menu_type_id' => 2,
            'navigation_to' => '/order-transaction/',
            'icon_url' => 'fa-file-contract',
            'android_icon' => '@drawable/ic_file_contract_solid',
            'order' => 2
        ]);

        DB::table('menus')->insert([
            'name' => 'Delivery Order',
            'menu_group_id' => 5,
            'menu_type_id' => 2,
            'navigation_to' => '/delivery-order/',
            'icon_url' => 'fa-file-invoice',
            'android_icon' => '@drawable/ic_file_invoice_solid',
            'order' => 3
        ]);

        DB::table('menus')->insert([
            'name' => 'Invoice',
            'menu_group_id' => 5,
            'menu_type_id' => 2,
            'navigation_to' => '/invoice/',
            'icon_url' => 'fa-file-invoice-dollar',
            'android_icon' => '@drawable/ic_file_invoice_dollar_solid',
            'order' => 4
        ]);

        DB::table('menus')->insert([
            'name' => 'Rekening Bank',
            'menu_group_id' => 8,
            'menu_type_id' => 2,
            'navigation_to' => '/bank-account/',
            'icon_url' => 'fa-money-bill-wave',
            'android_icon' => '@drawable/ic_file_invoice_dollar_solid',
            'order' => 4
        ]);

        DB::table('menus')->insert([
            'name' => 'Komisi Karyawan',
            'menu_group_id' => 11,
            'menu_type_id' => 2,
            'navigation_to' => '/employee-commission/',
            'icon_url' => 'fa-file-invoice-dollar',
            'android_icon' => '@drawable/ic_file_invoice_dollar_solid',
            'order' => 6
        ]);

        DB::table('menus')->insert([
            'name' => 'Komisi Produk',
            'menu_group_id' => 3,
            'menu_type_id' => 2,
            'navigation_to' => '/product-commission/',
            'icon_url' => 'fa-file-invoice-dollar',
            'android_icon' => '@drawable/ic_file_invoice_dollar_solid',
            'order' => 3
        ]);

        DB::table('menus')->insert([
            'name' => 'Central Dashboard',
            'menu_group_id' => 1,
            'menu_type_id' => 2,
            'navigation_to' => '/company-page/',
            'icon_url' => 'fa-home',
            'android_icon' => '@drawable/ic_home',
            'order' => 1
        ]);

        // logout for user
        DB::table('menus')->insert([
            'name' => 'Logout',
            'menu_group_id' => 13,
            'menu_type_id' => 2,
            'navigation_to' => '/log-out/',
            'icon_url' => 'fa-sign-out-alt text-danger',
            'android_icon' => '@drawable/ic_sign_out_alt_solid',
            'order' => 3
        ]);

        // logout for vendor
        DB::table('menus')->insert([
            'name' => 'Logout',
            'menu_type_id' => 1,
            'navigation_to' => '/log-out/',
            'icon_url' => 'fa-sign-out-alt text-danger',
            'android_icon' => '@drawable/ic_sign_out_alt_solid',
            'order' => 50
        ]);

        // stock opname
        DB::table('menus')->insert([
            'name' => 'Stock Opname',
            'menu_group_id' => 3,
            'menu_type_id' => 2,
            'navigation_to' => '/stock-opname/',
            'icon_url' => 'fa-warehouse',
            'android_icon' => '@drawable/ic_warehouse_solid',
            'order' => 7
        ]);

        // voucher berlangganan
        DB::table('menus')->insert([
            'name' => 'Voucher Berlangganan',
            'menu_group_id' => Constant::$GROUP_OUTLET,
            'menu_type_id' => 2,
            'navigation_to' => '/subscription-voucher/',
            'icon_url' => 'fa-ticket-alt',
            'android_icon' => '@drawable/ic_ticket_alt',
            'order' => 5
        ]);
    }

}
