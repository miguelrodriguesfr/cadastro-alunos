<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Cadastro de Aluno</title>
  <link rel="stylesheet" href="style/style.css">
</head>
<body>

<header>Gestão de Alunos</header>

<div class="container">
  <h2>Cadastro de Aluno</h2>

  <form action="processa.php" method="POST">
    <label>Nome:</label>
    <input type="text" name="nome" required minlength="3">

    <label>Nota 1:</label>
    <input type="number" name="nota1" step="0.1" min="0" max="10" required>

    <label>Nota 2:</label>
    <input type="number" name="nota2" step="0.1" min="0" max="10" required>

    <button type="submit">Cadastrar</button>
  </form>

  <br>
  <a href="lista.php">Ver alunos cadastrados</a>
</div>

</body>
</html>