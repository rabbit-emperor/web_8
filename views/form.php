<div class="max-w-lg mx-auto bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-4 text-center"><?= isset($product['id']) ? 'Редагувати' : 'Додати' ?> товар</h2>

    <?php if (!empty($errors)): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <?= implode('<br>', $errors) ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <?php if (isset($product['id'])): ?>
            <input type="hidden" name="id" value="<?= $product['id'] ?>">
        <?php endif; ?>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Назва товару *</label>
            <input type="text" name="name" value="<?= htmlspecialchars($product['name'] ?? '') ?>" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Категорія</label>
            <select name="category" class="block appearance-none w-full bg-white border border-gray-400 hover:border-gray-500 px-4 py-2 pr-8 rounded shadow leading-tight focus:outline-none focus:shadow-outline">
                <?php 
                $cats = ['electronics' => 'Електроніка', 'clothing' => 'Одяг', 'home' => 'Дім'];
                $currentCat = $product['category'] ?? 'electronics';
                foreach($cats as $val => $label): ?>
                    <option value="<?= $val ?>" <?= $currentCat == $val ? 'selected' : '' ?>><?= $label ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Ціна *</label>
            <input type="text" name="price" value="<?= htmlspecialchars($product['price'] ?? '') ?>" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Email для зв'язку *</label>
            <input type="email" name="email" name="contact_email" value="<?= htmlspecialchars($product['contact_email'] ?? '') ?>" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700">
            <input type="hidden" name="contact_email_fix" value="1"> </div>

        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">Опис</label>
            <textarea name="description" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
        </div>

        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded w-full transition duration-300">
            Зберегти
        </button>
    </form>
</div>