<?php

function getProgressByUserAndBook($conn, $user_id, $book_id)
{
    $sql = "SELECT * FROM reading_progress WHERE user_id = ? AND book_id = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "ii", $user_id, $book_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $progress = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    return $progress;
}

function updateProgress($conn, $user_id, $book_id, $current_page)
{
    $sql = "INSERT INTO reading_progress (user_id, book_id, current_page)
            VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE current_page = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "iiii", $user_id, $book_id, $current_page, $current_page);

    $success = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return $success;
}