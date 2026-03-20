<?php

require_once __DIR__ . '/../Config.php';
require_once __DIR__ . '/../Models/Book.php';

class BookController
{
    public function listBooks()
    {
        $sql = "SELECT b.*, c.title AS category_title
                FROM book b
                INNER JOIN category c ON b.category_id = c.id
                ORDER BY b.id DESC";

        $db = Config::getConnexion();
        $query = $db->prepare($sql);
        $query->execute();

        return $query->fetchAll();
    }

    public function addBook(Book $book)
    {
        $sql = "INSERT INTO book (title, author, publication_date, language, status, number_of_copies, category_id)
                VALUES (:title, :author, :publication_date, :language, :status, :number_of_copies, :category_id)";

        $db = Config::getConnexion();
        $query = $db->prepare($sql);

        $query->execute([
            'title' => $book->getTitle(),
            'author' => $book->getAuthor(),
            'publication_date' => $book->getPublicationDate(),
            'language' => $book->getLanguage(),
            'status' => $book->getStatus(),
            'number_of_copies' => $book->getNumberOfCopies(),
            'category_id' => $book->getCategoryId()
        ]);
    }

    public function deleteBook($id)
    {
        $sql = "DELETE FROM book WHERE id = :id";

        $db = Config::getConnexion();
        $query = $db->prepare($sql);
        $query->execute([
            'id' => $id
        ]);
    }

    public function showBook($id)
    {
        $sql = "SELECT b.*, c.title AS category_title
                FROM book b
                INNER JOIN category c ON b.category_id = c.id
                WHERE b.id = :id";

        $db = Config::getConnexion();
        $query = $db->prepare($sql);
        $query->execute([
            'id' => $id
        ]);

        return $query->fetch();
    }

    public function updateBook(Book $book, $id)
    {
        $sql = "UPDATE book SET
                    title = :title,
                    author = :author,
                    publication_date = :publication_date,
                    language = :language,
                    status = :status,
                    number_of_copies = :number_of_copies,
                    category_id = :category_id
                WHERE id = :id";

        $db = Config::getConnexion();
        $query = $db->prepare($sql);

        $query->execute([
            'id' => $id,
            'title' => $book->getTitle(),
            'author' => $book->getAuthor(),
            'publication_date' => $book->getPublicationDate(),
            'language' => $book->getLanguage(),
            'status' => $book->getStatus(),
            'number_of_copies' => $book->getNumberOfCopies(),
            'category_id' => $book->getCategoryId()
        ]);
    }

    public function getAllCategories()
    {
        $sql = "SELECT * FROM category ORDER BY title ASC";

        $db = Config::getConnexion();
        $query = $db->prepare($sql);
        $query->execute();

        return $query->fetchAll();
    }
}