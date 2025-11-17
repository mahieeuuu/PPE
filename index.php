<?php
require_once("db.php");

?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>CTM</title>
    <link rel="stylesheet" href="CSS/structure.css">
</head>

<body>
    <?php
    require_once("header.php");
    session_start();
    ?>


    <?php
    $sql =  "select a.ID_ARTICLE as 'ID', a.Nom as 'NomArticle', a.Description as 'desc',
     a.Modele as 'mode', a.Prix as 'prix', a.Reference as 'ref', a.Configuration as 'conf',
      m.Nom as 'NomMarque' from article a join marque m on a.ID_MARQUE = m.ID_MARQUE ";
    $res = mysqli_query($conn, $sql);
    while (($row = mysqli_fetch_assoc($res)) == true) {
        $id = $row["ID"];
        $nom = $row["NomArticle"];
        $desc = $row["desc"];
        $mode = $row["mode"];
        $prix = $row["prix"];
        $ref = $row["ref"];
        $conf = $row["conf"];
        $NomMarque = $row["NomMarque"];


        $photo = "images/" . $id . ".jpg";
        $htmlphoto =  "<img src='" . $photo . "'  height ='150' />";
    ?>

        <div class="article">
            <div class="artchild1"><?= $htmlphoto ?></div>
            <div class="artchild2">
                <div style="font-size: 24px; font-style : italic"><?= $nom ?><br/><br/></div>
                <div><?= $desc ?></div>
                <div>Modèle : <?= $mode ?></div>
                <div>Référence : <?= $ref ?></div>
                <div><?= $conf ?></div>
                <div style="color : blue; font-size : 28px;"><?= $NomMarque ?></div>
            </div>
            <div class="artchild3">
                <div style="color :red; font-weight: bold;"><?= number_format($prix, 2, ',', ' ') . " €" ?> </div>
                <div><a href="panier.php?idaddart=<?=$id ?>"><img src="logo/basket.png" height = '60' /></a></div>
            </div>
        </div>

    <?php
    }

    mysqli_free_result($res);
    ?>

    <?php
    require_once("footer.php");
    ?>
</body>

</html>