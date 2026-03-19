<?php

function getAllReviews($conn)
{
    $sql = "SELECT * FROM review ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);

    $reviews = [];

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $reviews[] = $row;
        }
    }

    return $reviews;
}

function getReviewById($conn, $id)
{
    $sql = "SELECT * FROM review WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $review = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    return $review;
}

function getReviewsByBookId($conn, $book_id)
{
    $sql = "SELECT * FROM review WHERE book_id = ? ORDER BY id DESC";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $book_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $reviews = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $reviews[] = $row;
    }

    mysqli_stmt_close($stmt);

    return $reviews;
}

function createReview($conn, $note, $comment, $user_id, $book_id)
{
    $sql = "INSERT INTO review (
                note,
                comment,
                user_id,
                book_id,
                created_at,
                updated_at
            ) VALUES (?, ?, ?, ?, NOW(), NOW())";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "isii",
        $note,
        $comment,
        $user_id,
        $book_id
    );

    $success = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return $success;
}

function deleteReview($conn, $id)
{
    $sql = "DELETE FROM review WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id);

    $success = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return $success;
}