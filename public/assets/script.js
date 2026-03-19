document.addEventListener('DOMContentLoaded', () => {
    // --- Pomodoro Zamanlayıcı Kodları ---
    const timerDisplay = document.getElementById("timer");
    const startBtn = document.getElementById("start-btn");
    const etutBtn = document.getElementById("etut-btn");
    const molaBtn = document.getElementById("mola-btn");
    const focusText = document.querySelector('.focus-text');
    const pomodoroDurationInput = document.getElementById('pomodoro-duration');
    const breakDurationInput = document.getElementById('break-duration');

    let interval;
    let isRunning = false;
    let isStudyMode = true;
    let endTime = null;
    let pausedTimeLeft = null;

    // --- Çalışma Süresi Hesaplama ---
    let totalStudySeconds = 0;

    // Toplam süre kutusu
    const totalTimeBox = document.createElement("div");
    totalTimeBox.id = "total-time-box";
    totalTimeBox.textContent = "Toplam Çalışma: 0 dk";
    document.querySelector(".timer-container").appendChild(totalTimeBox);

    // --- Ses Uyarısı ---
    function playBeep() {
        const ctx = new (window.AudioContext || window.webkitAudioContext)();
        const oscillator = ctx.createOscillator();
        const gainNode = ctx.createGain();
        oscillator.type = "sine";
        oscillator.frequency.value = 600;
        gainNode.gain.value = 0.7;
        oscillator.connect(gainNode);
        gainNode.connect(ctx.destination);
        oscillator.start();
        oscillator.stop(ctx.currentTime + 0.4);
    }

    // Bildirim izni iste
    if ("Notification" in window && Notification.permission !== "granted") {
        Notification.requestPermission();
    }

    function updateTimerDisplay(secondsLeft) {
        const minutes = Math.floor(secondsLeft / 60);
        const seconds = secondsLeft % 60;
        timerDisplay.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
    }

    function getPomodoroDuration() {
        const duration = parseInt(pomodoroDurationInput.value, 10);
        return (isNaN(duration) || duration < 1) ? 25 * 60 : duration * 60;
    }

    function getBreakDuration() {
        const duration = parseInt(breakDurationInput.value, 10);
        return (isNaN(duration) || duration < 1) ? 5 * 60 : duration * 60;
    }

    function saveTimerState() {
        localStorage.setItem('pomodoroTimer', JSON.stringify({
            endTime,
            isRunning,
            isStudyMode,
            pausedTimeLeft,
            totalStudySeconds,
            savedDate: new Date().toDateString()
        }));
    }

    function loadTimerState() {
        const saved = JSON.parse(localStorage.getItem('pomodoroTimer'));
        if (saved) {
            if (saved.savedDate !== new Date().toDateString()) {
                totalStudySeconds = 0;
            } else {
                totalStudySeconds = saved.totalStudySeconds ?? 0;
            }
            endTime = saved.endTime;
            isRunning = saved.isRunning;
            isStudyMode = saved.isStudyMode;
            pausedTimeLeft = saved.pausedTimeLeft ?? null;
            focusText.textContent = isStudyMode ? 'Odaklan!' : 'Nefes Al!';
            updateTotalTimeBox();
            if (isRunning) {
                startTimer(true);
            } else if (pausedTimeLeft !== null) {
                updateTimerDisplay(pausedTimeLeft);
            } else {
                resetTimer();
            }
        } else {
            resetTimer();
        }
    }

    function updateTotalTimeBox() {
        totalTimeBox.textContent = `Toplam Çalışma: ${Math.floor(totalStudySeconds / 60)} dk`;
    }

    function tick() {
        const secondsLeft = Math.max(0, Math.floor((endTime - Date.now()) / 1000));
        updateTimerDisplay(secondsLeft);

        if (secondsLeft <= 0) {
            clearInterval(interval);
            isRunning = false;
            pausedTimeLeft = null;
            startBtn.textContent = "BAŞLAT";
            startBtn.classList.remove('stop');

            if (isStudyMode) {
                totalStudySeconds += getPomodoroDuration();
                updateTotalTimeBox();
            }

            playBeep();

            const nextMode = !isStudyMode;
            const title = isStudyMode ? "Etüt Bitti" : "Mola Bitti";
            const body = isStudyMode ? "Mola başlatmak için tıkla" : "Etüt başlatmak için tıkla";

            // 🔔 Bildirim gönder
            if (Notification.permission === "granted") {
                const notification = new Notification(title, {
                    body: body + " (devam etmek için tıkla)",
                    requireInteraction: true,
                    silent: false
                });

                notification.onclick = () => {
                    window.focus();
                    isStudyMode = nextMode;
                    focusText.textContent = isStudyMode ? 'Odaklan!' : 'Nefes Al!';
                    resetTimer();
                    startTimer();
                    notification.close();
                };
            } else {
                // Bildirim izni yoksa fallback
                if (confirm(`${title}\n${body}`)) {
                    isStudyMode = nextMode;
                    focusText.textContent = isStudyMode ? 'Odaklan!' : 'Nefes Al!';
                    resetTimer();
                    startTimer();
                }
            }

            saveTimerState();
        }
    }

    function startTimer(fromRestore = false) {
        if (!fromRestore && isRunning) return;
        isRunning = true;
        startBtn.textContent = "DURDUR";
        startBtn.classList.add('stop');

        if (!fromRestore) {
            const duration = pausedTimeLeft ?? (isStudyMode ? getPomodoroDuration() : getBreakDuration());
            endTime = Date.now() + duration * 1000;
            pausedTimeLeft = null;
        }

        tick();
        interval = setInterval(tick, 1000);
        saveTimerState();
    }

    function stopTimer() {
        clearInterval(interval);
        isRunning = false;
        pausedTimeLeft = Math.max(0, Math.floor((endTime - Date.now()) / 1000));
        endTime = null;
        startBtn.textContent = "DEVAM ET";
        startBtn.classList.remove('stop');
        saveTimerState();
    }

    function resetTimer() {
        clearInterval(interval);
        isRunning = false;
        pausedTimeLeft = null;
        endTime = null;
        startBtn.textContent = "BAŞLAT";
        startBtn.classList.remove('stop');
        const duration = isStudyMode ? getPomodoroDuration() : getBreakDuration();
        focusText.textContent = isStudyMode ? 'Odaklan!' : 'Nefes Al!';
        updateTimerDisplay(duration);
        saveTimerState();
    }

    startBtn.addEventListener("click", () => {
        if (isRunning) stopTimer();
        else startTimer();
    });

    etutBtn.addEventListener("click", () => {
        isStudyMode = true;
        resetTimer();
    });

    molaBtn.addEventListener("click", () => {
        isStudyMode = false;
        resetTimer();
    });

    pomodoroDurationInput.addEventListener('change', () => {
        if (!isRunning && isStudyMode) resetTimer();
    });

    breakDurationInput.addEventListener('change', () => {
        if (!isRunning && !isStudyMode) resetTimer();
    });

    loadTimerState();

    // --- Sidebar Toggle ---
    const sidebarCheckbox = document.getElementById('checkbox');
    const sidebarPanel = document.getElementById('sidebar');
    sidebarCheckbox.addEventListener('change', () => {
        sidebarPanel.style.left = sidebarCheckbox.checked ? '0' : '-220px';
    });

    // --- To-Do Kodları ---
    const todoToggleBtn = document.getElementById('toggle-todo');
    const todoPanel = document.getElementById('todo-panel');
    const todoForm = document.getElementById('todo-form');
    const todoInput = document.getElementById('todo-input');
    const todoList = document.getElementById('todo-list');

    todoToggleBtn.addEventListener('click', () => {
        todoPanel.classList.toggle('open');
        todoToggleBtn.classList.toggle('rotate');
    });

    function htmlspecialchars(str) {
        const div = document.createElement('div');
        div.appendChild(document.createTextNode(str));
        return div.innerHTML;
    }

    function saveTasksToLocalStorage() {
        const tasks = [];
        todoList.querySelectorAll('li').forEach(item => {
            if (item.classList.contains('no-items')) return;
            const content = item.querySelector('.item-content').textContent;
            const isCompleted = item.querySelector('input[type="checkbox"]').checked;
            tasks.push({ content, completed: isCompleted });
        });
        tasks.length === 0 ? localStorage.removeItem('todoTasks') : localStorage.setItem('todoTasks', JSON.stringify(tasks));
    }

    function loadTasksFromLocalStorage() {
        const stored = localStorage.getItem('todoTasks');
        if (!stored) {
            if (todoList.children.length === 0) {
                const li = document.createElement('li');
                li.classList.add('no-items');
                li.textContent = 'Henüz hiç görev yok.';
                todoList.append(li);
            }
            return;
        }
        const tasks = JSON.parse(stored);
        const noItemsLi = todoList.querySelector('.no-items');
        if (noItemsLi) noItemsLi.remove();

        tasks.forEach(task => {
            const li = document.createElement('li');
            if (task.completed) li.classList.add('completed');
            const id = Date.now() + Math.random();
            li.innerHTML = `
                <div class="checkbox-container">
                    <input type="checkbox" id="cbx-${id}" ${task.completed ? 'checked' : ''} style="display:none;">
                    <label for="cbx-${id}" class="check">
                        <svg width="18" height="18" viewBox="0 0 18 18">
                            <path d="M 1 9 L 1 9 c 0 -5 3 -8 8 -8 L 9 1 C 14 1 17 5 17 9 L 17 9 c 0 4 -4 8 -8 8 L 9 17 C 5 17 1 14 1 9 L 1 9 Z"></path>
                            <polyline points="1 9 7 14 15 4"></polyline>
                        </svg>
                    </label>
                </div>
                <span class="item-content">${htmlspecialchars(task.content)}</span>
                <button class="delete-item-btn">❌</button>
            `;
            todoList.append(li);
            attachEventListenersToItem(li);
        });
    }

    function attachEventListenersToItem(item) {
        const checkbox = item.querySelector('input[type="checkbox"]');
        const deleteBtn = item.querySelector('.delete-item-btn');

        if (checkbox) {
            checkbox.addEventListener('change', () => {
                item.classList.toggle('completed', checkbox.checked);
                saveTasksToLocalStorage();
            });
        }

        if (deleteBtn) {
            deleteBtn.addEventListener('click', () => {
                if (!confirm('Bu görevi silmek istediğinizden emin misiniz?')) return;
                item.remove();
                saveTasksToLocalStorage();
                if (todoList.children.length === 0) {
                    const li = document.createElement('li');
                    li.classList.add('no-items');
                    li.textContent = 'Henüz hiç görev yok.';
                    todoList.append(li);
                }
            });
        }
    }

    todoForm.addEventListener('submit', e => {
        e.preventDefault();
        const content = todoInput.value.trim();
        if (!content) return;

        const noItemsLi = todoList.querySelector('.no-items');
        if (noItemsLi) noItemsLi.remove();

        const li = document.createElement('li');
        const id = Date.now() + Math.random();
        li.innerHTML = `
            <div class="checkbox-container">
                <input type="checkbox" id="cbx-${id}" style="display:none;">
                <label for="cbx-${id}" class="check">
                    <svg width="18" height="18" viewBox="0 0 18 18">
                        <path d="M 1 9 L 1 9 c 0 -5 3 -8 8 -8 L 9 1 C 14 1 17 5 17 9 L 17 9 c 0 4 -4 8 -8 8 L 9 17 C 5 17 1 14 1 9 L 1 9 Z"></path>
                        <polyline points="1 9 7 14 15 4"></polyline>
                    </svg>
                </label>
            </div>
            <span class="item-content">${htmlspecialchars(content)}</span>
            <button class="delete-item-btn">❌</button>
        `;
        todoList.prepend(li);
        attachEventListenersToItem(li);
        todoInput.value = '';
        saveTasksToLocalStorage();
    });

    loadTasksFromLocalStorage();
});
