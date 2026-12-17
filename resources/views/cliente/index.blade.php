@extends('layouts.main')

@section('contenido')
    <div class="d-sm-flex align-items-center justify-content-between mb-4"> </div>
    <script>
        const ROUTES = {
            // Faltaba la comilla despues de las llaves }}
            verVentas: "{{ route('venta.fetchClientes') }}",
            abonos: "{{ route('abono.index', ['cuenta' => '__cuenta__']) }}",
            imprimirCliente: "{{ route('venta.imprimir', ['cuenta' => '__cuenta__']) }}",
            editarCliente: "{{ route('venta.EditarInformacion', ['cuenta' => '__cuenta__']) }}",
        };
        var respuesta = {{ session('success') }}
        console.log(respuesta);
    </script>
    <script src="{{ asset('js/clientes.js') }}"></script>
    <div class="row">
        <div class="col-md-12">
            <h2 class="text-center mb-4">Clientes registrados</h2>
        </div>
        <div class="col-md-3">
            <label>Cliente</label>
            <input type="text" id="cliente" name="cliente" class="form-control" onchange="informacionClientes()">
        </div>
        <div class="col-md-3">
            <label>Numero de cuenta</label>
            <input type="text" id="numCuenta" name="numCuenta" class="form-control" onchange="informacionClientes()">
        </div>
        <div class="col-md-3">
            <label>Calle</label>
            <input type="text" id="calleCliente" name="calleCliente" class="form-control"
                onchange="informacionClientes()">
        </div>
        <div class="col-md-3">
            <label>Colonia</label>
            <input type="text" id="coloniaCliente" name="coloniaCliente" class="form-control"
                onchange="informacionClientes()">
        </div>
    </div>
    <div class="row">
        <div class="col-md-12" id="informacionClientes">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Numero de Cuenta</th>
                        <th>Cliente</th>
                        <th>Saldo</th>
                        <th>Fecha Ultimo Abono</th>
                        <th>Editar Venta</th>
                        <th>Cancelar Venta</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach ($ventas as $venta)
                        <tr>
                            <td><button type="button" class="btn btn-primary"><a class="btn btn-primary"
                                        href="{{ route('venta.imprimir', ['cuenta' => $venta->cuenta]) }}">{{ $venta->cuenta }}</a></button>
                            </td>
                            <td>{{ $venta->cliente }}</td>
                            <td>${{ number_format($venta->saldo, 2) }}</td>
                            <td><button type="button" class="btn btn-primary"><a class="btn btn-primary"
                                        href="{{ route('abono.index', ['cuenta' => $venta->cuenta]) }}">
                                        {{ $venta->fechab ? \Carbon\Carbon::parse($venta->fechab)->format('d/m/Y') : 'N/A' }}</a></button>

                            </td>
                            <td><button type="button" class="btn btn-primary"><a class="btn btn-primary"
                                        href="{{ route('venta.EditarInformacion', ['cuenta' => $venta->cuenta]) }}">Editar
                                        informacion de cliente</a></button>
                            </td>
                            <td>
                                <button type="button" class="btn btn-danger"
                                    onclick="cancelarVenta('{{ $venta->cuenta }}')">Cancelar Venta</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
    </div>
    <script>
        function cancelarVenta(cuenta) {
            if (confirm('¿Está seguro de que desea cancelar la venta con cuenta ' + cuenta + '?')) {
                window.location.href = "{{ route('venta.cancelar', ['cuenta' => '__cuenta__']) }}".replace('__cuenta__',
                    cuenta);
            }
        }
    </script>
@endsection
