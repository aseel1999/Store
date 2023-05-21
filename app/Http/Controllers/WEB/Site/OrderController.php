<?php

namespace App\Http\Controllers\WEB\Site;
use App\Models\Setting;
use App\Models\PromoCode;
use App\Models\Address;
use App\Models\Order;
use App\Models\City;

use App\Models\ProductColorSize;
use App\Models\OrderProduct;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Carbon;
use App\Models\Cart;
use App\Models\Country;
use App\Models\Coupon;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;
use Image;
use App\Models\Language;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
class OrderController extends Controller
{
    public function __construct()
    {
        $this->settings = Setting::query()->first();
        view()->share([
            'settings' => $this->settings,
        ]);

       
    }
    public function showOrders(Request $request){
      //  return $request->session()->get('sessionUser');
       
        $orders=Order::where('fcm_token' ,'=' ,$request->session()->get('sessionUser'))->get();
        $order=Order::where('fcm_token' ,'=' ,$request->session()->get('sessionUser'))->first();

        return view('website.order.my_order',[
            'orders'=>$orders,
            'order'=>$order,
        ]);
   
}
public function orderDetails(Request $request,$id){
    $order=Order::where('id',$id)->where('fcm_token',  $request->session()->get('sessionUser'))->first();
    $orderdetails=OrderProduct::with(['order' ,'product'])->where('order_id',$id)->orderBy('id','DESC')->get();
   
    $address=Address::where('id',$order->address_id)->first();
    $products_total=OrderProduct::where('order_id',$id)->sum(DB::raw('quantity * price'));
    return view('website.order.order_details',[
        'orderdetails'=>$orderdetails,
        'order'=>$order,
        'address'=>$address,
        'products_total'=>$products_total,
    ]);


}

public function CouponApply(Request $request){
    $promo_code = PromoCode::where('name',$request->name)->where(function ($q) {
        $q->whereColumn('max_usage', '>', 'count_usage')->orWhereNull('max_usage');
    })->where('end_date', '>=', Carbon::now())->first();
    if ($promo_code) {
        return response()->json(array(
            'validity' => true,                
            'success' => 'Coupon Applied Successfully',
            session()->put('promo_code',['name'=>$promo_code->name,
            'type'=> $promo_code->type,
            'amount'=>$promo_code->amount,
        ]),
        
            'promo_code'=>$promo_code,
        ));


    } else{
        $total=Cart::where('fcm_token' ,'=' ,$request->session()->get('sessionUser'))->sum(DB::raw('quantity * price'));
       $discount=0;
        return response()->json(['error' => 'Invalid Coupon','discount'=>$discount,'total'=>$total]);
    }
}

public function getTotal(Request $request){
    $total=Cart::where('fcm_token' ,'=' ,$request->session()->get('sessionUser'))->sum(DB::raw('quantity * price'));
    return response()->json(['message'=>'success' ,'total' => $total]);
}
public function getCity(){
    $id=$_GET['id'];
    $city=City::where('id',$id)->first();
    
if($city){
    $price=$city->price;
    return response()->json(['message'=>'selected city' ,'price' => $price]);
}
}
public function postAddressCity(Address $address){
    return response([
        'success' => true,
        'message' => 'selected address',
        'price' => $address->city->price,
    ]);
}




public function CheckoutStore(Request $request){
    if (!$request->session()->has('sessionUser') || $request->session()->get('sessionUser') === '') {
        $session_id = str_random(15) . "" . rand(1000000, 9999999) . "" . time() . "_" . rand(1000000, 9999999);
        $request->session()->put('sessionUser',$session_id);
    }
    $validator = Validator($request->all(), [
        'user_name'=>'required',
        'user_email'=>'required',
        'user_phone'=>'required',
        'country_id'=>'required',
        'city_id'=>'required',
        'address_id'=>'nullable',
        'promo_code_name'=>'nullable',
        'street'=>'required',
        'block'=>'required',
        'house_number'=>'required',
        'accomendation_type'=>'required',
        'delivery_mobile'=>'required',
        'extra_directions'=>'required',
        'discount'=>'required',
        
        
        
        
    ]);
    $user=Auth()->user();
    
    if(!$user){
    $item= new Order();
    $item->user_name=$request->user_name;
    $item->order_date = Carbon::now()->format('Y-m-d');
    $item->user_email=$request->user_email;
    $item->user_phone=$request->user_phone;
    $item->country_id=$request->country_id;
    $item->city_id=$request->city_id;
    $item->fcm_token= $request->session()->get('sessionUser');
    $item->street=$request->street;
    $item->block=$request->block;
    $item->house_number=$request->house_number;
    $item->delivery_mobile=$request->delivery_mobile;
    $item->accomendation_type=$request->accomendation_type;
    $item->extra_directions=$request->extra_directions;
    $item->promo_code_name=$request->name;
    $item->total=$request->total;
    $item->payment_id=$request->payment_id;
    $item->discount=$request->discount;
    

    $isSaved =  $item->save();
        if($isSaved)
       { 
        $request->session()->forget('name');
        }
        $cartproducts=Cart::where('fcm_token' ,'=' ,$request->session()->get('sessionUser'))->get();
        foreach($cartproducts as $cartproduct){
            $order_product = new OrderProduct();
            // $product_id = $cartproduct->product_id;
            // $color_id = $cartproduct->color_id;
            // $size_id = $cartproduct->size_id;
            // $quantity = $cartproduct->quantity;
            $order_product->order_id = $item->id;
            $order_product->product_id= $cartproduct->product->id;
            $order_product->quantity = $cartproduct->quantity;
            $order_product->price=$cartproduct->product->price;
            $order_product->save();
           
            // $productColorSize = ProductColorSize::where('product_id', $product_id)
            // ->where('color_id', $color_id)
            // ->where('size_id', $size_id)
            // ->first();
            // if($productColorSize && @$productColorSize->quantity >= $quantity){
            //     $productColorSize->quantity -= $quantity;
            //     $productColorSize->save();
            //     $order_product->order_id = $item->id;
            //     $order_product->product_id = $cartproduct->product_id;
            //     $order_product->quantity = $cartproduct->quantity;
            //          $order_product->price=$cartproduct->product->price;

            //     $isSaved = $order_product->save();

            // }
            // else {
                

            //     return response()->json(
            //         ['message' => 'Product quantity is not sufficient.',
            //     'productcolorSize'=>$productColorSize],
            //         Response::HTTP_BAD_REQUEST,
            //     );
            // }
        }
        Cart::destroy($cartproducts);
        return response()->json(
            ['message' => $isSaved ? 'Order Saved successfully' : 'Order Save failed!'],
            $isSaved ? Response::HTTP_CREATED : Response::HTTP_BAD_REQUEST
        );
    }
   
    else{
        

       $item= new Order();
        $item->user_id=$user->id;
        $item->fcm_token= $request->session()->get('sessionUser');
        $item->order_date = Carbon::now()->format('Y-m-d');
         $item->promo_code_name=$request->name;
         $item->address_id=$request->address_id;
         $item->promo_code_name=$request->name;
        $item->total=$request->total;
        $item->payment_id=$request->payment_id;
        $item->discount=$request->discount;
        $isSaved =  $item->save();
        if($isSaved)
       { 
        $request->session()->forget('name');
        }
        $cartproducts=Cart::where('fcm_token' ,'=' ,$request->session()->get('sessionUser'))->get();
        foreach($cartproducts as $cartproduct){

            $order_product = new OrderProduct();
            $order_product->order_id = $item->id;
            $order_product->product_id= $cartproduct->product->id;
            $order_product->quantity = $cartproduct->quantity;
            $order_product->price=$cartproduct->product->price;
            $order_product->save();
            // $productColorSize = ProductColorSize::where('product_id', $product_id)
            // ->where('color_id', $color_id)
            // ->where('size_id', $size_id)
            // ->first();
            // if($productColorSize && @$productColorSize->quantity >= $quantity){
            //     $productColorSize->quantity -= $quantity;
            //     $productColorSize->save();
            //     $order_product->order_id = $item->id;
            //     $order_product->product_id = $cartproduct->product_id;
            //     $order_product->quantity = $cartproduct->quantity;
            //    // $order_product->total = $cartproduct->quantity * $cartproduct->price;
            //     $isSaved = $order_product->save();

            // }
            // else {
            //     return response()->json(
            //         ['message' => 'Product quantity is not sufficient.',
            //     'productcolorSize'=>$productColorSize],
            //         Response::HTTP_BAD_REQUEST,
            //     );
            // }
        }
        Cart::destroy($cartproducts);
        return response()->json(
            ['message' => $isSaved ? 'Order Saved successfully' : 'Order Save failed!'],
            $isSaved ? Response::HTTP_CREATED : Response::HTTP_BAD_REQUEST
        );
    }
        
    }
    


public function CheckoutCreate($id){
    
    $countries=Country::get();
    return view('website.checkout.check',compact('item','countries'));
}

}