<?php $__env->startSection('title', 'Riwayat Pesanan - Dishine'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-[#f3e8e3] py-8 lg:py-12 min-h-screen">
    <div class="max-w-6xl mx-auto px-4 lg:px-6">
        
        <!-- Header Section -->
        <div class="mb-8" data-aos="fade-down">
            <div class="flex items-center space-x-4 mb-2">
                <div class="bg-gradient-to-r from-[#CC8650] to-[#D4BA98] p-3 rounded-2xl shadow-lg">
                    <i data-lucide="package" class="w-8 h-8 text-white"></i>
                </div>
                <div>
                    <h1 class="text-3xl lg:text-4xl font-bold text-[#3c2f2f]">Riwayat Pesanan</h1>
                    <p class="text-gray-600 text-sm lg:text-base">Lacak dan kelola pesanan Anda</p>
                </div>
            </div>
        </div>

        <?php if($orders->isEmpty()): ?>
            <!-- Empty State -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden" data-aos="fade-up">
                <div class="p-12 lg:p-16 text-center">
                    <div class="bg-[#f3e8e3] w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i data-lucide="inbox" class="w-12 h-12 text-[#AE8B56]"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">Belum Ada Pesanan</h3>
                    <p class="text-gray-600 mb-6">Anda belum memiliki riwayat pesanan. Mulai belanja sekarang!</p>
                    <a href="<?php echo e(url('/katalog')); ?>" 
                       class="inline-flex items-center space-x-2 bg-gradient-to-r from-[#CC8650] to-[#D4BA98] text-white px-8 py-3 rounded-xl hover:shadow-lg transform hover:-translate-y-0.5 transition-all font-bold">
                        <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                        <span>Mulai Belanja</span>
                    </a>
                </div>
            </div>
        <?php else: ?>
            <!-- Orders List -->
            <div class="space-y-6">
                <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden" data-aos="fade-up" data-aos-delay="<?php echo e($loop->index * 100); ?>">
                        
                        <!-- Order Header -->
                        <div class="bg-gradient-to-r from-[#f8f5f2] to-[#f0e7e0] border-b-2 border-[#d6c3b3] p-6">
                            <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-4">
                                <div>
                                    <div class="flex items-center space-x-3 mb-2">
                                        <div class="bg-[#CC8650] bg-opacity-10 p-2 rounded-lg">
                                            <i data-lucide="file-text" class="w-5 h-5 text-[#CC8650]"></i>
                                        </div>
                                        <h2 class="text-xl font-bold text-[#3c2f2f]">
                                            Pesanan <?php echo e($order->id); ?>

                                        </h2>
                                    </div>
                                    <div class="flex items-center space-x-4 text-sm text-gray-600">
                                        <div class="flex items-center space-x-1">
                                            <i data-lucide="calendar" class="w-4 h-4"></i>
                                            <span><?php echo e(\Carbon\Carbon::parse($order->tanggal_pesan)->format('d M Y')); ?></span>
                                        </div>
                                        <div class="flex items-center space-x-1">
                                            <i data-lucide="clock" class="w-4 h-4"></i>
                                            <span><?php echo e($order->created_at->timezone('Asia/Jakarta')->format('H:i')); ?></span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="flex flex-col items-start lg:items-end gap-2">
                                    <?php if($order->status == 'selesai'): ?>
                                        <span class="inline-flex items-center px-4 py-2 text-sm font-bold rounded-full bg-green-100 text-green-800 border border-green-200">
                                            <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                                            Selesai
                                        </span>
                                    <?php elseif($order->status == 'dibatalkan'): ?>
                                        <span class="inline-flex items-center px-4 py-2 text-sm font-bold rounded-full bg-red-100 text-red-800 border border-red-200">
                                            <span class="w-2 h-2 bg-red-500 rounded-full mr-2"></span>
                                            Dibatalkan
                                        </span>
                                    <?php elseif($order->status == 'dikirim'): ?>
                                        <span class="inline-flex items-center px-4 py-2 text-sm font-bold rounded-full bg-blue-100 text-blue-800 border border-blue-200">
                                            <span class="w-2 h-2 bg-blue-500 rounded-full mr-2"></span>
                                            Dikirim
                                        </span>
                                    <?php elseif($order->status == 'diproses'): ?>
                                        <span class="inline-flex items-center px-4 py-2 text-sm font-bold rounded-full bg-yellow-100 text-yellow-800 border border-yellow-200">
                                            <span class="w-2 h-2 bg-yellow-500 rounded-full mr-2"></span>
                                            Diproses
                                        </span>
                                    <?php elseif($order->status == 'menunggu_verifikasi'): ?>
                                        <span class="inline-flex items-center px-4 py-2 text-sm font-bold rounded-full bg-orange-100 text-orange-800 border border-orange-200">
                                            <span class="w-2 h-2 bg-orange-500 rounded-full mr-2"></span>
                                            Menunggu Verifikasi
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-4 py-2 text-sm font-bold rounded-full bg-gray-100 text-gray-800 border border-gray-200">
                                            <span class="w-2 h-2 bg-gray-500 rounded-full mr-2"></span>
                                            <?php echo e(ucwords(str_replace('_', ' ', $order->status))); ?>

                                        </span>
                                    <?php endif; ?>
                                    
                                    <div class="flex items-baseline space-x-2">
                                        <span class="text-sm text-gray-600">Total:</span>
                                        <span class="text-2xl font-bold text-[#d32f2f]">
                                            Rp<?php echo e(number_format($order->total_harga, 0, ',', '.')); ?>

                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Order Items -->
                        <div class="p-6">
                            <div class="space-y-4 mb-6">
                                <?php $__currentLoopData = $order->orderItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="flex items-center space-x-4 p-4 bg-[#f8f5f2] rounded-xl hover:bg-[#f0e7e0] transition-colors">
                                        <!-- Product Image -->
                                        <div class="flex-shrink-0">
                                            <img src="<?php echo e(asset('storage/' . $item->product->gambar)); ?>" 
                                                 alt="<?php echo e($item->product->nama); ?>"
                                                 class="w-20 h-20 lg:w-24 lg:h-24 object-cover rounded-xl border-2 border-[#d6c3b3] shadow-md">
                                        </div>
                                        
                                        <!-- Product Info -->
                                        <div class="flex-1 min-w-0">
                                            <h4 class="font-bold text-gray-900 text-base lg:text-lg mb-1 truncate">
                                                <?php echo e($item->product->nama); ?>

                                            </h4>
                                            
                                            
                                                <?php
                                                    $detailInfo = [];

                                                    // Asumsi: $item adalah objek OrderItem yang memiliki kolom variant_size_id
                                                    if ($item->variant_size_id) {
                                                        
                                                        // Memanggil helper statis untuk mendapatkan baris stok yang benar (VariantSize atau DefaultProductSize)
                                                        // Catatan: Anda harus mengimpor CartController di View jika menggunakan helper ini.
                                                        $stokRow = App\Http\Controllers\CartController::findStokRow($item->variant_size_id);
                                                        
                                                        if ($stokRow) {
                                                            // 1. KASUS: PRODUK VARIAN PENUH (Ada Warna dan Ukuran)
                                                            if ($stokRow instanceof App\Models\VariantSize) {
                                                                // Pastikan relasi bersarang dimuat (Warna dan Nama Ukuran)
                                                                $warna = $stokRow->productVariant->warna ?? 'N/A';
                                                                $ukuran = $stokRow->size->name ?? 'N/A';
                                                                
                                                                // Tambahkan Keduanya
                                                                $detailInfo[] = "Warna: " . $warna;
                                                                $detailInfo[] = "Ukuran: " . $ukuran;
                                                                
                                                            } 
                                                            // 2. KASUS: PRODUK NON-VARIAN (Hanya Ukuran)
                                                            elseif ($stokRow instanceof App\Models\DefaultProductSize) {
                                                                // Hanya memuat Ukuran
                                                                $ukuran = $stokRow->size->name ?? 'N/A';
                                                                $detailInfo[] = "Ukuran: " . $ukuran;
                                                            }
                                                        }
                                                    }
                                                    
                                                    // Output final string
                                                    $detailString = implode(' | ', $detailInfo);
                                                ?>

                                                
                                                <?php if(count($detailInfo) > 0): ?>
                                                    <div class="mb-2">
                                                        <span class="inline-flex items-center text-xs font-semibold px-3 py-1 rounded-full bg-[#CC8650] bg-opacity-20 text-[#8B6F47]">
                                                            <i data-lucide="tag" class="w-3 h-3 mr-1"></i>
                                                            <?php echo e(implode(' | ', $detailInfo)); ?>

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

                                        <!-- Subtotal -->
                                        <div class="text-right hidden sm:block">
                                            <p class="text-xs text-gray-500 mb-1">Subtotal</p>
                                            <p class="text-lg font-bold text-gray-900">
                                                Rp<?php echo e(number_format($item->jumlah * $item->harga_satuan, 0, ',', '.')); ?>

                                            </p>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>

                            <!-- Action Button -->
                            <div class="flex justify-end">
                                <a href="<?php echo e(url('/orders/' . $order->id)); ?>" 
                                   class="inline-flex items-center space-x-2 bg-gradient-to-r from-[#8B6F47] to-[#6d5636] text-white px-6 py-3 rounded-xl hover:shadow-lg transform hover:-translate-y-0.5 transition-all font-bold">
                                    <i data-lucide="eye" class="w-5 h-5"></i>
                                    <span>Lihat Detail</span>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <!-- Pagination if needed -->
            <?php if(method_exists($orders, 'links')): ?>
                <div class="mt-8" data-aos="fade-up">
                    <?php echo e($orders->links()); ?>

                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        if(window.lucide) {
            lucide.createIcons();
        }
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\althof\Documents\KULYEAH\SEMESTER 3\pjbl lagi\dishine\resources\views/orders/index.blade.php ENDPATH**/ ?>