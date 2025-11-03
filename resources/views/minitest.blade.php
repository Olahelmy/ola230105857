@extends('layout')

@section('title', 'Mini Test')

@section('content')
<div class="card p-4 shadow">
    <h2 class="text-center mb-3">{{$bill->store}} - Bill</h2>
    <p>Date: {{$bill->date}}</p>

    <table class="table table-striped">
        <thead class="table-dark">
            <tr>
                <th>Item</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($bill->items as $item)
                <tr>
                    <td>{{$item->name}}</td>
                    <td>{{$item->qty}}</td>
                    <td>{{$item->price}}</td>
                    <td>{{$item->qty * $item->price}}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
