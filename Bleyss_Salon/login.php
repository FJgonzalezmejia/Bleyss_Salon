<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Bleyss Salón</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { border: 2px solid #000; width: 350px; padding: 20px; background: white; }
        .btn-ingresar { border: 2px solid #000; border-radius: 0; font-weight: bold; width: 100%; transition: 0.3s; }
        .btn-ingresar:hover { background: #000; color: #fff; }
    </style>
</head>
<body>

<div class="text-center">
    <div style="border: 2px solid #000; display: inline-block; padding: 10px 20px; margin-bottom: 20px; font-weight: bold;">
        BLEYSS SALÓN
    </div>

    <div class="card login-card shadow-sm">
        <h2 class="h5 mb-4">Inicio De Sesión</h2>
        
        <form action="validacion.php" method="POST">
            <div class="mb-3 text-start">
                <label class="form-label small">📧 Email_user</label>
                <input type="email" name="email_user" class="form-control border-dark" required>
            </div>

            <div class="mb-3 text-start">
                <label class="form-label small">🔒 Password</label>
                <input type="password" name="password" class="form-control border-dark" required>
            </div>

            <?php
            if (isset($_GET['error'])) {
                $msg = "";
                if ($_GET['error'] == "password_incorrecto") $msg = "Contraseña incorrecta";
                if ($_GET['error'] == "usuario_no_encontrado") $msg = "El correo no existe";
                if ($_GET['error'] == "cuenta_desactivada") $msg = "Usuario inactivo";
            }
            ?>

            <button type="submit" class="btn btn-ingresar">INGRESAR</button>
        </form>
    </div>
</div>

</body>
</html>