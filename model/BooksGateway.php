<?php

require_once 'Database.php';

class BooksGateway extends Database
{

    public function selectAll($order)
    {
        if (!isset($order)) {
            $order = 'id';
        }
        $pdo = Database::connect();
        $sql = $pdo->prepare("SELECT * FROM books ORDER BY $order ASC");
        $sql->execute();
        // $result = $sql->fetchAll(PDO::FETCH_ASSOC);

        $books = array();
        while ($obj = $sql->fetch(PDO::FETCH_OBJ)) {

            $books[] = $obj;
        }
        return $books;
    }

    public function selectById($id)
    {
        $pdo = Database::connect();
        $sql = $pdo->prepare("SELECT * FROM books WHERE id = ?");
        $sql->bindValue(1, $id);
        $sql->execute();
        $result = $sql->fetch(PDO::FETCH_OBJ);

        return $result;
    }

    public function insert($isbn, $title, $autor, $publisher, $pages)
    {
        $pdo = Database::connect();
        $sql = $pdo->prepare("INSERT INTO books (isbn, title, autor, publisher, pages) VALUES (?, ?, ?, ?, ?)");
        $result = $sql->execute(array($isbn, $title, $autor, $publisher, $pages));
    }

    public function edit($isbn, $title, $autor, $publisher, $pages, $id)
    {
        $pdo = Database::connect();
        $sql = $pdo->prepare("UPDATE books set isbn = ?, title = ?, autor = ?, publisher = ?, pages = ? WHERE id = ? LIMIT 1");
        $result = $sql->execute(array($isbn, $title, $autor, $publisher, $pages, $id));
    }

    public function delete($id)
    {
        $pdo = Database::connect();
        $sql = $pdo->prepare("DELETE FROM books WHERE id = ?");
        $sql->execute(array($id));
    }

    public function count()
    {
        $pdo = Database::connect();
        $sql = $pdo->prepare("SELECT COUNT(*) FROM books");
        $sql->execute();
        return $sql->fetchColumn();
    }

    public function selectAllPaginated($limit, $offset, $order, $orderOption)
    {
        if (!isset($order)) {
            $order = 'id';
        }

        if ($orderOption == 'ASC') {
            $orderoption = 'ASC';
        } else {
            $orderoption = 'DESC';
        }

        $pdo = Database::connect();
        $sql = $pdo->prepare("SELECT * FROM books ORDER BY $order $orderoption LIMIT :limit OFFSET :offset");

        $sql->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $sql->bindValue(':offset', (int)$offset, PDO::PARAM_INT);

        $sql->execute();

        $books = array();
        while ($obj = $sql->fetch(PDO::FETCH_OBJ)) {
            $books[] = $obj;
        }
        return $books;
    }
}


