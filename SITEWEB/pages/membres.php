<?php
    /*
     * Un include permet d'inclure un fichier dans un autre fichier.
     * Cela permet de réutiliser du code.
     *
     * Ici, on inclut le fichier header.php qui contient le code HTML de l'en-tête de la page.
     * On peut ainsi réutiliser le même code HTML dans plusieurs pages.
     *
     * cf. https://www.php.net/manual/fr/function.include.php
     */
    include("../structure/header.php");
    include("../utils/bdd.php");
?>
<link rel="stylesheet" href="./structure/style.css">
<div class="DivTableMembre">
    <div class="d-flex align-items-center border p-3 rounded">
        <div class="flex-grow-1">
            <h1>Liste des membres du club</h1>
            <p class="m-0">
                Voici la liste des membres du club.
            </p>
        </div>
        <div>
            <a href="ajouter.php" class="btn btn-primary">Ajouter un membre</a>
        </div>
    </div>


    <?php
        // Récupération du connecteur à la base de données ($pdo)
        $pdo = getConnecteurBDD();

        // Récupération de l'ensemble des membres
        $query = "SELECT IDFFEMEMBRE, NOMMEMBRE, PRENOMEMBRE, ELOMEMBRE, RAPIDEMEMBRE FROM membre";
        $stmt = $pdo->prepare($query);
        $stmt->execute();

        // $membres est un tableau contenant l'ensemble des membres (chaque membre est un tableau associatif)
        $membres = $stmt->fetchAll();
    ?>

    <table class="tableMembres">
        <thead>
            <tr>
                <th>Identifiant FFE</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>ELO</th>
                <th>ELO Rapide</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($membres as $membre) { ?>
                <tr>
                    <td><?php echo $membre["IDFFEMEMBRE"]; ?></td>
                    <td><?php echo $membre["NOMMEMBRE"]; ?></td>
                    <td><?php echo $membre["PRENOMEMBRE"]; ?></td>
                    <td><?php echo $membre["ELOMEMBRE"]; ?></td>
                    <td><?php echo $membre["RAPIDEMEMBRE"]; ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

</div>
<br><br><br><br><br>
<?php
    include("../structure/footer.php");
?>

