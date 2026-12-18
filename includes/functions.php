<?php 
/**
 * Return a JSON response and terminate execution.
 */
function jsonResponse(
    array $data,
    int $status = 200
): void {
    http_response_code($status);

    header('Content-Type: application/json; charset=utf-8');

    echo json_encode($data);
    exit;
}

/**
 * Read JSON request body.
 */
function getJsonInput(): array
{
    $input = json_decode(
        file_get_contents('php://input'),
        true
    );

    return is_array($input) ? $input : [];
}

/**
 * Generate a CSRF token.
 */
function generateCsrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(
            random_bytes(32)
        );
    }

    return $_SESSION['csrf_token'];
}

/**
 * Validate CSRF token.
 */
function verifyCsrfToken(): void
{
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

    if (
        empty($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        jsonResponse([
            'success' => false,
            'message' => 'Invalid security token.'
        ], 403);
    }
}

/**
 * Require an authenticated user.
 */
function requireAuth(): array
{
    if (empty($_SESSION['user_id'])) {
        jsonResponse([
            'success' => false,
            'message' => 'Authentication required.'
        ], 401);
    }

    return [
        'id' => $_SESSION['user_id'],
        'name' => $_SESSION['user_name'] ?? '',
        'email' => $_SESSION['user_email'] ?? ''
    ];
} 

/**
 * Check whether the user belongs to a shop.
 */
function userCanAccessShop(
    PDO $pdo,
    int $userId,
    int $shopId
): bool {
    $stmt = $pdo->prepare(
        'SELECT 1
         FROM sm_shop_users
         WHERE user_id = :user_id
         AND shop_id = :shop_id
         LIMIT 1'
    );

    $stmt->execute([
        'user_id' => $userId,
        'shop_id' => $shopId
    ]);

    return (bool) $stmt->fetchColumn();
}
