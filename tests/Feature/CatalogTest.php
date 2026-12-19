<?php
namespace Tests\Feature;
use App\Models\{User,Category,Item,Tag,Contact};use Illuminate\Foundation\Testing\RefreshDatabase;use Tests\TestCase;
class CatalogTest extends TestCase {use RefreshDatabase;
 private function product(array $over=[]):Item{$c=Category::create(['name'=>'Makanan','slug'=>'makanan']);return Item::create(array_merge(['category_id'=>$c->id,'name'=>'Keripik','slug'=>'keripik','price'=>15000,'stock'=>10,'status'=>'active'], $over));}
 public function test_homepage_displays_active_product():void{$this->product();$this->get('/')->assertOk()->assertSee('Keripik');}
 public function test_product_detail_is_accessible_by_slug():void{$i=$this->product();$this->get('/produk/'.$i->slug)->assertOk()->assertSee('Keripik');}
 public function test_draft_product_is_hidden_from_public():void{$i=$this->product(['status'=>'draft']);$this->get('/produk/'.$i->slug)->assertNotFound();}
 public function test_search_filters_products():void{$this->product();$this->product(['name'=>'Kopi','slug'=>'kopi']);$this->get('/?q=Kopi')->assertOk()->assertSee('Kopi')->assertDontSee('Keripik');}
 public function test_price_range_filters_products():void{$this->product();$this->product(['name'=>'Mahal','slug'=>'mahal','price'=>50000]);$this->get('/?min_price=10000&max_price=20000')->assertOk()->assertSee('Keripik')->assertDontSee('Mahal');}
 public function test_admin_dashboard_requires_login():void{$this->get('/admin')->assertRedirect('/login');}
 public function test_admin_can_view_dashboard():void{$u=User::factory()->create();$this->actingAs($u)->get('/admin')->assertOk()->assertSee('Total Produk');}
 public function test_contact_form_saves_message():void{$this->post('/contact',['name'=>'Rina','email'=>'rina@example.com','subject'=>'Tanya produk','message'=>'Apakah tersedia?'])->assertRedirect();$this->assertDatabaseHas('contacts',['email'=>'rina@example.com']);}
 public function test_api_returns_active_products():void{$this->product();$this->getJson('/api/items')->assertOk()->assertJsonFragment(['name'=>'Keripik']);}
 public function test_admin_can_create_product():void{$u=User::factory()->create();$c=Category::create(['name'=>'Minuman','slug'=>'minuman']);$this->actingAs($u)->post('/admin/items',['category_id'=>$c->id,'name'=>'Es Kopi','price'=>12000,'stock'=>5,'status'=>'active'])->assertRedirect('/admin/items');$this->assertDatabaseHas('items',['name'=>'Es Kopi']);}
}
