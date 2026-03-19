<?php

function getAllBooks($conn)
{
    $sql = "SELECT * FROM book ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);

    $books = [];

    if ($result) {

        $row = mysqli_fetch_assoc($result);
        while ($row) {
            $books[] = $row;
            $row = mysqli_fetch_assoc($result);
        }
    }

    return $books;
}

function getBookById($conn, $id)
{
    $sql = "SELECT * FROM book WHERE id = ". $id;
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $book = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    return $book;
}

function createBook($conn, $title, $author, $description, $cover_path, $total_page, $created_by)
{
    $sql = "INSERT INTO book (
                title,
                author,
                description,
                cover_path,
                total_page,
                created_by,
                created_at,
                updated_at
            ) VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssssii",
        $title,
        $author,
        $description,
        $cover_path,
        $total_page,
        $created_by
    );

    $success = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return $success;
}

function updateBook($conn, $id, $title, $author, $description, $cover_path, $total_page, $created_by)
{
    $sql = "UPDATE book
            SET title = ?,
                author = ?,
                description = ?,
                cover_path = ?,
                total_page = ?,
                created_by = ?,
                updated_at = NOW()
            WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssssiii",
        $title,
        $author,
        $description,
        $cover_path,
        $total_page,
        $created_by,
        $id
    );

    $success = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return $success;
}

function deleteBook($conn, $id)
{
    $sql = "DELETE FROM book WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id);

    $success = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return $success;
}

function searchBooksByTitle($conn, $keyword)
{
    $sql = "SELECT * FROM book WHERE title LIKE ? ORDER BY id DESC";
    $stmt = mysqli_prepare($conn, $sql);

    $search = "%" . $keyword . "%";

    mysqli_stmt_bind_param($stmt, "s", $search);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $books = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $books[] = $row;
    }

    mysqli_stmt_close($stmt);

    return $books;
}

function getAllBooksWithReviews($conn)
{
    $sql = "SELECT * FROM book ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);

    $books = [];

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $row['reviews'] = getReviewsByBookId($conn, $row['id']);
            $books[] = $row;
        }
    }

    return $books;
}