<?php
// ============================================================
// config.php  -  Koneksi database (class Database) + pengaturan dasar
// Pola sama dengan proyek SIAKAD, tetapi semua query memakai
// PREPARED STATEMENT agar aman dari SQL Injection.
// ============================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

error_reporting(E_ALL);
ini_set('display_errors', 1);          // ubah ke 0 jika website sudah dipublikasikan
date_default_timezone_set('Asia/Jakarta');

// BASE_URL otomatis, contoh: /sinofilm/
$__root = str_replace('\\', '/', (string) realpath($_SERVER['DOCUMENT_ROOT']));
$__dir  = str_replace('\\', '/', __DIR__);
$__base = (stripos($__dir, $__root) === 0) ? substr($__dir, strlen($__root)) : '';
define('BASE_URL', rtrim($__base, '/') . '/');
define('BASE_PATH', __DIR__ . '/');

class Database
{
    private $db = "";
    private $servername = "localhost";
    private $username = "root";
    private $password = "";            // XAMPP bawaan: password kosong
    private $dbname = "sinofilm";
    private $port = "3306";
    private $error = "";

    public function __construct()
    {
        try {
            $this->db = new PDO(
                "mysql:host=$this->servername;port=$this->port;dbname=$this->dbname;charset=utf8mb4",
                $this->username,
                $this->password
            );
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
        } catch (PDOException $e) {
            die("Koneksi database gagal: " . $e->getMessage());
        }
    }

    // Nama tabel/kolom tidak bisa di-bind, jadi hanya huruf, angka, underscore yang boleh.
    private function nama($n)
    {
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $n)) {
            die("Nama tabel/kolom tidak valid.");
        }
        return "`$n`";
    }

    // Ubah ['a'=>1,'b'=>2] menjadi "`a`=? AND `b`=?" + [1,2]
    private function kondisi($where)
    {
        if (empty($where)) {
            return ["", []];
        }
        $bagian = [];
        foreach (array_keys($where) as $kolom) {
            $bagian[] = $this->nama($kolom) . "=?";
        }
        return [" WHERE " . implode(" AND ", $bagian), array_values($where)];
    }

    public function show($tabel)
    {
        $query = $this->db->prepare("SELECT * FROM " . $this->nama($tabel));
        $query->execute();
        return $query->fetchAll();
    }

    public function getWhere($tabel, $where = [])
    {
        list($sql, $nilai) = $this->kondisi($where);
        $query = $this->db->prepare("SELECT * FROM " . $this->nama($tabel) . $sql);
        $query->execute($nilai);
        return $query->fetchAll();
    }

    public function get($tabel, $where)
    {
        list($sql, $nilai) = $this->kondisi($where);
        $query = $this->db->prepare("SELECT * FROM " . $this->nama($tabel) . $sql . " LIMIT 1");
        $query->execute($nilai);
        return $query->fetch();          // false jika tidak ada
    }

    public function countWhere($tabel, $where = [])
    {
        list($sql, $nilai) = $this->kondisi($where);
        $query = $this->db->prepare("SELECT COUNT(*) FROM " . $this->nama($tabel) . $sql);
        $query->execute($nilai);
        return (int) $query->fetchColumn();
    }

    public function del($tabel, $where)
    {
        list($sql, $nilai) = $this->kondisi($where);
        if ($sql == "") {
            return 0;                    // cegah hapus semua data tanpa sengaja
        }
        $query = $this->db->prepare("DELETE FROM " . $this->nama($tabel) . $sql);
        $query->execute($nilai);
        return $query->rowCount();
    }

    public function insert($tabel, $data = [])
    {
        try {
            $kolom = [];
            foreach (array_keys($data) as $k) {
                $kolom[] = $this->nama($k);
            }
            $tanda = rtrim(str_repeat('?,', count($data)), ',');
            $statement = $this->db->prepare("INSERT INTO " . $this->nama($tabel) . " (" . implode(',', $kolom) . ") VALUES ($tanda)");
            $statement->execute(array_values($data));
            return 1;
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            return 0;
        }
    }

    public function save($tabel, $setvals = [], $condition = [])
    {
        try {
            $set = [];
            foreach (array_keys($setvals) as $k) {
                $set[] = $this->nama($k) . "=?";
            }
            list($sql, $nilaiWhere) = $this->kondisi($condition);
            if ($sql == "") {
                return 0;                // UPDATE wajib punya kondisi
            }
            $stmt = $this->db->prepare("UPDATE " . $this->nama($tabel) . " SET " . implode(", ", $set) . $sql);
            $stmt->execute(array_merge(array_values($setvals), $nilaiWhere));
            return 1;
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            return 0;
        }
    }

    // SQL bebas untuk SELECT. Nilai dari pengguna WAJIB lewat tanda tanya (?) dan array $params.
    public function sql($sql, $params = [])
    {
        $query = $this->db->prepare($sql);
        $query->execute($params);
        return $query->fetchAll();
    }

    // SQL bebas untuk UPDATE/INSERT/DELETE. Mengembalikan jumlah baris yang berubah.
    public function exec($sql, $params = [])
    {
        $query = $this->db->prepare($sql);
        $query->execute($params);
        return $query->rowCount();
    }

    public function lastId()   { return (int) $this->db->lastInsertId(); }
    public function begin()    { $this->db->beginTransaction(); }
    public function commit()   { $this->db->commit(); }
    public function rollback() { if ($this->db->inTransaction()) { $this->db->rollBack(); } }
    public function getError() { return $this->error; }
}

require_once __DIR__ . '/helpers.php';
?>
