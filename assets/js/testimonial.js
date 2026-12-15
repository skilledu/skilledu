
    document.addEventListener('DOMContentLoaded', function () {
      const allStages = document.querySelectorAll('[data-video-stage]');
      const allVideos = document.querySelectorAll('.skilledu-video-card video');

      allStages.forEach(function (stage) {
        const video = stage.querySelector('video');
        const playOverlayBtn = stage.querySelector('.video-play-overlay-btn');
        const toggleBtn = stage.querySelector('.v-btn-toggle');
        const iconPlay = toggleBtn ? toggleBtn.querySelector('.icon-play') : null;
        const iconPause = toggleBtn ? toggleBtn.querySelector('.icon-pause') : null;
        const volumeBtn = stage.querySelector('.v-btn-volume');
        const iconUnmuted = volumeBtn ? volumeBtn.querySelector('.icon-unmuted') : null;
        const iconMuted = volumeBtn ? volumeBtn.querySelector('.icon-muted') : null;
        const fsBtn = stage.querySelector('.v-btn-fullscreen');
        const iconFsEnter = fsBtn ? fsBtn.querySelector('.icon-fs-enter') : null;
        const iconFsExit = fsBtn ? fsBtn.querySelector('.icon-fs-exit') : null;
        const progressContainer = stage.querySelector('.video-progress-container');
        const progressFilled = stage.querySelector('.video-progress-filled');
        const progressBuffered = stage.querySelector('.video-progress-buffered');

        let hideControlsTimeout = null;

        function updatePlayState(isPlaying) {
          if (isPlaying) {
            stage.classList.add('is-playing');
            if (iconPlay) iconPlay.style.display = 'none';
            if (iconPause) iconPause.style.display = 'block';
            resetHideTimer();
          } else {
            stage.classList.remove('is-playing', 'controls-hidden');
            if (iconPlay) iconPlay.style.display = 'block';
            if (iconPause) iconPause.style.display = 'none';
            if (hideControlsTimeout) clearTimeout(hideControlsTimeout);
          }
        }

        function togglePlay() {
          if (video.paused || video.ended) {
            allVideos.forEach(function (other) {
              if (other !== video && !other.paused) {
                other.pause();
              }
            });
            video.play();
          } else {
            video.pause();
          }
        }

        function resetHideTimer() {
          stage.classList.remove('controls-hidden');
          if (hideControlsTimeout) clearTimeout(hideControlsTimeout);
          if (!video.paused) {
            hideControlsTimeout = setTimeout(function () {
              if (!video.paused) {
                stage.classList.add('controls-hidden');
              }
            }, 2500);
          }
        }

        // Clicking on stage (outside control buttons) toggles playback
        stage.addEventListener('click', function (e) {
          if (e.target.closest('.video-controls-bar')) return;
          togglePlay();
        });

        if (playOverlayBtn) {
          playOverlayBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            togglePlay();
          });
        }

        if (toggleBtn) {
          toggleBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            togglePlay();
          });
        }

        // Mouse & Touch activity reveals controls
        stage.addEventListener('mouseenter', function () {
          stage.classList.remove('controls-hidden');
          resetHideTimer();
        });
        stage.addEventListener('mousemove', resetHideTimer);
        stage.addEventListener('touchstart', resetHideTimer, { passive: true });
        stage.addEventListener('mouseleave', function () {
          if (!video.paused) {
            stage.classList.add('controls-hidden');
          }
        });

        // Video playback events
        video.addEventListener('play', function () {
          updatePlayState(true);
        });

        video.addEventListener('pause', function () {
          updatePlayState(false);
        });

        video.addEventListener('ended', function () {
          updatePlayState(false);
          if (progressFilled) progressFilled.style.width = '0%';
        });

        // Progress bar updates
        video.addEventListener('timeupdate', function () {
          if (video.duration && progressFilled) {
            const pct = (video.currentTime / video.duration) * 100;
            progressFilled.style.width = pct + '%';
          }
        });

        video.addEventListener('progress', function () {
          if (video.duration && video.buffered.length > 0 && progressBuffered) {
            const bufferedEnd = video.buffered.end(video.buffered.length - 1);
            const pct = (bufferedEnd / video.duration) * 100;
            progressBuffered.style.width = pct + '%';
          }
        });

        // Seeking / Scrubbing
        if (progressContainer) {
          function seek(e) {
            const rect = progressContainer.getBoundingClientRect();
            const pos = Math.max(0, Math.min(1, (e.clientX - rect.left) / rect.width));
            if (video.duration) {
              video.currentTime = pos * video.duration;
            }
          }

          let isSeeking = false;
          progressContainer.addEventListener('mousedown', function (e) {
            e.stopPropagation();
            isSeeking = true;
            seek(e);
          });

          window.addEventListener('mousemove', function (e) {
            if (isSeeking) {
              seek(e);
            }
          });

          window.addEventListener('mouseup', function () {
            if (isSeeking) {
              isSeeking = false;
            }
          });
        }

        // Volume / Mute
        if (volumeBtn) {
          volumeBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            video.muted = !video.muted;
            if (video.muted) {
              if (iconUnmuted) iconUnmuted.style.display = 'none';
              if (iconMuted) iconMuted.style.display = 'block';
            } else {
              if (iconUnmuted) iconUnmuted.style.display = 'block';
              if (iconMuted) iconMuted.style.display = 'none';
            }
          });
        }

        // Fullscreen & Big Screen Zoom Logic
        let closeBtn = stage.querySelector('.v-btn-close-fs');
        if (!closeBtn) {
          closeBtn = document.createElement('button');
          closeBtn.type = 'button';
          closeBtn.className = 'v-btn v-btn-close-fs';
          closeBtn.setAttribute('aria-label', 'Close Fullscreen');
          closeBtn.innerHTML = '<svg viewBox="0 0 24 24"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"></path></svg>';
          stage.appendChild(closeBtn);
        }

        function isStageFullscreen() {
          return document.fullscreenElement === stage ||
                 document.webkitFullscreenElement === stage ||
                 stage.classList.contains('is-stage-fullscreen');
        }

        function syncFullscreenUI(isFs) {
          if (iconFsEnter) iconFsEnter.style.display = isFs ? 'none' : 'block';
          if (iconFsExit) iconFsExit.style.display = isFs ? 'block' : 'none';
          if (fsBtn) fsBtn.setAttribute('aria-label', isFs ? 'Exit Fullscreen' : 'Fullscreen');
        }

        function openCssFullscreen() {
          stage.classList.add('is-stage-fullscreen');
          document.body.style.overflow = 'hidden';
          syncFullscreenUI(true);
        }

        function closeCssFullscreen() {
          stage.classList.remove('is-stage-fullscreen');
          document.body.style.overflow = '';
          syncFullscreenUI(false);
          if (typeof window.rebalanceMasonry === 'function') {
            setTimeout(window.rebalanceMasonry, 150);
          }
        }

        function enterFullScreen() {
          if (stage.requestFullscreen) {
            stage.requestFullscreen().catch(function () {
              openCssFullscreen();
            });
          } else if (stage.webkitRequestFullscreen) {
            stage.webkitRequestFullscreen();
          } else if (video.webkitEnterFullscreen) {
            video.webkitEnterFullscreen();
          } else {
            openCssFullscreen();
          }
        }

        function exitFullScreen() {
          if (document.fullscreenElement || document.webkitFullscreenElement) {
            if (document.exitFullscreen) {
              document.exitFullscreen().catch(function () {});
            } else if (document.webkitExitFullscreen) {
              document.webkitExitFullscreen();
            }
          }
          if (stage.classList.contains('is-stage-fullscreen')) {
            closeCssFullscreen();
          }
        }

        if (fsBtn) {
          fsBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            e.preventDefault();
            if (!isStageFullscreen()) {
              enterFullScreen();
            } else {
              exitFullScreen();
            }
          });
        }

        closeBtn.addEventListener('click', function (e) {
          e.stopPropagation();
          e.preventDefault();
          exitFullScreen();
        });

        function onFsChange() {
          const isFs = document.fullscreenElement === stage || document.webkitFullscreenElement === stage;
          syncFullscreenUI(isFs);
          if (!isFs) {
            stage.classList.remove('is-stage-fullscreen');
            document.body.style.overflow = '';
            if (typeof window.rebalanceMasonry === 'function') {
              setTimeout(window.rebalanceMasonry, 150);
            }
          }
        }

        document.addEventListener('fullscreenchange', onFsChange);
        document.addEventListener('webkitfullscreenchange', onFsChange);

        video.addEventListener('webkitbeginfullscreen', function () {
          syncFullscreenUI(true);
        });
        video.addEventListener('webkitendfullscreen', function () {
          syncFullscreenUI(false);
          if (typeof window.rebalanceMasonry === 'function') {
            setTimeout(window.rebalanceMasonry, 150);
          }
        });

        document.addEventListener('keydown', function (e) {
          if (e.key === 'Escape' && isStageFullscreen()) {
            exitFullScreen();
          }
        });
      });
    });
  