
@extends('layout.siteLayout')   
        @section('content')
        <section class="change_password_page stage_padding">
            <div class="container">
                <div class="row">
                    <aside class="col-lg-4">
                        <div class="aside-account wow fadeInUp">
                            <div class="txt-aside-account">
                                <h5>@lang('website.FullName')</h5>
                                {{-- @if
                                <p>{{ Auth::user() ->user_name}}</p>
                                <p>{{ Auth::user()->email}}</p> --}}
                            </div>
                            <ul class="menu-profile">
                                <li><a href="my-order.html">My Orders</a></li>
                                @if(Auth::id())
                                <li><a href="{{(url(app()->getLocale().'/addresses'))}} ">Address</a></li>
                                <li><a href="{{ route('users.edit',Auth::id()) }}">Edit Account</a></li>
                                <li class="active"><a href="{{ route('users.update_password') }}">Change Password</a></li>
                                <li><a href="index.html">Logout</a></li>
                                @endif
                            </ul>
                        </div>
                    </aside>
                    <div class="col-lg-8">
                        <div class="head-acco wow fadeInUp">
                            <h4>Change Password</h4>
                        </div>
                        <form class="form-edit form-st wow fadeInUp"action="{{url(app()->getLocale().'/updateUserPassword')}}"method="post" role="form" id="submitForm" >
                            @csrf
                            <input type="hidden" name="token" value="{{ $token }}">
  
                          <div class="form-group row">
                              <label for="email_address" class="col-md-4 col-form-label text-md-right">E-Mail Address</label>
                              <div class="col-md-6">
                                  <input type="text" id="email_address" class="form-control" name="email" required autofocus>
                                  @if ($errors->has('email'))
                                      <span class="text-danger">{{ $errors->first('email') }}</span>
                                  @endif
                              </div>
                          </div>
                          
                            <div class="form-group">
                                <label>Old Password*</label>
                                <input type="password" name="password"
												class="form-control @error('password') is-invalid @enderror"  id="current_password" placeholder="Old Password" />

												@error('password') 
                                                  <span class="text-danger">{{ $message }}</span>
												@enderror
                            </div>
                            <div class="form-group">
                                <label>New Password*</label>
                                <input type="password" name="new_password"
                                class="form-control @error('new_password') is-invalid @enderror"  id="new_password" placeholder="New Password" />

                                @error('new_password') 
                                  <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label>Confirm New Password*</label>
                                <input type="password" name="new_password"
                                class="form-control "  id="new_password_confirmation" placeholder="Confirm New Password" />
                            </div> 
                            <div class="form-group">
                                <button  id="submitButton"class="btn-site"><span>Update</span></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
                   
   @endsection
   
   @section('js')



@endsection