@extends('layouts.master')

@section('content')
    <div class="row justify-content-center mt-5">
        <div class="col-md-8">
            <div class="card p-4 shadow-lg">
                <div class="row">
                    <div class="col-md-6">
                        <img src="{{ $produit['image'] }}" class="img-fluid rounded" alt="Product Image">
                    </div>
                    
                    <div class="col-md-6 d-flex flex-column justify-content-center">
                        <h6 class="text-uppercase text-primary fw-bold mb-2">Product Details</h6>
                        
                        <h1 class="display-5 fw-bold">{{ $produit['nom'] }}</h1>
                        <p class="text-secondary fs-5">{{ $produit['description'] }}</p>
                        
                        <h2 class="text-white my-3">${{ $produit['prix'] }}</h2>
                        
                        <div class="d-grid gap-2">
                            <button class="btn btn-primary btn-lg">Add to Cart</button>
                            <a href="/" class="btn btn-outline-light">Back to Home</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection