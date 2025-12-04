<?php
// =======================================================
//  PÁGINA DE LISTAGEM DE PETS
// =======================================================

// -----------------------------------------------------------
// CONFIGURAÇÃO E CONEXÃO
// -----------------------------------------------------------

// Garantir que a sessão esteja ativa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// O objeto de conexão ($pdo) deve estar disponível
if (!isset($pdo)) {
    if (isset($conect)) {
        $pdo = $conect;
    } else {
        echo "<div class='alert alert-danger'>Erro de Conexão: O objeto PDO não foi encontrado.</div>";
        return;
    }
}

// OBTÉM ID DO USUÁRIO LOGADO
$id_usuario_logado = $_SESSION['senhaUser'] ?? 0;

if ($id_usuario_logado <= 0) {
    echo "<div class='alert alert-danger mt-3'>Acesso Negado: Usuário não autenticado ou ID de sessão inválido.</div>";
    return;
}

// -----------------------------------------------------------
// CONSULTA AO BANCO DE DADOS
// -----------------------------------------------------------

$pets = [];
$sql = "SELECT * FROM tb_pets WHERE id_user = :id_user ORDER BY nome_pet ASC";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id_user', $id_usuario_logado, PDO::PARAM_INT);
    $stmt->execute();
    $pets = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("ERRO PDO NA LISTAGEM DE PETS: " . $e->getMessage());
    echo '<div class="alert alert-danger mt-3">Erro ao carregar a lista de pets. Contate o suporte.</div>';
}

// Função para calcular a idade a partir da data de nascimento
function calcularIdade($dataNascimento) {
    if (empty($dataNascimento)) {
        return 'N/A';
    }
    $dataAtual = new DateTime();
    $dataNasc = new DateTime($dataNascimento);
    $diferenca = $dataNasc->diff($dataAtual);
    
    // Retorna anos ou meses, dependendo da idade
    if ($diferenca->y > 0) {
        return $diferenca->y . ' ano(s)';
    } elseif ($diferenca->m > 0) {
        return $diferenca->m . ' mes(es)';
    } else {
        return 'Recente';
    }
}
?>

<!-- ============================================== -->
<!-- ESTRUTURA VISUAL (AdminLTE) -->
<!-- ============================================== -->

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h3 class="card-title"><i class="fas fa-list-ul"></i> Meus Pets Cadastrados</h3>
                <div class="card-tools">
                    <a href="home.php?acao=cadastro_pet" class="btn btn-sm btn-light">
                        <i class="fas fa-plus-circle"></i> Novo Pet
                    </a>
                </div>
            </div>
            
            <div class="card-body">
                <?php if (empty($pets)): ?>
                    <div class="alert alert-warning text-center">
                        <i class="fas fa-exclamation-triangle"></i> Você ainda não tem nenhum pet cadastrado. 
                        <a href="home.php?acao=cadastro_pet" class="alert-link">Clique aqui para cadastrar o primeiro!</a>
                    </div>
                <?php else: ?>

                    <!-- Tabela DataTables. Usamos #example1 conforme configurado no footer.php -->
                    <table id="example1" class="table table-bordered table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Foto</th>
                                <th>Nome</th>
                                <th>Espécie</th>
                                <th>Raça</th>
                                <th>Idade</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pets as $pet): ?>
                            <tr>
                                <td class="text-center" style="width: 80px;">
                                    <img src="../img/pets/<?= htmlspecialchars($pet['foto_pet']) ?>" 
                                         alt="<?= htmlspecialchars($pet['nome_pet']) ?>" 
                                         class="img-circle elevation-2" 
                                         style="width: 50px; height: 50px; object-fit: cover;"
                                         onerror="this.onerror=null; this.src='../img/pets/avatar-padrao.png';"
                                    >
                                </td>
                                <td><?= htmlspecialchars($pet['nome_pet']) ?></td>
                                <td><?= htmlspecialchars($pet['especie_pet']) ?></td>
                                <td><?= htmlspecialchars($pet['raca_pet'] ?? 'N/A') ?></td>
                                <td><?= calcularIdade($pet['nascimento_pet']) ?></td>
                                <td style="width: 150px;">
                                    <a href="home.php?acao=editar_pet&id=<?= $pet['id_pet'] ?>" class="btn btn-xs btn-primary" title="Editar Pet">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="home.php?acao=historico_pet&id=<?= $pet['id_pet'] ?>" class="btn btn-xs btn-secondary" title="Histórico Clínico">
                                        <i class="fas fa-file-medical"></i>
                                    </a>
                                    <!-- Botão de exclusão (necessita de um modal de confirmação no arquivo principal) -->
                                    <button type="button" class="btn btn-xs btn-danger" 
                                            data-toggle="modal" 
                                            data-target="#modal-deletar-<?= $pet['id_pet'] ?>"
                                            title="Excluir Pet">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>

                            <!-- Modal de Confirmação de Exclusão (Para cada Pet) -->
                            <div class="modal fade" id="modal-deletar-<?= $pet['id_pet'] ?>">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header bg-danger">
                                            <h4 class="modal-title">Confirmar Exclusão</h4>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Tem certeza que deseja excluir o pet <strong><?= htmlspecialchars($pet['nome_pet']) ?></strong>? Esta ação é irreversível.</p>
                                        </div>
                                        <div class="modal-footer justify-content-between">
                                            <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                                            <a href="home.php?acao=excluir_pet&id=<?= $pet['id_pet'] ?>" class="btn btn-danger">Excluir Permanentemente</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>