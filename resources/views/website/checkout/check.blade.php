@extends('layout.siteLayout')
@section('content')
<section class="checkout_page stage_padding">
    <div class="container">
        <div class="sec_head wow fadeInUp">
            <h2>@lang('website.Checkout')</h2>
        </div>
        <div class="row">
            <div class="col-lg-8">
                <form class="form-checkout form-st"  method="post"action="{{route('checkout.store') }}">
                    @csrf
                    <div class="cont-checkout wow fadeInUp">
                        <h5>@lang('website.User Details')</h5>
                        <div class="d-flex">
                            <div class="form-group">
                                <label>@lang('website.Full Name')*</label>
                                <input type="text" id="user_name" name="user_name"class="form-control" value="{{old('user_name',@$item->user_name)}}"  placeholder="Enter Here ">
                            </div>
                            <div class="form-group">
                                <label>@lang('website.Email Address')*</label>
                                <input type="email" id="user_email" name="user_email"  value="{{old('user_email',@$item->user_email)}}"class="form-control" placeholder="Enter Here ">
                            </div>
                        </div>
                        <div class="d-flex">
                            <div class="form-group">
                                <label>@lang('website.Mobile')*</label>
                                <input type="number" id="user_phone" name="user_phone" value="{{old('user_phone',@$item->user_phone)}}" class="form-control" placeholder="Enter Here ">
                            </div>
                        </div>
                    </div>
                    <div class="cont-checkout wow fadeInUp">
                        <h5>@lang('website.Shipping Address')</h5>
                        <div class="d-flex">
                            <div class="form-group selectBt">
                            <label>@lang('website.Area')*</label>
                            <select class="form-control form-control-solid"
                                                    name="country_id" id="country_id" required>
                                                <option value=""> @lang('cp.select')</option>
                                                @foreach($countries as $country)
                                                    <option value="{{$country->id}}"id="country_id"
                                                            data-id="{{$country->id}}"> {{$country->country_name}} </option>
                                                @endforeach
                                            </select>
                        </div>
                            <div class="form-group">
                                <label>@lang('website.Block')*</label>
                                <input type="number" id="block" name="block" value="{{old('block',@$item->block)}}"class="form-control" placeholder="Enter Block">
                            </div>
                        </div>
                        <div class="d-flex">
                            <div class="form-group">
                                <label>@lang('website.Street')*</label>
                                <input type="number" id="street" name="street" value="{{old('street',@$item->street)}}"class="form-control" placeholder="Enter St">
                            </div>
                            <div class="form-group selectBt">
                                <label>@lang('website.Accommodation Type')*</label>
                                <select class="form-control type_selected" name="accomendation_type"id="accomendation_type_id">
                                    <option id="type_selected"
                                                    value="1" {{@$item->accomendation_type == '1'?'selected':''}} data-id="1">
                                                    @lang('website.House')
                                                </option>
                                                <option id="type_selected"
                                                value="2" {{@$item->accomendation_type == '2'?'selected':''}}data-id="2">
                                                @lang('website.House Srt')
                                            </option>
                                            <option id="type_selected"
                                            value="3" {{@$item->accomendation_type == '3'?'selected':''}} data-id="3">
                                            @lang('website.GFD House')
                                        </option>
                                        <option id="type_selected"
                                        value="4" {{@$item->accomendation_type == '4'?'selected':''}}data-id="4">
                                        @lang('website.Level House')
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="d-flex">
                            <div class="form-group">
                                <label>@lang('website.House Number') *</label>
                                <input type="number"  id="house_number"name="house_number" value="{{old('house_number',@$item->house_number)}}"class="form-control" placeholder="Please Enter">
                            </div>
                            <div class="form-group">
                                <label>@lang('website.Delivery Mobile Number')*</label>
                                <input type="number" id="delivery_mobile" name="delivery_mobile" value="{{old('delivery_mobile',@$item->delivery_mobile)}}" class="form-control" placeholder="Please Enter">
                            </div>
                        </div>
                        <div class="d-flex">
                            <div class="form-group">
                                <label>@lang('website.Extra Directions')</label>
                                <textarea class="form-control" id="extra_directions
                                " name="extra_directions" value="{{old('extra_directions',@$item->extra_directions)}}"placeholder="Please Enter"></textarea>
                            </div>
                        </div>
                        <div class="d-flex">
                        <div class="form-group selectBt">
                            <label>@lang('website.City')*</label>
                            <select class="form-control form-control-solid city_id_selected " id="city_id_change"
                                                    name="city_id"  required>
                                                <option value=""> @lang('cp.select')</option>
                                                @foreach($cities as $city)
                                                    <option value="{{$city->id}}"  id="city_id_selected"
                                                            data-id="{{$city->id}}"> {{$city->city_name}} </option>
                                                @endforeach
                                            </select>
                        </div>
                    </div>
                    </div>
                </form>
            </div>
            <div class="col-lg-4">
                <div class="cont-promo wow fadeInUp" id="couponField">
                    <h5>@lang('website.Promo Code')</h5>
                    <p>@lang('website.Have a Promo Code? Use it here')</p>
                    <div class="form-promo">
                        <div class="form-group">
                            <input type="text" class="form-control" id="name"   placeholder="Enter Here">
                            <button class="btn-site" onclick="applyCoupon()"><span>@lang('website.Apply')</span></button>
                            {{-- <button class="btn-site"  id="copoun_ids"><span>Apply</span></button> --}}
                        </div>
                    </div>
                   
                </div>
              
                <div class="payment-method wow fadeInUp">
                    <h5>@lang('website.Payment Method')</h5>
                    <ul class="form-check payment_method1">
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
                        <p>@lang('website.Products Total')</p>
                        <p id="total">{{ $total }} @lang('website.KWD')</p>
                    </div>
                    <div class="d-flex justify-content-between d-total">
                        <p>@lang('website.Discount')</p>
                        @if (session()->has('amount'))
                        <p name="discount"id="discount" data-value="0"></p>
                        @else
                        <p name="discount" id="discount" data-value="0">0 @lang('website.KWD')</p>
                        @endif
                    </div>
                    <div class="d-flex justify-content-between d-total">
                        <p>@lang('website.Delivery Charges')</p>
                        <p id="Delivery"> @lang('website.KWD')</p>
                    </div>
                    <div class="d-flex justify-content-between d-total total-crt">
                        <strong>@lang('website.Total'):</strong>
                        <strong name="final_total"id="final_total">@lang('website.KWD')</strong>
                        
                    </div>
                    <div class="proceed-checkout">
                       <a href= "#" onclick="PlaceOrder()" class="btn-site"><span>@lang('website.Place Order')</span></a>
                   </div>
                </div>
                
            </div>
        </div>
    </div>
</section>
@endsection


@section('js')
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
                    var name=data.promo_code.name;
                     $('#name').text(name +' KWD');
                    $('#name').data("name", name);
                    var delivery=parseFloat($('#Delivery').html());
                    $(".proceed-checkout a").data("coupon-id", data.promo_code.id);
                    var type=data.promo_code.discount_type;
                   
                        if(type === 1){
                            totalPrice="{{ $total }}";                                                                                                                                                                                                                                                                                                                                                                                                                                
                            $('#total').text(totalPrice);
                            var discount=parseFloat(data.promo_code.amount);
                            $('#discount').text(discount +' KWD');
                            $('#discount').data("value", discount);
                            var delivery=parseFloat($('#Delivery').html());
                            var final=parseFloat(parseFloat(totalPrice)+parseFloat(delivery)-parseFloat(discount));
                            $('#final_total').text(final+'KWD');

                           
                           
                           }
                        else{
                              totalPrice="{{ $total }}";
                            $('#total').text(totalPrice+'KWD');
                            var discount=parseFloat(data.promo_code.amount);
                            $('#discount').text(discount +' KWD');
                            $('#discount').data("value", discount);
                            var delivery=parseFloat($('#delivery').html());
                            // var final=parseFloat(totalPrice)-parseFloat(parseFloat(totalPrice)*(parseFloat(discount)/100))+parseFloat(delivery);
                            console.log("FINAL TYPE 2: ", totalPrice - ( totalPrice * (discount / 100) )+ delivery);
                            $('#final_total').text(totalPrice - ( totalPrice * (discount / 100) )+ delivery +'KWD');
                               
                               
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
                     


             
             
     

   function PlaceOrder(){
    var total=$('#final_total').data("total");
    var user_name= $('#user_name').val();
    var user_email=$('#user_email').val();
    var user_phone=$('#user_phone').val();
    var street=$('#street').val();
    var block=$('#block').val();
    var house_number=$('#house_number').val();
    var delivery_mobile=$('#delivery_mobile').val();
    var promo_code_name=$('#name').text();
    var payment = $("#payment_method1").val();
    var accomendation_type=$('#type_selected').val();
    var city=$('#city_id_selected').val();
    var country=$('#country_id').val();
    var discount=$('#discount').data("value");
    const coupon_id = $(".proceed-checkout a").data("coupon-id");

    $.ajax({
                headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
           },
                   type: "POST",
                   dataType: 'json',
                   data: {total:total,user_name:user_name,
                    user_email:user_email,user_phone:user_phone,
                    street:street,block:block,house_number:house_number,
                    delivery_mobile:delivery_mobile,
                promo_code_name:name,accomendation_type:accomendation_type,
                payment_id:payment,city_id:city,country_id:country,discount:discount},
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

    $( document ).ready(function() {
        $( "#city_id_change" ).change(function() {
            
        var id= $(this).val();

        console.log("id: ", id);
        

       $.ajax({
                headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
           },
                   type: "GET",
                   dataType: 'json',
                   data: {id:id},
                   url: "/city/{id}",
                   success:function(response){
                    console.log(response.price);
                    $('#Delivery').empty();
                    $('#Delivery').text(response.price+'KWD');
                       totalPrice="{{ $total }}"
                       var discount = parseFloat($('#discount').html());
                       $All_total=parseFloat(totalPrice)+response.price -discount;
                       $('#final_total').text($All_total+'KWD');
                       $('#final_total').data("total", $All_total);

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
{{-- <script>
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
                    var name=data.promo_code.name;
                     $('#name').text(name +' KWD');
                    $('#name').data("name", name);
                    var delivery=parseFloat($('#Delivery').html());
                    $(".proceed-checkout a").data("coupon-id", data.promo_code.id);
                    var type=data.promo_code.discount_type;
                   
                            if(type === 1){
                            totalPrice="{{ $total }}";                                                                                                                                                                                                                                                                                                                                                                                                                                
                            $('#total').text(totalPrice);
                            var discount=parseFloat(data.promo_code.amount);
                            $('#discount').text(discount +' KWD');
                            $('#discount').data("value", discount);
                           
                           }else {
                            totalPrice="{{ $total }}";
                            $('#total').text(totalPrice+'KWD');
                            var discount=parseFloat(data.promo_code.amount);
                            $('#discount').text(discount +' KWD');
                            $('#discount').data("value", discount);
                                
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
        </script> --}}

@endsection
