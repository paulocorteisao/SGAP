<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Histórico</title>
    <link rel="stylesheet" href="historico.css">
</head>

<body>
    <div class="dashboard">
        <?php
        require __DIR__ . "/../components/formando/side_bar_adm.php"
        ?>

        <div class="workspace">
            <?php
            require __DIR__ . "/../components/formando/header.php"
            ?>

            <main class="main">
                <div class="breadcrumb">
                    Início / Formando / Histórico de presenças, faltas e atrasos
                </div>

                <!-- CABEÇALHO -->

                <section class="page-heading">
                    <div>
                        <h1>Histórico de presenças, faltas e atrasos</h1>
                        <p>Acompanhe a sua frequência, faltas e atrasos.</p>
                    </div>

                    <button class="btn-attendance">
                        Ver minha assinuidade
                    </button>
                </section>

                <!-- INDICADORES -->

                <section class="attendance-stats">
                    <div class="attendance-card">
                        <span>Presenças</span>
                        <h2>46</h2>
                        <small>Últimos 2 meses</small>
                    </div>

                    <div class="attendance-card">
                        <span>Faltas</span>
                        <h2>4</h2>
                        <small>Período selecionado</small>
                    </div>

                    <div class="attendance-card">
                        <span>Atrasos</span>
                        <h2>2</h2>
                        <small>Período selecionado</small>
                    </div>

                    <div class="attendance-card">
                        <span>Assiduidade</span>
                        <h2>92%</h2>
                        <small>Período selecionado</small>
                    </div>
                </section>
                <!-- REGISTOS -->

                <section class="registos-container">
                    <h2>Os meus registos</h2>

                    <!-- FILTROS -->

                    <div class="registo-filter">
                        <div class="filter-group">
                            <label>Pesquisa</label>
                            <input type="search" placeholder="pesquisar...">
                        </div>

                        <div class="filter-group">
                            <label>Período</label>
                            <select>
                                <option>Todos</option>
                                <option>Estes mês</option>
                                <option>Mês anterior</option>
                            </select>
                        </div>

                        <div class="filter-group">
                            <label>Disciplina</label>
                            <select>
                                <option>Todas</option>
                                <option>Programação web</option>
                                <option>Base de dados</option>
                                <option>Redes de computadores</option>
                            </select>
                        </div>

                        <div class="filter-group">
                            <label>Estado</label>
                            <select>
                                <option>Todos</option>
                                <option>Presente</option>
                                <option>Atraso</option>
                                <option>Ausente</option>
                            </select>
                        </div>
                        <button class="btn-filter">Filtrar</button>
                        <button class="btn-clear">Limpar</button>
                    </div>

                    <!-- TABELA -->

                    <div class="table-container">
                        <table class="attendance-table">
                            <thead>
                                <tr>
                                    <th>Disciplina</th>
                                    <th>Professor</th>
                                    <th>Data</th>
                                    <th>Hora</th>
                                    <th>Estado</th>
                                    <th>Observações</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <td>Programação web</td>
                                    <td>Paulo Mendes</td>
                                    <td>04 Dez 2026</td>
                                    <td>08:00</td>
                                    <td>
                                        <span class="status present">Presente</span>
                                    </td>
                                    <td>Validado pelo QR Code</td>
                                </tr>

                                <tr>
                                    <td>Base de Dados</td>
                                    <td>Santa M. Alves</td>
                                    <td>03 Dez 2026</td>
                                    <td>12:00</td>
                                    <td>
                                        <span class="status present">Presente</span>
                                    </td>
                                    <td>Validado pelo QR Code</td>
                                </tr>

                                <tr>
                                    <td>Redes de Computadores</td>
                                    <td>João Manuel</td>
                                    <td>02 Dez 2026</td>
                                    <td>14:15</td>
                                    <td>
                                        <span class="status late">Atrasado</span>
                                    </td>
                                    <td>Entrada registada</td>
                                </tr>

                                <tr>
                                    <td>Matemática Aplicada</td>
                                    <td>Ana Miguel</td>
                                    <td>01 Dez 2026</td>
                                    <td>10:00</td>
                                    <td>
                                        <span class="status absent">Ausente</span>
                                    </td>
                                    <td>Sem justificação</td>
                                </tr>

                                <tr>
                                    <td>Programação Web</td>
                                    <td>Paulo Mendes</td>
                                    <td>30 Nov 2026</td>
                                    <td>08:00</td>
                                    <td>
                                        <span class="status present">Presente</span>
                                    </td>
                                    <td>Validado pelo QR Code</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <!-- PAGINAÇÃO -->

                    <div class="paginacao">
                        <span>1-5 de 24 registos</span>
                        <div>
                            <button>Anterior</button>
                            <button class="current-page">1</button>
                            <button>2</button>
                            <button>3</button>
                            <button>Seguinte</button>
                        </div>
                    </div>
                </section>
            </main>
</body>

</html>