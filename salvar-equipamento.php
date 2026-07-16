<?php

include('includes/conexao.php');

if($_SERVER['REQUEST_METHOD'] != 'POST'){
    header('Location: cadastro-equipamento.php');
    exit;
}

$eqp_codigo          = $_POST['eqp_codigo'] ?? '';
$fabricante_id     = $_POST['fabricante_id'] ?? '';
$tipoequipamento_id = $_POST['tipoequipamento_id'] ?? '';
$departamento_id    = $_POST['departamento_id'] ?? '';
$eqp_numserie        = $_POST['eqp_numserie'] ?? '';
$eqp_modelo          = $_POST['eqp_modelo'] ?? '';
$eqp_nfiscal         = $_POST['eqp_nfiscal'] ?? '';
$eqp_dtcompra        = $_POST['eqp_dtcompra'] ?? null;
$eqp_dtvencgarantia  = $_POST['eqp_dtvencgarantia'] ?? null;
$eqp_valorcompra     = $_POST['eqp_valorcompra'] ?? 0;
$eqp_cnpj            = $_POST['eqp_cnpj'] ?? '';
$eqp_qtde            = $_POST['eqp_qtde'] ?? 1;
$usuario             = $_POST['usuario'] ?? '';
$ipdoeqto            = $_POST['ipdoeqto'] ?? '';
$faixaip_id         = $_POST['faixaip_id'] ?? '';
$processador         = $_POST['processador'] ?? '';
$memoriaram          = $_POST['memoriaram'] ?? '';
$renovado            = $_POST['renovado'] ?? 'NAO';
$eqp_status          = $_POST['eqp_status'] ?? 'ATIVO';
$eqp_observacao      = $_POST['eqp_observacao'] ?? '';

$sql = "
INSERT INTO equipamentos
(
    eqp_codigo,
    fabricante_id,
    tipoequipamento_id,
    departamento_id,
    eqp_numserie,
    eqp_modelo,
    eqp_nfiscal,
    eqp_dtcompra,
    eqp_dtvencgarantia,
    eqp_valorcompra,
    eqp_cnpj,
    eqp_qtde,
    usuario,
    ipdoeqto,
    faixaip_id,
    processador,
    memoriaram,
    renovado,
    eqp_status,
    eqp_observacao
)
VALUES
(
    ?,?,?,?,?,?,?,?,?,?,
    ?,?,?,?,?,?,?,?,?,?
)
";

$stmt = $conexao->prepare($sql);

if(!$stmt){
    die('Erro no prepare: ' . $conexao->error);
}


$stmt->bind_param(
    "ssssssssssssssssssss",
    $eqp_codigo,
    $fabricante_id,
    $tipoequipamento_id,
    $departamento_id,
    $eqp_numserie,
    $eqp_modelo,
    $eqp_nfiscal,
    $eqp_dtcompra,
    $eqp_dtvencgarantia,
    $eqp_valorcompra,
    $eqp_cnpj,
    $eqp_qtde,
    $usuario,
    $ipdoeqto,
    $faixaip_id,
    $processador,
    $memoriaram,
    $renovado,
    $eqp_status,
    $eqp_observacao
);


if($stmt->execute()){

    echo "
    <script>
        alert('Equipamento cadastrado com sucesso!');
        window.location='cadastro-equipamento.php';
    </script>
    ";

}else{

    die('Erro ao executar: ' . $stmt->error);
}