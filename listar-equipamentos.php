<?php

include('includes/conexao.php');
include('includes/header.php');

$busca = $_GET['busca'] ?? '';

$sql = "
SELECT
    e.*,
    f.nome AS fabricante,
    d.nome AS departamento,
    t.nome AS tipoequipamento,
    fi.descricao AS faixaip
FROM equipamentos e

LEFT JOIN fabricantes f
    ON f.id = e.fabricante_id

LEFT JOIN departamentos d
    ON d.id = e.departamento_id

LEFT JOIN tipos_equipamentos t
    ON t.id = e.tipoequipamento_id

LEFT JOIN faixas_ip fi
    ON fi.id = e.faixaip_id
";

if(!empty($busca)){

    $busca = $conexao->real_escape_string($busca);

    $sql .= "
    WHERE
        e.eqp_codigo LIKE '%{$busca}%'
        OR e.ipdoeqto LIKE '%{$busca}%'
        OR d.nome LIKE '%{$busca}%'
    ";
}

$sql .= " ORDER BY e.id DESC";

$query = $conexao->query($sql);

?>

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2 class="titulo-pagina mb-0">
        Equipamentos Cadastrados
    </h2>

    <a href="cadastro-equipamento.php" class="btn btn-success">
        Novo Equipamento
    </a>

</div>

<div class="card shadow-sm">

    <div class="card-body">

        <form method="GET">

            <div class="row mb-4">

                <div class="col-md-10">

                    <input
                        type="text"
                        name="busca"
                        class="form-control"
                        placeholder="Pesquisar por código, ip e depto..."
                        value="<?= htmlspecialchars($busca) ?>"
                    >

                </div>

                <div class="col-md-2">

                    <button
                        type="submit"
                        class="btn btn-primary w-100"
                    >
                        Buscar
                    </button>

                </div>

            </div>

        </form>

        <div class="table-responsive">

            <table class="table table-striped table-hover align-middle">

                <thead class="table-dark">

                    <tr>
                        <th>ID</th>
                        <th>Código</th>
                        <th>Fabricante</th>
                        <th>Tipo</th>
                        <th>Modelo</th>
                        <th>IP</th>
                        <th>Departamento</th>
                        <th>Usuário</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>

                </thead>

                <tbody>

                <?php if($query->num_rows > 0){ ?>

                    <?php while($equipamento = $query->fetch_assoc()){ ?>

                        <tr>

                            <td>
                                <?= $equipamento['id'] ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($equipamento['eqp_codigo']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($equipamento['fabricante']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($equipamento['tipoequipamento']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($equipamento['eqp_modelo']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($equipamento['ipdoeqto']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($equipamento['departamento']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($equipamento['usuario']) ?>
                            </td>

                            <td>

                                <?php
                                $status = $equipamento['eqp_status'];

                                switch($status){

                                    case 'ATIVO':
                                        $badge = 'success';
                                        break;

                                    case 'ESTOQUE':
                                        $badge = 'secondary';
                                        break;

                                    case 'MANUTENCAO':
                                        $badge = 'warning';
                                        break;

                                    case 'INATIVO':
                                        $badge = 'danger';
                                        break;

                                    default:
                                        $badge = 'primary';
                                }
                                ?>

                                <span class="badge bg-<?= $badge ?>">
                                    <?= $status ?>
                                </span>

                            </td>

                            <td>

                                <a
                                    href="editar-equipamento.php?id=<?= $equipamento['id'] ?>"
                                    class="btn btn-warning btn-sm"
                                >
                                    Editar
                                </a>

                                <a
                                    href="excluir-equipamento.php?id=<?= $equipamento['id'] ?>"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Deseja realmente descartar este equipamento?')"
                                >
                                    Descartar
                                </a>

                            </td>

                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>

                        <td colspan="10" class="text-center">

                            Nenhum equipamento encontrado.

                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php
include('includes/footer.php');
?>