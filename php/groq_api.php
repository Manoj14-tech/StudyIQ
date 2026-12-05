````php
<?php

require_once __DIR__ . "/api_config.php";

/*
|--------------------------------------------------------------------------
| Generate Quiz using Groq API
|--------------------------------------------------------------------------
*/

function generateQuiz($studyText, $difficulty, $questionCount)
{
    $studyText = preg_replace('/\s+/', ' ', trim($studyText));

    if ($studyText === "") {
        error_log("StudyIQ: Empty study material.");
        return false;
    }

    if (!function_exists("curl_init")) {
        error_log("StudyIQ: PHP cURL extension is not enabled.");
        return false;
    }

    if (!defined("GROQ_API_KEY") || trim(GROQ_API_KEY) === "") {
        error_log("StudyIQ: Groq API key is missing.");
        return false;
    }

    if (!defined("GROQ_API_URL") || !defined("GROQ_MODEL")) {
        error_log("StudyIQ: Groq configuration is incomplete.");
        return false;
    }

    $questionCount = max(1, min(30, (int) $questionCount));

    $allowedDifficulties = ["Easy", "Medium", "Hard"];

    if (!in_array($difficulty, $allowedDifficulties, true)) {
        $difficulty = "Medium";
    }

    // Limit the input to control request size.
    if (function_exists("mb_strlen") && mb_strlen($studyText) > 5000) {
        $studyText = mb_substr($studyText, 0, 5000);
    } elseif (strlen($studyText) > 5000) {
        $studyText = substr($studyText, 0, 5000);
    }

    $prompt = <<<PROMPT
Generate exactly {$questionCount} multiple-choice questions based ONLY on the study material below.

Difficulty: {$difficulty}

STUDY MATERIAL:
{$studyText}

Return only a valid JSON object in this exact structure:
{
  "questions": [
    {
      "question": "Question text",
      "option_a": "First option",
      "option_b": "Second option",
      "option_c": "Third option",
      "option_d": "Fourth option",
      "correct_answer": "A",
      "explanation": "Explanation of the correct answer"
    }
  ]
}

Requirements:
- Generate exactly {$questionCount} questions.
- Every question must have four non-empty options.
- correct_answer must be exactly A, B, C, or D.
- Explanations should be concise and educational.
- Avoid duplicate questions.
- Do not invent facts absent from the study material.
- Do not include Markdown, comments, or text outside the JSON.
PROMPT;

    $request = [
        "model" => GROQ_MODEL,
        "messages" => [
            [
                "role" => "system",
                "content" => "You generate educational multiple-choice quizzes. Return only valid JSON."
            ],
            [
                "role" => "user",
                "content" => $prompt
            ]
        ],
        "temperature" => 0.3,
        "max_tokens" => 4096,
        "stream" => false
    ];

    $payload = json_encode(
        $request,
        JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
    );

    if ($payload === false) {
        error_log("StudyIQ: Failed to encode Groq request.");
        return false;
    }

    $ch = curl_init(GROQ_API_URL);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            "Content-Type: application/json",
            "Authorization: Bearer " . trim(GROQ_API_KEY)
        ],
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_CONNECTTIMEOUT => 15,
        CURLOPT_TIMEOUT => 120
    ]);

    $response = curl_exec($ch);
    $curlError = curl_error($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);

    curl_close($ch);

    if ($response === false) {
        error_log("StudyIQ Groq connection error: " . $curlError);
        return false;
    }

    if ($httpCode < 200 || $httpCode >= 300) {
        // Log the response for server-side debugging.
        error_log(
            "StudyIQ Groq HTTP " . $httpCode . ": " .
            substr($response, 0, 2000)
        );

        return false;
    }

    $result = json_decode($response, true);

    if (
        !is_array($result) ||
        !isset($result["choices"][0]["message"]["content"])
    ) {
        error_log("StudyIQ: Unexpected Groq API response.");
        return false;
    }

    $text = trim($result["choices"][0]["message"]["content"]);

    // Remove optional Markdown fences.
    $text = preg_replace('/^\s*```(?:json)?\s*/i', '', $text);
    $text = preg_replace('/\s*```\s*$/', '', $text);
    $text = trim($text);

    $decoded = json_decode($text, true);

    if (
        json_last_error() !== JSON_ERROR_NONE ||
        !is_array($decoded) ||
        !isset($decoded["questions"]) ||
        !is_array($decoded["questions"])
    ) {
        error_log(
            "StudyIQ: Invalid quiz JSON: " .
            json_last_error_msg()
        );

        return false;
    }

    return $text;
}

?>
````
