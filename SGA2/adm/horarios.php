<!DOCTYPE html>
<html lang="pt">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestão de horários | SGAP</title>
  <link rel="stylesheet" href="../style/gestao.css">
</head>

<body>
  <div class="dashboard">
    <?php require __DIR__ . "/../components/adm/side_bar_adm.php"; ?>
    <div class="workspace">
      <?php require __DIR__ . "/../components/adm/header.php"; ?>
      <main class="main">
        <div class="breadcrumb">Início / Administrador / Gestão de horários</div>
        <div class="page-heading">
          <div>
            <h1>Gestão de horários</h1>
            <p>Organize a instituição com informação sempre à mão.</p>
          </div>

        </div>

        <div class="page-heading">
          <div></div><button class="btn-primary">Adicionar Horário</button>
        </div>
        <section class="calendar-toolbar">
          <div class="calendar-top">
            <h2>‹ &nbsp; 07 — 13 Dezembro 2026</h2>
            <div class="calendar-controls"><button>Hoje</button><button>›</button><button class="selected">Semana</button><button>Mês</button></div>
          </div>
          <div class="calendar-filters">
            <div class="field"><label>Curso</label><select>
                <option>Todos</option>
                <option>Informática</option>
              </select></div>
            <div class="field"><label>Turma</label><select>
                <option>Todos</option>
                <option>TI-26A</option>
              </select></div>
            <div class="field"><label>Professor</label><select>
                <option>Todos</option>
                <option>Paulo Mendes</option>
              </select></div>
            <div class="field"><label>Sala</label><select>
                <option>Todos</option>
                <option>Lab. 02</option>
              </select></div>
          </div>
          <p class="calendar-meta">Horário de Luanda &nbsp;•&nbsp; Vista semanal &nbsp;•&nbsp; Aulas de 2 horas</p>
        </section>
        <section class="calendar-grid">
          <div class="week">
            <div class="day-head">Hora</div>
            <div class="day-head">Segunda · 07</div>
            <div class="day-head">Terça · 08</div>
            <div class="day-head">Quarta · 09</div>
            <div class="day-head">Quinta · 10</div>
            <div class="day-head">Sexta · 11</div>
            <div class="time">08:00<br>10:00</div>
            <div>
              <div class="lesson current"><strong>Programação Web</strong>TI-26A · Lab. 02<br>Paulo Mendes<br>● Em curso</div>
            </div>
            <div>
              <div class="lesson"><strong>Matemática Aplicada</strong>TI-26A · Lab. 02<br>Luis Miguel<br>Agendada</div>
            </div>
            <div>
              <div class="lesson"><strong>Programação Web</strong>TI-26A · Lab. 02<br>Paulo Mendes<br>Agendada</div>
            </div>
            <div></div>
            <div>
              <div class="lesson"><strong>Inglês Técnico</strong>TI-26A · Lab. 02<br>Helena Cruz<br>Agendada</div>
            </div>
            <div class="time">10:15<br>12:15</div>
            <div>
              <div class="lesson"><strong>Base de Dados</strong>TI-26A · Lab. 01<br>Sofia Almeida<br>Agendada</div>
            </div>
            <div>
              <div class="lesson"><strong>Base de Dados</strong>TI-26A · Lab. 01<br>Sofia Almeida<br>Agendada</div>
            </div>
            <div></div>
            <div>
              <div class="lesson"><strong>Base de Dados</strong>TI-26A · Lab. 01<br>Sofia Almeida<br>Agendada</div>
            </div>
            <div>
              <div class="lesson"><strong>Base de Dados</strong>TI-26A · Lab. 01<br>Sofia Almeida<br>Agendada</div>
            </div>
            <div class="time">14:00<br>16:00</div>
            <div>
              <div class="lesson"><strong>Redes de Computadores</strong>TI-26A · Lab. 03<br>João Ferreira<br>Agendada</div>
            </div>
            <div></div>
            <div>
              <div class="lesson"><strong>Redes de Computadores</strong>TI-26A · Lab. 03<br>João Ferreira<br>Agendada</div>
            </div>
            <div>
              <div class="lesson"><strong>Redes de Computadores</strong>TI-26A · Lab. 03<br>João Ferreira<br>Agendada</div>
            </div>
            <div>
              <div class="lesson"><strong>Redes de Computadores</strong>TI-26A · Lab. 03<br>João Ferreira<br>Agendada</div>
            </div>
          </div>
        </section>
        <div class="calendar-bottom">
          <section class="month-card">
            <h3>Dezembro 2026</h3>
            <div class="month">
              <span>D</span><span>S</span><span>T</span><span>Q</span><span>Q</span><span>S</span><span>S</span>
              <span class="muted"></span><span>1</span><span>2</span><span>3</span><span>4</span><span>5</span><span>6</span>
              <span class="day-active">7</span><span>8</span><span>9</span><span>10</span><span>11</span><span>12</span><span>13</span>
              <span>14</span><span>15</span><span>16</span><span>17</span><span>18</span><span>19</span><span>20</span>
              <span>21</span><span>22</span><span>23</span><span>24</span><span>25</span><span>26</span><span>27</span>
              <span>28</span><span>29</span><span>30</span><span>31</span>
            </div>
          </section>
          <section class="lesson-card">
            <h3>Programação Web</h3>
            <p>07 Dezembro 2026 · 08:00–10:00<br>Turma TI-26A · Paulo Mendes<br>Laboratório 02 · Edifício A</p>
            <p class="available">● Sessão de presença disponível</p><button class="btn-primary">Gerir aula</button>
          </section>
        </div>
      </main>
    </div>
  </div>
</body>

</html>