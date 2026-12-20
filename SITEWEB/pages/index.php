<?php
include("../structure/header.php");
?>
<link rel="stylesheet" href="../structure/style.css">

<h4 class="citation-texte">Aussi paresseux que nous aimons prétendre l'être, notre cerveau a soif de 
défis et de développements toute notre vie. Et le jeu d'échecs nourrit parfaitement ce besoin 
à tout âge.</h4>
<p class="citation-auteur"> G. Kasparov</p>
<h1> Articles </h1>
<div class="cards-container">
    <article class="card">
      <img src="https://images.pexels.com/photos/3184465/pexels-photo-3184465.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Image 1">
      <div class="card-content">
        <h2 class="card-title"><a href="article1.php">Journée Portes Ouvertes</a></h2>
        <p class="card-text">Le Club organise cette année encore une journée porte ouvertes, pour tout ceux qui veulent quel que soit leur niveau</p>
      </div>
    </article>

    <article class="card">
      <img src="https://images.pexels.com/photos/3184465/pexels-photo-3184465.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Image 2">
      <div class="card-content">
        <h2 class="card-title"><a href="article2.php">Tournoi Inter-Club</a></h2>
        <p class="card-text">Dernière performance sensasionnelle de la part du club d'échecs au tournoi inter-club national ! </p>
      </div>
    </article>

    <article class="card">
      <img src="https://images.pexels.com/photos/3184465/pexels-photo-3184465.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Image 3">
      <div class="card-content">
        <h2 class="card-title"><a href="article3.php">Tournoi Intra-Club</a></h2>
        <p class="card-text">Résultat surprenant au dernier tournoi organisés par le club où un joueur a créé la surprise !</p>
      </div>
    </article>

    <article class="card"> <!-- ajout d'un article dans le cadre du TP GIT -->
      <img src="../ressources/Capture_d_écran_2026-01-16_103733.png" alt="Image 4">
      <div class="card-content">
        <h2 class="card-title"><a href="article3.php">Test Modif (tp git)</a></h2>
        <p class="card-text">test tp git modif.</p>
      </div>
    </article>
  </div>
<?php 
include("../structure/footer.php");
?>