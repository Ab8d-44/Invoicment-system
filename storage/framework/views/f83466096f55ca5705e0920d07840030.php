<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => ['title' => 'Profile']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Profile']); ?>
    <div class="flex justify-center items-center min-h-screen bg-gradient-to-br from-slate-900 via-gray-900 to-slate-900 px-4">
        <div class="max-w-md w-full bg-slate-800/70 p-8 rounded-xl shadow-2xl backdrop-blur-sm border border-slate-700">
            <h2 class="text-3xl font-bold text-white text-center mb-4">ملفي الشخصي</h2>
            <p class="text-slate-400 text-center mb-6">تفاصيل حسابك</p>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-slate-200 font-semibold">الاسم:</label>
                    <p class="text-white"><?php echo e(auth()->user()->name); ?></p>
                </div>
                <div>
                    <label class="block text-slate-200 font-semibold">البريد الإلكتروني:</label>
                    <p class="text-white"><?php echo e(auth()->user()->email); ?></p>
                </div>
                <div>
                    <label class="block text-slate-200 font-semibold">الدين:</label>
                    <p class="text-white">$<?php echo e(number_format(auth()->user()->customer->debt, 2)); ?></p>
                </div>
            </div>
            
            <div class="mt-6 text-center">
                <a href="<?php echo e(route('profile.edit')); ?>" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    تعديل الملف الشخصي
                </a>
            </div>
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
<?php /**PATH E:\client4\resources\views/profile.blade.php ENDPATH**/ ?>