<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="<?= base_url('style.css'); ?>">
</head>
<body>

<div id="login-wrapper">
    <h1>Sign In</h1>

    <?php if(session()->getFlashdata('flash_msg')): ?>
        <div class="alert">
            <?= session()->getFlashdata('flash_msg') ?>
        </div>
    <?php endif; ?>

    <form method="post">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>

        <label>Password</label>
        <input type="password" name="password" class="form-control" required>

        <button type="submit" class="btn">Login</button>
    </form>
</div>

</body>
</html>