
<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';

// Only accept POST requests.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse([
        'success' => false,
        'message' => 'Method not allowed.'
    ], 405);
}

// Verify CSRF token.
verifyCsrfToken();

// Read submitted JSON.
$data = getJsonInput();

$fullName = trim($data['full_name'] ?? '');
$email = strtolower(trim($data['email'] ?? ''));
$password = $data['password'] ?? '';

// Validate full name.
if ($fullName === '' || strlen($fullName) > 150) {
    jsonResponse([
        'success' => false,
        'message' => 'Please enter a valid full name.'
    ], 422);
}

// Validate email.
if (!filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($email) > 191) {
    jsonResponse([
        'success' => false,
        'message' => 'Please enter a valid email address.'
    ], 422);
}

// Validate password.
if (!is_string($password) ||
    strlen($password) < 10 ||
    strlen($password) > 72) {
    jsonResponse([
        'success' => false,
        'message' => 'Password must contain between 10 and 72 characters.'
    ], 422);
}

try {
    // Check whether the email already exists.
    $check = $pdo->prepare(
        'SELECT id FROM sm_users WHERE email = :email LIMIT 1'
    );

    $check->execute(['email' => $email]);

    if ($check->fetch()) {
        jsonResponse([
            'success' => false,
            'message' => 'An account with this email already exists.'
        ], 409);
    }

    // Hash the password securely.
    $passwordHash = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    if ($passwordHash === false) {
        throw new RuntimeException('Password hashing failed.');
    }

    // Create the user.
    $stmt = $pdo->prepare(
        'INSERT INTO sm_users (full_name, email, password_hash)
         VALUES (:full_name, :email, :password_hash)'
    );

    $stmt->execute([
        'full_name' => $fullName,
        'email' => $email,
        'password_hash' => $passwordHash
    ]);

    $userId = (int) $pdo->lastInsertId();

    // Establish the authenticated session.
    session_regenerate_id(true);

    $_SESSION['user_id'] = $userId;
    $_SESSION['user_name'] = $fullName;
    $_SESSION['user_email'] = $email;

    // Rotate CSRF token after authentication.
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    jsonResponse([
        'success' => true,
        'message' => 'Account created successfully.',
        'user' => [
            'id' => $userId,
            'full_name' => $fullName,
            'email' => $email
        ],
        'csrf_token' => $_SESSION['csrf_token']
    ], 201);

} catch (PDOException $e) {

    // Handle duplicate email, including concurrent registrations.
    if ($e->getCode() === '23000') {
        jsonResponse([
            'success' => false,
            'message' => 'An account with this email already exists.'
        ], 409);
    }

    error_log('Registration database error: ' . $e->getMessage());

    jsonResponse([
        'success' => false,
        'message' => 'Registration could not be completed.'
    ], 500);

} catch (Throwable $e) {

    error_log('Registration error: ' . $e->getMessage());

    jsonResponse([
        'success' => false,
        'message' => 'An unexpected error occurred.'
    ], 500);
}
