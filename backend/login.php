<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

if (current_user() !== null) {
    header('Location: ' . url_path('dashboard'));
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Please enter both username and password.';
    } else {
        try {
            $stmt = db()->prepare('SELECT id, username, password_hash FROM users WHERE username = :u LIMIT 1');
            $stmt->execute(['u' => $username]);
            $row = $stmt->fetch();

            if ($row && password_verify($password, $row['password_hash'])) {
                login_user((int) $row['id'], (string) $row['username']);
                header('Location: ' . url_path('dashboard'));
                exit;
            }

            $error = 'Invalid username or password.';
        } catch (PDOException $e) {
            $error = 'Could not connect to the database. Ensure the schema is imported and MySQL is running.';
        }
    }
}

$pageTitle = 'Login';
require __DIR__ . '/partials/head.php';
?>

<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_80%_50%_at_50%_-20%,rgba(59,130,246,0.25),transparent)]"></div>
    <div class="relative flex min-h-screen items-center justify-center px-4 py-12">
        <div class="w-full max-w-md">
            <div class="mb-8 text-center">
                <h1 class="text-2xl font-semibold tracking-tight text-white">BLUINQ</h1>
                <p class="mt-1 text-sm text-slate-400">Sign in to continue</p>
            </div>

            <div class="rounded-2xl border border-slate-800/80 bg-slate-900/60 p-8 shadow-xl shadow-black/40 backdrop-blur">
                <?php if ($error !== ''): ?>
                    <div class="mb-6 rounded-lg border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-200" role="alert">
                        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <form method="post" action="" class="space-y-5">
                    <div>
                        <label for="username" class="mb-2 block text-sm font-medium text-slate-300">Username</label>
                        <input type="text" name="username" id="username" autocomplete="username" required
                            class="w-full rounded-lg border border-slate-700 bg-slate-950/80 px-4 py-2.5 text-slate-100 placeholder:text-slate-500 outline-none ring-blue-500/0 transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30"
                            placeholder="e.g. admin"
                            value="<?= htmlspecialchars((string) ($_POST['username'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div>
                        <label for="password" class="mb-2 block text-sm font-medium text-slate-300">Password</label>
                        <input type="password" name="password" id="password" autocomplete="current-password" required
                            class="w-full rounded-lg border border-slate-700 bg-slate-950/80 px-4 py-2.5 text-slate-100 placeholder:text-slate-500 outline-none ring-blue-500/0 transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30"
                            placeholder="••••••••">
                    </div>
                    <button type="submit"
                        class="w-full rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/25 transition hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2 focus:ring-offset-slate-900">
                        Sign in
                    </button>
                </form>
            </div>

            <p class="mt-6 text-center text-xs text-slate-500">
                Default credentials (after import): <span class="text-slate-400">admin</span> / <span class="text-slate-400">admin123</span>
            </p>
        </div>
    </div>
</body>
</html>
