<?php

namespace Database\Seeders;

use App\Models\MenuGroup;
use Illuminate\Database\Seeder;

class MenuGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // truncate
        MenuGroup::truncate();

        // seed
        $data = new MenuGroup();
        $data->name = 'Dashboard';
        $data->save();

        $data = new MenuGroup();
        $data->name = 'Bisnis & Kasir';
        $data->save();

        $data = new MenuGroup();
        $data->name = 'Produk';
        $data->save();

        $data = new MenuGroup();
        $data->name = 'Bahan Baku & Resep';
        $data->save();

        $data = new MenuGroup();
        $data->name = 'Penjualan';
        $data->save();

        $data = new MenuGroup();
        $data->name = 'Keanggotaan & Pemasaran';
        $data->save();

        $data = new MenuGroup();
        $data->name = 'Produksi & Split Printer';
        $data->save();

        $data = new MenuGroup();
        $data->name = 'Keuangan';
        $data->save();

        $data = new MenuGroup();
        $data->name = 'Self Service Order';
        $data->save();

        $data = new MenuGroup();
        $data->name = 'Laporan';
        $data->save();

        $data = new MenuGroup();
        $data->name = 'Outlet';
        $data->save();

        $data = new MenuGroup();
        $data->name = 'Pengaturan';
        $data->save();

        $data = new MenuGroup();
        $data->name = 'Lainnya';
        $data->save();
    }

}
