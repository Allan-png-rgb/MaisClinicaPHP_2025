<?php
  
  // Inicia a sessão
  session_start(); 

  // Verifica se o usuário está autenticado
  if (isset($_SESSION['loginUser']) && !empty($_SESSION['loginUser']) && isset($_SESSION['senhaUser']) && !empty($_SESSION['senhaUser'])) {
      // Redireciona para a página home
      header("Location: paginas/home.php");
      exit; // Importante para parar a execução do script
  }
  
?>
<!DOCTYPE html>
<html lang="pt_br">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Mais Clínica | Log in</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
  
  <style>
    /* Cor de Fundo da página (Verde suave) */
    .login-page-custom {
        background-color: #b2e7a5ff !important; 
    }
    /* Estilo do Box dos campos */
    .login-card-body {
        /* COR DO BOX ALTERADA PARA VERDE MUITO PÁLIDO */
        background-color: #b3ebcfff; /* Verde menta muito claro */
        border-radius: 8px; 
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); 
        padding: 30px; 
    }
    .card {
        border: none; 
        border-radius: 10px;
    }
    /* COR DO TÍTULO E DAS PATINHAS: VERDE ESCURO (#1a7a44) */
    .login-logo a {
        color: #1a7a44; 
        text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
    }
    /* Ajuste para garantir que o input field fique branco e se destaque */
    .form-control {
        background-color: white !important;
    }
  </style>

</head>
<body class="hold-transition login-page login-page-custom"> 
<div class="login-box" style="width: 420px;">
  <div class="login-logo">
    <a href="index.php"><b>Mais Clínica</b> <i class="fas fa-paw"></i></a> 
  </div>
  <div class="card">
    <div class="card-body login-card-body">
      <p class="login-box-msg">Para acessar entre com E-mail e Senha</p>

      <form action="" method="post">
        <div class="form-group mb-3">
          <label for="email_login">E-mail</label>
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text"><i class="fas fa-envelope"></i></span>
            </div>
            <input type="email" id="email_login" name="email" class="form-control" placeholder="Digite seu E-mail...">
          </div>
        </div>
        
        <div class="form-group mb-3">
          <label for="senha_login">Senha</label>
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text"><i class="fas fa-lock"></i></span>
            </div>
            <input type="password" id="senha_login" name="senha" class="form-control" placeholder="Digite sua Senha...">
          </div>
        </div>
        
        <div class="row">
          <div class="col-8">
          </div>
          <div class="col-12" style="margin-bottom: 5px">
            <button type="submit" name="login" class="btn btn-success btn-block">
                <i class="fas fa-sign-in-alt"></i> Acessar a Clínica
            </button>
          </div>
          </div>
      </form>
      <?php
include_once('config/conexao.php');
                   
// Exibir mensagens com base na ação
if (isset($_GET['acao'])) {
    $acao = $_GET['acao'];
    if ($acao == 'negado') {
        echo '<div class="alert alert-danger"><button type="button" class="close" data-dismiss="alert">×</button>
        <strong>Erro ao Acessar o sistema!</strong> Efetue o login ;(</div>';
       
    } elseif ($acao == 'sair') {
        echo '<div class="alert alert-warning"><button type="button" class="close" data-dismiss="alert">×</button>
        <strong>Você acabou de sair da Mais Clinica!</strong> :(</div>';
       
    }
}

// Processar o formulário de login e senha
if (isset($_POST['login'])) {
    $login = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $senha = filter_input(INPUT_POST, 'senha', FILTER_DEFAULT);

    if ($login && $senha) {
        $select = "SELECT * FROM tb_user WHERE email_user = :emailLogin";

        try {
            $resultLogin = $conect->prepare($select);
            $resultLogin->bindParam(':emailLogin', $login, PDO::PARAM_STR);
            $resultLogin->execute();

            $verificar = $resultLogin->rowCount();
            if ($verificar > 0) {
                $user = $resultLogin->fetch(PDO::FETCH_ASSOC);

                // Verifica a senha
                if (password_verify($senha, $user['senha_user'])) {
                    // Criar sessão
                    $_SESSION['loginUser'] = $login;
                    $_SESSION['senhaUser'] = $user['id_user']; // Armazenando o ID do usuário

                    echo '<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert">×</button>
                    <strong>Logado com sucesso!</strong> Você será redirecionado para a agenda :)</div>';

                    // Redirecionamento após o sucesso
                    header("Refresh: 3; url=paginas/home.php?acao=bemvindo");
                } else {
                    echo '<div class="alert alert-danger">
                    <button type="button" class="close" data-dismiss="alert">×</button>
                    <strong>Erro!</strong> Senha incorreta, tente novamente.</div>';
                    // Redirecionamento após o erro (opcional, pode ser removido se o usuário for tentar de novo na mesma página)
                    header("Refresh: 5; url=index.php"); 
                }
            } else {
                echo '<div class="alert alert-danger">
                <button type="button" class="close" data-dismiss="alert">×</button>
                <strong>Erro!</strong> E-mail não encontrado, verifique seu login ou faça o cadastro.</div>';
                // Redirecionamento após o erro (opcional, pode ser removido se o usuário for tentar de novo na mesma página)
                header("Refresh: 5; url=index.php");
            }
        } catch (PDOException $e) {
            // Log the error instead of displaying it to the user
            error_log("ERRO DE LOGIN DO PDO: " . $e->getMessage());
            echo '<div class="alert alert-danger">
            <button type="button" class="close" data-dismiss="alert">×</button>
            <strong>Erro!</strong> Ocorreu um erro ao tentar fazer login. Por favor, tente novamente mais tarde.</div>';
        }
    } else {
        echo '<div class="alert alert-danger">
        <button type="button" class="close" data-dismiss="alert">×</button>
        <strong>Erro!</strong> Todos os campos são obrigatórios.</div>';
    }
}
      ?>
     
      <p style="text-align: center; padding-top: 25px">
        <a href="cad_user.php" class="text-center"><i class="fas fa-user-plus"></i> Se ainda não tem cadastro clique aqui!</a>
      </p>
    </div>
    </div>
</div>
<script src="plugins/jquery/jquery.min.js"></script>
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="dist/js/adminlte.min.js"></script>
</body>
</html>