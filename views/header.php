<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Lab 8</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
    <nav class="bg-blue-600 p-4 text-white">
        <div class="container mx-auto flex justify-between">
            <a href="index.php" class="font-bold text-xl">My Shop</a>
            <div>
                <a href="index.php" class="mr-4 hover:underline">Список</a>
                <a href="index.php?action=create" class="bg-white text-blue-600 px-3 py-1 rounded font-bold hover:bg-gray-200">Додати +</a>
            </div>
        </div>
    </nav>
    <main class="container mx-auto p-4 flex-grow">