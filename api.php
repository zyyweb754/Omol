<?php
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$amount = $data['amount'] ?? null;
$qris_statis = $data['qris_statis'] ?? null;

if (!$amount || !$qris_statis) {
  echo json_encode(["error" => "Data tidak lengkap"]);
  exit;
}

$payload = json_encode([
  "amount" => $amount,
  "qris_statis" => $qris_statis
]);

$ch = curl_init("https://qrisku.my.id/api");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
$response = curl_exec($ch);
curl_close($ch);

echo $response;
?>