# 🚀 Galactic Defense - Space Shooter Game

A modern, browser-based space shooter game built with HTML5 Canvas, JavaScript, and PHP.

## 🎮 Game Features

### Core Gameplay
- **Player Controls**: Smooth WASD/Arrow key movement with spacebar shooting
- **Enemy System**: 
  - Basic enemies (pink/magenta) - 2 health, 10 points
  - Fast enemies (yellow) - 1 health, 15 points
  - Boss enemies (red) - 20 health, 100 points
- **Wave System**: Progressive difficulty with boss battles every 10 enemies
- **Health System**: 100 HP with visual health bar
- **Scoring**: Real-time score tracking with high score persistence

### Visual Effects
- Animated starfield background
- Particle explosion effects
- Glowing neon-style graphics
- Smooth gradient backgrounds
- Shadow effects on all game objects

### Game Mechanics
- Collision detection between:
  - Player bullets and enemies
  - Enemy bullets and player
  - Enemies and player (direct collision)
- Enemy AI with shooting capabilities
- Progressive wave difficulty
- Health regeneration on wave completion

## 🎯 How to Play

### Controls
- **W / ↑**: Move Up
- **S / ↓**: Move Down
- **A / ←**: Move Left
- **D / →**: Move Right
- **SPACE**: Shoot

### Objective
- Survive waves of alien invaders
- Defeat 10 enemies to spawn a boss
- Defeat the boss to advance to the next wave
- Achieve the highest score possible

## 🛠️ Technical Stack

### Frontend
- **HTML5 Canvas**: Game rendering
- **Vanilla JavaScript**: Game engine and logic
- **CSS3**: Modern UI with gradients and animations

### Backend
- **PHP 8.4**: Server-side logic
- **JSON**: High score data persistence
- **RESTful API**: Score management endpoints

## 📁 File Structure

```
/vercel/sandbox/
├── game.php          # Main game page with HTML/CSS
├── game.js           # Game engine and logic
├── api.php           # PHP backend API for scores
├── scores.json       # High score data storage
└── README_GAME.md    # This file
```

## 🚀 Running the Game

### Prerequisites
- PHP 8.0 or higher
- Modern web browser (Chrome, Firefox, Safari, Edge)

### Start the Server
```bash
cd /vercel/sandbox
php -S localhost:8000
```

### Play the Game
Open your browser and navigate to:
```
http://localhost:8000/game.php
```

## 🎨 Game Objects

### Player Ship
- Cyan/blue colored spaceship
- 40x50 pixels
- Speed: 5 pixels per frame
- Shoot cooldown: 250ms

### Enemies
1. **Basic Enemy** (Pink/Magenta)
   - 35x35 pixels
   - 2 health points
   - Speed increases with wave number
   - Shoots every 120 frames

2. **Fast Enemy** (Yellow)
   - 35x35 pixels
   - 1 health point
   - 30% spawn chance
   - Faster movement speed

3. **Boss Enemy** (Red)
   - 80x80 pixels
   - 20 health points
   - Slower movement
   - Shoots every 60 frames
   - Health bar display

### Bullets
- **Player Bullets**: Green, 4x15 pixels, speed 8
- **Enemy Bullets**: Red, 4x12 pixels, speed 4

## 🏆 Scoring System

- Basic Enemy: 10 points
- Fast Enemy: 15 points
- Boss Enemy: 100 points
- Top 10 scores are saved and displayed

## 🔧 API Endpoints

### Get High Scores
```
GET /api.php?action=getScores
```

Response:
```json
{
  "success": true,
  "scores": [
    {
      "score": 150,
      "wave": 2,
      "date": "2025-11-16 16:21:00",
      "ip": "127.0.0.1"
    }
  ]
}
```

### Save Score
```
POST /api.php
Content-Type: application/json

{
  "action": "saveScore",
  "score": 150,
  "wave": 2
}
```

Response:
```json
{
  "success": true,
  "message": "Score saved successfully"
}
```

## 🎮 Game States

1. **Start**: Initial screen with game instructions
2. **Playing**: Active gameplay
3. **Game Over**: Final score display with restart option

## 🌟 Features Highlights

- ✅ Responsive design (works on desktop and mobile)
- ✅ Smooth 60 FPS gameplay
- ✅ Progressive difficulty system
- ✅ Persistent high score tracking
- ✅ Modern neon-themed UI
- ✅ Particle effects and animations
- ✅ Boss battles every wave
- ✅ Health regeneration system
- ✅ Real-time score updates

## 🐛 Browser Compatibility

- ✅ Chrome/Edge (Recommended)
- ✅ Firefox
- ✅ Safari
- ✅ Opera

## 📝 Notes

- The game uses `requestAnimationFrame` for smooth rendering
- All game logic runs client-side for optimal performance
- Scores are saved server-side using PHP and JSON
- The game automatically adjusts difficulty based on wave number

## 🎯 Tips for High Scores

1. Keep moving to avoid enemy bullets
2. Focus on fast enemies first (more points)
3. Save health for boss battles
4. Use the entire screen space
5. Maintain consistent shooting
6. Complete waves quickly for health bonuses

## 🔮 Future Enhancements (Optional)

- Power-ups (shields, rapid fire, health packs)
- Multiple weapon types
- Sound effects and background music
- Leaderboard with player names
- Mobile touch controls
- Multiplayer mode
- Achievement system

---

**Enjoy defending Earth from alien invaders! 🌍👾**
