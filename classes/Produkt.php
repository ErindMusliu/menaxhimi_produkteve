<?php

include_once("../config/Database.php");

class Produkt extends Database{
    public function shtoProdukt($emri, $pershkrimi, $cmimi, $sasia, $img, $kategoria_id){
        $image_details=$this->upload('foto');
        $img=$image_details['foto'];

        $sql = "insert into produktet(emri, pershkrimi, cmimi, sasia, foto, kategoria_id) value('$emri', '$pershkrimi', '$cmimi', '$sasia', '$img', '$kategoria_id')";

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

    public function upload($field = 'foto'){
        $upload_report = [];
        $uploaded = false;
        $img_upload = null;
    
        if (!isset($_FILES[$field])) {
            $upload_report[] = "Fusha e fotos nuk ekziston.";
            return [
                'upload_report' => $upload_report,
                'uploaded' => false,
                'emri_fotos' => null
            ];
        }
    
        $n = $_FILES[$field];
    
        $image_name = $n['name'];
        $type       = $n['type'];
        $tmp_name   = $n['tmp_name'];
        $error      = $n['error'];
        $size       = $n['size'];
    
        if ($error == UPLOAD_ERR_OK) {
    
            if ($type == "image/png" || $type == "image/jpeg" || $type == "image/jpg") {
    
                if ($size <= 1000000) {
    
                    $img_upload = time() . "-" . $image_name; // gjenero një herë
    
                    if (move_uploaded_file($tmp_name, "images/librat/" . $img_upload)) {
                        $uploaded = true;
                    } else {
                        $upload_report[] = "Dështoi ruajtja e fotos në server.";
                        $img_upload = null;
                    }
    
                } else {
                    $upload_report[] = "Madhesia maksiale e fajllit te uploaduar duhet te jete 1.000.000 byte";
                }
            } else {
                $upload_report[] = "Upload duhet te jete i formatit png, jpg, jpeg";
            }
    
        } elseif ($error == UPLOAD_ERR_NO_FILE) {
         //    $upload_report[] = "Nuk keni zgjedhur asnjë foto.";
        } else {
    
            switch ($error) {
                case UPLOAD_ERR_INI_SIZE:
                    $upload_report[] = "Madhesia e fajllit te uploaduar eshte me e madhe se madhesia e lejuar ne php.ini";
                    break;
    
                case UPLOAD_ERR_FORM_SIZE:
                    $upload_report[] = "Madhesia e fajllit eshte me e madhe se MAX_FILE_SIZE e cakuar ne form";
                    break;
    
                case UPLOAD_ERR_PARTIAL:
                    $upload_report[] = "Fajlli eshte uploaduar pjeserisht";
                    break;
    
                case UPLOAD_ERR_NO_TMP_DIR:
                    $upload_report[] = "Mungon folderi tmp";
                    break;
    
                case UPLOAD_ERR_CANT_WRITE:
                    $upload_report[] = "Nuk ka mundesi te shkruhet ne disk";
                    break;
    
                case UPLOAD_ERR_EXTENSION:
                    $upload_report[] = "Ka problem me ndonje extension ne php";
                    break;
    
                default:
                    $upload_report[] = "Gabim i panjohur gjate upload-it";
            }
        }
    
        return [
            'upload_report' => $upload_report,
            'uploaded' => $uploaded,
            'emri_fotos' => $img_upload
        ];
    }
}