<?php

include '../../Controllers/BookController.php';
require_once __DIR__ . '/../../Models/Book.php';

$error = "";
$bookController = new BookController();
$categories = $bookController->getAllCategories();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (
        isset($_POST["title"], $_POST["author"], $_POST["publication_date"], $_POST["language"], $_POST["number_of_copies"], $_POST["category_id"])
    ) {
        if (
            !empty($_POST["title"]) &&
            !empty($_POST["author"]) &&
            !empty($_POST["publication_date"]) &&
            !empty($_POST["language"]) &&
            $_POST["number_of_copies"] !== "" &&
            !empty($_POST["category_id"])
        ) {
            $book = new Book(
                null,
                $_POST['title'],
                $_POST['author'],
                $_POST['publication_date'],
                $_POST['language'],
                isset($_POST['status']) ? 1 : 0,
                (int) $_POST['number_of_copies'],
                (int) $_POST['category_id']
            );

            $bookController->addBook($book);
            header('Location: bookList.php');
            exit;
        } else {
            $error = "Tous les champs obligatoires sont requis.";
        }
    } else {
        $error = "Informations manquantes.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Ajouter un livre</title>

    <link rel="stylesheet" type="text/css" href="/book_crud_php-main/Views/assets/vendor/font-awesome/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="/book_crud_php-main/Views/assets/vendor/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" type="text/css" href="/book_crud_php-main/Views/assets/css/style.css">
</head>
<body>

<div class="container mt-5">
    <div class="card p-4">
        <h3>Ajouter un livre</h3>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label>Titre</label>
                <input type="text" name="title" class="form-control">
            </div>

            <div class="mb-3">
                <label>Auteur</label>
                <input type="text" name="author" class="form-control">
            </div>

            <div class="mb-3">
                <label>Date de publication</label>
                <input type="date" name="publication_date" class="form-control">
            </div>

            <div class="mb-3">
                <label>Langue</label>
                <input type="text" name="language" class="form-control">
            </div>

            <div class="mb-3">
                <label>Nombre de copies</label>
                <input type="number" name="number_of_copies" class="form-control">
            </div>

            <div class="mb-3">
                <label>Catégorie</label>
                <select name="category_id" class="form-control">
                    <option value="">Choisir une catégorie</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= $category['id'] ?>">
                            <?= htmlspecialchars($category['title']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-check mb-3">
                <input type="checkbox" name="status" class="form-check-input" id="status" checked>
                <label for="status" class="form-check-label">Disponible</label>
            </div>

            <button type="submit" class="btn btn-primary">Ajouter</button>
            <a href="bookList.php" class="btn btn-secondary">Retour</a>
        </form>
    </div>
</div>

<script src="/book_crud_php-main/Views/assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="/book_crud_php-main/Views/assets/js/functions.js"></script>
</body>
</html>