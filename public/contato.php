<? include ("include/cabeca.php"); ?>

<h2>Fale Conosco</h2>
<hr>

<p>
Entre em contato conosco! Preencha o formulário abaixo com seus dados
e sua mensagem. Nossa equipe retornará assim que possível.
</p>

<table width="100%" cellpadding="10" cellspacing="0">
<tr>

    <!-- FORMULÁRIO -->
    <td width="70%" valign="top">

        <form method="post" action="index.php">

            <table width="100%" cellpadding="8" cellspacing="0">

                <tr bgcolor="#C0FFC0">
                    <td colspan="2"><b>FORMULÁRIO DE CONTATO</b></td>
                </tr>

                <tr>
                    <td width="30%"><b>Nome:</b></td>
                    <td>
                        <input type="text" name="nome" class="form-control"
                        placeholder="Digite seu nome" required>
                    </td>
                </tr>

                <tr>
                    <td><b>E-mail:</b></td>
                    <td>
                        <input type="email" name="email" class="form-control"
                        placeholder="Digite seu e-mail" required>
                    </td>
                </tr>

                <tr>
                    <td><b>Telefone:</b></td>
                    <td>
                        <input type="text" name="telefone" class="form-control"
                        placeholder="(00) 00000-0000">
                    </td>
                </tr>

                <tr>
                    <td><b>Assunto:</b></td>
                    <td>
                        <select name="assunto" class="form-control" required>
                            <option value="">Selecione um assunto</option>
                            <option value="Informações">Informações</option>
                            <option value="Orçamento">Orçamento</option>
                            <option value="Suporte">Suporte</option>
                            <option value="Parcerias">Parcerias</option>
                            <option value="Outros">Outros</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td valign="top"><b>Mensagem:</b></td>
                    <td>
                        <textarea name="mensagem" class="form-control"
                        rows="6" placeholder="Digite sua mensagem..."
                        required></textarea>
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <input type="checkbox" name="privacidade" value="1" required>
                        Li e concordo com a política de privacidade.
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <button type="submit" class="btn btn-success btn-lg">
                            ENVIAR MENSAGEM
                        </button>
                        <button type="reset" class="btn btn-default btn-lg">
                            LIMPAR
                        </button>
                    </td>
                </tr>

            </table>

        </form>

    </td>

    <!-- MSN OFFLINE -->
    <td width="30%" valign="top" align="center">

        <img src="css/live-offline.jpg" border="0" width="100%" alt="MSN Offline">

        <h3>Infelizmente, estamos offline!</h3>

        <p>
            No momento, nossa equipe não está disponível para atendimento
            online pelo MSN.
        </p>

        <p>
            Mas não se preocupe! Envie sua mensagem pelo formulário ao lado.
            Retornaremos assim que possível.
        </p>

    </td>

</tr>
</table>
<? include ("include/rodape.php"); ?>
