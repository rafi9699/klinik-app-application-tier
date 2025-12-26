<?php
require_once '../config/Database.php';

class PasienDAO {
    public function insert($nama, $umur, $keluhan) {
        $db = Database::connect();
        $stmt = $db->prepare(
            "INSERT INTO pasien(nama, umur, keluhan) VALUES (?,?,?)"
        );
        $stmt->execute([$nama, $umur, $keluhan]);
    }
}
