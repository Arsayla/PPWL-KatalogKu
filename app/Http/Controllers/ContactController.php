<?php
namespace App\Http\Controllers;
use App\Jobs\NotifyNewContact;use App\Models\Contact;use Illuminate\Http\Request;use Illuminate\Support\Facades\RateLimiter;
class ContactController extends Controller {
 public function store(Request $r){$key='contact:'.$r->ip();if(RateLimiter::tooManyAttempts($key,3))return back()->withErrors(['contact'=>'Terlalu banyak pesan. Coba lagi dalam beberapa menit.']);$data=$r->validate(['name'=>'required|string|max:100','email'=>'required|email|max:150','subject'=>'required|string|max:150','message'=>'required|string|max:3000']);$contact=Contact::create($data);RateLimiter::hit($key,600);NotifyNewContact::dispatch($contact);return back()->with('success','Pesan berhasil dikirim. Terima kasih!');}
}
