<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestão de utilizadores · Academia</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../style/utilizadores.css">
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
        <p class="breadcrumb">Início / Administrador / Gestão de utilizadores</p>

        <div class="page-head">
          <div>
            <h1>Gestão de utilizadores</h1>
            <p class="muted">Organize a instituição com informação sempre à mão.</p>
          </div>
          <a href="#" class="btn">Adicionar Utilizador</a>
        </div>

        <section class="stats">
          <article class="card stat">
            <span class="label">Utilizadores</span>
            <strong class="value">1 302</strong>
            <small class="good">Ano lectivo 2026/2027</small>
          </article>
          <article class="card stat">
            <span class="label">Contas activas</span>
            <strong class="value">1 286</strong>
            <small class="good">Ano lectivo 2026/2027</small>
          </article>
          <article class="card stat">
            <span class="label">Acessos pendentes</span>
            <strong class="value">16</strong>
            <small class="good">Ano lectivo 2026/2027</small>
          </article>
        </section>

      
        <section class="card table-card">
          <div class="table-head">
            <h2>Utilizadores</h2>
            <span class="muted small">6 de 1302 registos</span>
          </div>

          <form class="filters">
            <label class="field field-grow">
              <span>Pesquisa</span>
              <input type="search" placeholder="Pesquisar...">
            </label>
            <label class="field">
              <span>Perfil</span>
              <select>
                <option>Todos</option>
                <option>Formando</option>
                <option>Professor</option>
                <option>Administrador</option>
              </select>
            </label>
            <label class="field">
              <span>Estado</span>
              <select>
                <option>Todos</option>
                <option>Activa</option>
                <option>Pendente</option>
                <option>Inactiva</option>
              </select>
            </label>
            <button type="submit" class="btn-outline">Filtrar</button>
            <button type="reset" class="btn-outline">Limpar</button>
          </form>

          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Nome completo</th>
                  <th>Email</th>
                  <th>Perfil</th>
                  <th>Data de registo</th>
                  <th>Estado</th>
                  <th>Acções</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Ana Costa</td>
                  <td>ana.costa@email.com</td>
                  <td>Formando</td>
                  <td>12 Set 2026</td>
                  <td><span class="badge">Activa</span></td>
                  <td class="actions"><a href="#">Ver</a> · <a href="#">Editar</a> · <a href="#">···</a></td>
                </tr>
                <tr>
                  <td>Paulo Mendes</td>
                  <td>paulo.mendes@academia.ao</td>
                  <td>Professor</td>
                  <td>02 Set 2026</td>
                  <td><span class="badge">Activa</span></td>
                  <td class="actions"><a href="#">Ver</a> · <a href="#">Editar</a> · <a href="#">···</a></td>
                </tr>
                <tr>
                  <td>Maria Silva</td>
                  <td>maria.silva@academia.ao</td>
                  <td>Administrador</td>
                  <td>01 Set 2026</td>
                  <td><span class="badge">Activa</span></td>
                  <td class="actions"><a href="#">Ver</a> · <a href="#">Editar</a> · <a href="#">···</a></td>
                </tr>
                <tr>
                  <td>Bruno Manuel</td>
                  <td>bruno.manuel@email.com</td>
                  <td>Formando</td>
                  <td>18 Set 2026</td>
                  <td><span class="badge">Activa</span></td>
                  <td class="actions"><a href="#">Ver</a> · <a href="#">Editar</a> · <a href="#">···</a></td>
                </tr>
                <tr>
                  <td>Carla Santos</td>
                  <td>carla.santos@email.com</td>
                  <td>Formando</td>
                  <td>22 Out 2026</td>
                  <td><span class="badge pending">Pendente</span></td>
                  <td class="actions"><a href="#">Ver</a> · <a href="#">Editar</a> · <a href="#">···</a></td>
                </tr>
                <tr>
                  <td>Daniel Lopes</td>
                  <td>daniel.lopes@email.com</td>
                  <td>Formando</td>
                  <td>14 Set 2026</td>
                  <td><span class="badge inactive">Inactiva</span></td>
                  <td class="actions"><a href="#">Ver</a> · <a href="#">Editar</a> · <a href="#">···</a></td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="table-foot">
            <span class="muted small">A mostrar 1–6 &nbsp;•&nbsp; 10 por página</span>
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