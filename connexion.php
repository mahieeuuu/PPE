<?php
require_once("db.php");
session_start();

?>

<?php
if (count($_GET) > 0) {
    $login = $_GET["login"];
    $pwd = $_GET["pwd"];

    $sql = "select * from utilisateurs where Login = '$login'";
    $res = mysqli_query($conn, $sql);    
    if (mysqli_num_rows($res) == 1)
    {
        $row = mysqli_fetch_assoc($res);
        $password = $row["MDP"];
        $id = $row["ID_UTILISATEUR"];
        if (password_verify($pwd, $password) == 1)
        {
            echo "tout va bien";
            $_SESSION["ID"] = $id;
            header("Location:index.php");
        }        
    }
    else
    {
        echo "identifiants incorrects";
    }


}
?>


<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link rel="stylesheet" href="CSS/structure.css">
</head>

<body>
    <?php
    require_once("header.php");
    ?>

    <form method="GET" action="#">
        <p><input type="text" name="login" placeholder="Login" /></p>
        <p><input type="text" name="pwd" placeholder="Mot de passe" /></p>
        <p><input type="submit" value="Connexion" /></p>
    </form>
    <a href="inscription.php">S'inscrire</a>


    <?php
    require_once("footer.php");
    ?>
</body>

</html>