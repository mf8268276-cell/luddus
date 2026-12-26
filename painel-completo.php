#
<?php
session_start();

if (
    !isset($_SESSION["usuario_id"]) ||
    !isset($_SESSION["usuario_tipo"]) ||
    $_SESSION["usuario_tipo"] !== "admin"
) {
    header("Location: login.html");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Luddus - Lugar de Aprender</title>
    
    <link rel="apple-touch-icon" href="./luddus-icon.png">
    <link rel="icon" type="image/png" href="./luddus-icon.png">
        
    <style>

        :root {
            --roxo: #32106f;
            --roxo-claro: #6d2cc0;
            --lilas: #f1eaff;
            --amarelo: #f5b400;
            --rosa: #e34db1;
            --fundo: #f7f6fb;
            --branco: #ffffff;
            --texto: #272331;
            --cinza: #777181;
            --borda: #e7e1ef;
            --verde: #20a26b;
            --vermelho: #dc4b61;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: var(--fundo);
            color: var(--texto);
        }

        button,
        input,
        select,
        textarea {
            font-family: inherit;
        }

        button {
            cursor: pointer;
        }

        /* =========================
           ESTRUTURA
        ========================= */

        .app {
            display: flex;
            min-height: 100vh;
        }

        /* =========================
           MENU LATERAL
        ========================= */

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: linear-gradient(
                180deg,
                #29105d,
                #4a168c
            );
            color: white;
            padding: 22px 16px;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            z-index: 100;
            overflow-y: auto;
            padding-bottom: 90px;
        }

        .logo-area {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 35px;
            padding-left: 8px;
        }

        .logo {
            width: 52px;
            height: 52px;
            border-radius: 15px;
            background: white;
            position: relative;
        }

        /*
           L estilizado
        */

        .logo::before {
            content: "";
            position: absolute;
            width: 11px;
            height: 34px;
            background: var(--roxo);
            left: 20px;
            top: 9px;
            border-radius: 2px;
        }

        .logo::after {
            content: "";
            position: absolute;
            width: 31px;
            height: 11px;
            background: var(--roxo);
            left: 20px;
            bottom: 10px;
            border-radius: 2px;
            box-shadow:
                0 -32px 0 -1px var(--rosa);
        }

        .logo-text strong {
            font-size: 21px;
        }

        .logo-text small {
            display: block;
            color: #d9c9f5;
            font-size: 11px;
            margin-top: 3px;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .menu button {
            border: none;
            background: transparent;
            color: #e8ddfa;
            padding: 13px;
            border-radius: 12px;
            text-align: left;
            font-size: 14px;
            transition: 0.2s;
        }

        .menu button:hover,
        .menu button.active {
            background: rgba(255,255,255,0.15);
            color: white;
        }

        .menu-icon {
            display: inline-block;
            width: 28px;
        }

    .sidebar-footer {
    position: static;
    margin-top: 20px;
    color: #d8cbed;
    font-size: 11px;
    line-height: 1.5;

        }

        /* =========================
           CONTEÚDO
        ========================= */

        .main {
            margin-left: 250px;
            width: calc(100% - 250px);
        }

        .topbar {
            height: 72px;
            background: white;
            border-bottom: 1px solid var(--borda);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .page-title {
            font-size: 21px;
            font-weight: bold;
        }

        .user {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
        }

        .avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--lilas);
            color: var(--roxo);
            display: grid;
            place-items: center;
            font-weight: bold;
        }

        .content {
            padding: 28px;
            max-width: 1450px;
            margin: auto;
        }

        .pagina {
            display: none;
        }

        .pagina.active {
            display: block;
        }

        /* =========================
           HERO
        ========================= */

        .hero {
            background: linear-gradient(
                135deg,
                var(--roxo),
                var(--roxo-claro)
            );
            color: white;
            border-radius: 22px;
            padding: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .hero h1 {
            font-size: 30px;
            margin-bottom: 8px;
        }

        .hero p {
            color: #e9def8;
            max-width: 700px;
            line-height: 1.5;
        }

        .hero-l {
            font-size: 110px;
            font-weight: 900;
            opacity: 0.15;
        }

        /* =========================
           CARDS
        ========================= */

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 20px;
        }

        .card {
            background: white;
            border: 1px solid var(--borda);
            border-radius: 17px;
            padding: 20px;
            box-shadow: 0 5px 20px rgba(36,20,67,0.04);
        }

        .metric {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .metric small {
            color: var(--cinza);
        }

        .metric strong {
            font-size: 30px;
            display: block;
            margin-top: 7px;
        }

        .metric-icon {
            background: var(--lilas);
            color: var(--roxo);
            padding: 9px;
            border-radius: 10px;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 18px;
        }

        .section-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .section-title h2 {
            font-size: 18px;
        }

        .muted {
            color: var(--cinza);
            font-size: 13px;
        }

        /* =========================
           BOTÕES
        ========================= */

        .btn {
            border: none;
            background: var(--roxo);
            color: white;
            border-radius: 10px;
            padding: 10px 15px;
            font-weight: bold;
        }

        .btn:hover {
            opacity: 0.9;
        }

        .btn.secondary {
            background: var(--lilas);
            color: var(--roxo);
        }

        .btn.yellow {
            background: var(--amarelo);
            color: #32105d;
        }

        /* =========================
           FORMULÁRIOS
        ========================= */

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }

        .campo {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .campo label {
            font-size: 12px;
            font-weight: bold;
        }

        .campo input,
        .campo select,
        .campo textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid var(--borda);
            border-radius: 10px;
            outline: none;
            background: white;
        }

        .campo input:focus,
        .campo select:focus,
        .campo textarea:focus {
            border-color: var(--roxo-claro);
            box-shadow: 0 0 0 3px rgba(109,44,192,0.1);
        }

        .acoes {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 18px;
        }

        /* =========================
           ALUNOS
        ========================= */

        .alunos-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .aluno {
            background: white;
            border: 1px solid var(--borda);
            border-radius: 14px;
            padding: 16px;
        }

        .aluno h3 {
            margin-bottom: 5px;
        }

        .aluno p {
            font-size: 12px;
            color: var(--cinza);
            margin-bottom: 9px;
        }

        .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .badge-roxo {
            background: var(--lilas);
            color: var(--roxo);
        }

        .badge-verde {
            background: #e7f8f0;
            color: #17774e;
        }

        .badge-amarelo {
            background: #fff5d8;
            color: #876000;
        }

        /* =========================
           PROGRESSO
        ========================= */

        .progress {
            width: 100%;
            height: 8px;
            background: #eee9f5;
            border-radius: 10px;
            overflow: hidden;
            margin-top: 8px;
        }

        .progress span {
            display: block;
            height: 100%;
            background: linear-gradient(
                90deg,
                var(--roxo-claro),
                var(--rosa)
            );
        }

        /* =========================
           TABELA
        ========================= */

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 12px 10px;
            border-bottom: 1px solid var(--borda);
            text-align: left;
            font-size: 13px;
        }

        th {
            color: var(--cinza);
            font-size: 11px;
            text-transform: uppercase;
        }

        /* =========================
           ATIVIDADES
        ========================= */

        .atividade {
            padding: 13px 0;
            border-bottom: 1px solid var(--borda);
        }

        .atividade:last-child {
            border-bottom: none;
        }

        .atividade h3 {
            font-size: 15px;
            margin-bottom: 5px;
        }

        .atividade p {
            color: var(--cinza);
            font-size: 12px;
            margin-top: 7px;
        }

        /* =========================
           AVISO
        ========================= */

        .aviso {
            background: #fff8df;
            border: 1px solid #f3df9d;
            color: #705400;
            padding: 13px;
            border-radius: 12px;
            font-size: 13px;
            line-height: 1.5;
        }

        /* =========================
           MOBILE
        ========================= */

        .mobile-button {
            display: none;
            border: none;
            background: transparent;
            font-size: 25px;
        }

        @media(max-width: 1000px) {

            .cards {
                grid-template-columns: repeat(2, 1fr);
            }

            .grid-2 {
                grid-template-columns: 1fr;
            }

            .alunos-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 700px) {

            .sidebar {
                left: -260px;
                transition: 0.3s;
            }

            .sidebar.open {
                left: 0;
            }

            .main {
                margin-left: 0;
                width: 100%;
            }

            .mobile-button {
                display: block;
            }

            .topbar {
                padding: 0 15px;
            }

            .content {
                padding: 16px;
            }

            .cards {
                grid-template-columns: 1fr 1fr;
            }

            .form-grid,
            .alunos-grid {
                grid-template-columns: 1fr;
            }

            .hero {
                padding: 22px;
            }

            .hero h1 {
                font-size: 23px;
            }

            .hero-l {
                font-size: 65px;
            }
        }

    </style>
</head>

<body>

<div class="app">

    <!-- =========================
         MENU
    ========================== -->

    <aside class="sidebar" id="sidebar">

        <div class="logo-area">

            <div class="logo"></div>

            <div class="logo-text">
                <strong>Luddus</strong>
                <small>lugar de aprender</small>
            </div>

        </div>

        <nav class="menu">

            <button class="active" onclick="abrirPagina('inicio', this)">
                <span class="menu-icon">⌂</span>
                Início
            </button>

            <button onclick="abrirPagina('matriculas', this)">
                <span class="menu-icon">✎</span>
                Matrículas
            </button>

            <button onclick="abrirPagina('alunos', this)">
                <span class="menu-icon">♙</span>
                Alunos
            </button>

            <button onclick="abrirPagina('atividades', this)">
                <span class="menu-icon">▣</span>
                Atividades
            </button>

            <button onclick="abrirPagina('frequencia', this)">
                <span class="menu-icon">✓</span>
                Frequência
            </button>

            <button onclick="abrirPagina('relatorios', this)">
                <span class="menu-icon">▤</span>
                Relatórios
            </button> 

            <button onclick="abrirPagina('professores', this)">
                <span class="menu-icon">👩‍🏫</span>
                Professores
            </button>
            
            <button onclick="abrirPagina('mural', this)">
                <span class="menu-icon">💜</span>
                 Nossa equipe
             </button>

            <button onclick="abrirPagina('turmas', this)">
                <span class="menu-icon">🏫</span>
                Turmas
            </button>

            <button onclick="abrirPagina('acompanhamento', this)">
                <span class="menu-icon">📋</span>
                Acompanhamento pedagógico
            </button> 
            
            <button onclick="window.location.href='login.html'">
            <span class="menu-icon">👩‍🏫</span>
            Área do Professor

          </button>

            <button onclick="window.location.href='sair.php'">
          <span class="menu-icon">↪</span>
          Sair da conta
          </button>
        
        </nav>

        <div class="sidebar-footer">
            Luddus — Lugar de Aprender<br>
            Painel pedagógico
        </div>

    </aside>


    <!-- =========================
         CONTEÚDO
    ========================== -->

    <main class="main">

        <header class="topbar">

            <div style="display:flex;align-items:center;gap:12px">

                <button
                    class="mobile-button"
                    onclick="abrirMenu()">
                    ☰
                </button>

                <div class="page-title" id="tituloPagina">
                    Visão geral
                </div>

            </div>

            <div class="user">

                <div class="avatar">
                    L
                </div>

                <div>
                    <strong>Equipe Luddus</strong><br>
                    <span class="muted">
                        Painel pedagógico
                    </span>
                </div>

            </div>

        </header>


        <div class="content">


            <!-- =========================
                 INÍCIO
            ========================== -->

            <section
                class="pagina active"
                id="inicio">

                <div class="hero">

                    <div>

                        <h1>
                            Olá, equipe Luddus! 💜
                        </h1>

                        <p>
                            Acompanhe os alunos, personalize
                            atividades conforme as dificuldades
                            e registre frequência e evolução
                            em um só lugar.
                        </p>

                    </div>

                    <div class="hero-l">
                        L
                    </div>

                </div>


                <div class="cards">

                    <div class="card metric">

                        <div>

                            <small>
                                Alunos ativos
                            </small>

                            <strong id="totalAlunos">
                                0
                            </strong>

                        </div>

                        <div class="metric-icon">
                            👩‍🎓
                        </div>

                    </div>


                    <div class="card metric">

                        <div>

                            <small>
                                Atividades
                            </small>

                            <strong id="totalAtividades">
                                0
                            </strong>

                        </div>

                        <div class="metric-icon">
                            📚
                        </div>

                    </div>


                    <div class="card metric">

                        <div>

                            <small>
                                Frequência média
                            </small>

                            <strong id="frequenciaMedia">
                                0%
                            </strong>

                        </div>

                        <div class="metric-icon">
                            ✓
                        </div>

                    </div>


                    <div class="card metric">

                        <div>

                            <small>
                                Atenção pedagógica
                            </small>

                            <strong id="alunosAtencao">
                                0
                            </strong>

                        </div>

                        <div class="metric-icon">
                            💡
                        </div>

                    </div>

                </div>


                <div class="grid-2">


                    <div class="card">

                        <div class="section-title">

                            <div>

                                <h2>
                                    Alunos
                                </h2>

                                <span class="muted">
                                    Acompanhamento individual
                                </span>

                            </div>

                            <button
                                class="btn secondary"
                                onclick="abrirPagina('alunos')">

                                Ver todos

                            </button>

                        </div>

                        <div id="resumoAlunos"></div>

                    </div>


                    <div class="card">

                        <div class="section-title">

                            <h2>
                                Proposta pedagógica
                            </h2>

                        </div>

                        <div class="aviso">

                            O Luddus une o acompanhamento
                            das atividades escolares com
                            propostas extras personalizadas
                            de acordo com as necessidades
                            de cada criança.

                        </div>

                        <br>

                        <p class="muted">
                            Exemplo:
                        </p>

                        <p style="margin-top:7px">

                            <strong>Leitura</strong>

                            → dificuldade identificada
                            → atividade personalizada
                            → acompanhamento
                            → nova intervenção.

                        </p>

                    </div>

                </div>

            </section>


            <!-- =========================
                 MATRÍCULA
            ========================== -->

            <section
                class="pagina"
                id="matriculas">

                <div class="card">

                    <div class="section-title">

                        <div>

                            <h2>
                                Formulário de matrícula
                            </h2>

                            <span class="muted">
                                Cadastro inicial do aluno
                            </span>

                        </div>

                    </div>


                    <form id="formMatricula">

                        <div class="form-grid">


                            <div class="campo">

                                <label>
                                    Nome completo *
                                </label>

                                <input
                                    type="text"
                                    id="nomeAluno"
                                    required>

                            </div>


                            <div class="campo">

                                <label>
                                    Data de nascimento
                                </label>

                                <input
                                    type="date"
                                    id="dataNascimento">

                            </div>


                            <div class="campo">

                                <label>
                                    Responsável *
                                </label>

                                <input
                                    type="text"
                                    id="responsavel"
                                    required>

                            </div>


                            <div class="campo">

                                <label>
                                    Telefone
                                </label>

                                <input
                                    type="tel"
                                    id="telefone">

                            </div>


                            <div class="campo">

                                <label>
                                    Escola
                                </label>

                                <input
                                    type="text"
                                    id="escola">

                            </div>


                            <div class="campo">

                                <label>
                                    Ano/Série
                                </label>

                                <input
                                    type="text"
                                    id="serie"
                                    placeholder="Ex.: 3º ano">

                            </div>


                            <div class="campo">

                                <label>
                                    Principal dificuldade
                                </label>

                                <select id="dificuldade">

                                    <option>
                                        Leitura
                                    </option>

                                    <option>
                                        Escrita
                                    </option>

                                    <option>
                                        Matemática
                                    </option>

                                    <option>
                                        Interpretação
                                    </option>

                                    <option>
                                        Atenção/concentração
                                    </option>

                                    <option>
                                        Outra
                                    </option>

                                </select>

                            </div>


                            <div class="campo">

                                <label>
                                    Nível inicial
                                </label>

                                <select id="nivel">

                                    <option>
                                        Inicial
                                    </option>

                                    <option>
                                        Em desenvolvimento
                                    </option>

                                    <option>
                                        Consolidado
                                    </option>

                                </select>

                            </div>


                        </div>


                        <div
                            class="campo"
                            style="margin-top:15px">

                            <label>
                                Observações pedagógicas
                            </label>

                            <textarea
                                id="observacoes"
                                rows="5"
                                placeholder="Registre informações importantes sobre o aluno..."></textarea>

                        </div>


                        <div class="acoes">

                            <button
                                type="reset"
                                class="btn secondary">

                                Limpar

                            </button>

                            <button
                                type="submit"
                                class="btn">
                                id="btnSalvarAluno">

                                Salvar matrícula

                            </button>

                        </div>

                    </form>

                </div>

            </section>


            <!-- =========================
                 ALUNOS
            ========================== -->

            <section
                class="pagina"
                id="alunos">

                <div class="section-title">

                    <div>

                        <h2>
                            Alunos
                        </h2>

                        <span class="muted">
                            Acompanhamento individual
                        </span>

                    </div>

                    <button
                        class="btn"
                        onclick="abrirPagina('matriculas')">

                        + Nova matrícula

                    </button>

                </div>


                <div
                    class="alunos-grid"
                    id="listaAlunos">

                </div>

            </section>


            <!-- =========================
                 ATIVIDADES
            ========================== -->

            <section
                class="pagina"
                id="atividades">

                <div class="grid-2">


                    <div class="card">

                        <div class="section-title">

                            <div>

                                <h2>
                                    Criar atividade
                                </h2>

                                <span class="muted">
                                    Personalizada para cada criança
                                </span>

                            </div>

                        </div>


                        <form id="formAtividade">


                            <div class="campo">

                                <label>
                                    Aluno
                                </label>

                                <select id="alunoAtividade">
                                </select>

                            </div>


                            <br>


                            <div class="form-grid">


                                <div class="campo">

                                    <label>
                                        Componente
                                    </label>

                                    <select id="componente">

                                        <option>
                                            Língua Portuguesa
                                        </option>

                                        <option>
                                            Matemática
                                        </option>

                                        <option>
                                            Ciências
                                        </option>

                                        <option>
                                            Inglês
                                        </option>

                                    </select>

                                </div>


                                <div class="campo">

                                    <label>
                                        Dificuldade/Habilidade
                                    </label>

                                    <input
                                        type="text"
                                        id="habilidade"
                                        placeholder="Ex.: leitura">

                                </div>

                            </div>


                            <br>


                            <div class="campo">

                                <label>
                                    Título da atividade
                                </label>

                                <input
                                    type="text"
                                    id="tituloAtividade"
                                    placeholder="Ex.: Caça-palavras">

                            </div>


                            <br>


                            <div class="campo">

                                <label>
                                    Enunciado
                                </label>

                                <textarea
                                    id="enunciado"
                                    rows="5"
                                    placeholder="Digite a atividade..."></textarea>

                            </div>


                            <br>


                            <div class="campo">

                                <label>
                                    Objetivo pedagógico
                                </label>

                                <textarea
                                    id="objetivo"
                                    rows="3"
                                    placeholder="O que a atividade pretende desenvolver?"></textarea>

                            </div>


                            <div class="acoes">

                                <button
                                    class="btn"
                                    type="submit">

                                    Criar atividade

                                </button>

                            </div>


                        </form>

                    </div>


                    <div class="card">

                        <div class="section-title">

                            <h2>
                                Atividades recentes
                            </h2>

                        </div>

                        <div id="listaAtividades"></div>

                    </div>


                </div>

            </section>


            <!-- =========================
                 FREQUÊNCIA
            ========================== -->

            <section
                class="pagina"
                id="frequencia">

                <div class="card">

                    <div class="section-title">

                        <div>

                            <h2>
                                Frequência
                            </h2>

                            <span class="muted">
                                Controle de presença e faltas
                            </span>

                        </div>

                    </div>


                    <div class="table-container">

                        <table>

                            <thead>

                                <tr>

                                    <th>
                                        Aluno
                                    </th>

                                    <th>
                                        Presenças
                                    </th>

                                    <th>
                                        Faltas
                                    </th>

                                    <th>
                                        Frequência
                                    </th>

                                    <th>
                                        Ações
                                    </th>

                                </tr>

                            </thead>

                            <tbody
                                id="tabelaFrequencia">

                            </tbody>

                        </table>

                    </div>

                </div>

            </section>


            <!-- =========================
                 RELATÓRIOS
            ========================== -->

            <section
                class="pagina"
                id="relatorios">

                <div class="section-title">

                    <div>

                        <h2>
                            Relatórios pedagógicos
                        </h2>

                        <span class="muted">
                            Acompanhamento individual
                        </span>

                    </div>

                    <button
                        class="btn yellow"
                        onclick="window.print()">

                        🖨 Imprimir

                    </button>

                </div>


                <div class="card">

                    <div class="campo">

                        <label>
                            Selecionar aluno
                        </label>

                        <select
                            id="alunoRelatorio"
                            onchange="gerarRelatorio()">
                        </select>

                    </div>


                    <div
                        id="relatorio"
                        style="margin-top:25px">

                    </div>

                </div>

            </section>
<!-- =========================
     PROFESSORES
========================= -->

<section class="pagina" id="professores">

    <div class="card">

        <div class="section-title">
            <div>
                <h2>Cadastro de professores</h2>
                <span class="muted">
                    Cadastre a equipe pedagógica do Luddus
                </span>
            </div>
        </div>

        <form id="formProfessor">

            <div class="form-grid">

                <div class="campo">
                    <label>Nome completo *</label>
                    <input type="text" id="nomeProfessor" required>
                </div>

                <div class="campo">
                    <label>Telefone</label>
                    <input type="tel" id="telefoneProfessor">
                </div>

                <div class="campo">
                    <label>E-mail *</label>
                    <input type="email" id="emailProfessor" required>
                </div>

                <div class="campo">
                    <label>Senha de acesso *</label>
                    <input type="password" id="senhaProfessor" required>
                </div>

                <div class="campo">
                    <label>Turma responsável</label>
                    <input type="text" id="turmaProfessor">
                </div>
                <div class="campo">
    <label>Foto do professor</label>
    <input
        type="file"
        id="fotoProfessor"
        accept="image/*"
    >
    <small class="muted">
        Tire uma foto ou escolha uma imagem da galeria.
    </small>
</div>

<div class="campo">
    <label>Apresentação</label>
    <textarea
        id="apresentacaoProfessor"
        rows="3"
        placeholder="Conte um pouquinho sobre o professor..."
    ></textarea>
</div>

<div class="campo">
    <label>Função</label>
    <input
        type="text"
        id="funcaoProfessor"
        placeholder="Ex.: Professora, coordenadora..."
    >
</div>

                <div class="campo">
                    <label>Situação</label>
                    <select id="situacaoProfessor">
                        <option value="Ativo">Ativo</option>
                        <option value="Inativo">Inativo</option>
                    </select>
                </div>

            </div>

            <div class="acoes">
                <button type="reset" class="btn secondary">
                    Limpar
                </button>

                <button type="submit" class="btn">
                    Cadastrar professor
                </button>
            </div>

        </form>

    </div>

    <!-- LISTA DE PROFESSORES -->
    <div class="card" style="margin-top:20px">

        <div class="section-title">
            <h2>Professores cadastrados</h2>
        </div>

        <div id="listaProfessores">
            Nenhum professor cadastrado.
        </div>

    </div>

</section>

<!-- MURAL PÚBLICO DOS PROFESSORES -->
<section class="pagina" id="mural">

    <div class="card">
        <div class="section-title">
            <div>
                <h2>Nossa equipe</h2>
                <span class="muted">
                    Conheça os profissionais do Luddus!
                </span>
            </div>
        </div>

        <div id="muralProfessores" class="form-grid">
            Nossa equipe será apresentada em breve.
        </div>
    </div>

</section>

<!-- =====================================
     TELA DE TURMAS
===================================== -->
<section class="pagina" id="turmas">

    <div class="card">
        <div class="section-title">
            <div>
                <h2>Cadastro de turmas</h2>
                <span class="muted">Organize as turmas e seus professores.</span>
            </div>
        </div>

        <form id="formTurma">
            <div class="form-grid">

                <div class="campo">
                    <label>Nome da turma *</label>
                    <input type="text" id="nomeTurma" required>
                </div>

                <div class="campo">
                    <label>Série *</label>
                    <input type="text" id="serieTurma" required>
                </div>

                <div class="campo">
                    <label>Professor responsável</label>
                    <select id="professorTurma">
                        <option value="">Selecione o professor</option>
                    </select>
                </div>

            </div>

            <div class="acoes">
                <button type="reset" class="btn secondary">Limpar</button>
                <button type="submit" class="btn">Cadastrar turma</button>
            </div>
        </form>
    </div>

    <div class="card" style="margin-top:20px">
        <h2>Vincular aluno à turma</h2>

        <form id="formVinculo">
            <div class="form-grid">
                <div class="campo">
                    <label>Aluno</label>
                    <select id="alunoVinculo" required>
                        <option value="">Selecione o aluno</option>
                    </select>
                </div>

                <div class="campo">
                    <label>Turma</label>
                    <select id="turmaVinculo" required>
                        <option value="">Selecione a turma</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn">Vincular aluno</button>
        </form>
    </div>

    <div class="card" style="margin-top:20px">
        <h2>Turmas cadastradas</h2>
        <div id="listaTurmas">
            Nenhuma turma cadastrada.
        </div>
    </div>

</section>

<!-- =====================================
     TELA DE ACOMPANHAMENTO PEDAGÓGICO
===================================== -->
<section class="pagina" id="acompanhamento">

    <div class="card">

        <div class="section-title">
            <div>
                <h2>Acompanhamento pedagógico</h2>
                <span class="muted">
                    Acompanhe o desenvolvimento individual dos alunos.
                </span>
            </div>
        </div>

        <div class="campo">
            <label>Selecionar aluno *</label>
            <select id="alunoAcompanhamento" required>
                <option value="">Selecione um aluno</option>
            </select>
        </div>

        <div class="card" style="margin-top:15px">
            <h3>Dados do aluno</h3>
            <div id="dadosAlunoAcompanhamento">
                Selecione um aluno para visualizar seus dados.
            </div>
        </div>

        <form id="formAcompanhamento">

            <div class="form-grid">

                <div class="campo">
                    <label>Data do registro *</label>
                    <input type="date" id="dataAcompanhamento" required>
                </div>

                <div class="campo">
                    <label>Área de aprendizagem *</label>
                    <select id="areaAcompanhamento" required>
                        <option value="">Selecione</option>
                        <option value="Leitura">Leitura</option>
                        <option value="Escrita">Escrita</option>
                        <option value="Matemática">Matemática</option>
                        <option value="Linguagem">Linguagem</option>
                        <option value="Coordenação motora">Coordenação motora</option>
                        <option value="Socioemocional">Socioemocional</option>
                        <option value="Outras">Outras</option>
                    </select>
                </div>

            </div>

            <div class="campo">
                <label>Habilidades desenvolvidas</label>
                <textarea id="habilidadesAcompanhamento" rows="3"></textarea>
            </div>

            <div class="campo">
                <label>Dificuldades identificadas</label>
                <textarea id="dificuldadesAcompanhamento" rows="3"></textarea>
            </div>

            <div class="campo">
                <label>Evolução observada</label>
                <textarea id="evolucaoAcompanhamento" rows="3"></textarea>
            </div>

            <div class="campo">
                <label>Intervenções realizadas</label>
                <textarea id="intervencoesAcompanhamento" rows="3"></textarea>
            </div>

            <div class="campo">
                <label>Observações</label>
                <textarea id="observacoesAcompanhamento" rows="3"></textarea>
            </div>

            <div class="acoes">
                <button type="reset" class="btn secondary">
                    Limpar
                </button>

                <button type="submit" class="btn">
                    Salvar acompanhamento
                </button>
            </div>

        </form>

    </div>

    <div class="card" style="margin-top:20px">

        <div class="section-title">
            <h2>Histórico pedagógico</h2>
        </div>

        <div id="historicoAcompanhamento">
            Selecione um aluno para consultar o histórico.
        </div>

    </div>

</section>

        </div>

    </main>

</div>


<script>

    /* ==========================================
       BANCO DE DADOS LOCAL
    ========================================== */

    let alunos = JSON.parse(
        localStorage.getItem("luddus_alunos")
    ) || [];

    let atividades = JSON.parse(
        localStorage.getItem("luddus_atividades")
    ) || [];            
    
   let professores = JSON.parse(
    localStorage.getItem("luddus_professores")
    ) || [];
    
    let turmas = JSON.parse(
    localStorage.getItem("luddus_turmas")
) || [];

let acompanhamentos = JSON.parse(
    localStorage.getItem("luddus_acompanhamentos")
) || [];

    /* ==========================================
       SALVAR
    ========================================== */

    function salvarDados() {

        localStorage.setItem(
            "luddus_alunos",
            JSON.stringify(alunos)
        );

        localStorage.setItem(
            "luddus_atividades",
            JSON.stringify(atividades)
        );

       localStorage.setItem(
           "luddus_professores",
          JSON.stringify(professores)
        );
        localStorage.setItem(
    "luddus_turmas",
    JSON.stringify(turmas)
);

localStorage.setItem(
    "luddus_acompanhamentos",
    JSON.stringify(acompanhamentos)

    );

}

    /* ==========================================
   ABRIR PÁGINA
========================================== */

function abrirPagina(nome, botao) {

    document.querySelectorAll(".pagina").forEach(pagina => {
        pagina.classList.remove("active");
    });

    const pagina = document.getElementById(nome);

    if (!pagina) {
        console.error("Página não encontrada:", nome);
        return;
    }

    pagina.classList.add("active");

    document.querySelectorAll(".menu button").forEach(b => {
        b.classList.remove("active");
    });

    if (botao) {
        botao.classList.add("active");
    }

    const titulos = {
        inicio: "Visão geral",
        matriculas: "Matrículas",
        alunos: "Alunos",
        atividades: "Atividades",
        frequencia: "Frequência",
        relatorios: "Relatórios",
        professores: "Professores",
        mural: "Nossa equipe",
        turmas: "Turmas",
        acompanhamento: "Acompanhamento pedagógico"
    };

    document.getElementById("tituloPagina").textContent =
        titulos[nome] || "Luddus";

    document.getElementById("sidebar").classList.remove("open");
}


/* ==========================================
   MENU MOBILE
========================================== */

function abrirMenu() {

    document
        .getElementById("sidebar")
        .classList.toggle("open");

}


    /* ==========================================
       MATRÍCULA
    ========================================== */

        document
    .getElementById("formMatricula")
    .addEventListener("submit", async function(event) {

        event.preventDefault();

        const dados = new URLSearchParams();

        dados.append("nome", document.getElementById("nomeAluno").value.trim());
        dados.append("nascimento", document.getElementById("dataNascimento").value);
        dados.append("responsavel", document.getElementById("responsavel").value.trim());
        dados.append("telefone", document.getElementById("telefone").value.trim());
        dados.append("escola", document.getElementById("escola").value.trim());
        dados.append("serie", document.getElementById("serie").value);
        dados.append("dificuldade", document.getElementById("dificuldade").value);
        dados.append("nivel", document.getElementById("nivel").value);
        dados.append("observacoes", document.getElementById("observacoes").value.trim());

        try { 
            
    if (alunoEmEdicao !== null) {
        dados.append("id", alunoEmEdica);
        
    }

            const resposta = await fetch(
    alunoEmEdicao !== null ? "editar_aluno.php" : "salvar_aluno.php",
    {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded;charset=UTF-8"
                },
                

            body: dados.toString()
            });

            const resultado = await resposta.json();

            if (!resposta.ok || !resultado.sucesso) {
                throw new Error(resultado.mensagem || "Erro ao salvar.");
            }

            this.reset();
alunoEmEdicao = null;
document.getElementById("btnSalvarAluno").textContent = "Salvar matrícula";
await carregarAlunosBanco();
alert(resultado.mensagem);

            

        } catch (erro) {
            alert("Não foi possível salvar a matrícula. Tente novamente.");
            console.error(erro);
        }

    });                                                         
        

// CADASTRAR TURMAS
document.getElementById("formTurma")
.addEventListener("submit", async function(event) {
    event.preventDefault();

    const dados = new FormData();

    dados.append(
        "nome",
        document.getElementById("nomeTurma").value.trim()
    );

    dados.append(
        "serie",
        document.getElementById("serieTurma").value.trim()
    );

    dados.append(
        "professor_id",
        document.getElementById("professorTurma").value
    );

    try {
        const resposta = await fetch("salvar_turma.php", {
            method: "POST",
            body: dados,
            credentials: "same-origin"
        });

        const resultado = await resposta.json();

        if (!resposta.ok || !resultado.sucesso) {
            alert(resultado.mensagem || "Erro ao cadastrar turma.");
            return;
        }

        this.reset();

        alert(resultado.mensagem);

    } catch (erro) {
        console.error(erro);
        alert("Erro de comunicação com o servidor.");
    }
});
  
// VINCULAR ALUNO À TURMA
document.getElementById("formVinculo")
.addEventListener("submit", async function(event) {
    event.preventDefault();

    const alunoId = Number(
        document.getElementById("alunoVinculo").value
    );

    const turmaId = Number(
        document.getElementById("turmaVinculo").value
    );

    if (!alunoId || !turmaId) {
        alert("Selecione um aluno e uma turma.");
        return;
    }

    const dados = new FormData();
    dados.append("aluno_id", alunoId);
    dados.append("turma_id", turmaId);

    try {
        const resposta = await fetch("vincular_aluno_turma.php", {
            method: "POST",
            body: dados,
            credentials: "same-origin"
        });

        const resultado = await resposta.json();

        if (!resposta.ok || !resultado.sucesso) {
            alert(resultado.mensagem || "Não foi possível vincular o aluno.");
            return;
        }

        await carregarAlunosBanco();

        document.getElementById("formVinculo").reset();

        alert(resultado.mensagem);

    } catch (erro) {
        console.error("Erro ao vincular aluno:", erro);
        alert("Erro de comunicação com o servidor.");
    }
});

// MOSTRAR TURMAS
function renderizarTurmas() {
    const lista = document.getElementById("listaTurmas");

    if (!turmas.length) {
        lista.innerHTML = "<p class='muted'>Nenhuma turma cadastrada.</p>";
        return;
    }

    lista.innerHTML = turmas.map(turma => {
        const alunosDaTurma = alunos.filter(
            aluno => aluno.turmaId === turma.id
        );

        const professor = professores.find(
            p => String(p.id) === String(turma.professor)
        );

        return `
            <div class="aluno" style="margin-top:12px">
                <h3>${escaparHTML(turma.nome)}</h3>
                <p>${escaparHTML(turma.serie || "Série não informada")}</p>
                <p>Professor: ${escaparHTML(professor?.nome || "Não definido")}</p>
                <p>Alunos: ${alunosDaTurma.length}</p>
                <ul>
                    ${alunosDaTurma.map(a =>
                        `<li>${escaparHTML(a.nome)}</li>`
                    ).join("")}
                </ul>
            </div>
        `;
    }).join("");
}


// ATUALIZAR LISTAS DE SELEÇÃO
function atualizarSelectsTurmas() {
    const opcoesAlunos = alunos.map(a =>
        `<option value="${a.id}">${escaparHTML(a.nome)}</option>`
    ).join("");

    const opcoesTurmas = turmas.map(t =>
        `<option value="${t.id}">${escaparHTML(t.nome)}</option>`
    ).join("");

    document.getElementById("alunoVinculo").innerHTML =
        '<option value="">Selecione o aluno</option>' + opcoesAlunos;

    document.getElementById("turmaVinculo").innerHTML =
        '<option value="">Selecione a turma</option>' + opcoesTurmas;

    document.getElementById("professorTurma").innerHTML =
        '<option value="">Selecione o professor</option>' +
        professores.map(p =>
            `<option value="${p.id}">${escaparHTML(p.nome)}</option>`
        ).join("");

    const selectAcompanhamento =
        document.getElementById("alunoAcompanhamento");

    const valorAtual = selectAcompanhamento.value;

    selectAcompanhamento.innerHTML =
        '<option value="">Selecione um aluno</option>' +
        opcoesAlunos;

    if (alunos.some(a => String(a.id) === valorAtual)) {
        selectAcompanhamento.value = valorAtual;
    }
}


// PROTEÇÃO PARA EXIBIR TEXTO INSERIDO PELO USUÁRIO
function escaparHTML(valor) {
    return String(valor ?? "").replace(/[&<>"']/g, caractere => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#39;"
    })[caractere]);
}
// SALVAR ACOMPANHAMENTO
document.getElementById("formAcompanhamento")
.addEventListener("submit", function(event) {
    event.preventDefault();

    const alunoId = Number(
        document.getElementById("alunoAcompanhamento").value
    );

    if (!alunoId) {
        alert("Selecione um aluno primeiro.");
        return;
    }

    const registro = {
        id: Date.now(),
        alunoId: alunoId,
        data: document.getElementById("dataAcompanhamento").value,
        area: document.getElementById("areaAcompanhamento").value,
        habilidades: document.getElementById("habilidadesAcompanhamento").value.trim(),
        dificuldades: document.getElementById("dificuldadesAcompanhamento").value.trim(),
        evolucao: document.getElementById("evolucaoAcompanhamento").value.trim(),
        intervencoes: document.getElementById("intervencoesAcompanhamento").value.trim(),
        observacoes: document.getElementById("observacoesAcompanhamento").value.trim()
    };

    acompanhamentos.push(registro);
    salvarDados();

    this.reset();
    document.getElementById("dataAcompanhamento").value =
        new Date().toISOString().slice(0, 10);

    mostrarHistorico();

    alert("Acompanhamento salvo com sucesso!");
});


// MOSTRAR DADOS E HISTÓRICO DO ALUNO
function mostrarHistorico() {
    const select = document.getElementById("alunoAcompanhamento");
    const alunoId = Number(select.value);

    const dados = document.getElementById("dadosAlunoAcompanhamento");
    const historico = document.getElementById("historicoAcompanhamento");

    if (!alunoId) {
        dados.textContent = "Selecione um aluno para visualizar seus dados.";
        historico.textContent = "Selecione um aluno para consultar o histórico.";
        return;
    }

    const aluno = alunos.find(a => a.id === alunoId);

    if (!aluno) return;

    const turma = turmas.find(t => t.id === aluno.turmaId);

    dados.innerHTML = `
        <strong>${escaparHTML(aluno.nome)}</strong><br>
        Série: ${escaparHTML(aluno.serie || "Não informada")}<br>
        Turma: ${escaparHTML(turma?.nome || "Não vinculada")}<br>
        Dificuldade inicial: ${escaparHTML(aluno.dificuldade || "Não informada")}
    `;

    const registros = acompanhamentos
        .filter(r => r.alunoId === alunoId)
        .sort((a, b) => b.data.localeCompare(a.data));

    if (!registros.length) {
        historico.innerHTML =
            "<p class='muted'>Ainda não existem registros para este aluno.</p>";
        return;
    }

    historico.innerHTML = registros.map(r => `
        <div class="atividade">
            <span class="badge badge-roxo">
                ${escaparHTML(r.area)}
            </span>

            <h3 style="margin-top:8px">
                Registro de ${escaparHTML(r.data)}
            </h3>

            <p><strong>Habilidades desenvolvidas:</strong><br>
                ${escaparHTML(r.habilidades || "Não informado")}
            </p>

            <p><strong>Dificuldades identificadas:</strong><br>
                ${escaparHTML(r.dificuldades || "Não informado")}
            </p>

            <p><strong>Evolução observada:</strong><br>
                ${escaparHTML(r.evolucao || "Não informado")}
            </p>

            <p><strong>Intervenções:</strong><br>
                ${escaparHTML(r.intervencoes || "Não informado")}
            </p>

            <p><strong>Observações:</strong><br>
                ${escaparHTML(r.observacoes || "Não informado")}
            </p>
        </div>
    `).join("");
}
    /* ==========================================
       ATIVIDADES
    ========================================== */

document
    .getElementById("formAtividade")
    .addEventListener("submit", async function(event) {

        event.preventDefault();

        const dados = new FormData();

        dados.append(
            "aluno_id",
            document.getElementById("alunoAtividade").value
        );

        dados.append(
            "componente",
            document.getElementById("componente").value
        );

        dados.append(
            "habilidade",
            document.getElementById("habilidade").value.trim()
        );

        dados.append(
            "titulo",
            document.getElementById("tituloAtividade").value.trim()
        );

        dados.append(
            "enunciado",
            document.getElementById("enunciado").value.trim()
        );

        dados.append(
            "objetivo",
            document.getElementById("objetivo").value.trim()
        );

        try {

            const resposta = await fetch("salvar_atividade.php", {
                method: "POST",
                body: dados,
                credentials: "same-origin"
            });

            const resultado = await resposta.json();

            if (!resposta.ok || !resultado.sucesso) {
                alert(resultado.mensagem || "Erro ao salvar atividade.");
                return;
            }

            this.reset();

            alert(resultado.mensagem);

        } catch (erro) {

            console.error("Erro ao salvar atividade:", erro);

            alert("Erro de comunicação com o servidor.");

        }

    });
    let alunoEmEdicao = null;

function editarAluno(id) {
    const aluno = alunos.find(
        item => Number(item.id) === Number(id)
    );

    if (!aluno) {
        alert("Aluno não encontrado.");
        return;
    }

    alunoEmEdicao = aluno.id;

    document.getElementById("btnSalvarAluno").textContent = "Salvar alterações";

    document.getElementById("nomeAluno").value = aluno.nome || "";
    document.getElementById("dataNascimento").value = aluno.nascimento || "";
    document.getElementById("responsavel").value = aluno.responsavel || "";
    document.getElementById("telefone").value = aluno.telefone || "";
    document.getElementById("escola").value = aluno.escola || "";
    document.getElementById("serie").value = aluno.serie || "";
    document.getElementById("dificuldade").value = aluno.dificuldade || "";
    document.getElementById("nivel").value = aluno.nivel || "";
    document.getElementById("observacoes").value = aluno.observacoes || "";

    document.getElementById("nomeAluno").scrollIntoView({
        behavior: "smooth",
        block: "center"
    });
}

    /* ==========================================
       RENDERIZAR ALUNOS
    ========================================== */

    function renderizarAlunos() {

        const container =
            document.getElementById(
                "listaAlunos"
            );


        if (alunos.length === 0) {

            container.innerHTML = `

                <div class="card">

                    <p>
                        Nenhum aluno cadastrado ainda.
                    </p>

                </div>

            `;

            return;

        }


        container.innerHTML = alunos.map(aluno => {

            const total =
                aluno.presencas +
                aluno.faltas;


            const frequencia =
                total === 0
                ? 0
                : Math.round(
                    aluno.presencas /
                    total * 100
                );


            return `

                <div class="aluno">

                    <div style="
                        display:flex;
                        justify-content:space-between;
                        align-items:start;
                    ">

                        <div>

                            <h3>
                                ${aluno.nome}
                            </h3>

                            <p>
                                ${aluno.serie || ""}
                            </p>

                        </div>

                        <span class="badge badge-roxo">
                            ${aluno.nivel}
                        </span>

                    </div>


                    <p>
                        <strong>
                            Dificuldade:
                        </strong>

                        ${aluno.dificuldade}
                    </p>


                    <p>
                        ${aluno.observacoes || "Sem observações."}
                    </p>


                    <div class="progress">

                        <span
                            style="
                            width:${frequencia}%
                            ">
                        </span>

                    </div>


                    <p style="margin-top:7px">

                        Frequência:
                        <strong>
                            ${frequencia}%
                        </strong>

                    </p>

                </div>

            `;

        }).join("");

    }
/* =========================
   PROFESSORES E MURAL
========================= */

const formularioProfessor = document.getElementById("formProfessor");

formularioProfessor.addEventListener("submit", async function(event) {
    event.preventDefault();

    const arquivo = document.getElementById("fotoProfessor").files[0];

    if (arquivo && !arquivo.type.startsWith("image/")) {
        alert("Selecione uma imagem válida.");
        return;
    }

    if (arquivo && arquivo.size > 5 * 1024 * 1024) {
    alert("A foto deve ter no máximo 5 MB.");
    return;
    }

    const dados = new FormData();

    dados.append("nome", document.getElementById("nomeProfessor").value.trim());
    dados.append("email", document.getElementById("emailProfessor").value.trim());
    dados.append("senha", document.getElementById("senhaProfessor").value);
    dados.append("telefone", document.getElementById("telefoneProfessor").value.trim());
    dados.append("turma", document.getElementById("turmaProfessor").value.trim());
    dados.append("funcao", document.getElementById("funcaoProfessor").value.trim());
    dados.append("apresentacao", document.getElementById("apresentacaoProfessor").value.trim());
    dados.append("situacao", document.getElementById("situacaoProfessor").value);

    async function enviarCadastro(foto) {
        dados.append("foto", foto);

        try {
            const resposta = await fetch("salvar_professor.php", {
                method: "POST",
                body: dados
            });

            const resultado = await resposta.json();

            if (!resposta.ok || !resultado.sucesso) {
                alert(resultado.mensagem || "Não foi possível cadastrar.");
                return;
            }

            formularioProfessor.reset();
            alert(resultado.mensagem);

        } catch (erro) {
            alert("Erro de comunicação com o servidor. Tente novamente.");
        }
    }

    if (arquivo) {
        const leitor = new FileReader();

        leitor.onload = function() {
            enviarCadastro(leitor.result);
        };

        leitor.onerror = function() {
            alert("Não foi possível carregar a foto.");
        };

        leitor.readAsDataURL(arquivo);
    } else {
        enviarCadastro("");
    }
});
                                                                                    
function renderizarProfessores() {
    const lista = document.getElementById("listaProfessores");

    if (!lista) return;

    lista.innerHTML = "";

    if (!professores.length) {
        lista.textContent = "Nenhum professor cadastrado.";
        return;
    }

    professores.forEach(professor => {
        const card = document.createElement("div");
        card.className = "aluno";

        if (professor.foto) {
            const foto = document.createElement("img");
            foto.src = professor.foto;
            foto.alt = "Foto de " + professor.nome;
            foto.style.width = "100px";
            foto.style.height = "100px";
            foto.style.objectFit = "cover";
            foto.style.borderRadius = "50%";
            card.appendChild(foto);
        }

        const nome = document.createElement("h3");
        nome.textContent = professor.nome;

        const funcao = document.createElement("p");
        funcao.textContent = professor.funcao || "Professor(a)";

        const turma = document.createElement("p");
        turma.textContent = "Turma: " + (professor.turma || "Não definida");

        const situacao = document.createElement("span");
        situacao.className = "badge badge-roxo";
        situacao.textContent = professor.situacao || "Ativo";

        card.append(nome, funcao, turma, situacao);
        lista.appendChild(card);
    });
}


/* =========================
   MURAL PÚBLICO
========================= */

function renderizarMuralPublico() {
    const mural = document.getElementById("muralProfessores");

    if (!mural) return;

    mural.innerHTML = "";

    const equipe = professores.filter(p =>
        p.situacao === "Ativo"
    );

    if (!equipe.length) {
        mural.textContent = "Nossa equipe será apresentada em breve.";
        return;
    }

    equipe.forEach(professor => {
        const card = document.createElement("div");
        card.className = "aluno";

        if (professor.foto) {
            const foto = document.createElement("img");
            foto.src = professor.foto;
            foto.alt = "Foto de " + professor.nome;
            foto.style.width = "130px";
            foto.style.height = "130px";
            foto.style.objectFit = "cover";
            foto.style.borderRadius = "50%";
            card.appendChild(foto);
        }

        const nome = document.createElement("h3");
        nome.textContent = professor.nome;

        const funcao = document.createElement("p");
        funcao.textContent = professor.funcao || "Professor(a)";

        const apresentacao = document.createElement("p");
        apresentacao.textContent =
            professor.apresentacao || "Conheça nossa equipe pedagógica.";

        card.append(nome, funcao, apresentacao);
        mural.appendChild(card);
    });
}

    /* ==========================================
       RENDERIZAR ATIVIDADES
    ========================================== */

    function renderizarAtividades() {

        const container =
            document.getElementById(
                "listaAtividades"
            );


        if (atividades.length === 0) {

            container.innerHTML = `

                <p class="muted">
                    Nenhuma atividade criada ainda.
                </p>

            `;

            return;

        }


        container.innerHTML =
            atividades
            .slice()
            .reverse()
            .map(atividade => {

                const aluno =
                    alunos.find(
                        a =>
                        a.id ===
                        atividade.aluno
                    );


                return `

                    <div class="atividade">

                        <h3>
                            ${atividade.titulo}
                        </h3>

                        <span class="badge badge-roxo">

                            ${aluno
                                ? aluno.nome
                                : "Aluno"}

                        </span>


                        <p>

                            ${atividade.componente}
                            ·
                            ${atividade.habilidade}

                        </p>


                        <p>

                            <strong>
                                Objetivo:
                            </strong>

                            ${atividade.objetivo}

                        </p>

                    </div>

                `;

            })
            .join("");

    }


    /* ==========================================
       FREQUÊNCIA
    ========================================== */

    function renderizarFrequencia() {

        const tabela =
            document.getElementById(
                "tabelaFrequencia"
            );


        tabela.innerHTML =
            alunos.map(aluno => {

                const total =
                    aluno.presencas +
                    aluno.faltas;


                const frequencia =
                    total === 0
                    ? 0
                    : Math.round(
                        aluno.presencas /
                        total * 100
                    );


                return `

                    <tr>

                        <td>
                            <strong>
                                ${aluno.nome}
                            </strong>
                        </td>


                        <td>
                            ${aluno.presencas}
                        </td>


                        <td>
                            ${aluno.faltas}
                        </td>


                        <td>

                            <span
                                class="badge
                                ${
                                    frequencia >= 80
                                    ? "badge-verde"
                                    : "badge-amarelo"
                                }">

                                ${frequencia}%

                            </span>

                        </td>


                        <td>

                            <button
                                class="btn secondary"
                                onclick="
                                registrarPresenca(${aluno.id})
                                ">

                                Presença

                            </button>


                            <button
                                class="btn"
                                style="background:#dc4b61"
                                onclick="
                                registrarFalta(${aluno.id})
                                ">

                                Falta

                            </button>

                        </td>

                    </tr>

                `;

            }).join("");

    }


    /* ==========================================
       PRESENÇA
    ========================================== */

    function registrarPresenca(id) {

        const aluno =
            alunos.find(
                a => a.id === id
            );


        aluno.presencas++;

        salvarDados();

        atualizarTudo();

    }


    /* ==========================================
       FALTA
    ========================================== */

    function registrarFalta(id) {

        const aluno =
            alunos.find(
                a => a.id === id
            );


        aluno.faltas++;

        salvarDados();

        atualizarTudo();

    }


    /* ==========================================
       SELECTS
    ========================================== */

    function atualizarSelects() {

        const selectAtividade =
            document.getElementById(
                "alunoAtividade"
            );


        const selectRelatorio =
            document.getElementById(
                "alunoRelatorio"
            );


        const options =
            alunos.map(aluno => `

                <option value="${aluno.id}">

                    ${aluno.nome}

                </option>

            `).join("");


        selectAtividade.innerHTML =
            options;

        selectRelatorio.innerHTML =
            options;


        gerarRelatorio();

    }


    /* ==========================================
       RELATÓRIO
    ========================================== */

    function gerarRelatorio() {

        const select =
            document.getElementById(
                "alunoRelatorio"
            );


        if (!select.value) {

            document.getElementById(
                "relatorio"
            ).innerHTML = "";

            return;

        }


        const aluno =
            alunos.find(
                a =>
                a.id ===
                Number(select.value)
            );


        if (!aluno) return;


        const total =
            aluno.presencas +
            aluno.faltas;


        const frequencia =
            total === 0
            ? 0
            : Math.round(
                aluno.presencas /
                total * 100
            );


        const atividadesAluno =
            atividades.filter(
                atividade =>
                atividade.aluno === aluno.id
            );


        document.getElementById(
            "relatorio"
        ).innerHTML = `

            <div
                style="
                border-bottom:
                1px solid #e7e1ef;
                padding-bottom:15px;
                ">

                <h2>
                    ${aluno.nome}
                </h2>

                <p class="muted">

                    ${aluno.serie || ""}
                    ·
                    Dificuldade:
                    ${aluno.dificuldade}

                </p>

            </div>


            <div class="cards"
                 style="margin-top:20px">


                <div class="card">

                    <span class="muted">
                        Frequência
                    </span>

                    <h2>
                        ${frequencia}%
                    </h2>

                </div>


                <div class="card">

                    <span class="muted">
                        Atividades
                    </span>

                    <h2>
                        ${atividadesAluno.length}
                    </h2>

                </div>


                <div class="card">

                    <span class="muted">
                        Presenças
                    </span>

                    <h2>
                        ${aluno.presencas}
                    </h2>

                </div>


                <div class="card">

                    <span class="muted">
                        Faltas
                    </span>

                    <h2>
                        ${aluno.faltas}
                    </h2>

                </div>

            </div>


            <div class="grid-2"
                 style="margin-top:20px">


                <div>

                    <h3>
                        Observações pedagógicas
                    </h3>

                    <p style="margin-top:10px">

                        ${
                            aluno.observacoes ||
                            "Nenhuma observação registrada."
                        }

                    </p>

                </div>


                <div>

                    <h3>
                        Atividades realizadas
                    </h3>


                    ${
                        atividadesAluno.length === 0

                        ?

                        `<p class="muted"
                           style="margin-top:10px">

                            Nenhuma atividade
                            registrada.

                        </p>`

                        :

                        atividadesAluno
                        .map(
                            atividade => `

                                <div
                                    style="
                                    padding:12px 0;
                                    border-bottom:
                                    1px solid #e7e1ef;
                                    ">

                                    <strong>
                                        ${atividade.titulo}
                                    </strong>

                                    <p class="muted">

                                        ${atividade.componente}

                                    </p>

                                    <p
                                        style="
                                        font-size:12px;
                                        margin-top:5px;
                                        ">

                                        ${
                                            atividade.objetivo
                                        }

                                    </p>

                                </div>

                            `
                        )
                        .join("")

                    }

                </div>

            </div>

        `;

    }


    /* ==========================================
       DASHBOARD
    ========================================== */

    function atualizarDashboard() {

        document.getElementById(
            "totalAlunos"
        ).textContent =
            alunos.length;


        document.getElementById(
            "totalAtividades"
        ).textContent =
            atividades.length;


        let presencas = 0;
        let faltas = 0;


        alunos.forEach(aluno => {

            presencas += aluno.presencas;

            faltas += aluno.faltas;

        });


        const total =
            presencas +
            faltas;


        const media =
            total === 0
            ? 0
            : Math.round(
                presencas /
                total * 100
            );


        document.getElementById(
            "frequenciaMedia"
        ).textContent =
            media + "%";


        const atencao =
            alunos.filter(
                aluno =>
                    aluno.nivel === "Inicial" ||
                    aluno.faltas >= 3
            ).length;


        document.getElementById(
            "alunosAtencao"
        ).textContent =
            atencao;


        const resumo =
            document.getElementById(
                "resumoAlunos"
            );


        resumo.innerHTML =
            alunos.slice(0, 5)
            .map(aluno => {

                const total =
                    aluno.presencas +
                    aluno.faltas;


                const freq =
                    total === 0
                    ? 0
                    : Math.round(
                        aluno.presencas /
                        total * 100
                    );


                return `

                    <div
                        style="
                        padding:12px 0;
                        border-bottom:
                        1px solid #e7e1ef;
                        ">

                        <div
                            style="
                            display:flex;
                            justify-content:
                            space-between;
                            ">

                            <strong>
                                ${aluno.nome}
                            </strong>

                            <span
                                class="badge badge-roxo">

                                ${aluno.dificuldade}

                            </span>

                        </div>


                        <p
                            class="muted"
                            style="margin-top:5px">

                            ${aluno.serie || ""}

                        </p>


                        <div class="progress">

                            <span
                                style="
                                width:${freq}%
                                ">

                            </span>

                        </div>

                    </div>

                `;

            })
            .join("");


        if (alunos.length === 0) {

            resumo.innerHTML = `

                <p class="muted">

                    Nenhum aluno cadastrado.

                </p>

            `;

        }

    }


    /* ==========================================
       ATUALIZAR TUDO
    ========================================== */

    function atualizarTudo() {

    salvarDados();

    // ALUNOS
    renderizarAlunos();

    // ATIVIDADES
    renderizarAtividades();

    // FREQUÊNCIA
    renderizarFrequencia();

    // LISTAS E DASHBOARD
    atualizarSelects();

    atualizarDashboard();

    // PROFESSORES
    renderizarProfessores();
    
  // MURAL PÚBLICO
    renderizarMuralPublico()
    
    // NOVAS FUNÇÕES
    atualizarSelectsTurmas();

    renderizarTurmas();

    mostrarHistorico();

}

async function carregarProfessoresBanco() {
    try {
        const resposta = await fetch("listar_professores.php", {
            credentials: "same-origin"
        });

        if (!resposta.ok) {
            throw new Error("Erro ao consultar professores.");
        }

        const resultado = await resposta.json();

        if (!resultado.sucesso) {
            throw new Error("Não foi possível carregar professores.");
        }

        professores = resultado.professores.map(professor => ({
            id: Number(professor.professor_id),
            nome: professor.nome,
            telefone: professor.telefone || "",
            email: professor.email || "",
            turma: professor.turma_responsavel || "",
            situacao: professor.situacao || "Ativo",
            foto: professor.foto || "",
            apresentacao: professor.apresentacao || "",
            funcao: professor.funcao || ""
        }));
        
      renderizarProfessores();
      renderizarMuralPublico();

      const seletorProfessor = document.getElementById("professorTurma");

    seletorProfessor.innerHTML =
    '<option value="">Selecione o professor</option>' +
    professores
        .filter(professor => professor.situacao === "Ativo")
        .map(professor =>
            `<option value="${professor.id}">${escaparHTML(professor.nome)}</option>`
        )
        .join("");
      
        
    } catch (erro) {
        console.error("Erro ao carregar professores:", erro);
        alert("Não foi possível carregar a lista de professores.");
    }
}

async function carregarTurmasBanco() {
    try {
        const resposta = await fetch("listar_turmas.php", {
            credentials: "same-origin"
        });

        if (!resposta.ok) {
            throw new Error("Erro ao consultar turmas.");
        }

        const resultado = await resposta.json();

        if (!resultado.sucesso) {
            throw new Error("Não foi possível carregar as turmas.");
        }

        turmas = resultado.turmas.map(turma => ({
            id: Number(turma.id),
            nome: turma.nome,
            serie: turma.serie || "",
            professor: turma.professor || "",
            situacao: turma.situacao || "Ativa"
        }));

        renderizarTurmas();

        const seletor = document.getElementById("turmaVinculo");

        seletor.innerHTML =
            '<option value="">Selecione a turma</option>' +
            turmas.map(turma =>
                `<option value="${turma.id}">${escaparHTML(turma.nome)}</option>`
            ).join("");

    } catch (erro) {
        console.error("Erro ao carregar turmas:", erro);
        alert("Não foi possível carregar as turmas do banco de dados.");
    }
}

async function carregarAlunosBanco() {

    try {

        const resposta = await fetch("listar_alunos.php", {
            credentials: "same-origin"
        });

        if (!resposta.ok) {
            throw new Error("Erro ao consultar o banco.");
        }

        const resultado = await resposta.json();

        if (!resultado.sucesso) {
            throw new Error("Não foi possível carregar os alunos.");
        }

        alunos = resultado.alunos.map(aluno => ({
            id: Number(aluno.id),
            nome: aluno.nome,
            nascimento: aluno.data_nascimento,
            responsavel: aluno.responsavel,
            telefone: aluno.telefone_responsavel,
            escola: aluno.escola || "",
            serie: aluno.serie || "",
            dificuldade: aluno.dificuldade || "",
            nivel: aluno.nivel || "",
            observacoes: aluno.observacoes || "",
            presencas: 0,
            faltas: 0
        }));

        atualizarTudo();

    } catch (erro) {

        console.error(erro);

        alert("Não foi possível carregar os alunos do banco de dados.");

        atualizarTudo();

    }

}

async function carregarAtividadesBanco() {

    try {

        const resposta = await fetch("listar_atividades.php", {
            credentials: "same-origin"
        });

        if (!resposta.ok) {
            throw new Error("Erro ao consultar atividades.");
        }

        const resultado = await resposta.json();

        if (!resultado.sucesso) {
            throw new Error("Não foi possível carregar as atividades.");
        }

        atividades = resultado.atividades.map(atividade => ({
            id: Number(atividade.id),
            aluno: Number(atividade.aluno_id),
            alunoNome: atividade.aluno_nome || "",
            componente: atividade.componente || "",
            habilidade: atividade.habilidade || "",
            titulo: atividade.titulo || "",
            enunciado: atividade.enunciado || "",
            objetivo: atividade.objetivo || ""
        }));

        atualizarTudo();

    } catch (erro) {

        console.error(erro);

        alert("Não foi possível carregar as atividades do banco de dados.");

    }

}

/* ==========================================
   INICIALIZAÇÃO
========================================== */
    

carregarAlunosBanco();

carregarAtividadesBanco();

carregarProfessoresBanco().then(() => {
    carregarTurmasBanco();
});



</script>

</body>
</html>