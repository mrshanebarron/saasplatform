<x-admin-layout title="Subscriptions">
    {{-- Plan summary --}}
    <div class="grid sm:grid-cols-3 gap-4 mb-6">
        @foreach($plans as $plan)
        <div class="bg-white rounded-xl border border-gray-100 p-5">
            <div class="flex items-center justify-between mb-2">
                <h3 class="font-semibold text-gray-900">{{ $plan->name }}</h3>
                <span class="text-xs bg-brand-50 text-brand-700 px-2 py-0.5 rounded-full">{{ $plan->subscriptions_count }} active</span>
            </div>
            <p class="text-2xl font-bold text-gray-900">${{ number_format($plan->monthly_price, 0) }}<span class="text-sm text-gray-400 font-normal">/mo</span></p>
        </div>
        @endforeach
    </div>

    <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
        <div class="p-5 border-b border-gray-100">
            <p class="text-sm text-gray-500">{{ $subscriptions->count() }} total subscriptions</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="bg-gray-50 text-left">
                    <th class="px-5 py-3 font-medium text-gray-500">User</th>
                    <th class="px-5 py-3 font-medium text-gray-500">Plan</th>
                    <th class="px-5 py-3 font-medium text-gray-500">Billing</th>
                    <th class="px-5 py-3 font-medium text-gray-500">Amount</th>
                    <th class="px-5 py-3 font-medium text-gray-500">Status</th>
                    <th class="px-5 py-3 font-medium text-gray-500">Period End</th>
                    <th class="px-5 py-3 font-medium text-gray-500">Stripe ID</th>
                </tr></thead>
                <tbody>
                    @foreach($subscriptions as $sub)
                    <tr class="border-b border-gray-50 hover:bg-gray-50/50">
                        <td class="px-5 py-3">
                            <p class="font-medium text-gray-900">{{ $sub->user->name }}</p>
                            <p class="text-xs text-gray-400">{{ $sub->user->email }}</p>
                        </td>
                        <td class="px-5 py-3"><span class="text-xs bg-brand-50 text-brand-700 px-2 py-0.5 rounded-full font-medium">{{ $sub->plan->name }}</span></td>
                        <td class="px-5 py-3 text-gray-600 capitalize">{{ $sub->billing_cycle }}</td>
                        <td class="px-5 py-3 font-medium text-gray-900">${{ number_format($sub->amount, 2) }}</td>
                        <td class="px-5 py-3">
                            <span class="inline-flex items-center gap-1.5 text-xs {{ $sub->status === 'active' ? 'text-green-600' : 'text-gray-400' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $sub->status === 'active' ? 'bg-green-500' : 'bg-gray-300' }}"></span>
                                {{ ucfirst($sub->status) }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-gray-400">{{ $sub->current_period_end->format('M j, Y') }}</td>
                        <td class="px-5 py-3 text-xs text-gray-400 font-mono">{{ $sub->stripe_subscription_id }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
