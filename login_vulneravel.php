<?php
include "config.php";
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login Seguro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Login Seguro</h1>

    <p><a href="index.php">Voltar</a></p>

    <form method="POST">

        <input type="email" name="email" placeholder="Email" required>

        <input type="password" name="senha" placeholder="Senha" required>

        <button type="submit">Entrar</button>

    </form>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $senha = trim($_POST["senha"]);

    // Prepared Statement
    $sql = "SELECT id, nome, email, perfil 
            FROM usuarios 
            WHERE email = ? AND senha = ?";

    $stmt = $conn->prepare($sql);

    if ($stmt) {

        $stmt->bind_param("ss", $email, $senha);

        $stmt->execute();

        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {

            $usuario = $resultado->fetch_assoc();

            echo "<div class='resultado sucesso'>
                    Login realizado com sucesso!<br>
                    Usuário: <strong>" . htmlspecialchars($usuario["nome"]) . "</strong><br>
                    Perfil: " . htmlspecialchars($usuario["perfil"]) . "
                  </div>";

        } else {

            echo "<div class='resultado erro'>
                    Email ou senha inválidos.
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