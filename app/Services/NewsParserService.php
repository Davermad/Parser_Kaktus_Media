<?php
// Класс для парсинга данных с новостного сайта
declare(strict_types=1);

namespace App\Services;

use App\Classes\News;
use Symfony\Component\DomCrawler\Crawler;
use GuzzleHttp\Client;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class NewsParserService {
     /**
      * @param Client $httpClient HTTP-клиент для запросов
      * @param string $baseUrl Адрес сайта Кактуса, откуда парсятся данные
      */
     public function __construct(
        private $httpClient = new Client(['verify' => false]),
        private string $baseUrl = 'https://kaktus.media/'
     )
     {
        // Конструктор для класса NewsParserService
     }
      /**
     * Основной метод для парсинга новостей с сайта
     * @param string $targetDate Дата, за которую нужно спарсить новости
     * @return array Массив объектов News
     */

     public function parseNews(?string $targetDate = null): array
    {
        $newsList = [];

        $url = $this->baseUrl;
        $queryParams = [
            'lable' => 8,
            'order' => 'time'
        ];

        // Обработка даты, если ее передали
        if ($targetDate) {
            try {
                $parsedDate = Carbon::parse($targetDate)->format('Y-m-d');
                $queryParams['date'] = $parsedDate;
            } catch (\Exception $e) {
                Log::warning("Некорректный формат даты для парсинга Kaktus.media: " . $targetDate . ". Дата не будет применена. Ошибка: " . $e->getMessage());
            }
        } else {
            // Если дата не указана, то добавляем текущую дату для Фильтрации
            $queryParams['date'] = Carbon::now('Asia/Bishkek')->format('Y-m-d');
        }

        // Собираем итоговый url со всеми параметрами
        $url .= '?' . http_build_query($queryParams);

        try {
            // GET запрос на сайт
            $response = $this->httpClient->request('GET', $url);
            $html = (string) $response->getBody();
            // Передача html в парсер
            $crawler = new Crawler($html);

            //  Поиск каждого блока с новостью
            $crawler->filter('div.Tag--article')->each(function (Crawler $node) use (&$newsList, $url) {
                // Извлекаем дату новости из URL, который мы использовали для запроса
                $urlParts = parse_url($url);
                parse_str($urlParts['query'], $query);
                $newsDate = $query['date'] ?? Carbon::now('Asia/Bishkek')->format('Y-m-d');

                // Получаем заголовок и ссылку на статью
                $titleNode = $node->filter('a.ArticleItem--name');
                if ($titleNode->count() === 0) {

                    return;
                }

                $title = trim($titleNode->text());
                $itemUrl = $titleNode->attr('href');

                // Делаем полную ссылку, если она относительная
                if (strpos($itemUrl, 'http') !== 0) {
                    $itemUrl = 'https://kaktus.media' . $itemUrl;
                }

                // Поиск картинки внутри блока
                $image = null;
                $imageNode = $node->filter('a.ArticleItem--image img');
                if ($imageNode->count() > 0) {
                    $image = $imageNode->attr('src');
                    if (strpos($image, 'http') !== 0 && $image !== '') {
                        $image = 'https://kaktus.media' . $image;
                    }
                }

                // Добавление объекта News в массив
                $newsList[] = new News($newsDate, $title, $itemUrl, $image);
            });

        } catch (\Exception $e) {
            Log::error("Ошибка при парсинге Kaktus.media: " . $e->getMessage() . ". URL: " . $url);
        }

        return $newsList;
     }
}