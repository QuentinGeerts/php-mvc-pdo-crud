<?php
$errors = $errors ?? [];
// Si on revient après erreur, on utilise $old ; sinon les valeurs de $boisson
$val = fn(string $key) => htmlspecialchars($old[$key] ?? $boisson[$key] ?? '');
?>

<div class="mb-6">
    <a href="index.php?action=index" class="text-sm text-indigo-600 hover:underline">← Retour à la liste</a>
    <h1 class="text-2xl font-bold text-gray-900 mt-2">Modifier une boisson</h1>
    <p class="text-sm text-gray-500">ID&nbsp;: <span class="font-mono"><?= $boisson['id'] ?></span></p>
</div>

<div class="bg-white rounded-xl shadow ring-1 ring-gray-200 p-8 max-w-lg">
    <form method="POST" action="index.php?action=update" novalidate>
        <input type="hidden" name="id" value="<?= $boisson['id'] ?>">

        <!-- Nom -->
        <div class="mb-5">
            <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">
                Nom <span class="text-red-500">*</span>
            </label>
            <input type="text" id="name" name="name"
                   value="<?= $val('name') ?>"
                   placeholder="Ex : Coca-Cola 33cl"
                   class="w-full border rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2
                       <?= isset($errors['name']) ? 'border-red-400 focus:ring-red-300' : 'border-gray-300 focus:ring-indigo-300' ?>">
            <?php if (isset($errors['name'])): ?>
                <p class="text-red-500 text-xs mt-1"><?= $errors['name'] ?></p>
            <?php endif; ?>
        </div>

        <!-- Prix -->
        <div class="mb-5">
            <label for="price" class="block text-sm font-semibold text-gray-700 mb-1">
                Prix (€) <span class="text-red-500">*</span>
            </label>
            <input type="number" id="price" name="price" step="0.01" min="0"
                   value="<?= $val('price') ?>"
                   placeholder="0.00"
                   class="w-full border rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2
                       <?= isset($errors['price']) ? 'border-red-400 focus:ring-red-300' : 'border-gray-300 focus:ring-indigo-300' ?>">
            <?php if (isset($errors['price'])): ?>
                <p class="text-red-500 text-xs mt-1"><?= $errors['price'] ?></p>
            <?php endif; ?>
        </div>

        <!-- Quantité -->
        <div class="mb-7">
            <label for="quantity" class="block text-sm font-semibold text-gray-700 mb-1">
                Quantité <span class="text-red-500">*</span>
            </label>
            <input type="number" id="quantity" name="quantity" min="0"
                   value="<?= $val('quantity') ?>"
                   placeholder="0"
                   class="w-full border rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2
                       <?= isset($errors['quantity']) ? 'border-red-400 focus:ring-red-300' : 'border-gray-300 focus:ring-indigo-300' ?>">
            <?php if (isset($errors['quantity'])): ?>
                <p class="text-red-500 text-xs mt-1"><?= $errors['quantity'] ?></p>
            <?php endif; ?>
        </div>

        <!-- Boutons -->
        <div class="flex gap-3">
            <button type="submit"
                    class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 rounded-lg transition text-sm">
                Mettre à jour
            </button>
            <a href="index.php?action=index"
               class="flex-1 text-center border border-gray-300 text-gray-600 hover:bg-gray-50 font-semibold py-2 rounded-lg transition text-sm">
                Annuler
            </a>
        </div>

    </form>
</div>
