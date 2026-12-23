
      (function () {
        const videoLinks = document.querySelectorAll('.sms-btn.sms-video');
        const modal = document.getElementById('sss-video-modal');
        const player = modal.querySelector('.sss-video-player');
        const closeButton = modal.querySelector('.sss-video-close');
        const status = modal.querySelector('.sss-video-status');
        const title = modal.querySelector('.sss-video-title');
        const localHosts = ['localhost', '127.0.0.1'];
        const isHttpPage = window.location.protocol === 'http:' || window.location.protocol === 'https:';
        const apiBase = window.SSS_VIDEO_API_BASE || null;
        let previousFocus = null;
        let previousBodyOverflow = '';
        let syncPromise;
        let playbackRequest = 0;

        function closeModal() {
          if (modal.hidden) return;
          playbackRequest += 1;
          player.pause();
          player.removeAttribute('src');
          player.load();
          modal.hidden = true;
          document.body.style.overflow = previousBodyOverflow;
          status.hidden = true;
          status.textContent = '';
          if (previousFocus) previousFocus.focus();
        }

        function getDriveId(url) {
          const match = url.match(/\/(?:folders|file\/d|d)\/([A-Za-z0-9_-]+)/);
          return match ? match[1] : null;
        }

        function syncVideoLinks() {
          if (!apiBase) { return Promise.resolve(); }
          if (!isHttpPage) {
            return Promise.reject(new Error('Open the SSS page through an HTTP server, not a file:// URL.'));
          }

          return fetch(apiBase + '/api/sss/videos', { cache: 'no-store' }).then(function (response) {
            return response.json().then(function (data) {
              if (!response.ok) {
                throw new Error(data.error || 'Video synchronization failed (' + response.status + ').');
              }
              return data;
            }, function () {
              throw new Error('Video synchronization failed (' + response.status + ').');
            });
          }).then(function (data) {
            if (!data.success || !Array.isArray(data.sessions)) {
              throw new Error('The video synchronization response was invalid.');
            }

            const byFolderId = new Map();
            const byName = new Map();
            data.sessions.forEach(function (session) {
              if (session.folderId) byFolderId.set(session.folderId, session);
              byName.set(session.name.trim().toLowerCase(), session);
            });

            videoLinks.forEach(function (videoLink) {
              const linkedId = getDriveId(videoLink.href);
              const session = (linkedId && byFolderId.get(linkedId)) ||
                (videoLink.dataset.sssName && byName.get(videoLink.dataset.sssName));
              if (!session) return;

              videoLink.dataset.sssName = session.name.trim().toLowerCase();
              const video = session.videos[0];
              if (video) {
                videoLink.dataset.videoSrc = apiBase + '/api/sss/videos/' +
                  encodeURIComponent(video.id) + '/stream';
                videoLink.dataset.videoTitle = session.name;
              } else {
                delete videoLink.dataset.videoSrc;
                videoLink.dataset.videoTitle = session.name;
              }
            });
          });
        }

        function openModal(videoLink) {
          const requestId = ++playbackRequest;
          previousFocus = videoLink;
          previousBodyOverflow = document.body.style.overflow;
          modal.hidden = false;
          document.body.style.overflow = 'hidden';
          title.textContent = videoLink.dataset.videoTitle || 'Video Player';
          player.pause();
          player.removeAttribute('src');
          player.load();
          status.textContent = 'Checking for the latest video...';
          status.hidden = false;
          closeButton.focus();

          syncPromise.then(function () {
            if (modal.hidden || requestId !== playbackRequest) return;
            const source = videoLink.dataset.videoSrc;
            if (!source) {
              status.textContent = 'No playable video is linked to this card in the SSS sheet.';
              return;
            }

            title.textContent = videoLink.dataset.videoTitle || 'Video Player';
            status.textContent = 'Loading video...';
            player.src = source;
            player.load();
            const playback = player.play();
            if (playback && typeof playback.catch === 'function') {
              playback.catch(function () {
                if (!modal.hidden && requestId === playbackRequest) {
                  status.textContent = 'Playback did not start. Use the player controls to try again.';
                  status.hidden = false;
                }
              });
            }
          }).catch(function (error) {
            console.error(error);
            if (!modal.hidden && requestId === playbackRequest) {
              status.textContent = !isHttpPage
                ? 'Open the SSS page through an HTTP server, not a file:// URL.'
                : error.message.indexOf('Missing Google OAuth configuration:') === 0
                  ? error.message
                  : 'Videos could not be synchronized. Please try again later.';
              status.hidden = false;
            }
          });
        }

        videoLinks.forEach(function (videoLink) {
          videoLink.removeAttribute('target');
          videoLink.addEventListener('click', function (event) {
            event.preventDefault();
            openModal(videoLink);
          });
        });

        function refreshVideos() {
          if (document.hidden) return;
          syncPromise = syncVideoLinks();
          syncPromise.catch(function (error) {
            console.error(error);
          });
        }

        refreshVideos();
        window.setInterval(refreshVideos, 5 * 60 * 1000);

        player.addEventListener('loadeddata', function () {
          status.hidden = true;
        });
        player.addEventListener('error', function () {
          status.textContent = 'The video could not be loaded. Please try again later.';
          status.hidden = false;
        });

        closeButton.addEventListener('click', closeModal);
        modal.addEventListener('click', function (event) {
          if (event.target === modal) closeModal();
        });
        document.addEventListener('keydown', function (event) {
          if (event.key === 'Escape' && !modal.hidden) closeModal();
        });
      })();
    