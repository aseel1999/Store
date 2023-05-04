<?php

namespace App\Http\Controllers\WEB\Site;
use App\Models\Setting;
use App\Models\Color;
use App\Models\Size;
use App\Models\User;
use App\Models\ProductColorSize;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;
use Image;
use App\Models\Language;
use Illuminate\Support\Facades\Validator;


class ProductController extends Controller
{
    public function __construct()
    {
        $this->settings = Setting::query()->first();
        view()->share([
            'settings' => $this->settings,
        ]);

       
    }
    public function ProductDetails($id){
        $products =Product::get();
        $item = Product::findOrFail($id);
        $uniqueColors = ProductColorSize::where('product_id', $item->id)
                ->pluck('color_id')
                ->unique()
                ->map(function ($colorId) {
                    return Color::find($colorId);
                });
        $sizes=$item->sizesForColor(1);
        
      

        $colors=Color::get();
        
        return view('website.product.product_details',compact('products','item','colors','sizes','uniqueColors'));
    }
    public function getsizes($color_id,$product_id)
    {  

        $sizes = ProductColorSize::with('size')->where('color_id', $color_id)->where('product_id',$product_id)
    ->get();
    
        return response()->json(['message'=> 'ok', 'data'=>$sizes]);
    }
    
    public function SearchProduct(Request $request){

        $request->validate(['name' => "required"]);
        $item = $request->name;
         $products = Product::whereTranslationLike('name',  '%'.$item.'%')->limit(6)->get();
 
         return view('website.product.search_product',compact('products'));
 
      }
   /* public function store(Request $request){
        $data = $request->all();
        echo "<pre>"; print_r($data); exit();
            $validator = Validator($request->all(), [
                'product_id' =>'required|numeric|exists:products,id',
                'size_id'=>'required|numeric|exists:sizes,id',
                'color_id'=>'required|numeric|exists:colors,id',
                'price' => 'required',
                'quantity' => 'required|integer',
                
    
            ]);

            if (!$validator->fails()) {
                $Product = Product::find($request->product_id);
                if (!is_null($Product)) {
                    if (!$request->user()->carts()->where('product_id', $Product->id)->exists()) {
                        $cart = new Cart();
                        $cart->product_id= $request->product_id;
                        $cart->user_id= $request->user()->id;
                       $cart->price= $Product->price;
                        $cart->quantity= $request->quantity;
                        $cart->color_id= $request->color_id;
                        $cart->size_id= $request->size_id;
                       // $request->session()->put('quantity', $cart->quantity);
                     //   $request->session()->put('price', $cart->price);
                        
                        $isSaved = $cart->save();
                        if ($isSaved){
                        $numOfProductsCart=Cart::where('user_id' , $request->user()->id)->count();
                        
                        return response()->json(['message' => 'Product cart added' ,'numOfProductsCart'=>$numOfProductsCart]);
                    }
                } 
                else {
    
                    
                    return response()->json(['message' => 'The product is already in the cart'] , Response::HTTP_BAD_REQUEST,);
            }
        }
            else {
                return response()->json(
                    ['message' => $validator->getMessageBag()->first()],
                    Response::HTTP_BAD_REQUEST,
                );
            
            }
        }
            
   
    }
*/
    

}
