<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Item extends Model {
 protected $fillable=['category_id','name','slug','short_description','description','price','stock','thumbnail','status','is_featured'];
 protected function casts(): array { return ['price'=>'decimal:2','stock'=>'integer','is_featured'=>'boolean']; }
 public function category(): BelongsTo { return $this->belongsTo(Category::class); }
 public function tags(): BelongsToMany { return $this->belongsToMany(Tag::class); }
 public function images(): HasMany { return $this->hasMany(ItemImage::class); }
}
