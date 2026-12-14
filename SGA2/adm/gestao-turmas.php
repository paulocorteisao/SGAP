<!DOCTYPE html>
<html lang="pt">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gestão de turmas — Academia</title>

  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../style/style-turmas.css" rel="stylesheet">
</head>

<body>
  <!-- Nota: classes como btn, row, col-*, d-flex, form-control, form-select, table e table-responsive são do Bootstrap -->

  <?php
  require __DIR__ . "/../components/adm/side_bar_adm.php"
  ?>
  <div class="principal">

    <?php
    require __DIR__ . "/../components/adm/header.php"
    ?>

    <!-- Conteúdo -->
    <main class="conteudo">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Início</a></li>
          <li class="breadcrumb-item"><a href="#">Administrador</a></li>
          <li class="breadcrumb-item active" aria-current="page">Gestão de turmas</li>
        </ol>
      </nav>

      <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
          <h1>Gestão de turmas</h1>
          <p class="subtitulo">Organize a instituição com informação sempre à mão.</p>
        </div>
        <a href="#" class="btn btn-primary">Adicionar Turma</a>
      </div>

      <!-- Indicadores -->
      <div class="row g-3 mb-4">
        <div class="col-md-4">
          <div class="cartao-indicador">
            <p class="indicador-titulo">Turmas activas</p>
            <p class="indicador-numero">36</p>
            <p class="indicador-legenda">Ano lectivo 2026/2027</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="cartao-indicador">
            <p class="indicador-titulo">Formandos por turma</p>
            <p class="indicador-numero">28</p>
            <p class="indicador-legenda">Ano lectivo 2026/2027</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="cartao-indicador">
            <p class="indicador-titulo">Vagas disponíveis</p>
            <p class="indicador-numero">152</p>
            <p class="indicador-legenda">Ano lectivo 2026/2027</p>
          </div>
        </div>
      </div>

      <!-- Lista de turmas -->
      <section class="cartao">
        <div class="cartao-cabecalho">
          <h2>Turmas</h2>
          <span class="cartao-contagem">5 de 36 registos</span>
        </div>

        <form class="filtros">
          <div class="campo-pesquisa">
            <label for="filtro-pesquisa" class="form-label">Pesquisa</label>
            <input type="search" id="filtro-pesquisa" class="form-control" placeholder="Pesquisar...">
          </div>
          <div class="campo-curto">
            <label for="filtro-curso" class="form-label">Curso</label>
            <select id="filtro-curso" class="form-select">
              <option selected>Todos</option>
              <option>Téc. Informática</option>
              <option>Gestão Empresarial</option>
              <option>Electricidade Industrial</option>
            </select>
          </div>
          <div class="campo-curto">
            <label for="filtro-estado" class="form-label">Estado</label>
            <select id="filtro-estado" class="form-select">
              <option selected>Todos</option>
              <option>Activa</option>
              <option>Inactiva</option>
            </select>
          </div>
          <button type="submit" class="btn btn-claro">Filtrar</button>
          <button type="reset" class="btn btn-claro">Limpar</button>
        </form>

        <div class="table-responsive">
          <table class="table tabela-turmas">
            <thead>
              <tr>
                <th>Código / nome</th>
                <th>Curso associado</th>
                <th>Professor</th>
                <th>Formandos</th>
                <th>Data de início</th>
                <th>Estado</th>
                <th>Acções</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>TI-26A · Informática A</td>
                <td>Téc. Informática</td>
                <td>Paulo Mendes</td>
                <td>28 / 30</td>
                <td>12 Set 2026</td>
                <td><span class="selo-activa">Activa</span></td>
                <td class="acoes-tabela"><a href="#">Ver</a> · <a href="#">Editar</a> · <a href="#">Gerir</a></td>
              </tr>
              <tr>
                <td>TI-26B · Informática B</td>
                <td>Téc. Informática</td>
                <td>Paulo Mendes</td>
                <td>26 / 30</td>
                <td>12 Set 2026</td>
                <td><span class="selo-activa">Activa</span></td>
                <td class="acoes-tabela"><a href="#">Ver</a> · <a href="#">Editar</a> · <a href="#">Gerir</a></td>
              </tr>
              <tr>
                <td>GE-26A · Gestão A</td>
                <td>Gestão Empresarial</td>
                <td>Teresa Matos</td>
                <td>30 / 32</td>
                <td>14 Set 2026</td>
                <td><span class="selo-activa">Activa</span></td>
                <td class="acoes-tabela"><a href="#">Ver</a> · <a href="#">Editar</a> · <a href="#">Gerir</a></td>
              </tr>
              <tr>
                <td>EI-26A · Electricidade A</td>
                <td>Electricidade Industrial</td>
                <td>João Ferreira</td>
                <td>24 / 28</td>
                <td>12 Set 2026</td>
                <td><span class="selo-activa">Activa</span></td>
                <td class="acoes-tabela"><a href="#">Ver</a> · <a href="#">Editar</a> · <a href="#">Gerir</a></td>
              </tr>
              <tr>
                <td>TI-26C · Informática C</td>
                <td>Téc. Informática</td>
                <td>Sofia Almeida</td>
                <td>22 / 30</td>
                <td>03 Out 2026</td>
                <td><span class="selo-activa">Activa</span></td>
                <td class="acoes-tabela"><a href="#">Ver</a> · <a href="#">Editar</a> · <a href="#">Gerir</a></td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="rodape-tabela">
          <span class="contagem">A mostrar 1–5 • 10 por página</span>
          <nav aria-label="Paginação">
            <ul class="paginacao">
              <li><a href="#">‹ Anterior</a></li>
              <li class="pagina-actual"><a href="#" aria-current="page">1</a></li>
              <li><a href="#">2</a></li>
              <li><a href="#">3</a></li>
              <li><a href="#">Seguinte ›</a></li>
            </ul>
          </nav>
        </div>
      </section>

      <p class="nota-final">Seleccione uma turma para consultar os formandos, as disciplinas e os horários.</p>
    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>