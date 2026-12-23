# Relatório de actividades

## Introdução

Nas últimas duas semanas desenvolvi a parte do administrador da plataforma de gestão académica “Academia”: as páginas de visão geral, utilizadores, cursos e estágios, e disciplinas, cada uma com o respectivo formulário de cadastro.

Este relatório descreve o que foi feito em cada página, as tecnologias usadas e o que ainda falta fazer.

## Objectivo e tecnologias

O objectivo foi construir o ecrã de trabalho do administrador, onde ele consulta indicadores da instituição e gere utilizadores, cursos, estágios e disciplinas.

As páginas foram feitas apenas com HTML e CSS, sem JavaScript, com código simples e organizado por secções:

- **HTML:** estrutura de cada página, tabelas, formulários e ícones reutilizados num único bloco SVG.
- **CSS:** variáveis de cor e medidas no início do ficheiro, depois o estilo de cada secção. Os gráficos da visão geral são desenhados com CSS e SVG.
- **Menu lateral:** nas páginas com barra lateral, em ecrãs pequenos o menu abre pelas três barras, com uma técnica de CSS (checkbox escondida), sem JavaScript.

## Páginas do administrador

Desenvolvi quatro páginas principais e três formulários de cadastro, ligados entre si pelo menu e pelos botões “Adicionar”.


## Outras tarefas realizadas

- **Dashboard do formando:** desenvolvi também a página inicial do formando, numa pasta à parte, com a próxima aula, o horário de hoje, as estatísticas de presenças e faltas e as últimas notificações.
- **Ligação entre páginas:** o menu lateral liga a visão geral, utilizadores, cursos e disciplinas, e os botões “Adicionar” abrem os formulários correspondentes, que voltam à listagem pelos botões “Voltar” e “Cancelar”.
- **Organização dos estilos:** as páginas com menu lateral partilham o ficheiro style.css; as páginas de cadastro, sem barra lateral, usam o style-cadastro.css, mais pequeno.

## Limitações actuais

As páginas são a parte visual da plataforma e ainda não têm lógica de dados:

- Os valores das tabelas, cartões e gráficos estão escritos no HTML; os formulários e os filtros ainda não enviam nem guardam informação.
- As mensagens de validação dos cadastros são fixas, apenas mostram como ficarão.
- A caixa de imagem do cadastro de cursos só permite escolher o ficheiro; arrastar a imagem exigiria JavaScript.
- Alguns itens do menu lateral (por exemplo Turmas e Matrículas) ainda não têm página.
- As páginas ainda não foram testadas em diferentes navegadores.

## Conclusão e próximos passos

Nestas duas semanas ficou pronta a base visual da área do administrador, com listagens e formulários para utilizadores, cursos e estágios, e disciplinas, mais o dashboard do formando.

