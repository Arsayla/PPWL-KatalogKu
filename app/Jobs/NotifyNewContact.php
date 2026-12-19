<?php
namespace App\Jobs;
use App\Models\Contact;use Illuminate\Bus\Queueable;use Illuminate\Contracts\Queue\ShouldQueue;use Illuminate\Foundation\Bus\Dispatchable;use Illuminate\Queue\InteractsWithQueue;use Illuminate\Queue\SerializesModels;use Illuminate\Support\Facades\Log;
class NotifyNewContact implements ShouldQueue {use Dispatchable,InteractsWithQueue,Queueable,SerializesModels;public function __construct(public Contact $contact){}public function handle():void{Log::info('Pesan katalog baru diterima',['contact_id'=>$this->contact->id,'email'=>$this->contact->email]);}}
