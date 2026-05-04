@extends('layouts.auth', ['title' => 'Verify email'])

@section('content')
<div>
    <h1 class="font-display text-3xl font-semibold text-slate-900">Verify your email</h1>
    <p class="mt-2 text-sm text-slate-600">Thanks for signing up! Please click the link we just sent to your email to verify your address.</p>

    @if (session('status') === 'verification-link-sent')
        <div class="mt-4 rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-700">A new verification link has been sent.</div>
    @endif

    <div class="mt-8 flex flex-wrap items-center gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="rounded-full bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white shadow hover:bg-indigo-600">Resend email</button>
        </form>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm text-slate-600 hover:text-rose-600">Sign out</button>
        </form>
    </div>
</div>
@endsection
