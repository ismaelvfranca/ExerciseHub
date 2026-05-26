<?php
/**
 * Back-end para registrar um novo treino no ExerciseHub
 */
header("Content-Type: application/json; charset=UTF-8");

// 1. Configurações de Conexão
$host = "localhost";
$db_name = "exercisehub_db";
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo json_encode(["success" => false, "message" => "Erro de conexão: " . $e->getMessage()]);
    exit;
}

// 2. Receber dados JSON do Front-end
$json = file_get_contents('php://input');
$data = json_decode($json);

// 3. Validar se os dados mínimos existem
if (!empty($data->nome_exercicio)) {
    try {
        // 4. Preparar a SQL (Segurança contra SQL Injection)
        $sql = "INSERT INTO historico_treinos (nome_exercicio, carga_kg, series, repeticoes) 
                VALUES (:nome, :carga, :series, :reps)";
        
        $stmt = $conn->prepare($sql);

        // Vincular os valores
        $stmt->bindParam(':nome', $data->nome_exercicio);
        $stmt->bindParam(':carga', $data->carga_kg);
        $stmt->bindParam(':series', $data->series);
        $stmt->bindParam(':reps', $data->repeticoes);

        // 5. Executar
        if($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "Treino gravado no banco de dados!"]);
        } else {
            echo json_encode(["success" => false, "message" => "Erro ao gravar treino."]);
        }
    } catch(Exception $e) {
        echo json_encode(["success" => false, "message" => "Erro no servidor: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Nome do exercício é obrigatório."]);
}
?>