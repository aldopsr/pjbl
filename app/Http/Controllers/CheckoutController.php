<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Notification;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Cart;
use App\Models\User;
use App\Models\Product;
use App\Models\VariantSize;
use App\Models\DefaultProductSize;

use App\Services\RajaOngkirService; 
use App\Services\WhatsAppService;
use App\Notifications\NewOrderNotification;

class CheckoutController extends Controller
{
    /**
     * Menampilkan halaman checkout
     */
    public function index(RajaOngkirService $rajaOngkir)
    {
        $user = Auth::user();

        if (empty($user->no_hp)) {
            return redirect()->route('profil')
                ->with('error', 'Silakan lengkapi nomor HP Anda terlebih dahulu di menu Profil sebelum checkout.');
        }

        $isReseller = ($user->role == 'reseller');
        
        $cartItems = Cart::with([
                'product',
                'variantSize.productVariant',
                'variantSize.size',
            ])
            ->where('user_id', $user->id)
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('katalog')->with('error', 'Keranjang belanja Anda kosong.');
        }

        $total = 0;
        $totalWeight = 0;

        foreach ($cartItems as $item) {
            if (!$item->product) continue;

            $price = $isReseller ? $item->product->harga_reseller : $item->product->harga_normal;
            $total += $price * $item->quantity;
            
            $itemWeight = $item->product->berat ?? 200; 
            $totalWeight += $item->quantity * $itemWeight;
        }

        if ($totalWeight < 1) $totalWeight = 1;

        $adminFee = 2000;

        $provinces = [];
        try {
            $provinces = $rajaOngkir->getProvinces();
        } catch (\Exception $e) {
            \Log::error("Checkout - Gagal ambil provinsi: " . $e->getMessage());
        }

        return view('checkout.index', compact(
            'cartItems', 'total', 'totalWeight', 'isReseller', 'adminFee', 'provinces', 'user'
        ));
    }

    /**
     * Helper: cari baris stok dari variant_sizes atau default_product_sizes
     */
    private function findStockRow($rowId)
    {
        if (empty($rowId)) return null;

        $variantSize = VariantSize::with(['size', 'productVariant.sizes'])->find($rowId);
        if ($variantSize) return $variantSize;

        $defaultSize = DefaultProductSize::with(['size'])->find($rowId);
        if ($defaultSize) return $defaultSize;

        return null;
    }

    /**
     * Memproses Checkout
     */
    public function storeFullCheckout(Request $request, RajaOngkirService $rajaOngkir, WhatsAppService $whatsapp)
    {
        $user = Auth::user();
        $isReseller = ($user->role == 'reseller');

        $request->validate([
            'kurir'                 => 'required|string|in:jne,pos,tiki',
            'destination'           => 'required',
            'bukti_transfer'        => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'ongkir_value'          => 'required|numeric|min:0',
            'layanan_selected_name' => 'required|string',

            'detail_alamat' => 'nullable|string',
            'province_id'   => 'nullable',
            'city_id'       => 'nullable',
            'provinsi_name' => 'nullable|string', 
            'kota_name'     => 'nullable|string',
        ]);

        // --- LOGIKA ALAMAT ---
        $alamatFinal = $user->alamat;
        $cityIdFinal = $request->destination;

        if ($request->detail_alamat && $request->province_id && $request->city_id) {
            $alamatBaru = $request->detail_alamat . ", " . $request->kota_name . ", " . $request->provinsi_name;
            $alamatFinal = $alamatBaru;
            $cityIdFinal = $request->city_id;

            $user->update([
                'alamat'      => $alamatBaru,
                'province_id' => $request->province_id,
                'city_id'     => $request->city_id
            ]);
        } elseif (empty($alamatFinal)) {
            return response()->json(['message' => 'Mohon lengkapi alamat pengiriman.'], 400);
        }
        // --- END ALAMAT ---

        try {
            $order = DB::transaction(function () use ($request, $user, $isReseller, $whatsapp, $alamatFinal, $cityIdFinal) {
                
                $cartItems = Cart::with([
                        'product',
                        'variantSize.productVariant',
                        'variantSize.size',
                    ])
                    ->where('user_id', $user->id)
                    ->get();

                if ($cartItems->isEmpty()) {
                    throw new \Exception('Keranjang belanja kosong.');
                }

                // ===============================
                // 3. Hitung total & cek stok
                // ===============================
                $totalProduk = 0;

                foreach ($cartItems as $cartItem) {
                    $product = $cartItem->product;
                    if (!$product) {
                        throw new \Exception('Produk tidak ditemukan.');
                    }

                    $labelProduk   = $product->nama;
                    $stokTersedia  = null;
                    $stockRow      = $this->findStockRow($cartItem->variant_size_id);

                    if ($stockRow) {
                        $stokTersedia = $stockRow->stok;

                        // Build label (warna/size) untuk error message
                        if ($cartItem->variantSize) {
                            $parts = [];
                            if ($cartItem->variantSize->productVariant && $cartItem->variantSize->productVariant->warna) {
                                $parts[] = 'Warna: ' . $cartItem->variantSize->productVariant->warna;
                            }
                            if ($cartItem->variantSize->size && $cartItem->variantSize->size->name) {
                                $parts[] = 'Size: ' . $cartItem->variantSize->size->name;
                            }
                            if (!empty($parts)) {
                                $labelProduk .= ' (' . implode(', ', $parts) . ')';
                            }
                        }
                    } else {
                        // fallback, jika baris stok tidak ditemukan
                        $stokTersedia = $product->stok;
                    }

                    if ($stokTersedia < $cartItem->quantity) {
                        throw new \Exception("Stok '{$labelProduk}' tidak mencukupi. Tersedia: {$stokTersedia}, diminta: {$cartItem->quantity}");
                    }

                    $hargaSatuan = $isReseller ? $product->harga_reseller : $product->harga_normal;

                    if ($isReseller && $cartItem->quantity < 5) {
                        throw new \Exception("Reseller wajib beli minimal 5 item per produk.");
                    }

                    $totalProduk += ($hargaSatuan * $cartItem->quantity);
                }

                $biayaLayanan = 2000; 
                $ongkir       = $request->ongkir_value;
                $totalBayar   = $totalProduk + $ongkir + $biayaLayanan;

                // Upload bukti
                $buktiPath = null;
                if ($request->hasFile('bukti_transfer')) {
                    $buktiPath = $request->file('bukti_transfer')->store('payments', 'public');
                }

                // Simpan Order
                $order = Order::create([
                    'user_id'          => $user->id,
                    'nama_penerima'    => $user->nama,
                    'no_hp'            => $user->no_hp,
                    'alamat_pengiriman'=> $alamatFinal,
                    'kota_tujuan'      => $cityIdFinal,
                    'tanggal_pesan'    => now(),
                    'total'            => $totalProduk,
                    'ongkir'           => $ongkir,
                    'biaya_layanan'    => $biayaLayanan,
                    'total_harga'      => $totalBayar,
                    'status'           => 'menunggu_verifikasi',
                    'kurir'            => $request->kurir,
                    'layanan_kurir'    => $request->layanan_selected_name,
                    'metode_pembayaran'=> 'transfer',
                    'bukti_pembayaran' => $buktiPath,
                ]);

                // ===============================
                // 7. Simpan OrderItem & Kurangi stok
                // ===============================
                foreach ($cartItems as $cartItem) {
                    $product     = $cartItem->product;
                    $hargaSatuan = $isReseller ? $product->harga_reseller : $product->harga_normal;

                    // Build deskripsi_varian (Warna, Size)
                    $varianString = null;
                    if ($cartItem->variantSize) {
                        $parts = [];
                        if ($cartItem->variantSize->productVariant && $cartItem->variantSize->productVariant->warna) {
                            $parts[] = "Warna: " . $cartItem->variantSize->productVariant->warna;
                        }
                        if ($cartItem->variantSize->size && $cartItem->variantSize->size->name) {
                            $parts[] = "Size: " . $cartItem->variantSize->size->name;
                        }
                        if (!empty($parts)) {
                            $varianString = implode(', ', $parts);
                        }
                    }

                    OrderItem::create([
                        'order_id'         => $order->id,
                        'product_id'       => $cartItem->product_id,
                        'variant_size_id'  => $cartItem->variant_size_id,
                        'deskripsi_varian' => $varianString,
                        'jumlah'           => $cartItem->quantity,
                        'harga_satuan'     => $hargaSatuan,
                        'subtotal'         => $hargaSatuan * $cartItem->quantity,
                    ]);

                    // ====== KURANGI STOK REAL ======
                    $stockRow = $this->findStockRow($cartItem->variant_size_id);

                    if ($stockRow instanceof VariantSize) {
                        // 1) kurangi stok di variant_sizes
                        $stockRow->stok = max(0, $stockRow->stok - $cartItem->quantity);
                        $stockRow->save();

                        // 2) update stok varian warna
                        $variant = $stockRow->productVariant;
                        if ($variant) {
                            $variant->stok = $variant->sizes()->sum('stok');
                            $variant->save();
                        }

                        // 3) update stok produk total dari semua varian
                        $totalStokProduk = $product->variants()->sum('stok');
                        $product->stok   = $totalStokProduk;
                        $product->save();

                    } elseif ($stockRow instanceof DefaultProductSize) {
                        // 1) kurangi stok di default_product_sizes
                        $stockRow->stok = max(0, $stockRow->stok - $cartItem->quantity);
                        $stockRow->save();

                        // 2) update stok produk total dari default sizes
                        $totalStokProduk = $product->defaultSizes()->sum('stok');
                        $product->stok   = $totalStokProduk;
                        $product->save();
                    } else {
                        // fallback: hanya kurangi stok global kalau baris stok tidak ditemukan
                        $product->stok = max(0, $product->stok - $cartItem->quantity);
                        $product->save();
                    }
                }

                // Payment
                if ($buktiPath) {
                    Payment::create([
                        'order_id'          => $order->id,
                        'bukti_transfer'    => $buktiPath,
                        'status_verifikasi' => 'menunggu_verifikasi',
                        'metode_pembayaran' => 'transfer',
                        'jumlah_bayar'      => $totalBayar,
                    ]);
                }

                // Hapus keranjang
                Cart::where('user_id', $user->id)->delete();
                session(['cart_count' => 0]);

                return $order;
            });

            // Notif DB
            try {
                $admins = User::where('role', 'admin')->get();
                Notification::send($admins, new NewOrderNotification($order));
            } catch (\Exception $e) {
                \Log::error('Notif DB Gagal: ' . $e->getMessage());
            }

            // Notif WA
            try {
    $pesan = "🧾 *Pesanan Berhasil Dibuat!* \n"
        ."📦 Nomor Pesanan: *#{$order->id}*\n"
        ."👤 Atas nama: {$user->nama}\n"
        ."📅 Tanggal: ".now()->format('d M Y H:i')."\n"
        ."💰 Total Bayar: Rp ".number_format($order->total_harga, 0, ',', '.')."\n\n"
        ."🛍 *Rincian Pesanan:*\n";

    foreach ($order->orderItems as $item) {
        $pesan .= "- {$item->product->nama} ({$item->jumlah}x)\n";

        if ($item->deskripsi_varian) {
            $pesan .= "  ▸ {$item->deskripsi_varian}\n";
        }
    }

    $pesan .= "\n📨 Kami akan segera memverifikasi pembayaran Anda.";

    $whatsapp->sendToUser($user->no_hp, $pesan);

} catch (\Exception $e) {
    \Log::error('WA Customer Error: '.$e->getMessage());
}

// === NOTIFIKASI WA ADMIN ===
try {

    $adminNumber = env('WA_ADMIN_NUMBER');
    if ($adminNumber) {

        // ======== DETAIL ALAMAT CUSTOMER ========
        $alamatText  = "📍 *Alamat Pengiriman*\n";
        $alamatText .= "{$order->nama_penerima}\n";
        $alamatText .= "📱 {$order->no_hp}\n";
        $alamatText .= "{$order->alamat_pengiriman}\n\n";

        // ======== DETAIL PRODUK YANG DIPESAN ========
        $produkText = "🛍 *Rincian Produk*\n";
        foreach ($order->orderItems as $item) {
            $produkText .= "- {$item->product->nama}\n";
            $produkText .= "  Qty: {$item->jumlah}x\n";
            $produkText .= "  Harga: Rp".number_format($item->harga_satuan,0,',','.')."\n";

            if ($item->deskripsi_varian) {
                $produkText .= "  {$item->deskripsi_varian}\n";
            }

            $produkText .= "  Subtotal: Rp".number_format($item->subtotal,0,',','.')."\n\n";
        }

        // ======== PESAN UTAMA ADMIN ========
        $pesanAdmin =  
            "📢 *Pesanan Baru Masuk!*\n"
            ."🧾 Nomor Order: *#{$order->id}*\n"
            ."👤 Pelanggan: {$order->nama_penerima}\n"
            ."💰 Total Bayar: Rp " . number_format($order->total_harga, 0, ',', '.') . "\n"
            ."📅 ". now()->format('d M Y H:i') . "\n\n"
            .$alamatText
            .$produkText
            ."Silakan cek dashboard admin untuk detail lebih lanjut.";

        // Kirim WA ke admin
        $buktiUrl = $order->bukti_pembayaran
            ? asset('storage/' . $order->bukti_pembayaran)
            : null;

        $whatsapp->sendToAdmin($pesanAdmin, $buktiUrl);
    }

} catch (\Exception $e) {
    \Log::error("WA Admin Error: ".$e->getMessage());
}



            return response()->json([
                'message'  => '✅ Pesanan berhasil dibuat!',
                'order_id' => $order->id
            ], 200);

        } catch (\Exception $e) {
            \Log::error('Checkout Error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Gagal memproses pesanan: ' . $e->getMessage()
            ], 500);
        }
    }
}
