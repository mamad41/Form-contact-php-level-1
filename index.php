
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Introduction aux formulaires en PHP</title>
    <link rel="stylesheet" href="form.css">
</head>

<body>
<form action="form.php" method="post">

    <label for="name"> Nom:
        <input type="text" id="name" name="name" placeholder="mi">
    </label>                                                                                                                                                                 <label for="email"> email:
        <input type="text" id="email" name="email" placeholder="mamad@email.com">
    </label>                                                                                                                                                           <label for="message"> votre message:
        <input type="text" id="message" name="message" placeholder="Votre texte">
    </label>
    <button type="submit">Envoyer</button>
</form>

<p>
    <?php
    if (isset($_SESSION["success"])) {
        echo $_SESSION["success"];
        unset($_SESSION["success"]); // On vide la case mémoire
    }
    ?>
</p>
</body>

</html>