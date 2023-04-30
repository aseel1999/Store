@extends('layout.siteLayout')
@section('content')
<section class="order_page stage_padding">
    <div class="container">
        <div class="row">
            <aside class="col-lg-4">
                <div class="aside-account wow fadeInUp">
                    <div class="txt-aside-account">
                        <h5>@lang('website.FullName')</h5>
                        @if(Auth::id()){
                        <p>{{ Auth::user() ->user_name}}</p>
                        <p>{{ Auth::user()->email}}</p>
                        }
                        @else
                            <p>{{ @$order->user_name}}</p>
                            <p>{{ @$orde->user_email}}</p>
                        
                        @endif
                    </div>
                    @if(Auth::id())
                    <ul class="menu-profile">
                        <li class="active"><a href="{{ route('myorders') }}">My Orders</a></li>
                        <li><a href="{{(url(app()->getLocale().'/addresses'))}} ">Address</a></li>
                        <li><a href="{{ route('users.edit',Auth::id()) }}">Edit Account</a></li>
                        <li ><a href="{{ route('users.update_password') }}">Change Password</a></li>
                        <li><a href="index.html">Logout</a></li>
                    </ul>
                    @endif
                </div>
            </aside>
            <div class="col-lg-8">
                <div class="head-acco wow fadeInUp">
                    <h4>My Orders</h4>
                </div>
                <div class="table-responsive-lg table-order wow fadeInUp">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Order ID</th>
                            {{--  ؟حساب عدد العناصر الموجود في الطلب    <th>Items</th> --}}
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                            <tr>
                                <td>{{ $order->order_date }}</td>
                                <td>{{ $order->num_order }}</td>
                                <td class="text-center">{{ $order->items }}</td>
                                <td>{{ $order->total }}</td>
                                <td>
                                    <div class="status-order">
                                        <p>{{ $order->status }}</p>
                                        <a href="{{ route('orderdetails',$order->id) }}" class="btn-site"><span>View</span></a>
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