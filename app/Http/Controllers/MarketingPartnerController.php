<?php

namespace App\Http\Controllers;

use App\Models\MarketingFeeHistory;
use App\Models\MarketingPartner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;

class MarketingPartnerController extends Controller
{

    private $rules;

    public function __construct(Request $req)
    {
        $this->rules = [
            'outlet_id' => 'required|exists:outlets,id',
            'profile_image' => 'nullable|mimes:jpeg,jpg,png|max:3072',
            'email' => 'required|email:rfc,dns|unique:marketing_partners,email',
            'name' => 'required|string',
            'phone' => 'required|numeric|min:10',
        ];
    }

    // Validation
    public function validation($req)
    {
        return Validator::make($req->all(), $this->rules);
    }

    // DataTable
    public function index(Request $req)
    {
        try {
            $data = MarketingPartner::where('outlet_id', $req->outlet_id)->get();
            return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('profile_image', function($data) use($req) {
                $image = $req->getSchemeAndHttpHost() . '/image/marketing-partner/' . $data->profile_image;
                return view('component.image_column', compact('image'));
            })
            ->addColumn('action', function($data) use ($req) {
                $url = 'marketing-partner';
                $outlet_id = $req->outlet_id;
                return view('component.action_column', compact('data', 'url', 'outlet_id'))->render();
            })
            ->addColumn('balance', function($data) {
                $lastSaldo = MarketingFeeHistory::where('marketing_partner_id', $data->id)->first()->saldo ?? 0;
                return 'Rp ' . number_format($lastSaldo, 0, '.', '.');
            })
            ->editColumn('created_at', function($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->removeColumn('id')
            ->rawColumns(['action'])
            ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get All
    public function fetch(Request $req)
    {
        try {
            $data = MarketingPartner::where('outlet_id', $req->outlet_id)->get();
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get
    public function get($id)
    {
        try {
            $data = MarketingPartner::whereId($id)->first();
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Store
    public function store(Request $req)
    {
        $validator = $this->validation($req);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        try {
            $data = new MarketingPartner();
            $data->profile_image = 'default-profile.svg';
            // If Has File
            if ($req->hasFile('profile_image')) {
                $image = $req->file('profile_image');
                $imageName = time() . Str::slug($req->name) . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('image/profile'), $imageName);
                $data->profile_image = $imageName;
            }
            $data->outlet_id = $req->outlet_id;
            $data->name = $req->name;
            $data->email = $req->email;
            $data->phone = $req->phone;
            $data->description = $req->description;
            $data->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $data->id
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Update
    public function update(Request $req, $id)
    {
        $this->rules['email'] = 'email:rfc,dns|unique:marketing_partners,email,' . $id;
        $validator = $this->validation($req);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        try {
            $data = MarketingPartner::whereId($id)->first();
            $oldProfileImage = $data->profile_image;
            // If Has File
            if ($req->hasFile('profile_image')) {
                // Delete Old Image
                if ($oldProfileImage != 'default-profile.svg') {
                    if (file_exists(public_path('image/marketing-partner/' . $oldProfileImage))) {
                        unlink(public_path('image/marketing-partner/' . $oldProfileImage));
                    }
                }
                // Upload New
                $image = $req->file('profile_image');
                $imageName = time() . Str::slug($req->name) . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('image/profile'), $imageName);
                $data->profile_image = $imageName;
            }
            $data->outlet_id = $req->outlet_id;
            $data->name = $req->name;
            $data->email = $req->email;
            $data->phone = $req->phone;
            $data->description = $req->description;
            $data->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $data->id
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Delete
    public function delete($id)
    {
        try {
            // Delete Data
            MarketingPartner::whereId($id)->delete();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Data!'
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

}
