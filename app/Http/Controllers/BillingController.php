<?php

namespace App\Http\Controllers;

use App\Helpers\BillingHelper;
use Illuminate\Http\Request;
use App\Models\Billing;
use App\Models\Outlet;
use App\Models\User;
use App\Models\SubscriptionPackage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Message;
use App\Mail\BillingConfirmEmail;
use Illuminate\Support\Facades\Mail;

class BillingController extends Controller
{

    // Get Billing Info for Outlet
    public function getBillingInfo(Request $req, $outlet_id)
    {
        try {

            $data = Billing::where([
                ['outlet_id', $outlet_id],
            ])->with('subscriptionPackage')->first();

            // return JSON
            return response()->json($data);

        } catch (\Exception $e) {
            
            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }

    
    // Get Billing For Outlet
    public function getOutletBilling(Request $req, $outlet_id)
    {
        try {

            $data = Billing::where('outlet_id', $outlet_id);

            if ($req->startDate && $req->endDate) {
                $data->whereBetween('created_at', [$req->startDate, $req->endDate]);
            }

            // Generate DataTable
            return DataTables::of($data->orderBy('created_at', 'DESC')->get())
                ->addIndexColumn()
                ->addColumn('action', function ($data) use ($req) {
                    $url = 'billing';
                    $outlet_id = $req->outlet_id;
                    $role_id = $req->role_id;
                    return view('component.billing_action_column', compact('data', 'url', 'outlet_id', 'role_id'))->render();
                })
                ->addColumn('package_name', function ($data) {
                    return $data->subscriptionPackage->name;
                })
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->editColumn('confirmed_at', function ($data) {
                    return date('d-m-Y', strtotime($data->confirmed_at));
                })
                ->editColumn('approved_at', function ($data) {
                    return date('d-m-Y', strtotime($data->approved_at));
                })
                ->removeColumn('id')
                ->rawColumns(['action'])
                ->make(true);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Get 1 Row Data
    public function getDetailOutletBilling(Request $req, $id)
    {
        try {

            // Query Data
            $data = Billing::whereId($id)->first();

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }    


    // Get Unconfirmed Billing DataTable for Vendor
    public function getVendorBilling(Request $req)
    {
        try {
            
            // Query Data
            $data = Billing::where([
                ['workstate_id', 13]
            ])->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($data) use ($req) {
                    $url = 'invoice';
                    $outlet_id = $req->outlet_id;
                    $role_id = $req->role_id;
                    return view('component.billing_action_column', compact('data', 'url', 'outlet_id', 'role_id'))->render();
                })
                ->addColumn('company_name', function ($data) {
                    return $data->company->name;
                })
                ->addColumn('package_name', function ($data) {
                    return $data->subscriptionPackage->name;
                })
                ->addColumn('outlet_name', function ($data) {
                    return $data->outlet->name;
                })
                ->addColumn('outlet_address', function ($data) {
                    return $data->outlet->address;
                })
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->removeColumn('id')
                ->rawColumns(['action'])
                ->make(true);

        } catch (\Exception $e) {
            
            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Get Detail of Billing Vendor
    public function getDetailVendorBilling(Request $req, $id)
    {
        try {

            // Query Data
            $data = Billing::whereId($id)->with('outlet')->first();

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Get Outlet Expired
    public function checkOutletSubscription(Request $req, $outlet_id)
    {
        try {

            $response = BillingHelper::checkIsSubscribed($req, $outlet_id);
            // $response = [];
            // // Get Unpaid Billing
            // $unpaidBilling = Billing::where([
            //     ['outlet_id', $outlet_id],
            //     ['workstate_id', 12],
            //     // ['end_date', '>', date('Y-m-d')]
            // ])->whereHas('outlet', function (Builder $query) {
            //     $query->where('end_date', '>', date('Y-m-d'));
            // });
            // if ($unpaidBilling->count() != 0) {
            //     $compareDate = strtotime($unpaidBilling->first()->end_date) - strtotime(date('Y-m-d'));
            //     $response = [
            //         'status' => 'unpaid',
            //         'message' => 'Anda Memiliki Tagihan Untuk Dibayar',
            //         'billing_id' => $unpaidBilling->first()->id,
            //         'package' => SubscriptionPackage::whereId($unpaidBilling->first()->subscription_package_id)->first()
            //     ];
            // } else {
            //     // Get Paid Billing
            //     $paidBilling = Billing::where([
            //         ['outlet_id', $outlet_id],
            //         ['workstate_id', 13]
            //     ])->whereHas('outlet', function (Builder $query) {
            //         $query->where('end_date', '>', date('Y-m-d'));
            //     });
            //     if ($paidBilling->count() != 0) {
            //         $response = [
            //             'status' => 'paid',
            //             'message' => 'Harap Tunggu Admin Kasair Konfirmasi Pembayaran Anda',
            //             'package' => SubscriptionPackage::whereId($paidBilling->first()->subscription_package_id)->first()
            //         ];
            //     } else {
            //         // Get Confirmed Billing
            //         $confirmedBilling = Billing::where([
            //             ['outlet_id', $outlet_id],
            //             ['workstate_id', 14]
            //         ])->whereHas('outlet', function (Builder $query) {
            //             $query->where('end_date', '>', date('Y-m-d'));
            //         });
            //         if ($confirmedBilling->count() != 0) {
            //             $outletEndDate = Outlet::whereId($outlet_id)->first()->end_date;
            //             $compareDate = strtotime($outletEndDate) - strtotime(date('Y-m-d'));
            //             $dayDiff = round($compareDate / (60 * 60 * 24));
            //             $response = [
            //                 'status' => 'confirmed',
            //                 'day_diff' => $dayDiff,
            //                 'message' => 'Pembayaran Sudah Dikonfirmasi Oleh Admin, Selamat Menikmati Layanan Kasair',
            //                 'package' => SubscriptionPackage::whereId($confirmedBilling->first()->subscription_package_id)->first()
            //             ];
            //         } else {
            //             // Check is Suspended or Free Trial
            //             $suspended = Billing::where('outlet_id', $req->outlet_id)->whereHas('outlet', function (Builder $query) {
            //                 $query->where('end_date', '>', date('Y-m-d'));
            //             });
            //             if ($suspended->count() != 0) {
            //                 // Suspended
            //                 $outletEndDate = Outlet::whereId($outlet_id)->first()->end_date;
            //                 $compareDate = strtotime($outletEndDate) - strtotime(date('Y-m-d'));
            //                 $dayDiff = round($compareDate / (60 * 60 * 24));
            //                 $response = [
            //                     'status' => 'ended',
            //                     'day_diff' => $dayDiff += 14,
            //                     'message' => 'Masa Berlangganan Anda Sudah Habis, Sisa Masa Toleransi ' . $dayDiff . ' Hari'
            //                 ];
            //             } else if ($suspended->count() == 0) {
            //                 // Free Trial Mode
            //                 $outletEndDate = Outlet::whereId($outlet_id)->first()->end_date;
            //                 if ($outletEndDate < date('Y-m-d')) {
            //                     $compareDate = strtotime($outletEndDate) - strtotime(date('Y-m-d'));
            //                     $dayDiff = round($compareDate / (60 * 60 * 24));
            //                     $response = [
            //                         'status' => 'free trial',
            //                         'day_diff' => $dayDiff,
            //                         'message' => 'Anda Menggunakan Mode Percobaan Gratis Selama ' . $dayDiff . ' Hari'
            //                     ];
            //                 } else {
            //                     $response = [
            //                         'status' => 'not subscribed',
            //                     ];
            //                 }
            //             }
            //         }
            //     }
            // }
            
            // Return JSON
            return response()->json($response);

        } catch (\Exception $e) {
            
            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Outlet Subscribe
    public function subscribe(Request $req, $outlet_id)
    {
        try {
            
            // Query Insert Data
            $package = SubscriptionPackage::whereId($req->subscription_package_id)->first();
            $outlet = Outlet::whereId($outlet_id)->first();

            $data = new Billing;
            $data->company_id = $outlet->company->id;
            $data->outlet_id = $outlet_id;
            $data->subscription_package_id = $package->id;
            $data->workstate_id = 12;
            $data->outlet_name = $outlet->name;
            $data->subscription_package_name = $package->name;
            $data->subscription_package_duration = $package->duration;
            $data->subscription_package_price = $package->price;
            $data->workstate_name = 'Unpaid';
            $data->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Silahkan Ikuti Instruksi Selanjutnya',
                'id' => $data->id
            ]);

        } catch (\Exception $e) {
            
            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Post Billing Image
    public function postBillingImage(Request $req, $id)
    {
        // Validation
        $validator = Validator::make($req->all(), [
            'billing_image' => 'required|mimes:jpeg,jpg,png|max:9124',
        ], [
            'required' => 'Upload Gambar Terlebih Dahulu'
        ]);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        try {
            
            // Upload Image
            $image = $req->file('billing_image');
            $imageName = $image->getClientOriginalName();
            $image->move(public_path('image/billing'), $imageName);

            // Update Data
            $data = Billing::whereId($id)->first();
            $data->update([
                'billing_image' => $imageName,
                'workstate_id' => 13,
                'confirmed_at' => date('Y-m-d H:i:s'),
                'workstate_name' => 'Paid'
            ]);

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Harap Tunggu Konfirmasi Dari Admin Ya, Terima Kasih!',
                'id' => $data->id
            ]);

        } catch (\Exception $e) {
            
            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Confirm Outlet Billing by Vendor
    public function confirmBilling(Request $req)
    {
        try {

            $subscription = SubscriptionPackage::whereId($req->subscription_package_id)->first();
            $outlet = Outlet::whereId($req->outlet_id)->first();
            $endDate = date('Y-m-d', strtotime($outlet->end_date . ' + ' . $subscription->duration . ' days'));
            
            // Set Outlet End Date
            $outlet->update([
                'end_date' => $endDate,
                'is_suspended' => 0
            ]);

            // Set Billing Status
            Billing::whereId($req->billing_id)->update([
                'approved_at' => date('Y-m-d H:i:s'),
                'workstate_id' => 14,
                'workstate_name' => 'Confirmed'
            ]);

            // Send Email To Outlet Owner
            $user = User::whereHas('userXRole', function (Builder $query) {
                $query->where('role_id', 1);
            })->where('outlet_id', $req->outlet_id)->first();
            $data = [
                'user_name' => $user->name,
                'package_name' => $subscription->name,
                'package_duration' => $subscription->duration,
                'package_price' => number_format($subscription->price, null, null, '.'),
                'outlet_name' => $outlet->name
            ];
            Mail::to($user->email)->send(new BillingConfirmEmail($data));

            // Send Message To Outlet Owner
            $message = new Message;
            $message->outlet_id_from = 1;
            $message->outlet_id_to = $req->outlet_id;
            $message->from = $req->vendor_user_id;
            $message->to = $user->id;
            $message->message = 'Transaksi Langganan Kamu Berhasil';
            $message->is_read = 0;
            $message->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Konfirmasi Tagihan',
                'id' => $outlet->id
            ]);

        } catch (\Exception $e) {
            
            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }


    // Outlet Cancel Billing
    public function cancelBilling(Request $req, $id)
    {
        try {

            Billing::whereId($id)->delete();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Pembatalan Berhasil!'
            ]);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }

}