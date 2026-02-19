<?php
class Database {
    private $host = "localhost";
    private $db_name = "ead_projeto";
    private $user = "root";
    private $pass = "";
    private $charset = "utf8";
    public $conexao;

    public function conectar() {
        $this->conexao = null;

        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=" . $this->charset;
            $this->conexao = new PDO($dsn, $this->user, $this->pass);
            $this->conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo "Falha na conexão: " . $e->getMessage();
        }

        return $this->conexao;
    }

    

}
?>