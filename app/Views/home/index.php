<?php ob_start(); ?>

<div class="text-center py-20">
    <h1 class="text-4xl font-bold text-gray-900 mb-4">Welcome to PHP MVC</h1>
    <p class="text-xl text-gray-600 mb-8">A lightweight, modern PHP MVC framework</p>
    
    <div class="space-x-4">
        <?php if (!isset($_SESSION['user_id'])): ?>
            <a href="/register" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 inline-block">
                Get Started
            </a>
            <a href="/login" class="bg-gray-200 text-gray-800 px-6 py-3 rounded-lg hover:bg-gray-300 inline-block">
                Login
            </a>
        <?php else: ?>
            <a href="/dashboard" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 inline-block">
                Go to Dashboard
            </a>
        <?php endif; ?>
    </div>
</div>

<div class="grid md:grid-cols-3 gap-8 mt-16">
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-semibold mb-2">🚀 Fast & Lightweight</h3>
        <p class="text-gray-600">Built for performance with minimal dependencies.</p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-semibold mb-2">🔒 Secure by Default</h3>
        <p class="text-gray-600">Built-in authentication, CSRF protection, and input validation.</p>
    </div>
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-semibold mb-2">📦 MVC Architecture</h3>
        <p class="text-gray-600">Clean separation of concerns for maintainable code.</p>
    </div>
</div>

<?php $content = ob_get_clean(); ?>
<?php require __DIR__ . '/../layouts/main.php'; ?>
