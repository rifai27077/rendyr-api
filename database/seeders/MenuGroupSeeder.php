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
        $data->is_showed = 1;
        $data->name = 'Dashboard';
        $data->icon = 'fad fa-tachometer-alt-fast';
        $data->is_predefined = 1;
        $data->save();

        $data = new MenuGroup();
        $data->is_showed = 1;
        $data->name = 'Bisnis & Kasir';
        $data->icon = 'fad fa-cash-register';
        $data->is_predefined = 1;
        $data->save();

        $data = new MenuGroup();
        $data->is_showed = 1;
        $data->name = 'Produk';
        $data->icon = 'fad fa-shopping-basket';
        $data->is_predefined = 1;
        $data->save();

        $data = new MenuGroup();
        $data->is_showed = 0;
        $data->name = 'Bahan Baku & Resep';
        $data->icon = 'fad fa-salad';
        $data->save();

        $data = new MenuGroup();
        $data->is_showed = 0;
        $data->name = 'Penjualan';
        $data->icon = 'fad fa-file-invoice-dollar';
        $data->save();

        $data = new MenuGroup();
        $data->is_showed = 0;
        $data->name = 'Keanggotaan & Pemasaran';
        $data->icon = 'fad fa-id-card-alt';
        $data->save();

        $data = new MenuGroup();
        $data->is_showed = 0;
        $data->name = 'Produksi & Split Printer';
        $data->icon = 'fad fa-tachometer-alt-fast';
        $data->icon = 'fad fa-hat-chef';
        $data->save();

        $data = new MenuGroup();
        $data->is_showed = 0;
        $data->name = 'Keuangan';
        $data->icon = 'fad fa-money-bill-wave';
        $data->is_predefined = 1;
        $data->save();

        $data = new MenuGroup();
        $data->is_showed = 0;
        $data->name = 'Self Service Order';
        $data->icon = 'fad fa-pager';
        $data->save();

        $data = new MenuGroup();
        $data->is_showed = 0;
        $data->name = 'Laporan';
        $data->icon = 'fad fa-file';
        $data->is_predefined = 1;
        $data->save();

        $data = new MenuGroup();
        $data->is_showed = 0;
        $data->name = 'Outlet';
        $data->icon = 'fad fa-store';
        $data->save();

        $data = new MenuGroup();
        $data->is_showed = 0;
        $data->name = 'Pengaturan';
        $data->icon = 'fad fa-cogs';
        $data->save();

        $data = new MenuGroup();
        $data->is_showed = 0;
        $data->name = 'Lainnya';
        $data->icon = 'fad fa-ellipsis-v-alt';
        $data->save();

        // vendor
        $data = new MenuGroup();
        $data->is_showed = 0;
        $data->name = 'Management Client';
        $data->save();

        $data = new MenuGroup();
        $data->is_showed = 0;
        $data->name = 'Pengaturan';
        $data->save();
    }

}
