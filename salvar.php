<?php
header("Content-Type: application/json; charset=utf-8");

$arquivo = "cenario.json";

// Recebe o JSON enviado pelo JS
$input = json_decode(file_get_contents("php://input"), true);

// Cenário enviado (vem do JS: { cenario: "xinguara", ... })
$cenario = $input["cenario"] ?? null;

// Se não enviou cenário, retorna erro
if (!$cenario) {
    echo json_encode(["status" => "erro", "msg" => "Cenário não informado"]);
    exit;
}

// Remove a chave "cenario" do array antes de salvar
unset($input["cenario"]);

// Carrega os dados já existentes no arquivo
$dadosExistentes = [];
if (file_exists($arquivo)) {
    $dadosExistentes = json_decode(file_get_contents($arquivo), true);
    if (!is_array($dadosExistentes)) {
        $dadosExistentes = [];
    }
}

// Atualiza apenas o cenário escolhido
$dadosExistentes[$cenario] = $input;

// Salva de volta no arquivo
file_put_contents($arquivo, json_encode($dadosExistentes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo json_encode(["status" => "ok", "cenario" => $cenario]);
?>
