<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestão de aulas | SGAP</title>
  <link rel="stylesheet" href="../style/gestao.css">
</head>
<body>
  <div class="dashboard">
    <?php require __DIR__ . "/../components/adm/side_bar_adm.php"; ?>
    <div class="workspace">
      <?php require __DIR__ . "/../components/adm/header.php"; ?>
      <main class="main">
        <div class="breadcrumb">Início / Administrador / Gestão de aulas</div>
        <div class="page-heading">
          <div><h1>Gestão de aulas</h1><p>Organize a instituição com informação sempre à mão.</p></div>
          
        </div>
        
<div class="page-heading"><div></div><button class="btn-primary">Adicionar Aula</button></div>
<div class="tabs"><a class="active" href="aulas.php">Tabela</a><a href="horarios.php">Calendário</a></div>
<section class="stats three">
 <article class="stat"><div class="stat-label">Aulas de hoje</div><div class="stat-value">24</div><div class="stat-note">Ano lectivo 2026/2027</div></article>
 <article class="stat"><div class="stat-label">Em curso</div><div class="stat-value">8</div><div class="stat-note">Ano lectivo 2026/2027</div></article>
 <article class="stat"><div class="stat-label">Aulas concluídas</div><div class="stat-value">12</div><div class="stat-note">Ano lectivo 2026/2027</div></article>
</section>
<section class="panel">
 <div class="panel-head"><h2>Aulas</h2><small>5 de 24 registos</small></div>
 <form class="filters" method="get">
  <div class="field"><label>Pesquisa</label><input type="search" name="q" placeholder="Pesquisar..."></div>
  <div class="field"><label>Turma</label><select><option>Todos</option><option>TI-26A</option><option>TI-26B</option></select></div>
  <div class="field"><label>Estado</label><select><option>Todos</option><option>Em curso</option><option>Agendada</option><option>Concluída</option></select></div>
  <button class="btn-filter">Filtrar</button><button class="btn-clean" type="reset">Limpar</button>
 </form>
 <div class="table-wrap"><table><thead><tr><th>Disciplina</th><th>Turma</th><th>Professor</th><th>Data</th><th>Início / fim</th><th>Sala</th><th>Estado</th><th>Acções</th></tr></thead><tbody>
 <tr><td>Programação Web</td><td>TI-26A</td><td>Paulo Mendes</td><td>07 Dez 2026</td><td>08:00–10:00</td><td>Lab. 02</td><td><span class="status green">Em curso</span></td><td><a href="#">Ver</a> · <a href="#">Editar</a></td></tr>
 <tr><td>Base de Dados</td><td>TI-26B</td><td>Sofia Almeida</td><td>07 Dez 2026</td><td>10:15–12:15</td><td>Lab. 01</td><td><span class="status amber">Agendada</span></td><td><a href="#">Ver</a> · <a href="#">Editar</a></td></tr>
 <tr><td>Contabilidade Geral</td><td>GE-26A</td><td>Teresa Matos</td><td>07 Dez 2026</td><td>08:00–10:00</td><td>Sala 04</td><td><span class="status green">Em curso</span></td><td><a href="#">Ver</a> · <a href="#">Editar</a></td></tr>
 <tr><td>Redes de Computadores</td><td>TI-26A</td><td>João Ferreira</td><td>07 Dez 2026</td><td>14:00–16:00</td><td>Lab. 03</td><td><span class="status amber">Agendada</span></td><td><a href="#">Ver</a> · <a href="#">Editar</a></td></tr>
 <tr><td>Inglês Técnico</td><td>TI-26B</td><td>Helena Cruz</td><td>04 Dez 2026</td><td>10:15–12:15</td><td>Sala 06</td><td><span class="status green">Concluída</span></td><td><a href="#">Ver</a> · <a href="#">Editar</a></td></tr>
 </tbody></table></div>
 <div class="table-foot"><span>A mostrar 1–5 · 10 por página</span><nav class="pagination"><a href="#">‹ Anterior</a><a href="#">[1]</a><a href="#">2</a><a href="#">3</a><a href="#">Seguinte ›</a></nav></div>
</section>
      </main>
    </div>
  </div>
</body>
</html>