<?php

namespace App\Http\Controllers;

use App\Helpers\StorageHelper;
use App\Http\Requests\LoginSplashScreenRequest;
use App\Models\LoginSplashScreen;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LoginSplashScreenController extends Controller
{

    // fetch
    public function fetch(Request $req)
    {
        $data = LoginSplashScreen::paginate(8);
        if ($req->has('data') && $req->data != null && $req->has('purpose') && $req->purpose == 'search') {
            $data = LoginSplashScreen::where('name', 'like', "%$req->data%")->paginate(8);
        }
        // response
        return response()->json($data);
    }

    // get for sign in page
    public function getSelectedImage()
    {
        $data = LoginSplashScreen::select('name')->where('is_selected', 1)->first();
        return response()->json($data);
    }

    // get for register page
    public function getSelectedImageRegisterPage()
    {
        $data = LoginSplashScreen::select('name')->where('is_selected_register_page', 1)->first();
        return response()->json($data);
    }

    // set selected
    public function setSelectedImage(Request $req, $id)
    {
        return DB::transaction(function() use($req, $id) {
            // set all unselected
            $arrEdit = [];
            if ($req->login_page == 'true') $arrEdit['is_selected'] = 0;
            if ($req->register_page == 'true') $arrEdit['is_selected_register_page'] = 0;
            DB::table('login_splash_screens')->update($arrEdit);
            // set new selected
            $splashScreen = LoginSplashScreen::find($id);
            if (!$splashScreen)
                return response()->make('', 204);
            if ($req->login_page == 'true') $splashScreen->is_selected = 1;
            if ($req->register_page == 'true') $splashScreen->is_selected_register_page = 1;
            $splashScreen->save();
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menerapkan Gambar!',
                'id' => $splashScreen->id
            ]);
        });
    }

    // search
    public function search(Request $req)
    {
    }

    // store
    public function store(LoginSplashScreenRequest $req)
    {
        $image = $req->file('image');
        $imageName = $image->getClientOriginalName();
        if ($req->has('image_name') && $req->image_name != '')
            $imageName = Str::slug($req->image_name) . '.' . $image->getClientOriginalExtension();
        try {
            // upload image to s3
            $filePath = StorageHelper::store("/images/resources/", $imageName, $req->image);
        } catch (\Exception $e) {
            return response()->json([
                'title' => 'warning',
                'message' => 'Proses upload gambar gagal, harap coba lagi atau hubungi developer',
                'exception' => $e->getMessage()
            ], 422);
        }
        // insert data
        $data = new LoginSplashScreen;
        $data->name = $filePath;
        $data->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menambah Data!',
            'id' => $data->id
        ]);
    }

    // delete
    public function delete($id)
    {
        $splashScreen = LoginSplashScreen::find($id);
        if (!$splashScreen)
            return response()->make('', 204);
        $imageName = $splashScreen->name;
        if (Storage::disk('s3')->exists($imageName)) {
            Storage::disk('s3')->delete($imageName);
        }
        $splashScreen->delete();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menghapus Data!'
        ]);
    }

}
