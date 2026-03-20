<?php
include '../../Controllers/BookController.php';
$bookController = new BookController();

if (isset($_GET['id'])) {
    $bookController->deleteBook($_GET['id']);
}

header('Location: bookList.php');
exit;