<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

try {
    $query_geral = "SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status = 'pendente' THEN 1 ELSE 0 END) as pendentes,
        SUM(CASE WHEN status = 'andamento' THEN 1 ELSE 0 END) as andamento,
        SUM(CASE WHEN status = 'resolvido' THEN 1 ELSE 0 END) as resolvidos
    FROM eventos";
    
    $stmt_geral = $db->prepare($query_geral);
    $stmt_geral->execute();
    $stats_geral = $stmt_geral->fetch(PDO::FETCH_ASSOC);

    $query_tipos = "SELECT 
        tipo,
        COUNT(*) as total
    FROM eventos 
    GROUP BY tipo";
    
    $stmt_tipos = $db->prepare($query_tipos);
    $stmt_tipos->execute();
    
    $stats_tipos = array();
    while ($row = $stmt_tipos->fetch(PDO::FETCH_ASSOC)) {
        $stats_tipos[$row['tipo']] = array('total' => $row['total']);
    }

    echo json_encode(array(
        "success" => true,
        "data" => array(
            "geral" => $stats_geral,
            "por_tipo" => $stats_tipos
        )
    ));

} catch(PDOException $exception) {
    echo json_encode(array(
        "success" => false,
        "message" => "Erro ao carregar estatísticas: " . $exception->getMessage()
    ));
}
?>