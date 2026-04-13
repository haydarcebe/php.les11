<!DOCTYPE html>
<html>
<body>

<h2>Formulier</h2>

<form method="POST">
    Naam: <input type="text" name="naam" required><br><br>
    Aantal: <input type="number" name="aantal"><br><br>
    <input type="submit" value="Verzenden">
</form>

<h3>Resultaat:</h3>

<?php
if(isset($_POST['naam']) && isset($_POST['aantal'])) {
    
    $naam = htmlspecialchars($_POST['naam']);
    $aantal = htmlspecialchars($_POST['aantal']);

    echo "<p>Naam: $naam</p>";
    echo "<p>Aantal: $aantal</p>";
}
?>

</body>
</html>