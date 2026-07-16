<?php

include('includes/conexao.php');

$id = $_GET['id'] ?? 0;

if(empty($id)){

    echo "
    <script>
        alert('Registro não informado.');
        window.location='listar-equipamentos.php';
    </script>
    ";

    exit;
}

/*
|--------------------------------------------------------------------------
| VERIFICA SE EXISTE
|--------------------------------------------------------------------------
*/

$stmt = $conexao->prepare("
    SELECT id
    FROM equipamentos
    WHERE id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$resultado = $stmt->get_result();

if($resultado->num_rows == 0){

    echo "
    <script>
        alert('Equipamento não encontrado.');
        window.location='listar-equipamentos.php';
    </script>
    ";

    exit;
}

/*
|--------------------------------------------------------------------------
| EXCLUI
|--------------------------------------------------------------------------
*/

$stmt = $conexao->prepare("
    UPDATE equipamentos SET eqp_status = 'DESCARTE'
    WHERE id = ?
");

$stmt->bind_param("i", $id);

if($stmt->execute()){

    echo "
    <script>
        alert('Equipamento colocado como descarte com sucesso!');
        window.location='listar-equipamentos.php';
    </script>
    ";

}else{

    echo "
    <script>
        alert('Erro ao excluir equipamento.');
        window.location='listar-equipamentos.php';
    </script>
    ";
}