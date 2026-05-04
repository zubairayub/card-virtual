@extends('layouts.auth', ['title' => 'Confirm password'])

@section('content')
<div>
    <h1 class="font-display text-3xl font-semibold text-slate-900">Confirm your password</h1>
    <p class="mt-2 text-sm text-slate-600">Please confirm your password before continuing.</p>

    <form method="POST" action="{{ route('password.confirm') }}" class="mt-8 space-y-4">
        @csrf
        <div>
            <label class="mb-1 block text-xs font-medium text-slate-700">Password</label>
            <input type="password" name="password" required autofocus
                   class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm shadow-sm focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-100">
            @error('password')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
        </div>
        <button type="submit" class="w-full rounded-full bg-slate-900 px-4 py-3 text-sm font-semibold text-white shadow hover:bg-indigo-600">Confirm</button>
    </form>
</div>
@endsection
