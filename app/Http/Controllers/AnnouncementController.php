<?php

namespace App\Http\Controllers;

use App\Jobs\SendFcmNotificationJob;
use App\Models\Announcement;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Kreait\Laravel\Firebase\Facades\Firebase;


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

    // public function sendNotification(Request $request, $id)
    // {
    //     $announcement = Announcement::find($id);
    //     if (!$announcement) {
    //         return response()->json(['message' => 'Announcement not found'], 404);
    //     }

    //     // 1. Ambil Token FCM dari Database
    //     $query = User::whereNotNull('fcm_token')->where('fcm_token', '!=', '');

    //     if ($announcement->all_outlets != 1) {
    //         $outletIds = json_decode($announcement->outlets);
    //         $query->whereIn('outlet_id', $outletIds);
    //     }

    //     $firebaseTokens = $query->pluck('fcm_token')->toArray();

    //     if (empty($firebaseTokens)) {
    //         return response()->json(['message' => 'Tidak ada token ditemukan'], 404);
    //     }

    //     // 2. Persiapkan Pesan
    //     $messaging = app('firebase.messaging');
    //     $notification = Notification::create($announcement->title, $announcement->description);

    //     $message = CloudMessage::new()
    //         ->withNotification($notification)
    //         ->withData(['announcement_id' => (string) $id]); // Data tambahan jika perlu

    //     // 3. Kirim secara Individual (Karena endpoint Batch/Multicast lama sudah mati)
    //     try {
    //         $successCount = 0;
    //         $failCount = 0;

    //         foreach ($firebaseTokens as $token) {
    //             try {
    //                 // Buat pesan spesifik untuk tiap token
    //                 $singleMessage = CloudMessage::new()
    //                     ->withTarget('token', $token)
    //                     ->withNotification($notification)
    //                     ->withData(['announcement_id' => (string) $id]);

    //                 $messaging->send($singleMessage);
    //                 $successCount++;
    //             } catch (\Exception $e) {
    //                 $failCount++;
    //                 \Log::warning("FCM Token Error: " . $e->getMessage());
    //             }
    //         }


    //         // 4. Update Status Announcement
    //         $announcement->update([
    //             'status' => 2,
    //             'send_time' => Carbon::now()
    //         ]);

    //         return response()->json([
    //             'title' => 'success',
    //             'message' => "Berhasil Mengirim! ($successCount perangkat terjangkau)",
    //             'id' => $announcement->id
    //         ]);
    //     } catch (\Exception $e) {
    //         \Log::error("FCM General Error: " . $e->getMessage());
    //         return response()->json(['message' => 'Gagal total mengirim notifikasi'], 500);
    //     }
    // }

    public function sendNotification(Request $request, $id)
    {
        $announcement = Announcement::find($id);
        if (!$announcement) {
            return response()->json(['message' => 'Announcement not found'], 404);
        }

        // Cek apakah ada user sebelum menjalankan job
        $userExists = User::whereNotNull('fcm_token')->where('fcm_token', '!=', '')->exists();
        if (!$userExists) {
            return response()->json(['message' => 'Tidak ada token ditemukan'], 404);
        }

        // Picu Job (Masuk ke antrian)
        dispatch(new SendFcmNotificationJob($id));

        return response()->json([
            'title' => 'success',
            'message' => 'Proses pengiriman dimulai di latar belakang. Silakan cek berkala.',
            'id' => $announcement->id
        ]);
    }
}
