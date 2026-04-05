
<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
    <p class="text-gray-500 text-sm mt-0.5">Welcome back, <?php echo e(auth()->user()->name); ?>!</p>
</div>


<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-200 p-6">
        <p class="text-gray-500 text-sm">Total Sales</p>
        <p class="text-3xl font-bold text-gray-900 mt-1">₱<?php echo e(number_format($totalSales, 2)); ?></p>
    </div>
    <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-200 p-6">
        <p class="text-gray-500 text-sm">Total Orders</p>
        <p class="text-3xl font-bold text-gray-900 mt-1"><?php echo e($totalOrders); ?></p>
    </div>
    <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-200 p-6">
        <p class="text-gray-500 text-sm">Today's Sales</p>
        <p class="text-3xl font-bold text-gray-900 mt-1">₱<?php echo e(number_format($todaySales, 2)); ?></p>
    </div>
    <?php if($isAdmin): ?>
    <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-200 p-6">
        <p class="text-gray-500 text-sm">Total Users</p>
        <p class="text-3xl font-bold text-gray-900 mt-1"><?php echo e($totalUsers); ?></p>
    </div>
    <?php endif; ?>
</div>


<div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-200 p-6">
    <h3 class="text-lg font-semibold mb-4">Recent Transactions</h3>
    <table class="w-full text-sm">
        <thead>
            <tr class="text-left border-b border-gray-100">
                <th class="pb-3 text-xs font-bold text-gray-500 uppercase tracking-wide">Product</th>
                <?php if($isAdmin): ?>
                <th class="pb-3 text-xs font-bold text-gray-500 uppercase tracking-wide">Cashier</th>
                <?php endif; ?>
                <th class="pb-3 text-xs font-bold text-gray-500 uppercase tracking-wide">Quantity</th>
                <th class="pb-3 text-xs font-bold text-gray-500 uppercase tracking-wide">Total</th>
                <th class="pb-3 text-xs font-bold text-gray-500 uppercase tracking-wide">Date</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            <?php $__empty_1 = true; $__currentLoopData = $recent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="hover:bg-gray-50">
                <td class="py-3 font-medium text-gray-900"><?php echo e($transaction->product->name ?? 'N/A'); ?></td>
                <?php if($isAdmin): ?>
                <td class="py-3 text-gray-600"><?php echo e($transaction->user->name ?? 'N/A'); ?></td>
                <?php endif; ?>
                <td class="py-3 text-gray-600"><?php echo e($transaction->qty); ?></td>
                <td class="py-3 font-semibold text-indigo-700">₱<?php echo e(number_format($transaction->total, 2)); ?></td>
                <td class="py-3 text-gray-500"><?php echo e($transaction->created_at->format('M d, Y')); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="5" class="py-8 text-center text-gray-400">No recent transactions.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\acer\easyvend\resources\views/dashboard/index.blade.php ENDPATH**/ ?>