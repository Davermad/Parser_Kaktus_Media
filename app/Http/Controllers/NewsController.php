<?php

namespace App\Http\Controllers;

use App\Classes\News;
use App\Services\NewsParserService;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    /**
     * Контроллер для отображения новостей
     * @param NewsParserService $newsParserService Сервис для парсинга новостей
     */
    public function __construct(
        protected NewsParserService $newsParserService
    )
    {
        // Конструктор для класса NewsController
    }
     /**
     * Отображает страницу новостей с возможностью фильтрации и поиска.
     * @param Request $request Объект запроса, содержащий данные фильтрации/поиска.
     * @return \Illuminate\View\View Представление
     */

     public function index(Request $request)
    {
        $filterDate = $request->input('date'); // Дата для фильтрации 
        $searchQuery = $request->input('search'); // Строка для поиска по заголовку

        //Получаем список новостей с помощью парсера для конкретной даты
        $allNews = $this->newsParserService->parseNews($filterDate);
        $filteredNews = $allNews; // Изначально все новости, полученные для заданной даты

        //Фильтруем новости по заголовку, если он задан
        if ($searchQuery) {
            $searchQueryLower = mb_strtolower($searchQuery, 'UTF-8');
            $filteredNews = array_filter($filteredNews, function (News $news) use ($searchQueryLower) {
                return mb_strpos(mb_strtolower($news->title, 'UTF-8'), $searchQueryLower) !== false;
            });
        }

        //Возвращаем шаблон и передаём в него фильтрованные данные
        return view('news', compact('filteredNews', 'filterDate', 'searchQuery'));
    }
}
