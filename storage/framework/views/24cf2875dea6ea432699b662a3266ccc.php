<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => ''.e(__('messages.invoice_details')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => ''.e(__('messages.invoice_details')).'']); ?>
     <?php $__env->slot('sidebar', null, []); ?> 
        <?php if (isset($component)) { $__componentOriginal2880b66d47486b4bfeaf519598a469d6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2880b66d47486b4bfeaf519598a469d6 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.sidebar','data' => ['active' => 'invoices']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('sidebar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['active' => 'invoices']); ?>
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

    <div class="max-w-lg mx-auto bg-gray-900 p-6 rounded-lg">
        <h2 class="text-2xl text-white mb-4"><?php echo e(__('messages.invoice_details')); ?></h2>
        
        <div class="mb-4">
            <p class="text-white font-semibold"><?php echo e(__('messages.customer')); ?>:</p>
            <p class="text-gray-300"><?php echo e($invoice->customer->name); ?></p>
        </div>
        
        <div class="mb-4">
            <p class="text-white font-semibold"><?php echo e(__('messages.driver')); ?>:</p>
            <p class="text-gray-300"><?php echo e($invoice->driver->name); ?></p>
        </div>

        <div class="mb-4">
            <p class="text-white font-semibold"><?php echo e(__('messages.total_cost')); ?>:</p>
            <p class="text-xl text-blue-400">$<?php echo e(number_format($invoice->total_cost, 2)); ?></p>
        </div>

        <div class="mb-4">
            <p class="text-white font-semibold"><?php echo e(__('messages.paid_amount')); ?>:</p>
            <p class="text-xl text-green-400">$<?php echo e(number_format($invoice->paid, 2)); ?></p>
        </div>

        <div class="mb-4">
            <p class="text-white font-semibold"><?php echo e(__('messages.remaining_amount')); ?>:</p>
            <p class="text-xl text-red-400">$<?php echo e(number_format($invoice->remaining, 2)); ?></p>
        </div>

        <div class="mb-4">
            <p class="text-white font-semibold"><?php echo e(__('messages.status')); ?>:</p>
            <span class="px-3 py-1 text-white rounded 
                <?php echo e($invoice->status == 'paid' ? 'bg-green-500' : ($invoice->status == 'canceled' ? 'bg-red-500' : 'bg-yellow-500')); ?>">
                <?php echo e(ucfirst($invoice->status)); ?>

            </span>
        </div>

        <div class="mb-4">
            <p class="text-white font-semibold"><?php echo e(__('messages.billed_date')); ?>:</p>
            <p class="text-gray-400"><?php echo e($invoice->billed_date); ?></p>
        </div>

        <div class="mb-4">
            <p class="text-white font-semibold"><?php echo e(__('messages.paid_date')); ?>:</p>
            <p class="text-gray-400"><?php echo e($invoice->paid_date ?? __('messages.not_paid_yet')); ?></p>
        </div>

        <div class="mb-4">
            <p class="text-white font-semibold"><?php echo e(__('messages.delivered_date')); ?>:</p>
            <p class="text-gray-400"><?php echo e($invoice->delivered_date ?? __('messages.not_delivered_yet')); ?></p>
        </div>

        <div class="mb-4">
            <p class="text-white font-semibold"><?php echo e(__('messages.description')); ?>:</p>
            <p class="text-gray-300"><?php echo e($invoice->description ?? __('messages.no_description')); ?></p>
        </div>

        <a href="<?php echo e(route('invoices.edit', $invoice->id)); ?>" class="block text-center bg-blue-600 text-white py-2 rounded-lg mt-4"><?php echo e(__('messages.edit_invoice')); ?></a>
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
<?php /**PATH E:\client4\resources\views/invoices/show.blade.php ENDPATH**/ ?>