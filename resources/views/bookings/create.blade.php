@extends('layouts.app')

@section('content')
<div class="px-5">
    <div class="max-w-2xl px-4 lg:px-5 p-6 bg-white shadow-md rounded-md mt-6 font-sans">
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        <h2 class="text-2xl font-semibold mb-6">Create Booking</h2>

        <form action="{{ route('bookings.store') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Customer Name -->
            <div>
                <label for="customer_name" class="block text-gray-700 font-medium mb-1">Customer Name <span class="text-red-500">*</span></label>
                <input type="text" name="customer_name" value="{{ old('customer_name') }}"
                    class="w-full border border-gray-300 rounded px-3 py-2 @error('customer_name') border-red-500 @enderror"
                    autocomplete="off">
                <x-input-error :messages="$errors->get('customer_name')" class="mt-1" />
            </div>

            <!-- Customer Email -->
            <div>
                <label for="customer_email" class="block text-gray-700 font-medium mb-1">Customer Email <span class="text-red-500">*</span></label>
                <input type="email" name="customer_email" value="{{ old('customer_email') }}"
                    class="w-full border border-gray-300 rounded px-3 py-2 @error('customer_email') border-red-500 @enderror"
                    autocomplete="off">
                <x-input-error :messages="$errors->get('customer_email')" class="mt-1" />
            </div>

            <!-- Booking Date -->
            <div>
                <label for="booking_date" class="block text-gray-700 font-medium mb-1">Booking Date <span class="text-red-500">*</span></label>
                <input type="date" name="booking_date" value="{{ old('booking_date') }}"
                    class="w-full border border-gray-300 rounded px-3 py-2 @error('booking_date') border-red-500 @enderror"
                    autocomplete="off">
                <x-input-error :messages="$errors->get('booking_date')" class="mt-1" />
            </div>

            <!-- Booking Type -->
            <div>
                <label for="booking_type" class="block text-gray-700 font-medium mb-1">Booking Type <span class="text-red-500">*</span></label>
                <select name="booking_type" id="booking_type"
                        class="w-full border border-gray-300 rounded px-3 py-2 @error('booking_type') border-red-500 @enderror">
                    <option value="">-- Select Type --</option>
                    <option value="full_day" {{ old('booking_type') == 'full_day' ? 'selected' : '' }}>Full Day</option>
                    <option value="half_day" {{ old('booking_type') == 'half_day' ? 'selected' : '' }}>Half Day</option>
                    <option value="custom" {{ old('booking_type') == 'custom' ? 'selected' : '' }}>Custom</option>
                </select>
                <x-input-error :messages="$errors->get('booking_type')" class="mt-1" />
            </div>

            <!-- Booking Slot (only for Half Day) -->
            <div id="slot_section" class="hidden">
                <label for="booking_slot" class="block text-gray-700 font-medium mb-1">Booking Slot <span class="text-red-500">*</span></label>
                <select name="booking_slot"
                        class="w-full border border-gray-300 rounded px-3 py-2 @error('booking_slot') border-red-500 @enderror">
                    <option value="">-- Select Slot --</option>
                    <option value="First Half" {{ old('booking_slot') == 'First Half' ? 'selected' : '' }}>First Half</option>
                    <option value="Second Half" {{ old('booking_slot') == 'Second Half' ? 'selected' : '' }}>Second Half</option>
                </select>
                <x-input-error :messages="$errors->get('booking_slot')" class="mt-1" />
            </div>

            <!-- Custom Time (only for Custom type) -->
            <div id="time_section" class="hidden grid grid-cols-2 gap-4">
                <div>
                    <label for="from_time" class="block text-gray-700 font-medium mb-1">From Time <span class="text-red-500">*</span></label>
                    <input type="time" name="from_time" value="{{ old('from_time') }}"
                        class="w-full border border-gray-300 rounded px-3 py-2 @error('from_time') border-red-500 @enderror">
                    <x-input-error :messages="$errors->get('from_time')" class="mt-1" />
                </div>
                <div>
                    <label for="to_time" class="block text-gray-700 font-medium mb-1">To Time <span class="text-red-500">*</span></label>
                    <input type="time" name="to_time" value="{{ old('to_time') }}"
                        class="w-full border border-gray-300 rounded px-3 py-2 @error('to_time') border-red-500 @enderror">
                    <x-input-error :messages="$errors->get('to_time')" class="mt-1" />
                </div>
            </div>

            <!-- Submit -->
            <div class="flex gap-3 mt-6">
                <button type="submit" 
                        class="px-5 py-2 bg-gray-500 text-white font-semibold rounded hover:bg-gray-600 transition">
                    Save Booking
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const bookingType = document.getElementById("booking_type");
    const slotSection = document.getElementById("slot_section");
    const timeSection = document.getElementById("time_section");

    function toggleFields() {
        if (bookingType.value === "half_day") {
            slotSection.classList.remove("hidden");
            timeSection.classList.add("hidden");
        } else if (bookingType.value === "custom") {
            slotSection.classList.add("hidden");
            timeSection.classList.remove("hidden");
        } else {
            slotSection.classList.add("hidden");
            timeSection.classList.add("hidden");
        }
    }

    bookingType.addEventListener("change", toggleFields);
    toggleFields();
});
</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    function checkBookingConflict() {
        let date = $('input[name="booking_date"]').val();
        let type = $('#booking_type').val();
        let slot = $('select[name="booking_slot"]').val();
        let fromTime = $('input[name="from_time"]').val();
        let toTime = $('input[name="to_time"]').val();

        if(!date) return;

        $.get("{{ route('bookings.check') }}", { date: date }, function(data) {
            let conflict = false;
            data.forEach(function(booking) {
                if(type === 'full_day' || booking.booking_type === 'full_day') conflict = true;

                if(type === 'half_day' && booking.booking_type === 'half_day') {
                    if(slot === booking.booking_slot) conflict = true;
                }
                if(type === 'half_day' && booking.booking_type === 'custom') {
                    if(slot === 'First Half' && parseInt(booking.from_time.split(':')[0]) < 12) conflict = true;
                    if(slot === 'Second Half' && parseInt(booking.from_time.split(':')[0]) >= 12) conflict = true;
                }
                if(type === 'custom' && booking.booking_type === 'full_day') conflict = true;
                if(type === 'custom' && booking.booking_type === 'half_day') {
                    if(booking.booking_slot === 'First Half' && parseInt(toTime.split(':')[0]) <= 12) conflict = true;
                    if(booking.booking_slot === 'Second Half' && parseInt(fromTime.split(':')[0]) >= 12) conflict = true;
                }
                if(type === 'custom' && booking.booking_type === 'custom') {
                    let existingStart = booking.from_time;
                    let existingEnd = booking.to_time;
                    if((fromTime < existingEnd && toTime > existingStart)) conflict = true;
                }
            });

            if(conflict) {
                alert('This booking conflicts with an existing booking on this date.');
                $('form').find(':submit').prop('disabled', true);
            } else {
                $('form').find(':submit').prop('disabled', false);
            }
        });
    }

    $('input[name="booking_date"], #booking_type, select[name="booking_slot"], input[name="from_time"], input[name="to_time"]').change(checkBookingConflict);
});
</script>
@endsection