<?php

function getAllDocuments($conn)
{
    $sql = "SELECT * FROM document ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);

    $documents = [];

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $documents[] = $row;
        }
    }

    return $documents;
}

function getDocumentById($conn, $id)
{
    $sql = "SELECT * FROM document WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $document = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    return $document;
}

function getDocumentsByBookId($conn, $book_id)
{
    $sql = "SELECT * FROM document WHERE book_id = ? ORDER BY id DESC";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $book_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $documents = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $documents[] = $row;
    }

    mysqli_stmt_close($stmt);

    return $documents;
}

function createDocument($conn, $title, $file_path, $book_id, $created_by)
{
    $sql = "INSERT INTO document (
                title,
                file_path,
                book_id,
                created_by,
                created_at,
                updated_at
            ) VALUES (?, ?, ?, ?, NOW(), NOW())";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssii",
        $title,
        $file_path,
        $book_id,
        $created_by
    );

    $success = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return $success;
}

function updateDocument($conn, $id, $title, $file_path, $book_id, $created_by)
{
    $sql = "UPDATE document
            SET title = ?,
                file_path = ?,
                book_id = ?,
                created_by = ?,
                updated_at = NOW()
            WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssiii",
        $title,
        $file_path,
        $book_id,
        $created_by,
        $id
    );

    $success = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return $success;
}

function deleteDocument($conn, $id)
{
    $sql = "DELETE FROM document WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id);

    $success = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return $success;
}