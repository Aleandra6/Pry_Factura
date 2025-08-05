<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario factura Laravel</title>
    <link rel="stylesheet" href="{{ asset('lib/bootstrap-5.0.2-dist/css/bootstrap.min.css') }}">

</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="text-center mb-4">Formulario de Factura</h2>
        <form action="/factura" method="POST" class="card p-4 shadow">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nombre del cliente:</label>
                <input type="text" name="cliente" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nombre del producto:</label>
                <input type="text" name="producto" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Cantidad de productos:</label>
                <input type="number" name="cantidad" class="form-control" min="1" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Precio unitario:</label>
                <input type="number" name="precio" class="form-control" step="0.01" required>
            </div>

            <div class="mb-3">
                <label class="form-label">IVA 12% :</label>
                <input type="number" name="iva" class="form-control" step="0.01" min="0" max="100">
            </div>

            <button type="submit" class="btn btn-primary w-100">Calcular Total</button>
        </form>
    </div>
</body>
</html>



