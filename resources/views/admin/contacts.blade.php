<x-admin-layout title="Contacts">
    {{-- Status pills --}}
    <div class="flex flex-wrap gap-3 mb-6">
        @foreach(['lead' => 'blue', 'customer' => 'green', 'prospect' => 'purple'] as $status => $color)
        <span class="text-xs font-medium px-3 py-1.5 rounded-full bg-{{ $color }}-50 text-{{ $color }}-700">
            {{ ucfirst($status) }}: {{ $statusCounts[$status] ?? 0 }}
        </span>
        @endforeach
    </div>

    <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
        <div class="p-5 border-b border-gray-100 flex items-center justify-between">
            <p class="text-sm text-gray-500">{{ $contacts->count() }} total contacts</p>
            <button class="bg-brand-600 text-white text-sm px-4 py-2 rounded-lg hover:bg-brand-700 transition-colors">Add Contact</button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="bg-gray-50 text-left">
                    <th class="px-5 py-3 font-medium text-gray-500">Name</th>
                    <th class="px-5 py-3 font-medium text-gray-500">Company</th>
                    <th class="px-5 py-3 font-medium text-gray-500">Status</th>
                    <th class="px-5 py-3 font-medium text-gray-500">Source</th>
                    <th class="px-5 py-3 font-medium text-gray-500">Value</th>
                    <th class="px-5 py-3 font-medium text-gray-500">Owner</th>
                    <th class="px-5 py-3 font-medium text-gray-500">Last Contact</th>
                </tr></thead>
                <tbody>
                    @foreach($contacts as $contact)
                    <tr class="border-b border-gray-50 hover:bg-gray-50/50">
                        <td class="px-5 py-3">
                            <p class="font-medium text-gray-900">{{ $contact->full_name }}</p>
                            <p class="text-xs text-gray-400">{{ $contact->email ?? 'No email' }}</p>
                        </td>
                        <td class="px-5 py-3 text-gray-600">{{ $contact->company ?? '—' }}</td>
                        <td class="px-5 py-3">
                            @php $statusColors = ['lead' => 'blue', 'customer' => 'green', 'prospect' => 'purple']; @endphp
                            <span class="text-xs px-2 py-0.5 rounded-full bg-{{ $statusColors[$contact->status] ?? 'gray' }}-50 text-{{ $statusColors[$contact->status] ?? 'gray' }}-700 font-medium">
                                {{ ucfirst($contact->status) }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-gray-400 capitalize">{{ $contact->source ?? '—' }}</td>
                        <td class="px-5 py-3 font-medium text-gray-900">${{ number_format($contact->lifetime_value, 0) }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ $contact->user->name }}</td>
                        <td class="px-5 py-3 text-gray-400">{{ $contact->last_contact_at?->diffForHumans() ?? '—' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
