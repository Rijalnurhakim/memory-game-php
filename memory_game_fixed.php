<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memory Game - Fixed Version</title>
</head>

<body>
    <?php
    class Card
    {
        private $color;
        private $shape;
        private $isFaceUp;

        public function __construct($color, $shape)
        {
            $this->color = $color;
            $this->shape = $shape;
            $this->isFaceUp = false;
        }

        public function getColor()
        {
            return $this->color;
        }

        public function getShape()
        {
            return $this->shape;
        }

        public function isFaceUp()
        {
            return $this->isFaceUp;
        }

        public function flip()
        {
            $this->isFaceUp = !$this->isFaceUp;
        }

        public function __toString()
        {
            return $this->color . ' ' . $this->shape;
        }
    }

    class Player
    {
        private $name;
        private $score;

        public function __construct($name)
        {
            $this->name = $name;
            $this->score = 0;
        }

        public function getName()
        {
            return $this->name;
        }

        public function getScore()
        {
            return $this->score;
        }

        public function incrementScore()
        {
            $this->score++;
        }
    }

    class MemoryGame
    {
        private $players;
        private $currentPlayerIndex;
        private $cards;
        private $flippedCards;
        private $gameOver;

        public function __construct($playerNames)
        {
            $this->players = array_map(function ($name) {
                return new Player($name);
            }, $playerNames);

            $this->currentPlayerIndex = 0;
            $this->flippedCards = [];
            $this->gameOver = false;
            $this->initializeCards();
        }

        private function initializeCards()
        {
            $colors = ['Red', 'Blue', 'Green', 'Yellow'];
            $shapes = ['Square', 'Circle', 'Triangle', 'Oval'];

            $this->cards = [];

            // Create all possible card combinations (16 unique cards)
            foreach ($colors as $color) {
                foreach ($shapes as $shape) {
                    $this->cards[] = new Card($color, $shape);
                    $this->cards[] = new Card($color, $shape); // Add the pair
                }
            }

            // Shuffle the cards
            shuffle($this->cards);
        }

        public function getCurrentPlayer()
        {
            return $this->players[$this->currentPlayerIndex];
        }

        public function getCards()
        {
            return $this->cards;
        }

        public function isGameOver()
        {
            return $this->gameOver;
        }

        public function flipCard($index)
        {
            if ($this->gameOver || count($this->flippedCards) >= 2 || $this->cards[$index]->isFaceUp()) {
                return false;
            }

            $this->cards[$index]->flip();
            $this->flippedCards[] = $index;

            // Show the card immediately after flipping
            echo "\n" . $this->getCurrentPlayer()->getName() . " membuka kartu " . ($index + 1) . ": " . $this->cards[$index] . "\n";
            $this->displayBoard();

            if (count($this->flippedCards) === 2) {
                // Show both cards for 1 second before checking match
                echo "\nMenunggu 1 detik untuk melihat kedua kartu...\n";
                sleep(1);

                $this->checkForMatch();
            }

            return true;
        }

        private function checkForMatch()
        {
            $card1 = $this->cards[$this->flippedCards[0]];
            $card2 = $this->cards[$this->flippedCards[1]];

            if ($card1->getColor() === $card2->getColor() && $card1->getShape() === $card2->getShape()) {
                // Match found
                echo "\n🎉 COCOK! " . $this->getCurrentPlayer()->getName() . " mendapat 1 poin!\n";
                $this->getCurrentPlayer()->incrementScore();

                // Check if game is over
                $this->gameOver = $this->allCardsMatched();

                if (!$this->gameOver) {
                    echo "\n" . $this->getCurrentPlayer()->getName() . " mendapat giliran lagi!\n";
                }
            } else {
                // No match, flip cards back
                echo "\n❌ Tidak cocok! Kartu akan ditutup kembali.\n";
                $card1->flip();
                $card2->flip();

                // Switch to next player with visual separator
                $this->switchPlayer();
            }

            $this->flippedCards = [];
        }

        private function switchPlayer()
        {
            $this->currentPlayerIndex = ($this->currentPlayerIndex + 1) % count($this->players);

            // Visual separator for player change
            echo "\n" . str_repeat("=", 60) . "\n";
            echo "🔄 PERGANTIAN PEMAIN\n";
            echo str_repeat("=", 60) . "\n";
            echo "Sekarang giliran: " . $this->getCurrentPlayer()->getName() . "\n";
            echo str_repeat("=", 60) . "\n\n";
        }

        private function allCardsMatched()
        {
            foreach ($this->cards as $card) {
                if (!$card->isFaceUp()) {
                    return false;
                }
            }
            return true;
        }

        public function getWinner()
        {
            if (!$this->gameOver) {
                return null;
            }

            $winner = $this->players[0];
            $isTie = false;

            for ($i = 1; $i < count($this->players); $i++) {
                if ($this->players[$i]->getScore() > $winner->getScore()) {
                    $winner = $this->players[$i];
                    $isTie = false;
                } elseif ($this->players[$i]->getScore() === $winner->getScore()) {
                    $isTie = true;
                }
            }

            return $isTie ? null : $winner;
        }

        public function displayBoard()
        {
            echo "\n📊 STATUS PERMAINAN:\n";
            echo "Pemain saat ini: " . $this->getCurrentPlayer()->getName() . "\n";
            echo "Skor:\n";
            foreach ($this->players as $player) {
                echo "  🏆 " . $player->getName() . ": " . $player->getScore() . " pasang\n";
            }
            echo "\n🎴 PAPAN PERMAINAN:\n";

            $board = "";
            for ($i = 0; $i < count($this->cards); $i++) {
                $card = $this->cards[$i];

                if ($card->isFaceUp()) {
                    $board .= sprintf("[%-12s]", $card);
                } else {
                    $board .= sprintf("[%-12s]", "Kartu " . ($i + 1));
                }

                if (($i + 1) % 4 === 0) {
                    $board .= "\n";
                } else {
                    $board .= " ";
                }
            }
            echo $board . "\n";
        }

        public function displayWelcome()
        {
            echo str_repeat("*", 60) . "\n";
            echo "🎮 SELAMAT DATANG DI MEMORY GAME! 🎮\n";
            echo str_repeat("*", 60) . "\n";
            echo "Pemain:\n";
            foreach ($this->players as $player) {
                echo "  👤 " . $player->getName() . "\n";
            }
            echo "\nCara bermain:\n";
            echo "1. Pilih nomor kartu (1-32) untuk membuka kartu\n";
            echo "2. Cari pasangan kartu yang sama (warna dan bentuk)\n";
            echo "3. Jika cocok, Anda mendapat poin dan giliran lagi\n";
            echo "4. Jika tidak cocok, giliran berpindah ke pemain lain\n";
            echo "5. Pemain dengan poin terbanyak menang!\n";
            echo str_repeat("*", 60) . "\n\n";
        }
    }

    // Game simulation
    $game = new MemoryGame(['Pemain 1', 'Pemain 2']);
    $game->displayWelcome();

    // Simple simulation of the game
    while (!$game->isGameOver()) {
        $game->displayBoard();

        // Get input from user
        echo "Masukkan nomor kartu yang ingin dibuka (1-" . count($game->getCards()) . "): ";
        $input = trim(fgets(STDIN));
        $cardNumber = (int)$input;

        if ($cardNumber >= 1 && $cardNumber <= count($game->getCards())) {
            $index = $cardNumber - 1;
            if (!$game->flipCard($index)) {
                echo "\n❌ Gerakan tidak valid atau kartu sudah terbuka. Coba lagi.\n";
            }
        } else {
            echo "\n❌ Input tidak valid. Masukkan angka antara 1 dan " . count($game->getCards()) . ".\n";
        }

        // Add a small pause for better readability
        // if (!$game->isGameOver()) {
        //     echo "\nTekan Enter untuk melanjutkan...";
        //     fgets(STDIN);
        // }
    }

    // Game over
    echo "\n" . str_repeat("🎊", 20) . "\n";
    echo "🏁 PERMAINAN SELESAI! 🏁\n";
    echo str_repeat("🎊", 20) . "\n";

    $game->displayBoard();
    $winner = $game->getWinner();

    if ($winner) {
        echo "\n🏆 " . $winner->getName() . " MENANG dengan " . $winner->getScore() . " pasang! 🏆\n";
    } else {
        echo "\n🤝 PERMAINAN SERI! 🤝\n";
    }

    echo str_repeat("🎊", 20) . "\n";
    ?>
</body>

</html>