<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{

    // Index Page
    public function index()
    {
        try {

            // Query Data
            $data = User::all();
            return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function($data) {
                $url = 'user';
                return view('component.action_column', compact('data', 'url'))->render();
            })
            ->addColumn('profile_image', function($data) {
                $image = '/profile/' . $data->profile_image;
                return view('component.image', compact('image'));
            })
            ->addColumn('user_role_name', function($data) {
                return $data->userXRole->role->name;
            })
            ->editColumn('created_at', function($data) {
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


    // Get Data
    public function fetch($id)
    {
        try {

            // Query Data
            $data = User::where('outlet_id',$id)->get();

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
            
        }
    }

    public function get($id)
    {
        try {

            // Query Data
            $data = User::findOrFail($id);

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
            
        }
    }

}