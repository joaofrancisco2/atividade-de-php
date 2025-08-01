<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Serviço</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="menu">
    <a href="sobre.php">Sobre</a>
    <a href="servico.php">Serviços</a>
    <a href="galeria.php">Galeria</a>
    <a href="equipe.php">Equipe</a>
</div>

<h1>Serviço</h1>
<p>Informações sobre a empresa ou projeto.</p>
<h1>Equipe</h1>
<p>Informações sobre a empresa ou projeto.</p>
<h1>Conheça Nossa Equipe</h1>

    <div>
        <h2>João da Silva</h2>
        <p><strong>Função:</strong> Desenvolvedor Full Stack</p>
        <p>Especialista em PHP, JavaScript e bancos de dados.</p>
    </div>
    <div>
        <h2>Maria Oliveira</h2>
        <p><strong>Função:</strong> Designer UX/UI</p>
        <p>Responsável pelo design visual e experiência do usuário.</p>
    </div>

    <div>
        <h2>Lucas Pereira</h2>
        <p><strong>Função:</strong> Gerente de Projetos</p>
        <p>Organiza prazos, distribui tarefas e mantém tudo no cronograma.</p>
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