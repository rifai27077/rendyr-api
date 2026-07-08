<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index()
    {
        return response()->json(Testimonial::orderBy('created_at', 'desc')->get());
    }

    public function show($id)
    {
        $testimonial = Testimonial::find($id);
        if (!$testimonial) {
            return response()->json(['error' => 'Testimonial not found'], 404);
        }
        return response()->json($testimonial);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id' => 'nullable|string|unique:testimonials,id',
            'name' => 'required|string',
            'avatar_url' => 'nullable|string',
            'rating' => 'sometimes|integer|min:1|max:5',
            'review' => 'required|string',
            'game_name' => 'nullable|string',
        ]);

        // Auto-generate ID if not provided
        if (empty($validated['id'])) {
            $validated['id'] = \Illuminate\Support\Str::uuid()->toString();
        }

        $testimonial = Testimonial::create($validated);
        return response()->json($testimonial, 201);
    }

    public function update(Request $request, $id)
    {
        $testimonial = Testimonial::find($id);
        if (!$testimonial) {
            return response()->json(['error' => 'Testimonial not found'], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string',
            'avatar_url' => 'nullable|string',
            'rating' => 'sometimes|integer|min:1|max:5',
            'review' => 'sometimes|required|string',
            'game_name' => 'nullable|string',
        ]);

        $testimonial->update($validated);
        return response()->json($testimonial);
    }

    public function destroy($id)
    {
        $testimonial = Testimonial::find($id);
        if (!$testimonial) {
            return response()->json(['error' => 'Testimonial not found'], 404);
        }
        $testimonial->delete();
        return response()->json(['success' => true]);
    }
}
