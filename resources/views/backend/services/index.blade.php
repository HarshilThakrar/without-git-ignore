@extends('backend.master')

@push('styles')
<link rel="stylesheet" href="{{asset('css/bootstrap.min.css')}}{{assetVersion()}}">
<script src="{{asset('js/jquery-3.5.1.min.js')}}{{assetVersion()}}" type="application/javascript"></script>
<script src="{{asset('js/bootstrap.bundle.min.js')}}{{assetVersion()}}" type="application/javascript"></script>
<style>
.table-responsive {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}
#lms_table {
    min-width: 800px;
}
.table th, .table td {
    white-space: nowrap;
    vertical-align: middle;
}
.table th:nth-child(3), .table td:nth-child(3) {
    white-space: normal;
    min-width: 200px;
}
.table th:nth-child(4), .table td:nth-child(4) {
    white-space: normal;
    min-width: 150px;
}
.table th:nth-child(7), .table td:nth-child(7) {
    text-align: center;
}
.table th:nth-child(8), .table td:nth-child(8) {
    text-align: center;
}
.table th:nth-child(9), .table td:nth-child(9) {
    text-align: center;
}
</style>
@endpush

@php
    $table_name='services';
@endphp
@section('table')
    {{$table_name}}
@endsection
@section('mainContent')
    @include("backend.partials.alertMessage")
    {!! generateBreadcrumb() !!}
    <section class="admin-visitor-area up_st_admin_visitor">
        <div class="container-fluid p-0">
            <div class="row">
                <div class="col-xl-3">
                    <div class="white-box mb_30  student-details header-menu">
                        <div class="box_header common_table_header">
                            <div class="main-title d-flex mb-0">
                                <h3 class="mb-0">{{__('Add New Service') }}</h3>
                                @if (permissionCheck('admin.services.create'))
                                    <a href="{{route('admin.services.create')}}"
                                       class="primary-btn small fix-gr-bg ml-4 d-flex justify-content-center align-items-center"
                                       style="line-height: 25px;"
                                       title="{{__('common.Add New')}}">+</a>
                                @endif
                            </div>
                        </div>
                        <div class="row pt-0">
                            <div class="col-lg-12">
                                <div class="white_box">
                                    <div class="box_header common_table_header">
                                        <div class="main-title d-flex flex-wrap mb-0">
                                            <h3 class="mb-0">{{__('Quick Add Service') }}</h3>
                                        </div>
                                    </div>
                                    <form action="{{route('admin.services.store')}}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="primary_input mb-15">
                                                    <label class="primary_input_label" for="">{{__('common.Title')}} <span class="text-danger">*</span></label>
                                                    <input class="primary_input_field" name="title" type="text" placeholder="{{__('common.Title')}}" value="{{old('title')}}" required>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="primary_input mb-15">
                                                    <label class="primary_input_label" for="">{{__('common.Short Description')}}</label>
                                                    <textarea class="primary_input_field" name="short_description" placeholder="{{__('common.Short Description')}}">{{old('short_description')}}</textarea>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="primary_input mb-15">
                                                    <label class="primary_input_label" for="">{{__('common.Price')}}</label>
                                                    <input class="primary_input_field" name="price" type="number" step="0.01" placeholder="{{__('common.Price')}}" value="{{old('price')}}">
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="primary_input mb-15">
                                                    <label class="primary_input_label" for="">{{__('common.Duration')}}</label>
                                                    <input class="primary_input_field" name="duration" type="text" placeholder="{{__('common.Duration')}}" value="{{old('duration')}}">
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="primary_input mb-15">
                                                    <label class="primary_input_label" for="">{{__('common.Icon')}}</label>
                                                    <input class="primary_input_field" name="icon" type="text" placeholder="fas fa-cog" value="{{old('icon')}}">
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="mb-15">
                                                    <x-upload-file
                                                        name="image"
                                                        type="image"
                                                        label="{{ __('common.Image') }}"
                                                        note="{{__('common.Recommended size')}} (400x300)"
                                                    />
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="primary_input mb-15">
                                                    <label class="primary_input_label" for="">{{__('common.Description')}}</label>
                                                    <textarea class="primary_input_field" name="description" placeholder="{{__('common.Description')}}">{{old('description')}}</textarea>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="primary_input mb-15">
                                                    <label class="primary_input_label" for="">{{__('Sort Order')}}</label>
                                                    <input class="primary_input_field" name="sort_order" type="number" placeholder="0" value="{{old('sort_order', 0)}}">
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="primary_input mb-15">
                                                    <div class="checkbox_style d-flex align-items-center">
                                                        <input type="checkbox" name="is_featured" value="1" {{old('is_featured') ? 'checked' : ''}}>
                                                        <label for="is_featured">{{__('Featured')}}</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="primary_input mb-15">
                                                    <div class="checkbox_style d-flex align-items-center">
                                                        <input type="checkbox" name="status" value="1" {{old('status', true) ? 'checked' : ''}}>
                                                        <label for="status">{{__('common.Active')}}</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="submit_btn text-center">
                                                    <button class="primary-btn semi_large2 fix-gr-bg" type="submit">
                                                        <i class="ti-check"></i> {{__('common.Save')}}
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-9">
                    <div class="white-box">
                        <div class="box_header common_table_header">
                            <div class="main-title d-flex flex-wrap mb-0">
                                <h3 class="mb-0" id="page_title">{{__('Services List')}}</h3>
                            </div>
                        </div>
                        <div class="  QA_section QA_section_heading_custom check_box_table">
                            <div class="QA_table ">
                                <!-- table-responsive -->
                                <div class="table-responsive">
                                    <table id="lms_table" class="table table-data">
                                        <thead>
                                        <tr>
                                            <th scope="col">{{ __('common.SL') }}</th>
                                            <th scope="col">{{ __('common.Image') }}</th>
                                            <th scope="col">{{ __('common.Title') }}</th>
                                            <th scope="col">{{ __('common.Short Description') }}</th>
                                            <th scope="col">{{ __('common.Price') }}</th>
                                            <th scope="col">{{ __('common.Duration') }}</th>
                                            <th scope="col">{{ __('Featured') }}</th>
                                            <th scope="col">{{ __('common.Status') }}</th>
                                            <th scope="col">{{ __('Sort Order') }}</th>
                                            <th scope="col">{{ __('common.Action') }}</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($services as $key => $service)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td>
                                                    @if($service->image)
                                                        <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->title }}" class="img-thumbnail" style="width: 50px; height: 50px; object-fit: cover;">
                                                    @else
                                                        <div class="bg-light d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                            <i class="fa fa-image text-muted"></i>
                                                        </div>
                                                    @endif
                                                </td>
                                                <td>{{ $service->title }}</td>
                                                <td>{{ \Illuminate\Support\Str::limit($service->short_description, 50) }}</td>
                                                <td>
                                                    @if($service->price)
                                                        {{ getPriceFormat($service->price) }}
                                                    @else
                                                        <span class="text-muted">{{ __('common.Free') }}</span>
                                                    @endif
                                                </td>
                                                <td>{{ $service->duration ?? '-' }}</td>
                                                <td>
                                                    @if (permissionCheck('admin.services.toggle-featured'))
                                                        <a href="{{ route('admin.services.toggle-featured', $service->id) }}" class="btn btn-sm {{ $service->is_featured ? 'btn-success' : 'btn-secondary' }}">
                                                            {{ $service->is_featured ? __('common.Yes') : __('common.No') }}
                                                        </a>
                                                    @else
                                                        <span class="badge {{ $service->is_featured ? 'badge-success' : 'badge-secondary' }}">
                                                            {{ $service->is_featured ? __('common.Yes') : __('common.No') }}
                                                        </span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if (permissionCheck('admin.services.toggle-status'))
                                                        <a href="{{ route('admin.services.toggle-status', $service->id) }}" class="btn btn-sm {{ $service->status ? 'btn-success' : 'btn-danger' }}">
                                                            {{ $service->status ? __('common.Active') : __('common.Inactive') }}
                                                        </a>
                                                    @else
                                                        <span class="badge {{ $service->status ? 'badge-success' : 'badge-danger' }}">
                                                            {{ $service->status ? __('common.Active') : __('common.Inactive') }}
                                                        </span>
                                                    @endif
                                                </td>
                                                <td>{{ $service->sort_order }}</td>
                                                <td>
                                                    <div class="dropdown CRM_dropdown">
                                                        <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenu{{ $service->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            {{__('common.Select')}}
                                                        </button>
                                                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenu{{ $service->id }}">
                                                            @if (permissionCheck('admin.services.show'))
                                                                <a class="dropdown-item" href="{{ route('admin.services.show', $service->id) }}">{{__('common.View')}}</a>
                                                            @endif
                                                            @if (permissionCheck('admin.services.edit'))
                                                                <a class="dropdown-item" href="{{ route('admin.services.edit', $service->id) }}">{{__('common.Edit')}}</a>
                                                            @else
                                                                <a class="dropdown-item" href="#" style="color: red;">Edit (No Permission)</a>
                                                            @endif
                                                            @if (permissionCheck('admin.services.destroy'))
                                                                <a class="dropdown-item" href="#" onclick="confirm_modal('{{route('admin.services.destroy', $service->id)}}')">{{__('common.Delete')}}</a>
                                                                <a class="dropdown-item" href="{{route('admin.services.destroy', $service->id)}}" onclick="return confirm('Are you sure you want to delete this service?')" style="color: orange;">{{__('common.Delete')}} (Direct)</a>
                                                            @else
                                                                <a class="dropdown-item" href="#" style="color: red;">Delete (No Permission)</a>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @include('backend.partials.delete_modal')
@endsection
 