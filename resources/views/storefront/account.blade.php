@extends('layouts.storefront')

@section('title', 'My Account — Zagotechbd')

@section('content')
    <div class="max-w-[1380px] mx-auto px-3 sm:px-5 py-6 space-y-5" x-data="{ tab: 'orders' }">
        {{-- Account Header Banner --}}
        <div class="bg-[#0b1f3a] text-white rounded-md p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 shadow-sm">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-[#72BF44]">Customer Dashboard</p>
                <h1 class="text-xl font-extrabold mt-0.5">Hello, {{ $user->name }}</h1>
                <p class="text-xs text-slate-300 mt-0.5">{{ $user->email }}{{ $user->phone ? ' · '.$user->phone : '' }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                @if($user->is_admin)
                    <a href="{{ url('/admin') }}" class="px-4 py-2 rounded bg-[#72BF44] hover:bg-[#5EA632] text-white text-xs font-bold transition">
                        Open Admin Panel
                    </a>
                @endif
                <a href="{{ route('order.track') }}" class="px-4 py-2 rounded border border-slate-500 hover:border-white text-white text-xs font-bold transition">
                    Track Order
                </a>
                <form action="{{ route('customer.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded bg-red-600 hover:bg-red-700 text-white text-xs font-bold transition cursor-pointer">
                        Sign Out
                    </button>
                </form>
            </div>
        </div>

        {{-- KPI Cards --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <div class="bg-white rounded-md border border-neutral-200 border-t-4 border-t-[#0f294a] p-4 shadow-xs">
                <p class="text-[11px] font-bold uppercase text-neutral-500">Total Orders</p>
                <p class="text-2xl font-extrabold text-neutral-950 mt-1">{{ $stats['total_orders'] }}</p>
            </div>
            <div class="bg-white rounded-md border border-neutral-200 border-t-4 border-t-amber-500 p-4 shadow-xs">
                <p class="text-[11px] font-bold uppercase text-neutral-500">Active Orders</p>
                <p class="text-2xl font-extrabold text-neutral-950 mt-1">{{ $stats['active_orders'] }}</p>
            </div>
            <div class="bg-white rounded-md border border-neutral-200 border-t-4 border-t-[#72BF44] p-4 shadow-xs">
                <p class="text-[11px] font-bold uppercase text-neutral-500">Delivered</p>
                <p class="text-2xl font-extrabold text-neutral-950 mt-1">{{ $stats['delivered_orders'] }}</p>
            </div>
            <div class="bg-white rounded-md border border-neutral-200 border-t-4 border-t-sky-600 p-4 shadow-xs">
                <p class="text-[11px] font-bold uppercase text-neutral-500">Total Spent</p>
                <p class="text-2xl font-extrabold text-neutral-950 mt-1">Tk {{ number_format($stats['total_spent'], 0) }}</p>
            </div>
        </div>

        {{-- Navigation Tabs --}}
        <div class="flex flex-wrap gap-2 border-b border-neutral-200 pb-2">
            <button
                type="button"
                @click="tab = 'orders'"
                class="px-4 py-2 rounded-md text-xs font-bold transition cursor-pointer"
                :class="tab === 'orders' ? 'bg-black text-white' : 'bg-white border border-neutral-300 text-neutral-700 hover:bg-neutral-100'"
            >My Orders ({{ $orders->count() }})</button>
            <button
                type="button"
                @click="tab = 'profile'"
                class="px-4 py-2 rounded-md text-xs font-bold transition cursor-pointer"
                :class="tab === 'profile' ? 'bg-black text-white' : 'bg-white border border-neutral-300 text-neutral-700 hover:bg-neutral-100'"
            >Profile &amp; Address</button>
            <button
                type="button"
                @click="tab = 'security'"
                class="px-4 py-2 rounded-md text-xs font-bold transition cursor-pointer"
                :class="tab === 'security' ? 'bg-black text-white' : 'bg-white border border-neutral-300 text-neutral-700 hover:bg-neutral-100'"
            >Password</button>
            <button
                type="button"
                @click="tab = 'reviews'"
                class="px-4 py-2 rounded-md text-xs font-bold transition cursor-pointer"
                :class="tab === 'reviews' ? 'bg-black text-white' : 'bg-white border border-neutral-300 text-neutral-700 hover:bg-neutral-100'"
            >My Reviews ({{ $reviews->count() }})</button>
        </div>

        {{-- Orders Tab --}}
        <section x-show="tab === 'orders'" class="bg-white rounded-md border border-neutral-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm border-collapse">
                    <thead class="bg-neutral-100 text-xs uppercase text-neutral-600">
                        <tr>
                            <th class="text-left px-4 py-3 border-b border-neutral-200">Order #</th>
                            <th class="text-left px-4 py-3 border-b border-neutral-200">Date</th>
                            <th class="text-left px-4 py-3 border-b border-neutral-200">Items</th>
                            <th class="text-left px-4 py-3 border-b border-neutral-200">Status</th>
                            <th class="text-left px-4 py-3 border-b border-neutral-200">Courier</th>
                            <th class="text-right px-4 py-3 border-b border-neutral-200">Total</th>
                            <th class="text-right px-4 py-3 border-b border-neutral-200">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100 text-xs sm:text-sm">
                        @forelse($orders as $order)
                            <tr class="hover:bg-neutral-50">
                                <td class="px-4 py-3 font-extrabold text-neutral-950 whitespace-nowrap">{{ $order->order_number }}</td>
                                <td class="px-4 py-3 text-neutral-600 whitespace-nowrap">{{ $order->created_at?->format('d M Y') }}</td>
                                <td class="px-4 py-3 text-neutral-700">{{ $order->items->sum('quantity') }} item(s)</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-[#5EA632] border border-emerald-200">
                                        {{ $order->status->getLabel() }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-xs text-neutral-600 whitespace-nowrap">
                                    @if($order->courier_provider)
                                        <span class="font-bold text-neutral-900">{{ ucfirst($order->courier_provider) }}</span>
                                        @if($order->courier_consignment_id)
                                            <br><span class="text-[11px]">{{ $order->courier_consignment_id }}</span>
                                        @endif
                                    @else
                                        <span class="text-neutral-400">Pending dispatch</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right font-extrabold whitespace-nowrap">Tk {{ number_format((float) $order->total, 0) }}</td>
                                <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                                    <a href="{{ route('order.track', ['order_number' => $order->order_number]) }}" class="text-xs font-bold text-[#5EA632] hover:underline">Track</a>
                                    <a href="{{ route('order.confirmation', $order) }}" class="text-xs font-bold text-neutral-700 hover:underline">Invoice</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-10 text-center text-sm text-neutral-500">
                                    You haven't placed any orders yet.
                                    <a href="{{ route('shop.index') }}" class="font-bold text-[#5EA632] hover:underline ml-1">Start Shopping &rarr;</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Profile Tab --}}
        <section x-show="tab === 'profile'" x-cloak class="bg-white rounded-md border border-neutral-200 shadow-xs p-5 max-w-2xl">
            <h2 class="text-base font-extrabold text-neutral-900 mb-4">Profile &amp; Default Delivery Address</h2>
            <form action="{{ route('customer.profile.update') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="profile_name" class="block text-xs font-bold text-neutral-700 mb-1">Full Name</label>
                    <input id="profile_name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full h-10 px-3 rounded border border-neutral-300 text-sm focus:outline-none focus:border-[#72BF44]">
                </div>
                <div>
                    <label for="profile_phone" class="block text-xs font-bold text-neutral-700 mb-1">Phone Number</label>
                    <input id="profile_phone" type="tel" name="phone" value="{{ old('phone', $user->phone) }}" required class="w-full h-10 px-3 rounded border border-neutral-300 text-sm focus:outline-none focus:border-[#72BF44]">
                </div>
                <div>
                    <label for="profile_city" class="block text-xs font-bold text-neutral-700 mb-1">District / City</label>
                    <input id="profile_city" type="text" name="city" value="{{ old('city', $user->city) }}" placeholder="Dhaka" class="w-full h-10 px-3 rounded border border-neutral-300 text-sm focus:outline-none focus:border-[#72BF44]">
                </div>
                <div>
                    <label for="profile_postal" class="block text-xs font-bold text-neutral-700 mb-1">Postal Code</label>
                    <input id="profile_postal" type="text" name="postal_code" value="{{ old('postal_code', $user->postal_code) }}" placeholder="1207" class="w-full h-10 px-3 rounded border border-neutral-300 text-sm focus:outline-none focus:border-[#72BF44]">
                </div>
                <div class="sm:col-span-2">
                    <label for="profile_address" class="block text-xs font-bold text-neutral-700 mb-1">Default Delivery Address</label>
                    <textarea id="profile_address" name="address" rows="2" class="w-full p-3 rounded border border-neutral-300 text-sm focus:outline-none focus:border-[#72BF44]">{{ old('address', $user->address) }}</textarea>
                </div>
                <div class="sm:col-span-2">
                    <button type="submit" class="px-5 h-10 rounded bg-[#72BF44] hover:bg-[#5EA632] text-white text-xs font-bold transition cursor-pointer">
                        Save Changes
                    </button>
                </div>
            </form>
        </section>

        {{-- Security / Password Tab --}}
        <section x-show="tab === 'security'" x-cloak class="bg-white rounded-md border border-neutral-200 shadow-xs p-5 max-w-lg">
            <h2 class="text-base font-extrabold text-neutral-900 mb-4">Change Password</h2>
            <form action="{{ route('customer.password.update') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="block text-xs font-bold text-neutral-700 mb-1">Current Password</label>
                    <input id="current_password" type="password" name="current_password" required class="w-full h-10 px-3 rounded border border-neutral-300 text-sm focus:outline-none focus:border-[#72BF44]">
                    @error('current_password') <p class="text-xs text-[#DC3545] mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="new_password" class="block text-xs font-bold text-neutral-700 mb-1">New Password</label>
                    <input id="new_password" type="password" name="password" required class="w-full h-10 px-3 rounded border border-neutral-300 text-sm focus:outline-none focus:border-[#72BF44]">
                    @error('password') <p class="text-xs text-[#DC3545] mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="new_password_confirmation" class="block text-xs font-bold text-neutral-700 mb-1">Confirm New Password</label>
                    <input id="new_password_confirmation" type="password" name="password_confirmation" required class="w-full h-10 px-3 rounded border border-neutral-300 text-sm focus:outline-none focus:border-[#72BF44]">
                </div>
                <button type="submit" class="px-5 h-10 rounded bg-black hover:bg-[#72BF44] text-white text-xs font-bold transition cursor-pointer">
                    Update Password
                </button>
            </form>
        </section>

        {{-- Reviews Tab --}}
        <section x-show="tab === 'reviews'" x-cloak class="bg-white rounded-md border border-neutral-200 shadow-xs p-5">
            <h2 class="text-base font-extrabold text-neutral-900 mb-4">My Product Reviews</h2>
            @forelse($reviews as $review)
                <div class="py-3 border-b border-neutral-100 last:border-b-0">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-bold text-sm text-neutral-900">{{ $review->product?->name ?? 'Product' }}</span>
                        <span class="text-xs font-bold text-amber-500">{{ str_repeat('★', $review->rating) }}</span>
                    </div>
                    <p class="text-xs text-neutral-600 mt-1">{{ $review->comment }}</p>
                    <p class="text-[11px] text-neutral-400 mt-1">{{ $review->is_approved ? 'Published' : 'Pending approval' }} &bull; {{ $review->created_at?->format('d M Y') }}</p>
                </div>
            @empty
                <p class="text-sm text-neutral-500">You haven't submitted any reviews yet.</p>
            @endforelse
        </section>
    </div>
@endsection
