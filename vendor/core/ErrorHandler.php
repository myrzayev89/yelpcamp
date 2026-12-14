<?php

namespace core;

// Səhvləri tutan sinif: səhvi log faylına yazır və istifadəçiyə səhv səhifəsi göstərir
class ErrorHandler
{
    public function __construct()
    {
        // İnkişaf rejimində bütün səhvləri göstəririk, əks halda heç birini
        if (DEBUG) error_reporting(-1);
        error_reporting(0);
        // Tutulmamış istisnaları (exception) bu sinfin metoduna yönləndiririk
        set_exception_handler([$this, 'exceptionHandler']);
        // Adi səhvləri (warning, notice) bu sinfin metoduna yönləndiririk
        set_error_handler([$this, 'errorHandler']);
        // Çıxışı buferə yığırıq — ağır səhv olsa, yarımçıq səhifəni silə bilək
        ob_start();
        // Skript bitəndə ağır (fatal) səhv olub-olmadığını yoxlayırıq
        register_shutdown_function([$this, 'fatalErrorHandler']);
    }

    // Adi səhvlər üçün: log-a yazır və səhv səhifəsini göstərir
    public function errorHandler($errno, $errstr, $errfile, $errline)
    {
        $this->logError($errstr, $errfile, $errline);
        $this->displayError($errno, $errstr, $errfile, $errline);
    }

    // Ağır (fatal) səhvlər üçün: skriptin sonunda işə düşür
    public function fatalErrorHandler()
    {
        // Sonuncu səhvi götürürük
        $error = error_get_last();
        // Ağır səhvdirsə — log-a yazırıq, buferi silib səhv səhifəsini göstəririk
        if (!empty($error) && $error['type'] & (E_ERROR | E_PARSE | E_COMPILE_ERROR | E_CORE_ERROR)) {
            $this->logError($error['message'], $error['file'], $error['line']);
            ob_end_clean();
            $this->displayError($error['type'], $error['message'], $error['file'], $error['line']);
        } else {
            // Səhv yoxdursa — buferdəki səhifəni brauzerə göndəririk
            ob_end_flush();
        }
    }

    // İstisnalar (throw new \Exception) üçün: log-a yazır və səhv səhifəsini göstərir
    public function exceptionHandler(\Throwable $e)
    {
        $this->logError($e->getMessage(), $e->getFile(), $e->getLine());
        $this->displayError('İstisna', $e->getMessage(), $e->getFile(), $e->getLine(), $e->getCode());
    }

    // Səhvi tmp/logs/errors.log faylına yazır (tarix, mətn, fayl, sətir)
    protected function logError($message = '', $file = '', $line = '')
    {
        file_put_contents(
            LOGS . '/errors.log',
            "[" . date('Y-m-d H:i:s') . "] Səhvin mətni: {$message} | Fayl: {$file} | Sətir: {$line}\n=================\n",
            FILE_APPEND
        );
    }

    // Səhv səhifəsini göstərir və skripti dayandırır
    protected function displayError($errno, $errstr, $errfile, $errline, $responce = 500)
    {
        // Kod verilməyibsə (0), "tapılmadı" (404) sayırıq
        if ($responce == 0) {
            $responce = 404;
        }
        // Brauzerə HTTP cavab kodunu göndəririk
        http_response_code($responce);
        // İşlək saytda 404 səhvi üçün xüsusi səhifə
        if ($responce == 404 && !DEBUG) {
            require WWW . '/errors/404.php';
            die;
        }
        // İnkişaf rejimində ətraflı, işlək saytda isə qısa səhv səhifəsi
        if (DEBUG) {
            require WWW . '/errors/development.php';
        }
        require WWW . '/errors/production.php';
        die;
    }
}
