<?php
require 'config.php';
if(isset($_POST["submit"])){
    $usernameemail = $_POST["usernameemail"];
    $password = $_POST["password"];
    $result = mysqli_query($conn, "SELECT * FROM tb_user WHERE username = '$usernameemail' OR email = '$usernameemail'");
    $row = mysqli_fetch_assoc($result);
    if(mysqli_num_rows($result) > 0){
        if($password == $row["password"]){
            $_SESSION["login"] = true;
            $_SESSION["id"] = $row["id"];
            header("Location: logged.php");
        }
        else{
            echo
            "<script> alert('Wrong Password'); </script>";
        }
    }
    else{
        echo
            "<script> alert('User Not Registered'); </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Disoveral</title> <!-- Cambiar el título de la pestaña -->
    <link rel="icon" href="small_logo.png" type="image/png"> <!-- Establecer el favicon -->
    <style>
        body {
            color: #ffffff;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            background: url('bg.png') no-repeat center center fixed;
            background-size: cover;
        }
        .navbar {
            display: flex;
            align-items: center;
            background-color: #000000;
            color: white;
            padding: 10px;
            position: relative;
        }
        .navbar .left {
            flex: 1;
        }
        .navbar .center {
            flex: 2;
            text-align: center;
        }
        .navbar .right {
            flex: 1;
            text-align: right;
            position: relative;
        }
        .navbar img {
            height: 40px;
            cursor: pointer;
        }
        .navbar #menuButton {
            width: 25px;
            height: auto;
        }
        .dropdown-menu {
            display: none;
            position: absolute;
            top: 100%;
            right: 0;
            background-color: #444;
            padding: 10px;
            border-radius: 5px;
            z-index: 1000;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .dropdown-menu a {
            display: block;
            padding: 10px;
            color: white;
            text-decoration: none;
            font-size: 16px;
        }
        .dropdown-menu a:hover {
            background-color: #555;
        }
        label {
            font-family: Helvetica, sans-serif;
            color: #ffffff;
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 10px;
            font-size: 18px;
            background-color: #000000;
            color: #ffffff;
            border: 1px solid #808080;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        input[type="text"]:focus, input[type="password"]:focus {
            outline: none;
            border-color: #40E0D0;
        }
        table {
            width: 100%;
            border-spacing: 20px;
        }
        td {
            vertical-align: top;
        }
    </style>
<body>

    <div class="navbar">
        <div class="left"></div>
        <div class="center">
            <a href="index.php">
                <img src="logonew.png" alt="Logo">
            </a>
        </div>
        <div class="right">
            <img src="bars.png" alt="Menú" id="menuButton">
            <div class="dropdown-menu" id="dropdownMenu">
                <a href="index.php">Inicio</a>
                <a href="scores.php">Puntajes</a>
                <a href="login.php">Iniciar Sesión</a>
                <a href="registration.php">Registrarse</a>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('menuButton').addEventListener('click', function() {
            var dropdownMenu = document.getElementById('dropdownMenu');
            // Toggle visibility
            if (dropdownMenu.style.display === 'block') {
                dropdownMenu.style.display = 'none';
            } else {
                dropdownMenu.style.display = 'block';
            }
        });

        // Close the menu if clicked outside
        document.addEventListener('click', function(event) {
            var menuButton = document.getElementById('menuButton');
            var dropdownMenu = document.getElementById('dropdownMenu');
            if (!menuButton.contains(event.target) && !dropdownMenu.contains(event.target)) {
                dropdownMenu.style.display = 'none';
            }
        });
    </script>

</body>
</head>
<body>
    <!-- Título "Login" con fuente -->
    <table border="0" cellpadding="20" cellspacing="0" width="100%">
        <tr>
            <td valign="top">
            <br><br>
            <img src="small_logo.png" alt="Logo" width="100"><br><br>
            <label for="name"><font face="Georgia" size="6">INICIAR SESIÓN</font></label><br><br>
            <form action="" method="post" autocomplete="off">
                    <!-- Etiquetas Username/Email y Password con fuente Playfair Display -->
                    <label for="usernameemail">USUARIO O E-MAIL:</font></label><br>
                    <input type="text" name="usernameemail" id="usernameemail" required value="" style="font-size: 18px;"><br><br>
                    <label for="password">CONTRASEÑA:</font></label><br>
                    <input type="password" name="password" id="password" required value="" style="font-size: 18px;"><br><br>
                    <!-- Botón Login con color verde turquesa -->
                    <button type="submit" name="submit" style="font-size: 18px; background-color: #40E0D0; color: white; border: none; padding: 10px 20px; cursor: pointer; text-align: center; text-decoration: none; border-radius: 5px; display: inline-block;">INICIAR SESIÓN</button>
                    <a href="registration.php" style="font-size: 18px; background-color: #40E0D0; color: white; border: none; padding: 10px 20px; cursor: pointer; text-align: center; text-decoration: none; border-radius: 5px; display: inline-block;">Registrarse</a>
            </form>
                </form>
            </td>
            <td valign="top" align="right">
                <img src="login_banner.png" alt="Logo" width="375">
            </td>
    </tr>
    </table>
</body>
</head>
</html>
