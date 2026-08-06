@extends('layouts.main')

@section('contenido')
    <div class="d-sm-flex align-items-center justify-content-between mb-4"> </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Reporte de Comisiones</h6>
                </div>
                <div class="card-body">
                    <form id="comisionesForm">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="fecha_inicio">Fecha Inicio</label>
                                    <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio"
                                        required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="fecha_fin">Fecha Fin</label>
                                    <input type="date" class="form-control" id="fecha_fin" name="fecha_fin" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="empleado">Empleado</label>
                                    <select class="form-control" id="empleado" name="empleado" required
                                        onchange="comisiones();">
                                        <option value="">Seleccionar Empleado</option>
                                        @foreach ($empleados as $empleado)
                                            <option value="{{ $empleado->nombre }}">{{ $empleado->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Resultados del Reporte</h6>
                </div>
                <div class="card-body" id="resultadosReporte">
                    <h4>Comisiones como Vendedor</h4>
                    <div id="resultadosVendedor"></div>

                    <h4>Comisiones como Promotor</h4>
                    <div id="resultadosPromotor"></div>
                </div>
            </div>
        </div>

        <script>
            function comisiones() {
                var fecha_inicio = $('#fecha_inicio').val();
                var fecha_fin = $('#fecha_fin').val();
                var empleado = $('#empleado').val();

                const ROUTES = {
                    reporteComisiones: "{{ route('reportes.reporteComisiones') }}",
                };

                if (fecha_inicio && fecha_fin && empleado) {
                    fetch(
                            `${ROUTES.reporteComisiones}?fecha_inicio=${fecha_inicio}&fecha_fin=${fecha_fin}&empleado=${empleado}`
                        )
                        .then(response => response.json())
                        .then(data => {
                            renderTabla('resultadosVendedor', data.vendedor.items, data.vendedor.total);
                            renderTabla('resultadosPromotor', data.promotor.items, data.promotor.total);
                        })
                        .catch(error => {
                            console.error('Error al obtener comisiones:', error);
                        });
                }
            }

            function renderTabla(containerId, items, total) {
                var contenedor = document.getElementById(containerId);
                contenedor.innerHTML = '';

                if (!items || items.length === 0) {
                    contenedor.textContent = 'No se encontraron resultados.';
                    return;
                }

                var table = document.createElement('table');
                table.classList.add('table', 'table-bordered');

                // Encabezado
                var thead = document.createElement('thead');
                var headerRow = document.createElement('tr');
                Object.keys(items[0]).forEach(key => {
                    var th = document.createElement('th');
                    th.textContent = key;
                    headerRow.appendChild(th);
                });
                thead.appendChild(headerRow);
                table.appendChild(thead);

                // Cuerpo
                var tbody = document.createElement('tbody');
                items.forEach(row => {
                    var tr = document.createElement('tr');
                    Object.values(row).forEach(value => {
                        var td = document.createElement('td');
                        td.textContent = value;
                        tr.appendChild(td);
                    });
                    tbody.appendChild(tr);
                });
                table.appendChild(tbody);

                // Fila de total
                var tfoot = document.createElement('tfoot');
                var totalRow = document.createElement('tr');
                var totalLabelTd = document.createElement('td');
                totalLabelTd.colSpan = Object.keys(items[0]).length - 1;
                totalLabelTd.textContent = 'Total';
                totalLabelTd.style.fontWeight = 'bold';
                totalLabelTd.style.textAlign = 'right';

                var totalValueTd = document.createElement('td');
                totalValueTd.textContent = total.toFixed(2);
                totalValueTd.style.fontWeight = 'bold';

                totalRow.appendChild(totalLabelTd);
                totalRow.appendChild(totalValueTd);
                tfoot.appendChild(totalRow);
                table.appendChild(tfoot);

                contenedor.appendChild(table);
            }
        </script>
    @endsection
