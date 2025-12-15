<?php
/**
 * Attendance Model
 * Menangani semua operasi berkaitan dengan absensi
 */

class Attendance
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    /**
     * Buat absensi baru
     */
    public function createAttendance($nip, $jenis_absen, $lokasi = '', $ket = '')
    {
        date_default_timezone_set('Asia/Jakarta');
        
        $thn = date("Y");
        $bln = date("m");
        $tgl = date("d");
        $jam = date("H:i:s");

        $stmt = $this->db->prepare("INSERT INTO absen (nip, jenis_absen, thn, bln, tgl, jam, lokasi, ket)
                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("siisssss", $nip, $jenis_absen, $thn, $bln, $tgl, $jam, $lokasi, $ket);

        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'Absensi berhasil disimpan'];
        } else {
            return ['success' => false, 'message' => 'Gagal menyimpan absensi: ' . $stmt->error];
        }
    }

    /**
     * Ambil absensi hari ini untuk user
     */
    public function getTodayAttendanceByNip($nip)
    {
        date_default_timezone_set('Asia/Jakarta');
        
        $thn = date("Y");
        $bln = date("m");
        $tgl = date("d");

        $stmt = $this->db->prepare("SELECT * FROM absen WHERE nip = ? AND thn = ? AND bln = ? AND tgl = ? ORDER BY id_absen DESC LIMIT 1");
        $stmt->bind_param("isss", $nip, $thn, $bln, $tgl);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $this->db->fetch($result);
    }

    /**
     * Ambil absensi dengan filter
     */
    public function getAttendanceWithFilter($filters = [])
    {
        $query = "SELECT absen.nip, user.nama, user.jabatan, absen.jenis_absen,
                         absen.thn, absen.bln, absen.tgl, absen.jam, absen.lokasi, absen.ket
                  FROM absen 
                  JOIN user ON absen.nip = user.nip";

        $conditions = [];
        
        if (!empty($filters['nip'])) {
            $nip = $this->db->escape($filters['nip']);
            $conditions[] = "absen.nip = '$nip'";
        }
        
        if (!empty($filters['jenis_absen'])) {
            $jenis = $this->db->escape($filters['jenis_absen']);
            $conditions[] = "absen.jenis_absen = '$jenis'";
        }
        
        if (!empty($filters['thn'])) {
            $thn = $this->db->escape($filters['thn']);
            $conditions[] = "absen.thn = '$thn'";
        }
        
        if (!empty($filters['bln'])) {
            $bln = $this->db->escape($filters['bln']);
            $conditions[] = "absen.bln = '$bln'";
        }
        
        if (!empty($filters['tgl'])) {
            $tgl = $this->db->escape($filters['tgl']);
            $conditions[] = "absen.tgl = '$tgl'";
        }

        if ($conditions) {
            $query .= " WHERE " . implode(" AND ", $conditions);
        }

        $query .= " ORDER BY absen.tgl ASC";
        $result = $this->db->query($query);
        
        return $this->db->fetchAll($result);
    }

    /**
     * Ambil riwayat absensi user
     */
    public function getUserAttendanceHistory($nip, $tahun, $bulan)
    {
        $stmt = $this->db->prepare("SELECT absen.tgl, absen.jenis_absen, absen.jam, absen.lokasi, absen.ket, user.jabatan 
                                    FROM absen 
                                    JOIN user ON absen.nip = user.nip 
                                    WHERE absen.nip = ? 
                                    AND absen.thn = ? 
                                    AND absen.bln = ? 
                                    ORDER BY absen.tgl ASC");
        $stmt->bind_param("iss", $nip, $tahun, $bulan);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $this->db->fetchAll($result);
    }

    /**
     * Ambil statistik absensi hari ini
     */
    public function getTodayStatistics()
    {
        date_default_timezone_set('Asia/Jakarta');
        
        $todayYear  = date("Y");
        $todayMonth = date("m");
        $todayDate  = date("d");

        $query = "
            SELECT 
                (SELECT COUNT(*) FROM user WHERE nip != '123') AS total_karyawan,
                SUM(jenis_absen = 1) AS total_masuk,
                SUM(jenis_absen = 2) AS total_keluar,
                SUM(jenis_absen = 3) AS total_izin
            FROM absen
            WHERE thn = '$todayYear'
              AND bln = '$todayMonth'
              AND tgl = '$todayDate'
        ";

        $result = $this->db->query($query);
        $row = $this->db->fetch($result);

        return [
            'total_karyawan' => $row['total_karyawan'] ?? 0,
            'total_masuk' => $row['total_masuk'] ?? 0,
            'total_keluar' => $row['total_keluar'] ?? 0,
            'total_izin' => $row['total_izin'] ?? 0
        ];
    }

    /**
     * Ambil semua tahun dari data absensi
     */
    public function getYears()
    {
        $result = $this->db->query("SELECT DISTINCT thn FROM absen ORDER BY thn DESC");
        return $this->db->fetchAll($result);
    }

    /**
     * Hapus absensi berdasarkan NIP
     */
    public function deleteByNip($nip)
    {
        $stmt = $this->db->prepare("DELETE FROM absen WHERE nip = ?");
        $stmt->bind_param("i", $nip);
        return $stmt->execute();
    }
}
