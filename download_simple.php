<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Configurações
$downloads_dir = __DIR__ . '/downloads/';
$max_file_age = 3600; // 1 hora em segundos

// Criar diretório de downloads se não existir
if (!file_exists($downloads_dir)) {
    mkdir($downloads_dir, 0755, true);
}

// Função para limpar arquivos antigos
function cleanOldFiles($dir, $max_age) {
    $files = glob($dir . '*');
    foreach ($files as $file) {
        if (is_file($file) && (time() - filemtime($file)) > $max_age) {
            unlink($file);
        }
    }
}

// Função para validar URL do YouTube
function isValidYouTubeUrl($url) {
    return preg_match('/^(https?:\/\/)?(www\.)?(youtube\.com\/(watch\?v=|embed\/|v\/)|youtu\.be\/)[\w-]+/', $url);
}

// Função para sanitizar nome do arquivo
function sanitizeFilename($filename) {
    $filename = preg_replace('/[^a-zA-Z0-9\-_\.]/', '_', $filename);
    $filename = preg_replace('/_+/', '_', $filename);
    return trim($filename, '_');
}

// Função para extrair ID do vídeo do YouTube
function extractVideoId($url) {
    preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $url, $matches);
    return isset($matches[1]) ? $matches[1] : false;
}

// Função para obter informações do vídeo
function getVideoInfo($video_id) {
    $api_url = "https://www.youtube.com/oembed?url=https://www.youtube.com/watch?v=" . $video_id . "&format=json";
    
    $context = stream_context_create([
        'http' => [
            'timeout' => 10,
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
        ]
    ]);
    
    $response = @file_get_contents($api_url, false, $context);
    if ($response) {
        $data = json_decode($response, true);
        if ($data && isset($data['title'])) {
            return [
                'title' => $data['title'],
                'author' => $data['author_name'] ?? 'Unknown',
                'thumbnail' => $data['thumbnail_url'] ?? ''
            ];
        }
    }
    return false;
}

// Função simplificada para "simular" download (para demonstração)
function downloadVideoSimple($url, $quality, $format, $output_dir) {
    $video_id = extractVideoId($url);
    if (!$video_id) {
        return false;
    }

    $video_info = getVideoInfo($video_id);
    $title = $video_info ? sanitizeFilename($video_info['title']) : 'video_' . $video_id;
    
    // Gerar nome único para o arquivo
    $timestamp = time();
    $random = mt_rand(1000, 9999);
    
    // Determinar extensão
    $extension = ($format === 'mp3') ? 'mp3' : 'mp4';
    $filename = $timestamp . '_' . $random . '_' . $title . '.' . $extension;
    $output_path = $output_dir . $filename;

    // Para demonstração, vamos criar um arquivo de texto com as informações
    // Em produção real, aqui você integraria com uma API de download real
    $demo_content = "=== YOUTUBE DOWNLOADER DEMO ===\n\n";
    $demo_content .= "Video ID: " . $video_id . "\n";
    $demo_content .= "Title: " . ($video_info['title'] ?? 'Unknown') . "\n";
    $demo_content .= "Author: " . ($video_info['author'] ?? 'Unknown') . "\n";
    $demo_content .= "Quality: " . $quality . "\n";
    $demo_content .= "Format: " . $format . "\n";
    $demo_content .= "URL: " . $url . "\n\n";
    $demo_content .= "Este é um arquivo de demonstração.\n";
    $demo_content .= "Para downloads reais, você precisaria integrar com:\n";
    $demo_content .= "- yt-dlp (Python)\n";
    $demo_content .= "- youtube-dl\n";
    $demo_content .= "- Ou uma API de terceiros\n\n";
    $demo_content .= "Data: " . date('Y-m-d H:i:s') . "\n";

    // Salvar arquivo de demonstração
    if (file_put_contents($output_path, $demo_content)) {
        return $output_path;
    }

    return false;
}

// Processar requisição
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Limpar arquivos antigos
        cleanOldFiles($downloads_dir, $max_file_age);

        // Validar dados de entrada
        $url = $_POST['url'] ?? '';
        $quality = $_POST['quality'] ?? 'best';
        $format = $_POST['format'] ?? 'mp4';

        if (empty($url)) {
            throw new Exception('URL é obrigatória');
        }

        if (!isValidYouTubeUrl($url)) {
            throw new Exception('URL do YouTube inválida');
        }

        // Obter informações do vídeo
        $video_id = extractVideoId($url);
        if (!$video_id) {
            throw new Exception('Não foi possível extrair ID do vídeo');
        }

        $video_info = getVideoInfo($video_id);
        if (!$video_info) {
            throw new Exception('Não foi possível obter informações do vídeo');
        }

        // "Baixar" vídeo (demonstração)
        $downloaded_file = downloadVideoSimple($url, $quality, $format, $downloads_dir);
        
        if (!$downloaded_file) {
            throw new Exception('Falha no download do vídeo');
        }

        // Preparar resposta
        $filename = basename($downloaded_file);
        $file_url = 'downloads/' . $filename;

        echo json_encode([
            'success' => true,
            'filename' => $filename,
            'file_url' => $file_url,
            'title' => $video_info['title'] ?? 'Vídeo',
            'author' => $video_info['author'] ?? 'Unknown',
            'file_size' => filesize($downloaded_file),
            'demo' => true,
            'message' => 'Este é um arquivo de demonstração. Para downloads reais, configure yt-dlp ou uma API de terceiros.'
        ]);

    } catch (Exception $e) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }
} else {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'error' => 'Método não permitido'
    ]);
}
?>
