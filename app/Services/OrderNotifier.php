<?php

namespace App\Services;

use App\Mail\OrderUpdate;
use App\Models\Order;
use Illuminate\Support\Facades\Mail;
use Throwable;

/** Tells the buyer about their order. A mail or SMS fault is logged and never undoes the order. */
class OrderNotifier
{
    public function __construct(private Sms $sms) {}

    public function send(Order $order): void
    {
        try {
            Mail::to($order->email)->send(new OrderUpdate($order));
        } catch (Throwable $e) {
            report($e);
        }

        // Guests asked for delivery updates by giving a number; account holders can switch SMS off.
        if ($order->user?->sms_updates === false) {
            return;
        }

        try {
            $this->sms->send($order->phone, config('app.name').": order {$order->number} - {$order->statusLabel()}.");
        } catch (Throwable $e) {
            report($e);
        }
    }
}
