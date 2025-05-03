<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => ''.e(__('messages.dashboard')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => ''.e(__('messages.dashboard')).'']); ?>
     <?php $__env->slot('sidebar', null, []); ?> 
        <?php if (isset($component)) { $__componentOriginal2880b66d47486b4bfeaf519598a469d6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2880b66d47486b4bfeaf519598a469d6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.sidebar','data' => ['active' => 'dashboard']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('sidebar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['active' => 'dashboard']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2880b66d47486b4bfeaf519598a469d6)): ?>
<?php $attributes = $__attributesOriginal2880b66d47486b4bfeaf519598a469d6; ?>
<?php unset($__attributesOriginal2880b66d47486b4bfeaf519598a469d6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2880b66d47486b4bfeaf519598a469d6)): ?>
<?php $component = $__componentOriginal2880b66d47486b4bfeaf519598a469d6; ?>
<?php unset($__componentOriginal2880b66d47486b4bfeaf519598a469d6); ?>
<?php endif; ?>
     <?php $__env->endSlot(); ?>

    <div class="mb-6">
        <h1 class="text-3xl sm:text-4xl font-bold text-white mb-2 ml-10"><?php echo e(__('messages.dashboard')); ?></h1>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6 mb-10">
        <div class="md:col-span-2 bg-gray-800 p-4 sm:p-6 rounded-xl shadow-md">
            <h2 class="text-lg sm:text-xl font-semibold text-white mb-2"><?php echo e(__('messages.total_sales')); ?></h2>
            <p class="text-3xl sm:text-4xl font-bold text-[#92E1E2]">$<?php echo e(number_format($totalSales, 2)); ?></p>
        </div>

        <div class="bg-gray-800 p-4 sm:p-6 rounded-xl shadow-md">
            <h2 class="text-lg sm:text-xl font-semibold text-white mb-2"><?php echo e(__('messages.total_customers')); ?></h2>
            <p class="text-2xl sm:text-3xl font-bold text-[#92E1E2]"><?php echo e($totalCustomers); ?></p>
        </div>

        <div class="bg-gray-800 p-4 sm:p-6 rounded-xl shadow-md">
            <h2 class="text-lg sm:text-xl font-semibold text-white mb-2"><?php echo e(__('messages.total_drivers')); ?></h2>
            <p class="text-2xl sm:text-3xl font-bold text-[#92E1E2]"><?php echo e($totalDrivers); ?></p>
        </div>

        <div class="bg-gray-800 p-4 sm:p-6 rounded-xl shadow-md">
            <h2 class="text-lg sm:text-xl font-semibold text-white mb-2"><?php echo e(__('messages.unpaid_customers')); ?></h2>
            <p class="text-2xl sm:text-3xl font-bold text-[#FF6363]"><?php echo e($unpaidCustomers); ?></p>
        </div>

        <div class="bg-gray-800 p-4 sm:p-6 rounded-xl shadow-md">
            <h2 class="text-lg sm:text-xl font-semibold text-white mb-2"><?php echo e(__('messages.total_unpaid')); ?></h2>
            <p class="text-2xl sm:text-3xl font-bold text-[#FF6363]">$<?php echo e(number_format($totalUnpaid, 2)); ?></p>
        </div>

        <div class="md:col-span-2 bg-gray-800 p-4 sm:p-6 rounded-xl shadow-md">
            <h2 class="text-lg sm:text-xl font-semibold text-white mb-2"><?php echo e(__('messages.pending_invoices')); ?></h2>
            <p class="text-2xl sm:text-3xl font-bold text-yellow-400"><?php echo e($pendingInvoices); ?></p>
        </div>

        <div class="bg-gray-800 p-4 sm:p-6 rounded-xl shadow-md">
            <h2 class="text-lg sm:text-xl font-semibold text-white mb-2"><?php echo e(__('messages.completed_invoices')); ?></h2>
            <p class="text-2xl sm:text-3xl font-bold text-green-400"><?php echo e($completedInvoices); ?></p>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal23a33f287873b564aaf305a1526eada4)): ?>
<?php $attributes = $__attributesOriginal23a33f287873b564aaf305a1526eada4; ?>
<?php unset($__attributesOriginal23a33f287873b564aaf305a1526eada4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal23a33f287873b564aaf305a1526eada4)): ?>
<?php $component = $__componentOriginal23a33f287873b564aaf305a1526eada4; ?>
<?php unset($__componentOriginal23a33f287873b564aaf305a1526eada4); ?>
<?php endif; ?>
<?php /**PATH E:\Project\client4\resources\views/dashboard.blade.php ENDPATH**/ ?>