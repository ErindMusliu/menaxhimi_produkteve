<?php

include_once("../config/Database.php");

class Kategori extends Database{
    public function shtoKategori($emri, $pershkrimi){
        $sql = "insert into kategorite(emri,pershkrimi) value('$emri','$pershkrimi')";

        $result = $this->conn->query($sql);

        if($result){
            header("Location: ../pages/kategori-table.php");
        }
    }

    public function merrKategorite() {
        $sql = "select * from kategorite";

        $result = $this->conn->query($sql);

        if($result){
            return $result->fetch_all(MYSQLI_ASSOC);
        }
    }

    public function merrKategoriSipasId($id) {
        $sql = "select * from kategorite where id='$id'";

        $result = $this->conn->query($sql);

        if($result){
            return $result->fetch_assoc();
        }
    }

    public function perditesoKategori($id, $emri, $pershkrimi) {
        $sql = "update kategorite set emri='$emri',pershkrimi='$pershkrimi' where id='$id'";

        $result = $this->conn->query($sql);

        if($result){
            header("Location: ../pages/kategori-table.php");
        }
    }

    public function fshiKategori($id) {
        $sql = "delete from kategorite where id='$id'";

        $result = $this->conn->query($sql);

        if($result){
            header("Location: ../pages/kategori-table.php");
        }
    }

    public function meShtrenjte(){
        $sql = "select * from kategorite order by cmimi desc";

        $result = $this->conn->query($sql);

        if($result){
            header("Location: ../pages/shtrenjte.php");
        }
    }
}