<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => ''.e(__('messages.invoices')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => ''.e(__('messages.invoices')).'']); ?>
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

    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
        <h1 class="text-2xl md:text-3xl font-bold text-white  ml-10"><?php echo e(__('messages.invoices')); ?></h1>

        <form method="GET" action="<?php echo e(route('invoices.filter')); ?>" class="flex flex-col sm:flex-row sm:items-center gap-2">
            <?php echo csrf_field(); ?>
            <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                placeholder="<?php echo e(__('messages.search')); ?>"
                class="px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-400 w-full sm:w-auto" />

            <input type="number" name="total_cost_min" value="<?php echo e(request('total_cost_min')); ?>"
                placeholder="<?php echo e(__('messages.from')); ?>"
                class="px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-400 w-full sm:w-24" />

            <input type="number" name="total_cost_max" value="<?php echo e(request('total_cost_max')); ?>"
                placeholder="<?php echo e(__('messages.to')); ?>"
                class="px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-400 w-full sm:w-24" />

            <button type="submit"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 w-full sm:w-auto">
                <?php echo e(__('messages.search')); ?>

            </button>
        </form>

        <a href="<?php echo e(route('invoices.create')); ?>"
            class="px-4 py-2 bg-blue-600 text-white rounded-lg w-full sm:w-auto text-center">
            <?php echo e(__('messages.add_invoice')); ?>

        </a>
    </div>

    <div class="overflow-x-auto">
        <?php if (isset($component)) { $__componentOriginal163c8ba6efb795223894d5ffef5034f5 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal163c8ba6efb795223894d5ffef5034f5 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.table','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
             <?php $__env->slot('head', null, []); ?> 
                <th class="px-4 py-2 text-left whitespace-nowrap"><?php echo e(__('messages.customer')); ?></th>
                <th class="px-4 py-2 text-left whitespace-nowrap"><?php echo e(__('messages.driver')); ?></th>
                <th class="px-4 py-2 text-left whitespace-nowrap"><?php echo e(__('messages.total_cost')); ?></th>
                <th class="px-4 py-2 text-left whitespace-nowrap"><?php echo e(__('messages.paid')); ?></th>
                <th class="px-4 py-2 text-left whitespace-nowrap"><?php echo e(__('messages.remaining')); ?></th>
                <th class="px-4 py-2 text-left whitespace-nowrap"><?php echo e(__('messages.status')); ?></th>
                <th class="px-4 py-2 text-left whitespace-nowrap"><?php echo e(__('messages.billed_date')); ?></th>
                <th class="px-4 py-2 text-left whitespace-nowrap"><?php echo e(__('messages.actions')); ?></th>
             <?php $__env->endSlot(); ?>
             <?php $__env->slot('body', null, []); ?> 
                <?php $__empty_1 = true; $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="px-4 py-2"><?php echo e($invoice->customer->name); ?></td>
                        <td class="px-4 py-2"><?php echo e($invoice->driver->name); ?></td>
                        <td class="px-4 py-2 text-blue-400">$<?php echo e(number_format($invoice->total_cost, 2)); ?></td>
                        <td class="px-4 py-2 text-green-500">$<?php echo e(number_format($invoice->paid, 2)); ?></td>
                        <td class="px-4 py-2 text-red-500">$<?php echo e(number_format($invoice->remaining, 2)); ?></td>
                        <td class="px-4 py-2">
                            <span class="px-2 py-1 text-white rounded <?php echo e($invoice->status == 'paid' ? 'bg-green-500' : 'bg-red-500'); ?>">
                                <?php echo e(ucfirst($invoice->status)); ?>

                            </span>
                        </td>
                        <td class="px-4 py-2"><?php echo e($invoice->created_at->format('Y-m-d')); ?></td>
                        <td class="px-4 py-2 space-x-2">
                            <a href="<?php echo e(route('invoices.show', $invoice->id)); ?>"
                                class="inline-block px-3 py-1 bg-green-500 text-white rounded"><?php echo e(__('messages.show')); ?></a>

                            <a href="<?php echo e(route('invoices.edit', $invoice->id)); ?>"
                                class="inline-block px-3 py-1 bg-yellow-500 text-white rounded"><?php echo e(__('messages.edit')); ?></a>

                            <form action="<?php echo e(route('invoices.destroy', $invoice->id)); ?>" method="POST" class="inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit"
                                    class="px-3 py-1 bg-red-600 text-white rounded"><?php echo e(__('messages.delete')); ?></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8" class="text-center px-4 py-2 text-gray-400">
                            <?php echo e(__('messages.no_results')); ?>

                        </td>
                    </tr>
                <?php endif; ?>
             <?php $__env->endSlot(); ?>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal163c8ba6efb795223894d5ffef5034f5)): ?>
<?php $attributes = $__attributesOriginal163c8ba6efb795223894d5ffef5034f5; ?>
<?php unset($__attributesOriginal163c8ba6efb795223894d5ffef5034f5); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal163c8ba6efb795223894d5ffef5034f5)): ?>
<?php $component = $__componentOriginal163c8ba6efb795223894d5ffef5034f5; ?>
<?php unset($__componentOriginal163c8ba6efb795223894d5ffef5034f5); ?>
<?php endif; ?>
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
<?php /**PATH E:\Project\client4\resources\views/invoices/index.blade.php ENDPATH**/ ?>