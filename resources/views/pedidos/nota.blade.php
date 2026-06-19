@extends('layouts.app')

@section('contenido')

<style>
body {
    background: #0b0f2a;
    font-family: 'Segoe UI', sans-serif;
    color: #e2e8f0;
}

/* CONTENEDOR */
.receipt-container {
    max-width: 900px;
    margin: 30px auto;
    padding: 20px;
}

/* TARJETA */
.receipt {
    background: #1e293b;
    border-radius: 16px;
    padding: 25px;
    border: 1px solid #334155;
}

/* HEADER */
.success-header {
    text-align: center;
    border-bottom: 2px solid #22c55e;
    padding-bottom: 15px;
    margin-bottom: 20px;
}

.success-header h1 {
    color: #22c55e;
    margin: 0;
}

/* GRID */
.grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 25px;
}

/* BLOQUES */
.box {
    background: #0f172a;
    padding: 15px;
    border-radius: 10px;
}

.box h3 {
    margin-bottom: 10px;
    color: #facc15;
}

/* TABLA */
.table {
    width: 100%;
    border-collapse: collapse;
    background: #0f172a;
    border-radius: 10px;
    overflow: hidden;
}

.table thead {
    background: #334155;
}

.table th, .table td {
    padding: 10px;
    border-top: 1px solid #475569;
}

/* TOTAL */
.total {
    text-align: right;
    margin-top: 15px;
    font-size: 1.2rem;
    color: #facc15;
}

/* PAGO */
.payment {
    background: #022c22;
    border-left: 4px solid #22c55e;
    padding: 15px;
    border-radius: 8px;
    margin-top: 20px;
}

.warning {
    background: #78350f;
    border-left: 4px solid #facc15;
    padding: 15px;
    border-radius: 8px;
}

/* ENVIO */
.shipping {
    background: #0c4a6e;
    border-left: 4px solid #3b82f6;
    padding: 15px;
    border-radius: 8px;
    margin-top: 20px;
}

/* FOOTER */
.footer {
    text-align: center;
    margin-top: 20px;
    font-size: 12px;
    color: #94a3b8;
}

/* BOTON */
.actions {
    text-align: center;
    margin-top: 20px;
}

.btn {
    padding: 10px 20px;
    background: #facc15;
    color: #000;
    text-decoration: none;
    border-radius: 8px;
    font-weight: bold;
}

.btn:hover {
    background: #eab308;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="receipt-container">

    <div class="receipt">

        <!-- HEADER -->
        <div class="success-header">
            <h1>✓ ¡Pago Realizado con Éxito!</h1>
            <p>Gracias por tu compra</p>
        </div>

        <!-- INFO -->
        <div class="grid">

            <div class="box">
                <h3>Pedido</h3>
                <p>#{{ $pedido->id }}</p>
                <p>{{ $pedido->fecha }}</p>
                <p><strong>{{ ucfirst($pedido->estado) }}</strong></p>
            </div>

            <div class="box">
                <h3>Cliente</h3>
                <p>{{ $pedido->cliente->nombre }}</p>
                <p>{{ $pedido->cliente->email }}</p>
                <p>{{ $pedido->cliente->telefono }}</p>
            </div>

        </div>

        <!-- DETALLE -->
        <h3 style="color:#facc15;">Detalles</h3>

        <table class="table">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cant.</th>
                    <th>Precio</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>
                @foreach($pedido->detalles as $detalle)
                <tr>
                    <td>{{ $detalle->producto->nombre }}</td>
                    <td>{{ $detalle->cantidad }}</td>
                    <td>{{ number_format($detalle->precioUnitario, 2) }} Bs</td>
                    <td>{{ number_format($detalle->cantidad * $detalle->precioUnitario, 2) }} Bs</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total">
            Total: {{ number_format($pedido->total, 2) }} Bs
        </div>

        <!-- PAGO -->
        @if($pedido->pago)
        <div class="payment">
            <p><strong>Método:</strong> {{ ucfirst($pedido->pago->metodoPago) }}</p>
            <p><strong>Monto:</strong> {{ number_format($pedido->pago->monto, 2) }} Bs</p>
            <p><strong>Fecha:</strong> {{ $pedido->pago->created_at->format('d/m/Y H:i') }}</p>
        </div>
        @else
        <div class="warning">
            ⚠ Pago en proceso
        </div>
        @endif

        <!-- ENVIO -->
        <div class="shipping">
            <strong>Dirección:</strong>
            <p>{{ $pedido->cliente->direccionEnvio }}</p>
        </div>

        <!-- FOOTER -->
        <div class="footer">
            <p>Guarda este comprobante</p>
            <p>contacto@vetram.com</p>
        </div>

    </div>

    <!-- BOTON -->
    <div class="actions">
        <a href="/productos" class="btn">
            Seguir comprando
        </a>
    </div>

</div>

@endsection