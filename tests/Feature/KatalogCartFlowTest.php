<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KatalogCartFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_katalog_and_empty_cart_render_for_authenticated_user(): void
    {
        $user = User::factory()->create();
        $product = Product::create([
            'image'       => '1.png',
            'description' => 'Velvet Noir : Parfum Test Elegan',
            'price'       => 450000,
            'stock'       => 5,
        ]);

        $this->actingAs($user)
            ->get(route('katalog'))
            ->assertOk()
            ->assertSee('Velvet Noir')
            ->assertSee('Rp 450.000')
            ->assertSee('img/1.png');

        $this->actingAs($user)
            ->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Keranjang masih kosong.');
    }

    public function test_user_can_add_update_and_remove_cart_items(): void
    {
        $user = User::factory()->create();
        $product = Product::create([
            'image'       => '2.png',
            'description' => 'Crimson Oud Reserve : Aroma kayu dan saffron.',
            'price'       => 500000,
            'stock'       => 4,
        ]);

        $this->actingAs($user)
            ->post(route('cart.store'), ['product_id' => $product->id, 'quantity' => 2])
            ->assertRedirect(route('cart.index'));

        $cart = Cart::where('user_id', $user->id)->where('product_id', $product->id)->firstOrFail();

        $this->actingAs($user)
            ->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Crimson Oud Reserve')
            ->assertSee('Rp 1.000.000');

        $this->actingAs($user)
            ->patch(route('cart.update', $cart), ['quantity' => 3])
            ->assertRedirect();

        $this->assertSame(3, $cart->fresh()->quantity);

        $this->actingAs($user)
            ->patch(route('cart.update', $cart), ['quantity' => 5])
            ->assertSessionHas('error');

        $this->assertSame(3, $cart->fresh()->quantity);

        $this->actingAs($user)
            ->delete(route('cart.destroy', $cart))
            ->assertRedirect();

        $this->assertDatabaseMissing('carts', ['id' => $cart->id]);
    }

    public function test_payment_route_and_checkout_create_order_with_manual_print(): void
    {
        $user = User::factory()->create();
        $product = Product::create([
            'image'       => '3.png',
            'description' => 'Ivory Cedar Mist : Kesegaran citrus harian.',
            'price'       => 380000,
            'stock'       => 10,
        ]);

        $this->actingAs($user)
            ->get(route('payment', $product) . '?quantity=7')
            ->assertRedirect(route('checkout.index'));

        $this->actingAs($user)
            ->get(route('checkout.index'))
            ->assertOk()
            ->assertSee('Ivory Cedar Mist')
            ->assertSee('Total (7 barang)');

        $this->actingAs($user)
            ->post(route('checkout.store'), [
                'nama_penerima' => 'Budi Santoso',
                'no_telepon'    => '08123456789',
                'alamat'        => 'Jl. Merdeka No. 10',
                'catatan'       => 'Bungkus rapi',
            ])
            ->assertRedirect();

        $order = Order::where('user_id', $user->id)->firstOrFail();

        $this->assertSame(380000 * 7, (int) $order->total);
        $this->assertSame('Ivory Cedar Mist', $order->items()->firstOrFail()->nama_produk);
        $this->assertSame(3, $product->fresh()->stock);
        $this->assertSame(0, Cart::where('user_id', $user->id)->count());

        $this->actingAs($user)
            ->post(route('orders.pay', $order), ['metode_pembayaran' => 'QRIS'])
            ->assertRedirect(route('orders.show', $order))
            ->assertSessionMissing('print_nota');

        $order->refresh();
        $this->assertSame('sudah dibayar', $order->status);

        $this->actingAs($user)
            ->get(route('orders.index'))
            ->assertOk()
            ->assertSee('sudah dibayar')
            ->assertSee('7');

        $this->actingAs($user)
            ->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee('Ivory Cedar Mist')
            ->assertSee('Cetak Nota');
    }
}
