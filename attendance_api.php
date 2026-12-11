<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

function responder(array $dados, int $codigo = 200): void
{
    http_response_code($codigo);
    echo json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function erro(string $mensagem, int $codigo = 422): void
{
    responder(['erro' => $mensagem], $codigo);
}

function dataValida(string $valor): bool
{
    $data = DateTimeImmutable::createFromFormat('!Y-m-d', $valor);
    $erros = DateTimeImmutable::getLastErrors();

    return $data !== false
        && $data->format('Y-m-d') === $valor
        && ($erros === false || ($erros['warning_count'] === 0 && $erros['error_count'] === 0));
}

function entradaJson(): array
{
    $dados = json_decode((string) file_get_contents('php://input'), true);

    return is_array($dados) ? $dados : [];
}

function texto(array $dados, string $campo, int $limite, bool $obrigatorio = true): string
{
    $valor = $dados[$campo] ?? '';
    if (!is_string($valor)) {
        erro("O campo {$campo} é inválido.");
    }

    $valor = trim($valor);
    if (($obrigatorio && $valor === '') || mb_strlen($valor, 'UTF-8') > $limite) {
        erro("Preencha {$campo} com um valor válido.");
    }

    return $valor;
}

function criarBaseDeDados(): PDO
{
    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $porta = getenv('DB_PORT') ?: '3306';
    $nome = getenv('DB_NAME') ?: 'projectos_formacao';
    if (!preg_match('/\A[A-Za-z0-9_]+\z/', $nome)) {
        throw new RuntimeException('DB_NAME deve conter apenas letras, números e underscores.');
    }
    $utilizador = getenv('DB_USER') ?: 'root';
    $senha = getenv('DB_PASSWORD');
    $senha = $senha === false ? '' : $senha;
    $opcoes = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    try {
        $pdo = new PDO(
            "mysql:host={$host};port={$porta};dbname={$nome};charset=utf8mb4",
            $utilizador,
            $senha,
            $opcoes
        );
    } catch (PDOException $exception) {
        if (!isset($exception->errorInfo[1]) || (int) $exception->errorInfo[1] !== 1049) {
            throw $exception;
        }

        $servidor = new PDO("mysql:host={$host};port={$porta};charset=utf8mb4", $utilizador, $senha, $opcoes);
        $servidor->exec("CREATE DATABASE IF NOT EXISTS `{$nome}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo = new PDO(
            "mysql:host={$host};port={$porta};dbname={$nome};charset=utf8mb4",
            $utilizador,
            $senha,
            $opcoes
        );
    }

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS turmas (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            codigo VARCHAR(32) NOT NULL,
            curso VARCHAR(120) NOT NULL,
            disciplina VARCHAR(120) NOT NULL,
            sala VARCHAR(80) NOT NULL DEFAULT \'\',
            estado VARCHAR(20) NOT NULL DEFAULT \'Activa\',
            criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY uq_turmas_codigo (codigo)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS formandos (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            turma_id BIGINT UNSIGNED NOT NULL,
            nome VARCHAR(150) NOT NULL,
            email VARCHAR(254) NOT NULL DEFAULT \'\',
            criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY idx_formandos_turma (turma_id),
            CONSTRAINT fk_formandos_turma FOREIGN KEY (turma_id) REFERENCES turmas (id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS horarios_turma (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            turma_id BIGINT UNSIGNED NOT NULL,
            dia_semana TINYINT UNSIGNED NOT NULL,
            hora_inicio TIME NOT NULL,
            hora_fim TIME NOT NULL,
            PRIMARY KEY (id),
            UNIQUE KEY uq_horario_turma (turma_id, dia_semana, hora_inicio),
            CONSTRAINT fk_horarios_turma FOREIGN KEY (turma_id) REFERENCES turmas (id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS aulas (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            turma_id BIGINT UNSIGNED NOT NULL,
            data_aula DATE NOT NULL,
            hora_inicio TIME NOT NULL,
            hora_fim TIME NOT NULL,
            estado VARCHAR(20) NOT NULL DEFAULT \'Agendada\',
            criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY uq_aula_turma_data (turma_id, data_aula, hora_inicio),
            KEY idx_aulas_data (data_aula),
            CONSTRAINT fk_aulas_turma FOREIGN KEY (turma_id) REFERENCES turmas (id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS presencas (
            aula_id BIGINT UNSIGNED NOT NULL,
            formando_id BIGINT UNSIGNED NOT NULL,
            estado VARCHAR(20) NOT NULL,
            atualizado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (aula_id, formando_id),
            CONSTRAINT fk_presencas_aula FOREIGN KEY (aula_id) REFERENCES aulas (id) ON DELETE CASCADE,
            CONSTRAINT fk_presencas_formando FOREIGN KEY (formando_id) REFERENCES formandos (id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );

    return $pdo;
}

function semearDados(PDO $pdo): void
{
    if ((int) $pdo->query('SELECT COUNT(*) FROM turmas')->fetchColumn() > 0) {
        return;
    }

    $turmas = [
        ['T-26A', 'Técnico de Informática', 'Programação Web', 'Lab. 02', [[1, '08:00', '10:00'], [3, '09:00', '11:00']]],
        ['T-26B', 'Técnico de Informática', 'Programação Web', 'Lab. 01', [[2, '10:15', '12:15'], [4, '14:00', '16:00']]],
        ['T-26C', 'Técnico de Informática', 'Sistemas de Informação', 'Lab. 02', [[3, '14:00', '16:00'], [5, '10:15', '12:15']]],
        ['T-26D', 'Técnico de Informática', 'Programação Web', 'Lab. 01', [[4, '08:00', '10:00'], [5, '14:00', '16:00']]],
    ];
    $primeirosNomes = ['Ana', 'Bruno', 'Carla', 'Daniel', 'Eva', 'Fábio', 'Gisela', 'Hélder', 'Inês', 'João', 'Kátia', 'Luís', 'Marta', 'Nuno', 'Olga', 'Paulo', 'Quésia', 'Rui', 'Sara', 'Tomás', 'Uéslei', 'Vera', 'Walter', 'Xavier', 'Yara', 'Zeca'];
    $sobrenomes = ['Manuel', 'José', 'António', 'Miguel', 'Domingos', 'Francisco', 'Lopes', 'Costa', 'Pedro', 'André', 'Mateus', 'Maria', 'Afonso', 'da Silva', 'dos Santos', 'Baptista', 'Fernandes', 'Mendes', 'Gomes', 'Ferreira', 'Correia', 'Neto', 'Emanuel', 'João', 'Marques', 'Paixão'];
    $inserirTurma = $pdo->prepare('INSERT INTO turmas (codigo, curso, disciplina, sala) VALUES (?, ?, ?, ?)');
    $inserirFormando = $pdo->prepare('INSERT INTO formandos (turma_id, nome) VALUES (?, ?)');
    $inserirHorario = $pdo->prepare('INSERT INTO horarios_turma (turma_id, dia_semana, hora_inicio, hora_fim) VALUES (?, ?, ?, ?)');

    $pdo->beginTransaction();
    try {
        foreach ($turmas as $indice => $dados) {
            $inserirTurma->execute(array_slice($dados, 0, 4));
            $turmaId = (int) $pdo->lastInsertId();

            $quantidadeAlunos = 26;
            for ($aluno = 0; $aluno < $quantidadeAlunos; $aluno++) {
                $nome = $primeirosNomes[$aluno] . ' ' . $sobrenomes[($aluno + $indice * 3) % count($sobrenomes)];
                $inserirFormando->execute([$turmaId, $nome]);
            }

            foreach ($dados[4] as $horario) {
                $inserirHorario->execute([$turmaId, ...$horario]);
            }
        }

        $hoje = new DateTimeImmutable('today');
        $ultimoHorario = $pdo->prepare(
            'SELECT dia_semana, hora_inicio, hora_fim
             FROM horarios_turma WHERE turma_id = ? ORDER BY dia_semana, hora_inicio LIMIT 1'
        );
        $criarAulaHistorica = $pdo->prepare(
            'INSERT INTO aulas (turma_id, data_aula, hora_inicio, hora_fim, estado)
             VALUES (?, ?, ?, ?, \'Concluída\')'
        );
        $guardarPresenca = $pdo->prepare('INSERT INTO presencas (aula_id, formando_id, estado) VALUES (?, ?, ?)');
        foreach (range(1, count($turmas)) as $indice) {
            $ultimoHorario->execute([$indice]);
            $horario = $ultimoHorario->fetch();
            $diasDesdeAula = ((int) $hoje->format('N') - (int) $horario['dia_semana'] + 7) % 7;
            if ($diasDesdeAula === 0) {
                $diasDesdeAula = 7;
            }
            $dataAula = $hoje->modify("-{$diasDesdeAula} days")->format('Y-m-d');
            $criarAulaHistorica->execute([$indice, $dataAula, $horario['hora_inicio'], $horario['hora_fim']]);
            $aulaId = (int) $pdo->lastInsertId();
            $alunos = $pdo->prepare('SELECT id FROM formandos WHERE turma_id = ? ORDER BY id');
            $alunos->execute([$indice]);
            foreach ($alunos->fetchAll(PDO::FETCH_COLUMN) as $posicao => $alunoId) {
                $totalAlunos = 26;
                $estado = $posicao < ($totalAlunos - ($indice === 1 || $indice === 2 ? 2 : 1)) ? 'Presente' : 'Falta';
                $guardarPresenca->execute([$aulaId, $alunoId, $estado]);
            }
        }
        $pdo->commit();
    } catch (Throwable $exception) {
        $pdo->rollBack();
        throw $exception;
    }
}

function garantirAulasDaSemana(PDO $pdo, DateTimeImmutable $segunda): void
{
    $inserir = $pdo->prepare(
        'INSERT IGNORE INTO aulas (turma_id, data_aula, hora_inicio, hora_fim)
         SELECT turma_id, ?, hora_inicio, hora_fim
         FROM horarios_turma WHERE dia_semana = ?'
    );
    for ($dia = 0; $dia < 7; $dia++) {
        $data = $segunda->modify("+{$dia} days");
        $inserir->execute([$data->format('Y-m-d'), (int) $data->format('N')]);
    }
}

function estadoAplicacao(PDO $pdo, DateTimeImmutable $segunda): array
{
    garantirAulasDaSemana($pdo, $segunda);

    $turmas = $pdo->query(
        'SELECT t.id, t.codigo, t.curso, t.disciplina, t.sala, t.estado,
                COUNT(DISTINCT f.id) AS formandos
         FROM turmas t LEFT JOIN formandos f ON f.turma_id = t.id
         GROUP BY t.id ORDER BY t.codigo'
    )->fetchAll();
    foreach ($turmas as &$turma) {
        $horarios = $pdo->prepare('SELECT dia_semana, hora_inicio, hora_fim FROM horarios_turma WHERE turma_id = ? ORDER BY dia_semana, hora_inicio');
        $horarios->execute([$turma['id']]);
        $turma['horarios'] = $horarios->fetchAll();
    }
    unset($turma);

    $aulas = $pdo->prepare(
        'SELECT a.id, a.turma_id, a.data_aula, a.hora_inicio, a.hora_fim, a.estado,
                t.codigo, t.disciplina, t.sala, t.curso,
                (SELECT COUNT(*) FROM formandos f WHERE f.turma_id = a.turma_id) AS formandos,
                (SELECT ROUND(SUM(p.estado IN (\'Presente\', \'Atraso\')) * 100 / NULLIF(COUNT(*), 0), 1)
                 FROM presencas p WHERE p.aula_id = a.id) AS assiduidade
         FROM aulas a JOIN turmas t ON t.id = a.turma_id
         WHERE a.data_aula BETWEEN ? AND ? ORDER BY a.data_aula, a.hora_inicio'
    );
    $aulas->execute([$segunda->format('Y-m-d'), $segunda->modify('+6 days')->format('Y-m-d')]);

    $metricas = $pdo->query(
        'SELECT COUNT(*) AS registos,
                COALESCE(SUM(estado IN (\'Presente\', \'Atraso\')) * 100 / NULLIF(COUNT(*), 0), 0) AS assiduidade
         FROM presencas'
    )->fetch();
    $aulasRealizadas = (int) $pdo->query("SELECT COUNT(*) FROM aulas WHERE estado = 'Concluída'")->fetchColumn();
    $ultimasChamadas = $pdo->query(
        'SELECT a.id, a.data_aula, a.hora_inicio, a.estado, t.codigo, t.disciplina,
                COUNT(p.formando_id) AS total,
                SUM(p.estado IN (\'Presente\', \'Atraso\')) AS presentes
         FROM aulas a JOIN turmas t ON t.id = a.turma_id
         JOIN presencas p ON p.aula_id = a.id
         GROUP BY a.id ORDER BY a.data_aula DESC, a.hora_inicio DESC LIMIT 4'
    )->fetchAll();
    $hoje = new DateTimeImmutable('today');
    $inicioGrafico = $hoje->modify('-6 days')->format('Y-m-d');
    $presencasDiarias = $pdo->prepare(
        'SELECT a.data_aula, COUNT(*) AS registos,
                SUM(p.estado IN (\'Presente\', \'Atraso\')) AS presentes
         FROM presencas p JOIN aulas a ON a.id = p.aula_id
         WHERE a.data_aula BETWEEN ? AND ?
         GROUP BY a.data_aula'
    );
    $presencasDiarias->execute([$inicioGrafico, $hoje->format('Y-m-d')]);
    $registosDiarios = [];
    foreach ($presencasDiarias->fetchAll() as $registo) {
        $registosDiarios[$registo['data_aula']] = [
            'registos' => (int) $registo['registos'],
            'presentes' => (int) $registo['presentes'],
        ];
    }
    $grafico = [];
    for ($dia = 0; $dia < 7; $dia++) {
        $data = $hoje->modify('-' . (6 - $dia) . ' days');
        $registo = $registosDiarios[$data->format('Y-m-d')] ?? ['registos' => 0, 'presentes' => 0];
        $grafico[] = [
            'data' => $data->format('Y-m-d'),
            'registos' => $registo['registos'],
            'assiduidade' => $registo['registos'] > 0
                ? round($registo['presentes'] * 100 / $registo['registos'], 1)
                : null,
        ];
    }

    return [
        'turmas' => $turmas,
        'aulas' => $aulas->fetchAll(),
        'grafico' => $grafico,
        'metricas' => [
            'turmas' => count($turmas),
            'formandos' => array_sum(array_map(static fn (array $turma): int => (int) $turma['formandos'], $turmas)),
            'assiduidade' => round((float) $metricas['assiduidade'], 1),
            'aulasRealizadas' => $aulasRealizadas,
            'aulasSemana' => (int) $pdo->query("SELECT COUNT(*) FROM aulas WHERE data_aula BETWEEN '{$segunda->format('Y-m-d')}' AND '{$segunda->modify('+6 days')->format('Y-m-d')}'")->fetchColumn(),
        ],
        'ultimasChamadas' => $ultimasChamadas,
        'semana' => $segunda->format('Y-m-d'),
    ];
}

try {
    $pdo = criarBaseDeDados();
    semearDados($pdo);
    $metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $dados = entradaJson();

    if ($metodo === 'GET') {
        $acao = $_GET['acao'] ?? 'estado';
        if ($acao === 'presencas') {
            $aulaId = filter_input(INPUT_GET, 'aula', FILTER_VALIDATE_INT);
            if (!$aulaId) {
                erro('Selecione uma aula válida.');
            }
            $aula = $pdo->prepare(
                'SELECT a.id, a.turma_id, a.data_aula, a.hora_inicio, a.hora_fim,
                        t.codigo, t.disciplina, t.sala, a.estado
                 FROM aulas a JOIN turmas t ON t.id = a.turma_id WHERE a.id = ?'
            );
            $aula->execute([$aulaId]);
            $detalhe = $aula->fetch();
            if (!$detalhe) {
                erro('A aula selecionada não existe.', 404);
            }
            $alunos = $pdo->prepare(
                '                SELECT f.id, f.nome, f.email, p.estado
                 FROM formandos f LEFT JOIN presencas p ON p.formando_id = f.id AND p.aula_id = ?
                 WHERE f.turma_id = ? ORDER BY f.nome'
            );
            $alunos->execute([$aulaId, $detalhe['turma_id']]);
            responder(['aula' => $detalhe, 'formandos' => $alunos->fetchAll()]);
        }
        if ($acao === 'formandos') {
            $turmaId = filter_input(INPUT_GET, 'turma', FILTER_VALIDATE_INT);
            if (!$turmaId) {
                erro('Selecione uma turma válida.');
            }
            $turma = $pdo->prepare('SELECT id, codigo, curso, disciplina, sala FROM turmas WHERE id = ?');
            $turma->execute([$turmaId]);
            $detalhe = $turma->fetch();
            if (!$detalhe) {
                erro('A turma selecionada não existe.', 404);
            }
            $alunos = $pdo->prepare('SELECT id, nome, email, criado_em FROM formandos WHERE turma_id = ? ORDER BY nome');
            $alunos->execute([$turmaId]);
            responder(['turma' => $detalhe, 'formandos' => $alunos->fetchAll()]);
        }
        if ($acao === 'relatorio') {
            $relatorio = $pdo->query(
                'SELECT t.codigo, t.curso, t.disciplina, t.sala, t.estado,
                        COUNT(DISTINCT f.id) AS formandos,
                        COUNT(DISTINCT a.id) AS aulas,
                        COUNT(p.formando_id) AS registos,
                        COALESCE(SUM(p.estado IN (\'Presente\', \'Atraso\')), 0) AS presentes
                 FROM turmas t
                 LEFT JOIN formandos f ON f.turma_id = t.id
                 LEFT JOIN aulas a ON a.turma_id = t.id
                 LEFT JOIN presencas p ON p.aula_id = a.id AND p.formando_id = f.id
                 GROUP BY t.id ORDER BY t.codigo'
            )->fetchAll();
            responder(['turmas' => $relatorio]);
        }
        if ($acao === 'mes') {
            $mes = $_GET['mes'] ?? '';
            if (!is_string($mes) || !preg_match('/\A\d{4}-(0[1-9]|1[0-2])\z/', $mes)) {
                erro('O mês selecionado é inválido.');
            }
            $primeiroDia = DateTimeImmutable::createFromFormat('!Y-m-d', $mes . '-01');
            if (!$primeiroDia || $primeiroDia->format('Y-m') !== $mes) {
                erro('O mês selecionado é inválido.');
            }
            $inicio = $primeiroDia->modify('monday this week');
            $fim = $inicio->modify('+41 days');
            $inserirAula = $pdo->prepare(
                'INSERT IGNORE INTO aulas (turma_id, data_aula, hora_inicio, hora_fim)
                 SELECT turma_id, ?, hora_inicio, hora_fim
                 FROM horarios_turma WHERE dia_semana = ?'
            );
            for ($dia = $inicio; $dia <= $fim; $dia = $dia->modify('+1 day')) {
                $inserirAula->execute([$dia->format('Y-m-d'), (int) $dia->format('N')]);
            }
            $aulasMes = $pdo->prepare(
                'SELECT a.id, a.turma_id, a.data_aula, a.hora_inicio, a.hora_fim, a.estado,
                        t.codigo, t.disciplina, t.sala, t.curso,
                        (SELECT COUNT(*) FROM formandos f WHERE f.turma_id = a.turma_id) AS formandos,
                        (SELECT ROUND(SUM(p.estado IN (\'Presente\', \'Atraso\')) * 100 / NULLIF(COUNT(*), 0), 1)
                         FROM presencas p WHERE p.aula_id = a.id) AS assiduidade
                 FROM aulas a JOIN turmas t ON t.id = a.turma_id
                 WHERE a.data_aula BETWEEN ? AND ? ORDER BY a.data_aula, a.hora_inicio'
            );
            $aulasMes->execute([$inicio->format('Y-m-d'), $fim->format('Y-m-d')]);
            responder(['aulas' => $aulasMes->fetchAll()]);
        }

        $referencia = $_GET['semana'] ?? date('Y-m-d');
        if (!is_string($referencia) || !dataValida($referencia)) {
            erro('A data selecionada é inválida.');
        }
        $data = DateTimeImmutable::createFromFormat('!Y-m-d', $referencia);
        $segunda = $data->modify('monday this week');
        responder(estadoAplicacao($pdo, $segunda));
    }

    if ($metodo !== 'POST') {
        header('Allow: GET, POST');
        erro('Método não permitido.', 405);
    }

    $acao = $dados['acao'] ?? '';
    if ($acao === 'criar_turma') {
        $codigo = texto($dados, 'codigo', 32);
        $curso = texto($dados, 'curso', 120);
        $disciplina = texto($dados, 'disciplina', 120);
        $sala = texto($dados, 'sala', 80, false);
        $horarios = $dados['horarios'] ?? [];
        if (!is_array($horarios) || count($horarios) < 1) {
            erro('Adicione pelo menos um horário à turma.');
        }

        $pdo->beginTransaction();
        try {
            $inserir = $pdo->prepare('INSERT INTO turmas (codigo, curso, disciplina, sala) VALUES (?, ?, ?, ?)');
            $inserir->execute([$codigo, $curso, $disciplina, $sala]);
            $turmaId = (int) $pdo->lastInsertId();
            $inserirHorario = $pdo->prepare('INSERT INTO horarios_turma (turma_id, dia_semana, hora_inicio, hora_fim) VALUES (?, ?, ?, ?)');
            foreach ($horarios as $horario) {
                if (!is_array($horario)) {
                    erro('Um dos horários é inválido.');
                }
                $dia = filter_var($horario['dia'] ?? null, FILTER_VALIDATE_INT);
                $inicio = $horario['inicio'] ?? '';
                $fim = $horario['fim'] ?? '';
                if (!$dia || $dia > 7 || !is_string($inicio) || !preg_match('/\A(?:[01]\d|2[0-3]):[0-5]\d\z/', $inicio)
                    || !is_string($fim) || !preg_match('/\A(?:[01]\d|2[0-3]):[0-5]\d\z/', $fim) || $fim <= $inicio) {
                    erro('Indique um dia e um intervalo de horas válidos.');
                }
                $inserirHorario->execute([$turmaId, $dia, $inicio, $fim]);
            }
            $nomes = $dados['formandos'] ?? [];
            if (!is_array($nomes) || count($nomes) > 300) {
                erro('A lista de formandos é inválida.');
            }
            $inserirFormando = $pdo->prepare('INSERT INTO formandos (turma_id, nome) VALUES (?, ?)');
            foreach (array_slice($nomes, 0, 300) as $nome) {
                if (!is_string($nome)) {
                    erro('Cada formando deve ter um nome válido.');
                }
                $nome = trim($nome);
                if ($nome !== '') {
                    if (mb_strlen($nome, 'UTF-8') > 150) {
                        erro('O nome de cada formando não pode ultrapassar 150 caracteres.');
                    }
                    $inserirFormando->execute([$turmaId, $nome]);
                }
            }
            $pdo->commit();
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
        responder(['mensagem' => 'Turma criada com sucesso.'], 201);
    }

    if ($acao === 'adicionar_formando') {
        $turmaId = filter_var($dados['turma_id'] ?? null, FILTER_VALIDATE_INT);
        if (!$turmaId) {
            erro('Selecione uma turma válida.');
        }
        $email = texto($dados, 'email', 254, false);
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            erro('Introduza um endereço de email válido.');
        }
        $inserir = $pdo->prepare('INSERT INTO formandos (turma_id, nome, email) VALUES (?, ?, ?)');
        $inserir->execute([$turmaId, texto($dados, 'nome', 150), $email]);
        responder(['mensagem' => 'Formando adicionado com sucesso.'], 201);
    }

    if ($acao === 'criar_aula') {
        $turmaId = filter_var($dados['turma_id'] ?? null, FILTER_VALIDATE_INT);
        $data = $dados['data'] ?? '';
        $inicio = $dados['inicio'] ?? '';
        $fim = $dados['fim'] ?? '';
        if (!$turmaId || !is_string($data) || !dataValida($data)
            || !is_string($inicio) || !preg_match('/\A(?:[01]\d|2[0-3]):[0-5]\d\z/', $inicio)
            || !is_string($fim) || !preg_match('/\A(?:[01]\d|2[0-3]):[0-5]\d\z/', $fim) || $fim <= $inicio) {
            erro('Preencha a turma, a data e um intervalo de horas válido.');
        }
        $inserir = $pdo->prepare('INSERT INTO aulas (turma_id, data_aula, hora_inicio, hora_fim) VALUES (?, ?, ?, ?)');
        $inserir->execute([$turmaId, $data, $inicio, $fim]);
        responder(['mensagem' => 'Aula adicionada ao horário.'], 201);
    }

    if ($acao === 'guardar_presencas') {
        $aulaId = filter_var($dados['aula_id'] ?? null, FILTER_VALIDATE_INT);
        $presencas = $dados['presencas'] ?? [];
        if (!$aulaId || !is_array($presencas) || count($presencas) > 500) {
            erro('A chamada enviada é inválida.');
        }
        $aula = $pdo->prepare('SELECT turma_id FROM aulas WHERE id = ?');
        $aula->execute([$aulaId]);
        $turmaId = $aula->fetchColumn();
        if (!$turmaId) {
            erro('A aula selecionada não existe.', 404);
        }
        $contagemFormandos = $pdo->prepare('SELECT COUNT(*) FROM formandos WHERE turma_id = ?');
        $contagemFormandos->execute([$turmaId]);
        if (count($presencas) !== (int) $contagemFormandos->fetchColumn()) {
            erro('Registe o estado de assiduidade de todos os formandos antes de guardar a chamada.');
        }
        $guardar = $pdo->prepare(
            'INSERT INTO presencas (aula_id, formando_id, estado) VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE estado = VALUES(estado)'
        );
        $formandosRegistados = [];
        $pdo->beginTransaction();
        try {
            foreach ($presencas as $presenca) {
                if (!is_array($presenca)) {
                    erro('Um registo de presença é inválido.');
                }
                $formandoId = filter_var($presenca['formando_id'] ?? null, FILTER_VALIDATE_INT);
                $estado = $presenca['estado'] ?? '';
                if (!$formandoId || !in_array($estado, ['Presente', 'Falta', 'Atraso'], true)) {
                    erro('Selecione uma presença válida para cada formando.');
                }
                if (isset($formandosRegistados[$formandoId])) {
                    erro('Cada formando deve constar apenas uma vez na chamada.');
                }
                $formandosRegistados[$formandoId] = true;
                $pertence = $pdo->prepare('SELECT COUNT(*) FROM formandos WHERE id = ? AND turma_id = ?');
                $pertence->execute([$formandoId, $turmaId]);
                if (!(int) $pertence->fetchColumn()) {
                    erro('Um formando não pertence à turma desta aula.');
                }
                $guardar->execute([$aulaId, $formandoId, $estado]);
            }
            $pdo->prepare('UPDATE aulas SET estado = \'Concluída\' WHERE id = ?')->execute([$aulaId]);
            $pdo->commit();
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
        responder(['mensagem' => 'Chamada guardada com sucesso.']);
    }

    erro('A ação solicitada não existe.', 404);
} catch (PDOException $exception) {
    error_log('Erro de base de dados na gestão de assiduidade: ' . $exception->getMessage());
    responder(['erro' => 'Não foi possível guardar os dados. Confirme se o MySQL está ativo e se as credenciais da base de dados estão corretas.'], 500);
} catch (Throwable $exception) {
    error_log('Erro na gestão de assiduidade: ' . $exception->getMessage());
    responder(['erro' => 'Ocorreu um erro ao processar o pedido. Tente novamente.'], 500);
}
