<?php
include('includes/conexao.php');
include('includes/header.php');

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
    Cadastro de Equipamento
</h2>

<form action="salvar-equipamento.php" method="POST">

<div class="card mb-4">
    <div class="card-header">
        Identificação
    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-3 mb-3">
                <label class="form-label">
                    Código
                </label>

                <input
                    type="text"
                    name="eqp_codigo"
                    class="form-control"
                    required
                >
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label">
                    Fabricante
                </label>
                    <select
                        name="fabricante_id"
                        class="form-select"
                        required
                    >
                        <option value="">
                            Selecione
                        </option>

                        <?php while($fabricante = $fabricantes->fetch_assoc()){ ?>

                            <option value="<?= $fabricante['id'] ?>">
                                <?= $fabricante['nome'] ?>
                            </option>

                        <?php } ?>

                    </select>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label">
                    Tipo Equipamento
                </label>
                    <select
                        name="tipoequipamento_id"
                        class="form-select"
                        required
                    >
                        <option value="">
                            Selecione
                        </option>

                        <?php while($tipo = $tipos->fetch_assoc()){ ?>

                            <option value="<?= $tipo['id'] ?>">
                                <?= $tipo['nome'] ?>
                            </option>

                        <?php } ?>

                    </select>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label">
                    Departamento
                </label>
                    <select
                        name="departamento_id"
                        class="form-select"
                        required
                    >
                        <option value="">
                            Selecione
                        </option>

                        <?php while($departamento = $departamentos->fetch_assoc()){ ?>

                            <option value="<?= $departamento['id'] ?>">
                                <?= $departamento['nome'] ?>
                            </option>

                        <?php } ?>

                    </select>
            </div>

        </div>

    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        Informações do Equipamento
    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-4 mb-3">
                <label>Nº Série</label>
                <input type="text" name="eqp_numserie" class="form-control">
            </div>

            <div class="col-md-4 mb-3">
                <label>Modelo</label>
                <input type="text" name="eqp_modelo" class="form-control">
            </div>

            <div class="col-md-4 mb-3">
                <label>Usuário</label>
                <input type="text" name="usuario" class="form-control">
            </div>

        </div>

        <div class="row">

            <div class="col-md-4 mb-3">
                <label>Processador</label>
                <input type="text" name="processador" class="form-control">
            </div>

            <div class="col-md-4 mb-3">
                <label>Memória RAM</label>
                <input type="text" name="memoriaram" class="form-control">
            </div>

            <div class="col-md-4 mb-3">
                <label>Status</label>

                <select
                    name="eqp_status"
                    class="form-select"
                >
                    <option value="ATIVO">ATIVO</option>
                    <option value="EM_USO">EM USO</option>
                    <option value="ESTOQUE">ESTOQUE</option>
                    <option value="MANUTENCAO">MANUTENÇÃO</option>
                    <option value="INATIVO">INATIVO</option>
                </select>

            </div>

        </div>

    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        Rede
    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-6 mb-3">
                <label>IP do Equipamento</label>
                <input type="text" name="ipdoeqto" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Faixa IP</label>
                    <select
                        name="faixaip_id"
                        class="form-select"
                        required
                    >
                        <option value="">
                            Selecione
                        </option>

                        <?php while($faixa = $faixas->fetch_assoc()){ ?>

                            <option value="<?= $faixa['id'] ?>">
                                <?= $faixa['descricao'] ?>
                            </option>

                        <?php } ?>

                    </select>
            </div>

        </div>

    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        Compra
    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-3 mb-3">
                <label>Nota Fiscal</label>
                <input type="text" name="eqp_nfiscal" class="form-control">
            </div>

            <div class="col-md-3 mb-3">
                <label>Data Compra</label>
                <input type="date" name="eqp_dtcompra" class="form-control">
            </div>

            <div class="col-md-3 mb-3">
                <label>Garantia</label>
                <input type="date" name="eqp_dtvencgarantia" class="form-control">
            </div>

            <div class="col-md-3 mb-3">
                <label>Valor Compra</label>
                <input type="number" step="0.01" name="eqp_valorcompra" class="form-control">
            </div>

        </div>

    </div>
</div>


<div class="card mb-4">
    <div class="card-header">
        Controle
    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-4">
                <label>CNPJ Fornecedor</label>
                <input
                    type="text"
                    name="eqp_cnpj"
                    class="form-control"
                >
            </div>

            <div class="col-md-4">
                <label>Quantidade</label>
                <input
                    type="number"
                    name="eqp_qtde"
                    value="1"
                    class="form-control"
                >
            </div>

            <div class="col-md-4">
                <label>Renovado</label>

                <select
                    name="renovado"
                    class="form-select"
                >
                    <option value="NAO">Não</option>
                    <option value="SIM">Sim</option>
                </select>
            </div>

        </div>

    </div>
</div>


<div class="card mb-4">
    <div class="card-header">
        Observações
    </div>

    <div class="card-body">

        <textarea
            name="eqp_observacao"
            rows="5"
            class="form-control"
        ></textarea>

    </div>
</div>

<button
    type="submit"
    class="btn btn-success"
>
    Salvar Equipamento
</button>

<a
    href="index.php"
    class="btn btn-secondary"
>
    Voltar
</a>

</form>

<?php
include('includes/footer.php');
?>