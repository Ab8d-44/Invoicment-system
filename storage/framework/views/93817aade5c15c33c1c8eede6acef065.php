<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>

    <?php $__env->startSection('content'); ?>
    <div class="p-4 sm:p-6 text-white">
        <h2 class="text-xl sm:text-2xl font-bold mb-4">
            Invoices for <?php echo e(\Carbon\Carbon::parse($date)->format('F j, Y')); ?>

        </h2>
    
        <?php if($invoices->isEmpty()): ?>
            <p class="text-gray-400">No invoices found for this date.</p>
        <?php else: ?>
            <div class="bg-gray-800 rounded-xl p-4 shadow-lg overflow-x-auto">
                <table class="min-w-full text-left text-white text-sm sm:text-base">
                    <thead class="text-indigo-400">
                        <tr>
                            <th class="p-2 whitespace-nowrap">ID</th>
                            <th class="p-2 whitespace-nowrap">Customer</th>
                            <th class="p-2 whitespace-nowrap">Amount</th>
                            <th class="p-2 whitespace-nowrap">Status</th>
                            <th class="p-2 whitespace-nowrap">Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="border-b border-gray-700 hover:bg-gray-700">
                                <td class="p-2 whitespace-nowrap"><?php echo e($invoice->id); ?></td>
                                <td class="p-2 whitespace-nowrap"><?php echo e($invoice->customer->name ?? 'N/A'); ?></td>
                                <td class="p-2 whitespace-nowrap">$<?php echo e(number_format($invoice->amount, 2)); ?></td>
                                <td class="p-2 whitespace-nowrap">
                                    <span class="inline-block px-2 py-1 rounded 
                                        <?php echo e($invoice->status === 'paid' ? 'bg-green-600' : 'bg-yellow-500'); ?>">
                                        <?php echo e(ucfirst($invoice->status)); ?>

                                    </span>
                                </td>
                                <td class="p-2 whitespace-nowrap"><?php echo e($invoice->created_at->format('H:i A')); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
    <?php $__env->stopSection(); ?>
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
<?php /**PATH E:\Project\client4\resources\views/invoices/bydate.blade.php ENDPATH**/ ?>