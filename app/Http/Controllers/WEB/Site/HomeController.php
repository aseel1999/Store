<?php

namespace App\Http\Controllers\WEB\Site;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Language;
use App\Models\Product;
use App\Models\Page;
use App\Models\Setting;
use Illuminate\Http\Request;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->locales = Language::all();
        $this->settings = Setting::query()->first();
        view()->share([
            'locales' => $this->locales,
            'settings' => $this->settings,

        ]);
    }


    public function index()
    {
       $categories=Category::get();
      // $products=Product::where('has_extra','0')->get();
        
    //   dd($categories);
        return view('website.home',[
            'categories'=>$categories,
        //    'products'=>$products,
            
            
        ]);
        
    }
    public function categoryProducts($id){
        $category=Category::findOrFail($id);
       $products=Product::with('brand')->where('category_id',$category->id)->where('has_extra','0')->get();
       

        return response([
            'message'=>'All-products that satisfy conditions',
            'products'=>$products
        ]);
    }
    public function allCategoryProducts($id){
        $category=Category::findOrFail($id);
       $products=Product::with('brand')->where('category_id',$category->id)->where('has_extra','0')->get();
       
      return view('website.product.all-products',[
        'category'=>$category,
        'products'=>$products
      ]);
    }
    public function contact()
    {
        return view('website.contact.index');
    }
    public function contactUs(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email',
            'phone'=>'required',
            'title' => 'required',
            'message' => 'required',

        ]);
        $contact = new Contact();
        $contact->name = $request->input('name');
        $contact->email = $request->input('email');
        $contact->phone = $request->input('phone');
        $contact->title = $request->input('title');
        $contact->message = $request->input('message');

        $contact->save();
        return redirect()->back();

}

public function terms(){
    return view('website.term.index');
}
public function notfound(){
    return view('errors.404');
}
   
   public function about(){
    return view('website.about');
   }
   public function privacy(){
    return view('website.privacy.index');
   }
   public function policy(){
    return view('website.policy');
   }
  
  
   
  
   
   
  

}