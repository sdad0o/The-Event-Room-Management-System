<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pending Reservation Requests</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @forelse($reservations as $reservation)
                        <div class="border border-gray-200 rounded-lg p-6 mb-4 hover:shadow-md transition">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $reservation->event_title }}</h3>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                        <div>
                                            <p class="text-sm text-gray-600">
                                                <span class="font-medium">Requested by:</span> {{ $reservation->user->name }}
                                            </p>
                                            <p class="text-sm text-gray-600">
                                                <span class="font-medium">Email:</span> {{ $reservation->user->email }}
                                            </p>
                                            <p class="text-sm text-gray-600">
                                                <span class="font-medium">Room:</span> {{ $reservation->room->name }} ({{ $reservation->room->location }})
                                            </p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-600">
                                                <span class="font-medium">Date:</span> {{ $reservation->event_date->format('l, F d, Y') }}
                                            </p>
                                            <p class="text-sm text-gray-600">
                                                <span class="font-medium">Time:</span> {{ date('g:i A', strtotime($reservation->start_time)) }} - {{ date('g:i A', strtotime($reservation->end_time)) }}
                                            </p>
                                            <p class="text-sm text-gray-600">
                                                <span class="font-medium">Capacity:</span> {{ $reservation->room->capacity }} people
                                            </p>
                                        </div>
                                    </div>

                                    @if($reservation->event_description)
                                        <div class="mb-4">
                                            <p class="text-sm font-medium text-gray-700">Description:</p>
                                            <p class="text-sm text-gray-600">{{ $reservation->event_description }}</p>
                                        </div>
                                    @endif

                                    @if($reservation->special_needs)
                                        <div class="mb-4">
                                            <p class="text-sm font-medium text-gray-700">Special Requirements:</p>
                                            <p class="text-sm text-gray-600">{{ $reservation->special_needs }}</p>
                                        </div>
                                    @endif

                                    @if($reservation->room->amenities)
                                        <div class="mb-4">
                                            <p class="text-sm font-medium text-gray-700">Room Amenities:</p>
                                            <div class="flex flex-wrap gap-2 mt-1">
                                                @foreach($reservation->room->amenities as $amenity)
                                                    <span class="px-2 py-1 bg-gray-100 text-gray-700 text-xs rounded">{{ $amenity }}</span>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="flex gap-3 mt-4 pt-4 border-t border-gray-200">
                                <!-- Approve Form -->
                                <form action="{{ route('manager.reservations.approve', $reservation) }}" method="POST" class="flex-1">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Manager Notes (Optional)</label>
                                        <textarea name="manager_notes" rows="2" class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500 text-sm" placeholder="Add any notes for the requester..."></textarea>
                                    </div>
                                    <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        Approve
                                    </button>
                                </form>

                                <!-- Decline Form -->
                                <form action="{{ route('manager.reservations.decline', $reservation) }}" method="POST" class="flex-1" onsubmit="return validateDeclineForm(this);">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Reason for Decline *</label>
                                        <textarea name="manager_notes" rows="2" required class="w-full border-gray-300 rounded-md shadow-sm focus:border-red-500 focus:ring-red-500 text-sm" placeholder="Provide a reason for declining..."></textarea>
                                    </div>
                                    <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                        Decline
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No pending requests</h3>
                            <p class="mt-1 text-sm text-gray-500">All reservation requests have been processed.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <script>
        function validateDeclineForm(form) {
            const notes = form.querySelector('textarea[name="manager_notes"]').value.trim();
            if (notes.length === 0) {
                alert('Please provide a reason for declining this reservation.');
                return false;
            }
            return confirm('Are you sure you want to decline this reservation?');
        }
    </script>
</x-app-layout>