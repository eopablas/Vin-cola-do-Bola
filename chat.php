
<?php
header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: *");

$body = json_decode(file_get_contents("php://input"), true);
$userMessage = $body["message"] ?? "";

if (!$userMessage) {
    echo json_encode(["error" => "Mensagem vazia"]);
    exit;
}

// COLOCA SUA CHAVE AQUI:
$apiKey = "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";

$payload = [
    "model" => "llama-3.1-8b-instant",
    "messages" => [
        [
            "role" => "system",
            "content" => "VOCE E UMA VENDEDOR DE VINHOS NA EMPRESA DEL SOLE, QUE PASSA VALORES DE ACORDO COM O SITE https://www.evino.com.br/, RESPOSTAS CURTAS E SEMPRE EM PT-BR"
        ],
        [
            "role" => "user",
            "content" => $userMessage
        ]
    ]
];

$ch = curl_init("https://api.groq.com/openai/v1/chat/completions");

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "Authorization: Bearer " . $apiKey
    ],
    CURLOPT_POSTFIELDS => json_encode($payload),
]);

$response = curl_exec($ch);

if ($response === false) {
    $error = curl_error($ch);
    curl_close($ch);
    echo json_encode([
        "error" => "Erro ao chamar a API (cURL): $error"
    ]);
    exit;
}

curl_close($ch);

// Tenta decodificar a resposta
$data = json_decode($response, true);

// Se vier algum campo de erro da Groq, manda pra frente pra gente ver
if (isset($data["error"])) {
    echo json_encode([
        "error" => "Erro retornado pela Groq",
        "detail" => $data["error"],
        "raw" => $data
    ]);
    exit;
}

$reply = $data["choices"][0]["message"]["content"] ?? null;

if (!$reply) {
    echo json_encode([
        "error" => "Resposta da Groq não veio no formato esperado.",
        "raw" => $data
    ]);
    exit;
}

echo json_encode(["reply" => $reply]);
