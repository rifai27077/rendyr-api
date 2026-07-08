<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        return response()->json(Setting::all());
    }

    public function show($key)
    {
        $setting = Setting::find($key);
        if (!$setting) {
            return response()->json(['key' => $key, 'value' => null]);
        }
        return response()->json($setting);
    }

    public function store(Request $request)
    {
        $request->validate([
            'key' => 'required|string',
            'value' => 'nullable|string',
        ]);

        $setting = Setting::updateOrCreate(
            ['key' => $request->key],
            ['value' => $request->value]
        );

        return response()->json($setting);
    }

    public function updateBulk(Request $request)
    {
        $request->validate([
            'settings' => 'required|array',
        ]);

        $results = [];
        foreach ($request->settings as $key => $value) {
            $results[] = Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return response()->json(['success' => true, 'data' => $results]);
    }
}
