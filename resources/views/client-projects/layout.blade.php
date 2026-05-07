<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? 'Client Project Tracker' }}</title>
        <style>
            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                background: #f7f5ef;
                color: #1f2933;
                font-family: Arial, Helvetica, sans-serif;
            }

            a {
                color: inherit;
            }

            .shell {
                width: min(1120px, calc(100% - 32px));
                margin: 0 auto;
                padding: 32px 0 56px;
            }

            .topbar {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 16px;
                margin-bottom: 28px;
            }

            .brand {
                text-decoration: none;
                font-size: 20px;
                font-weight: 700;
            }

            .nav {
                display: flex;
                gap: 10px;
                flex-wrap: wrap;
            }

            .button,
            .link-button {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                min-height: 40px;
                border: 1px solid #1f2933;
                border-radius: 6px;
                background: #1f2933;
                color: #ffffff;
                padding: 9px 14px;
                text-decoration: none;
                font: inherit;
                cursor: pointer;
            }

            .button.secondary,
            .link-button.secondary {
                background: transparent;
                color: #1f2933;
            }

            .button.danger {
                border-color: #b42318;
                background: #b42318;
            }

            .hero {
                display: grid;
                grid-template-columns: minmax(0, 1.2fr) minmax(260px, 0.8fr);
                gap: 24px;
                align-items: end;
                margin-bottom: 28px;
            }

            h1 {
                margin: 0;
                font-size: clamp(32px, 5vw, 56px);
                line-height: 1.02;
                letter-spacing: 0;
            }

            .lead {
                margin: 14px 0 0;
                max-width: 720px;
                color: #52616b;
                font-size: 17px;
                line-height: 1.7;
            }

            .stats {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .stat,
            .panel,
            .project-card {
                border: 1px solid #d8d2c2;
                border-radius: 8px;
                background: #ffffff;
            }

            .stat {
                padding: 16px;
            }

            .stat strong {
                display: block;
                font-size: 28px;
            }

            .stat span {
                color: #60717b;
                font-size: 13px;
            }

            .notice {
                margin-bottom: 18px;
                border: 1px solid #9ad0b3;
                border-radius: 6px;
                background: #eefaf3;
                padding: 12px 14px;
                color: #17633a;
            }

            .grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 16px;
            }

            .project-card {
                padding: 18px;
            }

            .project-card header,
            .detail-head {
                display: flex;
                justify-content: space-between;
                gap: 16px;
                align-items: flex-start;
            }

            h2,
            h3 {
                margin: 0;
            }

            .meta {
                margin: 8px 0 0;
                color: #60717b;
                font-size: 14px;
            }

            .summary {
                margin: 16px 0;
                color: #38464f;
                line-height: 1.65;
            }

            .badge-row {
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
                margin-top: 12px;
            }

            .badge {
                border: 1px solid #d8d2c2;
                border-radius: 999px;
                background: #f7f5ef;
                padding: 5px 10px;
                font-size: 13px;
            }

            .progress {
                overflow: hidden;
                height: 10px;
                border-radius: 999px;
                background: #e6e0d3;
            }

            .progress span {
                display: block;
                height: 100%;
                background: #2f6f73;
            }

            .actions {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                margin-top: 16px;
            }

            .panel {
                padding: 22px;
            }

            .form-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 16px;
            }

            label {
                display: grid;
                gap: 7px;
                color: #33434d;
                font-weight: 700;
            }

            input,
            select,
            textarea {
                width: 100%;
                border: 1px solid #cfc8b7;
                border-radius: 6px;
                background: #ffffff;
                color: #1f2933;
                padding: 11px 12px;
                font: inherit;
            }

            textarea {
                min-height: 150px;
                resize: vertical;
            }

            .full {
                grid-column: 1 / -1;
            }

            .error {
                color: #b42318;
                font-size: 13px;
                font-weight: 400;
            }

            .empty {
                border: 1px dashed #bdb5a5;
                border-radius: 8px;
                padding: 32px;
                text-align: center;
            }

            .pagination {
                margin-top: 20px;
            }

            @media (max-width: 760px) {
                .topbar,
                .hero,
                .detail-head {
                    display: block;
                }

                .nav,
                .actions {
                    margin-top: 14px;
                }

                .stats,
                .grid,
                .form-grid {
                    grid-template-columns: 1fr;
                }
            }
        </style>
    </head>
    <body>
        <div class="shell">
            <nav class="topbar">
                <a class="brand" href="{{ route('client-projects.index') }}">Client Project Tracker</a>
                <div class="nav">
                    <a class="link-button secondary" href="{{ route('home') }}">Learning notes</a>
                    <a class="link-button" href="{{ route('client-projects.create') }}">New project</a>
                </div>
            </nav>

            @if (session('status'))
                <div class="notice">{{ session('status') }}</div>
            @endif

            @yield('content')
        </div>
    </body>
</html>
