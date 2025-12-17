<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title) ?></title>

    <link rel="stylesheet" href="../css/book-form.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Zalando+Sans+SemiExpanded:wght@200..900&display=swap" rel="stylesheet">
</head>
<body>

<?php if (!empty($errors)): ?>
    <ul class="errors">
        <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<div class="book-form">
    <h3>Añadir un libro</h3>

    <form method="post">
        <?php
        function e($value) {
            return htmlspecialchars($value ?? '');
        }

        $inputs = [
            'isbn'      => ['ISBN', $isbn],
            'title'     => ['Título', $title],
            'autor'     => ['Autor', $author],
            'publisher' => ['Editorial', $publisher],
            'pages'     => ['Páginas', $pages],
        ];

        foreach ($inputs as $name => [$label, $value]):
        ?>
            <label for="<?= $name ?>"><?= $label ?>:</label><br>
            <input type="text" name="<?= $name ?>" value="<?= e($value) ?>">
            <br>
        <?php endforeach; ?>

        <input type="hidden" name="form-submitted" value="1">

        <input type="submit" value="Guardar">
        <button type="button" onclick="location.href='index.php'">Cancelar</button>
    </form>
</div>

</body>
</html>
