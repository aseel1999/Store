@extends('layout.siteLayout')
@section('content')
<section class="product_details_page stage_padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="block-product-slide">
                    <div class="slider slider-for clearfix">
                        <div class="pro-slide-item">
                            <div class="pro--Thumb slider-for__item ex1" data-src="">
                                <input type="hidden" id="product_id"value="{{ $item->id }}" name="product_id">
                                <img src="{{ $item->image }}" alt="" />
                            </div>
                           
                        </div>
                       
                    </div>
                    
                    <div class="slider slider-nav clearfix">
                        
                        <div class="sp-nav">
                            @foreach($products as $product)
                            <img src="{{ $product->image }}" alt=""class="img-responsive">
                            @endforeach
                        </div>
                       
                    </div>
                  
                </div>
            </div>
            @php
            
        
            @endphp
            <div class="col-lg-6">
                <div class="data-product">
                     <div class="name-product">
                        <h5 >{{ $item->name }} <br /> circle ….</h5>
                        <p>{{ @$item->brand->brand_name }}</p>
                        <ul>
                    <div class="pdp--list">
                        <ul>
                            @if($item->has_offer)
                        <li><p>{{@$item->offer_price }}KWD</p> </li>
                        </ul>
                        @else
                        <li>{{ @$item->price }}KWD</li>
                        @endif
                    </div> 
                        <div class="pdp-ro">
                            <strong>Color </strong>
                            <div class="color-choose">
                              {{-- {{  $item->colors}}  --}}
                                @foreach($uniqueColors as  $color)
                                <div>

                                    <input data-image="" type="radio" class="color"id="color-{{ @$color->id}}" name="color_id" 
                                    value="{{ $color->id }}" data-route="{{ route('get.sizes', [$color->id,@$item->id]) }}"selected>
                                    <label for="color-{{ @$color->id}}"><span style="background:{{ @$color->name_color}}"></span></label>
                                </div>
                                
                                @endforeach
                            </div>
                        </div>
                               
                            
                               
                           
                          <div class="pdp-ro">
                            <strong>Size</strong>
                            <div class="size-pro">
                                <div id="size">
                                    
                                </div> 
                               
                            </div>
                        </div>   
                  
                    <div class="opt-produ">
                        <div class="add-cart">
                            <a class="button button-add-to-cart"><span><i class="icon-cart"></i>Add to cart</span></a>
                        </div>
                        <div class="quantity">
                            <div class="btn button-count dec jsQuantityDecrease" minimum="1"><i class="fa fa-minus" aria-hidden="true"></i></div>
                            <input type="number" name="quantity" class="count-quat" id="countIncrease" value="1">
                            <div class="btn button-count inc jsQuantityIncrease"><i class="fa fa-plus" aria-hidden="true"></i></div>
                        </div>
                    </div>
                    <div class="product-description">
                        <h5>Product Description</h5>
                        <p>{!! $item->description !!}</p>
                    </div>
                 

                </div>
            
            </div>
        </div>
    </div>
</section>
@endsection
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
<script>
        
    new WOW().init();
    
    $('.ex1').zoom();
    
</script>
<script>
    $('.slider-for').slick({
      slidesToShow: 1,
      slidesToScroll: 1,
      arrows: false,
      fade: true,
      asNavFor: '.slider-nav'
    });
    $('.slider-nav').slick({
      slidesToShow: 3,
      slidesToScroll: 1,
      asNavFor: '.slider-for',
      dots: false,
      centerMode: true,
      focusOnSelect: true,
        responsive: [
        {
          breakpoint: 600,
          settings: {
              slidesToShow: 3,
              centerMode: true,
          }
        }
        ],
        cssEase: 'cubic-bezier(0.645, 0.045, 0.355, 1.000)',
        useTransform: true,
        arrows: true,
        prevArrow: '<button class="slide-arrow prev-arrow"><i class="fa fa-angle-left"></i></button>',
        nextArrow: '<button class="slide-arrow next-arrow"><i class="fa fa-angle-right"></i></button>'
    });
</script>
 <script>
    $(document).ready(function(){
    var count = 1;

    $(".jsQuantityIncrease").click(function() {
    count++;
    // alert(count);
    $("#countIncrease").val(count);
});


$(".jsQuantityDecrease").click(function() {
    if (count > 0) {
          count--;
        //   alert(count);
          $("#countIncrease").val(count);
             }

  });
}); 
</script>
 <script type="text/javascript">
// function addToCart(){
// var product_id=$('#product_id').val();
// var size = $('#size-{{ @$size->id }}').val();
// var color = $('#color-{{ @$color->id }}').val();
// var quantity = $('#countIncrease').val();

// From where you 
// $.ajax({
//     headers: {
//             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//            },
//    type: "POST",
//    dataType : 'json',
//    data:{ product_id:product_id,size_id:size,color_id:color,quantity:quantity},
//    url: "/cart/data/store/",
//    success:function(data){
//       alert('success');
      
//        // console.log(data)

//        // Start Message 

//        const Toast = Swal.mixin({
//              toast: true,
//              position: 'top-end',
//              icon: 'success', 
//              showConfirmButton: false,
//              timer: 3000 
//        })
//        if ($.isEmptyObject(data.error)) {
               
//                Toast.fire({
//                type: 'success',
//                title: data.success, 
//                })

//        }else{
          
//       Toast.fire({
//                type: 'error',
//                title: data.error, 
//                })
//            }

//          // End Message  
//    } 
// }) 

// } 

</script>
<script type="text/javascript">

    $(document).ready(function() {
        $(".button-add-to-cart").on("click", function(e) {
            e.preventDefault();
            var product_id=$('#product_id').val();
            const color = $(this).data("color");
            const size = $(this).data("size");
            var quantity = $('#countIncrease').val();
            $.ajax({
                       headers: {
                             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                           },
                       type: "POST",
                       dataType : 'json',
                       data:{ product_id:product_id,size_id:size,color_id:color,quantity:quantity},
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


            
        });

        $(document).click('input[name="size_id"]', function(e) {
            const size_id = $(e.target).val();

            $(".button-add-to-cart").data("size", size_id);
        });
        
        $( 'input[name="color_id"]' ).click(function() {
            const color_id = $(this).val();
            const product_id=$('#product_id').val();
            const route = $(this).data("route");
            const token = $('meta[name="csrf-token"]').attr('content');
            let sizeCode='';

            $(".button-add-to-cart").data("color", color_id);
            const formData = new FormData();
            formData.append("_token", token);
            formData.append("color_id", color_id);
            formData.append("product_id", product_id);

        $.ajax({
                type: "GET",
                dataType: 'json',
                data: formData,
                processData: false,
                contentType: false,
                url: route,
                success:function(response){
                        $.each(response.data , function(i, size){
			                sizeCode+=`<input data-image="" type="radio"class="size" id="size-${size.id}" name="size_id" value="${size.id}" selected>
                                    <label for="size-${size.id}">
                                      <span>${size.size.name_size}</span>
                                    </label>`;

                         });
             $("#size").html(sizeCode);
                   }
               })
            });
        });
        
</script>

