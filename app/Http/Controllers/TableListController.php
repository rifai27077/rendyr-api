<?php

namespace App\Http\Controllers;

use App\Models\TableList;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;

class TableListController extends Controller
{

    // Get all tables
    public function index(){
        try{
            $data = TableList::all();

            return response()->json($data);
        }catch(\Exception $e){
            return response()->json($e->getMessage(),500);
        }
    }

    public function get($id)
    {
        try {

            // Query Data
            $data = TableList::findOrFail($id);

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
            
        }
    }

    // store table
    public function store(Request $req)
    {
        try{
            $tables = TableList::create($req->all());
            return response()->json();
        }catch(\Exception $e){
            return response()->json($e->getMessage(),500);
        }
    }

    public function update(Request $req,$id)
    {
        try{
            $tables = TableList::where('id',$id)->get();
            $tables->update($req->except('_method'));

            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $tables->id
            ],200);
            
        }catch(\Exception $e){
            return response()->json($e->getMessage(),500);
        }
        
    }

    public function delete($id)
    {
        try{
            $tables = TableList::where('id',$id);
            $tables->delete();
    
            return response()->json([
                    'title' => 'success',
                    'message' => 'Berhasil Menghapus Data!',
                    'id' => $tables->id
            ],200);
        }catch(\Exception $e){
            return response()->json($e->getMessage(),500);
        }
    }



}