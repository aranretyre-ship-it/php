<?php
declare(strict_types=1);

namespace App\Classes;

/**
 * Класс пользователя.
 *
 * Хранит имя, логин и пароль пользователя, предоставляет метод
 * вывода информации и деструктор с сообщением об удалении.
 */
class User
{
    /**
     * Конструктор с продвижением параметров до свойств.
     *
     * @param string $name  Имя пользователя.
     * @param string $login Логин пользователя.
     * @param string $password Пароль пользователя.
     */
    public function __construct(
        public string $name,
        public string $login,
        private string $password,
    ) {
    }

    /**
     * Выводит информацию о пользователе.
     *
     * @return void
     */
    public function showInfo(): void
    {
        echo 'Имя: ' . htmlspecialchars($this->name) . '<br>';
        echo 'Логин: ' . htmlspecialchars($this->login) . '<br>';
        echo 'Пароль: ******<br>';
    }

    /**
     * Деструктор. Выводит строку об удалении пользователя.
     *
     * @return void
     */
    public function __destruct()
    {
        echo 'Пользователь [' . $this->login . "] удален.<br>";
    }
}
