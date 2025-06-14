<?php

namespace App\Http\Controllers;

use App\Helpers\BillingHelper;
use App\Models\Billing;
use App\Models\Message;
use App\Models\Outlet;
use App\Models\SubscriptionPackage;
use App\Models\User;
use Illuminate\Support\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ManageOutletController extends Controller
{

    public function index(Request $req)
    {
        $data = Outlet::with(
            'owner',
            'company',
            'company.outlet',
            'company.outlet.owner:outlet_id,name,email,phone',
            'latestBill',
            'interactions'
        )->where('id', '!=', 1);
        if ($req->has('outlet_id') && $req->outlet_id != '')
            $data = $data->whereId($req->outlet_id);
        if ($req->has('outlet_name') && $req->outlet_name != '')
            $data = $data->where('name', 'like', "%$req->outlet_name%")
                ->orWhereHas('company', function (Builder $query) use ($req) {
                    $query->where('name', 'like', "%$req->outlet_name%");
                })->orWhereHas('owner', function (Builder $query) use ($req) {
                    $query->where('email', 'like', "%$req->outlet_name%");
                });
        if ($req->has('keyword') && $req->keyword != '')
            $data = $data->where('name', 'like', "%$req->keyword%")
                ->orWhereHas('company', function (Builder $query) use ($req) {
                    $query->where('name', 'like', "%$req->keyword%");
                })
                ->orWhereHas('owner', function (Builder $query) use ($req) {
                    $query->where('email', 'like', "%$req->keyword%");
                });
        if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '')
            $data = $data->whereBetween(
                'created_at',
                [Carbon::parse($req->startDate)->startOfDay()->format('Y-m-d H:i:s'), Carbon::parse($req->endDate)->endOfDay()->format('Y-m-d H:i:s')]
            );
        if ($req->has('interaction') && $req->interaction != '') {
            $data = $data->where(function ($query) use ($req) {
                if ($req->interaction == "s1")
                    $query->where('interaction_status', 'not like', '%1%');
                if ($req->interaction == "s2")
                    $query->where('interaction_status', 'not like', '%1%')->orWhere('interaction_status', 'not like', '%2%');
                if ($req->interaction == "s3")
                    $query->where('interaction_status', 'not like', '%1%')->orWhere('interaction_status', 'not like', '%2%')->orWhere('interaction_status', 'not like', '%3%');
                if ($req->interaction == "s4")
                    $query->has('billings')->where([
                        ['end_date', '>=', Carbon::now()->format('Y-m-d')],
                        ['interaction_status', 'not like', '%4%']
                    ]);
                if ($req->interaction == "s5")
                    $query->has('billings')->where('end_date', '<=', Carbon::now()->format('Y-m-d'));
            });
        }
        if ($req->has('active') && $req->active != '') {
            $now = Carbon::now()->format('Y-m-d');
            if ($req->active == '1') {
                // outlet yang aktif
                $data = $data->whereHas('latestBill', function (Builder $query) {
                    $query->whereNotIn('subscription_package_id', [10, 11, 12]);
                })->where('end_date', ">=", $now);
            } else if ($req->active == '2') {
                // outlet yang seminggu lagi expired
                $nextWeek = Carbon::now()->addDays(7)->format('Y-m-d');
                $data = $data->whereHas('latestBill', function (Builder $query) {
                    $query->whereNotIn('subscription_package_id', [10, 11, 12]);
                })->where([
                    ['end_date', '>=', $now],
                    ['end_date', '<=', $nextWeek]
                ]);
            } else if ($req->active == '3') {
                // outlet yang sudah expired
                $data = $data->whereHas('latestBill', function (Builder $query) {
                    $query->whereNotIn('subscription_package_id', [10, 11, 12]);
                })->where('end_date', '<=', $now);
            } else if ($req->active == '4') {
                // belum langganan
                $data = $data->doesntHave('latestBill');
            } else if ($req->active == '5') {
                // bonus
                $data = $data->whereHas('latestBill', function (Builder $query) {
                    $query->whereIn('subscription_package_id', [10, 11, 12]);
                });
            }
        }
        if ($req->has('is_approach') && $req->is_approach != '') {
            if ($req->is_approach == 1)
                $data = $data->has('interactions');
            else
                $data = $data->doesntHave('interactions');
        }
        $data = $data->orderBy('id', 'DESC');
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->addColumn('action', function ($data) use ($req) {
                $now = date('Y-m-d');
                $datediff = strtotime($data->end_date) - strtotime($now);
                $finalDateDiff = round($datediff / (60 * 60 * 24));
                $url = 'manage-outlet';
                return view('component.manage_outlet_action_column', compact('data', 'url', 'finalDateDiff'))->render();
            })
            ->addColumn('suspend_status', function ($data) {
                $status = "";
                if ($data->latestBill) {
                    $bill = $data->latestBill;
                    if ($bill->workstate_id == 14)
                        $status = "Berlangganan";
                    else
                        $status = "Menunggu Pembayaran";
                } else
                    $status = "Belum Berlangganan";
                return $status;
            })
            ->addColumn('total_interaction', function ($data) {
                return $data->interactions->count();
            })
            ->addColumn('latest_billing', function ($data) {
                $billing = $data->latestBill;
                if ($billing) {
                    if ($billing->workstate_id == 12)
                        $billing->workstate_name = 'Menunggu Pembayaran';
                    else if ($billing->workstate_id == 14)
                        $billing->workstate_name = 'Lunas';
                    else if ($billing->workstate_name == 14 && $billing->subscription_package_price == 0)
                        $billing->workstate_name = 'Bonus';
                }
                return $billing;
            })
            ->editColumn('interaction_status', function ($data) {
                return json_decode($data->interaction_status);
            })
            ->addColumn('interaction_status_display', function ($data) {
                $interactionStatus = json_decode($data->interaction_status);
                sort($interactionStatus);
                $interactionStatusDisplay = [];
                for ($a = 0; $a < count($interactionStatus); $a++) {
                    if ($interactionStatus[$a] == 1) {
                        array_push($interactionStatusDisplay, "Sapaan 1");
                    }
                    if ($interactionStatus[$a] == 2) {
                        array_push($interactionStatusDisplay, "Sapaan 2");
                    }
                    if ($interactionStatus[$a] == 3) {
                        array_push($interactionStatusDisplay, "Sapaan 3");
                    }
                    if ($interactionStatus[$a] == 4) {
                        array_push($interactionStatusDisplay, "Sapaan 4");
                    }
                    if ($interactionStatus[$a] == 5) {
                        array_push($interactionStatusDisplay, "Sapaan 5");
                    }
                }
                return $interactionStatusDisplay;
            })
            ->editColumn('start_date', function ($data) {
                return date('d-m-Y', strtotime($data->start_date));
            })
            ->editColumn('end_date', function ($data) {
                return date('d-m-Y', strtotime($data->end_date));
            })
            ->editColumn('days_to_expired', function ($data) {
                return BillingHelper::getEndDate($data->id, $data);
            })
            ->editColumn('created_at', function ($data) {
                return date('d-m-Y H:i:s', strtotime($data->created_at));
            })
            ->addColumn('company_name', function (Outlet $data) {
                return $data->company->name;
            })
            ->addColumn('owner_email', function (Outlet $data) {
                $email = "-";
                if ($data->owner)
                    $email = $data->owner->email;
                else {
                    if ($data->company->outlet->owner)
                        $email = $data->company->outlet->owner->email;
                }
                return $email;
            })
            ->editColumn('owner_phone', function (Outlet $data) {
                $phone = "";
                if ($data->owner)
                    $phone = $data->owner->phone;
                else {
                    if ($data->company->outlet->owner)
                        $phone = $data->company->outlet->owner->phone;
                }
                return $phone;
            })
            ->addColumn('referal_code', function ($data) {
                return $data->company->referal_code;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    // Get By Id
    public function getById(Request $req, $outlet_id)
    {
        try {
            // Query data
            $data = Outlet::with('company')->whereId($outlet_id)->get()->transform(function ($item) {
                // $ownerEmail = User::where([
                //     ['is_owner', 1],
                //     ['outlet_id', $item->id]
                // ])->first();
                // $item['owner_email'] = $ownerEmail->email ?? '';

                if ($item->has('users')) {
                    $firstOutlet = Outlet::where('company_id', $item->company_id)->orderBy('id', 'ASC')->first();
                } else {
                    $firstOutlet = $item;
                }
                $owner = User::where([
                    ['is_owner', 1],
                    ['outlet_id', $firstOutlet->id]
                ])->first();
                if ($owner) {
                    $item['owner_email'] = $owner->email ?? '';
                } else {
                    $item['owner_email'] = '-';
                }

                $item['total_interaction'] = $item->interactions->count();
                $item->is_suspended == 1 ? $status = 'Diblokir' : $status = 'Aktif';
                $item['suspend_status'] = $status;

                $interactionStatus = json_decode($item->interaction_status);
                sort($interactionStatus);
                $interactionStatusDisplay = [];
                for ($a = 0; $a < count($interactionStatus); $a++) {
                    if ($interactionStatus[$a] == 1) {
                        array_push($interactionStatusDisplay, "Sapaan 1");
                    }
                    if ($interactionStatus[$a] == 2) {
                        array_push($interactionStatusDisplay, "Sapaan 2");
                    }
                    if ($interactionStatus[$a] == 3) {
                        array_push($interactionStatusDisplay, "Sapaan 3");
                    }
                    if ($interactionStatus[$a] == 4) {
                        array_push($interactionStatusDisplay, "Sapaan 4");
                    }
                    if ($interactionStatus[$a] == 5) {
                        array_push($interactionStatusDisplay, "Sapaan 5");
                    }
                }
                $item['interaction_status_display'] = $interactionStatusDisplay;

                return $item;
            });

            // Response
            return response()->json($data[0]);
        } catch (\Exception $e) {
            // return error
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

    // Set Chart
    // public function chartRegister(Request $req, $outlet_id)
    // {
    //     try {
    //         // Query Data
    //         $outlet = Outlet::where('id', '!=', 1);

    //         $now = Carbon::now();
    //         $monthNumber = ['01', '02', '03', '04', '05', '06', '07', '08', '09', '10', '11', '12'];

    //         if ($req->time_series == 'lastweek') {
    //             $categories = CarbonPeriod::create(Carbon::now()->subDays(6)->format('Y-m-d'), Carbon::now()->format('Y-m-d'));
    //             $categories = $categories->toArray();

    //             for ($a = 0; $a < count($categories); $a++) {
    //                 $categories[$a] = $categories[$a]->format('Y-m-d');
    //             }

    //             $outlet = $outlet->where('created_at', '>', $now->subDays(6));
    //             $outlet = $outlet->selectRaw('count(*) as total, (DATE_FORMAT(created_at, "%Y-%m-%d")) as register_date')
    //                 ->groupBy('register_date');
    //         } else if ($req->time_series == 'lastmonth') {
    //             $categories = CarbonPeriod::create(Carbon::now()->startOfMonth()->format('Y-m-d'), Carbon::now()->endOfMonth()->format('Y-m-d'));
    //             $categories = $categories->toArray();

    //             for ($a = 0; $a < count($categories); $a++) {
    //                 $categories[$a] = $categories[$a]->format('Y-m-d');
    //             }

    //             $outlet = $outlet->where('created_at', '>=', Carbon::now()->startOfMonth())
    //                 ->where('created_at', '<=', Carbon::now()->endOfMonth());
    //             $outlet = $outlet->selectRaw('count(*) as total, (DATE_FORMAT(created_at, "%Y-%m-%d")) as register_date')
    //                 ->groupBy('register_date');
    //         } else if ($req->time_series == 'lastyear') {
    //             $startMonth = Carbon::now()->subMonths(11)->format('Y-m-d');
    //             $endMonth = Carbon::now()->format('Y-m-d');

    //             // $categories = CarbonPeriod::create($startMonth, '1 month', $endMonth);
    //             // $categories = $categories->toArray();

    //             $categories = CarbonPeriod::create($startMonth, '1 month', $endMonth);
    //             $categories = $categories->toArray();
    //             $categories = $categories;

    //             $monthNumber = [];
    //             for ($a = 0; $a < count($categories); $a++) {
    //                 array_push($monthNumber, $categories[$a]->format('Y-m'));
    //             if($categories[$a]->format('F') == "January"){
    //                $categories[$a] =  "Januari " . $categories[$a]->format('Y');
    //             }else if($categories[$a]->format('F') == "February"){
    //                $categories[$a] =  "Februari " . $categories[$a]->format('Y');
    //             }else if($categories[$a]->format('F') == "March"){
    //                $categories[$a] =  "Maret " . $categories[$a]->format('Y');
    //             }else if($categories[$a]->format('F') == "May"){
    //                $categories[$a] =  "Mei " . $categories[$a]->format('Y');
    //             }else if($categories[$a]->format('F') == "June"){
    //                $categories[$a] =  "Juni " . $categories[$a]->format('Y');
    //             }else if($categories[$a]->format('F') == "July"){
    //                $categories[$a] =  "Juli " . $categories[$a]->format('Y');
    //             }else if($categories[$a]->format('F') == "August"){
    //                $categories[$a] =  "Agustus " . $categories[$a]->format('Y');
    //             }else if($categories[$a]->format('F') == "October"){
    //                $categories[$a] =  "Oktober " . $categories[$a]->format('Y');
    //             }else if($categories[$a]->format('F') == "December"){
    //                $categories[$a] =  "Desember " . $categories[$a]->format('Y');
    //             }else{
    //                 $categories[$a] =  $categories[$a]->format('F Y');
    //             }
    //             }

    //             $outlet = $outlet->where('created_at', '>=', Carbon::now()->startOfYear())
    //                 ->where('created_at', '<=', Carbon::now()->endOfYear());

    //             $outlet = $outlet->selectRaw('count(*) as total, (DATE_FORMAT(created_at, "%Y-%m")) as register_date')
    //                 ->groupBy('register_date');
    //         }

    //         $monthNumber = $monthNumber;

    //         $outlet = $outlet->get();

    //         $data = ['value' => [], 'data' => $outlet->pluck('total', 'register_date'), 'categories' => $categories, 'month_number' => $monthNumber];
    //         return $data;
    //     } catch (\Exception $e) {
    //         // Return Exception Message
    //         return response()->json($e->getMessage(), 500);
    //     }
    // }
    public function chartRegister(Request $req)
    {
        try {
            // Query Data
            $data = Outlet::where('id', '!=', 1);

            $now = Carbon::now();
            $monthNumber = ['01', '02', '03', '04', '05', '06', '07', '08', '09', '10', '11', '12'];
            $categories = CarbonPeriod::create(Carbon::now()->subDays(6)->format('Y-m-d'), Carbon::now()->format('Y-m-d'));

            if ($req->timeseries == 'double_lastweek') {
                // dd('samapai');
                // $data = Billing::whereHas('outlet', function(Builder $query) use($now){
                //     $query->where('id', '!=', 1)->where('created_at', '>', $now->subDays(6));
                // });
                $categories = CarbonPeriod::create(Carbon::now()->subDays(6)->format('Y-m-d'), Carbon::now()->format('Y-m-d'));
                $categories = $categories->toArray();

                for ($a = 0; $a < count($categories); $a++) {
                    $categories[$a] = $categories[$a]->format('Y-m-d');
                }

                $data = $data->where('created_at', '>', $now->subDays(6));

                $data = $data->selectRaw('(DATE_FORMAT(created_at, "%Y-%m-%d")) as register_date, id');
            } else if ($req->timeseries == 'double_lastmonth') {
                $categories = CarbonPeriod::create(Carbon::now()->startOfMonth()->format('Y-m-d'), Carbon::now()->endOfMonth()->format('Y-m-d'));
                $categories = $categories->toArray();

                for ($a = 0; $a < count($categories); $a++) {
                    $categories[$a] = $categories[$a]->format('Y-m-d');
                }

                $data = $data->where('created_at', '>', $now->subDays(29));
                $data = $data->selectRaw('(DATE_FORMAT(created_at, "%Y-%m-%d")) as register_date, id');
            } else if ($req->timeseries == 'double_lastyear') {
                $startMonth = Carbon::now()->subMonths(11)->format('Y-m-d');
                $endMonth = Carbon::now()->format('Y-m-d');

                // $categories = CarbonPeriod::create($startMonth, '1 month', $endMonth);
                // $categories = $categories->toArray();

                $categories = CarbonPeriod::create($startMonth, '1 month', $endMonth);
                $categories = $categories->toArray();
                $categories = $categories;

                $monthNumber = [];
                for ($a = 0; $a < count($categories); $a++) {
                    array_push($monthNumber, $categories[$a]->format('m'));
                    // array_push($monthNumber, $categories[$a]->format('Y-m'));
                    if ($categories[$a]->format('F') == "January") {
                        $categories[$a] =  "Januari " . $categories[$a]->format('Y');
                    } else if ($categories[$a]->format('F') == "February") {
                        $categories[$a] =  "Februari " . $categories[$a]->format('Y');
                    } else if ($categories[$a]->format('F') == "March") {
                        $categories[$a] =  "Maret " . $categories[$a]->format('Y');
                    } else if ($categories[$a]->format('F') == "May") {
                        $categories[$a] =  "Mei " . $categories[$a]->format('Y');
                    } else if ($categories[$a]->format('F') == "June") {
                        $categories[$a] =  "Juni " . $categories[$a]->format('Y');
                    } else if ($categories[$a]->format('F') == "July") {
                        $categories[$a] =  "Juli " . $categories[$a]->format('Y');
                    } else if ($categories[$a]->format('F') == "August") {
                        $categories[$a] =  "Agustus " . $categories[$a]->format('Y');
                    } else if ($categories[$a]->format('F') == "October") {
                        $categories[$a] =  "Oktober " . $categories[$a]->format('Y');
                    } else if ($categories[$a]->format('F') == "December") {
                        $categories[$a] =  "Desember " . $categories[$a]->format('Y');
                    } else {
                        $categories[$a] =  $categories[$a]->format('F Y');
                    }
                }

                $data = $data->where('created_at', '>', $now->subDays(364));

                $data = $data->selectRaw('(DATE_FORMAT(created_at, "%Y-%m")) as register_date, id, (DATE_FORMAT(created_at, "%m")) as month_number');
            }

            $data = $data->get()->transform(function ($item) {
                $billing = Billing::where('outlet_id', $item->id)->where('workstate_id', 14)->first();
                // if ($billing) {
                //     $item['is_subscribe'] = 1;
                //     $item['is_subscribe_name'] = "Berlangganan";
                // } else {
                //     $item['is_subscribe'] = 0;
                //     $item['is_subscribe_name'] = "Belum berlangganan";
                // }
                $item['is_subscribe'] = 0;
                $item['is_subscribe_name'] = "Total pendaftar: ";

                return $item;
            });

            return $data = ['data' => $data, 'categories' => $categories, 'month_number' => $monthNumber];

            // return $data;
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function chartSubscriber(Request $req)
    {
        try {
            // Query Data
            $data = new Billing();
            $billing = new Billing();

            $now = Carbon::now();
            $monthNumber = ['01', '02', '03', '04', '05', '06', '07', '08', '09', '10', '11', '12'];
            $categories = CarbonPeriod::create(Carbon::now()->subDays(6)->format('Y-m-d'), Carbon::now()->format('Y-m-d'));

            if ($req->timeseries == 'double_lastweek') {
                $categories = CarbonPeriod::create(Carbon::now()->subDays(6)->format('Y-m-d'), Carbon::now()->format('Y-m-d'));
                $categories = $categories->toArray();

                for ($a = 0; $a < count($categories); $a++) {
                    $categories[$a] = $categories[$a]->format('Y-m-d');
                }

                $data = $data->where('created_at', '>', $now->subDays(6));
                // $billing = $billing->where('created_at', '>', $now->subDays(6));
                // $data = $data->hasNot('billings');
                $data = $data->selectRaw('outlet_id, outlet_name, (DATE_FORMAT(created_at, "%Y-%m-%d")) as register_date')
                    ->groupBy('outlet_id')->orderBy('register_date');
            } else if ($req->timeseries == 'double_lastmonth') {
                $categories = CarbonPeriod::create(Carbon::now()->startOfMonth()->format('Y-m-d'), Carbon::now()->endOfMonth()->format('Y-m-d'));
                $categories = $categories->toArray();

                for ($a = 0; $a < count($categories); $a++) {
                    $categories[$a] = $categories[$a]->format('Y-m-d');
                }
                $data = $data->where('created_at', '>', $now->subDays(29));
                // $billing = $billing->where('created_at', '>', $now->subDays(29));

                $data = $data->selectRaw('outlet_id, outlet_name, (DATE_FORMAT(created_at, "%Y-%m-%d")) as register_date')
                    ->groupBy('outlet_id')->orderBy('register_date');
            } else if ($req->timeseries == 'double_lastyear') {
                $startMonth = Carbon::now()->subMonths(11)->format('Y-m-d');
                $endMonth = Carbon::now()->format('Y-m-d');


                $categories = CarbonPeriod::create($startMonth, '1 month', $endMonth);
                $categories = $categories->toArray();
                $categories = $categories;

                $monthNumber = [];
                for ($a = 0; $a < count($categories); $a++) {
                    array_push($monthNumber, $categories[$a]->format('m'));

                    if ($categories[$a]->format('F') == "January") {
                        $categories[$a] =  "Januari " . $categories[$a]->format('Y');
                    } else if ($categories[$a]->format('F') == "February") {
                        $categories[$a] =  "Februari " . $categories[$a]->format('Y');
                    } else if ($categories[$a]->format('F') == "March") {
                        $categories[$a] =  "Maret " . $categories[$a]->format('Y');
                    } else if ($categories[$a]->format('F') == "May") {
                        $categories[$a] =  "Mei " . $categories[$a]->format('Y');
                    } else if ($categories[$a]->format('F') == "June") {
                        $categories[$a] =  "Juni " . $categories[$a]->format('Y');
                    } else if ($categories[$a]->format('F') == "July") {
                        $categories[$a] =  "Juli " . $categories[$a]->format('Y');
                    } else if ($categories[$a]->format('F') == "August") {
                        $categories[$a] =  "Agustus " . $categories[$a]->format('Y');
                    } else if ($categories[$a]->format('F') == "October") {
                        $categories[$a] =  "Oktober " . $categories[$a]->format('Y');
                    } else if ($categories[$a]->format('F') == "December") {
                        $categories[$a] =  "Desember " . $categories[$a]->format('Y');
                    } else {
                        $categories[$a] =  $categories[$a]->format('F Y');
                    }
                }

                $data = $data->where('created_at', '>', $now->subDays(364));
                // $billing = $billing->where('created_at', '>', $now->subDays(364));

                $data = $data->selectRaw('outlet_id, outlet_name, (DATE_FORMAT(created_at, "%Y-%m")) as register_date, (DATE_FORMAT(created_at, "%m")) as month_number')
                    ->groupBy('outlet_id')->orderBy('register_date');
            }
            $billing = $billing->whereIn('outlet_id', $data->pluck('outlet_id'))->where('workstate_id', 14)->get();
            $data = $data->get()->toArray();
            $newData = [];
            for ($a = 0; $a < count($data); $a++) {

                $totalBillingAtThatTime = $billing->where('outlet_id', $data[$a]['outlet_id'])->count();

                if ($totalBillingAtThatTime == 1) {
                    $data[$a]['is_subscribe'] = 1;
                    $data[$a]['is_subscribe_name'] = "Total outlet: ";
                    $data[$a]['total_outlet'] = 1;

                    array_push($newData, $data[$a]);
                }
            }

            return $data = ['data' => $newData, 'categories' => $categories, 'month_number' => $monthNumber];
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // create invoice on xendit
    public function giveBonusPackage(Request $req)
    {
        try {
            $data = DB::transaction(function () use ($req) {
                $package = SubscriptionPackage::whereId($req->package_id)->first();

                $data = new Billing;
                $data->company_id = $req->company_id;
                $data->outlet_id = $req->outlet_id;
                $data->subscription_package_id = $package->id;
                $data->outlet_name = $req->outlet_name;
                $data->subscription_package_name = $package->name;
                $data->subscription_package_duration = $package->days;
                $data->subscription_package_price = $package->price;
                $data->workstate_id = 14;
                $data->workstate_name = 'Confirmed';
                $data->paid_at = Carbon::now();
                $data->save();

                // update outlet expired_date
                $outlet = Outlet::find($req->outlet_id);
                $outlet->active_period += $package->days;
                if ($outlet->end_date < date('Y-m-d'))
                    $outlet->end_date = date('Y-m-d', strtotime(date('Y-m-d') . " + $package->days days"));
                else
                    $outlet->end_date = date('Y-m-d', strtotime($outlet->end_date . " + $package->days days"));
                $outlet->save();

                return $data;
            });
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Memberikan Bonus Paket!',
                'id' => $data->id
            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // set interaction status
    public function setInteractionStatus(Request $req)
    {
        try {
            $data = DB::transaction(function () use ($req) {
                $interactionStatus = json_decode($req->interaction_status);
                sort($interactionStatus);
                // Query Insert Data
                $outlet = Outlet::find($req->outlet_id);
                $outlet->interaction_status = json_encode($interactionStatus);
                $outlet->save();
                $this->interactionSendMessage($req->outlet_id, $outlet->interaction_status);
                return $outlet;
            });
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Memberikan Bonus Paket!',
                'id' => $data->id
            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function interactionSendMessage($outlet_id, $interactionStatus)
    {
        try {
            $outlet = Outlet::find($outlet_id);

            $header = array(
                "Content-Type: application/json",
                "Authorization: " . env("ALATWA_API_KEY")
            );
            $message = "";
            $interactionStatus = json_decode($interactionStatus);
            if ($interactionStatus[count($interactionStatus) - 1] == 1) {
                $message = "sapaan 1";
            } else if ($interactionStatus[count($interactionStatus) - 1] == 2) {
                $message = "sapaan 2";
            } else if ($interactionStatus[count($interactionStatus) - 1] == 3) {
                $message = "sapaan 3";
            } else if ($interactionStatus[count($interactionStatus) - 1] == 4) {
                $message = "sapaan 4";
            } else if ($interactionStatus[count($interactionStatus) - 1] == 5) {
                $message = "sapaan 5";
            }

            $data = array(
                "device" => env("ALATWA_DEVICE"),
                "type" => "text",
                "phone" => $outlet->phone,
                "message" => $message
            );

            // $convertPhone = "";
            // if(substr($outlet->phone, 0, 2) == "08" ){
            //     $convertPhone = "62" . substr($outlet->phone, 1);
            // }

            $param_post = json_encode($data, JSON_PRETTY_PRINT);
            $post        = curl_init("https://app.alatwa.com/api/send/message/text");
            curl_setopt($post, CURLOPT_HTTPHEADER, $header);
            curl_setopt($post, CURLOPT_POST, 1);
            curl_setopt($post, CURLOPT_POSTFIELDS, $param_post);
            curl_setopt($post, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($post, CURLOPT_CONNECTTIMEOUT, 0);
            curl_setopt($post, CURLOPT_TIMEOUT, 5);
            $response = curl_exec($post);
            curl_close($post);

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengirim Pesan!',
            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function sendMessage(Request $req, $outlet_id)
    {
        try {
            $outlet = Outlet::find($outlet_id);

            $header = array(
                "Content-Type: application/json",
                "Authorization: " . env("ALATWA_API_KEY")
            );
            $data = array(
                "device" => env("ALATWA_DEVICE"),
                "type" => "text",
                "phone" => $outlet->phone,
                "message" => $outlet->name . " \n " . $outlet->phone
            );

            // $convertPhone = "";
            // if(substr($outlet->phone, 0, 2) == "08" ){
            //     $convertPhone = "62" . substr($outlet->phone, 1);
            // }

            $param_post = json_encode($data, JSON_PRETTY_PRINT);
            $post = curl_init("https://app.alatwa.com/api/send/message/text");
            curl_setopt($post, CURLOPT_HTTPHEADER, $header);
            curl_setopt($post, CURLOPT_POST, 1);
            curl_setopt($post, CURLOPT_POSTFIELDS, $param_post);
            curl_setopt($post, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($post, CURLOPT_CONNECTTIMEOUT, 0);
            curl_setopt($post, CURLOPT_TIMEOUT, 5);
            $response = curl_exec($post);
            curl_close($post);

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengirim Pesan!',
            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }
}
