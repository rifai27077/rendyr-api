<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index()
    {
        return response()->json(Faq::orderBy('order_num')->get());
    }

    public function show($id)
    {
        $faq = Faq::find($id);
        if (!$faq) {
            return response()->json(['error' => 'FAQ not found'], 404);
        }
        return response()->json($faq);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id' => 'nullable|string|unique:faqs,id',
            'question' => 'required|string',
            'answer' => 'required|string',
            'order_num' => 'sometimes|integer',
        ]);

        // Auto-generate ID if not provided
        if (empty($validated['id'])) {
            $validated['id'] = \Illuminate\Support\Str::uuid()->toString();
        }

        $faq = Faq::create($validated);
        return response()->json($faq, 201);
    }


    public function update(Request $request, $id)
    {
        $faq = Faq::find($id);
        if (!$faq) {
            return response()->json(['error' => 'FAQ not found'], 404);
        }

        $validated = $request->validate([
            'question' => 'sometimes|required|string',
            'answer' => 'sometimes|required|string',
            'order_num' => 'sometimes|integer',
        ]);

        $faq->update($validated);
        return response()->json($faq);
    }

    public function destroy($id)
    {
        $faq = Faq::find($id);
        if (!$faq) {
            return response()->json(['error' => 'FAQ not found'], 404);
        }
        $faq->delete();
        return response()->json(['success' => true]);
    }
}
