<?php
namespace App\Http\Controllers;
use App\Models\{Item,Category,Tag};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
class CatalogController extends Controller {
 public function index(Request $r) {
  $filters=$r->only(['q','category','tag','min_price','max_price','sort']);
  $items=Cache::remember('catalog.'.md5(json_encode($filters).'.'.$r->integer('page',1)),now()->addMinutes(5),function() use($r){
   return Item::with(['category','tags'])->where('status','active')
    ->when($r->filled('q'),fn($q)=>$q->where(fn($w)=>$w->where('name','like','%'.$r->q.'%')->orWhere('description','like','%'.$r->q.'%')))
    ->when($r->filled('category'),fn($q)=>$q->whereHas('category',fn($c)=>$c->where('slug',$r->category)))
    ->when($r->filled('tag'),fn($q)=>$q->whereHas('tags',fn($t)=>$t->where('slug',$r->tag)))
    ->when($r->filled('min_price'),fn($q)=>$q->where('price','>=',$r->min_price))
    ->when($r->filled('max_price'),fn($q)=>$q->where('price','<=',$r->max_price))
    ->when($r->sort==='price_asc',fn($q)=>$q->orderBy('price'))->when($r->sort==='price_desc',fn($q)=>$q->orderByDesc('price'),fn($q)=>$q->latest())
    ->paginate(12)->withQueryString();
  });
  return view('catalog.index',['items'=>$items,'categories'=>Category::orderBy('name')->get(),'tags'=>Tag::orderBy('name')->get()]);
 }
 public function show(Item $item){abort_unless($item->status==='active',404);$item->load(['category','tags','images']);return view('catalog.show',compact('item'));}
}
