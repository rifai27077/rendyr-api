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
        $db->outlet_id = 2;
        $db->workstate_type_id = 1;
        $db->name = 'Simpan';
        $db->description = 'Simpan';
        $db->save();

        $db = new Workstate;
        $db->outlet_id = 2;
        $db->workstate_type_id = 1;
        $db->name = 'Bayar';
        $db->description = 'Bayar';
        $db->save();

 
        // Delivery
        $db = new Workstate;
        $db->outlet_id = 2;
        $db->workstate_type_id = 2;
        $db->name = 'Kirim';
        $db->description = 'Kirim';
        $db->save();

        $db = new Workstate;
        $db->outlet_id = 2;
        $db->workstate_type_id = 2;
        $db->name = 'Selesai';
        $db->description = 'Selesai';
        $db->save();


        // Services
        $db = new Workstate;
        $db->outlet_id = 2;
        $db->workstate_type_id = 3;
        $db->name = 'Diterima';
        $db->description = 'Diterima';
        $db->save();
        
        $db = new Workstate;
        $db->outlet_id = 2;
        $db->workstate_type_id = 3;
        $db->name = 'Proses';
        $db->description = 'Proses';
        $db->save();

        $db = new Workstate;
        $db->outlet_id = 2;
        $db->workstate_type_id = 3;
        $db->name = 'Diambil';
        $db->description = 'Diambil';
        $db->save();

        $db = new Workstate;
        $db->outlet_id = 2;
        $db->workstate_type_id = 3;
        $db->name = 'Selesai';
        $db->description = 'Selesai';
        $db->save();

        // Reservasi
        $db = new Workstate;
        $db->outlet_id = 2;
        $db->workstate_type_id = 4;
        $db->name = 'Open';
        $db->description = 'Open';
        $db->save();

        $db = new Workstate;
        $db->outlet_id = 2;
        $db->workstate_type_id = 4;
        $db->name = 'Closed';
        $db->description = 'Closed';
        $db->save();

        $db = new Workstate;
        $db->outlet_id = 2;
        $db->workstate_type_id = 4;
        $db->name = 'Batal';
        $db->description = 'Batal';
        $db->save();


        // Billing
        $db = new Workstate;
        $db->outlet_id = 2;
        $db->workstate_type_id = 5;
        $db->name = 'Paid';
        $db->description = 'Paid';
        $db->save();

        $db = new Workstate;
        $db->outlet_id = 2;
        $db->workstate_type_id = 5;
        $db->name = 'Unpaid';
        $db->description = 'Unpaid';
        $db->save();

    }

}
