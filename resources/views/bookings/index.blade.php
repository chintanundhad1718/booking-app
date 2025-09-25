@extends('layouts.app')

@section('content')
<div class="container">
    @if(session('success'))
        <div class="alert alert-success mb-3">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('bookings.create') }}" class="btn btn-primary mb-3">+ Add Booking</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Customer</th>
                <th>Email</th>
                <th>Booking Date</th>
                <th>Type</th>
                <th>Slot</th>
                <th>From</th>
                <th>To</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bookings as $booking)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $booking->customer_name }}</td>
                    <td>{{ $booking->customer_email }}</td>
                    <td>{{ $booking->booking_date }}</td>
                    <td>{{ $booking->booking_type }}</td>
                    <td>{{ $booking->booking_slot ?? '-' }}</td>
                    <td>{{ $booking->from_time ?? '-' }}</td>
                    <td>{{ $booking->to_time ?? '-' }}</td>
                    <td>
                        <!-- <a href="{{ route('bookings.show', $booking->id) }}" class="btn btn-info btn-sm">View</a> -->
                        <!-- <a href="{{ route('bookings.edit', $booking->id) }}" class="btn btn-warning btn-sm">Edit</a> -->
                        <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Are you sure?')" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">No bookings found</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Pagination -->
    <div class="mt-3">
        {{ $bookings->links() }}
    </div>
</div>
@endsection