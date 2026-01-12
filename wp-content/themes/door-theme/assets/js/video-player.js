(function() {
    'use strict';
    
    // Инициализация после загрузки DOM
    document.addEventListener('DOMContentLoaded', initVideoPlayers);
    
    function initVideoPlayers() {
        const videoBlocks = document.querySelectorAll('.company-video-block__media');
        
        if (!videoBlocks.length) return;
        
        videoBlocks.forEach(initSinglePlayer);
    }
    
    function initSinglePlayer(block) {
        const video = block.querySelector('.company-video-block__video');
        const playButton = block.querySelector('.company-video-block__play-button');
        
        if (!video || !playButton) return;
        
        // Обработчик клика по кнопке воспроизведения
        playButton.addEventListener('click', function(e) {
            e.stopPropagation();
            togglePlayPause(video, block);
        });
        
        // Обработчик клика по самому видео
        video.addEventListener('click', function() {
            togglePlayPause(video, block);
        });
        
        // События видео
        video.addEventListener('play', function() {
            block.classList.add('is-playing');
        });
        
        video.addEventListener('pause', function() {
            block.classList.remove('is-playing');
        });
        
        video.addEventListener('ended', function() {
            block.classList.remove('is-playing');
        });
        
        // Обработка ошибок загрузки
        video.addEventListener('error', function() {
            console.error('Ошибка загрузки видео:', video.src);
        });
    }
    
    function togglePlayPause(video, block) {
        if (video.paused) {
            video.play().catch(function(error) {
                console.error('Не удалось воспроизвести видео:', error);
            });
        } else {
            video.pause();
        }
    }
    
})();
