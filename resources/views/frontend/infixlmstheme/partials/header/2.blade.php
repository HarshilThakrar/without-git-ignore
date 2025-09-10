<link rel="stylesheet" href="{{asset('frontend/infixlmstheme/css/sections/homepage_v7.css')}}">
<link rel="stylesheet" href="{{asset('frontend/infixlmstheme/css/homepageV7/header-v7.css')}}">

<style>
    .heading-category-dropdown ul {
        max-height: calc(100vh - 100px);
        overflow: auto;
        padding-left: 0;
        padding-right: 0;
    }

    .heading-category-dropdown ul li {
        position: relative;
        padding-left: 25px;
        padding-right: 25px;
    }

    .heading-category-dropdown ul li ul {
        position: fixed;
        right: auto !important;
    }
    
    /* New styles for signup dropdown */
    .signup-dropdown {
        position: relative;
        display: inline-block;
    }
    
    .signup-dropdown-content {
        display: none;
        position: absolute;
        right: 0;
        background-color: #fff;
        min-width: 200px;
        box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
        z-index: 1000;
        border-radius: 5px;
        overflow: hidden;
    }
    
    .signup-dropdown-content a {
        color: #333;
        padding: 12px 16px;
        text-decoration: none;
        display: block;
        text-align: left;
        border-bottom: 1px solid #f1f1f1;
        transition: background-color 0.3s;
    }
    
    .signup-dropdown-content a:last-child {
        border-bottom: none;
    }
    
    .signup-dropdown-content a:hover {
        background-color: #f8f9fa;
    }
    
    .signup-dropdown:hover .signup-dropdown-content {
        display: block;
    }
    
    .signup-btn-with-dropdown {
        position: relative;
        padding-right: 20px !important;
    }
    
    .signup-btn-with-dropdown::after {
        font-size: 10px;
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
    }
    
    @media (max-width: 991px) {
        .signup-dropdown-content {
            position: static;
            box-shadow: none;
            display: none;
            margin-top: 10px;
        }
        
        .signup-dropdown.active .signup-dropdown-content {
            display: block;
        }
        
        .signup-btn-with-dropdown::after {
            content: "►";
            right: 15px;
        }
        
        .signup-dropdown.active .signup-btn-with-dropdown::after {
            content: "▼";
        }
    }
</style>

<header class="heading" id="{{Settings('fixed_navbar_in_frontend')!='no'?'sticky-header':''}}">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-12">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <a href="{{url('/')}}" class="heading-logo d-block">
                            <img src="{{getLogoImage(Settings('logo') )}}" class="home d-block" alt="">
                        </a>
                    </div>
                        <nav class="d-none d-lg-block">
                            <ul class="heading-nav">
                                <li class="dropdown">
                                    <a href="{{ route('our-services') }}">Our Services</a>
                                    <ul class="dropdown-menu">
                                        <li><a href="{{ route('our-services') }}">All Services</a></li>
                                        <li><a href="{{ route('our-services.why-choose') }}">Why Choose Us</a></li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="{{ route('partner.companies') }}">Partner Companies</a>
                                </li>
                                <li>
                                    <a href="{{ route('colleges') }}">Colleges</a>
                                </li>
                                @if(isset($menus))
                                    @foreach($menus->where('parent_id',null) as $menu)
                                        @php
                                            if($menu->title=='Forum' && !isModuleActive('Forum')){
                                                continue;
                                            }
                                            if($menu->link == '/upcoming-courses'  && !isModuleActive('UpcomingCourse')){
                                            continue;
                                            }

                                            if ($menu->link=='/saas-signup') {
                                                if (auth()->check()) {
                                                continue;
                                                }elseif (SaasDomain() !='main')
                                                {
                                                    continue;
                                                }
                                            }
                                        @endphp
                                        <li class="heading-list @if($menu->mega_menu==1) position-static @else @if($menu->show==1) right_control_submenu @endif @endif">
                                            <a class="heading-links" @if($menu->is_newtab==1) target="_blank"
                                               @endif href="{{getMenuLink($menu)}}">{{$menu->title}}</a>
                                            @if(isset($menu->childs))
                                                @if(count($menu->childs)!=0)
                                                    @if(isset($menu->childs))
                                                        @if($menu->mega_menu==1)
                                                            <ul class="mega_menu submenu ">
                                                                <li class="container mx-auto">
                                                                    <div class="row">
                                                                        @foreach($menu->childs as $sub)
                                                                            <div
                                                                                class="col-lg-{{$menu->mega_menu_column}}">
                                                                                <h4>
                                                                                    {{$sub->title}}
                                                                                </h4>
                                                                                @if(isset($sub->childs))
                                                                                    @if(count($sub->childs)!=0)
                                                                                        <ul class="mega_menu_list">
                                                                                            @foreach( $sub->childs as $s)
                                                                                                <li class="@if($sub->show==1)  @endif">
                                                                                                    <a @if($s->is_newtab==1) target="_blank"
                                                                                                       @endif  href="{{getMenuLink($s)}}">{{$s->title}}</a>
                                                                                                </li>
                                                                                            @endforeach
                                                                                        </ul>
                                                                                    @endif
                                                                                @endif

                                                                            </div>
                                                                        @endforeach
                                                                    </div>
                                                                </li>
                                                            </ul>
                                                        @else
                                                            <ul class="submenu list">
                                                                @foreach($menu->childs as $sub)
                                                                    <li class=""><a
                                                                            @if($sub->is_newtab==1) target="_blank"
                                                                            @endif href="{{getMenuLink($sub)}}">{{$sub->title}}
                                                                            @if(isset($sub->childs) && count($sub->childs)!=0)
                                                                                <i class="ti-angle-right"></i>
                                                                            @endif
                                                                        </a>
                                                                        @if(isset($sub->childs))
                                                                            @if(count($sub->childs)!=0)
                                                                                <ul class="@if($sub->show==1)  leftcontrol_submenu @endif">
                                                                                    @foreach( $sub->childs as $s)
                                                                                        <li class="@if($sub->show==1)  @endif">
                                                                                            <a @if($s->is_newtab==1) target="_blank"
                                                                                               @endif  href="{{getMenuLink($s)}}">{{$s->title}}</a>
                                                                                        </li>
                                                                                    @endforeach
                                                                                </ul>
                                                                            @endif
                                                                        @endif
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        @endif
                                                    @endif
                                                @endif
                                            @endif
                                        </li>

                                    @endforeach
                                @endif

                            </ul>
                        </nav>
                        <div class="heading-end d-flex align-items-center justify-content-end gap-2 gap-lg-3">
                            @if(Settings('frontend_language_translation') == 1)
                                @php
                                    if (auth()->check()){
                                        $currentLang =auth()->user()->language_code;
                                    }else{
                                        $currentLang =app()->getLocale();
                                    }
                                    $langs =getLanguageList();
                                    $currentLangObj =$langs->where('code',$currentLang)->first();
                                @endphp
                                <div class="language dropdown">
                                    <button class="btn dropdown-toggle p-0 border-0" type="button"
                                            id="dropdownMenuButton"
                                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <span class="language-img m-0">
                                            @if($currentLangObj && $currentLangObj->flag)
                                                <img src="{{asset($language->flag)}}"
                                                     alt="">
                                            @endif
                                      </span>
                                        <span>{{$currentLang}}</span>
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        @foreach ($langs as $key => $language)
                                            <a class="dropdown-item" href="{{route('changeLanguage',$language->code)}}">
                                                <span>{{$language->native }}</span>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                            <!-- currency selector -->
                            @if(Settings('hide_multicurrency') == 1)
                                @php
                                    if (auth()->check()){
                                        $currency_id =auth()->user()->currency_id;
                                    }elseif(session('currency_id')){
                                    $currency_id = session('currency_id');
                                    }else{
                                        $currency_id =Settings('currency_id');
                                    }
                                @endphp
                                <select name="frontend_currency_id" id="frontend_currency_id"
                                        class="nice_Select currency_select"
                                        onchange="location = this.value;">
                                    @foreach (getCurrencyList() as $key => $currency)
                                        <option value="{{route('changeCurrency',$currency->id)}}"
                                                @if ($currency_id == $currency->id) selected @endif>{{$currency->code }}
                                            ({{$currency->symbol}})
                                        </option>
                                    @endforeach
                                </select>
                            @endif
                            @if(Settings('show_cart')==1)
                                <!-- cart start -->
                                <div class="heading-cart-icon cart_store ">
                                    <svg width="20" height="22" viewBox="0 0 20 22" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M5.5 6.67001V5.70001C5.5 3.45001 7.31 1.24001 9.56 1.03001C12.24 0.770009 14.5 2.88001 14.5 5.51001V6.89001"
                                            stroke="#1F2B40" stroke-width="1.5" stroke-miterlimit="10"
                                            stroke-linecap="round" stroke-linejoin="round"/>
                                        <path
                                            d="M7.0008 21H13.0008C17.0208 21 17.7408 19.39 17.9508 17.43L18.7008 11.43C18.9708 8.99 18.2708 7 14.0008 7H6.0008C1.7308 7 1.0308 8.99 1.3008 11.43L2.0508 17.43C2.2608 19.39 2.9808 21 7.0008 21Z"
                                            stroke="#1F2B40" stroke-width="1.5" stroke-miterlimit="10"
                                            stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M13.4945 11H13.5035" stroke="#1F2B40" stroke-width="2"
                                              stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M6.49451 11H6.50349" stroke="#1F2B40" stroke-width="2"
                                              stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <span class="heading-cart-items notify_count">{{@cartItem()}}</span>
                                </div>
                                <!-- cart end -->
                            @endif

                            @guest()
                                <a href="{{route('login')}}"
                                   class="secondary-btn border-0 fw-normal d-none d-lg-inline-block">
                                    {{__('common.Login')}}
                                </a>
                                @if(Settings('student_reg')==1 && saasPlanCheck('student')==false)
                                    <div class="signup-dropdown d-none d-lg-inline-block">
                                        <a href="{{route('register')}}"
                                           class="primary-btn border-0 fw-normal signup-btn-with-dropdown">
                                            {{__('common.Sign Up')}}
                                        </a>
                                        <div class="signup-dropdown-content">
                                            <a href="{{route('register')}}?type=student">{{__('common.Student')}}</a>
                                            <a href="{{route('expert.register')}}?type=expert">{{__('Expert')}}</a>
                                            <a href="{{route('company.register')}}">{{__('Company')}}</a>
                                        </div>
                                    </div>
                                @endif
                            @endguest
                            @auth()
                                <div class="header__right login_user">
                                    <div class="profile_info collaps_part">
                                        <div class="profile_img collaps_icon text-nowrap     d-flex align-items-center">
                                            <div class="studentProfileThumb"
                                                 style="background-image: url('{{getProfileImage(Auth::user()->image,Auth::user()->name)}}')"></div>

                                            <span class="">{{Auth::user()->name}}
                                                {{-- <br style="display: block"> --}}
                                            <small class="d-block">
                                                @if(showEcommerce())
                                                    @if(Auth::user()->role_id==3)
                                                        @if(Auth::user()->balance==0)
                                                            {{Settings('currency_symbol') ??'৳'}} 0
                                                        @else
                                                            {{getPriceFormat(Auth::user()->balance)}}
                                                        @endif
                                                    @endif
                                                @endif
                                            </small>
                                            </span>
                                        </div>
                                        <div class="profile_info_iner collaps_part_content">
                                            @if(Auth::user()->role_id==3)
                                                <a href="{{route('studentDashboard')}}">{{__('dashboard.Dashboard')}}</a>
                                                <a href="{{auth()->user()->username?route('profileUniqueUrl',auth()->user()->username):''}}">{{__('frontendmanage.My Profile')}}</a>
                                                <a href="{{route('users.settings')}}">{{__('frontend.Account Settings')}}</a>

                                                @if(isModuleActive('Affiliate') && auth()->user()->affiliate_request!=1)
                                                    <a href="{{routeIsExist('affiliate.users.request')?route('affiliate.users.request'):''}}">{{__('frontend.Join Affiliate Program')}}</a>
                                                @endif
                                            @else
                                                <a href="{{route('dashboard')}}">{{__('dashboard.Dashboard')}}</a>
                                                <a href="{{auth()->user()->username?route('profileUniqueUrl',auth()->user()->username):''}}">{{__('frontendmanage.My Profile')}}</a>

                                                <a href="{{route('users.settings')}}">{{__('frontend.Account Settings')}}</a>
                                            @endif
                                            @if(isModuleActive('UserType'))
                                                @foreach(auth()->user()->userRoles as $role)
                                                    @php
                                                        if ($role->id==auth()->user()->role_id){
                                                            continue;
                                                        }
                                                    @endphp
                                                    <a href="{{route('usertype.changePanel',$role->id)}}">
                                                        {{__('common.Switch to')}} {{$role->name}}
                                                    </a>
                                                @endforeach
                                            @endif
                                            <a href="{{route('logout')}}">{{__('frontend.Log Out')}}</a>
                                        </div>
                                    </div>
                                </div>
                            @endauth
                            <button class="theme-btn thum-bar d-lg-none bg-danger" type="button"
                                    data-bs-toggle="offcanvas"
                                    data-bs-target="#offcanvasTop" aria-controls="offcanvasTop">
                                <i class="fas fa-bars me-0"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasTop" aria-labelledby="offcanvasTopLabel">
    <div class="offcanvas-header d-flex justify-content-between">
        <a href="{{url('/')}}" class="heading-logo d-block">
            <img src="{{getLogoImage(Settings('logo') )}}" alt="">
        </a>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <ul class="heading-nav">
            <li class="dropdown">
                <a href="{{ route('our-services') }}">Our Services</a>
                <ul class="dropdown-menu">
                    <li><a href="{{ route('our-services') }}">All Services</a></li>
                    <li><a href="{{ route('our-services.why-choose') }}">Why Choose Us</a></li>
                </ul>
            </li>
            <li>
                <a href="{{ route('partner.companies') }}">Partner Companies</a>
            </li>
            <li>
                <a href="{{ route('colleges') }}">Colleges</a>
            </li>
            @if(isset($menus))
                @foreach($menus->where('parent_id',null) as $menu)
                    @php
                        if($menu->title=='Forum' && !isModuleActive('Forum')){
                            continue;
                        }
                        if($menu->link == '/upcoming-courses'  && !isModuleActive('UpcomingCourse')){
                           continue;
                        }

                        if ($menu->link=='/saas-signup') {
                            if (auth()->check()) {
                               continue;
                            }elseif (SaasDomain() !='main')
                            {
                                continue;
                            }
                        }
                    @endphp
                    <li class="heading-list @if($menu->mega_menu==1) position-static @else @if($menu->show==1) right_control_submenu @endif @endif">
                        <a class="heading-links" @if($menu->is_newtab==1) target="_blank"
                           @endif href="{{getMenuLink($menu)}}">
                            <span>{{$menu->title}}</span>
                            @if(isset($menu->childs))
                                @if(count($menu->childs)!=0)
                                    <i class="ti ti-angle-right"></i>
                                @endif
                            @endif
                        </a>
                        @if(isset($menu->childs))
                            @if(count($menu->childs)!=0)
                                @if(isset($menu->childs))
                                    @if($menu->mega_menu==1)
                                        <ul class="mega_menu submenu ">
                                            <li class="container mx-auto">
                                                <div class="row">
                                                    @foreach($menu->childs as $sub)
                                                        <div
                                                            class="col-lg-{{$menu->mega_menu_column}}">
                                                            <h4>
                                                                {{$sub->title}}
                                                            </h4>
                                                            @if(isset($sub->childs))
                                                                @if(count($sub->childs)!=0)
                                                                    <ul class="mega_menu_list">
                                                                        @foreach( $sub->childs as $s)
                                                                            <li class="@if($sub->show==1)  @endif">
                                                                                <a @if($s->is_newtab==1) target="_blank"
                                                                                   @endif  href="{{getMenuLink($s)}}">{{$s->title}}</a>
                                                                            </li>
                                                                        @endforeach
                                                                    </ul>
                                                                @endif
                                                            @endif

                                                        </div>
                                                    @endforeach
                                                </div>
                                            </li>
                                        </ul>
                                    @else
                                        <ul class="submenu list">
                                            @foreach($menu->childs as $sub)
                                                <li class=""><a
                                                        @if($sub->is_newtab==1) target="_blank"
                                                        @endif href="{{getMenuLink($sub)}}">{{$sub->title}}
                                                        @if(isset($sub->childs) && count($sub->childs)!=0)
                                                            <i class="ti-angle-right"></i>
                                                        @endif
                                                    </a>
                                                    @if(isset($sub->childs))
                                                        @if(count($sub->childs)!=0)
                                                            <ul class="@if($sub->show==1)  leftcontrol_submenu @endif">
                                                                @foreach( $sub->childs as $s)
                                                                    <li class="@if($sub->show==1)  @endif">
                                                                        <a @if($s->is_newtab==1) target="_blank"
                                                                           @endif  href="{{getMenuLink($s)}}">{{$s->title}}</a>
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        @endif
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                @endif
                            @endif
                        @endif
                    </li>
                @endforeach
            @endif
            @guest()
                <li class="mt-4 d-flex flex-wrap gap-3 align-items-center">
                    <a href="{{route('login')}}" class="secondary-btn border-0">
                        <svg width="17" height="20" viewBox="0 0 17 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M13.7531 11.9975C14.9954 11.9975 16.0023 13.0044 16.0023 14.2468V14.8223C16.0023 15.7167 15.6827 16.5817 15.1011 17.2612C13.5314 19.095 11.1439 20 7.99791 20C4.85146 20 2.46502 19.0947 0.898441 17.2601C0.318577 16.5811 0 15.7174 0 14.8245V14.2468C0 13.0044 1.00703 11.9975 2.24927 11.9975H13.7531ZM13.7531 13.4977H2.24927C1.83561 13.4977 1.50027 13.8331 1.50027 14.2468V14.8245C1.50027 15.3603 1.69141 15.8785 2.03933 16.2858C3.29286 17.7538 5.25909 18.4997 7.99791 18.4997C10.7367 18.4997 12.7047 17.7538 13.9614 16.2856C14.3103 15.8779 14.5021 15.3589 14.5021 14.8223V14.2468C14.5021 13.8331 14.1667 13.4977 13.7531 13.4977ZM7.99791 0C10.7598 0 12.9988 2.23898 12.9988 5.00089C12.9988 7.76282 10.7598 10.0018 7.99791 10.0018C5.23597 10.0018 2.997 7.76282 2.997 5.00089C2.997 2.23898 5.23597 0 7.99791 0ZM7.99791 1.50027C6.06457 1.50027 4.49726 3.06756 4.49726 5.00089C4.49726 6.93424 6.06457 8.50154 7.99791 8.50154C9.93126 8.50154 11.4985 6.93424 11.4985 5.00089C11.4985 3.06756 9.93126 1.50027 7.99791 1.50027Z"
                                fill="currentColor"></path>
                        </svg>
                        <span>{{__('frontend.Login')}}</span>
                    </a>
                    @if(Settings('student_reg')==1 && saasPlanCheck('student')==false)
                        <div class="signup-dropdown">
                            <a href="{{route('register')}}" class="primary-btn border-0 signup-btn-with-dropdown">
                                <svg width="17" height="20" viewBox="0 0 17 20" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M13.7531 11.9975C14.9954 11.9975 16.0023 13.0044 16.0023 14.2468V14.8223C16.0023 15.7167 15.6827 16.5817 15.1011 17.2612C13.5314 19.095 11.1439 20 7.99791 20C4.85146 20 2.46502 19.0947 0.898441 17.2601C0.318577 16.5811 0 15.7174 0 14.8245V14.2468C0 13.0044 1.00703 11.9975 2.24927 11.9975H13.7531ZM13.7531 13.4977H2.24927C1.83561 13.4977 1.50027 13.8331 1.50027 14.2468V14.8245C1.50027 15.3603 1.69141 15.8785 2.03933 16.2858C3.29286 17.7538 5.25909 18.4997 7.99791 18.4997C10.7367 18.4997 12.7047 17.7538 13.9614 16.2856C14.3103 15.8779 14.5021 15.3589 14.5021 14.8223V14.2468C14.5021 13.8331 14.1667 13.4977 13.7531 13.4977ZM7.99791 0C10.7598 0 12.9988 2.23898 12.9988 5.00089C12.9988 7.76282 10.7598 10.0018 7.99791 10.0018C5.23597 10.0018 2.997 7.76282 2.997 5.00089C2.997 2.23898 5.23597 0 7.99791 0ZM7.99791 1.50027C6.06457 1.50027 4.49726 3.06756 4.49726 5.00089C4.49726 6.93424 6.06457 8.50154 7.99791 8.50154C9.93126 8.50154 11.4985 6.93424 11.4985 5.00089C11.4985 3.06756 9.93126 1.50027 7.99791 1.50027Z"
                                        fill="currentColor"></path>
                                </svg>
                                <span>{{__('frontend.Sign Up')}}</span>
                            </a>
                            <div class="signup-dropdown-content">
                                <a href="{{route('register')}}?type=student">{{__('common.Student')}}</a>
                                <a href="{{route('register')}}?type=expert">{{__('common.Expert')}}</a>
                                <a href="{{route('company.register')}}">{{__('common.Company')}}</a>
                            </div>
                        </div>
                    @endif
                </li>
            @endguest
        </ul>
    </div>
</div>
<div class="heading_icons">
    <ul class="d-flex align-items-center">
        <li class="flex-grow-1 text-center"><a href="{{route('myWishlists')}}">
                <svg xmlns="http://www.w3.org/2000/svg" width="26.736" height="24" viewBox="0 0 26.736 24">
                    <path id="heart"
                          d="M14.618,26.351a3.219,3.219,0,0,1-1.069-.162C8.8,24.561,1.25,18.778,1.25,10.235A7.87,7.87,0,0,1,9.1,2.352,7.727,7.727,0,0,1,14.618,4.64a7.727,7.727,0,0,1,5.521-2.288,7.878,7.878,0,0,1,7.847,7.884c0,8.555-7.548,14.325-12.3,15.954a3.219,3.219,0,0,1-1.068.161ZM9.1,4.217a6.008,6.008,0,0,0-5.981,6.019c0,8.493,8.17,13.219,11.042,14.2a1.971,1.971,0,0,0,.933,0c2.86-.982,11.042-5.7,11.042-14.2a6.008,6.008,0,0,0-5.981-6.019A5.908,5.908,0,0,0,15.38,6.629a.963.963,0,0,1-1.492,0A5.932,5.932,0,0,0,9.1,4.217Z"
                          transform="translate(-1.25 -2.352)" fill="currentColor"></path>
                </svg>
            </a></li>
        <li class="flex-grow-1 text-center"><a href="{{route('myCart')}}">
                <svg xmlns="http://www.w3.org/2000/svg" width="24.036" height="23.972" viewBox="0 0 24.036 23.972">
                    <g id="bag" transform="translate(-1.232 -1.285)">
                        <path id="Path_3940" data-name="Path 3940"
                              d="M5.278,6.979a.857.857,0,0,1-.592-.246.842.842,0,0,1,0-1.184L8.739,1.5A.837.837,0,0,1,9.923,2.68L5.87,6.734a.877.877,0,0,1-.592.245Z"
                              transform="translate(0.372)" fill="currentColor"></path>
                        <path id="Path_3941" data-name="Path 3941"
                              d="M19.32,6.979a.828.828,0,0,1-.592-.246L14.674,2.68A.837.837,0,0,1,15.858,1.5l4.053,4.05a.842.842,0,0,1,0,1.184A.857.857,0,0,1,19.32,6.979Z"
                              transform="translate(1.53)" fill="currentColor"></path>
                        <path id="Path_3942" data-name="Path 3942"
                              d="M22.415,11.243H4.32A3.006,3.006,0,0,1,2,10.606a3.246,3.246,0,0,1-.75-2.434C1.25,5.1,3.494,5.1,4.565,5.1h17.37c1.072,0,3.315,0,3.315,3.071A3.229,3.229,0,0,1,24.5,10.6A2.768,2.768,0,0,1,22.415,11.243ZM4.565,9.568H22.191c.5.011.971.011,1.127-.145.078-.078.246-.346.246-1.251,0-1.262-.313-1.4-1.641-1.4H4.565c-1.328,0-1.641.134-1.641,1.4,0,.9.179,1.172.246,1.251a2.246,2.246,0,0,0,1.13.145Z"
                              transform="translate(0 0.449)" fill="currentColor"></path>
                        <path id="Path_3943" data-name="Path 3943"
                              d="M9.847,18.889a.844.844,0,0,1-.837-.837V14.087a.837.837,0,1,1,1.675,0v3.964a.836.836,0,0,1-.838.838Z"
                              transform="translate(0.902 1.399)" fill="currentColor"></path>
                        <path id="Path_3944" data-name="Path 3944"
                              d="M14.447,18.889a.844.844,0,0,1-.837-.837V14.087a.838.838,0,1,1,1.675,0v3.964a.836.836,0,0,1-.838.838Z"
                              transform="translate(1.437 1.399)" fill="currentColor"></path>
                        <path id="Path_3945" data-name="Path 3945"
                              d="M16.3,24.325H9.571c-4,0-4.889-2.378-5.235-4.444L2.762,10.222a.837.837,0,1,1,1.652-.268L5.988,19.6c.324,1.976.993,3.048,3.583,3.048H16.3c2.869,0,3.192-1,3.561-2.948l1.875-9.77a.836.836,0,1,1,1.641.324L21.5,20.026C21.068,22.293,20.343,24.325,16.3,24.325Z"
                              transform="translate(0.175 0.932)" fill="currentColor"></path>
                    </g>
                </svg>
            </a></li>
        <li class="flex-grow-1 text-center"><a href="{{route('myProfile')}}">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                    <g id="profile-circle" transform="translate(-1.25 -1.25)">
                        <path id="Path_3931" data-name="Path 3931"
                              d="M12.6,14.466h-.19a4.454,4.454,0,1,1,.223,0Zm-.134-7.323a2.825,2.825,0,1,0-.112,5.648,.938.938,0,0,1,.257,0,2.826,2.826,0,0,0-.145-5.648Z"
                              transform="translate(0.783 0.492)" fill="currentColor"></path>
                        <path id="Path_3932" data-name="Path 3932"
                              d="M12.872,23.687a11.956,11.956,0,0,1-8.093-3.148.843.843,0,0,1-.268-.7,4.921,4.921,0,0,1,2.344-3.483,11.748,11.748,0,0,1,12.033,0,4.942,4.942,0,0,1,2.344,3.483.8.8,0,0,1-.268.7,11.956,11.956,0,0,1-8.092,3.148ZM6.264,19.612a10.3,10.3,0,0,0,13.217,0,3.629,3.629,0,0,0-1.529-1.875,10.1,10.1,0,0,0-10.169,0,3.6,3.6,0,0,0-1.519,1.875Z"
                              transform="translate(0.379 1.563)" fill="currentColor"></path>
                        <path id="Path_3933" data-name="Path 3933"
                              d="M13.25,25.25a12,12,0,1,1,12-12A12,12,0,0,1,13.25,25.25Zm0-22.325A10.326,10.326,0,1,0,23.575,13.25,10.326,10.326,0,0,0,13.25,2.925Z"
                              fill="currentColor"></path>
                    </g>
                </svg>
            </a></li>
    </ul>
</div>
<script>
    (function () {
        'use strict';
        jQuery(document).ready(function () {
            $(document).on('click', '#showCateDrop', function (e) {
                e.preventDefault();
                e.stopPropagation();
                $('#cateDropDown').fadeToggle('fast');
                $(this).find('i').toggleClass('ti-angle-down').toggleClass('ti-angle-up')
            })
            $(document).on('click', function (e) {
                if (!$(e.target).is('#cateDropDown *')) {
                    $('#cateDropDown').fadeOut('fast');
                    $('#showCateDrop').find('i').addClass('ti-angle-down').removeClass('ti-angle-up')
                }
            })
            
            // Mobile signup dropdown toggle
            $('.signup-btn-with-dropdown').on('click', function(e) {
                if ($(window).width() < 992) {
                    e.preventDefault();
                    $(this).closest('.signup-dropdown').toggleClass('active');
                }
            });
        })
    }());

    $(document).ready(function () {
        // Initially hide all submenus
        $(".heading-category-dropdown ul li ul").hide();

        $(".heading-category-dropdown ul li").hover(
            function () {
                const parentOffset = $(this).offset();
                const parentHeight = $(this).outerHeight();
                const parentWidth = $(this).outerWidth();
                const submenuWidth = $(this).find("ul").outerWidth(); // Get submenu width
                const scrollTop = $(window).scrollTop(); // Get the current scroll position
                const isRtl = $("html").attr("dir") === "rtl"; // Check if the document is in RTL

                // Display the submenu and position it correctly
                const submenu = $(this).find("ul");

                submenu.css({
                    display: "block",
                    top: parentOffset.top - scrollTop, // Adjust the top position based on scroll
                    left: isRtl
                        ? parentOffset.left - submenuWidth  // For RTL, position to the left of parent
                        : parentOffset.left + parentWidth, // For LTR, position to the right of parent
                });

                // Ensure submenu doesn't go out of bounds on the page (e.g., for RTL when menu is near left edge)
                if (isRtl) {
                    const rightEdge = $(window).width() - (parentOffset.left - submenuWidth);
                    if (rightEdge < submenuWidth) {
                        submenu.css({
                            left: parentOffset.left + parentWidth, // Switch to right if there's no space
                        });
                    }
                }
            },
            function () {
                // Hide the submenu when not hovered
                const $submenu = $(this).find("ul");
                if ($submenu.length) {
                    $submenu.css({
                        display: "none",
                        top: 0,
                        left: 0,
                    });
                }
            }
        );
    });
</script>