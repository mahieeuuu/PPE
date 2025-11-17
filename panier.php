<?php
require_once("db.php");
session_start();
?>

<?php
if (isset($_SESSION["ID"]) == false) {
    header("Location:connexion.php");
}
$id = $_SESSION["ID"];
?>

<?php
    if (isset($_GET["idpan"]) == true)
    {
        $idpan = $_GET["idpan"];
        $sql =  "delete from Panier where ID_PANIER = $idpan";
        mysqli_query($conn, $sql);
        header("Location: panier.php");
    }
    if (isset($_GET["idaddart"]) == true)
    {
        $idart = $_GET["idaddart"];
        $sql =  "INSERT INTO panier VALUES (null,1, $id,$idart)";
        mysqli_query($conn, $sql);
        header("Location: panier.php");
    }

?>


<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Panier</title>
    <link rel="stylesheet" href="CSS/structure.css">
</head>

<body>
    <?php
    require_once("header.php");
    ?>

    <?php
    $sql = "select a.ID_ARTICLE as 'artid', a.Nom as 'artnom',
      a.Prix as 'artprix', p.ID_PANIER as 'idpan' from panier p join
      article a on p.ID_ARTICLE = a.ID_ARTICLE where p.ID_UTILISATEUR = $id";
    $res = mysqli_query($conn, $sql);
    while (($row = mysqli_fetch_assoc($res)) == true) {
        $artid = $row["artid"];
        $photo = "images/" . $artid . ".jpg";
        $htmlphoto =  "<img src='" . $photo . "'  height ='80' />";
        $artnom = $row["artnom"];
        $artprix = $row["artprix"];
        $idpan = $row["idpan"];

    ?>
  
        <div class="stepan">        
            <div><?= $htmlphoto ?></div>
            <div><?=$artnom?></div><div><?=$artprix ?> €</div>
            <div><a href="panier?idpan=<?= $idpan ?>">Supprimer</a></div>

        </div>



    <?php
    }
    ?>

    <?php
    require_once("footer.php");
    ?>
</body>

</html>