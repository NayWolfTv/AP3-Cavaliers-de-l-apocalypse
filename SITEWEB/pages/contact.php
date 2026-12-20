<?php
include("../structure/header.php");
?>
<link rel="stylesheet" href="style.css">
<body>
    <section id="contact-section">
        <div class="section-inner">
            <header>
                <h1>Contactez-Nous</h1>
                <p class="subtitle">Pour nous contacter il vous suffit de remplir ce formulaire !</p>
            </header>

            <form id="contact-form" action="#" method="post">
                <label for="name">Nom :</label>
                <input type="text" id="name" name="name" required>

                <label for="email">Email :</label>
                <input type="email" id="email" name="email" required>

                <label for="message">Message :</label>
                <textarea id="message" name="message" rows="5" required></textarea>

                <button type="submit">Envoyer</button>
            </form>
        </div>
    </section>
</body>
<?php 
include("../structure/footer.php");
?>