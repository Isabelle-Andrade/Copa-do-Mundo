<?php 
require_once './Model/Selecao.php';
require_once './config/Database.php';

class SelecaoController {
    private $db;
    private $selecoes;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();

        
        $this->selecoes = new Selecao($this->db);

    }
    public function index() {
        
        $times = $this->selecoes->buscarTodos();

        require_once './View/lista.php';
    }

    public function salvar() {
        
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $dados = [
                'nome'  => htmlspecialchars(trim($_POST['nome']), ENT_QUOTES, 'UTF-8'),
                'grupo'  => htmlspecialchars(trim($_POST['grupo']), ENT_QUOTES, 'UTF-8'),
                'titulos'  => htmlspecialchars(trim($_POST['titulos']), ENT_QUOTES, 'UTF-8'),
                'criado_em'  => htmlspecialchars(trim($_POST['criado_em']), ENT_QUOTES, 'UTF-8')
            ];

  
            //IMPEDIR QUE CAMPOS VAZIOS CHEGUEM NO BANCO
            if (empty($dados['nome'])|| empty($dados['grupo'])){

                header("Location: index.php?status=erro&msg=Preencha todos os campos!");
                exit;
            }

            //Chamar o Model para salvar dados limpos
            if ($this->selecoes->salvar($dados)){

                header("Location: index.php?status=sucesso");
                exit;

            } else {
                header("Location: index.php?status=erro&msg=Erro ao salvar");
                exit;
            }
        }
    }


    //CREATE
    public function criar(){
        require_once './Views/create.php';
    }

    public function editar($id){
        $time = $this->selecoes->buscarPorId($id);
        if ($time) {
            require_once './Views/edit.php';
        } else {
            header("Location: index.php?status=erro&msg=Aluno não encontrado");
        }
    }

    //UPDATE
    public function atualizarDados() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = [
                'id'    => (int)$_POST['id'],
                'nome'  => htmlspecialchars(trim($_POST['nome']), ENT_QUOTES, 'UTF-8'),
                'grupo'  => htmlspecialchars(trim($_POST['grupo']), ENT_QUOTES, 'UTF-8'),
                'titulos'  => htmlspecialchars(trim($_POST['matricula']), ENT_QUOTES, 'UTF-8'),
                'criado_em'  => htmlspecialchars(trim($_POST['criado_em']), ENT_QUOTES, 'UTF-8'),
            ];

            if($this->selecoes->atualizarDados($dados)){
                header("Location: index.php?status=sucesso&msg=Atualizado!");
            }
        }
    }

    //DELETE
    public function deletar($id) {
        if ($this->selecoes-> deletar($id)){
            header("Location: index.php?status=sucesso&msg=Excluído!");
        }
    }
}
?>