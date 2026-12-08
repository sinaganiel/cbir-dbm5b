<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Gambar - CBIR</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <nav class="bg-blue-600 text-white px-8 py-4 shadow">
        <a href="<?php echo e(route('images.index')); ?>" class="text-xl font-bold">CBIR Gambar</a>
    </nav>

    <div class="max-w-6xl mx-auto py-8 px-4">
        <?php if(session('success')): ?>
            <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded mb-4">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded mb-4">
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Daftar Gambar</h1>
            <div class="flex flex-wrap items-center gap-2">
                <form action="<?php echo e(route('images.reindex')); ?>" method="POST" class="m-0 flex">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="inline-flex items-center justify-center h-10 bg-gray-600 hover:bg-gray-700 text-white text-sm font-semibold px-4 rounded shadow transition">
                        Reindex Fitur
                    </button>
                </form>
                <a href="<?php echo e(route('images.search.form')); ?>" class="inline-flex items-center justify-center h-10 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-4 rounded shadow transition">
                    Cari Gambar
                </a>
                <a href="<?php echo e(route('images.create')); ?>" class="inline-flex items-center justify-center h-10 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 rounded shadow transition">
                    + Tambah Gambar
                </a>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-blue-100 text-gray-800 border-b">
                    <tr>
                        <th class="py-3 px-4">No</th>
                        <th class="py-3 px-4">Gambar</th>
                        <th class="py-3 px-4">Nama</th>
                        <th class="py-3 px-4">Deskripsi</th>
                        <th class="py-3 px-4">Status Fitur</th>
                        <th class="py-3 px-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php $__empty_1 = true; $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50">
                            <td class="py-3 px-4"><?php echo e($loop->iteration); ?></td>
                            <td class="py-3 px-4">
                                <img src="<?php echo e(asset('storage/' . $image->image_path)); ?>" alt="<?php echo e($image->name); ?>" class="w-24 h-24 object-cover rounded border">
                            </td>
                            <td class="py-3 px-4 font-medium text-gray-800"><?php echo e($image->name); ?></td>
                            <td class="py-3 px-4 text-gray-600"><?php echo e($image->description); ?></td>
                            <td class="py-3 px-4">
                                <?php if($image->features): ?>
                                    <span class="inline-block px-3 py-1 text-xs font-bold rounded-full bg-green-100 text-green-800 whitespace-nowrap">
                                        <?php echo e(count($image->features)); ?> fitur
                                    </span>
                                <?php else: ?>
                                    <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full bg-gray-200 text-gray-700 whitespace-nowrap">
                                        Belum ada
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-1.5">
                                    <a href="<?php echo e(route('images.show', $image)); ?>" class="inline-flex items-center justify-center h-8 bg-cyan-500 hover:bg-cyan-600 text-white text-xs font-semibold px-3 rounded transition">Detail</a>
                                    <a href="<?php echo e(route('images.edit', $image)); ?>" class="inline-flex items-center justify-center h-8 bg-amber-400 hover:bg-amber-500 text-gray-900 text-xs font-semibold px-3 rounded transition">Edit</a>
                                    <form action="<?php echo e(route('images.destroy', $image)); ?>" method="POST" class="m-0 flex" onsubmit="return confirm('Yakin ingin menghapus gambar ini?')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="inline-flex items-center justify-center h-8 bg-red-500 hover:bg-red-600 text-white text-xs font-semibold px-3 rounded transition">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="py-6 text-center text-gray-500">Belum ada gambar.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html><?php /**PATH C:\Users\sinag\Herd\dbm5b\resources\views/images/index.blade.php ENDPATH**/ ?>