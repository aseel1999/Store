@extends('layout.adminLayout')
@section('title') {{ucwords(__('cp.offers'))}}
@endsection
@section('css')

    <style>
        a:link {
            text-decoration: none;
        }
    </style>

@endsection
@section('content')


    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Subheader-->
        <div class="subheader py-2 py-lg-4 subheader-solid" id="kt_subheader">
            <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
                <!--begin::Info-->
                <div class="d-flex align-items-center flex-wrap mr-1">
                    <div class="d-flex align-items-baseline mr-5">
                        <h3>{{__('cp.add_offer')}}</h3>
                    </div>
                </div>
                <!--end::Info-->
                <!--begin::Toolbar-->
                <div class="d-flex align-items-center">
                    <a href="{{url(getLocal().'/admin/product_offers')}}" class="btn btn-secondary  mr-2">{{__('cp.cancel')}}</a>
                    <button id="submitButtonNow" class="btn btn-success ">{{__('cp.save')}}</button>
                </div>
                <!--end::Toolbar-->
            </div>
        </div>
        <!--end::Subheader-->
        <!--begin::Entry-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container">
                <!--begin::Card-->
                <div class="card card-custom gutter-b example example-compact">
                    <form method="post" action="{{url(app()->getLocale().'/admin/product_offers')}}"
                          enctype="multipart/form-data" class="form-horizontal" role="form" id="form">
                        {{ csrf_field() }}

                        <div class="card-header">
                            <h3 class="card-title">{{__('cp.main_info')}}</h3>
                        </div>


                        <div class="row col-sm-12">
                            <div class="card-body">

                                <div class="row">
                                 
                                        <label class="form-group">{{__('cp.product')}}</label>
                                        <div class="col-lg-4 col-md-9 col-sm-12">
                                            <div class="dropdown bootstrap-select form-control dropup" >
                                                <select class="form-control selectpicker" data-size="7" name="product_id" id="product_id" required 
                                                    title="Choose one of the following..." tabindex="null" data-live-search="true">
                                                    {{-- <option  value="-1">Select Category</option> --}}
                                                    @foreach ($products as $product)
                                                    <option value="{{$product->id}}" data-id="{{$product->id}}">{{$product->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <span class="form-text text-muted">{{__('cp.Please select product')}}</span>
                                        </div>
                          {{--           </div> --}}
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>{{__('cp.discount')}}</label>
                                            <input type="number" class="form-control form-control-solid" name="discount"
                                                   value="{{old('discount')}}" required step="0.01" min="0" max="100"/>
                                        </div>
                                    </div>

                                   
                                </div>



                                <div class="form-group row mt-4">
                                    <label class="col-3 col-form-label">{{__('cp.start_date')}}:</label>
                                    <div class="col-9">
                                        <input type="date" class="form-control" name="start_date" 
                                            placeholder="{{__('cp.start_date')}}"  required/>
                                        <span class="form-text text-muted">{{__('cp.please_enter')}} {{__('cp.start_date')}}</span>
                                    </div>
                                </div>
                                <div class="form-group row mt-4">
                                    <label class="col-3 col-form-label">{{__('cp.end_date')}}:</label>
                                    <div class="col-9">
                                        <input type="date" class="form-control" name="end_date" 
                                            placeholder="{{__('cp.end_date')}}" />
                                        <span class="form-text text-muted">{{__('cp.please_enter')}} {{__('cp.end_date')}}</span>
                                    </div>
                                </div>


                              
                 
            

                            </div>

                            
                        </div>

                        <button type="submit" id="submitFormNow" style="display:none"></button>
                    </form>
                </div>
                <!--end::Card-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Entry-->
    </div>


@endsection
@section('js')
    <script>
        $('#edit_image').on('change', function (e) {
            readURL(this, $('#editImage'));
        });
        $(document).on('click', '#submitButtonNow', function () {
            // $('#submitButton').addClass('spinner spinner-white spinner-left');
            $('#submitFormNow').click();
        });
    </script>


@endsection

@section('script')
<script src="{{asset('assets/js/pages/crud/forms/widgets/bootstrap-select.js')}}"></script>
<script src="{{asset('assets/js/pages/crud/file-upload/image-input.js')}}"></script>

@endsection
