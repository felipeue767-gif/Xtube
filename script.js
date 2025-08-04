document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('downloadForm');
    const progressSection = document.getElementById('progressSection');
    const resultSection = document.getElementById('resultSection');
    const progressBar = document.getElementById('progressBar');
    const progressText = document.getElementById('progressText');
    const downloadLink = document.getElementById('downloadLink');
    const pasteBtn = document.getElementById('pasteBtn');
    const urlInput = document.getElementById('url');

    // Função para colar URL da área de transferência
    pasteBtn.addEventListener('click', async function() {
        try {
            const text = await navigator.clipboard.readText();
            if (text.includes('youtube.com') || text.includes('youtu.be')) {
                urlInput.value = text;
                urlInput.focus();
            } else {
                alert('O texto copiado não parece ser um link do YouTube');
            }
        } catch (err) {
            console.error('Erro ao acessar área de transferência:', err);
            alert('Não foi possível acessar a área de transferência. Cole manualmente.');
        }
    });

    // Validação de URL do YouTube
    function isValidYouTubeUrl(url) {
        const youtubeRegex = /^(https?:\/\/)?(www\.)?(youtube\.com\/(watch\?v=|embed\/|v\/)|youtu\.be\/)[\w-]+/;
        return youtubeRegex.test(url);
    }

    // Função para mostrar progresso simulado
    function simulateProgress() {
        let progress = 0;
        const interval = setInterval(() => {
            progress += Math.random() * 15;
            if (progress > 90) progress = 90;
            
            progressBar.style.width = progress + '%';
            
            if (progress < 30) {
                progressText.textContent = 'Analisando vídeo...';
            } else if (progress < 60) {
                progressText.textContent = 'Baixando conteúdo...';
            } else {
                progressText.textContent = 'Processando arquivo...';
            }
        }, 500);

        return interval;
    }

    // Submissão do formulário
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const url = urlInput.value.trim();
        const quality = document.getElementById('quality').value;

        // Validação
        if (!url) {
            alert('Por favor, insira uma URL');
            return;
        }

        if (!isValidYouTubeUrl(url)) {
            alert('Por favor, insira uma URL válida do YouTube');
            return;
        }

        // Esconder seções anteriores
        resultSection.classList.add('hidden');
        
        // Mostrar progresso
        progressSection.classList.remove('hidden');
        progressSection.scrollIntoView({ behavior: 'smooth' });
        
        // Simular progresso
        const progressInterval = simulateProgress();

        try {
            // Fazer requisição para o backend
            const formData = new FormData();
            formData.append('url', url);
            formData.append('quality', quality);

            // Obter formato selecionado dos radio buttons
            const selectedFormat = document.querySelector('input[name="format"]:checked').value;
            formData.append('format', selectedFormat);

            const response = await fetch('download.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            // Parar simulação de progresso
            clearInterval(progressInterval);
            progressBar.style.width = '100%';
            progressText.textContent = 'Concluído!';

            // Aguardar um pouco antes de mostrar resultado
            setTimeout(() => {
                progressSection.classList.add('hidden');
                
                if (result.success) {
                    downloadLink.href = result.file_url;
                    downloadLink.download = result.filename;

                    // Atualizar thumbnail e informações no resultado
                    const resultThumbnail = document.getElementById('resultThumbnail');
                    const resultTitle = document.getElementById('resultTitle');
                    const resultAuthor = document.getElementById('resultAuthor');

                    if (result.thumbnail) {
                        resultThumbnail.src = result.thumbnail;
                    }
                    if (result.title) {
                        resultTitle.textContent = result.title;
                    }
                    if (result.author) {
                        resultAuthor.textContent = result.author;
                    }

                    resultSection.classList.remove('hidden');
                    resultSection.scrollIntoView({ behavior: 'smooth' });
                } else {
                    alert('Erro: ' + (result.error || 'Falha no download'));
                }
            }, 1000);

        } catch (error) {
            clearInterval(progressInterval);
            progressSection.classList.add('hidden');
            console.error('Erro:', error);
            alert('Erro de conexão. Tente novamente.');
        }
    });

    // Função para buscar informações do vídeo
    async function fetchVideoInfo(url) {
        try {
            const formData = new FormData();
            formData.append('action', 'get_info');
            formData.append('url', url);

            const response = await fetch('video_info.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();
            if (result.success) {
                showVideoPreview(result.data);
            } else {
                hideVideoPreview();
            }
        } catch (error) {
            console.error('Erro ao buscar informações:', error);
            hideVideoPreview();
        }
    }

    // Função para mostrar preview do vídeo
    function showVideoPreview(videoData) {
        const preview = document.getElementById('videoPreview');
        const thumbnail = document.getElementById('videoThumbnail');
        const title = document.getElementById('videoTitle');
        const author = document.getElementById('videoAuthor');
        const duration = document.getElementById('videoDuration');

        thumbnail.src = videoData.thumbnail || '';
        title.textContent = videoData.title || 'Título não disponível';
        author.textContent = videoData.author || 'Autor desconhecido';
        duration.textContent = videoData.duration ? formatDuration(videoData.duration) : '';

        preview.classList.remove('hidden');
    }

    // Função para esconder preview do vídeo
    function hideVideoPreview() {
        const preview = document.getElementById('videoPreview');
        preview.classList.add('hidden');
    }

    // Função para formatar duração
    function formatDuration(seconds) {
        if (!seconds) return '';
        const mins = Math.floor(seconds / 60);
        const secs = seconds % 60;
        return `${mins}:${secs.toString().padStart(2, '0')}`;
    }

    // Auto-detectar URLs coladas no input
    urlInput.addEventListener('paste', function(e) {
        setTimeout(() => {
            const url = e.target.value;
            if (url && isValidYouTubeUrl(url)) {
                fetchVideoInfo(url);
            } else if (url) {
                alert('Por favor, cole um link válido do YouTube');
                hideVideoPreview();
            }
        }, 100);
    });

    // Detectar mudanças no input
    urlInput.addEventListener('input', function(e) {
        const url = e.target.value.trim();
        if (url && isValidYouTubeUrl(url)) {
            fetchVideoInfo(url);
        } else {
            hideVideoPreview();
        }
        resultSection.classList.add('hidden');
        progressSection.classList.add('hidden');
    });


});
