<?php

class Book {

    public $title;
    public $author;
    public $year;
    public $isAvailable;

    public function __construct($title, $author, $year, $isAvailable = true) {
        $this->title = $title;
        $this->author = $author;
        $this->year = $year;
        $this->isAvailable = $isAvailable;
    }

    public function displayBookInfo() {
        echo "<strong>Title:</strong> {$this->title}<br>";
        echo "<strong>Author:</strong> {$this->author}<br>";
        echo "<strong>Year:</strong> {$this->year}<br>";
        echo "<strong>Availability:</strong> " . 
             ($this->isAvailable ? "Available" : "Not Available") . "<br><br>";
    }

    public function borrowBook() {
        if ($this->isAvailable) {
            $this->isAvailable = false;
            echo "You have borrowed '{$this->title}' by {$this->author}.<br>";
        } else {
            echo "Sorry, '{$this->title}' is currently unavailable.<br>";
        }
    }

    public function returnBook() {
        if (!$this->isAvailable) {
            $this->isAvailable = true;
            echo "You have returned '{$this->title}'. Thank you!<br>";
        } else {
            echo "'{$this->title}' was not borrowed.<br>";
        }
    }
}

// ✅ Object creation (outside class)
$book1 = new Book("Harry Potter", "J.K. Rowling", 1997);

$book1->displayBookInfo();

$book1->borrowBook();
$book1->displayBookInfo();

$book1->returnBook();
$book1->displayBookInfo();

?>