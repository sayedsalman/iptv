<!DOCTYPE html>
<html lang="en">
<head>
    
        
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-REDDT7Y0GT"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-REDDT7Y0GT');
</script>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <title>Sports IPTV Player</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet" />

    <!-- Font Awesome 6 (Free) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

    <!-- HLS.js -->
    <script src="https://cdn.jsdelivr.net/npm/hls.js@0.14.17/dist/hls.min.js">
    </script>

    <style>
        /* ============================================================
               RESET & BASE
            ============================================================ */
        *,
        *::before,
        *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --bg-primary: #0B1020;
            --bg-card: rgba(255, 255, 255, 0.08);
            --bg-card-hover: rgba(255, 255, 255, 0.14);
            --primary: #00C853;
            --accent: #3B82F6;
            --danger: #EF4444;
            --text: #ffffff;
            --text-muted: rgba(255, 255, 255, 0.6);
            --border-glass: rgba(255, 255, 255, 0.06);
            --shadow-glass: 0 8px 32px rgba(0, 0, 0, 0.4);
            --radius: 16px;
            --radius-sm: 10px;
            --transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --font: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        html {
            font-family: var(--font);
            background: var(--bg-primary);
            color: var(--text);
            height: 100%;
            overflow: hidden;
        }

        body {
            height: 100%;
            overflow: hidden;
            background: var(--bg-primary);
            position: relative;
        }

        /* ============================================================
               ANIMATED BACKGROUND (glowing circles)
            ============================================================ */
        .bg-glow {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        .bg-glow .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.25;
            animation: orbFloat 16s ease-in-out infinite alternate;
        }

        .bg-glow .orb:nth-child(1) {
            width: 500px;
            height: 500px;
            background: #00C853;
            top: -10%;
            left: -10%;
            animation-duration: 18s;
            opacity: 0.15;
        }

        .bg-glow .orb:nth-child(2) {
            width: 600px;
            height: 600px;
            background: #3B82F6;
            bottom: -15%;
            right: -10%;
            animation-duration: 22s;
            animation-delay: -4s;
            opacity: 0.12;
        }

        .bg-glow .orb:nth-child(3) {
            width: 350px;
            height: 350px;
            background: #EF4444;
            top: 40%;
            left: 50%;
            animation-duration: 20s;
            animation-delay: -8s;
            opacity: 0.08;
        }

        @keyframes orbFloat {
            0% {
                transform: translate(0, 0) scale(1);
            }
            33% {
                transform: translate(60px, -40px) scale(1.1);
            }
            66% {
                transform: translate(-30px, 60px) scale(0.9);
            }
            100% {
                transform: translate(40px, 30px) scale(1.05);
            }
        }

        /* ============================================================
               APP SHELL
            ============================================================ */
        .app {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            height: 100vh;
            max-height: 100vh;
            padding: 12px 16px 16px 16px;
            gap: 12px;
            backdrop-filter: blur(2px);
        }

        /* ============================================================
               TOP BAR
            ============================================================ */
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 16px 8px 20px;
            background: var(--bg-card);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border-glass);
            border-radius: var(--radius);
            flex-shrink: 0;
            min-height: 60px;
            box-shadow: var(--shadow-glass);
        }

        .topbar .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 800;
            font-size: 1.2rem;
            letter-spacing: -0.5px;
            user-select: none;
        }
        .topbar .logo i {
            color: var(--primary);
            font-size: 1.4rem;
        }
        .topbar .logo span {
            background: linear-gradient(135deg, #fff 60%, var(--primary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .topbar .search-wrap {
            flex: 1;
            max-width: 380px;
            margin: 0 20px;
            position: relative;
        }
        .topbar .search-wrap input {
            width: 100%;
            padding: 8px 16px 8px 40px;
            border-radius: 50px;
            border: 1px solid var(--border-glass);
            background: rgba(255, 255, 255, 0.06);
            color: #fff;
            font-size: 0.875rem;
            font-family: var(--font);
            transition: var(--transition);
            outline: none;
        }
        .topbar .search-wrap input::placeholder {
            color: var(--text-muted);
            font-weight: 400;
        }
        .topbar .search-wrap input:focus {
            border-color: var(--primary);
            background: rgba(255, 255, 255, 0.10);
            box-shadow: 0 0 0 3px rgba(0, 200, 83, 0.15);
        }
        .topbar .search-wrap i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 0.9rem;
            pointer-events: none;
        }

        .topbar .actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .topbar .actions button {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid var(--border-glass);
            color: #fff;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
            font-size: 0.95rem;
        }
        .topbar .actions button:hover {
            background: rgba(255, 255, 255, 0.14);
            transform: scale(1.04);
        }
        .topbar .actions button.fullscreen-btn.active {
            background: rgba(59, 130, 246, 0.25);
            border-color: var(--accent);
            color: var(--accent);
        }

        /* ============================================================
               MAIN LAYOUT (Player + Sidebar)
            ============================================================ */
        .main {
            display: flex;
            flex: 1;
            gap: 12px;
            min-height: 0;
        }

        /* ---- PLAYER COLUMN ---- */
        .player-col {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 10px;
            min-width: 0;
        }

        /* ---- SIDEBAR ---- */
        .sidebar {
            width: 300px;
            flex-shrink: 0;
            background: var(--bg-card);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border-glass);
            border-radius: var(--radius);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            box-shadow: var(--shadow-glass);
            transition: var(--transition);
        }
        .sidebar-header {
            padding: 14px 18px 10px 18px;
            border-bottom: 1px solid var(--border-glass);
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .sidebar-header h3 {
            font-size: 0.85rem;
            font-weight: 600;
            letter-spacing: 0.3px;
            text-transform: uppercase;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .sidebar-header h3 i {
            color: var(--primary);
        }
        .sidebar-header .fav-toggle {
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            font-size: 1rem;
            transition: var(--transition);
        }
        .sidebar-header .fav-toggle:hover {
            color: #fbbf24;
        }
        .sidebar-header .fav-toggle.active {
            color: #fbbf24;
        }

        .sidebar-search {
            padding: 8px 18px 12px 18px;
            flex-shrink: 0;
            position: relative;
        }
        .sidebar-search input {
            width: 100%;
            padding: 7px 14px 7px 34px;
            border-radius: 50px;
            border: 1px solid var(--border-glass);
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
            font-size: 0.8rem;
            font-family: var(--font);
            outline: none;
            transition: var(--transition);
        }
        .sidebar-search input::placeholder {
            color: var(--text-muted);
        }
        .sidebar-search input:focus {
            border-color: var(--accent);
            background: rgba(255, 255, 255, 0.08);
        }
        .sidebar-search i {
            position: absolute;
            left: 28px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 0.8rem;
        }

        .sidebar-list {
            flex: 1;
            overflow-y: auto;
            padding: 4px 10px 12px 10px;
            scroll-behavior: smooth;
        }
        .sidebar-list::-webkit-scrollbar {
            width: 4px;
        }
        .sidebar-list::-webkit-scrollbar-track {
            background: transparent;
        }
        .sidebar-list::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 10px;
        }

        /* ---- CHANNEL CARD ---- */
        .channel-card {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            margin-bottom: 4px;
            border-radius: var(--radius-sm);
            cursor: pointer;
            transition: var(--transition);
            border: 1px solid transparent;
            position: relative;
            background: transparent;
        }
        .channel-card:hover {
            background: var(--bg-card-hover);
            transform: translateX(4px);
            border-color: rgba(255, 255, 255, 0.05);
        }
        .channel-card.active {
            background: rgba(0, 200, 83, 0.12);
            border-color: rgba(0, 200, 83, 0.25);
            box-shadow: 0 0 20px rgba(0, 200, 83, 0.04);
        }
        .channel-card.active .channel-name {
            color: #fff;
        }
        .channel-card .channel-logo {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            flex-shrink: 0;
            background: rgba(255, 255, 255, 0.06);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            overflow: hidden;
            border: 1px solid var(--border-glass);
        }
        .channel-card .channel-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .channel-card .channel-logo .fallback {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--text-muted);
        }
        .channel-card .channel-info {
            flex: 1;
            min-width: 0;
        }
        .channel-card .channel-name {
            font-size: 0.82rem;
            font-weight: 500;
            color: var(--text);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .channel-card .channel-group {
            font-size: 0.65rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .channel-card .live-badge {
            flex-shrink: 0;
            font-size: 0.6rem;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--danger);
            background: rgba(239, 68, 68, 0.15);
            padding: 2px 10px;
            border-radius: 50px;
            display: flex;
            align-items: center;
            gap: 5px;
            animation: pulseLive 1.8s ease-in-out infinite;
            letter-spacing: 0.3px;
        }
        .channel-card .live-badge i {
            font-size: 0.5rem;
        }
        .channel-card .fav-star {
            color: var(--text-muted);
            font-size: 0.8rem;
            transition: var(--transition);
            cursor: pointer;
            background: none;
            border: none;
            padding: 4px;
            flex-shrink: 0;
        }
        .channel-card .fav-star:hover {
            color: #fbbf24;
            transform: scale(1.15);
        }
        .channel-card .fav-star.active {
            color: #fbbf24;
        }
        .channel-card .fav-star.active:hover {
            color: #f59e0b;
        }

        @keyframes pulseLive {
            0%,
            100% {
                opacity: 1;
            }
            50% {
                opacity: 0.4;
            }
        }

        /* ---- NOW PLAYING indicator ---- */
        .now-playing {
            padding: 8px 18px 12px 18px;
            border-bottom: 1px solid var(--border-glass);
            flex-shrink: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .now-playing .np-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--primary);
            animation: pulseLive 1.4s ease-in-out infinite;
            flex-shrink: 0;
        }
        .now-playing .np-label {
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            font-weight: 600;
        }
        .now-playing .np-name {
            font-size: 0.85rem;
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            color: #fff;
        }
        .now-playing .np-empty {
            color: var(--text-muted);
            font-size: 0.8rem;
            font-weight: 400;
        }

        /* ============================================================
               PLAYER BOX — this is the element we fullscreen
            ============================================================ */
        .player-box {
            position: relative;
            background: #000;
            border-radius: var(--radius);
            overflow: hidden;
            aspect-ratio: 16 / 9;
            width: 100%;
            flex-shrink: 0;
            box-shadow: var(--shadow-glass);
            border: 1px solid var(--border-glass);
            transition: border-radius 0.3s ease;
        }

        .player-box video {
            width: 100%;
            height: 100%;
            display: block;
            background: #0a0a0a;
            object-fit: contain;
        }

        /* ---- FULLSCREEN state for .player-box ---- */
        .player-box.fullscreen-mode {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            z-index: 9999;
            border-radius: 0 !important;
            border: none !important;
            box-shadow: none !important;
            aspect-ratio: auto !important;
            background: #000;
        }

        .player-box.fullscreen-mode video {
            object-fit: contain;
            width: 100%;
            height: 100%;
        }

        .player-box.fullscreen-mode .player-overlay {
            padding: 50px 24px 20px 24px;
        }

        .player-box.fullscreen-mode .player-overlay .controls-row button {
            width: 44px;
            height: 44px;
            font-size: 1.1rem;
        }

        .player-box.fullscreen-mode .player-overlay .controls-row .time-display {
            font-size: 0.85rem;
        }

        /* ---- Player overlay (controls) ---- */
        .player-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 40px 18px 14px 18px;
            background: linear-gradient(0deg, rgba(0, 0, 0, 0.85) 0%, transparent 100%);
            opacity: 0;
            transition: opacity 0.4s ease;
            pointer-events: none;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .player-box:hover .player-overlay,
        .player-box.controls-visible .player-overlay {
            opacity: 1;
            pointer-events: auto;
        }
        .player-overlay .controls-row {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }
        .player-overlay .controls-row button {
            background: rgba(255, 255, 255, 0.08);
            border: none;
            color: #fff;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
            font-size: 0.9rem;
            backdrop-filter: blur(4px);
            border: 1px solid rgba(255, 255, 255, 0.06);
        }
        .player-overlay .controls-row button:hover {
            background: rgba(255, 255, 255, 0.18);
            transform: scale(1.05);
        }
        .player-overlay .controls-row button.primary-btn {
            background: var(--primary);
            color: #000;
        }
        .player-overlay .controls-row button.primary-btn:hover {
            background: #00e067;
        }
        .player-overlay .controls-row .spacer {
            flex: 1;
        }
        .player-overlay .controls-row .time-display {
            font-size: 0.7rem;
            color: rgba(255, 255, 255, 0.7);
            font-weight: 500;
            font-variant-numeric: tabular-nums;
            padding: 0 6px;
            min-width: 80px;
            text-align: center;
        }
        .player-overlay .controls-row .live-indicator {
            font-size: 0.6rem;
            font-weight: 700;
            color: var(--danger);
            background: rgba(239, 68, 68, 0.2);
            padding: 2px 10px;
            border-radius: 50px;
            display: flex;
            align-items: center;
            gap: 5px;
            letter-spacing: 0.5px;
        }
        .player-overlay .controls-row .live-indicator i {
            font-size: 0.5rem;
        }

        /* ---- Volume slider (popup) ---- */
        .volume-wrap {
            position: relative;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .volume-slider-container {
            position: absolute;
            bottom: 48px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border-glass);
            border-radius: 30px;
            padding: 14px 8px;
            display: none;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.6);
            z-index: 50;
            min-width: 44px;
        }

        .volume-slider-container.open {
            display: flex;
        }

        .volume-slider-container .vol-track {
            width: 6px;
            height: 120px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 6px;
            position: relative;
            cursor: pointer;
            touch-action: none;
        }

        .volume-slider-container .vol-track .vol-fill {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 80%;
            background: var(--primary);
            border-radius: 6px;
            transition: height 0.05s linear;
        }

        .volume-slider-container .vol-track .vol-handle {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: var(--primary);
            box-shadow: 0 0 12px rgba(0, 200, 83, 0.4);
            border: 2px solid #fff;
            transition: bottom 0.05s linear;
            pointer-events: none;
        }

        .volume-slider-container .vol-percent {
            font-size: 0.7rem;
            font-weight: 600;
            color: #fff;
            text-align: center;
            padding-top: 2px;
            letter-spacing: 0.5px;
        }

        /* ---- Progress bar ---- */
        .progress-wrap {
            width: 100%;
            height: 4px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 4px;
            cursor: pointer;
            position: relative;
            transition: height 0.2s;
        }
        .progress-wrap:hover {
            height: 6px;
        }
        .progress-wrap .progress-fill {
            height: 100%;
            width: 0%;
            background: var(--primary);
            border-radius: 4px;
            transition: width 0.1s linear;
            position: relative;
        }
        .progress-wrap .progress-fill::after {
            content: '';
            position: absolute;
            right: -6px;
            top: 50%;
            transform: translateY(-50%);
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: var(--primary);
            opacity: 0;
            transition: opacity 0.2s;
            box-shadow: 0 0 12px rgba(0, 200, 83, 0.4);
        }
        .progress-wrap:hover .progress-fill::after {
            opacity: 1;
        }
        .progress-wrap .buffer-bar {
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            background: rgba(255, 255, 255, 0.10);
            border-radius: 4px;
            width: 0%;
            pointer-events: none;
        }

        /* ---- Loading spinner on player ---- */
        .player-loading {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: rgba(11, 16, 32, 0.7);
            backdrop-filter: blur(6px);
            z-index: 10;
            transition: opacity 0.5s ease;
            gap: 16px;
        }
        .player-loading.hidden {
            opacity: 0;
            pointer-events: none;
        }
        .player-loading .spinner {
            width: 48px;
            height: 48px;
            border: 4px solid rgba(255, 255, 255, 0.08);
            border-top-color: var(--primary);
            border-radius: 50%;
            animation: spin 0.9s linear infinite;
        }
        .player-loading .load-text {
            font-size: 0.8rem;
            color: var(--text-muted);
            font-weight: 500;
            letter-spacing: 0.3px;
        }
        .player-loading .load-icon {
            font-size: 2.2rem;
            color: var(--primary);
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* ---- Error overlay ---- */
        .player-error {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: rgba(11, 16, 32, 0.85);
            backdrop-filter: blur(8px);
            z-index: 11;
            transition: opacity 0.5s ease;
            gap: 12px;
            padding: 20px;
            text-align: center;
        }
        .player-error.hidden {
            opacity: 0;
            pointer-events: none;
        }
        .player-error i {
            font-size: 2.8rem;
            color: var(--danger);
        }
        .player-error h4 {
            font-size: 1rem;
            font-weight: 600;
        }
        .player-error p {
            font-size: 0.8rem;
            color: var(--text-muted);
            max-width: 300px;
        }
        .player-error button {
            margin-top: 6px;
            background: var(--accent);
            border: none;
            color: #fff;
            padding: 8px 24px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.8rem;
            cursor: pointer;
            transition: var(--transition);
            font-family: var(--font);
        }
        .player-error button:hover {
            background: #2563eb;
            transform: scale(1.03);
        }

        /* ---- Channel info below player ---- */
        .player-info {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 4px;
            flex-shrink: 0;
            min-height: 36px;
            flex-wrap: wrap;
            gap: 4px 12px;
        }
        .player-info .pi-left {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .player-info .pi-left .pi-name {
            font-weight: 600;
            font-size: 1rem;
            color: #fff;
        }
        .player-info .pi-left .pi-live {
            font-size: 0.65rem;
            font-weight: 700;
            color: var(--danger);
            display: flex;
            align-items: center;
            gap: 5px;
            background: rgba(239, 68, 68, 0.12);
            padding: 2px 12px;
            border-radius: 50px;
        }
        .player-info .pi-left .pi-live i {
            font-size: 0.5rem;
        }
        .player-info .pi-left .pi-group {
            font-size: 0.7rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.3px;
            background: rgba(255, 255, 255, 0.04);
            padding: 2px 12px;
            border-radius: 50px;
        }
        .player-info .pi-right {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .player-info .pi-right button {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid var(--border-glass);
            color: #fff;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
            font-size: 0.85rem;
        }
        .player-info .pi-right button:hover {
            background: rgba(255, 255, 255, 0.14);
            transform: scale(1.05);
        }
        .player-info .pi-right button.active {
            background: rgba(59, 130, 246, 0.2);
            border-color: var(--accent);
            color: var(--accent);
        }

        /* ============================================================
               MOBILE CHANNEL STRIP (horizontal scroll)
            ============================================================ */
        .mobile-strip-wrap {
            display: none;
            /* hidden by default, shown on mobile */
            flex-shrink: 0;
            background: var(--bg-card);
            backdrop-filter: blur(8px);
            border-radius: var(--radius-sm);
            border: 1px solid var(--border-glass);
            padding: 6px 10px;
            overflow-x: auto;
            overflow-y: hidden;
            white-space: nowrap;
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
            gap: 6px;
            min-height: 56px;
            align-items: center;
            box-shadow: var(--shadow-glass);
        }

        .mobile-strip-wrap::-webkit-scrollbar {
            height: 3px;
        }
        .mobile-strip-wrap::-webkit-scrollbar-track {
            background: transparent;
        }
        .mobile-strip-wrap::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 10px;
        }

        .mobile-strip-item {
            display: inline-flex;
            flex-shrink: 0;
            align-items: center;
            gap: 6px;
            padding: 4px 12px 4px 6px;
            border-radius: 30px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid transparent;
            cursor: pointer;
            transition: var(--transition);
            margin-right: 2px;
            font-size: 0.7rem;
            font-weight: 500;
            color: var(--text);
            white-space: nowrap;
        }

        .mobile-strip-item .strip-logo {
            width: 28px;
            height: 28px;
            border-radius: 6px;
            background: rgba(255, 255, 255, 0.06);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
        }
        .mobile-strip-item .strip-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .mobile-strip-item .strip-logo .fallback {
            font-size: 0.7rem;
            font-weight: 700;
            color: var(--text-muted);
        }
        .mobile-strip-item .strip-name {
            max-width: 80px;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .mobile-strip-item .strip-live {
            font-size: 0.5rem;
            color: var(--danger);
            font-weight: 700;
            padding-left: 2px;
        }
        .mobile-strip-item.active {
            background: rgba(0, 200, 83, 0.15);
            border-color: var(--primary);
            box-shadow: 0 0 12px rgba(0, 200, 83, 0.1);
        }
        .mobile-strip-item:hover {
            background: rgba(255, 255, 255, 0.08);
        }

        /* ============================================================
               MOBILE SIDEBAR TOGGLE
            ============================================================ */
        .sidebar-toggle {
            display: none;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid var(--border-glass);
            color: #fff;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 1.1rem;
            transition: var(--transition);
            flex-shrink: 0;
        }
        .sidebar-toggle:hover {
            background: rgba(255, 255, 255, 0.14);
        }

        /* ============================================================
               RESPONSIVE
            ============================================================ */
        @media (max-width: 1024px) {
            .sidebar {
                width: 280px;
            }
        }

        @media (max-width: 820px) {
            .app {
                padding: 8px 10px 10px 10px;
                gap: 8px;
            }
            .topbar {
                padding: 6px 12px 6px 14px;
                min-height: 50px;
                border-radius: 12px;
            }
            .topbar .logo {
                font-size: 1rem;
            }
            .topbar .logo i {
                font-size: 1.1rem;
            }
            .topbar .search-wrap {
                max-width: 180px;
                margin: 0 10px;
            }
            .topbar .search-wrap input {
                font-size: 0.75rem;
                padding: 6px 12px 6px 32px;
            }
            .topbar .search-wrap i {
                left: 10px;
                font-size: 0.75rem;
            }
            .topbar .actions button {
                width: 32px;
                height: 32px;
                font-size: 0.8rem;
            }

            .sidebar {
                position: fixed;
                top: 0;
                right: -320px;
                width: 300px;
                height: 100vh;
                z-index: 1000;
                border-radius: 0;
                border: none;
                box-shadow: -8px 0 40px rgba(0, 0, 0, 0.6);
                transition: right 0.35s cubic-bezier(0.4, 0, 0.2, 1);
                background: rgba(11, 16, 32, 0.96);
                backdrop-filter: blur(20px);
            }
            .sidebar.open {
                right: 0;
            }
            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5);
                z-index: 999;
                backdrop-filter: blur(2px);
            }
            .sidebar-overlay.open {
                display: block;
            }

            .sidebar-toggle {
                display: flex;
            }

            .player-box {
                aspect-ratio: 16 / 9;
                border-radius: 12px;
            }
            .player-overlay .controls-row button {
                width: 32px;
                height: 32px;
                font-size: 0.8rem;
            }
            .player-info .pi-left .pi-name {
                font-size: 0.85rem;
            }
            .player-info .pi-right button {
                width: 30px;
                height: 30px;
                font-size: 0.75rem;
            }

            /* Show mobile strip */
            .mobile-strip-wrap {
                display: flex;
            }

            .now-playing .np-name {
                font-size: 0.75rem;
            }
            .channel-card {
                padding: 8px 10px;
            }
            .channel-card .channel-name {
                font-size: 0.75rem;
            }
            .channel-card .channel-logo {
                width: 30px;
                height: 30px;
            }
        }

        @media (max-width: 480px) {
            .app {
                padding: 4px 6px 6px 6px;
                gap: 6px;
            }
            .topbar {
                padding: 4px 8px 4px 10px;
                min-height: 42px;
                border-radius: 10px;
            }
            .topbar .logo {
                font-size: 0.85rem;
                gap: 6px;
            }
            .topbar .logo i {
                font-size: 0.9rem;
            }
            .topbar .search-wrap {
                max-width: 120px;
                margin: 0 6px;
            }
            .topbar .search-wrap input {
                font-size: 0.7rem;
                padding: 4px 8px 4px 28px;
            }
            .topbar .search-wrap i {
                left: 8px;
                font-size: 0.65rem;
            }
            .topbar .actions button {
                width: 28px;
                height: 28px;
                font-size: 0.7rem;
            }

            .sidebar {
                width: 280px;
                right: -290px;
            }

            .player-box {
                aspect-ratio: 16 / 9;
                border-radius: 10px;
            }
            .player-overlay {
                padding: 20px 10px 8px 10px;
            }
            .player-overlay .controls-row {
                gap: 4px;
            }
            .player-overlay .controls-row button {
                width: 28px;
                height: 28px;
                font-size: 0.7rem;
            }
            .player-overlay .controls-row .time-display {
                font-size: 0.6rem;
                min-width: 60px;
            }
            .player-overlay .controls-row .live-indicator {
                font-size: 0.5rem;
                padding: 1px 8px;
            }

            .player-info {
                min-height: 30px;
                padding: 0 2px;
            }
            .player-info .pi-left .pi-name {
                font-size: 0.75rem;
            }
            .player-info .pi-left .pi-live {
                font-size: 0.55rem;
                padding: 1px 8px;
            }
            .player-info .pi-left .pi-group {
                font-size: 0.6rem;
                padding: 1px 8px;
            }
            .player-info .pi-right button {
                width: 26px;
                height: 26px;
                font-size: 0.65rem;
            }

            .sidebar-header h3 {
                font-size: 0.7rem;
            }
            .sidebar-search input {
                font-size: 0.7rem;
                padding: 5px 10px 5px 28px;
            }
            .sidebar-search i {
                left: 20px;
                font-size: 0.7rem;
            }
            .channel-card {
                padding: 6px 8px;
                gap: 8px;
            }
            .channel-card .channel-name {
                font-size: 0.7rem;
            }
            .channel-card .channel-logo {
                width: 26px;
                height: 26px;
            }
            .channel-card .live-badge {
                font-size: 0.5rem;
                padding: 1px 6px;
            }
            .now-playing {
                padding: 4px 12px 8px 12px;
            }
            .now-playing .np-name {
                font-size: 0.7rem;
            }
            .now-playing .np-label {
                font-size: 0.55rem;
            }

            .volume-slider-container .vol-track {
                height: 80px;
            }
            .volume-slider-container {
                padding: 10px 6px;
            }

            .mobile-strip-item .strip-name {
                max-width: 60px;
                font-size: 0.65rem;
            }
            .mobile-strip-item .strip-logo {
                width: 24px;
                height: 24px;
            }
            .mobile-strip-item {
                padding: 3px 8px 3px 4px;
            }
        }

        /* ============================================================
               UTILITIES
            ============================================================ */
        .hidden {
            display: none !important;
        }
        .text-ellipsis {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* ============================================================
               SKELETON LOADING
            ============================================================ */
        .skeleton {
            background: linear-gradient(90deg,
                    rgba(255, 255, 255, 0.04) 25%,
                    rgba(255, 255, 255, 0.08) 50%,
                    rgba(255, 255, 255, 0.04) 75%);
            background-size: 200% 100%;
            animation: shimmer 1.6s infinite;
            border-radius: 6px;
        }
        @keyframes shimmer {
            0% {
                background-position: 200% 0;
            }
            100% {
                background-position: -200% 0;
            }
        }

        .skeleton-card {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            margin-bottom: 4px;
            border-radius: var(--radius-sm);
        }
        .skeleton-card .sk-logo {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.04);
        }
        .skeleton-card .sk-text {
            flex: 1;
        }
        .skeleton-card .sk-text .sk-line {
            height: 10px;
            border-radius: 4px;
            background: rgba(255, 255, 255, 0.04);
            margin-bottom: 4px;
            width: 70%;
        }
        .skeleton-card .sk-text .sk-line:last-child {
            width: 40%;
            margin-bottom: 0;
            height: 8px;
        }

        /* ============================================================
               TOAST / NOTIFICATION
            ============================================================ */
        .toast {
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%) translateY(80px);
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border-glass);
            padding: 10px 24px;
            border-radius: 50px;
            font-size: 0.85rem;
            color: #fff;
            z-index: 9999;
            opacity: 0;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            pointer-events: none;
            white-space: nowrap;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .toast.show {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
            pointer-events: auto;
        }
        .toast i {
            font-size: 1rem;
        }
        .toast.success i {
            color: var(--primary);
        }
        .toast.error i {
            color: var(--danger);
        }
        .toast.info i {
            color: var(--accent);
        }

        /* ============================================================
               FULLSCREEN OVERRIDE for .player-box
            ============================================================ */
        .player-box.fullscreen-mode .player-overlay .controls-row button {
            background: rgba(255, 255, 255, 0.10);
        }
        .player-box.fullscreen-mode .player-overlay .controls-row button:hover {
            background: rgba(255, 255, 255, 0.22);
        }
        .player-box.fullscreen-mode .player-overlay .controls-row button.primary-btn {
            background: var(--primary);
            color: #000;
        }
        .player-box.fullscreen-mode .player-overlay .controls-row button.primary-btn:hover {
            background: #00e067;
        }

        /* ---- Volume slider inside fullscreen ---- */
        .player-box.fullscreen-mode .volume-slider-container {
            bottom: 56px;
        }
    </style>
</head>
<body>

    <!-- ====== BACKGROUND GLOW ====== -->
    <div class="bg-glow">
        <div class="orb"></div>
        <div class="orb"></div>
        <div class="orb"></div>
    </div>

    <!-- ====== TOAST ====== -->
    <div class="toast" id="toast">
        <i class="fas fa-circle-check"></i>
        <span id="toastMsg">Done</span>
    </div>

    <!-- ====== SIDEBAR OVERLAY (mobile) ====== -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- ====== APP ====== -->
    <div class="app">

        <!-- TOP BAR -->
        <header class="topbar">
            <div class="logo">
                <i class="fas fa-futbol"></i>
                <span>Sports IPTV</span>
            </div>

            <div class="search-wrap">
                <i class="fas fa-search"></i>
                <input type="text" id="globalSearch" placeholder="Search Sports Channel..." />
            </div>

            <div class="actions">
                <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle channel list">
                    <i class="fas fa-bars"></i>
                </button>
                <button id="fullscreenBtn" class="fullscreen-btn" aria-label="Fullscreen" title="Fullscreen (F)">
                    <i class="fas fa-expand"></i>
                </button>
            </div>
        </header>

        <!-- MAIN -->
        <div class="main">

            <!-- PLAYER COLUMN -->
            <div class="player-col">

                <!-- PLAYER BOX — this is the element we fullscreen -->
                <div class="player-box" id="playerBox">

                    <video id="videoPlayer" playsinline></video>

                    <!-- Loading -->
                    <div class="player-loading" id="playerLoading">
                        <div class="load-icon">⚽</div>
                        <div class="spinner"></div>
                        <div class="load-text">Loading stream...</div>
                    </div>

                    <!-- Error -->
                    <div class="player-error hidden" id="playerError">
                        <i class="fas fa-circle-exclamation"></i>
                        <h4>Unable to Play</h4>
                        <p id="errorMsg">Stream unavailable. Trying another...</p>
                        <button id="retryBtn">Retry</button>
                    </div>

                    <!-- Controls Overlay -->
                    <div class="player-overlay" id="playerOverlay">
                        <div class="progress-wrap" id="progressWrap">
                            <div class="buffer-bar" id="bufferBar"></div>
                            <div class="progress-fill" id="progressFill"></div>
                        </div>

                        <div class="controls-row">
                            <button id="prevBtn" title="Previous channel"><i class="fas fa-backward-step"></i></button>
                            <button id="playBtn" class="primary-btn" title="Play / Pause (Space)"><i class="fas fa-play"></i></button>
                            <button id="nextBtn" title="Next channel"><i class="fas fa-forward-step"></i></button>

                            <!-- Volume with slider popup -->
                            <div class="volume-wrap">
                                <button id="volumeBtn" title="Volume (M to mute)"><i class="fas fa-volume-high"></i></button>
                                <div class="volume-slider-container" id="volSliderContainer">
                                    <div class="vol-track" id="volTrack">
                                        <div class="vol-fill" id="volFill" style="height:80%;"></div>
                                        <div class="vol-handle" id="volHandle" style="bottom:20%;"></div>
                                    </div>
                                    <div class="vol-percent" id="volPercent">80%</div>
                                </div>
                            </div>

                            <span class="time-display" id="timeDisplay">0:00 / 0:00</span>

                            <span class="live-indicator" id="liveIndicator">
                                <i class="fas fa-circle"></i> LIVE
                            </span>

                            <span class="spacer"></span>

                            <button id="pipBtn" title="Picture in Picture"><i class="fas fa-window-restore"></i></button>
                            <button id="fsOverlayBtn" title="Fullscreen (F)"><i class="fas fa-expand"></i></button>
                        </div>
                    </div>
                </div>

                <!-- PLAYER INFO -->
                <div class="player-info">
                    <div class="pi-left">
                        <span class="pi-name" id="currentChannelName">Select a channel</span>
                        <span class="pi-live"><i class="fas fa-circle"></i> LIVE</span>
                        <span class="pi-group" id="currentGroup">Sports</span>
                    </div>
                    <div class="pi-right">
                        <button id="refreshBtn" title="Refresh stream"><i class="fas fa-rotate"></i></button>
                        <button id="favBtn" title="Add to favorites"><i class="far fa-star"></i></button>
                    </div>
                </div>

                <!-- MOBILE CHANNEL STRIP (horizontal scroll) -->
                <div class="mobile-strip-wrap" id="mobileStrip">
                    <!-- Rendered by JS -->
                </div>

            </div>

            <!-- SIDEBAR -->
            <aside class="sidebar" id="sidebar">
                <div class="sidebar-header">
                    <h3><i class="fas fa-list"></i> Sports Channels</h3>
                    <button class="fav-toggle" id="favToggle" title="Show favorites only">
                        <i class="far fa-star"></i>
                    </button>
                </div>

                <div class="sidebar-search">
                    <i class="fas fa-search"></i>
                    <input type="text" id="channelSearch" placeholder="Search channels..." />
                </div>

                <div class="now-playing" id="nowPlaying">
                    <span class="np-dot"></span>
                    <span class="np-label">Now Playing</span>
                    <span class="np-name" id="npName">—</span>
                </div>

                <div class="sidebar-list" id="channelList">
                    <!-- Rendered by JS -->
                </div>
            </aside>

        </div>
    </div>

    <script>
        // ================================================================
        //  DATA — full channel list (all channels combined)
        // ================================================================
        const CHANNELS = [
            // ---- Existing channels ----
            {
                id: 'dekho-craze',
                name: 'DekhoPrime CrazeTV',
                logo: 'https://raw.githubusercontent.com/imShakil/tvlink/refs/heads/main/dekho-prime-icon-192.webp',
                group: 'Sports',
                url: 'https://dfr80qz435crc.cloudfront.net/MNOP/Amagi/Caze/Caze_TV_BR/Caze_TV.m3u8'
            }, {
                id: 'tvri-sport',
                name: 'TVRI Sport',
                logo: 'https://assets.football-logos.cc/logos/tournaments/1500x1500/fifa-world-cup-2026--white.10e0b37b.png',
                group: 'Sports',
                url: 'http://103.148.44.38:8000/play/a05u/index.m3u8'
            }, {
                id: 'btv',
                name: 'BTV',
                logo: 'https://assets.football-logos.cc/logos/tournaments/1500x1500/fifa-world-cup-2026--white.10e0b37b.png',
                group: 'Live',
                url: 'http://198.195.239.50:8095/btv/tracks-v1a1/mono.m3u8'
            }, {
                id: 'tns-1',
                name: 'TNS 1',
                logo: 'https://assets.football-logos.cc/logos/tournaments/1500x1500/fifa-world-cup-2026--white.10e0b37b.png',
                group: 'Sports',
                url: 'http://s.rocketdns.info:8080/live/monstercable/Dq6jjknxCr/3146.ts'
            }, {
                id: 'tns-2',
                name: 'TNS 2',
                logo: 'https://assets.football-logos.cc/logos/tournaments/1500x1500/fifa-world-cup-2026--white.10e0b37b.png',
                group: 'Sports',
                url: 'http://s.rocketdns.info:8080/live/monstercable/Dq6jjknxCr/3145.ts'
            }, {
                id: 'somoy',
                name: 'Somoy TV',
                logo: 'https://assets.football-logos.cc/logos/tournaments/1500x1500/fifa-world-cup-2026--white.10e0b37b.png',
                group: 'Live',
                url: 'https://live.thebosstv.com:30443/dwlive/Somoy-TV/chunks.m3u8'
            }, {
                id: 'unite-8-1',
                name: 'Unite 8 Sports 1 HD',
                logo: 'https://assets.football-logos.cc/logos/tournaments/1500x1500/fifa-world-cup-2026--white.10e0b37b.png',
                group: 'Sports',
                url: 'http://starhub.pro/live/farhat-3379/67897-913379/741567.ts'
            }, {
                id: 'unite-8-2',
                name: 'Unite 8 Sports 2 HD',
                logo: 'https://assets.football-logos.cc/logos/tournaments/1500x1500/fifa-world-cup-2026--white.10e0b37b.png',
                group: 'Sports',
                url: 'http://212.102.34.8:9080/AndFlixHD/video.m3u8'
            }, {
                id: 'tvp-sports',
                name: 'TVP Sports',
                logo: 'https://assets.football-logos.cc/logos/tournaments/1500x1500/fifa-world-cup-2026--white.10e0b37b.png',
                group: 'Sports',
                url: 'https://1nyaler.streamhostingcdn.top/stream/89/index.m3u8'
            }, {
                id: 'bein-1',
                name: 'Bein Sports 1 720p',
                logo: 'https://assets.football-logos.cc/logos/tournaments/1500x1500/fifa-world-cup-2026--white.10e0b37b.png',
                group: 'Sports',
                url: 'https://1nyaler.streamhostingcdn.top/stream/23/index.m3u8'
            }, {
                id: 'bein-uhd',
                name: 'beIN SPORTS 1 UHD',
                logo: 'https://assets.football-logos.cc/logos/tournaments/1500x1500/fifa-world-cup-2026--white.10e0b37b.png',
                group: 'Sports',
                url: 'http://proxpanel.cc/h1wqD6CY/byxHYgX/707929'
            }, {
                id: 'm6',
                name: 'M6',
                logo: 'https://assets.football-logos.cc/logos/tournaments/1500x1500/fifa-world-cup-2026--white.10e0b37b.png',
                group: 'Sports',
                url: 'https://tv.beyondtaxconsultants.com/api/robi/lps/http://151.80.18.177:86/M6_HD/index.m3u8'
            }, {
                id: 'win-sports',
                name: 'WIN Sports',
                logo: 'https://assets.football-logos.cc/logos/tournaments/1500x1500/fifa-world-cup-2026--white.10e0b37b.png',
                group: 'Sports',
                url: 'https://1nyaler.streamhostingcdn.top/stream/32/index.m3u8'
            }, {
                id: 'fox',
                name: 'FOX',
                logo: 'https://assets.football-logos.cc/logos/tournaments/1500x1500/fifa-world-cup-2026--white.10e0b37b.png',
                group: 'Sports',
                url: 'http://84.17.50.102/fox/index.m3u8'
            }, {
                id: 'fs1',
                name: 'FS1',
                logo: 'https://assets.football-logos.cc/logos/tournaments/1500x1500/fifa-world-cup-2026--white.10e0b37b.png',
                group: 'Sports',
                url: 'http://fastshare1.com:8080/live/931461266/374152877/751354.ts?RKDYIPTV&token=rkdyiptv'
            }, {
                id: 's-football',
                name: 'S Football',
                logo: 'https://assets.football-logos.cc/logos/tournaments/1500x1500/fifa-world-cup-2026--white.10e0b37b.png',
                group: 'Sports',
                url: 'http://rgkkw.live/live/1Aoen7elp5/IgMJ60tmAa/745149.ts'
            }, {
                id: 'ptv-4k',
                name: 'PTV 4K',
                logo: 'https://assets.football-logos.cc/logos/tournaments/1500x1500/fifa-world-cup-2026--white.10e0b37b.png',
                group: 'Live',
                url: 'http://starhub.pro/live/farhat-3379/67897-913379/89.ts'
            }, {
                id: 'telemundo',
                name: 'Telemundo',
                logo: 'https://assets.football-logos.cc/logos/tournaments/1500x1500/fifa-world-cup-2026--white.10e0b37b.png',
                group: 'Sports',
                url: 'https://nbculocallive.akamaized.net/hls/live/2037499/puertorico/stream1/master.m3u8'
            }, {
                id: 'espn-s2',
                name: 'ESPN S2',
                logo: 'https://assets.football-logos.cc/logos/tournaments/1500x1500/fifa-world-cup-2026--white.10e0b37b.png',
                group: 'Sports',
                url: 'http://186.33.40.97:8789/play/20'
            }, {
                id: 'd-sports',
                name: 'D Sports',
                logo: 'https://assets.football-logos.cc/logos/tournaments/1500x1500/fifa-world-cup-2026--white.10e0b37b.png',
                group: 'Sports',
                url: 'https://1nyaler.streamhostingcdn.top/stream/106/index.m3u8'
            }, {
                id: 'tudn-sports',
                name: 'Tudn Sports',
                logo: 'https://assets.football-logos.cc/logos/tournaments/1500x1500/fifa-world-cup-2026--white.10e0b37b.png',
                group: 'Sports',
                url: 'https://1nyaler.streamhostingcdn.top/stream/52/index.m3u8'
            },

            // ---- New channels from the provided list (Star, Sony, etc.) ----
            {
                id: 'star-sports-1-hd-1',
                name: 'Star Sports 1 HD',
                logo: 'https://raw.githubusercontent.com/subirkumarpaul/Logo/main/Star%20Sports%201%40.jpeg',
                group: 'Sports',
                url: 'http://103.182.170.32:8888/play/a040'
            }, {
                id: 'star-sports-hindi-hd',
                name: 'Star Sports Hindi HD',
                logo: 'https://raw.githubusercontent.com/subirkumarpaul/Logo/main/Star%20Sports%201%40.jpeg',
                group: 'Sports',
                url: 'http://103.182.170.32:8888/play/a04e'
            }, {
                id: 'star-sports-1-hd-2',
                name: 'Star Sports 1 HD (alt)',
                logo: 'https://raw.githubusercontent.com/subirkumarpaul/Logo/main/Star%20Sports%201%40.jpeg',
                group: 'Sports',
                url: 'http://41.205.93.154/STARSPORTS1/index.m3u8'
            }, {
                id: 'star-sports-1-hd-hindi',
                name: 'Star Sports 1 HD Hindi',
                logo: 'https://raw.githubusercontent.com/subirkumarpaul/Logo/main/Star%20Sports%201%40.jpeg',
                group: 'Sports',
                url: 'http://103.182.170.32:8888/play/a02m'
            }, {
                id: 'star-sports-2',
                name: 'Star Sports 2',
                logo: 'https://raw.githubusercontent.com/subirkumarpaul/Logo/main/Star%20Sports%202%40.jpeg',
                group: 'Sports',
                url: 'http://103.182.170.32:8888/play/a03e'
            }, {
                id: 'star-sports-select-1',
                name: 'Star Sports Select 1',
                logo: 'https://raw.githubusercontent.com/subirkumarpaul/Logo/main/Star%20Sports%20Select%201%40.jpeg',
                group: 'Sports',
                url: 'http://103.182.170.32:8888/play/a045'
            }, {
                id: 'star-sports-select-2',
                name: 'Star Sports Select 2',
                logo: 'https://raw.githubusercontent.com/subirkumarpaul/Logo/main/Star%20Sports%20Select%20%202%40.jpeg',
                group: 'Sports',
                url: 'http://103.182.170.32:8888/play/a047'
            }, {
                id: 'sony-ten-1-hd-1',
                name: 'Sony Sports Ten 1 HD',
                logo: 'https://raw.githubusercontent.com/subirkumarpaul/Logo/main/Sony%20Sports%20Ten%201.png',
                group: 'Sports',
                url: 'http://103.182.170.32:8888/play/a04j'
            }, {
                id: 'sony-ten-1-hd-2',
                name: 'Sony Sports Ten 1 HD (alt)',
                logo: 'https://raw.githubusercontent.com/subirkumarpaul/Logo/main/Sony%20Sports%20Ten%201.png',
                group: 'Sports',
                url: 'http://103.182.170.32:8888/play/a039'
            }, {
                id: 'sony-ten-2-hd',
                name: 'Sony Sports Ten 2 HD',
                logo: 'https://raw.githubusercontent.com/subirkumarpaul/Logo/56e54462053b1b278b80b532c89c01f17e360fd5/Sony%20Sports%20Ten%202.png',
                group: 'Sports',
                url: 'http://103.229.254.25:7001/play/a0ef/index.m3u8'
            }, {
                id: 'sony-ten-3-hd-1',
                name: 'Sony Sports Ten 3 HD',
                logo: 'https://raw.githubusercontent.com/subirkumarpaul/Logo/56e54462053b1b278b80b532c89c01f17e360fd5/Sony%20Sports%20Ten%203.png',
                group: 'Sports',
                url: 'http://103.182.170.32:8888/play/a03p'
            }, {
                id: 'sony-ten-3-hd-2',
                name: 'Sony Sports Ten 3 HD (alt)',
                logo: 'https://raw.githubusercontent.com/subirkumarpaul/Logo/56e54462053b1b278b80b532c89c01f17e360fd5/Sony%20Sports%20Ten%203.png',
                group: 'Sports',
                url: 'http://103.182.170.32:8888/play/a03a'
            }, {
                id: 'sony-ten-3-hd-3',
                name: 'Sony Sports Ten 3 HD (alt2)',
                logo: 'https://raw.githubusercontent.com/subirkumarpaul/Logo/56e54462053b1b278b80b532c89c01f17e360fd5/Sony%20Sports%20Ten%203.png',
                group: 'Sports',
                url: 'http://103.99.249.139/sonyten3/index.m3u8'
            }, {
                id: 'sony-ten-4',
                name: 'Sony Sports Ten 4',
                logo: 'https://raw.githubusercontent.com/subirkumarpaul/Logo/main/Sony%20Sports%20Ten%204.png',
                group: 'Sports',
                url: 'http://103.182.170.32:8888/play/a036'
            }, {
                id: 'sony-ten-5-hd',
                name: 'Sony Sports Ten 5 HD',
                logo: 'https://raw.githubusercontent.com/subirkumarpaul/Logo/56e54462053b1b278b80b532c89c01f17e360fd5/Sony%20Sports%20Ten%205.png',
                group: 'Sports',
                url: 'http://103.182.170.32:8888/play/a034'
            }, {
                id: 'dd-sports-2-0',
                name: 'DD Sports 2.0',
                logo: '',
                group: 'Sports',
                url: 'https://d3qs3d2rkhfqrt.cloudfront.net/out/v1/b17adfe543354fdd8d189b110617cddd/index.m3u8'
            }, {
                id: 'eurosports-hd',
                name: 'Eurosports HD',
                logo: 'https://raw.githubusercontent.com/subirkumarpaul/Logo/main/Eurosports.png',
                group: 'Sports',
                url: 'http://103.161.153.165:8000/play/a01b/index.m3u8'
            }, {
                id: 'ptv-sports-new',
                name: 'PTV Sports',
                logo: 'https://raw.githubusercontent.com/subirkumarpaul/Logo/main/PTV%20Sports.png',
                group: 'Sports',
                url: 'http://163.61.227.29:8000/play/a05l/40652310.m3u8'
            }, {
                id: 'a-sports',
                name: 'A Sports',
                logo: 'https://raw.githubusercontent.com/subirkumarpaul/Logo/main/A%20Sports.png',
                group: 'Sports',
                url: 'http://163.61.227.29:8000/play/a03t/58044238.m3u8'
            }, {
                id: 'bein-sports-1-new',
                name: 'Bein Sports 1',
                logo: '',
                group: 'Sports',
                url: 'http://103.161.153.165:8000/play/a03z/index.m3u8'
            },

            // ---- New channels from the second list (Football World Cup, etc.) ----
            {
                id: 'wc-1',
                name: 'Football World Cup 2026',
                logo: 'https://carboncredits.com/wp-content/uploads/2025/09/shutterstock_2306088965-e1757112807302.jpg',
                group: 'Live',
                url: 'http://172.31.235.10:8080/hls/1-btv/0_1/index.m3u8?tkn=2964601984'
            }, {
                id: 'wc-2',
                name: 'Football World Cup 2026',
                logo: 'https://carboncredits.com/wp-content/uploads/2025/09/shutterstock_2306088965-e1757112807302.jpg',
                group: 'Sports',
                url: 'http://114.130.57.233:8080/manik-kutta-moharaza-kuttar-baccha-t.me/tvserverhd/video.m3u8?token=manik-kuttar-baccha-t.me/tvserverhd'
            }, {
                id: 'wc-3',
                name: 'Football World Cup 2026',
                logo: 'https://carboncredits.com/wp-content/uploads/2025/09/shutterstock_2306088965-e1757112807302.jpg',
                group: 'Sports',
                url: 'https://cdn-tt.pages.dev/ch5.m3u8'
            }, {
                id: 'wc-4',
                name: 'Football World Cup 2026',
                logo: 'https://carboncredits.com/wp-content/uploads/2025/09/shutterstock_2306088965-e1757112807302.jpg',
                group: 'Sports',
                url: 'https://kazimmt.ami.bd/playlist/TF/TF-3.m3u8'
            }, {
                id: 'wc-5',
                name: 'Football World Cup 2026',
                logo: 'https://carboncredits.com/wp-content/uploads/2025/09/shutterstock_2306088965-e1757112807302.jpg',
                group: 'Sports',
                url: 'https://kazimmt.ami.bd/playlist/TF/TF-2.m3u8'
            }, {
                id: 'wc-6',
                name: 'Football World Cup 2026',
                logo: 'https://carboncredits.com/wp-content/uploads/2025/09/shutterstock_2306088965-e1757112807302.jpg',
                group: 'Live',
                url: 'http://198.195.239.50:8095/tsports/tracks-v1a1/mono.m3u8'
            }, {
                id: 'wc-7',
                name: 'Football World Cup 2026',
                logo: 'https://carboncredits.com/wp-content/uploads/2025/09/shutterstock_2306088965-e1757112807302.jpg',
                group: 'Live',
                url: 'http://198.195.239.50:8095/tsports/tracks-v1/mono.m3u8'
            }, {
                id: 'wc-8',
                name: 'Football World Cup 2026',
                logo: 'https://carboncredits.com/wp-content/uploads/2025/09/shutterstock_2306088965-e1757112807302.jpg',
                group: 'Live',
                url: 'http://172.31.235.10:8080/hls/34-tsportssd/0_1/index.m3u8?tkn=524240653'
            }, {
                id: 'wc-9',
                name: 'Football World Cup 2026',
                logo: 'https://carboncredits.com/wp-content/uploads/2025/09/shutterstock_2306088965-e1757112807302.jpg',
                group: 'Sports',
                url: 'http://114.130.57.233:8080/LIVE-Sports/video.m3u8?token=SkQuhAXZxgBan1'
            }, {
                id: 'wc-10',
                name: 'Football World Cup 2026',
                logo: 'https://carboncredits.com/wp-content/uploads/2025/09/shutterstock_2306088965-e1757112807302.jpg',
                group: 'Live',
                url: 'http://172.31.235.10:8080/hls/17-somoy/0_1/index.m3u8?tkn=2469229776'
            }, {
                id: 'wc-11',
                name: 'Football World Cup 2026',
                logo: 'https://carboncredits.com/wp-content/uploads/2025/09/shutterstock_2306088965-e1757112807302.jpg',
                group: 'Live',
                url: 'http://198.195.239.50:8095/somoyTv/tracks-v1a1/mono.m3u8'
            }, {
                id: 'wc-12',
                name: 'Football World Cup 2026',
                logo: 'https://carboncredits.com/wp-content/uploads/2025/09/shutterstock_2306088965-e1757112807302.jpg',
                group: 'Live',
                url: 'https://live.thebosstv.com:30443/dwlive/Somoy-TV/playlist.m3u8'
            }, {
                id: 'wc-13',
                name: 'Football World Cup 2026',
                logo: 'https://carboncredits.com/wp-content/uploads/2025/09/shutterstock_2306088965-e1757112807302.jpg',
                group: 'Live',
                url: 'http://114.130.57.224:8080/Somoy-TV-3Mb/tracks-v1a1/mono.m3u8?token=SkQuhAXZxgBan1'
            }, {
                id: 'wc-14',
                name: 'Football World Cup 2026',
                logo: 'https://carboncredits.com/wp-content/uploads/2025/09/shutterstock_2306088965-e1757112807302.jpg',
                group: 'Live',
                url: 'http://198.195.239.50:8095/ptv/tracks-v1a1/mono.m3u8'
            }, {
                id: 'wc-15',
                name: 'Football World Cup 2026',
                logo: 'https://carboncredits.com/wp-content/uploads/2025/09/shutterstock_2306088965-e1757112807302.jpg',
                group: 'Live',
                url: 'http://198.195.239.50:8095/unt-s/video.m3u8'
            }, {
                id: 'wc-16',
                name: 'Football World Cup 2026',
                logo: 'https://carboncredits.com/wp-content/uploads/2025/09/shutterstock_2306088965-e1757112807302.jpg',
                group: 'Sports',
                url: 'http://str2.v3v3v.xyz:2082/live/rokhsi25_951396/POm6KqnW/277428.ts'
            }, {
                id: 'wc-17',
                name: 'Unknown',
                logo: '',
                group: 'Sports',
                url: 'https://test.movielinkbd.com/storage/relay/test/index.m3u8'
            }, {
                id: 'wc-18',
                name: 'Football World Cup 2026',
                logo: 'https://carboncredits.com/wp-content/uploads/2025/09/shutterstock_2306088965-e1757112807302.jpg',
                group: 'Live',
                url: 'https://estreams.tv.nej.cz/dash/CH_TVP_SPORT_Portable.ism/playlist.mpd'
            }, {
                id: 'wc-19',
                name: 'Football World Cup 2026',
                logo: 'https://carboncredits.com/wp-content/uploads/2025/09/shutterstock_2306088965-e1757112807302.jpg',
                group: 'Live',
                url: 'http://starhub.pro/live/farhat-3379/67897-913379/742610.ts'
            }, {
                id: 'wc-20',
                name: 'Football World Cup 2026',
                logo: 'https://carboncredits.com/wp-content/uploads/2025/09/shutterstock_2306088965-e1757112807302.jpg',
                group: 'Sports',
                url: 'https://corestream.ronaldovurdu.help//trt1/tracks-v1a1/mono.m3u8'
            }, {
                id: 'wc-21',
                name: 'Football World Cup 2026',
                logo: 'https://carboncredits.com/wp-content/uploads/2025/09/shutterstock_2306088965-e1757112807302.jpg',
                group: 'Live',
                url: 'http://starhub.pro/live/farhat-3379/67897-913379/744524.ts'
            }, {
                id: 'wc-22',
                name: 'Football World Cup 2026',
                logo: 'https://carboncredits.com/wp-content/uploads/2025/09/shutterstock_2306088965-e1757112807302.jpg',
                group: 'Live',
                url: 'http://starhub.pro/live/farhat-3379/67897-913379/744527.ts'
            }, {
                id: 'wc-23',
                name: 'Football World Cup 2026 4K',
                logo: 'https://carboncredits.com/wp-content/uploads/2025/09/shutterstock_2306088965-e1757112807302.jpg',
                group: 'Sports',
                url: 'http://starhub.pro/live/farhat-3379/67897-913379/745269.ts'
            }, {
                id: 'wc-24',
                name: 'Live Sports',
                logo: 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRPCvTmUhiKDs4ehoVpFLh7xwdCNK2-N_gNFqnaOM4YRQ&s=10',
                group: 'Sports',
                url: 'https://tvsen7.aynaott.com/sspts1/tracks-v1a1/mono.ts.m3u8'
            }, {
                id: 'wc-25',
                name: 'Live Sports',
                logo: 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRPCvTmUhiKDs4ehoVpFLh7xwdCNK2-N_gNFqnaOM4YRQ&s=10',
                group: 'Sports',
                url: 'http://198.195.239.50:8095/Eurosport/index.m3u8'
            }, {
                id: 'wc-26',
                name: 'T Sports',
                logo: 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRPCvTmUhiKDs4ehoVpFLh7xwdCNK2-N_gNFqnaOM4YRQ&s=10',
                group: 'Sports',
                url: 'http://198.195.239.50:8095/Tsports/tracks-v1a1/mono.m3u8'
            }, {
                id: 'wc-27',
                name: 'Willow',
                logo: 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRPCvTmUhiKDs4ehoVpFLh7xwdCNK2-N_gNFqnaOM4YRQ&s=10',
                group: 'Sports',
                url: 'http://198.195.239.50:8095/WiLLow/index.m3u8'
            }, {
                id: 'wc-28',
                name: 'PTV Sports',
                logo: 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRPCvTmUhiKDs4ehoVpFLh7xwdCNK2-N_gNFqnaOM4YRQ&s=10',
                group: 'Sports',
                url: 'http://198.195.239.50:8095/PTV-kutta/video.m3u8'
            }, {
                id: 'wc-29',
                name: 'T Sports',
                logo: 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRPCvTmUhiKDs4ehoVpFLh7xwdCNK2-N_gNFqnaOM4YRQ&s=10',
                group: 'Sports',
                url: 'https://tvsen7.aynaott.com/tsports-hd/tracks-v1a1/mono.ts.m3u8'
            }, {
                id: 'wc-30',
                name: 'Nagorik TV',
                logo: 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRPCvTmUhiKDs4ehoVpFLh7xwdCNK2-N_gNFqnaOM4YRQ&s=10',
                group: 'Sports',
                url: 'http://198.195.239.50:8095/nagorik/tracks-v1a1/mono.m3u8'
            }, {
                id: 'wc-31',
                name: 'Live Sports',
                logo: 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRPCvTmUhiKDs4ehoVpFLh7xwdCNK2-N_gNFqnaOM4YRQ&s=10',
                group: 'Sports',
                url: 'http://103.161.153.165:8000/play/a02f/index.m3u8'
            }, {
                id: 'wc-32',
                name: 'Premier League',
                logo: 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRPCvTmUhiKDs4ehoVpFLh7xwdCNK2-N_gNFqnaOM4YRQ&s=10',
                group: 'Sports',
                url: 'https://premierleagpl23.akamaized.net/hls/live/2107108/tapmad47832/level_3.m3u8'
            }, {
                id: 'wc-33',
                name: 'Live Sports',
                logo: 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRPCvTmUhiKDs4ehoVpFLh7xwdCNK2-N_gNFqnaOM4YRQ&s=10',
                group: 'Sports',
                url: 'http://103.229.254.25:7001/play/a087/index.m3u8'
            }, {
                id: 'wc-34',
                name: 'Willow',
                logo: 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRPCvTmUhiKDs4ehoVpFLh7xwdCNK2-N_gNFqnaOM4YRQ&s=10',
                group: 'Sports',
                url: 'http://27.124.71.27/Willow_Extra/index.m3u8'
            }, {
                id: 'wc-35',
                name: 'Live Sports',
                logo: 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRPCvTmUhiKDs4ehoVpFLh7xwdCNK2-N_gNFqnaOM4YRQ&s=10',
                group: 'Sports',
                url: 'http://tvn1.chowdhury-shaheb.com/starsport1/index.m3u8'
            }, {
                id: 'wc-36',
                name: 'Live Sports',
                logo: 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRPCvTmUhiKDs4ehoVpFLh7xwdCNK2-N_gNFqnaOM4YRQ&s=10',
                group: 'Sports',
                url: 'http://tvn1.chowdhury-shaheb.com/starsport2/index.m3u8'
            }, {
                id: 'wc-37',
                name: 'Sharq Game TV',
                logo: 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRPCvTmUhiKDs4ehoVpFLh7xwdCNK2-N_gNFqnaOM4YRQ&s=10',
                group: 'Sports',
                url: 'https://stream.snexus.co/live/SHARQ_GAME_TV/main_stream.m3u8'
            }, {
                id: 'wc-38',
                name: 'T Sports',
                logo: 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRPCvTmUhiKDs4ehoVpFLh7xwdCNK2-N_gNFqnaOM4YRQ&s=10',
                group: 'Sports',
                url: 'https://live.tsports.com/mobile_hls/tsports_live_1/playlist.m3u8'
            }, {
                id: 'wc-39',
                name: 'T Sports',
                logo: 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRPCvTmUhiKDs4ehoVpFLh7xwdCNK2-N_gNFqnaOM4YRQ&s=10',
                group: 'Sports',
                url: 'https://live.tsports.com/mobile_hls/tsports_live_3/playlist.m3u8'
            }, {
                id: 'wc-40',
                name: 'BTV Sangsad',
                logo: 'https://raw.githubusercontent.com/subirkumarpaul/Logo/main/BTV%20National.png',
                group: 'Bangla',
                url: 'https://owrcovcrpy.gpcdn.net/bpk-tv/1713/output/index.m3u8'
            }, {
                id: 'wc-41',
                name: 'BTV News',
                logo: 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ4GdTIOJgWg5_BCr3ZDvEzBOMt6gt0QoybcQ&usqp=CAU',
                group: 'Bangla',
                url: 'https://streams.btvlive.gov.bd/live/37f2df30-3edf-42f3-a2ee-6185002c841c/BD/d96eb7f4-83c2-4472-9597-3568390a8ebf/index.m3u8'
            }, {
                id: 'wc-42',
                name: 'T Sports',
                logo: 'https://raw.githubusercontent.com/subirkumarpaul/Logo/main/T%20Sports.png',
                group: 'Bangla',
                url: 'https://live.tsports.com/mobile_hls/tsports_live_2/playlist.m3u8'
            }, {
                id: 'wc-43',
                name: 'Gazi TV',
                logo: 'https://raw.githubusercontent.com/subirkumarpaul/Logo/main/Gazi%20TV.jpg',
                group: 'Bangla',
                url: 'http://tvn1.chowdhury-shaheb.com/gazitv/index.m3u8'
            }
        ];

        // ================================================================
        //  STATE
        // ================================================================
        let currentChannel = null;
        let currentIndex = -1;
        let isPlaying = false;
        let isMuted = false;
        let volume = 0.8;
        let favorites = JSON.parse(localStorage.getItem('sports_iptv_favorites') || '[]');
        let showFavorites = false;
        let searchQuery = '';
        let hls = null;
        let isPiP = false;
        let isFullscreen = false;
        let retryCount = 0;
        const MAX_RETRIES = 2;
        let isVolumeSliderOpen = false;

        // DOM refs
        const video = document.getElementById('videoPlayer');
        const playBtn = document.getElementById('playBtn');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const volumeBtn = document.getElementById('volumeBtn');
        const progressFill = document.getElementById('progressFill');
        const bufferBar = document.getElementById('bufferBar');
        const progressWrap = document.getElementById('progressWrap');
        const timeDisplay = document.getElementById('timeDisplay');
        const liveIndicator = document.getElementById('liveIndicator');
        const channelList = document.getElementById('channelList');
        const channelSearch = document.getElementById('channelSearch');
        const globalSearch = document.getElementById('globalSearch');
        const currentChannelName = document.getElementById('currentChannelName');
        const currentGroup = document.getElementById('currentGroup');
        const npName = document.getElementById('npName');
        const favBtn = document.getElementById('favBtn');
        const favToggle = document.getElementById('favToggle');
        const refreshBtn = document.getElementById('refreshBtn');
        const pipBtn = document.getElementById('pipBtn');
        const fullscreenBtn = document.getElementById('fullscreenBtn');
        const fsOverlayBtn = document.getElementById('fsOverlayBtn');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const playerLoading = document.getElementById('playerLoading');
        const playerError = document.getElementById('playerError');
        const errorMsg = document.getElementById('errorMsg');
        const retryBtn = document.getElementById('retryBtn');
        const playerBox = document.getElementById('playerBox');
        const playerOverlay = document.getElementById('playerOverlay');
        const toast = document.getElementById('toast');
        const toastMsg = document.getElementById('toastMsg');
        const mobileStrip = document.getElementById('mobileStrip');

        // Volume slider elements
        const volSliderContainer = document.getElementById('volSliderContainer');
        const volTrack = document.getElementById('volTrack');
        const volFill = document.getElementById('volFill');
        const volHandle = document.getElementById('volHandle');
        const volPercent = document.getElementById('volPercent');

        // ================================================================
        //  TOAST
        // ================================================================
        let toastTimer = null;

        function showToast(message, type = 'info') {
            toast.className = 'toast ' + type;
            toastMsg.textContent = message;
            const icons = {
                success: 'fa-circle-check',
                error: 'fa-circle-exclamation',
                info: 'fa-circle-info'
            };
            toast.querySelector('i').className = 'fas ' + (icons[type] || icons.info);
            toast.classList.add('show');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => toast.classList.remove('show'), 2800);
        }

        // ================================================================
        //  FAVORITES
        // ================================================================
        function saveFavorites() {
            localStorage.setItem('sports_iptv_favorites', JSON.stringify(favorites));
            updateFavToggleUI();
            renderChannels();
            renderMobileStrip();
        }

        function toggleFavorite(channelId) {
            const idx = favorites.indexOf(channelId);
            if (idx > -1) {
                favorites.splice(idx, 1);
                showToast('Removed from favorites', 'info');
            } else {
                favorites.push(channelId);
                showToast('Added to favorites ⭐', 'success');
            }
            saveFavorites();
            updateFavBtnUI();
        }

        function isFavorite(channelId) {
            return favorites.includes(channelId);
        }

        function updateFavToggleUI() {
            const hasFavs = favorites.length > 0;
            if (showFavorites && !hasFavs) {
                showFavorites = false;
            }
            favToggle.classList.toggle('active', showFavorites && hasFavs);
            favToggle.innerHTML = showFavorites ?
                '<i class="fas fa-star" style="color:#fbbf24;"></i>' :
                '<i class="far fa-star"></i>';
        }

        function updateFavBtnUI() {
            if (!currentChannel) {
                favBtn.innerHTML = '<i class="far fa-star"></i>';
                return;
            }
            const fav = isFavorite(currentChannel.id);
            favBtn.innerHTML = fav ? '<i class="fas fa-star" style="color:#fbbf24;"></i>' :
                '<i class="far fa-star"></i>';
        }

        // ================================================================
        //  RENDER CHANNELS (sidebar)
        // ================================================================
        function renderChannels() {
            let list = [...CHANNELS];

            if (showFavorites) {
                list = list.filter(ch => favorites.includes(ch.id));
            }

            const q = searchQuery.trim().toLowerCase();
            if (q) {
                list = list.filter(ch => ch.name.toLowerCase().includes(q));
            }

            if (list.length === 0) {
                channelList.innerHTML = `
                        <div style="padding:30px 16px;text-align:center;color:var(--text-muted);font-size:0.85rem;">
                            <i class="fas fa-search" style="font-size:1.4rem;display:block;margin-bottom:10px;opacity:0.5;"></i>
                            No channels found
                        </div>
                    `;
                return;
            }

            let html = '';
            list.forEach((ch) => {
                const active = currentChannel && currentChannel.id === ch.id ? 'active' : '';
                const fav = isFavorite(ch.id);
                const initial = ch.name.charAt(0).toUpperCase();

                html += `
                        <div class="channel-card ${active}" data-id="${ch.id}">
                            <div class="channel-logo">
                                ${ch.logo ? `<img src="${ch.logo}" alt="${ch.name}" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';" />` : ''}
                                <div class="fallback" style="${ch.logo ? 'display:none;' : 'display:flex;'}">${initial}</div>
                            </div>
                            <div class="channel-info">
                                <div class="channel-name">${ch.name}</div>
                                <div class="channel-group">${ch.group}</div>
                            </div>
                            <span class="live-badge"><i class="fas fa-circle"></i> LIVE</span>
                            <button class="fav-star ${fav?'active':''}" data-id="${ch.id}" title="Toggle favorite">
                                <i class="${fav?'fas':'far'} fa-star"></i>
                            </button>
                        </div>
                    `;
            });

            channelList.innerHTML = html;

            channelList.querySelectorAll('.channel-card').forEach(el => {
                const id = el.dataset.id;
                el.addEventListener('click', (e) => {
                    if (e.target.closest('.fav-star')) return;
                    const ch = CHANNELS.find(c => c.id === id);
                    if (ch) playChannel(ch);
                    closeSidebar();
                });
            });

            channelList.querySelectorAll('.fav-star').forEach(el => {
                const id = el.dataset.id;
                el.addEventListener('click', (e) => {
                    e.stopPropagation();
                    toggleFavorite(id);
                });
            });

            if (currentChannel) {
                npName.textContent = currentChannel.name;
            } else {
                npName.textContent = '—';
            }

            updateFavBtnUI();
            renderMobileStrip(); // keep mobile strip in sync
        }

        // ================================================================
        //  RENDER MOBILE STRIP (horizontal scroll)
        // ================================================================
        function renderMobileStrip() {
            let list = [...CHANNELS];
            const q = searchQuery.trim().toLowerCase();
            if (q) {
                list = list.filter(ch => ch.name.toLowerCase().includes(q));
            }
            if (showFavorites) {
                list = list.filter(ch => favorites.includes(ch.id));
            }
            if (list.length === 0) {
                mobileStrip.innerHTML = `<span style="color:var(--text-muted);font-size:0.7rem;padding:4px 8px;">No channels</span>`;
                return;
            }

            let html = '';
            list.forEach(ch => {
                const active = currentChannel && currentChannel.id === ch.id ? 'active' : '';
                const initial = ch.name.charAt(0).toUpperCase();
                html += `
                        <div class="mobile-strip-item ${active}" data-id="${ch.id}">
                            <div class="strip-logo">
                                ${ch.logo ? `<img src="${ch.logo}" alt="${ch.name}" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';" />` : ''}
                                <div class="fallback" style="${ch.logo ? 'display:none;' : 'display:flex;'}">${initial}</div>
                            </div>
                            <span class="strip-name">${ch.name}</span>
                            <span class="strip-live">●</span>
                        </div>
                    `;
            });

            mobileStrip.innerHTML = html;

            mobileStrip.querySelectorAll('.mobile-strip-item').forEach(el => {
                const id = el.dataset.id;
                el.addEventListener('click', () => {
                    const ch = CHANNELS.find(c => c.id === id);
                    if (ch) playChannel(ch);
                });
            });

            // Auto-scroll to active item
            const activeEl = mobileStrip.querySelector('.mobile-strip-item.active');
            if (activeEl) {
                activeEl.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
            }
        }

        // ================================================================
        //  PLAYER — HLS.js
        // ================================================================
        function playChannel(channel, autoRetry = true) {
            if (!channel) return;

            if (hls) {
                hls.destroy();
                hls = null;
            }
            video.removeAttribute('src');
            video.load();

            currentChannel = channel;
            currentIndex = CHANNELS.findIndex(c => c.id === channel.id);
            currentChannelName.textContent = channel.name;
            currentGroup.textContent = channel.group;
            npName.textContent = channel.name;
            updateFavBtnUI();

            localStorage.setItem('sports_iptv_last', channel.id);

            playerLoading.classList.remove('hidden');
            playerError.classList.add('hidden');
            retryCount = 0;

            renderChannels(); // updates sidebar and strip

            loadStream(channel.url, channel);
        }

        function loadStream(url, channel) {
            if (video.canPlayType('application/vnd.apple.mpegurl')) {
                video.src = url;
                video.play().catch(() => {
                    loadWithHLS(url, channel);
                });
            } else {
                loadWithHLS(url, channel);
            }
        }

        function loadWithHLS(url, channel) {
            if (Hls.isSupported()) {
                hls = new Hls({
                    enableWorker: true,
                    lowLatencyMode: true,
                    backbufferLength: 30,
                    maxBufferLength: 30,
                    debug: false,
                });

                hls.loadSource(url);
                hls.attachMedia(video);

                hls.on(Hls.Events.MANIFEST_PARSED, () => {
                    video.play().catch(e => {
                        console.warn('Autoplay blocked:', e);
                    });
                    playerLoading.classList.add('hidden');
                    isPlaying = true;
                    updatePlayBtn();
                });

                hls.on(Hls.Events.ERROR, (event, data) => {
                    if (data.fatal) {
                        handlePlayerError('Stream error. Trying again...', channel);
                    } else {
                        console.warn('HLS non-fatal error:', data);
                    }
                });

                hls.on(Hls.Events.FRAG_LOADED, () => {
                    playerLoading.classList.add('hidden');
                    playerError.classList.add('hidden');
                });

            } else if (video.canPlayType('application/vnd.apple.mpegurl')) {
                video.src = url;
                video.play().catch(() => {
                    handlePlayerError('Unable to play stream', channel);
                });
                playerLoading.classList.add('hidden');
                isPlaying = true;
                updatePlayBtn();
            } else {
                handlePlayerError('HLS not supported in this browser', channel);
            }
        }

        function handlePlayerError(msg, channel) {
            playerLoading.classList.add('hidden');
            playerError.classList.remove('hidden');
            errorMsg.textContent = msg || 'Stream unavailable.';

            if (channel && retryCount < MAX_RETRIES) {
                retryCount++;
                errorMsg.textContent = `Trying another stream... (${retryCount}/${MAX_RETRIES})`;
                const next = getNextChannel(channel.id);
                if (next) {
                    setTimeout(() => {
                        playerError.classList.add('hidden');
                        playChannel(next, true);
                    }, 1200);
                } else {
                    errorMsg.textContent = 'No more channels available.';
                }
            } else {
                errorMsg.textContent = msg || 'Unable to play stream.';
                isPlaying = false;
                updatePlayBtn();
            }
        }

        function getNextChannel(currentId) {
            const idx = CHANNELS.findIndex(c => c.id === currentId);
            if (idx === -1) return null;
            for (let i = 1; i < CHANNELS.length; i++) {
                const nextIdx = (idx + i) % CHANNELS.length;
                const next = CHANNELS[nextIdx];
                if (next.id === currentId) break;
                return next;
            }
            return null;
        }

        function getPrevChannel(currentId) {
            const idx = CHANNELS.findIndex(c => c.id === currentId);
            if (idx === -1) return null;
            for (let i = 1; i < CHANNELS.length; i++) {
                const prevIdx = (idx - i + CHANNELS.length) % CHANNELS.length;
                const prev = CHANNELS[prevIdx];
                if (prev.id === currentId) break;
                return prev;
            }
            return null;
        }

        // ================================================================
        //  PLAY / PAUSE
        // ================================================================
        function togglePlay() {
            if (!currentChannel) {
                if (CHANNELS.length > 0) {
                    playChannel(CHANNELS[0]);
                }
                return;
            }
            if (video.paused) {
                video.play().catch(() => {});
                isPlaying = true;
            } else {
                video.pause();
                isPlaying = false;
            }
            updatePlayBtn();
        }

        function updatePlayBtn() {
            const icon = isPlaying ? 'fa-pause' : 'fa-play';
            playBtn.innerHTML = `<i class="fas ${icon}"></i>`;
        }

        // ================================================================
        //  VOLUME with slider
        // ================================================================
        function toggleMute() {
            isMuted = !isMuted;
            video.muted = isMuted;
            if (isMuted) {
                volumeBtn.innerHTML = '<i class="fas fa-volume-xmark"></i>';
            } else {
                volumeBtn.innerHTML = '<i class="fas fa-volume-high"></i>';
            }
            updateVolumeUI();
            if (isMuted) {
                closeVolumeSlider();
            }
        }

        function setVolume(val) {
            volume = Math.max(0, Math.min(1, val));
            video.volume = volume;
            if (volume > 0 && isMuted) {
                isMuted = false;
                video.muted = false;
                volumeBtn.innerHTML = '<i class="fas fa-volume-high"></i>';
            } else if (volume === 0) {
                isMuted = true;
                video.muted = true;
                volumeBtn.innerHTML = '<i class="fas fa-volume-xmark"></i>';
            } else {
                if (!isMuted) {
                    volumeBtn.innerHTML = '<i class="fas fa-volume-high"></i>';
                }
            }
            localStorage.setItem('sports_iptv_volume', volume);
            updateVolumeUI();
        }

        function updateVolumeUI() {
            const pct = Math.round(volume * 100);
            volFill.style.height = pct + '%';
            volHandle.style.bottom = pct + '%';
            volPercent.textContent = pct + '%';
        }

        function toggleVolumeSlider() {
            if (isVolumeSliderOpen) {
                closeVolumeSlider();
            } else {
                openVolumeSlider();
            }
        }

        function openVolumeSlider() {
            isVolumeSliderOpen = true;
            volSliderContainer.classList.add('open');
            updateVolumeUI();
        }

        function closeVolumeSlider() {
            isVolumeSliderOpen = false;
            volSliderContainer.classList.remove('open');
        }

        let isDraggingVol = false;

        function handleVolMove(e) {
            const rect = volTrack.getBoundingClientRect();
            const y = (e.clientY || (e.touches && e.touches[0].clientY));
            if (y === undefined) return;
            const pct = 1 - Math.max(0, Math.min(1, (y - rect.top) / rect.height));
            setVolume(pct);
        }

        volTrack.addEventListener('mousedown', (e) => {
            isDraggingVol = true;
            handleVolMove(e);
            e.preventDefault();
        });

        document.addEventListener('mousemove', (e) => {
            if (isDraggingVol) {
                handleVolMove(e);
                e.preventDefault();
            }
        });

        document.addEventListener('mouseup', () => {
            if (isDraggingVol) {
                isDraggingVol = false;
            }
        });

        volTrack.addEventListener('touchstart', (e) => {
            isDraggingVol = true;
            handleVolMove(e);
            e.preventDefault();
        }, { passive: false });

        volTrack.addEventListener('touchmove', (e) => {
            if (isDraggingVol) {
                handleVolMove(e);
                e.preventDefault();
            }
        }, { passive: false });

        volTrack.addEventListener('touchend', () => {
            isDraggingVol = false;
        });

        document.addEventListener('click', (e) => {
            if (isVolumeSliderOpen && !volSliderContainer.contains(e.target) && e.target !== volumeBtn && !volumeBtn
                .contains(e.target)) {
                closeVolumeSlider();
            }
        });

        volumeBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            if (isMuted) {
                toggleMute();
                setTimeout(() => openVolumeSlider(), 100);
                return;
            }
            toggleVolumeSlider();
        });

        // ================================================================
        //  PROGRESS
        // ================================================================
        function updateProgress() {
            if (video.duration && video.duration > 0 && !isNaN(video.duration)) {
                const pct = (video.currentTime / video.duration) * 100;
                progressFill.style.width = pct + '%';
                const cur = formatTime(video.currentTime);
                const dur = formatTime(video.duration);
                timeDisplay.textContent = `${cur} / ${dur}`;
                liveIndicator.style.display = 'none';
            } else {
                liveIndicator.style.display = 'flex';
                timeDisplay.textContent = 'LIVE';
                progressFill.style.width = '100%';
            }
        }

        function formatTime(seconds) {
            if (!seconds || isNaN(seconds) || seconds === Infinity) return '0:00';
            const m = Math.floor(seconds / 60);
            const s = Math.floor(seconds % 60);
            return `${m}:${s.toString().padStart(2, '0')}`;
        }

        function seekTo(e) {
            const rect = progressWrap.getBoundingClientRect();
            const x = (e.clientX - rect.left) / rect.width;
            if (video.duration && video.duration > 0 && !isNaN(video.duration)) {
                video.currentTime = x * video.duration;
            }
        }

        // ================================================================
        //  FULLSCREEN — only the player box
        // ================================================================
        function toggleFullscreen() {
            if (isFullscreen) {
                exitPlayerFullscreen();
            } else {
                enterPlayerFullscreen();
            }
        }

        function enterPlayerFullscreen() {
            if (document.fullscreenElement) {
                document.exitFullscreen().catch(() => {});
            }
            if (playerBox.requestFullscreen) {
                playerBox.requestFullscreen().then(() => {
                    isFullscreen = true;
                    playerBox.classList.add('fullscreen-mode');
                    updateFullscreenUI();
                }).catch((err) => {
                    console.warn('Fullscreen API failed, using CSS fallback:', err);
                    playerBox.classList.add('fullscreen-mode');
                    isFullscreen = true;
                    updateFullscreenUI();
                });
            } else {
                playerBox.classList.add('fullscreen-mode');
                isFullscreen = true;
                updateFullscreenUI();
            }
        }

        function exitPlayerFullscreen() {
            if (document.fullscreenElement) {
                document.exitFullscreen().catch(() => {});
            }
            playerBox.classList.remove('fullscreen-mode');
            isFullscreen = false;
            updateFullscreenUI();
        }

        document.addEventListener('fullscreenchange', () => {
            if (!document.fullscreenElement && isFullscreen) {
                playerBox.classList.remove('fullscreen-mode');
                isFullscreen = false;
                updateFullscreenUI();
            } else if (document.fullscreenElement === playerBox) {
                isFullscreen = true;
                playerBox.classList.add('fullscreen-mode');
                updateFullscreenUI();
            }
        });

        function updateFullscreenUI() {
            const icon = isFullscreen ? 'fa-compress' : 'fa-expand';
            fullscreenBtn.innerHTML = `<i class="fas ${icon}"></i>`;
            fsOverlayBtn.innerHTML = `<i class="fas ${icon}"></i>`;
            fullscreenBtn.classList.toggle('active', isFullscreen);
        }

        // ================================================================
        //  PICTURE IN PICTURE
        // ================================================================
        async function togglePiP() {
            try {
                if (document.pictureInPictureElement) {
                    await document.exitPictureInPicture();
                    isPiP = false;
                    showToast('Exited Picture-in-Picture', 'info');
                } else if (document.pictureInPictureEnabled) {
                    await video.requestPictureInPicture();
                    isPiP = true;
                    showToast('Picture-in-Picture mode', 'success');
                } else {
                    showToast('PiP not supported in this browser', 'error');
                }
            } catch (e) {
                console.warn('PiP error:', e);
                showToast('PiP not available', 'error');
            }
        }

        video.addEventListener('enterpictureinpicture', () => { isPiP = true; });
        video.addEventListener('leavepictureinpicture', () => { isPiP = false; });

        // ================================================================
        //  SIDEBAR (mobile)
        // ================================================================
        function openSidebar() {
            sidebar.classList.add('open');
            sidebarOverlay.classList.add('open');
        }

        function closeSidebar() {
            sidebar.classList.remove('open');
            sidebarOverlay.classList.remove('open');
        }

        sidebarToggle.addEventListener('click', () => {
            if (sidebar.classList.contains('open')) {
                closeSidebar();
            } else {
                openSidebar();
            }
        });

        sidebarOverlay.addEventListener('click', closeSidebar);

        // ================================================================
        //  KEYBOARD SHORTCUTS
        // ================================================================
        document.addEventListener('keydown', (e) => {
            if (e.target.tagName === 'INPUT') return;

            switch (e.key) {
                case ' ':
                case 'Space':
                    e.preventDefault();
                    togglePlay();
                    break;
                case 'f':
                case 'F':
                    e.preventDefault();
                    toggleFullscreen();
                    break;
                case 'm':
                case 'M':
                    e.preventDefault();
                    toggleMute();
                    break;
                case 'ArrowUp':
                    e.preventDefault();
                    setVolume(volume + 0.1);
                    break;
                case 'ArrowDown':
                    e.preventDefault();
                    setVolume(volume - 0.1);
                    break;
                case 'ArrowRight':
                    e.preventDefault();
                    if (video.duration && video.duration > 0 && !isNaN(video.duration)) {
                        video.currentTime = Math.min(video.currentTime + 10, video.duration);
                    }
                    break;
                case 'ArrowLeft':
                    e.preventDefault();
                    if (video.duration && video.duration > 0 && !isNaN(video.duration)) {
                        video.currentTime = Math.max(video.currentTime - 10, 0);
                    }
                    break;
            }
        });

        // ================================================================
        //  CHANNEL NAV
        // ================================================================
        function goToNextChannel() {
            if (!currentChannel) {
                if (CHANNELS.length > 0) playChannel(CHANNELS[0]);
                return;
            }
            const next = getNextChannel(currentChannel.id);
            if (next) playChannel(next);
        }

        function goToPrevChannel() {
            if (!currentChannel) {
                if (CHANNELS.length > 0) playChannel(CHANNELS[0]);
                return;
            }
            const prev = getPrevChannel(currentChannel.id);
            if (prev) playChannel(prev);
        }

        // ================================================================
        //  REFRESH
        // ================================================================
        function refreshStream() {
            if (!currentChannel) {
                if (CHANNELS.length > 0) playChannel(CHANNELS[0]);
                return;
            }
            showToast('Refreshing stream...', 'info');
            playChannel(currentChannel, true);
        }

        // ================================================================
        //  EVENT BINDING
        // ================================================================

        playBtn.addEventListener('click', togglePlay);
        prevBtn.addEventListener('click', goToPrevChannel);
        nextBtn.addEventListener('click', goToNextChannel);

        progressWrap.addEventListener('click', seekTo);
        progressWrap.addEventListener('mousemove', (e) => {
            if (e.buttons === 1) seekTo(e);
        });

        video.addEventListener('timeupdate', updateProgress);
        video.addEventListener('loadedmetadata', () => {
            if (video.duration && video.duration > 0 && !isNaN(video.duration)) {
                liveIndicator.style.display = 'none';
            } else {
                liveIndicator.style.display = 'flex';
            }
        });
        video.addEventListener('play', () => { isPlaying = true;
            updatePlayBtn(); });
        video.addEventListener('pause', () => { isPlaying = false;
            updatePlayBtn(); });
        video.addEventListener('waiting', () => {
            if (currentChannel) {
                playerLoading.classList.remove('hidden');
            }
        });
        video.addEventListener('canplay', () => {
            playerLoading.classList.add('hidden');
            playerError.classList.add('hidden');
        });

        fullscreenBtn.addEventListener('click', toggleFullscreen);
        fsOverlayBtn.addEventListener('click', toggleFullscreen);

        pipBtn.addEventListener('click', togglePiP);

        refreshBtn.addEventListener('click', refreshStream);

        favBtn.addEventListener('click', () => {
            if (currentChannel) toggleFavorite(currentChannel.id);
        });

        favToggle.addEventListener('click', () => {
            showFavorites = !showFavorites;
            if (showFavorites && favorites.length === 0) {
                showToast('No favorites yet. Add some ⭐', 'info');
                showFavorites = false;
                return;
            }
            updateFavToggleUI();
            renderChannels();
            if (showFavorites) {
                showToast('Showing favorites', 'info');
            } else {
                showToast('Showing all channels', 'info');
            }
        });

        retryBtn.addEventListener('click', () => {
            if (currentChannel) {
                playerError.classList.add('hidden');
                playChannel(currentChannel, true);
            } else if (CHANNELS.length > 0) {
                playChannel(CHANNELS[0]);
            }
        });

        function handleSearch(e) {
            searchQuery = e.target.value;
            if (globalSearch.value !== searchQuery) {
                globalSearch.value = searchQuery;
            }
            renderChannels();
        }

        channelSearch.addEventListener('input', handleSearch);
        globalSearch.addEventListener('input', (e) => {
            searchQuery = e.target.value;
            if (channelSearch.value !== searchQuery) {
                channelSearch.value = searchQuery;
            }
            renderChannels();
        });

        // ================================================================
        //  RESTORE STATE
        // ================================================================
        function restoreState() {
            const savedVol = localStorage.getItem('sports_iptv_volume');
            if (savedVol !== null) {
                volume = parseFloat(savedVol);
                video.volume = volume;
                if (volume === 0) {
                    isMuted = true;
                    video.muted = true;
                    volumeBtn.innerHTML = '<i class="fas fa-volume-xmark"></i>';
                }
                updateVolumeUI();
            }

            const lastId = localStorage.getItem('sports_iptv_last');
            if (lastId) {
                const ch = CHANNELS.find(c => c.id === lastId);
                if (ch) {
                    playChannel(ch);
                    return;
                }
            }

            if (CHANNELS.length > 0) {
                playChannel(CHANNELS[0]);
            }
        }

        // ================================================================
        //  INIT
        // ================================================================
        updateFavToggleUI();
        renderChannels();
        restoreState();
        updateVolumeUI();

        document.addEventListener('visibilitychange', () => {
            if (!document.hidden && currentChannel && video.paused && isPlaying) {
                video.play().catch(() => {});
            }
        });

        window.addEventListener('online', () => {
            if (currentChannel) {
                showToast('Connection restored. Refreshing...', 'success');
                refreshStream();
            }
        });

        window.addEventListener('beforeunload', () => {
            if (hls) {
                hls.destroy();
                hls = null;
            }
        });

        console.log('🏆 Sports IPTV Player loaded successfully!');
        console.log(`📺 ${CHANNELS.length} channels available`);
    </script>
</body>
</html>
