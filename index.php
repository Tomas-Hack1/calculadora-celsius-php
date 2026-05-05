<?php
$resultado = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $celsius = $_POST['celsius'];
    if (is_numeric($celsius)) {
        $resultado = ($celsius * 9 / 5) + 32;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Conversor PHP</title>
</head>
<body>
    <h2>Conversor de Celsius a Fahrenheit</h2>
    
    <form method="post" action="">
        <input type="number" name="celsius" step="0.01" placeholder="Grados Celsius" required>
        <button type="submit">Convertir</button>
    </form>

    <?php if ($resultado !== null): ?>
        <p>Resultado: <?php echo $resultado; ?> °F</p>
    <?php endif; ?>
</body>
</html>