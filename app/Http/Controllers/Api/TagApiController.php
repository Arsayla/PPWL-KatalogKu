<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Support\Facades\Cache;

class TagApiController extends Controller
{
    public function index()
    {
        $tags = Cache::remember(
            'api.tags',
            now()->addMinutes(5),
            fn () => Tag::withCount('items')
                ->orderBy('name')
                ->get()
        );

        return response()->json([
            'data' => $tags
        ]);
    }
}
