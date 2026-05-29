<?php

require_once __DIR__ . '/../config/database.php';

class DosenRepository {

    private $pdo;

    public function __construct(){

        $this->pdo = Database::connect();
    }

    public function all($search=''){

        $sql = "SELECT * FROM dosen
                WHERE deleted_at IS NULL
                AND nama LIKE :search
                ORDER BY id DESC";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'search' => "%$search%"
        ]);

        return $stmt->fetchAll();
    }

    public function find($id){

        $stmt = $this->pdo->prepare(
            "SELECT * FROM dosen WHERE id = :id"
        );

        $stmt->execute([
            'id' => $id
        ]);

        return $stmt->fetch();
    }

    public function create($data){

        $stmt = $this->pdo->prepare(
            "INSERT INTO dosen
            (nidn,nama,email,program_studi,foto,status)

            VALUES
            (:nidn,:nama,:email,:program_studi,:foto,:status)"
        );

        return $stmt->execute([
            'nidn' => $data['nidn'],
            'nama' => $data['nama'],
            'email' => $data['email'],
            'program_studi' => $data['program_studi'],
            'foto' => $data['foto'],
            'status' => $data['status']
        ]);
    }

    public function update($id,$data){

        $stmt = $this->pdo->prepare(
            "UPDATE dosen
             SET nama=:nama,
                 email=:email,
                 program_studi=:program_studi,
                 status=:status
             WHERE id=:id"
        );

        return $stmt->execute([
            'id' => $id,
            'nama' => $data['nama'],
            'email' => $data['email'],
            'program_studi' => $data['program_studi'],
            'status' => $data['status']
        ]);
    }

    public function softDelete($id){

        $stmt = $this->pdo->prepare(
            "UPDATE dosen
             SET deleted_at = NOW()
             WHERE id = :id"
        );

        return $stmt->execute([
            'id' => $id
        ]);
    }
}