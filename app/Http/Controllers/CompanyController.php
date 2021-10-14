<?php

namespace App\Http\Controllers;

use App\Models\Outlet;
use App\Helpers\BillingHelper;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class CompanyController extends Controller
{

    // get outlet list
    public function getOutletList($id)
    {
        try {
            // Get Outlet
            $data = Outlet::where('company_id', $id)->get();
            $data->transform(function (Outlet $item) {
                $subscriptionStatus = BillingHelper::outletStatus($item->id);
                $dayDiff = $subscriptionStatus['day_diff'];
                $item['day_diff'] = $dayDiff;
                $hasPendingBill = 0;
                if ($item->latestBill) {
                    $hasPendingBill = $item->latestBill->workstate_id == 12 ? 1 : 0;
                }
                $item['has_pending_bill'] = $hasPendingBill;
                return $item;
            });
            // Return Response
            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // get referal code
    public function getReferalCode($id) {
        $referalCode = Company::find($id, ['owner_referal_code']);
        return $referalCode;
    }

    // get referal code
    public function getHasReferalDiscount($id, $outletId) {
        $hasReferalDiscount = 0;
        $referalCode = Company::find($id, ['referal_code']);
        $outlet = Outlet::find($outletId);
        if ($referalCode != '' && $outlet->latestBill == null) {
            $hasReferalDiscount = 1;
        }
        return $hasReferalDiscount;
    }

    // update outlet
    public function updateOutlet(Request $req, $outlet_id)
    {
        $validator = Validator::make($req->all(), [
            'company_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'name' => 'required|min:3',
            'phone' => 'required|min:10',
            'address' => 'required|min:3',
            'image' => 'nullable|mimes:jpeg,jpg,png|max:6000',
            'description' => 'nullable',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        try {
            $outlet = Outlet::whereId($outlet_id)->first();
            $imageName = $outlet->image;

            // Check Image
            if ($req->hasFile('image')) {
                // Delete Old Image
                if (!$imageName == 'dummy-img.png') {
                    unlink($req->img_dir . '/' . $imageName);
                }
                // Upload Image
                $image = $req->file('image');
                $imageName = time() . "-" . Str::slug($req->name) . '.' . $image->getClientOriginalExtension();
                $image->move($req->img_dir, $imageName);
            }

            $outlet->name = $req->name;
            $outlet->address = $req->address;
            $outlet->image = $imageName;
            $outlet->phone = $req->phone;
            $outlet->description = $req->description;
            $outlet->save();

            // Return Response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Outlet'
            ]);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

}
