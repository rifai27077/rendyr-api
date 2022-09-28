<?php

namespace App\Jobs;

use App\Models\MenuXRole;
use App\Models\OutletMenuAccess;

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
        $data = OutletMenuAccess::where('outlet_id', '!=', 1)->select('id', 'access')->get();
        foreach ($data as $item) {
            $access = json_decode($item->access);
            $access = array_merge($access, $newMenuXRole);
            $db = OutletMenuAccess::find($item->id);
            $db->access = json_encode($access);
            $db->save();
        }
    }

}
