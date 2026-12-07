<?php
declare(strict_types=1);

final class Middleware
{
    public static function requireAuth(): array
    {
        $user = Auth::user();
        if ($user === null) {
            Response::json(['error' => 'Authentication required'], 401);
        }

        return $user;
    }

    public static function requireMethod(string $method): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== strtoupper($method)) {
            header('Allow: ' . strtoupper($method));
            Response::json(['error' => 'Method not allowed'], 405);
        }
    }

    public static function jsonInput(): array
    {
        $input = json_decode((string) file_get_contents('php://input'), true);
        if (!is_array($input)) {
            Response::json(['error' => 'A valid JSON object is required'], 400);
        }

        return $input;
    }
}
