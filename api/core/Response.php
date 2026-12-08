<?php
class Response
{
    public static function ok($data = [], $meta = [])
    {
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'data' => $data, 'meta' => $meta]);
        exit;
    }
    public static function error($code, $msg, $http = 400)
    {
        http_response_code($http);
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => ['code' => $code, 'message' => $msg]]);
        exit;
    }
    public static function input()
    {
        return json_decode(file_get_contents('php://input'), true) ?: [];
    }
}
