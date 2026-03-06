@extends('layouts.app')
@section('content')
<a href="{{ route('products.index') }}" class="btn btn-secondary mb-4">← Retour</a>
<div class="row">
    <div class="col-md-4">
        <img src="{{ asset('images/'.$product['image']) }}" class="img-fluid" style="max-height:300px; object-fit:contain">
    </div>
    <div class="col-md-8">
        <h2>{{ $product['title'] }}</h2>
        <p class="text-success fs-5">{{ $product['price'] }}</p>
        <p>{{ $product['description'] }}</p>
    </div>
</div>
@endsection
