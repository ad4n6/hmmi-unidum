<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Frog Jumping Puzzle</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>Frog Jumping Puzzle</h1>
    <div class="game-container">
        <div class="settings">
            <label for="frogCount">Jumlah Katak per Sisi:</label>
            <select id="frogCount">
                <option value="1">1</option>
                <option value="3" selected>3</option>
                <option value="5">5</option>
                <option value="7">7</option>
            </select>
            <button id="start">Mulai Permainan</button>
        </div>
        <div class="game-info">
            <div id="timer">Time: 00:00</div>
            <div id="moves">Moves: 0</div>
        </div>
        <div id="board" class="board"></div>
        <div class="controls">
            <button id="reset">Reset</button>
        </div>
        <div id="message" class="message"></div>
        
        <!-- Leaderboard -->
        <div class="leaderboard">
            <h2>Leaderboard (Waktu Tercepat)</h2>
            <table id="leaderboard">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Katak per Sisi</th>
                        <th>Waktu</th>
                        <th>Langkah</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>