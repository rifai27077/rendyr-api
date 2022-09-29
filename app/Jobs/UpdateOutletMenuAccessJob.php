<?php

namespace App\Jobs;

use App\Models\MenuXRole;
use App\Models\Outlet;
use App\Models\OutletMenuAccess;
use Illuminate\Support\Facades\DB;

class UpdateOutletMenuAccessJob extends Job
{
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $newMenuXRole = MenuXRole::select('menu_id', 'role_id', 'is_default')->where('menu_id', 89)->get()->toArray();
        // $data = OutletMenuAccess::where('outlet_id', '!=', 1)->select('id', 'access')->get();
        // foreach ($data as $item) {
        //     $access = json_decode($item->access);
        //     $access = array_merge($access, $newMenuXRole);
        //     $db = OutletMenuAccess::find($item->id);
        //     $db->access = json_encode($access);
        //     $db->save();
        // }
        DB::table('outlet_menu_accesses')->select('id', 'access')->where('outlet_id', '!=', 1)->chunkById(100, function ($outlets) use ($newMenuXRole) {
            foreach ($outlets as $outlet) {
                $access = json_decode($outlet->access);
                $access = array_merge($access, $newMenuXRole);
                DB::table('outlet_menu_accesses')
                    ->where('outlet_id', $outlet->id)
                    ->update(['access' => json_encode($access)]);
            }
        });
    }
    
}
