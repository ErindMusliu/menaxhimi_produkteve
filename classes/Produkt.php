<?php

include_once("../config/Database.php");

class Produkt extends Database{
    public function shtoProdukt($emri, $pershkrimi, $cmimi, $sasia, $foto, $kategoria_id){
        $sql = "insert into produktet(emri, pershkrimi, cmimi, sasia, foto, kategoria_id) value('$emri', '$pershkrimi', '$cmimi', '$sasia', '$foto', '$kategoria_id')";

        $result = $this->conn->query($sql);

        if($result){
            header("Location: index.php");
        }
    }

    public function merrProduktet(){
        $sql = "select k.emri as kategoria,p.id,p.emri,p.pershkrimi,p.cmimi,p.sasia,p.kategoria_id from produktet p join kategorite k on k.id=p.kategoria_id";

        $result = $this->conn->query($sql);
        
        if($result){
            return $result->fetch_all(MYSQLI_ASSOC);
        }
    }

    public function merrProduktSipasId($id){
        $sql = "select * from produktet where id='$id'";

        $result = $this->conn->query($sql);

        if($result){
            return $result->fetch_assoc();
        }
    }

    public function perditesoProdukt($id, $emri, $pershkrimi, $cmimi, $sasia, $kategoria_id) {
        $sql = "update produktet set emri='$emri',pershkrimi='$pershkrimi',cmimi='$cmimi',sasia='$sasia',kategoria_id='$kategoria_id' where id='$id'";

        $result = $this->conn->query($sql);

        if($result){
            header("Location: ../pages/produkte-table.php");
        }
    }

    public function fshiProdukt($id) {
        $sql = "delete from produktet where id='$id'";

        $result = $this->conn->query($sql);

        if($result){
            header("Location: ../pages/produkte-table.php");
        }
    }

    public function search($search){
        $sql = "select * from produktet where emri like '$search%' or pershkrimi like '$search%'";

        $result = $this->conn->query($sql);

        if($result){
            return $result->fetch_all(MYSQLI_ASSOC);
        }
    }

    public function meLire(){
        $sql = "select * from produktet order by cmimi asc";

        $result = $this->conn->query($sql);

        if($result){
            return $result->fetch_all(MYSQLI_ASSOC);
        }
    }

    public function meShtrenjte(){
        $sql = "select * from produktet order by cmimi desc";

        $result = $this->conn->query($sql);

        if($result){
            return $result->fetch_all(MYSQLI_ASSOC);
        }
    }
}