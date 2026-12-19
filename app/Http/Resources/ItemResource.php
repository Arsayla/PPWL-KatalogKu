<?php
namespace App\Http\Resources;
use Illuminate\Http\Request;use Illuminate\Http\Resources\Json\JsonResource;
class ItemResource extends JsonResource {public function toArray(Request $request):array{return ['id'=>$this->id,'name'=>$this->name,'slug'=>$this->slug,'short_description'=>$this->short_description,'price'=>(float)$this->price,'stock'=>$this->stock,'category'=>$this->whenLoaded('category',fn()=>['name'=>$this->category->name,'slug'=>$this->category->slug]),'tags'=>$this->whenLoaded('tags',fn()=>$this->tags->pluck('name')),'thumbnail'=>$this->thumbnail?asset('storage/'.$this->thumbnail):null];}}
