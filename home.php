<?php
// =======================================================
//  HOME / CONTROLADOR PRINCIPAL
// =======================================================

// Carrega header (session, menu, configs, PDO, etc.)
include_once('../includes/header.php');

// Define um caminho base absoluto para o conteúdo, 
// o que torna a inclusão de arquivos mais segura.
define('BASE_CONTENT_PATH', __DIR__ . '/conteudo/');

// -------------------------------------------------------
//  ROTEAMENTO
// -------------------------------------------------------

// 1. Sanitização e Valor Padrão
// A sanitização é mantida por boa prática, mas a validação principal é a whitelist.
$acao = filter_input(INPUT_GET, 'acao', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$acao = $acao ?: 'bemvindo';

// 2. Lista de rotas válidas (somente páginas permitidas)
// Aqui, definimos APENAS o nome do arquivo, e o diretório é fixado no BASE_CONTENT_PATH.
$rotas = [
    'bemvindo'        => 'bemvindo.php',
    'pets'            => 'lista_pets.php',
    'cadastrar_pet'   => 'cadastro_pet.php',
    'editar_pet'      => 'update_pet.php',
    'detalhes_pet'    => 'detalhes_pet.php',

    // Módulo Usuários
    'perfil'          => 'perfil.php',

    // Relatórios
    'relatorio'       => 'relatorio.php',
];

// 3. Validação da Rota
// Se a página não existir na whitelist, volta ao "bemvindo".
if (!array_key_exists($acao, $rotas)) {
    $acao = 'bemvindo';
}

// 4. Caminho Completo
// O caminho completo é construído a partir do BASE_CONTENT_PATH + nome do arquivo.
$caminho_completo = BASE_CONTENT_PATH . $rotas[$acao];

// --------------
// 5. REMOÇÃO DA LÓGICA DE AJUSTE AUTOMÁTICO
// A lógica de ajuste foi removida para tornar a estrutura de diretórios determinística
// e mais segura, focando apenas no caminho definido em BASE_CONTENT_PATH.
// --------------
?>

<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>
                        <?=
                            // Formata o título: "cadastrar_pet" -> "Cadastrar Pet"
                            ucfirst(str_replace('_', ' ', $acao));
                        ?>
                    </h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <?php
            // 6. Inclusão Segura
            if (file_exists($caminho_completo)) {
                include_once($caminho_completo);

            } else {
                // ERRO 404 SE O ARQUIVO REAL NÃO FOR ENCONTRADO
                // Inclui uma mensagem mais clara, indicando que o erro 404 é interno (arquivo não encontrado)
                echo "
                <div class='alert alert-danger'>
                    <h5><i class='fas fa-exclamation-triangle'></i> Erro Interno (404)</h5>
                    O arquivo de conteúdo para a ação '{$acao}' não foi encontrado.<br>
                    Caminho verificado: <code>{$caminho_completo}</code><br>
                    Verifique a estrutura de diretórios.
                </div>";
            }
            ?>

        </div>
    </section>

</div>

<?php include_once('../includes/footer.php'); ?>