(() => {
    const hours = document.getElementById("hours");
    const minutes = document.getElementById("minutes");
    const seconds = document.getElementById("seconds");
    const milliseconds = document.getElementById("milliseconds");
    const currentTime = document.getElementById("current-time");
    const targetTime = document.getElementById("target-time");
    const headingTargetTime = document.getElementById("heading-target-time");
    const targetError = document.getElementById("target-error");
    const settingsButton = document.getElementById("open-settings");
    const settingsDialog = document.getElementById("settings-dialog");
    const closeSettingsButton = document.getElementById("close-settings");
    const deadlineForm = document.getElementById("deadline-form");
    const deadlineInput = document.getElementById("deadline-input");
    const settingsError = document.getElementById("settings-error");
    const finished = document.getElementById("finished");
    const params = new URLSearchParams(window.location.search);
    const requestedDate = params.get("date");
    const requestedTime = params.get("time");
    const hasRequestedTarget = requestedDate !== null || requestedTime !== null;
    const parsedTarget = parseTarget(requestedDate, requestedTime);
    let target = parsedTarget || getNextSix();
    let hasCustomTarget = hasRequestedTarget && parsedTarget !== null;
    let hasFinished = false;

    function parseTarget(dateValue, timeValue) {
        if (!dateValue || !timeValue) {
            return null;
        }

        const dateMatch = /^(\d{4})-(\d{2})-(\d{2})$/.exec(dateValue);
        const timeMatch = /^(\d{1,2})-(\d{2})$/.exec(timeValue);
        if (!dateMatch || !timeMatch) {
            return null;
        }

        const [, year, month, day] = dateMatch.map(Number);
        const [, hour, minute] = timeMatch.map(Number);
        const date = new Date(year, month - 1, day, hour, minute);
        if (
            date.getFullYear() !== year ||
            date.getMonth() !== month - 1 ||
            date.getDate() !== day ||
            date.getHours() !== hour ||
            date.getMinutes() !== minute
        ) {
            return null;
        }
        return date;
    }

    function getNextSix() {
        const next = new Date();
        next.setHours(6, 0, 0, 0);
        if (next.getTime() <= Date.now()) {
            next.setDate(next.getDate() + 1);
        }
        return next;
    }

    function render() {
        if (!hasCustomTarget && hasFinished && Date.now() >= target.getTime() + 60000) {
            target = getNextSix();
            targetTime.textContent = formatTarget(target);
            headingTargetTime.textContent = formatTarget(target);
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
        const pad = (value) => String(value).padStart(2, "0");
        return `${date.getFullYear()}年${date.getMonth() + 1}月${date.getDate()}日 ${date.getHours()}時${pad(date.getMinutes())}分`;
    }

    function formatInputValue(date) {
        const pad = (value) => String(value).padStart(2, "0");
        return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}T${pad(date.getHours())}:${pad(date.getMinutes())}`;
    }

    function renderCurrentTime() {
        const now = new Date();
        currentTime.dateTime = now.toISOString();
        currentTime.textContent = new Intl.DateTimeFormat("ja-JP", {
            hour: "2-digit",
            minute: "2-digit",
            second: "2-digit",
            hourCycle: "h23",
        }).format(now);
    }

    settingsButton.addEventListener("click", () => {
        deadlineInput.value = formatInputValue(target);
        settingsError.hidden = true;
        settingsDialog.showModal();
    });

    closeSettingsButton.addEventListener("click", () => {
        settingsDialog.close();
    });

    deadlineForm.addEventListener("submit", (event) => {
        event.preventDefault();
        const selectedTarget = new Date(deadlineInput.value);
        if (Number.isNaN(selectedTarget.getTime()) || selectedTarget.getTime() <= Date.now()) {
            settingsError.textContent = "現在より後の日時を選択してください。";
            settingsError.hidden = false;
            return;
        }

        target = selectedTarget;
        hasCustomTarget = true;
        hasFinished = false;
        const formattedTarget = formatTarget(target);
        targetTime.textContent = formattedTarget;
        headingTargetTime.textContent = formattedTarget;
        targetError.hidden = true;
        finished.style.display = "none";
        settingsDialog.close();
        render();
    });

    if (hasRequestedTarget && !hasCustomTarget) {
        targetError.hidden = false;
    }
    const formattedTarget = formatTarget(target);
    targetTime.textContent = formattedTarget;
    headingTargetTime.textContent = formattedTarget;
    renderCurrentTime();
    render();
    window.setInterval(renderCurrentTime, 1000);
    window.setInterval(render, 100);
})();
