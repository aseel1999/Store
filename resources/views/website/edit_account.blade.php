@extends('layout.siteLayout')
@section('content')
<section class="edit_account_page stage_padding">
    <div class="container">
        <div class="row">
            <aside class="col-lg-4">
                <div class="aside-account wow fadeInUp">
                    <div class="txt-aside-account">
                        <h5>{{__('website.Full Name')}}</h5>
                        <p>{{ $user->user_name }}</p>
                        <p>{{ $user->email }}</p>
                    </div>
                    <ul class="menu-profile">
                        <li><a href="{{ route('myorders') }}">{{__('website.My Orders')}}</a></li>
                        <li><a href="{{(url(app()->getLocale().'/addresses'))}} ">{{__('website.Addresses')}}</a></li>
                        <li class="active"><a href="{{ route('users.edit',Auth::id()) }}">{{__('website.Edit Account')}}</a></li>
                        <li><a href="{{ route('users.changeMyPassword') }}">{{__('website.Change Password')}}</a></li>
                        <li><a href="{{ route('user.logout')  }}">{{__('website.Logout')}}</a></li>
                    </ul>
                </div>
            </aside>
        <div class="col-lg-8">
          <div class="head-acco wow fadeInUp">
             <h4>{{__('website.Edit Account')}}</h4>
           </div>
              <form id="submitForm" class="form-edit form-st wow fadeInUp"method="post" role="form" enctype="multipart/form-data">
        {{ csrf_field() }}
        {{ method_field('PATCH')}}
        <div class="form-group">
            <label>{{__('website.Full Name')}}*</label>
            <input type="text" class="form-control" name="user_name" value="{{old('user_name',$user->user_name) }}"required/>
        </div>
        <div class="form-group">
            <label>{{__('website.Email')}}*</label>
            <input type="email" class="form-control" name="email"value="{{old('email',$user->email) }}"required/>
        </div>
        <div class="form-group">
            <label>{{__('website.Mobail Number')}}*</label>
            <div class="d-flex ds-mobail">
                <input
                onkeyup="if (/\D/g.test(this.value)) this.value = this.value.replace(/\D/g,'')"

                type="text" class="form-control form-control-solid" name="mobile"
                value="{{old('mobile',$user->mobile) }}" required/>
            </div>
        </div>
        <div class="form-group">
            <button id="submitButton" class="btn-site" ><span>{{__('website.Update')}}</span></button>
        </div>
      </form>
    </div>
         </div>
       </div>
</section>
        
@endsection
@section('js')
<script>
    $('#submitButton').click(function(e){
    e.preventDefault(); 
    $.ajax({
        url: '{{(url(app()->getLocale().'/users/account/edit/'.$user->id))}}',
        data: $("#submitForm").serialize(),
        type: "POST",
        headers: {
            'X-CSRF-Token': '{{ csrf_token() }}',
        },
        success: function(data){
            alert("okay");

        }, 
        error: function(){
              alert("failure From php side!!! ");
         }

        }); 

        });
    
</script>


@endsection
        
    <!--main-wrapper-->
    
