@extends('layouts.storefront')

@section('content')
@include('designer._app', [
    'templateId' => null,
    'name' => 'Custom Card',
    'price' => 4.99,
    'width' => 1050,
    'height' => 600,
    'design' => $design,
    'backUrl' => route('templates.index'),
])
@endsection
