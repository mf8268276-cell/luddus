
<?php
session_start();

if (
    !isset($_SESSION["usuario_id"]) ||
    !isset($_SESSION["usuario_tipo"]) ||
    $_SESSION["usuario_tipo"] !== "professor"
) {
    header("Location: login.html");
    exit;
}

$nome = htmlspecialchars(
    $_SESSION["usuario_nome"] ?? "Professor(a)",
    ENT_QUOTES,
    "UTF-8"
);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Área da Professora | Luddus</title>

<style>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: Arial, sans-serif;
    background: #f8f5fc;
    color: #49305f;
}

.layout {
    display: flex;
    min-height: 100vh;
}

/* MENU LATERAL */

.menu {
    width: 250px;
    flex-shrink: 0;
    background: #56317d;
    color: white;
    padding: 28px 16px;
}

.logo {
    text-align: center;
    font-size: 29px;
    font-weight: bold;
    letter-spacing: 3px;
    margin-bottom: 8px;
}

.menu-subtitulo {
    text-align: center;
    color: #e5d5f5;
    font-size: 12px;
    margin-bottom: 35px;
}

.menu button {
    display: block;
    width: 100%;
    padding: 14px;
    margin-bottom: 9px;
    border: none;
    border-radius: 11px;
    background: transparent;
    color: white;
    text-align: left;
    font-size: 14px;
    cursor: pointer;
}

.menu button:hover,
.menu button.ativo {
    background: #7952a1;
}

.menu .sair {
    margin-top: 35px;
    background: #442360;
}

/* CONTEÚDO */

.conteudo {
    flex: 1;
    min-width: 0;
    padding: 28px;
}

.topo {
    background: linear-gradient(135deg, #56317d, #8052a8);
    color: white;
    padding: 30px;
    border-radius: 20px;
    margin-bottom: 28px;
}

.topo .pequeno {
    font-size: 12px;
    letter-spacing: 1px;
    margin-bottom: 12px;
    color: #eadcf8;
}

.topo h1 {
    font-size: 27px;
    margin-bottom: 10px;
}

.topo p {
    color: #f0e6fa;
    line-height: 1.6;
}

.pagina {
    display: none;
}

.pagina.ativa {
    display: block;
}

.titulo-pagina {
    font-size: 23px;
    margin-bottom: 18px;
    color: #56317d;
}

/* CARTÕES */

.grade {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
}

.cartao {
    background: white;
    border-radius: 17px;
    padding: 23px;
    box-shadow: 0 3px 14px rgba(75, 40, 120, 0.07);
}

.cartao h3 {
    color: #7042a5;
    margin-bottom: 10px;
    font-size: 17px;
}

.cartao p {
    color: #777;
    font-size: 14px;
    line-height: 1.6;
}

.atalho {
    width: 100%;
    text-align: left;
    border: none;
    cursor: pointer;
    font-family: inherit;
}

.atalho:hover {
    transform: translateY(-3px);
    box-shadow: 0 7px 18px rgba(75, 40, 120, 0.13);
}

.icone {
    font-size: 29px;
    display: block;
    margin-bottom: 15px;
}

.cartao-grande {
    grid-column: 1 / -1;
}

/* TURMAS */

.turma {
    background: #faf7fd;
    border-left: 5px solid #8052a8;
    border-radius: 12px;
    padding: 18px;
    margin-top: 14px;
}

.turma h3 {
    color: #56317d;
    margin-bottom: 10px;
}

.turma p {
    margin-top: 6px;
}

/* RODAPÉ */

.rodape {
    text-align: center;
    color: #999;
    font-size: 12px;
    margin-top: 35px;
}

/* CELULAR */

@media (max-width: 700px) {
    .layout {
        flex-direction: column;
    }

    .menu {
        width: 100%;
        padding: 20px 12px;
    }

    .logo {
        font-size: 26px;
    }

    .menu-subtitulo {
        margin-bottom: 18px;
    }

    .menu button {
        display: inline-block;
        width: auto;
        padding: 11px 13px;
        margin: 3px;
        font-size: 13px;
    }

    .menu .sair {
        margin-top: 10px;
    }

    .conteudo {
        padding: 16px;
    }

    .topo {
        padding: 23px;
    }

    .topo h1 {
        font-size: 23px;
    }

    .grade {
        grid-template-columns: 1fr;
    }

    .cartao-grande {
        grid-column: auto;
    }
}
</style>
</head>

<body>

<div class="layout">

    <aside class="menu">

        <div class="logo">LUDDUS</div>

        <div class="menu-subtitulo">
            ÁREA DA PROFESSORA
        </div>

        <button class="ativo" onclick="abrirPagina('inicio', this)">
            🏠 Início
        </button>

        <button onclick="abrirPagina('turmas', this)">
            📚 Minhas turmas
        </button>

        <button onclick="abrirPagina('alunos', this)">
            👧 Meus alunos
        </button>

        <button onclick="abrirPagina('atividades', this)">
            ✏️ Atividades
        </button>

        <button onclick="abrirPagina('frequencia', this)">
            📅 Frequência
        </button>

        <button onclick="abrirPagina('acompanhamento', this)">
            📋 Acompanhamento pedagógico
        </button>
        
        <button onclick="abrirPagina('relatorios', this)">
         📊 Relatórios
        </button>

        <button class="sair"
            onclick="window.location.href='sair.php'">
            ↪ Sair da conta
        </button>

    </aside>

    <main class="conteudo">

        <header class="topo">
            <div class="pequeno">ÁREA DA PROFESSORA</div>

            <h1>Olá, <?= $nome ?>! 💜</h1>

            <p>
                Seu espaço de aprendizagem e acompanhamento.
                Organize suas turmas e acompanhe seus alunos.
            </p>
        </header>

        <!-- INÍCIO -->

        <section id="inicio" class="pagina ativa">

            <h2 class="titulo-pagina">Seu espaço de trabalho</h2>

            <div class="grade">

                <button class="cartao atalho"
                    onclick="abrirPorNome('turmas')">
                    <span class="icone">📚</span>
                    <h3>Minhas turmas</h3>
                    <p>Consulte as turmas vinculadas à sua conta.</p>
                </button>

                <button class="cartao atalho"
                    onclick="abrirPorNome('alunos')">
                    <span class="icone">👧</span>
                    <h3>Meus alunos</h3>
                    <p>Consulte os alunos das suas turmas.</p>
                </button>

                <button class="cartao atalho"
                    onclick="abrirPorNome('atividades')">
                    <span class="icone">✏️</span>
                    <h3>Atividades</h3>
                    <p>Espaço para organizar suas atividades.</p>
                </button>

                <button class="cartao atalho"
                    onclick="abrirPorNome('frequencia')">
                    <span class="icone">📅</span>
                    <h3>Frequência</h3>
                    <p>Espaço para acompanhamento da frequência.</p>
                </button>

                <button class="cartao atalho cartao-grande"
                    onclick="abrirPorNome('acompanhamento')">
                    <span class="icone">💜</span>
                    <h3>Acompanhamento pedagógico</h3>
                    <p>Acompanhamento do desenvolvimento dos alunos.</p>
                </button>

            </div>

        </section>

        <!-- TURMAS -->

        <section id="turmas" class="pagina">

            <h2 class="titulo-pagina">📚 Minhas turmas</h2>

            <div class="cartao">
                <h3>Turmas vinculadas à sua conta</h3>

                <div id="listaTurmas">
                    Carregando turmas...
                </div>
            </div>

        </section>

        <!-- ALUNOS -->

        <section id="alunos" class="pagina">

    <h2 class="titulo-pagina">👧 Meus alunos</h2>

    <div class="cartao">
        <h3>Matricular novo aluno</h3>

        <form id="formAlunoProfessor">

            <input type="text" id="nomeAlunoProfessor" name="nome"
                placeholder="Nome do aluno" required>

            <input type="date" name="nascimento">

            <input type="text" name="responsavel"
                placeholder="Nome do responsável" required>

            <input type="tel" name="telefone"
                placeholder="Telefone do responsável">

            <input type="text" name="escola"
                placeholder="Escola">

            <input type="text" name="serie"
                placeholder="Série">

            <select name="dificuldade">
                <option value="">Dificuldade</option>
                <option>Leitura</option>
                <option>Escrita</option>
                <option>Matemática</option>
                <option>Interpretação</option>
                <option>Atenção/concentração</option>
                <option>Outra</option>
            </select>

            <select name="nivel">
                <option value="">Nível</option>
                <option>Inicial</option>
                <option>Em desenvolvimento</option>
                <option>Consolidado</option>
            </select>

            <select name="turma_id" id="turmaAlunoProfessor" required>
                <option value="">Selecione a turma</option>
            </select>

            <textarea name="observacoes"
                placeholder="Observações pedagógicas"></textarea>

            <button type="submit">Cadastrar aluno</button>

        </form>
    </div>

    <div class="cartao">
        <h3>Alunos das minhas turmas</h3>
        <div id="listaAlunosProfessor">
            Carregando alunos...
        </div>
    </div>

</section>

        <!-- ATIVIDADES -->

        <section id="atividades" class="pagina">

    <h2 class="titulo-pagina">✏️ Atividades</h2>

    <div class="cartao">
        <h3>Criar atividade</h3>

        <form id="formAtividadeProfessor">
            <input type="text" name="titulo"
                placeholder="Título da atividade" required>

            <select name="turma_id" id="turmaAtividadeProfessor" required>
                <option value="">Selecione a turma</option>
            </select>

            <input type="text" name="componente"
                placeholder="Componente curricular">

            <input type="text" name="habilidade"
                placeholder="Habilidade trabalhada">, 
            
            <textarea name="enunciado"
                placeholder="Enunciado da atividade"></textarea>

            <textarea name="objetivo"
                placeholder="Objetivo da                aprendizagem"></textarea>

            <input type="date"                           name="data_atividade">

            <button type="submit">Salvar                 atividade</button>
            
        </form>
    </div>

    <div class="cartao">
        <h3>Atividades cadastradas</h3>
        <div id="listaAtividadesProfessor">
            Carregando atividades...
        </div>
    </div>
</section>

        <!-- FREQUÊNCIA -->
        
<section id="frequencia" class="pagina">

    <h2 class="titulo-pagina">📅 Frequência</h2>

    <div class="cartao">
        <h3>Registrar frequência</h3>

        <form id="formFrequenciaProfessor">
            <select id="turmaFrequenciaProfessor" name="turma_id" required>
                <option value="">Selecione a turma</option>
            </select>

            <select id="alunoFrequenciaProfessor" name="aluno_id" required>
                <option value="">Selecione o aluno</option>
            </select>

            <input type="date" name="data" required>

            <select name="situacao" required>
                <option value="">Situação</option>
                <option value="Presente">Presente</option>
                <option value="Falta">Falta</option>
                <option value="Justificada">Falta justificada</option>
            </select>

            <textarea name="observacao"
                placeholder="Observação (opcional)"></textarea>

            <button type="submit">Salvar frequência</button>
        </form>
    </div>

    <div class="cartao">
        <h3>Frequências registradas</h3>
        <div id="listaFrequenciaProfessor">
            Carregando...
        </div>
    </div>

</section>

        <!-- ACOMPANHAMENTO -->

        <section id="acompanhamento" class="pagina">

    <h2 class="titulo-pagina">
        📋 Acompanhamento pedagógico
    </h2>

    <div class="cartao">
        <h3>Novo registro pedagógico</h3>

        <form id="formAcompanhamentoProfessor">

            <select name="turma_id" id="turmaAcompanhamentoProfessor" required>
                <option value="">Selecione a turma</option>
            </select>

            <select name="aluno_id" id="alunoAcompanhamentoProfessor" required>
                <option value="">Selecione o aluno</option>
            </select>

            <input type="date" name="data_registro" required>

            <select name="categoria" required>
                <option value="">Categoria do acompanhamento</option>
                <option value="Aprendizagem">Aprendizagem</option>
                <option value="Leitura">Leitura</option>
                <option value="Escrita">Escrita</option>
                <option value="Matemática">Matemática</option>
                <option value="Comportamento">Comportamento</option>
                <option value="Desenvolvimento">Desenvolvimento</option>
                <option value="Outro">Outro</option>
            </select>

            <textarea name="descricao"
                placeholder="Descreva o desenvolvimento observado"
                required></textarea>

            <textarea name="estrategias"
                placeholder="Estratégias pedagógicas utilizadas"></textarea>

            <textarea name="observacoes"
                placeholder="Observações adicionais"></textarea>

            <button type="submit">
                Salvar acompanhamento
            </button>

        </form>
    </div>

    <div class="cartao">
        <h3>Registros pedagógicos</h3>

        <div id="listaAcompanhamentoProfessor">
            Carregando registros...
        </div>
    </div>

</section>

        <footer class="rodape">
            Luddus — Lugar de Aprender 💜
        </footer>

    </main>

</div>

<script>
    let alunoProfessorEmEdicao = null;

function abrirPagina(nome, botao) {

    document.querySelectorAll(".pagina").forEach(function(pagina) {
        pagina.classList.remove("ativa");
    });

    document.getElementById(nome).classList.add("ativa");

    document.querySelectorAll(".menu button").forEach(function(item) {
        item.classList.remove("ativo");
    });

    if (botao) {
        botao.classList.add("ativo");
    }

    if (nome === "turmas") {
        carregarTurmas();
    }

    
if (nome === "alunos") {
    carregarTurmas();
    carregarAlunosProfessor();
}

    if (nome === "atividades") {
    carregarTurmas();
    carregarAtividadesProfessor();
    }

     if (nome === "frequencia") {
        carregarTurmas();
         carregarFrequenciaProfessor();

     }
    if (nome === "acompanhamento") {
    carregarTurmas();
    carregarAcompanhamentosProfessor();
}

}
function abrirPorNome(nome) {

    const botoes = document.querySelectorAll(".menu button");

    const nomes = [
        "inicio",
        "turmas",
        "alunos",
        "atividades",
        "frequencia",
        "acompanhamento"
    ];

    const indice = nomes.indexOf(nome);

    if (indice >= 0) {
        abrirPagina(nome, botoes[indice]);
    }
}

async function carregarTurmas() {

    const lista = document.getElementById("listaTurmas");

    lista.textContent = "Carregando turmas...";

    try {

        const resposta = await fetch(
            "listar_turmas_professor.php",
            {
                credentials: "same-origin"
            }
        );

        const resultado = await resposta.json();

        if (!resposta.ok || !resultado.sucesso) {
            throw new Error(
                resultado.mensagem || "Erro ao carregar turmas."
            );
        }
const seletor = document.getElementById("turmaAlunoProfessor");
seletor.innerHTML = '<option value="">Selecione a turma</option>';

resultado.turmas.forEach(function(turma) {
    const opcao = document.createElement("option");
    opcao.value = turma.id;
    opcao.textContent = turma.nome;
    seletor.appendChild(opcao);
});
        const seletorFrequencia =
    document.getElementById("turmaFrequenciaProfessor");

seletorFrequencia.innerHTML =
    '<option value="">Selecione a turma</option>';

resultado.turmas.forEach(function(turma) {
    const opcaoFrequencia = document.createElement("option");
    opcaoFrequencia.value = turma.id;
    opcaoFrequencia.textContent = turma.nome;
    seletorFrequencia.appendChild(opcaoFrequencia);
});
        const seletorAcompanhamento =
    document.getElementById("turmaAcompanhamentoProfessor");

seletorAcompanhamento.innerHTML =
    '<option value="">Selecione a turma</option>';

resultado.turmas.forEach(function(turma) {
    const opcaoAcompanhamento = document.createElement("option");
    opcaoAcompanhamento.value = turma.id;
    opcaoAcompanhamento.textContent = turma.nome;
    seletorAcompanhamento.appendChild(opcaoAcompanhamento);
});
        
        const seletorAtividade =
    document.getElementById("turmaAtividadeProfessor");

seletorAtividade.innerHTML =
    '<option value="">Selecione a turma</option>';

resultado.turmas.forEach(function(turma) {
    const opcaoAtividade = document.createElement("option");
    opcaoAtividade.value = turma.id;
    opcaoAtividade.textContent = turma.nome;
    seletorAtividade.appendChild(opcaoAtividade);
});
        
        if (!resultado.turmas || resultado.turmas.length === 0) {
            lista.textContent =
                "Nenhuma turma vinculada à sua conta.";
            return;
        }

        lista.innerHTML = "";

        resultado.turmas.forEach(function(turma) {

            const card = document.createElement("div");
            card.className = "turma";

            const titulo = document.createElement("h3");
            titulo.textContent = turma.nome;

            const serie = document.createElement("p");
            serie.textContent =
                "Série: " + (turma.serie || "Não informada");

            const ano = document.createElement("p");
            ano.textContent =
                "Ano letivo: " + (turma.ano_letivo || "Não informado");

            const quantidade = document.createElement("p");
            quantidade.textContent =
                "Alunos ativos: " + turma.quantidade_alunos;

            card.append(titulo, serie, ano, quantidade);

            lista.appendChild(card);

        });

    } catch (erro) {

        console.error(erro);

        lista.textContent =
            "Não foi possível carregar suas turmas. Tente novamente.";

    }
    
}
    function editarAlunoProfessor(aluno) {
    const formulario = document.getElementById("formAlunoProfessor");

    alunoProfessorEmEdicao = aluno.id;

    Object.keys(aluno).forEach(function(campo) {
        const input = formulario.elements.namedItem(campo);
        if (input) input.value = aluno[campo] || "";
    });
        
formulario.elements.namedItem("nascimento").value =
    aluno.data_nascimento || "";
    formulario.querySelector('button[type="submit"]').textContent = "Salvar alterações";

    formulario.scrollIntoView({
        behavior: "smooth",
        block: "start"
    });
}
async function carregarAlunosProfessor() {
    const lista = document.getElementById("listaAlunosProfessor");

    lista.textContent = "Carregando alunos...";

    try {
        const resposta = await fetch("listar_alunos_professor.php", {
            credentials: "same-origin"
        });

        const resultado = await resposta.json();

        if (!resposta.ok || !resultado.sucesso) {
            throw new Error("Erro ao carregar alunos.");
        }

        if (!resultado.alunos || resultado.alunos.length === 0) {
            lista.textContent = "Nenhum aluno encontrado nas suas turmas.";
            return;
        }

        lista.innerHTML = "";

        resultado.alunos.forEach(function(aluno) {
            const card = document.createElement("div");
            card.className = "turma";

            const nome = document.createElement("h3");
            nome.textContent = aluno.nome;

            const turma = document.createElement("p");
            turma.textContent = "Turma: " + (aluno.turma_nome || "Não informada");

            const serie = document.createElement("p");
            serie.textContent = "Série: " + (aluno.serie || "Não informada");

            const nivel = document.createElement("p");
            nivel.textContent = "Nível: " + (aluno.nivel || "Não informado");

            card.append(nome, turma, serie, nivel);

const botao = document.createElement("button");
botao.textContent = "✏️ Editar aluno";
botao.onclick = function() {
    editarAlunoProfessor(aluno);
};
            
card.appendChild(botao);
            lista.appendChild(card);
        });

    } catch (erro) {
        console.error(erro);
        lista.textContent = "Não foi possível carregar os alunos.";
    }
}
    document.getElementById("formAlunoProfessor").addEventListener("submit", async function(event) {
    event.preventDefault();

    const dados = new FormData(this);
        if (alunoProfessorEmEdicao !== null) {
    dados.append("id", alunoProfessorEmEdicao);
}

    try {
        const resposta = await fetch(
    alunoProfessorEmEdicao !== null
        ? "editar_aluno_professor.php"
        : "salvar_aluno_professor.php",
    {
        method: "POST",
        body: dados,
        credentials: "same-origin"
    }
);

        const resultado = await resposta.json();

        if (!resposta.ok || !resultado.sucesso) {
            throw new Error(resultado.mensagem);
        }

        alert(resultado.mensagem);
        this.reset();
        alunoProfessorEmEdicao = null;
this.querySelector('button[type="submit"]').textContent = "Cadastrar aluno";
        await carregarAlunosProfessor();

    } catch (erro) {
        alert(erro.message || "Não foi possível cadastrar o aluno.");
    }
});
    document.getElementById("formAtividadeProfessor").addEventListener("submit", async function(event) {
    event.preventDefault();

    const dados = new FormData(this);

    try {
        const resposta = await fetch("salvar_atividade_professor.php", {
            method: "POST",
            body: dados,
            credentials: "same-origin"
        });

        const resultado = await resposta.json();

        if (!resposta.ok || !resultado.sucesso) {
            throw new Error(resultado.mensagem || "Erro ao salvar atividade.");
        }

        alert(resultado.mensagem);
        this.reset();

        await carregarAtividadesProfessor();

    } catch (erro) {
        alert(erro.message || "Não foi possível salvar a atividade.");
    }
});
    async function carregarAtividadesProfessor() {
    const lista = document.getElementById("listaAtividadesProfessor");
    lista.textContent = "Carregando atividades...";

    try {
        const resposta = await fetch("listar_atividades_professor.php", {
            credentials: "same-origin"
        });

        const resultado = await resposta.json();

        if (!resposta.ok || !resultado.sucesso) {
            throw new Error("Erro ao carregar atividades.");
        }

        if (!resultado.atividades || resultado.atividades.length === 0) {
            lista.textContent = "Nenhuma atividade cadastrada.";
            return;
        }

        lista.innerHTML = "";

        resultado.atividades.forEach(function(atividade) {
            const card = document.createElement("div");
            card.className = "turma";

            const titulo = document.createElement("h3");
            titulo.textContent = atividade.titulo;

            const turma = document.createElement("p");
            turma.textContent = "Turma: " + atividade.turma_nome;

            const componente = document.createElement("p");
            componente.textContent = "Componente: " + (atividade.componente || "Não informado");

            const objetivo = document.createElement("p");
            objetivo.textContent = "Objetivo: " + (atividade.objetivo || "Não informado");

            card.append(titulo, turma, componente, objetivo);
            lista.appendChild(card);
        });

    } catch (erro) {
        console.error(erro);
        lista.textContent = "Não foi possível carregar as atividades.";
    }
}
    async function carregarFrequenciaProfessor() {
    const lista = document.getElementById("listaFrequenciaProfessor");
    lista.textContent = "Carregando frequências...";

    try {
        const resposta = await fetch("listar_frequencia_professor.php", {
            credentials: "same-origin"
        });

        const resultado = await resposta.json();

        if (!resposta.ok || !resultado.sucesso) {
            throw new Error("Erro ao carregar frequências.");
        }

        if (!resultado.frequencias || resultado.frequencias.length === 0) {
            lista.textContent = "Nenhuma frequência registrada.";
            return;
        }

        lista.innerHTML = "";

        resultado.frequencias.forEach(function(frequencia) {
            const card = document.createElement("div");
            card.className = "turma";

            const aluno = document.createElement("h3");
            aluno.textContent = frequencia.aluno_nome;

            const turma = document.createElement("p");
            turma.textContent = "Turma: " + frequencia.turma_nome;

            const data = document.createElement("p");
            data.textContent = "Data: " + frequencia.data;

            const situacao = document.createElement("p");
            situacao.textContent = "Situação: " + frequencia.situacao;

            const observacao = document.createElement("p");
            observacao.textContent = "Observação: " + (frequencia.observacao || "Nenhuma");

            card.append(aluno, turma, data, situacao, observacao);
            lista.appendChild(card);
        });

    } catch (erro) {
        console.error(erro);
        lista.textContent = "Não foi possível carregar as frequências.";
    }
}
            if (!resultado.frequencias || resultado.frequencias.length === 0) {
            lista.textContent = "Nenhuma frequência registrada.";
            return;
        }

        lista.innerHTML = "";

        resultado.frequencias.forEach(function(frequencia) {
            const card = document.createElement("div");
            card.className = "turma";

            const aluno = document.createElement("h3");
            aluno.textContent = frequencia.aluno_nome;

            const turma = document.createElement("p");
            turma.textContent = "Turma: " + frequencia.turma_nome;

            const data = document.createElement("p");
            data.textContent = "Data: " + frequencia.data;

            const situacao = document.createElement("p");
            situacao.textContent = "Situação: " + frequencia.situacao;

            const observacao = document.createElement("p");
            observacao.textContent = "Observação: " + (frequencia.observacao || "Nenhuma");

            card.append(aluno, turma, data, situacao, observacao);
            lista.appendChild(card);
        });

    } catch (erro) {
        console.error(erro);
        lista.textContent = "Não foi possível carregar as frequências.";
    }
}
    document.getElementById("turmaFrequenciaProfessor").addEventListener("change", async function() {
    const turmaId = this.value;
    const seletorAluno = document.getElementById("alunoFrequenciaProfessor");

    seletorAluno.innerHTML = '<option value="">Carregando alunos...</option>';

    if (!turmaId) {
        seletorAluno.innerHTML = '<option value="">Selecione o aluno</option>';
        return;
    }

    try {
        const resposta = await fetch(
            "listar_alunos_frequencia_professor.php?turma_id=" + encodeURIComponent(turmaId),
            { credentials: "same-origin" }
        );

        const resultado = await resposta.json();

        if (!resposta.ok || !resultado.sucesso) {
            throw new Error("Não foi possível carregar os alunos.");
        }

        seletorAluno.innerHTML = '<option value="">Selecione o aluno</option>';

        resultado.alunos.forEach(function(aluno) {
            const opcao = document.createElement("option");
            opcao.value = aluno.id;
            opcao.textContent = aluno.nome;
            seletorAluno.appendChild(opcao);
        });

    } catch (erro) {
        seletorAluno.innerHTML = '<option value="">Erro ao carregar alunos</option>';
    }
});
    document.getElementById("turmaAcompanhamentoProfessor").addEventListener("change", async function() {
    const turmaId = this.value;
    const seletorAluno = document.getElementById("alunoAcompanhamentoProfessor");

    seletorAluno.innerHTML = '<option value="">Carregando alunos...</option>';

    if (!turmaId) {
        seletorAluno.innerHTML = '<option value="">Selecione o aluno</option>';
        return;
    }

    try {
        const resposta = await fetch(
            "listar_alunos_frequencia_professor.php?turma_id=" + encodeURIComponent(turmaId),
            { credentials: "same-origin" }
        );

        const resultado = await resposta.json();

        if (!resposta.ok || !resultado.sucesso) {
            throw new Error("Não foi possível carregar os alunos.");
        }

        seletorAluno.innerHTML = '<option value="">Selecione o aluno</option>';

        resultado.alunos.forEach(function(aluno) {
            const opcao = document.createElement("option");
            opcao.value = aluno.id;
            opcao.textContent = aluno.nome;
            seletorAluno.appendChild(opcao);
        });

    } catch (erro) {
        seletorAluno.innerHTML = '<option value="">Erro ao carregar alunos</option>';
    }
});
    document.getElementById("formFrequenciaProfessor").addEventListener("submit", async function(event) {
    event.preventDefault();

    const dados = new FormData(this);

    try {
        const resposta = await fetch("salvar_frequencia_professor.php", {
            method: "POST",
            body: dados,
            credentials: "same-origin"
        });

        const resultado = await resposta.json();

        if (!resposta.ok || !resultado.sucesso) {
            throw new Error(resultado.mensagem || "Erro ao salvar frequência.");
        }

        alert(resultado.mensagem);
        this.reset();

        document.getElementById("alunoFrequenciaProfessor").innerHTML =
            '<option value="">Selecione o aluno</option>';

    } catch (erro) {
        alert(erro.message || "Não foi possível salvar a frequência.");
    }
});
    document.getElementById("formAcompanhamentoProfessor").addEventListener("submit", async function(event) {
    event.preventDefault();

    const dados = new FormData(this);

    try {
        const resposta = await fetch("salvar_acompanhamento_professor.php", {
            method: "POST",
            body: dados,
            credentials: "same-origin"
        });

        const resultado = await resposta.json();

        if (!resposta.ok || !resultado.sucesso) {
            throw new Error(resultado.mensagem || "Erro ao salvar acompanhamento.");
        }

        alert(resultado.mensagem);
        this.reset();
        await carregarAcompanhamentosProfessor();

    } catch (erro) {
        alert(erro.message || "Não foi possível salvar o acompanhamento.");
    }
});
</script>

</body>
</html>
