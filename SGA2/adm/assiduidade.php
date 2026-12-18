<!DOCTYPE html>
<html lang="pt">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestão de assiduidade | SGAP</title>
  <link rel="stylesheet" href="../style/auditoria.css">
</head>

<body>
  <div class="dashboard">
    <?php require __DIR__ . "/../components/adm/side_bar_adm.php"; ?>
    <div class="workspace">
      <?php require __DIR__ . "/../components/adm/header.php"; ?>
      <main class="main">
        <div class="breadcrumb">Início / Administrador / Gestão de assiduidade</div>
        <div class="page-heading">
          <div>
            <h1>Gestão de assiduidade</h1>
            <p>Organize a instituição com informação sempre à mão.</p>
          </div>

        </div>

        <div class="page-heading">
          <div></div><button class="btn-primary">Corrigir presença</button>
        </div>
        <section class="stats">
          <article class="stat">
            <div class="stat-label">Total de presenças</div>
            <div class="stat-value">11 088</div>
            <div class="stat-note">Período seleccionado</div>
          </article>
          <article class="stat">
            <div class="stat-label">Total de faltas</div>
            <div class="stat-value">912</div>
            <div class="stat-note">Período seleccionado</div>
          </article>
          <article class="stat">
            <div class="stat-label">Total de atrasos</div>
            <div class="stat-value">184</div>
            <div class="stat-note">Incluídos nas presenças</div>
          </article>
          <article class="stat">
            <div class="stat-label">Assiduidade geral</div>
            <div class="stat-value">92,4%</div>
            <div class="stat-note">Período seleccionado</div>
          </article>
        </section>
        <section class="panel">
          <div class="panel-head">
            <h2>Assiduidade dos formandos</h2>
          </div>
          <form class="filters attendance" method="get">
            <div class="field"><label>Pesquisa</label><input type="search" placeholder="Pesquisar..."></div>
            <div class="field"><label>Período</label><select>
                <option>Todos</option>
                <option>Este mês</option>
                <option>Este trimestre</option>
              </select></div>
            <div class="field"><label>Curso</label><select>
                <option>Todos</option>
                <option>Informática</option>
                <option>Gestão</option>
              </select></div>
            <div class="field"><label>Turma</label><select>
                <option>Todos</option>
                <option>TI-26A</option>
                <option>TI-26B</option>
              </select></div>
            <button class="btn-filter">Filtrar</button><button class="btn-clean" type="reset">Limpar</button>
          </form>
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Formando</th>
                  <th>Curso / turma</th>
                  <th>Aulas</th>
                  <th>Presenças</th>
                  <th>Faltas</th>
                  <th>Atrasos</th>
                  <th>Taxa</th>
                  <th>Acções</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Ana Costa</td>
                  <td>Informática · TI-26A</td>
                  <td>50</td>
                  <td>46</td>
                  <td>4</td>
                  <td>2</td>
                  <td>92%</td>
                  <td><a href="#">Detalhes</a></td>
                </tr>
                <tr>
                  <td>Bruno Manuel</td>
                  <td>Informática · TI-26A</td>
                  <td>50</td>
                  <td>48</td>
                  <td>2</td>
                  <td>1</td>
                  <td>96%</td>
                  <td><a href="#">Detalhes</a></td>
                </tr>
                <tr>
                  <td>Carla Santos</td>
                  <td>Gestão · GE-26A</td>
                  <td>50</td>
                  <td>39</td>
                  <td>11</td>
                  <td>3</td>
                  <td>78%</td>
                  <td><a href="#">Detalhes</a></td>
                </tr>
                <tr>
                  <td>Daniel Lopes</td>
                  <td>Informática · TI-26B</td>
                  <td>50</td>
                  <td>36</td>
                  <td>14</td>
                  <td>4</td>
                  <td>72%</td>
                  <td><a href="#">Detalhes</a></td>
                </tr>
                <tr>
                  <td>Eva Francisco</td>
                  <td>Electricidade · EI-26A</td>
                  <td>50</td>
                  <td>47</td>
                  <td>3</td>
                  <td>0</td>
                  <td>94%</td>
                  <td><a href="#">Detalhes</a></td>
                </tr>
                <tr>
                  <td>Fábio Cruz</td>
                  <td>Gestão · GE-26A</td>
                  <td>50</td>
                  <td>44</td>
                  <td>6</td>
                  <td>2</td>
                  <td>88%</td>
                  <td><a href="#">Detalhes</a></td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="table-foot"><span>A mostrar 6 registos · 10 por página</span>
            <nav class="pagination"><a href="#">‹ Anterior</a><a href="#">[1]</a><a href="#">2</a><a href="#">3</a><a href="#">Seguinte ›</a></nav>
          </div>
        </section>
        <p class="notice">⚠ Atenção: existem formandos com assiduidade abaixo do limite recomendado.</p>
      </main>
    </div>
  </div>
</body>

</html>