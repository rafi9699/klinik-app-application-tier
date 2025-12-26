<?php
require_once '../dao/PasienDAO.php';

class PasienService {
    private $dao;

    public function __construct() {
        $this->dao = new PasienDAO();
    }

    public function simpanPasien($data) {

        if (!$data || !isset($data['nama'], $data['umur'], $data['keluhan'])) {
            throw new Exception("Data pasien tidak valid");
        }

        $this->dao->insert(
            $data['nama'],
            $data['umur'],
            $data['keluhan']
        );
    }
}
