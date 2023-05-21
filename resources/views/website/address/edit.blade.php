<div class="modal fade" id="modalEdit{{ $address->id }}" tabindex="-1" role="dialog" 
aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
          <div class="modal-header">
              <h5 class="modal-title" id="editModalLabel">@lang('website.Edit Address')</h5>
              <button type="button" class="closeModal" data-bs-dismiss="modal" aria-label="Close">
                <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
          <div class="modal-body">
            <form id="modalEdit" class="form-st form-address" action="{{url(app()->getLocale().'/addresses/'.$address->id)}}"method="post">
             {{ csrf_field() }}
            {{ method_field('PATCH')}}
      
                <div class="alert alert-danger print-error-msg" style="display:none">
                    <ul></ul>
                </div>
                
                <div class="col-md-6">
                    <label for="address_name" class="form-label">{{__('cp.address_name')}}*</label>
                    <input type="text" id="address_name" name="address_name"   value="{{old('address_name',$address->address_name)}}"class="form-control" placeholder="Name">
                </div>
                
               
                <div class="col-md-6">
                    <label for="building" class="form-label">{{__('cp.building')}}*</label>
                    <input type="text" id="building" name="building" value="{{old('building',$address->building)}}"class="form-control" placeholder="Building">
                </div>
               
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="country_id" class="form-label">{{__('cp.country')}}</label> 
                        <select class="form-control form-control-solid"
                               id="country_id" name="country_id" required>
                            <option value=""> @lang('cp.select') </option>
                        @foreach($countries as $country)
                                <option value="{{$country->id}}" {{$address->country_id==$country->id ? 'selected':''}}> {{@$country->country_name}} </option>
                            @endforeach    
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="city_id" class="form-label">{{__('cp.city')}}</label> 
                        <select class="form-control form-control-solid"
                                id="city_id"
                                name="city_id" required>
                            <option value=""> @lang('cp.select') </option>
                        @foreach($cities as $city)
                                <option value="{{$city->id}}" {{$address->city_id==$city->id ? 'selected':''}}> {{@$city->city_name}} </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            
              <div class="mb-3">
                  <label for="note" class="form-label">@lang('website.Notes(Optional)')</label>
                  <textarea name="note"  value="{{old('note',$address->note)}}"class="form-control" id="note"  ></textarea>
              </div>
            
                <div class="mb-3 text-center">
                    <button class="btn btn-success btn-submit">@lang('website.Edit Address')</button>
                </div>
        
            </form>
          </div>
        </div>
    </div>
</div>

    