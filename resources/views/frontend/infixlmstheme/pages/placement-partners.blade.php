@extends(theme('layouts.master'))
@section('title')
    {{ Settings('site_title') ? Settings('site_title') : 'Infix LMS' }} | {{ __('frontend.placement_partners') }}
@endsection
@section('css')
    <style>
    </style>
@endsection
@section('js')
    <script>
        var SITEURL = "{{ route('placement.partners') }}";
        var page = 1;
        load_more(page);
        $(window).scroll(function () {
            if ($(window).scrollTop() + $(window).height() >= $(document).height() - 600) {
                page++;
                load_more(page);
            }
        });

        function load_more(page) {
            $.ajax({
                url: SITEURL + "?page=" + page,
                type: "get",
                datatype: "html",
                beforeSend: function () {
                    $('.ajax-loading').show();
                }
            })
            .done(function (data) {
                if (data.length == 0) {
                    $('.ajax-loading').html("");
                    return;
                }
                $('.ajax-loading').hide();
                $("#results").append(data);
            })
            .fail(function () {
                console.log('No response from server');
            });
        }
    </script>
@endsection

@section('mainContent')

    <x-breadcrumb :banner="$frontendContent->placement_partners_page_banner"
                  :title="trans('frontend.Start your education Career with us')"
                  :subTitle="$frontendCtrans('frontend.placement_partners')"/>

    <div id="results">
      {{-- Initial placement partners list here or empty --}}
    </div>
    <div class="ajax-loading" style="display:none;">Loading...</div>

@endsection
