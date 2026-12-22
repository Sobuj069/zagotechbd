@extends('layouts.storefront')

@section('title', 'Create Account — Zagotechbd')

@section('content')
    <div class="max-w-md mx-auto px-3 sm:px-5 py-10">
        <div class="bg-white rounded-md border border-neutral-200 shadow-sm overflow-hidden">
            <div class="bg-black text-white px-6 py-4">
                <h1 class="text-lg font-extrabold tracking-tight">Create <span class="text-[#72BF44]">Account</span></h1>
                <p class="text-xs text-neutral-400 mt-0.5">Save your delivery details and track every order live.</p>
            </div>

            <form action="{{ route('customer.register.post') }}" method="POST" class="p-6 space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-xs font-bold text-neutral-700 mb-1">Full Name</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        placeholder="Your full name"
                        class="w-full h-10 px-3 rounded border border-neutral-300 text-sm focus:outline-none focus:border-[#72BF44]"
                    >
                    @error('name') <p class="text-xs text-[#DC3545] mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="phone" class="block text-xs font-bold text-neutral-700 mb-1">Phone Number</label>
                    <input
                        id="phone"
                        type="tel"
                        name="phone"
                        value="{{ old('phone') }}"
                        required
                        placeholder="01XXXXXXXXX"
                        class="w-full h-10 px-3 rounded border border-neutral-300 text-sm focus:outline-none focus:border-[#72BF44]"
                    >
                    @error('phone') <p class="text-xs text-[#DC3545] mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="block text-xs font-bold text-neutral-700 mb-1">Email Address</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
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
                        placeholder="Minimum 6 characters"
                        class="w-full h-10 px-3 rounded border border-neutral-300 text-sm focus:outline-none focus:border-[#72BF44]"
                    >
                    @error('password') <p class="text-xs text-[#DC3545] mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-neutral-700 mb-1">Confirm Password</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        placeholder="Re-enter password"
                        class="w-full h-10 px-3 rounded border border-neutral-300 text-sm focus:outline-none focus:border-[#72BF44]"
                    >
                </div>

                <button type="submit" class="w-full h-10 rounded bg-[#72BF44] hover:bg-[#5EA632] text-white text-sm font-extrabold transition cursor-pointer">
                    Create Account
                </button>

                <p class="text-center text-xs text-neutral-600 pt-2 border-t border-neutral-100">
                    Already registered?
                    <a href="{{ route('customer.login') }}" class="font-bold text-[#5EA632] hover:underline">Sign In</a>
                </p>
            </form>
        </div>
    </div>
@endsection
