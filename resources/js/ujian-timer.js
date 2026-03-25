document.addEventListener('DOMContentLoaded', function () {
    const timerElement = document.getElementById('timer');
    const form = document.getElementById('ujianForm');
    const submitBtn = document.getElementById('submitBtn');

    if (!timerElement || !form || !submitBtn) {
        return;
    }

    const kategoriId = timerElement.getAttribute('data-kategori-id');
    const kategoriNama = timerElement.getAttribute('data-kategori-nama');
    const durasiMenit = parseInt(timerElement.getAttribute('data-durasi'), 10);

    if (!kategoriId || !durasiMenit || Number.isNaN(durasiMenit)) {
        console.warn('Data timer tidak lengkap.');
        return;
    }

    const storageKey = `ujian_end_time_${kategoriId}`;
    let endTime = null;
    const savedEndTime = localStorage.getItem(storageKey);

    if (savedEndTime && !Number.isNaN(new Date(savedEndTime).getTime())) {
        endTime = new Date(savedEndTime);
    }

    if (!endTime) {
        endTime = new Date(Date.now() + durasiMenit * 60 * 1000);
        localStorage.setItem(storageKey, endTime.toISOString());
    }

    let hasSubmitted = false;

    function clearExamData() {
        localStorage.removeItem(storageKey);
        hasSubmitted = true;
    }

    function autoSubmit() {
        if (hasSubmitted) return;
        clearExamData();
        form.submit();
    }

    function updateTimer() {
        const now = Date.now();
        const timeLeft = endTime.getTime() - now;

        if (timeLeft <= 0) {
            timerElement.textContent = '00:00';
            autoSubmit();
            return;
        }

        const minutes = Math.floor(timeLeft / (1000 * 60));
        const seconds = Math.floor((timeLeft % (1000 * 60)) / 1000);

        timerElement.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
    }

    updateTimer();
    const intervalId = setInterval(updateTimer, 1000);

    submitBtn.addEventListener('click', function (event) {
        event.preventDefault();
        if (!confirm(`Yakin akan menyelesaikan Subtest '${kategoriNama}'?`)) {
            return;
        }

        clearInterval(intervalId);
        clearExamData();
        form.submit();
    });

    window.addEventListener('beforeunload', function () {
        // Biar timer tetap jalan ketika refresh, kita simpan endTime di localStorage
        if (!hasSubmitted) {
            localStorage.setItem(storageKey, endTime.toISOString());
        }
    });
});