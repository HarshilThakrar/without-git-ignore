@extends('backend.master')

@section('mainContent')
    @include("backend.partials.alertMessage")
    {!! generateBreadcrumb() !!}
    <section class="admin-visitor-area up_st_admin_visitor">
        <div class="container-fluid p-0">
            <div class="row">
                <div class="col-xl-12">
                    <div class="white-box">
                        <div class="box_header common_table_header">
                            <div class="main-title d-flex flex-wrap mb-0">
                                <h3 class="mb-0">{{__('Edit Service') }}</h3>
                            </div>
                        </div>
                        <form action="{{ route('admin.services.update', $service->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="primary_input mb-15">
                                        <label class="primary_input_label" for="">{{__('common.Title')}} <span class="text-danger">*</span></label>
                                        <input class="primary_input_field" name="title" type="text" placeholder="{{__('common.Title')}}" value="{{old('title', $service->title)}}" required>
                                        @error('title')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="primary_input mb-15">
                                        <label class="primary_input_label" for="">{{__('common.Price')}}</label>
                                        <input class="primary_input_field" name="price" type="number" step="0.01" placeholder="{{__('common.Price')}}" value="{{old('price', $service->price)}}">
                                        @error('price')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="primary_input mb-15">
                                        <label class="primary_input_label" for="">{{__('common.Duration')}}</label>
                                        <input class="primary_input_field" name="duration" type="text" placeholder="{{__('common.Duration')}}" value="{{old('duration', $service->duration)}}">
                                        @error('duration')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="primary_input mb-15">
                                        <label class="primary_input_label" for="">{{__('common.Icon')}}</label>
                                        <input class="primary_input_field" name="icon" type="text" placeholder="fas fa-cog" value="{{old('icon', $service->icon)}}">
                                        @error('icon')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="primary_input mb-15">
                                        <label class="primary_input_label" for="">{{__('common.Sort Order')}}</label>
                                        <input class="primary_input_field" name="sort_order" type="number" placeholder="0" value="{{old('sort_order', $service->sort_order)}}">
                                        @error('sort_order')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-15">
                                        <x-upload-file
                                            name="image"
                                            type="image"
                                            media_id="{{$service->image_media?->media_id ?? 0}}"
                                            label="{{ __('common.Image') }}"
                                            note="{{__('common.Recommended size')}} (400x300)"
                                        />
                                        @if($service->image)
                                            <div class="mt-2">
                                                <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->title }}" style="width: 100px; height: 100px; object-fit: cover;" class="img-thumbnail">
                                                <p class="text-muted small mt-1">{{__('common.Current Image')}}</p>
                                            </div>
                                        @endif
                                        @error('image')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="primary_input mb-15">
                                        <label class="primary_input_label" for="">{{__('common.Short Description')}}</label>
                                        <textarea class="primary_input_field" name="short_description" placeholder="{{__('common.Short Description')}}">{{old('short_description', $service->short_description)}}</textarea>
                                        @error('short_description')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="primary_input mb-15">
                                        <label class="primary_input_label" for="">{{__('common.Description')}}</label>
                                        <textarea class="primary_input_field" name="description" placeholder="{{__('common.Description')}}">{{old('description', $service->description)}}</textarea>
                                        @error('description')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="primary_input mb-15">
                                        <div class="checkbox_style d-flex align-items-center">
                                            <input type="checkbox" name="is_featured" value="1" {{old('is_featured', $service->is_featured) ? 'checked' : ''}}>
                                            <label for="is_featured">{{__('Featured')}}</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="primary_input mb-15">
                                        <div class="checkbox_style d-flex align-items-center">
                                            <input type="checkbox" name="status" value="1" {{old('status', $service->status) ? 'checked' : ''}}>
                                            <label for="status">{{__('common.Active')}}</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="submit_btn text-center">
                                        <button class="primary-btn semi_large2 fix-gr-bg" type="submit">
                                            <i class="ti-check"></i> {{__('common.Update')}}
                                        </button>
                                        <a href="{{ route('admin.services.index') }}" class="primary-btn semi_large2 fix-gr-bg ml-2">
                                            <i class="ti-close"></i> {{__('common.Cancel')}}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection