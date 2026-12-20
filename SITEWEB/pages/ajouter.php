<?php
/*
 * Page d'ajout d'un salarié
 */

// Inclusion de l'en-tête
include("../structure/header.php");


// Inclusion de la connexion à la base de données
include("../utils/bdd.php");

// Si le formulaire a été soumis
if (isset($_POST["nomMembre"])) {
    // Récupération des données du formulaire
    // On utilise la fonction filter_input pour éviter les failles XSS (cf. https://www.php.net/manual/fr/function.filter-input.php)
     $idffemembre  = filter_input(INPUT_POST, "idffemembre", FILTER_UNSAFE_RAW);
    $nomMembre    = filter_input(INPUT_POST, "nomMembre", FILTER_UNSAFE_RAW);
    $prenomMembre = filter_input(INPUT_POST, "prenomMembre", FILTER_UNSAFE_RAW);
    $eloMembre    = filter_input(INPUT_POST, "eloMembre", FILTER_SANITIZE_NUMBER_INT);
    $mailMembre   = filter_input(INPUT_POST, "mailMembre", FILTER_UNSAFE_RAW);
    $rapidMembre  = filter_input(INPUT_POST, "rapidMembre", FILTER_SANITIZE_NUMBER_INT);


    // Insertion du membre dans la base de données
    // Ici, on utilise une requête préparée pour éviter les injections SQL
    // Chaque paramètre est représenté par un :nom
    // On peut ensuite associer une valeur à chaque paramètre avec la méthode execute
    // cf. https://www.php.net/manual/fr/pdo.prepared-statements.php
    $pdo = getConnecteurBDD(); // On récupère le connecteur à la base de données

    // On prépare la requête, de type INSERT INTO
    $query = "INSERT INTO membre (
                IDMEMBRE, 
                IDFFEMEMBRE, 
                NOMMEMBRE, 
                PRENOMEMBRE, 
                ELOMEMBRE, 
                RAPIDEMEMBRE
              ) VALUES (
                :idmembre, 
                :idffemembre, 
                :nomMembre, 
                :prenomMembre, 
                :eloMembre, 
                :rapidMembre
              )";
    $stmt = $pdo->prepare($query);

    // On exécute la requête en passant les paramètres
    // Chaque paramètre est associé à une valeur. Les valeurs arrive du formulaire en POST
    $stmt->execute([
    "idmembre" => uniqid(),
    "idffemembre" => $idffemembre,
    "nomMembre" => $nomMembre,
    "prenomMembre" => $prenomMembre,
    "eloMembre" => $eloMembre,
    "rapidMembre" => $rapidMembre,


]);

    // Redirection vers la page d'accueil
    header("Location: membres.php");
    die();
} 
?>
<link rel="stylesheet" href="style.css">

<!--
Un formulaire est un ensemble de champs (input, select, textarea, etc.) qui permet à l'utilisateur de saisir des données.
Les données sont ensuite envoyées au serveur (ici, ajouter.php) pour être traitées.
La méthode POST permet d'envoyer les données de manière masquée pour un utilisateur (l'URL ne contient pas les données envoyées).
-->
<form method="post" action="ajouter.php">
    <!-- Formulaire d'ajout d'un membre -->
    <div class="container my-5">
        <div class="border p-3 rounded">
            <h1>Ajouter un membre</h1>
            <p class="m-0">
                Veuillez saisir les informations concernant le membre.
            </p>
        </div>

        <div class="my-3 alert alert-warning">
            Les champs marqués d'un * sont obligatoires.
        </div>

        <div class="mt-3">
            <div class="mb-3 row">
                <label for="nomMembre" class="col-sm-2 col-form-label">Nom *</label>
                <div class="col-sm-10">
                    <input type="text" required class="form-control" id="nomMembre" name="nomMembre">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="prenomMembre" class="col-sm-2 col-form-label">Prénom *</label>
                <div class="col-sm-10">
                    <input type="text" required class="form-control" id="prenomMembre" name="prenomMembre">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="eloMembre" class="col-sm-2 col-form-label">ELO *</label>
                <div class="col-sm-10">
                    <input type="number" required class="form-control" id="eloMembre" name="eloMembre">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="rapidMembre" class="col-sm-2 col-form-label">Elo rapid *</label>
                <div class="col-sm-10">
                    <input type="number" required class="form-control" id="rapidMembre" name="rapidMembre">
                </div>
            </div>
            <div class="mb-3 row">
    <label for="idffemembre" class="col-sm-2 col-form-label">Identifiant FFE</label>
    <div class="col-sm-10">
        <input type="text" class="form-control" id="idffemembre" name="idffemembre">
    </div>
</div>

<div class="mb-3 row">
    <label for="mailMembre" class="col-sm-2 col-form-label">Email</label>
    <div class="col-sm-10">
        <input type="email" class="form-control" id="mailMembre" name="mailMembre">
    </div>
</div>

            <!-- Note : le champ idmembre n'est pas présent dans le formulaire car il est généré automatiquement -->

            <div class="mb-3 row">
                <div class="col-sm-10 offset-sm-2 text-center">
                    <!--
                        Le bouton de soumission du formulaire
                        Celui-ci est de type submit, ce qui permet de soumettre le formulaire
                    -->
                    <button type="submit" class="btn btn-primary">Ajouter</button>
                </div>
            </div>
        </div>
    </div>

</form>

<?php
include("../structure/footer.php");
?>

