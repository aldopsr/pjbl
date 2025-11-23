<?php $__env->startSection('title', 'Manajemen Pesanan - DISHINE Admin'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex items-center space-x-4">
            <div class="bg-gradient-to-r from-[#CC8650] to-[#D4BA98] p-4 rounded-2xl shadow-lg">
                <i data-lucide="shopping-bag" class="w-8 h-8 text-white"></i>
            </div>
            <div>
                <h1 class="text-4xl font-bold text-gray-800">Manajemen Pesanan</h1>
                <p class="text-gray-600 mt-1">Kelola dan pantau semua pesanan pelanggan</p>
            </div>
        </div>
    </div>

    <!-- Card Putih untuk Tabel -->
    <div class="bg-white rounded-2xl shadow-md overflow-hidden">
        
        <!-- Form Filter dengan Gradient Header -->
        <div class="bg-gradient-to-r from-[#CC8650] to-[#D4BA98] px-6 py-6">            
            <form action="<?php echo e(route('admin.orders')); ?>" method="GET">
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                    
                    <!-- Filter Nama Pelanggan -->
                    <div class="md:col-span-2">
                        <label for="search_nama" class="block text-sm font-semibold text-white mb-2">Nama Pelanggan</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i data-lucide="user-search" class="w-5 h-5 text-gray-400"></i>
                            </div>
                            <input type="text" name="search_nama" id="search_nama" 
                                   class="w-full border-2 border-white border-opacity-30 bg-white rounded-xl pl-10 pr-4 py-3 text-sm focus:border-white focus:ring focus:ring-white focus:ring-opacity-30 transition-all" 
                                   placeholder="Ketik nama pelanggan..."
                                   value="<?php echo e($filters['search_nama'] ?? ''); ?>">
                        </div>
                    </div>

                    <!-- Filter Tanggal Mulai -->
                    <div>
                        <label for="tanggal_mulai" class="block text-sm font-semibold text-white mb-2">Dari Tanggal</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i data-lucide="calendar" class="w-5 h-5 text-gray-400"></i>
                            </div>
                            <input type="date" name="tanggal_mulai" id="tanggal_mulai" 
                                   class="w-full border-2 border-white border-opacity-30 bg-white rounded-xl pl-10 pr-4 py-3 text-sm focus:border-white focus:ring focus:ring-white focus:ring-opacity-30 transition-all"
                                   value="<?php echo e($filters['tanggal_mulai'] ?? ''); ?>">
                        </div>
                    </div>

                    <!-- Filter Tanggal Selesai -->
                    <div>
                        <label for="tanggal_selesai" class="block text-sm font-semibold text-white mb-2">Sampai Tanggal</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i data-lucide="calendar" class="w-5 h-5 text-gray-400"></i>
                            </div>
                            <input type="date" name="tanggal_selesai" id="tanggal_selesai" 
                                   class="w-full border-2 border-white border-opacity-30 bg-white rounded-xl pl-10 pr-4 py-3 text-sm focus:border-white focus:ring focus:ring-white focus:ring-opacity-30 transition-all"
                                   value="<?php echo e($filters['tanggal_selesai'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <!-- Tombol Aksi -->
                    <div class="flex space-x-2">
                        <button type="submit" class="flex-1 bg-white text-[#CC8650] px-4 py-3 rounded-xl hover:shadow-lg font-bold text-sm flex items-center justify-center transition-all">
                            <i data-lucide="search" class="w-4 h-4 mr-2"></i>
                            Filter
                        </button>
                        <a href="<?php echo e(route('admin.orders')); ?>" class="flex-1 bg-[#8B6F47] text-white px-4 py-3 rounded-xl hover:bg-[#725a38] font-semibold text-sm flex items-center justify-center transition-all">
                            <i data-lucide="x" class="w-4 h-4 mr-1"></i>
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Info Bar -->
        <div class="bg-gradient-to-r from-[#EBE6E6] to-[#F0E7DB] px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2 text-gray-700">
                    <i data-lucide="package" class="w-5 h-5 text-[#AE8B56]"></i>
                    <span class="text-sm font-semibold">Total Pesanan: <span class="text-[#CC8650] font-bold"><?php echo e($orders->total()); ?></span></span>
                </div>
                <?php if(request()->has('search_nama') || request()->has('tanggal_mulai')): ?>
                    <span class="text-sm text-gray-600">
                        <i data-lucide="filter" class="w-4 h-4 inline"></i>
                        Filter aktif
                    </span>
                <?php endif; ?>
            </div>
        </div>

        <!-- Tabel Pesanan -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                            No. Pesanan
                        </th>
                        <th class="px-4 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                            Tanggal
                        </th>
                        <th class="px-4 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                            Pelanggan
                        </th>
                        <th class="px-4 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                            Items
                        </th>
                        <th class="px-4 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                            Total
                        </th>
                        <th class="px-4 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                            Status
                        </th>
                        <th class="px-4 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    
                    <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gradient-to-r hover:from-[#F0E7DB] hover:to-transparent transition-all duration-150">
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="bg-[#CC8650] bg-opacity-10 p-2 rounded-lg mr-3">
                                        <i data-lucide="file-text" class="w-4 h-4 text-[#CC8650]"></i>
                                    </div>
                                    <div>
                                        <span class="font-bold text-gray-900 block">ORD-<?php echo e($order->id); ?></span>
                                        <span class="text-xs text-gray-500"><?php echo e($order->no_resi ? 'Resi: ' . $order->no_resi : 'Belum ada resi'); ?></span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="flex items-center text-sm text-gray-700">
                                    <i data-lucide="calendar-days" class="w-4 h-4 mr-2 text-[#AE8B56]"></i>
                                    <div>
                                        <span class="font-medium block"><?php echo e(\Carbon\Carbon::parse($order->tanggal_pesan)->format('d M Y')); ?></span>
                                        <span class="text-xs text-gray-500"><?php echo e(\Carbon\Carbon::parse($order->tanggal_pesan)->format('H:i')); ?></span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 rounded-full flex items-center justify-center bg-gradient-to-br from-[#CC8650] to-[#D4BA98] text-white font-bold mr-3 shadow-sm">
                                        <?php echo e(substr($order->user->nama ?? 'U', 0, 1)); ?>

                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-gray-900"><?php echo e($order->user->nama ?? 'User Dihapus'); ?></p>
                                        <p class="text-xs text-gray-500 truncate max-w-[120px]"><?php echo e($order->user->email ?? '-'); ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-center">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-gradient-to-r from-[#D4BA98] to-[#D0B682] text-white shadow-sm">
                                    <i data-lucide="package-2" class="w-3 h-3 mr-1"></i>
                                    <?php echo e($order->orderItems->sum('jumlah')); ?>

                                </span>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span class="text-base font-bold text-gray-900">
                                    Rp<?php echo e(number_format($order->total_harga, 0, ',', '.')); ?>

                                </span>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <?php if($order->status == 'selesai'): ?>
                                    <span class="inline-flex items-center px-3 py-1 text-xs font-bold rounded-full bg-green-100 text-green-800 border border-green-200">
                                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                                        Selesai
                                    </span>
                                <?php elseif($order->status == 'dibatalkan'): ?>
                                    <span class="inline-flex items-center px-3 py-1 text-xs font-bold rounded-full bg-red-100 text-red-800 border border-red-200">
                                        <span class="w-2 h-2 bg-red-500 rounded-full mr-2"></span>
                                        Dibatalkan
                                    </span>
                                <?php elseif($order->status == 'dikirim'): ?>
                                    <span class="inline-flex items-center px-3 py-1 text-xs font-bold rounded-full bg-blue-100 text-blue-800 border border-blue-200">
                                        <span class="w-2 h-2 bg-blue-500 rounded-full mr-2"></span>
                                        Dikirim
                                    </span>
                                <?php elseif($order->status == 'diproses'): ?>
                                    <span class="inline-flex items-center px-3 py-1 text-xs font-bold rounded-full bg-yellow-100 text-yellow-800 border border-yellow-200">
                                        <span class="w-2 h-2 bg-yellow-500 rounded-full mr-2"></span>
                                        Diproses
                                    </span>
                                <?php elseif($order->status == 'menunggu_verifikasi'): ?>
                                    <span class="inline-flex items-center px-3 py-1 text-xs font-bold rounded-full bg-orange-100 text-orange-800 border border-orange-200">
                                        <span class="w-2 h-2 bg-orange-500 rounded-full mr-2"></span>
                                        Menunggu Verifikasi
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center px-3 py-1 text-xs font-bold rounded-full bg-gray-100 text-gray-800 border border-gray-200">
                                        <span class="w-2 h-2 bg-gray-500 rounded-full mr-2"></span>
                                        <?php echo e(ucwords(str_replace('_', ' ', $order->status))); ?>

                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="flex space-x-2">
                                    <a href="<?php echo e(route('admin.orders.show', $order->id)); ?>" 
                                       class="inline-flex items-center px-3 py-2 bg-[#AE8B56] text-white text-xs font-semibold rounded-lg hover:bg-[#8B6F47] transition-all">
                                        <i data-lucide="eye" class="w-3 h-3 mr-1"></i>
                                        Detail
                                    </a>
                                    <?php if($order->status == 'menunggu_verifikasi'): ?>
                                        <button onclick="updateStatus(<?php echo e($order->id); ?>, 'diproses')" 
                                                class="inline-flex items-center px-3 py-2 bg-green-600 text-white text-xs font-semibold rounded-lg hover:bg-green-700 transition-all">
                                            <i data-lucide="check" class="w-3 h-3 mr-1"></i>
                                            Verifikasi
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="text-center py-16">
                                <div class="flex flex-col items-center">
                                    <?php if(request()->has('search_nama') || request()->has('tanggal_mulai')): ?>
                                        <div class="bg-[#F0E7DB] p-6 rounded-full mb-4">
                                            <i data-lucide="search-x" class="w-16 h-16 text-[#AE8B56]"></i>
                                        </div>
                                        <h3 class="text-xl font-bold text-gray-700 mb-2">Tidak Ada Hasil</h3>
                                        <p class="text-gray-500 mb-4">Tidak ada pesanan yang cocok dengan filter Anda.</p>
                                        <a href="<?php echo e(route('admin.orders')); ?>" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-[#CC8650] to-[#D4BA98] text-white rounded-xl font-semibold hover:shadow-lg transition-all">
                                            <i data-lucide="x" class="w-4 h-4 mr-2"></i>
                                            Hapus Filter
                                        </a>
                                    <?php else: ?>
                                        <div class="bg-[#F0E7DB] p-6 rounded-full mb-4">
                                            <i data-lucide="inbox" class="w-16 h-16 text-[#AE8B56]"></i>
                                        </div>
                                        <h3 class="text-xl font-bold text-gray-700 mb-2">Belum Ada Pesanan</h3>
                                        <p class="text-gray-500">Belum ada pesanan yang masuk dari pelanggan.</p>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                    
                </tbody>
            </table>
        </div>

        <!-- Footer Tabel (Pagination) -->
        <?php if($orders->hasPages()): ?>
            <div class="bg-gradient-to-r from-[#EBE6E6] to-[#F0E7DB] px-6 py-4 border-t border-gray-200">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="text-sm text-gray-600">
                        Menampilkan <span class="font-bold text-[#CC8650]"><?php echo e($orders->firstItem()); ?></span> - 
                        <span class="font-bold text-[#CC8650]"><?php echo e($orders->lastItem()); ?></span> dari 
                        <span class="font-bold text-[#CC8650]"><?php echo e($orders->total()); ?></span> pesanan
                    </div>
                    <div class="flex items-center space-x-2">
                        <?php echo e($orders->links('vendor.pagination.tailwind-custom')); ?>

                    </div>
                </div>
            </div>
        <?php endif; ?>

    </div>

    <!-- Script untuk inisialisasi Lucide Icons dan fungsi lainnya -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            lucide.createIcons();
        });

        // Fungsi untuk update status pesanan
        async function updateStatus(orderId, newStatus) {
            if (!confirm('Apakah Anda yakin ingin mengubah status pesanan ini?')) {
                return;
            }

            try {
                const response = await fetch(`/admin/orders/${orderId}/status`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                    },
                    body: JSON.stringify({
                        status: newStatus
                    })
                });

                const result = await response.json();

                if (response.ok) {
                    alert('Status pesanan berhasil diupdate!');
                    location.reload();
                } else {
                    alert(result.message || 'Gagal mengupdate status pesanan');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat mengupdate status pesanan');
            }
        }
    </script>

    <style>
        /* Custom styling untuk pagination */
        .pagination {
            display: flex;
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .page-item {
            margin: 0 2px;
        }
        
        .page-link {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 40px;
            height: 40px;
            padding: 0 12px;
            border: 1px solid #d1d5db;
            border-radius: 10px;
            background: white;
            color: #6b7280;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s;
        }
        
        .page-link:hover {
            background: #f3f4f6;
            border-color: #9ca3af;
        }
        
        .page-item.active .page-link {
            background: linear-gradient(135deg, #CC8650, #D4BA98);
            border-color: #CC8650;
            color: white;
        }
        
        .page-item.disabled .page-link {
            background: #f9fafb;
            color: #d1d5db;
            cursor: not-allowed;
        }
    </style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Aulia\dataD\KULIAH\PJBL\dishine\resources\views/admin/orders.blade.php ENDPATH**/ ?>