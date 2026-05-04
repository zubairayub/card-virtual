@extends('layouts.storefront')

@section('content')
@include('designer._app', [
    'templateId' => $cart->template_id,
    'name' => $cart->name,
    'price' => $cart->price,
    'width' => $cart->width,
    'height' => $cart->height,
    'design' => $cart->design_data,
    'backUrl' => route('cart.index'),
])
@endsection
