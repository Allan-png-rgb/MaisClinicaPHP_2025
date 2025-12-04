<?php
// Inclui o arquivo de conexão com o banco de dados
include_once('config/conexao.php');

// Define as variáveis de mensagens
$mensagem_sucesso = '';
$mensagem_erro = '';
$cadastro_valido = true; // Flag de validação

// Verifica se o formulário foi enviado
if (isset($_POST['botao'])) {
    // 1. RECEBIMENTO E SANITIZAÇÃO DE DADOS
    $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_STRING, FILTER_FLAG_NO_ENCODE_QUOTES);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    // Campos Telefone e Endereço foram removidos
    $senha = isset($_POST['senha']) ? password_hash($_POST['senha'], PASSWORD_DEFAULT) : null;
    
    // Define o avatar padrão, pois a foto foi removida do formulário
    $novoNome = 'avatar-padrao.png'; 
    
    // Validação básica dos campos
    if (empty($nome) || empty($email) || empty($_POST['senha'])) {
        $mensagem_erro = '<div class="alert alert-danger alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h5><i class="icon fas fa-exclamation-triangle"></i> Erro de Validação!</h5>
                            Por favor, preencha todos os campos obrigatórios.
                        </div>';
        $cadastro_valido = false;
    }

    // 2. INSERÇÃO NO BANCO DE DADOS (Apenas se tudo for válido)
    if ($cadastro_valido) {
        // ATENÇÃO: A consulta SQL foi alterada para remover 'telefone_user' e 'endereco_user'.
        // O banco de dados SÓ deve ter 'foto_user', 'nome_user', 'email_user', 'senha_user' para esta versão funcionar sem erros.
        $cadastro = "INSERT INTO tb_user (foto_user, nome_user, email_user, senha_user) 
                     VALUES (:foto, :nome, :email, :senha)";

        try {
            $result = $conect->prepare($cadastro);
            $result->bindParam(':nome', $nome, PDO::PARAM_STR);
            $result->bindParam(':email', $email, PDO::PARAM_STR);
            // Os campos ':telefone' e ':endereco' foram removidos do bind
            $result->bindParam(':senha', $senha, PDO::PARAM_STR);
            $result->bindParam(':foto', $novoNome, PDO::PARAM_STR); // Usa o avatar padrão
            $result->execute();
            $contar = $result->rowCount();

            if ($contar > 0) {
                $mensagem_sucesso = '<div class="alert alert-success alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h5><i class="icon fas fa-check"></i> Cadastro Concluído!</h5>
                            Seu cadastro de proprietário foi realizado com sucesso. Agora você pode fazer o login!
                        </div>';
            } else {
                $mensagem_erro = '<div class="alert alert-danger alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h5><i class="icon fas fa-times"></i> Erro!</h5>
                            Os dados não foram inseridos. Tente novamente.
                        </div>';
            }
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) { // Duplicidade (E-mail UNIQUE)
                 $mensagem_erro = '<div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <h5><i class="icon fas fa-exclamation-triangle"></i> E-mail Já Cadastrado!</h5>
                    O endereço de E-mail fornecido já está em uso. Por favor, utilize outro e-mail ou faça o login.
                </div>';
            } else {
                error_log("ERRO DE PDO NO CADASTRO: " . $e->getMessage());
                $mensagem_erro = '<div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <h5><i class="icon fas fa-exclamation-triangle"></i> Erro Grave!</h5>
                    Ocorreu um erro interno ao tentar inserir os dados.
                </div>';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt_br">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>New Agenda 2.0 | Cadastro de Proprietário</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
</head>
<body class="hold-transition login-page">
<div class="login-box" style="width: 450px;"> 
    <div class="login-logo">
        <a href="cad_user.php" style="font-size: 25px"><b>Cadastro de Proprietário</b> <i class="fas fa-paw"></i></a>
    </div>
    <div class="card">
        <div class="card-body login-card-body">
            <p class="login-box-msg">Cadastre seus dados para acessar o sistema</p>

            <div class="container">
                <?php echo $mensagem_sucesso; ?>
                <?php echo $mensagem_erro; ?>
            </div>

            <form action="" method="post"> 
                
                <div class="input-group mb-3">
                    <input type="text" name="nome" class="form-control" placeholder="Nome Completo" maxlength="80" required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-user"></span>
                        </div>
                    </div>
                </div>

                <div class="input-group mb-3">
                    <input type="email" name="email" class="form-control" placeholder="E-mail (Será o seu login)" maxlength="100" required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-envelope"></span>
                        </div>
                    </div>
                </div>
                
                <div class="input-group mb-3">
                    <input type="password" name="senha" class="form-control" placeholder="Crie uma Senha" required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12" style="margin-bottom: 25px">
                        <button type="submit" name="botao" class="btn btn-primary btn-block">
                        <i class="fas fa-check-circle"></i> Finalizar Cadastro
                        </button>
                    </div>
                    </div>
            </form>
        
            <p style="text-align: center;">
                <a href="index.php" class="text-center">Já tem cadastro? Voltar para o Login!</a>
            </p>
        </div>
        </div>
</div>
<script src="plugins/jquery/jquery.min.js"></script>
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="dist/js/adminlte.min.js"></script>

</body>
</html>