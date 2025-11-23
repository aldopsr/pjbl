<?php $__env->startSection('title', 'Detail Pesanan ORD-' . $order->id . ' - DISHINE Admin'); ?>

<?php $__env->startSection('content'); ?>
    
    <!-- Back Button -->
    <a href="<?php echo e(route('admin.orders')); ?>" 
       class="inline-flex items-center space-x-2 text-[#8B6F47] hover:text-[#CC8650] font-semibold mb-6 transition-colors group">
        <i data-lucide="arrow-left" class="w-5 h-5 group-hover:-translate-x-1 transition-transform"></i>
        <span>Kembali ke Daftar Pesanan</span>
    </a>

    <!-- Main Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left Column (2/3) -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Order Header Card -->
            <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                <div class="bg-gradient-to-r from-[#CC8650] to-[#D4BA98] px-8 py-6">
                    <div class="flex flex-col lg:flex-row lg:justify-between lg:items-start gap-4">
                        <div>
                            <div class="flex items-center space-x-3 mb-2">
                                <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                                    <i data-lucide="file-text" class="w-6 h-6 text-white"></i>
                                </div>
                                <h1 class="text-3xl font-bold text-white">Pesanan #<?php echo e($order->id); ?></h1>
                            </div>
                            <div class="flex items-center space-x-4 text-sm text-white opacity-90">
                                <div class="flex items-center space-x-1">
                                    <i data-lucide="calendar" class="w-4 h-4"></i>
                                    <span><?php echo e(\Carbon\Carbon::parse($order->tanggal_pesan)->format('d M Y')); ?></span>
                                </div>
                                <div class="flex items-center space-x-1">
                                    <i data-lucide="clock" class="w-4 h-4"></i>
                                    <span><?php echo e(\Carbon\Carbon::parse($order->tanggal_pesan)->format('H:i')); ?></span>
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <?php if($order->status == 'selesai'): ?>
                                <span class="inline-flex items-center px-4 py-2 text-sm font-bold rounded-full bg-green-100 text-green-800 border border-green-200 shadow-sm">
                                    <span class="w-2 h-2 bg-green-500 rounded-full mr-2 animate-pulse"></span>
                                    Selesai
                                </span>
                            <?php elseif($order->status == 'dibatalkan'): ?>
                                <span class="inline-flex items-center px-4 py-2 text-sm font-bold rounded-full bg-red-100 text-red-800 border border-red-200 shadow-sm">
                                    <span class="w-2 h-2 bg-red-500 rounded-full mr-2"></span>
                                    Dibatalkan
                                </span>
                            <?php elseif($order->status == 'dikirim'): ?>
                                <span class="inline-flex items-center px-4 py-2 text-sm font-bold rounded-full bg-blue-100 text-blue-800 border border-blue-200 shadow-sm">
                                    <span class="w-2 h-2 bg-blue-500 rounded-full mr-2 animate-pulse"></span>
                                    Dikirim
                                </span>
                            <?php elseif($order->status == 'diproses'): ?>
                                <span class="inline-flex items-center px-4 py-2 text-sm font-bold rounded-full bg-yellow-100 text-yellow-800 border border-yellow-200 shadow-sm">
                                    <span class="w-2 h-2 bg-yellow-500 rounded-full mr-2 animate-pulse"></span>
                                    Diproses
                                </span>
                            <?php elseif($order->status == 'menunggu_verifikasi'): ?>
                                <span class="inline-flex items-center px-4 py-2 text-sm font-bold rounded-full bg-orange-100 text-orange-800 border border-orange-200 shadow-sm">
                                    <span class="w-2 h-2 bg-orange-500 rounded-full mr-2 animate-pulse"></span>
                                    Menunggu Verifikasi
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center px-4 py-2 text-sm font-bold rounded-full bg-gray-100 text-gray-800 border border-gray-200 shadow-sm">
                                    <span class="w-2 h-2 bg-gray-500 rounded-full mr-2"></span>
                                    <?php echo e(ucwords(str_replace('_', ' ', $order->status))); ?>

                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="p-8">
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="bg-[#CC8650] bg-opacity-10 p-2 rounded-lg">
                            <i data-lucide="package" class="w-5 h-5 text-[#CC8650]"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800">Produk yang Dipesan</h3>
                    </div>
                    
                    <div class="space-y-4">
                        <?php $__currentLoopData = $order->orderItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex justify-between items-start gap-4 p-4 bg-gradient-to-r from-[#f8f5f2] to-[#f0e7e0] rounded-xl border border-[#d6c3b3]">
                            <div class="flex items-start space-x-4 flex-1">
                                <img src="<?php echo e(asset('storage/' . $item->product->gambar)); ?>" 
                                     alt="<?php echo e($item->product->nama); ?>"
                                     class="w-20 h-20 object-cover rounded-xl border-2 border-[#d6c3b3] shadow-md flex-shrink-0">
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-bold text-gray-900 text-base mb-2"><?php echo e($item->product->nama); ?></h4>
                                    
                                    
                                    <?php if($item->deskripsi_varian): ?>
                                        <div class="mb-2">
                                            <span class="inline-flex items-center text-xs font-bold px-3 py-1 rounded-full bg-[#CC8650] text-white shadow-sm">
                                                <i data-lucide="tag" class="w-3 h-3 mr-1"></i>
                                                <?php echo e($item->deskripsi_varian); ?>

                                            </span>
                                        </div>
                                    <?php endif; ?>

                                    <div class="flex items-center space-x-4 text-sm text-gray-600">
                                        <div class="flex items-center space-x-1">
                                            <span class="font-semibold"><?php echo e($item->jumlah); ?>x</span>
                                        </div>
                                        <div class="flex items-center space-x-1">
                                            <span class="font-semibold text-[#CC8650]">Rp<?php echo e(number_format($item->harga_satuan, 0, ',', '.')); ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <p class="text-xs text-gray-500 mb-1">Subtotal</p>
                                <p class="font-bold text-gray-900 text-lg">
                                    Rp<?php echo e(number_format($item->subtotal, 0, ',', '.')); ?>

                                </p>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>

            <!-- Payment Details Card -->
            <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                <div class="bg-gradient-to-r from-[#f8f5f2] to-[#f0e7e0] border-b-2 border-[#d6c3b3] px-8 py-6">
                    <div class="flex items-center space-x-3">
                        <div class="bg-[#CC8650] bg-opacity-10 p-2 rounded-lg">
                            <i data-lucide="credit-card" class="w-5 h-5 text-[#CC8650]"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800">Rincian Pembayaran</h3>
                    </div>
                </div>
                
                <div class="p-8">
                    <div class="space-y-3">
                        <div class="flex justify-between items-center py-2">
                            <span class="text-gray-600">Subtotal Produk:</span>
                            <span class="font-semibold text-gray-800">Rp<?php echo e(number_format($order->total, 0, ',', '.')); ?></span>
                        </div>
                        <div class="flex justify-between items-center py-2">
                            <div>
                                <span class="text-gray-600">Pengiriman</span>
                                <span class="text-xs text-gray-500 block"><?php echo e(strtoupper($order->kurir)); ?> - <?php echo e($order->layanan_kurir); ?></span>
                            </div>
                            <span class="font-semibold text-gray-800">Rp<?php echo e(number_format($order->ongkir, 0, ',', '.')); ?></span>
                        </div>
                        <div class="flex justify-between items-center py-2">
                            <span class="text-gray-600">Biaya Layanan:</span>
                            <span class="font-semibold text-gray-800">Rp<?php echo e(number_format($order->biaya_layanan, 0, ',', '.')); ?></span>
                        </div>
                        <hr class="my-4 border-[#d6c3b3]">
                        <div class="flex justify-between items-center py-3 bg-gradient-to-r from-[#CC8650] to-[#D4BA98] rounded-xl px-4">
                            <span class="text-lg font-bold text-white">Total Bayar:</span>
                            <span class="text-2xl font-bold text-white">Rp<?php echo e(number_format($order->total_harga, 0, ',', '.')); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column (1/3) -->
        <div class="space-y-6">
            
            <!-- Update Status Card -->
            <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                <div class="bg-gradient-to-r from-[#CC8650] to-[#D4BA98] px-6 py-5">
                    <div class="flex items-center space-x-3">
                        <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                            <i data-lucide="edit" class="w-5 h-5 text-white"></i>
                        </div>
                        <h3 class="text-lg font-bold text-white">Aksi Pesanan</h3>
                    </div>
                </div>
                
                <div class="p-6">
                    <form action="<?php echo e(route('admin.orders.update', $order->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>
                        <label class="block text-sm font-bold text-gray-700 mb-3">Ubah Status Pesanan</label>
                        <div class="relative mb-4">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i data-lucide="activity" class="w-5 h-5 text-gray-400"></i>
                            </div>
                            <select name="status" class="w-full border-2 border-gray-200 rounded-xl pl-10 pr-4 py-3 bg-white focus:border-[#CC8650] focus:ring focus:ring-[#CC8650] focus:ring-opacity-20 transition-all font-semibold">
                                <option value="menunggu_verifikasi" <?php echo e($order->status == 'menunggu_verifikasi' ? 'selected' : ''); ?>>Menunggu Verifikasi</option>
                                <option value="diproses" <?php echo e($order->status == 'diproses' ? 'selected' : ''); ?>>Diproses</option>
                                <option value="dikirim" <?php echo e($order->status == 'dikirim' ? 'selected' : ''); ?>>Dikirim</option>
                                <option value="selesai" <?php echo e($order->status == 'selesai' ? 'selected' : ''); ?>>Selesai</option>
                                <option value="dibatalkan" <?php echo e($order->status == 'dibatalkan' ? 'selected' : ''); ?>>Dibatalkan</option>
                            </select>
                        </div>
                        <button type="submit" class="w-full bg-gradient-to-r from-[#CC8650] to-[#D4BA98] text-white px-5 py-3 rounded-xl hover:shadow-lg transform hover:-translate-y-0.5 transition-all font-bold flex items-center justify-center space-x-2">
                            <i data-lucide="check-circle" class="w-5 h-5"></i>
                            <span>Update Status</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Customer Details Card -->
            <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                <div class="bg-gradient-to-r from-[#f8f5f2] to-[#f0e7e0] border-b-2 border-[#d6c3b3] px-6 py-5">
                    <div class="flex items-center space-x-3">
                        <div class="bg-[#CC8650] bg-opacity-10 p-2 rounded-lg">
                            <i data-lucide="user" class="w-5 h-5 text-[#CC8650]"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800">Detail Pelanggan</h3>
                    </div>
                </div>
                
                <div class="p-6 space-y-3">
                    <div class="flex items-start space-x-3">
                        <i data-lucide="user-circle" class="w-5 h-5 text-[#AE8B56] mt-0.5"></i>
                        <div>
                            <p class="text-xs text-gray-500">Nama</p>
                            <p class="font-semibold text-gray-800"><?php echo e($order->user->nama ?? 'User Terhapus'); ?></p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <i data-lucide="mail" class="w-5 h-5 text-[#AE8B56] mt-0.5"></i>
                        <div>
                            <p class="text-xs text-gray-500">Email</p>
                            <p class="font-semibold text-gray-800"><?php echo e($order->user->email ?? '-'); ?></p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <i data-lucide="phone" class="w-5 h-5 text-[#AE8B56] mt-0.5"></i>
                        <div>
                            <p class="text-xs text-gray-500">No. HP</p>
                            <p class="font-semibold text-gray-800"><?php echo e($order->user->no_hp ?? '-'); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Shipping Address Card -->
            <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                <div class="bg-gradient-to-r from-[#f8f5f2] to-[#f0e7e0] border-b-2 border-[#d6c3b3] px-6 py-5">
                    <div class="flex items-center space-x-3">
                        <div class="bg-[#CC8650] bg-opacity-10 p-2 rounded-lg">
                            <i data-lucide="map-pin" class="w-5 h-5 text-[#CC8650]"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800">Alamat Pengiriman</h3>
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="space-y-3 text-sm">
                        <div class="flex items-start space-x-3">
                            <i data-lucide="user" class="w-4 h-4 text-[#AE8B56] mt-0.5"></i>
                            <p class="font-bold text-gray-800"><?php echo e($order->nama_penerima); ?></p>
                        </div>
                        <div class="flex items-start space-x-3">
                            <i data-lucide="phone" class="w-4 h-4 text-[#AE8B56] mt-0.5"></i>
                            <p class="text-gray-700"><?php echo e($order->no_hp); ?></p>
                        </div>
                        <div class="flex items-start space-x-3">
                            <i data-lucide="map" class="w-4 h-4 text-[#AE8B56] mt-0.5 flex-shrink-0"></i>
                            <p class="text-gray-700 leading-relaxed"><?php echo e($order->alamat_pengiriman); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Proof Card -->
            <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                <div class="bg-gradient-to-r from-[#f8f5f2] to-[#f0e7e0] border-b-2 border-[#d6c3b3] px-6 py-5">
                    <div class="flex items-center space-x-3">
                        <div class="bg-[#CC8650] bg-opacity-10 p-2 rounded-lg">
                            <i data-lucide="image" class="w-5 h-5 text-[#CC8650]"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800">Bukti Pembayaran</h3>
                    </div>
                </div>
                
                <div class="p-6">
                    <?php if($order->payment): ?>
                        <a href="<?php echo e(asset('storage/' . $order->payment->bukti_transfer)); ?>" 
                           target="_blank" 
                           rel="noopener noreferrer" 
                           class="block group relative overflow-hidden rounded-2xl border-2 border-[#d6c3b3] shadow-md hover:shadow-xl transition-all">
                            <img src="<?php echo e(asset('storage/' . $order->payment->bukti_transfer)); ?>" 
                                 alt="Bukti Transfer" 
                                 class="w-full rounded-2xl transition-transform duration-300 group-hover:scale-105">
                            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 transition-opacity duration-300 flex items-center justify-center">
                                <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 bg-white px-4 py-2 rounded-xl flex items-center space-x-2">
                                    <i data-lucide="zoom-in" class="w-5 h-5 text-[#CC8650]"></i>
                                    <span class="font-bold text-[#CC8650]">Lihat Full</span>
                                </div>
                            </div>
                        </a>
                    <?php else: ?>
                        <div class="text-center py-12 bg-gradient-to-br from-[#f8f5f2] to-[#f0e7e0] rounded-2xl border-2 border-dashed border-[#d6c3b3]">
                            <i data-lucide="image-off" class="w-12 h-12 text-gray-400 mx-auto mb-3"></i>
                            <p class="text-sm text-gray-500 font-semibold">Belum ada bukti pembayaran</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Initialize Lucide Icons -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            lucide.createIcons();
        });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Aulia\dataD\KULIAH\PJBL\dishine\resources\views/admin/orders_show.blade.php ENDPATH**/ ?>