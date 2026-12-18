<?php


namespace core;


use RedBeanPHP\R;

// Görünüş (View): view faylını və şablonu (layout) birləşdirib səhifəni çıxarır
class View
{

    // View faylının hazır HTML-i (şablonun içində göstərilir)
    public string $content = '';

    public $route;       // cari marşrut
    public $layout = ''; // şablonun adı
    public $view = '';   // view faylının adı
    public $meta = [];   // başlıq, təsvir, açar sözlər

    public function __construct($route, $layout = '', $view = '', $meta = [])
    {
        $this->route = $route;
        $this->layout = $layout;
        $this->view = $view;
        $this->meta = $meta;
        // Şablon söndürülməyibsə (false deyilsə) və adı verilməyibsə, standart şablonu götürürük
        if (false !== $this->layout) {
            $this->layout = $this->layout ?: LAYOUT;
        }
    }

    // Səhifəni qurub ekrana çıxarır
    public function render($data)
    {
        // Massivi ayrı dəyişənlərə çeviririk: ['names' => ...] → $names
        if (\is_array($data)) {
            extract($data);
        }
        // Admin prefiksini qovluq yoluna çeviririk (admin\ → admin/)
        $prefix = str_replace('\\', '/', $this->route['admin_prefix']);
        // View faylının yolu (məs. app/views/Main/index.php)
        $view_file = APP . "/views/{$prefix}{$this->route['controller']}/{$this->view}.php";
        if (is_file($view_file)) {
            // View-un nəticəsini ekrana yox, dəyişənə yığırıq
            ob_start();
            require_once $view_file;
            $this->content = ob_get_clean();
        } else {
            throw new \Exception("{$view_file} view faylı tapılmadı", 500);
        }

        // Şablon varsa, onu qoşuruq (şablonun içində $this->content göstərilir)
        if (false !== $this->layout) {
            $layout_file = APP . "/views/layouts/{$this->layout}.php";
            if (is_file($layout_file)) {
                require_once $layout_file;
            } else {
                throw new \Exception("{$layout_file} şablon faylı tapılmadı", 500);
            }
        }
    }

    // <head> üçün title, description və keywords teqlərini qaytarır
    public function getMeta()
    {
        $out = '<title>' . ($this->meta['title']) . '</title>' . PHP_EOL;
        $out .= '<meta name="description" content="' . ($this->meta['description']) . '">' . PHP_EOL;
        $out .= '<meta name="keywords" content="' . ($this->meta['keywords']) . '">' . PHP_EOL;
        return $out;
    }

    // Səhifənin bir hissəsini (header, footer və s.) qoşur
    public function getPart($file, $data = null)
    {
        // Ötürülən massivi dəyişənlərə çeviririk
        if (\is_array($data)) {
            extract($data);
        }
        $file = APP . "/views/{$file}.php";
        if (is_file($file)) {
            require $file;
        } else {
            echo "{$file} faylı tapılmadı...";
        }
    }
}
