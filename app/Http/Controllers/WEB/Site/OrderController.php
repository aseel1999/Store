<?php

namespace App\Http\Controllers\WEB\Site;
use App\Models\Setting;
use App\Models\PromoCode;
use App\Models\Address;
use App\Models\Order;
use App\Models\ProductColorSize;
use App\Models\OrderProduct;
use Symfony\Component\HttpFoundation\Response;
//use Gloudemans\Shoppingcart\Facades\Cart;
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
        if(auth::check()){
        $orders=Order::where('user_id' ,'=' ,$request->user()->id)->get();
        return view('website.order.my_order',[
            'orders'=>$orders
        ]);
    }
}
public function orderDetails($id){
    $order=Order::with('user')->where('id',$id)->where('user_id',Auth::id())->first();
    $orderdetails=OrderProduct::with(['order' ,'product'])->where('order_id',$id)->orderBy('id','DESC')->get();
    $address=Address::where('id',$order->address_id)->first();
    $products_total=Cart::where('user_id',Auth::id())->sum(DB::raw('quantity * price'));
    return view('website.order.order_details',[
        'orderdetails'=>$orderdetails,
        'order'=>$order,
        'address'=>$address,
        'products_total'=>$products_total
    ]);


}

public function CouponApply(Request $request){
    $promo_code = PromoCode::where('name',$request->name)->where(function ($q) {
        $q->whereColumn('max_usage', '>', 'count_usage')->orWhereNull('max_usage');
    })->where('end_date', '>=', Carbon::now())->first();
    $products_total=Cart::where('fcm_token',$request->session()->get('sessionUser'))->sum(DB::raw('quantity * price'));
    $address=Address::where('user_id',Auth::id())->first();
    $order=Order::where('fcm_token',$request->session()->get('sessionUser'))->first();
    if(Auth::id()){
    if ($promo_code) {
        if ($promo_code->discount_type == 1){
        Session::put('promo_code',[
            'name' => $promo_code->name, 
            'amount' => $promo_code->amount,
            'products_total' =>$products_total,
            'delivery_charge'=>@$address->city->price,
            'discount_amount' =>  $products_total- $promo_code->amount, 
            'total_amount' => round($products_total - ($products_total * $promo_code->amount/100)+ $address->city->price ),
            
            
        ]);
    }
    elseif ($promo_code->discount_type == 0){
        Session::put('promo_code',[
            'name' => $promo_code->name, 
            'amount' => $promo_code->amount,
            'products_total' =>$products_total,
            'delivery_charge'=>@$address->city->price,
            'discount_amount' => round( $products_total* $promo_code->amount/100), 
            'total_amount' => round($products_total - ($products_total * $promo_code->amount/100)+ $address->city->price ),
            
            
        ]);
    }

        return response()->json(array(
            'validity' => true,                
            'success' => 'Coupon Applied Successfully'

        ));


    } else{
        return response()->json(['error' => 'Invalid Coupon']);
    }
}
elseif(!Auth::id()){
    if ($promo_code) {
        if ($promo_code->discount_type == 1){
        Session::put('promo_code',[
            'name' => $promo_code->name, 
            'amount' => $promo_code->amount,
            'products_total' =>$products_total,
            'delivery_charge'=>@$order->city->price,
            'discount_amount' =>  $products_total- $promo_code->amount, 
            'total_amount' => round($products_total - ($products_total * $promo_code->amount/100)+ @$order->city->price ),
            'final_total'=>round($products_total + @$order->city->price),

            
            
        ]);
    }
    elseif ($promo_code->discount_type == 0){
        Session::put('promo_code',[
            'name' => $promo_code->name, 
            'amount' => $promo_code->amount,
            'products_total' =>$products_total,
            'delivery_charge'=>@$order->city->price,
            'discount_amount' => round( $products_total* $promo_code->amount/100), 
            'total_amount' => round($products_total - ($products_total * $promo_code->amount/100)+ $address->city->price ),
            'final_total'=>round($products_total + @$order->city->price),
            
        ]);
    }

        return response()->json(array(
            'validity' => true,                
            'success' => 'Coupon Applied Successfully'

        ));


    } else{
        return response()->json(['error' => 'Invalid Coupon']);
    }
}


}
public function CouponCalculation(Request $request){
    
    if (Session::has('promo_code')) {
        return response()->json(array(
         'products_total' => session()->get('promo_code')['products_total'],
         'name' => session()->get('promo_code')['name'],
         'amount' => session()->get('promo_code')['amount'],
         'discount_amount' => session()->get('promo_code')['discount_amount'],
         'delivery_charge'=>session()->get('promo_code')['delivery_charge'],
         'total_amount' => session()->get('promo_code')['total_amount'], 
        ));
    }else{
        $address=Address::where('user_id',Auth::id())->first();
        $order=Order::where('fcm_token',$request->session()->get('sessionUser'))->first();
    $products_total=Cart::where('fcm_token',$request->session()->get('sessionUser'))->sum(DB::raw('quantity * price'));
    if(!Auth::id()){
        return response()->json(array(
            'total'=>Cart::where('fcm_token',$request->session()->get('sessionUser'))->sum(DB::raw('quantity * price')),
            'delivery'=>@$order->city->price,
            'final'=>$products_total+@$order->city->price,
           
        ));
    }
    else{
        return response()->json(array(
            'total'=>Cart::where('fcm_token',$request->session()->get('sessionUser'))->sum(DB::raw('quantity * price')),
            'delivery'=>@$address->city->price,
            'final'=>$products_total+@$address->city->price,
           
        ));
    }
    } 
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
        'street'=>'required',
        'block'=>'required',
        'house_number'=>'required',
        'accomendation_type'=>'required',
        'delivery_mobile'=>'required',
        'extra_directions'=>'required',
        
        
    ]);
    $user=Auth()->user();
    $address=Address::where('user_id',$user->id)->first();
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
    $isSaved =  $item->save();
        if($isSaved)
       { 
        $request->session()->forget('name');
        }
        $cartproducts=Cart::where('fcm_token' ,'=' ,$request->session()->get('sessionUser'))->get();
        foreach($cartproducts as $cartproduct){
            $order_product = new OrderProduct();
            $product_id = $cartproduct->product_id;
            $color_id = $cartproduct->color_id;
            $size_id = $cartproduct->size_id;
            $quantity = $cartproduct->quantity;
            $productColorSize = ProductColorSize::where('product_id', $product_id)
            ->where('color_id', $color_id)
            ->where('size_id', $size_id)
            ->first();
            if($productColorSize && $productColorSize->quantity >= $quantity){
                $productColorSize->quantity -= $quantity;
                $productColorSize->save();
                $order_product->order_id = $order->id;
                $order_product->product_id = $cartproduct->product_id;
                $order_product->quantity = $cartproduct->quantity;
                $order_product->total = $cartproduct->quantity * $cartproduct->price;
                $isSaved = $order_product->save();

            }
            else {
                return response()->json(
                    ['message' => 'Product quantity is not sufficient.'],
                    Response::HTTP_BAD_REQUEST,
                );
            }
        }
        Cart::destroy($cartproducts);
        return response()->json(
            ['message' => $isSaved ? 'Order Saved successfully' : 'Order Save failed!'],
            $isSaved ? Response::HTTP_CREATED : Response::HTTP_BAD_REQUEST
        );
    }
    else{

       $item= new Order();
        $item->address_id=$address->id;
        $item->user_id=$user->id;
        $item->fcm_token= $request->session()->get('sessionUser');
        $item->order_date = Carbon::now()->format('Y-m-d');
         $item->promo_code_name=$request->name;
        
        $isSaved = $request->user()->orders()->save($item);
        if($isSaved)
       { return response()->json(['message' => 'Order added' ,]);
        }
        else{
            return response()->json(
                ['message' => $validator->getMessageBag()->first()],
                Response::HTTP_BAD_REQUEST,
            );
        }
    }
    

}
public function CheckoutCreate($id){
    
    $countries=Country::get();
    return view('website.checkout.check',compact('item','countries'));
}

}