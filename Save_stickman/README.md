# 🎮 Offline Stickman Guessing Game

A completely offline web-based hangman-style game with a stickman theme, featuring a dark UI and responsive design. No server, database, or internet connection required!

## ✨ Features

- **🌙 Dark Theme**: Stylish dark interface with cyan accents and glowing effects
- **🎭 Stickman Animation**: Smooth fade-out animations as wrong guesses remove body parts
- **📱 Responsive Design**: Works perfectly on desktop, tablet, and mobile devices
- **👨‍💼 Admin Panel**: View active games with preset codes
- **🔐 Code-based Access**: Players enter unique codes to access specific games
- **⚡ Instant Feedback**: Real-time validation and smooth animations
- **🌐 Offline First**: Works completely offline - no server required!
- **🎯 Two Preset Games**: Ready-to-play games with unique codes

## 🚀 Quick Start

### No Installation Required!
Simply open any of the HTML files in your web browser - that's it!

1. **Download** all files to a folder on your computer
2. **Open** `test-offline.html` in your web browser to get started
3. **Play** immediately - no setup, no server, no database needed!

## 🎯 Game Codes

The game comes with two preset active games:

| Code      | Word/Phrase | Letters    |
|-----------|-------------|------------|
| `cadets1` | PURE LIGHT  | 9 letters m|
| `cadets2` | AMAL JYOTHI | 10 letters |

## 📁 File Structure

```
stickman-game/
├── index.html          # 🎯 Main entry point - code entry page for players
├── admin.html          # 👨‍💼 Admin panel - view active games
├── user.html           # 🎮 Main game interface
├── login.html          # 🔐 Admin authentication
├── test-offline.html   # 🧪 Testing page with instructions
└── README.md           # 📖 This documentation
```

## 🎮 How to Play

### For Admins:
1. Open `admin.html` in your browser
2. Login with default credentials (admin/password)
3. View the two active games with their codes
4. Share codes `cadets1` or `cadets2` with players

### For Players:
1. Open `index.html` in your browser
2. Enter either `cadets1` or `cadets2`
3. Start guessing letters to reveal the word/phrase
4. You have 6 wrong guesses before the stickman is complete!

## 🎯 Game Rules

1. **🎯 Objective**: Guess the secret word/phrase letter by letter
2. **❤️ Lives**: You have 6 wrong guesses (stickman body parts)
3. **🏆 Winning**: Reveal all letters before the stickman is complete
4. **💀 Losing**: Make 6 wrong guesses and the stickman is fully drawn
5. **📝 Spaces**: Spaces in phrases are automatically visible
6. **🔤 Letters Only**: Only guess letters A-Z

## ✨ Key Features

### 🎨 Visual Design
- **Dark Theme**: Easy on the eyes with professional styling
- **Glowing Effects**: Subtle animations and hover effects
- **Responsive Layout**: Adapts to any screen size
- **Modern Typography**: Clean, readable fonts

### 🎭 Game Mechanics
- **Smooth Animations**: Stickman parts fade out smoothly
- **Real-time Feedback**: Instant validation of guesses
- **Progress Tracking**: See wrong guesses and remaining parts
- **Game Over Modals**: Beautiful win/lose notifications

### 🌐 Offline Technology
- **No Server Required**: Pure client-side JavaScript
- **Local Storage**: Game state preserved in browser
- **Simulated Delays**: Realistic "server" response times
- **Fake Connection Status**: Maintains illusion of online system

## 🖥️ Browser Support

- ✅ **Chrome 60+**
- ✅ **Firefox 55+**
- ✅ **Safari 12+**
- ✅ **Edge 79+**
- ✅ **Mobile Browsers**

## 🔧 Technical Details

- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Storage**: Browser localStorage and sessionStorage
- **Animation**: CSS transitions and JavaScript canvas drawing
- **Responsive**: CSS Grid and Flexbox layouts
- **No Dependencies**: Pure vanilla JavaScript, no frameworks

## 🎯 Perfect For

- **🏫 Classrooms**: No internet required
- **🎪 Events**: Quick setup, no technical knowledge needed
- **🏠 Home Use**: Family game nights
- **📱 Mobile Play**: Works on any device
- **🎮 Demos**: Showcase web development skills

## 🐛 Troubleshooting

### Common Issues

**Game code not working**
- Make sure you're using `cadets1` or `cadets2` (lowercase)
- Check that you're entering the code correctly
- Try refreshing the page and entering the code again

**Game not loading**
- Ensure JavaScript is enabled in your browser
- Try opening the files in a different browser
- Check browser console for any error messages

**Stickman not drawing**
- Make sure your browser supports HTML5 Canvas
- Try refreshing the page
- Check if browser has hardware acceleration enabled

## 🎮 Game Tips

- **Strategy**: Start with common vowels (A, E, I, O, U)
- **Common Letters**: Try frequent consonants (R, S, T, L, N)
- **Word Patterns**: Look for common letter combinations
- **Phrase Clues**: Spaces are visible, use them as hints

## 📝 License

This project is open source and available under the MIT License.

---

**🎮 Ready to Play?** Open `test-offline.html` and start your stickman guessing adventure!
