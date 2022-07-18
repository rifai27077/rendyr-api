<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class AnnouncementController extends Controller
{

    // Validations
    public function validation($req)
    {
        return Validator::make($req->all(), [
            'description' => 'required|max:3000',
            'title' => 'required|min:3'
        ], [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'min' => 'Kolom :attribute minimal 3 digit',
            'numeric' => 'Kolom :attribute harus berupa angka'
        ], [
            'description' => 'Keterangan',
            'Announcement_category_id' => 'Kategori',
            'date' => 'tanggal',
            'title' => 'Judul'
        ]);
    }

    // Index Page
    public function index(Request $req)
    {
        $data = new Announcement();

        if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
            $data = $data->where('show_time', '>=', $req->startDate);
            $data = $data->where('show_time', '<=', $req->endDate);
        }

        if ($req->has('status') && $req->status != '') {
            $data = $data->where('status', $req->status);
        }

        // Return DataTable
        return DataTables::of($data->orderBy('show_time', 'DESC')->get())
            ->addIndexColumn()
            ->addColumn('action', function ($data) use ($req) {
                $url = 'announcement';
                $outlet_id = $req->outlet_id;
                return view('component.announcement_action_column', compact('data', 'url', 'outlet_id'))->render();
            })
            ->addColumn('status_name', function ($data) {
                $status_display = "";
                if ($data->status == 1) {
                    $status_display = "Belum dikirim";
                } else {
                    $status_display = "Terkirim";
                }
                return $status_display;
            })
            ->editColumn('show_time', function ($data) {
                return date('d-m-Y H:i:s', strtotime($data->show_time));
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    // Get All Announcement Data
    public function fetch(Request $req)
    {
        try {
            // Query Data
            $data = Announcement::all();

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Get 1 Row Data
    public function get($id)
    {
        try {
            // Query Data
            $data = Announcement::whereId($id)->first();
            if($data){
                $data->status_name = $data->status == 1 ? "Belum dikirim" : "Terkirim";
            }

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Store Data
    public function store(Request $req)
    {
        // Validasi Data
        $validator = $this->validation($req);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
        try {

            $show_time = $req->date . " " . $req->time;
            $outlets = json_encode($req->outlets);

            // Query Insert Data
            $item = new Announcement();
            $item->title = $req->title;
            $item->description = $req->description;
            $item->show_time = $show_time;
            $item->status = $req->status;
            $item->all_outlets = $req->all_outlets;
            $item->outlets = $req->all_outlets == 1 ? '[]' : $outlets;
            $item->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $item->id
            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Update Data
    public function update(Request $req, $id)
    {
        // Validasi Data
        $validator = $this->validation($req);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
        try {
            $show_time = $req->date . " " . $req->time;
            $outlets = json_encode($req->outlets);

            // Query Insert Data
            $item = Announcement::whereId($id)->first();
            $item->title = $req->title;
            $item->description = $req->description;
            $item->show_time = $show_time;
            $item->status = $req->status;
            $item->all_outlets = $req->all_outlets;
            $item->outlets = $req->all_outlets == 1 ? '[]' : $outlets;
            $item->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $item->id
            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Delete Data
    public function delete($id)
    {
        try {

            // Delete Data
            Announcement::whereId($id)->delete();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Data!'
            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function sendNotification(Request $request, $id)
    {
        // $firebaseToken = User::whereNotNull('device_token')->pluck('device_token')->all();
        $firebaseToken = ['d8ZRGvuHkNpnis6iTrJtI6:APA91bGmUtLf_XdZ4X-rvGviGPdqAokQUw-_P75r0VbejRzja3FROS2PV2yJzll6nkCm4ET_xPNOpomD8SZgIcWNIylKgY0RjGwp7GRBiN6ygXUpoL2MWd4kvDrx6WvsRa3DxtfLjuHZ', 'f8Java6bRnPdjAX9oo5BLT:APA91bFERDdWm1Z81at7mq6Bm2ayTltBzIjgdrNFaFQajhViZnMMvmb1qoM2yAIchnnSrsappm9roijLeDNGMUZ2aSUb3utfmu0De_G_JAsHEOW5v1R7aDoHfZemcY2c0W9XMlGIA3Zt'];

        $SERVER_API_KEY = 'AAAAgSQXduE:APA91bGGtNtb6FKm3Al7EBBqQz_vOtFco9e3xYLNQsSg-LPezrYkwhtuHshPfiQP2pF3Hn-8bWZs_yq9Ve04WTyf2ehy7Pa1aboIiyxXYv79_0bVLYfDw70rW4XwrKn865RO8szZ394v';

        $announcement = Announcement::whereId($id)->first();

        $data = [
            "registration_ids" => $firebaseToken,
            "notification" => [
                "title" => $announcement->title,
                "body" => $announcement->description,
            ]
        ];
        $dataString = json_encode($data);

        $headers = [
            'Authorization: key=' . $SERVER_API_KEY,
            'Content-Type: application/json',
        ];

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dataString);

        $response = curl_exec($ch);

        $announcement->status = 2;
        $announcement->save();

        // Return Success Message
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Mengirim!',
            'id' => $announcement->id
        ]);
    }
}
