<?php
// AlwaysLikeNew.com visit counter: counter.php?hit=1 adds one visit and returns the total.
header('Content-Type: application/json');
header('Cache-Control: no-store');
$f = __DIR__ . '/visit-count.txt';
$fp = fopen($f, 'c+');
if (!$fp) { http_response_code(500); echo '{"count":0}'; exit; }
flock($fp, LOCK_EX);
$n = (int) stream_get_contents($fp);
if (isset($_GET['hit']) && $_GET['hit'] === '1') {
  $n++;
  ftruncate($fp, 0); rewind($fp); fwrite($fp, (string) $n); fflush($fp);
}
flock($fp, LOCK_UN);
fclose($fp);
echo json_encode(['count' => $n]);
