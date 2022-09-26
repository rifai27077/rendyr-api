<?php

namespace Database\Seeders;

use App\Models\Workstate;
use Illuminate\Database\Seeder;

class WorkstateSeeder extends Seeder
{

    public function run()
    {

        // Truncate Table
        Workstate::truncate();

        // Seed Table

        // Order
        $db = new Workstate;
        $db->workstate_type_id = 1;
        $db->name = 'Simpan';
        $db->description = 'Simpan';
        $db->save();

        $db = new Workstate;
        $db->workstate_type_id = 1;
        $db->name = 'Lunas';
        $db->description = 'Lunas';
        $db->save();


        // Delivery
        $db = new Workstate;
        $db->workstate_type_id = 2;
        $db->name = 'Dikirim';
        $db->description = 'Dikirim';
        $db->save();

        $db = new Workstate;
        $db->workstate_type_id = 2;
        $db->name = 'Selesai';
        $db->description = 'Selesai';
        $db->save();


        // Services
        $db = new Workstate;
        $db->workstate_type_id = 3;
        $db->name = 'Diterima';
        $db->description = 'Diterima';
        $db->save();

        $db = new Workstate;
        $db->workstate_type_id = 3;
        $db->name = 'Proses';
        $db->description = 'Proses';
        $db->save();

        $db = new Workstate;
        $db->workstate_type_id = 3;
        $db->name = 'Selesai';
        $db->description = 'Selesai';
        $db->save();

        $db = new Workstate;
        $db->workstate_type_id = 3;
        $db->name = 'Diambil';
        $db->description = 'Diambil';
        $db->save();

        // Reservasi
        $db = new Workstate;
        $db->workstate_type_id = 4;
        $db->name = 'Checked in';
        $db->description = 'Checked in';
        $db->save();

        $db = new Workstate;
        $db->workstate_type_id = 4;
        $db->name = 'Checked out';
        $db->description = 'Checked out';
        $db->save();

        $db = new Workstate;
        $db->workstate_type_id = 4;
        $db->name = 'Batal';
        $db->description = 'Batal';
        $db->save();


        // Billing
        $db = new Workstate;
        $db->workstate_type_id = 5;
        $db->name = 'Unpaid';
        $db->description = 'Unpaid';
        $db->save();

        $db = new Workstate;
        $db->workstate_type_id = 5;
        $db->name = 'Paid';
        $db->description = 'Paid';
        $db->save();

        $db = new Workstate;
        $db->workstate_type_id = 5;
        $db->name = 'Confirmed';
        $db->description = 'Confirmed';
        $db->save();

        // Updated Workstate
        $db = new Workstate;
        $db->workstate_type_id = 1;
        $db->name = 'Void';
        $db->description = 'Void';
        $db->save();

        // pick up order
        $db = new Workstate;
        $db->workstate_type_id = 6;
        $db->name = 'Belum Proses';
        $db->description = 'Belum Proses';
        $db->save();
        
        $db = new Workstate;
        $db->workstate_type_id = 6;
        $db->name = 'Sedang Penjemputan';
        $db->description = 'Sedang Penjemputan';
        $db->save();

        $db = new Workstate;
        $db->workstate_type_id = 6;
        $db->name = 'Penjemputan Sukses';
        $db->description = 'Penjemputan Sukses';
        $db->save();

        $db = new Workstate;
        $db->workstate_type_id = 6;
        $db->name = 'Penjemputan Gagal';
        $db->description = 'Penjemputan Gagal';
        $db->save();

    }

}
