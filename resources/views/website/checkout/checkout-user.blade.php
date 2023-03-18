@extends('layout.siteLayout')
@section('content')
<section class="checkout_page stage_padding">
    <div class="container">
        <div class="sec_head wow fadeInUp">
            <h2>Checkout</h2>
        </div>
        <div class="row">
            <div class="col-lg-8">
                <div class="cont-checkout wow fadeInUp">
                    <div class="head-page">
                        <h5>MY Address</h5>
                        <a class="btn-site btnSt" data-bs-toggle="modal" data-bs-target="#modalAdderss"><span>Add Address</span></a>
                    </div>
                    <div class="list-address">
                        <div class="row">
                            @foreach($addresses as $address)
                            <div class="col-lg-6">
                                <div class="item--adress checked-address wow fadeInUp">
                                    <div class="radio-item">
                                        <input type="radio" id="{{ $address->id }}" name="adress" value="{{ $address->id }}" checked="checked">
                                        <label for="{{ $address->id }}">
                                            <h6>{{ @$address->address_name }}</h6>
                                            <p>{{ @$address->building }}</p>
                                            <p>{{  $address->city->city_name}}</p>
                                            <p>{{ @$address->city->city_name }}</p>
                                        </label>
                                    </div>

                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
           
            <div class="col-lg-4">
               
                <div class="cont-promo wow fadeInUp" id="couponField">
                    <h5>Promo Code</h5>
                    <p>Have a Promo Code? Use it here</p>
                    <form class="form-promo" action="#">
                        <div class="form-group">
                            <input type="text" class="form-control" id="name"  placeholder="Enter Here">
                            <button class="btn-site" onclick="applyCoupon()"><span>Apply</span></button>
                        </div>
                    </form>
                    
                </div>
                
                <div class="payment-method wow fadeInUp">
                    <h5>Payment Method</h5>
                    @foreach($payments as $payment)
                    <ul class="form-check">
                        <li>
                            <input class="form-check-input"  id="payment_method1"type="radio" name="payment_id" value="{{$order->payment_id }}"  checked="">
                            <label class="form-check-label" for="payment_method1">{{ ('cp.online') }}</label>
                        </li> 
                        <li>
                            <input class="form-check-input"  id="payment_method2"type="radio" name="payment_id" value="{{$order->payment_id }}"  checked="">
                            <label class="form-check-label" for="payment_method2">{{ ('cp.cache on pick') }}</label>
                        </li> 
                    </ul>
                    @endforeach
                </div>
                <div class="tot-cart wow fadeInUp" id="couponCalField">

                    
                </div>
                
            </div>
        </div>
    </div>
</section>
@endsection
<script type="text/javascript">
    
    function applyCoupon(){
       var name = $('#name').val();
      
               $.ajax({
                headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
           },
                   type: "POST",
                   dataType: 'json',
                   data: {name:name},
                   url: "/coupon-apply",
                   success:function(data){
                    
                    couponCalculation();
                       
             const Toast = Swal.mixin({
               toast: true,
               position: 'top-end',
               showConfirmButton: false,
               timer: 3000 
         })
         if ($.isEmptyObject(data.error)) {
                 
                 Toast.fire({
                 type: 'success',
                 icon: 'success', 
                 title: data.success, 
                 })

         }else{
            
        Toast.fire({
                 type: 'error',
                 icon: 'error', 
                 title: data.error, 
                 })
             }
             
                   }
               })
           }
  function couponCalculation(){
     $.ajax({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
           },
         type: 'GET',
         url: "/coupon-calculation",
         dataType: 'json',
         success:function(data){
         if (data.total) {
             $('#couponCalField').html(
                 ` <div class="d-flex justify-content-between d-total">
                     <p>Products Total</p>
                     <p id="products_total">${data.total} KWD</p>
                 </div>
              
                 <div class="d-flex justify-content-between d-total">
                     <p>Discount</p>
                     <p id="discount"> 000KWD</p>
                 </div>
                 <div class="d-flex justify-content-between d-total">
                     <p>Delivery Charges</p>
                     <p >${data.delivery} KWD</p>
                 </div>
                 <div class="d-flex justify-content-between d-total total-crt">
                     <strong>Total:</strong>
                     <strong id="total">${data.final_total}KWD</strong>
                 </div>
                 <div class="proceed-checkout">
                    <a href= "#" onclick="PlaceOrder()" class="btn-site"><span>Place Order</span></a>
                </div>
                
             ` ) 
         }else{
             $('#couponCalField').html(
                 ` <div class="d-flex justify-content-between d-total">
                     <p>Products Total</p>
                     <p id="products_total">${data.products_total} KWD</p>
                 </div>
                 <div class="d-flex justify-content-between d-total">
                     <p>Discount</p>
                     <p id="discount"> ${data.discount_amount}KWD</p>
                 </div>
                 <div class="d-flex justify-content-between d-total">
                     <p>Delivery Charges</p>
                     <p>${data.delivery_charge}KWD</p>
                 </div>
                 <div class="d-flex justify-content-between d-total total-crt">
                     <strong>Total:</strong>
                     <strong id="total">${data.total_amount} KWD</strong>
                 </div> 
                 <div class="proceed-checkout">
                    <a href= "#" onclick="PlaceOrder()" class="btn-site"><span>Place Order</span></a>
                </div>
                
                 
                  `
                 ) 
         } 

         }
     })
  }  

couponCalculation();

</script>
<script>
   function PlaceOrder(){
   
   var discount=$('#discount').val();
    var total=$('#total').val();
    
    $.ajax({
                headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
           },
                   type: "POST",
                   dataType: 'json',
                   data: {total:total,promo_code_amount:discount},
                   url: "/checkout/store",
                   success:function(data){
                    console.log(data);
                       
             const Toast = Swal.mixin({
               toast: true,
               position: 'top-end',
               showConfirmButton: false,
               timer: 3000 
         })
         if ($.isEmptyObject(data.error)) {
                 
                 Toast.fire({
                 type: 'success',
                 icon: 'success', 
                 title: data.success, 
                 })

         }else{
            
        Toast.fire({
                 type: 'error',
                 icon: 'error', 
                 title: data.error, 
                 })
             }
             
                   }
               })
           }
   

</script>