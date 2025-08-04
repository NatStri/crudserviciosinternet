@extends('layouts.app')

@section('template_title')
    {{ $orden->name ?? __('Show') . " " . __('Orden') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <span class="card-title">{{ __('Actualizar') }} Orden</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary btn-sm" href="{{ route('ordens.index') }}"> {{ __('Volver') }}</a>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        
                                <div class="form-group mb-2 mb20">
                                    <strong>Nro Orden:</strong>
                                    {{ $orden->nro_orden }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Direccion:</strong>
                                    {{ $orden->direccion }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Fecha:</strong>
                                    {{ $orden->fecha }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Cliente Id:</strong>
                                    {{ $orden->cliente_id }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Tarea Id:</strong>
                                    {{ $orden->tarea_id }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Estado Id:</strong>
                                    {{ $orden->estado_id }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Equipo Trabajo Id:</strong>
                                    {{ $orden->equipo_trabajo_id }}
                                </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
