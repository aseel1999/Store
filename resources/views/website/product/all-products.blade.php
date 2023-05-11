
@extends('layout.siteLayout')
@section('content')
<section class="section_products">
    <div class="container">
        <div class="sec_head wow fadeInUp">
            <h2>Latest Products</h2>
            <p>Lorem Ipsum Is Simply Dummy Text Of The Printing.</p>
        </div>
        <div class="row">
             @foreach($products as $product)
            <div class="col-lg-4 col-6">
                <div class="item-prod wow fadeInUp">
                    <figure><img src="{{ $product->image }}" alt="Image Product"></figure>
                    <div class="txt-prod">
                        
                        <h5 >{{ $product->name }}</h5>
                        <p>{{ @$product->brand->brand_name}}</p>
                        <ul>@if($product->has_offer)
                            <li><strong>{{$product->offer_price}}KWD </strong></li>
                            <li><del>{{ $product->price }}KWD</del></li>
                            @endif
                        </ul>
                        <a  type="submit" class="btn-site"onclick="AddCart({{ $product->id}},1 )" id={{ $product->id}} data-quantity='1' ><span>Add to Cart</span></a>
                    </div>
                </div>
            </div>
            @endforeach 
        </div>
        
    </div>
</section>

@endsection


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>

