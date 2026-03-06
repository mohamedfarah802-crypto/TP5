@extends('layouts.app')
@section('content')
<div class="text-center py-5">
    <h2>Bienvenue sur notre catalogue</h2>
    <a href="{{ route('products.index') }}" class="btn btn-primary mt-3">Voir les produits</a>
</div>
@endsection
