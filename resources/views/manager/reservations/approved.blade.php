<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Approved Reservations</h2>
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
                        <div class="border border-green-200 bg-green-50 rounded-lg p-6 mb-4">
                            <div class="flex justify-between items-start mb-4">
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 mb-2">
                                        <h3 class="text-lg font-semibold text-gray-900">{{ $reservation->event_title }}</h3>
                                        <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">Approved</span>
                                    </div>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                        <div>
                                            <p class="text-sm text-gray-700">
                                                <span class="font-medium">Requested by:</span> {{ $reservation->user->name }}
                                            </p>
                                            <p class="text-sm text-gray-700">
                                                <span class="font-medium">Room:</span> {{ $reservation->room->name }} ({{ $reservation->room->location }})
                                            </p>
                                            <p class="text-sm text-gray-700">
                                                <span class="font-medium">Capacity:</span> {{ $reservation->room->capacity }} people
                                            </p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-700">
                                                <span class="font-medium">Date:</span> {{ $reservation->event_date->format('l, F d, Y') }}
                                            </p>
                                            <p class="text-sm text-gray-700">
                                                <span class="font-medium">Time:</span> {{ date('g:i A', strtotime($reservation->start_time)) }} - {{ date('g:i A', strtotime($reservation->end_time)) }}
                                            </p>
                                            <p class="text-sm text-gray-700">
                                                <span class="font-medium">Approved by:</span> {{ $reservation->manager->name ?? 'N/A' }}
                                            </p>
                                        </div>
                                    </div>

                                    @if($reservation->event_description)
                                        <div class="mb-3">
                                            <p class="text-sm font-medium text-gray-800">Description:</p>
                                            <p class="text-sm text-gray-600">{{ $reservation->event_description }}</p>
                                        </div>
                                    @endif

                                    @if($reservation->special_needs)
                                        <div class="mb-3">
                                            <p class="text-sm font-medium text-gray-800">Special Requirements:</p>
                                            <p class="text-sm text-gray-600">{{ $reservation->special_needs }}</p>
                                        </div>
                                    @endif

                                    @if($reservation->manager_notes)
                                        <div class="mb-3">
                                            <p class="text-sm font-medium text-gray-800">Manager Notes:</p>
                                            <p class="text-sm text-gray-600 italic">{{ $reservation->manager_notes }}</p>
                                        </div>
                                    @endif

                                    @if($reservation->assignedEmployee)
                                        <div class="mt-3 p-3 bg-white rounded border border-green-200">
                                            <p class="text-sm">
                                                <span class="inline-flex items-center">
                                                    <svg class="w-4 h-4 mr-1 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                    </svg>
                                                    <span class="font-medium text-gray-900">Assigned to:</span>
                                                </span>
                                                <span class="ml-2 text-gray-700">{{ $reservation->assignedEmployee->name }}</span>
                                            </p>
                                        </div>
                                    @else
                                        <!-- Assign Employee Form -->
                                        <form action="{{ route('manager.reservations.assign-employee', $reservation) }}" method="POST" class="mt-4 p-4 bg-orange-50 border border-orange-200 rounded">
                                            @csrf
                                            <div class="flex items-end gap-3">
                                                <div class="flex-1">
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                                        <svg class="inline w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                                        </svg>
                                                        Assign Employee to this Event *
                                                    </label>
                                                    <select name="assigned_employee_id" required class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                                        <option value="">-- Select Employee --</option>
                                                        @foreach($employees as $employee)
                                                            <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <button type="submit" class="px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                                    Assign
                                                </button>
                                            </div>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No approved reservations</h3>
                            <p class="mt-1 text-sm text-gray-500">Approved reservations will appear here.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>