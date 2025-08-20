@php use Illuminate\Support\Facades\Auth; @endphp
@extends('backend.master')
@push('styles')
    <link rel="stylesheet" href="{{asset('backend/css/student_list.css')}}"/>
@endpush

@php
    $table_name='services';
@endphp

@section('table')
    {{$table_name}}
@endsection

@section('mainContent')

    {!! generateBreadcrumb() !!}

    <section class="admin-visitor-area up_st_admin_visitor">
        <div class="container-fluid p-0">
            <div class="row justify-content-center">

                <div class="col-lg-12">
                    <div class="QA_section QA_section_heading_custom check_box_table">
                        <div class="QA_table">
                            <div class="white-box">
                                <form action="{{isset($service)?route('service.update',$service->id):route('service.store')}}"
                                      method="POST"
                                      enctype="multipart/form-data">
                                    @csrf
                                    @if(isset($service))
                                        @method('PUT')
                                    @endif

                                    <input type="hidden" name="id" value="{{isset($service)?$service->id:''}}">

                                    <div class="row">
                                        <div class="col-xl-12">
                                            <div class="primary_input mb-25">
                                                <label class="primary_input_label" for="">{{__('common.Name')}} <strong class="text-danger">*</strong></label>
                                                <input class="primary_input_field" name="name" placeholder="-"
                                                       type="text" value="{{ old('name',isset($service)?$service->name:'') }}"
                                                       {{$errors->first('name') ? 'autofocus' : ''}}>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-xl-12">
                                            <div class="primary_input mb-35">
                                                <label class="primary_input_label" for="">{{__('common.Description')}}</label>
                                                <textarea class="lms_summernote" name="description" id="description" cols="30" rows="10">{{ old('description',isset($service)?$service->description:'') }}</textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-xl-6">
                                            <div class="primary_input mb-25">
                                                <label class="primary_input_label" for="">{{__('common.Status')}}</label>
                                                <select class="primary_select" name="status">
                                                    <option value="1" {{ old('status',isset($service)?$service->status:1)==1?'selected':'' }}>{{__('common.Active')}}</option>
                                                    <option value="0" {{ old('status',isset($service)?$service->status:1)==0?'selected':'' }}>{{__('common.Inactive')}}</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-xl-6">
                                            <div class="mb-35">
                                                <x-upload-file
                                                    name="image"
                                                    type="image"
                                                    media_id="{{isset($service)?$service->image_media?->media_id:''}}"
                                                    label="{{__('common.Image')}}"
                                                    note=""/>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12 text-center pt_15">
                                        <div class="d-flex justify-content-center">
                                            <button class="primary-btn semi_large2 fix-gr-bg"
                                                    type="submit">
                                                <i class="ti-check"></i> 
                                                {{isset($service)?__('common.Update'):__('common.Save')}} {{__('services.Service')}}
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection

@push('scripts')
    <script src="{{asset('backend/js/student_list.js')}}"></script>
@endpush
