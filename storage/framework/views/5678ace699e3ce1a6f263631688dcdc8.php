<!DOCTYPE html>
<html dir="<?php echo e(isRtl() ? 'rtl' : ''); ?>" class="<?php echo e(isRtl() ? 'rtl' : ''); ?>" lang="en" itemscope itemtype="<?php echo e(url('/')); ?>">

<head>
    <?php $config = (new \LaravelPWA\Services\ManifestService)->generate(); echo $__env->make( 'laravelpwa::meta' , ['config' => $config])->render(); ?>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>"/>

    <meta property="og:url" content="<?php echo e(url()->current()); ?>"/>
    <meta property="og:type" content="website"/>
    <meta property="og:title" content="<?php echo e(Settings('site_title')); ?>"/>
    <meta property="og:description" content="<?php echo e(Settings('footer_about_description')); ?>"/>
    <meta property="og:image" content="<?php echo $__env->yieldContent('og_image'); ?>"/>

    <meta name="title" content="<?php echo e(Settings('site_title')); ?> | <?php echo e($row->title); ?>">
    <meta name="description" content="<?php echo e(Settings('meta_description')); ?>">
    <meta name="keywords" content="<?php echo e(Settings('meta_keywords')); ?>">

    <title><?php echo e(Settings('site_title')); ?> | <?php echo e($row->title); ?></title>
    <link rel="icon" href="<?php echo e(asset(Settings('favicon'))); ?><?php echo e(assetVersion()); ?>" type="image/png"/>

    <?php if (isset($component)) { $__componentOriginalc88d99ae715b8ed9e702fcba32a10c8c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc88d99ae715b8ed9e702fcba32a10c8c = $attributes; } ?>
<?php $component = App\View\Components\FrontendDynamicStyleColor::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('frontend-dynamic-style-color'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\FrontendDynamicStyleColor::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc88d99ae715b8ed9e702fcba32a10c8c)): ?>
<?php $attributes = $__attributesOriginalc88d99ae715b8ed9e702fcba32a10c8c; ?>
<?php unset($__attributesOriginalc88d99ae715b8ed9e702fcba32a10c8c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc88d99ae715b8ed9e702fcba32a10c8c)): ?>
<?php $component = $__componentOriginalc88d99ae715b8ed9e702fcba32a10c8c; ?>
<?php unset($__componentOriginalc88d99ae715b8ed9e702fcba32a10c8c); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginalf91750f5c7e1fb819a0d20d1a9aa39e9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf91750f5c7e1fb819a0d20d1a9aa39e9 = $attributes; } ?>
<?php $component = App\View\Components\BackendDynamicColor::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('backend-dynamic-color'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\BackendDynamicColor::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf91750f5c7e1fb819a0d20d1a9aa39e9)): ?>
<?php $attributes = $__attributesOriginalf91750f5c7e1fb819a0d20d1a9aa39e9; ?>
<?php unset($__attributesOriginalf91750f5c7e1fb819a0d20d1a9aa39e9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf91750f5c7e1fb819a0d20d1a9aa39e9)): ?>
<?php $component = $__componentOriginalf91750f5c7e1fb819a0d20d1a9aa39e9; ?>
<?php unset($__componentOriginalf91750f5c7e1fb819a0d20d1a9aa39e9); ?>
<?php endif; ?>

    <link rel="stylesheet" href="<?php echo e(asset('backend/css/themify-icons.css')); ?><?php echo e(assetVersion()); ?>"/>


    <link rel="stylesheet" href="<?php echo e(asset('css/fontawesome.css')); ?>"
          data-type="aoraeditor-style"/>

    <link rel="stylesheet" href="<?php echo e(asset('css/aoraeditor.css')); ?>"
          data-type="aoraeditor-style"/>
    <link rel="stylesheet" href="<?php echo e(asset('css/aoraeditor-components.css')); ?>">



    <!-- <link rel="stylesheet" type="text/css" data-type="aoraeditor-style"
          href="<?php echo e(asset('Modules/AoraPageBuilder/Resources/assets/css/style.css')); ?>"> -->

    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">

    
    
    <?php
        $currentTheme =currentTheme();
//      $default =[
//          "/affiliate"
//];
//        if (in_array($row->slug,$default)){
//            $currentTheme ='infixlmstheme';
//
//        }
    ?>
    <?php if($currentTheme == 'infixlmstheme'): ?>
        <?php if(isRtl()): ?>
            <link rel="stylesheet"
                  href="<?php echo e(asset('Modules/AoraPageBuilder/Resources/assets/css/bootstrap.rtl.min.css')); ?><?php echo e(assetVersion()); ?>"
                  data-type="aoraeditor-style"/>
        <?php else: ?>
            <link rel="stylesheet"
                  href="<?php echo e(asset('css/bootstrap.min.css')); ?><?php echo e(assetVersion()); ?>"
                  data-type="aoraeditor-style"/>
        <?php endif; ?>
        <link rel="stylesheet"
              href="<?php echo e(asset('frontend/infixlmstheme')); ?>/css/fontawesome.css<?php echo e(assetVersion()); ?> "
              data-type="aoraeditor-style">

        <link rel="stylesheet" href="<?php echo e(asset('frontend/infixlmstheme/css/app.css') . assetVersion()); ?>"
              data-type="aoraeditor-style">

        <?php if(isRtl()): ?>
            <link rel="stylesheet" type="text/css" data-type="aoraeditor-style"
                  href="<?php echo e(asset('frontend/infixlmstheme/css/frontend_style_rtl.css') . assetVersion()); ?>">
        <?php else: ?>
            <link rel="stylesheet" type="text/css" data-type="aoraeditor-style"
                  href="<?php echo e(asset('frontend/infixlmstheme/css/frontend_style.css') . assetVersion()); ?>">
        <?php endif; ?>

        <link rel="stylesheet" href="<?php echo e(asset('frontend/infixlmstheme/css/mega_menu.css')); ?>">

        


        <link rel="stylesheet" href="<?php echo e(asset('css/preloader.css')); ?>"/>
        <link rel="stylesheet" href="<?php echo e(asset('frontend/infixlmstheme/css/custom.css')); ?>">

    <?php elseif($currentTheme=='edume'): ?>
        <?php if(isRtl()): ?>
            <link rel="stylesheet" href="<?php echo e(asset('public')); ?>/css/bootstrap.rtl.min.css">
        <?php else: ?>
            <link rel="stylesheet" href="<?php echo e(asset('public')); ?>/css/bootstrap.min.css">
        <?php endif; ?>
        <link rel="stylesheet" type="text/css" data-type="aoraeditor-style"
              href="<?php echo e(asset('frontend/infixlmstheme/css/frontend_style.css') . assetVersion()); ?>">

        
        <link rel="stylesheet" href="<?php echo e(asset('frontend/edume')); ?>/css/zeynep.min.css">
        

        

        <link rel="stylesheet" href="<?php echo e(asset('frontend/edume')); ?>/css/style.css"/>
        <link rel="stylesheet" href="<?php echo e(asset('frontend/edume')); ?>/css/dynamic_page.css"/>

    <?php elseif($currentTheme=='kidslms'): ?>
        <link rel="stylesheet" href="<?php echo e(themeAsset('css')); ?>/bootstrap.min.css">
        <link rel="stylesheet" href="<?php echo e(themeAsset('plugins/magnific')); ?>/magnific-popup.css">
        <link rel="stylesheet" href="<?php echo e(themeAsset('plugins/select2')); ?>/select2.min.css">
        
        
        <link rel="stylesheet" href="<?php echo e(themeAsset('css')); ?>/frontend_style.css">
    <?php endif; ?>


    <?php echo $__env->yieldContent('styles'); ?>
    <style>

    </style>
    <script src="<?php echo e(asset('js/common.js')); ?><?php echo e(assetVersion()); ?>"></script>
    <script src="<?php echo e(asset('frontend/infixlmstheme')); ?>/js/common.js<?php echo e(assetVersion()); ?>"></script>

    <script type="text/javascript"
            src="<?php echo e(asset('frontend/infixlmstheme/js/jquery.lazy.min.js')); ?>"></script>


    <link rel="stylesheet" href="<?php echo e(asset('css/preloader.css')); ?>"/>

    <?php if (isset($component)) { $__componentOriginal62bff4316f09998f88f8c57239452682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal62bff4316f09998f88f8c57239452682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.analytics-tool','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('analytics-tool'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal62bff4316f09998f88f8c57239452682)): ?>
<?php $attributes = $__attributesOriginal62bff4316f09998f88f8c57239452682; ?>
<?php unset($__attributesOriginal62bff4316f09998f88f8c57239452682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal62bff4316f09998f88f8c57239452682)): ?>
<?php $component = $__componentOriginal62bff4316f09998f88f8c57239452682; ?>
<?php unset($__componentOriginal62bff4316f09998f88f8c57239452682); ?>
<?php endif; ?>


</head>

<body>
<?php echo $__env->make('preloader', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php if(str_contains(request()->url(), 'chat')): ?>
    <link rel="stylesheet" href="<?php echo e(asset('backend/css/jquery-ui.css')); ?><?php echo e(assetVersion()); ?>"/>
    <link rel="stylesheet" href="<?php echo e(asset('backend/vendors/select2/select2.css')); ?><?php echo e(assetVersion()); ?>"/>
    <link rel="stylesheet" href="<?php echo e(asset('chat/css/style-student.css')); ?><?php echo e(assetVersion()); ?>">
<?php endif; ?>

<?php if(auth()->check() && auth()->user()->role_id == 3 && !str_contains(request()->url(), 'chat')): ?>
    <link rel="stylesheet" href="<?php echo e(asset('chat/css/notification.css')); ?><?php echo e(assetVersion()); ?>">
<?php endif; ?>

<?php if(isModuleActive('WhatsappSupport')): ?>
    <link rel="stylesheet" href="<?php echo e(asset('whatsapp-support/style.css')); ?><?php echo e(assetVersion()); ?>">
<?php endif; ?>

<script>
    window.Laravel = {
        "baseUrl": '<?php echo e(url('/')); ?>' + '/',
        "current_path_without_domain": '<?php echo e(request()->path()); ?>',
        "csrfToken": '<?php echo e(csrf_token()); ?>',
    }
</script>


<script>
    window._locale = '<?php echo e(app()->getLocale()); ?>';
    window._translations = <?php echo $jsonLang??''; ?>

        window.jsLang = function (key, replace) {
        let translation = true

        let json_file = window._translations;
        translation = json_file[key]
            ? json_file[key]
            : key
        $.each(replace, (value, key) => {
            translation = translation.replace(':' + key, value)
        })
        return translation
    }
</script>



<input type="hidden" id="url" value="<?php echo e(url('/')); ?>">
<input type="hidden" name="lat" class="lat" value="<?php echo e(Settings('lat')); ?>">
<input type="hidden" name="lng" class="lng" value="<?php echo e(Settings('lng')); ?>">
<input type="hidden" name="zoom" class="zoom" value="<?php echo e(Settings('zoom_level')); ?>">
<input type="hidden" name="slider_transition_time" id="slider_transition_time"
       value="<?php echo e(Settings('slider_transition_time') ? Settings('slider_transition_time') : 5); ?>">
<input type="hidden" name="base_url" class="base_url" value="<?php echo e(url('/')); ?>">
<input type="hidden" name="csrf_token" class="csrf_token" value="<?php echo e(csrf_token()); ?>">
<?php if(auth()->check()): ?>
    <input type="hidden" name="balance" class="user_balance" value="<?php echo e(auth()->user()->balance); ?>">
<?php endif; ?>
<input type="hidden" name="currency_symbol" class="currency_symbol" value="<?php echo e(Settings('currency_symbol')); ?>">
<input type="hidden" name="app_debug" class="app_debug" value="<?php echo e(env('APP_DEBUG')); ?>">
<div data-aoraeditor="html">
    <?php if(!Settings('mobile_app_only_mode')): ?>
        <?php echo $__env->make(theme('partials._menu'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endif; ?>
    <div id="content-area">
        <?php echo $__env->yieldContent('content'); ?>
    </div>
    <?php if(!Settings('mobile_app_only_mode')): ?>
        <?php echo $__env->make(theme('partials._footer'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endif; ?>
</div>


<script type="text/javascript" src="<?php echo e(asset('js/bootstrap.min.js')); ?>">
</script>
<script type="text/javascript" src="<?php echo e(asset('js/jquery-ui.min.js')); ?>">
</script>
<script type="text/javascript" src="<?php echo e(asset('js/ckeditor.js')); ?>"></script>
<script type="text/javascript"
        src="<?php echo e(asset('js/form-builder.min.js')); ?>"></script>
<script type="text/javascript"
        src="<?php echo e(asset('js/form-render.min.js')); ?>"></script>
<script type="text/javascript" src="<?php echo e(asset('js/aoraeditor.js')); ?>"></script>

<script type="text/javascript"
        src="<?php echo e(asset('js/aoraeditor-components.js')); ?>"></script>


<?php echo $__env->yieldContent('scripts'); ?>


<script type="text/javascript" data-aoraeditor="script">


    setTimeout(function () {
        $('.preloader').fadeOut('hide', function () {
            // $(this).remove();

        });
    }, 0);
</script>
</body>

<input type="hidden" name="lat" class="lat" value="<?php echo e(Settings('lat')); ?>">
<input type="hidden" name="lng" class="lng" value="<?php echo e(Settings('lng')); ?>">
<input type="hidden" name="zoom" class="zoom" value="<?php echo e(Settings('zoom_level')); ?>">


</html>
<?php /**PATH F:\sarvakshetra\Modules/AoraPageBuilder\Resources/views/layouts/master.blade.php ENDPATH**/ ?>