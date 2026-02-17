<x-admin-layout title="Settings">
    <div class="max-w-3xl space-y-6">
        {{-- General Settings --}}
        <div class="bg-white rounded-xl border border-gray-100 p-6">
            <h3 class="font-semibold text-gray-900 mb-4">General Settings</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Platform Name</label>
                    <input type="text" value="SaaSPlatform" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-brand-500 focus:ring-1 focus:ring-brand-500/20 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Support Email</label>
                    <input type="email" value="support@saasplatform.com" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-brand-500 focus:ring-1 focus:ring-brand-500/20 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Timezone</label>
                    <select class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:border-brand-500 outline-none">
                        <option>Australia/Sydney</option>
                        <option>America/New_York</option>
                        <option>Europe/London</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Stripe Integration --}}
        <div class="bg-white rounded-xl border border-gray-100 p-6">
            <h3 class="font-semibold text-gray-900 mb-1">Stripe Integration</h3>
            <p class="text-sm text-gray-400 mb-4">Connect your Stripe account for payment processing</p>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Publishable Key</label>
                    <input type="text" value="pk_test_••••••••••••••••" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm bg-gray-50 font-mono text-gray-500" readonly>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Secret Key</label>
                    <input type="password" value="sk_test_secret_key_here" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm bg-gray-50 font-mono text-gray-500" readonly>
                </div>
                <div class="flex items-center gap-2 text-sm text-green-600">
                    <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                    Connected to Stripe (Test Mode)
                </div>
            </div>
        </div>

        {{-- Plan Management --}}
        <div class="bg-white rounded-xl border border-gray-100 p-6">
            <h3 class="font-semibold text-gray-900 mb-4">Plan Management</h3>
            <div class="space-y-3">
                @foreach($plans as $plan)
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <p class="font-medium text-gray-900">{{ $plan->name }}</p>
                        <p class="text-xs text-gray-400">${{ number_format($plan->monthly_price, 0) }}/mo &middot; ${{ number_format($plan->yearly_price, 0) }}/yr</p>
                    </div>
                    <div class="flex items-center gap-2">
                        @if($plan->is_popular) <span class="text-xs bg-brand-50 text-brand-700 px-2 py-0.5 rounded-full">Popular</span> @endif
                        <button class="text-sm text-brand-600 hover:text-brand-700 font-medium">Edit</button>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <button class="bg-brand-600 text-white px-6 py-2.5 rounded-lg font-medium text-sm hover:bg-brand-700 transition-colors">Save Changes</button>
    </div>
</x-admin-layout>
