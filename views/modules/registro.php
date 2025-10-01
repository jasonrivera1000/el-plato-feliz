
<?php ?>
<link rel="stylesheet" href="/restaurante/proyecto6/css/registro.css">

<div class="registro-container">
    <div class="registro-box">
        <h1>Formulario de Registro</h1>
        <form action="" method="post">
            <input type="text" name="usuario" placeholder="Usuario" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="submit" value="Enviar">
        </form>
        <p class="form-small">Todos los campos son obligatorios.</p>
    </div>
</div>

<?php
    require_once "../../controllers/controller.php";
    require_once "../../models/model.php";
    $registro = new manipularController();
    $registro -> recibirInformacion();
?>