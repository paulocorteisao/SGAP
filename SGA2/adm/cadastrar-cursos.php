<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cadastro de cursos e estágios — Academia</title>

  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../style/style-cadastro.css" rel="stylesheet">
</head>
<body>

  <!-- SIDEBAR (abre no hambúrguer, fecha no X) -->
  <aside class="offcanvas offcanvas-start menu-lateral" tabindex="-1" id="menu-lateral" aria-labelledby="menuLateralTitulo">
    <div class="menu-lateral-topo">
      <div>
        <div class="marca" id="menuLateralTitulo">ACADEMIA</div>
        <div class="marca-sub">GESTÃO ACADÉMICA</div>
      </div>
      <button type="button" class="btn-fechar" data-bs-dismiss="offcanvas" aria-label="Fechar menu">
        <i class="bi bi-x-lg"></i>
      </button>
    </div>

    <div class="menu-lateral-grupo">ADMINISTRADOR</div>

    <nav class="menu-lateral-links">
      <a href="#"><i class="bi bi-grid"></i> Visão geral</a>
      <a href="#"><i class="bi bi-people"></i> Utilizadores</a>
      <a href="#" class="ativo"><i class="bi bi-book"></i> Cursos e estágios</a>
      <a href="#"><i class="bi bi-journal-text"></i> Disciplinas</a>
      <a href="#"><i class="bi bi-person-workspace"></i> Turmas</a>
      <a href="#"><i class="bi bi-file-earmark-text"></i> Matrículas</a>
      <a href="#"><i class="bi bi-calendar3"></i> Horários</a>
      <a href="#"><i class="bi bi-calendar-event"></i> Aulas</a>
      <a href="#"><i class="bi bi-check2"></i> Assiduidade</a>
      <a href="#"><i class="bi bi-check2"></i> Corrigir presenças</a>
      <a href="#"><i class="bi bi-bar-chart"></i> Relatórios</a>
      <a href="#"><i class="bi bi-file-earmark-text"></i> Auditoria</a>
      <a href="#"><i class="bi bi-gear"></i> Configurações</a>
    </nav>

    <nav class="menu-lateral-links menu-lateral-rodape">
      <a href="#"><i class="bi bi-person"></i> O meu perfil</a>
      <a href="#"><i class="bi bi-box-arrow-right"></i> Terminar sessão</a>
    </nav>
  </aside>

  <!-- ÁREA PRINCIPAL -->
  <div class="principal">

    <!-- Topo -->
    <header class="topo">
      <div class="d-flex align-items-center gap-3">
        <button class="btn-hamburguer" type="button" data-bs-toggle="offcanvas" data-bs-target="#menu-lateral" aria-controls="menu-lateral" aria-label="Abrir menu">
          <i class="bi bi-list"></i>
        </button>
        <span class="topo-titulo d-none d-sm-inline">Cadastro de cursos e estágios</span>
      </div>

      <div class="d-flex align-items-center gap-3">
        <div class="pesquisa d-none d-md-block">
          <label for="pesquisa" class="form-label">Pesquisa global</label>
          <input type="search" id="pesquisa" class="form-control" placeholder="Pesquisar na plataforma...">
        </div>
        <button class="btn-sino" type="button" aria-label="Notificações"><i class="bi bi-bell"></i></button>
        <span class="avatar">MS</span>
        <div class="utilizador d-none d-sm-block">
          <strong>Maria Silva</strong>
          <small>Administrador <i class="bi bi-chevron-down"></i></small>
        </div>
      </div>
    </header>

    <!-- Conteúdo -->
    <main class="conteudo">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Início</a></li>
          <li class="breadcrumb-item"><a href="#">Administrador</a></li>
          <li class="breadcrumb-item active" aria-current="page">Cadastro de cursos e estágios</li>
        </ol>
      </nav>

      <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
          <h1>Cadastro de cursos e estágios</h1>
          <p class="subtitulo">Organize a instituição com informação sempre à mão.</p>
        </div>
        <a href="#" class="btn btn-claro">Voltar à listagem</a>
      </div>

      <section class="cartao">
        <h2>Informações do curso ou estágio</h2>

        <form>
          <div class="row g-4">
            <div class="col-md-6">
              <label for="tipo" class="form-label">Tipo de oferta *</label>
              <select id="tipo" class="form-select" required>
                <option selected>Curso</option>
                <option>Estágio</option>
              </select>
            </div>
            <div class="col-md-6">
              <label for="nome" class="form-label">Nome *</label>
              <input type="text" id="nome" class="form-control" placeholder="Técnico de Informática" required>
            </div>

            <div class="col-md-6">
              <label for="categoria" class="form-label">Categoria *</label>
              <select id="categoria" class="form-select" required>
                <option selected>Tecnologia e Informática</option>
                <option>Saúde</option>
                <option>Gestão</option>
                <option>Engenharia</option>
              </select>
            </div>
            <div class="col-md-6">
              <label for="carga" class="form-label">Carga horária *</label>
              <input type="text" id="carga" class="form-control" placeholder="960 horas" required>
            </div>

            <div class="col-md-6">
              <label for="duracao" class="form-label">Duração *</label>
              <input type="text" id="duracao" class="form-control" placeholder="12 meses" required>
            </div>
            <div class="col-md-6">
              <label for="modalidade" class="form-label">Modalidade *</label>
              <select id="modalidade" class="form-select" required>
                <option selected>Presencial</option>
                <option>Online</option>
                <option>Híbrido</option>
              </select>
            </div>

            <div class="col-md-6">
              <label for="inicio" class="form-label">Data de início *</label>
              <input type="date" id="inicio" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label for="termino" class="form-label">Data de término *</label>
              <input type="date" id="termino" class="form-control" required>
            </div>

            <div class="col-12">
              <label for="estado" class="form-label">Estado *</label>
              <select id="estado" class="form-select" required>
                <option selected>Activo</option>
                <option>Inactivo</option>
              </select>
            </div>

            <div class="col-12">
              <label for="descricao" class="form-label">Descrição *</label>
              <input type="text" id="descricao" class="form-control" placeholder="Formação prática em programação, redes e sistemas de informação." required>
            </div>

            <div class="col-12">
              <div class="area-imagem">
                <strong>Imagem de apresentação (opcional)</strong>
                <p>Arraste uma imagem ou seleccione do dispositivo. JPG ou PNG, até 5 MB.</p>
                <input type="file" id="imagem" accept="image/png, image/jpeg" hidden>
                <label for="imagem" class="btn btn-claro mb-0">Seleccionar imagem</label>
              </div>
            </div>
          </div>

          <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">Guardar</button>
            <button type="reset" class="btn btn-claro">Cancelar</button>
          </div>
        </form>
      </section>
    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
