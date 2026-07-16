<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include('includes/conexao.php');

if($_SERVER['REQUEST_METHOD'] != 'POST'){
    header('Location: listar-equipamentos.php');
    exit;
}

$id = $_POST['id'] ?? 0;

$eqp_codigo          = $_POST['eqp_codigo'] ?? '';
$fabricante_id       = $_POST['fabricante_id'] ?? '';
$tipoequipamento_id  = $_POST['tipoequipamento_id'] ?? '';
$departamento_id     = $_POST['departamento_id'] ?? '';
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
$faixaip_id          = $_POST['faixaip_id'] ?? null;
$processador         = $_POST['processador'] ?? '';
$memoriaram          = $_POST['memoriaram'] ?? '';
$renovado            = $_POST['renovado'] ?? 'NAO';
$eqp_status          = $_POST['eqp_status'] ?? 'ATIVO';
$eqp_observacao      = $_POST['eqp_observacao'] ?? '';

/*
|--------------------------------------------------------------------------
| VALIDAÇÕES
|--------------------------------------------------------------------------
*/

$erros = [];

if(empty($eqp_codigo)){
    $erros[] = "Código";
}

if(empty($fabricante_id)){
    $erros[] = "Fabricante";
}

if(empty($tipoequipamento_id)){
    $erros[] = "Tipo Equipamento";
}

if(empty($departamento_id)){
    $erros[] = "Departamento";
}

if(count($erros) > 0){

    $mensagem = "Preencha os campos obrigatórios:\n\n";
    $mensagem .= implode("\n", $erros);

    die("
    <script>
        alert(" . json_encode($mensagem) . ");
        history.back();
    </script>
    ");
}

/*
|--------------------------------------------------------------------------
| UPDATE
|--------------------------------------------------------------------------
*/

$sql = "
UPDATE equipamentos
SET

    eqp_codigo = ?,
    fabricante_id = ?,
    tipoequipamento_id = ?,
    departamento_id = ?,
    eqp_numserie = ?,
    eqp_modelo = ?,
    eqp_nfiscal = ?,
    eqp_dtcompra = ?,
    eqp_dtvencgarantia = ?,
    eqp_valorcompra = ?,
    eqp_cnpj = ?,
    eqp_qtde = ?,
    usuario = ?,
    ipdoeqto = ?,
    faixaip_id = ?,
    processador = ?,
    memoriaram = ?,
    renovado = ?,
    eqp_status = ?,
    eqp_observacao = ?,
    data_atualizacao = NOW()

WHERE id = ?
";

$stmt = $conexao->prepare($sql);

if(!$stmt){
    die("Erro no prepare: " . $conexao->error);
}

$stmt->bind_param(
    "siiisssssdsisissssssi",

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
    $eqp_observacao,
    $id
);

if($stmt->execute()){

    echo "
    <script>
        alert('Equipamento atualizado com sucesso!');
        window.location='listar-equipamentos.php';
    </script>
    ";

}else{

    die("Erro ao atualizar: " . $stmt->error);
}