<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#111827">
    <title>カウントダウンタイマー</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <p class="eyebrow">YOUR COUNTDOWN</p>
        <h1><time id="heading-target-time">目標時刻</time>まで、あと</h1>
        <p class="subtitle">URLのGETパラメーターで目標日時を指定できます</p>
        <p class="query-example">例: <code>?date=2026-12-13&amp;time=6-00</code></p>
        <p class="form-error" id="target-error" role="alert" hidden>日時を読み取れません。dateとtimeの値を確認してください。</p>

        <section class="countdown" aria-label="目標時刻までの残り時間">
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

        <p class="current-time">現在時刻 <time id="current-time">--:--:--</time></p>
        <p class="target">目標時刻 <time id="target-time">----</time></p>
        <p class="finished" id="finished" role="status">設定した時刻になりました。</p>
        <div class="sunrise" aria-hidden="true">
            <div class="sun"></div>
            <div class="horizon"></div>
        </div>
    </main>

    <script src="countdown.js" defer></script>
</body>
</html>