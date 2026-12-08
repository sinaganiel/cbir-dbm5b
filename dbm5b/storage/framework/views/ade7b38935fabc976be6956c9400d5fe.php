<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cari Gambar - CBIR</title>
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

    <div class="max-w-3xl mx-auto py-8 px-4">
        <?php if(session('error')): ?>
            <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded mb-4">
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded mb-4">
                <ul class="list-disc pl-5">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($err); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <h1 class="text-2xl font-bold text-gray-800 mb-1">Cari Gambar Berdasarkan Gambar</h1>
        <p class="text-sm text-gray-600 mb-6">Unggah sebuah gambar, sistem akan mencari gambar yang warnanya paling mirip di database.</p>

        <div class="bg-white p-6 rounded-lg shadow">
            <form action="<?php echo e(route('images.search')); ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
                <?php echo csrf_field(); ?>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Gambar Query</label>
                    <input type="file" name="query_image" accept="image/jpeg,image/png" required class="w-full border border-gray-300 rounded px-3 py-2 bg-gray-50">
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="inline-flex items-center justify-center h-10 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-5 rounded shadow transition">
                        Cari Gambar Mirip
                    </button>
                    <a href="<?php echo e(route('images.index')); ?>" class="inline-flex items-center justify-center h-10 bg-gray-300 hover:bg-gray-400 text-gray-800 text-sm font-semibold px-5 rounded transition">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html><?php /**PATH C:\Users\sinag\Herd\dbm5b\resources\views/images/search.blade.php ENDPATH**/ ?>