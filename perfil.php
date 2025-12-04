<?php
// REMOVIDA verificação de login

include_once('../config/conexao.php');
include_once('../includes/header.php');

// Buscando dados do usuário (ID fixo ou primeiro da tabela, já que não há login)
$stmt = $conect->prepare("SELECT * FROM tb_user LIMIT 1");
$stmt->execute();
$dados = $stmt->fetch(PDO::FETCH_ASSOC);

$id_user     = $dados['id_user'];
$nome_user   = $dados['nome_user'];
$email_user  = $dados['email_user'];
$foto_user   = $dados['foto_user'];
?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Editar Perfil</h1>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="row">

        <!-- Formulário -->
        <div class="col-md-6">
          <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">Alterar Dados</h3>
            </div>

            <form role="form" action="" method="post" enctype="multipart/form-data">
              <div class="card-body">
                
                <div class="form-group">
                  <label>Nome</label>
                  <input type="text" class="form-control" name="nome" required 
                         value="<?php echo htmlspecialchars($nome_user); ?>">
                </div>

                <div class="form-group">
                  <label>E-mail</label>
                  <input type="email" class="form-control" name="email" required 
                         value="<?php echo htmlspecialchars($email_user); ?>">
                </div>

                <div class="form-group">
                  <label>Nova Senha</label>
                  <input type="password" class="form-control" name="senha" 
                         placeholder="Deixe vazio para manter a atual">
                </div>

                <div class="form-group">
                  <label>Avatar do usuário</label>
                  <div class="custom-file">
                    <input type="file" class="custom-file-input" name="foto">
                    <label class="custom-file-label">Escolher imagem</label>
                  </div>
                </div>
              </div>

              <div class="card-footer">
                <button type="submit" name="upPerfil" class="btn btn-primary">
                  <i class="fas fa-save"></i> Salvar Alterações
                </button>
              </div>
            </form>

<?php
// PROCESSAMENTO
if (isset($_POST['upPerfil'])) {

  $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_STRING);
  $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
  $senha_nova = trim($_POST['senha'] ?? '');

  // Buscar dados antigos
  $stmt = $conect->prepare("SELECT foto_user, senha_user FROM tb_user WHERE id_user = :id");
  $stmt->bindParam(':id', $id_user);
  $stmt->execute();
  $dados_antigos = $stmt->fetch(PDO::FETCH_ASSOC);

  $senha_antiga = $dados_antigos['senha_user'];
  $foto_antiga = $dados_antigos['foto_user'];
  $pasta = "../img/user/";
  $novoNome = $foto_antiga;

  // Upload de nova imagem
  if (!empty($_FILES['foto']['name'])) {
    $extensao = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
    if (in_array($extensao, ["jpg", "jpeg", "png", "gif"])) {
      $novoNome = uniqid("user_") . ".$extensao";
      move_uploaded_file($_FILES['foto']['tmp_name'], $pasta . $novoNome);
    }
  }

  // Senha
  if (!empty($senha_nova)) {
    $senha_hash = password_hash($senha_nova, PASSWORD_DEFAULT);
  } else {
    $senha_hash = $senha_antiga;
  }

  // Atualizar banco
  $update = "UPDATE tb_user 
             SET nome_user=:nome, email_user=:email, senha_user=:senha, foto_user=:foto 
             WHERE id_user=:id";
  $result = $conect->prepare($update);
  $result->bindParam(':id', $id_user);
  $result->bindParam(':nome', $nome);
  $result->bindParam(':email', $email);
  $result->bindParam(':senha', $senha_hash);
  $result->bindParam(':foto', $novoNome);
  $result->execute();

  echo '<div class="alert alert-success mt-3">Perfil atualizado com sucesso!</div>';
}
?>
          </div>
        </div>

        <!-- Dados Atuais -->
        <div class="col-md-6">
          <div class="card">
            <div class="card-header"><h3 class="card-title">Dados Atuais</h3></div>
            <div class="card-body text-center">
              <?php
                $caminho_foto = !empty($foto_user) ? "../img/user/$foto_user" : "../img/avatar_p/avatar-padrao.png";

                echo "<img src='$caminho_foto' 
                       style='width:200px;height:200px;border-radius:100%;object-fit:cover;'>";

                echo "<h3 class='mt-3'>" . htmlspecialchars($nome_user) . "</h3>";
                echo "<p>" . htmlspecialchars($email_user) . "</p>";
              ?>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>
</div>

<?php include_once('../includes/footer.php'); ?>
