<?php
// =======================================================
//  PÁGINA DE BOAS-VINDAS / DASHBOARD
//  Esta página é carregada por padrão (home.php?acao=bemvindo)
// =======================================================

// Verifica se a variável de conexão ($pdo) está disponível
if (!isset($pdo)) {
    if (isset($conect)) {
        $pdo = $conect;
    } else {
        echo "<div class='alert alert-danger'>Erro de Conexão: Objeto PDO não encontrado.</div>";
        return;
    }
}

// -----------------------------------------------------------
// OBTÉM INFORMAÇÕES DO USUÁRIO E CONTAGENS
// -----------------------------------------------------------
$id_usuario_logado = $_SESSION['senhaUser'] ?? 0;
$nome_usuario = $_SESSION['nomeUser'] ?? 'Proprietário';

$total_pets = 0;
$total_agendamentos = 0;

if ($id_usuario_logado > 0) {
    try {
        // 1. Contagem de Pets Cadastrados
        $sql_pets = "SELECT COUNT(*) FROM tb_pets WHERE id_user = :id_user";
        $stmt_pets = $pdo->prepare($sql_pets);
        $stmt_pets->bindParam(':id_user', $id_usuario_logado, PDO::PARAM_INT);
        $stmt_pets->execute();
        $total_pets = $stmt_pets->fetchColumn();

        // 2. Contagem de Agendamentos (Assumindo que tb_agenda exista)
        // Nota: Assumindo uma tabela 'tb_agenda' com o campo 'id_user' para o proprietário.
        $sql_agenda = "SELECT COUNT(*) FROM tb_agenda WHERE id_user = :id_user";
        $stmt_agenda = $pdo->prepare($sql_agenda);
        $stmt_agenda->bindParam(':id_user', $id_usuario_logado, PDO::PARAM_INT);
        $stmt_agenda->execute();
        $total_agendamentos = $stmt_agenda->fetchColumn();
        
    } catch (PDOException $e) {
        error_log("ERRO PDO NO DASHBOARD: " . $e->getMessage());
        // Em caso de erro, as contagens permanecem em 0
    }
}
?>

<!-- ============================================== -->
<!-- ESTRUTURA VISUAL DO DASHBOARD (AdminLTE) -->
<!-- ============================================== -->

<div class="row">
    <div class="col-12">
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            <h5><i class="icon fas fa-paw"></i> Olá, <?= htmlspecialchars($nome_usuario) ?>!</h5>
            Bem-vindo(a) à Mais Clínica. Utilize o menu lateral para gerenciar seus pets e agendamentos.
        </div>
    </div>
</div>

<div class="row">
    <!-- Caixa de Informação: Total de Pets -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3><?= $total_pets ?></h3>
                <p>Pets Cadastrados</p>
            </div>
            <div class="icon">
                <i class="fas fa-dog"></i>
            </div>
            <a href="home.php?acao=pets" class="small-box-footer">
                Ver todos os Pets <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Caixa de Informação: Total de Agendamentos -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3><?= $total_agendamentos ?></h3>
                <p>Agendamentos Pendentes</p>
            </div>
            <div class="icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <a href="#" class="small-box-footer">
                Ir para Agendamentos <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Caixa de Informação: Perfil -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>Perfil</h3>
                <p>Gerencie Seus Dados</p>
            </div>
            <div class="icon">
                <i class="fas fa-user-circle"></i>
            </div>
            <a href="home.php?acao=perfil" class="small-box-footer">
                Acessar Perfil <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Caixa de Informação: Relatórios -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>Relatórios</h3>
                <p>Histórico e Estatísticas</p>
            </div>
            <div class="icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <a href="home.php?acao=relatorio" class="small-box-footer">
                Ver Relatórios <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Card de Conteúdo Principal / Dicas -->
    <section class="col-lg-12">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h3 class="card-title"><i class="fas fa-info-circle"></i> Dicas para a Saúde do Seu Pet</h3>
            </div>
            <div class="card-body">
                <p>
                    Lembre-se de manter a vacinação do seu pet em dia! O calendário de vacinas é crucial para proteger seu amiguinho contra doenças graves.
                    Você pode cadastrar um novo pet a qualquer momento clicando em "Cadastrar Pet" no menu.
                </p>
                <ul>
                    <li>Garanta que seu pet tenha acesso a água fresca o dia todo.</li>
                    <li>Exercícios diários ajudam a manter o peso e a saúde mental do animal.</li>
                    <li>Consulte um veterinário regularmente para *check-ups*.</li>
                </ul>
            </div>
        </div>
    </section>
</div>