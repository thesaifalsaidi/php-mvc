<?php ob_start(); ?>

<div class="bg-white rounded-lg shadow p-6">
    <h1 class="text-2xl font-bold mb-6">Dashboard</h1>
    
    <div class="grid md:grid-cols-3 gap-6">
        <div class="bg-blue-50 p-4 rounded-lg">
            <h3 class="font-semibold text-blue-800">Welcome</h3>
            <p class="text-blue-600 text-2xl mt-2"><?= htmlspecialchars($user['name'] ?? 'User') ?></p>
        </div>
        
        <div class="bg-green-50 p-4 rounded-lg">
            <h3 class="font-semibold text-green-800">Role</h3>
            <p class="text-green-600 text-2xl mt-2"><?= htmlspecialchars(ucfirst($user['role'] ?? 'User')) ?></p>
        </div>
        
        <div class="bg-purple-50 p-4 rounded-lg">
            <h3 class="font-semibold text-purple-800">Email</h3>
            <p class="text-purple-600 mt-2"><?= htmlspecialchars($user['email'] ?? '') ?></p>
        </div>
    </div>
    
    <div class="mt-8">
        <h2 class="text-lg font-semibold mb-4">Quick Actions</h2>
        <div class="flex space-x-4">
            <a href="/" class="bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded">Home</a>
        </div>
    </div>
</div>

<?php $content = ob_get_clean(); ?>
<?php require __DIR__ . '/../layouts/main.php'; ?>
