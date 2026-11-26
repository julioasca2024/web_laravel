@extends('layouts.app')
@section('content')
<section class="section">
    <div class="container">
        <h2>Carrito de Compras</h2>
        @if(session('success'))
            <p style="color:green;">{{ session('success') }}</p>
        @endif
        @if(count($items))
            <table style="width:100%;margin:1rem 0;border-collapse:collapse;">
                <tr style="background:#f1f5f9;"><th style="padding:0.5rem;text-align:left;">Producto</th><th>Cant.</th><th>Subtotal</th><th></th></tr>
                @foreach($items as $item)
                <tr style="border-bottom:1px solid #e2e8f0;">
                    <td style="padding:0.5rem;">{{ $item['product']->name }}</td>
                    <td>{{ $item['qty'] }}</td>
                    <td>${{ number_format($item['subtotal'], 2) }}</td>
                    <td>
                        <form action="{{ route('cart.remove') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $item['product']->id }}">
                            <button type="submit" style="background:#dc2626;color:white;border:none;padding:0.3rem 0.6rem;border-radius:4px;">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </table>
            <h3>Total: ${{ number_format($total, 2) }}</h3>
        @else
            <p>El carrito está vacío.</p>
        @endif
        <a href="{{ route('home') }}">← Seguir comprando</a>
    </div>
</section>
@endsection
