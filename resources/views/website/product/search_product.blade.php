@extends('layout.siteLayout')
@section('content')
<section class="product_details_page stage_padding">
    <div class="container">
        <div class="row">
			@foreach($products as $product)
            <div class="col-lg-6">
                          <div class="item-ds-news">
                            <figure><img src="{{ @$product->image }}" alt="" width="100" height="100"/></figure>
                                <div class="txt-ds-news">
                                  <h6><a href="{{ route('product.details',$product->id) }}">{{ $product->description }}</a></h6>
                                   <h6> {{@$product->price}}KWD.</h6>
                                </div>
                          </div>
			</div>
			@endforeach
		</div>
	</div>
</section>
@endsection