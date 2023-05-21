@extends('layout.siteLayout')
@section('content')
<section class="cart_page stage_padding">
    <div class="container">
        <div class="sec_head wow fadeInUp">
            <h2>@lang('website.Cart')</h2>
        </div>
        @if($numOfProductsCart!==0)
        <div class="content-cart wow fadeInUp">
            <div class="table-responsive-lg">
                <table class="table">
                    <thead>
                        <tr>
                            <th>@lang('website.Product')</th>
                            <th>@lang('website.Price')</th>
                            <th class="text-center">@lang('website.Quantity')</th>
                            <th class="text-center">@lang('website.Total')</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($carts as $item)
                        <tr id="cart-{{ $item->id }}">
                            <td>
                                <div class="pdu-tb"id="cart_page">
                                    <figure><img src="{{ @$item->product->image }}" alt="" /></figure>
                                    <div class="txt-pdu">
                                        <h5>{{ @$item->product->name }} ….</h5>
                                        @if($item->product->has_extra)
                                        <p>@lang('website.Color') :{{  @$item->color->name_color}} </p>
                                        <p>@lang('website.Size') : {{  @$item->size->name_size}} </p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td><strong class="price-product" id="product_price-{{ $item->id }}">@if ($item->product->has_offer)
                                {{$item->product->offer_price}}@lang('website.KWD')
                                @else
                                {{$item->product->price}}@lang('website.KWD')
                            @endif</strong></td>
                           
                            <td>
                                <div class="quantity qty-cart">
                                    <div class="btn button-count inc jsQuantityIncrease" id="{{ $item->id }}" onclick="cartIncrement(this.id)" data-id="{{ $item->product->id }}">
                                        <i class="fa fa-plus" aria-hidden="true"></i>
                                    </div>
                                    <input type="text" id="quantity-{{ $item->id }}" name="count-quat1" class="count-quat" data-id="{{ $item->id }}" value="{{ $item->quantity }}">
                                    <div class="btn button-count dec jsQuantityDecrease" minimum="1" id="{{ $item->id }}" onclick="cartDecrement(this.id)" data-id="{{ $item->product->id }}">
                                        <i class="fa fa-minus" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </td>
                            <td>

                                <div class="total-price"id="total-{{ $item->id }}">
                                    
                                    <p>
                                        @if ($item->product->has_offer)
                                {{$item->product->offer_price*$item->quantity}}@lang('website.KWD')
                                @else
                                {{$item->product->price*$item->quantity}}@lang('website.KWD')
                                @endif
                              
                                    </p>
                                    
                                           
                                    
                                    
                                    
                                </div>
                            </td>
                            <td>
                                <a type="submit" class="remove-tb" id="{{ $item->id }}" onclick="cartRemove(this.id)"><i class="fa-solid fa-trash-can"></i></a>
                            </td>
                        </tr>
					@endforeach
                    </tbody>
                </table>
            </div>
            <div class="tot-cart">
                <div class="d-flex justify-content-between d-total">
                    <strong>@lang('website.Sub Total') :</strong>
                    <strong id="sum-total">{{ $total }}@lang('website.KWD')</strong>
                    
                    
                </div>
                <div class="proceed-checkout">
                    <a href="{{ route('mycheckout') }}" class="btn-site"><span>Proceed To Checkout</span></a>
                </div>
            </div>
        </div>
        @else
        <div class="wow fadeInUp">
            <div class="item-empty">
                <p>@lang('website.No items in cart (Add items)')</p>
                <span>@lang('website.We Have Found No Items Added In Your Cart To Checkout')</span>
                <a href="{{ route('home') }}" class="btn-site"><span>@lang('website.Add Items')</span></a>
            </div>
        </div>
        @endif
    </div>
</section>

@endsection
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
<script>
    function cartRemove(id){ 
          console.log(id);
         
            $.ajax({
                headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
           },
                type: "delete",
                dataType: 'json',
                url: "/cart-remove/"+id,
                success:function(data){
                   
                        $('#cart-' + id).hide();
                        total();
                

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

              // End Message  


                }
            })
        }
        function cartIncrement(id){
            console.log("Test");
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                   },
                type: 'POST',
                url: "/cart-increment/"+id,
                dataType: 'json',
                success:function(data){
                   
                   var qty= parseFloat(data.quantity);
                   var price = parseFloat($('#product_price-'+id).html());
                   console.log("Test");
                   $('#total-'+id).html(qty*price);
                   total();
                }
            });
         }
         function cartDecrement(id){
            
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                   },
                type: 'POST',
                url: "/cart-decrement/"+id,
                dataType: 'json',
                success:function(data){
                    var qty= parseFloat(data.quantity);
                   var price = parseFloat($('#product_price-'+id).html());
                   
                   $('#total-'+id).html(qty*price);
                   total();
                   
                }
                
            });
         }
        function total(

        ){
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                   },
                type: 'GET',
                url: "/total",
                dataType: 'json',
                success:function(data){
                    $('#sum-total').html(data.total+'KWD');
                   
                    
                }
               
            });
        }
        
        total();

       
</script>

