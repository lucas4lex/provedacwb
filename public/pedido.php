<? include ("include/cabeca.php"); ?>

<?php
$id = isset($_GET['id']) ? $_GET['id'] : '';

if ($id == "01") {
    $plano = "Plano Básico";
    $valor = "R$ 600,00";
}
elseif ($id == "02") {
    $plano = "Plano Multi";
    $valor = "R$ 800,00";
}
elseif ($id == "03") {
    $plano = "Plano Mega";
    $valor = "R$ 1.000,00";
}
else {
    $plano = "";
    $valor = "";
}
?>

<?php if ($plano == "") { ?>

<h1>404 NÃO ENCONTRADO</h1>
<hr>
<p>Plano não cadastrado!</p>

<?php } else { ?>

<h1>Solicitar contratação</h1>
<hr>

<form method="post" action="pedido.php?id=<?php echo $id; ?>">

<input type="hidden" name="id" value="<?php echo $id; ?>">

<table width="100%" cellpadding="10" cellspacing="0" border="0">

<tr>
    <td width="65%" valign="top">

        <h3>Dados do cliente</h3>
        <hr>

        <label>Nome completo:</label>
        <input type="text" name="nome" class="form-control" required>

        <br>

        <label>Empresa:</label>
        <input type="text" name="empresa" class="form-control">

        <br>

        <label>E-mail:</label>
        <input type="email" name="email" class="form-control" required>

        <br>

        <label>Telefone / WhatsApp:</label>
        <input type="text" name="telefone" class="form-control" required>

        <hr>

        <h3>Informações do projeto</h3>
        <hr>

        <label>Domínio desejado:</label>
        <input type="text" name="dominio" class="form-control"
        placeholder="www.suaempresa.com.br">

        <br>

        <label>Tipo de site:</label>
        <select name="tipo" class="form-control" required>
            <option value="">Selecione</option>
            <option value="Institucional">Institucional</option>
            <option value="Loja Virtual">Loja Virtual</option>
            <option value="HotSite">HotSite</option>
            <option value="Portal">Portal</option>
            <option value="Blog">Blog</option>
            <option value="Outro">Outro</option>
        </select>

        <br>

        <label>Descrição do projeto:</label>
        <textarea name="descricao" class="form-control"
        rows="5"></textarea>

        <br>

        <button type="submit" name="enviar"
        class="btn btn-success btn-lg btn-block">
            SOLICITAR CONTRATAÇÃO
        </button>

    </td>

    <td width="35%" valign="top">

        <table width="100%" cellpadding="10" cellspacing="0" border="1">

            <tr bgcolor="#C0FFC0">
                <td>
                    <b>RESUMO DO PEDIDO</b>
                </td>
            </tr>

            <tr>
                <td>
                    <h2><?php echo $plano; ?></h2>
                    <h3><?php echo $valor; ?>/MÊS</h3>

                    <hr>

                    <p><b>Plano:</b> <?php echo $plano; ?></p>

                    <p><b>Mensalidade:</b> <?php echo $valor; ?></p>

                    <p><b>Código:</b> <?php echo $id; ?></p>

                    <hr>

                    <p>
                        Sua solicitação será encaminhada para
                        nossa equipe comercial.
                    </p>
                </td>
            </tr>

        </table>

    </td>
</tr>

</table>

</form>

<?php } ?>

<? include ("include/rodape.php"); ?>
