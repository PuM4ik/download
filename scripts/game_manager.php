<?php

class GameManager {
    private $games = [];

    public function __construct() {
        $this->games = Storage::loadGames();
    }

    /**
     * Add a new game to the library.
     * @param string $name
     * @param string $exePath
     * @param string $coverPath
     */
    public function addGame($name, $exePath, $coverPath = '') {
        $this->games[] = [
            'name' => $name,
            'exePath' => $exePath,
            'coverPath' => $coverPath,
            'lastPlayed' => null,
            'isRunning' => false
        ];
        $this->save();
    }

    /**
     * Remove a game from the library.
     * @param int $index
     */
    public function removeGame($index) {
        if (isset($this->games[$index])) {
            unset($this->games[$index]);
            $this->games = array_values($this->games); // Re-index array
            $this->save();
        }
    }

    /**
     * Launch a game by its index.
     * @param int $index
     */
    public function launchGame($index) {
        if (isset($this->games[$index])) {
            $game = &$this->games[$index];
            $game['isRunning'] = true;
            $game['lastPlayed'] = date('Y-m-d H:i:s');
            $this->save();

            // Launch the game using ProcessBuilder (DevelNext compatibility)
            $process = new ProcessBuilder([$game['exePath']]);
            $process->start();

            // Update UI after launch
            UI::updateGameStatus($index, true);
        }
    }

    /**
     * Stop a game (called when the game process exits).
     * @param int $index
     */
    public function stopGame($index) {
        if (isset($this->games[$index])) {
            $this->games[$index]['isRunning'] = false;
            $this->save();
            UI::updateGameStatus($index, false);
        }
    }

    /**
     * Get all games.
     * @return array
     */
    public function getGames() {
        return $this->games;
    }

    /**
     * Save the game list.
     */
    private function save() {
        Storage::saveGames($this->games);
    }
}
