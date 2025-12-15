<?php
/**
 * Auth Controller
 * Menangani proses login dan logout
 */

class AuthController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        // Session sudah dimulai di index.php
    }

    /**
     * Tampilkan halaman login
     */
    public function index()
    {
        // Jika sudah login, langsung ke dashboard
        if ($this->isLoggedIn()) {
            if ($this->isAdmin()) {
                $this->redirect(SITE_URL . '/?url=admin/dashboard');
            } else {
                $this->redirect(SITE_URL . '/?url=user/dashboard');
            }
        }

        $this->view('auth/login');
    }

    /**
     * Proses login
     */
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            $this->redirect(SITE_URL . '/?url=auth');
        }

        $nip = $_POST['nip'] ?? '';
        $password = $_POST['password'] ?? '';

        $userModel = new User();
        $result = $userModel->verifyLogin($nip, $password);

        if ($result['success']) {
            $user = $result['user'];
            $this->setSession('nip', $user['nip']);
            $this->setSession('nama', $user['nama']);
            $this->setSession('jenis_user', $user['jenis_user']);

            if ($user['jenis_user'] == USER_TYPE_ADMIN) {
                $this->redirect(SITE_URL . '/?url=admin/dashboard');
            } else {
                $this->redirect(SITE_URL . '/?url=user/dashboard');
            }
        } else {
            echo "<script>alert('{$result['message']}'); window.history.back();</script>";
        }
    }

    /**
     * Logout
     */
    public function logout()
    {
        $this->destroySession();
        $this->redirect(SITE_URL . '/?url=auth');
    }
}
