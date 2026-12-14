<?php


namespace core;


// Marşrutlaşdırıcı: ünvana (URL) baxıb lazımi controller və action-u tapır və işə salır
class Router
{
    // Bütün marşrutlar (routes.php-də əlavə olunur)
    protected static array $routes = [];
    // Cari sorğuya uyğun gələn marşrut
    protected static array $route = [];

    // Yeni marşrut əlavə edir: $regexp — ünvanın şablonu, $route — controller/action
    public static function add($regexp, $route = [])
    {
        self::$routes[$regexp] = $route;
    }

    // Bütün marşrutları qaytarır
    public static function getRoutes(): array
    {
        return self::$routes;
    }

    // Cari marşrutu qaytarır
    public static function getRoute(): array
    {
        return self::$route;
    }

    // Ünvandan GET parametrlərini (?a=1&b=2) ayırıb atır, yalnız yolu saxlayır
    protected static function removeQueryString($url)
    {
        if ($url) {
            // Ünvanı birinci "&" işarəsindən iki hissəyə bölürük
            $params = explode('&', $url, 2);
            // Birinci hissədə "=" yoxdursa, bu, yoldur (məs. "page/view")
            if (false === str_contains($params[0], '=')) {
                return rtrim($params[0], '/');
            }
        }
        // Yol yoxdursa — boş sətir (əsas səhifə)
        return '';
    }

    // Sorğunu emal edir: marşrutu tapır, controller-i yaradır, action-u çağırır
    public static function dispatch($url)
    {
        // GET parametrlərini ünvandan ayırırıq
        $url = self::removeQueryString($url);
        if (self::matchRoute($url)) {
            // Controller sinfinin tam adını qururuq (məs. app\controllers\MainController)
            $controller = 'app\controllers\\' . self::$route['admin_prefix'] . self::$route['controller'] . 'Controller';
            if (class_exists($controller)) {
                /** @var Controller $controllerObject */
                $controllerObject = new $controller(self::$route);

                // Controller-ə uyğun modeli yükləyirik
                $controllerObject->getModel();

                // Action metodunun adı (məs. "index" → "indexAction")
                $action = self::lowerCamelCase(self::$route['action'] . 'Action');
                if (method_exists($controllerObject, $action)) {
                    // Action-u çağırırıq, sonra səhifəni göstəririk
                    $controllerObject->$action();
                    $controllerObject->getView();
                } else {
                    throw new \Exception("{$controller}::{$action} metodu tapılmadı", 404);
                }
            } else {
                throw new \Exception("{$controller} controller-i tapılmadı", 404);
            }

        } else {
            throw new \Exception("Səhifə tapılmadı", 404);
        }
    }

    // Ünvanı marşrutlarla müqayisə edir; uyğun gələni tapsa, true qaytarır
    public static function matchRoute($url): bool
    {
        foreach (self::$routes as $pattern => $route) {
            if (preg_match("#{$pattern}#", $url, $matches)) {
                // Şablondakı adlı hissələri (controller, action) marşruta köçürürük
                foreach ($matches as $k => $v) {
                    if (\is_string($k)) {
                        $route[$k] = $v;
                    }
                }
                // Action göstərilməyibsə — "index"
                if (empty($route['action'])) {
                    $route['action'] = 'index';
                }
                // Admin prefiksi yoxdursa — boş, varsa sonuna "\" əlavə edirik (namespace üçün)
                if (!isset($route['admin_prefix'])) {
                    $route['admin_prefix'] = '';
                } else {
                    $route['admin_prefix'] .= '\\';
                }
                // Controller adını böyük hərflə başlayan formaya salırıq (main-page → MainPage)
                $route['controller'] = self::upperCamelCase($route['controller']);
                self::$route = $route;
                return true;
            }
        }
        return false;
    }

    // "main-page" → "MainPage" (CamelCase)
    protected static function upperCamelCase($name): string
    {
        return str_replace(' ', '', ucwords(str_replace('-', ' ', $name)));
    }

    // "main-page" → "mainPage" (camelCase)
    protected static function lowerCamelCase($name): string
    {
        return lcfirst(self::upperCamelCase($name));
    }

}