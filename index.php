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
    <button class="settings-button" id="open-settings" type="button" aria-label="カウントダウンの期限を設定">
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M12 8.5a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7Z"></path>
            <path d="m19.4 15 .1.1a1.8 1.8 0 0 1-2.5 2.5l-.1-.1a1.8 1.8 0 0 0-3 .9v.2a1.8 1.8 0 0 1-3.6 0v-.2a1.8 1.8 0 0 0-3-.9l-.1.1a1.8 1.8 0 0 1-2.5-2.5l.1-.1a1.8 1.8 0 0 0-.9-3h-.2a1.8 1.8 0 0 1 0-3.6h.2a1.8 1.8 0 0 0 .9-3l-.1-.1a1.8 1.8 0 0 1 2.5-2.5l.1.1a1.8 1.8 0 0 0 3-.9v-.2a1.8 1.8 0 0 1 3.6 0v.2a1.8 1.8 0 0 0 3 .9l.1-.1a1.8 1.8 0 0 1 2.5 2.5l-.1.1a1.8 1.8 0 0 0 .9 3h.2a1.8 1.8 0 0 1 0 3.6h-.2a1.8 1.8 0 0 0-.9 3Z"></path>
        </svg>
    </button>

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

    <dialog class="settings-dialog" id="settings-dialog" aria-labelledby="settings-title">
        <form id="deadline-form">
            <h2 id="settings-title">期限を設定</h2>
            <label for="deadline-input">カウントダウンの期限</label>
            <input id="deadline-input" name="deadline" type="datetime-local" required>
            <p class="settings-error" id="settings-error" role="alert" hidden></p>
            <div class="settings-actions">
                <button class="settings-cancel" id="close-settings" type="button">キャンセル</button>
                <button class="settings-save" type="submit">設定する</button>
            </div>
        </form>
    </dialog>

    <script src="countdown.js" defer></script>
</body>
</html>