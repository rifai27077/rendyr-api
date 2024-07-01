<?php

namespace App\Http\Controllers;

use App\Helpers\MarketingFeeHistoryHelper;
use App\Helpers\StorageHelper;
use App\Http\Requests\MarketingPartnerRequest;
use App\Models\MarketingPartner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;
use Intervention\Image\ImageManagerStatic as Image;

class MarketingPartnerController extends Controller
{

    protected $filePath = "kasair/image/marketing-partner/default-profile.svg";

    // datatable
    public function index(Request $req)
    {
        $data = MarketingPartner::where('outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0);
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->addColumn('balance', function ($data) {
                $balance = MarketingFeeHistoryHelper::getMarketingPartnerBalance($data->id);
                return 'Rp ' . number_format($balance, 0, '.', '.');
            })
            ->editColumn('created_at', function ($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->make(true);
    }

    // fetch
    public function fetch(Request $req)
    {
        $data = MarketingPartner::where('outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0)->get();
        return response()->json($data);
    }

    // get
    public function get($id)
    {
        $data = MarketingPartner::find($id);
        if (!$data)
            return response()->make('', 204);
        return response()->json($data);
    }

    // store
    public function store(MarketingPartnerRequest $req)
    {
        $data = new MarketingPartner();
        $filePath = $this->filePath;
        if ($req->hasFile('profile_image')) {
            $image = $req->file('profile_image');
            $imageName = time() . Str::slug($req->name) . '.' . $image->getClientOriginalExtension();
            $compressedImg = Image::make($image->getRealPath());
            $compressedImg->encode('jpg', 50);
            try {
                // upload image s3
                $filePath = StorageHelper::store("/images/marketing-partner/", $imageName, $compressedImg, true);
            } catch (\Exception $e) {
                return response()->json([
                    'title' => 'warning',
                    'message' => 'Proses upload gambar gagal, harap coba lagi atau hubungi developer',
                    'exception' => $e->getMessage()
                ], 422);
            }
        }
        $data->outlet_id = $req->outlet_id;
        $data->name = $req->name;
        $data->profile_image = $filePath;
        $data->email = $req->email;
        $data->phone = $req->phone;
        $data->instagram = $req->has('instagram') ? $req->instagram : '';
        $data->twitter = $req->has('twitter') ? $req->twitter : '';
        $data->facebook = $req->has('facebook') ? $req->facebook : '';
        $data->description = $req->description;
        $data->save();
        // return response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menambah Data!',
            'id' => $data->id
        ]);
    }

    // update
    public function update(MarketingPartnerRequest $req, $id)
    {
        $data = MarketingPartner::find($id);
        if (!$data)
            return response()->make('', 204);
        $filePath = $this->filePath;
        if ($req->hasFile('profile_image')) {
            // delete old image
            if ($data->profile_image !== $filePath) {
                if (Storage::disk('s3')->exists($data->profile_image)) {
                    Storage::disk('s3')->delete($data->profile_image);
                }
            }
            $image = $req->file('profile_image');
            $imageName = time() . Str::slug($req->name) . '.' . $image->getClientOriginalExtension();
            $compressedImg = Image::make($image->getRealPath());
            $compressedImg->encode('jpg', 50);
            try {
                // upload image s3
                $filePath = StorageHelper::store("/images/marketing-partner/", $imageName, $compressedImg, true);
            } catch (\Exception $e) {
                return response()->json([
                    'title' => 'warning',
                    'message' => 'Proses upload gambar gagal, harap coba lagi atau hubungi developer',
                    'exception' => $e->getMessage()
                ], 422);
            }
            $data->profile_image = $filePath;
        }
        $data->name = $req->name;
        $data->email = $req->email;
        $data->phone = $req->phone;
        $data->instagram = $req->has('instagram') ? $req->instagram : $data->instagram;
        $data->twitter = $req->has('twitter') ? $req->twitter : $data->twitter;
        $data->facebook = $req->has('facebook') ? $req->facebook : $data->facebook;
        $data->description = $req->description;
        $data->save();
        // return response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Mengubah Data!',
            'id' => $data->id
        ]);
    }

    // delete
    public function delete($id)
    {
        $data = MarketingPartner::find($id);
        if (!$data)
            return response()->make('', 204);
        // delete image
        if ($data->profile_image != $this->filePath) {
            if (Storage::disk('s3')->exists($data->profile_image)) {
                Storage::disk('s3')->delete($data->profile_image);
            }
        }
        $data->delete();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menghapus Data!'
        ]);
    }

}
