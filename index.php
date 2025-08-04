<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VidGrab - Download de Vídeos</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand-dark': '#0a0a0a',
                        'brand-gray': '#1a1a1a',
                        'brand-accent': '#ff6b35',
                        'brand-text': '#e5e5e5'
                    },
                    fontFamily: {
                        'display': ['Inter', 'system-ui', 'sans-serif'],
                        'mono': ['JetBrains Mono', 'monospace']
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        .glass-effect {
            backdrop-filter: blur(20px);
            background: rgba(26, 26, 26, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .glow-effect {
            box-shadow: 0 0 30px rgba(255, 107, 53, 0.3);
        }
        .text-shadow {
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
        }
        .fire-glow {
            animation: fireGlow 3s ease-in-out infinite;
        }
        @keyframes fireGlow {
            0%, 100% {
                filter: drop-shadow(0 0 8px rgba(255, 107, 53, 0.4));
            }
            50% {
                filter: drop-shadow(0 0 12px rgba(255, 107, 53, 0.6)) drop-shadow(0 0 20px rgba(239, 68, 68, 0.3));
            }
        }
    </style>
</head>
<body class="bg-brand-dark text-brand-text font-display antialiased overflow-x-hidden">
    <!-- Background Pattern -->
    <div class="fixed inset-0 opacity-5">
        <div class="absolute inset-0" style="background-image: radial-gradient(circle at 25% 25%, #ff6b35 0%, transparent 50%), radial-gradient(circle at 75% 75%, #ff6b35 0%, transparent 50%);"></div>
    </div>

    <!-- Navigation -->
    <nav class="relative z-10 px-6 py-4">
        <div class="flex items-center justify-between max-w-7xl mx-auto">
            <div class="flex items-center">
                <span class="font-bold text-2xl bg-gradient-to-r from-orange-500 to-red-500 bg-clip-text text-transparent fire-glow">XTube</span>
            </div>
            <div class="hidden md:flex items-center space-x-8 text-sm">
                <a href="#" class="text-brand-text/70 hover:text-brand-accent transition-colors">Como usar</a>
                <a href="#" class="text-brand-text/70 hover:text-brand-accent transition-colors">Formatos</a>
                <a href="#" class="text-brand-text/70 hover:text-brand-accent transition-colors">FAQ</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="relative z-10 px-6 pt-16 pb-24">
        <div class="max-w-4xl mx-auto">
            <!-- Hero Section -->
            <div class="text-center mb-16">
                <h1 class="text-6xl md:text-7xl font-bold leading-tight mb-6 text-shadow">
                    Baixe qualquer<br>
                    <span class="text-brand-accent">vídeo</span> do<br>
                    YouTube
                </h1>
                <p class="text-xl text-brand-text/80 max-w-2xl mx-auto leading-relaxed">
                    Cole o Link de um vídeo do Youtube e baixe ele em MP4 ou Áudio.
                </p>
            </div>

            <!-- Download Form -->
            <div class="glass-effect rounded-2xl p-8 mb-12">
                <form id="downloadForm" class="space-y-8">
                    <!-- URL Input -->
                    <div class="space-y-3">
                        <label for="url" class="block text-sm font-medium text-brand-text/90 uppercase tracking-wide">
                            Cole o link aqui
                        </label>
                        <div class="relative group">
                            <input
                                type="url"
                                id="url"
                                name="url"
                                placeholder="https://youtube.com/watch?v=..."
                                class="w-full px-6 py-4 bg-brand-gray/50 border border-white/10 rounded-xl focus:border-brand-accent focus:outline-none transition-all text-lg text-brand-text placeholder-brand-text/40 font-mono"
                                required
                            >
                            <button
                                type="button"
                                id="pasteBtn"
                                class="absolute right-4 top-1/2 transform -translate-y-1/2 text-brand-text/50 hover:text-brand-accent transition-colors p-2"
                                title="Colar link"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                </svg>
                            </button>
                        </div>

                        <!-- Video Preview -->
                        <div id="videoPreview" class="hidden mt-4 p-4 bg-brand-gray/30 rounded-xl border border-white/5">
                            <div class="flex items-start space-x-4">
                                <img id="videoThumbnail" src="" alt="Thumbnail" class="w-32 h-24 object-cover rounded-lg">
                                <div class="flex-1 min-w-0">
                                    <h4 id="videoTitle" class="font-medium text-brand-text truncate"></h4>
                                    <p id="videoAuthor" class="text-sm text-brand-text/60 mt-1"></p>
                                    <p id="videoDuration" class="text-xs text-brand-text/50 mt-1"></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Options Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Format Selection -->
                        <div class="space-y-3">
                            <label class="block text-sm font-medium text-brand-text/90 uppercase tracking-wide">
                                Que tipo de arquivo?
                            </label>
                            <div class="space-y-2">
                                <label class="flex items-center p-4 bg-brand-gray/30 rounded-lg border border-white/5 hover:border-brand-accent/30 transition-colors cursor-pointer">
                                    <input type="radio" name="format" value="mp4" checked class="sr-only">
                                    <div class="w-4 h-4 border-2 border-brand-accent rounded-full mr-3 flex items-center justify-center">
                                        <div class="w-2 h-2 bg-brand-accent rounded-full opacity-100"></div>
                                    </div>
                                    <div>
                                        <div class="font-medium">MP4</div>
                                        <div class="text-xs text-brand-text/60">Vídeo normal</div>
                                    </div>
                                </label>
                                <label class="flex items-center p-4 bg-brand-gray/30 rounded-lg border border-white/5 hover:border-brand-accent/30 transition-colors cursor-pointer">
                                    <input type="radio" name="format" value="mp3" class="sr-only">
                                    <div class="w-4 h-4 border-2 border-white/30 rounded-full mr-3 flex items-center justify-center">
                                        <div class="w-2 h-2 bg-brand-accent rounded-full opacity-0"></div>
                                    </div>
                                    <div>
                                        <div class="font-medium">Áudio</div>
                                        <div class="text-xs text-brand-text/60">Só o áudio</div>
                                    </div>
                                </label>

                            </div>
                        </div>

                        <!-- Quality Selection -->
                        <div class="space-y-3 md:col-span-2">
                            <label class="block text-sm font-medium text-brand-text/90 uppercase tracking-wide">
                                Qualidade do vídeo
                            </label>
                            <select
                                id="quality"
                                name="quality"
                                class="w-full px-4 py-3 bg-brand-gray/50 border border-white/10 rounded-lg focus:border-brand-accent focus:outline-none transition-all text-brand-text"
                            >
                                <option value="best">🔥 Melhor qualidade disponível</option>
                                <option value="720p">📺 720p HD (Recomendado)</option>
                                <option value="480p">📱 480p (Mobile)</option>
                                <option value="360p">⚡ 360p (Rápido)</option>
                                <option value="worst">💾 Menor tamanho</option>
                            </select>
                        </div>
                    </div>

                    <!-- Download Button -->
                    <button
                        type="submit"
                        id="downloadBtn"
                        class="group relative w-full bg-gradient-to-r from-brand-accent to-orange-500 hover:from-orange-500 hover:to-brand-accent text-brand-dark font-semibold py-4 px-8 rounded-xl transition-all duration-300 glow-effect text-lg"
                    >
                        <span class="flex items-center justify-center">
                            <svg class="w-5 h-5 mr-3 group-hover:animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Iniciar Download
                        </span>
                    </button>
                </form>
            </div>

            <!-- Progress Section -->
            <div id="progressSection" class="glass-effect rounded-2xl p-8 hidden">
                <div class="flex items-center space-x-6">
                    <div class="flex-shrink-0">
                        <div class="w-16 h-16 border-4 border-brand-accent/30 border-t-brand-accent rounded-full animate-spin"></div>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-xl font-semibold text-brand-text mb-2">Baixando o vídeo</h3>
                        <p class="text-brand-text/70 mb-4">Só um minutinho, estamos preparando seu arquivo</p>
                        <div class="w-full bg-brand-gray/50 rounded-full h-2 overflow-hidden">
                            <div id="progressBar" class="bg-gradient-to-r from-brand-accent to-orange-500 h-2 rounded-full transition-all duration-500 ease-out" style="width: 0%"></div>
                        </div>
                        <p id="progressText" class="text-sm text-brand-text/60 mt-3 font-mono">Começando...</p>
                    </div>
                </div>
            </div>

            <!-- Result Section -->
            <div id="resultSection" class="glass-effect rounded-2xl p-8 hidden">
                <div class="flex items-start space-x-6">
                    <div class="flex-shrink-0">
                        <img id="resultThumbnail" src="" alt="Video thumbnail" class="w-32 h-24 object-cover rounded-lg">
                    </div>
                    <div class="flex-1">
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <h3 id="resultTitle" class="text-xl font-semibold text-brand-text mb-1">Prontinho!</h3>
                                <p id="resultAuthor" class="text-sm text-brand-text/60"></p>
                            </div>
                            <svg class="w-6 h-6 text-green-400 flex-shrink-0 ml-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <p class="text-brand-text/70 mb-6">Seu arquivo está pronto, é só clicar para baixar</p>
                        <a
                            id="downloadLink"
                            href="#"
                            class="inline-flex items-center bg-gradient-to-r from-green-500 to-emerald-500 hover:from-emerald-500 hover:to-green-500 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-300"
                            download
                        >
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Baixar Agora
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="relative z-10 px-6 py-12 border-t border-white/5">
        <div class="max-w-4xl mx-auto">
            <div class="flex justify-center items-center">
                <span class="text-brand-text/60 text-sm bg-gradient-to-r from-orange-500 to-red-500 bg-clip-text text-transparent">XTube © 2025</span>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
    <script>
        // Radio button interactions
        document.querySelectorAll('input[name="format"]').forEach(radio => {
            radio.addEventListener('change', function() {
                document.querySelectorAll('input[name="format"]').forEach(r => {
                    const indicator = r.parentElement.querySelector('.w-2.h-2');
                    const border = r.parentElement.querySelector('.w-4.h-4');
                    if (r.checked) {
                        indicator.classList.remove('opacity-0');
                        indicator.classList.add('opacity-100');
                        border.classList.remove('border-white/30');
                        border.classList.add('border-brand-accent');
                    } else {
                        indicator.classList.remove('opacity-100');
                        indicator.classList.add('opacity-0');
                        border.classList.remove('border-brand-accent');
                        border.classList.add('border-white/30');
                    }
                });
            });
        });
    </script>
</body>
</html>
