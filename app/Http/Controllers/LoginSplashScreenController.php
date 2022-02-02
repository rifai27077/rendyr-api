<?php

namespace App\Http\Controllers;

use App\Models\LoginSplashScreen;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class LoginSplashScreenController extends Controller
{

    // Validation
    public function validation($req)
    {
        return Validator::make($req->all(), [
            'image' => 'required|mimes:png,jpg,jpeg|max:3072',
        ], [
            'required' => 'Gambar Tidak Boleh Kosong',
            'mimes' => 'Gambar Harus PNG, JPG, JPEG'
        ]);
    }


    // Get All Image Available
    public function fetch(Request $req)
    {
        try {

            // Get Data
            $data = LoginSplashScreen::paginate(8);
            if ($req->data != null && $req->purpose == 'search') {
                $data = LoginSplashScreen::where('name', 'like', "%$req->data%")->paginate(8);
            }

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Get Selected Image To Display
    public function getSelectedImage()
    {
        try {

            // Get Data
            $data = LoginSplashScreen::where('is_selected', 1)->first();

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    public function getSelectedImageRegisterPage()
    {
        try {

            // Get Data
            $data = LoginSplashScreen::where('is_selected_register_page', 1)->first();

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Set Selected Image
    public function setSelectedImage(Request $req, $id)
    {
        try {

            // Set All Unselected
            $arrEdit = [];
            if ($req->login_page == 'true') $arrEdit['is_selected'] = 0;
            if ($req->register_page == 'true') $arrEdit['is_selected_register_page'] = 0;
            DB::table('login_splash_screens')->update($arrEdit);

            // Set New Image Selected
            $data = LoginSplashScreen::whereId($id)->first();
            if ($req->login_page == 'true') $data->is_selected = 1;
            if ($req->register_page == 'true') $data->is_selected_register_page = 1;
            $data->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menerapkan Gambar!',
                'id' => $data->id
            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Search Image
    public function search(Request $req)
    {
    }


    // Store Image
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

            // Query Insert Image
            $image = $req->file('image');
            $imageName = $image->getClientOriginalName();
            $dt = Carbon::now();
            $year = Carbon::parse($dt)->format('Y');
            $month = Carbon::parse($dt)->format('m');
            if ($req->image_name != '') {
                $imageName = Str::slug($req->image_name) . '.' . $image->getClientOriginalExtension();
            }
            $filePath = "kasair/" . $year . "/" . $month . "/images/resources/" . $imageName;
            Storage::disk('s3')->put($filePath, file_get_contents($req->image));
            // Insert Data
            $data = new LoginSplashScreen;
            $data->name = $filePath;
            $data->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $data->id
            ]);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // delete image
    public function delete($id)
    {
        try {

            // Delete Image
            $oldImageName = LoginSplashScreen::whereId($id)->first()->name;
            if (Storage::disk('s3')->exists($oldImageName)) {
                Storage::disk('s3')->delete($oldImageName);
            }

            // Delete From Database
            LoginSplashScreen::whereId($id)->delete();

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

}
