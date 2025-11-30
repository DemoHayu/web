<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk ke Groomin</title>
    <link rel="stylesheet" href="<?= base_url('css/admin.css') ?>">
    <script>window.BASE_URL='<?= base_url() ?>';</script>
</head>
<body class="auth-body">
    <div class="auth-card">
        <div class="auth-header">Masuk ke Groomin</div>
        <div class="auth-content">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="flash flash-success"><?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="flash flash-error"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>

            <form action="<?= base_url('login/authenticate') ?>" method="post">
                <?= csrf_field() ?>
                <div class="auth-field">
                    <label for="username_email">Username atau Email</label>
                    <input type="text" name="username_email" id="username_email" value="<?= old('username_email') ?>" required>
                </div>
                <div class="auth-field">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" required>
                </div>
                <div class="auth-actions">
                    <a class="auth-link" href="<?= base_url('register') ?>">Daftar</a>
                    <button class="btn" type="submit">Login</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
