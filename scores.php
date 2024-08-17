<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Puntajes - Disoveral</title> <!-- Cambiar el título de la pestaña -->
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
<body>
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
    <br><br>
</body>
</html>

<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "disoveral");

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

$sql = "SELECT username, bits FROM tb_user";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo"<html>
    <head>
        <style>
            body {
                font-family: Arial, sans-serif;
                background-color: #f4f4f4;
                color: #333;
                text-align: center;
            }
            .container {
                width: 80%;
                margin: 0 auto;
                background: #fff;
                padding: 20px;
                border-radius: 8px;
                box-shadow: 0 0 10px rgba(0,0,0,0.1);
            }
            h1 {
                color: #007BFF;
            }
            ul {
                list-style: none;
                padding: 0;
            }
            li {
                background: #f9f9f9;
                border: 1px solid #ddd;
                border-radius: 4px;
                margin: 5px 0;
                padding: 10px;
                font-size: 1.2em;
            }
        </style>
    </head>
    <body>
        <div class='container'>
            <h1>JUGADORES</h1>
            <ul>";

    while($row = $result->fetch_assoc()) {
        echo"<li>" . htmlspecialchars($row["username"]) . " : " . htmlspecialchars($row["bits"]) . "</li>";
    }

    echo"    </ul>
        </div>
    </body>
    </html>";

} else {
    echo"No se encontraron usuarios.";
}

$conn->close();
?>