<?php
class Event {
    private $conn;
    private $table_name = "eventos";

    public $id;
    public $tipo;
    public $titulo;
    public $descricao;
    public $localizacao;
    public $provincia;
    public $data_ocorrencia;
    public $status;
    public $imagem_base64;
    public $created_by;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function read($tipo = null, $status = null, $data = null) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE 1=1";
        
        if($tipo) {
            $query .= " AND tipo = :tipo";
        }
        if($status) {
            $query .= " AND status = :status";
        }
        if($data) {
            $query .= " AND DATE(data_ocorrencia) = :data";
        }
        
        $query .= " ORDER BY created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        
        if($tipo) {
            $stmt->bindParam(':tipo', $tipo);
        }
        if($status) {
            $stmt->bindParam(':status', $status);
        }
        if($data) {
            $stmt->bindParam(':data', $data);
        }
        
        $stmt->execute();
        return $stmt;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                 SET tipo=:tipo, titulo=:titulo, descricao=:descricao, 
                     localizacao=:localizacao, provincia=:provincia, 
                     data_ocorrencia=:data_ocorrencia, status=:status, 
                     imagem_base64=:imagem_base64, created_by=:created_by";

        $stmt = $this->conn->prepare($query);

        $this->tipo = htmlspecialchars(strip_tags($this->tipo));
        $this->titulo = htmlspecialchars(strip_tags($this->titulo));
        $this->descricao = htmlspecialchars(strip_tags($this->descricao));
        $this->localizacao = htmlspecialchars(strip_tags($this->localizacao));
        $this->provincia = htmlspecialchars(strip_tags($this->provincia));
        $this->data_ocorrencia = htmlspecialchars(strip_tags($this->data_ocorrencia));
        $this->status = htmlspecialchars(strip_tags($this->status));

        $stmt->bindParam(":tipo", $this->tipo);
        $stmt->bindParam(":titulo", $this->titulo);
        $stmt->bindParam(":descricao", $this->descricao);
        $stmt->bindParam(":localizacao", $this->localizacao);
        $stmt->bindParam(":provincia", $this->provincia);
        $stmt->bindParam(":data_ocorrencia", $this->data_ocorrencia);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":imagem_base64", $this->imagem_base64);
        $stmt->bindParam(":created_by", $this->created_by);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                 SET tipo=:tipo, titulo=:titulo, descricao=:descricao, 
                     localizacao=:localizacao, provincia=:provincia, 
                     data_ocorrencia=:data_ocorrencia, status=:status, 
                     imagem_base64=:imagem_base64
                 WHERE id=:id";

        $stmt = $this->conn->prepare($query);

        $this->tipo = htmlspecialchars(strip_tags($this->tipo));
        $this->titulo = htmlspecialchars(strip_tags($this->titulo));
        $this->descricao = htmlspecialchars(strip_tags($this->descricao));
        $this->localizacao = htmlspecialchars(strip_tags($this->localizacao));
        $this->provincia = htmlspecialchars(strip_tags($this->provincia));
        $this->data_ocorrencia = htmlspecialchars(strip_tags($this->data_ocorrencia));
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->id = htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(":tipo", $this->tipo);
        $stmt->bindParam(":titulo", $this->titulo);
        $stmt->bindParam(":descricao", $this->descricao);
        $stmt->bindParam(":localizacao", $this->localizacao);
        $stmt->bindParam(":provincia", $this->provincia);
        $stmt->bindParam(":data_ocorrencia", $this->data_ocorrencia);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":imagem_base64", $this->imagem_base64);
        $stmt->bindParam(":id", $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>