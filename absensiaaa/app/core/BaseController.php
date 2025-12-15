<?php
/**
 * BaseController Class
 * Kelas dasar untuk semua controller
 */

class BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    /**
     * Load view
     */
    protected function view($view, $data = [])
    {
        extract($data);
        $viewPath = __DIR__ . '/../views/' . $view . '.php';
        
        if (file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            die("View not found: " . $view);
        }
    }

    /**
     * Redirect ke halaman lain
     */
    protected function redirect($url)
    {
        header('Location: ' . $url);
        exit;
    }

    /**
     * Check if user is logged in
     */
    protected function isLoggedIn()
    {
        return isset($_SESSION['nip']) && isset($_SESSION['jenis_user']);
    }

    /**
     * Check if user is admin
     */
    protected function isAdmin()
    {
        return isset($_SESSION['jenis_user']) && $_SESSION['jenis_user'] == USER_TYPE_ADMIN;
    }

    /**
     * Check if user is regular user
     */
    protected function isUser()
    {
        return isset($_SESSION['jenis_user']) && $_SESSION['jenis_user'] == USER_TYPE_USER;
    }

    /**
     * Get session data
     */
    protected function getSession($key = null)
    {
        if ($key) {
            return $_SESSION[$key] ?? null;
        }
        return $_SESSION;
    }

    /**
     * Set session data
     */
    protected function setSession($key, $value)
    {
        $_SESSION[$key] = $value;
    }

    /**
     * Destroy session
     */
    protected function destroySession()
    {
        session_unset();
        session_destroy();
    }
}
