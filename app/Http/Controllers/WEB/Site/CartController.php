<?php

namespace App\Http\Controllers\WEB\Site;
use App\Models\Setting;

use Illuminate\Support\Facades\Session;
use App\Models\Product;
use App\Models\Cart;
use Illuminate\Validation\Rule;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\DB;
use Image;
use App\Models\Language;
use App\Models\PromoCode;
use App\Models\ProductColorSize;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;


class CartController extends Controller
{
    public function __construct()
    {
        $this->settings = Setting::query()->first();
        view()->share([
            'settings' => $this->settings,
        ]);

       
    }
    public function storeCart(Request $request){
        
       
        if (!$request->session()->has('sessionUser') || $request->session()->get('sessionUser') === '') {
            $session_id = str_random(15) . "" . rand(1000000, 9999999) . "" . time() . "_" . rand(1000000, 9999999);
            $request->session()->put('sessionUser',$session_id);
        }
       $validator = Validator($request->all(), [
            'product_id' =>'required|numeric|exists:products,id',
            'size_id'=>'nullable',
            'color_id'=>'nullable',
            'quantity' => 'required|integer',

        ]);
        
          $Product = Product::find($request->product_id);

          
          $user=Auth()->user();
          $check = Cart::where('product_id', $request->product_id)->where(function ($q) use ($request) {
    $q->where('fcm_token',  $request->session()->get('sessionUser'))->orWhere('user_id', Auth::id());
})->first();
//$has_extra=Product::where('id',$Product->id)->where('has_extra',1)->first();

        if (!is_null($Product)) {
            // if($Product->has_extra && !$request->color_id || !$request->size_id){
            //     $error = \Illuminate\Validation\ValidationException::withMessages([
            //         'error' => ['you must provide size and color '],
            //      ]);
            //      throw $error;               
            // }
            if (!$check) {
                if ($Product->has_offer) {
                    $cart = new Cart();
                    $cart->product_id=$request->product_id;
                     $cart->fcm_token = $request->session()->get('sessionUser');
                    $cart->price= $Product->offer_price;
                    $cart->quantity= $request->quantity;
                    if($Product->has_extra){
                        $cart->size_id=$request->size_id;
                        $cart->color_id=$request->color_id;
                    }
                    if (Auth::check()) {
                        $cart->user_id = $user->id;
                    }
                   $cart->save();
                }
                else{
                    $cart = new Cart();
                        $cart->product_id=$request->product_id;
                         $cart->fcm_token = $request->session()->get('sessionUser');
                        $cart->price= $Product->price;
                        $cart->quantity= $request->quantity;
                        if($Product->has_extra){
                            $cart->size_id=$request->size_id;
                            $cart->color_id=$request->color_id;
                        }
                        if (Auth::check()) {
                            $cart->user_id = $user->id;
                        }
                        
                       $cart->save();
                }
            }
            else{
                return response()->json(['message' => 'The product is already in the cart'] , Response::HTTP_BAD_REQUEST,);
            }
        }
            else{
                return response()->json(
                    ['message' => $validator->getMessageBag()->first()],
                    Response::HTTP_BAD_REQUEST,
                );
            
        }
    }
           
    public function AddCartDetails(Request $request){
        if (!$request->session()->has('sessionUser') || $request->session()->get('sessionUser') === '') {
            $session_id = str_random(15) . "" . rand(1000000, 9999999) . "" . time() . "_" . rand(1000000, 9999999);
            $request->session()->put('sessionUser',$session_id);
        }
       $validator = Validator($request->all(), [
            'product_id' =>'required|numeric|exists:products,id',
            'size_id'=>'nullable',
            'color_id'=>'nullable',
            'quantity' => 'required|integer',

        ]);
        
          $Product = Product::find($request->product_id);

          
          $user=Auth()->user();
          $check = Cart::where('product_id', $request->product_id)->where(function ($q) use ($request) {
    $q->where('fcm_token',  $request->session()->get('sessionUser'))->orWhere('user_id', Auth::id());
})->first();
//$has_extra=Product::where('id',$Product->id)->where('has_extra',1)->first();

        if (!is_null($Product)) {
            // if($Product->has_extra && !$request->color_id || !$request->size_id){
            //     $error = \Illuminate\Validation\ValidationException::withMessages([
            //         'error' => ['you must provide size and color '],
            //      ]);
            //      throw $error;               
            // }
            if (!$check) {
                if ($Product->has_offer) {
                    $cart = new Cart();
                    $cart->product_id=$request->product_id;
                     $cart->fcm_token = $request->session()->get('sessionUser');
                    $cart->price= $Product->offer_price;
                    $cart->quantity= $request->quantity;
                    if($Product->has_extra){
                        $cart->size_id=$request->size_id;
                        $cart->color_id=$request->color_id;
                    }
                    if (Auth::check()) {
                        $cart->user_id = $user->id;
                    }
                   $cart->save();
                }
                else{
                    $cart = new Cart();
                        $cart->product_id=$request->product_id;
                         $cart->fcm_token = $request->session()->get('sessionUser');
                        $cart->price= $Product->price;
                        $cart->quantity= $request->quantity;
                    $cart->size_id=$request->size_id;
                    $cart->color_id=$request->color_id;
                        if (Auth::check()) {
                            $cart->user_id = $user->id;
                        }
                        
                       $cart->save();
                }
            }
            else{
                return response()->json(['message' => 'The product is already in the cart'] , Response::HTTP_BAD_REQUEST,);
            }
        }
            else{
                return response()->json(
                    ['message' => $validator->getMessageBag()->first()],
                    Response::HTTP_BAD_REQUEST,
                );
            
        }
          
        }

    public function MyCart(Request $request){
         
        
        $carts = Cart::with('product')->where('fcm_token',$request->session()->get('sessionUser'))->get();
             $numOfProductsCart=Cart::where('fcm_token',$request->session()->get('sessionUser'))->count();
           
          
           $total=Cart::where('fcm_token',$request->session()->get('sessionUser'))->sum(DB::raw('quantity * price'));
          
            
            return view('website.cart.my_cart1',['carts'=>$carts,'total'=>$total ,'numOfProductsCart'=>$numOfProductsCart]);

       
    }
    
    public function CartIncrement($id){

        $row = Cart::findOrFail($id);
      $row->update([
            'quantity'=>$row->quantity+1,
            
        ]);
       
        return response()->json([
            'quantity'=>$row->quantity,

            
        ]);
    

    }
    public function CartDecrement($id){

        $row = Cart::findOrFail($id);
      $row->update([
            'quantity'=>$row->quantity-1,
            
        ]);
        
        return response()->json([
            'quantity'=>$row->quantity,
            
        ]);
    }
    // I make to remove from cart two methods 
    public function CartRemove(Request $request,$id){
        //Cart::findOrFail($id)->delete();
      $item = Cart::where('id', $id)->where(function ($q) use ($request) {
            $q->where('fcm_token',$request->session()->get('sessionUser') )->orWhere('user_id', Auth::id());
        })->first();
        if ($item) {
            $item->delete();
        return response()->json(['success' => 'Successfully Remove From Cart',
        'item'=>$item,
    ]);
        
    }
}
public function destroy(Request $request , Cart $cart)
    {
        $product = $cart->product;
        if (!is_null($product)) {
    $deleted = $request->user()->productscart()->detach($product);
    $numOfProductsCart=Cart::where('fcm_token',  $request->session()->get('sessionUser'))->count();
    return response()->json(
        [
            'title' => $deleted ? 'Deleted!' : 'Delete Failed!',
            'text' => $deleted ? 'Category deleted successfully' : 'Category deleting failed!',
            'icon' => $deleted ? 'success' : 'error',
            'numOfProductsCart'=>$numOfProductsCart
        ],
        $deleted ? Response::HTTP_OK : Response::HTTP_BAD_REQUEST
    
    );  
}
}

public function total(Request $request){
   
    $items = Cart::with('product')
            ->where('fcm_token', $request->session()->get('sessionUser') );
  $total=  $items->sum(DB::raw('quantity * price'));
            return response()->json([
                'total'=>$total,
            ]);
            
                  
            
}
}
