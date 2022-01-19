<?php

namespace App\Http\Controllers;

use App\Models\CommissionXEmployee;
use App\Models\CommissionXProduct;
use App\Models\User;
use App\Models\UserXRole;
use Illuminate\Http\Request;
use App\Models\Employee;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{

    private $pengantarRoleId = 3;

    // Validation
    private function validation($req, $id = null)
    {
        $rules = [
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'role_id' => 'required|exists:App\Models\Role,id',
            'profile_image' => 'nullable|mimes:jpeg,jpg,png|max:3072',
            'name' => 'required|min:3',
            'email' => 'required|email:rfc,dns|unique:users,email,NULL,id,deleted_at,NULL',
            'password' => 'required|min:3',
            'absence_pin' => 'required|digits:6',
            'salary' => Rule::requiredIf($req->role_id != 1),
            'phone' => 'required|numeric',
            'description' => 'nullable'
        ];
        if ($id) {
            $rules['email'] = 'required|email:rfc,dns|unique:users,email,' . $id . ',id,deleted_at,NULL';
            $rules['password'] = 'nullable';
            $rules['absence_pin'] = 'nullable';
        }
        return Validator::make($req->all(), $rules, [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'min' => 'Kolom :attribute minimal 3 digit',
            'numeric' => 'Kolom :attribute harus berupa angka',
            'email' => 'Email tidak valid',
            'unique' => 'Email sudah terdaftar',
            'digits' => 'Kolom :attribute harus 6 digit',
            'mimes' => ':attribute harus berformat JPEG, JPG, PNG',
            'profile_image.max' => 'Ukuran maksimal :attribute 3Mb'
        ], [
            'name' => 'nama',
            'role_id' => 'peran',
            'profile_image' => 'foto profil',
            'absence_pin' => 'pin absensi',
            'salary' => 'gaji',
            'phone' => 'telepon'
        ]);
    }

    // Get Agent DataTable
    public function getDeliveryAgentDataTable(Request $req)
    {
        try {
            $data = User::where([
                ['outlet_id', $req->outlet_id],
                ['is_owner', 0]
            ])->whereHas('userXRole', function (Builder $query) {
                $query->where('role_id', 3);
            });
            return DataTables::of($data->orderBy('created_at', 'DESC')->get())
                ->addIndexColumn()
                ->addColumn('user_role_name', function ($data) {
                    return $data->userXRole->role->name ?? '';
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }


    // Index Page
    public function index(Request $req)
    {
        try {
            $data = User::where([
                ['outlet_id', $req->outlet_id],
                ['id', '!=', $req->user_id],
                ['is_owner', 0]
            ]);

            // Filter start_date & end_date
            if ($req->startDate && $req->endDate) {
                $data->whereBetween('created_at', [$req->startDate, $req->endDate]);
            }

            // without
            if ($req->excepts) {
                $data = $data->whereNotIn('id', $req->excepts);
            }

            if ($req->products) {
                $data = $data->whereDoesntHave('commissionXProduct');
            }

            // Query Data
            return DataTables::of($data->orderBy('created_at', 'DESC')->get())
                ->addIndexColumn()
                ->addColumn('action', function ($data) use ($req) {
                    $url = 'user';
                    $outlet_id = $req->outlet_id;
                    return view('component.user_management_action_column', compact('data', 'url', 'outlet_id'))->render();
                })
                ->addColumn('user_role_name', function ($data) {
                    return $data->userXRole->role->name ?? '';
                })
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Create Page
    public function store(Request $req)
    {
        $validator = $this->validation($req);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        try {
            $user = new User;
            // Check Image
            $user->profile_image = 'default-profile.svg';
            if ($req->hasFile('profile_image')) {
                $image = $req->file('profile_image');
                $imageName = time() . Str::slug($req->name) . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('image/profile'), $imageName);
                $user->profile_image = $imageName;
            }
            $user = DB::transaction(function () use ($user, $req) {
                // Insert User Data
                $user->outlet_id = $req->outlet_id;
                $user->is_owner = 0;
                $user->name = $req->name;
                $user->email = $req->email;
                $user->phone = $req->phone;
                $user->password = Hash::make($req->password);
                $user->absence_pin = $req->absence_pin;
                $user->is_active = 1;
                $user->save();

                // Insert User Salary
                $employee = new Employee;
                $employee->user_id = $user->id;
                $employee->npwp = Str::random(6);
                $employee->salary = str_replace(['.', ','], ['', ''], $req->salary);
                $employee->save();

                // Insert Role Data
                $userXRole = new UserXRole;
                $userXRole->outlet_id = $req->outlet_id;
                $userXRole->user_id = $user->id;
                $userXRole->role_id = $req->role_id;
                $userXRole->save();
                return $user;
            });
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $user->id
            ]);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Update Page
    public function update(Request $req, $id)
    {
        $validator = $this->validation($req, $id);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
        try {
            $user = User::findOrFail($id);
            // Check Image
            if ($req->hasFile('profile_image')) {
                // Delete Old Image
                $oldImageName = User::findOrFail($id)->profile_image;
                if (!$oldImageName == 'default-profile.svg') {
                    if (file_exists(public_path('image/profile/' . $oldImageName))) {
                        unlink(public_path('image/profile/' . $oldImageName));
                    }
                }
                // Upload Image
                $image = $req->file('profile_image');
                $imageName = time() . Str::slug($req->name) . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('image/profile'), $imageName);
                $user->profile_image = $imageName;
            }
            $user = DB::transaction(function () use ($user, $req, $id) {
                // Update User Data
                $user->outlet_id = $req->outlet_id;
                $user->name = $req->name;
                $user->email = $req->email;
                $user->phone = $req->phone ?? '';
                $user->save();

                // Update User Salary
                $employee = Employee::where('user_id', $user->id)->first();
                $employee->salary = str_replace(['.', ','], ['', ''], $req->salary);;
                $employee->save();

                // Update Role Data
                $userXRole = UserXRole::where('user_id', $id)->first();
                $userXRole->outlet_id = $req->outlet_id;
                $userXRole->user_id = $user->id;
                $userXRole->role_id = $req->role_id;
                $userXRole->save();
                return $user;
            });
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $user->id
            ]);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Get All User Based on `outlet_id`
    public function fetch(Request $req)
    {
        try {

            // Query Data
            $data = User::where('outlet_id', $req->outlet_id)->get();

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // Get User Who is not Paid Yet This Month
    public function getUserToPaid(Request $req)
    {
        try {

            // Get User
            $data = User::where('outlet_id', $req->outlet_id)->whereHas('userXRole', function (Builder $query) {
                // Where Role Is Not Owner
                $query->where('role_id', '!=', 1);
            })->whereDoesntHave('payroll', function (Builder $query) use ($req) {
                $query->whereMonth('period', date('m', strtotime($req->period)))
                    ->whereYear('period', date('Y', strtotime($req->period)));
            })->select('name', 'id')->with('userXRole.role:id,name')->get();

            // Return Response JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // get
    public function get($id)
    {
        try {
            $data = User::with('userXRole:user_id,role_id', 'employee:user_id,salary', 'userXRole.role')->find($id);
            if (!$data) {
                return response()->make('', 204);
            }
            // response
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // get employee datatable
    public function getEmployeeDataTable(Request $req)
    {
        // query
        $data = User::where([
            ['outlet_id', $req->outlet_id],
            ['is_owner', 0]
        ])->whereHas('userXRole', function (Builder $query) {
            $query->where('role_id', '!=', 1);
        });
        return DataTables::of($data->get())
            ->addIndexColumn()
            ->addColumn('role_name', function ($item) {
                return $item->userXRole->role->name ?? 'Kesalahan';
            })
            ->make(true);
    }

    // get user employee for product commission datatable
    public function getCommissionByProduct($productId)
    {
        $commissionXProduct = CommissionXProduct::where('product_id', $productId)->first();
        if (!$commissionXProduct) {
            return response()->make('', 204);
        }
        $commissionXEmployee = CommissionXEmployee::where('commission_id', $commissionXProduct->commission_id)
            ->with('employee')->get()->pluck('employee');
        return DataTables::of($commissionXEmployee)
            ->addIndexColumn()
            ->addColumn('role_name', function (User $item) {
                return $item->userXRole->role->name ?? 'Kesalahan';
            })
            ->make(true);
    }

    // fetch user employee for product commission
    public function fetchCommissionByProduct($productId, Request $req)
    {
        $commissionXProduct = CommissionXProduct::where('product_id', $productId)->first();
        $commissionXEmployee = CommissionXEmployee::where('commission_id', $commissionXProduct->commission_id)
            ->with('employee');
        if ($req->has('paginate') && $req->paginate == "true") {
            $req->page == 1 ? $skip = 0 : $skip = $req->page * $req->limit;
            $commissionXEmployee = $commissionXEmployee->skip($skip)->take($req->limit)->get();
        } else {
            $commissionXEmployee = $commissionXEmployee->get();
        }
        // Return JSON
        return response()->json($commissionXEmployee->pluck('employee'));
    }

    // fetch all employee
    public function fetchEmployee(Request $req)
    {
        // query
        $data = User::where([
            ['outlet_id', $req->outlet_id],
            ['name', 'LIKE', "%$req->search%"],
            ['is_owner', 0]
        ])->whereHas('userXRole', function (Builder $query) {
            $query->where('role_id', '!=', 1);
        });
        if ($req->has('paginate') && $req->paginate == "true") {
            $req->page == 1 ? $skip = 0 : $skip = $req->page * $req->limit;
            $data = $data->skip($skip)->take($req->limit)->get();
        } else {
            $data = $data->get();
        }
        // Return JSON
        return response()->json($data->transform(function ($item) {
            $item['role_name'] = $item->userXRole->role->name ?? 'kesalahan';
            return collect($item)->forget('user_x_role');
        }));
    }


    // fetch delivery agent
    public function fetchDeliveryAgent(Request $req)
    {
        try {
            // Query Data
            $data = User::where([
                ['outlet_id', $req->outlet_id],
                ['name', 'LIKE', "%$req->search%"]
            ])->whereHas('userXRole', function (Builder $query) {
                $query->where('role_id', $this->pengantarRoleId);
            });
            if ($req->has('paginate') && $req->paginate == "true") {
                $req->page == 1 ? $skip = 0 : $skip = $req->page * $req->limit;
                $data = $data->skip($skip)->take($req->page)->get();
            } else {
                $data = $data->get();
            }
            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Index Page
    public function getByEmployee(Request $req)
    {
        try {
            $data = User::where([
                ['outlet_id', $req->outlet_id],
            ])->has('employee');

            // Query Data
            return DataTables::of($data->orderBy('created_at', 'DESC')->get())
                ->addIndexColumn()
                // ->addColumn('action', function ($data) use ($req) {
                //     $url = 'user';
                //     $outlet_id = $req->outlet_id;
                //     return view('component.user_management_action_column', compact('data', 'url', 'outlet_id'))->render();
                // })
                ->addColumn('name', function ($data) {
                    return $data->name;
                })
                ->addColumn('role_name', function ($data) {
                    return $data->userXRole->role->name;
                })
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

}
