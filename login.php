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
                    <button type="submit" name="submit" style="font-size: 18px; background-color: #40E0D0; color: white; border: none; padding: 10px 20px; cursor: pointer;">Login</button>
                </form>
                <br>
                <a href="registration.php"><font face="Arial" size="4">Registration</font></a>
            </td>
            <td valign="top" align="right">
                <img src="logodisv.png" alt="Logo" width="300">
            </td>
        </tr>
    </table>
</body>
</html>
