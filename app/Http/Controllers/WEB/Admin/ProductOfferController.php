<?php

namespace App\Http\Controllers\WEB\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Language;
use App\Traits\imageTrait;
use Intervention\Image\Facades\Image;
use App\Models\Setting;
use App\Models\Product;
use App\Models\ProductOffer;
use App\Models\ProductImage;
use Carbon\Carbon;



class ProductOfferController extends Controller
{
    use imageTrait;
    public function __construct()
    {
        $this->settings = Setting::query()->first();
        view()->share([
            'settings' => $this->settings,

        ]);

         $route=Route::currentRouteAction();
         $route_name = substr($route, strpos($route, "@") + 1);
         $this->middleware(function ($request, $next) use($route_name){
            if(can('product_offers')){
                return $next($request);
             }
          if($route_name== 'index' ){
             if(can(['product_offers-show' , 'product_offers-create' , 'product_offers-edit' , 'product_offers-delete'])){
                 return $next($request);
             }
          }elseif($route_name== 'create' || $route_name== 'store'){
              if(can('product_offers-create')){
                 return $next($request);
             }
          }elseif($route_name== 'edit' || $route_name== 'update'){
              if(can('product_offers-edit')){
                 return $next($request);
             }
          }elseif($route_name== 'destroy' || $route_name== 'delete'){
              if(can('product_offers-delete')){
                 return $next($request);
             }
          }else{
              return $next($request);
          }
          if($request->ajax()){
            $message = __('cp.you_dont_have_premession');
            return response()->json(['status' => false, 'code' => 503, 'message' => $message, ]);
          }else{
            return redirect()->back()->withErrors(__('cp.you_dont_have_premession'));
          }
        });
    }

    public function index(Request $request)
    {
        
        $items =ProductOffer::orderBy('id', 'desc')->paginate($this->settings->paginateTotal);
        
        return view('admin.offers.home', [
            'items' =>$items,
            
        ]);

    }


    public function create()
    {
        
        $products=Product::all();
        
        return view('admin.offers.create', [
            'products'=>$products,
            
        ]);
    }


    public function store(Request $request)
    {
        
        $roles = [
            'start_date' => 'required|date|before:end_date',
            'end_date' => 'required|date|after:start_date',
            'product_id' => 'required|numeric|exists:products,id',
            'discount' => 'required',
        ];
       
        $this->validate($request, $roles);
        $item= new ProductOffer();
        $item->start_date=$request->start_date;
        $item->end_date=$request->end_date;
        $item->product_id=$request->product_id;
        $item->discount=$request->discount;
        $item->save();
        return redirect()->back()->with('status', __('cp.create'));
    }


    public function edit($id)
        {

        $products=Product::all();   
        $product_offer= ProductOffer::where('id',$id)->first();
        
            return view('admin.offers.edit', [
                'product_offer' => $product_offer,
                'products'=>$products,
              
                
            ]);

        }


    public function update(Request $request, $id)
    {
        
        $roles = [
            'start_date' => 'required|date|before:end_date',
            'end_date' => 'required|date|after:start_date',
            'product_id' => 'required|numeric|exists:products,id',
            'discount' => 'required',
        ];
        
        $this->validate($request, $roles);
        $item = ProductOffer::query()->findOrFail($id);
        $item->start_date=$request->start_date;
        $item->end_date=$request->end_date;
        $item->product_id=$request->product_id;
        $item->discount=$request->discount;
        
        $item->save();
        
        return redirect()->back()->with('status', __('cp.update'));
    }
    public function destroy(ProductOffer $product_offer)
    {
        if ($product_offer) {
            $isDelete=$product_offer->delete();
            if($isDelete){
                return "success";
            }
        }
        return "fail";
    }
    
}