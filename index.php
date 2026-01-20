<?php
// app.php (VERSAO PARA ALUNOS - SEM JS)
// Objetivo: alunos implementarem TODO o JavaScript por etapas.
// Single Page: Login -> Cadastro -> Estoque (com modal) + checklist de senha forte.
// Comando iniciar php: php -S localhost:8000
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Mini App - Login/Cadastro/Estoque (Single Page) - Sem JS</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #fafafa; }
        .container { max-width: 980px; margin: 0 auto; }
        .card { background: #fff; border: 1px solid #e5e5e5; border-radius: 10px; padding: 18px; }
        h1, h2 { margin: 0 0 12px 0; }
        .row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .row-3 { display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 12px; align-items: end; }
        label { display: block; font-size: 14px; margin-bottom: 6px; }
        input { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #cfcfcf; border-radius: 8px; }
        button { padding: 10px 12px; cursor: pointer; border: 1px solid #cfcfcf; border-radius: 8px; background: #f5f5f5; }
        button.primary { background: #111; color: #fff; border-color: #111; }
        button.link { background: transparent; border: none; color: #111; padding: 0; text-decoration: underline; }
        .mt { margin-top: 12px; }
        .mb { margin-bottom: 12px; }

        /* IMPORTANTE: hidden precisa vencer display do modalOverlay */
        .hidden { display: none !important; }

        .divider { height: 1px; background: #e5e5e5; margin: 16px 0; }

        .alert { padding: 12px; border-radius: 10px; border: 1px solid #cfcfcf; background: #f7f7f7; margin-bottom: 12px; }
        .alert.error { border-color: #cc0000; background: #ffecec; }
        .alert.success { border-color: #2e7d32; background: #e8f5e9; }

        .errorField { border: 2px solid #cc0000; background: #ffecec; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 10px; border-bottom: 1px solid #e5e5e5; text-align: left; }
        th { background: #fafafa; }

        .topbar { display: flex; justify-content: space-between; align-items: center; gap: 10px; margin-bottom: 12px; }
        .pill { font-size: 13px; padding: 6px 10px; border: 1px solid #e5e5e5; border-radius: 999px; background: #fff; }

        /* Checklist senha forte */
        .pwdBox { margin-top: 10px; padding: 12px; border: 1px solid #e5e5e5; border-radius: 10px; background: #fafafa; }
        .pwdTitle { font-size: 13px; margin: 0 0 8px 0; color: #333; }
        .pwdList { margin: 0; padding-left: 18px; font-size: 13px; color: #444; }
        .pwdList li { margin: 4px 0; }
        .pwdOk { color: #2e7d32; }
        .pwdNo { color: #cc0000; }

        /* Modal */
        .modalOverlay {
            position: fixed; inset: 0;
            background: rgba(0,0,0,0.5);
            display: flex; align-items: center; justify-content: center;
        }
        .modal {
            width: min(520px, 92vw);
            background: #fff;
            border-radius: 12px;
            padding: 16px;
            border: 1px solid #e5e5e5;
        }
        .modalFooter { display: flex; justify-content: flex-end; gap: 10px; margin-top: 14px; }
    </style>
</head>
<body>
<div class="container">
    <div class="topbar">
        <div>
            <h1>Mini App (Single Page) - Sem JS</h1>
            <div class="pill">Login → Cadastro → Estoque</div>
        </div>
        <div>
            <!-- JS deve mostrar este botão apenas quando estiver na tela de estoque -->
            <button id="btnLogout" class="hidden" type="button" onclick="logout()">Sair</button>
        </div>
    </div>

    <!-- Alertas do sistema (JS controla) -->
    <div id="alertBox" class="alert hidden"></div>

    <!-- BLOCO 1: LOGIN -->
    <section id="viewLogin" class="card hidden">
        <h2>Login</h2>
        <div class="row">
            <div>
                <label for="loginEmail">Email</label>
                <input id="loginEmail" type="email" placeholder="ex: aluno@teste.com">
            </div>
            <div>
                <label for="loginSenha">Senha</label>
                <input id="loginSenha" type="password" placeholder="sua senha">
            </div>
        </div>

        <div class="mt">
            <button class="primary" type="button" onclick="fazerLogin()">Entrar</button>
            <button class="link" type="button" onclick="mostrarTela('cadastro')">Não tenho conta, cadastrar</button>
        </div>

        <div class="divider"></div>

        <div style="font-size:13px;color:#555">
            Dica: o cadastro fica salvo no navegador (localStorage). Para “zerar”, limpe o storage do site.
        </div>
    </section>

    <!-- BLOCO 2: CADASTRO -->
    <section id="viewCadastro" class="card">
        <h2>Cadastro</h2>
        <div class="row">
            <div>
                <label for="cadNome">Nome</label>
                <input id="cadNome" type="text" placeholder="ex: Maria">
            </div>
            <div>
                <label for="cadEmail">Email</label>
                <input id="cadEmail" type="email" placeholder="ex: maria@teste.com">
            </div>
        </div>

        <div class="row mt">
            <div>
                <label for="cadSenha">Senha</label>
                <input id="cadSenha" type="password" placeholder="mínimo 8 + requisitos abaixo">

                <!-- JS atualiza estas linhas (pwdOk/pwdNo) enquanto o aluno digita -->
                <div class="pwdBox">
                    <p class="pwdTitle"><strong>Senha forte precisa ter:</strong></p>
                    <ul class="pwdList">
                        <li id="chkLen" class="pwdNo">Mínimo 8 caracteres</li>
                        <li id="chkUpper" class="pwdNo">1 letra maiúscula (A-Z)</li>
                        <li id="chkLower" class="pwdNo">1 letra minúscula (a-z)</li>
                        <li id="chkNum" class="pwdNo">1 número (0-9)</li>
                        <li id="chkSpec" class="pwdNo">1 caractere especial (!@#$...)</li>
                    </ul>
                </div>
            </div>

            <div>
                <label for="cadSenha2">Confirmar senha</label>
                <input id="cadSenha2" type="password" placeholder="repita a senha">
            </div>
        </div>

        <div class="mt">
            <button class="primary" type="button" onclick="cadastrar()">Cadastrar</button>
            <button class="link" type="button" onclick="mostrarTela('login')">Voltar para login</button>
        </div>
    </section>

    <!-- BLOCO 3: ESTOQUE -->
    <section id="viewEstoque" class="card hidden">
        <h2>Estoque</h2>

        <div class="mb" style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
            <span class="pill">Usuário: <strong id="usuarioLogado">-</strong></span>
            <span class="pill">Itens: <strong id="totalItens">0</strong></span>
        </div>

        <div class="row-3">
            <div>
                <label for="prodNome">Produto</label>
                <input id="prodNome" type="text" placeholder="ex: Teclado">
            </div>
            <div>
                <label for="prodQtd">Quantidade</label>
                <input id="prodQtd" type="number" min="1" placeholder="ex: 5">
            </div>
            <div>
                <button class="primary" type="button" onclick="adicionarProduto()">Adicionar</button>
            </div>
        </div>

        <table>
            <thead>
            <tr>
                <th>Produto</th>
                <th>Qtd</th>
                <th>Ações</th>
            </tr>
            </thead>
            <tbody id="tbodyEstoque">
            <!-- JS vai renderizar as linhas aqui -->
            </tbody>
        </table>
    </section>
</div>

<!-- MODAL CONFIRMAÇÃO -->
<div id="modalOverlay" class="modalOverlay hidden" aria-hidden="true">
    <div class="modal" role="dialog" aria-modal="true">
        <h3 id="modalTitulo">Confirmar</h3>
        <p id="modalTexto">Tem certeza?</p>
        <div class="modalFooter">
            <button type="button" onclick="fecharModal()">Não</button>
            <button id="btnModalSim" class="primary" type="button">Sim</button>
        </div>
    </div>
</div>

<script>

    // primeira etapa
    const LS_USER = "miniapp_user";
    const LS_SESSION = "miniapp_session";
    const LS_ESTOQUE = "miniapp_estoque";

    let modalConfirmation = null;

    function showAlert(type, msg) {
        const box = document.getElementById("alertBox"); // puxando um id que está presente no hmtl
        box.classList.remove("hidden", "error", "success"); // removendo a classe hidden
        if (tpe === "error") box.classList.add("error");
        if (tpe === "success") box.classList.add("success");
        box.innerHTML = msg
    }

    function hideAlert() {
        const box = document.getElementById("alertBox");
        box.classList.add("hidden");
        box.innerText = "";
        box.classList.remove("error", "success");
    }

    function markError(id) {
        document.getElementById(id).classList.add("errorField");
    }

    function clearFieldErrors(ids) {
        ids.forEach(id => document.getElementById(id).classList.remove("errorField"));
    }

    // segunda etapa
    function mostrarTela(tela) {
        hideAlert();

        document.getElementById("viewLogin").classList.add("hidden");
        document.getElementById("viewCadastro").classList.add("hidden");
        document.getElementById("viewEstoque").classList.add("hidden");

        if(tela === "login") document.getElementById("viewLogin").classList.remove("hidden");
        if(tela === "cadastro") document.getElementById("viewCadastro").classList.remove("hidden");
        if(tela === "estoque") document.getElementById("viewEstoque").classList.remove("hidden");

        document.getElementById("btnLogout").classList.toggle("hidden", tela !== "estoque");

        if(tela === "cadastro") atualizarChecklistSenha();
    }

    function setUser(user) {
        localStorage.setItem(LS_USER, JSON.stringify(user));
    }

    function getUser() {
        const raw = localStorage.getItem(LS_SESSION);
        return raw ? JSON.parse(raw) : null; // se raw conter algo, retornar a LS_SESSION (string) em JSON, senão retornar null
    }

</script>

<script>
    /*
    ===========================================================
      MINI APP (SINGLE PAGE) - GUIA PARA IMPLEMENTAR O JS
    ===========================================================

    REGRAS DO PROJETO:
    - Começa na tela LOGIN (viewLogin).
    - Pode ir para CADASTRO (viewCadastro).
    - Cadastro salva {nome,email,senha} no localStorage.
    - Login compara email/senha com o cadastro salvo.
    - Ao logar, mostra ESTOQUE (viewEstoque).
    - Estoque lista produtos (localStorage), permite adicionar e remover.
    - Remover deve abrir MODAL com confirmação (Sim/Não).
    - Senha do cadastro deve ser "forte" e atualizar o checklist em tempo real.

    -----------------------------------------------------------
    ETAPA 1) CONSTANTES E ESTADO
    -----------------------------------------------------------
    1. Crie as chaves do localStorage:
       const LS_USER = "miniapp_user";
       const LS_SESSION = "miniapp_session";
       const LS_ESTOQUE = "miniapp_estoque";

    2. Crie uma variável para guardar a ação do modal:
       let modalConfirmAction = null;

    -----------------------------------------------------------
    ETAPA 2) FUNCOES DE ALERTA E ERRO VISUAL
    -----------------------------------------------------------
    Implemente:
    - function showAlert(type, msg) { ... }
      * remove .hidden do #alertBox
      * adiciona .error ou .success
      * escreve o texto

    - function hideAlert() { ... }
      * coloca .hidden, limpa texto e remove classes

    - function markError(id) { ... }
      * adiciona classe .errorField no input

    - function clearFieldErrors(idsArray) { ... }
      * remove .errorField de cada id da lista

    -----------------------------------------------------------
    ETAPA 3) TROCAR TELAS (SPA)
    -----------------------------------------------------------
    Implemente:
    - function mostrarTela(tela) { ... }

    Regras:
    - Esconder: viewLogin, viewCadastro, viewEstoque (adicionar .hidden em todos)
    - Mostrar só um:
      * tela === "login"    -> remove .hidden do #viewLogin
      * tela === "cadastro" -> remove .hidden do #viewCadastro
      * tela === "estoque"  -> remove .hidden do #viewEstoque

    - Botão sair:
      * mostrar somente no estoque:
        document.getElementById("btnLogout").classList.toggle("hidden", tela !== "estoque");

    DICA:
    - Sempre chamar hideAlert() ao trocar de tela.

    -----------------------------------------------------------
    ETAPA 4) FUNCOES DE LOCALSTORAGE (USER E SESSION)
    -----------------------------------------------------------
    Implemente:
    - function setUser(userObj) { localStorage.setItem(LS_USER, JSON.stringify(userObj)); }
    - function getUser() { ... JSON.parse(...) ... }
    - function setSession(sessObj) { ... }
    - function getSession() { ... }
    - function clearSession() { localStorage.removeItem(LS_SESSION); }

    -----------------------------------------------------------
    ETAPA 5) SENHA FORTE (CHECKLIST)
    -----------------------------------------------------------
    1) Crie:
    - function validarSenhaForte(senha) {
        return {
          len:  senha.length >= 8,
          upper: /[A-Z]/.test(senha),
          lower: /[a-z]/.test(senha),
          num:   /[0-9]/.test(senha),
          spec:  /[^A-Za-z0-9]/.test(senha)
        };
      }

    2) Crie:
    - function setCheck(id, ok) {
        // Pega o <li> e alterna classes: pwdOk / pwdNo
      }

    3) Crie:
    - function atualizarChecklistSenha() {
        // Lê cadSenha.value
        // Atualiza chkLen, chkUpper, chkLower, chkNum, chkSpec
        // Retorna true somente se todas regras forem true
      }

    4) Adicione evento (depois que a pagina carregar):
    - document.getElementById("cadSenha").addEventListener("input", atualizarChecklistSenha);

    -----------------------------------------------------------
    ETAPA 6) CADASTRO (VALIDAR ANTES)
    -----------------------------------------------------------
    Implemente:
    - function cadastrar() { ... }

    Validações:
    - nome: minimo 2 caracteres
    - email: tem "@" e tamanho minimo
    - senha forte: atualizarChecklistSenha() precisa retornar true
    - confirmar senha: cadSenha2 deve ser igual a cadSenha

    Se falhar:
    - marcar campos com erro
    - showAlert("error", "mensagem...")

    Se ok:
    - setUser({nome,email,senha})
    - showAlert("success", "Cadastro realizado...")
    - mostrarTela("login")
    - preencher loginEmail com o email cadastrado
    - limpar campos de senha e atualizar checklist

    -----------------------------------------------------------
    ETAPA 7) LOGIN
    -----------------------------------------------------------
    Implemente:
    - function fazerLogin() { ... }

    Validações:
    - loginEmail preenchido e com "@"
    - loginSenha preenchido

    Regras:
    - Se nao existir usuario cadastrado: showAlert("error","Nenhum cadastro encontrado")
    - Se email/senha nao bater: showAlert("error","Email ou senha inválidos")
    - Se bater:
      * setSession({email: user.email})
      * iniciarEstoque()
      * mostrarTela("estoque")

    -----------------------------------------------------------
    ETAPA 8) LOGOUT
    -----------------------------------------------------------
    Implemente:
    - function logout() {
        clearSession();
        showAlert("success", "Você saiu do sistema.");
        mostrarTela("login");
      }

    -----------------------------------------------------------
    ETAPA 9) ESTOQUE (STORAGE + RENDER)
    -----------------------------------------------------------
    1) Crie:
    - function getEstoque() { ... retorna array ... }
    - function setEstoque(items) { ... }

    2) Crie:
    - function iniciarEstoque() {
        // Pegar user e preencher #usuarioLogado
        // Se estoque vazio, criar lista inicial (Mouse/Teclado/Cabo HDMI)
        // renderEstoque()
      }

    3) Crie:
    - function renderEstoque() {
        // Pegar itens do storage
        // Atualizar #totalItens
        // Preencher #tbodyEstoque com <tr> para cada item
        // Botao remover chama pedirRemocao(id)
      }

    4) Crie:
    - function adicionarProduto() {
        // Validar prodNome (>=2) e prodQtd (>0)
        // Criar novo id
        // Adicionar no array e salvar
        // Limpar campos e renderizar
      }

    5) Crie:
    - function pedirRemocao(id) {
        // Achar item e abrirModal com callback para remover
      }

    6) Crie:
    - function removerProduto(id) {
        // Filtrar lista, salvar e renderizar
      }

    -----------------------------------------------------------
    ETAPA 10) MODAL (CONFIRMACAO)
    -----------------------------------------------------------
    Implemente:
    - function abrirModal(titulo, texto, onConfirm) {
        // setar #modalTitulo e #modalTexto
        // setar btnModalSim.onclick para executar onConfirm e fechar
        // abrir overlay removendo .hidden
      }

    - function fecharModal() {
        // fechar overlay (adicionar .hidden)
        // limpar modalConfirmAction
      }

    Opcional UX:
    - Fechar modal clicando fora:
      document.getElementById("modalOverlay").addEventListener("click", (e) => {
        if (e.target.id === "modalOverlay") fecharModal();
      });

    -----------------------------------------------------------
    ETAPA 11) ESCAPE HTML (SEGURANCA BASICA NO FRONT)
    -----------------------------------------------------------
    Implemente:
    - function escapeHtml(text) { ... replaceAll ... }
    Use ao renderizar o nome do produto na tabela.

    -----------------------------------------------------------
    ETAPA 12) BOOT (INICIALIZACAO)
    -----------------------------------------------------------
    Ao carregar:
    - Se existir sessao (getSession()):
        iniciarEstoque();
        mostrarTela("estoque");
      Senão:
        mostrarTela("login");

    ===========================================================
    FIM DO GUIA
    ===========================================================
    */
</script>
</body>
</html>
