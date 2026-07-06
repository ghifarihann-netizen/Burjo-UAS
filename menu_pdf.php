<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Helvetica, sans-serif; font-size: 12px; }
        h2 { text-align: center; margin-bottom: 4px; }
        p.subtitle { text-align: center; margin-top: 0; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #333; padding: 6px 8px; }
        th { background-color: #eee; text-align: left; }
        .text-right { text-align: right; }
    </style>
</head>
<body>

    <h2>Laporan Data Menu Burjo</h2>
    <p class="subtitle">Dicetak pada: <?= date('d-m-Y H:i') ?></p>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Menu</th>
            <th>Kategori</th>
            <th class="text-right">Harga</th>
            <th class="text-right">Stok</th>
        </tr>

        <?php $no = 1; ?>
        <?php foreach ($menu as $d) : ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= esc($d['nama_menu']) ?></td>
                <td><?= esc($d['kategori']) ?></td>
                <td class="text-right">Rp <?= number_format($d['harga'], 0, ',', '.') ?></td>
                <td class="text-right"><?= esc($d['stok']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

</body>
</html>
