@extends('layouts.admin')

@section('title', 'Test Booking')

@section('content')
<div class="container-fluid">
    <h1>Test Booking Page</h1>
    <p>This is a test page to check if the controller works.</p>
    
    @if(isset($bookings))
        <p>Bookings count: {{ $bookings->count() }}</p>
    @else
        <p>No bookings variable</p>
    @endif
</div>
@endsection