<?php
include '../../Controllers/BookController.php';
require_once __DIR__ . '/../../Models/Book.php';

$error = "";
$bookController = new BookController();
$categories = $bookController->getAllCategories();

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID manquant.");
}

$id = $_GET['id'];
$currentBook = $bookController->showBook($id);

if (!$currentBook) {
    die("Livre introuvable.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (
        isset($_POST['title'], $_POST['author'], $_POST['publication_date'], $_POST['language'], $_POST['number_of_copies'], $_POST['category_id'])
    ) {
        if (
            !empty($_POST['title']) &&
            !empty($_POST['author']) &&
            !empty($_POST['publication_date']) &&
            !empty($_POST['language']) &&
            $_POST['number_of_copies'] !== '' &&
            !empty($_POST['category_id'])
        ) {
            $book = new Book(
                $id,
                $_POST['title'],
                $_POST['author'],
                $_POST['publication_date'],
                $_POST['language'],
                isset($_POST['status']) ? 1 : 0,
                (int) $_POST['number_of_copies'],
                (int) $_POST['category_id']
            );

            $bookController->updateBook($book, $id);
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
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modifier un livre</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" type="text/css" href="/book_crud_php-main/Views/assets/vendor/bootstrap/dist/css/bootstrap.min.css">

    <!-- Icons -->
    <link rel="stylesheet" type="text/css" href="/book_crud_php-main/Views/assets/vendor/font-awesome/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="/book_crud_php-main/Views/assets/vendor/bootstrap-icons/bootstrap-icons.css">

    <!-- Theme CSS -->
    <link rel="stylesheet" type="text/css" href="/book_crud_php-main/Views/assets/css/style.css">
</head>
<body>

<div class="container py-5">
    <div class="card shadow border-0 rounded-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">Modifier un livre</h2>
                <a href="bookList.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Retour
                </a>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Titre</label>
                    <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($currentBook['title']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Auteur</label>
                    <input type="text" name="author" class="form-control" value="<?= htmlspecialchars($currentBook['author']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Date de publication</label>
                    <input type="date" name="publication_date" class="form-control" value="<?= htmlspecialchars($currentBook['publication_date']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Langue</label>
                    <input type="text" name="language" class="form-control" value="<?= htmlspecialchars($currentBook['language']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nombre de copies</label>
                    <input type="number" name="number_of_copies" class="form-control" value="<?= htmlspecialchars($currentBook['number_of_copies']) ?>" min="0" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Catégorie</label>
                    <select name="category_id" class="form-select" required>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category['id'] ?>" <?= ($category['id'] == $currentBook['category_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($category['title']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-check mb-4">
                    <input type="checkbox" name="status" class="form-check-input" id="status" <?= $currentBook['status'] ? 'checked' : '' ?>>
                    <label for="status" class="form-check-label">Disponible</label>
                </div>

                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save me-2"></i>Modifier
                </button>
                <a href="bookList.php" class="btn btn-secondary ms-2">Annuler</a>
            </form>
        </div>
    </div>
</div>

<script src="/book_crud_php-main/Views/assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="/book_crud_php-main/Views/assets/js/functions.js"></script>
</body>
</html>