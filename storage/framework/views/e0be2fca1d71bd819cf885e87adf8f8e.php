<?php if(permissionCheck($route)): ?>
    <label class="switch_toggle">
        <input type="checkbox" class="status_enable_disable"
               value="<?php echo e($query->id); ?>"
            <?php echo e($query->status == 1 ? "checked" : ""); ?>><i class="slider round"></i></label>
<?php else: ?>
    <?php echo e($query->status == 1 ? trans('common.Active') : trans('common.Inactive')); ?>

<?php endif; ?>
<?php /**PATH F:\sarvakshetra\resources\views/backend/partials/_td_status.blade.php ENDPATH**/ ?>