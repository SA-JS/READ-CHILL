<?php

function getAllUsers($conn)
{
    $sql = "SELECT * FROM useer ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);

    $users = [];

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $users[] = $row;
        }
    }

    return $users;
}

function getUserById($conn, $id)
{
    $sql = "SELECT * FROM useer WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    return $user;
}

function getUserByEmail($conn, $email)
{
    $sql = "SELECT * FROM useer WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    return $user;
}

function createUser($conn, $firstname, $lastname, $email, $password, $role_id)
{
    $sql = "INSERT INTO useer (
                firstname,
                lastname,
                email,
                password_hash,
                user_statut,
                role_id,
                created_at,
                updated_at
            ) VALUES (?, ?, ?, ?, 'actif', ?, NOW(), NOW())";

    $stmt = mysqli_prepare($conn, $sql);

    // Hash du mot de passe
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    mysqli_stmt_bind_param(
        $stmt,
        "sssss",
        $firstname,
        $lastname,
        $email,
        $hashedPassword,
        $role_id
    );

    $success = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    return $success;
}

function loginUser($conn, $email, $password)
{
    $user = getUserByEmail($conn, $email);

    if (!$user) {
        return false;
    }

    if ($user['user_statut'] !== 'actif') {
        return false;
    }

    if (!password_verify($password, $user['password_hash'])) {
        return false;
    }
    return $user;
}