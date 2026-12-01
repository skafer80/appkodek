<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Progettazione Web')</title>

    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Optional: Font Awesome per icone -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" integrity="sha512-xXz..." crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- CSS personalizzato -->
    <style>
        body {
            background: #f8f9fa;
        }
        .card {
            border-radius: 12px;
        }
        .table th, .table td {
            vertical-align: middle;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('click.index') }}">
                <i class="fa-solid fa-warehouse"></i> Progettazione Web
            </a>
        </div>
    </nav>

        <style>
        :root {
            --card: #ffffff;
            --line: #d9dee3;
            --text: #1f2933;
            --head: #eef2f6;
            --copy: #174ea6;
            --copy-ok: #1f7a39;
        }
        .pg-wrapper { width: 100%; max-width: none; margin: 24px 0; padding: 0; }
        .pg-card { background: var(--card); border: 1px solid var(--line); border-radius: 12px; box-shadow: 0 10px 30px rgba(15,23,42,.08); overflow: hidden; }
        .pg-card-header { padding: 16px 20px; border-bottom: 1px solid var(--line); display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; }
        .pg-card-header h1 { margin: 0; font-size: 20px; font-weight: 700; }
        .pg-hint { margin: 0; font-size: 13px; color: #52606d; }
        .pg-selects { display: flex; gap: 12px; flex-wrap: wrap; align-items: center; }
        .pg-selects select { padding: 7px 12px; border: 1px solid var(--line); border-radius: 8px; font-size: 14px; color: var(--text); background: #fff; min-width: 220px; }
        .pg-selects select:disabled { opacity: .5; cursor: not-allowed; }
        .pg-toolbar { display: flex; flex-direction: column; gap: 10px; min-width: min(760px, 100%); }
        .pg-controls-row { display: flex; align-items: flex-end; justify-content: space-between; gap: 10px; flex-wrap: wrap; }
        .pg-selects-compact { gap: 10px; }
        .pg-control-block { display: flex; flex-direction: column; gap: 4px; }
        .pg-control-label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: #52606d; margin: 0; }
        .pg-print-wrap { margin-left: auto; }
        .pg-tabs-row { border-bottom: 0; gap: 6px; margin: 0; }
        .pg-tabs-row .nav-link { border-radius: 8px; border: 1px solid #d5dde5; background: #f8fafc; color: #334155; }
        .pg-tabs-row .nav-link:hover:not(:disabled) { background: #eef3f9; }
        .pg-tabs-row .nav-link.active { background: #174ea6; color: #fff; border-color: #174ea6; }
        .pg-tabs-row .nav-link:disabled { opacity: .5; }
        .pg-table-wrap { width: 100%; overflow-x: auto; overflow-y: visible; }
        .pg-table { width: 100%; border-collapse: collapse; min-width: 1180px; }
        .pg-table th, .pg-table td { border: 1px solid #1f2933; padding: 7px 8px; font-size: 12px; text-align: center; vertical-align: middle; }
        .pg-table th { background: var(--head); font-weight: 700; position: sticky; top: 0; z-index: 1; }
        .pg-table tbody tr:nth-child(odd) { background: #ffffff; }
        .pg-table tbody tr:nth-child(even) { background: #f1fcca; }
        .pg-copy-cell { white-space: nowrap; cursor: pointer; transition: background-color .15s ease; }
        .pg-copy-cell:hover { background: rgba(23,78,166,.08); }
        .pg-data-item:has(.pg-copy-btn) { cursor: pointer; transition: background-color .15s ease; }
        .pg-data-item:has(.pg-copy-btn):hover { background: rgba(23,78,166,.08); }
        .pg-cell-copied { background: #d8f3dc !important; }
        .pg-copy-btn { border: 0; background: transparent; color: var(--copy); margin-left: 6px; cursor: pointer; padding: 2px 4px; border-radius: 4px; }
        .pg-copy-btn:hover { background: rgba(23,78,166,.1); }
        .pg-copy-btn.copied { color: var(--copy-ok); }

        @media (max-width: 992px) {
            .pg-toolbar { min-width: 100%; width: 100%; }
            .pg-controls-row { align-items: stretch; }
            .pg-control-block { width: 100%; }
            .pg-selects-compact { width: 100%; }
            .pg-selects-compact select { width: 100%; min-width: 0; }
            .pg-print-wrap { width: 100%; margin-left: 0; }
            .pg-print-wrap .btn { width: 100%; }
        }
    </style>

    <main class="container-fluid px-0">
        @yield('content')
    </main>

    <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        async function pgWriteClipboard(text) {
            if (navigator.clipboard && window.isSecureContext) {
                await navigator.clipboard.writeText(text);
                return;
            }

            const textarea = document.createElement('textarea');
            textarea.value = text;
            textarea.setAttribute('readonly', '');
            textarea.style.position = 'fixed';
            textarea.style.left = '-9999px';
            textarea.style.opacity = '0';
            document.body.appendChild(textarea);
            textarea.select();
            textarea.setSelectionRange(0, textarea.value.length);

            const copied = document.execCommand('copy');
            textarea.remove();

            if (!copied) {
                throw new Error('Copia non supportata dal browser.');
            }
        }

        async function pgCopy(btn, value) {
            const text = (value ?? '').toString();
            const container = btn.closest('.pg-data-item, td');
            try {
                await pgWriteClipboard(text);
                container?.classList.add('pg-cell-copied');
                btn.classList.add('copied');
                const icon = btn.querySelector('i');
                if (icon) {
                    icon.className = 'fa fa-check';
                }
            } catch (error) {
                console.error('Copia non riuscita:', error);
                alert('Copia non riuscita. Il browser non consente l’accesso agli appunti.');
            }
        }

        function pgResetCopied(btn) {
            const scope = btn.closest('.pg-card') || document;

            scope.querySelectorAll('.pg-cell-copied').forEach((container) => {
                container.classList.remove('pg-cell-copied');
            });

            scope.querySelectorAll('.pg-copy-btn.copied').forEach((copyBtn) => {
                copyBtn.classList.remove('copied');
                const icon = copyBtn.querySelector('i');
                if (icon) {
                    icon.className = 'fa fa-copy';
                }
            });
        }

        document.addEventListener('click', (event) => {
            const copyContainer = event.target.closest('.pg-copy-cell, .pg-data-item');

            if (!copyContainer || event.target.closest('.pg-copy-btn')) {
                return;
            }

            copyContainer.querySelector('.pg-copy-btn')?.click();
        });
    </script>
</body>
</html>
