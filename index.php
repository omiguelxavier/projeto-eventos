<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/eventos.php';

$proximoEvento   = buscarProximoEvento();
$eventosFuturos  = buscarEventosFuturos();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cronograma de Eventos</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="topo">
    <div class="container">
        <a href="index.php"><strong>📅 Cronograma de Eventos</strong></a>
        <nav>
            <?php if (isLogado()): ?>
                Olá, <?= htmlspecialchars(nomeUsuarioLogado()) ?>
                <?php if (isAdmin()): ?>
                    <span class="badge-admin">admin</span>
                    <a href="admin/dashboard.php">Painel Admin</a>
                <?php else: ?>
                    <span class="badge-visitante">visitante</span>
                <?php endif; ?>
                <a href="admin/logout.php">Sair</a>
            <?php else: ?>
                <a href="admin/login.php">Entrar</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<div class="container">

    <!-- Banner Dinâmico -->
    <?php if ($proximoEvento): ?>
        <section class="banner">
            <span class="tag">Próximo evento</span>
            <h2><?= htmlspecialchars($proximoEvento['nome']) ?></h2>
            <div class="detalhes">
                <span>🗓️ <?= date('d/m/Y', strtotime($proximoEvento['data_evento'])) ?></span>
                <span>⏰ <?= date('H:i', strtotime($proximoEvento['hora_evento'])) ?></span>
                <span>📍 <?= htmlspecialchars($proximoEvento['local']) ?></span>
            </div>
            <p id="banner-data-alvo"
               data-alvo="<?= $proximoEvento['data_evento'] ?>T<?= $proximoEvento['hora_evento'] ?>"
               data-id="<?= $proximoEvento['id'] ?>"
               class="contagem">
            </p>
            <p id="banner-contagem" class="contagem">Calculando...</p>
        </section>
    <?php else: ?>
        <section class="banner vazio">
            <h2>Nenhum evento agendado por enquanto</h2>
            <p>Volte em breve para ver as próximas novidades.</p>
        </section>
    <?php endif; ?>

    <!-- Cronograma -->
    <section class="cronograma">
        <h3>Todos os próximos eventos</h3>

        <?php if (empty($eventosFuturos)): ?>
            <p>Nenhum evento futuro cadastrado.</p>
        <?php else: ?>
            <div class="tabela-responsiva">
                <table>
                    <thead>
                        <tr>
                            <th>Evento</th>
                            <th>Data</th>
                            <th>Hora</th>
                            <th>Local</th>
                            <th>Descrição</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($eventosFuturos as $evento): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($evento['nome']) ?></strong></td>
                                <td><?= date('d/m/Y', strtotime($evento['data_evento'])) ?></td>
                                <td><?= date('H:i', strtotime($evento['hora_evento'])) ?></td>
                                <td><?= htmlspecialchars($evento['local']) ?></td>
                                <td><?= htmlspecialchars($evento['descricao']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <p style="margin-top:24px; font-size:13px; color:#64748b;">
        API pública (JSON): <a href="api/eventos.php" target="_blank">/api/eventos.php</a>
    </p>

</div>

<script src="assets/js/banner.js"></script>
</body>
</html>
