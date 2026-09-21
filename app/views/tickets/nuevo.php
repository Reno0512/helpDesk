<?php include 'app/views/layouts/header.php'; ?>
<?php include 'app/views/layouts/sidebar.php'; ?>

<div class="container">

    <div class="row">

        <div class="col-md-8 col-md-offset-2">

            <div class="panel panel-default">

                <div class="panel-heading">
                    <h3 class="panel-title">
                        Levantar Ticket de Soporte
                    </h3>
                </div>

                <div class="panel-body">

                    <div class="alert alert-info ticket-publico-ayuda">
                        <strong>¿Necesitas ayuda?</strong><br>
                        Completa el siguiente formulario para reportar
                        tu solicitud. Al finalizar recibirás un folio
                        para consultar el estado de tu ticket.
                    </div>

                    <form
                        action="/tickets/guardar"
                        method="POST"
                        enctype="multipart/form-data"
                        id="ticketPublicoForm">

                        <!-- Nombre -->

                        <div class="form-group">

                            <label for="reportante">
                                Nombre completo
                            </label>

                            <input
                                type="text"
                                name="reportante"
                                id="reportante"
                                class="form-control primera-mayuscula"
                                maxlength="200"
                                required
                                placeholder="Escribe tu nombre completo">

                        </div>


                        <!-- Teléfono -->

                        <div class="form-group">

                            <label for="telefono">
                                Teléfono
                            </label>

                            <input
                                type="tel"
                                name="telefono"
                                id="telefono"
                                class="form-control"
                                maxlength="30"
                                required
                                placeholder="Número de teléfono">

                        </div>


                        <!-- Área -->

                        <div class="form-group">

                            <label for="area_id">
                                Área / Dependencia
                            </label>

                            <select
                                name="area_id"
                                id="area_id"
                                class="form-control"
                                required>

                                <option value="" selected disabled>
                                    Selecciona un área
                                </option>

                                <?php while ($area = $areas->fetch_assoc()): ?>

                                    <option value="<?php echo $area['id_area']; ?>">

                                        <?php echo htmlspecialchars($area['nombre']); ?>

                                    </option>

                                <?php endwhile; ?>

                            </select>

                        </div>


                        <!-- Título -->

                        <div class="form-group">

                            <label for="titulo">
                                Asunto
                            </label>

                            <input
                                type="text"
                                name="titulo"
                                id="titulo"
                                class="form-control primera-mayuscula"
                                maxlength="200"
                                required
                                placeholder="Describe brevemente el problema">

                        </div>


                        <!-- Descripción -->

                        <div class="form-group">

                            <label for="descripcion">
                                Descripción del problema
                            </label>

                            <textarea
                                name="descripcion"
                                id="descripcion"
                                class="form-control primera-mayuscula"
                                rows="5"
                                required
                                placeholder="Describe detalladamente el problema"></textarea>

                        </div>


                        <!-- Evidencia -->

                        <div class="form-group">

                            <label for="evidencia">
                                Evidencia fotográfica
                            </label>

                            <input
                                type="file"
                                name="evidencia"
                                id="evidencia"
                                class="form-control"
                                accept="image/jpeg,image/png,image/webp">

                            <p class="help-block">
                                Puedes adjuntar una imagen que ayude a identificar
                                el problema.
                            </p>

                        </div>


                        <!-- Botón -->

                        <button
                            type="submit"
                            class="btn btn-primary">

                            Levantar Ticket

                        </button>

                        <a
                            href="/tickets/consultar"
                            class="btn btn-secondary">

                            Consultar Ticket

                        </a>

                    </form>

                </div>

            </div>

        </div>

    </div>

    <div id="loadingTicket" style="display:none;">
        <div class="loading-ticket-contenido">
            <span class="glyphicon glyphicon-refresh spinning"></span>

            <h4>Registrando ticket...</h4>

            <p>
                Por favor espera un momento.<br>
                No cierres esta ventana ni vuelvas a presionar el botón.
            </p>
        </div>
    </div>

    <?php include './app/views/layouts/firma.php'; ?>

</div>


<style>
    #ticketPublicoForm .form-group {
        margin-bottom: 10px;
    }

    #ticketPublicoForm label {
        margin-bottom: 8px;
        font-weight: 600;
    }

    #ticketPublicoForm .form-control {
        height: 42px;
    }

    #ticketPublicoForm textarea.form-control {
        height: auto;
        resize: vertical;
    }

    #ticketPublicoForm .help-block {
        margin-top: 5px;
    }

    #ticketPublicoForm .btn {
        margin-top: 5px;
        margin-right: 8px;
    }

    .ticket-publico-ayuda {
        margin-bottom: 15px;
    }

    #loadingTicket {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.90);
        z-index: 99999;
    }

    .loading-ticket-contenido {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        width: 90%;
        max-width: 400px;
    }

    .loading-ticket-contenido h4 {
        margin-top: 20px;
        font-weight: 600;
    }

    .loading-ticket-contenido p {
        color: #777;
        line-height: 1.6;
    }

    .spinning {
        display: inline-block;
        animation: girar 1s linear infinite;
    }

    .loading-ticket-contenido .spinning {
        font-size: 35px;
    }

    @keyframes girar {
        from {
            transform: rotate(0deg);
        }

        to {
            transform: rotate(360deg);
        }
    }
</style>

<script>
    $(document).ready(function() {

        $('#ticketPublicoForm').on('submit', function(e) {

            var $form = $(this);
            var $boton = $form.find('button[type="submit"]');

            // Evitar doble envío
            if ($form.data('enviando')) {
                e.preventDefault();
                return false;
            }

            // Marcar como enviado
            $form.data('enviando', true);

            // Cambiar botón
            $boton
                .prop('disabled', true)
                .html(
                    '<span class="glyphicon glyphicon-refresh spinning"></span> ' +
                    'Registrando ticket...'
                );

            // Mostrar pantalla de carga
            $('#loadingTicket').fadeIn(200);
        });

    });
</script>