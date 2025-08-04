<?php
// Teste específico para download MP3
$ytdlp_path = __DIR__ . '/yt-dlp.exe';

if (!file_exists($ytdlp_path)) {
    die("yt-dlp.exe não encontrado!\n");
}

echo "=== TESTE MP3 ===\n\n";

// URL de teste
$test_url = "https://www.youtube.com/watch?v=dQw4w9WgXcQ";
$output_dir = __DIR__ . '/downloads/';

if (!file_exists($output_dir)) {
    mkdir($output_dir, 0755, true);
}

$timestamp = time();
$random = mt_rand(1000, 9999);
$output_template = $output_dir . $timestamp . '_' . $random . '_%(title)s.m4a';

echo "Testando comando MP3...\n";
echo "URL: $test_url\n";
echo "Output: $output_template\n\n";

// Comando 1: Novo formato (áudio direto)
$command1 = sprintf(
    '"%s" -f "bestaudio[ext=m4a]/bestaudio[ext=webm]/bestaudio" -o %s %s 2>&1',
    $ytdlp_path,
    escapeshellarg($output_template),
    escapeshellarg($test_url)
);

echo "Comando 1: $command1\n\n";
echo "Executando...\n";

$output1 = [];
$return_var1 = 0;
exec($command1, $output1, $return_var1);

echo "Return code: $return_var1\n";
echo "Output:\n" . implode("\n", $output1) . "\n\n";

if ($return_var1 === 0) {
    $pattern = $output_dir . $timestamp . '_' . $random . '_*.m4a';
    $files = glob($pattern);
    if (!empty($files)) {
        echo "✅ SUCESSO! Arquivo criado: " . basename($files[0]) . "\n";
        echo "Tamanho: " . filesize($files[0]) . " bytes\n";
    } else {
        echo "❌ Arquivo não encontrado com pattern: $pattern\n";
    }
} else {
    echo "❌ FALHOU! Tentando comando alternativo...\n\n";
    
    // Comando 2: Alternativo
    $command2 = sprintf(
        '"%s" --extract-audio --audio-format mp3 --prefer-ffmpeg -o %s %s 2>&1',
        $ytdlp_path,
        escapeshellarg($output_template),
        escapeshellarg($test_url)
    );
    
    echo "Comando 2: $command2\n\n";
    
    $output2 = [];
    $return_var2 = 0;
    exec($command2, $output2, $return_var2);
    
    echo "Return code: $return_var2\n";
    echo "Output:\n" . implode("\n", $output2) . "\n\n";
    
    if ($return_var2 === 0) {
        $pattern = $output_dir . $timestamp . '_' . $random . '_*.mp3';
        $files = glob($pattern);
        if (!empty($files)) {
            echo "✅ SUCESSO com comando alternativo! Arquivo: " . basename($files[0]) . "\n";
        } else {
            echo "❌ Ainda assim falhou\n";
        }
    } else {
        echo "❌ Ambos comandos falharam\n";
    }
}

echo "\n=== FIM DO TESTE ===\n";
?>
