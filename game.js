const canvas = document.getElementById('gameCanvas');
const ctx = canvas.getContext('2d');

let gameState = 'start';
let score = 0;
let wave = 1;
let health = 100;
let highScore = 0;

const keys = {};
let lastShootTime = 0;
const shootCooldown = 250;

class Player {
    constructor() {
        this.width = 40;
        this.height = 50;
        this.x = canvas.width / 2 - this.width / 2;
        this.y = canvas.height - this.height - 20;
        this.speed = 5;
    }

    draw() {
        ctx.save();
        
        ctx.shadowBlur = 20;
        ctx.shadowColor = '#00d4ff';
        
        ctx.fillStyle = '#00d4ff';
        ctx.beginPath();
        ctx.moveTo(this.x + this.width / 2, this.y);
        ctx.lineTo(this.x, this.y + this.height);
        ctx.lineTo(this.x + this.width / 2, this.y + this.height - 10);
        ctx.lineTo(this.x + this.width, this.y + this.height);
        ctx.closePath();
        ctx.fill();
        
        ctx.fillStyle = '#7b2ff7';
        ctx.fillRect(this.x + 5, this.y + this.height - 15, 10, 15);
        ctx.fillRect(this.x + this.width - 15, this.y + this.height - 15, 10, 15);
        
        ctx.fillStyle = '#ff6b00';
        ctx.beginPath();
        ctx.arc(this.x + this.width / 2, this.y + this.height / 2, 5, 0, Math.PI * 2);
        ctx.fill();
        
        ctx.restore();
    }

    update() {
        if (keys['ArrowLeft'] || keys['a'] || keys['A']) {
            this.x -= this.speed;
        }
        if (keys['ArrowRight'] || keys['d'] || keys['D']) {
            this.x += this.speed;
        }
        if (keys['ArrowUp'] || keys['w'] || keys['W']) {
            this.y -= this.speed;
        }
        if (keys['ArrowDown'] || keys['s'] || keys['S']) {
            this.y += this.speed;
        }

        this.x = Math.max(0, Math.min(canvas.width - this.width, this.x));
        this.y = Math.max(0, Math.min(canvas.height - this.height, this.y));

        if (keys[' '] && Date.now() - lastShootTime > shootCooldown) {
            this.shoot();
            lastShootTime = Date.now();
        }
    }

    shoot() {
        bullets.push(new Bullet(this.x + this.width / 2 - 2, this.y));
    }
}

class Bullet {
    constructor(x, y) {
        this.x = x;
        this.y = y;
        this.width = 4;
        this.height = 15;
        this.speed = 8;
    }

    draw() {
        ctx.save();
        ctx.shadowBlur = 15;
        ctx.shadowColor = '#00ff00';
        
        const gradient = ctx.createLinearGradient(this.x, this.y, this.x, this.y + this.height);
        gradient.addColorStop(0, '#00ff00');
        gradient.addColorStop(1, '#00ff0050');
        
        ctx.fillStyle = gradient;
        ctx.fillRect(this.x, this.y, this.width, this.height);
        ctx.restore();
    }

    update() {
        this.y -= this.speed;
    }
}

class Enemy {
    constructor(x, y, type = 'basic') {
        this.type = type;
        this.width = type === 'boss' ? 80 : 35;
        this.height = type === 'boss' ? 80 : 35;
        this.x = x;
        this.y = y;
        this.speed = type === 'boss' ? 0.5 : 1 + wave * 0.2;
        this.health = type === 'boss' ? 20 : (type === 'fast' ? 1 : 2);
        this.maxHealth = this.health;
        this.shootTimer = 0;
        this.shootInterval = type === 'boss' ? 60 : 120;
    }

    draw() {
        ctx.save();
        
        if (this.type === 'boss') {
            ctx.shadowBlur = 30;
            ctx.shadowColor = '#ff0000';
            
            ctx.fillStyle = '#ff0000';
            ctx.beginPath();
            ctx.arc(this.x + this.width / 2, this.y + this.height / 2, this.width / 2, 0, Math.PI * 2);
            ctx.fill();
            
            ctx.fillStyle = '#8b0000';
            for (let i = 0; i < 8; i++) {
                const angle = (Math.PI * 2 / 8) * i;
                const x = this.x + this.width / 2 + Math.cos(angle) * 30;
                const y = this.y + this.height / 2 + Math.sin(angle) * 30;
                ctx.beginPath();
                ctx.arc(x, y, 10, 0, Math.PI * 2);
                ctx.fill();
            }
            
            const healthPercent = this.health / this.maxHealth;
            ctx.fillStyle = 'rgba(255, 255, 255, 0.3)';
            ctx.fillRect(this.x, this.y - 10, this.width, 5);
            ctx.fillStyle = '#ff0000';
            ctx.fillRect(this.x, this.y - 10, this.width * healthPercent, 5);
        } else {
            ctx.shadowBlur = 15;
            ctx.shadowColor = this.type === 'fast' ? '#ffff00' : '#ff00ff';
            
            ctx.fillStyle = this.type === 'fast' ? '#ffff00' : '#ff00ff';
            ctx.beginPath();
            ctx.moveTo(this.x + this.width / 2, this.y + this.height);
            ctx.lineTo(this.x, this.y);
            ctx.lineTo(this.x + this.width / 2, this.y + 10);
            ctx.lineTo(this.x + this.width, this.y);
            ctx.closePath();
            ctx.fill();
            
            ctx.fillStyle = '#ffffff';
            ctx.beginPath();
            ctx.arc(this.x + this.width / 2, this.y + this.height / 2, 3, 0, Math.PI * 2);
            ctx.fill();
        }
        
        ctx.restore();
    }

    update() {
        this.y += this.speed;
        
        this.shootTimer++;
        if (this.shootTimer >= this.shootInterval) {
            this.shoot();
            this.shootTimer = 0;
        }
    }

    shoot() {
        enemyBullets.push(new EnemyBullet(this.x + this.width / 2 - 2, this.y + this.height));
    }
}

class EnemyBullet {
    constructor(x, y) {
        this.x = x;
        this.y = y;
        this.width = 4;
        this.height = 12;
        this.speed = 4;
    }

    draw() {
        ctx.save();
        ctx.shadowBlur = 10;
        ctx.shadowColor = '#ff0000';
        
        const gradient = ctx.createLinearGradient(this.x, this.y, this.x, this.y + this.height);
        gradient.addColorStop(0, '#ff000050');
        gradient.addColorStop(1, '#ff0000');
        
        ctx.fillStyle = gradient;
        ctx.fillRect(this.x, this.y, this.width, this.height);
        ctx.restore();
    }

    update() {
        this.y += this.speed;
    }
}

class Particle {
    constructor(x, y, color) {
        this.x = x;
        this.y = y;
        this.size = Math.random() * 5 + 2;
        this.speedX = (Math.random() - 0.5) * 6;
        this.speedY = (Math.random() - 0.5) * 6;
        this.color = color;
        this.life = 1;
        this.decay = Math.random() * 0.02 + 0.01;
    }

    draw() {
        ctx.save();
        ctx.globalAlpha = this.life;
        ctx.shadowBlur = 10;
        ctx.shadowColor = this.color;
        ctx.fillStyle = this.color;
        ctx.beginPath();
        ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
        ctx.fill();
        ctx.restore();
    }

    update() {
        this.x += this.speedX;
        this.y += this.speedY;
        this.life -= this.decay;
        this.size *= 0.97;
    }
}

class Star {
    constructor() {
        this.x = Math.random() * canvas.width;
        this.y = Math.random() * canvas.height;
        this.size = Math.random() * 2;
        this.speed = Math.random() * 0.5 + 0.2;
    }

    draw() {
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(this.x, this.y, this.size, this.size);
    }

    update() {
        this.y += this.speed;
        if (this.y > canvas.height) {
            this.y = 0;
            this.x = Math.random() * canvas.width;
        }
    }
}

const player = new Player();
const bullets = [];
const enemies = [];
const enemyBullets = [];
const particles = [];
const stars = [];

for (let i = 0; i < 100; i++) {
    stars.push(new Star());
}

let enemySpawnTimer = 0;
let enemySpawnInterval = 120;
let enemiesInWave = 0;
let enemiesKilled = 0;
let bossSpawned = false;

function spawnEnemy() {
    const x = Math.random() * (canvas.width - 35);
    const type = Math.random() < 0.3 ? 'fast' : 'basic';
    enemies.push(new Enemy(x, -35, type));
    enemiesInWave++;
}

function spawnBoss() {
    const x = canvas.width / 2 - 40;
    enemies.push(new Enemy(x, -80, 'boss'));
    bossSpawned = true;
}

function createExplosion(x, y, color) {
    for (let i = 0; i < 20; i++) {
        particles.push(new Particle(x, y, color));
    }
}

function checkCollision(rect1, rect2) {
    return rect1.x < rect2.x + rect2.width &&
           rect1.x + rect1.width > rect2.x &&
           rect1.y < rect2.y + rect2.height &&
           rect1.y + rect1.height > rect2.y;
}

function updateGame() {
    if (gameState !== 'playing') return;

    ctx.clearRect(0, 0, canvas.width, canvas.height);

    stars.forEach(star => {
        star.update();
        star.draw();
    });

    player.update();
    player.draw();

    bullets.forEach((bullet, bulletIndex) => {
        bullet.update();
        bullet.draw();

        if (bullet.y < -bullet.height) {
            bullets.splice(bulletIndex, 1);
        }

        enemies.forEach((enemy, enemyIndex) => {
            if (checkCollision(bullet, enemy)) {
                bullets.splice(bulletIndex, 1);
                enemy.health--;
                
                if (enemy.health <= 0) {
                    createExplosion(enemy.x + enemy.width / 2, enemy.y + enemy.height / 2, 
                                  enemy.type === 'boss' ? '#ff0000' : '#ff00ff');
                    enemies.splice(enemyIndex, 1);
                    score += enemy.type === 'boss' ? 100 : (enemy.type === 'fast' ? 15 : 10);
                    enemiesKilled++;
                    updateScore();
                } else {
                    createExplosion(bullet.x, bullet.y, '#00ff00');
                }
            }
        });
    });

    enemyBullets.forEach((bullet, bulletIndex) => {
        bullet.update();
        bullet.draw();

        if (bullet.y > canvas.height) {
            enemyBullets.splice(bulletIndex, 1);
        }

        if (checkCollision(bullet, player)) {
            enemyBullets.splice(bulletIndex, 1);
            health -= 10;
            updateHealth();
            createExplosion(player.x + player.width / 2, player.y + player.height / 2, '#ff0000');
            
            if (health <= 0) {
                gameOver();
            }
        }
    });

    enemies.forEach((enemy, index) => {
        enemy.update();
        enemy.draw();

        if (enemy.y > canvas.height) {
            enemies.splice(index, 1);
            health -= 5;
            updateHealth();
            
            if (health <= 0) {
                gameOver();
            }
        }

        if (checkCollision(enemy, player)) {
            enemies.splice(index, 1);
            health -= 20;
            updateHealth();
            createExplosion(enemy.x + enemy.width / 2, enemy.y + enemy.height / 2, '#ff0000');
            
            if (health <= 0) {
                gameOver();
            }
        }
    });

    particles.forEach((particle, index) => {
        particle.update();
        particle.draw();

        if (particle.life <= 0) {
            particles.splice(index, 1);
        }
    });

    enemySpawnTimer++;
    if (enemySpawnTimer >= enemySpawnInterval && enemies.length < 10) {
        spawnEnemy();
        enemySpawnTimer = 0;
    }

    if (enemiesKilled >= wave * 10 && enemies.length === 0 && !bossSpawned) {
        spawnBoss();
    }

    if (bossSpawned && enemies.length === 0) {
        wave++;
        enemiesKilled = 0;
        bossSpawned = false;
        enemySpawnInterval = Math.max(60, enemySpawnInterval - 10);
        document.getElementById('waveDisplay').textContent = wave;
        health = Math.min(100, health + 20);
        updateHealth();
    }

    requestAnimationFrame(updateGame);
}

function updateScore() {
    document.getElementById('scoreDisplay').textContent = score;
}

function updateHealth() {
    const healthPercent = Math.max(0, health);
    document.getElementById('healthBar').style.width = healthPercent + '%';
}

function startGame() {
    gameState = 'playing';
    document.getElementById('startOverlay').classList.add('hidden');
    loadHighScores();
    requestAnimationFrame(updateGame);
}

function gameOver() {
    gameState = 'gameOver';
    document.getElementById('finalScore').textContent = score;
    document.getElementById('finalWave').textContent = wave;
    document.getElementById('gameOverOverlay').classList.remove('hidden');
    
    saveScore(score);
}

function restartGame() {
    gameState = 'playing';
    score = 0;
    wave = 1;
    health = 100;
    bullets.length = 0;
    enemies.length = 0;
    enemyBullets.length = 0;
    particles.length = 0;
    enemySpawnTimer = 0;
    enemySpawnInterval = 120;
    enemiesInWave = 0;
    enemiesKilled = 0;
    bossSpawned = false;
    
    player.x = canvas.width / 2 - player.width / 2;
    player.y = canvas.height - player.height - 20;
    
    updateScore();
    updateHealth();
    document.getElementById('waveDisplay').textContent = wave;
    document.getElementById('gameOverOverlay').classList.add('hidden');
    
    requestAnimationFrame(updateGame);
}

async function saveScore(score) {
    try {
        const response = await fetch('api.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: 'saveScore',
                score: score,
                wave: wave
            })
        });
        
        const data = await response.json();
        if (data.success) {
            loadHighScores();
        }
    } catch (error) {
        console.error('Error saving score:', error);
    }
}

async function loadHighScores() {
    try {
        const response = await fetch('api.php?action=getScores');
        const data = await response.json();
        
        if (data.success && data.scores) {
            const scoresList = document.getElementById('highScoresList');
            scoresList.innerHTML = '';
            
            if (data.scores.length === 0) {
                scoresList.innerHTML = '<li class="score-item">No scores yet. Be the first!</li>';
            } else {
                highScore = data.scores[0].score;
                document.getElementById('highScoreDisplay').textContent = highScore;
                
                data.scores.forEach((scoreData, index) => {
                    const li = document.createElement('li');
                    li.className = 'score-item';
                    li.innerHTML = `
                        <span>${index + 1}. Wave ${scoreData.wave}</span>
                        <span>${scoreData.score} pts</span>
                    `;
                    scoresList.appendChild(li);
                });
            }
        }
    } catch (error) {
        console.error('Error loading scores:', error);
        document.getElementById('highScoresList').innerHTML = 
            '<li class="score-item">Unable to load scores</li>';
    }
}

document.addEventListener('keydown', (e) => {
    keys[e.key] = true;
    if (e.key === ' ') {
        e.preventDefault();
    }
});

document.addEventListener('keyup', (e) => {
    keys[e.key] = false;
});

loadHighScores();
