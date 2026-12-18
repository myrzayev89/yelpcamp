<?php


namespace core;


// Bütün controller-lərin ana sinfi: ümumi işləri (model, view, meta) burada edirik
abstract class Controller
{

    // View-a ötürüləcək məlumatlar
    public array $data = [];
    // Səhifənin başlığı, təsviri və açar sözləri
    public array $meta = [];
    // Şablonun (layout) adı; false — şablonsuz göstər
    /** @var false|string */
    public $layout = '';
    // View faylının adı (boşdursa action-un adı götürülür)
    public string $view = '';
    // Bu controller-in modeli
    public object $model;


    // $route — Router-in tapdığı marşrut (controller, action, admin_prefix)
    // Cari marşrut (controller, action, admin_prefix)
    public $route = [];

    public function __construct($route = [])
    {
        $this->route = $route;
    }

    // Controller-ə uyğun modeli tapıb yaradır (məs. MainController → app\models\Main)
    public function getModel()
    {
        $model = 'app\models\\' . $this->route['admin_prefix'] . $this->route['controller'];
        // Belə model sinfi varsa, obyektini yaradırıq
        if (class_exists($model)) {
            $this->model = new $model();
        }
    }

    // View-u (səhifəni) ekrana çıxarır
    public function getView()
    {
        // View adı verilməyibsə, action-un adını götürürük
        $this->view = $this->view ?: $this->route['action'];
        (new View($this->route, $this->layout, $this->view, $this->meta))->render($this->data);
    }

    // View-a göndəriləcək məlumatları yadda saxlayır
    public function set($data)
    {
        $this->data = $data;
    }

    // Səhifənin başlığını, təsvirini və açar sözlərini təyin edir
    public function setMeta($title = '', $description = '', $keywords = '')
    {
        $this->meta = [
            'title' => $title,
            'description' => $description,
            'keywords' => $keywords,
        ];
    }
}
