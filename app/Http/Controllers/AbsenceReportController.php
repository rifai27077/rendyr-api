<?php

namespace App\Http\Controllers;



use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\Absence;
use App\Models\UserXRole;
use Yajra\DataTables\DataTables;

class AbsenceReportController extends Controller
{
    // get main absence report data
    public function index(Request $req){

        $data = Absence::selectRaw('users.id,users.name,count(*) as presence')
            ->leftJoin('users','users.id','=','absences.user_id')
            ->where('absences.outlet_id',$req->outlet_id)
            ->whereMonth('absences.created_at',Carbon::now()->format('m'))
            ->groupBy('absences.user_id')->get();

            return DataTables::of($data)
                     ->addIndexColumn()
                    ->addColumn('action', function($data) use ($req) {
                        $url = 'reporting';
                        $outlet_id = $req->outlet_id;
                        $role_id = $req->role;
                        return view('component.action_column', compact('data', 'url', 'outlet_id', 'role_id'))->render();
                    })
                     ->addColumn('id', function($data) {
                         return $data->id;
                     })
                     ->addColumn('name', function($data) {
                         return $data->name;
                     })
                     ->addColumn('presence', function($data) {
                         return $data->presence;
                     })
                     ->rawColumns(['action'])
                     ->make(true);
        
    }
    // get Detail report absence
    public function get(Request $req)
    {
        $data = Absence::selectRaw(' absences.come_time, absences.return_time, absences.come_image, absences.return_image,absences.created_at')
            ->where('absences.user_id',$req->id)
            ->whereMonth('absences.created_at',Carbon::now()->format('m'))
            ->get();

            return DataTables::of($data)
                     ->addIndexColumn()
                     ->editColumn('created_at', function($data) {
                        return date('d-m-Y', strtotime($data->created_at));
                    })
                     ->addColumn('come_image', function($data) use($req) {
                        $image = $req->getSchemeAndHttpHost() . '/image/absence/' . $data->come_image;
                        return view('component.image_column', compact('image'));
                    })
                    ->addColumn('return_image', function($data) use($req) {
                        $image = $req->getSchemeAndHttpHost() . '/image/absence/' . $data->return_image;
                        return view('component.image_column', compact('image'));
                    })
                    ->addColumn('come_time', function($data) {
                        return $data->come_time;
                    })
                    ->addColumn('return_time', function($data) {
                        return $data->return_time;
                    })
                    ->make(true);
    }
    // get atribut user 
    public function getAttributUser(Request $req)
    {
            $data = UserXRole::with('user','role')->where('outlet_id',$req->outlet_id)->where('user_id',$req->id)->get();
            return response()->json($data);
    }

}