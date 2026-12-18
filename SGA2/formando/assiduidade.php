<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Document</title>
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
        <h1>Minha Assiduidade</h1>
        <span>Acompanhe a sua formacao,aula a aula </span>
      </div>
      <button class="btn-hist">Ver Historico</button>
    </section>
    <section class="S2">
      <h3>Periodo de analise</h3>
      <div class="cards">
        <div class="card">
          <label for="">Data inicial</label>
          <input type="date" name="" id="" class="camp-tx" />
        </div>
        <div class="card">
          <label for="">Data final</label>
          <input type="date" name="" id="" class="camp-tx" />
        </div>
        <div class="card">
          <label for="">Turma</label>
          <input
            type="tel"
            name=""
            id=""
            class="camp-tx"
            placeholder="TI-26A" />
        </div>
        <button class="btn-hist">Aplicar filtro</button>
      </div>
    </section>
    <div class="percentagens">
      <div class="p">
        <span>Percentagem geral</span>
        <p>92%</p>
        <span class="rodap">Maximo exigido :75%</span>
      </div>
      <div class="p">
        <span>Total de Presencas</span>
        <p>46</p>
        <span class="rodap">incluido 2 atraso</span>
      </div>
      <div class="p">
        <span>Total de Faltas</span>
        <p>4</p>
        <span class="rodap">50 aulas realizadas</span>
      </div>
      <div class="p">
        <span>Total de atrasos</span>
        <p>2</p>
        <span class="rodap">registro confirmado</span>
      </div>
    </div>
    <div class="graficos">
      <div class="cartao">
        <h3>Evolução da assiduidade</h3>
        <canvas id="graficoLinha" height="110"></canvas>

        <div class="meses">
          <div>Jul 84%</div>
          <div>Ago 88%</div>
          <div>Set 90%</div>
          <div>Out 94%</div>
          <div>Nov 90%</div>
          <div>Dez 92%</div>
        </div>
      </div>


      <div class="cartao">
        <h3>Assiduidade por disciplina</h3>

        <div class="disciplina">
          <p>Programação Web · 96%</p>
          <div class="barra-fundo">
            <div class="barra-azul" style="width: 96%"></div>
          </div>
        </div>

        <div class="disciplina">
          <p>Base de Dados · 94%</p>
          <div class="barra-fundo">
            <div class="barra-azul" style="width: 94%"></div>
          </div>
        </div>

        <div class="disciplina">
          <p>Redes de Computadores · 88%</p>
          <div class="barra-fundo">
            <div class="barra-azul" style="width: 88%"></div>
          </div>
        </div>

        <div class="disciplina">
          <p>Matemática Aplicada · 90%</p>
          <div class="barra-fundo">
            <div class="barra-azul" style="width: 90%"></div>
          </div>
        </div>
      </div>
    </div>
    </div>
    <div class="ultimo">
      <h3>A sua assisuisade esta no caminho certo</h3>
      <span class="rodap">Mantenha-se acima do minimo de 75%.Continue a registrar presenca em todas as auluas </span>
      <button class="btn-rg">Ver todos os registos</button>
    </div>
  </main>


</body>

</html>