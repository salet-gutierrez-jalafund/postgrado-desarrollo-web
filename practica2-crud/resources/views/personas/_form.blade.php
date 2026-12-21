@csrf

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">CI</label>
        <input type="text" name="ci" class="form-control @error('ci') is-invalid @enderror"
               value="{{ old('ci', $persona->ci ?? '') }}">
        @error('ci') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Nombres</label>
        <input type="text" name="nombres" class="form-control @error('nombres') is-invalid @enderror"
               value="{{ old('nombres', $persona->nombres ?? '') }}">
        @error('nombres') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Apellidos</label>
        <input type="text" name="apellidos" class="form-control @error('apellidos') is-invalid @enderror"
               value="{{ old('apellidos', $persona->apellidos ?? '') }}">
        @error('apellidos') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Fecha de nacimiento</label>
        <input type="date" name="fecha_nacimiento" class="form-control @error('fecha_nacimiento') is-invalid @enderror"
               value="{{ old('fecha_nacimiento', isset($persona) ? $persona->fecha_nacimiento->format('Y-m-d') : '') }}">
        @error('fecha_nacimiento') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email', $persona->email ?? '') }}">
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Teléfono</label>
        <input type="text" name="telefono" class="form-control @error('telefono') is-invalid @enderror"
               value="{{ old('telefono', $persona->telefono ?? '') }}">
        @error('telefono') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Dirección</label>
        <input type="text" name="direccion" class="form-control @error('direccion') is-invalid @enderror"
               value="{{ old('direccion', $persona->direccion ?? '') }}">
        @error('direccion') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Empresa (opcional)</label>
        <select name="empresa_id" class="form-select @error('empresa_id') is-invalid @enderror">
            <option value="">— Sin empresa —</option>
            @foreach ($empresas as $empresa)
                <option value="{{ $empresa->id }}"
                    @selected(old('empresa_id', $persona->empresa_id ?? '') == $empresa->id)>
                    {{ $empresa->razon_social }}
                </option>
            @endforeach
        </select>
        @error('empresa_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>