<?php
/**
 * User Controller
 * Menangani halaman user
 */

class UserController extends BaseController
{
    public function __construct()
    {
        parent::__construct();
        // Session sudah dimulai di index.php
        
        // Cek apakah user login
        if (!$this->isLoggedIn()) {
            header('Location: ' . SITE_URL . '/?url=auth');
            exit;
        }

        // Cek apakah admin mencoba akses halaman user
        if ($this->isAdmin()) {
            header('Location: ' . SITE_URL . '/?url=admin/dashboard');
            exit;
        }
    }

    /**
     * Dashboard user
     */
    public function dashboard()
    {
        $nip = $this->getSession('nip');
        $attendanceModel = new Attendance();
        
        $todayAttendance = $attendanceModel->getTodayAttendanceByNip($nip);
        
        // Tentukan status dan tombol selanjutnya
        if ($todayAttendance && $todayAttendance['jenis_absen'] == ABSENCE_TYPE_MASUK) {
            $next_status = 'Keluar';
            $next_jenis = ABSENCE_TYPE_KELUAR;
        } else {
            $next_status = 'Masuk';
            $next_jenis = ABSENCE_TYPE_MASUK;
        }

        $this->view('user/dashboard', [
            'nama' => $this->getSession('nama'),
            'next_status' => $next_status,
            'next_jenis' => $next_jenis
        ]);
    }

    /**
     * Proses absensi
     */
    public function processAbsence()
    {
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            $this->redirect(SITE_URL . '/?url=user/dashboard');
        }

        $nip = $this->getSession('nip');
        $jenis_absen = $_POST['jenis_absen'] ?? 0;
        $lokasi = $_POST['lokasi'] ?? '';
        $ket = $_POST['ket'] ?? '';

        if ($jenis_absen == 0) {
            echo "<script>alert('Jenis absen tidak valid!'); window.location.href = '" . SITE_URL . "/?url=user/dashboard';</script>";
            return;
        }

        $attendanceModel = new Attendance();
        $result = $attendanceModel->createAttendance($nip, $jenis_absen, $lokasi, $ket);

        if ($result['success']) {
            // Tentukan pesan sesuai jenis absen
            $messages = [
                ABSENCE_TYPE_MASUK => 'Absen Masuk Berhasil!',
                ABSENCE_TYPE_KELUAR => 'Absen Keluar Berhasil!',
                ABSENCE_TYPE_IZIN => 'Izin Berhasil Dikirim!'
            ];
            
            $pesan = $messages[$jenis_absen] ?? 'Proses Berhasil!';
            echo "<script>alert('$pesan'); window.location.href = '" . SITE_URL . "/?url=user/dashboard';</script>";
        } else {
            echo "<script>alert('{$result['message']}'); window.location.href = '" . SITE_URL . "/?url=user/dashboard';</script>";
        }
    }

    /**
     * Riwayat absensi user
     */
    public function myAttendance()
    {
        $nip = $this->getSession('nip');
        $nama = $this->getSession('nama');
        
        date_default_timezone_set('Asia/Jakarta');
        
        $selectedYear = isset($_POST['tahun']) ? $_POST['tahun'] : date("Y");
        $selectedMonth = isset($_POST['bulan']) ? $_POST['bulan'] : date("m");

        $attendanceModel = new Attendance();
        $attendance = $attendanceModel->getUserAttendanceHistory($nip, $selectedYear, $selectedMonth);

        $this->view('user/my_attendance', [
            'nama' => $nama,
            'attendance' => $attendance,
            'selected_year' => $selectedYear,
            'selected_month' => $selectedMonth,
            'today_year' => date("Y")
        ]);
    }
}
