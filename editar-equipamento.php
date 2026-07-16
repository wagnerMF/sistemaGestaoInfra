<?php

include('includes/conexao.php');
include('includes/header.php');

$id = $_GET['id'] ?? 0;

if(empty($id)){
    header('Location: listar-equipamentos.php');
    exit;
}

/*
|--------------------------------------------------------------------------
| CARREGA EQUIPAMENTO
|--------------------------------------------------------------------------
*/

$sql = "
SELECT *
FROM equipamentos
WHERE id = ?
LIMIT 1
";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$resultado = $stmt->get_result();

if($resultado->num_rows == 0){

    echo "
    <div class='alert alert-danger'>
        Equipamento não encontrado.
    </div>
    ";

    include('includes/footer.php');
    exit;
}

$equipamento = $resultado->fetch_assoc();

/*
|--------------------------------------------------------------------------
| COMBOS
|--------------------------------------------------------------------------
*/

$fabricantes = $conexao->query("
    SELECT id, nome
    FROM fabricantes
    WHERE status='ATIVO'
    ORDER BY nome
");

$departamentos = $conexao->query("
    SELECT id, nome
    FROM departamentos
    WHERE status='ATIVO'
    ORDER BY nome
");

$tipos = $conexao->query("
    SELECT id, nome
    FROM tipos_equipamentos
    WHERE status='ATIVO'
    ORDER BY nome
");

$faixas = $conexao->query("
    SELECT id, descricao
    FROM faixas_ip
    WHERE status='ATIVO'
    ORDER BY descricao
");

?>

<h2 class="titulo-pagina">
    Editar Equipamento
</h2>

<form action="atualizar-equipamento.php" method="POST">

<input
    type="hidden"
    name="id"
    value="<?= $equipamento['id'] ?>"
>

<!-- IDENTIFICAÇÃO -->

<div class="card mb-4">

    <div class="card-header">
        Identificação
    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-3 mb-3">

                <label>Código</label>

                <input
                    type="text"
                    name="eqp_codigo"
                    class="form-control"
                    value="<?= htmlspecialchars($equipamento['eqp_codigo']) ?>"
                    required
                >

            </div>

            <div class="col-md-3 mb-3">

                <label>Fabricante</label>

                <select
                    name="fabricante_id"
                    class="form-select"
                    required
                >

                    <option value="">Selecione</option>

                    <?php while($fabricante = $fabricantes->fetch_assoc()){ ?>

                        <option
                            value="<?= $fabricante['id'] ?>"
                            <?= ($fabricante['id'] == $equipamento['fabricante_id']) ? 'selected' : '' ?>
                        >
                            <?= $fabricante['nome'] ?>
                        </option>

                    <?php } ?>

                </select>

            </div>

            <div class="col-md-3 mb-3">

                <label>Tipo Equipamento</label>

                <select
                    name="tipoequipamento_id"
                    class="form-select"
                    required
                >

                    <option value="">Selecione</option>

                    <?php while($tipo = $tipos->fetch_assoc()){ ?>

                        <option
                            value="<?= $tipo['id'] ?>"
                            <?= ($tipo['id'] == $equipamento['tipoequipamento_id']) ? 'selected' : '' ?>
                        >
                            <?= $tipo['nome'] ?>
                        </option>

                    <?php } ?>

                </select>

            </div>

            <div class="col-md-3 mb-3">

                <label>Departamento</label>

                <select
                    name="departamento_id"
                    class="form-select"
                    required
                >

                    <option value="">Selecione</option>

                    <?php while($departamento = $departamentos->fetch_assoc()){ ?>

                        <option
                            value="<?= $departamento['id'] ?>"
                            <?= ($departamento['id'] == $equipamento['departamento_id']) ? 'selected' : '' ?>
                        >
                            <?= $departamento['nome'] ?>
                        </option>

                    <?php } ?>

                </select>

            </div>

        </div>

    </div>

</div>

<!-- INFORMAÇÕES -->

<div class="card mb-4">

    <div class="card-header">
        Informações do Equipamento
    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-4 mb-3">
                <label>Nº Série</label>
                <input type="text" name="eqp_numserie" class="form-control"
                       value="<?= htmlspecialchars($equipamento['eqp_numserie']) ?>">
            </div>

            <div class="col-md-4 mb-3">
                <label>Modelo</label>
                <input type="text" name="eqp_modelo" class="form-control"
                       value="<?= htmlspecialchars($equipamento['eqp_modelo']) ?>">
            </div>

            <div class="col-md-4 mb-3">
                <label>Usuário</label>
                <input type="text" name="usuario" class="form-control"
                       value="<?= htmlspecialchars($equipamento['usuario']) ?>">
            </div>

        </div>

        <div class="row">

            <div class="col-md-4 mb-3">
                <label>Processador</label>
                <input type="text" name="processador" class="form-control"
                       value="<?= htmlspecialchars($equipamento['processador']) ?>">
            </div>

            <div class="col-md-4 mb-3">
                <label>Memória RAM</label>
                <input type="text" name="memoriaram" class="form-control"
                       value="<?= htmlspecialchars($equipamento['memoriaram']) ?>">
            </div>

            <div class="col-md-4 mb-3">

                <label>Status</label>

                <select
                    name="eqp_status"
                    class="form-select"
                >

                    <?php
                    $status = [
                        'ATIVO',
                        'EM_USO',
                        'ESTOQUE',
                        'MANUTENCAO',
                        'DESCARTE',
                        'INATIVO'
                    ];

                    foreach($status as $item){
                    ?>

                    <option
                        value="<?= $item ?>"
                        <?= ($equipamento['eqp_status'] == $item) ? 'selected' : '' ?>
                    >
                        <?= $item ?>
                    </option>

                    <?php } ?>

                </select>

            </div>

        </div>

    </div>

</div>

<!-- REDE -->

<div class="card mb-4">

    <div class="card-header">
        Rede
    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-6 mb-3">

                <label>IP do Equipamento</label>

                <input
                    type="text"
                    name="ipdoeqto"
                    class="form-control"
                    value="<?= htmlspecialchars($equipamento['ipdoeqto']) ?>"
                >

            </div>

            <div class="col-md-6 mb-3">

                <label>Faixa IP</label>

                <select
                    name="faixaip_id"
                    class="form-select"
                >

                    <option value="">Selecione</option>

                    <?php while($faixa = $faixas->fetch_assoc()){ ?>

                        <option
                            value="<?= $faixa['id'] ?>"
                            <?= ($faixa['id'] == $equipamento['faixaip_id']) ? 'selected' : '' ?>
                        >
                            <?= $faixa['descricao'] ?>
                        </option>

                    <?php } ?>

                </select>

            </div>

        </div>

    </div>

</div>

<!-- COMPRA -->

<div class="card mb-4">

    <div class="card-header">
        Compra
    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-3 mb-3">
                <label>Nota Fiscal</label>
                <input type="text" name="eqp_nfiscal" class="form-control"
                       value="<?= htmlspecialchars($equipamento['eqp_nfiscal']) ?>">
            </div>

            <div class="col-md-3 mb-3">
                <label>Data Compra</label>
                <input type="date" name="eqp_dtcompra" class="form-control"
                       value="<?= $equipamento['eqp_dtcompra'] ?>">
            </div>

            <div class="col-md-3 mb-3">
                <label>Garantia</label>
                <input type="date" name="eqp_dtvencgarantia" class="form-control"
                       value="<?= $equipamento['eqp_dtvencgarantia'] ?>">
            </div>

            <div class="col-md-3 mb-3">
                <label>Valor Compra</label>
                <input type="number" step="0.01" name="eqp_valorcompra" class="form-control"
                       value="<?= $equipamento['eqp_valorcompra'] ?>">
            </div>

        </div>

    </div>

</div>

<!-- CONTROLE -->

<div class="card mb-4">

    <div class="card-header">
        Controle
    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-4">
                <label>CNPJ</label>
                <input type="text" name="eqp_cnpj" class="form-control"
                       value="<?= htmlspecialchars($equipamento['eqp_cnpj']) ?>">
            </div>

            <div class="col-md-4">
                <label>Quantidade</label>
                <input type="number" name="eqp_qtde" class="form-control"
                       value="<?= $equipamento['eqp_qtde'] ?>">
            </div>

            <div class="col-md-4">

                <label>Renovado</label>

                <select name="renovado" class="form-select">

                    <option value="SIM"
                        <?= ($equipamento['renovado'] == 'SIM') ? 'selected' : '' ?>>
                        Sim
                    </option>

                    <option value="NAO"
                        <?= ($equipamento['renovado'] == 'NAO') ? 'selected' : '' ?>>
                        Não
                    </option>

                </select>

            </div>

        </div>

    </div>

</div>

<!-- OBSERVAÇÃO -->

<div class="card mb-4">

    <div class="card-header">
        Observações
    </div>

    <div class="card-body">

        <textarea
            name="eqp_observacao"
            rows="5"
            class="form-control"
        ><?= htmlspecialchars($equipamento['eqp_observacao']) ?></textarea>

    </div>

</div>

<button type="submit" class="btn btn-success">
    Atualizar Equipamento
</button>

<a href="listar-equipamentos.php" class="btn btn-secondary">
    Voltar
</a>

</form>

<?php include('includes/footer.php'); ?>