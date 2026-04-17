<?php 

class Post extends PostRepository {
    private int $id;
    private string $title;
    private string $content;
    private int  $author;
    private string $nameAuthor;

    public function __construct(string $_title, string $_content, int $_author, ?int $_id = 0, ?string $_nameAuthor = "") {
        $this->title = $_title;
        $this->content = $_content;
        $this->author = $_author;
        $this->nameAuthor = $_nameAuthor;
        $this->id = $_id;
    }

    public function getId(): int {
        return $this->id;
    }

    public function setId(int $id): void {
        $this->id = $id;
    }

    public function getTitle(): string {
        return $this->title;
    }

    public function setTitle(string $title): void {
        $this->title = $title;
    }

    public function getContent(): string {
        return $this->content;
    }

    public function setContent(string $content): void {
        $this->content = $content;
    }

    public function getAuthor(): int {
        return $this->author;
    }

    public function setAuthor(int $author): void {
        $this->author = $author;
    }

    public function getNameAuthor(): string {
        return $this->nameAuthor;
    }

    public function setNameAuthor(string $nameAuthor): void {
        $this->nameAuthor = $nameAuthor;
    }
}
