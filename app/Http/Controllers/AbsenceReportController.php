<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\Absence;
use App\Models\User;
use App\Models\UserXRole;
use Yajra\DataTables\DataTables;

class AbsenceReportController extends Controller
{
    // get main absence report data
    public function index(Request $req)
    {
        if($req->date_type == "days"){
            $dateStart =Carbon::now()->subDays(7)->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
            
        }else if($req->date_type == "thisDay"){
            $dateStart =Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->endOfDay()->format('Y-m-d H:i:s');

        }else if($req->date_type == "thisMonth"){
            $dateStart =Carbon::now()->firstOfMonth()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
            
        }else if($req->date_type == "lastMonth"){
            $dateStart =Carbon::now()->subMonth(1)->firstOfMonth()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->subMonth(1)->endOfMonth()->endOfDay()->format('Y-m-d H:i:s');

        }else if($req->date_type == "year"){
            $dateStart =Carbon::now()->firstOfYear()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->endOfYear()->endOfDay()->format('Y-m-d H:i:s');

        }else if($req->date_type == "custom"){
            $dateStart =  $req->dateStart;
            $dateEnd = $req->dateEnd;
         
        }
      
        $data = Absence::selectRaw('users.id,users.name,count(*) as presence')
            ->leftJoin('users', 'users.id', '=', 'absences.user_id')
            ->where('absences.outlet_id', $req->outlet_id)
            ->whereBetween('absences.created_at',[$dateStart,$dateEnd])
            ->groupBy('absences.user_id')->get();

        return DataTables::of($data)
        
            ->addIndexColumn()
            ->addColumn('action', function ($data) use ($req) {
                $url = 'reporting';
                $outlet_id = $req->outlet_id;
                $role_id = $req->role;
                $dateStart = $req->dateStart;
                $dateEnd = $req->dateEnd;
                return view('component.absence_action_column', compact('data', 'url', 'outlet_id', 'role_id','dateStart','dateEnd'))->render();
            })
            ->addColumn('id', function ($data) {
                return $data->id;
            })
            ->addColumn('name', function ($data) {
                return $data->name;
            })
            ->addColumn('presence', function ($data) {
                return $data->presence;
            })
            ->rawColumns(['action'])
            ->make(true);
    }
    // get Detail report absence
    public function get(Request $req)
    {
        if($req->date_type == "days"){
            $dateStart =Carbon::now()->subDays(7)->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
            
        }else if($req->date_type == "thisMonth"){
            $dateStart =Carbon::now()->firstOfMonth()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
            
        }else if($req->date_type == "lastMonth"){
            $dateStart =Carbon::now()->subMonth(1)->firstOfMonth()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->subMonth(1)->endOfMonth()->endOfDay()->format('Y-m-d H:i:s');

        }else if($req->date_type == "year"){
            $dateStart =Carbon::now()->firstOfYear()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->endOfYear()->endOfDay()->format('Y-m-d H:i:s');

        }else if($req->date_type == "custom"){
            $dateStart =  $req->dateStart;
            $dateEnd = $req->dateEnd;
         
        }

        $data = Absence::selectRaw(' absences.come_time, absences.return_time, absences.come_image, absences.return_image,absences.created_at')
            ->where('absences.user_id', $req->id)
            ->whereBetween('absences.created_at', [$dateStart,$dateEnd])
            ->get();

        return DataTables::of($data)
            ->addIndexColumn()
            ->editColumn('created_at', function ($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->addColumn('come_image', function ($data) use ($req) {
                $image = $req->getSchemeAndHttpHost() . '/image/absence/' . $data->come_image;
                return view('component.image_column', compact('image'));
            })
            ->addColumn('return_image', function ($data) use ($req) {
                $image = $req->getSchemeAndHttpHost() . '/image/absence/' . $data->return_image;
                return view('component.image_column', compact('image'));
            })
            ->addColumn('come_time', function ($data) {
                return $data->come_time;
            })
            ->addColumn('return_time', function ($data) {
                return $data->return_time;
            })
            ->make(true);
    }
    // get atribut user 
    public function getAttributUser(Request $req)
    {
        $data = UserXRole::with('user', 'role')->where('outlet_id', $req->outlet_id)->where('user_id', $req->id)->get();
        return response()->json($data);
    }

    public function getPresence(Request $req)
    {
        if($req->date_type == "days"){
            $dateStart =Carbon::now()->subDays(7)->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
            
        }else if($req->date_type == "thisMonth"){
            $dateStart =Carbon::now()->firstOfMonth()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
            
        }else if($req->date_type == "lastMonth"){
            $dateStart =Carbon::now()->subMonth(1)->firstOfMonth()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->subMonth(1)->endOfMonth()->endOfDay()->format('Y-m-d H:i:s');

        }else if($req->date_type == "year"){
            $dateStart =Carbon::now()->firstOfYear()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->endOfYear()->endOfDay()->format('Y-m-d H:i:s');

        }else if($req->date_type == "custom"){
            $dateStart =  $req->dateStart;
            $dateEnd = $req->dateEnd;
         
        }

        $absence = Absence::selectRaw('count(*) as presence')
        ->where('user_id', $req->id)
        ->whereBetween('created_at',[$dateStart,$dateEnd])
        ->groupBy('user_id')->get();

        $user = User::selectRaw('name')
        ->where('id',$req->id)
        ->get();

        $data = [];
        array_push($data,$absence,$user);


        return response()->json($data);
    }
}
