
<div class="login-container">

    <div class="login-card">

        <div class="brand">TripNest ✈</div>

        <h2>Crea tu cuenta</h2>
        <p>Empieza a organizar tus próximas aventuras.</p>

        <form id="registroForm" method="post">

            <div class="mb-3">
                <label for="nombre" class="form-label">
                    Nombre
                </label>
                <input type="text"
                       class="form-control"
                       id="nombre"
                       name="nombre"
                       placeholder="Tu nombre"
                       maxlength="100"
                       required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">
                    Correo electrónico
                </label>
                <input type="email"
                       class="form-control"
                       id="email"
                       name="email"
                       placeholder="nombre@ejemplo.com"
                       maxlength="150"
                       required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">
                    Contraseña
                </label>
                <input type="password"
                       class="form-control"
                       id="password"
                       name="password"
                       placeholder="Mínimo 8 caracteres"
                       minlength="8"
                       maxlength="72"
                       required>
            </div>

            <button type="submit"
                    class="btn btn-primary w-100">
                Crear cuenta
            </button>

        </form>

        <div id="mensaje" role="status"></div>

        <div class="register-link">
            ¿Ya tienes cuenta?
            <a href="#login">Inicia sesión</a>
        </div>

    </div>

</div>
