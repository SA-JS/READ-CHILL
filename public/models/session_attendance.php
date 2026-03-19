<?php

function getAllSessionAttendances($conn)
{
    $sql = "SELECT * FROM session_attendance ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);

    $attendances = [];

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $attendances[] = $row;
        }
    }

    return $attendances;
}

function getSessionAttendanceById($conn, $id)
{
    $sql = "SELECT * FROM session_attendance WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $attendance = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    return $attendance;
}

function getAttendancesBySessionId($conn, $session_reading_id)
{
    $sql = "SELECT * FROM session_attendance WHERE session_reading_id = ? ORDER BY id DESC";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $session_reading_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $attendances = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $attendances[] = $row;
    }

    mysqli_stmt_close($stmt);

    return $attendances;
}

function getAttendancesByUserId($conn, $user_id)
{
    $sql = "SELECT * FROM session_attendance WHERE user_id = ? ORDER BY id DESC";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $attendances = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $attendances[] = $row;
    }

    mysqli_stmt_close($stmt);

    return $attendances;
}

function createSessionAttendance($conn, $attendance_status, $user_id, $session_reading_id)
{
    $sql = "INSERT INTO session_attendance (
                attendance_status,
                user_id,
                session_reading_id,
                created_at,
                updated_at
            ) VALUES (?, ?, ?, NOW(), NOW())";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sii",
        $attendance_status,
        $user_id,
        $session_reading_id
    );

    $success = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return $success;
}

function updateSessionAttendance($conn, $id, $attendance_status, $user_id, $session_reading_id)
{
    $sql = "UPDATE session_attendance
            SET attendance_status = ?,
                user_id = ?,
                session_reading_id = ?,
                updated_at = NOW()
            WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "siii",
        $attendance_status,
        $user_id,
        $session_reading_id,
        $id
    );

    $success = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return $success;
}

function deleteSessionAttendance($conn, $id)
{
    $sql = "DELETE FROM session_attendance WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id);

    $success = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return $success;
}