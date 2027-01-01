<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>JKT48 Data API — Dokumentasi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="https://unpkg.com/swagger-ui-dist@5/favicon-32x32.png" sizes="32x32">
    <link rel="stylesheet" href="https://unpkg.com/swagger-ui-dist@5/swagger-ui.css">
    <style>
        :root {
            --jkt-red: #E20514;
            --jkt-text: #020817;
            --jkt-muted: #64748B;
            --jkt-border: #E2E8F0;
            --jkt-bg: #F8FAFC;
        }
        html, body {
            margin: 0; padding: 0;
            background: var(--jkt-bg);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }
        .topbar, .swagger-ui .topbar { display: none !important; } /* hide default Swagger topbar */

        /* --- Editorial header --- */
        .app-header {
            background: #fff;
            border-bottom: 1px solid var(--jkt-border);
            padding: 14px 24px;
            display: flex; align-items: center; gap: 16px;
            flex-wrap: wrap;
        }
        .brand { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .brand .mark {
            width: 38px; height: 38px; flex: none;
            display: flex; align-items: center; justify-content: center;
            background: var(--jkt-red); color: #fff;
            font-weight: 800; font-size: 15px; border-radius: 8px;
        }
        .brand-text { display: flex; flex-direction: column; line-height: 1.15; }
        .brand-title { font-weight: 800; font-size: 17px; color: var(--jkt-text); letter-spacing: -0.01em; }
        .brand-sub { font-size: 12px; color: var(--jkt-muted); }
        .header-links { margin-left: auto; display: flex; align-items: center; gap: 18px; }
        .header-links a {
            color: var(--jkt-muted); text-decoration: none;
            font-size: 13px; font-weight: 600;
        }
        .header-links a:hover { color: var(--jkt-text); text-decoration: underline; }
        .header-links a.spec { color: var(--jkt-red); }

        /* --- Swagger UI harmonized --- */
        #swagger-ui { max-width: 1100px; margin: 0 auto; padding: 8px 16px 56px; }
        .swagger-ui, .swagger-ui .info .title,
        .swagger-ui .opblock-tag, .swagger-ui .opblock .opblock-summary-operation-id,
        .swagger-ui .opblock .opblock-summary-path, .swagger-ui .opblock .opblock-summary-description {
            font-family: inherit;
        }
        .swagger-ui .info { margin: 28px 0 20px; }
        .swagger-ui .info .title { color: var(--jkt-text); font-weight: 800; letter-spacing: -0.01em; }
        .swagger-ui .scheme-container { background: transparent; box-shadow: none; padding: 8px 0 20px; }
        .swagger-ui .opblock-tag { color: var(--jkt-text); border-bottom: 1px solid var(--jkt-border); }
        /* brand accent on action buttons (method colors kept — they are semantic) */
        .swagger-ui .btn.authorize { color: var(--jkt-red); border-color: var(--jkt-red); }
        .swagger-ui .btn.authorize svg { fill: var(--jkt-red); }
        .swagger-ui .btn.execute { background: var(--jkt-red); border-color: var(--jkt-red); }
        .swagger-ui .topbar-wrapper img { display: none; }
        .swagger-ui a.nostyle, .swagger-ui .info a { color: var(--jkt-red); }

        /* Swagger follows the OS theme; keep the editorial header in step */
        @media (prefers-color-scheme: dark) {
            html, body { background: #0F172A; }
            .app-header { background: #1E293B; border-bottom-color: #334155; }
            .brand-title { color: #F1F5F9; }
            .brand-sub, .header-links a { color: #94A3B8; }
            .header-links a:hover { color: #F1F5F9; }
            .header-links a.spec { color: #E83743; }
        }
    </style>
</head>
<body>
    <header class="app-header">
        <a class="brand" href="{{ url('/') }}">
            <span class="mark">48</span>
            <span class="brand-text">
                <span class="brand-title">JKT48 Data API</span>
                <span class="brand-sub">OpenAPI 3.0 · REST · JSON · tanpa autentikasi</span>
            </span>
        </a>
        <nav class="header-links">
            <a href="{{ url('/') }}">&larr; Database</a>
            <a class="spec" href="{{ route('api.docs.spec') }}" target="_blank" rel="noopener">openapi.json</a>
        </nav>
    </header>

    <div id="swagger-ui"></div>

    <script src="https://unpkg.com/swagger-ui-dist@5/swagger-ui-bundle.js" crossorigin></script>
    <script src="https://unpkg.com/swagger-ui-dist@5/swagger-ui-standalone-preset.js" crossorigin></script>
    <script>
        window.addEventListener('load', function () {
            window.ui = SwaggerUIBundle({
                url: {!! json_encode(route('api.docs.spec')) !!},
                dom_id: '#swagger-ui',
                deepLinking: true,
                docExpansion: 'list',
                defaultModelsExpandDepth: 0,
                tryItOutEnabled: true,
                persistAuthorization: true,
                presets: [
                    SwaggerUIBundle.presets.apis,
                    SwaggerUIStandalonePreset
                ],
                plugins: [SwaggerUIBundle.plugins.DownloadUrl],
                layout: 'StandaloneLayout'
            });
        });
    </script>
</body>
</html>
