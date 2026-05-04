<?php
class Lagu
{
    private $conn;
    public function __construct($db)
    {
        $this->conn = $db;
    }
    public function getAll($limit, $offset, $sort)
    {
        return $this->conn->query("SELECT * FROM lagu ORDER BY $sort LIMIT $limit
OFFSET $offset");
    }
    public function count()
    {
        $res = $this->conn->query("SELECT COUNT(*) as total FROM lagu");
        return $res->fetch_assoc()['total'];
    }
    public function create($judul, $artist, $durasi)
    {
        return $this->conn->query("INSERT INTO lagu
VALUES(NULL,'$judul','$artist',$durasi)");
    }
    public function delete($id)
    {
        return $this->conn->query("DELETE FROM lagu WHERE id=$id");
    }
}
