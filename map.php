<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Astreille Project - Carte</title>
    <link rel="stylesheet" href="styles/map.css">
</head>

<body>
    <section class="sectionRuche">
        <div class="menuOuvrant"></div>

        <div class="logo">
            <a href="index.html">
                <img src="assets/img/logo.svg" alt="logo retour acceuil">
            </a>
        </div>

        <hr>

        <h1>Mes ruches</h1>
        <h3>Vue d'ensemble des ruches</h3>

        <section class="sectionCarte">
            <div class="carte" data-temperature="chaud" data-miel="25">
                <div class="temperature"></div>
                <div class="miel"></div>
            </div>

            <div class="carte" data-temperature="froid" data-miel="50">
                <div class="temperature"></div>
                <div class="miel"></div>
            </div>

            <div class="carte" data-temperature="initial" data-miel="75">
                <div class="temperature"></div>
                <div class="miel"></div>
            </div>

            <div class="carte" data-temperature="chaud" data-miel="100">
                <div class="temperature"></div>
                <div class="miel"></div>
            </div>

            <div class="carte" data-temperature="chaud" data-miel="0">
                <div class="temperature"></div>
                <div class="miel"></div>
            </div>

            <div class="carte" data-temperature="chaud" data-miel="25">
                <div class="temperature"></div>
                <div class="miel"></div>
            </div>

            <div class="carte" data-temperature="chaud" data-miel="25">
                <div class="temperature"></div>
                <div class="miel"></div>
            </div>
        </section>

        <label class="button" for="">
            <div class="editIcone">
                <img src="assets/img/editIcone.svg" alt="icone modifier">
            </div>
            <button type="button">Modifier une ruche</button>
        </label>

    </section>

    <section id="map" class="map">

    </section>

    <script src="js/map.js"></script>
</body>

</html>