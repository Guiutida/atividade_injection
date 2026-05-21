<?php
include "config.php";
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Busca de Usuário Segura</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h1>Busca de Usuário por ID - Seguro</h1>

        <p><a href="index.php">Voltar</a></p>

        <form method="GET">

            <input type="number" name="id" placeholder="Digite o ID do usuário" required>

            <button type="submit">Buscar</button>

        </form>

        <?php

        if (isset($_GET["id"])) {

            $id = intval($_GET["id"]);

            // Prepared Statement
            $sql = "SELECT id, nome, email, perfil
            FROM usuarios
            WHERE id = ?";

            $stmt = $conn->prepare($sql);

            if ($stmt) {

                $stmt->bind_param("i", $id);

                $stmt->execute();

                $resultado = $stmt->get_result();

                if ($resultado->num_rows > 0) {

                    echo "<table>";

                    echo "<tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Perfil</th>
                  </tr>";

                    while ($linha = $resultado->fetch_assoc()) {

                        echo "<tr>";

                        echo "<td>" . htmlspecialchars($linha['id']) . "</td>";

                        echo "<td>" . htmlspecialchars($linha['nome']) . "</td>";

                        echo "<td>" . htmlspecialchars($linha['email']) . "</td>";

                        echo "<td>" . htmlspecialchars($linha['perfil']) . "</td>";

                        echo "</tr>";
                    }

                    echo "</table>";
                } else {

                    echo "<div class='resultado erro'>
                    Nenhum usuário encontrado.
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