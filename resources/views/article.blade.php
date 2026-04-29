<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="index, follow">
    <meta name="description" content="{{ $article['description'] }}">
    <link rel="canonical" href="{{ url('/artikel/' . $article['slug']) }}">
    <title>{{ $article['title'] }} - PT LYVA INDONESIA GROUP</title>
    <link rel="icon" type="image/png" href="{{ asset('images/lyva-logo-no-bg.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/lyva-logo-no-bg.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@300;400;500;700&display=swap" rel="stylesheet">
    @php
        $articleUrl = url('/artikel/' . $article['slug']);
        $schema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Organization',
                    '@id' => 'https://ptlyvaindonesia.my.id/#organization',
                    'name' => 'PT LYVA INDONESIA GROUP',
                    'legalName' => 'PT LYVA INDONESIA GROUP',
                    'url' => 'https://ptlyvaindonesia.my.id/',
                    'identifier' => 'AHU-A0849697.AH.01.30.TAHUN 2026',
                    'foundingDate' => '2026-04-28',
                    'email' => 'info@lyvaindonesia.com',
                    'contactPoint' => [
                        '@type' => 'ContactPoint',
                        'email' => 'info@lyvaindonesia.com',
                        'contactType' => 'corporate inquiries',
                        'areaServed' => 'ID',
                        'availableLanguage' => ['id-ID'],
                    ],
                ],
                [
                    '@type' => 'WebPage',
                    '@id' => $articleUrl . '#webpage',
                    'url' => $articleUrl,
                    'name' => $article['title'],
                    'description' => $article['description'],
                    'isPartOf' => ['@id' => 'https://ptlyvaindonesia.my.id/#website'],
                    'about' => ['@id' => 'https://ptlyvaindonesia.my.id/#organization'],
                ],
                [
                    '@type' => 'Article',
                    '@id' => $articleUrl . '#article',
                    'headline' => $article['title'],
                    'description' => $article['description'],
                    'url' => $articleUrl,
                    'datePublished' => '2026-04-29',
                    'dateModified' => '2026-04-29',
                    'inLanguage' => 'id-ID',
                    'author' => ['@id' => 'https://ptlyvaindonesia.my.id/#organization'],
                    'publisher' => ['@id' => 'https://ptlyvaindonesia.my.id/#organization'],
                    'mainEntityOfPage' => ['@id' => $articleUrl . '#webpage'],
                ],
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        [
                            '@type' => 'ListItem',
                            'position' => 1,
                            'name' => 'Beranda',
                            'item' => url('/'),
                        ],
                        [
                            '@type' => 'ListItem',
                            'position' => 2,
                            'name' => 'Artikel',
                            'item' => $articleUrl,
                        ],
                    ],
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">
        {!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>
    @verbatim
    <style>
        :root {
            --gold: #c9a96e;
            --navy: #0b1628;
            --ink: #f5f2ec;
            --muted: rgba(245, 242, 236, 0.62);
            --line: rgba(201, 169, 110, 0.14);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            background:
                radial-gradient(circle at 15% 0%, rgba(201, 169, 110, 0.08), transparent 26rem),
                radial-gradient(circle at 88% 20%, rgba(42, 100, 150, 0.16), transparent 28rem),
                var(--navy);
            color: var(--ink);
            font-family: "DM Sans", sans-serif;
        }

        .wrap {
            width: min(100% - 40px, 900px);
            margin: 0 auto;
            padding: 44px 0 80px;
        }

        .back {
            display: inline-flex;
            margin-bottom: 48px;
            color: var(--gold);
            font-family: "Syne", sans-serif;
            font-size: 12px;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        article {
            border: 1px solid var(--line);
            background: rgba(20, 32, 56, 0.58);
            padding: clamp(28px, 5vw, 56px);
        }

        .kicker {
            margin-bottom: 18px;
            color: var(--gold);
            font-family: "Syne", sans-serif;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 3px;
        }

        h1 {
            font-family: "Syne", sans-serif;
            font-size: clamp(34px, 6vw, 62px);
            line-height: 1.05;
            letter-spacing: -0.04em;
        }

        .lead {
            margin-top: 24px;
            color: var(--muted);
            font-size: 18px;
            line-height: 1.8;
        }

        .content {
            margin-top: 42px;
            display: grid;
            gap: 26px;
        }

        h2 {
            margin-top: 14px;
            color: #fff;
            font-family: "Syne", sans-serif;
            font-size: 24px;
        }

        p, li {
            color: var(--muted);
            font-size: 16px;
            line-height: 1.85;
        }

        ul {
            display: grid;
            gap: 12px;
            padding-left: 20px;
        }

        .footer-note {
            margin-top: 44px;
            padding-top: 24px;
            border-top: 1px solid var(--line);
            color: rgba(201, 169, 110, 0.72);
            font-size: 13px;
            line-height: 1.7;
        }
    </style>
    @endverbatim
</head>
<body>
    <main class="wrap">
        <a href="{{ url('/') }}" class="back">Kembali ke Profil Perusahaan</a>
        <article>
            <div class="kicker">Artikel LYVA Indonesia</div>
            <h1>{{ $article['title'] }}</h1>
            <p class="lead">{{ $article['description'] }}</p>

            <div class="content">
                {!! $article['content'] !!}
            </div>

            <div class="footer-note">
                PT LYVA INDONESIA GROUP · Resmi berdiri 28 April 2026 · AHU-A0849697.AH.01.30.TAHUN 2026
            </div>
        </article>
    </main>
</body>
</html>
