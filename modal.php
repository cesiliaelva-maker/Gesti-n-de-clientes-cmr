

<!-- =====================================================
     ARCHIVO: modal.php
     PROYECTO: Sistema de Gestión de Clientes (CRM)
     DESCRIPCIÓN:
     Ventana modal de Bootstrap 5 que permite introducir
     los datos necesarios para registrar un nuevo cliente.

     CAMPOS:
     - Nombre (obligatorio)
     - Teléfono (opcional)
     - Dirección (opcional)
     - Correo electrónico (opcional)

     FUNCIONAMIENTO:
     El formulario envía los datos mediante POST al
     archivo registro.php para su procesamiento.

     REQUISITOS:
     - Bootstrap 5 CSS
     - Bootstrap 5 JavaScript Bundle
     - Archivo registro.php para guardar datos
===================================================== -->


<!-- =====================================================
     1. CONTENEDOR PRINCIPAL DEL MODAL
===================================================== -->

<div
    class="modal fade"
    id="modalId"
    tabindex="-1"
    data-bs-backdrop="static"
    data-bs-keyboard="false"
    aria-labelledby="modalTitleId"
    aria-hidden="true"
>
    <!--
        modal:
            Identifica el componente modal de Bootstrap.

        fade:
            Aplica una animación de entrada y salida.

        id="modalId":
            Identificador utilizado para abrir el modal.

        tabindex="-1":
            Permite gestionar el foco del teclado.

        data-bs-backdrop="static":
            Evita cerrar el modal haciendo clic fuera.

        data-bs-keyboard="false":
            Impide cerrar el modal pulsando ESC.

        aria-labelledby:
            Relaciona el modal con su título.

        aria-hidden="true":
            Estado inicial: modal oculto.
            Bootstrap gestiona la visibilidad al abrirlo.
    -->


    <!-- =================================================
         2. CONFIGURACIÓN DE LA VENTANA
    ================================================= -->

    <div
        class="modal-dialog modal-dialog-scrollable modal-dialog-centered"
        role="document"
    >
        <!--
            modal-dialog:
                Define la ventana del modal.

            modal-dialog-scrollable:
                Permite desplazarse por el contenido
                cuando supera la altura disponible.

            modal-dialog-centered:
                Centra verticalmente la ventana.
        -->


        <!-- Contenedor visual del contenido -->
        <div class="modal-content">


            <!-- =========================================
                 3. FORMULARIO DE REGISTRO
            ========================================== -->

            <form
                action="registro.php"
                method="POST"
            >
                <!--
                    action:
                        Archivo PHP que recibirá los datos.

                    method="POST":
                        Envía los datos en el cuerpo
                        de la solicitud HTTP.

                    El archivo registro.php
                    deberá validar los datos y guardarlos
                    de forma segura en MySQL.
                -->


                <!-- =====================================
                     4. CABECERA DEL MODAL
                ====================================== -->

                <div class="modal-header">

                    <!-- Título visible del formulario -->
                    <h5
                        class="modal-title"
                        id="modalTitleId"
                    >
                        Registrar nuevo cliente
                    </h5>


                    <!--
                        Botón para cerrar el modal.

                        btn-close:
                            Muestra el icono de cierre.

                        data-bs-dismiss="modal":
                            Cierra la ventana con Bootstrap.
                    -->
                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Cerrar"
                    ></button>

                </div>


                <!-- =====================================
                     5. CUERPO DEL FORMULARIO
                ====================================== -->

                <div class="modal-body">


                    <!-- ================================
                         CAMPO 1: NOMBRE
                    ================================= -->

                    <div class="mb-3">

                        <!-- Etiqueta del campo -->
                        <label
                            for="nombre"
                            class="form-label"
                        >
                            Nombre
                        </label>

                        <!--
                            type="text":
                                Entrada de texto.

                            id="nombre":
                                Identifica el campo y
                                lo vincula con su etiqueta.

                            name="nombre":
                                Nombre de la variable
                                enviada al servidor.

                            placeholder:
                                Texto de ayuda.

                            maxlength="150":
                                Máximo de 150 caracteres.

                            required:
                                Campo obligatorio.
                        -->
                        <input
                            type="text"
                            class="form-control"
                            id="nombre"
                            name="nombre"
                            placeholder="Nombre completo"
                            maxlength="150"
                            required
                        >

                    </div>


                    <!-- ================================
                         CAMPO 2: TELÉFONO
                    ================================= -->

                    <div class="mb-3">

                        <label
                            for="telefono"
                            class="form-label"
                        >
                            Teléfono
                        </label>

                        <!--
                            type="tel":
                                Campo destinado a teléfonos.

                            name="telefono":
                                Nombre recibido por PHP.

                            maxlength="25":
                                Permite almacenar números
                                con prefijos internacionales.

                            Campo opcional.
                        -->
                        <input
                            type="tel"
                            class="form-control"
                            id="telefono"
                            name="telefono"
                            placeholder="Número de teléfono"
                            maxlength="25"
                        >

                    </div>


                    <!-- ================================
                         CAMPO 3: DIRECCIÓN
                    ================================= -->

                    <div class="mb-3">

                        <label
                            for="direccion"
                            class="form-label"
                        >
                            Dirección
                        </label>

                        <!--
                            Campo para registrar la dirección
                            del cliente.

                            maxlength="255":
                                Máximo de 255 caracteres.

                            Campo opcional.
                        -->
                        <input
                            type="text"
                            class="form-control"
                            id="direccion"
                            name="direccion"
                            placeholder="Dirección del cliente"
                            maxlength="255"
                        >

                    </div>


                    <!-- ================================
                         CAMPO 4: CORREO ELECTRÓNICO
                    ================================= -->

                    <div class="mb-3">

                        <label
                            for="email"
                            class="form-label"
                        >
                            Correo electrónico
                        </label>

                        <!--
                            type="email":
                                Activa la validación básica
                                del formato de correo en
                                el navegador.

                            name="email":
                                Nombre del dato enviado
                                a PHP.

                            maxlength="150":
                                Límite de caracteres.

                            Campo opcional.

                            IMPORTANTE:
                            También debe validarse
                            en el servidor.
                        -->
                        <input
                            type="email"
                            class="form-control"
                            id="email"
                            name="email"
                            placeholder="cliente@ejemplo.com"
                            maxlength="150"
                        >

                    </div>

                </div>


                <!-- =====================================
                     6. PIE DEL MODAL
                ====================================== -->

                <div class="modal-footer">


                    <!--
                        BOTÓN CANCELAR

                        type="button":
                            Evita enviar el formulario.

                        btn-secondary:
                            Estilo secundario Bootstrap.

                        data-bs-dismiss:
                            Cierra la ventana modal.

                        Los datos no se envían.
                    -->
                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal"
                    >
                        Cancelar
                    </button>


                    <!--
                        BOTÓN GUARDAR CLIENTE

                        type="submit":
                            Envía el formulario.

                        btn-primary:
                            Estilo principal Bootstrap.

                        Al pulsarlo:
                        1. El navegador valida los campos.
                        2. Envía los datos mediante POST.
                        3. PHP recibe la información.
                        4. registro.php deberá
                           procesarla e insertarla en MySQL.
                    -->
                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Guardar cliente
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<!-- ================= FIN DEL MODAL ================= -->
