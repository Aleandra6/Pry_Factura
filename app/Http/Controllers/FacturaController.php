<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FacturaController extends Controller
{
    public function index()
    {
        return view('factura');
    }

    public function calcular(Request $request)
    {
        $request->validate([
            'cliente' => 'required|string|max:255',
            'producto' => 'required|string|max:255',
            'cantidad' => 'required|numeric|min:1',
            'precio' => 'required|numeric|min:0',
            'iva' => 'nullable|numeric|min:0|max:100',
        ]);

        $cliente = $request->input('cliente');
        $producto = $request->input('producto');
        $cantidad = $request->input('cantidad');
        $precio = $request->input('precio');
        $iva = $request->input('iva', 12); // Por defecto 12%

        $subtotal = $cantidad * $precio;
        $valorIVA = $subtotal * ($iva / 100);
        $total = $subtotal + $valorIVA;

        return view('resultado', compact(
            'cliente', 'producto', 'cantidad', 'precio', 'subtotal', 'iva', 'valorIVA', 'total'
        ));
    }
}
