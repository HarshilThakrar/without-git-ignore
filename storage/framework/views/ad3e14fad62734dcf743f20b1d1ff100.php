<link rel="stylesheet" href="<?php echo e(asset('backend/css/jquery-ui.css')); ?><?php echo e(assetVersion()); ?>"/>

<link rel="stylesheet" href="<?php echo e(asset('backend/vendors/font_awesome/css/all.min.css')); ?><?php echo e(assetVersion()); ?>"/>
<link rel="stylesheet" href="<?php echo e(asset('backend/css/themify-icons.css')); ?><?php echo e(assetVersion()); ?>"/>


<link rel="stylesheet" href="<?php echo e(asset('chat/css/style.css')); ?><?php echo e(assetVersion()); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/preloader.css')); ?><?php echo e(assetVersion()); ?>"/>
<?php if(isModuleActive("WhatsappSupport")): ?>
    <link rel="stylesheet" href="<?php echo e(asset('whatsapp-support/style.css')); ?><?php echo e(assetVersion()); ?>"/>
<?php endif; ?>

<link rel="stylesheet" href="<?php echo e(asset('backend/css/fullcalendar.min.css')); ?><?php echo e(assetVersion()); ?>">

<link rel="stylesheet" href="<?php echo e(asset('backend/css/app.css')); ?><?php echo e(assetVersion()); ?>">



<?php if(isRtl()): ?>
    <link rel="stylesheet" href="<?php echo e(asset('backend/css/backend_style_rtl.css')); ?><?php echo e(assetVersion()); ?>"/>
<?php else: ?>
    <link rel="stylesheet" href="<?php echo e(asset('backend/css/backend_style.css')); ?><?php echo e(assetVersion()); ?>"/>
<?php endif; ?>

<!-- uppy css -->
<link rel="stylesheet" href="<?php echo e(asset('vendor/uppy/uppy.min.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('vendor/uppy/media.css')); ?>">

<?php echo $__env->yieldPushContent('styles'); ?>




<?php /**PATH F:\sarvakshetra\resources\views/backend/partials/style.blade.php ENDPATH**/ ?>