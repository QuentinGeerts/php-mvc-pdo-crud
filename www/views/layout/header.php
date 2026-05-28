<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Boissons — CRUD MVC PHP/PDO</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen font-sans text-gray-800">

<!-- Barre de navigation -->
<nav class="bg-indigo-700 text-white shadow-md">
    <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between">
        <a href="index.php?action=index"
           class="text-lg font-bold tracking-wide flex items-center gap-2">
            🥤 Gestion des Boissons
        </a>
        <a href="index.php?action=create"
           class="bg-white text-indigo-700 text-sm font-semibold px-4 py-1.5 rounded-full hover:bg-indigo-50 transition">
            + Ajouter
        </a>
    </div>
</nav>

<!-- Message flash -->
<?php if (!empty($_GET['flash'])): ?>
    <?php $type = ($_GET['flash_type'] ?? 'success') === 'success'; ?>
    <div class="max-w-5xl mx-auto mt-4 px-4">
        <div class="flex items-center gap-3 px-4 py-3 rounded-lg border text-sm font-medium
            <?= $type ? 'bg-green-50 border-green-300 text-green-800' : 'bg-red-50 border-red-300 text-red-700' ?>">
            <span><?= $type ? '✅' : '❌' ?></span>
            <span><?= htmlspecialchars($_GET['flash']) ?></span>
        </div>
    </div>
<?php endif; ?>

<main class="max-w-5xl mx-auto px-4 py-8">
