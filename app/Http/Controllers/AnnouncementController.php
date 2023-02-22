<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Support\Carbon;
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

        if ($req->has('keyword') && $req->keyword != '') {
            $data = $data->where('title', 'like', "%$req->keyword%")->orWhere('description', 'like', "%$req->keyword%");
        }

        if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
            $data = $data->where('show_time', '>=', $req->startDate);
            $data = $data->where('show_time', '<=', $req->endDate);
        }

        if ($req->has('status') && $req->status != '') {
            $data = $data->where('status', $req->status);
        }

        // Return DataTable
        return DataTables::of($data->orderBy('id', 'DESC')->get())
            ->addIndexColumn()
            ->addColumn('action', function ($data) use ($req) {
                $url = 'announcement';
                // $outlet_id = $req->outlet_id;
                $outlet_id = '';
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
            ->editColumn('send_time', function ($data) {
                return date('d-m-Y H:i:s', strtotime($data->send_time));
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
            if ($data) {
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

            $outlets = '[]';
            if ($req->has('outlets')) {
                $outlets = json_encode($req->outlets);
            }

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
        $announcement = Announcement::whereId($id)->first();
        if (!$announcement)
            return null;

        $firebaseToken = [];
        if ($announcement->all_outlets == 1) {
            $firebaseToken = User::where('fcm_token', "!=", "''")->pluck('fcm_token');
            // dd($firebaseToken);
        } else {
            $firebaseToken = User::whereIn('outlet_id', json_decode($announcement->outlets))->where('fcm_token', "!=", "''")->pluck('fcm_token');
            // dd($firebaseToken);
        }

        // dd($announcement);
        // dd($firebaseToken);
        // $fcmToken = User::where('')
        // $exampleToken = ['fDj-XZmFRpw_hSNBW32Nf4:APA91bEp_cUN7zqF_o3KcwUWaoI6fPzBK0NC4aK9f9T4DyJ0s4AylGZOgGQlnZs7ZrM4s0jchkFrzrZTPInHP0x4mwrKzSH501SKAHCfTWBe9H1Lh5SSap9c53t5XZOfe9JLwxItMLdQ', 'dwXCMZiRccnYK75-CGHo4c:APA91bER-2BoTOoU7PXkgclYyXa_okSVOW5p_E8efLelqNEaAJw5UhTiJeJ04pPv9KRgxtYGftB78UrGdvTk93xdwpy4-koqBh98iN_0snRAOS-2cySyoU613V3NFyC68e5SGYL6p0RJ'];
        // array_push($exampleToken);
        $SERVER_API_KEY = env('FIREBASE_SERVER_API_KEY');

        $data = [
            "registration_ids" => $firebaseToken,
            "notification" => [
                "title" => $announcement->title,
                "body" => $announcement->description,
                // "isScheduled" => true,
                // "scheduledTime" => "2022-08-08 15:55:00"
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
        $announcement->send_time = Carbon::now()->format("Y-m-d H:i:s");
        $announcement->save();

        // Return Success Message
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Mengirim!',
            'id' => $announcement->id
        ]);
    }
}
