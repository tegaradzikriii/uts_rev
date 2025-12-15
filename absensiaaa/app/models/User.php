<?php
/**
 * User Model
 * Menangani semua operasi berkaitan dengan user
 */

class User
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    /**
     * Cari user berdasarkan NIP
     */
    public function getUserByNip($nip)
    {
        $stmt = $this->db->prepare("SELECT * FROM user WHERE nip = ?");
        $stmt->bind_param("i", $nip);
        $stmt->execute();
        $result = $stmt->get_result();
        return $this->db->fetch($result);
    }

    /**
     * Cari user berdasarkan ID
     */
    public function getUserById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM user WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $this->db->fetch($result);
    }

    /**
     * Ambil semua user
     */
    public function getAllUsers()
    {
        $result = $this->db->query("SELECT * FROM user ORDER BY nama ASC");
        return $this->db->fetchAll($result);
    }

    /**
     * Ambil semua user kecuali admin default
     */
    public function getAllUsersExceptDefault()
    {
        $result = $this->db->query("SELECT * FROM user WHERE nip != '123' ORDER BY nama ASC");
        return $this->db->fetchAll($result);
    }

    /**
     * Buat user baru
     */
    public function createUser($nip, $password, $nama, $jabatan, $jenis_user)
    {
        // Cek apakah NIP sudah ada
        if ($this->getUserByNip($nip)) {
            return ['success' => false, 'message' => 'NIP sudah digunakan!'];
        }

        $created_at = date("Y-m-d");
        
        $stmt = $this->db->prepare("INSERT INTO user (nip, password, nama, jabatan, jenis_user, created_at) 
                                    VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $nip, $password, $nama, $jabatan, $jenis_user, $created_at);
        
        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'User berhasil dibuat'];
        } else {
            return ['success' => false, 'message' => 'Gagal membuat user: ' . $stmt->error];
        }
    }

    /**
     * Update user
     */
    public function updateUser($id, $nip, $password, $nama, $jabatan, $jenis_user)
    {
        $created_at = date("Y-m-d");
        
        $stmt = $this->db->prepare("UPDATE user SET nip=?, password=?, nama=?, jabatan=?, jenis_user=?, created_at=? WHERE id=?");
        $stmt->bind_param("ssssssi", $nip, $password, $nama, $jabatan, $jenis_user, $created_at, $id);
        
        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'User berhasil diupdate'];
        } else {
            return ['success' => false, 'message' => 'Gagal update user: ' . $stmt->error];
        }
    }

    /**
     * Hapus user
     */
    public function deleteUser($id)
    {
        // Ambil NIP berdasarkan ID
        $user = $this->getUserById($id);
        if (!$user) {
            return ['success' => false, 'message' => 'User tidak ditemukan'];
        }

        $nip = $user['nip'];

        // Hapus data di tabel absen terlebih dahulu (foreign key constraint)
        $attendance = new Attendance();
        $attendance->deleteByNip($nip);

        // Hapus user
        $stmt = $this->db->prepare("DELETE FROM user WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'User berhasil dihapus'];
        } else {
            return ['success' => false, 'message' => 'Gagal hapus user: ' . $stmt->error];
        }
    }

    /**
     * Verify login
     */
    public function verifyLogin($nip, $password)
    {
        $user = $this->getUserByNip($nip);
        
        if (!$user) {
            return ['success' => false, 'message' => 'NIP tidak ditemukan!'];
        }

        if ($password === $user['password']) {
            return [
                'success' => true, 
                'message' => 'Login berhasil',
                'user' => $user
            ];
        } else {
            return ['success' => false, 'message' => 'Password salah!'];
        }
    }

    /**
     * Count total users
     */
    public function countUsers()
    {
        $result = $this->db->query("SELECT COUNT(*) as total FROM user WHERE nip != '123'");
        $row = $this->db->fetch($result);
        return $row['total'];
    }
}
