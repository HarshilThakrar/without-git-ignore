<?php if(isset($result)): ?>
    <div class="row">
        <?php $__currentLoopData = $result; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $instructor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="single_instractor mb_30">
                    <div class="thumb">
                        <a href="<?php echo e(route('instructorDetails',[$instructor->id,Str::slug($instructor->name,'-')])); ?>">
                            <img src="<?php echo e(getProfileImage($instructor->image,$instructor->name)); ?>" alt="">
                        </a>
                        <?php if(!Settings('hide_social_share_btn') =='1'): ?>
                            <ul class="instructor_social-links">
                                <li><a href="<?php echo e($instructor->facebook); ?>"><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href="<?php echo e($instructor->twitter); ?>"><i class="fab fa-twitter"></i></a></li>
                                <li><a href="<?php echo e($instructor->linkedin); ?>"><i class="fab fa-linkedin-in"></i></a></li>
                                <li><a href="<?php echo e($instructor->youtube); ?>"><i class="fab fa-instagram"></i></a></li>
                            </ul>
                        <?php endif; ?>
                    </div>
                    <a href="<?php echo e(route('instructorDetails',[$instructor->id,Str::slug($instructor->name,'-')])); ?>">
                        <h3 class="member-name"><?php echo e($instructor->name); ?></h3></a>
                    <div class="designation"><?php echo e($instructor->headline); ?></div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php if(isset($has_pagination)): ?>
        <div class="row">
            <?php if($result->hasPages()): ?>
                <div class="pagination-wrapper">
                    <?php echo e($result->links(theme('partials._new_pagination'))); ?>

                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
<?php endif; ?>
<?php /**PATH F:\sarvakshetra\resources\views/frontend/infixlmstheme/snippets/components/_single_instructor.blade.php ENDPATH**/ ?>