@extends(theme('layouts.master'))

@section('title')
    {{ Settings('site_title') ? Settings('site_title') : 'Infix LMS' }} | {{ __('Our Services') }}
@endsection

@section('mainContent')
    {{-- Breadcrumb Section --}}
    <x-breadcrumb 
        :banner="$frontendContent->our_services_page_banner ?? ''"
        title="From knowledge to career."
    />

    {{-- Services Section --}}
    <div class="container my-5">
        <div class="row">
            @foreach($services as $service)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="{{ asset($service->image) }}" class="card-img-top" alt="{{ $service->title }}">
                        <div class="card-body">
                            <h5 class="card-title">{{ $service->title }}</h5>
                            <p class="card-text">{{ $service->description }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
