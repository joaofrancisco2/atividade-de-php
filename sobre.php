<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sobre</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="menu">
    <a href="sobre.php">Sobre</a>
    <a href="servico.php">Serviços</a>
    <a href="galeria.php">Galeria</a>
    <a href="equipe.php">Equipe</a>
</div>

<h1>Sobre</h1>
<p>Informações sobre a empresa ou projeto.</p>
<div>
    <h2>Informações sobre o Projeto</h2>
    <p><strong>Nome do Projeto:</strong> Plataforma de Gestão de Tarefas</p>
    <p><strong>Descrição:</strong> Um sistema web colaborativo para equipes gerenciarem tarefas, prazos e fluxos de trabalho de forma eficiente.</p>
    <p><strong>Objetivo:</strong> Facilitar a organização de projetos com foco em produtividade, comunicação e experiência do usuário.</p>
</div>



<?php
$usuario_logado = "joao";
$data_acesso = date("d/m/Y");
$pagina_atual = "Sobre";

echo "<div style='margin-top: 40px;'>";
echo "Usuário Logado: $usuario_logado <br>";
echo "Data de Acesso: $data_acesso <br>";
echo "Você está na página: $pagina_atual";
echo "</div>";
?>

</body>
</html>