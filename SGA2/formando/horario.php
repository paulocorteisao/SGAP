<!doctype html>
<html lang="pt">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Meu Horário</title>
  <link rel="stylesheet" href="style.css">

</head>

<body>
  <?php
  require __DIR__ . "/../components/formando/side_bar_adm.php"
  ?>
  <main>
    <?php
    require __DIR__ . "/../components/formando/header.php"
    ?>
    <section class="S1">
      <div class="infoBody">
        <h1>Meu Horário</h1>
        <span>Acompanhe a sua formação, aula a aula</span>
      </div>
      <button class="btn-hist">Marcar presença</button>
    </section>

    <section class="S2">
      <div class="cards">
        <div class="card">
          <h3>07-13 dezembro de 2026</h3>
          <label for="disciplina">Disciplina</label>
          <select id="disciplina" class="camp-tx">
            <option value="" disabled selected>Selecione uma opção...</option>
            <option value="html">HTML e CSS</option>
            <option value="js">JavaScript</option>
            <option value="todos">Todos</option>
          </select>
          <span class="az">Próxima aula: Programação web • hoje às 08h • lab.: 02</span>
        </div>

        <div class="periodo">
          <input type="radio" id="hoje" name="periodo" value="hoje" />
          <label for="hoje">Hoje</label>

          <button type="button" class="btn-seta">&rsaquo;</button>

          <input
            type="radio"
            id="semana"
            name="periodo"
            value="semana"
            checked />
          <label for="semana">Semana</label>

          <input type="radio" id="mes" name="periodo" value="mes" />
          <label for="mes">Mês</label>
        </div>
      </div>
    </section>
    <div class="cale">
      <div class="cartao">
        <div class="cale">
          <input type="date" name="" id="" />
        </div>
      </div>
      <div class="cartao" id="card1">
        <h3>Programacao Web</h3>
        <span>07 dezembro 2026 . 08h-10h</span>
        <span>Turma TI-26A .Gilbeto Matenda</span>
        <span>Laboratorio 02 . Edificio A</span>
        <span class="verd">. sesao de presença disponivel</span>
        <button class="btn-hist">Marcar presença</button>
      </div>
    </div>
    </div>
  </main>

</body>

</html>