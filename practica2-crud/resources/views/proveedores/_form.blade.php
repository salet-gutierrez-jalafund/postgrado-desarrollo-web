@csrf

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Código</label>
        <input type="text" name="codigo" class="form-control @error('codigo') is-invalid @enderror"
               value="{{ old('codigo', $proveedor->codigo ?? '') }}" placeholder="PRV-001">
        @error('codigo') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-8 mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror"
               value="{{ old('nombre', $proveedor->nombre ?? '') }}">
        @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Tipo</label>
        <select name="tipo" class="form-select @error('tipo') is-invalid @enderror">
            <option value="">— Seleccione —</option>
            <option value="bienes" @selected(old('tipo', $proveedor->tipo ?? '') === 'bienes')>Bienes</option>
            <option value="servicios" @selected(old('tipo', $proveedor->tipo ?? '') === 'servicios')>Servicios</option>
        </select>
        @error('tipo') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Contacto</label>
        <input type="text" name="contacto" class="form-control @error('contacto') is-invalid @enderror"
               value="{{ old('contacto', $proveedor->contacto ?? '') }}">
        @error('contacto') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email', $proveedor->email ?? '') }}">
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Teléfono</label>
        <input type="text" name="telefono" class="form-control @error('telefono') is-invalid @enderror"
               value="{{ old('telefono', $proveedor->telefono ?? '') }}">
        @error('telefono') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-5 mb-3">
        <label class="form-label">Empresa</label>
        <select name="empresa_id" class="form-select @error('empresa_id') is-invalid @enderror">
            <option value="">— Seleccione —</option>
            @foreach ($empresas as $empresa)
                <option value="{{ $empresa->id }}"
                    @selected(old('empresa_id', $proveedor->empresa_id ?? '') == $empresa->id)>
                    {{ $empresa->razon_social }}
                </option>
            @endforeach
        </select>
        @error('empresa_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-3 mb-3 d-flex align-items-end">
        <div class="form-check">
            <input type="checkbox" name="activo" value="1" class="form-check-input"
                   @checked(old('activo', $proveedor->activo ?? true))>
            <label class="form-check-label">Activo</label>
        </div>
    </div>
</div>