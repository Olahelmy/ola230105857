@extends('layout')

@section('title', 'Products')

@section('content')
<h2 class="text-center mb-4">Product Catalog</h2>

<div class="row">
    @foreach($products as $product)
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
            <img src="{{ asset('images/' . strtolower(str_replace(' ', '', explode(' ', $product->name)[0])) . '.png') }}"
                 class="card-img-top"
                 alt="{{$product->name}}"
                 style="height: 250px; object-fit: cover;">

            <div class="card-body">
                <h5 class="card-title">{{$product->name}}</h5>
                <p class="card-text">{{$product->description}}</p>
                <p><strong>Price:</strong> {{$product->price}} EGP</p>
                <button class="btn btn-primary w-100">Add to Cart</button>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
