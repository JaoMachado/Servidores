<!DOCTYPE html>
<html>
<head>
    <title>Sistemas Distribuídos - PHP</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f4f4; text-align: center; padding: 50px; }
        table { margin: 0 auto; border-collapse: collapse; width: 80%; background: white; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        h1 { color: #333; }
    </style>
</head>
<body>
    <h1>Painel de Monitoramento (PHP + Apache)</h1>
    <h3>Status dos Serviços do Servidor</h3>

    <table>
        <tr>
            <th>ID</th>
            <th>Serviço</th>
            <th>Status</th>
            <th>Data do Registro</th>
        </tr>
        <?php
        // Conexão com o Banco usando suas credenciais
        $conn = new mysqli("localhost", "irado", "irados", "ServerBanco");

        if ($conn->connect_error) {
            die("<tr><td colspan='4'>Falha na conexão: " . $conn->connect_error . "</td></tr>");
        }

        $sql = "SELECT * FROM logs_sistema";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>" . $row["id"] . "</td>
                        <td>" . $row["servico"] . "</td>
                        <td>" . $row["status_msg"] . "</td>
                        <td>" . $row["data_registro"] . "</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>Nenhum log encontrado</td></tr>";
        }
        $conn->close();
        ?>
    </table>
</body>
</html>
