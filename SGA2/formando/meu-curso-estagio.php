<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f7fb">
    <title>Meu curso/estágio | Academia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="meu-curso-estagio.css" rel="stylesheet">
</head>

<body>
    <div class="student-app">
        <?php
        require __DIR__ . "/../components/formando/side_bar_adm.php"
        ?>

        <main class="student-main">
            <?php
            require __DIR__ . "/../components/formando/header.php"
            ?>

            <div class="student-content">
                <div class="breadcrumbs" aria-label="Navegação estrutural">
                    <span>Início</span><i class="bi bi-chevron-right"></i>
                    <span>Formandos</span><i class="bi bi-chevron-right"></i>
                    <span>Meu curso/estágio</span>
                </div>

                <div class="page-heading">
                    <div>
                        <h1>Meu curso/estágio</h1>
                        <p>Acompanhe a sua formação, aula a aula.</p>
                    </div>
                    <a class="btn btn-primary schedule-button" href="#">
                        <i class="bi bi-calendar-week"></i> Ver horário
                    </a>
                </div>

                <section class="course-card card" aria-labelledby="course-title">
                    <h2 id="course-title">Técnico de Informática</h2>
                    <p class="course-category">Tecnologia Informática · Formação profissional · Presencial</p>
                    <p class="course-description">
                        Desenvolva competências em programação, redes, bases de dados e gestão de sistemas,
                        com uma formação prática orientada para o mercado de trabalho.
                    </p>
                    <div class="course-details">
                        <div><span>Início</span><strong>12 Set 2024</strong></div>
                        <div><span>Conclusão</span><strong>30 Jul 2027</strong></div>
                        <div><span>Carga horária</span><strong>960 horas</strong></div>
                        <div><span>Turma</span><strong>T1-26A</strong></div>
                        <div><span>Professor</span><strong>Paulo Mendes</strong></div>
                    </div>
                </section>

                <div class="row g-3 lower-cards">
                    <div class="col-lg-6">
                        <section class="progress-card card h-100" aria-labelledby="progress-title">
                            <h2 id="progress-title">Progresso académico</h2>
                            <div class="progress-number">38%</div>
                            <p class="progress-summary">365 de 960 horas de formação concluídas.</p>
                            <div class="progress-label-row">
                                <span>Percurso concluído</span><strong>38%</strong>
                            </div>
                            <div class="progress" role="progressbar" aria-label="Percurso concluído" aria-valuenow="38" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar" style="width: 38%"></div>
                            </div>
                            <p class="next-milestone">Próximo marco: concluir 40% da formação até 30 de Dezembro.</p>
                            <a class="btn btn-outline-secondary attendance-button" href="#">
                                Consultar minha assiduidade
                            </a>
                        </section>
                    </div>

                    <div class="col-lg-6">
                        <section class="subjects-card card h-100" aria-labelledby="subjects-title">
                            <h2 id="subjects-title">Disciplinas do curso</h2>
                            <ul class="subjects-list">
                                <li><strong>Programação Web <span>· 120 h</span></strong><small>Paulo Mendes</small></li>
                                <li><strong>Base de Dados <span>· 90 h</span></strong><small>Sofia Almeida</small></li>
                                <li><strong>Redes de Computadores <span>· 90 h</span></strong><small>João Ferreira</small></li>
                                <li><strong>Matemática Aplicada <span>· 60 h</span></strong><small>Luís Miguel</small></li>
                                <li><strong>Inglês Técnico <span>· 40 h</span></strong><small>Helena Cruz</small></li>
                            </ul>
                        </section>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>

</html>