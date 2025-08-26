# 🃏 Memory Game (Terminal-Based)

A simple, two-player memory game built using object-oriented PHP. The game is designed to be played from the command line interface (CLI).

---

## 🎯 Features

- **Object-Oriented Design**: The game logic is encapsulated in three main classes: `Card`, `Player`, and `MemoryGame`.
- **Two-Player Gameplay**: Players take turns flipping two cards to find a match.
- **Visual Board**: The board displays cards as "Kartu X" for face-down cards and shows the `Color Shape` for face-up cards.
- **Turn-Based Logic**: If a match is found, the current player gets a point and another turn. If not, the cards are flipped back down, and the turn switches to the next player.
- **Game State Tracking**: The game keeps track of player scores and determines the winner (or if it's a tie) when all cards have been matched.
- **Interactive CLI**: The game prompts the user for input directly in the terminal to select cards to flip.

---

## 🚀 How to Run

### ⚙️ Prerequisites

- **PHP**: Make sure you have PHP installed on your system. This project was developed and tested on a PHP CLI environment.

### 💻 Execution

1.  **Save the file**: Save the provided code as a `.php` file (e.g., `memory_game.php`).
2.  **Open your terminal**: Navigate to the directory where you saved the file.
3.  **Run the command**: Execute the following command in your terminal:

    ```bash
    php memory_game.php
    ```

4.  **Play the game**: Follow the on-screen instructions to enter the numbers of the cards you wish to flip.

---

## ⚠️ Important Notes

This game is **not** designed to be run on a web server or in a browser. It uses terminal-specific functions like `readline()` and `fgets(STDIN)` to handle user input directly from the command line. Attempting to run it through a browser will result in errors.

---

## 📜 Code Structure

- **`Card` Class**: Manages the color, shape, and state (face up/down) of a single card.
- **`Player` Class**: Manages a player's name and score.
- **`MemoryGame` Class**: The main class that handles all game logic, including initializing the board, managing player turns, flipping cards, and checking for matches.

Feel free to contribute or modify the code to add new features!
