@php use Modules\StudentSetting\Entities\Institute; @endphp
@extends(theme('auth.layouts.app'))
@section('content')

    <div class="login_wrapper">
        <div class="login_wrapper_left">
            <div class="logo">
                <a href="{{ url('/') }}">
                    <img style="width: 190px" src="{{asset(Settings('logo') )}} " alt="">
                </a>
            </div>
            <div class="login_wrapper_content">
                <h4>{{__('Company Registration')}}</h4>
                <form action="{{route('company.register.post')}}" method="POST" id="regForm" enctype="multipart/form-data" autocomplete="off">
                    @csrf
                    <div class="row">
                        <div class="col-12 mt_20">
                            <div class="input-group custom_group_field">
                                <input type="text" class="form-control ps-0" required
                                       placeholder="{{__('Company Name')}} *" 
                                       aria-label="company_name" name="company_name" value="{{old('company_name')}}">
                            </div>
                            <span class="text-danger" role="alert">{{$errors->first('company_name')}}</span>
                        </div>

                        <div class="col-12 mt_20">
                            <div class="input-group custom_group_field">
                                <input type="email" class="form-control ps-0" required
                                       placeholder="{{__('Company Email')}} *" 
                                       aria-label="email" name="email" value="{{old('email')}}">
                            </div>
                            <span class="text-danger" role="alert">{{$errors->first('email')}}</span>
                        </div>

                        <div class="col-12 mt_20">
                            <div class="input-group custom_group_field">
                                <input type="password" class="form-control ps-0" required
                                       placeholder="{{__('frontend.Enter Password')}} *"
                                       autocomplete="new-password"
                                       aria-label="password" name="password">
                            </div>
                            <span class="text-danger" role="alert">{{$errors->first('password')}}</span>
                        </div>

                        <div class="col-12 mt_20">
                            <div class="input-group custom_group_field">
                                <input type="password" class="form-control ps-0" required
                                       placeholder="{{__('Confirm Password')}} *"
                                       name="password_confirmation" aria-label="password_confirmation">
                            </div>
                            <span class="text-danger" role="alert">{{$errors->first('password_confirmation')}}</span>
                        </div>

                        <div class="col-12 mt_20">
                            <div class="input-group custom_group_field">
                                <input type="url" class="form-control ps-0" required
                                       placeholder="{{__('Website URL')}} *" 
                                       aria-label="website_url" name="website_url" value="{{old('website_url')}}">
                            </div>
                            <span class="text-danger" role="alert">{{$errors->first('website_url')}}</span>
                        </div>

                        <div class="col-12 mt_20">
                            <div class="input-group custom_group_field">
                                <input type="file" class="form-control ps-0" id="logo" name="logo" 
                                       accept="image/*" required>
                                <div class="file-upload-info" id="logo-upload-info"></div>
                            </div>
                            <span class="text-danger" role="alert">{{$errors->first('logo')}}</span>
                        </div>

                        @if(isModuleActive('Affiliate'))
                            <div class="col-12 mt_20">
                                <div class="input-group custom_group_field">
                                    <input type="text" class="form-control ps-0"
                                           placeholder="{{__('affiliate.Referral Code')}} ({{__('frontend.Optional')}})"
                                           name="referral_code" value="{{old('referral_code')}}">
                                </div>
                                <span class="text-danger" role="alert">{{$errors->first('referral_code')}}</span>
                            </div>
                        @endif

                        <div class="col-12 mt_20">
                            <div class="remember_forgot_passs d-flex align-items-center">
                                <label class="primary_checkbox d-flex" for="checkbox">
                                    <input type="checkbox" id="checkbox" required>
                                    <span class="checkmark mr_15"></span>
                                    <p>{{__('frontend.By signing up, you agree to')}} <a target="_blank"
                                                                                         href="{{url('terms')}}">{{__('frontend.Terms of Service')}}</a> {{__('frontend.and')}}
                                        <a target="_blank"
                                           href="{{url('privacy')}}">{{__('frontend.Privacy Policy')}}</a></p>
                                </label>
                            </div>
                        </div>

                        <div class="col-12 mt_20">
                            @if(saasEnv('NOCAPTCHA_FOR_REG')=='true')
                                @if(saasEnv('NOCAPTCHA_IS_INVISIBLE')=="true")
                                    {!! NoCaptcha::display(["data-size"=>"invisible"]) !!}
                                @else
                                    {!! NoCaptcha::display() !!}
                                @endif

                                @if ($errors->has('g-recaptcha-response'))
                                    <span class="text-danger"
                                          role="alert">{{$errors->first('g-recaptcha-response')}}</span>
                                @endif
                            @endif
                        </div>

                        <div class="col-12 mt_20">
                            @if(saasEnv('NOCAPTCHA_FOR_REG')=='true' && saasEnv('NOCAPTCHA_IS_INVISIBLE')=="true")
                                <button type="button" class="g-recaptcha theme_btn text-center w-100 disable_btn"
                                        disabled
                                        data-sitekey="{{saasEnv('NOCAPTCHA_SITEKEY')}}" data-size="invisible"
                                        data-callback="onSubmit"
                                        class="theme_btn text-center w-100">{{__('Register')}}</button>
                            @else
                                <button type="submit" class="theme_btn text-center w-100 disable_btn" disabled
                                        id="submitBtn">
                                    {{__('Register')}}
                                </button>
                            @endif
                        </div>
                    </div>
                </form>
            </div>

            <h5 class="shitch_text mb-0">
                {{__('You have already an account?')}} <a href="{{route('login')}}"> {{__('Login')}}</a>
            </h5>
        </div>

        @include(theme('auth.login_wrapper_right'))
    </div>
<script>
    $(function () {
        // Terms checkbox handler
        $('#checkbox').click(function () {
            if ($(this).is(':checked')) {
                $('#submitBtn').removeClass('disable_btn');
                $('#submitBtn').removeAttr('disabled');
            } else {
                $('#submitBtn').addClass('disable_btn');
                $('#submitBtn').attr('disabled', 'disabled');
            }
        });

        // File upload info display
        $('#logo').change(function() {
            const fileName = $(this).val().split('\\').pop();
            $('#logo-upload-info').text(fileName || 'No file chosen');
        });
    });
</script>

@if(saasEnv('NOCAPTCHA_FOR_REG') == 'true' && saasEnv('NOCAPTCHA_IS_INVISIBLE') == 'true')
<script>
    function onSubmit(token) {
        document.getElementById("regForm").submit();
    }
</script>
@endif

@endsection