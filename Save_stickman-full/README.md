# 🎯 Stickman Guessing Game - XAMPP Edition

A modern, dark-themed stickman guessing game with PHP backend and MySQL database support. Features a two-page architecture where admins create games with secret codes and players join using those codes.

## 🏗️ Architecture

### Frontend
- **login.html** - Admin login page with authentication
- **admin.html** - Admin interface for creating games
- **enter-code.html** - Player code entry page
- **user.html** - Game interface for playing
- **Dark theme** with responsive design
- **AJAX/Fetch API** for backend communication

### Backend
- **PHP scripts** for game management
- **MySQL database** for persistent storage
- **XAMPP** local development environment
- **RESTful API** endpoints

## 📁 File Structure

```
stickman/
├── login.html              # Admin login page
├── admin.html              # Admin interface
├── enter-code.html         # Player code entry page
├── user.html               # Game interface
├── db_config.php           # Database configuration
├── create_game.php         # API: Create new game
├── get_word.php           # API: Retrieve game data
├── get_all_games.php      # API: Get all games list
├── setup_database.php     # Database setup script
├── test_api.php           # API testing interface
└── README.md              # This file
```

## 🚀 Setup Instructions

### 1. Install XAMPP
- Download and install [XAMPP](https://www.apachefriends.org/)
- Start **Apache** and **MySQL** services

### 2. Setup Files
```bash
# Copy all files to XAMPP htdocs folder
# Windows: C:\xampp\htdocs\stickman\
# Mac/Linux: /opt/lampp/htdocs/stickman/
```

### 3. Create Database
1. Open browser and go to: `http://localhost/stickman/setup_database.php`
2. Follow the setup instructions
3. Verify database creation in phpMyAdmin

### 4. Test Installation
1. Visit: `http://localhost/stickman/test_api.php`
2. Test database connection
3. Create test games
4. Verify API functionality

### 5. Start Playing
- **Admin Login**: `http://localhost/stickman/login.html`
- **Admin Panel**: `http://localhost/stickman/admin.html` (requires login)
- **Player Entry**: `http://localhost/stickman/enter-code.html`
- **Game Interface**: `http://localhost/stickman/user.html` (auto-redirects if no code)

## 🎮 How to Play

### Admin Workflow
1. Open `admin.html`
2. Enter a secret word (letters only, 2+ characters)
3. Click "Generate Game Code"
4. Share the generated code with players
5. Games expire after 24 hours

### Player Workflow
1. Open `user.html`
2. Enter the secret code from admin
3. Start guessing letters one by one
4. Win by guessing all letters before stickman disappears
5. Lose when all 6 body parts are removed

## 🗄️ Database Schema

### `games` Table
| Column | Type | Description |
|--------|------|-------------|
| `id` | INT AUTO_INCREMENT | Primary key |
| `secret_code` | VARCHAR(10) UNIQUE | Game access code |
| `word` | VARCHAR(50) | Secret word to guess |
| `created_at` | TIMESTAMP | Game creation time |

## 🔌 API Endpoints

### POST `/create_game.php`
Create a new game with secret word.

**Request:**
```json
{
  "word": "hello"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Game created successfully",
  "data": {
    "secret_code": "ABC123",
    "game_id": 1,
    "expires_in_hours": 24
  }
}
```

### POST `/get_word.php`
Retrieve game data by secret code.

**Request:**
```json
{
  "secret_code": "ABC123"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Game found successfully",
  "data": {
    "word": "hello",
    "game_id": 1,
    "created_at": "2024-01-01 12:00:00",
    "hours_remaining": 23.5,
    "word_length": 5
  }
}
```

## 🎨 Features

### Game Features
- **Stickman Animation**: Smooth fade-out effects for body part removal
- **Responsive Design**: Works on desktop and mobile devices
- **Real-time Validation**: Input validation and error handling
- **Game Expiry**: Automatic cleanup of old games (24 hours)
- **Unique Codes**: Alphanumeric codes (4-8 characters)

### Technical Features
- **CORS Support**: Cross-origin requests handled
- **Error Handling**: Comprehensive error messages
- **Security**: SQL injection prevention with prepared statements
- **Performance**: Database indexing for fast lookups
- **Logging**: Error logging for debugging

## 🔧 Configuration

### Database Settings (`db_config.php`)
```php
define('DB_HOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'stickman_game');
```

### Game Settings
- **Code Length**: 6 characters (alphanumeric)
- **Game Expiry**: 24 hours
- **Word Length**: 2-50 characters
- **Max Wrong Guesses**: 6 (stickman parts)

## 🐛 Troubleshooting

### Common Issues

**"Cannot connect to backend server"**
- Ensure XAMPP Apache service is running
- Check if files are in correct htdocs folder
- Verify PHP files are accessible via browser

**"Database connection failed"**
- Start XAMPP MySQL service
- Run `setup_database.php` to create database
- Check database credentials in `db_config.php`

**"Invalid or expired game code"**
- Verify code was entered correctly
- Check if game has expired (24 hours)
- Use `test_api.php` to create test games

### Debug Tools
- **test_api.php** - Test database and API functionality
- **Browser Console** - Check for JavaScript errors
- **phpMyAdmin** - View database contents
- **XAMPP Control Panel** - Monitor service status

## 🚀 Deployment

### Local Development
- Use XAMPP for local testing
- Access via `http://localhost/stickman/`

### Live Server
1. Upload files to web server with PHP/MySQL support
2. Update database credentials in `db_config.php`
3. Run `setup_database.php` on live server
4. Test API endpoints with `test_api.php`

## 📝 License

This project is open source and available under the MIT License.

## 🤝 Contributing

Feel free to submit issues, feature requests, or pull requests to improve the game!
