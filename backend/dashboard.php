<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/includes/auth.php';

require_login();

$user = current_user();

$pageTitle = 'Dashboard';
require __DIR__ . '/partials/head.php';
?>

<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <header class="border-b border-slate-800 bg-slate-900/50 backdrop-blur">
        <div class="mx-auto flex max-w-4xl items-center justify-between px-4 py-4">
            <span class="text-lg font-semibold text-white">BLUINQ</span>
            <div class="flex items-center gap-4">
                <span class="text-sm text-slate-400"><?= htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8') ?></span>
                <a href="<?= htmlspecialchars(url_path('logout'), ENT_QUOTES, 'UTF-8') ?>" class="rounded-lg border border-slate-600 px-3 py-1.5 text-sm text-slate-200 transition hover:border-slate-500 hover:bg-slate-800">Logout</a>
            </div>
        </div>
    </header>
    <main class="mx-auto max-w-4xl px-4 py-10">
        <h1 class="text-2xl font-semibold text-white">Welcome</h1>
        <p class="mt-2 text-slate-400">You are signed in. You can extend the app from here.</p>
    </main>
</body>
</html>
