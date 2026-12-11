<?php
declare(strict_types=1);
session_start();

$separadores = ['visao-geral', 'minhas-turmas', 'meus-horarios'];
$separador = $_GET['vista'] ?? 'visao-geral';
if (!in_array($separador, $separadores, true)) {
    $separador = 'visao-geral';
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#ffffff">
    <title>Gestão de assiduidade — Academia</title>
    <link rel="stylesheet" href="attendance.css?v=5">
</head>
<body data-view="<?= htmlspecialchars($separador, ENT_QUOTES, 'UTF-8') ?>">
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <a class="brand" href="dash.php" aria-label="Academia, página inicial">
            <span class="brand-name">ACADEMIA</span>
            <span class="brand-caption">GESTÃO ACADÉMICA</span>
        </a>
        <div class="nav-caption">PROFESSOR/FORMADOR</div>
        <nav class="side-nav" aria-label="Navegação principal">
            <a href="?vista=visao-geral" class="nav-link" data-view="visao-geral"><span class="nav-icon">▦</span>Visão geral</a>
            <a href="?vista=minhas-turmas" class="nav-link" data-view="minhas-turmas"><span class="nav-icon">♧</span>Minhas turmas</a>
            <a href="?vista=meus-horarios" class="nav-link" data-view="meus-horarios"><span class="nav-icon">▦</span>Meus horários</a>
            <a href="?vista=meus-horarios" class="nav-link" data-view="meus-horarios"><span class="nav-icon">▤</span>Minhas aulas</a>
            <button type="button" class="nav-link nav-action" data-action="history"><span class="nav-icon">✓</span>Chamadas</button>
            <button type="button" class="nav-link nav-action" data-action="history"><span class="nav-icon">▤</span>Histórico</button>
            <button type="button" class="nav-link nav-action" data-action="reports"><span class="nav-icon">▥</span>Relatórios</button>
        </nav>
        <div class="sidebar-bottom">
            <button class="nav-link nav-action" type="button" data-action="profile"><span class="nav-icon">♙</span>O meu perfil</button>
            <a class="nav-link" href="index.php"><span class="nav-icon">⇥</span>Terminar sessão</a>
        </div>
    </aside>

    <main class="main-shell">
        <header class="topbar">
            <div class="topbar-title">
                <button class="icon-button mobile-menu" type="button" id="menuToggle" aria-label="Abrir menu">☰</button>
                <span id="topbarHeading">Visão geral</span>
            </div>
            <div class="topbar-tools">
                <label class="global-search"><span>Pesquisa global</span><input id="globalSearch" type="search" placeholder="Pesquisar na plataforma..."></label>
                <button class="icon-button notification-button" id="notificationButton" type="button" aria-label="Notificações" aria-haspopup="dialog">♧<i></i></button>
                <div class="avatar">PM</div>
                <div class="user-label"><strong>Paulo Mendes</strong><span>Professor/Formador⌄</span></div>
            </div>
        </header>

        <div class="page-content">
            <div class="breadcrumbs">Início&nbsp; / &nbsp;Professor/Formador&nbsp; / &nbsp;<span id="breadcrumbCurrent">Visão geral</span></div>
            <div class="page-heading">
                <div>
                    <h1 id="pageTitle">Dashboard do professor</h1>
                    <p id="pageSubtitle">Tudo o que precisa para acompanhar as suas turmas.</p>
                </div>
                <button class="button button-primary" type="button" data-action="call">Iniciar chamada</button>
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
                            <div class="card-heading"><h2>Próximas aulas</h2><button class="text-button" type="button" data-view="meus-horarios">Ver horário</button></div>
                            <div id="upcomingList" class="upcoming-list"></div>
                        </article>
                        <article class="card chart-card">
                            <div class="card-heading"><h2>Assiduidade das minhas turmas</h2><span class="chart-period">Últimos 7 dias</span></div>
                            <div class="chart-wrap"><svg id="attendanceChart" viewBox="0 0 500 145" role="img" aria-label="Gráfico de assiduidade semanal"></svg></div>
                        </article>
                        <article class="card recent-card">
                            <div class="card-heading"><h2>Últimas chamadas</h2><button class="text-button" type="button" data-action="history">Ver todas</button></div>
                            <div id="recentCalls" class="recent-list"></div>
                        </article>
                        <article class="card alert-card">
                            <div class="card-heading"><h2>Horário do dia e alertas</h2><span class="live-dot">Hoje</span></div>
                            <div id="todayAlerts" class="alert-list"></div>
                        </article>
                    </div>
                </section>

                <section class="view-panel" data-panel="minhas-turmas" hidden>
                    <div class="stats-grid stats-grid-three">
                        <article class="stat-card"><span>Turmas atribuídas</span><strong id="classStatClasses">0</strong><small>Período selecionado</small></article>
                        <article class="stat-card"><span>Total de formandos</span><strong id="classStatStudents">0</strong><small>Período selecionado</small></article>
                        <article class="stat-card"><span>Assiduidade média</span><strong id="classStatAttendance">0%</strong><small>Período selecionado</small></article>
                    </div>
                    <article class="card table-card">
                        <div class="card-heading"><div><h2>As minhas turmas</h2><p>Consulte as turmas e os formandos inscritos.</p></div><button class="button button-primary" type="button" id="newClassButton">+ Nova turma</button></div>
                        <div class="filters-row">
                            <label class="filter-search"><span class="sr-only">Pesquisar turmas</span><input type="search" id="classSearch" placeholder="Pesquisar..."></label>
                            <label class="filter-select"><span class="sr-only">Filtrar curso</span><select id="courseFilter"><option value="">Todos os cursos</option></select></label>
                            <label class="filter-select"><span class="sr-only">Filtrar estado</span><select id="statusFilter"><option value="">Todos os estados</option><option>Activa</option><option>Inactiva</option></select></label>
                            <button class="button button-outline" id="filterButton" type="button">Filtrar</button>
                            <button class="button button-outline" id="clearFilters" type="button">Limpar</button>
                        </div>
                        <div class="table-wrap">
                            <table>
                                <thead><tr><th>Nome / código</th><th>Curso</th><th>Disciplina</th><th>Formandos</th><th>Horário</th><th>Estado</th><th>Ações</th></tr></thead>
                                <tbody id="classRows"></tbody>
                            </table>
                        </div>
                        <div class="table-footer"><span id="tableCount">A mostrar 0 registos</span><span id="filteredCount"></span></div>
                    </article>
                </section>

                <section class="view-panel" data-panel="meus-horarios" hidden>
                    <article class="card schedule-controls">
                        <div class="week-toolbar">
                            <button class="icon-button" id="previousWeek" type="button" aria-label="Semana anterior">‹</button>
                            <h2 id="weekLabel">A carregar semana…</h2>
                            <button class="icon-button" id="nextWeek" type="button" aria-label="Semana seguinte">›</button>
                            <div class="week-spacer"></div>
                            <button class="button button-outline" id="todayButton" type="button">Hoje</button>
                            <button class="button button-primary" id="newLessonButton" type="button">+ Nova aula</button>
                        </div>
                        <div class="schedule-filters">
                            <label>Turma<select id="scheduleClassFilter"><option value="">Todas as turmas</option></select></label>
                            <label>Disciplina<select id="scheduleSubjectFilter"><option value="">Todas as disciplinas</option></select></label>
                            <div class="view-switch"><button type="button" class="active" aria-pressed="true" id="weekMode">Semana</button><button type="button" aria-pressed="false" id="monthMode">Mês</button></div>
                        </div>
                    </article>
                    <article class="card calendar-card">
                        <div class="calendar-scroll"><div class="week-grid" id="weekGrid"></div></div>
                    </article>
                    <div class="content-grid schedule-bottom">
                        <article class="card month-card">
                            <div class="card-heading"><button class="icon-button" id="previousMonth" type="button" aria-label="Mês anterior">‹</button><h2 id="monthLabel">Mês</h2><button class="icon-button" id="nextMonth" type="button" aria-label="Mês seguinte">›</button></div>
                            <div class="mini-calendar" id="miniCalendar"></div>
                        </article>
                        <article class="card selected-lesson" id="selectedLesson">
                            <h2>Detalhes do horário</h2>
                            <p>Selecione uma aula no calendário para ver os detalhes.</p>
                        </article>
                    </div>
                </section>
            </div>
        </div>
    </main>
</div>

<dialog id="classDialog" class="app-dialog">
    <form id="classForm">
        <div class="dialog-heading"><div><span class="eyebrow">GESTÃO DE TURMAS</span><h2>Criar nova turma</h2></div><button type="button" class="icon-button close-dialog" aria-label="Fechar">×</button></div>
        <div class="form-grid">
            <label>Código da turma<input name="codigo" maxlength="32" placeholder="Ex.: T-27A" required></label>
            <label>Sala<input name="sala" maxlength="80" placeholder="Ex.: Laboratório 02"></label>
            <label class="span-two">Curso<input name="curso" maxlength="120" placeholder="Ex.: Técnico de Informática" required></label>
            <label class="span-two">Disciplina<input name="disciplina" maxlength="120" placeholder="Ex.: Programação Web" required></label>
        </div>
        <div class="form-section-heading"><h3>Horário semanal</h3><button type="button" class="text-button" id="addClassTime">+ Adicionar horário</button></div>
        <div id="classTimeRows" class="time-rows"></div>
        <label class="form-label">Formandos (opcional, um nome por linha)<textarea name="formandos" rows="3" placeholder="Ana Manuel&#10;Bruno José"></textarea></label>
        <div class="dialog-actions"><button type="button" class="button button-outline close-dialog">Cancelar</button><button class="button button-primary" type="submit">Guardar turma</button></div>
    </form>
</dialog>

<dialog id="lessonDialog" class="app-dialog">
    <form id="lessonForm">
        <div class="dialog-heading"><div><span class="eyebrow">GESTÃO DE HORÁRIOS</span><h2>Adicionar aula</h2></div><button type="button" class="icon-button close-dialog" aria-label="Fechar">×</button></div>
        <label>Turma<select name="turma_id" id="lessonClass" required></select></label>
        <div class="form-grid">
            <label>Data<input name="data" type="date" required></label>
            <label>Sala<input id="lessonRoom" type="text" disabled placeholder="Sala da turma"></label>
            <label>Hora de início<input name="inicio" type="time" required></label>
            <label>Hora de fim<input name="fim" type="time" required></label>
        </div>
        <div class="dialog-actions"><button type="button" class="button button-outline close-dialog">Cancelar</button><button class="button button-primary" type="submit">Guardar aula</button></div>
    </form>
</dialog>

<dialog id="attendanceDialog" class="app-dialog attendance-dialog">
    <form id="attendanceForm">
        <div class="dialog-heading"><div><span class="eyebrow">ASSIDUIDADE</span><h2>Registar chamada</h2></div><button type="button" class="icon-button close-dialog" aria-label="Fechar">×</button></div>
        <p id="attendanceLessonInfo" class="dialog-description"></p>
        <div class="attendance-toolbar"><label>Marcar todos<select id="markAll"><option value="">Selecionar ação</option><option value="Presente">Presente</option><option value="Falta">Falta</option><option value="Atraso">Atraso</option></select></label><span id="attendanceCount">0 formandos</span></div>
        <div id="attendanceStudents" class="attendance-students"></div>
        <div class="dialog-actions"><button type="button" class="button button-outline close-dialog">Cancelar</button><button class="button button-primary" type="submit">Guardar chamada</button></div>
    </form>
</dialog>

<dialog id="classDetailsDialog" class="app-dialog class-details-dialog">
    <div class="dialog-heading">
        <div><span class="eyebrow">DETALHES DA TURMA</span><h2 id="classDetailsTitle">Turma</h2></div>
        <button type="button" class="icon-button close-dialog" aria-label="Fechar">×</button>
    </div>
    <p id="classDetailsMeta" class="dialog-description"></p>
    <div class="class-roster-heading"><h3>Formandos inscritos</h3><span id="classRosterCount">0 formandos</span></div>
    <div id="classRoster" class="attendance-students"></div>
    <div class="dialog-actions">
        <button type="button" class="button button-outline close-dialog">Fechar</button>
        <button type="button" class="button button-primary" id="classAddStudent">+ Adicionar formando</button>
    </div>
</dialog>

<dialog id="notificationDialog" class="app-dialog notification-dialog">
    <div class="dialog-heading">
        <div><span class="eyebrow">CENTRO DE FORMAÇÃO</span><h2>Notificações</h2></div>
        <button type="button" class="icon-button close-dialog" aria-label="Fechar">×</button>
    </div>
    <div id="notificationContent"></div>
</dialog>

<script src="attendance.js?v=5" defer></script>
</body>
</html>
