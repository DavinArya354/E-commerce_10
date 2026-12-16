<?php

namespace App\Http\Controllers;

use App\Support\StoreCatalog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $cart = collect($request->session()->get('cart', []))
            ->filter(fn ($item) => is_array($item))
            ->map(function (array $item) {
                return [
                    'id' => (int) ($item['id'] ?? 0),
                    'name' => (string) ($item['name'] ?? 'Produk'),
                    'category' => (string) ($item['category'] ?? ''),
                    'price' => max(0, (float) ($item['price'] ?? 0)),
                    'image' => (string) ($item['image'] ?? ''),
                    'qty' => max(1, (int) ($item['qty'] ?? 1)),
                    'selected' => (bool) ($item['selected'] ?? true),
                ];
            })
            ->values();

        $request->session()->put('cart', $cart->all());
        $selectedItems = $cart->where('selected', true);

        return view('cart.index', [
            'cart' => $cart,
            'cartCount' => $cart->sum('qty'),
            'selectedCount' => $selectedItems->count(),
            'selectedQuantity' => $selectedItems->sum('qty'),
            'selectedTotal' => $selectedItems->sum(fn ($item) => $item['price'] * $item['qty']),
            'allSelected' => $cart->isNotEmpty() && $selectedItems->count() === $cart->count(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $cart = $request->session()->get('cart', []);
        $cart = is_array($cart) ? array_values(array_filter($cart, 'is_array')) : [];
        $action = $request->input('action', '');

        if ($action === 'add_to_cart') {
            $productId = filter_var($request->input('product_id'), FILTER_VALIDATE_INT);
            $quantity = filter_var($request->input('quantity', 1), FILTER_VALIDATE_INT);

            if ($productId === false || $productId === null || $productId < 1
                || $quantity === false || $quantity === null || $quantity < 1) {
                return $this->redirectWithNotice('danger', 'Produk atau jumlah yang diminta tidak valid.');
            }

            $product = StoreCatalog::find($productId);
            if ($product === null) {
                return $this->redirectWithNotice('danger', 'Produk tidak ditemukan.');
            }

            $itemIndex = $this->findItemIndex($cart, $productId);
            $currentQuantity = $itemIndex === null ? 0 : max(0, (int) ($cart[$itemIndex]['qty'] ?? 0));

            if ($currentQuantity + $quantity > $product['stock']) {
                return $this->redirectWithNotice('warning', 'Jumlah produk melebihi stok yang tersedia.');
            }

            if ($itemIndex === null) {
                $cart[] = [
                    ...$product,
                    'qty' => $quantity,
                    'selected' => true,
                ];
            } else {
                $cart[$itemIndex]['qty'] = $currentQuantity + $quantity;
                $cart[$itemIndex]['selected'] = true;
            }

            $request->session()->put('cart', $cart);

            return $this->redirectWithNotice('success', $product['name'].' berhasil ditambahkan ke keranjang.');
        }

        if ($action === 'update_selection') {
            $selectedIds = $request->input('selected_ids', []);
            $selectedIds = is_array($selectedIds) ? array_map('intval', $selectedIds) : [];

            foreach ($cart as &$item) {
                $item['selected'] = in_array((int) ($item['id'] ?? 0), $selectedIds, true);
            }
            unset($item);

            $request->session()->put('cart', $cart);

            return redirect()->route('cart.page');
        }

        if ($action === 'clear_cart') {
            $request->session()->put('cart', []);

            return $this->redirectWithNotice('success', 'Keranjang berhasil dikosongkan.');
        }

        if ($action === 'checkout') {
            $hasSelectedItem = collect($cart)->contains(fn ($item) => ! empty($item['selected']));

            if (! $hasSelectedItem) {
                return $this->redirectWithNotice('warning', 'Pilih setidaknya satu produk untuk checkout.');
            }

            return redirect()->route('checkout.page');
        }

        if (is_string($action) && preg_match('/^(increase|decrease|remove):([1-9][0-9]*)$/D', $action, $matches)) {
            $itemAction = $matches[1];
            $productId = (int) $matches[2];
            $itemIndex = $this->findItemIndex($cart, $productId);

            if ($itemIndex === null) {
                return $this->redirectWithNotice('warning', 'Produk tersebut tidak ditemukan di keranjang.');
            }

            if ($itemAction === 'remove') {
                array_splice($cart, $itemIndex, 1);
                $request->session()->put('cart', $cart);

                return $this->redirectWithNotice('success', 'Produk berhasil dihapus dari keranjang.');
            }

            $currentQuantity = max(1, (int) ($cart[$itemIndex]['qty'] ?? 1));

            if ($itemAction === 'decrease') {
                if ($currentQuantity <= 1) {
                    array_splice($cart, $itemIndex, 1);
                } else {
                    $cart[$itemIndex]['qty'] = $currentQuantity - 1;
                }

                $request->session()->put('cart', $cart);

                return redirect()->route('cart.page');
            }

            $product = StoreCatalog::find($productId);
            if ($product === null) {
                return $this->redirectWithNotice('warning', 'Produk tidak ditemukan di katalog.');
            }

            if ($currentQuantity >= $product['stock']) {
                return $this->redirectWithNotice('warning', 'Jumlah produk sudah mencapai stok yang tersedia.');
            }

            $cart[$itemIndex]['qty'] = $currentQuantity + 1;
            $request->session()->put('cart', $cart);

            return redirect()->route('cart.page');
        }

        return $this->redirectWithNotice('danger', 'Permintaan keranjang tidak dikenal.');
    }

    private function findItemIndex(array $cart, int $productId): ?int
    {
        foreach ($cart as $index => $item) {
            if ((int) ($item['id'] ?? 0) === $productId) {
                return $index;
            }
        }

        return null;
    }

    private function redirectWithNotice(string $type, string $message): RedirectResponse
    {
        return redirect()->route('cart.page')->with('cart_notice', [
            'type' => $type,
            'message' => $message,
        ]);
    }
}
