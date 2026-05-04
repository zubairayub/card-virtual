<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Template;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class CartService
{
    public function items(): Collection
    {
        return $this->query()->with('template.category')->latest()->get();
    }

    public function count(): int
    {
        return (int) $this->query()->sum('quantity');
    }

    public function subtotal(): float
    {
        return (float) $this->items()->sum(fn ($item) => $item->price * $item->quantity);
    }

    public function tax(): float
    {
        $rate = (float) (\App\Models\Setting::get('tax_percentage', 0));
        return round($this->subtotal() * ($rate / 100), 2);
    }

    public function total(): float
    {
        return round($this->subtotal() + $this->tax(), 2);
    }

    public function add(array $payload): Cart
    {
        $template = isset($payload['template_id']) ? Template::find($payload['template_id']) : null;

        $data = [
            'user_id' => Auth::id(),
            'session_id' => Auth::check() ? null : session()->getId(),
            'template_id' => $template?->id,
            'name' => $payload['name'] ?? ($template?->name ?? 'Custom Card'),
            'design_data' => $payload['design_data'] ?? [],
            'preview_image' => $payload['preview_image'] ?? null,
            'price' => $payload['price'] ?? ($template?->price ?? 0),
            'quantity' => max(1, (int) ($payload['quantity'] ?? 1)),
            'width' => $payload['width'] ?? ($template?->width ?? 1050),
            'height' => $payload['height'] ?? ($template?->height ?? 600),
        ];

        return Cart::create($data);
    }

    public function update(Cart $cart, array $payload): Cart
    {
        if (! $this->ownsCart($cart)) {
            abort(403);
        }

        $cart->update(array_filter([
            'quantity' => isset($payload['quantity']) ? max(1, (int) $payload['quantity']) : null,
            'design_data' => $payload['design_data'] ?? null,
            'preview_image' => $payload['preview_image'] ?? null,
            'name' => $payload['name'] ?? null,
        ], fn ($v) => $v !== null));

        return $cart->fresh();
    }

    public function remove(Cart $cart): void
    {
        if (! $this->ownsCart($cart)) {
            abort(403);
        }
        $cart->delete();
    }

    public function clear(): void
    {
        $this->query()->delete();
    }

    public function mergeGuestCart(?string $sessionId): void
    {
        if (! Auth::check() || ! $sessionId) {
            return;
        }

        Cart::where('session_id', $sessionId)
            ->whereNull('user_id')
            ->update(['user_id' => Auth::id(), 'session_id' => null]);
    }

    protected function query()
    {
        if (Auth::check()) {
            return Cart::where('user_id', Auth::id());
        }

        return Cart::where('session_id', session()->getId())->whereNull('user_id');
    }

    protected function ownsCart(Cart $cart): bool
    {
        if (Auth::check()) {
            return $cart->user_id === Auth::id();
        }
        return $cart->session_id === session()->getId();
    }
}
