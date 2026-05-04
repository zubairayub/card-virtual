<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Template;
use App\Services\CartService;
use Illuminate\Http\Request;

class DesignerController extends Controller
{
    public function customize(Template $template)
    {
        if (! $template->is_active) {
            abort(404);
        }

        return view('designer.customize', [
            'template' => $template,
            'design' => $template->design_data,
        ]);
    }

    public function blank()
    {
        $blank = [
            'background' => '#ffffff',
            'width' => 1050,
            'height' => 600,
            'objects' => [
                [
                    'id' => 'starter-title',
                    'type' => 'text',
                    'left' => 80,
                    'top' => 220,
                    'width' => 800,
                    'text' => 'Your Title Here',
                    'fontFamily' => 'Playfair Display',
                    'fontSize' => 64,
                    'fontWeight' => '700',
                    'fill' => '#0f172a',
                    'textAlign' => 'left',
                    'editable' => true,
                ],
                [
                    'id' => 'starter-sub',
                    'type' => 'text',
                    'left' => 80,
                    'top' => 320,
                    'width' => 800,
                    'text' => 'Customize this card with your own text, colors and style',
                    'fontFamily' => 'Inter',
                    'fontSize' => 22,
                    'fontWeight' => '400',
                    'fill' => '#475569',
                    'textAlign' => 'left',
                    'editable' => true,
                ],
            ],
        ];

        return view('designer.blank', ['design' => $blank]);
    }

    public function saveToCart(Request $request, CartService $cart)
    {
        $data = $request->validate([
            'template_id' => 'nullable|integer|exists:templates,id',
            'name' => 'required|string|max:255',
            'design_data' => 'required|array',
            'preview_image' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:1|max:99',
            'width' => 'required|integer',
            'height' => 'required|integer',
        ]);

        $cart->add($data);

        return response()->json([
            'success' => true,
            'message' => 'Card added to cart!',
            'count' => $cart->count(),
        ]);
    }

    public function updateCartItem(Request $request, Cart $cart, CartService $service)
    {
        $data = $request->validate([
            'name' => 'sometimes|string|max:255',
            'design_data' => 'sometimes|array',
            'preview_image' => 'sometimes|string',
            'quantity' => 'sometimes|integer|min:1|max:99',
        ]);

        $service->update($cart, $data);

        return response()->json(['success' => true]);
    }

    public function editCartItem(Cart $cart)
    {
        if (auth()->check() && $cart->user_id !== auth()->id()) {
            abort(403);
        }
        if (! auth()->check() && $cart->session_id !== session()->getId()) {
            abort(403);
        }

        return view('designer.edit', ['cart' => $cart]);
    }
}
