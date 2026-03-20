<?php

class Book
{
    private ?int $id;
    private string $title;
    private string $author;
    private string $publication_date;
    private string $language;
    private int $status;
    private int $number_of_copies;
    private int $category_id;

    public function __construct(
        ?int $id,
        string $title,
        string $author,
        string $publication_date,
        string $language,
        int $status,
        int $number_of_copies,
        int $category_id
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->author = $author;
        $this->publication_date = $publication_date;
        $this->language = $language;
        $this->status = $status;
        $this->number_of_copies = $number_of_copies;
        $this->category_id = $category_id;
    }

    public function getId(): ?int { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function getAuthor(): string { return $this->author; }
    public function getPublicationDate(): string { return $this->publication_date; }
    public function getLanguage(): string { return $this->language; }
    public function getStatus(): int { return $this->status; }
    public function getNumberOfCopies(): int { return $this->number_of_copies; }
    public function getCategoryId(): int { return $this->category_id; }

    public function setId(?int $id): void { $this->id = $id; }
    public function setTitle(string $title): void { $this->title = $title; }
    public function setAuthor(string $author): void { $this->author = $author; }
    public function setPublicationDate(string $publication_date): void { $this->publication_date = $publication_date; }
    public function setLanguage(string $language): void { $this->language = $language; }
    public function setStatus(int $status): void { $this->status = $status; }
    public function setNumberOfCopies(int $number_of_copies): void { $this->number_of_copies = $number_of_copies; }
    public function setCategoryId(int $category_id): void { $this->category_id = $category_id; }
}