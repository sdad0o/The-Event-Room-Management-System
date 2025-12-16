<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">My Assigned Tasks</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Today's Tasks -->
            @if($today_tasks->isNotEmpty())
                <div class="bg-blue-50 border-l-4 border-blue-500 p-6 mb-6 rounded-lg">
                    <h3 class="text-lg font-semibold text-blue-900 mb-4">
                        <svg class="inline w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Today's Tasks ({{ $today_tasks->count() }})
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($today_tasks as $task)
                            <div class="bg-white p-4 rounded border border-blue-200">
                                <h4 class="font-semibold text-gray-900 mb-2">{{ $task->event_title }}</h4>
                                <p class="text-sm text-gray-700">
                                    <svg class="inline w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    {{ date('g:i A', strtotime($task->start_time)) }} - {{ date('g:i A', strtotime($task->end_time)) }}
                                </p>
                                <p class="text-sm text-gray-700">
                                    <svg class="inline w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                    {{ $task->room->name }} - {{ $task->room->location }}
                                </p>
                                @if($task->special_needs)
                                    <p class="text-xs text-orange-600 mt-2">
                                        <svg class="inline w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                        </svg>
                                        Special: {{ $task->special_needs }}
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- All Assignments -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">All Upcoming Assignments</h3>
                    
                    @if($assignments->isEmpty())
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No tasks assigned</h3>
                            <p class="mt-1 text-sm text-gray-500">You don't have any upcoming assignments yet.</p>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date & Time</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Event</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Room</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Organizer</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Requirements</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @php
                                        $currentDate = null;
                                    @endphp
                                    @foreach($assignments as $assignment)
                                        @if($currentDate !== $assignment->event_date->format('Y-m-d'))
                                            @php
                                                $currentDate = $assignment->event_date->format('Y-m-d');
                                            @endphp
                                            <tr class="bg-indigo-50">
                                                <td colspan="5" class="px-6 py-3 text-sm font-bold text-indigo-900">
                                                    {{ $assignment->event_date->format('l, F d, Y') }}
                                                    @if($assignment->event_date->isToday())
                                                        <span class="ml-2 px-2 py-1 bg-blue-200 text-blue-900 text-xs rounded-full">Today</span>
                                                    @elseif($assignment->event_date->isTomorrow())
                                                        <span class="ml-2 px-2 py-1 bg-green-200 text-green-900 text-xs rounded-full">Tomorrow</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endif
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ date('g:i A', strtotime($assignment->start_time)) }}
                                                </div>
                                                <div class="text-xs text-gray-500">
                                                    to {{ date('g:i A', strtotime($assignment->end_time)) }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="text-sm font-medium text-gray-900">{{ $assignment->event_title }}</div>
                                                @if($assignment->event_description)
                                                    <div class="text-xs text-gray-500">{{ Str::limit($assignment->event_description, 50) }}</div>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">{{ $assignment->room->name }}</div>
                                                <div class="text-xs text-gray-500">{{ $assignment->room->location }}</div>
                                                @if($assignment->room->amenities)
                                                    <div class="text-xs text-gray-400 mt-1">
                                                        {{ implode(', ', array_slice($assignment->room->amenities, 0, 2)) }}
                                                        @if(count($assignment->room->amenities) > 2)
                                                            ...
                                                        @endif
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">{{ $assignment->user->name }}</div>
                                                <div class="text-xs text-gray-500">{{ $assignment->user->email }}</div>
                                            </td>
                                            <td class="px-6 py-4">
                                                @if($assignment->special_needs)
                                                    <div class="text-sm text-orange-700 bg-orange-50 px-2 py-1 rounded">
                                                        <svg class="inline w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                                        </svg>
                                                        {{ $assignment->special_needs }}
                                                    </div>
                                                @else
                                                    <span class="text-sm text-gray-400">None</span>
                                                @endif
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
</x-app-layout>