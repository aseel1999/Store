<!DOCTYPE html>
<html lang="en" dir="ltr">

@include('admin.layouts.head')

<body>

    <div class="main-wrapper">
        @include('admin.layouts.header')
        <!--header-->

        <section class="section_home">
            <div class="owl-carousel" id="slide-home">
                <div class="item" style="background: url({{ @$setting->slider_1 }})"></div>
               
            </div>
        </section>
        
        <!--section_home-->

        <section class="section_categories">
            <div class="container">
                <div class="owl-carousel" id="categoris-slider">
                    @foreach($categories as $category)
                    <div class="item">
                        <div class="item_categoris">
                            <a href="#" data-category-id="{{ $category->id }}" id="category-{{ $category->id }}">
                                <figure><img src="{{ $category->image }}" alt=""></figure>
                                <p>{{ $category->name }}</p>
                            </a>
                        </div>
                       
                    </div>
                    @endforeach
                </div>
            </div>
        </section>
        <!--section_categories-->

        <section class="section_products">
            <div class="container">
                <div class="sec_head wow fadeInUp">
                    <h2>{{__('website.Latest Products')}}</h2>
                    <p>{{ @$setting->description_product }}.</p>
                </div>
                <div class="row-products">
                    
                </div>
                <div class="view-all">
                    <a href=""><i class="fa-solid fa-spinner"></i></a>
                </div>
            </div>
        </section>
        <!--section_products-->

        @include('admin.layouts.footer')
        <!--footer-->

    </div>
    <!--main-wrapper-->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="{{ url('web/js/bootstrap.min.js') }}"></script>
    <script src="{{ url('web/js/bootstrap.min.js') }}"></script>
    <script src="{{ url('web/js/all.min.js') }}"></script>
    <script src="{{ url('web/js/owl.carousel.min.js') }}"></script>
    <script src="{{ url('web/js/wow.js') }}"></script>
    <script src="{{ url('web/js/jquery.easing.min.js') }}"></script>
    <script src="{{ url('web/js/script.js') }}"></script>
    <script>
        new WOW().init();
    </script>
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
              
               // console.log(data)
        
               // Start Message 
        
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
        <script>
    $(document).ready(function() {
        $('.item').click(function() {
             
           //function products(){
            var token = $('meta[name="csrf-token"]').attr('content');
            var id = $(this).find('a').data('category-id');
            
            let product_html='';

              $.ajax({
                type: "GET",
                 dataType : 'json',
                  data:{   
                    _token: token,
                    id:id
                    },
                  url: "/category/products/"+id,
                  success:function(response){
                        $('.row-products').empty();
                        $.each(response.products , function(i, product){

                            product_html+=`<div class="col-lg-4 col-6">
                                    <div class="item-prod wow fadeInUp">
                                       <figure><img src="${product.image}" alt="Image Product"></figure>
                                            <div class="txt-prod">
                                             <h5 >${product.name}</h5>
                                              ${product.brand
        ? `<p>${product.brand.brand_name}</p>`
        : ''
    }

                                               <ul>${product.has_offer
                                                  ? `<li><strong>${product.offer_price}KWD </strong></li>
                                                  <li><del>${product.price}KWD </del></li>`
                                                  :`<li><strong>${product.price}KWD</strong></li>`
                                                   }
                                               </ul>
                                              <a  type="submit" class="btn-site"onclick="AddCart(${product.id},1 )" id=${product.id} data-quantity='1' ><span>Add to Cart</span></a>
                                             </div>
                                     </div>
                    </div> `;
                  

                         });
                         $(".row-products").html(product_html);
                         $(".view-all a").attr("href", "/category/all-products/" + id)
               
           } 
        }) 
        
        //} 
    });
});
        </script>
        

        

    

</body>

</html>