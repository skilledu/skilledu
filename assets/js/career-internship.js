
    /* Dev Server Reload Loop Stabilizer: prevents rapid-fire reload loops caused by file watcher storms */
    (function () {
      if (typeof window === 'undefined') return;
      var now = Date.now();
      var lastLoad = parseInt(sessionStorage.getItem('__last_page_load') || '0', 10);
      var rapidCount = parseInt(sessionStorage.getItem('__rapid_reload_count') || '0', 10);
      if (lastLoad && (now - lastLoad < 3000)) {
        rapidCount++;
      } else {
        rapidCount = 0;
      }
      sessionStorage.setItem('__last_page_load', now.toString());
      sessionStorage.setItem('__rapid_reload_count', rapidCount.toString());

      if (window.WebSocket) {
        var NativeWebSocket = window.WebSocket;
        window.WebSocket = function (url, protocols) {
          var ws = protocols !== undefined ? new NativeWebSocket(url, protocols) : new NativeWebSocket(url);
          var isLiveServer = typeof url === 'string' && (url.indexOf('/ws') !== -1 || url.indexOf('5500') !== -1 || url.indexOf('3000') !== -1);
          if (isLiveServer) {
            var userOnMessage = null;
            var lastReloadTrigger = 0;
            Object.defineProperty(ws, 'onmessage', {
              get: function () { return userOnMessage; },
              set: function (fn) {
                userOnMessage = fn;
                ws.addEventListener('message', function (event) {
                  if (event.data === 'reload') {
                    var currentRapid = parseInt(sessionStorage.getItem('__rapid_reload_count') || '0', 10);
                    var triggerNow = Date.now();
                    if (currentRapid >= 2 || (triggerNow - lastReloadTrigger < 3000)) {
                      console.warn('[Stabilizer] Suppressed automated rapid dev-server reload loop.');
                      return;
                    }
                    lastReloadTrigger = triggerNow;
                  }
                  if (typeof userOnMessage === 'function') {
                    userOnMessage.call(ws, event);
                  }
                });
              },
              configurable: true
            });
          }
          return ws;
        };
        window.WebSocket.prototype = NativeWebSocket.prototype;
      }
    })();
  