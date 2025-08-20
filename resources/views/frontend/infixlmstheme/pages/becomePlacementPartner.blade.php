@extends(theme('layouts.master'))

@section('title')
    {{ Settings('site_title') ? Settings('site_title') : 'Sarvakshetra' }} | {{ __('frontendmanage.Become Placement Partner') }}
@endsection

@section('css')
@endsection

@section('js')
    <script src="{{ asset('frontend/infixlmstheme/js/become_placement_partner.js') }}"></script>

    @if ($errors->any())
        <script>
            $('#PlacementPartner').modal('show');
        </script>

        @foreach ($errors->all() as $error)
            {{ \Brian2694\Toastr\Facades\Toastr::error($error) }}
        @endforeach
    @endif
@endsection

@section('mainContent')
    <x-breadcrumb :banner="$frontendContent->become_placement_partner_banner"
                  :title="trans('frontend.Join Us as a Placement Partner')"
                  :subTitle="trans('frontend.Become Placement Partner')"/>

    <x-become-placement-partner-page-join :becomePlacementPartner="$becomePlacementPartner"/>
    <x-become-placement-partner-page-join-top :becomePlacementPartner="$becomePlacementPartner"/>
    <x-become-placement-partner-page-process :becomePlacementPartner="$becomePlacementPartner"/>
    <x-become-placement-partner-page-join-bottom :becomePlacementPartner="$becomePlacementPartner"/>
@endsection
