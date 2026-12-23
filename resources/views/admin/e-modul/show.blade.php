<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $e_modul->title }} - Flipbook E-Modul & AI Assistant</title>
    
    <!-- PDF.js CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <!-- StPageFlip CDN -->
    <script src="https://cdn.jsdelivr.net/npm/page-flip@2.0.7/dist/js/page-flip.browser.js"></script>
    <!-- Marked CDN for Markdown parsing -->
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #3b3c3d;
            background-image: radial-gradient(circle at center, #4b4c4e 0%, #292a2b 100%);
            color: #ffffff;
            height: 100vh;
            height: 100dvh;
            width: 100%;
            max-width: 100vw;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            user-select: none;
        }

        /* Top Header */
        .flip-header {
            height: 48px;
            background: rgba(25, 26, 27, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            z-index: 50;
        }

        .flip-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 600;
            color: #e2e8f0;
        }

        .flip-brand a {
            color: inherit;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 6px;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            font-size: 12px;
            transition: all 0.2s;
        }

        .flip-brand a:hover {
            background: rgba(255,255,255,0.12);
        }

        .flip-title {
            font-size: 13.5px;
            font-weight: 600;
            color: #f8fafc;
            max-width: 45%;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            text-align: center;
        }

        .flip-header-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Flipbook Stage Area */
        .flip-stage {
            flex: 1;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 20px 40px 60px 40px;
        }

        .flip-container-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.2s ease;
            box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.7);
            border-radius: 4px;
            max-width: 100%;
            max-height: 100%;
        }

        #flipbook {
            display: none;
            background: transparent;
        }

        .page {
            background-color: #ffffff;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: inset 0 0 30px rgba(0,0,0,0.05);
        }

        .page-content {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .page-content canvas {
            max-width: 100%;
            max-height: 100%;
            display: block;
        }

        .page-embed-overlay {
            position: absolute;
            z-index: 30;
            border-radius: 6px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.18);
            background: #ffffff;
            border: 1px solid rgba(15, 23, 42, 0.12);
        }

        .page-embed-overlay iframe {
            width: 100%;
            height: 100%;
            border: none;
            display: block;
        }

        .embed-overlay-actions {
            position: absolute;
            top: 6px;
            right: 6px;
            z-index: 40;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .embed-expand-btn {
            width: 26px;
            height: 26px;
            border-radius: 6px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(15, 23, 42, 0.78);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            backdrop-filter: blur(6px);
            transition: all 0.18s ease;
            opacity: 0.85;
            text-decoration: none;
        }

        .embed-expand-btn:hover {
            opacity: 1;
            background: #2563eb;
            transform: scale(1.06);
        }

        .embed-fullscreen-modal {
            position: fixed;
            inset: 0;
            z-index: 99998;
            background: rgba(0, 0, 0, 0.82);
            backdrop-filter: blur(8px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }

        .embed-fullscreen-card {
            width: min(920px, 96vw);
            height: min(88vh, 88dvh);
            background: #141519;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 14px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.8);
        }

        .embed-fullscreen-header {
            height: 44px;
            padding: 0 14px;
            background: rgba(255, 255, 255, 0.04);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 13px;
            font-weight: 600;
            color: #f8fafc;
        }

        .embed-fullscreen-body {
            flex: 1;
            background: #ffffff;
            position: relative;
        }

        .embed-fullscreen-body iframe {
            width: 100%;
            height: 100%;
            border: none;
            display: block;
        }

        /* Spine Shadows */
        .page.--left .page-content::after {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            width: 25px;
            background: linear-gradient(to left, rgba(0,0,0,0.18) 0%, rgba(0,0,0,0) 100%);
            pointer-events: none;
        }

        .page.--right .page-content::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            bottom: 0;
            width: 25px;
            background: linear-gradient(to right, rgba(0,0,0,0.18) 0%, rgba(0,0,0,0) 100%);
            pointer-events: none;
        }

        /* Navigation Arrows */
        .nav-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 46px;
            height: 46px;
            background: rgba(30, 30, 30, 0.75);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 40;
            transition: all 0.2s ease;
            backdrop-filter: blur(8px);
        }

        .nav-arrow:hover:not(:disabled) {
            background: rgba(99, 102, 241, 0.9);
            border-color: rgba(99, 102, 241, 1);
            transform: translateY(-50%) scale(1.1);
        }

        .nav-arrow:disabled {
            opacity: 0.2;
            cursor: not-allowed;
        }

        .nav-arrow.prev { left: 16px; }
        .nav-arrow.next { right: 16px; }

        /* Controls Bar */
        .flip-controls-bar {
            position: absolute;
            bottom: 12px;
            left: 50%;
            transform: translateX(-50%);
            height: 44px;
            background: rgba(22, 23, 24, 0.9);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 22px;
            display: flex;
            align-items: center;
            padding: 0 16px;
            gap: 10px;
            z-index: 50;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            max-width: 90vw;
        }

        .ctrl-btn {
            background: transparent;
            border: none;
            color: #cbd5e1;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .ctrl-btn:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
        }

        .ctrl-btn.active {
            color: #818cf8;
            background: rgba(99, 102, 241, 0.2);
        }

        .ctrl-separator {
            width: 1px;
            height: 18px;
            background: rgba(255, 255, 255, 0.12);
        }

        .page-indicator-badge {
            font-family: 'JetBrains Mono', monospace;
            font-size: 12px;
            font-weight: 600;
            color: #e2e8f0;
            min-width: 65px;
            text-align: center;
        }

        .page-slider {
            -webkit-appearance: none;
            width: 130px;
            height: 4px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 2px;
            outline: none;
            cursor: pointer;
        }

        .page-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #ffffff;
            cursor: pointer;
            box-shadow: 0 0 6px rgba(0,0,0,0.5);
        }

        .loading-overlay {
            position: absolute;
            inset: 0;
            background: rgba(30, 31, 32, 0.94);
            backdrop-filter: blur(10px);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 100;
            gap: 16px;
        }

        .spinner {
            width: 44px;
            height: 44px;
            border: 3px solid rgba(255,255,255,0.1);
            border-top-color: #FFFFFF;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Thumbnails Drawer */
        .thumbs-drawer {
            position: absolute;
            bottom: 65px;
            left: 50%;
            transform: translateX(-50%) translateY(20px);
            width: 85vw;
            max-width: 900px;
            height: 140px;
            background: rgba(20, 21, 23, 0.95);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            padding: 12px;
            display: flex;
            gap: 10px;
            overflow-x: auto;
            z-index: 60;
            opacity: 0;
            pointer-events: none;
            transition: all 0.25s ease;
            box-shadow: 0 15px 40px rgba(0,0,0,0.6);
        }

        .thumbs-drawer.open {
            opacity: 1;
            pointer-events: auto;
            transform: translateX(-50%) translateY(0);
        }

        .thumb-item {
            flex-shrink: 0;
            width: 75px;
            height: 100%;
            background: #2a2b2e;
            border: 2px solid transparent;
            border-radius: 6px;
            overflow: hidden;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            transition: all 0.15s;
        }

        .thumb-item.active {
            border-color: #FFFFFF;
        }

        .thumb-item canvas, .thumb-item img {
            max-width: 100%;
            max-height: 85px;
            object-fit: contain;
            display: block;
        }

        .page-content img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
            user-select: none;
            -webkit-user-drag: none;
        }

        .thumb-page-num {
            font-size: 10px;
            font-family: 'JetBrains Mono', monospace;
            background: rgba(0,0,0,0.6);
            width: 100%;
            text-align: center;
            padding: 2px 0;
            color: #cbd5e1;
        }

        /* Floating AI Trigger Widget (FlipHTML5 blue bubble style) */
        .ai-floating-btn {
            position: fixed;
            bottom: 24px;
            right: 24px;
            height: 48px;
            padding: 0 18px 0 14px;
            background: linear-gradient(135deg, #0284c7 0%, #3b82f6 50%, #6366f1 100%);
            color: #ffffff;
            border-radius: 24px;
            border: 1px solid rgba(255,255,255,0.25);
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            z-index: 90;
            box-shadow: 0 10px 25px -5px rgba(2, 132, 199, 0.6), 0 0 15px rgba(99, 102, 241, 0.4);
            transition: all 0.25s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            font-size: 13px;
            font-weight: 600;
        }

        .ai-floating-btn:hover {
            transform: scale(1.06) translateY(-2px);
            box-shadow: 0 15px 30px -5px rgba(2, 132, 199, 0.8), 0 0 20px rgba(99, 102, 241, 0.6);
        }

        /* AI Chat Sidebar Drawer */
        .ai-drawer {
            position: fixed;
            top: 48px;
            right: 0;
            bottom: 0;
            width: 400px;
            max-width: 95vw;
            background: rgba(18, 20, 24, 0.96);
            backdrop-filter: blur(20px);
            border-left: 1px solid rgba(255, 255, 255, 0.12);
            display: flex;
            flex-direction: column;
            z-index: 100;
            transform: translateX(100%);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: -15px 0 40px rgba(0,0,0,0.6);
        }

        .ai-drawer.open {
            transform: translateX(0);
        }

        .ai-header {
            padding: 14px 18px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            flex-direction: column;
            gap: 10px;
            background: rgba(255,255,255,0.02);
        }

        .ai-header-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .ai-header-title {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 700;
            color: #f8fafc;
        }

        .ai-scope-pills {
            display: flex;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 8px;
            padding: 2px;
            gap: 2px;
        }

        .ai-scope-btn {
            flex: 1;
            padding: 5px 8px;
            font-size: 11.5px;
            font-weight: 600;
            border-radius: 6px;
            background: transparent;
            border: none;
            color: #94a3b8;
            cursor: pointer;
            transition: all 0.15s;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
        }

        .ai-scope-btn.active {
            background: #6366f1;
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(99, 102, 241, 0.4);
        }

        .ai-messages {
            flex: 1;
            padding: 16px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .ai-msg {
            display: flex;
            flex-direction: column;
            max-width: 90%;
            font-size: 13px;
            line-height: 1.5;
            animation: fadeIn 0.2s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .ai-msg.user {
            align-self: flex-end;
            background: #4f46e5;
            color: #ffffff;
            padding: 10px 14px;
            border-radius: 14px 14px 2px 14px;
        }

        .ai-msg.assistant {
            align-self: flex-start;
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #e2e8f0;
            padding: 12px 14px;
            border-radius: 14px 14px 14px 2px;
        }

        .ai-msg.assistant p { margin-bottom: 8px; }
        .ai-msg.assistant p:last-child { margin-bottom: 0; }
        .ai-msg.assistant ul, .ai-msg.assistant ol { margin-left: 18px; margin-bottom: 8px; }
        .ai-msg.assistant code { background: rgba(0,0,0,0.3); padding: 2px 5px; border-radius: 4px; font-family: monospace; font-size: 11.5px; }

        .ai-chips-container {
            padding: 8px 16px;
            display: flex;
            gap: 6px;
            overflow-x: auto;
            scrollbar-width: none;
            border-top: 1px solid rgba(255,255,255,0.06);
        }

        .ai-chips-container::-webkit-scrollbar { display: none; }

        .ai-chip {
            white-space: nowrap;
            font-size: 11.5px;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            color: #cbd5e1;
            padding: 5px 10px;
            border-radius: 14px;
            cursor: pointer;
            transition: all 0.15s;
        }

        .ai-chip:hover {
            background: rgba(99, 102, 241, 0.25);
            color: #ffffff;
            border-color: #6366f1;
        }

        .ai-input-area {
            padding: 12px 16px 16px 16px;
            border-top: 1px solid rgba(255,255,255,0.08);
            background: rgba(15, 17, 20, 0.98);
        }

        .ai-input-box {
            display: flex;
            align-items: center;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 20px;
            padding: 4px 6px 4px 14px;
            transition: border-color 0.2s;
        }

        .ai-input-box:focus-within {
            border-color: #6366f1;
            box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.3);
        }

        .ai-input-box input {
            flex: 1;
            background: transparent;
            border: none;
            outline: none;
            color: #ffffff;
            font-size: 13px;
        }

        .ai-send-btn {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #6366f1;
            border: none;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: transform 0.15s;
        }

        .ai-send-btn:hover:not(:disabled) {
            transform: scale(1.08);
            background: #4f46e5;
        }

        .ai-send-btn:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }

        .typing-indicator {
            display: flex;
            gap: 4px;
            padding: 4px 6px;
        }

        .typing-dot {
            width: 6px;
            height: 6px;
            background: #a5b4fc;
            border-radius: 50%;
            animation: typingBounce 1.2s infinite ease-in-out;
        }

        .typing-dot:nth-child(1) { animation-delay: 0s; }
        .typing-dot:nth-child(2) { animation-delay: 0.2s; }
        .typing-dot:nth-child(3) { animation-delay: 0.4s; }

        @keyframes typingBounce {
            0%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-6px); }
        }

        /* Student Name Modal */
        .student-modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.78);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            animation: modalFadeIn 0.25s ease-out;
        }

        @keyframes modalFadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .student-modal-card {
            background: #18191c;
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 16px;
            max-width: 420px;
            width: 100%;
            padding: 28px 24px;
            text-align: center;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.75);
            animation: cardScaleUp 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes cardScaleUp {
            from { transform: scale(0.95); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        .student-modal-icon {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: rgba(96, 165, 250, 0.12);
            border: 1px solid rgba(96, 165, 250, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            color: #60a5fa;
        }

        .student-modal-title {
            font-size: 18px;
            font-weight: 700;
            color: #f8fafc;
            margin-bottom: 6px;
        }

        .student-modal-desc {
            font-size: 13px;
            color: #94a3b8;
            line-height: 1.5;
            margin-bottom: 20px;
        }

        .student-input-group {
            text-align: left;
            margin-bottom: 20px;
        }

        .student-input-label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #cbd5e1;
            margin-bottom: 6px;
        }

        .student-input-field {
            width: 100%;
            background: rgba(0, 0, 0, 0.35);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 8px;
            padding: 10px 14px;
            color: #f8fafc;
            font-size: 14px;
            outline: none;
            transition: all 0.2s;
            box-sizing: border-box;
        }

        .student-input-field:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
            background: rgba(0, 0, 0, 0.5);
        }

        .student-btn-primary {
            width: 100%;
            background: #2563eb;
            color: #ffffff;
            font-weight: 600;
            font-size: 13.5px;
            padding: 11px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);
        }

        .student-btn-primary:hover {
            background: #1d4ed8;
            box-shadow: 0 6px 18px rgba(37, 99, 235, 0.45);
        }

        /* Mobile Responsive Layout */
        @media (max-width: 768px) {
            .flip-header {
                padding: 0 10px;
                gap: 6px;
            }

            .flip-brand {
                gap: 6px;
                flex-shrink: 0;
            }

            .flip-brand-sep,
            .flip-brand-subtitle,
            .flip-title {
                display: none !important;
            }

            .flip-header-actions {
                gap: 5px;
                margin-left: auto;
                flex-shrink: 0;
            }

            #btnStudentBadge {
                padding: 0 8px !important;
                max-width: 115px;
            }

            #studentBadgeName {
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
                max-width: 76px;
                display: inline-block;
            }

            #btnShareModul {
                width: 32px !important;
                padding: 0 !important;
            }

            #shareBtnText {
                display: none;
            }

            .flip-stage {
                padding: 6px 6px 64px 6px;
            }

            .nav-arrow {
                width: 34px;
                height: 34px;
                background: rgba(20, 20, 24, 0.55);
            }

            .nav-arrow svg {
                width: 18px;
                height: 18px;
            }

            .nav-arrow.prev { left: 6px; }
            .nav-arrow.next { right: 6px; }

            .flip-controls-bar {
                bottom: 10px;
                height: 40px;
                padding: 0 10px;
                gap: 4px;
                max-width: calc(100vw - 16px);
                width: calc(100vw - 16px);
                justify-content: space-between;
            }

            #btnFirstPage,
            #btnLastPage,
            #btnZoomOut,
            #btnZoomIn,
            .ctrl-separator {
                display: none !important;
            }

            .ctrl-btn {
                width: 30px;
                height: 30px;
                flex-shrink: 0;
            }

            .page-indicator-badge {
                min-width: 48px;
                font-size: 11px;
                white-space: nowrap;
            }

            .page-slider {
                flex: 1;
                width: auto;
                min-width: 60px;
            }

            .ai-floating-btn {
                bottom: 58px;
                right: 10px;
                height: 38px;
                padding: 0 12px;
                font-size: 12px;
                gap: 6px;
            }

            .ai-floating-btn svg {
                width: 15px;
                height: 15px;
            }

            .ai-drawer {
                width: 100vw;
                max-width: 100vw;
            }
        }
    </style>
</head>
<body>

    <!-- Modal Input Nama Siswa -->
    <div id="studentNameModal" class="student-modal-backdrop" style="display:none;" onclick="handleBackdropClick(event)">
        <div class="student-modal-card" style="position:relative;">
            <button type="button" id="btnCancelStudentModal" onclick="closeStudentModal()" style="display:none; position:absolute; top:14px; right:16px; background:none; border:none; color:#94a3b8; font-size:18px; cursor:pointer; line-height:1;" title="Tutup">✕</button>
            <div class="student-modal-icon">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </div>
            <h3 class="student-modal-title">Selamat Datang di E-Modul</h3>
            <p class="student-modal-desc">Masukkan nama Anda untuk mulai membaca modul dan berdiskusi dengan AI Asisten Pembelajaran.</p>
            <form id="studentNameForm" onsubmit="handleSaveStudentName(event)">
                <div class="student-input-group">
                    <label for="studentNameInput" class="student-input-label">Nama Lengkap Siswa</label>
                    <input type="text" id="studentNameInput" class="student-input-field" placeholder="Masukan nama disini" required autocomplete="name" maxlength="100" oninput="clearStudentNameError()">
                    <div id="studentNameError" style="display:none; margin-top:8px; padding:8px 10px; border-radius:8px; background:rgba(244,63,94,0.12); border:1px solid rgba(244,63,94,0.35); color:#fda4af; font-size:12px; text-align:left; line-height:1.4;"></div>
                </div>
                <button type="submit" id="studentSubmitBtn" class="student-btn-primary">Mulai Belajar</button>
            </form>
        </div>
    </div>

    <!-- Modal Embed Fullscreen -->
    <div id="embedFullscreenModal" class="embed-fullscreen-modal" onclick="if(event.target.id==='embedFullscreenModal') closeEmbedFullscreen()">
        <div class="embed-fullscreen-card">
            <div class="embed-fullscreen-header">
                <span id="embedFullscreenTitle" style="overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">Konten Interaktif</span>
                <button type="button" onclick="closeEmbedFullscreen()" style="background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.14); color:#f8fafc; border-radius:6px; padding:4px 10px; font-size:12px; cursor:pointer; flex-shrink:0;">✕ Tutup</button>
            </div>
            <div class="embed-fullscreen-body">
                <iframe id="embedFullscreenIframe" src="" allowfullscreen allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"></iframe>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header class="flip-header">
        <div class="flip-brand">
            @if(!empty($isPublic))
            <a href="{{ config('app.frontend_url', env('FRONTEND_URL', 'https://ekscoder.com')) }}" title="Beranda Ekscoder" style="font-weight:700; color:#FFFFFF;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                Ekscoder
            </a>
            @else
            <a href="{{ route('admin.e-modul.index') }}">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
                Kembali
            </a>
            @endif
            <span class="flip-brand-sep" style="opacity:0.3; margin:0 4px;">|</span>
            <span class="flip-brand-subtitle" style="font-size:12px; color:#94a3b8;">📖 FLIPBOOK AI EKSCODER</span>
        </div>

        <div class="flip-title" title="{{ $e_modul->title }}" style="display:flex; align-items:center; justify-content:center; gap:8px;">
            <span style="overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">{{ $e_modul->title }}</span>
            <!-- <span id="cacheBadge" style="display:none; font-size:10.5px; font-weight:700; border-radius:12px; padding:2px 8px; font-family:'JetBrains Mono',monospace; flex-shrink:0;"></span> -->
        </div>

        <div class="flip-header-actions">
            <!-- Student Profile Badge -->
            <button type="button" class="ctrl-btn" id="btnStudentBadge" title="Klik untuk mengubah nama pembaca" style="color:#FFFFFF; background:rgba(255, 255, 255, 0.08); border:1px solid rgba(255, 255, 255, 0.16); width:auto; padding:0 12px; gap:6px; font-size:12px; font-weight:500; border-radius:6px;" onclick="openStudentModal()">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                <span id="studentBadgeName">Siswa</span>
            </button>

            <!-- Share Public Link Button -->
            <button class="ctrl-btn" id="btnShareModul" title="Bagikan E-Modul (Salin Tautan)" style="color:#FFFFFF; background:rgba(255, 255, 255, 0.10); border:1px solid rgba(255, 255, 255, 0.2); width:auto; padding:0 10px; gap:6px; font-size:12px; font-weight:600;" onclick="copyShareUrl()">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
                <span id="shareBtnText">Bagikan</span>
            </button>

            @if($e_modul->pdf_url)
            <a href="{{ !empty($isPublic) ? route('public.e-modul.pdf', $e_modul->slug) : $e_modul->pdf_url }}" download class="ctrl-btn" title="Download PDF" style="text-decoration:none;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            </a>
            @endif
            <button class="ctrl-btn" id="btnFullscreen" title="Layar Penuh (Fullscreen)">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2 2h3"/></svg>
            </button>
        </div>
    </header>

    <!-- Main Stage -->
    <main class="flip-stage">
        <!-- Navigation Arrows -->
        <button class="nav-arrow prev" id="btnPrevPage" title="Halaman Sebelumnya">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
        </button>

        <button class="nav-arrow next" id="btnNextPage" title="Halaman Berikutnya">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
        </button>

        <!-- Loading Overlay -->
        <div class="loading-overlay" id="loadingOverlay">
            <div class="spinner"></div>
            <div style="font-size:14px; font-weight:500; color:#e2e8f0;" id="loadingText">Memuat Dokumen PDF...</div>
        </div>

        <!-- Flipbook Container -->
        <div class="flip-container-wrapper" id="flipWrapper">
            <div id="flipbook"></div>
        </div>

        <!-- Thumbnails Drawer -->
        <div class="thumbs-drawer" id="thumbsDrawer"></div>

        <!-- Bottom Toolbar (FlipHTML5 style) -->
        <div class="flip-controls-bar">
            <!-- First Page -->
            <button class="ctrl-btn" id="btnFirstPage" title="Halaman Pertama">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="11 17 6 12 11 7"/><polyline points="18 17 13 12 18 7"/></svg>
            </button>

            <!-- Prev -->
            <button class="ctrl-btn" id="btnBottomPrev" title="Sebelumnya">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
            </button>

            <!-- Zoom in/out -->
            <button class="ctrl-btn" id="btnZoomOut" title="Perkecil (-)">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/></svg>
            </button>
            <button class="ctrl-btn" id="btnZoomIn" title="Perbesar (+)">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            </button>

            <!-- Thumbnails grid -->
            <button class="ctrl-btn" id="btnToggleThumbs" title="Daftar Thumbnail Halaman">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
            </button>

            <!-- Sound toggle -->
            <button class="ctrl-btn" id="btnToggleSound" title="Suara Balik Halaman (Mati)">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07"/></svg>
            </button>

            <div class="ctrl-separator"></div>

            <!-- Page Number Scrubber -->
            <span class="page-indicator-badge" id="pageIndicator">0 / 0</span>
            <input type="range" class="page-slider" id="pageSlider" min="1" max="1" value="1" title="Geser untuk memilih halaman">

            <div class="ctrl-separator"></div>

            <!-- Next -->
            <button class="ctrl-btn" id="btnBottomNext" title="Berikutnya">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            </button>

            <!-- Last Page -->
            <button class="ctrl-btn" id="btnLastPage" title="Halaman Terakhir">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="13 17 18 12 13 7"/><polyline points="6 17 11 12 6 7"/></svg>
            </button>
        </div>
    </main>

    <!-- Floating AI Trigger Button (FlipHTML5 blue bubble style) -->
    <button class="ai-floating-btn" id="btnFloatingAi" title="Buka AI Asisten Modul">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        <span>Tanya AI</span>
    </button>

    <!-- AI Assistant Sidebar Drawer -->
    <aside class="ai-drawer" id="aiDrawer">
        <!-- AI Header -->
        <div class="ai-header">
            <div class="ai-header-top">
                <div class="ai-header-title">
                    <span style="font-size:16px;">✨</span> AI Asisten Modul
                </div>
                <button type="button" id="btnCloseAiDrawer" style="background:none; border:none; color:#94a3b8; font-size:18px; cursor:pointer; padding:4px 8px; line-height:1;" title="Tutup AI Asisten">✕</button>
            </div>
            <div style="font-size:11.5px; color:#94a3b8; margin-top:6px; display:flex; align-items:center; justify-content:space-between; padding:5px 10px; background:rgba(255,255,255,0.04); border-radius:6px; border:1px solid rgba(255,255,255,0.06);">
                <div style="display:flex; align-items:center; gap:6px;">
                    <span style="display:inline-block; width:6px; height:6px; border-radius:50%; background:#22c55e;"></span>
                    <span>Siswa: <strong id="aiDrawerStudentName" style="color:#f8fafc;">-</strong></span>
                </div>
                <div style="display:flex; align-items:center; gap:10px;">
                    <button type="button" onclick="openStudentModal()" style="background:none; border:none; color:#60a5fa; cursor:pointer; font-size:11px; text-decoration:underline; padding:0;">Ubah Nama</button>
                </div>
            </div>
        </div>

        <!-- Messages Chat Area -->
        <div class="ai-messages" id="aiMessagesContainer">
            <div class="ai-msg assistant" id="aiWelcomeMsg">
                <p>Halo! Saya adalah <strong>AI Asisten Modul</strong> untuk buku <em>{{ $e_modul->title }}</em>.</p>
                <p>Saya siap mendampingi dan membimbing belajar Anda seputar <strong>seluruh isi modul</strong> ini. Silakan ajukan pertanyaan materi atau konsep yang ingin Anda diskusikan!</p>
            </div>
        </div>

        <!-- Suggestion Chips -->
        <div class="ai-chips-container">
            <button type="button" class="ai-chip" onclick="askQuickPrompt('Jelaskan garis besar dan rangkuman pokok materi dari seluruh modul ini')">
                🌐 Rangkuman Seluruh Modul
            </button>
            <button type="button" class="ai-chip" onclick="askQuickPrompt('Buatkan 3 pertanyaan kuis pilihan ganda beserta pembahasannya dari materi modul ini')">
                ❓ Buat 3 Soal Kuis
            </button>
            <button type="button" class="ai-chip" onclick="askQuickPrompt('Jelaskan konsep dan istilah penting yang terdapat di dalam modul ini')">
                📝 Konsep Penting
            </button>
            <button type="button" class="ai-chip" onclick="askQuickPrompt('Bimbing saya mempelajari konsep utama modul ini langkah demi langkah')">
                🔬 Panduan Belajar
            </button>
        </div>

        <!-- Input Area -->
        <div class="ai-input-area">
            <form id="aiChatForm" onsubmit="handleSendAiMessage(event)">
                <div class="ai-input-box">
                    <input type="text" id="aiInputText" placeholder="Tanya apa saja seputar isi modul pembelajaran ini..." autocomplete="off">
                    <button type="submit" id="aiSubmitBtn" class="ai-send-btn" title="Kirim Pertanyaan">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                    </button>
                </div>
            </form>
        </div>
    </aside>

    <script>
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

        const IS_PUBLIC = @json(!empty($isPublic));
        const PDF_URL = IS_PUBLIC 
            ? "{{ route('public.e-modul.pdf', $e_modul->slug) }}" 
            : @json($e_modul->pdf_url);
        const MODUL_ID = @json($e_modul->id);
        const MODUL_TITLE = @json($e_modul->title);
        const MODUL_EMBEDS = @json($e_modul->embeds ?? []);
        const ASK_AI_URL = IS_PUBLIC 
            ? "{{ route('public.e-modul.ask-ai', $e_modul->slug) }}" 
            : "{{ route('admin.e-modul.ask-ai', $e_modul->id) }}";
        const SAVE_STUDENT_URL = IS_PUBLIC
            ? "{{ route('public.e-modul.student-name', $e_modul->slug) }}"
            : "{{ route('admin.e-modul.student-name', $e_modul->id) }}";
        const SHARE_URL = @json($e_modul->public_share_url);
        const CACHE_STATUS_URL = IS_PUBLIC 
            ? "{{ route('public.e-modul.cache-status', $e_modul->slug) }}" 
            : "{{ route('admin.e-modul.cache-status', $e_modul->id) }}";
        const SAVE_CACHE_URL = IS_PUBLIC 
            ? "{{ route('public.e-modul.save-cache-batch', $e_modul->slug) }}" 
            : "{{ route('admin.e-modul.save-cache-batch', $e_modul->id) }}";
        const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        function copyShareUrl() {
            navigator.clipboard.writeText(SHARE_URL).then(() => {
                const textSpan = document.getElementById('shareBtnText');
                if (textSpan) {
                    const prev = textSpan.textContent;
                    textSpan.textContent = 'Tersalin!';
                    setTimeout(() => { textSpan.textContent = prev; }, 2500);
                }
            }).catch(() => {
                prompt("Salin tautan modul:", SHARE_URL);
            });
        }

        let pageFlip = null;
        let pdfDoc = null;
        let totalPages = 0;
        let soundEnabled = false;
        let currentZoom = 1;
        let pageTexts = {}; // Store extracted page text per page number
        let chatHistory = [];
        let currentScope = 'global'; // default to entire module

        function normalizeEmbedSrc(rawInput) {
            const val = (rawInput || '').trim();
            if (!val) return '';
            const srcMatch = val.match(/<iframe[^>]+src=["']([^"']+)["']/i);
            let url = srcMatch ? srcMatch[1] : val;
            const ytWatch = url.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/)([A-Za-z0-9_-]{6,})/i);
            if (ytWatch && ytWatch[1]) {
                url = `https://www.youtube.com/embed/${ytWatch[1]}`;
            }
            if (/docs\.google\.com\/forms\/.*\/edit(\?.*)?$/i.test(url)) {
                url = url.replace(/\/edit(\?.*)?$/i, '/viewform?embedded=true');
            } else if (/docs\.google\.com\/forms\/.*\/viewform/i.test(url) && !/[?&]embedded=true/i.test(url)) {
                url += (url.includes('?') ? '&' : '?') + 'embedded=true';
            }
            return url;
        }

        function applyEmbedIframeScale(wrapper, iframe, src) {
            if (!wrapper || !iframe) return;
            const isVideoEmbed = /youtube\.com\/embed|player\.vimeo\.com/i.test(src || '');
            if (isVideoEmbed) {
                iframe.style.width = '100%';
                iframe.style.height = '100%';
                iframe.style.transform = 'none';
                return;
            }

            const rect = wrapper.getBoundingClientRect();
            if (!rect.width || !rect.height) return;

            const virtualWidth = 420;
            if (rect.width < virtualWidth) {
                const scale = rect.width / virtualWidth;
                iframe.style.position = 'absolute';
                iframe.style.top = '0';
                iframe.style.left = '0';
                iframe.style.width = `${virtualWidth}px`;
                iframe.style.height = `${rect.height / scale}px`;
                iframe.style.transformOrigin = 'top left';
                iframe.style.transform = `scale(${scale})`;
            } else {
                iframe.style.position = 'static';
                iframe.style.width = '100%';
                iframe.style.height = '100%';
                iframe.style.transform = 'none';
            }
        }

        function resyncAllEmbedScales() {
            document.querySelectorAll('.page-embed-overlay').forEach(wrapper => {
                const iframe = wrapper.querySelector('iframe');
                if (iframe) {
                    applyEmbedIframeScale(wrapper, iframe, iframe.src);
                }
            });
        }

        function openEmbedFullscreen(src, title) {
            const modal = document.getElementById('embedFullscreenModal');
            const iframe = document.getElementById('embedFullscreenIframe');
            const titleEl = document.getElementById('embedFullscreenTitle');
            if (!modal || !iframe) return;
            if (titleEl) titleEl.textContent = title || 'Konten Interaktif';
            iframe.src = src;
            modal.style.display = 'flex';
        }

        function closeEmbedFullscreen() {
            const modal = document.getElementById('embedFullscreenModal');
            const iframe = document.getElementById('embedFullscreenIframe');
            if (modal) modal.style.display = 'none';
            if (iframe) iframe.src = '';
        }

        function appendEmbedOverlaysToPage(contentDiv, pageNum) {
            if (!contentDiv || !Array.isArray(MODUL_EMBEDS) || !MODUL_EMBEDS.length) return;
            const pageEmbeds = MODUL_EMBEDS.filter(item => Number(item.page_number) === Number(pageNum));
            if (!pageEmbeds.length) return;

            pageEmbeds.forEach(item => {
                const src = normalizeEmbedSrc(item.embed_code);
                if (!src) return;

                const wrapper = document.createElement('div');
                wrapper.className = 'page-embed-overlay';
                wrapper.style.left = `${item.pos_x}%`;
                wrapper.style.top = `${item.pos_y}%`;
                wrapper.style.width = `${item.width}%`;
                wrapper.style.height = `${item.height}%`;
                if (item.title) wrapper.title = item.title;

                ['pointerdown', 'mousedown', 'touchstart', 'click'].forEach(evtName => {
                    wrapper.addEventListener(evtName, (ev) => ev.stopPropagation());
                });

                const actionsWrap = document.createElement('div');
                actionsWrap.className = 'embed-overlay-actions';

                const expandBtn = document.createElement('button');
                expandBtn.type = 'button';
                expandBtn.className = 'embed-expand-btn';
                expandBtn.title = 'Perbesar / Buka Penuh';
                expandBtn.innerHTML = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="15 3 21 3 21 9"/><polyline points="9 21 3 21 3 15"/><line x1="21" y1="3" x2="14" y2="10"/><line x1="3" y1="21" x2="10" y2="14"/></svg>';
                expandBtn.addEventListener('click', (ev) => {
                    ev.stopPropagation();
                    openEmbedFullscreen(src, item.title);
                });

                actionsWrap.appendChild(expandBtn);

                const iframe = document.createElement('iframe');
                iframe.src = src;
                iframe.loading = 'lazy';
                iframe.allowFullscreen = true;
                iframe.setAttribute('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share');

                wrapper.appendChild(iframe);
                wrapper.appendChild(actionsWrap);
                contentDiv.appendChild(wrapper);

                if (typeof ResizeObserver !== 'undefined') {
                    const ro = new ResizeObserver(() => applyEmbedIframeScale(wrapper, iframe, src));
                    ro.observe(wrapper);
                }
                requestAnimationFrame(() => applyEmbedIframeScale(wrapper, iframe, src));
            });
        }

        function calculateFlipbookDimensions(aspect) {
            const isMobile = window.innerWidth < 768;
            const stageEl = document.querySelector('.flip-stage');
            const stageRect = stageEl
                ? stageEl.getBoundingClientRect()
                : { width: window.innerWidth, height: window.innerHeight - 48 };

            if (isMobile) {
                const availW = Math.max(240, stageRect.width - 12);
                const availH = Math.max(300, stageRect.height - 74);
                let pageWidth = availW;
                let pageHeight = pageWidth * aspect;
                if (pageHeight > availH) {
                    pageHeight = availH;
                    pageWidth = pageHeight / aspect;
                }
                return {
                    pageWidth: Math.floor(pageWidth),
                    pageHeight: Math.floor(pageHeight),
                    isMobile: true,
                };
            }

            const availW = Math.max(320, (stageRect.width - 100) / 2);
            const availH = Math.max(400, stageRect.height - 90);
            let pageWidth = Math.min(550, availW);
            let pageHeight = pageWidth * aspect;
            if (pageHeight > availH) {
                pageHeight = availH;
                pageWidth = pageHeight / aspect;
            }
            return {
                pageWidth: Math.floor(pageWidth),
                pageHeight: Math.floor(pageHeight),
                isMobile: false,
            };
        }

        function setAiScope(scope) {
            currentScope = scope;
        }

        // Realistic Page Flip Sound Synthesizer
        function playFlipSound() {
            if (!soundEnabled) return;
            try {
                const AudioContext = window.AudioContext || window.webkitAudioContext;
                if (!AudioContext) return;
                const ctx = new AudioContext();
                const bufferSize = ctx.sampleRate * 0.15;
                const buffer = ctx.createBuffer(1, bufferSize, ctx.sampleRate);
                const data = buffer.getChannelData(0);
                for (let i = 0; i < bufferSize; i++) {
                    data[i] = Math.random() * 2 - 1;
                }
                const noise = ctx.createBufferSource();
                noise.buffer = buffer;
                const filter = ctx.createBiquadFilter();
                filter.type = 'bandpass';
                filter.frequency.setValueAtTime(800, ctx.currentTime);
                filter.frequency.exponentialRampToValueAtTime(300, ctx.currentTime + 0.15);
                const gain = ctx.createGain();
                gain.gain.setValueAtTime(0.25, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.15);
                noise.connect(filter);
                filter.connect(gain);
                gain.connect(ctx.destination);
                noise.start();
            } catch (e) {}
        }

        async function initFlipbook() {
            const loadingOverlay = document.getElementById('loadingOverlay');
            const loadingText = document.getElementById('loadingText');
            const flipbookEl = document.getElementById('flipbook');
            const thumbsDrawer = document.getElementById('thumbsDrawer');
            const cacheBadge = document.getElementById('cacheBadge');

            if (!PDF_URL) {
                loadingText.textContent = "File PDF belum diunggah untuk modul ini.";
                return;
            }

            // 1. Cek Server Cache Terlebih Dahulu
            loadingText.textContent = "Memeriksa cache halaman modul...";
            let cacheInfo = null;
            try {
                const cacheRes = await fetch(CACHE_STATUS_URL, {
                    headers: { 'Accept': 'application/json' }
                });
                if (cacheRes.ok) {
                    cacheInfo = await cacheRes.json();
                }
            } catch (e) {
                console.warn("Gagal mengecek status cache:", e);
            }

            // 2. JALUR SUPER CEPAT: Jika Server Cache Sudah Ada & Lengkap (Untuk Pengunjung Ke-2 dst)
            if (cacheInfo && cacheInfo.has_cache && cacheInfo.is_complete) {
                try {
                    loadingText.textContent = "Memuat modul dari cache cepat (WebP)...";
                    totalPages = cacheInfo.total_pages;
                    pageTexts = cacheInfo.texts || {};

                    const aspect = (cacheInfo.page_height && cacheInfo.page_width) 
                        ? (cacheInfo.page_height / cacheInfo.page_width) 
                        : (842 / 595); // Standard A4 ratio
                    const { pageWidth, pageHeight } = calculateFlipbookDimensions(aspect);

                    flipbookEl.innerHTML = '';
                    thumbsDrawer.innerHTML = '';

                    for (let i = 1; i <= totalPages; i++) {
                        const pageDiv = document.createElement('div');
                        pageDiv.className = `page ${i % 2 === 0 ? '--left' : '--right'}`;

                        const contentDiv = document.createElement('div');
                        contentDiv.className = 'page-content';

                        const img = document.createElement('img');
                        img.src = `${cacheInfo.base_url}/page_${i}.webp`;
                        img.alt = `Halaman ${i}`;
                        img.style.width = '100%';
                        img.style.height = '100%';
                        img.style.objectFit = 'contain';
                        img.style.display = 'block';
                        img.loading = i <= 4 ? 'eager' : 'lazy';

                        contentDiv.appendChild(img);
                        appendEmbedOverlaysToPage(contentDiv, i);
                        pageDiv.appendChild(contentDiv);
                        flipbookEl.appendChild(pageDiv);

                        // Thumbnail
                        const thumbItem = document.createElement('div');
                        thumbItem.className = `thumb-item ${i === 1 ? 'active' : ''}`;
                        thumbItem.setAttribute('data-page', i);

                        const thumbImg = document.createElement('img');
                        thumbImg.src = `${cacheInfo.base_url}/thumb_${i}.webp`;
                        thumbImg.alt = `${i}`;
                        thumbImg.style.maxWidth = '100%';
                        thumbImg.style.maxHeight = '90px';
                        thumbImg.style.objectFit = 'contain';
                        thumbImg.loading = 'lazy';

                        const thumbLabel = document.createElement('div');
                        thumbLabel.className = 'thumb-page-num';
                        thumbLabel.textContent = i;

                        thumbItem.appendChild(thumbImg);
                        thumbItem.appendChild(thumbLabel);
                        thumbItem.addEventListener('click', () => {
                            if (pageFlip) pageFlip.flip(i - 1);
                        });
                        thumbsDrawer.appendChild(thumbItem);
                    }

                    setupPageFlipInstance(flipbookEl, pageWidth, pageHeight, totalPages);

                    if (cacheBadge) {
                        // cacheBadge.textContent = '⚡ Cache Aktif';
                        cacheBadge.style.display = 'inline-block';
                        cacheBadge.style.background = 'rgba(255, 255, 255, 0.12)';
                        cacheBadge.style.color = '#FFFFFF';
                        cacheBadge.style.border = '1px solid rgba(255, 255, 255, 0.25)';
                    }

                    loadingOverlay.style.display = 'none';
                    flipbookEl.style.display = 'block';
                    return; // Selesai dalam 1-2 detik!
                } catch (cacheErr) {
                    console.error("Gagal load dari cache, fallback ke PDF:", cacheErr);
                }
            }

            // 3. JALUR ORANG PERTAMA BUKA: Progressive Lazy Startup + Background Caching Worker
            try {
                loadingText.textContent = "Mengunduh file PDF...";
                const res = await fetch(PDF_URL);
                if (!res.ok) throw new Error("Gagal mengunduh PDF status: " + res.status);
                const pdfData = await res.arrayBuffer();

                loadingText.textContent = "Mempersiapkan dokumen...";
                const loadingTask = pdfjsLib.getDocument({ data: pdfData });
                pdfDoc = await loadingTask.promise;
                totalPages = pdfDoc.numPages;

                const firstPage = await pdfDoc.getPage(1);
                const viewport = firstPage.getViewport({ scale: 1.0 });
                const aspect = viewport.height / viewport.width;
                const { pageWidth, pageHeight } = calculateFlipbookDimensions(aspect);

                flipbookEl.innerHTML = '';
                thumbsDrawer.innerHTML = '';

                // Buat kerangka halaman terlebih dahulu
                for (let i = 1; i <= totalPages; i++) {
                    const pageDiv = document.createElement('div');
                    pageDiv.className = `page ${i % 2 === 0 ? '--left' : '--right'}`;
                    pageDiv.id = `pageWrapper_${i}`;

                    const contentDiv = document.createElement('div');
                    contentDiv.className = 'page-content';
                    contentDiv.id = `pageContent_${i}`;

                    const placeholder = document.createElement('div');
                    placeholder.style.display = 'flex';
                    placeholder.style.alignItems = 'center';
                    placeholder.style.justifyContent = 'center';
                    placeholder.style.height = '100%';
                    placeholder.style.color = '#94a3b8';
                    placeholder.style.fontSize = '12px';
                    placeholder.innerHTML = `<span>Memuat Hal ${i}...</span>`;
                    contentDiv.appendChild(placeholder);

                    pageDiv.appendChild(contentDiv);
                    flipbookEl.appendChild(pageDiv);

                    // Thumbnail item
                    const thumbItem = document.createElement('div');
                    thumbItem.className = `thumb-item ${i === 1 ? 'active' : ''}`;
                    thumbItem.id = `thumbItem_${i}`;
                    thumbItem.setAttribute('data-page', i);

                    const thumbLabel = document.createElement('div');
                    thumbLabel.className = 'thumb-page-num';
                    thumbLabel.textContent = i;

                    thumbItem.appendChild(thumbLabel);
                    thumbItem.addEventListener('click', () => {
                        if (pageFlip) pageFlip.flip(i - 1);
                    });
                    thumbsDrawer.appendChild(thumbItem);
                }

                // Progressive: Langsung render 2 halaman pertama (< 1 detik)
                loadingText.textContent = "Merender sampul depan...";
                await renderSinglePdfPage(1, 2.0);
                if (totalPages >= 2) {
                    await renderSinglePdfPage(2, 2.0);
                }

                // Langsung buka flipbook agar pengguna bisa mulai membaca!
                loadingOverlay.style.display = 'none';
                flipbookEl.style.display = 'block';

                setupPageFlipInstance(flipbookEl, pageWidth, pageHeight, totalPages);

                // Tampilkan badge status caching di header
                if (cacheBadge) {
                    cacheBadge.textContent = `⏳ Menyimpan Cache (2/${totalPages})`;
                    cacheBadge.style.display = 'inline-block';
                    cacheBadge.style.background = 'rgba(255, 255, 255, 0.1)';
                    cacheBadge.style.color = '#cbd5e1';
                    cacheBadge.style.border = '1px solid rgba(255, 255, 255, 0.15)';
                }

                // Jalankan worker latar belakang untuk render halaman sisa & simpan ke server
                startBackgroundCachingWorker(viewport.width, viewport.height);

            } catch (err) {
                console.error("PDF Load Error:", err);
                loadingText.textContent = "Gagal memuat PDF: " + err.message;
            }
        }

        function setupPageFlipInstance(flipbookEl, pageWidth, pageHeight, totalPages) {
            if (pageFlip) {
                try { pageFlip.destroy(); } catch (e) {}
            }

            const isMobile = window.innerWidth < 768;

            pageFlip = new St.PageFlip(flipbookEl, isMobile ? {
                width: pageWidth,
                height: pageHeight,
                size: 'fixed',
                minWidth: pageWidth,
                maxWidth: pageWidth,
                minHeight: pageHeight,
                maxHeight: pageHeight,
                maxShadowOpacity: 0.35,
                showCover: false,
                mobileScrollSupport: false,
                usePortrait: true,
                autoSize: true
            } : {
                width: pageWidth,
                height: pageHeight,
                size: 'stretch',
                minWidth: 300,
                maxWidth: 800,
                minHeight: 400,
                maxHeight: 1100,
                maxShadowOpacity: 0.5,
                showCover: true,
                mobileScrollSupport: false,
                usePortrait: false
            });

            pageFlip.loadFromHTML(document.querySelectorAll('.page'));

            const slider = document.getElementById('pageSlider');
            if (slider) {
                slider.max = totalPages;
                slider.value = 1;
            }

            updateIndicator(0);

            pageFlip.on('flip', (e) => {
                playFlipSound();
                updateIndicator(e.data);
                setTimeout(resyncAllEmbedScales, 80);
            });

            setTimeout(resyncAllEmbedScales, 150);
        }

        async function renderSinglePdfPage(pageNum, scale = 2.0) {
            if (!pdfDoc) return null;
            try {
                const page = await pdfDoc.getPage(pageNum);
                const pageViewport = page.getViewport({ scale: scale });

                const canvas = document.createElement('canvas');
                canvas.width = pageViewport.width;
                canvas.height = pageViewport.height;
                const ctx = canvas.getContext('2d');

                await page.render({ canvasContext: ctx, viewport: pageViewport }).promise;

                // Ekstrak teks untuk konteks AI
                let textStr = '';
                try {
                    const textContent = await page.getTextContent();
                    textStr = textContent.items.map(item => item.str).join(' ');
                    pageTexts[pageNum] = textStr;
                } catch (e) {}

                // Gantikan placeholder pada container halaman
                const contentDiv = document.getElementById(`pageContent_${pageNum}`);
                if (contentDiv) {
                    contentDiv.innerHTML = '';
                    contentDiv.appendChild(canvas);
                    appendEmbedOverlaysToPage(contentDiv, pageNum);
                }

                // Render thumbnail
                const thumbItem = document.getElementById(`thumbItem_${pageNum}`);
                if (thumbItem && !thumbItem.querySelector('canvas')) {
                    const thumbScale = 150 / canvas.width;
                    const thumbCanvas = document.createElement('canvas');
                    thumbCanvas.width = 150;
                    thumbCanvas.height = Math.round(canvas.height * thumbScale);
                    const tCtx = thumbCanvas.getContext('2d');
                    tCtx.drawImage(canvas, 0, 0, thumbCanvas.width, thumbCanvas.height);
                    thumbItem.prepend(thumbCanvas);
                }

                return {
                    page_number: pageNum,
                    canvas: canvas,
                    text: textStr
                };
            } catch (e) {
                console.warn(`Gagal render halaman ${pageNum}:`, e);
                return null;
            }
        }

        async function startBackgroundCachingWorker(origWidth, origHeight) {
            const cacheBadge = document.getElementById('cacheBadge');
            const BATCH_SIZE = 4;
            let currentBatch = [];

            // Masukkan halaman 1 & 2 yang sudah selesai dirender
            for (let i = 1; i <= Math.min(2, totalPages); i++) {
                const contentDiv = document.getElementById(`pageContent_${i}`);
                const canvas = contentDiv ? contentDiv.querySelector('canvas') : null;
                const thumbItem = document.getElementById(`thumbItem_${i}`);
                const thumbCanvas = thumbItem ? thumbItem.querySelector('canvas') : null;

                if (canvas) {
                    currentBatch.push({
                        page_number: i,
                        image: canvas.toDataURL('image/webp', 0.85),
                        thumb: thumbCanvas ? thumbCanvas.toDataURL('image/webp', 0.7) : '',
                        text: pageTexts[i] || ''
                    });
                }
            }

            for (let i = 3; i <= totalPages; i++) {
                const rendered = await renderSinglePdfPage(i, 2.0);
                if (rendered && rendered.canvas) {
                    const thumbItem = document.getElementById(`thumbItem_${i}`);
                    const thumbCanvas = thumbItem ? thumbItem.querySelector('canvas') : null;

                    currentBatch.push({
                        page_number: i,
                        image: rendered.canvas.toDataURL('image/webp', 0.85),
                        thumb: thumbCanvas ? thumbCanvas.toDataURL('image/webp', 0.7) : '',
                        text: rendered.text || ''
                    });
                }

                if (cacheBadge) {
                    cacheBadge.textContent = `⏳ Menyimpan Cache (${i}/${totalPages})`;
                }

                // Kirim batch jika sudah mencapai batas atau di akhir halaman
                if (currentBatch.length >= BATCH_SIZE || i === totalPages) {
                    await sendCacheBatchToServer(currentBatch, origWidth, origHeight);
                    currentBatch = [];
                }

                // Beri jeda kecil agar browser tetap responsif & lancar
                await new Promise(r => setTimeout(r, 80));
            }

            if (currentBatch.length > 0) {
                await sendCacheBatchToServer(currentBatch, origWidth, origHeight);
            }

            if (cacheBadge) {
                // cacheBadge.textContent = '⚡ Cache Aktif';
                cacheBadge.style.background = 'rgba(255, 255, 255, 0.12)';
                cacheBadge.style.color = '#FFFFFF';
                cacheBadge.style.border = '1px solid rgba(255, 255, 255, 0.25)';
            }
        }

        async function sendCacheBatchToServer(pagesBatch, width, height) {
            if (!pagesBatch.length) return;
            try {
                await fetch(SAVE_CACHE_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    body: JSON.stringify({
                        total_pages: totalPages,
                        page_width: width,
                        page_height: height,
                        pages: pagesBatch
                    })
                });
            } catch (err) {
                console.warn("Gagal mengirim batch cache ke server:", err);
            }
        }

        function getActivePageLabel() {
            if (!pageFlip) return 'Hal 1';
            const pageIndex = pageFlip.getCurrentPageIndex();
            const pageNum = pageIndex + 1;
            if (pageFlip.getOrientation() === 'landscape' && pageNum > 1 && pageNum < totalPages) {
                return `Hal ${pageNum}-${pageNum + 1}`;
            }
            return `Hal ${pageNum}`;
        }

        function getActivePagesOnlyText() {
            if (!pageFlip) return '';
            const pageIndex = pageFlip.getCurrentPageIndex();
            const pageNum = pageIndex + 1;
            let combined = '';

            if (pageFlip.getOrientation() === 'landscape' && pageNum > 1 && pageNum < totalPages) {
                combined = `[Halaman ${pageNum}]: ` + (pageTexts[pageNum] || '') + "\n\n" +
                           `[Halaman ${pageNum + 1}]: ` + (pageTexts[pageNum + 1] || '');
            } else {
                combined = `[Halaman ${pageNum}]: ` + (pageTexts[pageNum] || '');
            }
            return combined;
        }

        // Smart Context Search: Defaults to entire module (global context), or specific page if mentioned
        function getSmartContextData(question) {
            // 1. Check if user explicitly mentioned a page number (e.g. "halaman 55", "hal 12", "page 30")
            const pageMatch = question.match(/(?:halaman|hal|page)\s*(\d+)/i);
            if (pageMatch && pageMatch[1]) {
                const targetPage = parseInt(pageMatch[1], 10);
                if (pageTexts[targetPage]) {
                    return {
                        label: `Halaman ${targetPage}`,
                        text: `[MATERI HALAMAN ${targetPage}]:\n` + pageTexts[targetPage]
                    };
                }
            }

            // 2. Default: Entire module context (Seluruh Modul)
            return getGlobalContext(question);
        }

        function getGlobalContext(question) {
            // Search across all pages + include table of contents (pages 1-3)
            let tocText = '';
            for (let i = 1; i <= Math.min(3, totalPages); i++) {
                if (pageTexts[i]) tocText += `[Halaman ${i}]:\n` + pageTexts[i].substring(0, 800) + "\n\n";
            }

            const searchResults = searchModulePages(question, 4);
            let combined = `[RINGKASAN & DAFTAR ISI MODUL]:\n` + tocText;
            if (searchResults) {
                combined += `\n[BAGIAN-BAGIAN UTAMA TERKAIT TOPIK]:\n` + searchResults;
            }

            return {
                label: `Seluruh Modul (${totalPages} Halaman)`,
                text: combined
            };
        }

        function searchModulePages(query, maxPages = 3, excludePages = []) {
            const words = query.toLowerCase()
                .replace(/[^a-zA-Z0-9\s]/g, '')
                .split(/\s+/)
                .filter(w => w.length >= 3 && !['apa', 'yang', 'dan', 'di', 'pada', 'ini', 'itu', 'saya', 'bisa', 'tolong', 'jelaskan', 'halaman', 'modul'].includes(w));

            if (words.length === 0) return '';

            const scoredPages = [];
            for (let p = 1; p <= totalPages; p++) {
                if (excludePages.includes(p)) continue;
                const text = (pageTexts[p] || '').toLowerCase();
                if (!text) continue;

                let score = 0;
                words.forEach(w => {
                    const count = (text.match(new RegExp(w, 'g')) || []).length;
                    score += count;
                });

                if (score > 0) {
                    scoredPages.push({ page: p, score: score, text: pageTexts[p] });
                }
            }

            scoredPages.sort((a, b) => b.score - a.score);
            const top = scoredPages.slice(0, maxPages);
            if (top.length === 0) return '';

            return top.map(item => `[Halaman ${item.page}]:\n` + item.text.substring(0, 1200)).join("\n\n");
        }

        function updateIndicator(pageIndex) {
            const pageNum = pageIndex + 1;
            const slider = document.getElementById('pageSlider');
            const indicator = document.getElementById('pageIndicator');
            const activePageLabel = getActivePageLabel();
            
            slider.value = pageNum;

            if (pageFlip && pageFlip.getOrientation() === 'landscape' && pageNum > 1 && pageNum < totalPages) {
                indicator.textContent = `${pageNum}-${pageNum + 1} / ${totalPages}`;
            } else {
                indicator.textContent = `${pageNum} / ${totalPages}`;
            }

            document.querySelectorAll('.thumb-item').forEach(th => {
                const p = parseInt(th.getAttribute('data-page'), 10);
                th.classList.toggle('active', p === pageNum || (pageNum > 1 && p === pageNum + 1));
            });

            document.getElementById('btnPrevPage').disabled = (pageIndex === 0);
            document.getElementById('btnBottomPrev').disabled = (pageIndex === 0);
            document.getElementById('btnFirstPage').disabled = (pageIndex === 0);

            document.getElementById('btnNextPage').disabled = (pageIndex >= totalPages - 1);
            document.getElementById('btnBottomNext').disabled = (pageIndex >= totalPages - 1);
            document.getElementById('btnLastPage').disabled = (pageIndex >= totalPages - 1);
        }

        // AI Drawer Controls
        const aiDrawer = document.getElementById('aiDrawer');
        const btnFloatingAi = document.getElementById('btnFloatingAi');
        const btnToggleAiHeader = document.getElementById('btnToggleAiHeader');
        const btnCloseAiDrawer = document.getElementById('btnCloseAiDrawer');

        function toggleAiDrawer() {
            if (!aiDrawer) return;
            aiDrawer.classList.toggle('open');
            if (aiDrawer.classList.contains('open')) {
                const input = document.getElementById('aiInputText');
                if (input) input.focus();
            }
        }

        if (btnFloatingAi) btnFloatingAi.addEventListener('click', toggleAiDrawer);
        if (btnToggleAiHeader) btnToggleAiHeader.addEventListener('click', toggleAiDrawer);
        if (btnCloseAiDrawer) btnCloseAiDrawer.addEventListener('click', () => aiDrawer && aiDrawer.classList.remove('open'));

        function appendMessage(role, text) {
            const container = document.getElementById('aiMessagesContainer');
            const msgDiv = document.createElement('div');
            msgDiv.className = `ai-msg ${role}`;

            if (role === 'assistant') {
                if (typeof marked !== 'undefined') {
                    msgDiv.innerHTML = marked.parse(text);
                } else {
                    msgDiv.textContent = text;
                }
            } else {
                msgDiv.textContent = text;
            }

            container.appendChild(msgDiv);
            container.scrollTop = container.scrollHeight;
            return msgDiv;
        }

        function askQuickPrompt(promptText) {
            if (!aiDrawer.classList.contains('open')) {
                aiDrawer.classList.add('open');
            }
            document.getElementById('aiInputText').value = promptText;
            document.getElementById('aiChatForm').dispatchEvent(new Event('submit'));
        }

        // Student Name Storage & Modal Handling
        const STUDENT_STORAGE_KEY = 'emodul_student_name';
        const STUDENT_SESSION_KEY = 'emodul_student_session';

        function getStudentSessionToken() {
            try {
                let token = (localStorage.getItem(STUDENT_SESSION_KEY) || '').trim();
                if (!token) {
                    token = (typeof crypto !== 'undefined' && crypto.randomUUID)
                        ? crypto.randomUUID()
                        : ('sess_' + Date.now().toString(36) + '_' + Math.random().toString(36).slice(2, 10));
                    localStorage.setItem(STUDENT_SESSION_KEY, token);
                }
                return token;
            } catch (e) {
                return 'sess_fallback';
            }
        }

        function getChatStorageKey() {
            return `emodul_chat_history_${MODUL_ID}_${getStudentSessionToken()}`;
        }

        function resetChatContainerToWelcome() {
            const container = document.getElementById('aiMessagesContainer');
            if (!container) return;
            Array.from(container.children).forEach((child) => {
                if (child.id !== 'aiWelcomeMsg') {
                    child.remove();
                }
            });
        }

        function saveChatHistoryToStorage() {
            try {
                localStorage.setItem(getChatStorageKey(), JSON.stringify(chatHistory.slice(-50)));
            } catch (e) {}
        }

        function loadChatHistoryFromStorage() {
            const currentName = getStudentName();
            resetChatContainerToWelcome();
            chatHistory = [];

            try {
                const sessionKey = getChatStorageKey();
                let raw = localStorage.getItem(sessionKey);

                // Migrate legacy name-based chat history if session history is empty
                if (!raw && currentName) {
                    const legacyKey = `emodul_chat_history_${MODUL_ID}_${currentName.toLowerCase()}`;
                    const legacyRaw = localStorage.getItem(legacyKey);
                    if (legacyRaw) {
                        raw = legacyRaw;
                        localStorage.setItem(sessionKey, legacyRaw);
                    }
                }

                if (!raw) return;
                const parsed = JSON.parse(raw);
                if (Array.isArray(parsed)) {
                    chatHistory = parsed.filter(item => item && (item.role === 'user' || item.role === 'assistant') && typeof item.content === 'string');
                    chatHistory.forEach(item => appendMessage(item.role, item.content));
                }
            } catch (e) {
                chatHistory = [];
            }
        }

        function clearLocalChatHistory() {
            if (!confirm('Mulai obrolan baru dan bersihkan tampilan chat di perangkat ini?')) return;
            try {
                localStorage.removeItem(getChatStorageKey());
            } catch (e) {}
            chatHistory = [];
            resetChatContainerToWelcome();
        }

        function getStudentName() {
            try {
                return (localStorage.getItem(STUDENT_STORAGE_KEY) || '').trim();
            } catch (e) {
                return '';
            }
        }

        function updateStudentUi(name) {
            const displayName = name || 'Siswa';
            const badgeEl = document.getElementById('studentBadgeName');
            const drawerEl = document.getElementById('aiDrawerStudentName');
            if (badgeEl) badgeEl.textContent = displayName;
            if (drawerEl) drawerEl.textContent = displayName;
        }

        function openStudentModal() {
            const modal = document.getElementById('studentNameModal');
            const input = document.getElementById('studentNameInput');
            const cancelBtn = document.getElementById('btnCancelStudentModal');
            clearStudentNameError();
            if (modal) {
                modal.style.display = 'flex';
                const current = getStudentName();
                if (cancelBtn) {
                    cancelBtn.style.display = current ? 'block' : 'none';
                }
                if (input) {
                    input.value = current;
                    setTimeout(() => input.focus(), 100);
                }
            }
        }

        function clearStudentNameError() {
            const errEl = document.getElementById('studentNameError');
            if (errEl) {
                errEl.style.display = 'none';
                errEl.textContent = '';
            }
        }

        function showStudentNameError(msg) {
            const errEl = document.getElementById('studentNameError');
            if (errEl) {
                errEl.textContent = msg;
                errEl.style.display = 'block';
            }
        }

        function closeStudentModal() {
            const modal = document.getElementById('studentNameModal');
            if (modal) modal.style.display = 'none';
        }

        function handleBackdropClick(e) {
            if (e.target.id === 'studentNameModal' && getStudentName()) {
                closeStudentModal();
            }
        }

        async function handleSaveStudentName(e) {
            e.preventDefault();
            const input = document.getElementById('studentNameInput');
            const btn = document.getElementById('studentSubmitBtn');
            const name = (input ? input.value : '').replace(/\s+/g, ' ').trim();
            clearStudentNameError();

            if (!name) {
                showStudentNameError('Nama lengkap siswa wajib diisi.');
                return;
            }

            if (btn) {
                btn.disabled = true;
                btn.textContent = 'Memeriksa nama...';
            }

            try {
                const res = await fetch(SAVE_STUDENT_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        student_name: name,
                        previous_name: getStudentName(),
                        session_token: getStudentSessionToken(),
                    })
                });

                const data = await res.json();
                if (!res.ok || !data.success) {
                    showStudentNameError(data.message || 'Nama sudah digunakan oleh siswa lain.');
                    if (input) input.focus();
                    return;
                }

                const finalName = data.student_name || name;
                try {
                    localStorage.setItem(STUDENT_STORAGE_KEY, finalName);
                } catch (err) {}

                updateStudentUi(finalName);
                closeStudentModal();
            } catch (err) {
                showStudentNameError('Gagal memeriksa nama: ' + err.message);
            } finally {
                if (btn) {
                    btn.disabled = false;
                    btn.textContent = 'Mulai Belajar';
                }
            }
        }

        function initStudentName() {
            const savedName = getStudentName();
            if (!savedName) {
                openStudentModal();
            } else {
                updateStudentUi(savedName);
                loadChatHistoryFromStorage();
            }
        }

        async function handleSendAiMessage(e) {
            e.preventDefault();
            const input = document.getElementById('aiInputText');
            const submitBtn = document.getElementById('aiSubmitBtn');
            const question = input.value.trim();
            if (!question) return;

            const currentStudentName = getStudentName();
            if (!currentStudentName) {
                openStudentModal();
                return;
            }

            // Append User Message
            appendMessage('user', question);
            input.value = '';
            submitBtn.disabled = true;

            const contextData = getSmartContextData(question);

            // Append Typing indicator
            const container = document.getElementById('aiMessagesContainer');
            const typingDiv = document.createElement('div');
            typingDiv.className = 'ai-msg assistant';
            typingDiv.innerHTML = '<div class="typing-indicator"><div class="typing-dot"></div><div class="typing-dot"></div><div class="typing-dot"></div></div>';
            container.appendChild(typingDiv);
            container.scrollTop = container.scrollHeight;

            try {
                const response = await fetch(ASK_AI_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        question: question,
                        student_name: currentStudentName,
                        session_token: getStudentSessionToken(),
                        modul_title: MODUL_TITLE,
                        page_number: contextData.label,
                        page_text: contextData.text,
                        history: chatHistory.slice(-6)
                    })
                });

                const data = await response.json();
                typingDiv.remove();

                if (data.success && data.reply) {
                    appendMessage('assistant', data.reply);
                    chatHistory.push({ role: 'user', content: question });
                    chatHistory.push({ role: 'assistant', content: data.reply });
                    saveChatHistoryToStorage();
                } else {
                    appendMessage('assistant', data.fallback_reply || data.message || 'Gagal memproses jawaban AI.');
                }
            } catch (err) {
                typingDiv.remove();
                appendMessage('assistant', '⚠️ Terjadi kesalahan jaringan saat menghubungi AI: ' + err.message);
            } finally {
                submitBtn.disabled = false;
            }
        }

        // Toolbar Events
        document.getElementById('btnPrevPage').addEventListener('click', () => pageFlip && pageFlip.flipPrev());
        document.getElementById('btnNextPage').addEventListener('click', () => pageFlip && pageFlip.flipNext());
        document.getElementById('btnBottomPrev').addEventListener('click', () => pageFlip && pageFlip.flipPrev());
        document.getElementById('btnBottomNext').addEventListener('click', () => pageFlip && pageFlip.flipNext());
        document.getElementById('btnFirstPage').addEventListener('click', () => pageFlip && pageFlip.flip(0));
        document.getElementById('btnLastPage').addEventListener('click', () => pageFlip && pageFlip.flip(totalPages - 1));

        document.getElementById('pageSlider').addEventListener('input', (e) => {
            const targetPage = parseInt(e.target.value, 10);
            if (pageFlip) pageFlip.flip(targetPage - 1);
        });

        document.getElementById('btnZoomIn').addEventListener('click', () => {
            currentZoom = Math.min(currentZoom + 0.15, 1.6);
            document.getElementById('flipWrapper').style.transform = `scale(${currentZoom})`;
        });

        document.getElementById('btnZoomOut').addEventListener('click', () => {
            currentZoom = Math.max(currentZoom - 0.15, 0.7);
            document.getElementById('flipWrapper').style.transform = `scale(${currentZoom})`;
        });

        document.getElementById('btnToggleThumbs').addEventListener('click', function() {
            const drawer = document.getElementById('thumbsDrawer');
            drawer.classList.toggle('open');
            this.classList.toggle('active', drawer.classList.contains('open'));
        });

        document.getElementById('btnToggleSound').addEventListener('click', function() {
            soundEnabled = !soundEnabled;
            this.classList.toggle('active', soundEnabled);
        });

        document.getElementById('btnFullscreen').addEventListener('click', () => {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen().catch(err => alert(err.message));
            } else {
                document.exitFullscreen();
            }
        });

        window.addEventListener('DOMContentLoaded', () => {
            initStudentName();
            initFlipbook();
        });
    </script>
</body>
</html>
