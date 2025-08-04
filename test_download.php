<?php
// Teste simples para verificar se o yt-dlp está funcionando

$ytdlp_path = __DIR__ . '/yt-dlp.exe';

echo "=== TESTE DO YT-DLP ===\n\n";

// Verificar se o arquivo existe
if (file_exists($ytdlp_path)) {
    echo "✅ yt-dlp.exe encontrado!\n";
} else {
    echo "❌ yt-dlp.exe NÃO encontrado!\n";
    exit(1);
}

// Testar versão
echo "Testando versão...\n";
$version_output = shell_exec('"' . $ytdlp_path . '" --version 2>&1');
echo "Versão: " . trim($version_output) . "\n\n";

// Testar com URL de exemplo
echo "Testando extração de informações...\n";
$test_url = "https://www.youtube.com/watch?v=dQw4w9WgXcQ";
$info_command = '"' . $ytdlp_path . '" --dump-json --no-download "' . $test_url . '" 2>&1';

echo "Comando: " . $info_command . "\n";
$info_output = shell_exec($info_command);

if ($info_output) {
    $info = json_decode($info_output, true);
    if ($info && isset($info['title'])) {
        echo "✅ Extração funcionando!\n";
        echo "Título: " . $info['title'] . "\n";
        echo "Duração: " . ($info['duration'] ?? 'N/A') . " segundos\n";
        echo "Uploader: " . ($info['uploader'] ?? 'N/A') . "\n";
    } else {
        echo "❌ Falha na extração de informações\n";
        echo "Output: " . substr($info_output, 0, 500) . "\n";
    }
} else {
    echo "❌ Nenhuma saída do comando\n";
}

echo "\n=== FIM DO TESTE ===\n";
?>
