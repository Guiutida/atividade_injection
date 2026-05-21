<?php
include "config.php";
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Pesquisa de Produtos Segura</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>Pesquisa de Produtos - Seguro</h1>

<p><a href="index.php">Voltar</a></p>

<form method="GET">

    <input type="text" name="busca" placeholder="Digite o nome do produto" required>

    <button type="submit">Pesquisar</button>

</form>

<?php

if (isset($_GET["busca"])) {

    $busca = trim($_GET["busca"]);

    // Prepared Statement
    $sql = "SELECT id, nome, categoria, preco
            FROM produtos
            WHERE nome LIKE ?";

    $stmt = $conn->prepare($sql);

    if ($stmt) {

        $busca_param = "%{$busca}%";

        $stmt->bind_param("s", $busca_param);

        $stmt->execute();

        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {

            echo "<table>";
            echo "<tr>
                    <th>ID</th>
                    <th>Produto</th>
                    <th>Categoria</th>
                    <th>Preço</th>
                  </tr>";

            while ($linha = $resultado->fetch_assoc()) {

                echo "<tr>";

                echo "<td>" . htmlspecialchars($linha['id']) . "</td>";

                echo "<td>" . htmlspecialchars($linha['nome']) . "</td>";

                echo "<td>" . htmlspecialchars($linha['categoria']) . "</td>";

                echo "<td>R$ " . htmlspecialchars($linha['preco']) . "</td>";

                echo "</tr>";
            }

            echo "</table>";

        } else {

            echo "<div class='resultado erro'>
                    Nenhum produto encontrado.
                  </div>";
        }

        $stmt->close();

    } else {

        echo "<div class='resultado erro'>
                Erro na preparação da consulta.
              </div>";
    }
}

$conn->close();

?>

</div>

</body>
</html>