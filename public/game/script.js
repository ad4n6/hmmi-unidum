document.addEventListener('DOMContentLoaded', () => {
    const board = document.getElementById('board');
    const resetButton = document.getElementById('reset');
    const startButton = document.getElementById('start');
    const frogCountSelect = document.getElementById('frogCount');
    const movesDisplay = document.getElementById('moves');
    const timerDisplay = document.getElementById('timer');
    const messageDisplay = document.getElementById('message');
    const leaderboardBody = document.querySelector('#leaderboard tbody');
    
    let state = [];
    let moves = 0;
    let selectedIndex = -1;
    let frogCount = 3;
    let timer = null;
    let seconds = 0;
    let records = JSON.parse(localStorage.getItem('frogRecords')) || [];

    // Initialize game
    function initializeGame() {
        frogCount = parseInt(frogCountSelect.value);
        state = [
            ...Array(frogCount).fill('L'),
            '_',
            ...Array(frogCount).fill('R')
        ];
        moves = 0;
        selectedIndex = -1;
        movesDisplay.textContent = 'Moves: 0';
        messageDisplay.textContent = '';
        resetTimer();
        renderBoard();
        renderLeaderboard();
    }

    // Timer functions
    function startTimer() {
        if (timer) clearInterval(timer);
        seconds = 0;
        updateTimerDisplay();
        timer = setInterval(() => {
            seconds++;
            updateTimerDisplay();
        }, 1000);
    }

    function resetTimer() {
        if (timer) clearInterval(timer);
        seconds = 0;
        updateTimerDisplay();
    }

    function updateTimerDisplay() {
        const mins = Math.floor(seconds / 60).toString().padStart(2, '0');
        const secs = (seconds % 60).toString().padStart(2, '0');
        timerDisplay.textContent = `Time: ${mins}:${secs}`;
    }

    // Leaderboard functions
    function saveRecord() {
        const record = {
            frogCount,
            time: seconds,
            moves,
            date: new Date().toLocaleString()
        };
        records.push(record);
        records.sort((a, b) => a.time - b.time); // Sort by fastest time
        localStorage.setItem('frogRecords', JSON.stringify(records));
        renderLeaderboard();
    }

    function renderLeaderboard() {
        leaderboardBody.innerHTML = '';
        const topRecords = records.slice(0, 10); // Show top 10
        
        topRecords.forEach((record, index) => {
            const row = document.createElement('tr');
            const mins = Math.floor(record.time / 60).toString().padStart(2, '0');
            const secs = (record.time % 60).toString().padStart(2, '0');
            
            row.innerHTML = `
                <td>${index + 1}</td>
                <td>${record.frogCount}</td>
                <td>${mins}:${secs}</td>
                <td>${record.moves}</td>
            `;
            leaderboardBody.appendChild(row);
        });
    }

    // Game logic (same as before, with modifications on win condition)
    function checkWin() {
        const emptyIndex = state.indexOf('_');
        const leftSide = state.slice(0, emptyIndex);
        const rightSide = state.slice(emptyIndex + 1);
        
        const isWin = leftSide.every(cell => cell === 'R') && rightSide.every(cell => cell === 'L');
        
        if (isWin) {
            clearInterval(timer);
            saveRecord();
            return true;
        }
        return false;
    }

    // Event listeners
    startButton.addEventListener('click', () => {
        initializeGame();
        startTimer();
    });

    resetButton.addEventListener('click', initializeGame);

    // Initialize the game on load
    initializeGame();
    renderLeaderboard();
});