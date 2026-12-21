@extends('layouts.master')

@section('cssjs')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
@endsection

@section('contenido')
    <!-- Contenedor Principal -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Encabezado de Página -->
        <header class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Catálogo de Productos</h1>
                <p class="mt-1 text-sm text-slate-500">Administra tu inventario, actualiza precios y controla el stock disponible.</p>
            </div>
        </header>

        <!-- Área de Mensajes / Alertas (Conserva el ID original #mensaje) -->
        <div class="mb-6">
            <p id="mensaje" role="status" aria-live="polite"
               class="flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm font-medium text-slate-600 shadow-sm transition-all">
                <span class="h-2 w-2 rounded-full bg-slate-300 shrink-0"></span>
                <span>Mensaje vacio</span>
            </p>
        </div>

        <!-- Layout Principal: Formulario + Tabla -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- COLUMNA IZQUIERDA: Formulario de Producto -->
            <section class="lg:col-span-4 bg-white rounded-xl border border-slate-200 shadow-sm p-5 sm:p-6 lg:sticky lg:top-6">
                <div class="flex items-center justify-between pb-4 mb-5 border-b border-slate-100">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">Datos del Producto</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Completa los campos requeridos (*)</p>
                    </div>
                </div>

                <!-- Formulario (Conserva ID y names originales) -->
                <form id="formProducto" class="space-y-4">
                    <input type="hidden" id="id" name="id">

                    <!-- Nombre -->
                    <div>
                        <label for="nombre" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Nombre <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="nombre" name="nombre" required
                               placeholder="Ej. Teclado Mecánico RGB"
                               class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 placeholder:text-slate-400 shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 disabled:bg-slate-50 disabled:text-slate-500">
                    </div>

                    <!-- Descripción -->
                    <div>
                        <label for="descripcion" class="block text-sm font-medium text-slate-700 mb-1.5">
                            Descripción
                        </label>
                        <textarea id="descripcion" name="descripcion" rows="3"
                                  placeholder="Características principales del producto..."
                                  class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 placeholder:text-slate-400 shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 resize-y"></textarea>
                    </div>

                    <!-- Fila de Precio y Cantidad -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Precio -->
                        <div>
                            <label for="precio" class="block text-sm font-medium text-slate-700 mb-1.5">
                                Precio <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 text-sm">$</span>
                                <input type="number" step="0.01" min="0" id="precio" name="precio" required
                                       placeholder="0.00"
                                       class="w-full rounded-lg border border-slate-300 bg-white pl-7 pr-3 py-2 text-sm text-slate-900 tabular-nums placeholder:text-slate-400 shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                            </div>
                        </div>

                        <!-- Cantidad -->
                        <div>
                            <label for="cantidad" class="block text-sm font-medium text-slate-700 mb-1.5">
                                Cantidad <span class="text-rose-500">*</span>
                            </label>
                            <input type="number" min="0" id="cantidad" name="cantidad" required
                                   placeholder="0"
                                   class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 tabular-nums placeholder:text-slate-400 shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                        </div>
                    </div>

                    <!-- Botones de Acción -->
                    <div class="pt-3 flex items-center gap-3">
                        <button type="submit" id="btnGuardar"
                                class="flex-1 inline-flex justify-center items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 active:bg-indigo-800 disabled:opacity-60 disabled:cursor-not-allowed">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                            Guardar
                        </button>

                        <button type="button" id="btnCancelar"
                                class="inline-flex justify-center items-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2 active:bg-slate-100">
                            Cancelar
                        </button>
                    </div>
                </form>
            </section>

            <!-- COLUMNA DERECHA: Listado y Tabla -->
            <section class="lg:col-span-8 bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">

                <!-- Barra de herramientas superior -->
                <div class="px-5 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900">Inventario Actual</h2>
                        <p class="text-xs text-slate-500">Visualiza y gestiona los productos registrados</p>
                    </div>

                    <button type="button" id="btnListar"
                            class="inline-flex items-center justify-center gap-2 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50 hover:text-indigo-600 hover:border-indigo-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 active:bg-slate-100">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        Listar Productos
                    </button>
                </div>

                <!-- Contenedor Responsive de la Tabla -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                <th scope="col" class="px-5 py-3.5 w-16">ID</th>
                                <th scope="col" class="px-5 py-3.5">Nombre</th>
                                <th scope="col" class="px-5 py-3.5">Descripción</th>
                                <th scope="col" class="px-5 py-3.5 text-right">Precio</th>
                                <th scope="col" class="px-5 py-3.5 text-center">Cantidad</th>
                                <th scope="col" class="px-5 py-3.5 text-right">Operaciones</th>
                            </tr>
                        </thead>
                        <tbody id="tablaProductos" class="divide-y divide-slate-200 text-sm text-slate-700">
                            <!-- Estado vacío por defecto (se reemplazará cuando tu JS inserte las filas) -->
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <svg class="w-10 h-10 text-slate-300 mb-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0l-3-3m3 3l3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
                                        </svg>
                                        <p class="text-sm font-medium text-slate-600">No hay productos para mostrar</p>
                                        <p class="text-xs text-slate-400 mt-1">Haz clic en "Listar Productos" o registra uno nuevo.</p>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </section>
        </div>
    </div>
@endsection

@section('js')
    <script>
        const API_URL = '/api/wsproducto';
        $.ajaxSetup({
            headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        function mostrarMensaje(mensaje) {
            $('#mensaje').text(mensaje);
        }
        function limpiarFormulario() {
            $('#formProducto')[0].reset();
            $('#btnGuardar').text('Guardar');
            $('#id').val('');
        }
        function listarProductos() {
            $.ajax({
                url: API_URL,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    //alert(response.message);
                    let productos = response.data;
                    $('#tablaProductos').empty();
                    if(productos.length === 0){
                        mostrarMensaje('No hay productos disponibles.');
                        return;
                    }
                    $.each(productos, function(index, producto) {
                        let fila = $('<tr>');
                        fila.append($('<td>').text(producto.id));
                        fila.append($('<td>').text(producto.nombre));
                        fila.append($('<td>').text(producto.descripcion));
                        fila.append($('<td>').text(producto.precio));
                        fila.append($('<td>').text(producto.cantidad));
                        let botones =$('<td>');
                        let btnEditar = $('<button>').text('Editar').click(
                            function() {
                                editarProducto(producto.id);
                            }
                        );
                        let btnEliminar = $('<button>').text('Eliminar').click(
                            function() {
                                eliminarProducto(producto.id);
                            }
                        );
                        botones.append(btnEditar).append(btnEliminar);
                        fila.append(botones);
                        $('#tablaProductos').append(fila);
                    });
                },
                error: function(xhr) {
                    mostrarMensaje('Error en la solicitud AJAX: ' + xhr.responseJSON.message);
                }
            });
        }

        $('#formProducto').submit(function(event) {
            event.preventDefault();
            let id = $('#id').val();

            //alert('ID: ' + id);

            let productoData = {
                nombre: $('#nombre').val(),
                descripcion: $('#descripcion').val(),
                precio: parseFloat($('#precio').val()),
                cantidad: parseInt($('#cantidad').val())
            };

            let metodo = id ? 'PUT' : 'POST';
            let url = id ? API_URL + '/' + id : API_URL;

            $.ajax({
                url: url,
                type: metodo,
                contentType: 'application/json',
                dataType: 'json',
                data: JSON.stringify(productoData),
                success: function(response) {
                    mostrarMensaje(response.message);
                    limpiarFormulario();
                    listarProductos();
                },
                error: function(xhr) {
                    mostrarMensaje('Error al guardar el producto: ' + xhr.responseJSON.message);
                }
            });
        });

        function editarProducto(id){
            //alert('Editando');
            $.ajax({
                url: API_URL + '/' + id,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    let producto = response.data;
                    $('#id').val(producto.id);
                    $('#nombre').val(producto.nombre);
                    $('#descripcion').val(producto.descripcion);
                    $('#precio').val(producto.precio);
                    $('#cantidad').val(producto.cantidad);
                    $('#btnGuardar').text('Actualizar');
                    mostrarMensaje('Editando producto ID: ' + id);
                },
                error: function(xhr) {
                    mostrarMensaje('Error al obtener el producto: ' + xhr.responseJSON.message);
                }
            });
        }

        function eliminarProducto(id){
            if(!confirm('¿Está seguro de eliminar el producto con ID: ' + id + '?')) {
                return;
            }
            $.ajax({
                url: API_URL + '/' + id,
                type: 'DELETE',
                dataType: 'json',
                success: function(response) {
                    mostrarMensaje(response.message);
                    listarProductos();
                },
                error: function(xhr) {
                    mostrarMensaje('Error al eliminar el producto: ' + xhr.responseJSON.message);
                }
            });
        }

        $(document).ready(function() {
            //alert('Hola desde JQUERY');
            listarProductos();
            limpiarFormulario();
        });
    </script>
@endsection
 