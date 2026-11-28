<?php

class Storage {
    private static $filePath = __DIR__ . '/../data/games.json';

    /**
     * Load the game list from JSON file.
     * @return array
     */
    public static function loadGames() {
        if (!file_exists(self::$filePath)) {
            return [];
        }
        $json = file_get_contents(self::$filePath);
        return json_decode($json, true) ?: [];
    }

    /**
     * Save the game list to JSON file.
     * @param array $games
     */
    public static function saveGames($games) {
        $json = json_encode($games, JSON_PRETTY_PRINT);
        file_put_contents(self::$filePath, $json);
    }
}
