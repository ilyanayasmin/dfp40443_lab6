<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

$id = (int) filter_input(INPUT_GET, 'id');
$name = '';
$error = '';

if ($id > 0) {
    $query = $pdo->prepare('SELECT * FROM categories WHERE id = ?');
    $query->execute([$id]);
    $category = $query->fetch();

    if (!$category) {
        redirectTo('categories.php');
    }

    $name = $category['name'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) filter_input(INPUT_POST, 'name'));

    if ($name === '') {
        $error = 'Sila masukkan nama kategori.';
    } else {
        $sql = $id > 0
            ? 'UPDATE categories SET name = ? WHERE id = ?'
            : 'INSERT INTO categories (name) VALUES (?)';

        try {
            $values = $id > 0 ? [$name, $id] : [$name];
            $pdo->prepare($sql)->execute($values);
            redirectTo('categories.php');
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            $error = 'Kategori tidak dapat disimpan.';
        }
    }
}

$title = $id > 0 ? 'Kemas Kini Kategori' : 'Tambah Kategori';
require __DIR__ . '/header.php';
?>

<?php if ($error !== ''): ?>
<p class="alert alert-danger"><?= escape($error) ?></p>
<?php endif; ?>

<form method="post" class="col-md-6">
    <label class="form-label" for="name">Nama Kategori</label>

    <input class="form-control mb-3"
           id="name"
           name="name"
           value="<?= escape($name) ?>">

    <button class="btn btn-primary">Simpan</button>
    <a href="categories.php" class="btn btn-secondary">Kembali</a>
</form>

<?php require __DIR__ . '/footer.php'; ?>
