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
                                <h3 class="mb-0">{{__('common.Service Details') }}</h3>
                                <div class="ml-auto">
                                    @if (permissionCheck('admin.services.edit'))
                                        <a href="{{ route('admin.services.edit', $service->id) }}" class="primary-btn semi_large2 fix-gr-bg">
                                            <i class="ti-pencil"></i> {{__('common.Edit')}}
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.services.index') }}" class="primary-btn semi_large2 fix-gr-bg ml-2">
                                        <i class="ti-arrow-left"></i> {{__('common.Back to List')}}
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-8">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="primary_input mb-15">
                                            <label class="primary_input_label">{{__('common.Title')}}</label>
                                            <div class="form-control">{{ $service->title }}</div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="primary_input mb-15">
                                            <label class="primary_input_label">{{__('common.Price')}}</label>
                                            <div class="form-control">
                                                @if($service->price)
                                                    {{ getPriceFormat($service->price) }}
                                                @else
                                                    <span class="text-muted">{{ __('common.Free') }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="primary_input mb-15">
                                            <label class="primary_input_label">{{__('common.Duration')}}</label>
                                            <div class="form-control">{{ $service->duration ?? '-' }}</div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="primary_input mb-15">
                                            <label class="primary_input_label">{{__('common.Sort Order')}}</label>
                                            <div class="form-control">{{ $service->sort_order }}</div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="primary_input mb-15">
                                            <label class="primary_input_label">{{__('common.Featured')}}</label>
                                            <div class="form-control">
                                                <span class="badge {{ $service->is_featured ? 'badge-success' : 'badge-secondary' }}">
                                                    {{ $service->is_featured ? __('common.Yes') : __('common.No') }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="primary_input mb-15">
                                            <label class="primary_input_label">{{__('common.Status')}}</label>
                                            <div class="form-control">
                                                <span class="badge {{ $service->status ? 'badge-success' : 'badge-danger' }}">
                                                    {{ $service->status ? __('common.Active') : __('common.Inactive') }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="primary_input mb-15">
                                            <label class="primary_input_label">{{__('common.Short Description')}}</label>
                                            <div class="form-control">{{ $service->short_description ?? '-' }}</div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="primary_input mb-15">
                                            <label class="primary_input_label">{{__('common.Description')}}</label>
                                            <div class="form-control" style="min-height: 100px;">{{ $service->description ?? '-' }}</div>
                                        </div>
                                    </div>
                                    @if($service->icon)
                                    <div class="col-lg-12">
                                        <div class="primary_input mb-15">
                                            <label class="primary_input_label">{{__('common.Icon')}}</label>
                                            <div class="form-control">
                                                <i class="{{ $service->icon }}"></i> {{ $service->icon }}
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="primary_input mb-15">
                                    <label class="primary_input_label">{{__('common.Image')}}</label>
                                    @if($service->image)
                                        <div class="text-center">
                                            <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->title }}" class="img-fluid" style="max-width: 100%; height: auto;">
                                        </div>
                                    @else
                                        <div class="text-center text-muted">
                                            <i class="fa fa-image fa-3x"></i>
                                            <p>{{__('common.No Image')}}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection