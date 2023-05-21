@extends('layout.siteLayout')
@section('content')
<section class="order_page stage_padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="data-oder-details">
                    <div>
                        <p>@lang('website.Order Id')</p>
                        <strong>{{ $order->id }}</strong>
                    </div>
                    <div>
                        <p>@lang('website.Order Date')</p>
                        <strong>{{ $order->order_date }}</strong>
                    </div>
                    <div>
                        <p>@lang('website.Status')</p>
                        
                           <strong class="badge badge-pill badge-{{$order->status_badge}}">
                                                 {{$order->status_text}}</strong>

                    </div>
                    <div>
                        <p>@lang('website.Payment Method')</p>
                        <strong class="label font-weight-bold label-lg  label-light-{{$order->payment_method==1?'success':'warning'}} label-inline">{{$order->payment_method==1?__('cp.online'):__('cp.cache_on_pickup')}}
                        </strong>
                    </div>
                </div>
                <div class="cont-summary wow fadeInUp ">
                    <h5>@lang('website.Order Summary')</h5>
                    <div class="pro-det-order">
                        @foreach($orderdetails as $orderdetail)
                        <div class="pro-order wow fadeInUp">
                            <div class="d-flex">
                                <figure><img src="{{ $orderdetail->product->image }}" alt="" /></figure>
                                <div>
                                    <p>@lang('website.Name'):{{ $orderdetail->product->name }} ….</p>
                                    <b>@lang('website.QTY') : {{ $orderdetail->quantity }}</b>
                                </div>
                            </div>
                            <strong><span>@lang('website.Price')</span>{{ $orderdetail->price }}@lang('website.KWD')</strong>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
           
            <div class="col-lg-4">
                
                <div class="cont-address wow fadeInUp ">
                    <h4>@lang('website.Delivery Address')</h4>
                    @if(Auth::id())
                    <strong>{{ @$address->address_name }}</strong>
                    <strong>{{ @$address->building }}</strong>
                    <p>{{  @$address->city->city_name}}</p>
                    @else
                    <strong>{{ @$order->country->country_name }}</strong>
                    <strong>{{ @$order->city->city_name }}</strong>
                    @endif
                </div>
               
                <div class="tot--cart wow fadeInUp">
                    <h5>@lang('website.Payment Details')</h5>
                    <div class="d-flex justify-content-between d-total">
                        <p>@lang('website.Products Total')</p>
                        <p>{{ $products_total }}@lang('website.KWD')</p>
                    </div>
                    <div class="d-flex justify-content-between d-total">
                        <p>@lang('website.Discount')</p>
                        <p>{{ $order->discount }}@lang('website.KWD')</p>
                    </div>
                    <div class="d-flex justify-content-between d-total">
                        <p>@lang('website.Delivery Charges')</p>
                        @if(Auth::id())
                        <p> {{ @$address->city->price }}@lang('website.KWD')</p>
                        @else
                        <p> {{ @$order->city->price }}@lang('website.KWD')</p>
                        @endif
                        
                        
                    </div>
                    <div class="d-flex justify-content-between d-total total-crt">
                        <strong>@lang('website.Total'):</strong>
                        <strong>{{ $order->total }}@lang('website.KWD')</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection