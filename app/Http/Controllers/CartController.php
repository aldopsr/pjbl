<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Cart;
use App\Models\Product;
use App\Models\VariantSize;
use App\Models\DefaultProductSize;

class CartController extends Controller
{
    /**
     * Helper: cari baris stok berdasarkan ID (bisa di variant_sizes atau default_product_sizes)
     */
    public static function findStokRow($rowId)
    {
        if (empty($rowId)) {
            return null;
        }

        $variantSize = VariantSize::with(['size', 'productVariant.sizes'])->find($rowId);
        if ($variantSize) return $variantSize;

        $defaultSize = DefaultProductSize::with(['size'])->find($rowId);
        if ($defaultSize) return $defaultSize;

        return null;
    }

    /**
     * Halaman Keranjang
     */
    public function index()
    {
        $user       = Auth::user();
        $isReseller = ($user->role == 'reseller');
        
        $cartItems = Cart::with([
                'product',
                'variantSize.size',
                'variantSize.productVariant',
                'product.defaultSizes.size',
            ])
            ->where('user_id', $user->id)
            ->get();

        $total = $cartItems->sum(function ($item) use ($isReseller) {
            if (!$item->product) return 0;

            return $isReseller
                ? $item->product->harga_reseller * $item->quantity
                : $item->product->harga_normal  * $item->quantity;
        });

        session(['cart_count' => $cartItems->count()]);

        return view('cart.index', compact('cartItems', 'total', 'isReseller'));
    }

    /**
     * INTI: Tambah ke keranjang
     */
    private function logicAddToCart(Request $request, $id)
    {
        $user       = Auth::user();
        $product    = Product::with(['variants', 'defaultSizes'])->findOrFail($id);
        $isReseller = ($user->role == 'reseller');

        $variantSizeId = $request->input('variant_size_id');

        // Jika produk punya varian/default size tapi ID tidak dikirim → user belum pilih
        if (!$variantSizeId && ($product->variants->count() > 0 || $product->defaultSizes->count() > 0)) {
            return ['success' => false, 'message' => 'Varian/Ukuran wajib dipilih.'];
        }

        $stokTersedia = $product->stok;

        if ($variantSizeId) {
            $stokRow = self::findStokRow($variantSizeId);
            if (!$stokRow) {
                return ['success' => false, 'message' => 'Varian/Ukuran yang dipilih tidak ditemukan stoknya.'];
            }
            $stokTersedia = $stokRow->stok;
        }

        $minQuantity = $isReseller ? 5 : 1;
        $quantity    = (int) $request->input('quantity', $minQuantity);
        $quantity    = max($quantity, $minQuantity);

        if ($isReseller && $stokTersedia < 5) {
            return ['success' => false, 'message' => 'Stok varian ini kurang dari 5, tidak tersedia untuk reseller.'];
        }

        if ($stokTersedia < $quantity) {
            return ['success' => false, 'message' => 'Stok tidak mencukupi. Tersedia: ' . $stokTersedia];
        }

        $cartItem = Cart::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->when($variantSizeId, function ($q) use ($variantSizeId) {
                $q->where('variant_size_id', $variantSizeId);
            }, function ($q) {
                $q->whereNull('variant_size_id');
            })
            ->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $quantity;

            if ($isReseller && $newQuantity < 5) {
                $newQuantity = 5;
            }

            if ($stokTersedia < $newQuantity) {
                return ['success' => false, 'message' => 'Stok tidak mencukupi di keranjang setelah digabungkan.'];
            }

            $cartItem->quantity = $newQuantity;
            $cartItem->save();
        } else {
            Cart::create([
                'user_id'        => $user->id,
                'product_id'     => $product->id,
                'quantity'       => $quantity,
                'variant_size_id'=> $variantSizeId,
            ]);
        }

        $cartCount = Cart::where('user_id', $user->id)->count();
        session(['cart_count' => $cartCount]);

        return ['success' => true, 'message' => 'Produk berhasil ditambahkan ke keranjang.'];
    }

    public function addToCart(Request $request, $id)
    {
        $result = $this->logicAddToCart($request, $id);

        return redirect()->back()->with(
            $result['success'] ? 'success' : 'error',
            $result['message']
        );
    }

    public function buyNow(Request $request, $id)
    {
        $result = $this->logicAddToCart($request, $id);

        if ($result['success']) {
            return redirect()->route('checkout.index');
        }

        return redirect()->back()->with('error', $result['message']);
    }

    /**
     * Update kuantitas item di keranjang
     */
    public function updateCart(Request $request, $id)
    {
        $cartItem = Cart::with('product')->findOrFail($id);
        $user     = Auth::user();

        if ($cartItem->user_id != $user->id) {
            abort(403);
        }
        
        $quantity = (int) $request->input('quantity', 1);
        $stokTersedia = 0;

        $stokRow = self::findStokRow($cartItem->variant_size_id);
        if ($stokRow) {
            $stokTersedia = $stokRow->stok;
        } else {
            $stokTersedia = $cartItem->product->stok;
        }

        if ($quantity <= 0) {
            $cartItem->delete();

            $cartCount = Cart::where('user_id', $user->id)->count();
            session(['cart_count' => $cartCount]);

            return redirect()->route('cart.index')->with('success', 'Produk dihapus dari keranjang.');
        }

        if ($stokTersedia < $quantity) {
            return redirect()->route('cart.index')
                ->with('error', 'Stok varian tidak mencukupi. Tersedia: ' . $stokTersedia);
        }
        
        if ($user->role == 'reseller' && $quantity < 5) {
            return redirect()->route('cart.index')
                ->with('error', 'Minimal pembelian reseller adalah 5 item.');
        }

        $cartItem->quantity = $quantity;
        $cartItem->save();

        return redirect()->route('cart.index')->with('success', 'Keranjang berhasil diupdate.');
    }
    
    /**
     * Hapus item keranjang
     */
    public function removeFromCart($id)
    {
        $cartItem = Cart::findOrFail($id);

        if ($cartItem->user_id != Auth::id()) {
            abort(403);
        }
        
        $cartItem->delete();
        
        $cartCount = Cart::where('user_id', Auth::id())->count();
        session(['cart_count' => $cartCount]);

        return redirect()->route('cart.index')->with('success', 'Produk dihapus dari keranjang.');
    }
}
