@extends('layouts.auth', ['title' => 'Forgot password'])

@section('content')
<div>
    <h1 class="font-display text-3xl font-semibold text-slate-900">Forgot your password?</h1>
    <p class="mt-2 text-sm text-slate-600">Enter your email and we'll send you a reset link.</p>

    @if (session('status'))
        <div class="mt-4 rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="mt-8 space-y-4">
        @csrf
        <div>
            <label class="mb-1 block text-xs font-medium text-slate-700">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                   class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm shadow-sm focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100">
            @error('email')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
        </div>
        <button type="submit" class="w-full rounded-full bg-slate-900 px-4 py-3 text-sm font-semibold text-white shadow hover:bg-indigo-600">Send reset link</button>
        <p class="text-center text-sm text-slate-600">
            <a href="{{ route('login') }}" class="font-semibold text-indigo-600 hover:underline">Back to sign in</a>
        </p>
    </form>
</div>
@endsection
