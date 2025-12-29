<?php

function loginUser(array $user): void
{
    $_SESSION['user_id'] = $user['id_utilisateur'] ?? null;
    $_SESSION['user_pseudo'] = $user['pseudo'] ?? null;
    $_SESSION['user_role'] = $user['role'] ?? 'utilisateur';
}

function logoutUser(): void
{
    $_SESSION = [];
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }
}

function requireLogin(): void
{
    if (empty($_SESSION['user_id'])) {
        header('Location: connexion.php');
        exit;
    }
}
