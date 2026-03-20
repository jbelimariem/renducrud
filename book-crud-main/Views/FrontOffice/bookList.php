<?php
include '../../Controllers/BookController.php';
$bookController = new BookController();
$books = $bookController->listBooks();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Liste des livres</title>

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
                <h2 class="mb-0">Liste des livres</h2>
                <a href="addBook.php" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Ajouter
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Titre</th>
                            <th>Auteur</th>
                            <th>Date</th>
                            <th>Langue</th>
                            <th>Statut</th>
                            <th>Copies</th>
                            <th>Catégorie</th>
                            <th style="min-width: 180px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($books)): ?>
                            <?php foreach ($books as $book): ?>
                                <tr>
                                    <td><?= htmlspecialchars($book['id']) ?></td>
                                    <td><?= htmlspecialchars($book['title']) ?></td>
                                    <td><?= htmlspecialchars($book['author']) ?></td>
                                    <td><?= htmlspecialchars($book['publication_date']) ?></td>
                                    <td><?= htmlspecialchars($book['language']) ?></td>
                                    <td>
                                        <?php if ($book['status']): ?>
                                            <span class="badge bg-success">Disponible</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Indisponible</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($book['number_of_copies']) ?></td>
                                    <td><?= htmlspecialchars($book['category_title']) ?></td>
                                    <td>
                                        <a href="showBook.php?id=<?= $book['id'] ?>" class="btn btn-info btn-sm me-1">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="editBook.php?id=<?= $book['id'] ?>" class="btn btn-warning btn-sm me-1">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="deleteBook.php?id=<?= $book['id'] ?>"
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce livre ?');">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center">Aucun livre trouvé.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="/book_crud_php-main/Views/assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="/book_crud_php-main/Views/assets/js/functions.js"></script>
</body>
</html>