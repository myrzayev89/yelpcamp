<?php


namespace core;


// Tətbiqin əsas sinfi: hər sorğuda ilk işə düşən hissə
class App
{

    // Registry obyekti — saytın ümumi parametrlərini saxlayır (App::$app ilə hər yerdən əlçatandır)
    public static $app;

    public function __construct()
    {
        // Sessiyanı başladırıq (giriş edən istifadəçi, bildirişlər, CSRF token burada saxlanır)
        if (session_status() === PHP_SESSION_NONE) {
            // Ayrıca ad: eyni serverdəki başqa saytların sessiyası ilə qarışmasın
            session_name('YELPCAMP');
            session_start();
        }
        // Brauzerdə yazılan ünvanı götürürük və kənarlardakı "/" işarələrini silirik
        $query = trim(urldecode($_SERVER['QUERY_STRING']), '/');
        // Səhvləri tutan sinfi işə salırıq
        new ErrorHandler();
        // Parametrlər anbarını (Registry) yaradırıq
        self::$app = Registry::getInstance();
        // config/params.php-dəki parametrləri anbara yazırıq
        $this->getParams();
        // Ünvana uyğun controller və action-u tapıb işə salırıq
        Router::dispatch($query);
    }

    // config/params.php faylındakı parametrləri Registry-yə köçürür
    protected function getParams()
    {
        $params = require_once CONFIG . '/params.php';
        if (!empty($params)) {
            // Hər parametri ad => dəyər kimi yazırıq
            foreach ($params as $k => $v) {
                self::$app->setProperty($k, $v);
            }
        }
    }
}
