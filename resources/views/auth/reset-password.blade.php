@extends('layouts.auth', ['title' => 'Reset password'])

@section('content')
<div>
    <h1 class="font-display text-3xl font-semibold text-slate-900">Set a new password</h1>
    <p class="mt-2 text-sm text-slate-600">Choose a strong password you can remember.</p>

    <form method="POST" action="{{ route('password.store') }}" class="mt-8 space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <div>
            <label class="mb-1 block text-xs font-medium text-slate-700">Email</label>
            <input type="email" name="email" value="{{ old('email', $request->email) }}" required readonly
                   class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm shadow-sm">
        </div>
        <div>
            <label class="mb-1 block text-xs font-medium text-slate-700">New password</label>
            <input type="password" name="password" required autofocus
                   class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm shadow-sm focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100">
            @error('password')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="mb-1 block text-xs font-medium text-slate-700">Confirm password</label>
            <input type="password" name="password_confirmation" required
                   class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm shadow-sm focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100">
        </div>
        <button type="submit" class="w-full rounded-full bg-slate-900 px-4 py-3 text-sm font-semibold text-white shadow hover:bg-indigo-600">Reset password</button>
    </form>
</div>
@endsection
