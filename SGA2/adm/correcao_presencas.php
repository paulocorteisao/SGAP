<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Correcção de presenças | SGAP</title>
  <link rel="stylesheet" href="../style/gestao.css">
</head>
<body>
  <div class="dashboard">
    <?php require __DIR__ . "/../components/adm/side_bar_adm.php"; ?>
    <div class="workspace">
      <?php require __DIR__ . "/../components/adm/header.php"; ?>
      <main class="main">
        <div class="breadcrumb">Início / Administrador / Correcção de presenças</div>
        <div class="page-heading">
          <div><h1>Correcção de presenças</h1><p>Organize a instituição com informação sempre à mão.</p></div>
          
        </div>
        
<section class="panel">
 <div class="panel-head"><h2>Registo seleccionado</h2></div>
 <div class="form-grid">
  <div class="field"><label>Nome do formando</label><input class="readonly" value="Daniel Lopes · MAT-2026-004" readonly></div>
  <div class="field"><label>Aula</label><input class="readonly" value="Programação Web · TI-26B" readonly></div>
  <div class="field"><label>Data da aula</label><input class="readonly" value="04 / 12 / 2026" readonly></div>
  <div class="field"><label>Estado da presença</label><input class="readonly" value="Ausente" readonly></div>
 </div>
</section>
<section class="panel">
 <div class="panel-head"><h2>Correcção do registo</h2></div>
 <form>
  <div class="form-grid">
   <div class="field"><label>Estado anterior</label><input class="readonly" value="Ausente" readonly></div>
   <div class="field"><label>Novo estado *</label><select required><option>Justificado</option><option>Presente</option><option>Atrasado</option><option>Ausente</option></select></div>
   <div class="field"><label>Administrador responsável</label><input class="readonly" value="Maria Silva" readonly></div>
   <div class="field"><label>Data da alteração</label><input class="readonly" value="07 / 12 / 2026 · 08:12" readonly></div>
   <div class="field full"><label>Justificação da alteração *</label><input required placeholder="Introduza a justificação da alteração..." value="Declaração médica apresentada pelo formando e validada pela secretaria."></div>
  </div>
  <p style="font-size:11px;color:#8793a3;margin-top:18px">Todas as alterações ficam registadas no histórico de auditoria.</p>
  <div class="form-actions"><button class="btn-primary" type="submit">Guardar Correcção</button><button class="btn-secondary" type="button" onclick="history.back()">Cancelar</button></div>
 </form>
</section>
<section class="panel">
 <div class="panel-head"><h2>Histórico de alterações</h2></div>
 <div class="history-item">07 Dez 2026 · 08:12 &nbsp; | &nbsp; Maria Silva &nbsp; | &nbsp; Ausente → Justificado<p>Declaração médica validada pela secretaria. Estado anterior preservado no registo.</p></div>
 <div class="history-item">04 Dez 2026 · 10:02 &nbsp; | &nbsp; Paulo Mendes &nbsp; | &nbsp; Registo inicial: Ausente</div>
</section>
      </main>
    </div>
  </div>
</body>
</html>