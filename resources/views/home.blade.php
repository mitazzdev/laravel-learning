<!DOCTYPE html>
<html lang="th">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $title }}</title>

        <style>
            body {
                margin: 0;
                background: #09090b;
                color: #f4f4f5;
                font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            }

            main {
                box-sizing: border-box;
                min-height: 100vh;
                max-width: 960px;
                margin: 0 auto;
                padding: 64px 24px;
                display: flex;
                flex-direction: column;
                justify-content: center;
            }

            .eyebrow {
                margin: 0;
                color: #6ee7b7;
                font-size: 14px;
                font-weight: 700;
                text-transform: uppercase;
            }

            h1 {
                margin: 12px 0 0;
                color: #ffffff;
                font-size: clamp(40px, 8vw, 64px);
                line-height: 1;
            }

            .intro {
                max-width: 720px;
                margin: 24px 0 0;
                color: #d4d4d8;
                font-size: 18px;
                line-height: 1.8;
            }

            .topics {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 16px;
                margin-top: 40px;
            }

            article {
                border: 1px solid #27272a;
                border-radius: 8px;
                background: #18181b;
                padding: 20px;
            }

            h2 {
                margin: 0;
                font-size: 16px;
            }

            article p {
                margin: 12px 0 0;
                color: #a1a1aa;
                font-size: 14px;
                line-height: 1.6;
            }

            .cta {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: fit-content;
                margin-top: 32px;
                border: 1px solid #6ee7b7;
                border-radius: 6px;
                color: #09090b;
                background: #6ee7b7;
                padding: 12px 16px;
                text-decoration: none;
                font-weight: 700;
            }

            @media (max-width: 720px) {
                .topics {
                    grid-template-columns: 1fr;
                }
            }
        </style>
    </head>
    <body>
        <main>
            <p class="eyebrow">บทที่ 1</p>

            <h1>{{ $title }}</h1>

            <p class="intro">
                หน้านี้ถูกสร้างด้วย flow แรกของ Laravel: route รับ request, controller เตรียมข้อมูล,
                แล้ว Blade view นำข้อมูลมาแสดงผล
            </p>

            <a class="cta" href="{{ route('client-projects.index') }}">เปิดโปรเจกต์ Client Project Tracker</a>

            <section class="topics">
                @foreach ($topics as $topic)
                    <article>
                        <h2>
                            {{ $loop->iteration }}. {{ Str::before($topic, ':') }}
                        </h2>

                        <p>
                            {{ Str::after($topic, ': ') }}
                        </p>
                    </article>
                @endforeach
            </section>
        </main>
    </body>
</html>
