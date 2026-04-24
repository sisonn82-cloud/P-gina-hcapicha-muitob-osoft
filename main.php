function verifyToken(string $token, string $ip): array {
  $payload = http_build_query([
    "secret" => "ES_3143..",
    "response" => $token,
    "remoteip" => $ip,
    "sitekey" => "4d6e5382-8956-4916-8678-04a480e86c76",
  ]);
  $ctx = stream_context_create([
    "http" => [
      "method" => "POST",
      "header" => "Content-type: application/x-www-form-urlencoded\r\n",
      "content" => $payload,
      "timeout" => 5,
    ],
  ]);
  $raw = file_get_contents(
    "https://api.hcaptcha.com/siteverify",
    false,
    $ctx
  );
  $j = json_decode($raw, true);
  if (!empty($j["success"])) {
    return [true, []];
  }
  return [false, $j["error-codes"] ?? []];
}