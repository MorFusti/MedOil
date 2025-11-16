<?php


function getAllPosts(mysqli $conn): array {
    $result = mysqli_query($conn, "SELECT * FROM posts ORDER BY id DESC");
    $posts = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $posts[] = $row;
    }
    return $posts;
}

function getPostById(mysqli $conn, int $id): ?array {
    $stmt = mysqli_prepare($conn, "SELECT * FROM posts WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($res) ?: null;
}

function addPost(mysqli $conn, string $title, string $content, string $full_text, string $image): bool {
    $stmt = mysqli_prepare($conn, "INSERT INTO posts (title, content, full_text, image, created_at) VALUES (?, ?, ?, ?, NOW())");
    mysqli_stmt_bind_param($stmt, "ssss", $title, $content, $full_text, $image);
    return mysqli_stmt_execute($stmt);
}

function updatePost(mysqli $conn, int $id, string $title, string $content, string $full_text, string $image): bool {
    $stmt = mysqli_prepare($conn, "UPDATE posts SET title = ?, content = ?, full_text = ?, image = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ssssi", $title, $content, $full_text, $image, $id);
    return mysqli_stmt_execute($stmt);
}

function deletePost(mysqli $conn, int $id): bool {
    $stmt = mysqli_prepare($conn, "DELETE FROM posts WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    return mysqli_stmt_execute($stmt);
}
