<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Função para extrair ID do vídeo do YouTube
function extractVideoId($url) {
    preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $url, $matches);
    return isset($matches[1]) ? $matches[1] : false;
}

// Função para validar URL do YouTube
function isValidYouTubeUrl($url) {
    return preg_match('/^(https?:\/\/)?(www\.)?(youtube\.com\/(watch\?v=|embed\/|v\/)|youtu\.be\/)[\w-]+/', $url);
}

// Função para obter informações do vídeo via API do YouTube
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
                'thumbnail' => $data['thumbnail_url'] ?? '',
                'duration' => null // oEmbed não fornece duração
            ];
        }
    }
    return false;
}

// Função para obter informações detalhadas usando yt-dlp
function getDetailedVideoInfo($url) {
    $ytdlp_path = __DIR__ . '/yt-dlp.exe';
    
    if (!file_exists($ytdlp_path)) {
        return false;
    }

    // Comando para obter informações em JSON
    $command = sprintf(
        '"%s" --dump-json --no-download %s 2>&1',
        $ytdlp_path,
        escapeshellarg($url)
    );

    $output = shell_exec($command);
    
    if ($output) {
        // Tentar extrair JSON da saída
        $lines = explode("\n", $output);
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line && $line[0] === '{') {
                $data = json_decode($line, true);
                if ($data && isset($data['title'])) {
                    return [
                        'title' => $data['title'],
                        'author' => $data['uploader'] ?? $data['channel'] ?? 'Unknown',
                        'thumbnail' => $data['thumbnail'] ?? '',
                        'duration' => $data['duration'] ?? null
                    ];
                }
            }
        }
    }
    
    return false;
}

// Processar requisição
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $action = $_POST['action'] ?? '';
        $url = $_POST['url'] ?? '';

        if ($action !== 'get_info') {
            throw new Exception('Ação inválida');
        }

        if (empty($url)) {
            throw new Exception('URL é obrigatória');
        }

        if (!isValidYouTubeUrl($url)) {
            throw new Exception('URL do YouTube inválida');
        }

        $video_id = extractVideoId($url);
        if (!$video_id) {
            throw new Exception('Não foi possível extrair ID do vídeo');
        }

        // Tentar obter informações detalhadas primeiro
        $video_info = getDetailedVideoInfo($url);
        
        // Se falhar, usar oEmbed como fallback
        if (!$video_info) {
            $video_info = getVideoInfo($video_id);
        }

        if (!$video_info) {
            throw new Exception('Não foi possível obter informações do vídeo');
        }

        echo json_encode([
            'success' => true,
            'data' => $video_info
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
