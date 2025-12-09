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
        $dateStart = Carbon::now()->subDays(7)->startOfDay()->format('Y-m-d H:i:s');
        $dateEnd =  Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
        if ($req->has('date_type') && $req->date_type != '') {
            if ($req->date_type == "days") {
                $dateStart = Carbon::now()->subDays(7)->startOfDay()->format('Y-m-d H:i:s');
                $dateEnd =  Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
            } else if ($req->date_type == "thisDay") {
                $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
                $dateEnd =  Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
            } else if ($req->date_type == "thisMonth") {
                $dateStart = Carbon::now()->firstOfMonth()->startOfDay()->format('Y-m-d H:i:s');
                $dateEnd =  Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
            } else if ($req->date_type == "lastMonth") {
                $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->startOfDay()->format('Y-m-d H:i:s');
                $dateEnd =  Carbon::now()->subMonth(1)->endOfMonth()->endOfDay()->format('Y-m-d H:i:s');
            } else if ($req->date_type == "year") {
                $dateStart = Carbon::now()->firstOfYear()->startOfDay()->format('Y-m-d H:i:s');
                $dateEnd =  Carbon::now()->endOfYear()->endOfDay()->format('Y-m-d H:i:s');
            } else if ($req->date_type == "custom") {
                $dateStart =  $req->dateStart;
                $dateEnd = $req->dateEnd;
            }
        }

        $data = Absence::selectRaw('users.id, users.name, count(*) as presence')
            ->leftJoin('users', 'users.id', '=', 'absences.user_id')
            ->where('absences.outlet_id', $req->outlet_id)
            ->whereBetween('absences.created_at', [$dateStart, $dateEnd])
            ->groupBy('absences.user_id')->get();

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('id', function ($data) {
                return $data->id;
            })
            ->addColumn('outlet_id', function ($data) use ($req) {
                return $req->outlet_id;
            })
            ->addColumn('name', function ($data) {
                return $data->name;
            })
            ->addColumn('presence', function ($data) {
                return $data->presence;
            })
            ->make(true);
    }

    // get Detail report absence
    public function get(Request $req)
    {
        if ($req->date_type == "days") {
            $dateStart = Carbon::now()->subDays(7)->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
        } else if ($req->date_type == "thisDay") {
            $dateStart = Carbon::now()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
        } else if ($req->date_type == "thisMonth") {
            $dateStart = Carbon::now()->firstOfMonth()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
        } else if ($req->date_type == "lastMonth") {
            $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->subMonth(1)->endOfMonth()->endOfDay()->format('Y-m-d H:i:s');
        } else if ($req->date_type == "year") {
            $dateStart = Carbon::now()->firstOfYear()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->endOfYear()->endOfDay()->format('Y-m-d H:i:s');
        } else if ($req->date_type == "custom") {
            $dateStart =  $req->dateStart;
            $dateEnd = $req->dateEnd;
        }

        $data = Absence::selectRaw('absences.come_time, absences.return_time, absences.come_image, absences.return_image,absences.created_at, absences.user_id')
            ->whereBetween('absences.created_at', [$dateStart, $dateEnd]);

        if ($req->has('id') && $req->id != '') {
            $data = $data->where('absences.user_id', $req->id);
        }

        $data = $data->where('absences.outlet_id', $req->outlet_id);

        $data = $data->orderBy('absences.created_at', 'desc');

        $data = $data->get();

        return DataTables::of($data)
            ->addIndexColumn()
            ->editColumn('created_at', function ($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->addColumn('come_time', function ($data) {
                return $data->come_time;
            })
            ->addColumn('return_time', function ($data) {
                return $data->return_time;
            })
            ->addColumn('user_name', function ($data) {
                return $data->user->name ?? "";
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
        if ($req->date_type == "days") {
            $dateStart = Carbon::now()->subDays(7)->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
        } else if ($req->date_type == "thisMonth") {
            $dateStart = Carbon::now()->firstOfMonth()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
        } else if ($req->date_type == "lastMonth") {
            $dateStart = Carbon::now()->subMonth(1)->firstOfMonth()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->subMonth(1)->endOfMonth()->endOfDay()->format('Y-m-d H:i:s');
        } else if ($req->date_type == "year") {
            $dateStart = Carbon::now()->firstOfYear()->startOfDay()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->endOfYear()->endOfDay()->format('Y-m-d H:i:s');
        } else if ($req->date_type == "custom") {
            $dateStart =  $req->dateStart;
            $dateEnd = $req->dateEnd;
        }

        $absence = Absence::selectRaw('count(*) as presence')
            ->where('user_id', $req->id)
            ->whereBetween('created_at', [$dateStart, $dateEnd])
            ->groupBy('user_id')->get();

        $user = User::selectRaw('name')
            ->where('id', $req->id)
            ->get();
        $data = [];
        array_push($data, $absence, $user);
        return response()->json($data);
    }
}
