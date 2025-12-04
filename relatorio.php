<?php
// =======================================================
// ARQUIVO: relatoriopdf.php
// RESPONSÁVEL POR GERAR O RELATÓRIO PDF COMPLETO DE PETS DO USUÁRIO
// =======================================================

// -----------------------------------------------------------
// 1. INCLUSÃO DA BIBLIOTECA PDF
// ATENÇÃO: É necessário ter a biblioteca FPDF instalada e no caminho correto.
require('../fpdf/fpdf.php'); 

// -----------------------------------------------------------
// 2. CONFIGURAÇÃO E CONEXÃO
// -----------------------------------------------------------

// Garantir que a sessão esteja ativa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// PADRONIZAÇÃO DA CONEXÃO: Tenta usar $pdo, se não, usa $conect.
$conexao = null;
if (isset($pdo)) {
    $conexao = $pdo;
} elseif (isset($conect)) {
    $conexao = $conect;
}

if (!$conexao) {
    // Erro crítico se a conexão não for encontrada
    die("Erro de Conexão: O objeto PDO de conexão não foi encontrado (\$pdo ou \$conect).");
}

// -----------------------------------------------------------
// 3. OBTÉM E VALIDA o ID DO USUÁRIO
// -----------------------------------------------------------

// Obtém o ID do usuário logado diretamente da sessão para segurança
$id_user = $_SESSION['senhaUser'] ?? 0;

if ($id_user <= 0) {
    die("Acesso Negado: ID de usuário inválido na sessão.");
}

// -----------------------------------------------------------
// 4. CONSULTA AO BANCO DE DADOS (Tabela tb_pets)
// -----------------------------------------------------------

$pets = [];
// Seleciona os dados relevantes dos pets do usuário logado
$select = "SELECT nome_pet, especie_pet, raca_pet, nascimento_pet 
           FROM tb_pets 
           WHERE id_user = :id_user 
           ORDER BY nome_pet ASC";

try {
    // Usa a variável de conexão padronizada
    $result = $conexao->prepare($select); 
    $result->bindParam(':id_user', $id_user, PDO::PARAM_INT);
    $result->execute();
    $pets = $result->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("ERRO PDO NO RELATÓRIO DE PETS: " . $e->getMessage());
    die("Erro ao consultar o banco de dados para gerar o relatório de pets.");
}

// -----------------------------------------------------------
// 5. GERAÇÃO DO PDF USANDO FPDF
// -----------------------------------------------------------

class PDF extends FPDF {
    // Cabeçalho (Header)
    function Header() {
        // Título do Relatório
        $this->SetFont('Arial', 'B', 15);
        $this->Cell(80); // Move para a direita
        // TÍTULO CORRIGIDO PARA PETS
        $this->Cell(30, 10, utf8_decode('Relatório Completo de Pets'), 0, 0, 'C');
        
        // Data e Hora da Geração
        $this->SetFont('Arial', '', 8);
        $this->Cell(0, 10, utf8_decode('Gerado em: ') . date('d/m/Y H:i:s'), 0, 1, 'R');
        
        // Linha de separação
        $this->Ln(5);
    }

    // Rodapé (Footer)
    function Footer() {
        $this->SetY(-15); // Posição a 1.5 cm do fundo
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, utf8_decode('Página ') . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }

    // Tabela de Dados (Pets)
    function TabelaDePets($header, $data) {
        // Larguras das colunas (Total 190mm)
        $w = array(50, 40, 40, 60); 
        
        // Cabeçalho da Tabela
        $this->SetFillColor(52, 152, 219); // Azul primário do AdminLTE
        $this->SetTextColor(255); // Texto branco
        $this->SetDrawColor(41, 128, 185);
        $this->SetLineWidth(.3);
        $this->SetFont('Arial', 'B', 10);
        
        // Adiciona UTF8 para caracteres especiais no cabeçalho
        $header = array_map('utf8_decode', $header);
        
        for($i = 0; $i < count($header); $i++)
            $this->Cell($w[$i], 7, $header[$i], 1, 0, 'C', true); // Centraliza o cabeçalho
        $this->Ln();

        // Linhas de Dados
        $this->SetFillColor(240, 248, 255); // Cor de fundo mais clara (Alternativa)
        $this->SetTextColor(0);
        $this->SetFont('Arial', '', 10);
        $fill = false;

        if (empty($data)) {
            $this->Cell(array_sum($w), 6, utf8_decode('Nenhum pet encontrado para este usuário.'), 'LR', 0, 'C', $fill);
            $this->Ln();
        } else {
            foreach($data as $row) {
                // Formata a data de nascimento para o formato brasileiro
                $nascimento_formatado = !empty($row['nascimento_pet']) 
                    ? date('d/m/Y', strtotime($row['nascimento_pet'])) 
                    : 'Não informada';

                // Nome
                $this->Cell($w[0], 6, utf8_decode($row['nome_pet']), 'LR', 0, 'L', $fill);
                // Espécie
                $this->Cell($w[1], 6, utf8_decode($row['especie_pet']), 'LR', 0, 'L', $fill);
                // Raça
                $this->Cell($w[2], 6, utf8_decode($row['raca_pet'] ?? 'N/A'), 'LR', 0, 'L', $fill);
                // Data Nascimento
                $this->Cell($w[3], 6, utf8_decode($nascimento_formatado), 'LR', 0, 'L', $fill);
                $this->Ln();
                $fill = !$fill; // Alterna a cor de fundo
            }
        }
        
        // Linha de fechamento
        $this->Cell(array_sum($w), 0, '', 'T', 1);
    }
}

// Cria o objeto PDF
$pdf = new PDF();
$pdf->AliasNbPages(); // Habilita o uso de {nb} para o total de páginas

$pdf->AddPage();
$pdf->SetFont('Arial', '', 12);
$pdf->SetMargins(10, 10, 10); // Define margens

// NOVOS CABEÇALHOS PARA PETS
$header = array('Nome', 'Espécie', 'Raça', 'Data de Nascimento');
$pdf->TabelaDePets($header, $pets); // CHAMA A NOVA FUNÇÃO

$pdf->Output('I', 'Relatorio_Pets_' . date('Ymd_His') . '.pdf');

// O 'I' no Output faz com que o PDF seja exibido diretamente no navegador
// Mude para 'D' para forçar o download
?>