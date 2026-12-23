<x-admin-layout title="Edit E-Modul" breadcrumb="Perbarui informasi modul, file PDF, dan sisipkan Web / Embed Area pada halaman flipbook">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>

    <div style="max-width:1200px; margin:0 auto; display:flex; flex-direction:column; gap:24px;">
        @if(session('success'))
            <div class="card" style="padding:12px 16px; border:1px solid rgba(34,197,94,0.35); background:rgba(34,197,94,0.08); color:#22c55e; font-size:13px; font-weight:600;">
                {{ session('success') }}
            </div>
        @endif

        <!-- Card 1: Basic Info Form -->
        <div class="card" style="padding:24px;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; border-bottom:1px solid var(--border); padding-bottom:16px; flex-wrap:wrap; gap:12px;">
                <div>
                    <h2 style="font-size:18px; font-weight:700; color:var(--text-primary); margin-bottom:4px;">Edit E-Modul</h2>
                    <p style="font-size:13px; color:var(--text-secondary);">Perbarui detail e-modul atau ganti file PDF yang terpasang.</p>
                </div>
                <div style="display:flex; gap:8px; align-items:center;">
                    <a href="{{ route('admin.e-modul.show', $e_modul->id) }}" target="_blank" class="topbar-btn" style="padding:7px 12px; font-size:12px; text-decoration:none; display:inline-flex; align-items:center; gap:6px;">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                        Preview Flipbook
                    </a>
                    <a href="{{ route('admin.e-modul.index') }}" class="topbar-btn" style="padding:7px 12px; font-size:12px; text-decoration:none;">
                        Kembali
                    </a>
                </div>
            </div>

            <form action="{{ route('admin.e-modul.update', $e_modul->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div style="display:flex; flex-direction:column; gap:18px;">
                    <div>
                        <label style="display:block; font-size:13px; font-weight:600; color:var(--text-primary); margin-bottom:6px;">Judul E-Modul <span style="color:var(--rose);">*</span></label>
                        <input type="text" name="title" value="{{ old('title', $e_modul->title) }}" required style="width:100%; background:var(--bg-elevated); border:1px solid var(--border); border-radius:8px; padding:10px 14px; font-size:13.5px; color:var(--text-primary); outline:none;">
                    </div>

                    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:16px;">
                        <div>
                            <label style="display:block; font-size:13px; font-weight:600; color:var(--text-primary); margin-bottom:6px;">Kategori / Topik</label>
                            <input type="text" name="category" value="{{ old('category', $e_modul->category) }}" placeholder="Contoh: IPA, Pemrograman, Desain" style="width:100%; background:var(--bg-elevated); border:1px solid var(--border); border-radius:8px; padding:10px 14px; font-size:13.5px; color:var(--text-primary); outline:none;">
                        </div>
                        <div>
                            <label style="display:block; font-size:13px; font-weight:600; color:var(--text-primary); margin-bottom:6px;">Status Publikasi</label>
                            <select name="is_active" style="width:100%; background:var(--bg-elevated); border:1px solid var(--border); border-radius:8px; padding:10px 14px; font-size:13.5px; color:var(--text-primary); outline:none;">
                                <option value="1" {{ $e_modul->is_active ? 'selected' : '' }}>Published (Aktif)</option>
                                <option value="0" {{ !$e_modul->is_active ? 'selected' : '' }}>Draft (Nonaktif)</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label style="display:block; font-size:13px; font-weight:600; color:var(--text-primary); margin-bottom:6px;">Deskripsi / Ringkasan Modul</label>
                        <textarea name="description" rows="2" style="width:100%; background:var(--bg-elevated); border:1px solid var(--border); border-radius:8px; padding:10px 14px; font-size:13.5px; color:var(--text-primary); outline:none;">{{ old('description', $e_modul->description) }}</textarea>
                    </div>

                    <div>
                        <label style="display:block; font-size:13px; font-weight:600; color:var(--text-primary); margin-bottom:6px;">Ganti File PDF (Opsional)</label>
                        <input type="file" name="pdf_file" accept=".pdf" style="width:100%; background:var(--bg-elevated); border:1px solid var(--border); border-radius:8px; padding:8px 12px; font-size:13px; color:var(--text-primary);">
                        <p style="font-size:11.5px; color:var(--text-muted); margin-top:4px;">Kosongkan jika tidak ingin mengubah file PDF. File saat ini: {{ $e_modul->formatted_size }}</p>
                    </div>

                    <div style="display:flex; justify-content:flex-end; gap:10px;">
                        <button type="submit" class="topbar-btn topbar-btn-primary" style="padding:8px 20px; font-size:13px; border:none; cursor:pointer;">
                            Simpan Perubahan Info
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Card 2: Visual Web / Embed Area Editor -->
        <div class="card" style="padding:24px;">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:14px; margin-bottom:18px; border-bottom:1px solid var(--border); padding-bottom:16px;">
                <div>
                    <h2 style="font-size:18px; font-weight:700; color:var(--text-primary); margin-bottom:4px; display:flex; align-items:center; gap:8px;">
                        <span>🧩</span> Web / Embed Area per Halaman
                    </h2>
                    <p style="font-size:13px; color:var(--text-secondary);">
                        Sisipkan URL web, YouTube, Google Form, Wordwall, Quizizz, atau kode <code style="background:var(--bg-elevated); padding:2px 6px; border-radius:4px;">&lt;iframe&gt;</code> langsung di atas halaman flipbook. Geser &amp; ubah ukuran kotak sesuai keinginan.
                    </p>
                </div>

                <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                    <div style="display:inline-flex; align-items:center; gap:6px; background:var(--bg-elevated); border:1px solid var(--border); border-radius:8px; padding:4px 8px;">
                        <button type="button" onclick="changeEditorPage(-1)" class="topbar-btn" style="padding:4px 8px; font-size:12px; border:none; cursor:pointer;" title="Halaman Sebelumnya">◀</button>
                        <span style="font-size:12px; color:var(--text-secondary);">Hal</span>
                        <input type="number" id="editorPageInput" min="1" value="1" onchange="goToEditorPage(this.value)" style="width:52px; text-align:center; background:var(--bg-surface); border:1px solid var(--border); border-radius:6px; padding:4px; font-size:12.5px; color:var(--text-primary);">
                        <span id="editorTotalPagesLabel" style="font-size:12px; color:var(--text-muted);">/ {{ max(1, (int) $e_modul->total_pages) }}</span>
                        <button type="button" onclick="changeEditorPage(1)" class="topbar-btn" style="padding:4px 8px; font-size:12px; border:none; cursor:pointer;" title="Halaman Berikutnya">▶</button>
                    </div>

                    <button type="button" onclick="openEmbedModal()" class="topbar-btn topbar-btn-primary" style="padding:8px 14px; font-size:13px; border:none; cursor:pointer; display:inline-flex; align-items:center; gap:6px;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                        + Tambah Web / Embed
                    </button>
                </div>
            </div>

            <div style="display:grid; grid-template-columns: minmax(0, 1fr) 320px; gap:20px; align-items:start;" class="embed-editor-grid">
                <!-- Left: Visual Page Canvas -->
                <div style="background:var(--bg-elevated); border:1px solid var(--border); border-radius:12px; padding:20px; display:flex; flex-direction:column; align-items:center; justify-content:center; min-height:520px; position:relative;">
                    <div id="pageStageWrapper" style="position:relative; width:100%; max-width:520px; background:#ffffff; border-radius:6px; box-shadow:0 12px 30px rgba(0,0,0,0.35); overflow:hidden; aspect-ratio: 595 / 842; user-select:none;">
                        <img id="pagePreviewImg" alt="Preview Halaman" style="width:100%; height:100%; object-fit:contain; display:none; pointer-events:none;">
                        <canvas id="pagePreviewCanvas" style="width:100%; height:100%; display:none; pointer-events:none;"></canvas>
                        <div id="pagePreviewLoading" style="position:absolute; inset:0; display:flex; align-items:center; justify-content:center; background:#f8fafc; color:#475569; font-size:13px; font-weight:600;">
                            Memuat preview halaman...
                        </div>
                        <!-- Overlay layer for draggable/resizable embed boxes -->
                        <div id="embedOverlayLayer" style="position:absolute; inset:0; z-index:10;"></div>
                    </div>

                    <div id="editorStatusToast" style="margin-top:12px; font-size:12px; color:var(--text-muted); min-height:18px;">
                        Tip: Klik kotak embed untuk memilih, tarik bagian tengah untuk menggeser, dan tarik sudut kanan-bawah untuk mengubah ukuran.
                    </div>
                </div>

                <!-- Right: Embed List & Inspector -->
                <div style="display:flex; flex-direction:column; gap:14px;">
                    <div style="background:var(--bg-elevated); border:1px solid var(--border); border-radius:12px; padding:16px;">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                            <h3 style="font-size:14px; font-weight:700; color:var(--text-primary); margin:0;">Daftar Embed Terpasang</h3>
                            <span id="embedCountBadge" style="font-size:11px; font-weight:700; padding:2px 8px; border-radius:999px; background:var(--accent-soft); color:var(--accent);">0</span>
                        </div>
                        <div id="embedListContainer" style="display:flex; flex-direction:column; gap:8px; max-height:460px; overflow-y:auto;">
                            <!-- Populated by JS -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Web Area (Heyzine Style) -->
    <div id="embedModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.65); backdrop-filter:blur(6px); z-index:9999; align-items:center; justify-content:center; padding:20px;">
        <div class="card" style="width:100%; max-width:520px; padding:24px; border:1px solid var(--border); box-shadow:0 25px 50px -12px rgba(0,0,0,0.7);">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; border-bottom:1px solid var(--border); padding-bottom:12px;">
                <div>
                    <h3 id="embedModalTitle" style="font-size:17px; font-weight:700; color:var(--text-primary); margin:0;">Web area</h3>
                    <p style="font-size:12px; color:var(--text-secondary); margin:3px 0 0 0;">Halaman <span id="embedModalPageNum">1</span></p>
                </div>
                <button type="button" onclick="closeEmbedModal()" style="background:none; border:none; color:var(--text-muted); font-size:20px; cursor:pointer; padding:4px 8px; line-height:1;">✕</button>
            </div>

            <form id="embedModalForm" onsubmit="handleSaveEmbedModal(event)">
                <input type="hidden" id="embedEditingId" value="">
                <div style="display:flex; flex-direction:column; gap:14px;">
                    <div>
                        <label style="display:block; font-size:13px; font-weight:600; color:var(--text-primary); margin-bottom:6px;">Judul / Label (Opsional)</label>
                        <input type="text" id="embedTitleInput" placeholder="Contoh: Video Pembelajaran / Kuis Interaktif" maxlength="150" style="width:100%; background:var(--bg-elevated); border:1px solid var(--border); border-radius:8px; padding:10px 14px; font-size:13.5px; color:var(--text-primary); outline:none;">
                    </div>

                    <div>
                        <label style="display:block; font-size:13px; font-weight:600; color:var(--text-primary); margin-bottom:6px;">
                            Web address, oEmbed, or Html iframe code <span style="color:var(--rose);">*</span>
                        </label>
                        <textarea id="embedCodeInput" rows="4" required placeholder="https://www.youtube.com/watch?v=... atau &lt;iframe src=&quot;...&quot;&gt;&lt;/iframe&gt;" style="width:100%; background:var(--bg-elevated); border:1px solid var(--border); border-radius:8px; padding:10px 14px; font-size:13px; color:var(--text-primary); outline:none; font-family:'JetBrains Mono', monospace;"></textarea>
                        <p style="font-size:11.5px; color:var(--text-muted); margin-top:6px; line-height:1.4;">
                            Mendukung URL website (Google Forms, Wordwall, Quizizz, YouTube, dll.) maupun kode HTML <code style="background:var(--bg-elevated); padding:1px 4px; border-radius:3px;">&lt;iframe&gt;</code>.
                        </p>
                    </div>

                    <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:6px;">
                        <button type="button" onclick="closeEmbedModal()" class="topbar-btn" style="padding:8px 18px; font-size:13px; cursor:pointer;">Close</button>
                        <button type="submit" id="embedApplyBtn" class="topbar-btn topbar-btn-primary" style="padding:8px 20px; font-size:13px; border:none; cursor:pointer;">Apply</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Konfirmasi Hapus Embed -->
    <div id="deleteEmbedConfirmModal" onclick="if(event.target === this) closeDeleteEmbedModal()" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.65); backdrop-filter:blur(6px); z-index:10000; align-items:center; justify-content:center; padding:20px;">
        <div class="card" style="width:100%; max-width:420px; padding:24px; border:1px solid var(--border); box-shadow:0 25px 50px -12px rgba(0,0,0,0.7);">
            <div style="display:flex; align-items:flex-start; gap:12px; margin-bottom:16px;">
                <div style="width:38px; height:38px; border-radius:10px; background:rgba(244,63,94,0.14); color:var(--rose); display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                </div>
                <div style="min-width:0;">
                    <h3 style="font-size:16px; font-weight:700; color:var(--text-primary); margin:0 0 4px 0;">Hapus Web / Embed Area?</h3>
                    <p id="deleteEmbedTargetLabel" style="font-size:12.5px; color:var(--text-secondary); margin:0; line-height:1.45; word-break:break-word;">
                        Area embed yang dipilih akan dihapus dari halaman ini.
                    </p>
                </div>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <button type="button" onclick="closeDeleteEmbedModal()" class="topbar-btn" style="padding:8px 16px; font-size:13px; cursor:pointer;">Batal</button>
                <button type="button" id="confirmDeleteEmbedBtn" onclick="confirmDeleteEmbedAction()" class="topbar-btn" style="padding:8px 18px; font-size:13px; border:none; cursor:pointer; background:var(--rose); color:#ffffff; font-weight:600; border-radius:8px;">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>

    <style>
        @media (max-width: 960px) {
            .embed-editor-grid {
                grid-template-columns: 1fr !important;
            }
        }
        .embed-box-item {
            position: absolute;
            border: 2px solid #22c55e;
            background: rgba(15, 23, 42, 0.08);
            border-radius: 6px;
            box-sizing: border-box;
            cursor: move;
            overflow: visible;
            box-shadow: 0 4px 14px rgba(0,0,0,0.2);
        }
        .embed-box-item.selected {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.35);
            z-index: 25;
        }
        .embed-box-toolbar {
            position: absolute;
            top: -32px;
            left: 0;
            display: none;
            align-items: center;
            gap: 4px;
            background: #0f172a;
            border: 1px solid rgba(255,255,255,0.18);
            border-radius: 6px;
            padding: 3px 6px;
            z-index: 30;
            white-space: nowrap;
        }
        .embed-box-item.selected .embed-box-toolbar {
            display: inline-flex;
        }
        .embed-box-toolbar button {
            background: transparent;
            border: none;
            color: #e2e8f0;
            font-size: 11px;
            font-weight: 600;
            padding: 2px 6px;
            border-radius: 4px;
            cursor: pointer;
        }
        .embed-box-toolbar button:hover {
            background: rgba(255,255,255,0.12);
        }
        .embed-box-resize-handle {
            position: absolute;
            right: -7px;
            bottom: -7px;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: #ffffff;
            border: 2px solid #3b82f6;
            cursor: nwse-resize;
            z-index: 30;
        }
        .embed-box-preview-shield {
            position: absolute;
            inset: 0;
            z-index: 15;
            background: transparent;
        }
    </style>

    <script>
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

        const MODUL_ID = @json($e_modul->id);
        const PDF_URL = @json($e_modul->pdf_url);
        const CACHE_MANIFEST = @json($cacheManifest);
        const HAS_COMPLETE_CACHE = Boolean(CACHE_MANIFEST && CACHE_MANIFEST.is_complete);
        const CACHE_BASE_URL = @json(asset("storage/emoduls/cache/{$e_modul->id}"));
        const CSRF_TOKEN = @json(csrf_token());

        const STORE_EMBED_URL = @json(route('admin.e-modul.embeds.store', $e_modul->id));
        const UPDATE_EMBED_URL_TEMPLATE = @json(route('admin.e-modul.embeds.update', ['e_modul' => $e_modul->id, 'embed' => '__EMBED_ID__']));
        const DESTROY_EMBED_URL_TEMPLATE = @json(route('admin.e-modul.embeds.destroy', ['e_modul' => $e_modul->id, 'embed' => '__EMBED_ID__']));

        let embeds = @json($e_modul->embeds);
        let currentPage = 1;
        let totalPages = Math.max(1, @json((int) $e_modul->total_pages) || (CACHE_MANIFEST?.total_pages || 1));
        let pdfDoc = null;
        let selectedEmbedId = null;

        function setEditorStatus(msg, isError = false) {
            const el = document.getElementById('editorStatusToast');
            if (!el) return;
            el.textContent = msg;
            el.style.color = isError ? 'var(--rose)' : 'var(--text-muted)';
        }

        function normalizeEmbedSrc(rawInput) {
            const val = (rawInput || '').trim();
            if (!val) return '';

            // If HTML iframe snippet, extract src attribute
            const srcMatch = val.match(/<iframe[^>]+src=["']([^"']+)["']/i);
            let url = srcMatch ? srcMatch[1] : val;

            // Convert standard YouTube watch / youtu.be URLs into embed URLs
            const ytWatch = url.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/)([A-Za-z0-9_-]{6,})/i);
            if (ytWatch && ytWatch[1]) {
                url = `https://www.youtube.com/embed/${ytWatch[1]}`;
            }

            return url;
        }

        async function loadEditorPagePreview(pageNum) {
            const imgEl = document.getElementById('pagePreviewImg');
            const canvasEl = document.getElementById('pagePreviewCanvas');
            const loadingEl = document.getElementById('pagePreviewLoading');
            const stageEl = document.getElementById('pageStageWrapper');

            loadingEl.style.display = 'flex';
            loadingEl.textContent = `Memuat halaman ${pageNum}...`;

            if (HAS_COMPLETE_CACHE) {
                if (CACHE_MANIFEST?.page_width && CACHE_MANIFEST?.page_height) {
                    stageEl.style.aspectRatio = `${CACHE_MANIFEST.page_width} / ${CACHE_MANIFEST.page_height}`;
                }
                canvasEl.style.display = 'none';
                imgEl.onload = () => {
                    imgEl.style.display = 'block';
                    loadingEl.style.display = 'none';
                };
                imgEl.onerror = () => {
                    loadingEl.textContent = 'Gagal memuat gambar cache halaman.';
                };
                imgEl.src = `${CACHE_BASE_URL}/page_${pageNum}.webp`;
                return;
            }

            // Fallback: render from PDF.js
            if (!PDF_URL) {
                loadingEl.textContent = 'File PDF belum tersedia.';
                return;
            }

            try {
                if (!pdfDoc) {
                    const res = await fetch(PDF_URL);
                    const buffer = await res.arrayBuffer();
                    pdfDoc = await pdfjsLib.getDocument({ data: buffer }).promise;
                    totalPages = pdfDoc.numPages;
                    document.getElementById('editorTotalPagesLabel').textContent = `/ ${totalPages}`;
                    document.getElementById('editorPageInput').max = totalPages;
                }

                const page = await pdfDoc.getPage(pageNum);
                const viewport = page.getViewport({ scale: 1.5 });
                stageEl.style.aspectRatio = `${viewport.width} / ${viewport.height}`;
                canvasEl.width = viewport.width;
                canvasEl.height = viewport.height;
                await page.render({ canvasContext: canvasEl.getContext('2d'), viewport }).promise;

                imgEl.style.display = 'none';
                canvasEl.style.display = 'block';
                loadingEl.style.display = 'none';
            } catch (err) {
                loadingEl.textContent = 'Gagal merender halaman PDF: ' + err.message;
            }
        }

        function goToEditorPage(pageNum) {
            let target = parseInt(pageNum, 10);
            if (isNaN(target) || target < 1) target = 1;
            if (target > totalPages) target = totalPages;
            currentPage = target;
            document.getElementById('editorPageInput').value = currentPage;
            selectedEmbedId = null;
            loadEditorPagePreview(currentPage);
            renderEmbedOverlayBoxes();
            renderEmbedListSidebar();
        }

        function changeEditorPage(delta) {
            goToEditorPage(currentPage + delta);
        }

        function renderEmbedOverlayBoxes() {
            const layer = document.getElementById('embedOverlayLayer');
            layer.innerHTML = '';

            const pageEmbeds = embeds.filter(e => Number(e.page_number) === Number(currentPage));

            pageEmbeds.forEach(embed => {
                const box = document.createElement('div');
                box.className = 'embed-box-item' + (Number(selectedEmbedId) === Number(embed.id) ? ' selected' : '');
                box.style.left = `${embed.pos_x}%`;
                box.style.top = `${embed.pos_y}%`;
                box.style.width = `${embed.width}%`;
                box.style.height = `${embed.height}%`;
                box.dataset.id = embed.id;

                const src = normalizeEmbedSrc(embed.embed_code);

                box.innerHTML = `
                    <div class="embed-box-toolbar">
                        <button type="button" onclick="event.stopPropagation(); openEmbedModal(${embed.id})">✏️ Edit</button>
                        <button type="button" onclick="event.stopPropagation(); deleteEmbed(${embed.id})" style="color:#fda4af;">🗑 Hapus</button>
                    </div>
                    <iframe src="${escapeAttr(src)}" style="width:100%; height:100%; border:none; border-radius:4px; background:#fff; pointer-events:none;" loading="lazy" allowfullscreen></iframe>
                    <div class="embed-box-preview-shield" title="${escapeAttr(embed.title || src)}"></div>
                    <div class="embed-box-resize-handle" title="Tarik untuk ubah ukuran"></div>
                `;

                setupDragAndResize(box, embed);
                layer.appendChild(box);
            });
        }

        function setupDragAndResize(box, embed) {
            const layer = document.getElementById('embedOverlayLayer');
            const resizeHandle = box.querySelector('.embed-box-resize-handle');

            box.addEventListener('pointerdown', (e) => {
                if (e.target.closest('.embed-box-toolbar')) return;
                e.stopPropagation();
                selectedEmbedId = embed.id;
                document.querySelectorAll('.embed-box-item').forEach(el => el.classList.remove('selected'));
                box.classList.add('selected');
                renderEmbedListSidebar();

                const isResize = e.target === resizeHandle;
                const layerRect = layer.getBoundingClientRect();
                const startX = e.clientX;
                const startY = e.clientY;
                const origX = Number(embed.pos_x);
                const origY = Number(embed.pos_y);
                const origW = Number(embed.width);
                const origH = Number(embed.height);

                function onMove(ev) {
                    const dxPct = ((ev.clientX - startX) / layerRect.width) * 100;
                    const dyPct = ((ev.clientY - startY) / layerRect.height) * 100;

                    if (isResize) {
                        embed.width = Math.max(10, Math.min(100 - origX, +(origW + dxPct).toFixed(2)));
                        embed.height = Math.max(8, Math.min(100 - origY, +(origH + dyPct).toFixed(2)));
                        box.style.width = `${embed.width}%`;
                        box.style.height = `${embed.height}%`;
                    } else {
                        embed.pos_x = Math.max(0, Math.min(100 - origW, +(origX + dxPct).toFixed(2)));
                        embed.pos_y = Math.max(0, Math.min(100 - origH, +(origY + dyPct).toFixed(2)));
                        box.style.left = `${embed.pos_x}%`;
                        box.style.top = `${embed.pos_y}%`;
                    }
                }

                async function onUp() {
                    window.removeEventListener('pointermove', onMove);
                    window.removeEventListener('pointerup', onUp);
                    if (origX !== embed.pos_x || origY !== embed.pos_y || origW !== embed.width || origH !== embed.height) {
                        await persistEmbedGeometry(embed);
                    }
                }

                window.addEventListener('pointermove', onMove);
                window.addEventListener('pointerup', onUp);
            });
        }

        async function persistEmbedGeometry(embed) {
            setEditorStatus('Menyimpan posisi & ukuran embed...');
            try {
                const url = UPDATE_EMBED_URL_TEMPLATE.replace('__EMBED_ID__', embed.id);
                const res = await fetch(url, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                    },
                    body: JSON.stringify({
                        pos_x: embed.pos_x,
                        pos_y: embed.pos_y,
                        width: embed.width,
                        height: embed.height,
                    })
                });
                const data = await res.json();
                if (data.success) {
                    setEditorStatus('Posisi & ukuran embed tersimpan otomatis.');
                } else {
                    setEditorStatus('Gagal menyimpan posisi embed.', true);
                }
            } catch (err) {
                setEditorStatus('Error jaringan saat menyimpan posisi: ' + err.message, true);
            }
        }

        function renderEmbedListSidebar() {
            const container = document.getElementById('embedListContainer');
            const badge = document.getElementById('embedCountBadge');
            badge.textContent = embeds.length;

            if (!embeds.length) {
                container.innerHTML = `
                    <div style="padding:20px 12px; text-align:center; color:var(--text-muted); font-size:12.5px;">
                        Belum ada Web / Embed Area.<br>Klik <strong>+ Tambah Web / Embed</strong> untuk menyisipkan ke halaman aktif.
                    </div>
                `;
                return;
            }

            container.innerHTML = '';
            const sorted = [...embeds].sort((a, b) => (a.page_number - b.page_number) || (a.id - b.id));
            sorted.forEach(embed => {
                const isActive = Number(embed.id) === Number(selectedEmbedId);
                const item = document.createElement('div');
                item.style.cssText = `padding:10px 12px; border-radius:8px; border:1px solid ${isActive ? '#3b82f6' : 'var(--border)'}; background:${isActive ? 'rgba(59,130,246,0.08)' : 'var(--bg-surface)'}; cursor:pointer; display:flex; justify-content:space-between; align-items:center; gap:8px;`;
                item.onclick = () => {
                    if (Number(currentPage) !== Number(embed.page_number)) {
                        goToEditorPage(embed.page_number);
                    }
                    selectedEmbedId = embed.id;
                    renderEmbedOverlayBoxes();
                    renderEmbedListSidebar();
                };

                const label = embed.title || normalizeEmbedSrc(embed.embed_code);
                item.innerHTML = `
                    <div style="min-width:0; flex:1;">
                        <div style="display:flex; align-items:center; gap:6px; margin-bottom:2px;">
                            <span style="font-size:10.5px; font-weight:700; padding:1px 6px; border-radius:4px; background:var(--accent-soft); color:var(--accent);">Hal ${embed.page_number}</span>
                            <span style="font-size:12.5px; font-weight:600; color:var(--text-primary); overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">${escapeHtml(label)}</span>
                        </div>
                        <div style="font-size:11px; color:var(--text-muted); overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                            ${escapeHtml(normalizeEmbedSrc(embed.embed_code))}
                        </div>
                    </div>
                    <div style="display:flex; gap:4px; flex-shrink:0;">
                        <button type="button" onclick="event.stopPropagation(); openEmbedModal(${embed.id})" class="topbar-btn" style="padding:4px 7px; font-size:11px; cursor:pointer;" title="Edit">✏️</button>
                        <button type="button" onclick="event.stopPropagation(); deleteEmbed(${embed.id})" class="topbar-btn" style="padding:4px 7px; font-size:11px; color:var(--rose); cursor:pointer;" title="Hapus">🗑</button>
                    </div>
                `;
                container.appendChild(item);
            });
        }

        function openEmbedModal(embedId = null) {
            const modal = document.getElementById('embedModal');
            const idInput = document.getElementById('embedEditingId');
            const titleInput = document.getElementById('embedTitleInput');
            const codeInput = document.getElementById('embedCodeInput');
            const modalTitle = document.getElementById('embedModalTitle');
            const pageLabel = document.getElementById('embedModalPageNum');

            if (embedId) {
                const existing = embeds.find(e => Number(e.id) === Number(embedId));
                if (!existing) return;
                idInput.value = existing.id;
                titleInput.value = existing.title || '';
                codeInput.value = existing.embed_code || '';
                modalTitle.textContent = 'Edit Web area';
                pageLabel.textContent = existing.page_number;
            } else {
                idInput.value = '';
                titleInput.value = '';
                codeInput.value = '';
                modalTitle.textContent = 'Web area';
                pageLabel.textContent = currentPage;
            }

            modal.style.display = 'flex';
            setTimeout(() => codeInput.focus(), 60);
        }

        function closeEmbedModal() {
            document.getElementById('embedModal').style.display = 'none';
        }

        async function handleSaveEmbedModal(e) {
            e.preventDefault();
            const editingId = document.getElementById('embedEditingId').value;
            const title = document.getElementById('embedTitleInput').value.trim();
            const embedCode = document.getElementById('embedCodeInput').value.trim();
            const applyBtn = document.getElementById('embedApplyBtn');

            if (!embedCode) return;

            applyBtn.disabled = true;
            applyBtn.textContent = 'Menyimpan...';

            try {
                if (editingId) {
                    const url = UPDATE_EMBED_URL_TEMPLATE.replace('__EMBED_ID__', editingId);
                    const res = await fetch(url, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': CSRF_TOKEN,
                        },
                        body: JSON.stringify({ title, embed_code: embedCode })
                    });
                    const data = await res.json();
                    if (data.success && data.embed) {
                        const idx = embeds.findIndex(item => Number(item.id) === Number(editingId));
                        if (idx !== -1) embeds[idx] = data.embed;
                        selectedEmbedId = data.embed.id;
                        setEditorStatus('Web / Embed area berhasil diperbarui.');
                    }
                } else {
                    const res = await fetch(STORE_EMBED_URL, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': CSRF_TOKEN,
                        },
                        body: JSON.stringify({
                            page_number: currentPage,
                            title: title || null,
                            embed_code: embedCode,
                            pos_x: 10,
                            pos_y: 55,
                            width: 80,
                            height: 32,
                        })
                    });
                    const data = await res.json();
                    if (data.success && data.embed) {
                        embeds.push(data.embed);
                        selectedEmbedId = data.embed.id;
                        setEditorStatus('Web / Embed area berhasil ditambahkan ke halaman ' + currentPage + '.');
                    }
                }

                closeEmbedModal();
                renderEmbedOverlayBoxes();
                renderEmbedListSidebar();
            } catch (err) {
                setEditorStatus('Gagal menyimpan embed: ' + err.message, true);
            } finally {
                applyBtn.disabled = false;
                applyBtn.textContent = 'Apply';
            }
        }

        let pendingDeleteEmbedId = null;

        function deleteEmbed(embedId) {
            const target = embeds.find(e => Number(e.id) === Number(embedId));
            pendingDeleteEmbedId = embedId;

            const labelEl = document.getElementById('deleteEmbedTargetLabel');
            if (labelEl) {
                const displayLabel = target ? (target.title || normalizeEmbedSrc(target.embed_code)) : '';
                labelEl.textContent = displayLabel
                    ? `Embed "${displayLabel}" (Hal ${target.page_number}) akan dihapus permanen dari modul ini.`
                    : 'Area embed yang dipilih akan dihapus permanen dari modul ini.';
            }

            const modal = document.getElementById('deleteEmbedConfirmModal');
            if (modal) modal.style.display = 'flex';
        }

        function closeDeleteEmbedModal() {
            pendingDeleteEmbedId = null;
            const modal = document.getElementById('deleteEmbedConfirmModal');
            if (modal) modal.style.display = 'none';
        }

        async function confirmDeleteEmbedAction() {
            if (!pendingDeleteEmbedId) return;
            const embedId = pendingDeleteEmbedId;
            const btn = document.getElementById('confirmDeleteEmbedBtn');
            btn.disabled = true;
            btn.textContent = 'Menghapus...';

            try {
                const url = DESTROY_EMBED_URL_TEMPLATE.replace('__EMBED_ID__', embedId);
                const res = await fetch(url, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                    }
                });
                const data = await res.json();
                if (data.success) {
                    embeds = embeds.filter(e => Number(e.id) !== Number(embedId));
                    if (Number(selectedEmbedId) === Number(embedId)) selectedEmbedId = null;
                    renderEmbedOverlayBoxes();
                    renderEmbedListSidebar();
                    setEditorStatus('Web / Embed area dihapus.');
                    closeDeleteEmbedModal();
                } else {
                    setEditorStatus('Gagal menghapus embed.', true);
                    closeDeleteEmbedModal();
                }
            } catch (err) {
                setEditorStatus('Gagal menghapus embed: ' + err.message, true);
                closeDeleteEmbedModal();
            } finally {
                btn.disabled = false;
                btn.textContent = 'Ya, Hapus';
            }
        }

        function escapeHtml(str) {
            return String(str || '').replace(/[&<>"']/g, s => ({ '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#39;' }[s]));
        }

        function escapeAttr(str) {
            return escapeHtml(str);
        }

        document.addEventListener('DOMContentLoaded', () => {
            document.getElementById('editorTotalPagesLabel').textContent = `/ ${totalPages}`;
            document.getElementById('editorPageInput').max = totalPages;
            goToEditorPage(1);
        });
    </script>
</x-admin-layout>
