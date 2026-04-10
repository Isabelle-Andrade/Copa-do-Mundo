<?php 

    class Selecao{
        private $conn;
        private $table = "selecoes"; 

        public function __construct($db){
            $this ->conn = $db; 
        }

        //READ
        public function buscarTodos(){
            $query = "SELECT * FROM " . $this->table. " ORDER BY nome ASC"; 
            $stmt = $this->conn->prepare($query); 
            $stmt->execute(); 
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        //CREATE

        public function salvar($dados){
            $query = "INSERT INTO " . $this->table. " (nome, grupo , titulos, criado_em) VALUES (:nome, :grupo, :titulos, :criado_em)"; 
            $stmt = $this->conn->prepare($query);

        
            $stmt -> bindParam(':nome', $dados['nome']);
            $stmt -> bindParam(':grupo', $dados['grupo']);
            $stmt -> bindParam(':titulos', $dados['titulos']);
            $stmt -> bindParam(':criado_em', $dados['criado_em']);
        
            return $stmt->execute();
        }
        //UPDATE
        public function atualizarDados($dados){
            $query = "UPDATE " . $this->table. "
                SET nome =:nome, grupo = :grupo, titulos = :titulos,  criado_em = :criado_em
                WHERE id = :id";

            $stmt = $this->conn->prepare($query);
        
            $stmt -> bindParam(':nome', $dados['nome']);
            $stmt -> bindParam(':grupo', $dados['grupo']);
            $stmt -> bindParam(':titulos', $dados['titulos']);
            $stmt -> bindParam(':criado_em', $dados['criado_em']);
            $stmt -> bindParam(':id', $dados['id']);
            return $stmt->execute();
        }

        public function buscarPorId($id) {
            $query = "SELECT * FROM " .$this->table . " WHERE id= ? LIMIT 0,1";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(1, $id);
            $stmt-> execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);

        }

        //DELETE
        public function deletar($id) {
            $query = "DELETE FROM " . $this->table . " WHERE id= ?";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(1, $id);
            return $stmt->execute();
        }
 }
?>