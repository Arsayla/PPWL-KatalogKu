<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;use App\Models\{Item,Category,Tag,Contact};use Illuminate\Support\Facades\DB;
class DashboardController extends Controller {public function index(){return view('admin.dashboard',['totalItems'=>Item::count(),'totalCategories'=>Category::count(),'totalTags'=>Tag::count(),'latestItems'=>Item::latest()->take(5)->get(),'unreadContacts'=>Contact::where('is_read',false)->count(),'monthlySales'=>Item::selectRaw('categories.name as category, COUNT(items.id) as total')->join('categories','categories.id','=','items.category_id')->groupBy('categories.name')->orderByDesc('total')->take(6)->get()]);}}
