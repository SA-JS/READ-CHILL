<?php

function getAllSessions($conn)
{
    $sql = "SELECT * FROM session_reading ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);

    $sessions = [];

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $sessions[] = $row;
        }
    }

    return $sessions;
}

function getSessionById($conn, $id)
{
    $sql = "SELECT * FROM session_reading WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $session = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    return $session;
}

function createSession($conn, $session_status, $link, $location, $description, $book_id, $created_by)
{
    $sql = "INSERT INTO session_reading (
                session_status,
                link,
                location,
                description,
                book_id,
                created_by,
                created_at,
                updated_at
            ) VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssssii",
        $session_status,
        $link,
        $location,
        $description,
        $book_id,
        $created_by
    );

    $success = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return $success;
}

function updateSession($conn, $id, $session_status, $link, $location, $description, $book_id, $created_by)
{
    $sql = "UPDATE session_reading
            SET session_status = ?,
                link = ?,
                location = ?,
                description = ?,
                book_id = ?,
                created_by = ?,
                updated_at = NOW()
            WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssssiii",
        $session_status,
        $link,
        $location,
        $description,
        $book_id,
        $created_by,
        $id
    );

    $success = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return $success;
}

function deleteSession($conn, $id)
{
    $sql = "DELETE FROM session_reading WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id);

    $success = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return $success;
}

function getSessionsByBookId($conn, $book_id)
{
    $sql = "SELECT * FROM session_reading WHERE book_id = ? ORDER BY id DESC";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $book_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $sessions = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $sessions[] = $row;
    }

    mysqli_stmt_close($stmt);

    return $sessions;
}

function getSessionsByCreatorId($conn, $created_by)
{
    $sql = "SELECT * FROM session_reading WHERE created_by = ? ORDER BY id DESC";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $created_by);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $sessions = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $sessions[] = $row;
    }

    mysqli_stmt_close($stmt);

    return $sessions;
}