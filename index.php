<?php

include('includes/conexao.php');
include('includes/header.php');

/*
|--------------------------------------------------------------------------
| CARDS
|--------------------------------------------------------------------------
*/

$totalEquipamentos = $conexao->query("
    SELECT COUNT(*) total
    FROM equipamentos
    WHERE eqp_status <> 'DESCARTE'
")->fetch_assoc()['total'];

$totalEmUso = $conexao->query("
    SELECT COUNT(*) total
    FROM equipamentos
    WHERE eqp_status='EM_USO'
")->fetch_assoc()['total'];

$totalEstoque = $conexao->query("
    SELECT COUNT(*) total
    FROM equipamentos
    WHERE eqp_status='ESTOQUE'
")->fetch_assoc()['total'];

$totalManutencao = $conexao->query("
    SELECT COUNT(*) total
    FROM equipamentos
    WHERE eqp_status='MANUTENCAO'
")->fetch_assoc()['total'];

$totalDescartados = $conexao->query("
    SELECT COUNT(*) total
    FROM equipamentos
    WHERE eqp_status='DESCARTE'
")->fetch_assoc()['total'];

$totalInativos = $conexao->query("
    SELECT COUNT(*) total
    FROM equipamentos
    WHERE eqp_status='INATIVO'
")->fetch_assoc()['total'];

/*
|--------------------------------------------------------------------------
| ÚLTIMOS EQUIPAMENTOS
|--------------------------------------------------------------------------
*/

$ultimosEquipamentos = $conexao->query("
    SELECT
        e.*,
        f.nome AS fabricante
    FROM equipamentos e
    LEFT JOIN fabricantes f
        ON f.id = e.fabricante_id
    ORDER BY e.id DESC
    LIMIT 5
");

/*
|--------------------------------------------------------------------------
| GARANTIAS
|--------------------------------------------------------------------------
*/

$garantias = $conexao->query("
    SELECT
        eqp_codigo,
        eqp_modelo,
        eqp_dtvencgarantia
    FROM equipamentos
    WHERE
        eqp_dtvencgarantia IS NOT NULL
        AND eqp_dtvencgarantia <= DATE_ADD(CURDATE(), INTERVAL 60 DAY)
        AND eqp_status <> 'DESCARTE'
    ORDER BY eqp_dtvencgarantia
");

/*
|--------------------------------------------------------------------------
| DEPARTAMENTOS
|--------------------------------------------------------------------------
*/

$departamentos = $conexao->query("
    SELECT
        d.nome,
        COUNT(*) total
    FROM equipamentos e
    INNER JOIN departamentos d
        ON d.id = e.departamento_id
    WHERE e.eqp_status <> 'DESCARTE'
    GROUP BY d.nome
    ORDER BY total DESC
");

/*
|--------------------------------------------------------------------------
| TIPOS
|--------------------------------------------------------------------------
*/

$tipos = $conexao->query("
    SELECT
        t.nome,
        COUNT(*) total
    FROM equipamentos e
    INNER JOIN tipos_equipamentos t
        ON t.id = e.tipoequipamento_id
    WHERE e.eqp_status <> 'DESCARTE'
    GROUP BY t.nome
    ORDER BY total DESC
");


/*
|--------------------------------------------------------------------------
| GRÁFICO DEPARTAMENTOS
|--------------------------------------------------------------------------
*/

$grafDepto = $conexao->query("
    SELECT
        d.nome,
        COUNT(*) total
    FROM equipamentos e
    INNER JOIN departamentos d
        ON d.id = e.departamento_id
    WHERE e.eqp_status <> 'DESCARTE'
    GROUP BY d.nome
");

$labelsDepto = [];
$dadosDepto = [];

while($linha = $grafDepto->fetch_assoc()){

    $labelsDepto[] = $linha['nome'];
    $dadosDepto[] = $linha['total'];
}


/*
|--------------------------------------------------------------------------
| STATUS DOS EQUIPAMENTOS
|--------------------------------------------------------------------------
*/

$statusEquipamentos = $conexao->query("
    SELECT
        eqp_status,
        COUNT(*) total
    FROM equipamentos
    GROUP BY eqp_status
");

$labelsStatus = [];
$dadosStatus = [];

while($status = $statusEquipamentos->fetch_assoc()){

    $labelsStatus[] = $status['eqp_status'];
    $dadosStatus[] = $status['total'];
}

$totalStatus = array_sum($dadosStatus);

?>


    <div class="container-fluid">

            <h2 class="mb-4">
                Dashboard - Gestão de Equipamentos
            </h2>

            <!-- CARDS -->
            <div class="row mb-4">

                <div class="col-md-2">
                    <div class="card text-center border-primary">
                        <div class="card-body">
                            <h6>Total Equipamentos</h6>
                            <h2><?= $totalEquipamentos ?></h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="card text-center border-success">
                        <div class="card-body">
                            <h6>Em Uso</h6>
                            <h2><?= $totalEmUso ?></h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="card text-center border-secondary">
                        <div class="card-body">
                            <h6>Estoque</h6>
                            <h2><?= $totalEstoque ?></h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="card text-center border-warning">
                        <div class="card-body">
                            <h6>Manutenção</h6>
                            <h2><?= $totalManutencao ?></h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="card text-center border-danger">
                        <div class="card-body">
                            <h6>Descartados</h6>
                            <h2><?= $totalDescartados ?></h2>
                        </div>
                    </div>
                </div>


                <div class="col-md-2">
                    <div class="card text-center border-danger">
                        <div class="card-body">
                            <h6>Inativos</h6>
                            <h2><?= $totalInativos ?></h2>
                        </div>
                    </div>
                </div>


            </div> <!--  fim.... -->

            <!-- GRAFICO DE ESTATISTICAS depto-->
            <!--<div class="card mb-4">

                <div class="card-header">
                    Equipamentos por Departamento
                </div>

                <div class="card-body">

                    <div style="height:350px;">
                        <canvas id="graficoDepartamentos"></canvas>
                    </div>

                </div>

            </div>-->

            <!-- 5 Últimos Equipamentos registrados -->
            <div class="row">
                <!-- Últimos Equipamentos -->
                <div class="col-lg-8 mb-4">

                    <div class="card">

                        <div class="card-header">
                            Últimos Equipamentos Cadastrados
                        </div>

                        <div class="card-body">

                            <div class="table-responsive">

                                <table class="table table-striped">

                                    <thead>
                                        <tr>
                                            <th>Código</th>
                                            <th>Fabricante</th>
                                            <th>Modelo</th>
                                            <th>Usuário</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                    <?php while($eqp = $ultimosEquipamentos->fetch_assoc()){ ?>

                                        <tr>
                                            <td><?= $eqp['eqp_codigo'] ?></td>
                                            <td><?= $eqp['fabricante'] ?></td>
                                            <td><?= $eqp['eqp_modelo'] ?></td>
                                            <td><?= $eqp['usuario'] ?></td>
                                            <td><?= $eqp['eqp_status'] ?></td>
                                        </tr>

                                    <?php } ?>

                                    </tbody>

                                </table>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- Garantias -->
                <!-- <div class="col-lg-4 mb-4">

                    <div class="card">

                        <div class="card-header">
                            Garantias Próximas do Vencimento
                        </div>

                        <div class="card-body">

                            <table class="table table-sm">

                                <thead>
                                    <tr>
                                        <th>Código</th>
                                        <th>Garantia</th>
                                    </tr>
                                </thead>

                                <tbody>

                                <?php while($g = $garantias->fetch_assoc()){ ?>

                                    <tr>
                                        <td><?= $g['eqp_codigo'] ?></td>
                                        <td>
                                            <?= date('d/m/Y', strtotime($g['eqp_dtvencgarantia'])) ?>
                                        </td>
                                    </tr>

                                <?php } ?>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div> -->

            </div> <!--  fim.... -->

            <!-- RESUMOS -->
            <div class="row">

                <!-- equipamentos por Departamento -->
                <div class="col-md-6">

                    <div class="card mb-4">

                        <div class="card-header">
                            Equipamentos por Departamento
                        </div>

                        <div class="card-body">

                            <table class="table table-bordered">

                                <thead>
                                    <tr>
                                        <th>Departamento</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>

                                <tbody>

                                <?php while($dep = $departamentos->fetch_assoc()){ ?>

                                    <tr>
                                        <td><?= $dep['nome'] ?></td>
                                        <td><?= $dep['total'] ?></td>
                                    </tr>

                                <?php } ?>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div> <!--  fim.... -->

                <!-- equipamentos por Tipo -->
                <div class="col-md-6">

                    <div class="card mb-4">

                        <div class="card-header">
                            Equipamentos por Tipo
                        </div>

                        <div class="card-body">

                            <table class="table table-bordered">

                                <thead>
                                    <tr>
                                        <th>Tipo</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>

                                <tbody>

                                <?php while($tipo = $tipos->fetch_assoc()){ ?>

                                    <tr>
                                        <td><?= $tipo['nome'] ?></td>
                                        <td><?= $tipo['total'] ?></td>
                                    </tr>

                                <?php } ?>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div> <!--  fim.... -->

            </div>
    </div>   

     <!-- Status dos Equipamentos-->
    <div class="col-md-6 mb-4">

        <div class="card">

            <div class="card-header">
                Status dos Equipamentos
            </div>

            <div class="card-body">
                
                <div style="height:350px;">
                    <canvas id="graficoStatus"></canvas>
                </div>

                    <hr>

                <table class="table table-sm">

                    <thead>
                        <tr>
                            <th>Status</th>
                            <th>Qtde</th>
                            <th>%</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php

                        for($i = 0; $i < count($labelsStatus); $i++){

                            $percentual = ($totalStatus > 0)
                                ? round(($dadosStatus[$i] / $totalStatus) * 100, 1)
                                : 0;

                        ?>

                            <tr>
                                <td><?= $labelsStatus[$i] ?></td>
                                <td><?= $dadosStatus[$i] ?></td>
                                <td><?= $percentual ?>%</td>
                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>
    </div> <!--  fim.... -->

</div>



<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


<script>

const ctxStatus = document
    .getElementById('graficoStatus')
    .getContext('2d');

new Chart(ctxStatus, {

    type: 'doughnut',

    data: {

        labels: <?= json_encode($labelsStatus) ?>,

        datasets: [{

            data: <?= json_encode($dadosStatus) ?>,

            backgroundColor: [

                '#198754', // EM_USO
                '#0d6efd', // ATIVO
                '#6c757d', // ESTOQUE
                '#ffc107', // MANUTENCAO
                '#dc3545', // DESCARTE
                '#20c997', // extra
                '#6610f2'  // extra

            ],

            borderWidth: 2

        }]
    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        cutout: '65%',

        plugins: {

                legend: {

                            display: true,

                            position: 'bottom',

                            labels: {

                                padding: 20,

                                boxWidth: 15,

                                font: {

                                    size: 12

                                }

                            }

                        }

                }

    }

});



const ctxDepto = document
    .getElementById('graficoDepartamentos')
    .getContext('2d');

const gradient = ctxDepto.createLinearGradient(0, 0, 800, 0);

gradient.addColorStop(0, 'rgba(13,110,253,0.9)');
gradient.addColorStop(1, 'rgba(13,110,253,0.3)');

new Chart(ctxDepto, {

    type: 'bar',

    data: {

        labels: <?= json_encode($labelsDepto) ?>,

        datasets: [{

            label: 'Equipamentos',

            data: <?= json_encode($dadosDepto) ?>,

            backgroundColor: gradient,

            borderColor: 'rgba(13,110,253,1)',

            borderWidth: 1,

            borderRadius: 8,

            borderSkipped: false

        }]
    },

    options: {

        indexAxis: 'y',

        responsive: true,

        maintainAspectRatio: false,

        plugins: {

            legend: {
                display: false
            },

            tooltip: {
                enabled: true
            }

        },

        scales: {

            x: {

                beginAtZero: true,

                grid: {
                    color: 'rgba(200,200,200,0.15)'
                }

            },

            y: {

                grid: {
                    display: false
                }

            }

        }

    }

});
</script>


<?php
include('includes/footer.php');
?>