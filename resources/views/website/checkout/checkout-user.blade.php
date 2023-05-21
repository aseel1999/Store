@extends('layout.siteLayout')
@section('content')
<section class="checkout_page stage_padding">
    <div class="container">
        <div class="sec_head wow fadeInUp">
            <h2>@lang('website.Checkout')</h2>
        </div>
        <div class="row">
            <div class="col-lg-8">
                <div class="cont-checkout wow fadeInUp">
                    <div class="head-page">
                        <h5>@lang('website.MY Address')</h5>
                        <a class="btn-site btnSt" data-bs-toggle="modal" data-bs-target="#modalAdderss"><span>@lang('website.Add Address')</span></a>
                    </div>
                    <div class="list-address">
                        <div class="row">
                            @foreach($addresses as $address)
                            <div class="col-lg-6">
                                <div class="item--adress checked-address wow fadeInUp">
                                    <div class="radio-item">
                                        <input
                                            type="radio"
                                            id="{{ $address->id }}"data-id="{{ $address->id }}"
                                            name="address" value="{{ $address->id }}"
                                            data-route="{{ route('address_city', $address->id) }}"
                                            checked="checked"
                                        >
                                        <label for="{{ $address->id }}">
                                            <h6>{{ @$address->address_name }}</h6>
                                            <p>{{ @$address->building }}</p>
                                            <p>{{  $address->country->country_name}}</p>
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
                    <h5>@lang('website.Promo Code')</h5>
                    <p>@lang('website.Have a Promo Code? Use it here')</p>
                    <div class="form-promo">
                        <div class="form-group">
                            <input type="text" class="form-control" id="name" placeholder="Enter Here">
                            <button class="btn-site" onclick="applyCoupon()"><span>Apply</span></button> 
                            
                        </div>
                    </div>
                </div>
                
                <div class="payment-method wow fadeInUp">
                    <h5>@lang('website.Payment Method')</h5>
                    <ul class="form-check">
                        {{-- <li>
                            <input class="form-check-input"  id="payment_method1"type="radio" name="payment_id" value="{{$order->payment_id }}"  checked="">
                            <label class="form-check-label" for="payment_method1">{{ ('cp.online') }}</label>
                        </li> 
                        <li>
                            <input class="form-check-input"  id="payment_method2"type="radio" name="payment_id" value="{{$order->payment_id }}"  checked="">
                            <label class="form-check-label" for="payment_method2">{{ ('cp.cache on pick') }}</label>
                        </li>  --}}
                        @foreach ($payments as $payment)
                        <li>
                            <input class="form-check-input"  id="payment_method1" data-id="{{ $payment->id }}" type="radio" name="payment_id" value="{{ @$payment->id }}" checked="">
                            <label class="form-check-label" for="payment_method1">{{ $payment->name_payment }}</label>
                        </li>
                        @endforeach
                    </ul>
                   
                </div>
                <div class="tot-cart wow fadeInUp" id="couponCalField">
                    <div class="d-flex justify-content-between d-total">
                        <p>@lang('website.Product Total')</p>
                        <p id="total">{{ $total }} @lang('website.KWD')</p>
                    </div>
                    <div class="d-flex justify-content-between d-total">
                        <p>Discount</p>
                        @if (session()->has('amount'))
                        <p name="discount"id="discount"data-value="0">@lang('website.KWD')</p>
                        @else
                        <p name="discount" id="discount"data-value="0">0 @lang('website.KWD')</p>
                        @endif
                    </div>
                    <div class="d-flex justify-content-between d-total">
                        <p>@lang('website.Delivery Charges')</p>
                        <p id="Delivery"> <span id="price">0</span> @lang('website.KWD')</p>
                    </div>
                    <div class="d-flex justify-content-between d-total total-crt">
                        <strong>@lang('website.Total'):</strong>
                        @if (session()->has('amount'))
                        <strong id="final_total" name="final_total">@lang('website.KWD')</strong>
                        @else
                        <strong id="final_total" name="final_total" data-total="{{ $total }}">{{ $total }}KWD</strong>
                        @endif
                    </div>
                    <div class="proceed-checkout">
                       <a onclick="PlaceOrder()" class="btn-site"><span>@lang('website.Place Order')</span></a>
                   </div>

                    
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
 <script>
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
                        var delivery=parseFloat($('#Delivery').html());
                        var type=data.promo_code.discount_type;
                        const deliveryPrice = $("#Delivery").find("#price").text();
                    
                        total="{{ $total }}";
                        $('#total').text(total);
                        var discount = parseFloat(data.promo_code.amount);
                        totalPrice = parseFloat(total) + parseFloat(deliveryPrice);
                        if(type === 1){
                            $('#discount').text(discount +' KWD');
                            $('#final_total').text( totalPrice - discount +'KWD');
                            $('#final_total').data("total", totalPrice - discount);
                        } else {
                            $('#discount').text(discount +' KWD');
                            $('#final_total').text( totalPrice - ( total * (discount / 100) ) +'KWD');
                            $('#final_total').data("total", totalPrice - ( total * (discount / 100) ));
                                
                        }
                        $('#discount').data("value", discount);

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

<script> 
   function PlaceOrder(){
   
   var discount=$('#discount').data("value");
    var final_total=$('#final_total').data("total");
    var address= $('input[name="address"]:checked').data("id");
    var payment = $("#payment_method1").val();
    var name=$('#name').val();
    const coupon_id = $(".proceed-checkout a").data("coupon-id");
    
    
    $.ajax({
                headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
           },
                   type: "POST",
                   dataType: 'json',
                   data: {total:final_total,discount:discount,address_id:address,payment_id:payment,promo_code_name:name},
                   url: "/checkout/store",
                   success:function(data){
                    console.log("couponId:", coupon_id);
                    if (coupon_id) {
                        changeUsedTimeCoupon(coupon_id);
                    }
                       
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
<script type="text/javascript">

    $(document).ready(function() {
        $( 'input[name="address"]' ).change(function() {
            const address = $(this).val();
            const route = $(this).data("route");
            const token = $('meta[name="csrf-token"]').attr('content');
            
            const formData = new FormData();
            formData.append("_token", token);
            formData.append("address", address);

        $.ajax({
                type: "POST",
                dataType: 'json',
                data: formData,
                processData: false,
                contentType: false,
                url: route,
                success:function(response){
                    if (response.success) {
                        const priceElem = $('#Delivery').find("#price");
                        priceElem.empty();
                        priceElem.text(response.price);

                        updateTotal();
                    }
                    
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
            });
        });

        function updateTotal() {
            let total = $("#final_total").data("total");
            const deliveryPrice = $("#Delivery").find("#price").text();
            total = parseFloat(total) + parseFloat(deliveryPrice);

            $("#final_total").text(total + "KWD");

        }

</script>
<script>
    function changeUsedTimeCoupon(id) {
        const token = $('meta[name="csrf-token"]').attr('content');
        const formData = new FormData();
         formData.append("_token", token);
    
    $.ajax({
                type: "POST",
                dataType: 'json',
                data: formData,
                processData: false,
                contentType: false,
                url: '/increase/promo_codes/'+id,
                success:function(response){
                    if (response.success) {
                        
                    }
                    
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
<script>
    $(document).on("click","copoun_ids" ,function(){
    // $(document).ready(function() {
        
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
                        var delivery=parseFloat($('#Delivery').html());
                        var type=data.promo_code.discount_type;
                        const deliveryPrice = $("#Delivery").find("#price").text();
                    
                        totalPrice="{{ $total }}";
                        $('#total').text(totalPrice);
                        var discount = parseFloat(data.promo_code.amount);
                        totalPrice = parseFloat(totalPrice) + parseFloat(deliveryPrice);
                        if(type === 1){
                            $('#discount').text(discount +' KWD');
                            $('#final_total').text( totalPrice - discount +'KWD');
                        } else {
                            $('#discount').text(discount +' KWD');
                            $('#final_total').text( totalPrice - ( totalPrice * (discount / 100) ) +'KWD');
                                
                        }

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
        //} 
    });
// });
        </script>
        




