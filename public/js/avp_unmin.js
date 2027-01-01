document.addEventListener('DOMContentLoaded', function () {
    console.log("Checking for video types...");
    console.log("Initializing Plyr players...");
    console.log("Initializing AVP.js...");

    function initHLSPlayer(video, videoSrc) {
        if (Hls.isSupported()) {
            console.log("Initializing HLS.js player...");
            const hls = new Hls({
                lowLatencyMode: true,  // Enables low latency streaming
                liveSyncDurationCount: 2, // Keeps the buffer as short as possible
                maxBufferLength: 10,  // Reduce overall buffer size
                maxMaxBufferLength: 20,  // Prevent excessive buffering
                maxBufferSize: 20 * 1000 * 1000, // Set max buffer size to 20MB
                maxBufferHole: 0.5,  // Reduce buffer hole to minimize stalls
                backBufferLength: 5,  // Limit back buffer to save memory
                highBufferWatchdogPeriod: 1, // Check buffer underruns more often
                liveDurationInfinity: true, // Helps with live streams            
            });
            hls.loadSource(videoSrc);
            hls.attachMedia(video);
            video.hlsInstance = hls;
            
            hls.on(Hls.Events.MANIFEST_PARSED, function () {
                console.log("HLS manifest parsed, setting up quality options...");
                if (hls.levels.length === 0) {
                    console.error("No quality levels detected!");
                    return;
                }

                // Build an array of quality levels (using height)
                const qualityLevels = hls.levels.map(level => level.height);
                // Prepend the "Auto" option (represented as 'Auto')
                qualityLevels.unshift('Auto');  
                const defaultQuality = 'Auto';
                console.log("Quality levels detected:", qualityLevels);

                // Declare qualityButton so that it’s available for the onChange callback.
                let qualityButton;

                // Initialize Plyr WITHOUT its built-in quality control (omit 'quality' in settings)
                const player = new Plyr(video, {
                    controls: ['play', 'progress', 'current-time', 'mute', 'volume', 'settings', 'fullscreen'],
                    settings: ['speed'], // Remove 'quality' so we use our custom control.
                    speed: { selected: 1, options: [1, 1.25, 1.5, 2] },
                    // Use our own quality option handler to update hls.currentLevel.
                    quality: {
                        default: defaultQuality,
                        options: qualityLevels,
                        forced: true,
                        onChange: (newQuality) => {
                            console.log("Quality changed to:", newQuality);
                            const levelIndex = (newQuality === 'Auto') ? -1 : hls.levels.findIndex(level => level.height === newQuality);
                            hls.currentLevel = levelIndex;
                            if (qualityButton) {
                                qualityButton.textContent = (newQuality === 'Auto') ? 'Auto' : `${newQuality}p`;
                            }
                        }
                    }
                });

                // Create our custom quality button.
                qualityButton = document.createElement('button');
                qualityButton.type = 'button';
                qualityButton.className = 'avp__quality__button';
                qualityButton.textContent = defaultQuality; // Initially "Auto"
                player.elements.controls.appendChild(qualityButton);

                // Create the custom quality menu container.
                const qualityMenu = document.createElement('div');
                qualityMenu.className = 'avp__menu__container';
                qualityMenu.style.display = 'none';

                // Populate the quality menu with each option.
                qualityLevels.forEach((label) => {
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'plyr__control';
                    button.textContent = (label === 'Auto') ? 'Auto' : `${label}p`;
                    button.addEventListener('click', () => {
                        hls.currentLevel = (label === 'Auto') ? -1 : hls.levels.findIndex(level => level.height === label);
                        qualityButton.textContent = (label === 'Auto') ? 'Auto' : `${label}p`;
                        qualityMenu.style.display = 'none';
                    });
                    qualityMenu.appendChild(button);
                });

                qualityButton.addEventListener('click', (e) => {
                    e.stopPropagation();
                    qualityMenu.style.display = (qualityMenu.style.display === 'none') ? 'flex' : 'none';
                });

                document.addEventListener('click', () => {
                    qualityMenu.style.display = 'none';
                });

                player.elements.controls.appendChild(qualityMenu);

                // Set HLS.js to "Auto" by default.
                hls.currentLevel = -1;
                
// Ensure autoplay works correctly by muting the video first
if (video.hasAttribute('autoplay')) {
    video.muted = true; // Required for autoplay
    video.play().catch(err => {
    console.warn("Autoplay blocked, requiring user interaction:", err);
    video.parentElement.style.position = 'relative';
    video.parentElement.appendChild(overlay);

        // Remove overlay and play video on click
        overlay.addEventListener('click', () => {
            video.muted = false; // Unmute if needed
            video.play();
            overlay.remove();
        });
    });
}
    });
            
        hls.on(Hls.Events.ERROR, function (event, data) {
            console.error("HLS.js error detected:", data);
                if (data.fatal) {
                    switch (data.type) {
                        case Hls.ErrorTypes.NETWORK_ERROR:
                            console.warn("Network error detected, trying to recover...");
                            hls.startLoad();
                            break;
                        case Hls.ErrorTypes.MEDIA_ERROR:
                            console.warn("Media error detected, trying to recover...");
                            hls.recoverMediaError();
                            break;
                        default:
                            console.error("Critical error: Destroying HLS instance.");
                            hls.destroy();
                            break;
                    }
                } else if (data.details === 'bufferStalledError') {
                    console.warn("Buffer stalling detected, trying to recover...");
                    hls.startLoad();
                }
            });
        } else {
        console.error("HLS.js is not supported in this browser.");
        }
    }

    const avpPlayers = document.querySelectorAll('.avp-player');
    avpPlayers.forEach(video => {
        console.log("Checking video source...");
        const source = video.querySelector('source');
        const videoSrc = source ? source.src : null;
        if (videoSrc && videoSrc.endsWith('.m3u8')) {
            console.log("M3U8 video detected, initializing HLS.js...");
            initHLSPlayer(video, videoSrc);
        }
    });
});