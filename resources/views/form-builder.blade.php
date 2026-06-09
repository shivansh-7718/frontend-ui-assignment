<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Builder</title>
    <style>
        /* ── Reset ── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { height: 100%; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', system-ui, sans-serif;
            font-size: 13px;
            line-height: 1.5;
            background: #f0f2f5;
            color: #1a1d23;
            height: 100%;
            -webkit-font-smoothing: antialiased;
        }
        button { cursor: pointer; border: none; background: none; font: inherit; }
        input, textarea, select { font: inherit; outline: none; }
        ::placeholder { color: #b0b8c4; }

        /* ── Layout ── */
        .app { display: flex; flex-direction: column; height: 100vh; min-width: 1024px; }

        /* ── Top bar ── */
        .topbar {
            background: #16181d;
            border-bottom: 1px solid #2a2d35;
            padding: 0 24px;
            height: 52px;
            display: flex;
            align-items: center;
            gap: 0;
            flex-shrink: 0;
            position: relative;
        }
        .topbar-brand {
            display: flex; align-items: center; gap: 8px;
            margin-right: 32px;
        }
        .topbar-logo {
            width: 26px; height: 26px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border-radius: 7px;
            display: flex; align-items: center; justify-content: center;
        }
        .topbar-logo svg { width: 13px; height: 13px; }
        .topbar-name { font-size: 13px; font-weight: 600; color: #fff; letter-spacing: -.01em; }

        /* Title input in topbar */
        .topbar-title-wrap { flex: 1; display: flex; flex-direction: column; justify-content: center; }
        #form-title {
            background: transparent;
            border: none;
            color: #e8eaed;
            font-size: 14px;
            font-weight: 500;
            letter-spacing: -.01em;
            width: 320px;
            padding: 4px 8px;
            border-radius: 6px;
            transition: background .15s;
        }
        #form-title:focus { background: rgba(255,255,255,.07); color: #fff; }
        #form-title::placeholder { color: #4a4f5e; }
        .topbar-meta {
            font-size: 11px;
            color: #4a4f5e;
            padding: 0 8px;
            display: flex; align-items: center; gap: 12px;
        }
        .topbar-meta code { color: #6b7280; font-size: 10.5px; }
        #title-counter { font-size: 10.5px; color: #3a3f4e; }
        #title-counter.warn { color: #ef4444; }

        /* Tab switcher in topbar */
        .topbar-tabs {
            display: flex;
            gap: 2px;
            background: rgba(255,255,255,.06);
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 8px;
            padding: 3px;
            margin-left: auto;
        }
        .topbar-tab {
            padding: 5px 16px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            color: #6b7280;
            transition: all .15s;
        }
        .topbar-tab.active { background: rgba(255,255,255,.12); color: #e8eaed; }

        /* ── Main workspace ── */
        .workspace {
            display: flex;
            flex: 1;
            overflow: hidden;
        }

        /* ── Canvas area ── */
        .canvas-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            padding: 20px;
            gap: 16px;
            overflow-y: auto;
        }
        .canvas-area::-webkit-scrollbar { width: 6px; }
        .canvas-area::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 3px; }

        .canvas-label {
            display: flex; align-items: center; justify-content: space-between;
        }
        .canvas-label-text {
            font-size: 11px; font-weight: 600;
            text-transform: uppercase; letter-spacing: .07em;
            color: #9ca3af;
        }
        #field-count {
            font-size: 11px; color: #9ca3af;
            background: #e9eaec;
            padding: 2px 8px; border-radius: 20px;
        }

        #drop-canvas {
            flex: 1;
            background: #fff;
            border: 1.5px dashed #d1d5db;
            border-radius: 14px;
            position: relative;
            min-height: 440px;
            transition: border-color .2s, background .2s, box-shadow .2s;
        }
        #drop-canvas.drag-active {
            border-color: #6366f1;
            border-style: solid;
            background: #fafafe;
            box-shadow: inset 0 0 0 3px rgba(99,102,241,.08);
        }

        /* Empty state */
        #empty-state {
            position: absolute; inset: 0;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            gap: 14px; pointer-events: none;
        }
        .empty-graphic {
            width: 64px; height: 64px;
            border-radius: 16px;
            background: #f8f9fb;
            border: 1.5px dashed #d1d5db;
            display: flex; align-items: center; justify-content: center;
            position: relative;
        }
        .empty-graphic::before {
            content: '';
            position: absolute;
            width: 32px; height: 32px;
            border-radius: 8px;
            background: #f0f2f5;
            border: 1px dashed #d1d5db;
            top: -10px; left: -10px;
            z-index: -1;
        }
        .empty-graphic svg { width: 22px; height: 22px; color: #c4c9d4; }
        .empty-text { text-align: center; }
        .empty-text p { font-size: 13px; font-weight: 500; color: #9ca3af; }
        .empty-text span { font-size: 12px; color: #c4c9d4; }

        #fields-container {
            padding: 16px;
            display: flex; flex-direction: column; gap: 8px;
        }

        /* ── Field card ── */
        .field-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 12px 14px;
            position: relative;
            transition: border-color .15s, box-shadow .15s, background .15s;
        }
        .field-card:hover {
            border-color: #c7d2fe;
            box-shadow: 0 1px 8px rgba(99,102,241,.08), 0 0 0 1px rgba(99,102,241,.06);
        }
        .field-card.drag-over {
            border-color: #6366f1;
            background: #f5f6ff;
            box-shadow: 0 0 0 2px rgba(99,102,241,.2);
        }
        .field-card.dragging { opacity: .3; }

        .field-card-row { display: flex; align-items: flex-start; gap: 10px; }
        .drag-handle {
            flex-shrink: 0; margin-top: 3px;
            color: #d1d5db; cursor: grab; padding: 2px; border-radius: 4px;
            transition: color .15s;
        }
        .drag-handle:hover { color: #9ca3af; }
        .drag-handle:active { cursor: grabbing; }

        .field-card-body { flex: 1; min-width: 0; }
        .field-card-header {
            display: flex; align-items: center; gap: 6px; margin-bottom: 7px;
        }
        .fc-label {
            font-size: 11.5px; font-weight: 600;
            color: #374151; letter-spacing: -.01em;
        }
        .fc-required { color: #f43f5e; font-weight: 700; font-size: 13px; line-height: 1; }
        .fc-badge {
            font-size: 10px; font-family: 'SF Mono', 'Fira Code', monospace;
            background: #f3f4f6; color: #9ca3af;
            padding: 1px 5px; border-radius: 4px;
            border: 1px solid #e5e7eb;
        }

        .field-card-actions {
            display: flex; align-items: center; gap: 1px;
            opacity: 0; flex-shrink: 0;
            transition: opacity .15s;
        }
        .field-card:hover .field-card-actions { opacity: 1; }

        .act-btn {
            width: 26px; height: 26px; border-radius: 6px;
            display: flex; align-items: center; justify-content: center;
            color: #9ca3af; transition: all .12s;
        }
        .act-btn svg { width: 13px; height: 13px; }
        .act-btn:hover { background: #f3f4f6; color: #374151; }
        .act-btn.edit:hover { background: #eef2ff; color: #6366f1; }
        .act-btn.edit.on { background: #6366f1; color: #fff; }
        .act-btn.dupe:hover { background: #f0fdf4; color: #16a34a; }
        .act-btn.del:hover  { background: #fff1f2; color: #f43f5e; }

        /* ── Preview elements ── */
        .prev-input, .prev-select {
            width: 100%;
            border: 1px solid #e5e7eb;
            border-radius: 7px;
            padding: 7px 11px;
            font-size: 12.5px;
            color: #9ca3af; background: #fafafa;
            pointer-events: none;
        }
        .prev-textarea {
            width: 100%; display: block;
            border: 1px solid #e5e7eb; border-radius: 7px;
            padding: 7px 11px; font-size: 12.5px;
            color: #9ca3af; background: #fafafa;
            height: 56px; resize: none; pointer-events: none;
        }
        .prev-file {
            border: 1.5px dashed #e5e7eb;
            border-radius: 8px; padding: 14px;
            text-align: center; background: #fafafa;
        }
        .prev-file svg { width: 18px; height: 18px; color: #d1d5db; margin: 0 auto 4px; display: block; }
        .prev-file span { font-size: 11.5px; color: #b0b8c4; }
        .prev-options { display: flex; flex-direction: column; gap: 5px; }
        .prev-option { display: flex; align-items: center; gap: 7px; font-size: 12.5px; color: #6b7280; pointer-events: none; }
        .prev-option input { accent-color: #6366f1; }
        .prev-more { font-size: 11px; color: #9ca3af; padding-left: 2px; }
        .prev-title { font-size: 15px; font-weight: 700; color: #111827; letter-spacing: -.02em; }
        .prev-desc { font-size: 12.5px; color: #6b7280; line-height: 1.6; }
        .prev-spacer { height: 10px; display: flex; align-items: center; }
        .prev-spacer span { font-size: 10.5px; color: #d1d5db; font-style: italic; letter-spacing: .03em; }
        .prev-break { display: flex; align-items: center; gap: 10px; }
        .prev-break-line { flex: 1; border-top: 1.5px dashed #e5e7eb; }
        .prev-break-label { font-size: 11px; color: #9ca3af; font-weight: 600; text-transform: uppercase; letter-spacing: .06em; }
        .prev-hidden {
            background: #fffbeb; border: 1px solid #fde68a;
            border-radius: 7px; padding: 7px 11px;
            font-size: 11.5px; color: #92400e;
            font-family: monospace; display: flex; align-items: center; gap: 6px;
        }
        .prev-two { display: grid; grid-template-columns: 1fr 1fr; gap: 7px; }

        /* ── Footer ── */
        .canvas-footer {
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 4px;
        }
        .btn-cancel {
            padding: 8px 18px; border-radius: 9px;
            border: 1.5px solid #e5e7eb;
            font-size: 13px; font-weight: 500; color: #4b5563;
            transition: all .15s; background: #fff;
        }
        .btn-cancel:hover { border-color: #d1d5db; background: #f9fafb; }
        .footer-right { display: flex; align-items: center; gap: 10px; }
        .btn-next {
            padding: 8px 20px; border-radius: 9px;
            background: #6366f1; color: #fff;
            font-size: 13px; font-weight: 600;
            letter-spacing: -.01em;
            box-shadow: 0 1px 3px rgba(99,102,241,.4), 0 4px 12px rgba(99,102,241,.2);
            transition: all .15s;
        }
        .btn-next:hover { background: #4f46e5; box-shadow: 0 1px 3px rgba(79,70,229,.5), 0 6px 16px rgba(79,70,229,.25); transform: translateY(-1px); }
        .btn-next:active { transform: translateY(0); }

        /* ── Right sidebar ── */
        .sidebar {
            width: 272px;
            flex-shrink: 0;
            background: #fff;
            border-left: 1px solid #e5e7eb;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .sidebar-tabs {
            display: flex;
            border-bottom: 1px solid #f3f4f6;
            background: #fafafa;
        }
        .sidebar-tab {
            flex: 1; padding: 12px 8px;
            font-size: 11.5px; font-weight: 600;
            color: #9ca3af;
            border-bottom: 2px solid transparent;
            transition: all .15s; text-align: center;
            letter-spacing: .01em;
        }
        .sidebar-tab.active { color: #6366f1; border-bottom-color: #6366f1; background: #fff; }

        .sidebar-body {
            flex: 1; overflow-y: auto; padding: 12px;
        }
        .sidebar-body::-webkit-scrollbar { width: 3px; }
        .sidebar-body::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 2px; }

        /* ── Palette grid ── */
        .palette-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 6px; }

        .field-tile {
            display: flex; align-items: center; gap: 9px;
            background: #fafafa; border: 1px solid #f3f4f6;
            border-radius: 9px; padding: 9px 10px;
            cursor: grab; user-select: none;
            transition: background .12s, border-color .12s, transform .1s, box-shadow .12s;
        }
        .field-tile:hover {
            background: #f0f1ff; border-color: #c7d2fe;
            transform: translateY(-1px);
            box-shadow: 0 3px 10px rgba(99,102,241,.1);
        }
        .field-tile:active { transform: scale(.96); cursor: grabbing; }

        .tile-icon {
            width: 30px; height: 30px; border-radius: 7px;
            background: #fff; border: 1px solid #e5e7eb;
            display: flex; align-items: center; justify-content: center;
            font-size: 11px; font-weight: 700; color: #4b5563;
            flex-shrink: 0;
            box-shadow: 0 1px 2px rgba(0,0,0,.05);
        }
        .tile-name { font-size: 11.5px; font-weight: 600; color: #374151; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; line-height: 1.3; }
        .tile-desc { font-size: 10.5px; color: #9ca3af; line-height: 1.3; }

        /* ── Options panel ── */
        .opts-empty {
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            text-align: center; gap: 10px; padding: 32px 16px;
        }
        .opts-empty-icon {
            width: 40px; height: 40px; border-radius: 10px;
            background: #f9fafb; border: 1px solid #f3f4f6;
            display: flex; align-items: center; justify-content: center;
        }
        .opts-empty p { font-size: 12px; color: #9ca3af; line-height: 1.6; }

        .opts-section-title {
            font-size: 10px; font-weight: 700;
            text-transform: uppercase; letter-spacing: .08em;
            color: #9ca3af; margin-bottom: 8px; margin-top: 16px;
        }
        .opts-section-title:first-child { margin-top: 0; }

        .opt-row { display: flex; flex-direction: column; gap: 4px; margin-bottom: 10px; }
        .opt-label { font-size: 11.5px; font-weight: 500; color: #4b5563; }
        .opt-input {
            width: 100%; border: 1px solid #e5e7eb;
            border-radius: 7px; padding: 7px 10px;
            font-size: 12.5px; color: #111827;
            background: #fdfdfd;
            transition: border-color .15s, box-shadow .15s;
        }
        .opt-input:focus { border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99,102,241,.1); background: #fff; }
        .opt-input.mono { font-family: 'SF Mono', 'Fira Code', monospace; font-size: 12px; }
        .opt-grid2 { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 10px; }
        .opt-grid2 .opt-row { margin: 0; }

        /* Toggle */
        .toggle-row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; padding: 8px 0; border-bottom: 1px solid #f3f4f6; }
        .toggle-label { font-size: 12.5px; font-weight: 500; color: #374151; }
        .toggle-wrap { position: relative; display: inline-block; }
        .toggle-wrap input { position: absolute; opacity: 0; width: 0; height: 0; }
        .toggle-track { display: block; width: 34px; height: 18px; background: #d1d5db; border-radius: 18px; transition: background .18s; cursor: pointer; }
        .toggle-wrap input:checked + .toggle-track { background: #6366f1; }
        .toggle-knob { position: absolute; top: 2px; left: 2px; width: 14px; height: 14px; background: #fff; border-radius: 50%; box-shadow: 0 1px 3px rgba(0,0,0,.25); transition: transform .18s; pointer-events: none; }
        .toggle-wrap input:checked ~ .toggle-knob { transform: translateX(16px); }

        /* Options list */
        .opt-options-list { display: flex; flex-direction: column; gap: 5px; margin-bottom: 7px; }
        .opt-option-row { display: flex; align-items: center; gap: 5px; }
        .opt-option-row input {
            flex: 1; border: 1px solid #e5e7eb; border-radius: 6px;
            padding: 5px 8px; font-size: 12px; color: #374151; background: #fdfdfd;
        }
        .opt-option-row input:focus { border-color: #6366f1; outline: none; box-shadow: 0 0 0 2px rgba(99,102,241,.08); }
        .opt-opt-del {
            width: 22px; height: 22px; border-radius: 5px; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
            color: #d1d5db; transition: all .12s;
        }
        .opt-opt-del:hover { background: #fff1f2; color: #f43f5e; }

        .btn-add-opt {
            width: 100%; padding: 6px;
            border: 1.5px dashed #c7d2fe; border-radius: 7px;
            font-size: 12px; font-weight: 500; color: #6366f1;
            background: #f5f6ff; transition: all .12s;
            margin-bottom: 10px;
        }
        .btn-add-opt:hover { background: #eef2ff; border-color: #a5b4fc; }

        .btn-remove-el {
            width: 100%; padding: 7px;
            border: 1px solid #fecdd3; border-radius: 7px;
            font-size: 12px; font-weight: 600; color: #f43f5e;
            background: #fff1f2; transition: all .12s;
            margin-top: 6px;
        }
        .btn-remove-el:hover { background: #ffe4e6; border-color: #fda4af; }

        .opts-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 14px; padding-bottom: 12px;
            border-bottom: 1px solid #f3f4f6;
        }
        .opts-header-left {}
        .opts-editing-label { font-size: 12px; font-weight: 600; color: #111827; }
        .opts-type-badge {
            display: inline-block; margin-top: 3px;
            font-size: 10px; font-family: monospace;
            background: #f3f4f6; color: #6b7280;
            padding: 1px 6px; border-radius: 4px;
        }
        .opts-close {
            width: 24px; height: 24px; border-radius: 6px;
            display: flex; align-items: center; justify-content: center;
            color: #9ca3af; transition: all .12s;
        }
        .opts-close:hover { background: #f3f4f6; color: #374151; }

        /* ── Settings panel ── */
        #tab-settings-panel {
            display: none; flex: 1;
            align-items: center; justify-content: center;
        }
        .settings-empty { text-align: center; }
        .settings-icon {
            width: 52px; height: 52px; border-radius: 14px;
            background: #f9fafb; border: 1px solid #e5e7eb;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 14px;
        }
        .settings-icon svg { width: 22px; height: 22px; color: #d1d5db; }
        .settings-empty p { font-size: 14px; font-weight: 600; color: #374151; }
        .settings-empty span { font-size: 12px; color: #9ca3af; }

        /* ── Toast ── */
        #toast {
            position: fixed; top: 64px; right: 20px; z-index: 999;
            display: flex; align-items: center; gap: 8px;
            background: #111827; color: #f9fafb;
            font-size: 12.5px; font-weight: 500;
            padding: 9px 14px; border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,.25);
            opacity: 0; transform: translateY(-6px);
            transition: opacity .2s, transform .2s;
            pointer-events: none;
        }
        #toast.show { opacity: 1; transform: translateY(0); }
        .toast-dot { width: 6px; height: 6px; border-radius: 50%; background: #6366f1; flex-shrink: 0; }

        /* ── Modal ── */
        #json-modal {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,.45); z-index: 500;
            align-items: center; justify-content: center; padding: 24px;
            backdrop-filter: blur(3px);
        }
        #json-modal.open { display: flex; }
        .modal-box {
            background: #fff; border-radius: 14px;
            box-shadow: 0 20px 60px rgba(0,0,0,.2);
            width: 100%; max-width: 620px;
            max-height: 78vh; display: flex; flex-direction: column; overflow: hidden;
        }
        .modal-hd {
            padding: 16px 20px; border-bottom: 1px solid #f3f4f6;
            display: flex; align-items: center; justify-content: space-between;
        }
        .modal-title { font-size: 13.5px; font-weight: 600; color: #111827; }
        .modal-sub { font-size: 11.5px; color: #9ca3af; margin-top: 2px; }
        .modal-acts { display: flex; align-items: center; gap: 8px; }
        .btn-copy-json {
            padding: 5px 12px; border-radius: 7px;
            font-size: 12px; font-weight: 500;
            color: #6366f1; border: 1px solid #c7d2fe;
            background: #eef2ff; transition: all .12s;
        }
        .btn-copy-json:hover { background: #e0e7ff; }
        .btn-modal-x {
            width: 28px; height: 28px; border-radius: 7px;
            font-size: 16px; color: #9ca3af;
            display: flex; align-items: center; justify-content: center;
            transition: all .12s;
        }
        .btn-modal-x:hover { background: #f3f4f6; color: #374151; }
        #json-output {
            flex: 1; overflow: auto; padding: 18px 20px;
            font-size: 12px; font-family: 'SF Mono', 'Fira Code', monospace;
            color: #374151; background: #f9fafb;
            border-radius: 0 0 14px 14px; white-space: pre; line-height: 1.75;
        }
        #json-output::-webkit-scrollbar { width: 5px; height: 5px; }
        #json-output::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 3px; }
    </style>
</head>
<body>

    <!-- Toast -->
    <div id="toast">
        <span class="toast-dot" id="toast-dot"></span>
        <span id="toast-msg"></span>
    </div>

    <!-- JSON Modal -->
    <div id="json-modal" onclick="modalBackdropClick(event)">
        <div class="modal-box">
            <div class="modal-hd">
                <div>
                    <div class="modal-title">Form JSON Schema</div>
                    <div class="modal-sub">Ready to submit or store</div>
                </div>
                <div class="modal-acts">
                    <button class="btn-copy-json" onclick="copyJSON()">Copy JSON</button>
                    <button class="btn-modal-x" onclick="closeModal()">×</button>
                </div>
            </div>
            <pre id="json-output"></pre>
        </div>
    </div>

    <div class="app">

        <!-- TOP BAR -->
        <div class="topbar">
            <div class="topbar-brand">
                <div class="topbar-logo">
                    <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="3"/>
                        <path d="M8 12h8M12 8v8"/>
                    </svg>
                </div>
                <span class="topbar-name">FormCraft</span>
            </div>

            <div class="topbar-title-wrap">
                <input type="text" id="form-title" maxlength="200" placeholder="Untitled Form" oninput="onTitleInput(this)">
                <div class="topbar-meta">
                    <span>Submit → <code>/api/forms/submit</code></span>
                    <span id="title-counter">0 / 200</span>
                </div>
            </div>

            <div class="topbar-tabs">
                <button class="topbar-tab active" id="tab-editor" onclick="switchTab('editor')">Form Editor</button>
                <button class="topbar-tab" id="tab-settings" onclick="switchTab('settings')">Settings</button>
            </div>
        </div>

        <!-- WORKSPACE -->
        <div class="workspace">

            <!-- CANVAS -->
            <div class="canvas-area" id="tab-editor-panel">

                <div class="canvas-label">
                    <span class="canvas-label-text">Canvas</span>
                    <span id="field-count">0 fields</span>
                </div>

                <div id="drop-canvas"
                     ondragover="onCanvasDragOver(event)"
                     ondragleave="onCanvasDragLeave(event)"
                     ondrop="onCanvasDrop(event)">

                    <div id="empty-state">
                        <div class="empty-graphic">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12M6 12h12"/>
                            </svg>
                        </div>
                        <div class="empty-text">
                            <p>Drag fields from the right panel to get started</p>
                            <span>All 18 field types are supported</span>
                        </div>
                    </div>

                    <div id="fields-container"></div>
                </div>

                <div class="canvas-footer">
                    <button class="btn-cancel" onclick="handleCancel()">Cancel</button>
                    <div class="footer-right">
                        <button class="btn-next" onclick="handleNext()">Next →</button>
                    </div>
                </div>

            </div>

            <!-- SETTINGS (placeholder) -->
            <div id="tab-settings-panel" class="canvas-area">
                <div class="settings-empty">
                    <div class="settings-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <circle cx="12" cy="12" r="3"/>
                            <path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/>
                        </svg>
                    </div>
                    <p>Settings</p>
                    <span>Coming soon</span>
                </div>
            </div>

            <!-- SIDEBAR -->
            <div class="sidebar">

                <div class="sidebar-tabs">
                    <button class="sidebar-tab active" id="panel-tab-add" onclick="switchPanelTab('add')">Add Fields</button>
                    <button class="sidebar-tab" id="panel-tab-options" onclick="switchPanelTab('options')">Field Options</button>
                </div>

                <!-- Add Fields -->
                <div id="panel-add" class="sidebar-body">
                    <div class="palette-grid" id="palette-grid"></div>
                </div>

                <!-- Field Options -->
                <div id="panel-options" class="sidebar-body" style="display:none;">
                    <div class="opts-empty" id="options-empty">
                        <div class="opts-empty-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#d1d5db" stroke-width="2">
                                <path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5"/>
                                <path d="M17.5 2.5a2.121 2.121 0 013 3L12 14l-4 1 1-4 8.5-8.5z"/>
                            </svg>
                        </div>
                        <p>Click the edit icon on any field to configure it</p>
                    </div>
                    <div id="options-form" style="display:none;"></div>
                </div>

            </div>
        </div>
    </div>

<script>
// ═══════════════════════════════════════════
// STATE
// ═══════════════════════════════════════════
let fields = [], fieldIdCounter = 0, editingFieldId = null;
let dragSrcType = null, dragSrcId = null;
let history = [], redoStack = [];
let pendingDeleteId = null, toastTimer;

const FIELD_DEFS = [
    { type:'text',        label:'Text Input',   icon:'T',  desc:'Single line'  },
    { type:'textarea',    label:'Text Area',    icon:'¶',  desc:'Multi line'   },
    { type:'number',      label:'Number',       icon:'#',  desc:'Numeric'      },
    { type:'email',       label:'Email',        icon:'@',  desc:'Email format' },
    { type:'phone',       label:'Phone',        icon:'☎',  desc:'Phone number' },
    { type:'dropdown',    label:'Dropdown',     icon:'▾',  desc:'Select list'  },
    { type:'radio',       label:'Radio',        icon:'◉',  desc:'Choose one'   },
    { type:'checkbox',    label:'Checkboxes',   icon:'☑',  desc:'Choose many'  },
    { type:'date',        label:'Date Picker',  icon:'⊞',  desc:'Date select'  },
    { type:'file',        label:'File Upload',  icon:'↑',  desc:'Attachment'   },
    { type:'title',       label:'Title',        icon:'H1', desc:'Heading'      },
    { type:'description', label:'Description',  icon:'≡',  desc:'Body text'    },
    { type:'newline',     label:'New Line',     icon:'↵',  desc:'Spacer'       },
    { type:'pagebreak',   label:'Page Break',   icon:'⊟',  desc:'Divider'      },
    { type:'hidden',      label:'Hidden Field', icon:'⊘',  desc:'Hidden value' },
    { type:'state',       label:'State',        icon:'◎',  desc:'Location'     },
    { type:'city',        label:'City',         icon:'⊙',  desc:'Location'     },
    { type:'statecity',   label:'State & City', icon:'⊕',  desc:'Combined'     },
];

function createField(type) {
    const d = {
        text:        { label:'Text Input',    placeholder:'Enter text…',      required:false, cssClass:'', minChars:'', maxChars:'', defaultValue:'' },
        textarea:    { label:'Text Area',     placeholder:'Enter text…',      required:false, cssClass:'', minChars:'', maxChars:'' },
        number:      { label:'Number',        placeholder:'0',                required:false, cssClass:'', defaultValue:'' },
        email:       { label:'Email Address', placeholder:'you@example.com',  required:false, cssClass:'', defaultValue:'' },
        phone:       { label:'Phone Number',  placeholder:'+91 00000 00000',  required:false, cssClass:'' },
        dropdown:    { label:'Dropdown',      placeholder:'Select an option', required:false, cssClass:'', options:['Option 1','Option 2'] },
        radio:       { label:'Radio Buttons',                                 required:false, cssClass:'', options:['Option 1','Option 2'] },
        checkbox:    { label:'Checkboxes',                                    required:false, cssClass:'', options:['Option 1','Option 2'] },
        date:        { label:'Date Picker',                                   required:false, cssClass:'' },
        file:        { label:'File Upload',                                   required:false, cssClass:'' },
        title:       { label:'Title',         content:'Section Heading' },
        description: { label:'Description',   content:'Describe this section…' },
        newline:     { label:'New Line' },
        pagebreak:   { label:'Page Break' },
        hidden:      { label:'Hidden Field',  name:'hidden_field', defaultValue:'' },
        state:       { label:'State',                                         required:false, cssClass:'' },
        city:        { label:'City',                                          required:false, cssClass:'' },
        statecity:   { label:'State & City',                                  required:false, cssClass:'' },
    };
    return { id: ++fieldIdCounter, type, ...(d[type] || { label: type }) };
}

// ═══════════════════════════════════════════
// HISTORY
// ═══════════════════════════════════════════
function saveHistory() {
    history.push(JSON.stringify(fields)); redoStack = [];
    if (history.length > 60) history.shift();
}
function undo() {
    if (!history.length) return;
    redoStack.push(JSON.stringify(fields));
    fields = JSON.parse(history.pop());
    if (editingFieldId && !fields.find(f => f.id === editingFieldId)) { editingFieldId = null; switchPanelTab('add'); }
    renderAll(); showToast('Undone', '#6366f1');
}
function redo() {
    if (!redoStack.length) return;
    history.push(JSON.stringify(fields));
    fields = JSON.parse(redoStack.pop());
    renderAll(); showToast('Redone', '#6366f1');
}
document.addEventListener('keydown', e => {
    if ((e.ctrlKey||e.metaKey) && e.key==='z' && !e.shiftKey) { e.preventDefault(); undo(); }
    if ((e.ctrlKey||e.metaKey) && (e.key==='y' || (e.key==='z'&&e.shiftKey))) { e.preventDefault(); redo(); }
});

// ═══════════════════════════════════════════
// LOCALSTORAGE
// ═══════════════════════════════════════════
function persist() {
    try {
        localStorage.setItem('fb_fields', JSON.stringify(fields));
        localStorage.setItem('fb_ctr', fieldIdCounter);
        localStorage.setItem('fb_title', document.getElementById('form-title').value);
    } catch(e) {}
}
function loadPersisted() {
    try {
        const s = localStorage.getItem('fb_fields');
        if (s) {
            fields = JSON.parse(s);
            fieldIdCounter = parseInt(localStorage.getItem('fb_ctr')||'0');
            const t = localStorage.getItem('fb_title');
            if (t) { const el = document.getElementById('form-title'); el.value = t; onTitleInput(el); }
            renderAll();
        }
    } catch(e) {}
}

// ═══════════════════════════════════════════
// RENDER
// ═══════════════════════════════════════════
function renderAll() {
    renderCanvas(); updateFieldCount(); persist();
    if (editingFieldId) { const f = fields.find(x => x.id === editingFieldId); if (f) renderOptions(f); }
}

function renderCanvas() {
    const container = document.getElementById('fields-container');
    const emptyEl   = document.getElementById('empty-state');
    container.innerHTML = '';
    emptyEl.style.display = fields.length ? 'none' : 'flex';

    fields.forEach(field => {
        const card = document.createElement('div');
        card.className = 'field-card';
        card.setAttribute('draggable','true');
        card.dataset.id = field.id;

        card.addEventListener('dragstart', e => {
            dragSrcType = 'canvas'; dragSrcId = field.id;
            e.dataTransfer.effectAllowed = 'move';
            setTimeout(() => card.classList.add('dragging'), 0);
        });
        card.addEventListener('dragover', e => {
            e.preventDefault();
            if (dragSrcType==='canvas' && dragSrcId!==field.id) card.classList.add('drag-over');
        });
        card.addEventListener('dragleave', () => card.classList.remove('drag-over'));
        card.addEventListener('dragend', () => {
            card.classList.remove('dragging','drag-over');
            document.getElementById('drop-canvas').classList.remove('drag-active');
        });
        card.addEventListener('drop', e => {
            e.preventDefault(); e.stopPropagation();
            card.classList.remove('drag-over');
            reorderField(dragSrcId, field.id);
        });

        const isEditing = editingFieldId === field.id;
        card.innerHTML = `
            <div class="field-card-row">
                <div class="drag-handle" title="Drag to reorder">
                    <svg width="10" height="14" viewBox="0 0 10 14" fill="currentColor">
                        <circle cx="3" cy="2" r="1.3"/><circle cx="3" cy="7" r="1.3"/><circle cx="3" cy="12" r="1.3"/>
                        <circle cx="7" cy="2" r="1.3"/><circle cx="7" cy="7" r="1.3"/><circle cx="7" cy="12" r="1.3"/>
                    </svg>
                </div>
                <div class="field-card-body">
                    <div class="field-card-header">
                        <span class="fc-label">${esc(field.label)}</span>
                        ${field.required ? '<span class="fc-required">*</span>' : ''}
                        <span class="fc-badge">${field.type}</span>
                    </div>
                    <div>${buildPreview(field)}</div>
                </div>
                <div class="field-card-actions">
                    <button class="act-btn edit ${isEditing?'on':''}" onclick="editField(${field.id})" title="Edit">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5"/>
                            <path d="M17.5 2.5a2.121 2.121 0 013 3L12 14l-4 1 1-4 8.5-8.5z"/>
                        </svg>
                    </button>
                    <button class="act-btn dupe" onclick="duplicateField(${field.id})" title="Duplicate">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="9" y="9" width="13" height="13" rx="2"/>
                            <path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/>
                        </svg>
                    </button>
                    <button class="act-btn del" onclick="confirmDelete(${field.id})" title="Delete">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="3 6 5 6 21 6"/>
                            <path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/>
                            <path d="M10 11v6M14 11v6M9 6V4h6v2"/>
                        </svg>
                    </button>
                </div>
            </div>
        `;
        container.appendChild(card);
    });
}

function buildPreview(f) {
    const pi = 'prev-input';
    switch(f.type) {
        case 'text': case 'email': case 'phone': case 'number':
            return `<input class="${pi}" type="text" placeholder="${esc(f.placeholder||'')}" disabled>`;
        case 'textarea':
            return `<textarea class="prev-textarea" placeholder="${esc(f.placeholder||'')}" disabled></textarea>`;
        case 'dropdown':
            return `<select class="prev-select" disabled>
                <option>${esc(f.placeholder||'Select…')}</option>
                ${(f.options||[]).map(o=>`<option>${esc(o)}</option>`).join('')}
            </select>`;
        case 'radio': case 'checkbox': {
            const t = f.type==='radio'?'radio':'checkbox';
            const shown = (f.options||[]).slice(0,3);
            const more  = (f.options||[]).length-3;
            return `<div class="prev-options">
                ${shown.map(o=>`<label class="prev-option"><input type="${t}" disabled> ${esc(o)}</label>`).join('')}
                ${more>0?`<span class="prev-more">+${more} more</span>`:''}
            </div>`;
        }
        case 'date':
            return `<input class="${pi}" type="text" placeholder="dd / mm / yyyy" disabled>`;
        case 'file':
            return `<div class="prev-file">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M17 8l-5-5-5 5M12 3v12"/>
                </svg>
                <span>Drag a file here or click to browse</span>
            </div>`;
        case 'title':
            return `<div class="prev-title">${esc(f.content||'Section Heading')}</div>`;
        case 'description':
            return `<div class="prev-desc">${esc(f.content||'Description text…')}</div>`;
        case 'newline':
            return `<div class="prev-spacer"><span>— new line —</span></div>`;
        case 'pagebreak':
            return `<div class="prev-break">
                <div class="prev-break-line"></div>
                <span class="prev-break-label">Page Break</span>
                <div class="prev-break-line"></div>
            </div>`;
        case 'hidden':
            return `<div class="prev-hidden">🔒 name: ${esc(f.name||'hidden_field')}</div>`;
        case 'state': case 'city':
            return `<input class="${pi}" type="text" placeholder="${f.type==='state'?'State':'City'}" disabled>`;
        case 'statecity':
            return `<div class="prev-two">
                <input class="${pi}" type="text" placeholder="State" disabled>
                <input class="${pi}" type="text" placeholder="City" disabled>
            </div>`;
        default:
            return `<input class="${pi}" type="text" disabled>`;
    }
}

// ═══════════════════════════════════════════
// OPTIONS PANEL
// ═══════════════════════════════════════════
function renderOptions(field) {
    document.getElementById('options-empty').style.display = 'none';
    const form = document.getElementById('options-form');
    form.style.display = 'block';

    const hasPh   = ['text','textarea','number','email','phone','dropdown'].includes(field.type);
    const hasMM   = ['text','textarea'].includes(field.type);
    const hasOpts = ['dropdown','radio','checkbox'].includes(field.type);
    const hasReq  = !['title','description','newline','pagebreak'].includes(field.type);
    const hasDef  = ['text','number','email','hidden'].includes(field.type);
    const hasCont = ['title','description'].includes(field.type);
    const isHid   = field.type === 'hidden';

    const row = (label, html) => `<div class="opt-row">
        <label class="opt-label">${label}</label>${html}
    </div>`;
    const inp = (val, ev, mono) => `<input type="text" value="${esc(val)}"
        class="opt-input${mono?' mono':''}" oninput="${ev}">`;

    form.innerHTML = `
        <div class="opts-header">
            <div class="opts-header-left">
                <div class="opts-editing-label">Editing field</div>
                <span class="opts-type-badge">${field.type}</span>
            </div>
            <button class="opts-close" onclick="closeOptionsPanel()">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>

        <div class="opts-section-title">Basic</div>
        ${row('Label', inp(field.label, `updateFieldProp(${field.id},'label',this.value)`))}
        ${hasCont ? row('Content', `<textarea rows="3" class="opt-input" style="resize:none;"
            oninput="updateFieldProp(${field.id},'content',this.value)">${esc(field.content||'')}</textarea>`) : ''}
        ${isHid  ? row('Field name', inp(field.name||'', `updateFieldProp(${field.id},'name',this.value)`, true)) : ''}
        ${hasPh  ? row('Placeholder', inp(field.placeholder||'', `updateFieldProp(${field.id},'placeholder',this.value)`)) : ''}
        ${hasDef ? row('Default value', inp(field.defaultValue||'', `updateFieldProp(${field.id},'defaultValue',this.value)`)) : ''}

        ${hasMM ? `<div class="opts-section-title">Validation</div>
        <div class="opt-grid2">
            <div class="opt-row">
                <label class="opt-label">Min chars</label>
                <input type="number" min="0" value="${field.minChars||''}" class="opt-input"
                    oninput="updateFieldProp(${field.id},'minChars',this.value)">
            </div>
            <div class="opt-row">
                <label class="opt-label">Max chars</label>
                <input type="number" min="0" value="${field.maxChars||''}" class="opt-input"
                    oninput="updateFieldProp(${field.id},'maxChars',this.value)">
            </div>
        </div>` : ''}

        ${hasOpts ? `<div class="opts-section-title">Options</div>
        <div class="opt-options-list" id="opts-list">
            ${(field.options||[]).map((o,i)=>`
                <div class="opt-option-row">
                    <input type="text" value="${esc(o)}" oninput="updateOption(${field.id},${i},this.value)">
                    <button class="opt-opt-del" onclick="removeOption(${field.id},${i})">
                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                        </svg>
                    </button>
                </div>
            `).join('')}
        </div>
        <button class="btn-add-opt" onclick="addOption(${field.id})">+ Add option</button>` : ''}

        <div class="opts-section-title">Settings</div>
        ${hasReq ? `<div class="toggle-row">
            <span class="toggle-label">Required</span>
            <label class="toggle-wrap">
                <input type="checkbox" ${field.required?'checked':''}
                    onchange="updateFieldProp(${field.id},'required',this.checked)">
                <span class="toggle-track"></span>
                <span class="toggle-knob"></span>
            </label>
        </div>` : ''}
        ${row('CSS Class', `<input type="text" value="${esc(field.cssClass||'')}" placeholder="e.g. col-span-2"
            class="opt-input mono" oninput="updateFieldProp(${field.id},'cssClass',this.value)">`)}

        <button class="btn-remove-el" onclick="confirmDelete(${field.id})">Remove element</button>
    `;
}

function closeOptionsPanel() {
    editingFieldId = null; switchPanelTab('add'); renderCanvas();
}

// ═══════════════════════════════════════════
// FIELD ACTIONS
// ═══════════════════════════════════════════
function editField(id) {
    const f = fields.find(x => x.id === id); if (!f) return;
    editingFieldId = id; switchPanelTab('options'); renderOptions(f); renderCanvas();
}
function updateFieldProp(id, key, val) {
    const f = fields.find(x => x.id === id); if (!f) return;
    f[key] = val; renderCanvas(); persist();
}
function updateOption(fid, idx, val) {
    const f = fields.find(x => x.id === fid);
    if (f) { f.options[idx] = val; renderCanvas(); persist(); }
}
function addOption(fid) {
    const f = fields.find(x => x.id === fid); if (!f) return;
    saveHistory(); f.options.push('New option'); renderOptions(f); renderCanvas();
}
function removeOption(fid, idx) {
    const f = fields.find(x => x.id === fid);
    if (!f || f.options.length <= 1) return;
    saveHistory(); f.options.splice(idx,1); renderOptions(f); renderCanvas();
}
function duplicateField(id) {
    const idx = fields.findIndex(f => f.id === id); if (idx<0) return;
    saveHistory();
    const copy = JSON.parse(JSON.stringify(fields[idx]));
    copy.id = ++fieldIdCounter; copy.label += ' (copy)';
    fields.splice(idx+1,0,copy); renderAll(); showToast('Duplicated');
}
function confirmDelete(id) {
    if (pendingDeleteId===id) { pendingDeleteId=null; doDelete(id); }
    else {
        pendingDeleteId=id; showToast('Click delete again to confirm', '#f43f5e');
        setTimeout(()=>{ pendingDeleteId=null; }, 3000);
    }
}
function doDelete(id) {
    saveHistory(); fields=fields.filter(f=>f.id!==id);
    if (editingFieldId===id) { editingFieldId=null; switchPanelTab('add'); }
    renderAll(); showToast('Removed', '#f43f5e');
}
function reorderField(fromId, toId) {
    if (!fromId||fromId===toId) return;
    saveHistory();
    const fi=fields.findIndex(f=>f.id===fromId), ti=fields.findIndex(f=>f.id===toId);
    if (fi<0||ti<0) return;
    const [moved]=fields.splice(fi,1); fields.splice(ti,0,moved);
    dragSrcId=null; dragSrcType=null; renderAll();
}

// ═══════════════════════════════════════════
// PALETTE
// ═══════════════════════════════════════════
function buildPalette() {
    const grid = document.getElementById('palette-grid');
    grid.innerHTML = '';
    FIELD_DEFS.forEach(def => {
        const tile = document.createElement('div');
        tile.className = 'field-tile';
        tile.setAttribute('draggable','true');
        tile.title = def.label;
        tile.innerHTML = `
            <div class="tile-icon">${def.icon}</div>
            <div>
                <div class="tile-name">${def.label}</div>
                <div class="tile-desc">${def.desc}</div>
            </div>
        `;
        tile.addEventListener('dragstart', e => {
            dragSrcType='palette';
            e.dataTransfer.setData('fieldType', def.type);
            e.dataTransfer.effectAllowed='copy';
        });
        grid.appendChild(tile);
    });
}

// ═══════════════════════════════════════════
// DND — CANVAS
// ═══════════════════════════════════════════
function onCanvasDragOver(e) {
    e.preventDefault();
    e.dataTransfer.dropEffect = dragSrcType==='palette'?'copy':'move';
    document.getElementById('drop-canvas').classList.add('drag-active');
}
function onCanvasDragLeave(e) {
    if (!document.getElementById('drop-canvas').contains(e.relatedTarget))
        document.getElementById('drop-canvas').classList.remove('drag-active');
}
function onCanvasDrop(e) {
    e.preventDefault();
    document.getElementById('drop-canvas').classList.remove('drag-active');
    if (dragSrcType==='palette') {
        const type=e.dataTransfer.getData('fieldType'); if (!type) return;
        saveHistory(); fields.push(createField(type)); renderAll(); showToast('Field added');
    }
    dragSrcType=null;
}

// ═══════════════════════════════════════════
// TABS
// ═══════════════════════════════════════════
function switchTab(name) {
    document.getElementById('tab-editor-panel').style.display = name==='editor'?'flex':'none';
    document.getElementById('tab-settings-panel').style.display = name==='settings'?'flex':'none';
    document.getElementById('tab-editor').classList.toggle('active', name==='editor');
    document.getElementById('tab-settings').classList.toggle('active', name==='settings');
}
function switchPanelTab(name) {
    document.getElementById('panel-add').style.display = name==='add'?'block':'none';
    document.getElementById('panel-options').style.display = name==='options'?'block':'none';
    document.getElementById('panel-tab-add').classList.toggle('active', name==='add');
    document.getElementById('panel-tab-options').classList.toggle('active', name==='options');
}

// ═══════════════════════════════════════════
// UTILITIES
// ═══════════════════════════════════════════
function esc(str) {
    return String(str||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#039;');
}
function updateFieldCount() {
    const n=fields.length;
    document.getElementById('field-count').textContent = n===1?'1 field':`${n} fields`;
}
function onTitleInput(el) {
    const n=el.value.length, ctr=document.getElementById('title-counter');
    ctr.textContent=`${n} / 200`; ctr.classList.toggle('warn',n>180); persist();
}
function showToast(msg, accent) {
    const t=document.getElementById('toast');
    document.getElementById('toast-msg').textContent=msg;
    document.getElementById('toast-dot').style.background=accent||'#6366f1';
    clearTimeout(toastTimer); t.classList.add('show');
    toastTimer=setTimeout(()=>t.classList.remove('show'), 2000);
}

// ═══════════════════════════════════════════
// FOOTER
// ═══════════════════════════════════════════
function handleCancel() {
    if (fields.length===0||confirm('Clear all fields?')) {
        saveHistory(); fields=[]; editingFieldId=null;
        switchPanelTab('add'); renderAll(); showToast('Cleared','#9ca3af');
    }
}
function handleNext() {
    const schema={
        title: document.getElementById('form-title').value||'Untitled Form',
        submissionUrl: '/api/forms/submit',
        createdAt: new Date().toISOString(),
        fields: fields.map(({id,...rest})=>rest)
    };
    document.getElementById('json-output').textContent=JSON.stringify(schema,null,2);
    document.getElementById('json-modal').classList.add('open');
}
function closeModal() { document.getElementById('json-modal').classList.remove('open'); }
function modalBackdropClick(e) { if(e.target===document.getElementById('json-modal')) closeModal(); }
function copyJSON() {
    navigator.clipboard.writeText(document.getElementById('json-output').textContent)
        .then(()=>showToast('Copied to clipboard'));
}

// ═══════════════════════════════════════════
// INIT
// ═══════════════════════════════════════════
buildPalette();
loadPersisted();
</script>
</body>
</html>