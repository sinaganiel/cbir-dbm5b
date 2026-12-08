<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pencarian - CBIR</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <nav class="bg-blue-600 text-white px-8 py-4 shadow flex justify-between items-center">
        <a href="<?php echo e(route('images.index')); ?>" class="text-xl font-bold">CBIR Gambar</a>
        <div class="space-x-5 text-sm font-semibold">
            <a href="<?php echo e(route('images.index')); ?>" class="hover:underline">Daftar Gambar</a>
            <a href="<?php echo e(route('images.create')); ?>" class="hover:underline">Tambah Gambar</a>
            <a href="<?php echo e(route('images.search.form')); ?>" class="underline">Cari Gambar</a>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto py-8 px-4">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">Hasil Pencarian</h1>

        <div class="bg-white p-4 rounded-lg shadow inline-block mb-5">
            <p class="text-sm font-bold text-gray-700 mb-2">Gambar query:</p>
            <img src="<?php echo e($queryPreview); ?>" alt="Gambar Query" class="w-48 h-48 object-cover rounded border">
        </div>

        <div class="mb-6">
            <a href="<?php echo e(route('images.search.form')); ?>" class="inline-flex items-center justify-center h-10 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-5 rounded shadow transition">
                Cari Lagi
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-5">
            <?php $__empty_1 = true; $__currentLoopData = $results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $result): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $badgeColor = match($result['label']) {
                        'Hampir identik' => 'bg-blue-600 text-white',
                        'Sangat mirip'   => 'bg-green-600 text-white',
                        'Cukup mirip'    => 'bg-amber-500 text-white',
                        default          => 'bg-gray-500 text-white',
                    };
                ?>
                <div class="bg-white rounded-lg shadow overflow-hidden border flex flex-col">
                    <img src="<?php echo e(asset('storage/' . $result['image']->image_path)); ?>" alt="<?php echo e($result['image']->name); ?>" class="w-full h-44 object-cover">
                    <div class="p-4 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="font-bold text-gray-800 text-base mb-1">#<?php echo e($loop->iteration); ?> <?php echo e($result['image']->name); ?></h3>
                            <p class="text-sm text-gray-700 mb-2">
                                Skor: <strong><?php echo e(number_format($result['score'] * 100, 2)); ?>%</strong>
                            </p>
                        </div>
                        <div>
                            <span class="inline-block px-2.5 py-1 text-xs font-semibold rounded <?php echo e($badgeColor); ?>">
                                <?php echo e($result['label']); ?>

                            </span>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-span-4 bg-white p-6 rounded-lg shadow text-gray-600">
                    Tidak ada gambar di database yang sudah memiliki fitur. Tambahkan gambar terlebih dahulu.
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html><?php /**PATH C:\Users\sinag\Herd\dbm5b\resources\views/images/results.blade.php ENDPATH**/ ?>