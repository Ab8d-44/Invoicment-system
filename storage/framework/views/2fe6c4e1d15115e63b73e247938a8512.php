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
    <div class="p-6 text-white">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-3xl font-bold text-indigo-400">Invoices Calendar</h1>
        </div>
        
        <div class="bg-gray-900 p-6 rounded-xl shadow-lg">
            <div class="grid grid-cols-7 gap-4 text-center text-indigo-300 font-semibold mb-4">
            <?php $__currentLoopData = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div><?php echo e($day); ?></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <?php
            use Carbon\Carbon;

            $currentDate = isset($month) ? Carbon::parse($month) : Carbon::now();
            $startOfMonth = $currentDate->copy()->startOfMonth();
            $endOfMonth = $currentDate->copy()->endOfMonth();

            $startDayOfWeek = $startOfMonth->dayOfWeek;
            $daysInMonth = $endOfMonth->day;

            $today = Carbon::today();
        ?>

<div class="grid grid-cols-7 gap-4">
            
            <?php for($i = 0; $i < $startDayOfWeek; $i++): ?>
            <div></div>
            <?php endfor; ?>
            
            
            <?php for($day = 1; $day <= $daysInMonth; $day++): ?>
            <?php
                    $date = $currentDate->copy()->day($day);
                    $isToday = $date->isSameDay($today);
                ?>

<a 
                    href="<?php echo e(route('invoices.byDate', $date->format('Y-m-d'))); ?>"
                    class="p-4 rounded-xl transition-all cursor-pointer text-white flex items-center justify-center
                    <?php echo e($isToday ? 'bg-indigo-600 font-bold text-white shadow-lg' : 'bg-gray-800 hover:bg-indigo-500 hover:text-white'); ?>"
                    >
                    <?php echo e($day); ?>

                </a>
            <?php endfor; ?>
        </div>

        <div class="flex justify-between mt-8">
            <a href="<?php echo e(route('calendar', ['month' => $currentDate->copy()->subMonth()->format('Y-m')])); ?>"
            class="text-indigo-400 hover:underline">&larr; Previous</a>
            <a href="<?php echo e(route('calendar', ['month' => $currentDate->copy()->addMonth()->format('Y-m')])); ?>"
            class="text-indigo-400 hover:underline">Next &rarr;</a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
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
<?php /**PATH E:\client4\resources\views/invoices/calendar.blade.php ENDPATH**/ ?>