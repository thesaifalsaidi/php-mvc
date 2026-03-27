<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'PHP MVC') ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <?php if (!empty($assets['css'])): ?>
        <?php foreach ($assets['css'] as $css): ?>
            <link rel="stylesheet" href="<?= htmlspecialchars($css) ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body class="bg-gray-100 min-h-screen">
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="/" class="text-xl font-bold text-gray-900">PHP MVC</a>
                </div>
                <div class="flex items-center space-x-4">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <span class="text-gray-700"><?= htmlspecialchars($_SESSION['user']['name'] ?? 'User') ?></span>
                        <a href="/dashboard" class="text-gray-600 hover:text-gray-900">Dashboard</a>
                        <form action="/logout" method="POST" class="inline">
                            <button type="submit" class="text-gray-600 hover:text-gray-900">Logout</button>
                        </form>
                    <?php else: ?>
                        <a href="/login" class="text-gray-600 hover:text-gray-900">Login</a>
                        <a href="/register" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <?= \App\Helpers\Alert::render() ?>
        <?= $content ?? '' ?>
    </main>

    <footer class="bg-white border-t mt-auto">
        <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8 text-center text-gray-500">
            &copy; <?= date('Y') ?> PHP MVC Framework
        </div>
    </footer>

    <?php if (!empty($assets['js'])): ?>
        <?php foreach ($assets['js'] as $js): ?>
            <script src="<?= htmlspecialchars($js) ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
