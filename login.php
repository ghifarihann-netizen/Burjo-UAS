<!DOCTYPE html>
<html>
<head>
    <title>Login - Aplikasi Burjo</title>
</head>
<body style="font-family: sans-serif; max-width: 400px; margin: 60px auto;">

    <h2>Login Aplikasi Burjo</h2>

    <?php if (session()->getFlashdata('error')) : ?>
        <p style="color: red;"><?= session()->getFlashdata('error') ?></p>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success')) : ?>
        <p style="color: green;"><?= session()->getFlashdata('success') ?></p>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')) : ?>
        <ul style="color: red;">
            <?php foreach (session()->getFlashdata('errors') as $err) : ?>
                <li><?= esc($err) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="<?= site_url('login') ?>" method="post">
        <?= csrf_field() ?>

        Username:<br>
        <input type="text" name="username" value="<?= old('username') ?>" required><br><br>

        Password:<br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Login</button>
    </form>

    <p style="color:#888; font-size: 12px;">
        Contoh akun (dari seeder): admin / admin123
    </p>

</body>
</html>
