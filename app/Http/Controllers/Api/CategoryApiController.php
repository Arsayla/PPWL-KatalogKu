<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Support\Facades\Cache;

class CategoryApiController extends Controller
{
    public function index()
    {
        $categories = Cache::remember(
            'api.categories',
            now()->addMinutes(5),
            fn () => Category::withCount('items')
                ->orderBy('name')
                ->get()
        );

        return response()->json([
            'data' => $categories
        ]);
    }
}
