<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Cobros Fintech</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <span class="navbar-brand mb-0 h1">Sistema de Pagos v1.0</span>
    </div>
</nav>

<div class="container">
    <h2 class="mb-4">Gestión de Suscripciones</h2>
    
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Cliente</th>
                        <th>Plan</th>
                        <th>Precio</th>
                        <th>Estado</th>
                        <th>Vencimiento</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($suscripciones as $sub)
                    
                    <tr id="fila-{{ $sub->id }}">
                        
                        <td class="fw-bold">{{ $sub->cliente }}</td>
                        <td><span class="badge bg-info text-dark">{{ $sub->plan }}</span></td>
                        <td>${{ number_format($sub->precio, 0, ',', '.') }}</td>
                        
                        <td>
                            @if($sub->estado == 'activo')
                                <span class="badge bg-success badge-estado">Activo</span>
                            @else
                                <span class="badge bg-danger badge-estado">Vencido</span>
                            @endif
                        </td>
                        
                        <td class="fecha-vencimiento">{{ $sub->prox_vencimiento }}</td>
                        
                        <td>
                            @if($sub->estado == 'vencido')
                                <button class="btn btn-outline-primary btn-sm btn-cobrar" data-id="{{ $sub->id }}">
                                    <i class="bi bi-currency-dollar"></i> Cobrar Ahora
                                </button>
                            @else
                                <button class="btn btn-secondary btn-sm" disabled>Al día</button>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    $(document).ready(function() {
        
        // DETECCIÓN DE CLICK EN CUALQUIER BOTÓN CON CLASE "btn-cobrar"
        $('.btn-cobrar').on('click', function() {
            
            // 1. "this" es el botón que se presionó. Lo guardamos.
            var boton = $(this);
            var idSuscripcion = boton.data('id'); // Leemos el data-id="{{ $sub->id }}"
            
            // UX: Feedback visual inmediato
            boton.html('<span class="spinner-border spinner-border-sm"></span> Procesando...');
            boton.prop('disabled', true);

            // 2. AJAX
            $.ajax({
                url: "{{ route('subscription.charge') }}",
                method: "POST",
                data: { id: idSuscripcion },
                success: function(response) {
                    if(response.success) {
                        alert(response.mensaje);

                        // 3. DOM MANIPULATION (Magia del Frontend)
                        // No recargamos la página. Buscamos la fila y cambiamos los colores.
                        
                        var fila = $('#fila-' + idSuscripcion);
                        
                        // Cambiamos el badge rojo por verde
                        fila.find('.badge-estado')
                            .removeClass('bg-danger')
                            .addClass('bg-success')
                            .text('Activo');
                        
                        // Actualizamos fecha
                        fila.find('.fecha-vencimiento').text(response.nuevo_vencimiento);
                        
                        // Cambiamos el botón a "Al día"
                        boton.replaceWith('<button class="btn btn-secondary btn-sm" disabled>Al día</button>');
                    }
                },
                error: function() {
                    alert('Error de conexión con la pasarela.');
                    boton.text('Reintentar').prop('disabled', false);
                }
            });
        });
    });
</script>

</body>
</html>