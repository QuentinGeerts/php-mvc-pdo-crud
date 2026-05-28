<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Liste des boissons</h1>
    <span class="text-sm text-gray-500"><?= count($boissons) ?> résultat(s)</span>
</div>

<?php if (empty($boissons)): ?>
    <div class="text-center py-20 text-gray-400">
        <p class="text-5xl mb-4">🥤</p>
        <p class="text-lg">Aucune boisson enregistrée.</p>
        <a href="index.php?action=create"
           class="mt-4 inline-block bg-indigo-600 text-white px-5 py-2 rounded-lg hover:bg-indigo-700 transition text-sm font-medium">
            Ajouter la première boisson
        </a>
    </div>
<?php else: ?>
    <div class="overflow-x-auto rounded-xl shadow ring-1 ring-gray-200">
        <table class="min-w-full bg-white text-sm">
            <thead class="bg-indigo-50 text-indigo-700 uppercase text-xs tracking-wider">
                <tr>
                    <th class="px-5 py-3 text-left">#</th>
                    <th class="px-5 py-3 text-left">Nom</th>
                    <th class="px-5 py-3 text-right">Prix (€)</th>
                    <th class="px-5 py-3 text-right">Quantité</th>
                    <th class="px-5 py-3 text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach ($boissons as $b): ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-5 py-3 text-gray-400 font-mono"><?= $b['id'] ?></td>
                        <td class="px-5 py-3 font-medium"><?= htmlspecialchars($b['name']) ?></td>
                        <td class="px-5 py-3 text-right"><?= number_format((float)$b['price'], 2, ',', ' ') ?> €</td>
                        <td class="px-5 py-3 text-right">
                            <span class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold
                                <?= (int)$b['quantity'] > 10 ? 'bg-green-100 text-green-700' : 'bg-orange-100 text-orange-700' ?>">
                                <?= $b['quantity'] ?>
                            </span>
                        </td>
                        <td class="px-5 py-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <!-- Modifier -->
                                <a href="index.php?action=edit&id=<?= $b['id'] ?>"
                                   class="inline-flex items-center gap-1 text-indigo-600 hover:text-indigo-900 font-medium px-3 py-1 rounded-md hover:bg-indigo-50 transition">
                                    ✏️ Modifier
                                </a>
                                <!-- Supprimer -->
                                <form method="POST" action="index.php?action=delete"
                                      onsubmit="return confirm('Supprimer « <?= htmlspecialchars(addslashes($b['name'])) ?> » ?')">
                                    <input type="hidden" name="id" value="<?= $b['id'] ?>">
                                    <button type="submit"
                                            class="inline-flex items-center gap-1 text-red-500 hover:text-red-700 font-medium px-3 py-1 rounded-md hover:bg-red-50 transition">
                                        🗑️ Supprimer
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
