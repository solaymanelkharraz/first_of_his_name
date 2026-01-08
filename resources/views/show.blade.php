@extends('layouts.master')

@section('content')
    <div class="text-center mb-5">
        <h1 class="fw-bold">Latest Gear</h1>
        <p class="text-secondary">Upgrade your setup today</p>
    </div>

    <div class="row">
        @foreach($products as $product)
            <div class="col-md-3 mb-4">
                <div class="card h-100">
                    <img src="{{ $product['image'] }}" class="card-img-top" alt="Product">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $product['nom'] }}</h5>
                        <p class="card-text text-secondary small">{{ $product['description'] }}</p>
                        <div class="mt-auto">
                            <h4 class="text-white fw-bold">${{ $product['prix'] }}</h4>
                            <a href="/produit/{{ $product['id'] }}" class="btn btn-primary w-100 mt-2">View Details</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection