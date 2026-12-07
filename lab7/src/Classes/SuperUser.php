<?php
declare(strict_types=1);

namespace App\Classes;

/**
 * Класс суперпользователя, наследующий User.
 *
 * Добавляет свойство role и переопределяет конструктор и showInfo().
 */
class SuperUser extends User
{
    /**
     * Роль суперпользователя.
     *
     * @var string
     */
    public string $role;

    /**
     * Конструктор суперпользователя.
     *
     * Принимает четвёртым параметром значение для свойства role
     * и вызывает родительский конструктор с первыми тремя параметрами.
     *
     * @param string $name     Имя пользователя.
     * @param string $login    Логин пользователя.
     * @param string $password Пароль пользователя.
     * @param string $role     Роль суперпользователя.
     */
    public function __construct(
        string $name,
        string $login,
        string $password,
        string $role,
    ) {
        parent::__construct($name, $login, $password);
        $this->role = $role;
    }

    /**
     * Выводит информацию о суперпользователе, включая роль.
     *
     * @return void
     */
    public function showInfo(): void
    {
        parent::showInfo();
        echo 'Роль: ' . htmlspecialchars($this->role) . '<br>';
    }
}
