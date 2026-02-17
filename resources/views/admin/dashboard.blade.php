<x-admin-layout title="Dashboard">

    {{-- Stats Cards --}}
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-8">
        @foreach([
            ['label' => 'Monthly Revenue', 'value' => '$' . number_format($stats['mrr'], 0), 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'green'],
            ['label' => 'Active Subscriptions', 'value' => $stats['active_subscriptions'], 'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z', 'color' => 'brand'],
            ['label' => 'Total Users', 'value' => $stats['total_users'], 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z', 'color' => 'blue'],
            ['label' => 'Total Contacts', 'value' => number_format($stats['total_contacts']), 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'color' => 'purple'],
            ['label' => 'Total Bookings', 'value' => $stats['total_bookings'], 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', 'color' => 'amber'],
            ['label' => 'Pending Bookings', 'value' => $stats['pending_bookings'], 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'orange'],
        ] as $stat)
        <div class="bg-white rounded-xl border border-gray-100 p-5">
            <div class="flex items-center justify-between mb-3">
                <span class="text-sm text-gray-500">{{ $stat['label'] }}</span>
                <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $stat['icon'] }}"/></svg>
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ $stat['value'] }}</p>
        </div>
        @endforeach
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        {{-- Plan Distribution --}}
        <div class="bg-white rounded-xl border border-gray-100 p-6">
            <h3 class="font-semibold text-gray-900 mb-4">Plan Distribution</h3>
            <div class="space-y-4">
                @foreach($planDistribution as $plan)
                <div>
                    <div class="flex justify-between text-sm mb-1.5">
                        <span class="text-gray-600">{{ $plan->name }}</span>
                        <span class="font-medium text-gray-900">{{ $plan->subscriptions_count }} users</span>
                    </div>
                    <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                        @php $maxSubs = $planDistribution->max('subscriptions_count') ?: 1; @endphp
                        <div class="h-full bg-brand-500 rounded-full" style="width: {{ round(($plan->subscriptions_count / $maxSubs) * 100) }}%"></div>
                    </div>
                    <p class="text-xs text-gray-400 mt-1">${{ number_format($revenueByPlan[$plan->id] ?? 0, 0) }} revenue</p>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Upcoming Bookings --}}
        <div class="bg-white rounded-xl border border-gray-100 p-6">
            <h3 class="font-semibold text-gray-900 mb-4">Upcoming Bookings</h3>
            @if($upcomingBookings->count())
            <div class="space-y-3">
                @foreach($upcomingBookings as $booking)
                <div class="flex items-start gap-3 pb-3 border-b border-gray-50 last:border-0">
                    <div class="w-10 h-10 bg-brand-50 rounded-lg flex items-center justify-center shrink-0">
                        <span class="text-brand-600 text-xs font-semibold">{{ $booking->starts_at->format('d') }}</span>
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-gray-900 truncate">{{ $booking->title }}</p>
                        <p class="text-xs text-gray-400">{{ $booking->user->name }} &middot; {{ $booking->starts_at->format('M j, g:ia') }}</p>
                    </div>
                    <span class="ml-auto text-xs px-2 py-0.5 rounded-full {{ $booking->status === 'confirmed' ? 'bg-green-50 text-green-700' : 'bg-yellow-50 text-yellow-700' }}">
                        {{ ucfirst($booking->status) }}
                    </span>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-sm text-gray-400">No upcoming bookings</p>
            @endif
        </div>

        {{-- Recent Activity --}}
        <div class="bg-white rounded-xl border border-gray-100 p-6">
            <h3 class="font-semibold text-gray-900 mb-4">Recent Activity</h3>
            <div class="space-y-3">
                @foreach($recentActivity as $activity)
                <div class="flex items-start gap-3 pb-3 border-b border-gray-50 last:border-0">
                    <div class="w-2 h-2 bg-brand-400 rounded-full mt-1.5 shrink-0"></div>
                    <div class="min-w-0">
                        <p class="text-sm text-gray-700">{{ $activity->description }}</p>
                        <p class="text-xs text-gray-400">{{ $activity->user?->name ?? 'System' }} &middot; {{ $activity->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

</x-admin-layout>
