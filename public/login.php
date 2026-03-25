<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Farmacia</title>
    <?php
    $projectSubfolder = '/sistemaFarmacia';
    $candidatePaths = [
        $projectSubfolder . '/assets/css/style.css',
        '/assets/css/style.css'
    ];
    $css_path = $candidatePaths[0];
    foreach ($candidatePaths as $candidate) {
        if (file_exists($_SERVER['DOCUMENT_ROOT'] . $candidate)) {
            $css_path = $candidate;
            break;
        }
    }
    ?>
    <link rel="stylesheet" href="<?php echo htmlspecialchars($css_path); ?>">
</head>
<body>

<div class="login-container">
    <form method="POST" action="auth.php">
        <h2>Iniciar Sesión</h2>

        <input type="email" name="email" placeholder="Correo" required>
        <input type="password" name="password" placeholder="Contraseña" required>

        <button type="submit">Ingresar</button>
    </form>
</div>

</body>
</html>

