@extends('layouts.main')

@section('contenido')
    <div class="d-sm-flex align-items-center justify-content-between mb-4"> </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Reporte</h6>
                </div>
                <div class="card-body">
                    <table class="table table-responsive" id="reporte">
                        <thead>
                            @foreach ($datos['headers'] as $header)
                                <th>{{ $header }}</th>
                            @endforeach
                        </thead>
                        <tbody>
                            @foreach ($datos['rows'] as $row)
                                <tr>
                                    @foreach ($row as $cell)
                                        <td>{{ $cell }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
