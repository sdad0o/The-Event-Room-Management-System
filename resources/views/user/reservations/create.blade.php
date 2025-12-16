<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Create New Reservation</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if(session('error'))
                <div class="mb-4 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded">{{ session('error') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('user.reservations.store') }}" id="reservation-form">
                        @csrf

                        <div class="mb-4">
                            <x-input-label for="room_id" value="Select Room *" />
                            <select id="room_id" name="room_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                <option value="">-- Select a Room --</option>
                                @foreach($rooms as $room)
                                    <option value="{{ $room->id }}" {{ old('room_id') == $room->id ? 'selected' : '' }}>
                                        {{ $room->name }} - {{ $room->location }} (Capacity: {{ $room->capacity }})
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('room_id')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="event_date" value="Event Date *" />
                            <x-text-input id="event_date" name="event_date" type="date" class="mt-1 block w-full" :value="old('event_date', date('Y-m-d'))" min="{{ date('Y-m-d') }}" required />
                            <x-input-error :messages="$errors->get('event_date')" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <x-input-label for="start_time" value="Start Time *" />
                                <x-text-input id="start_time" name="start_time" type="time" class="mt-1 block w-full" :value="old('start_time')" required />
                                <x-input-error :messages="$errors->get('start_time')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="end_time" value="End Time *" />
                                <x-text-input id="end_time" name="end_time" type="time" class="mt-1 block w-full" :value="old('end_time')" required />
                                <x-input-error :messages="$errors->get('end_time')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Availability Check Result -->
                        <div id="availability-message" class="mb-4 hidden"></div>

                        <div class="mb-4">
                            <x-input-label for="event_title" value="Event Title *" />
                            <x-text-input id="event_title" name="event_title" type="text" class="mt-1 block w-full" :value="old('event_title')" required placeholder="e.g., Team Meeting" />
                            <x-input-error :messages="$errors->get('event_title')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="event_description" value="Event Description" />
                            <textarea id="event_description" name="event_description" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Optional: Describe the purpose of this meeting...">{{ old('event_description') }}</textarea>
                            <x-input-error :messages="$errors->get('event_description')" class="mt-2" />
                        </div>

                        <div class="mb-6">
                            <x-input-label for="special_needs" value="Special Requirements" />
                            <textarea id="special_needs" name="special_needs" rows="2" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Optional: Audio/video setup, catering, special equipment...">{{ old('special_needs') }}</textarea>
                            <x-input-error :messages="$errors->get('special_needs')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end gap-4">
                            <a href="{{ route('user.reservations.index') }}" class="text-gray-600 hover:text-gray-900">Cancel</a>
                            <x-primary-button id="submit-btn">Submit Request</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Real-time availability checking
        let availabilityTimeout;
        const roomInput = document.getElementById('room_id');
        const dateInput = document.getElementById('event_date');
        const startTimeInput = document.getElementById('start_time');
        const endTimeInput = document.getElementById('end_time');
        const messageDiv = document.getElementById('availability-message');
        const submitBtn = document.getElementById('submit-btn');

        function checkAvailability() {
            const room = roomInput.value;
            const date = dateInput.value;
            const startTime = startTimeInput.value;
            const endTime = endTimeInput.value;

            if (!room || !date || !startTime || !endTime) {
                messageDiv.classList.add('hidden');
                return;
            }

            clearTimeout(availabilityTimeout);
            availabilityTimeout = setTimeout(() => {
                fetch('{{ route("user.reservations.check-availability") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        room_id: room,
                        event_date: date,
                        start_time: startTime,
                        end_time: endTime
                    })
                })
                .then(response => response.json())
                .then(data => {
                    messageDiv.classList.remove('hidden');
                    if (data.available) {
                        messageDiv.className = 'mb-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded';
                        messageDiv.innerHTML = '✓ Room is available for the selected time slot';
                        submitBtn.disabled = false;
                    } else {
                        messageDiv.className = 'mb-4 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded';
                        messageDiv.innerHTML = '✗ ' + data.message + '. Please choose a different time.';
                        submitBtn.disabled = true;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
            }, 500);
        }

        roomInput.addEventListener('change', checkAvailability);
        dateInput.addEventListener('change', checkAvailability);
        startTimeInput.addEventListener('input', checkAvailability);
        endTimeInput.addEventListener('input', checkAvailability);
    </script>
    @endpush
</x-app-layout>