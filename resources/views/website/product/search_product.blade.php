@extends('layout.siteLayout')
@section('content')
<section class="section_products">
  <div class="container">
    <br>
    <br>
      <div class="sec_head wow fadeInUp">
          <h2>@lang('website.Search Results For :') {{ $item }}</h2>
        
      </div>
      @if($products!=Null)
      <div class="row">
          @foreach($products as $product)
          <div class="col-lg-4 col-6">
              <div class="item-prod wow fadeInUp">
                  <figure><img src="{{ $product->image }}" alt="Image Product"></figure>
                  <div class="txt-prod">
                      <h5 >{{ $product->name }}</h5>
                      <p>{{ @$product->brand->brand_name}}</p>
                      <h6>{!! $product->description !!}</a></h6>
                      <ul>@if($product->has_offer)
                          <li><strong>{{$product->offer_price}}@lang('website.KWD') </strong></li>
                          <li><del>{{ $product->price }}@lang('website.KWD')</del></li>
                          @endif
                      </ul>
                      @if($product->has_extra)
                      <a href="{{ route('product.details',$product->id) }}">@lang('website.Product Details')</a>
                      @else
                      <a  type="submit" class="btn-site"onclick="AddCart({{ $product->id}},1 )" id={{ $product->id}} data-quantity='1' ><span>@lang('website.Add to Cart')</span></a>
                      @endif

                  </div>
              </div>
          </div>
          @endforeach
      </div>
      @else
      <p>@lang('website.There no result similar with your search')</p>
      @endif

      
  </div>
</section>
@endsection
<script type="text/javascript">
    function AddCart(id,quantity){
        var token = $('meta[name="csrf-token"]').attr('content');
    $.ajax({
      
       type: "POST",
       dataType : 'json',
       data:{   product_id:id,
                quantity:quantity,
                _token: token
        },
       url: "/cart/data/store/",
       success:function(data){
          alert('success');
    
           const Toast = Swal.mixin({
                 toast: true,
                 position: 'top-end',
                 icon: 'success', 
                 showConfirmButton: false,
                 timer: 3000 
           })
           if ($.isEmptyObject(data.error)) {
                   
                   Toast.fire({
                   type: 'success',
                   title: data.success, 
                   })
    
           }else{
              
          Toast.fire({
                   type: 'error',
                   title: data.error, 
                   })
               }
    
             // End Message  
       } 
    }) 
    
    } 
    
    </script>
    