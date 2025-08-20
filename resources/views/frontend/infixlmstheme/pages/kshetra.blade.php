@extends('frontend.infixlmstheme.layouts.master')
@section('title', 'SarvaKshetra|Kshetra')

@section('mainContent')
<div class="flex item-center">
@foreach($categories as $category)
    <div class="mt-4 mb-4 ml-6 bg-[#F1F6F7] rounded-2xl max-w-xs w-full pt-4 px-4 pb-2">
        <div class="flex items-center">
            <div class="bg-white rounded-xl w-14 h-14 flex items-center justify-center mb-4">
                <img alt="Icon of a person silhouette in dark teal color on white rounded square background" class="w-10 h-10" height="40" src="{{ asset($category->image ?? 'default.jpg') }}" width="40"/>
            </div>
            <h2 class="text-[#111827] text-xl font-semibold leading-tight mb-4 ml-2">
                {{ json_decode($category->name)->en ?? 'No Name' }}
            </h2>
        </div>
        <div class="flex items-baseline mb-6 description">
            <p class="text-[#111827] mr-2 line-clamp-4">
                {{ json_decode($category->description)->en ?? '' }}
            </p>
        </div>
    </div>
@endforeach
</div>
@endsection


@push('styles')
<style>
.custom-card {
    background-color: #f9f9f9;
    transition: all 0.3s ease;
    border: 1px solid #ddd;
    height: 100%;
}

.custom-card:hover {
    background-color: #e0f7fa;
    transform: translateY(-5px);
    box-shadow: 0 8px 16px rgba(0,0,0,0.15);
}

.image-container {
    width: 60px;
    height: 60px;
    overflow: hidden;
    border-radius: 10px;
    flex-shrink: 0;
}

.image-container img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s ease;
    transform-origin: center;
}

.custom-card:hover .image-container img {
    transform: rotate(360deg);
}
.line-clamp-4 {
    display: -webkit-box;
    -webkit-line-clamp: 4;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
}




/* Mobile Phones (up to 480px) */
@media only screen and (max-width: 480px) {
    .custom-card {
        max-width: 100%;
        padding: 0.75rem;
    }
    .image-container {
        width: 50px;
        height: 50px;
        border-radius: 8px;
    }
    .image-container img {
        /* smaller image */
    }
    h2 {
        font-size: 1.1rem;
    }
    .line-clamp-4 {
        -webkit-line-clamp: 3; /* thoda kam lines mobile pe */
    }
}

/* Small Tablets (481px to 767px) */
@media only screen and (min-width: 481px) and (max-width: 767px) {
    .custom-card {
        max-width: 90%;
        padding: 1rem;
    }
    .image-container {
        width: 55px;
        height: 55px;
    }
    h2 {
        font-size: 1.2rem;
    }
}

/* Tablets and Small Laptops (768px to 1024px) */
@media only screen and (min-width: 768px) and (max-width: 1024px) {
    .custom-card {
        max-width: 45%;
        padding: 1.25rem;
    }
    .image-container {
        width: 60px;
        height: 60px;
    }
    h2 {
        font-size: 1.3rem;
    }
}

/* Large Laptops and Desktops (1025px and above) */
@media only screen and (min-width: 1025px) {
    .custom-card {
        max-width: 350px;
        padding: 1.5rem;
    }
    .image-container {
        width: 70px;
        height: 70px;
    }
    h2 {
        font-size: 1.5rem;
    }
}
</style>
@endpush

