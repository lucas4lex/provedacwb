<? include ("include/cabeca.php"); ?>

<p>Para registrar seu domínio com a extensão .br, acesse o <a href="https://registro.br/" target="_blank"><b>Registro.br</b></a>, plataforma oficial responsável pelo registro de domínios brasileiros.</p>

<?php
date_default_timezone_set('America/Sao_Paulo');

$dominio = "";
$resultado = "";
$status = "";
$link = "";

if (isset($_POST["dominio"])) {

    $dominio = trim($_POST["dominio"]);

    // Remove http://, https://, www. e caminhos
    $dominio = preg_replace('~^https?://~i', '', $dominio);
    $dominio = preg_replace('~^www\.~i', '', $dominio);
    $dominio = preg_replace('~/.*$~', '', $dominio);

    $dominio = strtolower(trim($dominio));

    // Validação básica do domínio
    if (
        empty($dominio) ||
        !preg_match('/^[a-z0-9.-]+\.[a-z]{2,}$/i', $dominio) ||
        strpos($dominio, '..') !== false
    ) {

        $status = "Digite um domínio válido.";

    } else {

        // Define o servidor RDAP
        $extensao = strtolower(substr(strrchr($dominio, "."), 1));

        if ($extensao == "br") {
            $url = "https://rdap.registro.br/domain/" . rawurlencode($dominio);
        } else {
            $url = "https://rdap.org/domain/" . rawurlencode($dominio);
        }

        // Consulta RDAP
        $contexto = stream_context_create(array(
            "http" => array(
                "method" => "GET",
                "timeout" => 15,
                "ignore_errors" => true,
                "header" => "User-Agent: ProvedorCWB-Dominio/1.0\r\n"
            )
        ));

        $resposta = @file_get_contents($url, false, $contexto);

        $codigo = 0;

        if (isset($http_response_header[0])) {
            if (preg_match('/\s([0-9]{3})\s/', $http_response_header[0], $matches)) {
                $codigo = (int)$matches[1];
            }
        }

        if ($codigo == 200) {

            $status = "Este domínio já está registrado.";
            $resultado = "REGISTRADO";

        } elseif ($codigo == 404) {

            $status = "O domínio não foi encontrado no RDAP. Ele pode estar disponível para registro.";
            $resultado = "POSSIVELMENTE DISPONÍVEL";

        } else {

            $status = "Não foi possível consultar o domínio no momento. Tente novamente mais tarde.";
            $resultado = "ERRO NA CONSULTA";

        }
    }
}
?>

<h1>Consulte seu Domínio</h1>
<hr>

<p>
    Consulte se um domínio está registrado na internet. Escolha o nome
    ideal para seu site e verifique as informações disponíveis.
</p>

<form method="post" action="dominio.php">

    <table width="100%" cellpadding="8" cellspacing="0">
        <tr>
            <td bgcolor="#C0FFC0">
                <b>Digite o domínio desejado:</b>
            </td>
        </tr>

        <tr>
            <td>
                <input
                    type="text"
                    name="dominio"
                    value="<?php echo htmlspecialchars($dominio, ENT_QUOTES, 'UTF-8'); ?>"
                    placeholder="exemplo.com.br"
                    style="width:100%; padding:10px; box-sizing:border-box;"
                    required
                >
            </td>
        </tr>

        <tr>
            <td>
                <input
                    type="submit"
                    value="CONSULTAR DOMÍNIO"
                    style="background:#80FF80; border:1px solid #008000; padding:10px 20px; cursor:pointer;"
                >
            </td>
        </tr>
    </table>

</form>

<?php if (!empty($status)) { ?>

    <hr>

    <table width="100%" cellpadding="10" cellspacing="0" border="1">

        <tr bgcolor="#C0FFC0">
            <td>
                <b>RESULTADO DA CONSULTA</b>
            </td>
        </tr>

        <tr>
            <td>
                <b>Domínio:</b>
                <?php echo htmlspecialchars($dominio, ENT_QUOTES, 'UTF-8'); ?>
                <br><br>

                <b>Status:</b>
                <?php echo htmlspecialchars($resultado, ENT_QUOTES, 'UTF-8'); ?>
                <br><br>

                <?php echo htmlspecialchars($status, ENT_QUOTES, 'UTF-8'); ?>

            </td>
        </tr>

    </table>

    <p>
        <a href="dominio.php">Consultar outro domínio</a>
    </p>

<?php } ?>

<hr>

<h2>Como funciona a consulta?</h2>

<p>
    A consulta utiliza o protocolo RDAP (Registration Data Access Protocol)
    para verificar informações públicas sobre o registro do domínio.
</p>

<p>
    <b>Importante:</b> um domínio não encontrado no RDAP pode estar disponível,
    mas isso não garante que ele possa ser registrado. A disponibilidade
    definitiva deve ser confirmada diretamente com o registrador responsável.
</p>

<? include ("include/rodape.php"); ?>
