<?php
header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    'app' => 'CZoo v0.2',
    'status' => 'ok',
    'service' => 'CCCZ Connect API',
    'timestamp' => date(DATE_ATOM)
], JSON_UNESCAPED_UNICODE);