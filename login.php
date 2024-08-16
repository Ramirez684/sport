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
    <title>Login</title>
    <title>Inicio - Disoveral</title> <!-- Cambiar el título de la pestaña -->
    <link rel="icon" href="small_logo.png" type="image/png"> <!-- Establecer el favicon -->
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .navbar {
            display: flex;
            align-items: center;
            background-color: #333;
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
            height: 40px; /* Altura del logo (no cambiaremos esto) */
            cursor: pointer;
        }
        .navbar #menuButton {
            width: 25px; /* Cambiar el ancho solo para bars.png */
            height: auto; /* Mantener la proporción */
        }
        .banner {
            width: 100%;
            height: auto;
        }
        .videos-container {
            display: flex;
            justify-content: space-around;
            padding: 20px;
        }
        .videos-container video {
            width: 30%;
            height: auto;
        }
        .download-button {
            display: block;
            margin: 20px auto;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
        }
        .download-button:hover {
            background-color: #0056b3;
        }
        /* Menú desplegable */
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
    </style>
</head>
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
    <!-- Título "Login" con fuente Caviar Dreams -->
    <h2><font face="Caviar Dreams" size="6">Login</font></h2>
    <table border="0" cellpadding="10" cellspacing="0" width="100%">
        <tr>
            <td valign="top">
                <form action="" method="post" autocomplete="off">
                    <!-- Etiquetas Username/Email y Password con fuente Playfair Display -->
                    <label for="usernameemail"><font face="Playfair Display" size="5">Username or Email:</font></label><br>
                    <input type="text" name="usernameemail" id="usernameemail" required value="" style="font-size: 18px;"><br><br>
                    <label for="password"><font face="Playfair Display" size="5">Password:</font></label><br>
                    <input type="password" name="password" id="password" required value="" style="font-size: 18px;"><br><br>
                    <!-- Botón Login con color verde turquesa -->
                    <button type="submit" name="submit" style="font-size: 18px; background-color: #40E0D0; color: white; border: none; padding: 10px 20px; cursor: pointer; text-align: center; text-decoration: none; border-radius: 5px; display: inline-block;">Login</button>
                    <a href="registration.php" style="font-size: 18px; background-color: #40E0D0; color: white; border: none; padding: 10px 20px; cursor: pointer; text-align: center; text-decoration: none; border-radius: 5px; display: inline-block;">Registrarse</a>
                </form>
            </td>
            <td valign="top" align="right">
                <img src="logodisv.png" alt="Logo" width="300">
            </td>
        </tr>
    </table>
</body>
</html>
