<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($book->title) ?></title>
    <link rel="stylesheet" href="../css/book-view.css">
</head>
<body>

<header class="header-div">
    <h3>Lista de libros</h3>
</header>

<main class="main-div">
    <h1><?= htmlspecialchars($book->title) ?></h1>

    <?php
    $fields = [
        'ISBN'       => $book->isbn,
        'Título'     => $book->title,
        'Autor'      => $book->author,
        'Editorial'  => $book->publisher,
        'Páginas'    => $book->pages
    ];

    foreach ($fields as $label => $value): ?>
        <div class="book-field">
            <span class="label"><?= $label ?>:</span>
            <?= htmlspecialchars($value) ?>
        </div>
    <?php endforeach; ?>

    <a href="index.php" class="back-button">Volver a la página principal</a>
</main>

</body>
</html>