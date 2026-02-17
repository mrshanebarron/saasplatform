<x-admin-layout title="Users">
    <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
        <div class="p-5 border-b border-gray-100 flex items-center justify-between">
            <p class="text-sm text-gray-500">{{ $users->count() }} registered users</p>
            <button class="bg-brand-600 text-white text-sm px-4 py-2 rounded-lg hover:bg-brand-700 transition-colors">Add User</button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="bg-gray-50 text-left">
                    <th class="px-5 py-3 font-medium text-gray-500">User</th>
                    <th class="px-5 py-3 font-medium text-gray-500">Company</th>
                    <th class="px-5 py-3 font-medium text-gray-500">Plan</th>
                    <th class="px-5 py-3 font-medium text-gray-500">Status</th>
                    <th class="px-5 py-3 font-medium text-gray-500">Joined</th>
                </tr></thead>
                <tbody>
                    @foreach($users as $user)
                    <tr class="border-b border-gray-50 hover:bg-gray-50/50">
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-brand-100 rounded-full flex items-center justify-center text-brand-700 text-xs font-semibold">{{ strtoupper(substr($user->name, 0, 2)) }}</div>
                                <div>
                                    <p class="font-medium text-gray-900">{{ $user->name }}</p>
                                    <p class="text-xs text-gray-400">{{ $user->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3 text-gray-600">{{ $user->company ?? '—' }}</td>
                        <td class="px-5 py-3">
                            @if($user->subscription)
                                <span class="text-xs bg-brand-50 text-brand-700 px-2 py-0.5 rounded-full font-medium">{{ $user->subscription->plan->name }}</span>
                            @else
                                <span class="text-xs text-gray-400">No plan</span>
                            @endif
                        </td>
                        <td class="px-5 py-3">
                            <span class="inline-flex items-center gap-1.5 text-xs {{ $user->is_active ? 'text-green-600' : 'text-gray-400' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $user->is_active ? 'bg-green-500' : 'bg-gray-300' }}"></span>
                                {{ $user->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-gray-400">{{ $user->created_at->format('M j, Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
