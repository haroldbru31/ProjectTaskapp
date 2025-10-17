<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $this->renderSection('title') ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f9f9f9;
            margin: 0;
            padding: 0;
        }

        header {
            background: #f5f5f5;
            border-bottom: 1px solid #ccc;
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        nav a {
            margin-right: 15px;
            text-decoration: none;
            color: #333;
            font-weight: 500;
        }

        nav a:hover {
            color: #007bff;
        }

        .logout-link {
            color: red;
            font-weight: bold;
        }

        main {
            padding: 20px;
            max-width: 800px;
            margin: auto;
        }

        .flash {
            margin: 15px auto;
            padding: 10px 15px;
            border-radius: 5px;
            max-width: 800px;
        }

        .flash.info {
            background: #d1e7dd;
            color: #0f5132;
            border: 1px solid #badbcc;
        }

        .flash.warning {
            background: #fff3cd;
            color: #664d03;
            border: 1px solid #ffecb5;
        }

        .flash.notice {
            background: #cfe2ff;
            color: #084298;
            border: 1px solid #b6d4fe;
        }

        footer {
            text-align: center;
            color: #777;
            padding: 15px;
            font-size: 14px;
            border-top: 1px solid #eee;
            margin-top: 30px;
        }
    </style>
</head>
<body>

    <header style="margin-bottom:20px; padding:10px; background:#f5f5f5; border-bottom:1px solid #ccc;">
        <nav style="display:flex; justify-content:space-between; align-items:center;">
            <div style="display:flex; gap:12px;">
                <a href="<?= site_url('/') ?>">Home</a>
                <a href="<?= site_url('tasks') ?>">Tasks</a>
            </div>
            <div>
                <?php if (session()->get('user_id')): ?>
                    Welcome, <?= esc(session()->get('user_name')) ?>! 
                    <a href="<?= site_url('logout') ?>" style="color:red; margin-left:8px;">Logout</a>
                <?php else: ?>
                    <a href="<?= site_url('login/new') ?>">Login</a> |
                    <a href="<?= site_url('signup/new') ?>">Sign Up</a>
                <?php endif; ?>
            </div>
        </nav>
    </header>

    <?php if (session()->getFlashdata('info')): ?>
        <div class="flash info"><?= session()->getFlashdata('info') ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('warning')): ?>
        <div class="flash warning"><?= session()->getFlashdata('warning') ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('notice')): ?>
        <div class="flash notice"><?= session()->getFlashdata('notice') ?></div>
    <?php endif; ?>

    <main>
        <?= $this->renderSection('content') ?>
    </main>

</body>
</html>

