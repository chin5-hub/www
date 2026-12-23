<?php
function make_comment_funny(string $comment)
{
  require_once __DIR__ . '/config.php';

  if (!function_exists('curl_init')) {
    throw new RuntimeException('PHP cURL is not enabled.');
  }

  $request = [
    'contents' => [[
      'parts' => [['text' => 'Rewrite this as ONE short, funny guestbook comment. Write in its original language. Keep the original meaning: ' . $comment]]
    ]]
  ];

  $curl = curl_init('https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent');
  curl_setopt_array($curl, [
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'x-goog-api-key: ' . $api_key],
    CURLOPT_POSTFIELDS => json_encode($request),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 30
  ]);

  $response = curl_exec($curl);
  $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);

  $data = is_string($response) ? json_decode($response, true) : null;
  $funny_comment = $data['candidates'][0]['content']['parts'][0]['text'] ?? null;
  if ($status < 200 || $status >= 300 || !$funny_comment) {
    throw new RuntimeException($data['error']['message'] ?? 'Gemini could not rewrite the comment. Check your API key and model name.');
  }

  return trim($funny_comment);
}