@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="flex min-h-[calc(100vh-3rem)] items-center justify-center">
        <div class="w-full max-w-md rounded-3xl border border-[#eff4ff] bg-white p-6 shadow-soft md:p-8">
            <div class="mb-8 text-center">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-primary-fixed text-primary-container">
                    <span class="material-symbols-outlined text-3xl">inventory_2</span>
                </div>
                <h1 class="text-2xl font-bold tracking-tight text-on-surface">Login</h1>
                <p class="mt-2 text-sm text-on-surface-variant">Masuk menggunakan email/username dan password.</p>
            </div>

            <form method="POST" action="{{ route('login.attempt') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="mb-2 block text-xs font-bold uppercase tracking-wider text-on-surface-variant" for="login">Email / Username</label>
                    <input class="w-full rounded-xl border-outline-variant bg-white px-4 py-3 text-sm shadow-sm transition-all focus:border-primary-container focus:ring-2 focus:ring-primary-container/20 @error('login') border-error @enderror" id="login" name="login" value="{{ old('login') }}" autofocus>
                    @error('login')<p class="mt-2 text-sm text-error">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="mb-2 block text-xs font-bold uppercase tracking-wider text-on-surface-variant" for="password">Password</label>
                    <input class="w-full rounded-xl border-outline-variant bg-white px-4 py-3 text-sm shadow-sm transition-all focus:border-primary-container focus:ring-2 focus:ring-primary-container/20 @error('password') border-error @enderror" id="password" name="password" type="password">
                    @error('password')<p class="mt-2 text-sm text-error">{{ $message }}</p>@enderror
                </div>

                <label class="flex items-center gap-3 text-sm text-on-surface-variant">
                    <input class="rounded border-outline-variant text-primary-container focus:ring-primary-container" name="remember" type="checkbox" value="1">
                    Ingat saya
                </label>

                <button class="flex w-full items-center justify-center gap-2 rounded-xl bg-primary-container px-5 py-3 text-sm font-bold text-white shadow-fab transition-all hover:brightness-110 active:scale-95" type="submit">
                    <span class="material-symbols-outlined text-xl">login</span>
                    Login
                </button>
            </form>

            <div class="mt-6 rounded-2xl bg-surface-container-low p-4 text-center text-sm text-on-surface-variant">
                Default: <span class="font-semibold text-on-surface">admin@example.com</span> / <span class="font-semibold text-on-surface">password</span>
            </div>
        </div>
    </div>
@endsection
