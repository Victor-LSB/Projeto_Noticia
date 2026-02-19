<?php
class noticias {
    private $autorId;
    private $categoriaId;
    private $id;
    private $titulo;
    private $subtitulo;
    private $conteudo;
    private $imagem_capa;
    private $data_publicacao;

    //SETTER 
    public function setTitulo($novoTitulo) {
        if(!empty($novoTitulo)) {
            $this->titulo = $novoTitulo;
        } else {
            throw new Exception("O título não pode ser vazio.");
        }
    }
    
    public function setSubtitulo($novoSubtitulo) {
        if(!empty($novoSubtitulo)) {
            $this->subtitulo = $novoSubtitulo;
        } else {
            throw new Exception("O subtítulo não pode ser vazio.");
        }
    }
    public function setId($novoId) {
        if(is_numeric($novoId) && $novoId > 0 || $novoId === null) {
            $this->id = $novoId;
        } else {
            throw new Exception("ID inválido.");
        }
    }
    public function setConteudo($novoConteudo) {
        if(!empty($novoConteudo)) {
            $this->conteudo = $novoConteudo;
        } else {
            throw new Exception("O conteúdo não pode ser vazio.");
        }
    }
    public function setCategoriaId($novaCategoriaId) {
        if(is_numeric($novaCategoriaId) && $novaCategoriaId > 0) {
            $this->categoriaId = $novaCategoriaId;
        } else {
            throw new Exception("ID de categoria inválido.");
        }
    }
    public function setAutorId($novoAutorId) {
        if(is_numeric($novoAutorId) && $novoAutorId > 0) {
            $this->autorId = $novoAutorId;
        } else {
            throw new Exception("ID de autor inválido.");
        }
    }
    public function setImagemCapa($novoImagemCapa) {
        $this->imagem_capa = $novoImagemCapa;
    }
    public function setDataPublicacao($novaDataPublicacao) {
        $this->data_publicacao = $novaDataPublicacao;
    }
    //GETTER 
    public function getTitulo() {
        return $this->titulo;
    }
    public function getSubtitulo() {
        return $this->subtitulo;
    }
    public function getConteudo() {
        return $this->conteudo;
    }
    public function getCategoriaId() {
        return $this->categoriaId;
    }
    public function getAutorId() {
        return $this->autorId;
    }
    public function getImagemCapa() {
        return $this->imagem_capa;
    }
    public function getDataPublicacao() {
        return $this->data_publicacao;
    }

    //CONSTRUTOR
    public function __construct($autorId, $categoriaId, $id, $titulo, $subtitulo, $conteudo, $imagem_capa, $data_publicacao) {
        $this->setAutorId($autorId);
        $this->setCategoriaId($categoriaId);
        $this->setId($id);
        $this->setTitulo($titulo);
        $this->setSubtitulo($subtitulo);
        $this->setConteudo($conteudo);
        $this->setImagemCapa($imagem_capa);
        $this->setDataPublicacao($data_publicacao);
    }

    public function inserir($pdo){
        $sql = "INSERT INTO noticias (autor_id, categoria_id, titulo, subtitulo, conteudo, imagem_capa, data_publicacao) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$this->autorId, $this->categoriaId, $this->titulo, $this->subtitulo, $this->conteudo, $this->imagem_capa, $this->data_publicacao]);
        
    }

}

?>