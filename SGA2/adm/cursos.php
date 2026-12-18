<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestão de cursos e estágios · Academia</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
   <link rel="stylesheet" href="../style/cursos.css">
    <link rel="stylesheet" href="../style/visao-geral.css">
</head>
<body>

  <div class="layout">
    <?php
    require __DIR__ . "/../components/adm/side_bar_adm.php"
    ?>

    <div class="main">

      <?php
      require __DIR__ . "/../components/adm/header.php"
      ?>

      <main class="content">
        <p class="breadcrumb">Início / Administrador / Gestão de cursos e estágios</p>

        <div class="page-head">
          <div>
            <h1>Gestão de cursos e estágios</h1>
            <p class="muted">Organize a instituição com informação sempre à mão.</p>
          </div>
          <a href="#" class="btn">Adicionar Curso / Estágio</a>
        </div>

        <!-- Separadores -->
        <div class="tabs">
          <a href="#" class="btn-outline">Todos</a>
          <a href="#" class="btn-outline">Cursos (12)</a>
          <a href="#" class="btn-outline">Estágios (8)</a>
        </div>

        <!-- Cartões de estatísticas -->
        <section class="stats">
          <article class="card stat">
            <span class="label">Cursos activos</span>
            <strong class="value">12</strong>
            <small class="good">Ano lectivo 2026/2027</small>
          </article>
          <article class="card stat">
            <span class="label">Estágios em curso</span>
            <strong class="value">8</strong>
            <small class="good">Ano lectivo 2026/2027</small>
          </article>
          <article class="card stat">
            <span class="label">Formandos inscritos</span>
            <strong class="value">1 248</strong>
            <small class="good">Ano lectivo 2026/2027</small>
          </article>
        </section>

        <!-- Tabela -->
        <section class="card table-card">
          <div class="table-head">
            <h2>Cursos e estágios</h2>
            <span class="muted small">5 de 20 registos</span>
          </div>

          <form class="filters">
            <label class="field field-grow">
              <span>Pesquisa</span>
              <input type="search" placeholder="Pesquisar...">
            </label>
            <label class="field">
              <span>Tipo</span>
              <select>
                <option>Todos</option>
                <option>Curso</option>
                <option>Estágio</option>
              </select>
            </label>
            <label class="field">
              <span>Estado</span>
              <select>
                <option>Todos</option>
                <option>Activo</option>
                <option>Em curso</option>
              </select>
            </label>
            <button type="submit" class="btn-outline">Filtrar</button>
            <button type="reset" class="btn-outline">Limpar</button>
          </form>

          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Nome / descrição</th>
                  <th>Tipo / modalidade</th>
                  <th>Duração</th>
                  <th>Início / término</th>
                  <th>Inscritos</th>
                  <th>Estado</th>
                  <th>Acções</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Técnico de Informática<br>Redes e desenvolvimento</td>
                  <td>Curso · Presencial</td>
                  <td>12 meses</td>
                  <td>12 Set 2026<br>30 Jul 2027</td>
                  <td>128</td>
                  <td><span class="badge">Activo</span></td>
                  <td class="actions"><a href="#">Ver</a> · <a href="#">Editar</a></td>
                </tr>
                <tr>
                  <td>Gestão Empresarial<br>Administração e finanças</td>
                  <td>Curso · Híbrido</td>
                  <td>10 meses</td>
                  <td>14 Set 2026<br>30 Jun 2027</td>
                  <td>96</td>
                  <td><span class="badge">Activo</span></td>
                  <td class="actions"><a href="#">Ver</a> · <a href="#">Editar</a></td>
                </tr>
                <tr>
                  <td>Electricidade Industrial<br>Instalação e manutenção</td>
                  <td>Curso · Presencial</td>
                  <td>12 meses</td>
                  <td>12 Set 2026<br>30 Jul 2027</td>
                  <td>84</td>
                  <td><span class="badge">Activo</span></td>
                  <td class="actions"><a href="#">Ver</a> · <a href="#">Editar</a></td>
                </tr>
                <tr>
                  <td>Estágio de Informática<br>Prática em contexto real</td>
                  <td>Estágio · Presencial</td>
                  <td>3 meses</td>
                  <td>01 Dez 2026<br>28 Fev 2027</td>
                  <td>24</td>
                  <td><span class="badge">Em curso</span></td>
                  <td class="actions"><a href="#">Ver</a> · <a href="#">Editar</a></td>
                </tr>
                <tr>
                  <td>Estágio Administrativo<br>Apoio à gestão</td>
                  <td>Estágio · Híbrido</td>
                  <td>3 meses</td>
                  <td>01 Dez 2026<br>28 Fev 2027</td>
                  <td>18</td>
                  <td><span class="badge">Em curso</span></td>
                  <td class="actions"><a href="#">Ver</a> · <a href="#">Editar</a></td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="table-foot">
            <span class="muted small">A mostrar 1–5 &nbsp;•&nbsp; 10 por página</span>
            <nav class="pagination">
              <a href="#">‹ Anterior</a>
              <a href="#" class="current">[1]</a>
              <a href="#">2</a>
              <a href="#">3</a>
              <a href="#">Seguinte ›</a>
            </nav>
          </div>
        </section>
      </main>
    </div>
  </div>

</body>
</html>