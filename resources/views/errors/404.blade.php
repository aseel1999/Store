@extends('layout.siteLayout')


@section('content')

<section class="found_page stage_padding">
    <div class="container">
        <div class="cont-not-found">
            <div class="txt-not-found wow fadeInUp">
                <h1>404</h1>
                <strong>@lang('website.Oops! That Page can’t be found.').</strong>
                <p> @lang('website.it seems we can’t find what you’re looking for. Perhaps searching can help.')</p>
                <a href="{{ route('home') }}" class="btn-site"><span>Go Back</span></a>
            </div>
        </div>
    </div>
</section>
@endsection

@section('script')
<script>
    $("#backLink").click(function(event) {
        event.preventDefault();
        history.back(1);
    });
</script>
@endsection

