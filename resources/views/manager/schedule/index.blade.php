<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Master Schedule - All Upcoming Events</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($reservations->isEmpty())
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No upcoming events</h3>
                            <p class="mt-1 text-sm text-gray-500">Schedule is clear for upcoming days.</p>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date & Time</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Event</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Room</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Requested By</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Assigned Employee</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Details</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @php
                                        $currentDate = null;
                                    @endphp
                                    @foreach($reservations as $reservation)
                                        @if($currentDate !== $reservation->event_date->format('Y-m-d'))
                                            @php
                                                $currentDate = $reservation->event_date->format('Y-m-d');
                                            @endphp
                                            <tr class="bg-indigo-50">
                                                <td colspan="6" class="px-6 py-3 text-sm font-bold text-indigo-900">
                                                    {{ $reservation->event_date->format('l, F d, Y') }}
                                                    @if($reservation->event_date->isToday())
                                                        <span class="ml-2 px-2 py-1 bg-indigo-200 text-indigo-900 text-xs rounded-full">Today</span>
                                                    @elseif($reservation->event_date->isTomorrow())
                                                        <span class="ml-2 px-2 py-1 bg-blue-200 text-blue-900 text-xs rounded-full">Tomorrow</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endif
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ date('g:i A', strtotime($reservation->start_time)) }}
                                                </div>
                                                <div class="text-xs text-gray-500">
                                                    to {{ date('g:i A', strtotime($reservation->end_time)) }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="text-sm font-medium text-gray-900">{{ $reservation->event_title }}</div>
                                                @if($reservation->event_description)
                                                    <div class="text-xs text-gray-500">{{ Str::limit($reservation->event_description, 50) }}</div>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">{{ $reservation->room->name }}</div>
                                                <div class="text-xs text-gray-500">{{ $reservation->room->location }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">{{ $reservation->user->name }}</div>
                                                <div class="text-xs text-gray-500">{{ $reservation->user->email }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($reservation->assignedEmployee)
                                                    <div class="flex items-center">
                                                        <svg class="w-4 h-4 mr-1 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                        </svg>
                                                        <span class="text-sm text-gray-900">{{ $reservation->assignedEmployee->name }}</span>
                                                    </div>
                                                @else
                                                    <span class="px-2 py-1 bg-orange-100 text-orange-800 text-xs rounded-full">Not Assigned</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                <button onclick="toggleDetails({{ $reservation->id }})" class="text-indigo-600 hover:text-indigo-900">
                                                    View Details
                                                </button>
                                            </td>
                                        </tr>
                                        <!-- Details Row (Hidden by default) -->
                                        <tr id="details-{{ $reservation->id }}" class="hidden bg-gray-50">
                                            <td colspan="6" class="px-6 py-4">
                                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                    <div>
                                                        <h4 class="font-semibold text-sm text-gray-900 mb-2">Event Information</h4>
                                                        @if($reservation->event_description)
                                                            <p class="text-sm text-gray-700 mb-2">
                                                                <span class="font-medium">Description:</span> {{ $reservation->event_description }}
                                                            </p>
                                                        @endif
                                                        @if($reservation->special_needs)
                                                            <p class="text-sm text-gray-700 mb-2">
                                                                <span class="font-medium">Special Requirements:</span> {{ $reservation->special_needs }}
                                                            </p>
                                                        @endif
                                                        @if($reservation->manager_notes)
                                                            <p class="text-sm text-gray-700">
                                                                <span class="font-medium">Manager Notes:</span> <em>{{ $reservation->manager_notes }}</em>
                                                            </p>
                                                        @endif
                                                    </div>
                                                    <div>
                                                        <h4 class="font-semibold text-sm text-gray-900 mb-2">Room Details</h4>
                                                        <p class="text-sm text-gray-700 mb-1">
                                                            <span class="font-medium">Capacity:</span> {{ $reservation->room->capacity }} people
                                                        </p>
                                                        @if($reservation->room->amenities)
                                                            <p class="text-sm text-gray-700">
                                                                <span class="font-medium">Amenities:</span> {{ implode(', ', $reservation->room->amenities) }}
                                                            </p>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleDetails(id) {
            const detailsRow = document.getElementById('details-' + id);
            detailsRow.classList.toggle('hidden');
        }
    </script>
</x-app-layout>