<?php

namespace App\Orders;

use App\Events\OrderPlaced;
use App\Models\Order;
use App\Orders\Validation\EnsureEmailLooksValid;
use App\Orders\Validation\EnsureEventHasCapacity;
use App\Orders\Validation\EnsureQuantityIsValid;
use App\Orders\Validation\OrderRejected;
use App\Payments\PaymentGatewayFactory;
use App\Pricing\{DiscountCalculator, PricingContext};
use Illuminate\Pipeline\Pipeline;
use Illuminate\Support\Facades\DB;

/** One use case, one class: place an order. */
final class PlaceOrderAction
{
    public function __construct(
        private Pipeline $pipeline,
        private DiscountCalculator $discounts,
        private PaymentGatewayFactory $gateways,
        private OrderRepository $orders,
    ) {}

    public function __invoke(OrderDraft $draft): Order
    {
        $draft = $this->pipeline->send($draft)->through([
            EnsureQuantityIsValid::class,
            EnsureEventHasCapacity::class,
            EnsureEmailLooksValid::class,
        ])->thenReturn();

        $context = new PricingContext(
            $draft->quantity,
            $draft->event->starts_on,
            now(),
            $draft->coupon,
        );
        $draft->discount = $this->discounts->best($draft->subtotal, $context);
        $draft->total = $draft->subtotal->subtract($draft->discount);

        $gateway = $this->gateways->make($draft->paymentMethod);
        $result = $gateway->charge($draft->total, $draft->email);
        if (! $result->ok) {
            throw new OrderRejected('Payment failed: '.$result->error);
        }

        return DB::transaction(function () use ($draft, $result) {
            $order = $this->orders->create([
                'event_id' => $draft->event->id,
                'customer_email' => $draft->email,
                'quantity' => $draft->quantity,
                'subtotal_cents' => $draft->subtotal->cents,
                'discount_cents' => $draft->discount->cents,
                'total_cents' => $draft->total->cents,
                'payment_method' => $draft->paymentMethod,
                'coupon' => $draft->coupon,
                'status' => 'pending',
                'payment_reference' => $result->reference,
            ]);
            $order = $this->orders->changeStatus($order, 'paid');
            OrderPlaced::dispatch($order);

            return $order;
        });
    }
}
