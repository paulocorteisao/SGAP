<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestão de disciplinas - ACADEMIA</title>
  <link rel="stylesheet" href="tela.css">
</head>
<body>

  <div class="layout">
    <!-- MENU LATERAL ESQUERDO -->
    <?php require __DIR__ . "/../components/adm/side_bar_adm.php"; ?>
    

    <!-- ÁREA PRINCIPAL -->
    <div class="conteudo-principal">
      
      <!-- BARRA SUPERIOR -->
    <?php require __DIR__ . "/../components/adm/header.php"; ?>
      

      <!-- CONTEÚDO DA PÁGINA 
        está tudo bem comreendido nada de confusão entre os codigos-->
        
      <main class="pagina">
        
        <!-- CAMINHO (BREADCRUMB) -->
        <p class="breadcrumb">Início / Administrador / Gestão de disciplinas</p>

        <!-- TÍTULO E BOTÃO -->
        <div class="cabecalho-pagina">
          <div>
            <h1>Gestão de disciplinas</h1>
            <p>Organize a instituição com informação sempre à mão.</p>
          </div>
          <button class="btn-azul">Adicionar Disciplina</button>
        </div>

        <!-- 3 CARTÕES DE RESUMO -->
        <section class="cartoes">
          <div class="cartao">
            <span class="cartao-titulo">Disciplinas activas</span>
            <h2>64</h2>
            <small>Ano lectivo 2026/2027</small>
          </div>

          <div class="cartao">
            <span class="cartao-titulo">Professores responsáveis</span>
            <h2>48</h2>
            <small>Ano lectivo 2026/2027</small>
          </div>

          <div class="cartao">
            <span class="cartao-titulo">Carga horária total</span>
            <h2>3 840 h</h2>
            <small>Ano lectivo 2026/2027</small>
          </div>
        </section>

        <!-- CAIXA DA TABELA E FILTROS -->
        <section class="painel-tabela">
          <div class="painel-topo">
            <h3>Disciplinas</h3>
            <span>6 de 64 registos</span>
          </div>

          <!-- FILTROS -->
          <div class="filtros">
            <div class="campo campo-pesquisa">
              <label for="pesquisa">Pesquisa</label>
              <input id="pesquisa" type="text" placeholder="Pesquisar...">
            </div>

            <div class="campo">
              <label for="curso">Curso</label>
              <select id="curso">
                <option>Todos</option>
                <option>Téc. Informática</option>
                <option>Gestão Empresarial</option>
              </select>
            </div>

            <div class="campo">
              <label for="estado">Estado</label>
              <select id="estado">
                <option>Todos</option>
                <option>Activa</option>
                <option>Inactiva</option>
              </select>
            </div>

            <button class="btn-branco">Filtrar</button>
            <button class="btn-branco">Limpar</button>
          </div>

          <!-- TABELA -->
          <div class="tabela-container">
            <table>
              <thead>
                <tr>
                  <th>Nome da disciplina</th>
                  <th>Código</th>
                  <th>Curso associado</th>
                  <th>Carga horária</th>
                  <th>Professor</th>
                  <th>Estado</th>
                  <th>Acções</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>Programação Web</td>
                  <td>PW-101</td>
                  <td>Téc. Informática</td>
                  <td>120 h</td>
                  <td>Paulo Mendes</td>
                  <td><span class="badge-activa">Activa</span></td>
                  <td><a href="#" class="acao">Ver</a> · <a href="#" class="acao">Editar</a></td>
                </tr>
                <tr>
                  <td>Base de Dados</td>
                  <td>BD-102</td>
                  <td>Téc. Informática</td>
                  <td>90 h</td>
                  <td>Sofia Almeida</td>
                  <td><span class="badge-activa">Activa</span></td>
                  <td><a href="#" class="acao">Ver</a> · <a href="#" class="acao">Editar</a></td>
                </tr>
                <tr>
                  <td>Redes de Computadores</td>
                  <td>RC-103</td>
                  <td>Téc. Informática</td>
                  <td>90 h</td>
                  <td>João Ferreira</td>
                  <td><span class="badge-activa">Activa</span></td>
                  <td><a href="#" class="acao">Ver</a> · <a href="#" class="acao">Editar</a></td>
                </tr>
                <tr>
                  <td>Contabilidade Geral</td>
                  <td>CG-201</td>
                  <td>Gestão Empresarial</td>
                  <td>100 h</td>
                  <td>Teresa Matos</td>
                  <td><span class="badge-activa">Activa</span></td>
                  <td><a href="#" class="acao">Ver</a> · <a href="#" class="acao">Editar</a></td>
                </tr>
                <tr>
                  <td>Matemática Aplicada</td>
                  <td>MA-104</td>
                  <td>Téc. Informática</td>
                  <td>60 h</td>
                  <td>Luís Miguel</td>
                  <td><span class="badge-activa">Activa</span></td>
                  <td><a href="#" class="acao">Ver</a> · <a href="#" class="acao">Editar</a></td>
                </tr>
                <tr>
                  <td>Inglês Técnico</td>
                  <td>IT-105</td>
                  <td>Téc. Informática</td>
                  <td>40 h</td>
                  <td>Helena Cruz</td>
                  <td><span class="badge-activa">Activa</span></td>
                  <td><a href="#" class="acao">Ver</a> · <a href="#" class="acao">Editar</a></td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- PAGINAÇÃO -->
          <div class="paginacao">
            <span>A mostrar 1–6 • 10 por página</span>
            <div class="paginas">
              <a href="#">‹ Anterior</a>
              <a href="#" class="pagina-atual">[1]</a>
              <a href="#">2</a>
              <a href="#">3</a>
              <a href="#">Seguinte ›</a>
            </div>
          </div>
        </section>

      </main>
    </div>
  </div>

</body>
</html>