<?php
/**
 * setup_admin.php
 *
 * Execute este arquivo UMA VEZ pelo navegador (ou via CLI: php setup_admin.php)
 * para criar o usuário administrador inicial.
 * Depois de usá-lo, é recomendável apagar este arquivo do servidor.
 */

require_once __DIR__ . '/includes/db.php';

$usuario = 'admin';
$senha   = 'admin123'; // troque por uma senha forte antes de usar em produção
$tipo    = 'admin';

$pdo = getConexao();

$stmt = $pdo->prepare("SELECT id FROM usuarios WHERE usuario = :usuario");
$stmt->execute(['usuario' => $usuario]);

if ($stmt->fetch()) {
    echo "O usuário '$usuario' já existe. Nada foi alterado.";
    exit;
}

$hash = password_hash($senha, PASSWORD_DEFAULT);

$stmt = $pdo->prepare(
    "INSERT INTO usuarios (usuario, senha, tipo) VALUES (:usuario, :senha, :tipo)"
);
$stmt->execute([
    'usuario' => $usuario,
    'senha'   => $hash,
    'tipo'    => $tipo,
]);

echo "Usuário admin criado com sucesso!<br>";
echo "Login: $usuario<br>";
echo "Senha: $senha<br>";
echo "<strong>Apague este arquivo (setup_admin.php) agora por segurança.</strong>";
