# YouTube Downloader

Uma ferramenta simples e moderna para baixar vídeos do YouTube usando yt-dlp.

## 🚀 Instalação e Configuração

### Pré-requisitos

1. **PHP 7.4+** (já disponível no XAMPP)
2. **XAMPP rodando** (Apache)

### Instalação Simples (Modo Demonstração)

1. **Execute o verificador**:
   ```bash
   install.bat
   ```

2. **Inicie o XAMPP** e acesse: `http://localhost/n/`

3. **Pronto!** A aplicação funciona em modo demonstração

### Para Downloads Reais (Opcional)

Se quiser downloads reais de vídeos, instale o yt-dlp:

1. **Instalar Python**: https://www.python.org/downloads/
2. **Instalar yt-dlp**:
   ```bash
   pip install yt-dlp
   ```
3. **Trocar backend**: Renomeie `download.php` para `download_demo.php` e `download_simple.php` para `download.php`

## 📁 Estrutura do Projeto

```
youtube-downloader/
├── index.php              # Interface principal
├── download_simple.php    # Backend PHP puro (modo demonstração)
├── download.php          # Backend com yt-dlp (downloads reais)
├── script.js             # JavaScript para interações
├── install.bat           # Script de verificação
├── downloads/            # Pasta para arquivos (criada automaticamente)
└── README.md             # Este arquivo
```

## 🎨 Design

- **Paleta de cores profissional**: Slate (cinza escuro), Red (vermelho) e tons neutros
- **Design minimalista moderno** com elementos comerciais
- **Responsivo** para desktop e mobile
- **Animações suaves** e feedback visual

## 🔧 Funcionalidades

- ✅ Download de vídeos em MP4, WebM
- ✅ Extração de áudio em MP3
- ✅ Múltiplas qualidades (360p, 480p, 720p, melhor, menor)
- ✅ Interface intuitiva com drag & drop de URLs
- ✅ Progresso visual do download
- ✅ Limpeza automática de arquivos antigos (1 hora)
- ✅ Validação de URLs do YouTube
- ✅ Botão para colar da área de transferência

## 🚀 Como Usar

1. Acesse `http://localhost/n/` no seu navegador
2. Cole o link do YouTube no campo de URL
3. Escolha a qualidade e formato desejados
4. Clique em "Baixar Vídeo"
5. Aguarde o processamento
6. Baixe o arquivo quando estiver pronto

## 🛠️ Solução de Problemas

### Erro: "yt-dlp não está instalado"
```bash
pip install --upgrade yt-dlp
```

### Erro de permissões
- No Windows: Execute o XAMPP como administrador
- No Linux/Mac: `chmod 755 /caminho/para/projeto`

### Vídeo não baixa
- Verifique se a URL é válida
- Alguns vídeos podem ter restrições de download
- Tente com outro vídeo

### Performance lenta
- Vídeos em alta qualidade demoram mais
- Verifique sua conexão com a internet

## 📝 Notas Importantes

- **Respeite direitos autorais**: Use apenas para conteúdo que você tem permissão para baixar
- **Arquivos temporários**: São automaticamente removidos após 1 hora
- **Limitações**: Alguns vídeos podem ter restrições do YouTube

## 🔄 Atualizações

Para manter o yt-dlp atualizado:
```bash
pip install --upgrade yt-dlp
```

## 📞 Suporte

Se encontrar problemas:
1. Verifique se o yt-dlp está atualizado
2. Confirme que o PHP tem permissões de escrita
3. Teste com diferentes URLs do YouTube
