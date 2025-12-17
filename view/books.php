<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de libros</title>
    <link rel="stylesheet" href="../css/main.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Zalando+Sans+SemiExpanded:wght@200..900&display=swap" rel="stylesheet">
</head>
<body>

<div class="header-div">
    <h3>Lista libros</h3>
</div>

<div class="main-div">
    <a class="add-book" href="index.php?op=new">Añadir un nuevo libro</a>

    <div class="order-div">
        <form>
            <select name="orderby">
                <?php
                $columns = ['id' => 'ID', 'isbn' => 'ISBN', 'title' => 'Título', 'autor' => 'Autor', 'publisher' => 'Editorial', 'pages' => 'Páginas'];
                foreach ($columns as $key => $label):
                    $selected = ($orderby === $key) ? 'selected' : '';
                ?>
                    <option value="<?= $key ?>" <?= $selected ?>><?= $label ?></option>
                <?php endforeach; ?>
            </select>

            <select name="orderoption">
                <option value="ASC" <?= ($orderoption === 'ASC') ? 'selected' : '' ?>>ASC</option>
                <option value="DESC" <?= ($orderoption === 'DESC') ? 'selected' : '' ?>>DESC</option>
            </select>

            <input type="submit" value="Ordenar">
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <?php foreach (['ISBN','Título','Autor','Editorial','Páginas','Opciones'] as $th): ?>
                    <th><?= $th ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($books as $book): ?>
                <tr>
                    <td><?= htmlspecialchars($book->isbn) ?></td>
                    <td><?= htmlspecialchars($book->title) ?></td>
                    <td><?= htmlspecialchars($book->author) ?></td>
                    <td><?= htmlspecialchars($book->publisher) ?></td>
                    <td><?= htmlspecialchars($book->pages) ?></td>
                    <td>
                        <a href="index.php?op=edit&id=<?= $book->id ?>">Editar</a>
                        <a href="index.php?op=delete&id=<?= $book->id ?>" onclick="return confirm('Seguro que quieres eliminarlo?');">Eliminar</a>
                        <a href="index.php?op=show&id=<?= $book->id ?>">Ver</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="paginacion-div">
        <?php if ($page > 1): ?>
            <a href="index.php?op=list&page=1&orderby=<?= $orderby ?>">Primera página</a>
            <a href="index.php?op=list&page=<?= $page - 1 ?>&orderby=<?= $orderby ?>">&laquo; Anterior</a>
        <?php endif; ?>

        <span>| Página <?= $page ?> de <?= $totalPages ?> |</span>

        <?php if ($page < $totalPages): ?>
            <a href="index.php?op=list&page=<?= $page + 1 ?>&orderby=<?= $orderby ?>">Siguiente &raquo;</a>
            <a href="index.php?op=list&page=<?= $totalPages ?>&orderby=<?= $orderby ?>">Última página</a>
        <?php endif; ?>
    </div>

    <div class="generar-pdf">
        <a href="index.php?op=pdf&page=<?= $page ?>&orderby=<?= $orderby ?>">Generar PDF</a>
    </div>
</div>

</body>
</html>