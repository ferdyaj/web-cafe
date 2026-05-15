<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Kopi Senja</title>
    <link rel="stylesheet" href="/css/style.css">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>☕</text></svg>">
</head>
<body>
<div class="login-page">
    <div class="login-card" style="text-align:center;">
        <div class="login-brand">KOLEKTIV</div>
        <h1>Portal Kasir</h1>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger" style="text-align:left;">✕ <?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success" style="text-align:left;">✓ <?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <form action="/login" method="POST" style="text-align:left;">
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn btn-primary">Masuk →</button>
        </form>
    </div>
</div>
</body>
</html>
