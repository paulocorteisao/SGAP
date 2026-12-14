<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="../style/auditoria.css">
</head>

<body>
  <div class="dashboard">
    <?php
    require __DIR__ . "/../components/adm/side_bar_adm.php"
    ?>

    <div class="workspace">
      <?php
      require __DIR__ . "/../components/adm/header.php"
      ?>

      <main class="main">
        <div class="breadcrumb">
          Início/Administrador/Histórico de auditoria
        </div>

        <div class="page-heading">
          <div>
            <h1>Histórico de auditoria</h1>

            <p>Organize a instituição com informação sempre à mão.</p>
          </div>

          <button class="btn-save">Explorar registos</button>
        </div>

        <section class="stats" aria-label="Resumo">
          <article class="stat">
            <div class="stat-label">Acções hoje</div>
            <div class="stat-value">148</div>
            <div class="stat-note">Ano lectivo 2026/2027</div>
          </article>

          <article class="stat">
            <div class="stat-label">Utilizadores activos</div>
            <div class="stat-value">32</div>
            <div class="stat-note">Ano lectivo 2026/2027</div>
          </article>

          <article class="stat">
            <div class="stat-label">Alertas de segurança</div>
            <div class="stat-value">0</div>
            <div class="stat-note">Ano lectivo 2026/2027</div>
          </article>
        </section>

        <section class="panel" aria-labelledby="registos-titulo">
          <div class="panel-head">
            <h2 id="registos-titulo">Registos de auditoria</h2>
            <small>6 de 148 registos</small>
          </div>

          <form class="filters">
            <div class="field">
              <label for="pesquisa">Pesquisa</label>
              <input id="pesquisa" type="search" placeholder="Pesquisar...">
            </div>

            <div class="field">
              <label for="utilizador">Utilizador</label>
              <select id="utilizador">
                <option>Todos</option>
              </select>
            </div>

            <div class="field">
              <label for="accao">Acção</label>
              <select id="accao">
                <option>Todos</option>
              </select>
            </div>

            <div class="field">
              <label for="periodo">Período</label>
              <select id="periodo">
                <option>Todos</option>
              </select>
            </div>

            <button class="btn-filter" type="submit">Filtrar</button>
            <button class="btn-clean" type="reset">Limpar</button>
          </form>


          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Utilizador</th>
                  <th>Acção</th>
                  <th>Módulo</th>
                  <th>Data / hora</th>
                  <th>Endereço IP</th>
                  <th>Descrição</th>
                </tr>
              </thead>

              <tbody>
                <tr>
                  <td>Maria Silva</td>
                  <td>Actualização</td>
                  <td>Assiduidade</td>
                  <td class="date">07 Dez 2026<br>08:12</td>
                  <td>192.168.1.12</td>
                  <td>Correcção justificada: MAT-2026-004</td>
                </tr>

                <tr>
                  <td>Paulo Mendes</td>
                  <td>Criação</td>
                  <td><a href="#">Chamadas</a></td>
                  <td class="date">07 Dez 2026<br>08:00</td>
                  <td>192.168.1.24</td>
                  <td>Iniciou chamada PW-101 · TI-26A</td>
                </tr>

                <tr>
                  <td>Ana Costa</td>
                  <td>Registo</td>
                  <td>Presenças</td>
                  <td class="date">07 Dez 2026<br>08:03</td>
                  <td>192.168.1.38</td>
                  <td>Presença confirmada por QR Code</td>
                </tr>

                <tr>
                  <td>Maria Silva</td>
                  <td>Criação</td>
                  <td>Utilizadores</td>
                  <td class="date">07 Dez 2026<br>07:55</td>
                  <td>192.168.1.12</td>
                  <td>Adicionou um novo formando</td>
                </tr>

                <tr>
                  <td>Sofia Almeida</td>
                  <td>Exportação</td>
                  <td>Relatórios</td>
                  <td class="date">07 Dez 2026<br>07:48</td>
                  <td>192.168.1.28</td>
                  <td>Relatório mensal de assiduidade</td>
                </tr>

                <tr>
                  <td>Maria Silva</td>
                  <td>Autenticação</td>
                  <td>Segurança</td>
                  <td class="date">07 Dez 2026<br>07:42</td>
                  <td>192.168.1.12</td>
                  <td>Entrada concluída com sucesso</td>
                </tr>
              </tbody>
            </table>
          </div>

          <div class="table-foot">
            <span>A mostrar 1–6 · 10 por página</span>
            <nav class="pagination" aria-label="Paginação">
              <a href="#">‹ Anterior</a>
              <a href="#" aria-current="page">[1]</a>
              <a href="#">2</a>
              <a href="#">3</a>
              <a href="#">Seguinte ›</a>
            </nav>
          </div>
        </section>

      </main>
</body>

</html>