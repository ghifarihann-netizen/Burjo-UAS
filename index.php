<!DOCTYPE html>
<html>
<head>
    <title>Data Menu Burjo</title>
</head>
<body style="font-family: sans-serif; margin: 30px;">

    <h2>Data Menu Burjo</h2>

    <p>
        Login sebagai: <b><?= esc(session()->get('nama')) ?></b> (<?= esc(session()->get('role')) ?>)
        | <a href="<?= site_url('logout') ?>">Logout</a>
    </p>

    <?php if (session()->getFlashdata('success')) : ?>
        <p style="color: green;"><?= session()->getFlashdata('success') ?></p>
    <?php endif; ?>

    <a href="<?= site_url('menu/create') ?>">+ Tambah Menu</a> |
    <a href="<?= site_url('laporan/pdf') ?>" target="_blank">Cetak PDF</a> |
    <a href="<?= site_url('cart') ?>">Lihat Keranjang</a>

    <br><br>

    <table border="1" cellpadding="6">
        <tr>
            <th>ID</th>
            <th>Nama Menu</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        <?php foreach ($menu as $d) : ?>
            <tr>
                <td><?= esc($d['id_menu']) ?></td>
                <td><?= esc($d['nama_menu']) ?></td>
                <td><?= esc($d['kategori']) ?></td>
                <td><?= number_format($d['harga'], 0, ',', '.') ?></td>
                <td><?= esc($d['stok']) ?></td>
                <td>
                    <a href="<?= site_url('menu/edit/' . $d['id_menu']) ?>">Edit</a> |
                    <a href="<?= site_url('menu/delete/' . $d['id_menu']) ?>"
                       onclick="return confirm('Hapus menu ini?')">Hapus</a> |

                    <form action="<?= site_url('cart/add/' . $d['id_menu']) ?>" method="post" style="display:inline;">
                        <?= csrf_field() ?>
                        <input type="number" name="qty" value="1" min="1" style="width:50px;">
                        <button type="submit">+ Cart</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

</body>
</html>
