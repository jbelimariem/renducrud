<?php
include '../../Controllers/BookController.php';
$bookController = new BookController();

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID manquant.");
}

$book = $bookController->showBook($_GET['id']);

if (!$book) {
    die("Livre introuvable.");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Détail du livre</title>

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
                <h2 class="mb-0">Détail du livre</h2>
                <a href="bookList.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Retour
                </a>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <p><strong>ID :</strong> <?= htmlspecialchars($book['id']) ?></p>
                </div>

                <div class="col-md-6">
                    <p><strong>Titre :</strong> <?= htmlspecialchars($book['title']) ?></p>
                </div>

                <div class="col-md-6">
                    <p><strong>Auteur :</strong> <?= htmlspecialchars($book['author']) ?></p>
                </div>

                <div class="col-md-6">
                    <p><strong>Date de publication :</strong> <?= htmlspecialchars($book['publication_date']) ?></p>
                </div>

                <div class="col-md-6">
                    <p><strong>Langue :</strong> <?= htmlspecialchars($book['language']) ?></p>
                </div>

                <div class="col-md-6">
                    <p>
                        <strong>Statut :</strong>
                        <?php if ($book['status']): ?>
                            <span class="badge bg-success">Disponible</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Indisponible</span>
                        <?php endif; ?>
                    </p>
                </div>

                <div class="col-md-6">
                    <p><strong>Nombre de copies :</strong> <?= htmlspecialchars($book['number_of_copies']) ?></p>
                </div>

                <div class="col-md-6">
                    <p><strong>Catégorie :</strong> <?= htmlspecialchars($book['category_title']) ?></p>
                </div>
            </div>

            <div class="mt-4">
                <a href="editBook.php?id=<?= $book['id'] ?>" class="btn btn-warning me-2">
                    <i class="fas fa-edit me-2"></i>Modifier
                </a>
                <a href="deleteBook.php?id=<?= $book['id'] ?>"
                   class="btn btn-danger"
                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce livre ?');">
                    <i class="fas fa-trash me-2"></i>Supprimer
                </a>
            </div>
        </div>
    </div>
</div>

<script src="/book_crud_php-main/Views/assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="/book_crud_php-main/Views/assets/js/functions.js"></script>
</body>
</html>