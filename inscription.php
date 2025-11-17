<?php
require_once("db.php");
session_start();

?>

<?php
if (count($_GET) > 0) {
    $login = $_GET["login"];
    $pwd = $_GET["pwd"];
    $prenom = $_GET["prenom"];
    $nom = $_GET["nom"];

    $pwd = password_hash($pwd, PASSWORD_DEFAULT);

    $sql = "INSERT INTO utilisateurs VALUES (null, '$login', '$pwd',
     '$prenom', '$nom')";
    mysqli_query($conn, $sql);
    header("Location:index.php");
}
?>


<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
    <link rel="stylesheet" href="CSS/structure.css">
</head>

<body>
    <?php
    require_once("header.php");
    ?>

    <form method="GET" action="#">
        <p><input type="text" name="login" placeholder="Login" /></p>
        <p><input type="text" name="pwd" placeholder="Mot de passe" /></p>
        <p><input type="text" name="prenom" placeholder="Prénom" /></p>
        <p><input type="text" name="nom" placeholder="Nom" /></p>
        <p><input type="submit" value="Inscription" /></p>
    </form>



    <?php
    require_once("footer.php");
    ?>
</body>

</html>