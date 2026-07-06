<!DOCTYPE html>
<html>
<head>
    <title>Edit Menu Burjo</title>
</head>
<body style="font-family: sans-serif; margin: 30px;">

    <h2>Edit Menu Burjo</h2>

    <?php if (session()->getFlashdata('errors')) : ?>
        <ul style="color: red;">
            <?php foreach (session()->getFlashdata('errors') as $err) : ?>
                <li><?= esc($err) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="<?= site_url('menu/update/' . $d['id_menu']) ?>" method="post">
        <?= csrf_field() ?>

        Nama Menu:<br>
        <input type="text" name="nama_menu" value="<?= esc($d['nama_menu']) ?>" required><br><br>

        Kategori:<br>
        <select name="kategori">
            <option value="Makanan" <?= $d['kategori'] === 'Makanan' ? 'selected' : '' ?>>Makanan</option>
            <option value="Minuman" <?= $d['kategori'] === 'Minuman' ? 'selected' : '' ?>>Minuman</option>
        </select><br><br>

        Harga:<br>
        <input type="number" name="harga" value="<?= esc($d['harga']) ?>" required><br><br>

        Stok:<br>
        <input type="number" name="stok" value="<?= esc($d['stok']) ?>" required><br><br>

        <button type="submit">Update</button>
    </form>

    <br>
    <a href="<?= site_url('menu') ?>">Kembali ke Daftar Menu</a>

</body>
</html>
