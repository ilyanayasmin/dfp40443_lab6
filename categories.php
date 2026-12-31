<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

$rows = $pdo->query(
    'SELECT c.id, c.name, COUNT(e.id) AS total_equipment
     FROM categories c
     LEFT JOIN equipment e ON e.category_id = c.id
     GROUP BY c.id, c.name
     ORDER BY c.name'
)->fetchAll();

$title = 'Senarai Kategori';
require __DIR__ . '/header.php';
?>

<a href="category_form.php" class="btn btn-primary mb-3">
    Tambah Kategori
</a>

<table class="table">
    <tr>
        <th>Nama Kategori</th>
        <th>Jumlah Peralatan</th>
        <th>Tindakan</th>
    </tr>

    <?php foreach ($rows as $row): ?>
    <tr>
        <td><?= escape($row['name']) ?></td>
        <td><?= $row['total_equipment'] ?></td>
        <td>
            <a href="category_form.php?id=<?= $row['id'] ?>">Edit</a>

            <form method="post" action="category_delete.php"
                  onsubmit="return confirm('Padam kategori ini?')"
                  style="display:inline">
                <button name="id" value="<?= $row['id'] ?>"
                        class="btn btn-link">Padam</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<?php require __DIR__ . '/footer.php'; ?>
