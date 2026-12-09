
<?php
require_once __DIR__ . '/../../config/DataBase.php';

class MajorModel {
    private $db;

    public function __construct(DataBase $db) {
        $this->db = $db;
    }

    public function all() {
        $stmt = $this->db->getConnection()->prepare(
            "SELECT * FROM majors ORDER BY major_code ASC"
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findById($code) {
        $stmt = $this->db->getConnection()->prepare(
            "SELECT * FROM majors WHERE major_code = ?"
        );
        $stmt->execute([$code]);
        return $stmt->fetch();
    }

    public function create($code, $name) {
        $stmt = $this->db->getConnection()->prepare(
            "INSERT INTO majors (major_code, major_name)
             VALUES (?, ?)"
        );
        return $stmt->execute([$code, $name]);
    }

    public function update($code, $name) {
        $stmt = $this->db->getConnection()->prepare(
            "UPDATE majors SET major_name = ?
             WHERE major_code = ?"
        );
        return $stmt->execute([$name, $code]);
    }

    public function hasClasses($code) {
        $stmt = $this->db->getConnection()->prepare(
            "SELECT COUNT(*) FROM classes WHERE major_code = ?"
        );
        $stmt->execute([$code]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function delete($code) {
        $stmt = $this->db->getConnection()->prepare(
            "DELETE FROM majors WHERE major_code = ?"
        );
        return $stmt->execute([$code]);
    }
}
