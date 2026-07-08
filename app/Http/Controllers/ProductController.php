<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('game_name', 'LIKE', "%{$search}%");
            });
        }

        $total = $query->count();

        if ($request->has('offset')) {
            $query->offset($request->offset);
        }
        if ($request->has('limit')) {
            $query->limit($request->limit);
        }

        $data = $query->orderBy('created_at', 'desc')->get();
        return response()->json([
            'data' => $data,
            'total' => $total
        ]);
    }

    public function show($idOrSlug)
    {
        $product = Product::with('category')
            ->where('id', $idOrSlug)
            ->orWhere('slug', $idOrSlug)
            ->first();

        if (!$product) {
            return response()->json(['error' => 'Product not found'], 404);
        }

        // Increment product views automatically on page visit
        $product->increment('views');

        return response()->json($product);
    }

    public function store(Request $request)
    {Kenapa
        $validated = $request->validate([
            'id' => 'nullable|string|unique:products,id',
            'name' => 'required|string',
            'game_name' => 'required|string',
            'slug' => 'required|string|unique:products,slug',
            'price' => 'required|integer',
            'thumbnail' => 'nullable|string',
            'gallery' => 'nullable|array',
            'description' => 'nullable|string',
            'rank' => 'nullable|string',
            'skin' => 'nullable|string',
            'hero' => 'nullable|string',
            'status' => 'sometimes|string',
            'category_id' => 'nullable|string|exists:categories,id',
        ]);

        // Auto-generate ID if not provided
        if (empty($validated['id'])) {
            $validated['id'] = \Illuminate\Support\Str::uuid()->toString();
        }

        $product = Product::create($validated);
        return response()->json($product->load('category'), 201);
    }

    public function update(Request $request, $id)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json(['error' => 'Product not found'], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string',
            'game_name' => 'sometimes|required|string',
            'slug' => 'sometimes|required|string|unique:products,slug,' . $id,
            'price' => 'sometimes|required|integer',
            'thumbnail' => 'nullable|string',
            'gallery' => 'nullable|array',
            'description' => 'nullable|string',
            'rank' => 'nullable|string',
            'skin' => 'nullable|string',
            'hero' => 'nullable|string',
            'status' => 'sometimes|string',
            'views' => 'sometimes|integer',
            'whatsapp_clicks' => 'sometimes|integer',
            'category_id' => 'nullable|string|exists:categories,id',
        ]);

        $product->update($validated);
        return response()->json($product->load('category'));
    }

    public function destroy($id)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json(['error' => 'Product not found'], 404);
        }
        $product->delete();
        return response()->json(['success' => true]);
    }
}
