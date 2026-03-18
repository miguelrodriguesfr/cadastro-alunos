<?php
require __DIR__ . "/inc/funcoes.php";

$alunos = lerAlunos();
$busca = trim((string)($_GET["busca"] ?? ""));
$buscaNorm = mb_strtolower($busca);

$alunosFiltrados = $alunos;
if ($buscaNorm !== "") {
    $alunosFiltrados = array_values(array_filter($alunos, function ($aluno) use ($buscaNorm) {
        return str_contains(mb_strtolower($aluno["nome"]), $buscaNorm);
    }));
}

$total = count($alunos);
$totalFiltrado = count($alunosFiltrados);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Lista de Alunos</title>
  <link rel="stylesheet" href="style/style.css">
</head>
<body>

<header>Gestão de Alunos</header>

<div class="container tabela">

  <h2>Alunos Cadastrados</h2>

  <form method="GET" action="lista.php">
    <label for="busca">Buscar por nome:</label>
    <input type="text" name="busca" id="busca" value="<?= htmlspecialchars($busca) ?>" placeholder="Ex: Maria">
    <button type="submit">Buscar</button>
    <a href="lista.php">Limpar</a>
  </form>

  <p><strong>Mostrando:</strong> <?= $totalFiltrado ?> de <?= $total ?> aluno(s)</p>

  <table>
    <tr>
      <th>Nome</th>
      <th>Nota 1</th>
      <th>Nota 2</th>
      <th>Média</th>
      <th>Situação</th>
      <th>Ações</th>
    </tr>

    <?php if ($totalFiltrado === 0): ?>
      <tr><td colspan="6">Nenhum aluno encontrado.</td></tr>
    <?php endif; ?>

    <?php foreach ($alunosFiltrados as $aluno): ?>
      <tr>
        <td><?= htmlspecialchars($aluno["nome"]) ?></td>
        <td><?= $aluno["nota1"] ?></td>
        <td><?= $aluno["nota2"] ?></td>
        <td><?= number_format($aluno["media"],2,",",".") ?></td>
        <td class="situacao <?= strtolower($aluno['situacao']) ?>">
            <?= htmlspecialchars($aluno["situacao"]) ?>
        </td>
        <td>
          <a href="editar.php?id=<?= $aluno["id"] ?>"><button class="editar">✏️</button></a>
          <form action="excluir.php" method="POST" class="inline" onsubmit="return confirm('Deseja excluir este aluno?');">
            <input type="hidden" name="id" value="<?= $aluno["id"] ?>">
            <button class="excluir">🗑️</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>

  <br>
  <a href="index.php">Novo cadastro</a>
</div>

</body>
</html>