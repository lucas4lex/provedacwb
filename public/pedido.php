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

<h2><?php echo $plano; ?></h2>
<h3><?php echo $valor; ?>/MÊS</h3>

<form method="post" action="pedido.php?id=<?php echo $id; ?>">

    <input type="hidden" name="id" value="<?php echo $id; ?>">

    <h3>Dados do cliente</h3>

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

    <hr>

    <h3>Resumo do pedido</h3>

    <p>Plano: <b><?php echo $plano; ?></b></p>
    <p>Mensalidade: <b><?php echo $valor; ?></b></p>

    <button type="submit" name="enviar"
    class="btn btn-success btn-lg btn-block">
        SOLICITAR CONTRATAÇÃO
    </button>

</form>

<?php } ?>
<? include ("include/rodape.php"); ?>
