<?php
// =======================================================
//  CONFIGURAÇÃO E CONEXÃO
//  Este arquivo faz o cadastro de um novo pet no banco de dados (tb_pets).
//  Usa Prepared Statements (PDO) para segurança.
// =======================================================

// Garantir que a sessão esteja ativa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// O objeto de conexão ($pdo) deve estar disponível (carregado via home.php)
// Se $pdo não estiver definida, tenta usar $conect.
$pdo = $pdo ?? $conect ?? null; 

if (!$pdo) {
    echo "<div class='alert alert-danger'>Erro de Conexão: O objeto PDO não foi encontrado.</div>";
    return;
}

// -----------------------------------------------------------
// OBTÉM ID DO USUÁRIO LOGADO DIRETAMENTE DA SESSÃO
// -----------------------------------------------------------
$id_usuario_logado = $_SESSION['senhaUser'] ?? 0;

if ($id_usuario_logado <= 0) {
    echo "<div class='alert alert-danger mt-3'>Acesso Negado: Usuário não autenticado ou ID de sessão inválido.</div>";
    return; // Para a execução do script
}
?>

<form role="form" action="" method="post" enctype="multipart/form-data">
    <div class="card-body">

        <div class="form-group">
            <label for="nome_pet">Nome do Pet</label>
            <input type="text" class="form-control" name="nome_pet" id="nome_pet" required placeholder="Nome do animal" maxlength="100">
        </div>

        <div class="form-group">
            <label for="especie_pet">Espécie</label>
            <input type="text" class="form-control" name="especie_pet" id="especie_pet" required placeholder="Ex: Cão, Gato, Pássaro" maxlength="50">
        </div>

        <div class="form-group">
            <label for="raca_pet">Raça</label>
            <input type="text" class="form-control" name="raca_pet" id="raca_pet" placeholder="Raça do animal (opcional)" maxlength="50">
        </div>

        <div class="form-group">
            <label for="nascimento_pet">Data de Nascimento</label>
            <input type="date" class="form-control" name="nascimento_pet" id="nascimento_pet">
        </div>

        <div class="form-group">
            <label for="foto_pet">Foto do Pet</label>
            <div class="custom-file">
                <!-- Javascript para atualizar o label da foto ao escolher o arquivo -->
                <input type="file" class="custom-file-input" name="foto_pet" id="foto_pet" onchange="document.getElementById('file-label-pet').innerHTML = this.files[0].name">
                <label class="custom-file-label" for="foto_pet" id="file-label-pet">Escolher imagem</label>
            </div>
        </div>

        <div class="form-check mt-2">
            <input type="checkbox" class="form-check-input" id="check_cadastro_pet" name="confirmacao" required>
            <label class="form-check-label" for="check_cadastro_pet">Confirmo que as informações do pet estão corretas</label>
        </div>

    </div>

    <div class="card-footer">
        <button type="submit" name="cadastrar_pet" class="btn btn-success">
            <i class="fas fa-paw"></i> Cadastrar Pet
        </button>
    </div>
</form>

<?php
//-----------------------------------------------------------
// PROCESSAMENTO DO FORMULÁRIO DE CADASTRO
//-----------------------------------------------------------

if (isset($_POST['cadastrar_pet'])) {

    // Sanitização e Leitura
    $nome_pet       = trim($_POST['nome_pet']);
    $especie_pet    = trim($_POST['especie_pet']);
    $raca_pet       = !empty($_POST['raca_pet']) ? trim($_POST['raca_pet']) : null;
    $nascimento_pet = !empty($_POST['nascimento_pet']) ? $_POST['nascimento_pet'] : null;
    
    // O ID do usuário já foi validado e está na variável $id_usuario_logado

    // ---------------------------
    // PROCESSAMENTO DO UPLOAD DE FOTO
    // ---------------------------

    $foto_pet = 'avatar-padrao.png'; // Nome padrão se não houver upload

    if (!empty($_FILES['foto_pet']['name']) && $_FILES['foto_pet']['error'] === 0) {

        $ext = strtolower(pathinfo($_FILES['foto_pet']['name'], PATHINFO_EXTENSION));
        $permitidos = ["jpg", "jpeg", "png", "gif"];

        if (in_array($ext, $permitidos)) {
            
            // Define o caminho ABSOLUTO para a pasta de imagens (adaptado para pets: /img/pets/)
            $pasta_destino = realpath(__DIR__ . '/../../img/pets/'); 
            
            // Se a pasta não existir, tenta criá-la
            if (!$pasta_destino) {
                $pasta_destino = __DIR__ . '/../../img/pets/';
                if (!mkdir($pasta_destino, 0775, true)) {
                    error_log("Erro: Não foi possível criar o diretório de upload: " . $pasta_destino);
                    $pasta_destino = null; 
                }
            }

            if ($pasta_destino) {
                $novoNome = uniqid("pet_") . "." . $ext;
                
                // Tenta mover o arquivo
                if (move_uploaded_file($_FILES['foto_pet']['tmp_name'], $pasta_destino . '/' . $novoNome)) {
                    $foto_pet = $novoNome;
                } else {
                     error_log("Erro: Falha ao mover o arquivo de upload para o destino: " . $pasta_destino);
                }
            }
        } else {
             echo '<div class="alert alert-warning mt-3">Tipo de arquivo não permitido para a foto do pet. Use JPG, PNG ou GIF.</div>';
        }
    }

    // ---------------------------
    // INSERÇÃO NO BANCO DE DADOS (tb_pets)
    // ----------------------------

    $sql = "INSERT INTO tb_pets 
            (nome_pet, especie_pet, raca_pet, nascimento_pet, foto_pet, id_user)
            VALUES 
            (:nome_pet, :especie_pet, :raca_pet, :nascimento_pet, :foto_pet, :id_user)";

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nome_pet'       => $nome_pet,
            ':especie_pet'    => $especie_pet,
            ':raca_pet'       => $raca_pet,
            ':nascimento_pet' => $nascimento_pet,
            ':foto_pet'       => $foto_pet,
            ':id_user'        => $id_usuario_logado // ID seguro da sessão
        ]);

        echo '<div class="alert alert-success mt-3"><i class="fas fa-check-circle"></i> 🐾 Pet cadastrado com sucesso!</div>';
        // Redireciona para a listagem de pets após 2 segundos (assumindo 'acao=pets')
        echo '<meta http-equiv="refresh" content="2;url=home.php?acao=pets">'; 

    } catch (PDOException $e) {
        error_log("ERRO PDO NO CADASTRO DE PET: " . $e->getMessage());
        echo '<div class="alert alert-danger mt-3"><i class="fas fa-exclamation-triangle"></i> Erro ao cadastrar o pet. Contate o suporte.</div>';
    }
}
?>