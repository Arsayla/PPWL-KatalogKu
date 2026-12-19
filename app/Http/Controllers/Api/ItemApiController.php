<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;use App\Http\Resources\ItemResource;use App\Models\Item;use Illuminate\Http\Request;use Illuminate\Support\Facades\Cache;
class ItemApiController extends Controller {public function index(Request $r){$data=Cache::remember('api.items.'.md5($r->fullUrl()),now()->addMinutes(5),fn()=>Item::with(['category','tags'])->where('status','active')->when($r->q,fn($q)=>$q->where('name','like','%'.$r->q.'%'))->paginate(15));return ItemResource::collection($data);}public function show(Item $item){abort_unless($item->status==='active',404);return new ItemResource($item->load(['category','tags']));}}
