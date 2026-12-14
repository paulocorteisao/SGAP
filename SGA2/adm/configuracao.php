<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../style/configuracao.css">
</head>

<body>
    <div class="dashboard">
        <?php
        require __DIR__ . "/../components/adm/side_bar_adm.php"
        ?>

        <div class="workspace">
            <?php
            require __DIR__ . "/../components/adm/header.php"
            ?>

            <main class="main">
                <div class="breadcrumb">
                    Início/Administrador/Configurações do sistema
                </div>

                <div class="page-heading">
                    <div>
                        <h1>Configurações do sistema</h1>

                        <p>Organize e personalize as informações do seu sistema.</p>
                    </div>

                    <button class="btn-save">Guardar alterações</button>
                </div>

                <div class="definicoes-container">
                    <aside class="definicoes-menu">
                        <h3>Configurações</h3>
                        <button class="selected" data-section="instituicao">Informações da instituição</button>

                        <button data-section="identidade">Identidade Visual</button>
                        <button data-section="perfis">Gestão de perfis</button>
                        <button data-section="permissoes">Permissões</button>
                        <button data-section="notificacoes">Notificações</button>
                        <button data-section="seguranca">Segurança</button>
                        <button data-section="preferencias">Preferêcias gerais</button>
                    </aside>

                    <section class="definicoes-content" id="definicoescontent">
                        <div class="content-section active" id="instituicao">
                            <h2>Informações da instituição</h2>

                            <form action="">
                                <div class="form-group">
                                    <label for="Nome">Nome da instituição</label>

                                    <input type="text" placeholder="Nome da instituição">
                                </div>

                                <div class="form-group">
                                    <label for="email">Email institucional</label>

                                    <input type="email" placeholder="email@gmail.ao">
                                </div>

                                <div class="form-group">
                                    <label for="contacto">Contacto</label>
                                    <input type="tel" placeholder="+244 900 222 210">
                                </div>

                                <div class="form-group">
                                    <label for="morada">Mordada</label>
                                    <input type="text" placeholder="Endereço da instituição">
                                </div>

                                <small>As alterações serão aplicadas à instituição após guardar.</small>
                            </form>
                        </div>

                        <div class="content-section" id="identidade">
                            <h2>Identidade Visual</h2>
                            <p>Personalize a aparência do sistema.</p>
                        </div>

                        <div class="content-section" id="perfis">
                            <h2>Gestão de perfis</h2>
                            <p>Organize os perfis dos utilizadores.</p>
                        </div>

                        <div class="content-section" id="permissoes">
                            <h2>Permissões</h2>
                            <p>Defina as permissões de acesso.</p>

                        </div>

                        <div class="content-section" id="notificacoes">
                            <h2>Notificações</h2>
                            <p>Configure as notificações do sistema.</p>
                        </div>

                        <div class="content-section" id="seguranca">
                            <h2>Segurança</h2>

                            <p>Gerencie as opções de segurança.</p>

                        </div>

                        <div class="content-section" id="preferencias">
                            <h2>Preferências gerais</h2>
                            <p>Personalize as preferências gerais.</p>
                        </div>

                    </section>
                </div>
            </main>
        </div>
    </div>
</body>

</html>
<script src="configuracao.js"></script>