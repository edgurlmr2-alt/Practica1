<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel = "stylesheet" href = stylo.css>
</head>
<body>
    <p> Lista de Productos </p>
    <?php
        $productos = ["Cuaderno", "Libro", "Lapiz", "Borrador"];

    ?>

    <ul>
        <?php foreach ($productos as $productos) : ?>
        <li> <?php echo $productos; ?> </li>
        <?php endforeach; ?>

    </ul>

</body>
</html>