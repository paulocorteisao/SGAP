<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatorio</title>
    <link rel="stylesheet" href="../style/rela.css">
</head>

<body>

    <div class="dashboard">
        <?php require __DIR__ . "/../components/adm/side_bar_adm.php"; ?>


        <div class="workspace">
            <?php require __DIR__ . "/../components/adm/header.php"; ?>


            <main class="main">
                <div class="breadcrumb">
                    Início/ Administrador /Relatórios e estatísticas
                </div>

                <div class="page-heading">
                    <div>
                        <h1>
                            Relatórios e Estatíticas
                        </h1>
                        <p>
                            Oragnize a instituição com informação sempre à mão.
                        </p>
                    </div>

                    <button class="btn-pdf">Exportar PDF</button>
                    <button class="btn-excel">Exportar Exel</button>
                </div>
                </section>

                <section class="filtro-container">
                    <h3>Período de análise</h3>
                    <div class="filtro-form">
                        <div class="filtro-group">
                            <label>Data inicial</label>
                            <input type="date" id="dataInicial">
                        </div>

                        <div class="filtro-group">
                            <label>Data Final</label>
                            <input type="date" id="dataFinal">
                        </div>

                        <div class="filtro-group">
                            <label>Curso</label>
                            <select id="curso">
                                <option value="todos">Todos</option>
                                <option value="ti">Técnico de Informática</option>
                                <option value="ge">Gestão Empresarial</option>
                                <option value="ei">Eletricidade Indutrial</option>
                            </select>
                        </div>
                        <button class="btn-filtro" id="aplicarFiltros">
                            Aplicar filtros
                        </button>
                    </div>
                </section>

                <section class="reports-grid">
                    <div class="report-card">
                        <h3>Assinuidade</h3>
                        <p>Resumo consolidado da instituição.</p>
                        <button>Consultar relatório</button>
                    </div>

                    <div class="report-card">
                        <h3>Matrículas</h3>
                        <p>Resumo consolidado da instituição.</p>
                        <button>Consultar relatório</button>
                    </div>

                    <div class="report-card">
                        <h3>Cursos</h3>
                        <p>Resumo consolidado da instituição.</p>
                        <button>Consultar relatório</button>
                    </div>

                    <div class="report-card">
                        <h3>Professores</h3>
                        <p>Resumo consolidado da instituição.</p>
                        <button>Consultar relatório</button>
                    </div>
                    <div class="report-card">
                        <h3>Formandos</h3>
                        <p>Resumo consolidado da instituição.</p>
                        <button>Consultar relatório</button>
                    </div>

                    <div class="report-card">
                        <h3>Faltas e atrasos</h3>
                        <p>Resumo consolidado da instituição.</p>
                        <button>Consultar relatório</button>
                    </div>
                </section>

                <section class="estatistica-grid">
                    <div class="stat-card">
                        <span>Taxa de assinuidade</span>
                        <h2>92,4%</h2>
                        <small class="positive">2,1 pontos percentuais</small>
                    </div>
                    <div class="stat-card">
                        <span>Novas matrículas</span>
                        <h2>64</h2>
                        <small class="positive">12 cursos</small>
                    </div>

                    <div class="stat-card">
                        <span>Formandos activos</span>
                        <h2>1 248</h2>
                        <small class="positive">12 cursos</small>
                    </div>
                </section>

                <section class="charts-grid">
                    <div class="chart-grid">
                        <h3>Evolução da assinuidade</h3>
                        <div class="chart-container">
                            <canvas id="attendanceChart"></canvas>
                        </div>
                    </div>

                    <div class="chart-card">
                        <h3>Assinuidade por curso</h3>
                        <div class="curso chart" id="cursoChart">
                            <div class="curso-item">
                                <div class="curso-info">
                                    <span>Técnico de Informática</span>
                                    <strong>94%</strong>
                                </div>

                                <div class="progresso">
                                    <div class="progresso-fill" data-value="94"></div>
                                </div>
                            </div>

                            <div class="curso-item">
                                <div class="curso-info">
                                    <span>Gestão Empresarial</span>
                                    <strong>91%</strong>
                                </div>

                                <div class="progresso">
                                    <div class="progresso-fill" data-value="91"></div>
                                </div>
                            </div>

                            <div class="curso-item">
                                <div class="curso-info">
                                    <span>Electricidade Industrial</span>
                                    <strong>90%</strong>
                                </div>

                                <div class="progresso">
                                    <div class="progresso-fill" data-value="90"></div>
                                </div>
                            </div>

                            <div class="curso-item">
                                <div class="curso-info">
                                    <span>Outros cursos</span>
                                    <strong>93%</strong>
                                </div>
                                <div class="progresso">
                                    <div class="progresso-fill" data-value="93"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </main>
</body>
<script src="relatorio.js"></script>

</html>