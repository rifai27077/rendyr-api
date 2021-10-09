<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Outlet;
use App\Models\User;
use Illuminate\Support\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ManageOutletController extends Controller
{

    // Index Page
    public function index(Request $req)
    {
        try {

            // Query Data
            $data = Outlet::where('id', '!=', 1);


            if ($req->startDate && $req->endDate) {
                $data->whereBetween('created_at', [$req->startDate, $req->endDate]);
            }

            if ($req->active) {
                if ($req->active == '1') {
                    // outlet yang aktif
                    $data = $data->where('end_date', '>', Carbon::now());
                } else if ($req->active == '2') {
                    // outlet yang seminggu lagi expired
                    $data = $data->where('end_date', '<', Carbon::now()->addDays(7))->where('end_date', '>', Carbon::now());
                } else if ($req->active == '3') {
                    // outlet yang sudah expired
                    $data = $data->where('end_date', '<', Carbon::now());
                }
            }

            // if($req->active == 0){
            //     $data = $data->where('is_suspended', 0);
            // }

            if ($req->is_approach && $req->is_approach != '') {
                if ($req->is_approach == 1) {
                    $data = $data->has('interactions');
                } else {
                    $data = $data->doesntHave('interactions');
                }
            }

            return DataTables::of($data->orderBy('end_date')->get())
                ->addIndexColumn()
                ->addColumn('action', function ($data) use ($req) {
                    $now = date('Y-m-d');
                    $datediff = strtotime($data->end_date) - strtotime($now);
                    $finalDateDiff = round($datediff / (60 * 60 * 24));
                    $url = 'manage-outlet';
                    return view('component.manage_outlet_action_column', compact('data', 'url', 'finalDateDiff'))->render();
                })
                ->addColumn('suspend_status', function ($data) {
                    $data->is_suspended == 1 ? $status = 'Diblokir' : $status = 'Aktif';
                    return $status;
                })
                ->addColumn('total_interaction', function ($data) {
                    $data = $data->interactions->count();
                    return $data;
                })
                ->editColumn('start_date', function ($data) {
                    return date('d-m-Y', strtotime($data->start_date));
                })
                ->addColumn('owner_email', function ($data) {
                    $ownerEmail = User::where([
                        ['is_owner', 1],
                        ['outlet_id', $data->id]
                    ])->first();
                    return $ownerEmail->email ?? '';
                })
                ->editColumn('end_date', function ($data) {
                    return date('d-m-Y', strtotime($data->end_date));
                })
                ->editColumn('phone', function ($data) {
                    // $item->competenceStandard->code ?? '' && $item->competenceStandard->name ?? '' ? $item->competenceStandard->code . ' ' . $item->competenceStandard->name : '',
                    $ownerEmail = User::where([
                        ['is_owner', 1],
                        ['outlet_id', $data->id]
                    ])->first();
                    return $ownerEmail->email ?? '' ? $ownerEmail->email . ' - ' . $data->phone : $data->phone;
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Suspend Outlet
    public function suspend(Request $req, $outlet_id)
    {
        try {

            // Suspend Outlet
            $outlet = Outlet::whereId($outlet_id)->first();
            $outlet->update([
                'is_suspended' => 1
            ]);

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mensuspend Outlet!',
                'outlet_id' => $outlet->id
            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Remind Outlet
    public function remind(Request $req, $outlet_id)
    {
        try {

            $user = User::whereHas('userXRole', function (Builder $query) {
                $query->where('role_id', 1);
            })->where('outlet_id', $req->outlet_id)->first();

            $now = date('Y-m-d');
            $datediff = strtotime($user->outlet->end_date) - strtotime($now);
            $finalDateDiff = round($datediff / (60 * 60 * 24));

            // Send Message To Outlet Owner
            $message = new Message;
            $message->outlet_id_from = 1;
            $message->outlet_id_to = $outlet_id;
            $message->from = $req->vendor_user_id;
            $message->to = $user->id;
            $message->message = 'Langganan Kamu Tersisa ' . $finalDateDiff . ' Hari';
            $message->is_read = 0;
            $message->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Kirim Reminder!'
            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get Chart
    public function chartRegister(Request $req, $outlet_id)
    {
        try {
            // Query Data
            $outlet = Outlet::where('id', '!=', 1);

            $now = Carbon::now();

            if ($req->time_series == 'lastweek') {
                $categories = CarbonPeriod::create(Carbon::now()->subDays(6)->format('Y-m-d'), Carbon::now()->format('Y-m-d'));
                $categories = $categories->toArray();

                for ($a = 0; $a < count($categories); $a++) {
                    $categories[$a] = $categories[$a]->format('Y-m-d');
                }

                $outlet = $outlet->where('created_at', '>', $now->subDays(6));
                $outlet = $outlet->selectRaw('count(*) as total, (DATE_FORMAT(created_at, "%Y-%m-%d")) as register_date')
                    ->groupBy('register_date');
            } else if ($req->time_series == 'lastmonth') {
                $categories = CarbonPeriod::create(Carbon::now()->startOfMonth()->format('Y-m-d'), Carbon::now()->endOfMonth()->format('Y-m-d'));
                $categories = $categories->toArray();

                for ($a = 0; $a < count($categories); $a++) {
                    $categories[$a] = $categories[$a]->format('Y-m-d');
                }

                $outlet = $outlet->where('created_at', '>=', Carbon::now()->startOfMonth())
                    ->where('created_at', '<=', Carbon::now()->endOfMonth());
                $outlet = $outlet->selectRaw('count(*) as total, (DATE_FORMAT(created_at, "%Y-%m-%d")) as register_date')
                    ->groupBy('register_date');
            } else if ($req->time_series == 'lastyear') {
                $categories = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                $categories = $categories;

                $outlet = $outlet->where('created_at', '>=', Carbon::now()->startOfYear())
                    ->where('created_at', '<=', Carbon::now()->endOfYear());

                $outlet = $outlet->selectRaw('count(*) as total, (DATE_FORMAT(created_at, "%m")) as register_date')
                    ->groupBy('register_date');
            }

            $monthNumber = ['01', '02', '03', '04', '05', '06', '07', '08', '09', '10', '11', '12'];
            $monthNumber = $monthNumber;

            $outlet = $outlet->get();

            $data = ['value' => [], 'data' => $outlet->pluck('total', 'register_date'), 'categories' => $categories, 'month_number' => $monthNumber];
            return $data;
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }
}
