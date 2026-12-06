
<div class="login-container">

    <div class="login-card">

        <div class="brand">TripNest ✈</div>

        <h2>¡Bienvenido a TripNest!</h2>
        <p>Tu próxima aventura empieza aquí.</p>

        <form id="loginForm" method="post">

            <div class="mb-3">
                <label for="email" class="form-label">
                    Correo electrónico
                </label>

                <input type="email"
                       class="form-control"
                       id="email"
                       name="email"
                       placeholder="nombre@ejemplo.com"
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
                       placeholder="Tu contraseña"
                       required>
            </div>

            <button type="submit"
                    class="btn btn-primary w-100">
                Iniciar sesión
            </button>

        </form>

        <div id="mensaje" role="status"></div>

        <div class="register-link">
            ¿No tienes cuenta?
            <a href="#registro">Regístrate</a>
        </div>

    </div>

</div>
