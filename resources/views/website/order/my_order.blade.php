@extends('layout.siteLayout')
@section('content')
<section class="order_page stage_padding">
    <div class="container">
        <div class="row">
            <aside class="col-lg-4">
                <div class="aside-account wow fadeInUp">
                    <div class="txt-aside-account">
                        <h5>@lang('website.FullName')</h5>
                        @if(Auth::id())
                        <p>{{ Auth::user() ->user_name}}</p>
                        <p>{{ Auth::user()->email}}</p>
                       
                        @else
                            <p>{{ @$order->user_name}}</p>
                            <p>{{ @$order->user_email}}</p>

                        
                        @endif
                    </div>
                    
                    <ul class="menu-profile">
                        <li class="active"><a href="{{ route('myorders') }}">@lang('website.My Orders')</a></li>
                        @if(Auth::id())
                        <li><a href="{{(url(app()->getLocale().'/addresses'))}} ">@lang('website.Address')</a></li>
                        <li><a href="{{ route('users.edit',Auth::id()) }}">@lang('website.Edit Account')</a></li>
                        <li ><a href="{{ route('users.changeMyPassword')  }}">@lang('website.Change Password')</a></li>
                        <li><a href="{{ route('user.logout') }}">@lang('website.Logout')</a></li>
                        @endif
                    </ul>
                    
                </div>
            </aside>
            <div class="col-lg-8">
                <div class="head-acco wow fadeInUp">
                    <h4>@lang('website.My Orders')</h4>
                </div>
                <div class="table-responsive-lg table-order wow fadeInUp">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>@lang('website.Date')</th>
                                <th>@lang('website.Order ID')</th>
                                <th>@lang('website.Amount')</th>
                                <th>@lang('website.Status')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                            <tr>
                                <td>{{ $order->order_date }}</td>
                                <td>{{ $order->id }}</td>
                                <td>{{ $order->total }}@lang('website.KWD')</td>
                                <td>
                                    <div class="status-order">
                                        <p>{{ $order->status_text }}</p>
                                        <a href="{{ route('orderdetails',$order->id) }}" class="btn-site"><span>@lang('website.VIEW')</span></a>
                                    </div>
                                </td>
                            </tr>
                            @empty

                            @endforelse
                        </tbody>
                    </table>
                    
                </div>
            </div>
        </div>
    </div>
</section>

@endsection