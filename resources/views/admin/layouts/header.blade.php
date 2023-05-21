<header id="header">
    <div class="container">
        <div class="hd-left">
            <div class="logo-site">
                <a href="{{ route('home')}}">
                    <h4>{{ @$setting->title }}</h4>
                </a>
            </div>
            <div class="deliver-hd">
                <i class="fa-solid fa-location-dot"></i>
                <a href="">
                    <span>@lang('website.Deliver to')</span>
                   {{ @$setting->country }}
                </a>
            </div>
            <div class="lang-site">
                <a href="{{ route('home')}}" class="page-scroll">
                    <i class="fa-solid fa-globe"></i>
                    
                </a>
            </div>
        </div>
        <div class="search-hd">
            <form  action="{{ route('search') }}"  class="form-search">
                @csrf
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" class="form-control" name="name" placeholder="Search Here" />
            </form>
        </div>
        <ul class="main_menu clearfix">
            <li class="lang-site">
                <a href="{{App::isLocale('en') ? LaravelLocalization::getLocalizedURL('ar') : LaravelLocalization::getNonLocalizedURL('en/en/home')}}" class="page-scroll">{{App::isLocale('en') ? 'العربية' : 'الانجليزية'}}
                    <i class="fa-solid fa-globe"></i>
                </a>
            </li>

               
           @if(!Auth::id()){
            <li>
                <a class="page-scroll" href="{{ route('showSign')}}">
                    <i class="fa-regular fa-user"></i>
                    @lang('website.Login / Sign Up')
                </a>
            </li>
        }
        @endif
            <li>
                <a class="page-scroll" href="{{ route('mycart') }}">
                    <i class="fa-solid fa-cart-shopping"></i>
                    @lang('website.Cart')
                </a>
            </li>
        </ul>
        <div class="opt-mobail">
            <ul>
                <li class="hamburger">
                    <i class="fa-solid fa-bars"></i>
                    <p>More</p>
                </li>
                <li class="user">
                    <i class="fa-solid fa-user"></i>
                    <p>Login</p>
                </li>
                <li class="cart">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <p>Cart</p>
                </li>
                <li class="order">
                    <i class="fa-solid fa-clipboard-list"></i>
                    <p>Order</p>
                </li>
                <li class="home active">
                    <i class="fa-solid fa-house"></i>
                    <p>Home</p>
                </li>
            </ul>
        </div>
    </div>
</header>