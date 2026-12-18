<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard administrativo · Academia</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../style/visao-geral.css">

</head>

<body>
  <svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <symbol id="i-grid" viewBox="0 0 24 24">
      <rect x="3" y="3" width="7" height="7" rx="1" />
      <rect x="14" y="3" width="7" height="7" rx="1" />
      <rect x="3" y="14" width="7" height="7" rx="1" />
      <rect x="14" y="14" width="7" height="7" rx="1" />
    </symbol>
    <symbol id="i-users" viewBox="0 0 24 24">
      <circle cx="9" cy="8" r="3.5" />
      <path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6" />
      <path d="M16 4.7a3.5 3.5 0 0 1 0 6.6M18 14.3c2.2.7 3.5 2.6 3.5 5.7" />
    </symbol>
    <symbol id="i-book" viewBox="0 0 24 24">
      <path d="M12 6v14M12 6C10 4.5 7 4 3 4v14c4 0 7 .5 9 2 2-1.5 5-2 9-2V4c-4 0-7 .5-9 2z" />
    </symbol>
    <symbol id="i-calendar" viewBox="0 0 24 24">
      <rect x="3" y="5" width="18" height="16" rx="2" />
      <path d="M3 10h18M8 3v4M16 3v4" />
    </symbol>
    <symbol id="i-file" viewBox="0 0 24 24">
      <path d="M6 3h8l4 4v14H6z" />
      <path d="M9 12h6M9 16h6" />
    </symbol>
    <symbol id="i-check" viewBox="0 0 24 24">
      <path d="M5 12.5l4.5 4.5L19 7" />
    </symbol>
    <symbol id="i-chart" viewBox="0 0 24 24">
      <path d="M4 4v16h16" />
      <path d="M9 16v-5M13 16V8M17 16v-3" />
    </symbol>
    <symbol id="i-settings" viewBox="0 0 24 24">
      <circle cx="12" cy="12" r="3" />
      <path d="M12 2.5l2 2.5 3.2-.5.8 3.1 3 1.4-1 3 1 3-3 1.4-.8 3.1-3.2-.5-2 2.5-2-2.5-3.2.5-.8-3.1-3-1.4 1-3-1-3 3-1.4.8-3.1 3.2.5z" />
    </symbol>
    <symbol id="i-logout" viewBox="0 0 24 24">
      <path d="M9 4H5v16h4M15 8l4 4-4 4M19 12H9" />
    </symbol>
    <symbol id="i-bell" viewBox="0 0 24 24">
      <path d="M6 16v-5a6 6 0 0 1 12 0v5l2 2H4zM10 21h4" />
    </symbol>
    <symbol id="i-menu" viewBox="0 0 24 24">
      <path d="M4 7h16M4 12h16M4 17h16" />
    </symbol>
  </svg>

  <div class="layout">

    <?php
    require __DIR__ . "/../components/adm/side_bar_adm.php"
    ?>

    <div class="main">

      <?php
      require __DIR__ . "/../components/adm/header.php"
      ?>

      <main class="content">
        <p class="breadcrumb">Início / Administrador / Dashboard administrativo</p>

        <div class="page-head">
          <div>
            <h1>Dashboard administrativo</h1>
            <p class="muted">Organize a instituição com informação sempre à mão.</p>
          </div>
          <a href="#" class="btn">Ver relatórios</a>
        </div>

        <p class="date">Segunda-feira, 07 de Dezembro de 2026 &nbsp;•&nbsp; Ano lectivo 2026/2027</p>

        <section class="stats">
          <article class="card stat">
            <span class="label">Total de formandos</span>
            <strong class="value">1 248</strong>
            <small class="good">↑ 8,2% face ao mês anterior</small>
          </article>
          <article class="card stat">
            <span class="label">Total de professores</span>
            <strong class="value">48</strong>
            <small class="good">4 novos neste trimestre</small>
          </article>
          <article class="card stat">
            <span class="label">Cursos activos</span>
            <strong class="value">12</strong>
            <small class="good">8 estágios em curso</small>
          </article>
          <article class="card stat">
            <span class="label">Total de turmas</span>
            <strong class="value">36</strong>
            <small class="good">Manhã · Tarde · Pós-laboral</small>
          </article>
          <article class="card stat">
            <span class="label">Total de matrículas</span>
            <strong class="value">1 496</strong>
            <small class="good">64 novas em Dezembro</small>
          </article>
          <article class="card stat">
            <span class="label">Taxa geral de assiduidade</span>
            <strong class="value">92,4%</strong>
            <small class="good">↑ 2,1 pontos percentuais</small>
          </article>
        </section>


        <section class="grid-2">


          <article class="card">
            <h2>Evolução das matrículas</h2>
            <div class="chart-area">
              <div class="chart-cols">
                <div class="bar" style="height: 42.6%"></div>
                <div class="bar" style="height: 51.1%"></div>
                <div class="bar" style="height: 57.4%"></div>
                <div class="bar" style="height: 64.2%"></div>
                <div class="bar" style="height: 73.7%"></div>
                <div class="bar" style="height: 81.6%"></div>
              </div>
            </div>
            <div class="chart-labels">
              <div><span>Jul</span><strong>162</strong></div>
              <div><span>Ago</span><strong>194</strong></div>
              <div><span>Set</span><strong>218</strong></div>
              <div><span>Out</span><strong>244</strong></div>
              <div><span>Nov</span><strong>280</strong></div>
              <div><span>Dez</span><strong>310</strong></div>
            </div>
          </article>

          <article class="card">
            <h2>Assiduidade mensal</h2>
            <div class="chart-area">
              <svg class="line" viewBox="0 0 100 100" preserveAspectRatio="none">
                <polyline points="8.3,14 25,11 41.7,12 58.3,9 75,10 91.7,7.6" />
              </svg>
              <span class="dot-point" style="left: 8.3%;  bottom: 86%"></span>
              <span class="dot-point" style="left: 25%;   bottom: 89%"></span>
              <span class="dot-point" style="left: 41.7%; bottom: 88%"></span>
              <span class="dot-point" style="left: 58.3%; bottom: 91%"></span>
              <span class="dot-point" style="left: 75%;   bottom: 90%"></span>
              <span class="dot-point" style="left: 91.7%; bottom: 92.4%"></span>
            </div>
            <div class="chart-labels">
              <div><span>Jul</span><strong>86%</strong></div>
              <div><span>Ago</span><strong>89%</strong></div>
              <div><span>Set</span><strong>88%</strong></div>
              <div><span>Out</span><strong>91%</strong></div>
              <div><span>Nov</span><strong>90%</strong></div>
              <div><span>Dez</span><strong>92,4%</strong></div>
            </div>
          </article>
        </section>

        <section class="grid-2 align-start">
          <article class="card">
            <h2>Formandos por curso</h2>
            <ul class="courses">
              <li>
                <span>Técnico de Informática · 128</span>
                <div class="progress"><span style="width: 72%"></span></div>
              </li>
              <li>
                <span>Gestão Empresarial · 96</span>
                <div class="progress"><span style="width: 54%"></span></div>
              </li>
              <li>
                <span>Electricidade Industrial · 84</span>
                <div class="progress"><span style="width: 47%"></span></div>
              </li>
              <li>
                <span>Outros 9 cursos · 940</span>
                <div class="progress"><span style="width: 100%"></span></div>
              </li>
            </ul>
          </article>

          <article class="card">
            <h2>Presenças e faltas</h2>
            <p class="big-number">92,4%</p>
            <p class="muted small">de participação nas aulas realizadas este mês</p>
            <div class="split-bar">
              <span class="present" style="flex: 11088"></span>
              <span class="absent" style="flex: 912"></span>
            </div>
            <p class="legend">
              <span><i class="dot"></i>Presenças: 11 088</span>
              <span><i class="dot"></i>Faltas: 912</span>
            </p>
          </article>
        </section>

        <section class="grid-2">
          <article class="card">
            <h2>Próximas aulas</h2>
            <ul class="list">
              <li>
                <div>
                  <strong>08:00 · Programação Web</strong>
                  <small>TI-26A · Paulo Mendes · Lab. 02</small>
                </div>
                <span class="badge">Em curso</span>
              </li>
              <li>
                <div>
                  <strong>10:15 · Base de Dados</strong>
                  <small>TI-26B · Sofia Almeida · Lab. 01</small>
                </div>
                <span class="badge">Agendada</span>
              </li>
            </ul>
          </article>

          <article class="card">
            <h2>Actividades e últimas matrículas</h2>
            <ul class="list">
              <li>
                <div>
                  <strong>Ana Costa · MAT-2026-001</strong>
                  <small>Matriculada em Técnico de Informática</small>
                </div>
                <span class="badge">Activa</span>
              </li>
              <li>
                <div>
                  <strong>Maria Silva corrigiu uma presença</strong>
                  <small>Há 12 minutos · Justificação validada</small>
                </div>
                <span class="badge">Registado</span>
              </li>
            </ul>
          </article>
        </section>

        <section class="card">
          <h2>Alertas importantes</h2>
          <p class="alert">⚠ 3 turmas com assiduidade abaixo de 75%. Reveja os relatórios para acompanhar os formandos.</p>
        </section>
      </main>
      
    </div>
  </div>


</body>

</html>