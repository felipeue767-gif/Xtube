@echo off
echo ========================================
echo    YouTube Downloader - Verificacao
echo ========================================
echo.

echo Verificando XAMPP...
if exist "C:\xampp\apache\bin\httpd.exe" (
    echo XAMPP encontrado em C:\xampp\
) else (
    echo [AVISO] XAMPP nao encontrado no local padrao.
    echo Certifique-se de que o XAMPP esta instalado e rodando.
)

echo.
echo Verificando PHP...
php --version >nul 2>&1
if %errorlevel% neq 0 (
    echo [AVISO] PHP nao encontrado no PATH.
    echo Isso e normal se voce usa apenas o XAMPP.
) else (
    echo PHP encontrado!
    php --version
)

echo.
echo Verificando yt-dlp.exe...
if exist "yt-dlp.exe" (
    echo yt-dlp.exe encontrado!
    yt-dlp.exe --version
    if %errorlevel% equ 0 (
        echo yt-dlp.exe funcionando corretamente!
    ) else (
        echo [ERRO] yt-dlp.exe nao esta funcionando.
    )
) else (
    echo [ERRO] yt-dlp.exe nao encontrado!
    echo Baixando yt-dlp.exe...
    powershell -Command "Invoke-WebRequest -Uri 'https://github.com/yt-dlp/yt-dlp/releases/latest/download/yt-dlp.exe' -OutFile 'yt-dlp.exe'"
    if %errorlevel% equ 0 (
        echo yt-dlp.exe baixado com sucesso!
    ) else (
        echo [ERRO] Falha ao baixar yt-dlp.exe
    )
)

echo.
echo Verificando permissoes da pasta downloads...
if exist "downloads" (
    echo Pasta downloads ja existe.
) else (
    echo Criando pasta downloads...
    mkdir downloads
    if %errorlevel% equ 0 (
        echo Pasta downloads criada com sucesso!
    ) else (
        echo [ERRO] Nao foi possivel criar a pasta downloads.
    )
)

echo.
echo ========================================
echo    Verificacao concluida!
echo ========================================
echo.
if exist "yt-dlp.exe" (
    echo MODO COMPLETO ATIVO:
    echo - Downloads reais de videos do YouTube
    echo - Multiplos formatos: MP4, MP3, WebM
    echo - Varias qualidades disponiveis
    echo - Funciona sem Python ou dependencias
) else (
    echo MODO DEMONSTRACAO ATIVO:
    echo - Gera arquivos de demonstracao
    echo - Para downloads reais, execute este script novamente
)
echo.
echo Para usar:
echo 1. Certifique-se de que o XAMPP esta rodando
echo 2. Acesse http://localhost/n/
echo 3. Cole qualquer URL do YouTube e teste!
echo.
pause
