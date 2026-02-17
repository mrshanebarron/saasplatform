<x-layout title="SaaSPlatform">
    {{-- Nav --}}
    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 flex justify-between items-center h-16">
            <a href="/" class="flex items-center gap-2">
                <div class="w-8 h-8 bg-brand-500 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <span class="font-bold text-lg text-gray-900">SaaSPlatform</span>
            </a>
            <div class="flex items-center gap-6">
                <a href="#pricing" class="text-sm text-gray-600 hover:text-brand-600">Pricing</a>
                <a href="#features" class="text-sm text-gray-600 hover:text-brand-600">Features</a>
                <a href="{{ route('admin.dashboard') }}" class="bg-brand-600 text-white text-sm font-medium px-5 py-2 rounded-lg hover:bg-brand-700 transition-colors">Admin Demo</a>
            </div>
        </div>
    </nav>

    {{-- Hero --}}
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-brand-50 via-white to-purple-50/30"></div>
        <div class="relative max-w-6xl mx-auto px-4 sm:px-6 py-20 md:py-32 text-center">
            <div class="inline-flex items-center gap-2 bg-brand-50 text-brand-700 text-xs font-medium px-3 py-1.5 rounded-full mb-6">
                <span class="w-1.5 h-1.5 bg-brand-500 rounded-full animate-pulse"></span>
                Now with Stripe Integration
            </div>
            <h1 class="text-4xl md:text-6xl font-bold text-gray-900 leading-tight mb-6 max-w-3xl mx-auto">
                The all-in-one platform to <span class="text-brand-600">grow your business</span>
            </h1>
            <p class="text-lg text-gray-500 max-w-xl mx-auto mb-10 leading-relaxed">
                CRM, bookings, subscriptions, and analytics — all in one beautiful dashboard. Built for teams that move fast.
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{ route('admin.dashboard') }}" class="bg-brand-600 text-white px-8 py-3.5 rounded-lg font-medium hover:bg-brand-700 transition-all shadow-lg shadow-brand-500/20 hover:shadow-brand-500/30">
                    Try the Dashboard
                </a>
                <a href="#pricing" class="border border-gray-200 text-gray-700 px-8 py-3.5 rounded-lg font-medium hover:border-brand-200 hover:text-brand-600 transition-all">
                    View Pricing
                </a>
            </div>
        </div>
    </section>

    {{-- Features --}}
    <section id="features" class="max-w-6xl mx-auto px-4 sm:px-6 py-20">
        <div class="text-center mb-14">
            <p class="text-brand-600 font-semibold text-sm mb-2">FEATURES</p>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900">Everything you need to scale</h2>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
            @foreach([
                ['title' => 'CRM & Contacts', 'desc' => 'Manage leads, customers, and prospects with a powerful contact management system. Track lifetime value, communication history, and deal pipeline.', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                ['title' => 'Booking Management', 'desc' => 'Schedule meetings, calls, and consultations with built-in calendar integration. Automated reminders and conflict detection.', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                ['title' => 'Subscription Billing', 'desc' => 'Flexible subscription plans with Stripe integration. Monthly and yearly billing, usage tracking, and automated invoicing.', 'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z'],
                ['title' => 'Admin Dashboard', 'desc' => 'Real-time analytics with MRR tracking, user growth, booking metrics, and revenue breakdowns at a glance.', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                ['title' => 'Role Management', 'desc' => 'Fine-grained permissions with admin, manager, and user roles. Control who sees what across your entire organization.', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                ['title' => 'Activity Tracking', 'desc' => 'Complete audit trail of every action. See who did what, when, with full event logging and reporting capabilities.', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
            ] as $feature)
            <div class="bg-white rounded-xl border border-gray-100 p-7 hover:shadow-lg hover:border-brand-100 transition-all group">
                <div class="w-12 h-12 bg-brand-50 rounded-xl flex items-center justify-center mb-5 group-hover:bg-brand-100 transition-colors">
                    <svg class="w-6 h-6 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $feature['icon'] }}"/></svg>
                </div>
                <h3 class="font-semibold text-gray-900 mb-2">{{ $feature['title'] }}</h3>
                <p class="text-sm text-gray-500 leading-relaxed">{{ $feature['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </section>

    {{-- Pricing --}}
    <section id="pricing" class="bg-gray-900 text-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-20" x-data="{ yearly: true }">
            <div class="text-center mb-14">
                <p class="text-brand-400 font-semibold text-sm mb-2">PRICING</p>
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Plans that grow with you</h2>
                <div class="inline-flex items-center bg-white/5 rounded-full p-1 gap-1">
                    <button @click="yearly = false" :class="!yearly ? 'bg-brand-600 text-white' : 'text-gray-400'" class="px-4 py-1.5 rounded-full text-sm font-medium transition-all">Monthly</button>
                    <button @click="yearly = true" :class="yearly ? 'bg-brand-600 text-white' : 'text-gray-400'" class="px-4 py-1.5 rounded-full text-sm font-medium transition-all">Yearly <span class="text-xs text-green-400">Save 17%</span></button>
                </div>
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                @foreach($plans as $plan)
                <div class="bg-white/5 rounded-2xl border {{ $plan->is_popular ? 'border-brand-500 ring-1 ring-brand-500' : 'border-white/10' }} p-8 relative">
                    @if($plan->is_popular)
                        <div class="absolute -top-3 left-1/2 -translate-x-1/2 bg-brand-600 text-white text-xs font-semibold px-4 py-1 rounded-full">Most Popular</div>
                    @endif
                    <h3 class="font-semibold text-xl text-white mb-2">{{ $plan->name }}</h3>
                    <p class="text-sm text-gray-400 mb-6">{{ $plan->description }}</p>
                    <div class="mb-6">
                        <span class="text-4xl font-bold text-white" x-text="yearly ? '${{ number_format($plan->yearly_price / 12, 0) }}' : '${{ number_format($plan->monthly_price, 0) }}'"></span>
                        <span class="text-gray-400 text-sm">/month</span>
                        <p x-show="yearly" class="text-xs text-gray-500 mt-1">Billed yearly at ${{ number_format($plan->yearly_price, 0) }}</p>
                    </div>
                    <ul class="space-y-3 mb-8">
                        @foreach($plan->features as $feature)
                        <li class="flex items-center gap-2 text-sm text-gray-300">
                            <svg class="w-4 h-4 text-brand-400 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            {{ $feature }}
                        </li>
                        @endforeach
                    </ul>
                    <button class="{{ $plan->is_popular ? 'bg-brand-600 hover:bg-brand-700 text-white' : 'bg-white/10 hover:bg-white/20 text-white' }} w-full py-3 rounded-lg font-medium text-sm transition-colors">
                        Get Started
                    </button>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="max-w-6xl mx-auto px-4 sm:px-6 py-20 text-center">
        <h2 class="text-3xl font-bold text-gray-900 mb-4">Ready to see it in action?</h2>
        <p class="text-gray-500 mb-8 max-w-md mx-auto">Explore the full admin dashboard with real demo data. No signup required.</p>
        <a href="{{ route('admin.dashboard') }}" class="inline-block bg-brand-600 text-white px-10 py-3.5 rounded-lg font-medium hover:bg-brand-700 transition-all shadow-lg shadow-brand-500/20">
            Explore the Dashboard
        </a>
    </section>

    {{-- Footer --}}
    <footer class="bg-gray-900 text-gray-400 border-t border-gray-800">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10 flex flex-col sm:flex-row justify-between items-center gap-4">
            <p class="text-sm">&copy; {{ date('Y') }} SaaSPlatform. Built with Laravel.</p>
            <p class="text-xs text-gray-600">Demo — no real payments processed</p>
        </div>
    </footer>
</x-layout>
