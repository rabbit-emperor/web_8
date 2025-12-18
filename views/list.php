<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold">Список товарів</h1>
    
    <div>
        <span class="mr-2 font-semibold">Сортувати за:</span>
        <a href="index.php?sort=name" class="bg-gray-200 hover:bg-gray-300 px-3 py-1 rounded text-sm mr-2">Назвою</a>
        <a href="index.php?sort=price" class="bg-gray-200 hover:bg-gray-300 px-3 py-1 rounded text-sm mr-2">Ціною</a>
        <a href="index.php?sort=created_at" class="bg-gray-200 hover:bg-gray-300 px-3 py-1 rounded text-sm">Датою</a>
    </div>
</div>

<div class="overflow-x-auto bg-white rounded-lg shadow">
    <table class="min-w-full leading-normal">
        <thead>
            <tr>
                <th class="px-5 py-3 border-b-2 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase">Назва</th>
                <th class="px-5 py-3 border-b-2 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase">Категорія</th>
                <th class="px-5 py-3 border-b-2 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase">Ціна</th>
                <th class="px-5 py-3 border-b-2 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase">Email</th>
                <th class="px-5 py-3 border-b-2 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase">Дії</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $row): ?>
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                    <p class="text-gray-900 font-bold"><?= htmlspecialchars($row['name']) ?></p>
                    <p class="text-gray-400 text-xs"><?= $row['created_at'] ?></p>
                </td>
                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                    <span class="relative inline-block px-3 py-1 font-semibold text-green-900 leading-tight">
                        <span aria-hidden class="absolute inset-0 bg-green-200 opacity-50 rounded-full"></span>
                        <span class="relative"><?= htmlspecialchars($row['category']) ?></span>
                    </span>
                </td>
                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                    <?= htmlspecialchars($row['price']) ?> грн
                </td>
                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                    <?= htmlspecialchars($row['contact_email']) ?>
                </td>
                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm flex gap-2">
                    <a href="index.php?action=edit&id=<?= $row['id'] ?>" class="text-blue-600 hover:text-blue-900 font-bold">Ред.</a>
                    <form method="POST" action="index.php?action=delete" onsubmit="return confirm('Видалити?');">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <button type="submit" class="text-red-600 hover:text-red-900 font-bold">Вид.</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>