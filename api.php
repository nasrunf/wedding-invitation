<?php
require __DIR__ . '/lib.php';
header('Content-Type: application/json; charset=utf-8');
$file = DATA . 'responses.json';
$all = is_file($file) ? (json_decode(file_get_contents($file), true) ?: []) : [];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $wishes = array_values(array_filter($all, fn($r) => $r['message'] !== ''));
    echo json_encode(array_map(fn($r) => ['name' => $r['name'], 'attendance' => $r['attendance'], 'message' => $r['message'], 'time' => $r['time']],
        array_slice(array_reverse($wishes), 0, 50)));
    exit;
}

$name = mb_substr(trim($_POST['name'] ?? ''), 0, 80);
$att = ($_POST['attendance'] ?? '') === 'yes' ? 'yes' : 'no';
$guests = max(1, min(10, (int)($_POST['guests'] ?? 1)));
$msg = mb_substr(trim($_POST['message'] ?? ''), 0, 500);
if ($name === '') { http_response_code(422); echo json_encode(['ok' => false]); exit; }

$row = ['time' => date('c'), 'name' => $name, 'attendance' => $att, 'guests' => $att === 'yes' ? $guests : 0, 'message' => $msg];
$fp = fopen($file, 'c+');
flock($fp, LOCK_EX);
$cur = json_decode(stream_get_contents($fp), true) ?: [];
$cur[] = $row;
ftruncate($fp, 0); rewind($fp);
fwrite($fp, json_encode($cur, JSON_UNESCAPED_UNICODE));
flock($fp, LOCK_UN); fclose($fp);

if ($u = cfg()['sheet_url']) fetch_url($u, json_encode($row, JSON_UNESCAPED_UNICODE));
echo json_encode(['ok' => true]);
