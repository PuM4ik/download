<?php

class AddGameForm extends Form {
    public function __construct() {
        parent::__construct();
        $this->initUI();
    }

    private function initUI() {
        // Set form properties
        $this->setTitle('Добавить игру');
        $this->setSize(500, 400);
        $this->setStyle('background-color', '#1e1e2c');

        // Apply GTA VI styling
        UI::applyGtaStyle($this);

        // Game name input
        $nameLabel = new Label();
        $nameLabel->setText('Название игры:');
        $nameLabel->setStyle('color', 'white');
        $nameLabel->setPosition(20, 20);
        $this->add($nameLabel);

        $nameInput = new TextField();
        $nameInput->setName('nameInput');
        $nameInput->setSize(400, 30);
        $nameInput->setPosition(20, 50);
        $this->add($nameInput);

        // EXE path input
        $exeLabel = new Label();
        $exeLabel->setText('Путь к EXE-файлу:');
        $exeLabel->setStyle('color', 'white');
        $exeLabel->setPosition(20, 100);
        $this->add($exeLabel);

        $exeInput = new TextField();
        $exeInput->setName('exeInput');
        $exeInput->setSize(300, 30);
        $exeInput->setPosition(20, 130);
        $this->add($exeInput);

        $browseButton = new Button();
        $browseButton->setText('Обзор...');
        $browseButton->setSize(80, 30);
        $browseButton->setPosition(330, 130);
        $browseButton->on('click', function () {
            $fileDialog = new FileDialog();
            $fileDialog->setFilter('Executable Files (*.exe)|*.exe');
            if ($fileDialog->execute()) {
                $exeInput = $this->getComponent('exeInput');
                $exeInput->setText($fileDialog->getFileName());
            }
        });
        $this->add($browseButton);

        // Cover image input
        $coverLabel = new Label();
        $coverLabel->setText('Обложка игры:');
        $coverLabel->setStyle('color', 'white');
        $coverLabel->setPosition(20, 180);
        $this->add($coverLabel);

        $coverInput = new TextField();
        $coverInput->setName('coverInput');
        $coverInput->setSize(300, 30);
        $coverInput->setPosition(20, 210);
        $this->add($coverInput);

        $coverBrowseButton = new Button();
        $coverBrowseButton->setText('Обзор...');
        $coverBrowseButton->setSize(80, 30);
        $coverBrowseButton->setPosition(330, 210);
        $coverBrowseButton->on('click', function () {
            $fileDialog = new FileDialog();
            $fileDialog->setFilter('Image Files (*.png;*.jpg)|*.png;*.jpg');
            if ($fileDialog->execute()) {
                $coverInput = $this->getComponent('coverInput');
                $coverInput->setText($fileDialog->getFileName());
            }
        });
        $this->add($coverBrowseButton);

        // Add game button
        $addButton = new Button();
        $addButton->setText('Добавить');
        $addButton->setSize(150, 40);
        $addButton->setPosition(175, 300);
        $addButton->setStyle('background-color', '#6e48aa');
        $addButton->setStyle('color', 'white');
        $addButton->on('click', function () {
            $name = $this->getComponent('nameInput')->getText();
            $exePath = $this->getComponent('exeInput')->getText();
            $coverPath = $this->getComponent('coverInput')->getText();

            if ($name && $exePath) {
                $gameManager = new GameManager();
                $gameManager->addGame($name, $exePath, $coverPath);
                $this->close();
                MainForm::getInstance()->loadGames(
                    MainForm::getInstance()->getComponentByName('contentPanel')->getComponentByName('gamesContainer')
                );
            } else {
                MessageBox::show('Заполните все поля!', 'Ошибка');
            }
        });
        $this->add($addButton);
    }
}
