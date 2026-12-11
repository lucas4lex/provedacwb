<? include ("include/cabeca.php"); ?>
<?php
$ERROS = array();
$SUCESSO = false;

$NOME_CLIENTE = "";
$EMAIL = "";
$TELEFONE = "";
$EMPRESA = "";
$DOMINIO = "";
$TIPO_SITE = "";
$DESCRICAO = "";

if ($PLANO_VALIDO && isset($_POST["enviar"])) {

    $NOME_CLIENTE = trim($_POST["nome"]);
    $EMAIL = trim($_POST["email"]);
    $TELEFONE = trim($_POST["telefone"]);
    $EMPRESA = trim($_POST["empresa"]);
    $DOMINIO = trim($_POST["dominio"]);
    $TIPO_SITE = trim($_POST["tipo_site"]);
    $DESCRICAO = trim($_POST["descricao"]);

    if ($NOME_CLIENTE == "") {
        $ERROS[] = "Informe seu nome.";
    }

    if (!filter_var($EMAIL, FILTER_VALIDATE_EMAIL)) {
        $ERROS[] = "Informe um e-mail válido.";
    }

    if ($TELEFONE == "") {
        $ERROS[] = "Informe seu telefone.";
    }

    if (count($ERROS) == 0) {
        $SUCESSO = true;
    }
}

function campo($valor) {
    return htmlspecialchars($valor, ENT_QUOTES, "UTF-8");
}
?>

<?php if (!$PLANO_VALIDO) { ?>

    <h1>Plano não encontrado!</h1>
    <p>Não foi possível identificar o plano selecionado.</p>
    <a href="index.php">Voltar</a>

<?php } else { ?>

<h1>Solicitar contratação</h1>
<hr>

<p>Preencha o formulário abaixo para solicitar seu site pelo Provedor CWB.</p>

<table width="100%" border="1" cellpadding="10" cellspacing="0">
    <tr bgcolor="#C0FFC0">
        <td>
            <b>PLANO SELECIONADO</b>
        </td>
    </tr>
    <tr>
        <td>
            <h2><?php echo campo($NOME); ?></h2>
            <h3><?php echo campo($PRECO); ?>/MÊS</h3>
            <p>Identificação: <?php echo campo($ID); ?></p>
        </td>
    </tr>
</table>

<br>

<?php if ($SUCESSO) { ?>

    <h2>Solicitação validada!</h2>
    <p>Seus dados foram preenchidos corretamente.</p>
    <p>Plano: <b><?php echo campo($NOME); ?></b></p>
    <p>Cliente: <b><?php echo campo($NOME_CLIENTE); ?></b></p>
    <p>Agora é necessário integrar o envio ou armazenamento do pedido.</p>

<?php } else { ?>

    <?php if (count($ERROS) > 0) { ?>
        <div class="alert alert-danger">
            <b>Verifique os campos:</b>
            <ul>
                <?php foreach ($ERROS as $ERRO) { ?>
                    <li><?php echo campo($ERRO); ?></li>
                <?php } ?>
            </ul>
        </div>
    <?php } ?>

    <form method="post" action="pedido.php?id=<?php echo campo($ID); ?>">

        <h3>1. Dados do contratante</h3>

        <label>Nome completo *</label>
        <input type="text" name="nome" class="form-control"
        value="<?php echo campo($NOME_CLIENTE); ?>" required>

        <br>

        <label>Nome da empresa</label>
        <input type="text" name="empresa" class="form-control"
        value="<?php echo campo($EMPRESA); ?>">

        <br>

        <label>E-mail *</label>
        <input type="email" name="email" class="form-control"
        value="<?php echo campo($EMAIL); ?>" required>

        <br>

        <label>Telefone / WhatsApp *</label>
        <input type="text" name="telefone" class="form-control"
        value="<?php echo campo($TELEFONE); ?>" required>

        <hr>

        <h3>2. Informações do site</h3>

        <label>Domínio desejado</label>
        <input type="text" name="dominio" class="form-control"
        placeholder="www.suaempresa.com.br"
        value="<?php echo campo($DOMINIO); ?>">

        <br>

        <label>Qual tipo de site deseja criar?</label>
        <select name="tipo_site" class="form-control">
            <option value="">Selecione</option>
            <option value="Institucional">Site Institucional</option>
            <option value="Loja Virtual">Loja Virtual</option>
            <option value="HotSite">HotSite</option>
            <option value="Portal">Portal</option>
            <option value="Blog">Blog</option>
            <option value="Outro">Outro</option>
        </select>

        <br>

        <label>Descreva seu projeto</label>
        <textarea name="descricao" class="form-control"
        rows="5"><?php echo campo($DESCRICAO); ?></textarea>

        <hr>

        <h3>3. Confirmação</h3>

        <p>
            <label>
                <input type="checkbox" name="privacidade" value="1" required>
                Concordo com o tratamento dos meus dados para atendimento
                desta solicitação.
            </label>
        </p>

        <br>

        <button type="submit" name="enviar"
        class="btn btn-success btn-lg btn-block">
            ENVIAR SOLICITAÇÃO
        </button>

    </form>

    <p><small>* Campos obrigatórios.</small></p>

<?php } ?>

<?php } ?>
<? include ("include/rodape.php"); ?>
