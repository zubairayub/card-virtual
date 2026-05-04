@extends('layouts.storefront')

@section('content')
<section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
    <div class="grid gap-8 lg:grid-cols-[280px_1fr]">
        <x-account.sidebar />

        <div class="space-y-6">
            <div>
                <h1 class="font-display text-3xl font-semibold text-slate-900 sm:text-4xl">Profile</h1>
                <p class="mt-2 text-slate-600">Update your personal information and password.</p>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-6">
                <h2 class="font-display text-xl font-semibold">Personal info</h2>
                <form method="POST" action="{{ route('account.profile.update') }}" enctype="multipart/form-data" class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    @csrf @method('PATCH')

                    <div class="sm:col-span-2 flex items-center gap-4">
                        <img src="{{ auth()->user()->avatar_url }}" alt="" class="h-16 w-16 rounded-full">
                        <div>
                            <p class="text-sm font-semibold">Profile photo</p>
                            <input type="file" name="avatar" accept="image/*" class="mt-2 text-xs">
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-600">Name</label>
                        <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-400 focus:outline-none">
                        @error('name')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-600">Email</label>
                        <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-400 focus:outline-none">
                        @error('email')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-600">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-600">Country</label>
                        <input type="text" name="country" value="{{ old('country', auth()->user()->country) }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-600">City</label>
                        <input type="text" name="city" value="{{ old('city', auth()->user()->city) }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-600">Address</label>
                        <input type="text" name="address" value="{{ old('address', auth()->user()->address) }}" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-400 focus:outline-none">
                    </div>

                    <div class="sm:col-span-2">
                        <button type="submit" class="rounded-full bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-600">Save changes</button>
                    </div>
                </form>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-6">
                <h2 class="font-display text-xl font-semibold">Change password</h2>
                <form method="POST" action="{{ route('account.profile.password') }}" class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    @csrf @method('PATCH')
                    <div class="sm:col-span-2">
                        <label class="mb-1 block text-xs font-medium text-slate-600">Current password</label>
                        <input type="password" name="current_password" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-400 focus:outline-none">
                        @error('current_password')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-600">New password</label>
                        <input type="password" name="password" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-400 focus:outline-none">
                        @error('password')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-600">Confirm new password</label>
                        <input type="password" name="password_confirmation" required class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-400 focus:outline-none">
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit" class="rounded-full bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-600">Update password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
