<?php
require_once __DIR__ . '/Database.php';

class Auth
{
    private $db;
    public function __construct() { $this->db = new Database(); }

    public function register($nama, $email, $password)
    {
        if (strlen($password) < 6) return 'Password minimal 6 karakter.';
        if ($this->db->findUserByEmail($email)) return 'Email sudah terdaftar.';
        $ok = $this->db->createUser($nama, $email, password_hash($password, PASSWORD_DEFAULT));
        return $ok ? true : 'Pendaftaran gagal.';
    }

    public function login($email, $password)
    {
        $user = $this->db->findUserByEmail($email);
        if (!$user || !password_verify($password, $user['password_hash'])) return false;
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => (int)$user['id'], 'nama' => $user['nama'], 'email' => $user['email'], 'role' => $user['role']];
        return true;
    }

    public static function check() { return isset($_SESSION['user']) && is_array($_SESSION['user']); }
    public static function logout() { unset($_SESSION['user']); session_regenerate_id(true); }
}
