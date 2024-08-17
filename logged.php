<?php
require 'config.php';
if (!empty($_SESSION["id"])) {
    $id = $_SESSION["id"];
    $result = mysqli_query($conn, "SELECT * FROM tb_user WHERE id = $id");
    $row = mysqli_fetch_assoc($result);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
            background-color: #000000;
            color: white;
            padding: 10px;
            position: relative;
        }
        body {
            margin: 0;
            padding: 0;
            height: 100vh;
            background: url('bg.png') no-repeat center center fixed;
            background-size: cover;
        }
        .navbar .left {
            flex: 1.05;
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
</head>
<body>

    <div class="navbar">
        <div class="left"><strong>Te damos la bienvenida, <?php echo htmlspecialchars($row["username"]); ?>!</strong></div>
        <div class="center">
            <a href="logged.php">
                <img src="logonew.png" alt="Logo">
            </a>
        </div>
        <div class="right">
            <img src="bars.png" alt="Menú" id="menuButton">
            <div class="dropdown-menu" id="dropdownMenu">
                <a href="logged.php">Inicio</a>
                <a href="scoreslogged.php">Puntajes</a>
                <a href="logout.php">Cerrar sesión</a>
            </div>
        </div>
    </div>

    <img src="banner.png" class="banner" alt="Banner">

    <div class="videos-container">
        <video controls>
            <source src="video1.mp4" type="video/mp4">
            Tu navegador no soporta el elemento de video.
        </video>
        <video controls>
            <source src="video2.mp4" type="video/mp4">
            Tu navegador no soporta el elemento de video.
        </video>
        <video controls>
            <source src="video3.mp4" type="video/mp4">
            Tu navegador no soporta el elemento de video.
        </video>
    </div>

    <!-- Cambiar el botón de descarga a un enlace -->
    <a href="https://disoveralgame.itch.io/disoveral-st" class="download-button" target="_blank">Descargar</a>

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
</html>
