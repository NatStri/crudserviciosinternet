<div class="row padding-1 p-1">
    <div class="col-md-12">

        <div class="form-group mb-2 mb20">
            <label for="nro_orden" class="form-label">{{ __('Nro Orden') }}</label>
            <input type="text" name="nro_orden" class="form-control @error('nro_orden') is-invalid @enderror" value="{{ old('nro_orden', $orden?->nro_orden) }}" id="nro_orden" placeholder="Nro Orden">
            {!! $errors->first('nro_orden', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="direccion" class="form-label">{{ __('Direccion') }}</label>
            <input type="text" name="direccion" class="form-control @error('direccion') is-invalid @enderror" value="{{ old('direccion', $orden?->direccion) }}" id="direccion" placeholder="Direccion">
            {!! $errors->first('direccion', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="fecha" class="form-label">{{ __('Fecha') }}</label>
            <input type="date" name="fecha" class="form-control @error('fecha') is-invalid @enderror" value="{{ old('fecha', $orden?->fecha?->format('Y-m-d')) }}" id="fecha" placeholder="Fecha">
            {!! $errors->first('fecha', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

        {{-- Selector para Cliente --}}
        <div class="form-group mb-2 mb20">
            <label for="cliente_id" class="form-label">{{ __('Cliente') }}</label>
            <select name="cliente_id" id="cliente_id" class="form-control @error('cliente_id') is-invalid @enderror">
                <option value="">{{ __('Seleccione un Cliente') }}</option>
                @foreach($clientes as $cliente)
                    <option value="{{ $cliente->id }}" {{ old('cliente_id', $orden?->cliente_id) == $cliente->id ? 'selected' : '' }}>
                        {{ $cliente->nombre }} {{ $cliente->apellido }} (DNI: {{ $cliente->dni }})
                    </option>
                @endforeach
            </select>
            {!! $errors->first('cliente_id', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

        {{-- Selector para Tarea --}}
        <div class="form-group mb-2 mb20">
            <label for="tarea_id" class="form-label">{{ __('Tarea a Realizar') }}</label>
            <select name="tarea_id" id="tarea_id" class="form-control @error('tarea_id') is-invalid @enderror">
                <option value="">{{ __('Seleccione una Tarea') }}</option>
                @foreach($tareas as $tarea)
                    <option value="{{ $tarea->id }}" {{ old('tarea_id', $orden?->tarea_id) == $tarea->id ? 'selected' : '' }}>
                        {{ $tarea->nombre }}
                    </option>
                @endforeach
            </select>
            {!! $errors->first('tarea_id', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

        {{-- Selector para Estado --}}
        <div class="form-group mb-2 mb20">
            <label for="estado_id" class="form-label">{{ __('Estado') }}</label>
            <select name="estado_id" id="estado_id" class="form-control @error('estado_id') is-invalid @enderror">
                <option value="">{{ __('Seleccione un Estado') }}</option>
                @foreach($estados as $estado)
                    <option value="{{ $estado->id }}" {{ old('estado_id', $orden?->estado_id) == $estado->id ? 'selected' : '' }}>
                        {{ $estado->nombre }}
                    </option>
                @endforeach
            </select>
            {!! $errors->first('estado_id', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

        {{-- Selector para Equipo de Trabajo --}}
        <div class="form-group mb-2 mb20">
            <label for="equipo_trabajo_id" class="form-label">{{ __('Equipo de Trabajo') }}</label>
            <select name="equipo_trabajo_id" id="equipo_trabajo_id" class="form-control @error('equipo_trabajo_id') is-invalid @enderror">
                <option value="">{{ __('Seleccione un Equipo de Trabajo') }}</option>
                @foreach($equiposTrabajo as $equipoTrabajo)
                    <option value="{{ $equipoTrabajo->id }}" {{ old('equipo_trabajo_id', $orden?->equipo_trabajo_id) == $equipoTrabajo->id ? 'selected' : '' }}>
                        {{ $equipoTrabajo->nombre }}
                    </option>
                @endforeach
            </select>
            {!! $errors->first('equipo_trabajo_id', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

    </div>
    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary">{{ __('Guardar') }}</button>
    </div>
</div>
