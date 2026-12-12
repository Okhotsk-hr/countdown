<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#111827">
    <title>朝6時までのカウントダウン</title>
    <style>
        :root {
            color-scheme: dark;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", "Noto Sans JP", sans-serif;
            font-synthesis: none;
            text-rendering: optimizeLegibility;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            overflow: hidden;
            color: #f8fafc;
            background:
                radial-gradient(ellipse at 50% 110%, rgba(251, 146, 60, .22), transparent 48%),
                radial-gradient(ellipse at 85% 10%, rgba(99, 102, 241, .16), transparent 38%),
                linear-gradient(160deg, #111827 0%, #172033 55%, #20283a 100%);
        }

        body::before,
        body::after {
            position: fixed;
            content: "";
            width: 1px;
            height: 1px;
            border-radius: 50%;
            background: #fff;
            box-shadow:
                7vw 15vh 1px rgba(255,255,255,.55),
                18vw 72vh 2px rgba(255,255,255,.35),
                28vw 28vh 1px rgba(255,255,255,.6),
                42vw 12vh 2px rgba(255,255,255,.35),
                59vw 81vh 1px rgba(255,255,255,.5),
                72vw 23vh 2px rgba(255,255,255,.45),
                88vw 64vh 1px rgba(255,255,255,.55),
                94vw 12vh 1px rgba(255,255,255,.4);
            pointer-events: none;
        }

        body::after {
            transform: translate(4vw, 8vh) scale(.7);
            opacity: .6;
        }

        main {
            width: min(100% - 40px, 760px);
            padding: 64px 32px;
            text-align: center;
            animation: arrive .9s ease-out both;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin: 0 0 22px;
            color: #cbd5e1;
            font-size: .82rem;
            letter-spacing: .16em;
        }

        .eyebrow::before {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #fbbf24;
            box-shadow: 0 0 14px rgba(251, 191, 36, .8);
            content: "";
        }

        h1 {
            margin: 0;
            font-size: clamp(2rem, 6vw, 3.6rem);
            font-weight: 600;
            letter-spacing: .04em;
        }

        .subtitle {
            margin: 16px 0 46px;
            color: #aab6c9;
            font-size: clamp(.9rem, 2.5vw, 1.05rem);
        }

        .countdown {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: clamp(8px, 3vw, 24px);
            max-width: 650px;
            margin: 0 auto;
        }

        .unit {
            padding: 20px 8px 17px;
            border: 1px solid rgba(255, 255, 255, .09);
            border-radius: 18px;
            background: rgba(255, 255, 255, .045);
            box-shadow: 0 16px 48px rgba(0, 0, 0, .12);
            backdrop-filter: blur(8px);
        }

        .number {
            display: block;
            font-variant-numeric: tabular-nums;
            font-size: clamp(2.4rem, 9vw, 5rem);
            font-weight: 300;
            line-height: 1.05;
            letter-spacing: -.06em;
        }

        .label {
            display: block;
            margin-top: 10px;
            color: #aab6c9;
            font-size: .78rem;
            letter-spacing: .12em;
        }

        .target {
            margin: 32px 0 0;
            color: #cbd5e1;
            font-size: .92rem;
        }

        .target time {
            color: #fbbf24;
            font-variant-numeric: tabular-nums;
        }

        .sunrise {
            position: relative;
            width: min(210px, 45vw);
            height: 105px;
            margin: 42px auto 0;
            overflow: hidden;
        }

        .sun {
            position: absolute;
            bottom: -60px;
            left: 50%;
            width: 112px;
            height: 112px;
            border-radius: 50%;
            background: linear-gradient(145deg, #fde68a, #fb923c 75%);
            box-shadow: 0 0 55px rgba(251, 146, 60, .26);
            transform: translateX(-50%);
            animation: rise 4s ease-in-out infinite alternate;
        }

        .horizon {
            position: absolute;
            right: 0;
            bottom: 0;
            left: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(251, 191, 36, .7), transparent);
        }

        .finished {
            display: none;
            margin: 26px 0 0;
            color: #fde68a;
            font-size: 1.15rem;
            letter-spacing: .08em;
        }

        @keyframes arrive {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes rise {
            from { transform: translate(-50%, 10px); }
            to { transform: translate(-50%, -10px); }
        }

        @media (max-width: 480px) {
            main {
                width: min(100% - 28px, 760px);
                padding: 48px 0;
            }

            .subtitle {
                margin-bottom: 34px;
            }

            .unit {
                padding: 16px 4px 14px;
                border-radius: 14px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>
<body>
    <main>
        <p class="eyebrow">YOUR MORNING COUNTDOWN</p>
        <h1>朝6時まで、あと</h1>
        <p class="subtitle">新しい朝がやってくるまでのカウントダウン</p>

        <section class="countdown" aria-label="朝6時までの残り時間">
            <div class="unit">
                <span class="number" id="hours">00</span>
                <span class="label">時間</span>
            </div>
            <div class="unit">
                <span class="number" id="minutes">00</span>
                <span class="label">分</span>
            </div>
            <div class="unit">
                <span class="number" id="seconds">00</span>
                <span class="label">秒</span>
            </div>
            <div class="unit">
                <span class="number" id="milliseconds">0</span>
                <span class="label">コンマ秒</span>
            </div>
        </section>

        <p class="target">目標時刻 <time id="target-time">--月--日 06:00</time></p>
        <p class="finished" id="finished" role="status">朝6時です。今日も素敵な一日を！</p>
        <div class="sunrise" aria-hidden="true">
            <div class="sun"></div>
            <div class="horizon"></div>
        </div>
    </main>

    <script>
        (() => {
            const hours = document.getElementById("hours");
            const minutes = document.getElementById("minutes");
            const seconds = document.getElementById("seconds");
            const milliseconds = document.getElementById("milliseconds");
            const targetTime = document.getElementById("target-time");
            const finished = document.getElementById("finished");
            let target = getNextSix();
            let hasFinished = false;

            function getNextSix() {
                const next = new Date();
                next.setHours(6, 0, 0, 0);
                if (next.getTime() <= Date.now()) {
                    next.setDate(next.getDate() + 1);
                }
                return next;
            }

            function render() {
                if (hasFinished && Date.now() >= target.getTime() + 60000) {
                    target = getNextSix();
                    targetTime.textContent = formatTarget(target);
                    finished.style.display = "none";
                    hasFinished = false;
                }

                const remaining = target.getTime() - Date.now();
                if (remaining <= 0) {
                    hours.textContent = "00";
                    minutes.textContent = "00";
                    seconds.textContent = "00";
                    milliseconds.textContent = "0";
                    finished.style.display = "block";
                    hasFinished = true;
                    return;
                }

                const totalSeconds = Math.floor(remaining / 1000);
                hours.textContent = String(Math.floor(totalSeconds / 3600)).padStart(2, "0");
                minutes.textContent = String(Math.floor((totalSeconds % 3600) / 60)).padStart(2, "0");
                seconds.textContent = String(totalSeconds % 60).padStart(2, "0");
                milliseconds.textContent = String(Math.floor((remaining % 1000) / 100));
            }

            function formatTarget(date) {
                return `${date.getMonth() + 1}月${date.getDate()}日 06:00`;
            }

            targetTime.textContent = formatTarget(target);
            render();
            window.setInterval(render, 100);
        })();
    </script>
</body>
</html>