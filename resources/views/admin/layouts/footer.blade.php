<footer id="footer">
    <div class="top-footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <div class="cont-ft wow fadeInUp">
                        <figure class="logo-ft wow fadeInUp">
                            <img src="{{ @$setting->app_logo }}" alt="Logo" class="img-fluid">
                        </figure>
                        <ul class="social-media">
                            <li><a href="https://www.facebook.com/" target="_blank"><i class="fa-brands fa-facebook-f"></i></a></li>
                            <li><a href=""target="_blank"><i class="fa-brands fa-twitter"></i></a></li>
                            <li><a href=""target="_blank"><i class="fa-brands fa-instagram"></i></a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="menu-ft">
                        <h5>Useful Links</h5>
                        <ul class="li-ft wow fadeInUp">
                            <li><a href="{{ route('about') }}">About Us</a></li>
                            <li><a href="{{ route('contact') }}">Contact Us</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="menu-ft">
                        <h5>Terms</h5>
                        <ul class="li-ft wow fadeInUp">
                            <li><a href="{{ route('terms') }}">Terms and Conditions</a></li>
                            <li><a href="{{ route('privacy') }}">Privacy Policy</a></li>
                            <li><a href="{{route('policy')  }}">Return Policy</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="menu-ft">
                        <h5>Contact</h5>
                        <ul class="list-contact wow fadeInUp">
                            <li><p>{{ @$setting->address }}</p></li>
                            <li>
                                <a href="mailto:info@collabekw.com">
                                    {{ @$setting->info_email }}
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="bottom-ft">
        <div class="container">
            <div class="cont-bt">
                <p class="copyRight wow fadeInUp">Copyright © 2023 CollabKW - All Rights Reserved</p>
                <p>Powered By <a href="https://hexacit.com/">HexaCIT</a></p>
            </div>
            
        </div>
    </div>
</footer>