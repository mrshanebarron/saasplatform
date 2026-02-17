<x-admin-layout title="Bookings">
    <div class="flex flex-wrap gap-3 mb-6">
        @foreach(['pending' => 'yellow', 'confirmed' => 'blue', 'completed' => 'green'] as $status => $color)
        <span class="text-xs font-medium px-3 py-1.5 rounded-full bg-{{ $color }}-50 text-{{ $color }}-700">
            {{ ucfirst($status) }}: {{ $statusCounts[$status] ?? 0 }}
        </span>
        @endforeach
    </div>

    <div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
        <div class="p-5 border-b border-gray-100 flex items-center justify-between">
            <p class="text-sm text-gray-500">{{ $bookings->count() }} total bookings</p>
            <button class="bg-brand-600 text-white text-sm px-4 py-2 rounded-lg hover:bg-brand-700 transition-colors">New Booking</button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="bg-gray-50 text-left">
                    <th class="px-5 py-3 font-medium text-gray-500">Booking</th>
                    <th class="px-5 py-3 font-medium text-gray-500">User</th>
                    <th class="px-5 py-3 font-medium text-gray-500">Contact</th>
                    <th class="px-5 py-3 font-medium text-gray-500">Date/Time</th>
                    <th class="px-5 py-3 font-medium text-gray-500">Type</th>
                    <th class="px-5 py-3 font-medium text-gray-500">Status</th>
                    <th class="px-5 py-3 font-medium text-gray-500 text-right">Value</th>
                </tr></thead>
                <tbody>
                    @foreach($bookings as $booking)
                    <tr class="border-b border-gray-50 hover:bg-gray-50/50">
                        <td class="px-5 py-3 font-medium text-gray-900">{{ $booking->title }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ $booking->user->name }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ $booking->contact?->full_name ?? '—' }}</td>
                        <td class="px-5 py-3 text-gray-500">{{ $booking->starts_at->format('M j, g:ia') }}</td>
                        <td class="px-5 py-3 text-gray-400 capitalize">{{ $booking->type }}</td>
                        <td class="px-5 py-3">
                            @php $colors = ['pending' => 'yellow', 'confirmed' => 'blue', 'completed' => 'green']; @endphp
                            <span class="text-xs px-2 py-0.5 rounded-full bg-{{ $colors[$booking->status] ?? 'gray' }}-50 text-{{ $colors[$booking->status] ?? 'gray' }}-700 font-medium">{{ ucfirst($booking->status) }}</span>
                        </td>
                        <td class="px-5 py-3 text-right font-medium text-gray-900">{{ $booking->value ? '$' . number_format($booking->value, 0) : '—' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
