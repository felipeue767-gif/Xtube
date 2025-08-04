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

// Função para obter informações do vídeo via API do YouTube
function getVideoInfo($video_id) {
    // Usando uma API pública simples para obter informações básicas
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

// Função para verificar se yt-dlp.exe está disponível
function checkYtDlpExe() {
    $ytdlp_path = __DIR__ . '/yt-dlp.exe';
    return file_exists($ytdlp_path) && is_executable($ytdlp_path);
}

// Função para baixar vídeo usando yt-dlp.exe local
function downloadVideo($url, $quality, $format, $output_dir) {
    $ytdlp_path = __DIR__ . '/yt-dlp.exe';

    if (!checkYtDlpExe()) {
        return false;
    }

    // Gerar nome único para o arquivo
    $timestamp = time();
    $random = mt_rand(1000, 9999);

    // Configurar formato baseado na seleção
    $format_option = '';
    switch ($format) {
        case 'mp3':
            // Baixar diretamente em formato de áudio sem conversão
            $format_option = '-f "bestaudio[ext=m4a]/bestaudio[ext=webm]/bestaudio"';
            $extension = 'm4a'; // Usar m4a que é áudio nativo, não precisa FFmpeg
            break;
        case 'mp4':
            switch ($quality) {
                case 'best':
                    $format_option = '-f "best[ext=mp4]"';
                    break;
                case '720p':
                    $format_option = '-f "best[height<=720][ext=mp4]"';
                    break;
                case '480p':
                    $format_option = '-f "best[height<=480][ext=mp4]"';
                    break;
                case '360p':
                    $format_option = '-f "best[height<=360][ext=mp4]"';
                    break;
                case 'worst':
                    $format_option = '-f "worst[ext=mp4]"';
                    break;
            }
            $extension = 'mp4';
            break;
        case 'webm':
            $format_option = '-f "best[ext=webm]"';
            $extension = 'webm';
            break;
    }

    // Template de saída
    $output_template = $output_dir . $timestamp . '_' . $random . '_%(title)s.' . $extension;

    // Comando yt-dlp
    $command = sprintf(
        '"%s" %s -o %s %s 2>&1',
        $ytdlp_path,
        $format_option,
        escapeshellarg($output_template),
        escapeshellarg($url)
    );

    // Executar comando
    $output = [];
    $return_var = 0;
    exec($command, $output, $return_var);

    if ($return_var === 0) {
        // Encontrar arquivo baixado
        $pattern = $output_dir . $timestamp . '_' . $random . '_*.' . $extension;
        $files = glob($pattern);

        if (!empty($files)) {
            return $files[0]; // Retorna o primeiro arquivo encontrado
        }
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

        // Verificar se yt-dlp.exe está disponível
        if (!checkYtDlpExe()) {
            throw new Exception('yt-dlp.exe não encontrado. Certifique-se de que o arquivo está na pasta do projeto.');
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

        // Baixar vídeo
        $downloaded_file = downloadVideo($url, $quality, $format, $downloads_dir);
        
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
            'thumbnail' => $video_info['thumbnail'] ?? '',
            'duration' => $video_info['duration'] ?? 0,
            'file_size' => filesize($downloaded_file)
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
