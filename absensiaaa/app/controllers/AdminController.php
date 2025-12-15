<?php
/**
 * Admin Controller
 * Menangani halaman admin
 */

class AdminController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        // Session sudah dimulai di index.php
        
        // Cek apakah user login dan apakah admin
        if (!$this->isLoggedIn()) {
            header('Location: ' . SITE_URL . '/?url=auth');
            exit;
        }

        if (!$this->isAdmin()) {
            header('Location: ' . SITE_URL . '/?url=user/dashboard');
            exit;
        }
    }

    /**
     * Dashboard admin
     */
    public function dashboard()
    {
        $attendanceModel = new Attendance();
        $statistics = $attendanceModel->getTodayStatistics();

        $this->view('admin/dashboard', [
            'total_masuk' => $statistics['total_masuk'],
            'total_keluar' => $statistics['total_keluar'],
            'total_izin' => $statistics['total_izin'],
            'total_karyawan' => $statistics['total_karyawan']
        ]);
    }

    /**
     * Daftar data user
     */
    public function dataUser()
    {
        $userModel = new User();
        $users = $userModel->getAllUsers();

        $this->view('admin/data_user', [
            'users' => $users
        ]);
    }

    /**
     * Halaman tambah user
     */
    public function addUser()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            return $this->storeUser();
        }

        $this->view('admin/add_user');
    }

    /**
     * Simpan user baru
     */
    public function storeUser()
    {
        $nip = $_POST['nip'] ?? '';
        $password = $_POST['password'] ?? '';
        $nama = $_POST['nama'] ?? '';
        $jabatan = $_POST['jabatan'] ?? '';
        $jenis_user = $_POST['jenis_user'] ?? '';

        if (empty($nip) || empty($password) || empty($nama) || empty($jabatan) || empty($jenis_user)) {
            echo "<script>alert('Lengkapi Data!'); window.history.back();</script>";
            return;
        }

        $userModel = new User();
        $result = $userModel->createUser($nip, $password, $nama, $jabatan, $jenis_user);

        if ($result['success']) {
            echo "<script>alert('{$result['message']}'); window.location.href = '" . SITE_URL . "/?url=admin/dataUser';</script>";
        } else {
            echo "<script>alert('{$result['message']}'); window.history.back();</script>";
        }
    }

    /**
     * Halaman edit user
     */
    public function editUser($id = null)
    {
        if ($id === null) {
            $this->redirect(SITE_URL . '/?url=admin/dataUser');
        }

        $userModel = new User();
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            return $this->updateUser($id);
        }

        $user = $userModel->getUserById($id);

        if (!$user) {
            echo "<script>alert('User tidak ditemukan!'); window.location.href = '" . SITE_URL . "/?url=admin/dataUser';</script>";
            return;
        }

        $this->view('admin/edit_user', [
            'user' => $user
        ]);
    }

    /**
     * Update user
     */
    public function updateUser($id)
    {
        $nip = $_POST['nip'] ?? '';
        $password = $_POST['password'] ?? '';
        $nama = $_POST['nama'] ?? '';
        $jabatan = $_POST['jabatan'] ?? '';
        $jenis_user = $_POST['jenis_user'] ?? '';

        if (empty($nip) || empty($password) || empty($nama) || empty($jabatan) || empty($jenis_user)) {
            echo "<script>alert('Lengkapi Data!'); window.history.back();</script>";
            return;
        }

        $userModel = new User();
        $result = $userModel->updateUser($id, $nip, $password, $nama, $jabatan, $jenis_user);

        if ($result['success']) {
            echo "<script>alert('{$result['message']}'); window.location.href = '" . SITE_URL . "/?url=admin/dataUser';</script>";
        } else {
            echo "<script>alert('{$result['message']}'); window.history.back();</script>";
        }
    }

    /**
     * Hapus user
     */
    public function deleteUser($id = null)
    {
        if ($id === null) {
            $this->redirect(SITE_URL . '/?url=admin/dataUser');
        }

        $userModel = new User();
        $result = $userModel->deleteUser($id);

        if ($result['success']) {
            echo "<script>alert('{$result['message']}'); window.location.href = '" . SITE_URL . "/?url=admin/dataUser';</script>";
        } else {
            echo "<script>alert('{$result['message']}'); window.history.back();</script>";
        }
    }

    /**
     * Riwayat absensi
     */
    public function attendanceHistory()
    {
        $filters = [];
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $filters = [
                'nip' => $_POST['nip'] ?? '',
                'jenis_absen' => $_POST['jenis_absen'] ?? '',
                'thn' => $_POST['tahun'] ?? '',
                'bln' => $_POST['bulan'] ?? '',
                'tgl' => $_POST['tanggal'] ?? ''
            ];
        }

        $attendanceModel = new Attendance();
        $userModel = new User();
        
        $attendance = $attendanceModel->getAttendanceWithFilter($filters);
        $users = $userModel->getAllUsersExceptDefault();
        $years = $attendanceModel->getYears();

        date_default_timezone_set('Asia/Jakarta');
        
        $this->view('admin/attendance_history', [
            'attendance' => $attendance,
            'users' => $users,
            'years' => $years,
            'filters' => $filters,
            'today_year' => date("Y"),
            'today_month' => date("m"),
            'today_date' => date("d")
        ]);
    }

    /**
     * Input absen keluar
     */
    public function inputKeluar()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            return $this->storeKeluar();
        }

        $userModel = new User();
        $users = $userModel->getAllUsersExceptDefault();

        $this->view('admin/input_keluar', [
            'users' => $users
        ]);
    }

    /**
     * Simpan absen keluar
     */
    public function storeKeluar()
    {
        $nip = $_POST['nip'] ?? '';

        if (empty($nip)) {
            echo "<script>alert('Pilih Santri!'); window.history.back();</script>";
            return;
        }

        $attendanceModel = new Attendance();
        $result = $attendanceModel->createAttendance($nip, ABSENCE_TYPE_KELUAR);

        if ($result['success']) {
            echo "<script>alert('Absen Keluar berhasil dicatat!'); window.location.href = '" . SITE_URL . "/?url=admin/dashboard';</script>";
        } else {
            echo "<script>alert('{$result['message']}'); window.history.back();</script>";
        }
    }
}
