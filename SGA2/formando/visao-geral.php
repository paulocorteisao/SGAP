<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#ffffff">
    <title>Visão geral — Academia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="attendance.css?v=7">
</head>

<body data-view="visao-geral">
    <div class="app-shell">
        <?php
        require __DIR__ . "/../components/formando/side_bar_adm.php"
        ?>
        <main class="main-shell">
            <?php
            require __DIR__ . "/../components/formando/header.php"
            ?>
            <div class="page-content">
                <div class="breadcrumbs">Início&nbsp; / &nbsp;Professor/Formador&nbsp; / &nbsp;<span id="breadcrumbCurrent">Visão geral</span></div>
                <div class="page-heading">
                    <div>
                        <h1 id="pageTitle">Dashboard do professor</h1>
                        <p id="pageSubtitle">Tudo o que precisa para acompanhar as suas turmas.</p>
                    </div><button class="button button-primary" type="button" data-action="call">Iniciar chamada</button>
                </div>
                <div id="notice" class="notice" role="status" hidden></div>
                <div id="loadingState" class="loading-state">A carregar os dados das suas turmas…</div>
                <div id="appContent" hidden>
                    <section class="view-panel" data-panel="visao-geral">
                        <p class="welcome-line"><span id="welcomeGreeting">Bom dia, Paulo. Tem</span> <strong id="welcomeCount">0</strong> aulas agendadas para hoje.</p>
                        <div class="stats-grid stats-grid-three">
                            <article class="stat-card"><span>Minhas turmas</span><strong id="statClasses">0</strong><small>Formandos no total</small></article>
                            <article class="stat-card"><span>Aulas de hoje</span><strong id="statToday">0</strong><small>Próxima aula às <b id="nextClass">—</b></small></article>
                            <article class="stat-card"><span>Total de formandos</span><strong id="statStudents">0</strong><small>Turmas atribuídas</small></article>
                        </div>
                        <div class="stats-grid stats-grid-two secondary-stats">
                            <article class="stat-card"><span>Aulas realizadas</span><strong id="statDone">0</strong><small>Chamadas concluídas</small></article>
                            <article class="stat-card"><span>Taxa média de assiduidade</span><strong id="statAttendance">0%</strong><small>↗ Assiduidade registada</small></article>
                        </div>
                        <div class="content-grid dashboard-grid">
                            <article class="card upcoming-card">
                                <div class="card-heading">
                                    <h2>Próximas aulas</h2><a class="text-button" href="meus-horarios.html">Ver horário</a>
                                </div>
                                <div id="upcomingList" class="upcoming-list"></div>
                            </article>
                            <article class="card chart-card">
                                <div class="card-heading">
                                    <h2>Assiduidade das minhas turmas</h2><span class="chart-period">Últimos 7 dias</span>
                                </div>
                                <div class="chart-wrap"><svg id="attendanceChart" viewBox="0 0 500 145" role="img" aria-label="Gráfico de assiduidade semanal"></svg></div>
                            </article>
                            <article class="card recent-card" id="recentCalls">
                                <div class="card-heading">
                                    <h2>Últimas chamadas</h2><a class="text-button" href="#recentCalls">Ver todas</a>
                                </div>
                                <div id="recentCallsList" class="recent-list"></div>
                            </article>
                            <article class="card alert-card">
                                <div class="card-heading">
                                    <h2>Horário do dia e alertas</h2><span class="live-dot">Hoje</span>
                                </div>
                                <div id="todayAlerts" class="alert-list"></div>
                            </article>
                        </div>
                    </section>
                </div>
            </div>
        </main>
    </div>
    <dialog id="classDialog" class="app-dialog">
        <form id="classForm">
            <div class="dialog-heading">
                <div><span class="eyebrow">GESTÃO DE TURMAS</span>
                    <h2>Criar nova turma</h2>
                </div><button type="button" class="icon-button close-dialog" aria-label="Fechar">×</button>
            </div>
            <div class="form-grid"><label>Código da turma<input name="codigo" maxlength="32" placeholder="Ex.: T-27A" required></label><label>Sala<input name="sala" maxlength="80" placeholder="Ex.: Laboratório 02"></label><label class="span-two">Curso<input name="curso" maxlength="120" placeholder="Ex.: Técnico de Informática" required></label><label class="span-two">Disciplina<input name="disciplina" maxlength="120" placeholder="Ex.: Programação Web" required></label></div>
            <div class="form-section-heading">
                <h3>Horário semanal</h3><button type="button" class="text-button" id="addClassTime">+ Adicionar horário</button>
            </div>
            <div id="classTimeRows" class="time-rows"></div>
            <label class="form-label">Formandos (opcional, um nome por linha)<textarea name="formandos" rows="3" placeholder="Ana Manuel&#10;Bruno José"></textarea></label>
            <div class="dialog-actions"><button type="button" class="button button-outline close-dialog">Cancelar</button><button class="button button-primary" type="submit">Guardar turma</button></div>
        </form>
    </dialog>
    <dialog id="lessonDialog" class="app-dialog">
        <form id="lessonForm">
            <div class="dialog-heading">
                <div><span class="eyebrow">GESTÃO DE HORÁRIOS</span>
                    <h2>Adicionar aula</h2>
                </div><button type="button" class="icon-button close-dialog" aria-label="Fechar">×</button>
            </div>
            <label>Turma<select name="turma_id" id="lessonClass" required></select></label>
            <div class="form-grid"><label>Data<input name="data" type="date" required></label><label>Sala<input id="lessonRoom" type="text" disabled placeholder="Sala da turma"></label><label>Hora de início<input name="inicio" type="time" required></label><label>Hora de fim<input name="fim" type="time" required></label></div>
            <div class="dialog-actions"><button type="button" class="button button-outline close-dialog">Cancelar</button><button class="button button-primary" type="submit">Guardar aula</button></div>
        </form>
    </dialog>
    <dialog id="attendanceDialog" class="app-dialog attendance-dialog">
        <form id="attendanceForm">
            <div class="dialog-heading">
                <div><span class="eyebrow">ASSIDUIDADE</span>
                    <h2>Registar chamada</h2>
                </div><button type="button" class="icon-button close-dialog" aria-label="Fechar">×</button>
            </div>
            <p id="attendanceLessonInfo" class="dialog-description"></p>
            <div class="attendance-toolbar"><label>Marcar todos<select id="markAll">
                        <option value="">Selecionar ação</option>
                        <option value="Presente">Presente</option>
                        <option value="Falta">Falta</option>
                        <option value="Atraso">Atraso</option>
                    </select></label><span id="attendanceCount">0 formandos</span></div>
            <div id="attendanceStudents" class="attendance-students"></div>
            <div class="dialog-actions"><button type="button" class="button button-outline close-dialog">Cancelar</button><button class="button button-primary" type="submit">Guardar chamada</button></div>
        </form>
    </dialog>
    <dialog id="classDetailsDialog" class="app-dialog class-details-dialog">
        <div class="dialog-heading">
            <div><span class="eyebrow">DETALHES DA TURMA</span>
                <h2 id="classDetailsTitle">Turma</h2>
            </div><button type="button" class="icon-button close-dialog" aria-label="Fechar">×</button>
        </div>
        <p id="classDetailsMeta" class="dialog-description"></p>
        <div class="class-roster-heading">
            <h3>Formandos inscritos</h3><span id="classRosterCount">0 formandos</span>
        </div>
        <div id="classRoster" class="attendance-students"></div>
        <div class="dialog-actions"><button type="button" class="button button-outline close-dialog">Fechar</button><button type="button" class="button button-primary" id="classAddStudent">+ Adicionar formando</button></div>
    </dialog>
    <dialog id="notificationDialog" class="app-dialog notification-dialog">
        <div class="dialog-heading">
            <div><span class="eyebrow">CENTRO DE FORMAÇÃO</span>
                <h2>Notificações</h2>
            </div><button type="button" class="icon-button close-dialog" aria-label="Fechar">×</button>
        </div>
        <div id="notificationContent"></div>
    </dialog>
    <script src="attendance-demo.js?v=2" defer></script>
    <script src="attendance.js?v=8" defer></script>
</body>

</html>