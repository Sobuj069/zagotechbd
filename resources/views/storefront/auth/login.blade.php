@extends('layouts.storefront')

@section('title', 'Customer Login — Zagotechbd')

@section('content')
    <div class="max-w-md mx-auto px-3 sm:px-5 py-10">
        <div class="bg-white rounded-md border border-neutral-200 shadow-sm overflow-hidden">
            <div class="bg-black text-white px-6 py-4">
                <h1 class="text-lg font-extrabold tracking-tight">Customer <span class="text-[#72BF44]">Sign In</span></h1>
                <p class="text-xs text-neutral-400 mt-0.5">Track orders, manage addresses &amp; faster checkout.</p>
            </div>

            <form action="{{ route('customer.login.post') }}" method="POST" class="p-6 space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-bold text-neutral-700 mb-1">Email Address</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        placeholder="you@example.com"
                        class="w-full h-10 px-3 rounded border border-neutral-300 text-sm focus:outline-none focus:border-[#72BF44]"
                    >
                    @error('email') <p class="text-xs text-[#DC3545] mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-neutral-700 mb-1">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        placeholder="••••••••"
                        class="w-full h-10 px-3 rounded border border-neutral-300 text-sm focus:outline-none focus:border-[#72BF44]"
                    >
                    @error('password') <p class="text-xs text-[#DC3545] mt-1">{{ $message }}</p> @enderror
                </div>

                <label class="flex items-center gap-2 text-xs text-neutral-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="accent-[#72BF44]">
                    <span>Keep me signed in</span>
                </label>

                <button type="submit" class="w-full h-10 rounded bg-[#72BF44] hover:bg-[#5EA632] text-white text-sm font-extrabold transition cursor-pointer">
                    Sign In
                </button>

                <p class="text-center text-xs text-neutral-600 pt-2 border-t border-neutral-100">
                    New to Zagotechbd?
                    <a href="{{ route('customer.register') }}" class="font-bold text-[#5EA632] hover:underline">Create an Account</a>
                </p>
            </form>
        </div>
    </div>
@endsection
