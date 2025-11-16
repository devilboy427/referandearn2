<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Space Shooter - Galactic Defense</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0a0e27 0%, #1a1a3e 50%, #0f0c29 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            overflow: hidden;
            color: #fff;
        }

        .game-container {
            position: relative;
            max-width: 900px;
            width: 100%;
            padding: 20px;
        }

        .game-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .game-header h1 {
            font-size: 2.5em;
            background: linear-gradient(45deg, #00d4ff, #7b2ff7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 0 30px rgba(0, 212, 255, 0.5);
            margin-bottom: 10px;
        }

        .stats-bar {
            display: flex;
            justify-content: space-around;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 15px;
            margin-bottom: 20px;
            border: 2px solid rgba(255, 255, 255, 0.2);
        }

        .stat-item {
            text-align: center;
        }

        .stat-label {
            font-size: 0.9em;
            color: #aaa;
            margin-bottom: 5px;
        }

        .stat-value {
            font-size: 1.5em;
            font-weight: bold;
            color: #00d4ff;
        }

        .health-bar {
            width: 150px;
            height: 20px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            overflow: hidden;
            margin: 5px auto 0;
        }

        .health-fill {
            height: 100%;
            background: linear-gradient(90deg, #ff0000, #ff6b00, #00ff00);
            transition: width 0.3s ease;
            border-radius: 10px;
        }

        #gameCanvas {
            display: block;
            width: 100%;
            max-width: 800px;
            height: 600px;
            margin: 0 auto;
            background: linear-gradient(180deg, #000428 0%, #004e92 100%);
            border-radius: 15px;
            box-shadow: 0 0 50px rgba(0, 212, 255, 0.3);
            border: 3px solid rgba(0, 212, 255, 0.5);
        }

        .game-overlay {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            background: rgba(0, 0, 0, 0.9);
            padding: 40px;
            border-radius: 20px;
            border: 2px solid #00d4ff;
            box-shadow: 0 0 50px rgba(0, 212, 255, 0.5);
            z-index: 10;
        }

        .game-overlay h2 {
            font-size: 2.5em;
            margin-bottom: 20px;
            color: #00d4ff;
        }

        .game-overlay p {
            font-size: 1.2em;
            margin-bottom: 15px;
            color: #ccc;
        }

        .btn {
            background: linear-gradient(45deg, #00d4ff, #7b2ff7);
            color: white;
            border: none;
            padding: 15px 40px;
            font-size: 1.2em;
            border-radius: 30px;
            cursor: pointer;
            margin: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(0, 212, 255, 0.4);
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(0, 212, 255, 0.6);
        }

        .controls {
            text-align: center;
            margin-top: 20px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 20px;
            border: 2px solid rgba(255, 255, 255, 0.2);
        }

        .controls h3 {
            color: #00d4ff;
            margin-bottom: 15px;
        }

        .control-row {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
        }

        .control-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .key {
            background: rgba(255, 255, 255, 0.2);
            padding: 8px 15px;
            border-radius: 8px;
            font-weight: bold;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .high-scores {
            margin-top: 20px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 20px;
            border: 2px solid rgba(255, 255, 255, 0.2);
        }

        .high-scores h3 {
            color: #00d4ff;
            margin-bottom: 15px;
            text-align: center;
        }

        .score-list {
            list-style: none;
        }

        .score-item {
            display: flex;
            justify-content: space-between;
            padding: 10px;
            margin: 5px 0;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
        }

        .hidden {
            display: none;
        }

        @media (max-width: 768px) {
            .game-header h1 {
                font-size: 1.8em;
            }
            
            #gameCanvas {
                height: 400px;
            }
            
            .stats-bar {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="game-container">
        <div class="game-header">
            <h1>🚀 GALACTIC DEFENSE 🚀</h1>
        </div>

        <div class="stats-bar">
            <div class="stat-item">
                <div class="stat-label">SCORE</div>
                <div class="stat-value" id="scoreDisplay">0</div>
            </div>
            <div class="stat-item">
                <div class="stat-label">WAVE</div>
                <div class="stat-value" id="waveDisplay">1</div>
            </div>
            <div class="stat-item">
                <div class="stat-label">HEALTH</div>
                <div class="health-bar">
                    <div class="health-fill" id="healthBar" style="width: 100%"></div>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-label">HIGH SCORE</div>
                <div class="stat-value" id="highScoreDisplay">0</div>
            </div>
        </div>

        <div style="position: relative;">
            <canvas id="gameCanvas" width="800" height="600"></canvas>
            
            <div id="startOverlay" class="game-overlay">
                <h2>🌟 GALACTIC DEFENSE 🌟</h2>
                <p>Defend Earth from alien invaders!</p>
                <p>Survive waves of enemies and achieve the highest score!</p>
                <button class="btn" onclick="startGame()">START GAME</button>
            </div>

            <div id="gameOverOverlay" class="game-overlay hidden">
                <h2>💥 GAME OVER 💥</h2>
                <p>Final Score: <span id="finalScore">0</span></p>
                <p>Wave Reached: <span id="finalWave">1</span></p>
                <button class="btn" onclick="restartGame()">PLAY AGAIN</button>
            </div>
        </div>

        <div class="controls">
            <h3>🎮 CONTROLS</h3>
            <div class="control-row">
                <div class="control-item">
                    <span class="key">↑ W</span>
                    <span>Move Up</span>
                </div>
                <div class="control-item">
                    <span class="key">↓ S</span>
                    <span>Move Down</span>
                </div>
                <div class="control-item">
                    <span class="key">← A</span>
                    <span>Move Left</span>
                </div>
                <div class="control-item">
                    <span class="key">→ D</span>
                    <span>Move Right</span>
                </div>
                <div class="control-item">
                    <span class="key">SPACE</span>
                    <span>Shoot</span>
                </div>
            </div>
        </div>

        <div class="high-scores">
            <h3>🏆 TOP SCORES</h3>
            <ul class="score-list" id="highScoresList">
                <li class="score-item">Loading...</li>
            </ul>
        </div>
    </div>

    <script src="game.js"></script>
</body>
</html>
