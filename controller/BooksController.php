<?php
require_once __DIR__ . '/../model/BooksService.php';

class BooksController
{
    private $booksService = null;

    public function __construct()
    {
        $this->booksService = new BooksService();
    }

    public function redirect($location)
    {
        header('Location: ' . $location);
    }

    public function handleRequest()
    {
        $op = isset($_GET['op']) ? $_GET['op'] : null;

        try {

            if (!$op || $op == 'list') {
                $this->listBooks();
            } elseif ($op == 'new') {
                $this->saveBook();
            } elseif ($op == 'edit') {
                $this->editBook();
            } elseif ($op == 'delete') {
                $this->deleteBook();
            } elseif ($op == 'show') {
                $this->showBook();
            } elseif ($op == 'pdf') {
                $this->generatePDF();
            } else {
                $this->showError("Page not found", "Page for operation " . $op . " was not found!");
            }
        } catch (Exception $e) {
            $this->showError("Application error", $e->getMessage());
        }
    }

    public function listBooks()
    {

        $itemsPerPage = 10;
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $orderby = isset($_GET['orderby']) ? $_GET['orderby'] : 'title';
        $orderoption = isset($_GET['orderoption']) ? $_GET['orderoption'] : 'ASC';

        if ($page < 1) $page = 1;

        $offset = ($page - 1) * $itemsPerPage;

        $totalBooks = $this->booksService->countAllBooks();
        $totalPages = ceil($totalBooks / $itemsPerPage);

        $books = $this->booksService->getBooksPaginated($itemsPerPage, $offset, $orderby, $orderoption);

        include __DIR__ . '/../view/books.php';
    }

    public function saveBook()
    {
        $title = 'Añadir un nuevo libro - Books List';

        $isbn = '';
        $title = '';
        $author = '';
        $publisher = '';
        $pages = '';

        $errors = array();

        if (isset($_POST['form-submitted'])) {

            $isbn = isset($_POST['isbn']) ? trim($_POST['isbn']) : null;
            $title = isset($_POST['title']) ? trim($_POST['title']) : null;
            $author = isset($_POST['author']) ? trim($_POST['author']) : null;
            $publisher = isset($_POST['publisher']) ? trim($_POST['publisher']) : null;
            $pages = isset($_POST['pages']) ? trim($_POST['pages']) : null;

            try {
                $this->booksService->createNewBook($isbn, $title, $author, $publisher, $pages);
                $this->redirect('index.php');
                return;
            } catch (ValidationException $e) {
                $errors = $e->getErrors();
            }
        }
        // include 'view/contact-form.php';
        include __DIR__ . '/../view/book-form.php';
    }

    public function editBook()
    {
        $title = "Editar libro - Books List";

        $name = '';
        $phone = '';
        $email = '';
        $address = '';
        $id = $_GET['id'];

        $errors = array();

        $book = $this->booksService->getBook($id);

        if (isset($_POST['form-submitted'])) {

            $isbn = isset($_POST['isbn']) ? trim($_POST['isbn']) : null;
            $title = isset($_POST['title']) ? trim($_POST['title']) : null;
            $author = isset($_POST['author']) ? trim($_POST['author']) : null;
            $publisher = isset($_POST['publisher']) ? trim($_POST['publisher']) : null;
            $pages = isset($_POST['pages']) ? trim($_POST['pages']) : null;

            try {
                $this->booksService->editBook($isbn, $title, $author, $publisher, $pages, $id);
                $this->redirect('index.php');
                return;
            } catch (ValidationException $e) {
                $errors = $e->getErrors();
            }
        }
        // Include in the view of the edit form
        include __DIR__ . '/../view/book-form-edit.php';
    }

    public function deleteBook()
    {
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        if (!$id) {
            throw new Exception('Internal error');
        }
        $this->booksService->deleteBook($id);

        $this->redirect('index.php');
    }

    public function showBook()
    {
        $id = isset($_GET['id']) ? $_GET['id'] : null;

        $errors = array();

        if (!$id) {
            throw new Exception('Internal error');
        }
        $book = $this->booksService->getBook($id);

        include __DIR__ . '/../view/book.php';
    }

    public function generatePDF()
    {
        require_once __DIR__ . '/../vendor/autoload.php';

        $itemsPerPage = 10;
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $orderby = isset($_GET['orderby']) ? $_GET['orderby'] : 'title';
        $orderoption = isset($_GET['orderoption']) ? $_GET['orderoption'] : 'ASC';

        if ($page < 1) $page = 1;

        $offset = ($page - 1) * $itemsPerPage;

        $books = $this->booksService->getBooksPaginated(
            $itemsPerPage,
            $offset,
            $orderby,
            $orderoption
        );

        // creo la página en orientación horizontal, si no no caben los titulos.
        $pdf = new FPDF('L');
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 14);

        // header de la tabla
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(40, 8, 'ISBN', 1);
        $pdf->Cell(90, 8, 'Titulo', 1);
        $pdf->Cell(40, 8, 'author', 1);
        $pdf->Cell(80, 8, 'Editorial', 1);
        $pdf->Cell(15, 8, 'Pag.', 1);
        $pdf->Ln();

        // recorremos los datos
        $pdf->SetFont('Arial', '', 10);

        foreach ($books as $book) {
            $pdf->Cell(40, 8, $book->isbn, 1);
            $pdf->Cell(90, 8, utf8_decode($book->title), 1);
            $pdf->Cell(40, 8, utf8_decode($book->author), 1);
            $pdf->Cell(80, 8, utf8_decode($book->publisher), 1);
            $pdf->Cell(15, 8, $book->pages, 1);
            $pdf->Ln();
        }

        // generamos el pdf
        $pdf->Output();

        include __DIR__ . '/../view/books.php';
    }


    public function showError($title, $message)
    {
        include __DIR__ . '/../view/error.php';
    }

}
