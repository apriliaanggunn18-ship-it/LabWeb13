<?php
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        mysqli_report(MYSQLI_REPORT_OFF);
        $this->conn = new mysqli(
            $config["host"],
            $config["username"],
            $config["password"],
            $config["db_name"]
        );

        if ($this->conn->connect_error) {
            throw new RuntimeException("Koneksi database gagal: " . $this->conn->connect_error);
        }
        $this->conn->set_charset("utf8mb4");
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    public function getAllUsers()
    {
        $result = $this->conn->query("SELECT id, nama, email FROM users ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare("INSERT INTO users (nama, email) VALUES (?, ?)");
        $stmt->bind_param("ss", $nama, $email);
        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getAllArtikel()
    {
        $result = $this->conn->query("SELECT * FROM artikel ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getArtikelById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function insertArtikel($judul, $kategori, $status, $tag, $isi)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO artikel (judul, kategori, status, tag, isi) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssss", $judul, $kategori, $status, $tag, $isi);
        return $stmt->execute();
    }

    public function updateArtikel($id, $judul, $kategori, $status, $tag, $isi)
    {
        $stmt = $this->conn->prepare(
            "UPDATE artikel SET judul=?, kategori=?, status=?, tag=?, isi=? WHERE id=?"
        );
        $stmt->bind_param("sssssi", $judul, $kategori, $status, $tag, $isi, $id);
        return $stmt->execute();
    }

    public function deleteArtikel($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }


    // Method publik khusus API: koneksi tetap terlindungi (protected).
    public function getArtikelApi($id = null)
    {
        if ($id !== null) {
            $stmt = $this->conn->prepare("SELECT id, judul, kategori, status, tag, isi, dibuat_pada FROM artikel WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            return $stmt->get_result()->fetch_assoc();
        }
        $result = $this->conn->query("SELECT id, judul, kategori, status, tag, isi, dibuat_pada FROM artikel ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function createArtikelApi($judul, $isi, $kategori = 'Teknologi', $status = 'Draft', $tag = '')
    {
        $stmt = $this->conn->prepare("INSERT INTO artikel (judul, kategori, status, tag, isi) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $judul, $kategori, $status, $tag, $isi);
        if (!$stmt->execute()) { throw new RuntimeException('Gagal menyimpan artikel.'); }
        return $stmt->insert_id;
    }

    public function updateArtikelApi($id, $judul, $isi, $kategori = 'Teknologi', $status = 'Draft', $tag = '')
    {
        $stmt = $this->conn->prepare("UPDATE artikel SET judul=?, kategori=?, status=?, tag=?, isi=? WHERE id=?");
        $stmt->bind_param("sssssi", $judul, $kategori, $status, $tag, $isi, $id);
        if (!$stmt->execute()) { throw new RuntimeException('Gagal memperbarui artikel.'); }
        return $stmt->affected_rows;
    }

    public function deleteArtikelApi($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id=?");
        $stmt->bind_param("i", $id);
        if (!$stmt->execute()) { throw new RuntimeException('Gagal menghapus artikel.'); }
        return $stmt->affected_rows;
    }

    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare("SELECT id, nama, email, password_hash, role FROM users WHERE email=? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function createUser($nama, $email, $passwordHash)
    {
        $role = 'user';
        $stmt = $this->conn->prepare("INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        return $stmt->execute();
    }

    public function close()
    {
        $this->conn->close();
    }
}
