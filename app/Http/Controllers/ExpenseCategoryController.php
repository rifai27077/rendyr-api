<?php

namespace App\Http\Controllers;

use App\Models\ExpenseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class ExpenseCategoryController extends Controller
{

    // validation
    public function validation($req)
    {
        return Validator::make($req->all(), [
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'name' => 'required|min:3',
            'description' => 'nullable'
        ], [
            'required' => ':attribute tidak boleh kosong',
            'min' => ':attribute minimal 3 digit'
        ], [
            'name' => 'nama',
            'description' => 'deskripsi'
        ]);
    }

    // datatable
    public function index(Request $req)
    {
        $data = ExpenseCategory::where('outlet_id', $req->outlet_id);
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->make(true);
    }

    public function fetch()
    {
        // Query Data
        $data = ExpenseCategory::all();
        // Return JSON
        return response()->json($data);
    }

    public function get(Request $req)
    {
        try {

            // Query Data
            $data = ExpenseCategory::where('id', $req->id)->get();

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function getById(Request $req, $id)
    {
        try {
            $data = ExpenseCategory::find($id);
            if (!$data) {
                return response()->make('', 204);
            }
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }


    public function fetchGeneralCategories()
    {
        try {

            // Query Data
            $data = ExpenseCategory::where('is_general', 1)->get();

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

            // Query Insert Data
            $vehicle = ExpenseCategory::create($req->all());

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $vehicle->id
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

            // Query Update Data
            $vehicle = ExpenseCategory::whereId($id)->first();
            $vehicle->update($req->except('_method'));

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $vehicle->id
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
            ExpenseCategory::whereId($id)->delete();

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
