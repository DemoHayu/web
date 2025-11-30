<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrasi Akun Groomin</title>
    <link rel="stylesheet" href="<?= base_url('css/admin.css') ?>">
    <script>window.BASE_URL='<?= base_url() ?>';</script>
</head>
<body class="auth-body">
    <div class="auth-card">
        <div class="auth-header">Daftar Akun Groomin</div>
        <div class="auth-content">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="flash flash-success"><?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('errors')): ?>
                <div class="flash flash-error">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <div><?= esc($error) ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('register/save') ?>" method="post">
                <?= csrf_field() ?>
                <div class="auth-field">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" value="<?= old('username') ?>" required>
                </div>
                <div class="auth-field">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" value="<?= old('email') ?>" required>
                </div>
                <div class="auth-field">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" required>
                </div>
                <div class="auth-field">
                    <label for="pass_confirm">Konfirmasi Password</label>
                    <input type="password" name="pass_confirm" id="pass_confirm" required>
                </div>
                <div class="auth-actions">
                    <a class="auth-link" href="<?= base_url('login') ?>">Sudah punya akun?</a>
                    <button class="btn" type="submit">Daftar</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
