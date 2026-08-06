<?php

namespace App\Http\Controllers;

use App\Exports\ventaPorRutas;
use App\Models\personal;
use App\Models\venta;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\ensal;

class reportesController extends Controller
{
    //

    public function index()
    {
        return view('reportes.index');
    }

    public function generar(Request $request)
    {
        // Lógica para generar el reporte según los parámetros recibidos
        $fecha_inicio = $request->input('fecha_inicio');
        $fecha_fin = $request->input('fecha_fin');
        $tipo_reporte = $request->input('tipo_reporte');
        $datos = [];
        if ($tipo_reporte == 'ventas') {
            $ventas = venta::select('cuenta', 'cliente', 'fecha', 'precio','enganche', 'saldo')->whereBetween('fecha', [$fecha_inicio, $fecha_fin])->orderBy('cuenta', 'DESC')->get();
            $headers = ['Cuenta', 'Cliente', 'Fecha', 'Precio Inicial','Enganche', 'Saldo'];
            $datos['headers'] = $headers;
            $datos['rows'] = $ventas->toArray();
        }elseif ($tipo_reporte == 'entradas_salidas') {
            $ensal=ensal::select('fecha', 'producto', 'cantidad', 'concepto', 'cuenta')->whereBetween('fecha', [$fecha_inicio, $fecha_fin])->orderBy('id', 'DESC')->get();
            $headers = ['Fecha', 'Producto', 'Cantidad', 'Concepto', 'Cuenta'];
            $datos['headers'] = $headers;
            $datos['rows'] = $ensal->toArray();
        }else if ($tipo_reporte == 'cobradores') {
           $ventas = venta::select('cobrador','cuenta', 'cliente', 'fecha', 'precio', 'saldo')->whereBetween('fecha', [$fecha_inicio, $fecha_fin])->orderBy('cobrador', 'DESC')->get();
            $headers = ['Cobrador','Cuenta', 'Cliente', 'Fecha', 'Precio Inicial', 'Saldo'];
            $datos['headers'] = $headers;
            $datos['rows'] = $ventas->toArray();
        } else if ($tipo_reporte == 'vendedores') {
           $ventas = venta::select('vendedor','cuenta', 'cliente', 'fecha', 'precio', 'saldo')->whereBetween('fecha', [$fecha_inicio, $fecha_fin])->orderBy('vendedor', 'DESC')->get();
            $headers = ['Vendedor','Cuenta', 'Cliente', 'Fecha', 'Precio Inicial', 'Saldo'];
            $datos['headers'] = $headers;
            $datos['rows'] = $ventas->toArray();
        } else if ($tipo_reporte == 'promotores') {
           $ventas = venta::select('promotor','cuenta', 'cliente', 'promotor', 'precio', 'saldo')->whereBetween('fecha', [$fecha_inicio, $fecha_fin])->orderBy('promotor', 'DESC')->get();
            $headers = ['Promotor','Cuenta', 'Cliente', 'Fecha', 'Precio Inicial', 'Saldo'];
            $datos['headers'] = $headers;
            $datos['rows'] = $ventas->toArray();
        } else if ($tipo_reporte == 'clientes') {
           $ventas = venta::select('cuenta', 'cliente', 'fecha', 'precio','enganche', 'saldo')->whereBetween('fecha', [$fecha_inicio, $fecha_fin])->orderBy('cliente', 'DESC')->get();
            $headers = ['Cuenta', 'Cliente', 'Fecha', 'Precio Inicial','Enganche', 'Saldo'];
            $datos['headers'] = $headers;
            $datos['rows'] = $ventas->toArray();
        } else {
            // Lógica para otros tipos de reportes
        }
        return view('reportes.reportes', ['datos' => $datos]);
    }

    public function exportVentas()
    {
        return Excel::download(
            new ventaPorRutas,
            'ventas_por_ruta.xlsx'
        );
    }

    public function exportInventario()
    {
        // Lógica para exportar inventario
    }

    public function comisiones()
    {
        $empleados = personal::select('nombre')->distinct()->whereIn('puesto', ['VENDEDOR', 'PROMOTOR'])->get();

        return view('reportes.comisiones', ['empleados' => $empleados]);
    }

    public function reporteComisiones() {}
}
