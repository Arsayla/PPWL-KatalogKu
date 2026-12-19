<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('categories',function(Blueprint $t){$t->id();$t->string('name')->unique();$t->string('slug')->unique();$t->text('description')->nullable();$t->timestamps();});
  Schema::create('tags',function(Blueprint $t){$t->id();$t->string('name')->unique();$t->string('slug')->unique();$t->timestamps();});
  Schema::create('items',function(Blueprint $t){$t->id();$t->foreignId('category_id')->constrained()->restrictOnDelete();$t->string('name');$t->string('slug')->unique();$t->string('short_description',500)->nullable();$t->longText('description')->nullable();$t->decimal('price',12,2);$t->unsignedInteger('stock')->default(0);$t->string('thumbnail')->nullable();$t->enum('status',['active','draft'])->default('active');$t->boolean('is_featured')->default(false);$t->timestamps();$t->index(['status','price']);});
  Schema::create('item_tag',function(Blueprint $t){$t->foreignId('item_id')->constrained()->cascadeOnDelete();$t->foreignId('tag_id')->constrained()->cascadeOnDelete();$t->primary(['item_id','tag_id']);});
  Schema::create('item_images',function(Blueprint $t){$t->id();$t->foreignId('item_id')->constrained()->cascadeOnDelete();$t->string('path');$t->string('alt_text')->nullable();$t->unsignedInteger('sort_order')->default(0);$t->timestamps();});
  Schema::create('contacts',function(Blueprint $t){$t->id();$t->string('name');$t->string('email');$t->string('subject');$t->text('message');$t->boolean('is_read')->default(false);$t->timestamps();});
 }
 public function down(): void { Schema::dropIfExists('contacts');Schema::dropIfExists('item_images');Schema::dropIfExists('item_tag');Schema::dropIfExists('items');Schema::dropIfExists('tags');Schema::dropIfExists('categories'); }
};
