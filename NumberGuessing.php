<?php
class NumberGuessing
{
    private int $secretnumber;
    private int $attempts = 0;
    private int $chances;
    private string $level;

    private float $starttime;
    public function start()
    {
        $this->showWelcome();
        $this->showLevel();
        $this->secretnumber = rand(1, 100);
        $this->starttime = microtime(true);
        $this->play();
    }
    private function showWelcome()
    {
        echo PHP_EOL . "hello welcome to number guessing game " . PHP_EOL;
        echo str_repeat('-',20);
    }
    private function showLevel()
    {
        echo PHP_EOL . "choose 1 for easy level " . PHP_EOL;
        echo PHP_EOL . "choose 2 for medium  level " . PHP_EOL;
        echo PHP_EOL . "choose 3 for hard level \n" . PHP_EOL;
        
        $choice = $this->getInput("please select the level \n");
        switch ($choice) {
                case 1:
            case '1':
        
                $this->level = 'easy';
                $this->chances = 15;
                break;
            case '2':
            case 2:
                $this->level = 'medium';
                $this->chances = '10';
                break;
            case '3':
            case 3:
                $this->level = 'hard';
                $this->chances = 5;
                break;
            default:
                $this->level = 'medium';
                $this->chances = 10;
        }
        echo PHP_EOL . "congrats!!! you have choosed {$this->level} level " . PHP_EOL;
        echo "you have {$this->chances} chances" . PHP_EOL;
        echo str_repeat('-', 30)."\n";
    }
    private function play()
    {
        while ($this->chances > 0) {
            $guess = $this->getInput("enter your guese ");
            echo str_repeat('-', 20)."\n";
            if (!is_numeric($guess)) {
                echo "please ente a valid option";
                continue;
            }
            $guess = (int)$guess;
            $this->attempts++;
            $this->chances--;

            if ($this->checkguess($guess)) {
                return;
            }
            $this->giveHint($guess);
        }
        $this->gameOver();
    }
    private function checkguess($guess)
    {
        if ($guess === $this->secretnumber) {
            $timeTaken = round(microtime(true - $this->starttime, 2));
            echo "\n congrats  {$this->secretnumber} is the secrete number \n ";
            echo "you have attempted {$this->attempts} times in {this->timeTaken} seconds";
            $this->saveHighScore();
            return true;
        }
        return false;
    }
    private function giveHint($guess)
    {
        if ($guess < $this->secretnumber) {
            echo "\n\n hint the number is greater than $guess \n you have remained with {$this->chances} ";
            echo str_repeat('*-', 20);
        }else 
        echo "\n\n hint the number is smaller than $guess \n you have remained with {$this->chances} \n";
        echo str_repeat('*-', 20)."\n";
    }
    private function saveHighScore()
    {
        $file = 'scores.json';
        $data = file_exists($file) ? json_decode(file_get_contents($file), true) : [];
         if (!isset($data[$this->level]) || $this->attempts < $data[$this->level]) {
            $data[$this->level] = $this->attempts;
            file_put_contents($file, json_encode($data), JSON_PRETTY_PRINT);
            echo "new high score {$this->level} \n";
        }
        echo "best scores {$this->level} ";
    }
    private function gameOver()
    {
        echo "game over";
        echo "the number was {$this->secretnumber}";
    }
    private function getInput(string $prompt)
    {
        echo $prompt;
        return trim(fgets(STDIN));
    }
}
$game = new NumberGuessing();
$game->start();
