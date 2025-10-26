@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Commande #{{ $order->id }}</h1>
    <p>Statut: {{ $order->status }}</p>
    <p>Total: {{ $order->total }} €</p>

    <h3>Produits:</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Produit</th>
                <th>Quantité</th>
                <th>Prix unitaire</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td>{{ $item->product->name }}</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ $item->price }} €</td>
                <td>{{ $item->price * $item->quantity }} €</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection