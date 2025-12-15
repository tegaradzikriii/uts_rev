<?php
/**
 * Router Class
 * Menangani routing aplikasi
 */

class Router
{
    private $controller = 'Auth';
    private $method = 'index';
    private $params = [];

    public function __construct()
    {
        $this->parseUrl();
    }

    /**
     * Parse URL dan tentukan controller, method, dan params
     */
    public function parseUrl()
    {
        if (isset($_GET['url'])) {
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            $url = explode('/', $url);

            // Set controller
            if (!empty($url[0])) {
                $this->controller = ucfirst($url[0]);
            }

            // Set method
            if (isset($url[1]) && !empty($url[1])) {
                $this->method = $url[1];
            }

            // Set params
            if (isset($url[2])) {
                $this->params = array_slice($url, 2);
            }
        }
    }

    /**
     * Jalankan route
     */
    public function route()
    {
        $controllerPath = __DIR__ . '/../controllers/' . $this->controller . 'Controller.php';

        if (file_exists($controllerPath)) {
            require_once $controllerPath;

            $controllerName = $this->controller . 'Controller';
            $controller = new $controllerName();

            if (method_exists($controller, $this->method)) {
                call_user_func_array([$controller, $this->method], $this->params);
            } else {
                die("Method '{$this->method}' not found in {$controllerName}");
            }
        } else {
            die("Controller not found: {$this->controller}");
        }
    }

    /**
     * Get controller
     */
    public function getController()
    {
        return $this->controller;
    }

    /**
     * Get method
     */
    public function getMethod()
    {
        return $this->method;
    }

    /**
     * Get params
     */
    public function getParams()
    {
        return $this->params;
    }
}
