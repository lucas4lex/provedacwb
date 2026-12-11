<? include ("include/cabeca.php"); ?>

<h1>Busca de Domínio</h1>
<hr>

<p>
    Encontre o domínio ideal para sua empresa ou projeto.
    Consulte a situação do registro e descubra se o endereço
    desejado está disponível na internet.
</p>

<?php
date_default_timezone_set('America/Sao_Paulo');

$dominio = "";
$resultado = "";
$mensagem = "";

if (isset($_POST['dominio'])) {

    $dominio = strtolower(trim($_POST['dominio']));
    $dominio = preg_replace('#^https?://#', '', $dominio);
    $dominio = preg_replace('#^www\.#', '', $dominio);
    $dominio = preg_replace('#[/\?#].*$#', '', $dominio);

    if (!preg_match('/^[a-z0-9.-]+\.[a-z]{2,}$/', $dominio) ||
        strpos($dominio, '..') !== false) {

        $resultado = "erro";
        $mensagem = "Digite um domínio válido.";

    } else {

        if (substr($dominio, -3) == ".br") {
            $url = "https://rdap.registro.br/domain/" . rawurlencode($dominio);
        } else {
            $url = "https://rdap.org/domain/" . rawurlencode($dominio);
        }

        $contexto = stream_context_create(array(
            "http" => array(
                "method" => "GET",
                "timeout" => 10,
                "ignore_errors" => true,
                "header" => "Accept: application/rdap+json\r\n"
            ),
            "ssl" => array(
                "verify_peer" => true,
                "verify_peer_name" => true
            )
        ));

        $resposta = @file_get_contents($url, false, $contexto);

        $codigo = 0;

        if (isset($http_response_header)) {
            foreach ($http_response_header as $cabecalho) {
                if (preg_match('/^HTTP\/[0-9.]+\s+([0-9]{3})/', $cabecalho, $parte)) {
                    $codigo = intval($parte[1]);
                }
            }
        }

        if ($codigo == 200) {
            $resultado = "registrado";
            $mensagem = "Este domínio já está registrado.";

        } elseif ($codigo == 404) {
            $resultado = "possivel";
            $mensagem = "O domínio não foi encontrado no RDAP. Confirme sua disponibilidade no registrador.";

        } else {
            $resultado = "erro";
            $mensagem = "Não foi possível realizar a consulta. Tente novamente mais tarde.";
        }
    }
}
?>

<form method="post" action="">

<table width="100%" cellpadding="8" cellspacing="1">

<tr bgcolor="#80FF80">
    <td colspan="2"><b>CONSULTAR DOMÍNIO</b></td>
</tr>

<tr bgcolor="#C0FFC0">
    <td width="30%">Digite o domínio:</td>
    <td>
        <input type="text" name="dominio"
        value="<? echo htmlspecialchars($dominio, ENT_QUOTES, 'UTF-8'); ?>"
        placeholder="exemplo.com.br"
        style="width:95%;padding:8px;" required>
    </td>
</tr>

<tr bgcolor="#80FF80">
    <td colspan="2" align="center">
        <input type="submit" value="PESQUISAR DOMÍNIO"
        style="padding:10px 25px;cursor:pointer;">
    </td>
</tr>

<? if ($resultado != "") { ?>

<tr bgcolor="#C0FFC0">
    <td colspan="2" align="center">

        <? if ($resultado == "possivel") { ?>
            <font color="green"><b>DOMÍNIO POSSIVELMENTE DISPONÍVEL!</b></font>

        <? } elseif ($resultado == "registrado") { ?>
            <font color="red"><b>DOMÍNIO REGISTRADO!</b></font>

        <? } else { ?>
            <font color="red"><b>ERRO NA CONSULTA!</b></font>
        <? } ?>

        <br><br>
        <? echo htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8'); ?>

        <? if ($resultado == "possivel" || $resultado == "registrado") { ?>
            <br><br>
            <? if (substr($dominio, -3) == ".br") { ?>
                <a href="https://registro.br/busca-dominio/"
                target="_blank">CONSULTAR NO REGISTRO.BR</a>
            <? } else { ?>
                <a href="https://lookup.icann.org/"
                target="_blank">CONSULTAR NA ICANN</a>
            <? } ?>
        <? } ?>

    </td>
</tr>

<? } ?>

</table>

</form>

<br>

<table width="100%" cellpadding="8">
<tr bgcolor="#C0FFC0">
    <td>
        <b>EXTENSÕES DE DOMÍNIOS</b>
        <p>
            .com.br - Comercial brasileiro<br>
            .com - Comercial internacional<br>
            .net - Serviços e tecnologia<br>
            .org - Organizações<br>
            .info - Informações
        </p>
    </td>
</tr>
</table>

<p>
    <small>
        A consulta utiliza informações RDAP. Um domínio não encontrado
        não significa necessariamente que esteja disponível para registro.
        A confirmação final deve ser feita diretamente com o registrador.
    </small>
</p>

<? include ("include/rodape.php"); ?>
