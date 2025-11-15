<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1, viewport-fit=cover"
    />
    <title>Meet Lite — Powered by Jitsi</title>
    <meta name="description" content="A simple, professional video meeting app powered by Jitsi Meet External API." />
    <style>
      :root{
        /* Color System: 1 primary, 2-3 neutrals, 1-2 accents (max 5 total) */
        --primary: #2563eb;       /* Blue 600 */
        --primary-700:#1d4ed8;    /* Blue 700 */
        --bg: #f8fafc;            /* Neutral background (gray-50) */
        --surface: #ffffff;       /* Card/Surface */
        --text: #0f172a;          /* Slate-900 */
        --muted: #64748b;         /* Slate-500 */
        --accent: #10b981;        /* Emerald 500 */
        --danger: #ef4444;        /* Red 500 */
        --ring: rgba(37,99,235,0.35);
        --radius: 12px;
        --radius-sm: 10px;

        /* Spacing scale */
        --s-1: 4px;
        --s-2: 8px;
        --s-3: 12px;
        --s-4: 16px;
        --s-5: 20px;
        --s-6: 24px;
        --s-8: 32px;
        --s-10: 40px;
        --s-12: 48px;

        /* Shadows */
        --shadow-sm: 0 1px 2px rgba(0,0,0,0.06);
        --shadow-md: 0 6px 16px rgba(2,6,23,0.08);
        --shadow-lg: 0 12px 28px rgba(2,6,23,0.12);
      }

      * { box-sizing: border-box; }
      html, body { height: 100%; }
      body{
        margin: 0;
        font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, Noto Sans, "Helvetica Neue", Arial, "Apple Color Emoji","Segoe UI Emoji";
        color: var(--text);
        background: var(--bg);
        line-height: 1.5;
      }

      /* Layout */
      .app{
        min-height: 100dvh;
        display: flex;
        flex-direction: column;
      }
      header{
        position: sticky;
        top: 0;
        z-index: 10;
        background: var(--surface);
        border-bottom: 1px solid #e5e7eb;
      }
      .nav{
        max-width: 1200px;
        margin: 0 auto;
        padding: var(--s-4) var(--s-6);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: var(--s-4);
      }
      .brand{
        display: inline-flex;
        align-items: center;
        gap: var(--s-3);
        font-weight: 700;
        letter-spacing: 0.2px;
      }
      .brand-badge{
        width: 28px; height: 28px; border-radius: 8px;
        background: var(--primary);
        display: inline-flex; align-items: center; justify-content: center;
        color: white; font-size: 14px; box-shadow: var(--shadow-sm);
      }
      .status{
        font-size: 12px;
        color: var(--muted);
      }

      main{ flex: 1; }

      .container{
        max-width: 1200px;
        margin: 0 auto;
        padding: var(--s-6);
        display: grid;
        gap: var(--s-6);
      }

      /* Panels */
      .panel{
        background: var(--surface);
        border: 1px solid #e5e7eb;
        border-radius: var(--radius);
        box-shadow: var(--shadow-md);
      }
      .panel-head{
        padding: var(--s-5) var(--s-6);
        border-bottom: 1px solid #eef2f6;
      }
      .panel-title{
        margin: 0;
        font-size: 18px;
        letter-spacing: .2px;
      }
      .panel-sub{
        margin: 4px 0 0;
        font-size: 13px;
        color: var(--muted);
      }
      .panel-body{ padding: var(--s-6); }

      /* Controls Grid */
      .controls{
        display: grid;
        grid-template-columns: 1fr;
        gap: var(--s-4);
      }
      @media (min-width: 720px){
        .container{
          grid-template-columns: 360px 1fr;
          align-items: start;
        }
      }

      .field{
        display: grid;
        gap: 6px;
      }
      .label{
        font-weight: 600;
        font-size: 13px;
      }
      .input{
        width: 100%;
        border: 1px solid #e5e7eb;
        background: #fff;
        border-radius: var(--radius-sm);
        padding: 10px 12px;
        outline: none;
        transition: box-shadow .15s ease, border-color .15s ease;
        font-size: 14px;
        color: var(--text);
      }
      .input::placeholder{ color: #9aa4b2; }
      .input:focus{
        border-color: var(--primary);
        box-shadow: 0 0 0 4px var(--ring);
      }

      .row{
        display: flex;
        gap: var(--s-3);
        flex-wrap: wrap;
      }

      .btn{
        border: 1px solid #e5e7eb;
        background: #fff;
        color: var(--text);
        border-radius: 10px;
        padding: 10px 14px;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        transition: transform .04s ease, box-shadow .15s ease, background .15s ease, color .15s ease, border-color .15s ease;
        box-shadow: var(--shadow-sm);
        user-select: none;
      }
      .btn:active{ transform: translateY(1px); }
      .btn:hover{ box-shadow: var(--shadow-md); }
      .btn:focus-visible{
        outline: none;
        box-shadow: 0 0 0 4px var(--ring);
      }
      .btn-primary{
        background: var(--primary);
        border-color: var(--primary);
        color: #fff;
      }
      .btn-primary:hover{ background: var(--primary-700); border-color: var(--primary-700); }
      .btn-danger{
        background: var(--danger);
        border-color: var(--danger);
        color: #fff;
      }
      .btn-outline{
        background: #fff;
        color: var(--primary);
        border-color: var(--primary);
      }

      .hint{ font-size: 12px; color: var(--muted); }

      .callout{
        border-radius: var(--radius);
        background: #f0fdf4; /* green-50 */
        border: 1px solid #dcfce7; /* green-100 */
        padding: var(--s-4);
        font-size: 14px;
        color: #065f46; /* green-800 */
      }
      .callout.error{
        background: #fef2f2; /* red-50 */
        border-color: #fee2e2; /* red-100 */
        color: #7f1d1d; /* red-900 */
      }
      .muted{ color: var(--muted); }

      /* Meeting Stage */
      .stage{
        min-height: min(72vh, 900px);
        border-radius: var(--radius);
        overflow: hidden;
        border: 1px solid #e5e7eb;
        background: #0b1220; /* dark backing for video */
        box-shadow: var(--shadow-lg);
        display: grid;
        place-items: center;
        position: relative;
      }
      .stage.empty{
        background:
          radial-gradient(60% 60% at 50% 45%, #0f172a 0%, #0b1220 100%);
        color: #e2e8f0;
        text-align: center;
        padding: var(--s-8);
      }
      .stage .placeholder{ max-width: 560px; }
      .stage .placeholder h2{
        margin: 0 0 var(--s-2);
        font-size: 18px;
        letter-spacing: .2px;
      }
      .stage .placeholder p{
        margin: 0;
        color: #94a3b8;
        font-size: 14px;
      }

      footer{
        padding: var(--s-6);
        color: var(--muted);
        text-align: center;
        font-size: 13px;
      }
      .sr-only{
        position: absolute;
        width: 1px; height: 1px;
        padding: 0; margin: -1px;
        overflow: hidden; clip: rect(0,0,0,0);
        white-space: nowrap; border: 0;
      }
    </style>
    <script src="https://meet.jit.si/external_api.js" referrerpolicy="no-referrer-when-downgrade"></script>
  </head>
  <body>
    <a class="sr-only" href="#main">Skip to content</a>
    <div class="app">
      <header>
        <nav class="nav" aria-label="Global">
          <div class="brand" aria-label="App brand">
            <span class="brand-badge" aria-hidden="true">M</span>
            <span>Meet Lite</span>
          </div>
          <div class="status" id="status">Ready</div>
        </nav>
      </header>

      <main id="main">
        <section class="container" aria-label="Meeting setup and stage">
          <article class="panel" aria-labelledby="controls-title">
            <div class="panel-head">
              <h1 class="panel-title" id="controls-title">Start or Join a Meeting</h1>
              <p class="panel-sub">Use Jitsi to host secure video meetings. Share the link below to invite others.</p>
            </div>
            <div class="panel-body">
              <div class="controls" role="form" aria-describedby="controls-hint">
                <div class="field">
                  <label class="label" for="room">Room name</label>
                  <input id="room" class="input" type="text" placeholder="e.g. team-daily-sync" autocomplete="off" />
                  <div class="hint">Only letters, numbers, hyphens, and underscores are used.</div>
                </div>

                <div class="field">
                  <label class="label" for="displayName">Your display name</label>
                  <input id="displayName" class="input" type="text" placeholder="e.g. Ayesha Khan" autocomplete="name" />
                </div>

                <div class="row" role="group" aria-label="Meeting actions">
                  <button id="startBtn" class="btn btn-primary" type="button">Start / Join</button>
                  <button id="endBtn" class="btn btn-danger" type="button" disabled>End Meeting</button>
                  <button id="toggleMicBtn" class="btn" type="button" disabled>Toggle Mic</button>
                  <button id="toggleCamBtn" class="btn" type="button" disabled>Toggle Camera</button>
                </div>

                <div class="row" role="group" aria-label="Layout and share">
                  <button id="tileBtn" class="btn" type="button" disabled>Tile view</button>
                  <button id="shareBtn" class="btn" type="button" disabled>Share screen</button>
                  <button id="openBtn" class="btn" type="button">Open in new tab</button>
                  <button id="copyBtn" class="btn btn-outline" type="button" disabled>Copy invite</button>
                </div>

                <div id="controls-hint" class="hint">
                  Ready when you are. Enter a room name and your display name, then click “Start / Join”.
                  If your browser or embed blocks the call, use “Open in new tab”.
                </div>

                <div id="callout" class="callout" style="display:none;" role="status" aria-live="polite"></div>
                <div id="error" class="callout error" style="display:none;" role="alert"></div>
              </div>
            </div>
          </article>

          <article class="stage empty" id="stage" aria-label="Meeting stage">
            <div class="placeholder" id="placeholder">
              <h2>No meeting yet</h2>
              <p>Enter a room name and click “Start / Join”. Your meeting will appear here.</p>
            </div>
            <div id="jitsi-container" style="width:100%;height:100%;display:none;"></div>
          </article>
        </section>
      </main>

      <footer>
        Built with the Jitsi Meet External API. For best results, use HTTPS and a modern browser.
      </footer>
    </div>

    <script>
      (function(){
        "use strict";


        const $ = (sel) => document.querySelector(sel);
        const statusEl = $("#status");
        const calloutEl = $("#callout");
        const errorEl = $("#error");
        const roomEl = $("#room");
        const nameEl = $("#displayName");
        const startBtn = $("#startBtn");
        const endBtn = $("#endBtn");
        const toggleMicBtn = $("#toggleMicBtn");
        const toggleCamBtn = $("#toggleCamBtn");
        const tileBtn = $("#tileBtn");
        const shareBtn = $("#shareBtn");
        const openBtn = $("#openBtn");
        const copyBtn = $("#copyBtn");
        const jitsiContainer = $("#jitsi-container");
        const stage = $("#stage");
        const placeholder = $("#placeholder");

        let api = null;
        let currentRoom = "";
        let joined = false;

        function setStatus(text){ statusEl.textContent = text; }
        function showCallout(msg){
          calloutEl.textContent = msg;
          calloutEl.style.display = "block";
          errorEl.style.display = "none";
        }
        function showError(msg){
          errorEl.textContent = msg;
          errorEl.style.display = "block";
          calloutEl.style.display = "none";
        }
        function clearMessages(){
          calloutEl.style.display = "none";
          errorEl.style.display = "none";
        }

        function sanitizeRoom(input){
          return String(input || "")
            .trim()
            .replace(/\s+/g, "-")
            .replace(/[^A-Za-z0-9\-_]/g, "")
            .slice(0, 64);
        }

        function buildInviteLink(room){
          const url = new URL(window.location.href);
          url.searchParams.set("room", room);
          return url.toString();
        }

        function getSupport(){
          const isLocal = /^localhost$|^127\.0\.0\.1$|^::1$/.test(location.hostname);
          const isSecure = location.protocol === "https:" || isLocal;
          const hasMedia = !!(navigator.mediaDevices && navigator.mediaDevices.getUserMedia);
          const hasPC = typeof window.RTCPeerConnection === "function" || typeof window.webkitRTCPeerConnection === "function";
          const hasDisplay = !!(navigator.mediaDevices && navigator.mediaDevices.getDisplayMedia);
          return { isLocal, isSecure, hasMedia, hasPC, hasDisplay };
        }

        function setControlsEnabledForJoinState(isJoined){
          endBtn.disabled = !isJoined;
          toggleMicBtn.disabled = !isJoined;
          toggleCamBtn.disabled = !isJoined;
          tileBtn.disabled = !isJoined;
          shareBtn.disabled = !isJoined;
          copyBtn.disabled = !isJoined;
          startBtn.disabled = false; // start remains usable
        }

        function showStageActive(active){
          if(active){
            stage.classList.remove("empty");
            placeholder.style.display = "none";
            jitsiContainer.style.display = "block";
          } else {
            stage.classList.add("empty");
            placeholder.style.display = "block";
            jitsiContainer.style.display = "none";
          }
        }

        function onScriptReady(){
          if(typeof window.JitsiMeetExternalAPI !== "function"){
            showError("Jitsi API failed to load. Please check your network and try again.");
            return false;
          }
          return true;
        }

        function disposeMeeting(){
          try{
            if(api){
              api.dispose();
              api = null;
            }
          }catch(_){}
          joined = false;
          setControlsEnabledForJoinState(false);
          showStageActive(false);
          setStatus("Ready");
          currentRoom = "";
        }

        function applyIframePermissions(){
          try{
            const iframe = api && api.getIFrame && api.getIFrame();
            if(iframe){
              iframe.setAttribute("allow",
                "camera; microphone; display-capture; autoplay; clipboard-read; clipboard-write; fullscreen; picture-in-picture; speaker-selection"
              );
              iframe.setAttribute("referrerpolicy", "no-referrer-when-downgrade");
              iframe.setAttribute("allowfullscreen", "true");
            }
          }catch(_){}
        }

        function openInNewTab(){
          const roomName = sanitizeRoom(roomEl.value) || "quick-meet";
          const url = "https://meet.jit.si/" + roomName;
          window.open(url, "_blank", "noopener");
          showCallout("Opened in a new tab: " + url);
        }

        function startMeeting(){
          clearMessages();
          if(!onScriptReady()) return;

          const sup = getSupport();
          if(!(sup.isSecure && sup.hasMedia && sup.hasPC)){
            // Provide clear guidance and do not attempt embed
            setStatus("WebRTC: limited (try Chrome on HTTPS)");
            showError("This environment cannot start the embedded call. Click “Open in new tab”.");
            return;
          }

          const roomName = sanitizeRoom(roomEl.value) || "quick-meet";
          const displayName = (nameEl.value || "").trim() || "Guest";

          if(api) disposeMeeting();

          const domain = "meet.jit.si";
          const options = {
            roomName,
            width: "100%",
            height: "100%",
            parentNode: jitsiContainer,
            userInfo: { displayName },
            configOverwrite: {
              prejoinPageEnabled: false,
              startWithAudioMuted: false,
              startWithVideoMuted: false,
              disableDeepLinking: true,
              // Allow screen share
              desktopSharingFrameRate: { min: 5, max: 30 }
            },
            interfaceConfigOverwrite: {
              APP_NAME: "Meet Lite",
              SHOW_JITSI_WATERMARK: true,
              SHOW_WATERMARK_FOR_GUESTS: true,
              MOBILE_APP_PROMO: false,
              TOOLBAR_BUTTONS: [
                "microphone","camera","desktop","chat",
                "participants-pane","raisehand","tileview","select-background",
                "security","settings","videoquality","shortcuts","help","hangup"
              ]
            }
          };

          try{
            api = new window.JitsiMeetExternalAPI(domain, options);
          }catch(e){
            showError("Unable to start meeting: " + (e?.message || "Unknown error"));
            return;
          }

          currentRoom = roomName;
          setStatus("Connecting…");
          showStageActive(true);
          // Controls stay disabled until actually joined
          setControlsEnabledForJoinState(false);
          showCallout("Share this invite link: " + buildInviteLink(roomName));

          applyIframePermissions();

          api.addEventListener("videoConferenceJoined", () => {
            joined = true;
            setControlsEnabledForJoinState(true);
            setStatus("In meeting: " + roomName);
            api.executeCommand("displayName", displayName);
          });

          api.addEventListener("readyToClose", () => {
            disposeMeeting();
            setStatus("Meeting ended");
          });
        }

        function bindActions(){
          // Buttons
          startBtn.addEventListener("click", startMeeting);
          endBtn.addEventListener("click", () => {
            if(api){
              api.executeCommand("hangup");
              setTimeout(disposeMeeting, 400);
            }
          });
          toggleMicBtn.addEventListener("click", () => { if(joined && api) api.executeCommand("toggleAudio"); });
          toggleCamBtn.addEventListener("click", () => { if(joined && api) api.executeCommand("toggleVideo"); });
          tileBtn.addEventListener("click", () => { if(joined && api) api.executeCommand("toggleTileView"); });
          shareBtn.addEventListener("click", async () => {
            if(!joined || !api){
              showError("Start / join a meeting first.");
              return;
            }
            // Jitsi handles screen share internally; this command toggles it.
            try{
              api.executeCommand("toggleShareScreen");
            }catch{
              showError("Screen sharing not available in this browser/context.");
            }
          });
          openBtn.addEventListener("click", openInNewTab);

          copyBtn.addEventListener("click", async () => {
            const room = currentRoom || sanitizeRoom(roomEl.value);
            if(!room){
              showError("Enter a room name first.");
              return;
            }
            const link = buildInviteLink(room);
            try{
              await navigator.clipboard.writeText(link);
              showCallout("Invite link copied to clipboard.");
            }catch{
              showError("Could not copy link. Please copy manually: " + link);
            }
          });

          // Enter to start
          roomEl.addEventListener("keydown", (e) => {
            if(e.key === "Enter"){ e.preventDefault(); startMeeting(); }
          });

          // Enable “Open in new tab” when room has content
          roomEl.addEventListener("input", () => {
            openBtn.disabled = !sanitizeRoom(roomEl.value);
          });
          openBtn.disabled = !sanitizeRoom(roomEl.value);
        }

        function autoJoinFromURL(){
          const params = new URLSearchParams(location.search);
          const room = sanitizeRoom(params.get("room") || "");
          if(room){
            roomEl.value = room;
            setTimeout(startMeeting, 100);
          }
        }

        // Init support status
        const sup = getSupport();
        if(sup.isSecure && sup.hasMedia && sup.hasPC){
          setStatus("WebRTC: OK");
        }else{
          setStatus("WebRTC: limited (try Chrome on HTTPS)");
          if(!sup.isSecure){
            showCallout("Tip: For camera and microphone access, open this page over HTTPS or use localhost during development.");
          }
        }

        bindActions();
        setControlsEnabledForJoinState(false);
        showStageActive(false);
        autoJoinFromURL();
      })();
    </script>
  </body>
</html>
