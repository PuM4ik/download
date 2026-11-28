<?php

class MainForm extends Form {
    private static $instance = null;
    private $gameManager;

    public function __construct() {
        parent::__construct();
        self::$instance = $this;
        $this->gameManager = new GameManager();
        $this->initUI();
    }

    public static function getInstance() {
        return self::$instance;
    }

    private function initUI() {
        // Set form properties
        $this->setTitle('Game Launcher');
        $this->setSize(1200, 800);
        $this->setStyle('background-color', '#121212');

        // Apply GTA VI styling
        UI::applyGtaStyle($this);

        // Logo
        $logo = new Image();
        $logo->setImage(__DIR__ . '/../images/logo.png');
        $logo->setSize(200, 60);
        $logo->setPosition(20, 20);
        $this->add($logo);

        // Sidebar
        $sidebar = new Panel();
        $sidebar->setSize(200, 700);
        $sidebar->setPosition(20, 100);
        $sidebar->setStyle('background-color', 'rgba(20, 20, 40, 0.7)');
        $sidebar->setStyle('border-radius', '8px');
        $this->add($sidebar);

        // Sidebar buttons
        $libraryButton = new Button();
        $libraryButton->setText('Моя библиотека');
        $libraryButton->setSize(180, 40);
        $libraryButton->setPosition(10, 20);
        $libraryButton->setStyle('background-color', '#6e48aa');
        $libraryButton->setStyle('color', 'white');
        $sidebar->add($libraryButton);

        $recentButton = new Button();
        $recentButton->setText('Недавно запущенные');
        $recentButton->setSize(180, 40);
        $recentButton->setPosition(10, 70);
        $recentButton->setStyle('background-color', 'rgba(100, 100, 200, 0.3)');
        $recentButton->setStyle('color', 'white');
        $sidebar->add($recentButton);

        $settingsButton = new Button();
        $settingsButton->setText('Настройки');
        $settingsButton->setSize(180, 40);
        $settingsButton->setPosition(10, 120);
        $settingsButton->setStyle('background-color', 'rgba(100, 100, 200, 0.3)');
        $settingsButton->setStyle('color', 'white');
        $sidebar->add($settingsButton);

        // Main content panel
        $contentPanel = new Panel();
        $contentPanel->setSize(900, 700);
        $contentPanel->setPosition(240, 100);
        $contentPanel->setStyle('background-color', 'rgba(30, 30, 50, 0.5)');
        $contentPanel->setStyle('border-radius', '8px');
        $this->add($contentPanel);

        // Welcome panel
        $welcomePanel = new Panel();
        $welcomePanel->setSize(860, 200);
        $welcomePanel->setPosition(20, 20);
        $welcomePanel->setStyle('background-color', 'rgba(40, 40, 60, 0.7)');
        $welcomePanel->setStyle('border-radius', '8px');
        $contentPanel->add($welcomePanel);

        $welcomeLabel = new Label();
        $welcomeLabel->setText('Добро пожаловать в Game Launcher!');
        $welcomeLabel->setStyle('color', 'white');
        $welcomeLabel->setStyle('font-size', '24px');
        $welcomeLabel->setPosition(20, 20);
        $welcomePanel->add($welcomeLabel);

        $addGameButton = new Button();
        $addGameButton->setText('Добавить игру');
        $addGameButton->setSize(150, 40);
        $addGameButton->setPosition(20, 100);
        $addGameButton->setStyle('background-color', '#6e48aa');
        $addGameButton->setStyle('color', 'white');
        $addGameButton->on('click', function () {
            $addGameForm = new AddGameForm();
            $addGameForm->show();
        });
        $welcomePanel->add($addGameButton);

        // Game library panel
        $libraryPanel = new Panel();
        $libraryPanel->setSize(860, 450);
        $libraryPanel->setPosition(20, 240);
        $libraryPanel->setStyle('background-color', 'rgba(30, 30, 50, 0.5)');
        $libraryPanel->setStyle('border-radius', '8px');
        $contentPanel->add($libraryPanel);

        $libraryLabel = new Label();
        $libraryLabel->setText('Моя библиотека');
        $libraryLabel->setStyle('color', 'white');
        $libraryLabel->setStyle('font-size', '18px');
        $libraryLabel->setPosition(20, 20);
        $libraryPanel->add($libraryLabel);

        // Game cards container
        $gamesContainer = new Panel();
        $gamesContainer->setSize(820, 380);
        $gamesContainer->setPosition(20, 60);
        $gamesContainer->setStyle('overflow', 'auto');
        $libraryPanel->add($gamesContainer);

        // Load games
        $this->loadGames($gamesContainer);
    }

    /**
     * Load games into the games container.
     * @param Panel $container
     */
    public function loadGames($container) {
        $games = $this->gameManager->getGames();
        $x = 0;
        $y = 0;
        foreach ($games as $index => $game) {
            $gameCard = UI::createGameCard($game, $index);
            $gameCard->setPosition($x, $y);
            $container->add($gameCard);
            $x += 220;
            if ($x > 600) {
                $x = 0;
                $y += 270;
            }
        }
    }
}
