<?php

class UI {
    /**
     * Apply GTA VI-style styling to a form.
     * @param Form $form
     */
    public static function applyGtaStyle($form) {
        // Set dark background
        $form->getContainer()->setStyle('background-color', '#121212');

        // Apply glass effect to panels
        foreach ($form->getComponentsByType('Panel') as $panel) {
            $panel->setStyle('background-color', 'rgba(20, 20, 40, 0.7)');
            $panel->setStyle('border', '1px solid rgba(100, 100, 200, 0.3)');
        }

        // Style buttons
        foreach ($form->getComponentsByType('Button') as $button) {
            $button->setStyle('background-color', '#6e48aa');
            $button->setStyle('color', 'white');
            $button->setStyle('border', 'none');
            $button->setStyle('border-radius', '4px');
            $button->setStyle('padding', '10px 20px');
        }
    }

    /**
     * Update the status of a game in the UI.
     * @param int $index
     * @param bool $isRunning
     */
    public static function updateGameStatus($index, $isRunning) {
        $form = MainForm::getInstance();
        $gamePanel = $form->getComponent('gamePanel_' . $index);
        if ($gamePanel) {
            $statusLabel = $gamePanel->getComponent('statusLabel');
            if ($isRunning) {
                $statusLabel->setText('Запущена');
                $statusLabel->setStyle('color', '#00ff9d');
            } else {
                $statusLabel->setText('Не запущена');
                $statusLabel->setStyle('color', '#ff3e3e');
            }
        }
    }

    /**
     * Create a game card component.
     * @param array $game
     * @param int $index
     * @return Panel
     */
    public static function createGameCard($game, $index) {
        $panel = new Panel();
        $panel->setSize(200, 250);
        $panel->setStyle('background-color', 'rgba(30, 30, 50, 0.7)');
        $panel->setStyle('border-radius', '8px');
        $panel->setStyle('margin', '10px');
        $panel->setName('gamePanel_' . $index);

        // Game cover
        $cover = new Image();
        $cover->setSize(200, 150);
        $cover->setStyle('border-radius', '8px 8px 0 0');
        if ($game['coverPath'] && file_exists($game['coverPath'])) {
            $cover->setImage($game['coverPath']);
        } else {
            $cover->setImage(__DIR__ . '/../images/default_cover.png');
        }
        $panel->add($cover);

        // Game name
        $nameLabel = new Label();
        $nameLabel->setText($game['name']);
        $nameLabel->setStyle('color', 'white');
        $nameLabel->setStyle('font-weight', 'bold');
        $nameLabel->setPosition(10, 160);
        $panel->add($nameLabel);

        // Game status
        $statusLabel = new Label();
        $statusLabel->setName('statusLabel');
        $statusLabel->setText($game['isRunning'] ? 'Запущена' : 'Не запущена');
        $statusLabel->setStyle('color', $game['isRunning'] ? '#00ff9d' : '#ff3e3e');
        $statusLabel->setPosition(10, 180);
        $panel->add($statusLabel);

        // Play button
        $playButton = new Button();
        $playButton->setText('PLAY');
        $playButton->setStyle('background-color', '#6e48aa');
        $playButton->setStyle('color', 'white');
        $playButton->setStyle('border', 'none');
        $playButton->setStyle('border-radius', '4px');
        $playButton->setPosition(10, 210);
        $playButton->on('click', function () use ($index) {
            $gameManager = new GameManager();
            $gameManager->launchGame($index);
        });
        $panel->add($playButton);

        return $panel;
    }
}
