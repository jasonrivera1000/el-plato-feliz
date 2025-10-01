<?php  ?>
<link rel="stylesheet" href="/restaurante/proyecto6/css/registro.css">

<div class="registro-container">
    <div class="registro-box">
        <h1>Iniciar sesión</h1>
        <form action="" method="post">
            <input type="text" name="usuario" placeholder="Usuario" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <input type="submit" value="Enviar">
        </form>
        <p class="form-small">Ingrese sus datos para acceder.</p>
    </div>
</div>

<?php
    $logueo= new manipularController();
    $logueo -> recibirLogueo();
?>

