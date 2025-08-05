<!DOCTYPE html>
<html>
<head>
    <title>Resultado de la Factura</title>
</head>
<body>
    <h1>Resultado de Factura</h1>
    <p><strong>Cliente:</strong> {{ $cliente }}</p>
    <p><strong>Producto:</strong> {{ $producto }}</p>
    <p><strong>Cantidad:</strong> {{ $cantidad }}</p>
    <p><strong>Precio unitario:</strong> ${{ number_format($precio, 2) }}</p>
    <p><strong>Subtotal:</strong> ${{ number_format($subtotal, 2) }}</p>
    <p><strong>IVA ({{ $iva }}%):</strong> ${{ number_format($valorIVA, 2) }}</p>
    <p><strong>Total a pagar:</strong> ${{ number_format($total, 2) }}</p>

    <br><a href="/factura">Volver al formulario</a>
</body>
</html>
