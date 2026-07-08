<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function index()
    {
        return response()->json(Banner::orderBy('order_num')->get());
    }

    public function show($id)
    {
        $banner = Banner::find($id);
        if (!$banner) {
            return response()->json(['error' => 'Banner not found'], 404);
        }
        return response()->json($banner);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id' => 'nullable|string|unique:banners,id',
            'title' => 'required|string',
            'image_url' => 'required|string',
            'link_url' => 'nullable|string',
            'order_num' => 'sometimes|integer',
            'is_active' => 'sometimes|boolean',
        ]);

        // Auto-generate ID if not provided
        if (empty($validated['id'])) {
            $validated['id'] = \Illuminate\Support\Str::uuid()->toString();
        }

        $banner = Banner::create($validated);
        return response()->json($banner, 201);
    }

    public function update(Request $request, $id)
    {
        $banner = Banner::find($id);
        if (!$banner) {
            return response()->json(['error' => 'Banner not found'], 404);
        }

        $validated = $request->validate([
            'title' => 'sometimes|required|string',
            'image_url' => 'sometimes|required|string',
            'link_url' => 'nullable|string',
            'order_num' => 'sometimes|integer',
            'is_active' => 'sometimes|boolean',
        ]);

        $banner->update($validated);
        return response()->json($banner);
    }

    public function destroy($id)
    {
        $banner = Banner::find($id);
        if (!$banner) {
            return response()->json(['error' => 'Banner not found'], 404);
        }
        $banner->delete();
        return response()->json(['success' => true]);
    }
}
