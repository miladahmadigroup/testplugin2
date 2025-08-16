<?php
$action = $GLOBALS['plugin_action'] ?? '';
$data = $GLOBALS['plugin_data'] ?? [];

switch ($action) {
    case 'hello':
        $name = $data['name'] ?? 'کاربر';
        jsonResponse([
            'success' => true,
            'message' => "سلام {$name}!",
            'timestamp' => time()
        ]);
        break;
        
    case 'time':
        jsonResponse([
            'success' => true,
            'data' => [
                'time' => date('H:i:s'),
                'date' => date('Y/m/d'),
                'timestamp' => time()
            ]
        ]);
        break;
        
    default:
        jsonResponse([
            'success' => false,
            'message' => 'عملیات نامعتبر'
        ], 404);
}