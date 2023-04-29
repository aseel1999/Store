@extends('layout.siteLayout')
@section('content')
<section class="cart_page stage_padding">
    <div class="container">
        <div class="sec_head wow fadeInUp">
            <h2>Cart</h2>
        </div>
        @if($numOfProductsCart!==0)
        <div class="content-cart wow fadeInUp">
            <div class="table-responsive-lg">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th class="text-center">Quantity</th>
                            <th class="text-center">Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($carts as $item)
                        <tr>
                            <td>
                                <div class="pdu-tb"id="cart_page">
                                    <figure><img src="{{ @$item->product->image }}" alt="" /></figure>
                                    <div class="txt-pdu">
                                        <h5>{{ @$item->product->name }} ….</h5>
                                        <p>Color : </p>
                                        <p>Size : </p>
                                        
                                    </div>
                                </div>
                            </td>
                            <td><strong class="price-product" id="product_price">@if ($item->has_offer)
                                {{$item->offer_price}}
                                @else
                                {{$item->price}}
                            @endif</strong></td>
                           
                            <td>
                                <div class="quantity qty-cart">
                                    <div class="btn button-count inc jsQuantityIncrease" id="{{ $item->id }}" onclick="cartIncrement(this.id)" data-id="{{ $item->product->id }}">
                                        <i class="fa fa-plus" aria-hidden="true"></i>
                                    </div>
                                    <input id="quantity-{{ $item->id }}"type="text" name="count-quat1" class="count-quat" value="{{ $item->quantity }}">
                                    <div class="btn button-count dec jsQuantityDecrease disabled" minimum="1">
                                        <i class="fa fa-minus" aria-hidden="true"></i>
                                    </div>
                                </div>
                            </td>
                            <td>

                                <div class="total-price"id="total_{{$item->product->id}}">
                                    
                                    <p>@if ($item->has_offer)
                                        {{$item->offer_price* $item->quantity}}KWD
                                        @else
                                        {{$item->price * $item->quantity}} KWD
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
                    <strong>Sub Total :</strong>
                    <strong>{{ $total}}KWD</strong>
                    
                    
                </div>
                <div class="proceed-checkout">
                    <a href="{{ route('mycheckout') }}" class="btn-site"><span>Proceed To Checkout</span></a>
                </div>
            </div>
        </div>
        @else
        <div class="wow fadeInUp">
            <div class="item-empty">
                <p>No items in cart (Add items)</p>
                <span>We Have Found No Items Added In Your Cart To Checkout</span>
                <a href="#" onclick="addToCart()"class="btn-site"><span>Add Items</span></a>
            </div>
        </div>
        @endif
    </div>
</section>

@endsection
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
<script>
    function cartRemove(id){ 
        
            $.ajax({
                headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
           },
                type: "POST",
                dataType: 'json',
                url: "/cart-remove/"+id,
                success:function(data){
                   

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
            
    $.ajax({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
           },
        type: 'POST',
        url: "/cart-increment/"+id,
        dataType: 'json',
        success:function(data){
            $('#quantity-' + id).text(data.cart_quantity);
           
        }
    });
 }
 
</script>
<script>
    $(.'button-count inc jsQuantityIncrease').click(function() {
        const formData=new FormData();
        formData.appened()
    })
</script>
