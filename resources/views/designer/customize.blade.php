@extends('layouts.storefront')

@section('content')
@include('designer._app', [
    'templateId' => $template->id,
    'name' => $template->name,
    'price' => $template->price,
    'width' => $template->width,
    'height' => $template->height,
    'design' => $design,
    'backUrl' => route('templates.show', $template),
])
@endsection
