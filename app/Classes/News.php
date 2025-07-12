<?php
// Класс для новостей News
declare(strict_types=1);

namespace App\Classes;

class News {
    /**
     * Конструктор класса News.
     * @param string $date Дата публикации новости.
     * @param string $title Заголовок новости.
     * @param string $url Ссылка на новость.
     * @param ?string $image Ссылка на изображение новости (необязательно).
     */

    public function __construct(
        public string $date,
        public string $title,
        public string $url,
        public ?string $image
    ) {
        //Конструктор для класса News"
    }

}

