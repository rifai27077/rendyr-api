<?php

namespace App\Http\Controllers;

use App\Models\AnalyticsDaily;
use App\Models\Product;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    public function index()
    {
        // Get last 30 days
        $startDate = Carbon::today()->subDays(30)->toDateString();
        $analytics = AnalyticsDaily::where('date', '>=', $startDate)
            ->orderBy('date', 'asc')
            ->get();

        return response()->json($analytics);
    }

    public function track(Request $request)
    {
        $request->validate([
            'type' => 'required|in:page_view,whatsapp_click',
            'productId' => 'nullable|string|exists:products,id',
        ]);

        $type = $request->type;
        $productId = $request->productId;

        // 1. Process Product increments
        if ($productId) {
            $product = Product::find($productId);
            if ($product) {
                if ($type === 'page_view') {
                    $product->increment('views');
                } else {
                    $product->increment('whatsapp_clicks');
                }
            }
        }

        // 2. Process Daily aggregates
        $today = Carbon::today()->toDateString();
        $analytics = AnalyticsDaily::firstOrCreate(
            ['date' => $today],
            ['page_views' => 0, 'whatsapp_clicks' => 0]
        );

        if ($type === 'page_view') {
            $analytics->increment('page_views');
        } else {
            $analytics->increment('whatsapp_clicks');
        }

        return response()->json(['success' => true]);
    }
}
