(() => {
    'use strict';

    const $ = (selector, root = document) => root.querySelector(selector);
    const $$ = (selector, root = document) => Array.from(root.querySelectorAll(selector));
    const apiUrl = 'attendance_api.php';
    const dayNames = ['Domingo', 'Segunda', 'Terça', 'Quarta', 'Quinta', 'Sexta', 'Sábado'];
    const shortDays = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];
    const monthNames = ['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];
    const viewNames = { 'visao-geral': 'Visão geral', 'minhas-turmas': 'Minhas turmas', 'meus-horarios': 'Meus horários' };
    const today = new Date();
    const state = {
        data: null,
        overviewAulas: [],
        weekDate: new Date(today.getFullYear(), today.getMonth(), today.getDate()),
        selectedLesson: null,
        mode: 'week',
        monthAulas: [],
        monthKey: '',
        monthLoadingKey: '',
        classSearch: '',
        course: '',
        status: '',
    };

    function localDate(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }

    function openNotifications() {
        const content = $('#notificationContent');
        content.replaceChildren();
        const calls = state.data.ultimasChamadas;
        const upcoming = state.overviewAulas.filter((lesson) => lesson.data_aula >= localDate(today))
            .sort((left, right) => `${left.data_aula} ${left.hora_inicio}`.localeCompare(`${right.data_aula} ${right.hora_inicio}`))
            .slice(0, 2);
        if (!calls.length && !upcoming.length) {
            const empty = makeEmpty('Não há notificações ou aulas agendadas. As próximas actualizações aparecerão aqui.');
            content.append(empty);
        }
        upcoming.forEach((lesson) => {
            const item = document.createElement('div');
            item.className = 'notification-item';
            const title = document.createElement('strong');
            title.textContent = `${lesson.data_aula === localDate(today) ? 'Aula de hoje' : 'Próxima aula'} · ${lesson.codigo}`;
            const detail = document.createElement('span');
            detail.textContent = `${lesson.disciplina} · ${formatShortDate(lesson.data_aula)} · ${lesson.hora_inicio.slice(0, 5)}`;
            item.append(title, detail);
            content.append(item);
        });
        if (calls.length) {
            const lastCall = calls[0];
            const item = document.createElement('div');
            item.className = 'notification-item';
            const title = document.createElement('strong');
            title.textContent = 'Chamada mais recente';
            const detail = document.createElement('span');
            detail.textContent = `${lastCall.codigo} · ${formatShortDate(lastCall.data_aula)} · ${lastCall.presentes}/${lastCall.total} presentes`;
            item.append(title, detail);
            content.append(item);
        }
        $('#notificationDialog').showModal();
    }

    function formatShortDate(value) {
        const date = new Date(`${value}T12:00:00`);
        return `${String(date.getDate()).padStart(2, '0')} ${monthNames[date.getMonth()].slice(0, 3)}`;
    }

    function startOfWeek(date) {
        const result = new Date(date.getFullYear(), date.getMonth(), date.getDate());
        const offset = (result.getDay() + 6) % 7;
        result.setDate(result.getDate() - offset);
        return result;
    }

    async function request(url, options = {}) {
        let response;
        try {
            response = await fetch(url, {
                ...options,
                headers: { ...(options.body ? { 'Content-Type': 'application/json' } : {}), ...options.headers },
            });
        } catch {
            throw new Error('Não foi possível contactar o servidor. Confirme se o Apache e o MySQL estão activos.');
        }
        let payload;
        try {
            payload = await response.json();
        } catch {
            throw new Error('O servidor devolveu uma resposta inválida. Confirme se o PHP está activo.');
        }
        if (!response.ok) throw new Error(payload.erro || 'Não foi possível concluir o pedido.');
        return payload;
    }

    function showNotice(message, success = false) {
        const notice = $('#notice');
        notice.textContent = message;
        notice.className = success ? 'notice success' : 'notice';
        notice.hidden = false;
        window.clearTimeout(showNotice.timer);
        showNotice.timer = window.setTimeout(() => { notice.hidden = true; }, 6500);
    }

    function setView(view, updateHistory = true) {
        if (!viewNames[view]) return;
        document.body.dataset.view = view;
        $('#pageTitle').textContent = view === 'visao-geral' ? 'Dashboard do professor' : viewNames[view];
        $('#pageSubtitle').textContent = {
            'visao-geral': 'Tudo o que precisa para acompanhar as suas turmas.',
            'minhas-turmas': 'Consulte as turmas, disciplinas e formandos inscritos.',
            'meus-horarios': 'Acompanhe as aulas e os horários das suas turmas.',
        }[view];
        $('#topbarHeading').textContent = viewNames[view];
        $('#breadcrumbCurrent').textContent = viewNames[view];
        $$('.nav-link[data-view]').forEach((link) => link.classList.toggle('active', link.dataset.view === view));
        $$('.view-panel').forEach((panel) => { panel.hidden = panel.dataset.panel !== view; });
        const destination = `?vista=${view}`;
        if (updateHistory) history.pushState(null, '', destination);
        else history.replaceState(null, '', destination);
        if (view === 'meus-horarios' && state.data) renderSchedule();
    }

    function updateViewFromUrl() {
        const parameters = new URLSearchParams(location.search);
        const view = parameters.get('vista');
        if (viewNames[view]) setView(view, false);
    }

    function getAulas(date = state.weekDate) {
        const monday = startOfWeek(date);
        const sunday = new Date(monday);
        sunday.setDate(monday.getDate() + 6);
        const start = localDate(monday);
        const end = localDate(sunday);
        const classId = $('#scheduleClassFilter').value;
        const subject = $('#scheduleSubjectFilter').value;
        return state.data.aulas.filter((lesson) => lesson.data_aula >= start && lesson.data_aula <= end
            && (!classId || String(lesson.turma_id) === classId)
            && (!subject || lesson.disciplina === subject));
    }

    function updateSummary() {
        const data = state.data;
        const todayString = localDate(today);
        const todayLessons = state.overviewAulas.filter((lesson) => lesson.data_aula === todayString);
        const next = todayLessons.find((lesson) => lesson.hora_inicio >= `${String(today.getHours()).padStart(2, '0')}:${String(today.getMinutes()).padStart(2, '0')}:00`);
        const totalAttendance = Number(data.metricas.assiduidade);
        const hora = today.getHours();
        $('#welcomeGreeting').textContent = `${hora < 12 ? 'Bom dia' : hora < 19 ? 'Boa tarde' : 'Boa noite'}, Paulo. Tem`;
        $('#statClasses').textContent = data.metricas.turmas;
        $('#statToday').textContent = todayLessons.length;
        $('#statStudents').textContent = data.metricas.formandos;
        $('#statAttendance').textContent = `${totalAttendance.toLocaleString('pt-PT', { maximumFractionDigits: 1 })}%`;
        $('#statDone').textContent = data.metricas.aulasRealizadas;
        $('#nextClass').textContent = next ? next.hora_inicio.slice(0, 5) : '—';
        $('#welcomeCount').textContent = todayLessons.length;
        $('#classStatClasses').textContent = data.metricas.turmas;
        $('#classStatStudents').textContent = data.metricas.formandos;
        $('#classStatAttendance').textContent = `${totalAttendance.toLocaleString('pt-PT', { maximumFractionDigits: 1 })}%`;

        const upcoming = [...state.overviewAulas].filter((lesson) => lesson.data_aula >= todayString)
            .sort((a, b) => `${a.data_aula} ${a.hora_inicio}`.localeCompare(`${b.data_aula} ${b.hora_inicio}`))
            .slice(0, 3);
        const upcomingList = $('#upcomingList');
        upcomingList.replaceChildren();
        if (!upcoming.length) upcomingList.append(makeEmpty('Não há aulas agendadas. Adicione um horário para começar.'));
        upcoming.forEach((lesson, index) => {
            const row = document.createElement('div');
            row.className = 'upcoming-row';
            const time = document.createElement('div');
            time.className = 'upcoming-time';
            time.append(document.createTextNode(`${lesson.hora_inicio.slice(0, 5)}-${lesson.hora_fim.slice(0, 5)}`));
            const date = document.createElement('small');
            date.textContent = `${index === 0 && lesson.data_aula === todayString ? 'Hoje' : formatShortDate(lesson.data_aula)} · ${lesson.codigo}`;
            time.append(date);
            const info = document.createElement('div');
            info.className = 'upcoming-info';
            const title = document.createElement('strong');
            title.textContent = lesson.disciplina;
            const detail = document.createElement('small');
            detail.textContent = `${lesson.codigo} · ${lesson.sala || 'Sala por definir'}`;
            info.append(title, detail);
            const button = makeButton(lesson.estado === 'Concluída' ? 'Ver chamada' : 'Registar chamada', lesson.estado === 'Concluída' ? 'upcoming-badge complete-badge' : 'upcoming-badge');
            button.addEventListener('click', () => openAttendance(lesson.id));
            const attendance = Number(lesson.assiduidade);
            if (Number.isFinite(attendance)) {
                button.title = `Assiduidade registada nesta aula: ${attendance.toLocaleString('pt-PT', { maximumFractionDigits: 1 })}%`;
                row.title = button.title;
            }
            row.append(time, info, button);
            upcomingList.append(row);
        });

        const recentCalls = $('#recentCalls');
        recentCalls.replaceChildren();
        if (!data.ultimasChamadas.length) recentCalls.append(makeEmpty('Ainda não existem chamadas registadas.'));
        data.ultimasChamadas.forEach((call) => {
            const row = document.createElement('div');
            row.className = 'recent-row';
            const info = document.createElement('div');
            const title = document.createElement('strong');
            title.textContent = `${call.disciplina} · ${call.codigo}`;
            const detail = document.createElement('small');
            detail.textContent = `${formatShortDate(call.data_aula)} · ${call.presentes}/${call.total} formandos presentes`;
            info.append(title, detail);
            const badge = document.createElement('span');
            badge.className = 'call-percent';
            badge.textContent = call.estado === 'Concluída'
                ? `${Math.round(Number(call.presentes) * 100 / Math.max(Number(call.total), 1))}%`
                : 'Em curso';
            row.append(info, badge);
            row.tabIndex = 0;
            row.addEventListener('click', () => openAttendance(call.id));
            recentCalls.append(row);
        });

        const alerts = $('#todayAlerts');
        alerts.replaceChildren();
        const alertLessons = todayLessons.slice(0, 2);
        if (!alertLessons.length) alerts.append(makeEmpty('Não existem aulas agendadas para hoje.'));
        alertLessons.forEach((lesson) => {
            const row = document.createElement('div');
            row.className = 'alert-row';
            const info = document.createElement('div');
            const title = document.createElement('strong');
            title.textContent = lesson.disciplina;
            const detail = document.createElement('small');
            detail.textContent = `Aula · ${lesson.sala || 'Sala por definir'} · ${lesson.hora_inicio.slice(0, 5)}`;
            info.append(title, detail);
            const badge = document.createElement('span');
            badge.className = 'live-dot';
            badge.textContent = 'Hoje';
            row.append(info, badge);
            alerts.append(row);
        });
        renderChart();
        renderClasses();
        populateClassSelects();
        renderSchedule();
    }

    function makeEmpty(message) {
        const empty = document.createElement('p');
        empty.className = 'empty-message';
        empty.style.cssText = 'color:#8892a0;font-size:9px;padding:8px 0;margin:0';
        empty.textContent = message;
        return empty;
    }

    function makeButton(text, className = '') {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = className;
        button.textContent = text;
        return button;
    }

    function renderChart() {
        const svg = $('#attendanceChart');
        svg.replaceChildren();
        const ns = 'http://www.w3.org/2000/svg';
        const el = (name, attrs = {}) => {
            const node = document.createElementNS(ns, name);
            Object.entries(attrs).forEach(([key, value]) => node.setAttribute(key, value));
            return node;
        };
        [32, 68, 104].forEach((y) => svg.append(el('line', { x1: 9, y1: y, x2: 490, y2: y, class: 'chart-grid-line' })));
        let segment = [];
        state.data.grafico.forEach((item, index) => {
            const x = 16 + index * 77;
            if (item.assiduidade === null) {
                if (segment.length > 1) svg.append(el('polyline', { points: segment.join(' '), class: 'chart-line' }));
                segment = [];
                svg.append(el('circle', { cx: x, cy: 117, r: 3, class: 'chart-point-empty' }));
            } else {
                const y = 117 - Number(item.assiduidade) * .7;
                segment.push(`${x},${y}`);
                svg.append(el('circle', { cx: x, cy: y, r: 3, class: 'chart-point' }));
            }
            const label = el('text', { x, y: 137, 'text-anchor': 'middle', class: 'chart-label' });
            const date = new Date(`${item.data}T12:00:00`);
            label.textContent = `${shortDays[date.getDay()]} ${date.getDate()}`;
            svg.append(label);
        });
        if (segment.length > 1) svg.append(el('polyline', { points: segment.join(' '), class: 'chart-line' }));
        if (state.data.grafico.every((item) => item.assiduidade === null)) {
            const empty = el('text', { x: 250, y: 80, 'text-anchor': 'middle', class: 'chart-label' });
            empty.textContent = 'Ainda não existem chamadas nos últimos 7 dias.';
            svg.append(empty);
        }
    }

    async function openClassDetails(turma) {
        try {
            const result = await request(`${apiUrl}?acao=formandos&turma=${encodeURIComponent(turma.id)}`);
            $('#classDetailsTitle').textContent = `${result.turma.codigo} · ${result.turma.disciplina}`;
            $('#classDetailsMeta').textContent = `${result.turma.curso} · ${result.turma.sala || 'Sala por definir'}`;
            $('#classRosterCount').textContent = `${result.formandos.length} ${result.formandos.length === 1 ? 'formando' : 'formandos'}`;
            const roster = $('#classRoster');
            roster.replaceChildren();
            if (!result.formandos.length) {
                const message = makeEmpty('Ainda não há formandos nesta turma. Adicione os formandos para registar a assiduidade.');
                message.classList.add('class-roster-empty');
                roster.append(message);
            }
            result.formandos.forEach((student) => {
                const row = document.createElement('div');
                row.className = 'student-row';
                const name = document.createElement('div');
                const title = document.createElement('span');
                title.className = 'student-name';
                title.textContent = student.nome;
                name.append(title);
                if (student.email) {
                    const email = document.createElement('small');
                    email.className = 'student-email';
                    email.textContent = student.email;
                    name.append(email);
                }
                const id = document.createElement('span');
                id.className = 'student-email';
                id.textContent = `N.º ${student.id}`;
                row.append(name, id);
                roster.append(row);
            });
            $('#classAddStudent').dataset.classId = turma.id;
            $('#classDetailsDialog').showModal();
        } catch (error) {
            showNotice(error.message);
        }
    }

    function renderClasses() {
        const data = state.data;
        const courses = [...new Set(data.turmas.map((item) => item.curso))];
        const filter = $('#courseFilter');
        const selected = filter.value;
        filter.replaceChildren(new Option('Todos os cursos', ''));
        courses.forEach((course) => filter.add(new Option(course, course)));
        filter.value = selected;

        const rows = $('#classRows');
        rows.replaceChildren();
        const classes = data.turmas.filter((turma) => {
            const search = state.classSearch.toLocaleLowerCase('pt');
            return (!search || [turma.codigo, turma.curso, turma.disciplina].some((value) => String(value).toLocaleLowerCase('pt').includes(search)))
                && (!state.course || turma.curso === state.course)
                && (!state.status || turma.estado === state.status);
        });
        classes.forEach((turma) => {
            const tr = document.createElement('tr');
            const fields = [turma.codigo, turma.curso, turma.disciplina, turma.formandos, scheduleSummary(turma)];
            fields.forEach((value) => {
                const td = document.createElement('td');
                td.textContent = String(value ?? '');
                tr.append(td);
            });
            const statusCell = document.createElement('td');
            const status = document.createElement('span');
            status.className = 'status-badge';
            status.textContent = turma.estado;
            statusCell.append(status);
            tr.append(statusCell);
            const actions = document.createElement('td');
            const view = makeButton('Abrir turma', 'text-button');
            view.addEventListener('click', () => openClassDetails(turma));
            actions.append(view);
            tr.append(actions);
            rows.append(tr);
        });
        $('#tableCount').textContent = `A mostrar ${classes.length} ${classes.length === 1 ? 'turma' : 'turmas'}`;
        $('#filteredCount').textContent = classes.length === data.turmas.length ? '' : `de ${data.turmas.length} no total`;
        if (!classes.length) {
            const tr = document.createElement('tr');
            const td = document.createElement('td');
            td.colSpan = 7;
            td.append(makeEmpty('Não foram encontradas turmas. Altere os filtros ou crie uma nova turma.'));
            tr.append(td);
            rows.append(tr);
        }
    }

    function scheduleSummary(turma) {
        const seen = new Set();
        return turma.horarios.map((slot) => {
            const day = `${dayNames[Number(slot.dia_semana) % 7].slice(0, 3)} · ${slot.hora_inicio.slice(0, 5)}`;
            if (seen.has(day)) return null;
            seen.add(day);
            return day;
        }).filter(Boolean).join(', ') || 'Por definir';
    }

    function populateClassSelects() {
        const previous = $('#scheduleClassFilter').value;
        const lessonPrevious = $('#lessonClass').value;
        const schedule = $('#scheduleClassFilter');
        const lesson = $('#lessonClass');
        schedule.replaceChildren(new Option('Todas as turmas', ''));
        lesson.replaceChildren();
        state.data.turmas.forEach((turma) => {
            schedule.add(new Option(`${turma.codigo} · ${turma.disciplina}`, String(turma.id)));
            lesson.add(new Option(`${turma.codigo} · ${turma.disciplina}`, String(turma.id)));
        });
        if (state.data.turmas.some((turma) => String(turma.id) === previous)) schedule.value = previous;
        if (state.data.turmas.some((turma) => String(turma.id) === lessonPrevious)) lesson.value = lessonPrevious;

        const subject = $('#scheduleSubjectFilter');
        const previousSubject = subject.value;
        subject.replaceChildren(new Option('Todas as disciplinas', ''));
        [...new Set(state.data.turmas.map((turma) => turma.disciplina))].forEach((value) => subject.add(new Option(value, value)));
        subject.value = previousSubject;
        updateLessonRoom();
    }

    function renderSchedule() {
        if (!state.data) return;
        const start = startOfWeek(state.weekDate);
        const end = new Date(start);
        end.setDate(start.getDate() + 6);
        const startLabel = `${String(start.getDate()).padStart(2, '0')} ${monthNames[start.getMonth()]}`;
        const endLabel = `${String(end.getDate()).padStart(2, '0')} ${monthNames[end.getMonth()]} ${end.getFullYear()}`;
        $('#weekLabel').textContent = state.mode === 'month'
            ? `${monthNames[state.weekDate.getMonth()]} ${state.weekDate.getFullYear()}`
            : `${startLabel} — ${endLabel}`;
        $('#monthLabel').textContent = `${monthNames[state.weekDate.getMonth()]} ${state.weekDate.getFullYear()}`;
        if (state.mode === 'month') {
            const monthKey = `${state.weekDate.getFullYear()}-${String(state.weekDate.getMonth() + 1).padStart(2, '0')}`;
            if (state.monthKey !== monthKey && state.monthLoadingKey !== monthKey) {
                state.monthLoadingKey = monthKey;
                request(`${apiUrl}?acao=mes&mes=${encodeURIComponent(monthKey)}`).then((result) => {
                    if (`${state.weekDate.getFullYear()}-${String(state.weekDate.getMonth() + 1).padStart(2, '0')}` === monthKey) {
                        state.monthAulas = result.aulas;
                        state.monthKey = monthKey;
                        renderSchedule();
                    }
                }).catch((error) => showNotice(error.message)).finally(() => {
                    if (state.monthLoadingKey === monthKey) state.monthLoadingKey = '';
                });
            }
            const classId = $('#scheduleClassFilter').value;
            const subject = $('#scheduleSubjectFilter').value;
            const lessons = state.monthAulas.filter((lesson) =>
                (!classId || String(lesson.turma_id) === classId)
                && (!subject || lesson.disciplina === subject));
            renderWeekGrid(start, lessons);
        } else {
            renderWeekGrid(start, getAulas());
        }
        renderMiniCalendar();
    }

    function renderWeekGrid(start, lessons) {
        const grid = $('#weekGrid');
        grid.replaceChildren();
        grid.classList.toggle('month-view', state.mode === 'month');
        if (state.mode === 'month') {
            renderMonthGrid(grid, start, lessons);
            return;
        }
        const spacer = document.createElement('div');
        spacer.className = 'week-head';
        grid.append(spacer);
        const weekDays = Array.from({ length: 7 }, (_, index) => {
            const date = new Date(start);
            date.setDate(start.getDate() + index);
            return date;
        });
        weekDays.forEach((date) => {
            const head = document.createElement('div');
            head.className = `week-head ${localDate(date) === localDate(today) ? 'is-today' : ''}`;
            head.textContent = `${dayNames[date.getDay()]} · ${String(date.getDate()).padStart(2, '0')}`;
            grid.append(head);
        });
        const scheduledHours = [...new Set(lessons.map((lesson) => lesson.hora_inicio.slice(0, 5)))].sort();
        const bands = scheduledHours.length ? scheduledHours : ['08:00', '10:15', '12:00', '14:00', '16:00'];
        bands.forEach((band, index) => {
            const label = document.createElement('div');
            label.className = 'hour-head';
            label.textContent = band;
            grid.append(label);
            weekDays.forEach((date) => {
                const cell = document.createElement('div');
                cell.className = 'week-cell';
                const dateString = localDate(date);
                lessons.filter((lesson) => lesson.data_aula === dateString
                    && lesson.hora_inicio.slice(0, 5) === band)
                    .forEach((lesson) => cell.append(makeLessonBlock(lesson)));
                if (!cell.childNodes.length && index === 0) cell.append(document.createTextNode(' '));
                grid.append(cell);
            });
        });
    }

    function renderMonthGrid(grid, weekStart, lessons) {
        const year = state.weekDate.getFullYear();
        const month = state.weekDate.getMonth();
        const first = new Date(year, month, 1);
        const firstCell = new Date(first);
        firstCell.setDate(first.getDate() - ((first.getDay() + 6) % 7));
        shortDays.slice(1).concat(shortDays[0]).forEach((day) => {
            const head = document.createElement('div');
            head.className = 'week-head';
            head.textContent = day;
            grid.append(head);
        });
        for (let index = 0; index < 42; index++) {
            const date = new Date(firstCell);
            date.setDate(firstCell.getDate() + index);
            const cell = document.createElement('div');
            cell.className = 'week-cell';
            const label = document.createElement('span');
            label.style.cssText = 'font-size:9px;color:#778292';
            label.textContent = String(date.getDate());
            cell.append(label);
            lessons.filter((lesson) => lesson.data_aula === localDate(date)).forEach((lesson) => cell.append(makeLessonBlock(lesson)));
            if (date.getMonth() !== month) cell.style.background = '#fafbfd';
            grid.append(cell);
        }
    }

    function makeLessonBlock(lesson) {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = `lesson-block${lesson.estado === 'Concluída' ? ' complete' : ''}`;
        const title = document.createElement('strong');
        title.textContent = lesson.disciplina;
        const detail = document.createElement('span');
        detail.textContent = `${lesson.hora_inicio.slice(0, 5)} · ${lesson.codigo} · ${lesson.sala || 'Sala por definir'}`;
        const teacher = document.createElement('span');
        teacher.textContent = `${lesson.formandos} formandos · ${lesson.estado}`;
        button.append(title, detail, teacher);
        button.addEventListener('click', () => showLessonDetails(lesson));
        return button;
    }

    function renderMiniCalendar() {
        const calendar = $('#miniCalendar');
        calendar.replaceChildren();
        const mondayFirst = ['S', 'T', 'Q', 'Q', 'S', 'S', 'D'];
        mondayFirst.forEach((day) => {
            const header = document.createElement('span');
            header.className = 'mini-day heading';
            header.textContent = day;
            calendar.append(header);
        });
        const year = state.weekDate.getFullYear();
        const month = state.weekDate.getMonth();
        const first = new Date(year, month, 1);
        const start = new Date(first);
        start.setDate(first.getDate() - ((first.getDay() + 6) % 7));
        const calendarLessons = state.mode === 'month' && state.monthAulas.length ? state.monthAulas : state.data.aulas;
        const lessonDates = new Set(calendarLessons.map((lesson) => lesson.data_aula));
        for (let index = 0; index < 42; index++) {
            const day = new Date(start);
            day.setDate(start.getDate() + index);
            const button = makeButton(String(day.getDate()), `mini-day${day.getMonth() === month ? '' : ' outside-month'}`);
            if (localDate(day) === localDate(today)) button.classList.add('selected');
            if (lessonDates.has(localDate(day))) button.classList.add('has-lesson');
            button.setAttribute('aria-label', `${dayNames[day.getDay()]}, ${day.getDate()} ${monthNames[day.getMonth()]}`);
            button.addEventListener('click', () => {
                state.weekDate = new Date(day);
                refresh().then(() => setView('meus-horarios')).catch((error) => showNotice(error.message));
            });
            calendar.append(button);
        }
    }

    function showLessonDetails(lesson) {
        state.selectedLesson = lesson;
        const box = $('#selectedLesson');
        box.replaceChildren();
        const title = document.createElement('h2');
        title.className = 'lesson-detail-title';
        title.textContent = lesson.disciplina;
        const description = document.createElement('p');
        description.className = 'lesson-detail-meta';
        description.textContent = `${dayNames[new Date(`${lesson.data_aula}T12:00:00`).getDay()]}, ${formatShortDate(lesson.data_aula)} · ${lesson.hora_inicio.slice(0, 5)}–${lesson.hora_fim.slice(0, 5)} · ${lesson.sala || 'Sala por definir'}\n${lesson.codigo} · ${lesson.formandos} formandos`;
        const actions = document.createElement('div');
        actions.className = 'lesson-detail-actions';
        const call = makeButton('Iniciar chamada', 'button button-primary');
        call.addEventListener('click', () => openAttendance(lesson.id));
        const add = makeButton('Registar formando', 'button button-outline');
        add.addEventListener('click', () => openStudentForm(lesson.turma_id));
        actions.append(call, add);
        box.append(title, description, actions);
    }

    async function openAttendance(lessonId) {
        try {
            const result = await request(`${apiUrl}?acao=presencas&aula=${encodeURIComponent(lessonId)}`);
            $('#attendanceLessonInfo').textContent = `${result.aula.codigo} · ${result.aula.disciplina} · ${formatShortDate(result.aula.data_aula)} · ${result.aula.hora_inicio.slice(0, 5)}–${result.aula.hora_fim.slice(0, 5)}`;
            $('#attendanceCount').textContent = `${result.formandos.length} formandos`;
            const list = $('#attendanceStudents');
            list.replaceChildren();
            if (!result.formandos.length) list.append(makeEmpty('Esta turma ainda não tem formandos. Registe um formando para iniciar a chamada.'));
            result.formandos.forEach((student) => {
                const row = document.createElement('div');
                row.className = 'student-row';
                const name = document.createElement('div');
                const title = document.createElement('span');
                title.className = 'student-name';
                title.textContent = student.nome;
                name.append(title);
                if (student.email) {
                    const email = document.createElement('small');
                    email.className = 'student-email';
                    email.textContent = student.email;
                    name.append(email);
                }
                const select = document.createElement('select');
                select.className = 'student-status';
                select.dataset.studentId = student.id;
                select.add(new Option('Por marcar', ''));
                ['Presente', 'Falta', 'Atraso'].forEach((status) => select.add(new Option(status, status)));
                select.value = student.estado || '';
                row.append(name, select);
                list.append(row);
            });
            $('#attendanceForm').dataset.lessonId = result.aula.id;
            $('#markAll').value = '';
            $('#attendanceDialog').showModal();
        } catch (error) {
            showNotice(error.message);
        }
    }

    function addTimeRow() {
        const row = document.createElement('div');
        row.className = 'time-row';
        const day = document.createElement('select');
        day.setAttribute('aria-label', 'Dia da semana');
        ['Segunda-feira', 'Terça-feira', 'Quarta-feira', 'Quinta-feira', 'Sexta-feira', 'Sábado', 'Domingo'].forEach((value, index) => day.add(new Option(value, String(index + 1))));
        const start = document.createElement('input');
        start.type = 'time';
        start.value = '08:00';
        start.setAttribute('aria-label', 'Hora de início');
        const end = document.createElement('input');
        end.type = 'time';
        end.value = '10:00';
        end.setAttribute('aria-label', 'Hora de fim');
        const remove = makeButton('×', 'remove-time');
        remove.setAttribute('aria-label', 'Remover horário');
        remove.addEventListener('click', () => {
            if ($$('.time-row').length > 1) row.remove();
            else showNotice('A turma tem de ter pelo menos um horário.');
        });
        row.append(day, start, end, remove);
        row.dataset.day = 'true';
        $('#classTimeRows').append(row);
    }

    function openStudentForm(turmaId) {
        const turma = state.data.turmas.find((item) => Number(item.id) === Number(turmaId));
        if (!turma) return;
        const form = document.createElement('form');
        const heading = document.createElement('div');
        heading.className = 'dialog-heading';
        const title = document.createElement('h2');
        title.textContent = `Adicionar formando · ${turma.codigo}`;
        const close = makeButton('×', 'icon-button close-dialog');
        close.setAttribute('aria-label', 'Fechar');
        close.addEventListener('click', () => studentDialog.close());
        heading.append(title, close);
        const name = document.createElement('label');
        name.textContent = 'Nome completo';
        const nameInput = document.createElement('input');
        nameInput.name = 'nome';
        nameInput.maxLength = 150;
        nameInput.required = true;
        nameInput.autocomplete = 'name';
        name.append(nameInput);
        const email = document.createElement('label');
        email.textContent = 'Email (opcional)';
        const emailInput = document.createElement('input');
        emailInput.name = 'email';
        emailInput.type = 'email';
        emailInput.maxLength = 254;
        emailInput.autocomplete = 'email';
        email.append(emailInput);
        const actions = document.createElement('div');
        actions.className = 'dialog-actions';
        const cancel = makeButton('Cancelar', 'button button-outline');
        cancel.addEventListener('click', () => studentDialog.close());
        const submit = document.createElement('button');
        submit.className = 'button button-primary';
        submit.textContent = 'Guardar formando';
        actions.append(cancel, submit);
        form.append(heading, name, email, actions);
        const studentDialog = document.createElement('dialog');
        studentDialog.className = 'app-dialog';
        studentDialog.append(form);
        document.body.append(studentDialog);
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            submit.disabled = true;
            try {
                await request(apiUrl, {
                    method: 'POST',
                    body: JSON.stringify({ acao: 'adicionar_formando', turma_id: Number(turma.id), nome: nameInput.value.trim(), email: emailInput.value.trim() }),
                });
                studentDialog.close();
                studentDialog.remove();
                state.monthKey = '';
                await refresh();
                showNotice('Formando adicionado com sucesso.', true);
            } catch (error) {
                showNotice(error.message);
            } finally {
                submit.disabled = false;
            }
        });
        studentDialog.addEventListener('click', (event) => {
            if (event.target === studentDialog) studentDialog.close();
        });
        studentDialog.addEventListener('close', () => studentDialog.remove());
        studentDialog.showModal();
        nameInput.focus();
    }

    async function refresh() {
        const selectedWeek = localDate(startOfWeek(state.weekDate));
        const currentWeek = localDate(startOfWeek(today));
        const selectedRequest = request(`${apiUrl}?semana=${encodeURIComponent(localDate(state.weekDate))}`);
        const dashboardRequest = selectedWeek === currentWeek
            ? selectedRequest
            : request(`${apiUrl}?semana=${encodeURIComponent(localDate(today))}`);
        const [result, dashboard] = await Promise.all([selectedRequest, dashboardRequest]);
        state.data = result;
        state.overviewAulas = dashboard.aulas;
        $('#loadingState').hidden = true;
        $('#appContent').hidden = false;
        updateSummary();
    }

    function updateLessonRoom() {
        const turma = state.data?.turmas.find((item) => String(item.id) === $('#lessonClass').value);
        $('#lessonRoom').value = turma?.sala || '';
    }

    function openCallForToday() {
        if (!state.data) return showNotice('Os dados das aulas ainda estão a carregar.');
        const date = localDate(today);
        const lesson = state.data.aulas.filter((item) => item.data_aula === date)
            .sort((a, b) => a.hora_inicio.localeCompare(b.hora_inicio))[0];
        if (lesson) return openAttendance(lesson.id);
        setView('meus-horarios');
        showNotice('Não há aulas agendadas para hoje. Pode criar uma aula através de «Nova aula».', true);
    }

    async function downloadReport() {
        try {
            const result = await request(`${apiUrl}?acao=relatorio`);
            const columns = [
                ['codigo', 'Código'],
                ['curso', 'Curso'],
                ['disciplina', 'Disciplina'],
                ['sala', 'Sala'],
                ['formandos', 'Formandos'],
                ['aulas', 'Aulas'],
                ['registos', 'Presenças registadas'],
                ['presentes', 'Presenças e atrasos'],
            ];
            const csvCell = (value) => {
                let text = String(value ?? '');
                if (/^[\s]*[=+\-@]/.test(text)) text = `'${text}`;
                return `"${text.replace(/"/g, '""')}"`;
            };
            const rows = [
                columns.map((column) => csvCell(column[1])).join(';'),
                ...result.turmas.map((turma) => columns.map(([key]) => csvCell(turma[key])).join(';')),
            ];
            const file = new Blob([`\uFEFF${rows.join('\r\n')}`], { type: 'text/csv;charset=utf-8' });
            const url = URL.createObjectURL(file);
            const link = document.createElement('a');
            link.href = url;
            link.download = `relatorio-assiduidade-${localDate(new Date())}.csv`;
            document.body.append(link);
            link.click();
            link.remove();
            window.setTimeout(() => URL.revokeObjectURL(url), 1000);
            showNotice('Relatório de assiduidade descarregado com sucesso.', true);
        } catch (error) {
            showNotice(error.message);
        }
    }

    function bindEvents() {
        $$('.nav-link[data-view]').forEach((link) => link.addEventListener('click', (event) => {
            event.preventDefault();
            setView(link.dataset.view);
            $('#sidebar').classList.remove('open');
        }));
        $$('[data-action="call"]').forEach((button) => button.addEventListener('click', openCallForToday));
        $('#notificationButton').addEventListener('click', openNotifications);
        $$('[data-action]').filter((button) => button.dataset.action !== 'call').forEach((button) => {
            button.addEventListener('click', () => {
                const action = button.dataset.action;
                if (action === 'history') {
                    setView('visao-geral');
                    $('#recentCalls').scrollIntoView({ behavior: 'smooth', block: 'center' });
                    return showNotice('Consulte as chamadas recentes e abra uma aula para ver ou atualizar a assiduidade.', true);
                }
                if (action === 'reports') return downloadReport();
                if (action === 'profile') return showNotice('Sessão iniciada como Paulo Mendes · Professor/Formador.', true);
            });
        });
        $('#menuToggle').addEventListener('click', () => $('#sidebar').classList.toggle('open'));
        document.addEventListener('click', (event) => {
            if (window.innerWidth <= 640 && !$('#sidebar').contains(event.target) && !$('#menuToggle').contains(event.target)) {
                $('#sidebar').classList.remove('open');
            }
        });
        window.addEventListener('resize', () => {
            if (window.innerWidth > 640) $('#sidebar').classList.remove('open');
        });
        $('#newClassButton').addEventListener('click', () => {
            $('#classForm').reset();
            $('#classTimeRows').replaceChildren();
            addTimeRow();
            $('#classDialog').showModal();
        });
        $('#addClassTime').addEventListener('click', addTimeRow);
        $('#classForm').addEventListener('submit', async (event) => {
            event.preventDefault();
            const form = event.currentTarget;
            const submit = $('button[type="submit"]', form);
            submit.disabled = true;
            const horarios = $$('.time-row').map((row) => {
                const fields = $$('select, input', row);
                return { dia: Number(fields[0].value), inicio: fields[1].value, fim: fields[2].value };
            });
            try {
                await request(apiUrl, {
                    method: 'POST',
                    body: JSON.stringify({
                        acao: 'criar_turma',
                        codigo: form.elements.codigo.value.trim(),
                        curso: form.elements.curso.value.trim(),
                        disciplina: form.elements.disciplina.value.trim(),
                        sala: form.elements.sala.value.trim(),
                        horarios,
                        formandos: form.elements.formandos.value.split(/\r?\n/).map((value) => value.trim()).filter(Boolean),
                    }),
                });
                $('#classDialog').close();
                state.monthKey = '';
                await refresh();
                showNotice('Turma criada com sucesso.', true);
            } catch (error) {
                showNotice(error.message);
            } finally {
                submit.disabled = false;
            }
        });
        $('#newLessonButton').addEventListener('click', () => {
            if (!state.data.turmas.length) return showNotice('Crie uma turma antes de adicionar aulas.');
            $('#lessonForm').reset();
            $('#lessonForm').elements.data.value = localDate(state.weekDate);
            updateLessonRoom();
            $('#lessonDialog').showModal();
        });
        $('#lessonClass').addEventListener('change', updateLessonRoom);
        $('#lessonForm').addEventListener('submit', async (event) => {
            event.preventDefault();
            const form = event.currentTarget;
            const submit = $('button[type="submit"]', form);
            submit.disabled = true;
            try {
                await request(apiUrl, {
                    method: 'POST',
                    body: JSON.stringify({
                        acao: 'criar_aula',
                        turma_id: Number(form.elements.turma_id.value),
                        data: form.elements.data.value,
                        inicio: form.elements.inicio.value,
                        fim: form.elements.fim.value,
                    }),
                });
                $('#lessonDialog').close();
                state.monthKey = '';
                state.weekDate = new Date(`${form.elements.data.value}T12:00:00`);
                await refresh();
                setView('meus-horarios');
                showNotice('Aula adicionada ao horário com sucesso.', true);
            } catch (error) {
                showNotice(error.message);
            } finally {
                submit.disabled = false;
            }
        });
        $('#attendanceForm').addEventListener('submit', async (event) => {
            event.preventDefault();
            const selects = $$('.student-status');
            if (!selects.length) return showNotice('Adicione pelo menos um formando a esta turma antes de guardar a chamada.');
            if (selects.some((select) => !select.value)) {
                return showNotice('Indique a presença, falta ou atraso de cada formando antes de guardar a chamada.');
            }
            const submit = $('button[type="submit"]', event.currentTarget);
            submit.disabled = true;
            try {
                await request(apiUrl, {
                    method: 'POST',
                    body: JSON.stringify({
                        acao: 'guardar_presencas',
                        aula_id: Number(event.currentTarget.dataset.lessonId),
                        presencas: selects.map((select) => ({ formando_id: Number(select.dataset.studentId), estado: select.value })),
                    }),
                });
                $('#attendanceDialog').close();
                state.monthKey = '';
                await refresh();
                showNotice('Chamada guardada com sucesso.', true);
            } catch (error) {
                showNotice(error.message);
            } finally {
                submit.disabled = false;
            }
        });
        $('#markAll').addEventListener('change', (event) => {
            if (event.target.value) {
                $$('.student-status').forEach((select) => { select.value = event.target.value; });
            }
        });
        $('#classSearch').addEventListener('input', (event) => { state.classSearch = event.target.value; renderClasses(); });
        $('#globalSearch').addEventListener('input', (event) => {
            state.classSearch = event.target.value;
            if (event.target.value) setView('minhas-turmas');
            $('#classSearch').value = event.target.value;
            renderClasses();
        });
        $('#classAddStudent').addEventListener('click', () => {
            const classId = Number($('#classAddStudent').dataset.classId);
            $('#classDetailsDialog').close();
            openStudentForm(classId);
        });
        $('#courseFilter').addEventListener('change', (event) => { state.course = event.target.value; renderClasses(); });
        $('#statusFilter').addEventListener('change', (event) => { state.status = event.target.value; renderClasses(); });
        $('#filterButton').addEventListener('click', renderClasses);
        $('#clearFilters').addEventListener('click', () => {
            state.classSearch = '';
            state.course = '';
            state.status = '';
            $('#classSearch').value = '';
            $('#globalSearch').value = '';
            $('#courseFilter').value = '';
            $('#statusFilter').value = '';
            renderClasses();
        });
        $('#scheduleClassFilter').addEventListener('change', renderSchedule);
        $('#scheduleSubjectFilter').addEventListener('change', renderSchedule);
        $('#weekMode').addEventListener('click', () => setMode('week'));
        $('#monthMode').addEventListener('click', () => setMode('month'));
        $('#previousWeek').addEventListener('click', () => changeWeek(-7));
        $('#nextWeek').addEventListener('click', () => changeWeek(7));
        $('#todayButton').addEventListener('click', () => {
            state.weekDate = new Date(today.getFullYear(), today.getMonth(), today.getDate());
            refresh().then(() => {
                if (state.mode === 'month') {
                    const monthKey = `${state.weekDate.getFullYear()}-${String(state.weekDate.getMonth() + 1).padStart(2, '0')}`;
                    if (state.monthKey !== monthKey) {
                        state.monthKey = '';
                        state.monthAulas = [];
                    }
                }
                setView('meus-horarios');
            }).catch((error) => showNotice(error.message));
        });
        $('#previousMonth').addEventListener('click', () => changeMonth(-1));
        $('#nextMonth').addEventListener('click', () => changeMonth(1));
        $$('.close-dialog').forEach((button) => button.addEventListener('click', () => button.closest('dialog').close()));
        ['classDialog', 'lessonDialog', 'attendanceDialog', 'classDetailsDialog', 'notificationDialog'].forEach((id) => {
            $(`#${id}`).addEventListener('click', (event) => {
                if (event.target === event.currentTarget) event.currentTarget.close();
            });
        });
    }

    function changeWeek(amount) {
        state.weekDate.setDate(state.weekDate.getDate() + amount);
        refresh().then(() => setView('meus-horarios')).catch((error) => showNotice(error.message));
    }

    function changeMonth(amount) {
        state.weekDate = new Date(state.weekDate.getFullYear(), state.weekDate.getMonth() + amount, 1);
        refresh().then(() => setView('meus-horarios')).catch((error) => showNotice(error.message));
    }

    function setMode(mode) {
        state.mode = mode;
        $('#weekMode').classList.toggle('active', mode === 'week');
        $('#monthMode').classList.toggle('active', mode === 'month');
        $('#weekMode').setAttribute('aria-pressed', String(mode === 'week'));
        $('#monthMode').setAttribute('aria-pressed', String(mode === 'month'));
        renderSchedule();
    }

    bindEvents();
    setView(document.body.dataset.view, false);
    window.addEventListener('popstate', updateViewFromUrl);
    refresh().catch((error) => {
        $('#loadingState').textContent = error.message;
        showNotice(error.message);
    });
})();
