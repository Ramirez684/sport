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
    <h2>Login</h2>
    <table border="0" cellpadding="10" cellspacing="0">
        <tr>
            <td valign="top">
                <form action="" method="post" autocomplete="off">
                    <label for="usernameemail">Username or Email: </label><br>
                    <input type="text" name="usernameemail" id="usernameemail" required value=""><br><br>
                    <label for="password">Password: </label><br>
                    <input type="password" name="password" id="password" required value=""><br><br>
                    <button type="submit" name="submit">Login</button>
                </form>
                <br>
                <a href="registration.php">Registration</a>
            </td>
            <td valign="top">
                <img src="logodisv.png" alt="Logo" width="300">
            </td>
        </tr>
    </table>
</body>
</html>
