<?php
// Compatibility test for PHP 5.6
echo '<!DOCTYPE html>';
echo '<html lang="pt-BR">';
echo '<head>';
echo '  <meta charset="UTF-8">';
echo '  <meta name="viewport" content="width=device-width, initial-scale=1">';
echo '  <title>PHP 5.6 no Vercel</title>';
echo '</head>';
echo '<body>';
echo '  <h1>PHP 5.6 está executando!</h1>';
echo '  <p>Este projeto foi publicado usando GitHub + Vercel Containers.</p>';
echo '  <p>Versão do PHP: ' . PHP_VERSION . '</p>';
echo '  <p>Data do servidor: ' . date('d/m/Y H:i:s') . '</p>';
echo '</body>';
echo '</html>';
?>
