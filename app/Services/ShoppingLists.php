<?php

namespace App\Services;

use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * A customer's saved cart, wishlist and comparison. Everything the browser sends is checked
 * against the catalog: unknown or hidden products are dropped and quantities are limited to stock.
 */
class ShoppingLists
{
    public const MAX_CART = 50;

    public const MAX_WISHLIST = 100;

    public const MAX_COMPARE = 4;

    /** Pre-order items can be reserved in small numbers only. */
    public const PREORDER_LIMIT = 2;

    private const TABLES = ['cart' => 'cart_items', 'wishlist' => 'wishlist_items', 'compare' => 'compare_items'];

    public static function limit(Product $product): int
    {
        return $product->is_preorder ? self::PREORDER_LIMIT : max(0, $product->stock);
    }

    /** @return array{cart: list<array{id: int, qty: int}>, wishlist: list<int>, compare: list<int>} */
    public function get(User $user): array
    {
        $rows = fn (string $table) => DB::table($table)->where('user_id', $user->id)->orderBy('id')->get();

        return [
            'cart' => $this->cleanCart($rows('cart_items')->map(fn ($r) => ['id' => $r->product_id, 'qty' => $r->qty])->all()),
            'wishlist' => $this->cleanIds($rows('wishlist_items')->pluck('product_id')->all(), self::MAX_WISHLIST),
            'compare' => $this->cleanIds($rows('compare_items')->pluck('product_id')->all(), self::MAX_COMPARE),
        ];
    }

    /** Replace the lists that are present in $data; the others are left alone. */
    public function replace(User $user, array $data): array
    {
        DB::transaction(function () use ($user, $data) {
            // Serialises concurrent saves from several tabs.
            User::whereKey($user->id)->lockForUpdate()->first();

            foreach (self::TABLES as $key => $table) {
                if (! array_key_exists($key, $data)) {
                    continue;
                }

                $items = $key === 'cart'
                    ? $this->cleanCart($data[$key] ?? [])
                    : array_map(fn (int $id) => ['id' => $id], $this->cleanIds($data[$key] ?? [], $key === 'compare' ? self::MAX_COMPARE : self::MAX_WISHLIST));

                DB::table($table)->where('user_id', $user->id)->delete();
                DB::table($table)->insert(array_map(fn (array $item) => [
                    'user_id' => $user->id, 'product_id' => $item['id'], 'created_at' => now(), 'updated_at' => now(),
                ] + ($key === 'cart' ? ['qty' => $item['qty']] : []), $items));
            }
        });

        return $this->get($user);
    }

    /** Adds what a visitor collected before signing in to what the account already holds. */
    public function merge(User $user, array $guest): array
    {
        $saved = $this->get($user);
        $cart = collect($saved['cart'])->keyBy('id');

        foreach ($guest['cart'] ?? [] as $line) {
            $id = (int) $line['id'];
            $cart[$id] = ['id' => $id, 'qty' => max((int) $line['qty'], $cart[$id]['qty'] ?? 0)];
        }

        return $this->replace($user, [
            'cart' => $cart->values()->all(),
            'wishlist' => [...$saved['wishlist'], ...($guest['wishlist'] ?? [])],
            'compare' => [...$saved['compare'], ...($guest['compare'] ?? [])],
        ]);
    }

    /** Published products by id. */
    public function products(array $ids): Collection
    {
        return Product::published()->whereIn('id', $ids)->get()->keyBy('id');
    }

    private function cleanCart(array $lines): array
    {
        $wanted = [];
        foreach ($lines as $line) {
            $wanted[(int) $line['id']] = max(1, (int) $line['qty']);
        }

        $products = $this->products(array_keys($wanted));
        $clean = [];

        foreach ($wanted as $id => $qty) {
            $qty = isset($products[$id]) ? min($qty, self::limit($products[$id])) : 0;
            if ($qty > 0) {
                $clean[] = ['id' => $id, 'qty' => $qty];
            }
        }

        return array_slice($clean, 0, self::MAX_CART);
    }

    private function cleanIds(array $ids, int $max): array
    {
        $ids = array_values(array_unique(array_map('intval', $ids)));
        $known = $this->products($ids);

        return array_slice(array_values(array_filter($ids, fn (int $id) => isset($known[$id]))), 0, $max);
    }
}
