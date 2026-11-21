<?php
class ApiController
{
    // GET index.php?r=api/members&q=term  -> JSON live search
    static function members()
    {
        header('Content-Type: application/json; charset=utf-8');
        if (!current_user()) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }
        $q = trim($_GET['q'] ?? '');
        $rows = $q === '' ? array_slice(Member::all(), 0, 50) : Member::search($q);
        echo json_encode(['count' => count($rows), 'data' => $rows], JSON_UNESCAPED_UNICODE);
    }
}
