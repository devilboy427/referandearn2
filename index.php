<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shooting Game</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #0f0f23, #1a1a2e);
            font-family: Arial, sans-serif;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            overflow: hidden;
        }
        #game-container {
            text-align: center;
            position: relative;
        }
        #game-canvas {
            border: 2px solid #fff;
            background: #000;
            display: block;
            margin: 0 auto;
        }
        #score {
            font-size: 24px;
            margin-bottom: 10px;
        }
        #instructions {
            font-size: 16px;
            margin-top: 10px;
            opacity: 0.8;
        }
        #start-screen, #game-over-screen {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(0, 0, 0, 0.8);
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }
        button {
            background: #4CAF50;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 18px;
            cursor: pointer;
            border-radius: 5px;
        }
        button:hover {
            background: #45a049;
        }
    </style>
</head>
<body>
    <div id="game-container">
        <div id="score">Score: 0</div>
        <canvas id="game-canvas" width="800" height="600"></canvas>
        <div id="instructions">Use arrow keys to move, spacebar to shoot</div>
        <div id="start-screen">
            <h1>Shooting Game</h1>
            <p>Defend against the enemies!</p>
            <button id="start-btn">Start Game</button>
        </div>
        <div id="game-over-screen" style="display: none;">
            <h1>Game Over</h1>
            <p id="final-score">Final Score: 0</p>
            <p id="high-score">High Score: 0</p>
            <button id="restart-btn">Restart</button>
        </div>
    </div>

    <script>
        const canvas = document.getElementById('game-canvas');
        const ctx = canvas.getContext('2d');
        const scoreElement = document.getElementById('score');
        const startScreen = document.getElementById('start-screen');
        const gameOverScreen = document.getElementById('game-over-screen');
        const startBtn = document.getElementById('start-btn');
        const restartBtn = document.getElementById('restart-btn');
        const finalScoreElement = document.getElementById('final-score');
        const highScoreElement = document.getElementById('high-score');

        let gameRunning = false;
        let score = 0;
        let highScore = localStorage.getItem('highScore') || 0;
        let player, enemies = [], bullets = [];
        let keys = {};

        // Player class
        class Player {
            constructor(x, y) {
                this.x = x;
                this.y = y;
                this.width = 50;
                this.height = 50;
                this.speed = 5;
            }
            draw() {
                ctx.fillStyle = '#00ff00';
                ctx.fillRect(this.x, this.y, this.width, this.height);
            }
            move() {
                if (keys.ArrowLeft && this.x > 0) this.x -= this.speed;
                if (keys.ArrowRight && this.x < canvas.width - this.width) this.x += this.speed;
                if (keys.ArrowUp && this.y > 0) this.y -= this.speed;
                if (keys.ArrowDown && this.y < canvas.height - this.height) this.y += this.speed;
            }
        }

        // Enemy class
        class Enemy {
            constructor(x, y) {
                this.x = x;
                this.y = y;
                this.width = 40;
                this.height = 40;
                this.speed = 2;
            }
            draw() {
                ctx.fillStyle = '#ff0000';
                ctx.fillRect(this.x, this.y, this.width, this.height);
            }
            move() {
                this.y += this.speed;
            }
        }

        // Bullet class
        class Bullet {
            constructor(x, y) {
                this.x = x;
                this.y = y;
                this.width = 5;
                this.height = 10;
                this.speed = 7;
            }
            draw() {
                ctx.fillStyle = '#ffff00';
                ctx.fillRect(this.x, this.y, this.width, this.height);
            }
            move() {
                this.y -= this.speed;
            }
        }

        function initGame() {
            player = new Player(canvas.width / 2 - 25, canvas.height - 80);
            enemies = [];
            bullets = [];
            score = 0;
            updateScore();
        }

        function updateScore() {
            scoreElement.textContent = `Score: ${score}`;
        }

        function spawnEnemy() {
            const x = Math.random() * (canvas.width - 40);
            enemies.push(new Enemy(x, -40));
        }

        function checkCollisions() {
            // Bullets vs Enemies
            bullets.forEach((bullet, bIndex) => {
                enemies.forEach((enemy, eIndex) => {
                    if (bullet.x < enemy.x + enemy.width &&
                        bullet.x + bullet.width > enemy.x &&
                        bullet.y < enemy.y + enemy.height &&
                        bullet.y + bullet.height > enemy.y) {
                        bullets.splice(bIndex, 1);
                        enemies.splice(eIndex, 1);
                        score += 10;
                        updateScore();
                    }
                });
            });

            // Player vs Enemies
            enemies.forEach((enemy, eIndex) => {
                if (player.x < enemy.x + enemy.width &&
                    player.x + player.width > enemy.x &&
                    player.y < enemy.y + enemy.height &&
                    player.y + player.height > enemy.y) {
                    gameOver();
                }
            });
        }

        function gameOver() {
            gameRunning = false;
            if (score > highScore) {
                highScore = score;
                localStorage.setItem('highScore', highScore);
            }
            finalScoreElement.textContent = `Final Score: ${score}`;
            highScoreElement.textContent = `High Score: ${highScore}`;
            gameOverScreen.style.display = 'block';
        }

        function gameLoop() {
            if (!gameRunning) return;

            ctx.clearRect(0, 0, canvas.width, canvas.height);

            player.move();
            player.draw();

            // Move and draw bullets
            bullets.forEach((bullet, index) => {
                bullet.move();
                bullet.draw();
                if (bullet.y < 0) bullets.splice(index, 1);
            });

            // Move and draw enemies
            enemies.forEach((enemy, index) => {
                enemy.move();
                enemy.draw();
                if (enemy.y > canvas.height) enemies.splice(index, 1);
            });

            checkCollisions();

            requestAnimationFrame(gameLoop);
        }

        // Event listeners
        document.addEventListener('keydown', (e) => {
            keys[e.code] = true;
            if (e.code === 'Space') {
                e.preventDefault();
                bullets.push(new Bullet(player.x + player.width / 2 - 2.5, player.y));
            }
        });

        document.addEventListener('keyup', (e) => {
            keys[e.code] = false;
        });

        startBtn.addEventListener('click', () => {
            startScreen.style.display = 'none';
            gameRunning = true;
            initGame();
            setInterval(spawnEnemy, 1000);
            gameLoop();
        });

        restartBtn.addEventListener('click', () => {
            gameOverScreen.style.display = 'none';
            startScreen.style.display = 'block';
        });
    </script>
</body>
</html>