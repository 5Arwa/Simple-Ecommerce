@extends('frontend.layout')

@section('content')

<h4>My Orders</h4>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table">
    <tr>
        <th>#</th>
        <th>Total</th>
        <th>Status</th>
        <th>Date</th>
    </tr>

@foreach($orders as $order)
<tr>
    <td>{{ $order->id }}</td>
    <td>{{ $order->total_price }} EGP</td>
    <td>
        <span class="badge bg-warning">{{ $order->status }}</span>
    </td>
    <td>{{ $order->created_at->format('d M Y') }}</td>
</tr>


@endforeach

</table>
<a href="{{ route('shop') }}" class="btn btn-secondary">
                Back
            </a>
@endsection
