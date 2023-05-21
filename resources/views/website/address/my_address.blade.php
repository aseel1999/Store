@extends('layout.siteLayout')
@section('content')
<section class="address_page stage_padding">
    <div class="container">
        <div class="row">
            <aside class="col-lg-4">
                <div class="aside-account wow fadeInUp">
                    <div class="txt-aside-account">
                        <h5>@lang('website.Full Name')</h5>
                        <p>{{ Auth::user()->user_name }}</p>
                        <p>{{ Auth::user()->email }}</p>
                    </div>
                    <ul class="menu-profile">
                        <li><a href="{{ route('myorders') }}">{{__('website.My Orders')}}</a></li>
                        <li class="active"><a href="{{ route('addresses') }}">{{__('website.Addresses')}}</a></li>
                        <li><a href="{{ route('users.edit',Auth::id()) }}">{{__('website.Edit Account')}}</a></li>
                        <li><a href="{{ route('users.changeMyPassword') }}">{{__('website.Change Password')}}</a></li>
                        <li><a href="{{ route('user.logout') }}">{{__('website.Logout')}}</a></li>
                    </ul>
                </div>
            </aside>
            <div class="col-lg-8">
                <div class="head-acco wow fadeInUp">
                    <h4>@lang('website.My Address')</h4>
                    <a class="btn-site btnSt" data-bs-toggle="modal" data-bs-target="#modalAdderss"><span>{{__('website.NEW Address')}}</span></a>
                </div>
                <div class="cont-address wow fadeInUp">
                    <div class="row">
                       
                        <div class="col-lg-6">
                             @foreach($addresses as $address)
                            <div class="item-addres wow fadeInUp" id="address-{{$address->id}}">
                                <h6>{{ $address->address_name }}</h6>
                                <p>{{ $address->country->country_name }}</p>
                                <p>{{ $address->city->city_name }}</p>
                                <p>{{ $address->building }}</p>
                                <ul>
                                    
                                    <li>     <a class=" btnSt" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $address->id }}"><i class="fa-solid fa-pen"></i></a>
                                    </li>
                                    <li>     <a class="btnSt" data-bs-toggle="modal" data-bs-target="#modalDelete{{ $address->id }}"><i class="fa-solid fa-trash-can"></i></a>
                                    </li>
                                    
                                </ul>
                            </div>
                           
                            @endforeach

                        </div>
                      
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

    
@foreach($addresses as $address)
    
@include('website.address.edit')
@include('website.address.delete')


@endforeach

@endsection    

