<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestão de disciplinas · Academia</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../style/disciplina.css">
</head>
<body>
  <div class="layout">

  
    <input type="checkbox" id="menu-toggle" class="menu-toggle">
    <label for="menu-toggle" class="overlay"></label>
    
    <?php require __DIR__ . "/../components/adm/side_bar_adm.php"; ?>

    <div class="main">

      <?php
      require __DIR__ . "/../components/adm/header.php"
      ?>

      <main class="content">
        <p class="breadcrumb">Início / Administrador / Gestão de disciplinas</p>

        <div class="page-head">
          <div>
            <h1>Gestão de disciplinas</h1>
            <p class="muted">Organize a instituição com informação sempre à mão.</p>
          </div>
          <a href="#" class="btn">Adicionar Disciplina</a>
        </div>

        <!-- Cartões de estatísticas -->
        <section class="stats">
          <article class="card stat">
            <span class="label">Disciplinas activas</span>
            <strong class="value">64</strong>
            <small class="good">Ano lectivo 2026/2027</small>
          </article>
          <article class="card stat">
            <span class="label">Professores responsáveis</span>
            <strong class="value">48</strong>
            <small class="good">Ano lectivo 2026/2027</small>
          </article>
          <article class="card stat">
            <span class="label">Carga horária total</span>
            <strong class="value">3 840 h</strong>
            <small class="good">Ano lectivo 2026/2027</small>
          </article>
        </section>

       
        <section class="card">
          <div class="table-head">
            <h2>Disciplinas</h2>
            <span class="muted small">6 de 64 registos</span>
          </div>

          <form class="filters">
            <label class="field field-grow">
              <span>Pesquisa</span>
              <input type="search" placeholder="Pesquisar...">
            </label>
            <label class="field">
              <span>Curso</span>
              <select>
                <option>Todos</option>
                <option>Téc. Informática</option>
                <option>Gestão Empresarial</option>
                <option>Electricidade Industrial</option>
              </select>
            </label>
            <label class="field">
              <span>Estado</span>
              <select>
                <option>Todos</option>
                <option>Activa</option>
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
                  <th>Nome da disciplina</th>
                  <th>Código</th>
                  <th>Curso associado</th>
                  <th>Carga horária</th>
                  <th>Professor</th>
                  <th>Estado</th>
                  <th>Acções</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Programação Web</td>
                  <td>PW-101</td>
                  <td>Téc. Informática</td>
                  <td>120 h</td>
                  <td>Paulo Mendes</td>
                  <td><span class="badge">Activa</span></td>
                  <td class="actions"><a href="#">Ver</a> · <a href="#">Editar</a></td>
                </tr>
                <tr>
                  <td>Base de Dados</td>
                  <td>BD-102</td>
                  <td>Téc. Informática</td>
                  <td>90 h</td>
                  <td>Sofia Almeida</td>
                  <td><span class="badge">Activa</span></td>
                  <td class="actions"><a href="#">Ver</a> · <a href="#">Editar</a></td>
                </tr>
                <tr>
                  <td>Redes de Computadores</td>
                  <td>RC-103</td>
                  <td>Téc. Informática</td>
                  <td>90 h</td>
                  <td>João Ferreira</td>
                  <td><span class="badge">Activa</span></td>
                  <td class="actions"><a href="#">Ver</a> · <a href="#">Editar</a></td>
                </tr>
                <tr>
                  <td>Contabilidade Geral</td>
                  <td>CG-201</td>
                  <td>Gestão Empresarial</td>
                  <td>100 h</td>
                  <td>Teresa Matos</td>
                  <td><span class="badge">Activa</span></td>
                  <td class="actions"><a href="#">Ver</a> · <a href="#">Editar</a></td>
                </tr>
                <tr>
                  <td>Matemática Aplicada</td>
                  <td>MA-104</td>
                  <td>Téc. Informática</td>
                  <td>60 h</td>
                  <td>Luís Miguel</td>
                  <td><span class="badge">Activa</span></td>
                  <td class="actions"><a href="#">Ver</a> · <a href="#">Editar</a></td>
                </tr>
                <tr>
                  <td>Inglês Técnico</td>
                  <td>IT-105</td>
                  <td>Téc. Informática</td>
                  <td>40 h</td>
                  <td>Helena Cruz</td>
                  <td><span class="badge">Activa</span></td>
                  <td class="actions"><a href="#">Ver</a> · <a href="#">Editar</a></td>
                </tr>
              </tbody>
            </table>
          </div>

         
        </section>
      </main>
    </div>
  </div>

</body>
</html>