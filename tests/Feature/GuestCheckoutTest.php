<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\MidtransController;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class GuestCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_checkout_and_open_order_tracking_without_registering(): void
    {
        $category = Category::create([
            'name' => 'Website',
            'slug' => 'website',
        ]);
        $service = Service::create([
            'category_id' => $category->id,
            'name' => 'Website Company Profile',
            'slug' => 'website-company-profile',
            'price' => 1500000,
            'is_active' => true,
        ]);

        $this->get(route('checkout'))->assertNotFound();
        $session = $this->app['session']->driver();
        $request = Request::create(route('checkout.store'), 'POST', [
            'customer_name' => 'Guest Customer',
            'customer_email' => 'guest@example.com',
            'customer_phone' => '08123456789',
            'payment_method' => 'manual',
        ]);
        $request->setLaravelSession($session);
        $cart = Cart::create(['session_id' => $request->session()->getId()]);
        $cart->items()->create([
            'service_id' => $service->id,
            'quantity' => 1,
            'price' => $service->price,
        ]);
        $response = app(CheckoutController::class)->store($request);

        $order = \App\Models\Order::firstOrFail();
        $this->assertSame(route('guest.orders.show', [$order, $order->guest_token]), $response->getTargetUrl());
        $this->assertNull($order->user_id);
        $this->assertNotNull($order->guest_token);
        $this->get(route('guest.orders.show', [$order, $order->guest_token]))->assertOk();
    }

    public function test_buy_now_checks_out_only_the_selected_service_and_preserves_cart(): void
    {
        $category = Category::create(['name' => 'Website', 'slug' => 'website']);
        $selectedService = Service::create([
            'category_id' => $category->id,
            'name' => 'Website Pilihan',
            'slug' => 'website-pilihan',
            'price' => 1500000,
            'is_active' => true,
        ]);
        $cartService = Service::create([
            'category_id' => $category->id,
            'name' => 'Website Keranjang',
            'slug' => 'website-keranjang',
            'price' => 2500000,
            'is_active' => true,
        ]);
        $request = Request::create(route('checkout.buy-now', $selectedService), 'POST');
        $request->setLaravelSession($this->app['session']->driver());
        $cart = Cart::create(['session_id' => $request->session()->getId()]);
        $cart->items()->create([
            'service_id' => $cartService->id,
            'quantity' => 1,
            'price' => $cartService->price,
        ]);
        $controller = app(CheckoutController::class);

        $buyResponse = $controller->buyNow($request, $selectedService);
        $this->assertSame(route('checkout'), $buyResponse->getTargetUrl());
        $request->replace([
            'customer_name' => 'Guest Customer',
            'customer_email' => 'guest@example.com',
            'customer_phone' => '08123456789',
            'payment_method' => 'manual',
        ]);
        $checkoutResponse = $controller->store($request);

        $order = Order::with('items')->firstOrFail();
        $this->assertSame(route('guest.orders.show', [$order, $order->guest_token]), $checkoutResponse->getTargetUrl());
        $this->assertCount(1, $order->items);
        $this->assertSame($selectedService->name, $order->items->first()->service_name);
        $this->assertDatabaseHas('cart_items', ['cart_id' => $cart->id, 'service_id' => $cartService->id]);
        $this->assertNull($request->session()->get('buy_now_service_id'));
        $this->get(route('catalog.index'))->assertOk()->assertSee('Beli');
    }

    public function test_guest_midtrans_payment_reports_missing_gateway_credentials(): void
    {
        config([
            'services.midtrans.server_key' => null,
            'services.midtrans.client_key' => null,
        ]);
        $token = str_repeat('a', 64);
        $order = Order::create([
            'guest_token' => $token,
            'invoice_number' => 'GM-TEST-000001',
            'customer_name' => 'Guest Customer',
            'customer_email' => 'guest@example.com',
            'customer_phone' => '08123456789',
            'subtotal' => 1500000,
            'discount' => 0,
            'total' => 1500000,
            'payment_method' => 'midtrans',
        ]);

        try {
            app(MidtransController::class)->createGuest($order, $token);
            $this->fail('Expected an unavailable response when Midtrans credentials are missing.');
        } catch (HttpException $exception) {
            $this->assertSame(503, $exception->getStatusCode());
        }
    }
}
