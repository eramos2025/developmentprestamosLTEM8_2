{{--
    Partial reutilizable para mostrar mensajes flash de SweetAlert2.
    Requiere: sweetalert2 cargado en el layout.
    Incluir al final de cada vista: @include('admin.layouts.partials._alertas')
--}}

@if(session('mensaje'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: '{{ session("icono", "info") }}',
            title: '{{ session("icono") === "success" ? "¡Éxito!" : (session("icono") === "error" ? "Error" : "Aviso") }}',
            text: '{{ session("mensaje") }}',
            timer: 3000,
            showConfirmButton: false,
            toast: true,
            position: 'top-end',
        });
    });
</script>
@endif

@if($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'error',
            title: 'Errores de validación',
            html: `{!! implode('<br>', $errors->all()) !!}`,
            confirmButtonText: 'Entendido',
        });
    });
</script>
@endif
