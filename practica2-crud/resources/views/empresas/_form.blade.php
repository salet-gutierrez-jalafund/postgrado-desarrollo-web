@csrf

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">NIT</label>
        <input type="text" name="nit" class="form-control @error('nit') is-invalid @enderror"
               value="{{ old('nit', $empresa->nit ?? '') }}">
        @error('nit') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-8 mb-3">
        <label class="form-label">Razón social</label>
        <input type="text" name="razon_social" class="form-control @error('razon_social') is-invalid @enderror"
               value="{{ old('razon_social', $empresa->razon_social ?? '') }}">
        @error('razon_social') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Rubro</label>
        <input type="text" name="rubro" class="form-control @error('rubro') is-invalid @enderror"
               value="{{ old('rubro', $empresa->rubro ?? '') }}">
        @error('rubro') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email', $empresa->email ?? '') }}">
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Teléfono</label>
        <input type="text" name="telefono" class="form-control @error('telefono') is-invalid @enderror"
               value="{{ old('telefono', $empresa->telefono ?? '') }}">
        @error('telefono') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Dirección</label>
        <input type="text" name="direccion" class="form-control @error('direccion') is-invalid @enderror"
               value="{{ old('direccion', $empresa->direccion ?? '') }}">
        @error('direccion') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Sitio web (opcional)</label>
        <input type="url" name="sitio_web" class="form-control @error('sitio_web') is-invalid @enderror"
               value="{{ old('sitio_web', $empresa->sitio_web ?? '') }}">
        @error('sitio_web') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>