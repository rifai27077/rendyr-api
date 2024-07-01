<?php

namespace Database\Seeders;

use App\Helpers\Constant;
use App\Models\Menu;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{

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
            'icon_url' => 'fas fa-tachometer-alt',
            'android_icon' => '@drawable/ic_tachometer',
            'order' => 2
        ]);

        DB::table('menus')->insert([
            'name' => 'Kasir',
            'menu_group_id' => 2,
            'menu_type_id' => 2,
            'navigation_to' => '/cashier/',
            'icon_url' => 'fas fa-cash-register',
            'android_icon' => '@drawable/ic_cash_register_solid',
            'order' => 1
        ]);

        DB::table('menus')->insert([
            'name' => 'Penjualan Lain',
            'menu_group_id' => 0,
            'menu_type_id' => 2,
            'navigation_to' => '/other-transaction/',
            'icon_url' => 'fas fa-shopping-cart',
            'android_icon' => '@drawable/ic_cash_register_solid',
            'order' => 0
        ]);

        DB::table('menus')->insert([
            'name' => 'Pelanggan',
            'menu_group_id' => 2,
            'menu_type_id' => 2,
            'navigation_to' => '/customer/',
            'icon_url' => 'fas fa-users',
            'android_icon' => '@drawable/ic_users_solid',
            'shortcut_icon' => '@raw/shortcut_customers',
            'order' => 2,
            'description' => '
            <span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Menu daftar pelanggan</b> ini digunakan untuk menambahkan daftar perlanggan yang pernah berkunjung. hanya dengan menginput nama dan nomor telepon sudah bisa menambah daftar pelanggan baru. karena data email,alamat,dan deskripsi hanya bersifat opsional. nantinya kita dapat melihat daftar pelanggan 20,50,bahkan 100 pelanggan terloyal dan bisa melihat dalam bentuk grafik juga. jadi bisa memudahkan kita untuk memantau siapa saja sih pelanggan setia dari toko/usaha kita.</p>
            <p> <b> Langkah untuk menambah daftar Pelanggan sebagai berikut: </b></p>
            <p> klik menu pelanggan → klik tambah → isi form tambah daftar pelanggan → klik simpan.</p>
            <p><b> Video tutorial bisa dilihat di:</b> <a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p>
            '
        ]);

        DB::table('menus')->insert([
            'name' => 'Pesan',
            'menu_group_id' => 0,
            'menu_type_id' => 2,
            'navigation_to' => '/message/',
            'icon_url' => 'fas fa-envelope',
            'android_icon' => '',
            'order' => 0
        ]);

        DB::table('menus')->insert([
            'name' => 'Produk',
            'menu_group_id' => 3,
            'menu_type_id' => 2,
            'navigation_to' => '/product/',
            'icon_url' => 'fas fa-shopping-basket',
            'android_icon' => '@drawable/ic_shopping_basket_solid',
            'shortcut_icon' => '@raw/shortcut_product',
            'order' => 1,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Menu Halaman Produk</b> digunakan untuk menginput daftar barang/jasa beserta harga jual dan harga modal dari barang/jasa yang ingin kita jual.</b> Kita juga bisa membuat paket bundling dari beberapa produk yang dikat dalam satu harga. Kita juga membuat varian dari produk/jasa kita, misal produk “kopi” memiliki varian “panas” dan ‘dingin” dimana masing-masing varian bisa memiliki harga berbeda. Selain varian ada fasilitas untuk kategori produk, dan banyak lagi fitur menarik di menu produk yang akan membantu mengelola dan mengembangkan usaha.</p>
<p> <b> Langkah membuat daftar produk/jasa sebagai berikut:</b>  </p>
<p>  klik menu produk → klik tambah → isi form tambah produk → klik simpan.  </p>  
<p> <b> Video tutorial bisa dilihat di:</b> <a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p>
            '
        ]);

        DB::table('menus')->insert([
            'name' => 'Bahan Baku',
            'menu_group_id' => 4,
            'menu_type_id' => 2,
            'navigation_to' => '/product-material/',
            'icon_url' => 'fas fa-archive',
            'android_icon' => '@drawable/ic_archive_solid',
            'order' => 2,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Menu bahan baku</b>  digunakan untuk melihat stok bahan baku yang tersedia sehingga dapat dengan mudah untuk mengaturnya dan dapat segera membeli stok bahan baku pada produk yang stok bahan bakunya menipis, habis, atau bahkan kadaluarsa.  contoh: kita memiliki bahan baku milk untuk membuat salah satu menu pada produk kita, di menu daftar bahan baku produksi ini kita bisa melihat dan mengatur harga satuan,stok minimal,sisa stok, bahkan tanggal kadaluars bahan baku tersebut juga bisa kita cantumkan.</p>
            <p> <b>Langkah membuat daftar bahan baku produksi sebagai berikut:</b></p>
            <p> klik menu bahan baku → klik tambah daftar bahan baku produksi → isi form tambah daftar bahan baku produksi → klik simpan.</p>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p> '
        ]);

        DB::table('menus')->insert([
            'name' => 'Diskon Promo',
            'menu_group_id' => 2,
            'menu_type_id' => 2,
            'navigation_to' => '/promo/',
            'icon_url' => 'fas fa-tags',
            'android_icon' => '@drawable/ic_tags_solid',
            'order' => 5,
            'description' => '
            <span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
<p> &emsp; <b> Menu promo</b> digunakan untuk menambahkan promo yang dapat melekat pada produk barang/jasa yang ditawarkan. kita dapat menambahkan nama promonya, kemudian potongannya juga bisa kita atur, bisa menggunakan potongan dalam bentuk nominal bahkan bisa dalam bentuk persen(%) juga, kemudian kita bisa mengatur tanggal berlaku dan tanggal kadaluarsa dari promo tersebut. Contoh: nama promonya adalah "kopi asik", kemudian masukan tipe potongannya misal "5%" , kemudian bisa diatur tanggal berlaku dan kadaluarsa promo tersebut.</p>
<p> <b>  Langkah untuk menambah Promo sebagai berikut:</b></p>
<p> klik menu Promo → klik tambah → isi form tambah promo → klik simpan.</p>
<p><b> Video tutorial bisa dilihat di:</b> <a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p>
            '
        ]);

        // hide
        DB::table('menus')->insert([
            'name' => 'Atur Tipe Promo',
            'menu_group_id' => Constant::$GROUP_PENGATURAN,
            'menu_type_id' => 2,
            'navigation_to' => '/promo-type/',
            'icon_url' => 'fas fa-tag',
            'android_icon' => '@drawable/ic_tag_solid',
            'order' => 4,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Menu Atur tipe promo</b> bertujuan untuk mengatur tipe promo. dan juga dapat untuk menambahkan daftar tipe promo, yang nantinya akan digunakan saat membuat promo.
            </p>
            <p> <b> langkah menambahkan tipe promo sebagai berikut: </b></p>
            <p>klik menu atur tipr promo → klik tambah →isi form tambah tipe promo → klik simpan</p>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p>'
        ]);
        // end hide

        DB::table('menus')->insert([
            'name' => 'Kupon',
            'menu_group_id' => 2,
            'menu_type_id' => 2,
            'navigation_to' => '/coupon/',
            'icon_url' => 'fas fa-percent',
            'android_icon' => '@drawable/ic_percent_solid',
            'order' => 6,
            'description' => '
            <span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
<p> &emsp; <b> Menu kupon</b> digunakan untuk menambahkan daftar kupon. menu kupon ini memberi diskon ketika kita sedang dalam pembayaran. kita dapat menambahkan nama kuponnya, kemudian besar potongannya juga bisa kita atur, bisa menggunakan potongan dalam bentuk nominal bahkan bisa dalam bentuk persen(%) juga, kemudian kita bisa mengatur tanggal berlaku dan tanggal kadaluarsa dari kupon tersebut. Contoh: nama kuponnya adalah "kupon akhir tahun", kemudian masukan tipe potongannya misal "Rp 2.000" , kemudian bisa diatur tanggal berlaku dan kadaluarsa kupon tersebut.  </p>
<p> <b> Langkah untuk menambah Promo sebagai berikut: </b></p>
<p> klik menu Kupon → klik tambah → isi form tambah kupon → klik simpan.</p>
<p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p>'
        ]);

        // deleted
        DB::table('menus')->insert([
            'name' => 'Kas Kecil',
            'menu_group_id' => 8,
            'menu_type_id' => 2,
            'navigation_to' => '/cashflow/',
            'icon_url' => 'fas fa-money-bill-wave',
            'android_icon' => '@drawable/ic_money_bill_wave_solid',
            'order' => 1,
            'deleted_at' => date('Y-m-d H:i:s')
        ]);

        DB::table('menus')->insert([
            'name' => 'Riwayat Stok Bahan Baku',
            'menu_group_id' => 4,
            'menu_type_id' => 2,
            'navigation_to' => '/po/',
            'icon_url' => 'fas fa-box',
            'android_icon' => '@drawable/ic_box_solid',
            'order' => 4,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Menu riwayat stok bahan baku</b>  bermanfaat untuk kita sebagai pemilik untuk membuat catatan resep/daftar produk dengan bahan baku. </p>
            <p> <b> Langkah membuat daftar produk dengan bahan baku produksi sebagai berikut:</b></p>
            <p>  klik menu resep → klik tambah produk → isi form tambah produk → klik simpan. </p>
            <p> <b>  langkah untuk menambahkan resepnya yaitu:</b></p>
            <p>  klik menu resep → cari produk yang ingin deitambahkan resepnya → klik tambah resep pada bagian sebelah kanan produk → lalu klik tambah bahan/resep → klik tambahkan → lalu pilih jumlah material → klik ok</p>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p> '
        ]);

        DB::table('menus')->insert([
            'name' => 'Pengeluaran',
            'menu_group_id' => 8,
            'menu_type_id' => 2,
            'navigation_to' => '/expense/',
            'icon_url' => 'fas fa-receipt',
            'android_icon' => '@drawable/ic_receipt_solid',
            'order' => 2,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Kode Pengeluaran</b>digunakan untuk menambahkan pencatatan pengeluaran dan pemasukan outlet yang bersifat kas kecil. pada menu ini kita bisa melihat daftar kas kecil dari mulai data hari ini, minggu ini, bulan ini, dan masih banyak lagi. di menu ini juga kita bisa melihat grafik analisa biaya kas kecil dai mulai seminggu terakhir, bulan ini, bahkan tahun ini. </p>
            <p> <b> langkah menambahkan pengeluaran sebagai berikut:</b></p>
            <p> klik menu pengeluaran → klik tambah → isi form tambahpengeluaran → klik simpan</p>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p> '
        ]);

        DB::table('menus')->insert([
            'name' => 'Penggajian',
            'menu_group_id' => 8,
            'menu_type_id' => 2,
            'navigation_to' => '/payroll/',
            'icon_url' => 'fas fa-money-check-alt',
            'android_icon' => '@drawable/ic_money_check_alt_solid',
            'order' => 4,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Kode Penggajian</b>bertujuan untuk menambahkan daftar penggajian staff/pekerja pada outlet kita. pada menu ini kita bisa melihat daftar staff/pekerja yang masuk dalam daftar penggajian seminggu terakhir, bulan ini, bulan kemarin, tahun ini, bahkan kustom. dan kita juga bisa mencari nama pegawai yang bersangkutan dengan cara klik tulisan cari lalu ketikan nama pegawai yang daftar penggajiannya ingin dilihat. </p>
            <p> <b> langkah menambahkan penggajian sebagai berikut:</b></p>
            <p> klik menu penggajian → klik tambah → isi form tambah penggajian → klik simpan</p>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p> '
        ]);

        DB::table('menus')->insert([
            'name' => 'Absensi Pegawai',
            'menu_group_id' => 2,
            'menu_type_id' => 2,
            'navigation_to' => '/absence/',
            'icon_url' => 'fas fa-user-check',
            'android_icon' => '@drawable/ic_user_check_solid',
            'order' => 8
        ]);

        DB::table('menus')->insert([
            'name' => 'Laporan Penjualan',
            'menu_group_id' => 10,
            'menu_type_id' => 2,
            'navigation_to' => '/reporting/selling-report-variance.php',
            'icon_url' => 'fas fa-file',
            'android_icon' => '@drawable/ic_file_solid',
            'shortcut_icon' => '@raw/shortcut_report',
            'order' => 1,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Menu  Laporan Penjualan</b> bertujuan untuk melihat laporan penjualan outlet. bisa memilih tampilan formatnya dalam bentuk table atau grafik.  lalu kita juga bisa melihat laporan penjualan berdasarkan waktu tertentu yaitu seminggu terakhir, hari ini, bulan ini, bulan kemarin, tahun ini dan periode. kita juga bisa saring berdasarkan ringkasan produk,detail produk,ringkasan order, jenis order, kategori produk, dan metode pembayaran. kemudian kita juga bisa meng ekspor laporan penjualannya dengan berbagai macam format, diantaranya ada format Excel, PDF, atau format Print. </p>
            <p> <b> Langkah melihat&ekspor laporan penjualan sebagai berikut: </b></p>
            <p>klik menu laporan penjualan → klik pilihan antara tabel/grafik → klik pilihan seminggu terakhir/hari ini/bulan ini/bulan kemarin/tahun ini/periode → lalu saring berdasarkan ringkasan produk/detail produk/ringkasan order/jenis order/kategori produk/metode pembayaran → klik ekpor → lalu pilih ingin mengekpor dalam format excel/PDF/Print → klik save</p>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p> '
        ]);

        DB::table('menus')->insert([
            'name' => 'Laporan COGS',
            'menu_group_id' => 10,
            'menu_type_id' => 2,
            'navigation_to' => '/reporting/cogs-report.php',
            'icon_url' => 'fas fa-file',
            'android_icon' => '@drawable/ic_file_solid',
            'order' => 3
        ]);

        DB::table('menus')->insert([
            'name' => 'Laporan Pengeluaran',
            'menu_group_id' => 10,
            'menu_type_id' => 2,
            'navigation_to' => '/reporting/expense-report.php',
            'icon_url' => 'fas fa-file',
            'android_icon' => '@drawable/ic_file_solid',
            'order' => 4,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> menu Laporan Pengeluaran</b> bertujuan untuk melihat laporan Pengeluaran pada outlet, Ddisini kita dapat menyaringnya berdasarkan waktu yaitu seminggu terakhir, hari ini, bulan ini, bulan kemarin, tahun ini, dan periode. kita juga dapat melihat pengeluaran, teratas, dan terbawah. dan tampilan nya bisa diatur dengan format table atau grafik.  
            </p>
            <p> <b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p>'
        ]);

        DB::table('menus')->insert([
            'name' => 'Laporan Laba Rugi Operasional',
            'menu_group_id' => 10,
            'menu_type_id' => 2,
            'navigation_to' => '/reporting/profit-defisit-report.php',
            'icon_url' => 'fas fa-file',
            'android_icon' => '@drawable/ic_file_solid',
            'order' => 6,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Menu Laporan Laba Rugi Operasional</b> bertujuan untuk melihat laporan laba rugi operasional pada outlet, disini kita dapat menyaringnya berdasarkan waktu yaitu  bulan ini, bulan kemarin, tahun ini, dan periode. kita juga bisa mengekspor laporan laba rugi operasional dalam berbagai format, mulai dari format Excel, PDF, dan Print.  </p>
            <p> <b> langkah mengekspor laporan laba rugi operasional sebagai berikut:</b></p>
            <p> klik menu Laporan laba rugi operasional → pilih format ekspor yang disediakan yaitu Excel, PDF, Print</p>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p>'
        ]);

        DB::table('menus')->insert([
            'name' => 'Laporan Bahan Baku',
            'menu_group_id' => 10,
            'menu_type_id' => 2,
            'navigation_to' => '/reporting/product-material-report.php',
            'icon_url' => 'fas fa-file',
            'android_icon' => '@drawable/ic_file_solid',
            'order' => 5,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Menu Laporan Bahan Baku</b> bertujuan untuk melihat laporan bahan baku & material produk pada outlet, disini kita dapat menyaringnya berdasarkan waktu yaitu seminggu terakhir, hari ini, bulan ini, bulan kemarin, tahun ini, dan periode. kita juga bisa menyaring jenis laporannya yaitu bahan baku atau material produk. kita juga bisa mengekspor bahan baku & material produk dalam berbagai format, mulai dari format Excel, PDF, dan Print.</p>
            <p> <b> langkah mengekspor laporan bahan baku sebagai berikut: </b></p>
            <p> klik menu Laporan bahan baku → klik Ekspor → lalu pilih format ekspor yang disediakan → klik save</p>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p>'
        ]);

        DB::table('menus')->insert([
            'name' => 'Laporan Absensi Pegawai',
            'menu_group_id' => 10,
            'menu_type_id' => 2,
            'navigation_to' => '/reporting/absence-report.php',
            'icon_url' => 'fas fa-file',
            'android_icon' => '@drawable/ic_file_solid',
            'order' => 8,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Menu Laporan Absensi Pegawai</b>bertujuan untuk melihat laporan absensi pegawai pada outlet, disini kita dapat menyaringnya berdasarkan waktu yaitu seminggu terakhir, hari ini, bulan ini, bulan kemarin, tahun ini, dan periode. kita juga bisa mengekspor laporan absensi pegawai dalam berbagai format, mulai dari format Excel, PDF, dan Print.</p>
            <p> <b> langkah melihat laporan absensi pegawai sebagai berikut: </b></p>
            <p> klik menu Laporan absensi pegawai → pilih berdasarkan waktu yang sudah disediakan/dengan periode saring sendiri → lalau klik ekspor → pilih format ekspor (excel, pdf, print) → klik save</p>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p>'
        ]);

        DB::table('menus')->insert([
            'name' => 'Info Outlet',
            'menu_group_id' => 11,
            'menu_type_id' => 2,
            'is_disabled_when_expired' => 0,
            'navigation_to' => '/outlet/',
            'icon_url' => 'fas fa-store',
            'android_icon' => '@drawable/ic_store_solid',
            'order' => 1,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Menu Info Outlet</b> bertujuan untuk menampilkan informasi terkait outlet, mulai dari gambar outlet,nama outlet, nama perusahaan, telepon, alamat outlet, deskripsi, pajak, dan status berlangganan. di menu ini kita juga bisa edit info terkait outlet, dan bisa membuat kode QR outlet.</p>
            <p> <b>  langkah edit outlet sebagai berikut: </b></p>
            <p> klik menu info outlet  →  lalau klik edit outlet  →  lalu isi form  ubah info outlet→ klik simpan</p>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p>'
        ]);

        DB::table('menus')->insert([
            'name' => 'Langganan Kasair',
            'menu_group_id' => 11,
            'menu_type_id' => 2,
            'is_disabled_when_expired' => 0,
            'navigation_to' => '/subscription-bill/',
            'icon_url' => 'fas fa-handshake',
            'android_icon' => '@drawable/ic_handshake_solid',
            'order' => 3
        ]);

        DB::table('menus')->insert([
            'name' => 'Tagihan Langganan',
            'menu_group_id' => 11,
            'menu_type_id' => 2,
            'is_disabled_when_expired' => 0,
            'navigation_to' => '/billing/',
            'icon_url' => 'fas fa-receipt',
            'android_icon' => '@drawable/ic_receipt_solid',
            'order' => 4
        ]);

        DB::table('menus')->insert([
            'name' => 'Daftar Pengguna',
            'menu_group_id' => 11,
            'menu_type_id' => 2,
            'navigation_to' => '/user-management/',
            'icon_url' => 'fas fa-users',
            'android_icon' => '@drawable/ic_users_solid',
            'shortcut_icon' => '@raw/shortcut_add_user',
            'order' => 2,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Menu Daftar Pengguna</b> bertujuan untuk menampilkan daftar pengguna pada outlet ini, dan juga bisa untuk menambahkan daftar pengguna yang akan bekerja di outlet ini. contoh daftar pengguna: pertama terdapat foto profile pegawai yang bersangkutan, lalu nama pegawai, email, peran pegawai, dan tanggal pegawai tersebut didaftarkan.    </p>
            <p> <b>  langkah menambah daftar pengguna sebagai berikut: </b></p>
            <p> klik menu daftar pengguna  → klik tambah  →  lalu isi form tambah pegawai→ klik simpan</p>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p>'
        ]);

        DB::table('menus')->insert([
            'name' => 'Atur Struk',
            'menu_group_id' => Constant::$GROUP_PENGATURAN,
            'menu_type_id' => 2,
            'navigation_to' => '/struct/',
            'icon_url' => 'fas fa-file-invoice',
            'android_icon' => '@drawable/ic_file_invoice_solid',
            'order' => 2,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Menu Atur Struk</b> bertujuan untuk mengatur tampilan struk, disini kita menyediakan 6 macam/model struk berbeda yang dapat dipilih untuk outlet tersebut. dan kita juga bisa menambahkan logo dengan cara menginput logo outlet terlebih dahulu.</p>
            <p> <b>  Langkah atur struk sebagai berikut:</b></p>
            <p>  klik menu atur struk <b>→</b> pilih logo yang akan dipakai → klik konfirmasi → kemudian pilih tampilan struk yang akan digunakan dengan cara diklik → lalu klik ok </p>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p>'
        ]);

        DB::table('menus')->insert([
            'name' => 'Atur Meja',
            'menu_group_id' => Constant::$GROUP_PENGATURAN,
            'menu_type_id' => 2,
            'navigation_to' => '/table/',
            'icon_url' => 'fas fa-chair',
            'android_icon' => '@drawable/ic_chair_solid',
            'order' => 1,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Menu Atur Meja</b> bertujuan untuk menambahkan daftar meja yang tersedia pada outlet, dan juga bisa mengubah info terkait meja seperti nama meja dan terletak dilantai berapa meja tersebut, dan juga terdapat informasi meja tersebut bisa ditempati untuk berapa orang. contoh  nama meja "meja ku 1" terdapat pada "lantai 2", dan " tersedia untuk 4 orang" . </p>
            <p> <b>  langkah menambahkan daftar meja sebagai berikut:</b></p>
            <p> klik menu atur meja → klik tambah →isi form tambah meja → simpan</p>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p>'
        ]);

        DB::table('menus')->insert([
            'name' => 'Satuan Ukur',
            'menu_type_id' => 1,
            'menu_group_id' => Constant::$GROUP_PENGATURAN_VENDOR,
            'navigation_to' => '/unit-of-measurement/',
            'icon_url' => 'fas fa-balance-scale',
            'android_icon' => '@drawable/ic_balance_scale_solid',
            'order' => 28
        ]);

        DB::table('menus')->insert([
            'name' => 'Bank',
            'menu_type_id' => 1,
            'menu_group_id' => Constant::$GROUP_PENGATURAN_VENDOR,
            'navigation_to' => '/bank/',
            'icon_url' => 'fas fa-credit-card',
            'android_icon' => '',
            'order' => 29
        ]);

        DB::table('menus')->insert([
            'name' => 'Jenis Penjualan',
            'menu_type_id' => 1,
            'menu_group_id' => Constant::$GROUP_PENGATURAN_VENDOR,
            'navigation_to' => '/selling-type/',
            'icon_url' => 'fas fa-ticket-alt',
            'android_icon' => '',
            'order' => 30
        ]);

        DB::table('menus')->insert([
            'name' => 'Kategori Produk',
            'menu_group_id' => 3,
            'menu_type_id' => 2,
            'navigation_to' => '/product-category/',
            'icon_url' => 'fas fa-clipboard-list',
            'android_icon' => '@drawable/ic_clipboard_list_solid',
            'order' => 4,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Menu kategori produk</b> digunakan apabila produk/jasa yang sama memiliki kategori/jenis yang sama maka bisa menambahkan daftar kategori produk. ini bertujuan untuk mengelompokan produk barang/jasa sehingga lebih mudah dalam pencarian dan sebagainya. <B>Contoh:</B> kategori produk &quotkopi&quot sehingga nanti pada saat kita menambahkan produk &quotCoffee latte&quot bisa ditambahkan ke kategori &quotkopi&quot yang sudah dibuat sebelumnya.</p>
            <p> <b>  Langkah membuat daftar kategori produk/jasa sebagai berikut: </b></p>
            <p> klik menu kategori produk → klik tambah → isi form tambah kategori produk → klik simpan.</p>
            <p><b> Video tutorial bisa dilihat di:<a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a>'
        ]);

        DB::table('menus')->insert([
            'name' => 'Atur Kendaraan',
            'menu_group_id' => Constant::$GROUP_PENGATURAN,
            'menu_type_id' => 2,
            'navigation_to' => '/vehicle/',
            'icon_url' => 'fas fa-truck',
            'android_icon' => '@drawable/ic_truck_solid',
            'order' => 6,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Menu Atur kendaraan</b> bertujuan untuk mengatur & menambahkan daftar kendaraan pada outlet kita.</p>
            <p> <b> langkah menambahkan daftar kendaraan sebagai berikut:  </b></p>
            <p>klik menu atur kendaraan →isi form atur kendaraan → klik simpan </p>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p>'
        ]);

        DB::table('menus')->insert([
            'name' => 'Tipe Kendaraan',
            'menu_type_id' => 1,
            'menu_group_id' => Constant::$GROUP_PENGATURAN_VENDOR,
            'navigation_to' => '/vehicle-type/',
            'icon_url' => 'fas fa-truck',
            'android_icon' => '',
            'order' => 33
        ]);

        DB::table('menus')->insert([
            'name' => 'Kategori Pelanggan',
            'menu_group_id' => 2,
            'menu_type_id' => 2,
            'navigation_to' => '/customer-type/',
            'icon_url' => 'fas fa-users',
            'android_icon' => '@drawable/ic_users_solid',
            'order' => 3,
            'description' => '
            <span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Menu tipe pelanggan</b> kita bisa menambahkan daftar kategori pelanggan agar lebih mudahkan kita untuk dapat mengklasifikasikan/mengelompokan kedalam tipe pelanggan. contoh: pelanggan premium, pelanggan sekolahan, pelanggan kantoran, dan sebagainya.  </p>
            <p> <b> Langkah untuk menambah daftar Pelanggan sebagai berikut: </b></p>
            <p>  klik menu Tipe Pelanggan → klik tambah → isi form tambah daftar pelanggan → klik simpan. </p>
            <p><b> Video tutorial bisa dilihat di:</b> <a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p>
            '
        ]);

        DB::table('menus')->insert([
            'name' => 'Metode Pembayaran',
            'menu_type_id' => 1,
            'menu_group_id' => Constant::$GROUP_PENGATURAN_VENDOR,
            'navigation_to' => '/payment-method/',
            'icon_url' => 'fas fa-money-bill-wave',
            'android_icon' => '',
            'order' => 35
        ]);

        DB::table('menus')->insert([
            'name' => 'Profil Akun',
            'menu_group_id' => Constant::$GROUP_OTHER,
            'menu_type_id' => 2,
            'is_disabled_when_expired' => 0,
            'navigation_to' => '/profile-management/',
            'icon_url' => 'fas fa-user-tie',
            'android_icon' => '@drawable/ic_user_tie_solid',
            'order' => 1
        ]);

        DB::table('menus')->insert([
            'name' => 'Helpdesk',
            'menu_group_id' => Constant::$GROUP_OTHER,
            'menu_type_id' => 2,
            'is_disabled_when_expired' => 0,
            'navigation_to' => 'https://api.whatsapp.com/send/?phone=6281211177447',
            'icon_url' => 'fab fa-whatsapp text-success',
            'android_icon' => '@drawable/ic_whatsapp_brands',
            'order' => 2
        ]);

        // vendor menu

        DB::table('menus')->insert([
            'name' => 'Billing Outlet',
            'menu_type_id' => 1,
            'menu_group_id' => Constant::$GROUP_MANAGEMENT_CLIENT,
            'navigation_to' => '/manage-billing/',
            'icon_url' => 'fas fa-file-invoice-dollar',
            'order' => 1
        ]);

        DB::table('menus')->insert([
            'name' => 'Pesan',
            'menu_type_id' => 1,
            'menu_group_id' => Constant::$GROUP_MANAGEMENT_CLIENT,
            'navigation_to' => '/message-vendor/',
            'icon_url' => 'fas fa-envelope',
            'order' => 4
        ]);

        DB::table('menus')->insert([
            'name' => 'Manage Outlet',
            'menu_type_id' => 1,
            'menu_group_id' => Constant::$GROUP_MANAGEMENT_CLIENT,
            'navigation_to' => '/manage-outlet/',
            'icon_url' => 'fas fa-store-alt',
            'order' => 2
        ]);

        DB::table('menus')->insert([
            'name' => 'Login Image',
            'menu_type_id' => 1,
            'menu_group_id' => Constant::$GROUP_PENGATURAN_VENDOR,
            'navigation_to' => '/splash-screen-image/',
            'icon_url' => 'fas fa-file-image',
            'order' => 4
        ]);
        // ============== setting vendor ================
        DB::table('menus')->insert([
            'name' => 'Info Outlet',
            'menu_type_id' => 1,
            'menu_group_id' => Constant::$GROUP_MANAGEMENT_CLIENT,
            'navigation_to' => '/outlet/',
            'icon_url' => 'fas fa-store',
            'order' => 5,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Menu Info Outlet</b> bertujuan untuk menampilkan informasi terkait outlet, mulai dari gambar outlet,nama outlet, nama perusahaan, telepon, alamat outlet, deskripsi, pajak, dan status berlangganan. di menu ini kita juga bisa edit info terkait outlet, dan bisa membuat kode QR outlet.</p>
            <p> <b>  langkah edit outlet sebagai berikut: </b></p>
            <p> klik menu info outlet  →  lalau klik edit outlet  →  lalu isi form  ubah info outlet→ klik simpan</p>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p>'
        ]);

        DB::table('menus')->insert([
            'name' => 'Profil Akun',
            'menu_type_id' => 1,
            'menu_group_id' => Constant::$GROUP_PENGATURAN_VENDOR,
            'navigation_to' => '/profile-management/',
            'icon_url' => 'fas fa-user-tie',
            'order' => 6
        ]);

        DB::table('menus')->insert([
            'name' => 'Bank',
            'menu_type_id' => 1,
            'menu_group_id' => Constant::$GROUP_PENGATURAN_VENDOR,
            'navigation_to' => '/bank/',
            'icon_url' => 'fas fa-credit-card',
            'order' => 7
        ]);

        DB::table('menus')->insert([
            'name' => 'Buka & Tutup Outlet',
            'menu_group_id' => 2,
            'menu_type_id' => 2,
            'navigation_to' => '/open-close-outlet/',
            'icon_url' => 'fas fa-store',
            'android_icon' => '@drawable/ic_store_solid',
            'order' => 9,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b>menu buka & tutup outlet </b> digunakan untuk <b>membuka dan menutup outlet.</b>  membuka outlet berarti akan mengaktifkan seluruh menu/fitur, sedangkan menutup outlet berarti menonaktifkan menu kasir sehingga tidak dapat memperoses pembayaran.  </p>
            <p> <b> Video tutorial bisa dilihat di:</b<a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p> '
        ]);

        DB::table('menus')->insert([
            'name' => 'Daftar Pengiriman',
            'menu_group_id' => 2,
            'menu_type_id' => 2,
            'navigation_to' => '/delivery-list/',
            'icon_url' => 'fas fa-shipping-fast',
            'android_icon' => '@drawable/ic_shipping_fast_solid',
            'order' => 7,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Menu daftar pengiriman</b> ini kita dapat melihat daftar pengiriman yang tersedia pada outlet ini. kita bisa mencarinya dalam range waktu atau bisa dengan cara mengetiknya pada icon cari yang terletak pada pojok kanan atas.</p>
            <p> <b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p> '
        ]);

        // Master Supplier
        DB::table('menus')->insert([
            'name' => 'Riwayat Pengeluaran Stok Produk',
            'menu_type_id' => 2,
            'navigation_to' => '/sale-order-material/',
            'icon_url' => 'fas fa-clipboard-list',
            'android_icon' => '@drawable/ic_clipboard_list_solid',
            'order' => 16,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Menu stok produk</b> bermanfaat agar kita dapat melihat stok yang tersedia sehingga dapat dengan mudah untuk mengaturnya dan dapat segera membeli stok pada produk yang stoknya menipis atau bahkan habis. kita dapat membeli stok produk jika produk tersebut atur stok nya aktif. contoh: kita memiliki bahan baku "matcha"  jika kita sudah mengaktifkan stok nya maka, ketika kita melihat stok produknya masih 0 pasti akan berwarna merah dan selanjutnya yang harus kita lakukan adalah membeli stok produk tersebut. </p>
            <p> <b> Langkah membuat daftar stok produk sebagai berikut:</b></p>
            <ul>
                <li>klik menu stok produk → klik tambah → isi form tambah stok produk → klik simpan. </li>
                <li>atau jika hanya ingin membeli satu produk tertentu saja bisa langsung klik icon bertuliskan beli stok → isi form beli stok produk → klik simpan.</li>
            </ul>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p> '
        ]);

        // Master Membership
        DB::table('menus')->insert([
            'name' => 'Daftar Membership',
            'menu_group_id' => 2,
            'menu_type_id' => 2,
            'navigation_to' => '/membership/',
            'icon_url' => 'fas fa-id-card-alt',
            'android_icon' => '@drawable/ic_id_card_alt_solid',
            'order' => 4,
            'description' => '<span <a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a>> Hai sobat UMKM </span>
            <p> &emsp; <b> Menu Daftar Keanggotaan</b> bertujuan untuk menambah daftar keanggotaan/membership. hanya dengan mengisi tanggal daftar, nama pelanggan yang sudah terdaftar atau bisa menambahkan pelanggan baru, dan tipe member sudah bisa menambah daftar keanggotan/membership. contoh: tanggal daftar "21/12/2021", lalu pilih pelanggan misal "mila", lalu tipe membernya misal "general" lalu klik simpan.</p>
            <p> <b>Langkah membuat daftar keanggotaan sebagai berikut: </b></p>
            <p>  klik menu daftar keanggotaan → klik tambah → isi form tambah anggota→ klik simpan  </p>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p> '
        ]);

        // Order Status
        DB::table('menus')->insert([
            'name' => 'Daftar Pesanan produksi',
            'menu_group_id' => 7,
            'menu_type_id' => 2,
            'navigation_to' => '/product-status/',
            'icon_url' => 'fas fa-tasks',
            'android_icon' => '@drawable/ic_tasks_solid',
            'order' => 1,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Kode Daftar Pesanan Produksi</b>digunakan untuk melihat & memantau daftar pesanan produks pada bagian dapur dan bar, dari mulai masih berstatus pesanan baru&diproses sampai dengan pesanan yang sudah selesai diproses. </p>
            <p> <b>Langkah melihat daftar pesanan produksi sebagai berikut:</b></p>
            <p>klik menu daftar pesanan produks → klik dapur/bar → lalu kita bisa memilih pada pojok kanan atas dengan pilihan (pesanan baru&diproses, selesai diproses, dan semua.</p>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p> '
        ]);

        // Order Status
        DB::table('menus')->insert([
            'name' => 'Atur Tujuan Print',
            'menu_group_id' => 7,
            'menu_type_id' => 2,
            'navigation_to' => '/split-printer/',
            'icon_url' => 'fas fa-print',
            'android_icon' => '@drawable/ic_baseline_print_24',
            'order' => 2,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Kode Atur Tujuan Print</b>  , jadi kita tidak perlu repot repot bulak balik ke dapur dan bar untuk memberikan pesanan, dan akan lebih meminimalisir kesalahan dan keterlambatan dalam proses pembuatan. </p>
            <p> <b>Langkah langkah mengatur tujuan print produk sebagai berikut: </b></p>
            <p> cari nama produk → kemudian pilih produk yang akan dipindahkan tujuan printnya →
                        lalu klik icon ">>" yang berwarna ungu untuk memindahkan ke printer bar(ke sebelah kanan), atau pilih "<<" untuk memindahkan ke printer dapur(sebelah kiri)</p>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p> '
        ]);

        DB::table('menus')->insert([
            'name' => 'Varian Produk',
            'menu_group_id' => 3,
            'menu_type_id' => 2,
            'navigation_to' => '/product-variance/',
            'icon_url' => 'fas fa-shopping-basket',
            'android_icon' => '@drawable/ic_shopping_basket_solid',
            'order' => 2,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Menu Varian produk</b> digunakan apabila produk/jasa yang sama memiliki variasi berbeda dan untuk setiap variasi bisa memiliki harga jual berbeda. Contoh produk kopi memiliki variasi panas dan dingin, contoh lain produk t-shirt memiliki variasi warna merah, hijau, biru, putih dan hitam, contoh lain lagi jasa pangkas rambut memiliki variasi pria, wanita dan anak. Kita bisa cukup membuat satu produk saja dengan berbagai varian.</p>
            <p> <b> Langkah membuat varian produk/jasa sebagai berikut:</b></p>
            <p> klik menu produk → klik tambah → isi form tambah varian produk → klik simpan. </p>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p>'
        ]);

        DB::table('menus')->insert([
            'name' => 'Riwayat Bahan Baku',
            'menu_group_id' => 0,
            'menu_type_id' => 2,
            'navigation_to' => '/sale-order/',
            'icon_url' => 'fas fa-box-tissue',
            'android_icon' => '@drawable/ic_box_tissue_solid',
            'order' => 0
        ]);

        DB::table('menus')->insert([
            'name' => 'Laporan Penjualan',
            'menu_group_id' => 0,
            'menu_type_id' => 2,
            'navigation_to' => '/reporting/selling-report-variance.php',
            'android_icon' => '@drawable/ic_file_solid',
            'icon_url' => 'fas fa-file',
            'order' => 0,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Menu Laporan COGS</b>  bertujuan untuk melihat laporan COGS pada outlet, Ddisini kita dapat menyaringnya berdasarkan waktu yaitu seminggu terakhir, hari ini, bulan ini, bulan kemarin, tahun ini, dan periode. kita juga dapat melihat total penjuan, produk tertinggi, produk terendah, order tertinggi, order terendah, dan total laba. tidak lupa juga kita bisa mengekspor laporan COGS dalam berbagai format, mulai dari format Excel, PDF, dan Print.   </p>
            <p> <b> langkah mengekspor laporan COGS sebagai berikut: </b></p>
            <p> klik menu Laporan COGS → klik Ekspor → lalu pilih format ekspor yang disediakan → klik save</p>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p> '
        ]);

        // DB::table('menus')->insert([
        //     'name' => 'Laporan Pengeluaran',
        //     'menu_type_id' => 2,
        //     'navigation_to' => '/reporting/expense-report.php',
        //     'icon_url' => 'fas fa-file',
        //     'order' => 11
        // ]);

        // Master Referal Code
        DB::table('menus')->insert([
            'name' => 'Kode Referal Pemasaran',
            'menu_group_id' => 6,
            'menu_type_id' => 2,
            'navigation_to' => '/referal-code/',
            'icon_url' => 'fas fa-ad',
            'android_icon' => '@drawable/ic_ad_solid',
            'order' => 3,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Kode Referal Pemasaran</b> bertujuan untuk membuat kode referal dari mitra pemasaran, kode referal merupakan kode unik kepemilikan bahwa kode referal itu memang benar punya mitra pemasaran yang bersangkutan. pada kode referal ini kodenya bisa diacak/dibuat sesuka hati, bisa membuat diskon pelanggan nya dalam bentuk persen(%), dan bisa mengatur profit share atau bagi hasil kepada si mitra pemasaran tersebut bisa dalam persentase ataupun nominal </p>
            <p> <b>Langkah membuat kode referal pemasaran sebagai berikut: </b></p>
            <p> referal pemasaran sebagai berikut: klik menu kode referal pemasaran  → klik tambah → isi form tambah kode referal pemasaran → klik simpan </p>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p> '
        ]);

        // Master Marketing Partner
        DB::table('menus')->insert([
            'name' => 'Mitra Pemasaran',
            'menu_group_id' => 6,
            'menu_type_id' => 2,
            'navigation_to' => '/marketing-partner/',
            'icon_url' => 'fas fa-handshake',
            'android_icon' => '@drawable/ic_handshake_solid',
            'order' => 2,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Menu menu Mitra Pemasaran</b> bertujuan untuk menambahkan daftar mitra pemasaran untuk toko/outlet kita, mulai dari staff yang bekerja di outlet atau influencer untuk membantu memasarkan dan mempromosikan outlet kita, nantinya mitra pemasaran kita bisa membuat kode referal untuk digunakan oleh pelanggan dan semakin banyak kode referal tersebut digunakan maka nantinya saldo fee yg di dapatkan mitra pemasaran dari referal itu akan semakin banyak. </p>
            <p> <b>Langkah membuat daftar mitra pemasaran sebagai berikut: </b></p>
            <p> klik menu mitra pemasaran → klik tambah → isi form tambah daftar mitra pemasaran→ klik simpan  </p>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p> '
        ]);

        DB::table('menus')->insert([
            'name' => 'Stok Produk',
            'menu_group_id' => 3,
            'menu_type_id' => 2,
            'navigation_to' => '/product-stock/',
            'icon_url' => 'fas fa-boxes',
            'android_icon' => '@drawable/ic_boxes_solid',
            'order' => 5,
            'description' => '<h3> Hai sobat UMKM </h3>
            <p> &emsp; <b> Menu Stok Produk</b> bermanfaat agar kita dapat melihat stok yang tersedia sehingga dapat dengan mudah untuk mengaturnya dan dapat segera membeli stok pada produk yang stoknya menipis atau bahkan habis. Kita dapat membeli stok produk jika produk tersebut atur stok nya aktif. Contoh: kita memiliki bahan baku "matcha" jika kita sudah mengaktifkan stok nya maka, ketika kita melihat stok produknya masih 0 pasti akan berwarna merah dan selanjutnya yang harus kita lakukan adalah membeli stok produk tersebut. </p>
            <p> <b> Langkah membuat daftar stok produk sebagai berikut:</b></p>
            <ul>
            <li>klik menu stok produk → klik tambah → isi form tambah stok produk → klik simpan. </li>
            <li>atau jika hanya ingin membeli satu produk tertentu saja bisa langsung klik icon bertuliskan beli stok → isi form beli stok produk → klik simpan.</li>
            </ul>
            <p><b> Video tutorial bisa dilihat di:</b>www.youtube.com/abdc</p>'
        ]);

        DB::table('menus')->insert([
            'name' => 'Riwayat Stok Produk',
            'menu_group_id' => 3,
            'menu_type_id' => 2,
            'navigation_to' => '/purchase-order-material/',
            'icon_url' => 'fas fa-clipboard-list',
            'android_icon' => '@drawable/ic_clipboard_list_solid',
            'order' => 6,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Menu riwayat stok produk</b>  berfungsi untuk <b> melihat & memantau pemasukan dan pengeluaran seluruh stok pada suatu produk.</b> pada menu ini tertera banyaknya jumlah stok masuk dan jumlah banyaknya stok keluar, dan  juga tertera jumlah stok masuk dan nominal jumlah stok keluarnya jika diakumulasikan dengan rupiah., dan masih banyak lagi </p>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p>'
        ]);

        DB::table('menus')->insert([
            'name' => 'Supplier',
            'menu_group_id' => 4,
            'menu_type_id' => 2,
            'navigation_to' => '/supplier/',
            'icon_url' => 'fas fa-people-carry',
            'android_icon' => '@drawable/ic_people_carry_solid',
            'order' => 1,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Menu supplier</b>  digunakan untuk <b> menginput daftar supplier</b>, untuk memudahkan kita ketika ingin membeli bahan baku/stok produk yang sudah memiliki tempat langganan. contoh: misal nama supplier tempat kita membeli bahan baku/stok produk keperluan membuat kopi yaitu dari supplier "rumah kopi" setelah itu kita masukan nomor handphone supplier kemudian simpan. </p>
            <p> <b>Langkah membuat daftar supplier sebagai berikut:</b></p>
            <p> klik menu supplier → klik tambah supplier → isi form tambah daftar supplier → klik simpan.</p>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p>'
        ]);

        DB::table('menus')->insert([
            'name' => 'Resep',
            'menu_group_id' => 4,
            'menu_type_id' => 2,
            'navigation_to' => '/product-recipe/',
            'icon_url' => 'fas fa-clipboard-list',
            'android_icon' => '@drawable/ic_clipboard_list_solid',
            'order' => 3,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Menu resep</b>  bermanfaat untuk kita sebagai pemilik untuk membuat catatan resep/daftar produk dengan bahan baku. </p>
            <p> <b> Langkah membuat daftar produk dengan bahan baku produksi sebagai berikut:</b></p>
            <p>  klik menu resep → klik tambah produk → isi form tambah produk → klik simpan. </p>
            <p> <b>  langkah untuk menambahkan resepnya yaitu:</b></p>
            <p>  klik menu resep → cari produk yang ingin deitambahkan resepnya → klik tambah resep pada bagian sebelah kanan produk → lalu klik tambah bahan/resep → klik tambahkan → lalu pilih jumlah material → klik ok</p>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p> '
        ]);

        DB::table('menus')->insert([
            'name' => 'Kas Kecil',
            'menu_group_id' => 0,
            'menu_type_id' => 2,
            'navigation_to' => '/cashflow/',
            'icon_url' => 'fas fa-money-bill-wave',
            'android_icon' => '@drawable/ic_money_bill_wave_solid',
            'order' => 0,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Kode Kas Kecil</b>digunakan untuk menambahkan pencatatan pengeluaran dan pemasukan outlet yang bersifat kas kecil. pada menu ini kita bisa melihat daftar kas kecil dari mulai data hari ini, minggu ini, bulan ini, dan masih banyak lagi. di menu ini juga kita bisa melihat grafik analisa biaya kas kecil dai mulai seminggu terakhir, bulan ini, bahkan tahun ini. </p>
            <p> <b> langkah menambahkan kas kecil sebagai berikut:</b></p>
            <p> klik menu kas kecil → klik tambah → isi form taqmbah data kas → klik simpan</p>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p> '
        ]);

        DB::table('menus')->insert([
            'name' => 'Website Self Service',
            'menu_group_id' => 9,
            'menu_type_id' => 2,
            'navigation_to' => '/form-template/',
            'icon_url' => 'fas fa-pager',
            'android_icon' => '@drawable/ic_pager_solid',
            'order' => 1,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Menu Website Self Service</b>bertujuan untuk melihat menu melalui website self service, jadi pembeli bisa memsannya melalui website self service saja tanpa harus ke kasir, jadi sangat cocok digunakan pada saat pandemi seperti ini.</p>
            <p> <b>  langkah membuat website self service sebagai berikut:</b></p>
            <p>klik menu website self service → ketik lah kata kata yang akan tampil pada teks berjalan → iklik simpan → lalu ubah gambar sesuai dengan yang diinginkan → klik lihat priview </p>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p> '
        ]);

        DB::table('menus')->insert([
            'name' => 'Cetak QR Code',
            'menu_group_id' => 9,
            'menu_type_id' => 2,
            'navigation_to' => '/print-qrcode/',
            'icon_url' => 'fas fa-qrcode',
            'android_icon' => '@drawable/ic_qrcode_solid',
            'order' => 2,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Menu cetak QR code</b>bertujuan untuk mencetak QR code meja yang ingin ditempati. </p>
            <p> <b>langkah mencetak QR code sebagai berikut: </b></p>
            <p>klik menu cetak QR code →  cari meja yang diinginkan →  klik download</p>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p> '
        ]);

        DB::table('menus')->insert([
            'name' => 'Atur Printer',
            'menu_group_id' => Constant::$GROUP_PENGATURAN,
            'menu_type_id' => 2,
            'navigation_to' => '/printer-setting/',
            'icon_url' => 'fas fa-print',
            'android_icon' => '@drawable/ic_baseline_print_24',
            'shortcut_icon' => '@raw/shortcut_printer',
            'order' => 3,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Menu Atur printer</b> ini hanya berlaku pada apps android saja. menu ini bertujuan untuk mengatur printer mana yang akan digunakan untuk memprint menu. misal pada pesanan makanan akan di print ke printer dapur, sedangkan untuk pesanan minuman akan di print ke printer bar </p>
            <p> <b> langkah untuk mengaktifkan printer produksi sebagai berikut: </b></p>
            <p> pilih menu atur printer → klik aktifkan printer dengan cara klik toggle buton yang bertuliskan non-aktif sampai berubah menjadi warna biru dan bertuliskan aktif → isi pengaturan pada printer yang akan digunakan → klik simpan</p>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p>'
        ]);

        DB::table('menus')->insert([
            'name' => 'Atur Pin Outlet',
            'menu_group_id' => Constant::$GROUP_PENGATURAN,
            'menu_type_id' => 2,
            'navigation_to' => '/outlet-pin/',
            'icon_url' => 'fas fa-lock',
            'android_icon' => '@drawable/ic_lock_solid',
            'order' => 5,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Menu Atur pin outlet</b> bertujuan untuk mengatur/merubah pin outlet. yang berguna untuk membuka/menutup outlet dan lain sebagainya, pin outlet lama adalah pin random yang dibuat oleh sistem, dan disini kita dapat membuat pin baru yang sesuai dengan keinginan kita.</p>
            <p> <b> langkah atur pin outlet sebagai berikut: </b></p>
            <p>klik menu atur pin outlet  →isi form atur pin outlet → klik simpan perubahan</p>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p>'
        ]);

        DB::table('menus')->insert([
            'name' => 'Atur Fitur Outlet',
            'menu_group_id' => Constant::$GROUP_PENGATURAN,
            'menu_type_id' => 2,
            'navigation_to' => '/outlet-features/',
            'icon_url' => 'fas fa-cogs',
            'android_icon' => '@drawable/ic_cogs_solid',
            'order' => 7,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Menu atur fitur outlet</b> bertujuan untuk mengatur fitur & tampilan pada outlet. mulai dari memilih tema menu yang tersedia yaitu kedai kopi/restoran, retail, laundry, cucian mobil, dan barbershop/salon. dan juga bisa mengatur fitur apa saja yang tampil pada bagian kanan atas outlet.</p>
            <p> <b>langkah mengatur fitur outlet sebagai berikut:</b></p>
            <p>klik menu atur fitur outlet → pilih atur tema menu yang tersedia → pilih atur fitur yang ingin diaktifkan/non aktifkan →  klik simpan </p>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p>'
        ]);

        DB::table('menus')->insert([
            'name' => 'Interaksi',
            'menu_type_id' => 1,
            'menu_group_id' => Constant::$GROUP_MANAGEMENT_CLIENT,
            'navigation_to' => '/interaction/',
            'icon_url' => 'fas fa-headset',
            'order' => 2
        ]);

        DB::table('menus')->insert([
            'name' => 'Quotation',
            'menu_group_id' => 5,
            'menu_type_id' => 2,
            'navigation_to' => '/quotation/',
            'icon_url' => 'fas fa-file-signature',
            'android_icon' => '@drawable/ic_file_signature_solid',
            'order' => 1,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Menu Quotation</b> digunakan untuk menambah daftar quotation atau pencatatan pesanan yang melalui back office, yang nantinya daftar dari quotation tersebut bisa digunakan untuk daftar sales order, yang nantinya digunakan untuk delivery order/daftar surat jalan.</p>
            <p> <b>Langkah membuat daftar quotation sebagai berikut: </b></p>
            <p> klik menu quotation → klik tambah → isi form tambah quotation → klik simpan </p>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p> '
        ]);

        DB::table('menus')->insert([
            'name' => 'Sales Order',
            'menu_group_id' => 5,
            'menu_type_id' => 2,
            'navigation_to' => '/order-transaction/',
            'icon_url' => 'fas fa-file-contract',
            'android_icon' => '@drawable/ic_file_contract_solid',
            'order' => 2,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Menu sales order</b> digunakan untuk menambahkan daftar sales order, pemesanan melalui sales order tercatat/terdata dari sorce "back office". contoh kita klik icon tambah lalu mengisi form sales order, kemudian tambah item, kemudian klik simpan. maka sales order yang tertera adalah tanggal dibuat sales order, lalu nomor sales ordernya, nama pelanggan, total sesuadah pajak, source nya adalah"Back Office" dan statusnya apakah sudah dilunasi atau belum.</p>
            <p> <b>Langkah membuat daftar sales order sebagai berikut:</b></p>
            <p> klik menu sales order → klik tambah → isi form daftar sales order → klik simpan  </p>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p> '
        ]);

        DB::table('menus')->insert([
            'name' => 'Delivery Order',
            'menu_group_id' => 5,
            'menu_type_id' => 2,
            'navigation_to' => '/delivery-order/',
            'icon_url' => 'fas fa-file-invoice',
            'android_icon' => '@drawable/ic_file_invoice_solid',
            'order' => 3,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Menu Delivery Order</b> digunakan untuk menambahkan daftar surat jalan . contoh: pada 2021-12-15 dengan no surat jalan DO-20211215001 atas nama pelanggan James beserta alamat dan satatus surat jalannya. pada menu ini kita  bisa melihat detail informasi terkait daftar surat jalan yang ada, mengubahnya,  menghapus, bahkan untuk print surat jalan.</p>
            <p> <b>Langkah membuat daftar delivery order sebagai berikut:</b></p>
            <p>  klik menu delivery order → klik tambah → isi form tambah surat jalan → klik simpan  </p>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p> '
        ]);

        DB::table('menus')->insert([
            'name' => 'Invoice',
            'menu_group_id' => 5,
            'menu_type_id' => 2,
            'navigation_to' => '/invoice/',
            'icon_url' => 'fas fa-file-invoice-dollar',
            'android_icon' => '@drawable/ic_file_invoice_dollar_solid',
            'order' => 4,
            'description' => '<span style="font-size: 17px;font-weight: 600;">Hai sobat UMKM </span>
            <p> &emsp; <b> Menu Invoice</b>  bertujuan agar kita dapat melihat daftar sales invoice, kita bisa mencarinya berdasarkan dari waktu ke waktu atau dengan klik pada menu cari yang terletak dipojok kanan atas, dan bisa juga me-reset hasil pencarian kita sebelumnya agar dapat kembali ke tampilan awal dengan cara klik icon reset yang berwarna merah.</p>
            <p> <b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p>'
        ]);

        DB::table('menus')->insert([
            'name' => 'Rekening Bank',
            'menu_group_id' => 8,
            'menu_type_id' => 2,
            'navigation_to' => '/bank-account/',
            'icon_url' => 'fas fa-money-bill-wave',
            'android_icon' => '@drawable/ic_file_invoice_dollar_solid',
            'order' => 5,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> menu Rekening Bank</b>bertujuan untuk menambah daftar rekening bank yang digunakan untuk mentransfer pembayaran dengan metode transfer bank pada menu kasir, jadi pilihan bank yang akan muncul adalah pilihan bank yang terdaftar pada menu daftar rekening bank ini.</p>
            <p> <b> langkah menambahkan Rekening Bank sebagai berikut:</b></p>
            <p> klik menu rekening bank → klik tambah → isi form tambah rekening bank → klik simpan</p>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p> '
        ]);

        DB::table('menus')->insert([
            'name' => 'Laporan Komisi Pegawai',
            'menu_group_id' => 11,
            'menu_type_id' => 2,
            'navigation_to' => '/employee-commission/',
            'icon_url' => 'fas fa-file-invoice-dollar',
            'android_icon' => '@drawable/ic_file_invoice_dollar_solid',
            'order' => 6,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Menu Laporan komisi pegawai </b>bertujuan untuk menampilkan dan melihat jumlah komisi yang didapatkan oleh pegawai tertentu, dan nantinya komisi tersebut dapat di claim oleh pegawai yang bersangkutan. contoh: pada pegawai atas nama marsha komisinya tertera sebesar 50.000 nah nanti marsha bisa claim komisi tersebut sekaligus atau hanya sebagian.</p>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p>'
        ]);

        DB::table('menus')->insert([
            'name' => 'Komisi Pegawai & Reseller',
            'menu_group_id' => 3,
            'menu_type_id' => 2,
            'navigation_to' => '/product-commission/',
            'icon_url' => 'fas fa-file-invoice-dollar',
            'android_icon' => '@drawable/ic_file_invoice_dollar_solid',
            'order' => 3
        ]);

        DB::table('menus')->insert([
            'name' => 'Central Dashboard',
            'menu_group_id' => Constant::$GROUP_DASHBOARD,
            'menu_type_id' => 2,
            'is_disabled_when_expired' => 0,
            'navigation_to' => '/company-page/',
            'icon_url' => 'fas fa-home',
            'android_icon' => '@drawable/ic_home',
            'order' => 1
        ]);

        // logout for user
        DB::table('menus')->insert([
            'name' => 'Logout',
            'menu_group_id' => Constant::$GROUP_OTHER,
            'menu_type_id' => 2,
            'is_disabled_when_expired' => 0,
            'navigation_to' => '/log-out/',
            'icon_url' => 'fas fa-sign-out-alt text-danger',
            'android_icon' => '@drawable/ic_sign_out_alt_solid',
            'order' => 4
        ]);

        // logout for vendor
        DB::table('menus')->insert([
            'name' => 'Logout',
            'menu_type_id' => 1,
            'menu_group_id' => Constant::$GROUP_PENGATURAN_VENDOR,
            'navigation_to' => '/log-out/',
            'icon_url' => 'fas fa-sign-out-alt text-danger',
            'android_icon' => '@drawable/ic_sign_out_alt_solid',
            'order' => 50
        ]);

        // stock opname
        DB::table('menus')->insert([
            'name' => 'Stock Opname',
            'menu_group_id' => 3,
            'menu_type_id' => 2,
            'navigation_to' => '/stock-opname/',
            'icon_url' => 'fas fa-warehouse',
            'android_icon' => '@drawable/ic_warehouse_solid',
            'order' => 7,
            'description' => '<span style="font-size: 17px;font-weight: 600;"> Hai sobat UMKM </span>
            <p> &emsp; <b> Menu stok opname </b>bertujuan bertujuan untuk melakukan pengecekan antara stok yang berada di gudang(fisik) dengan stok yang ada di sistem.</p>
            <p> <b>langkah menambahkan stok opname sebagai berikut: </b></p>
            <p>klik menu stok opname → klik tambah → isi form tambah daftar stok opname → klik selesai → klik ubah → klik update pada produk yg dipilih → tambahkan stok fisik → klik simpan</p>
            <p><b> Video tutorial bisa dilihat di:</b><a href="https://www.youtube.com/kasair" target="_blank"> https://www.youtube.com/kasair</a></p>'
        ]);

        // voucher berlangganan
        DB::table('menus')->insert([
            'name' => 'Voucher Langganan',
            'menu_group_id' => Constant::$GROUP_OUTLET,
            'menu_type_id' => 2,
            'is_disabled_when_expired' => 0,
            'navigation_to' => '/subscription-voucher/',
            'icon_url' => 'fas fa-ticket-alt',
            'android_icon' => '@drawable/ic_ticket_alt_solid',
            'order' => 5
        ]);

        // komisi outlet
        DB::table('menus')->insert([
            'name' => 'Komisi Outlet',
            'menu_type_id' => 1,
            'menu_group_id' => Constant::$GROUP_MANAGEMENT_CLIENT,
            'navigation_to' => '/manage-company-referal/',
            'icon_url' => 'fas fa-store',
            'order' => 2
        ]);

        // sales retur
        DB::table('menus')->insert([
            'name' => 'Sales Retur',
            'menu_type_id' => 2,
            'menu_group_id' => Constant::$GROUP_PENJUALAN,
            'navigation_to' => '/selling-return/',
            'icon_url' => 'fas fa-cart-arrow-down',
            'android_icon' => '@drawable/ic_cart_arrow_down_solid',
            'order' => 5
        ]);

        // tutorial
        DB::table('menus')->insert([
            'name' => 'Tutorial Kasair',
            'menu_group_id' => Constant::$GROUP_OTHER,
            'menu_type_id' => 2,
            'is_disabled_when_expired' => 0,
            'navigation_to' => 'https://tinyurl.com/kasairtutorial',
            'icon_url' => 'fab fa-youtube',
            'android_icon' => '@drawable/ic_youtube_brands',
            'order' => 3
        ]);

        // tax & discount settings
        DB::table('menus')->insert([
            'name' => 'Atur Pajak & Diskon',
            'menu_group_id' => Constant::$GROUP_PENGATURAN,
            'menu_type_id' => 2,
            'navigation_to' => '/tax-setting/',
            'icon_url' => 'far fa-cogs',
            'android_icon' => '@drawable/ic_cogs_solid',
            'order' => 8
        ]);

        // online reseller report
        DB::table('menus')->insert([
            'name' => 'Laporan Penjualan Online Reseller',
            'menu_group_id' => Constant::$GROUP_LAPORAN,
            'menu_type_id' => 2,
            'navigation_to' => '/reporting/selling-commission-report.php',
            'icon_url' => 'fas fa-file',
            'android_icon' => '@drawable/ic_file_solid',
            'order' => 2
        ]);

        // stock opname report
        DB::table('menus')->insert([
            'name' => 'Laporan Stock Opname',
            'menu_group_id' => Constant::$GROUP_LAPORAN,
            'menu_type_id' => 2,
            'navigation_to' => '/stock-opname-report/',
            'icon_url' => 'fas fa-file',
            'android_icon' => '@drawable/ic_file_solid',
            'order' => 7
        ]);

        // stock opname report
        DB::table('menus')->insert([
            'name' => 'Kategori Pengeluaran',
            'menu_group_id' => Constant::$GROUP_KEUANGAN,
            'menu_type_id' => 2,
            'navigation_to' => '/expense-type/',
            'icon_url' => 'fas fa-receipt',
            'android_icon' => '@drawable/ic_receipt_solid',
            'order' => 3
        ]);

        // access right
        DB::table('menus')->insert([
            'name' => 'Atur Hak Akses',
            'menu_group_id' => Constant::$GROUP_PENGATURAN,
            'menu_type_id' => 2,
            'navigation_to' => '/access-right/',
            'icon_url' => 'fas fa-tools',
            'android_icon' => '@drawable/ic_cogs_solid',
            'order' => 9
        ]);

        // uom setting
        DB::table('menus')->insert([
            'name' => 'Atur Satuan Produk',
            'menu_group_id' => Constant::$GROUP_PENGATURAN,
            'menu_type_id' => 2,
            'navigation_to' => '/uom/',
            'icon_url' => 'fas fa-balance-scale',
            'android_icon' => '@drawable/ic_cogs_solid',
            'order' => 10
        ]);

        // announcement
        DB::table('menus')->insert([
            'name' => 'Pengumuman',
            'menu_type_id' => 1,
            'menu_group_id' => Constant::$GROUP_MANAGEMENT_CLIENT,
            'navigation_to' => '/announcement/',
            'icon_url' => 'fad fa-bullhorn',
            'order' => 3
        ]);

        DB::table('menus')->insert([
            'name' => 'Daftar Penjemputan',
            'menu_group_id' => 2,
            'menu_type_id' => 2,
            'navigation_to' => '/pickup-list/',
            'icon_url' => 'fas fa-dolly-flatbed',
            'android_icon' => '@drawable/ic_dolly_flatbed_solid',
            'order' => 10,
            'description' => ''
        ]);
    }
}
