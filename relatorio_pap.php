<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Dino Verse - Relatório PAP 2025/2026</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
:root{--gold:#ffd166;--gold-strong:#f6b73c;--mint:#6fffe9;--green:#44d17a;--bg:#07100c;--panel:#0d1b14;--panel-2:#13241b;--ink:#edf8f1;--muted:#a9c5b6;--line:rgba(127,255,212,.18);--line-gold:rgba(255,209,102,.26);--danger:#ff7b7b;--sidebar:292px}
*,*::before,*::after{box-sizing:border-box}
html{scroll-behavior:smooth;scroll-padding-top:86px}
body{margin:0;font-family:Inter,Arial,sans-serif;background:radial-gradient(circle at top left,rgba(68,209,122,.12),transparent 36%),var(--bg);color:var(--ink);line-height:1.72}
a{color:var(--mint)}
p{margin:0 0 16px;color:var(--muted)}
strong{color:var(--ink)}
code{font-family:"JetBrains Mono",Consolas,monospace}
pre{margin:18px 0 24px;padding:18px 20px;overflow:auto;background:#07110d;border:1px solid var(--line);border-radius:8px;color:#dffbf1;font-size:13px;line-height:1.55}
table{width:100%;border-collapse:collapse;margin:18px 0 24px;font-size:14px}
th,td{padding:11px 12px;border:1px solid var(--line);text-align:left;vertical-align:top}
th{background:rgba(255,209,102,.08);color:var(--gold);font-weight:700}
td{color:var(--muted)}
ul,ol{margin:10px 0 18px 22px;color:var(--muted)}
li{margin:6px 0}
blockquote{margin:22px 0;padding:14px 18px;border-left:3px solid var(--gold);background:rgba(255,209,102,.06);color:#dbeee4;border-radius:0 8px 8px 0}
#menu-toggle{display:none;position:fixed;top:12px;left:12px;z-index:200;border:1px solid var(--line);background:var(--panel);color:var(--mint);border-radius:8px;width:42px;height:42px;font-size:22px}
#overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.62);z-index:90}
#sidebar{position:fixed;inset:0 auto 0 0;width:var(--sidebar);height:100vh;overflow:auto;background:rgba(9,21,15,.98);border-right:1px solid var(--line);z-index:100;padding:18px 0}
.side-head{padding:0 20px 14px;border-bottom:1px solid var(--line);margin-bottom:12px}
.side-head h2{margin:0;color:var(--mint);font-size:13px;letter-spacing:2px;text-transform:uppercase}
.side-head p{margin:2px 0 0;font-size:12px}
nav a{display:block;padding:7px 20px 7px 23px;text-decoration:none;color:var(--muted);font-size:13px;border-left:3px solid transparent}
nav a:hover,nav a.active{color:var(--mint);background:rgba(111,255,233,.06);border-left-color:var(--mint)}
nav a.sub{padding-left:38px;font-size:12px}
nav a.sub2{padding-left:52px;font-size:11px;color:#86a898}
#main{margin-left:var(--sidebar)}
#topbar{position:sticky;top:0;z-index:50;height:64px;padding:0 38px;background:rgba(7,16,12,.92);backdrop-filter:blur(10px);border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between}
.brand{font-weight:800;letter-spacing:1px}.brand span{color:var(--gold)}
.actions{display:flex;align-items:center;gap:10px}.badge{font-size:12px;color:var(--mint);border:1px solid var(--line);border-radius:999px;padding:5px 12px;background:rgba(111,255,233,.06)}
.print-btn{border:1px solid var(--line-gold);background:rgba(255,209,102,.08);color:var(--gold);border-radius:8px;padding:7px 12px;cursor:pointer;font-weight:700}
#content{max-width:1040px;margin:0 auto;padding:38px}
section{margin:0 0 28px}.divider{height:1px;background:linear-gradient(90deg,transparent,var(--line-gold),transparent);margin:38px 0}
h1,h2,h3,h4{line-height:1.2;color:var(--ink)}
h1{font-size:2.6rem;margin:0 0 10px;font-weight:800}
h2{font-size:1.62rem;margin:0 0 16px;padding-bottom:9px;border-bottom:2px solid var(--line-gold);color:var(--gold)}
h3{font-size:1.18rem;margin:28px 0 12px;color:var(--mint)}
h4{font-size:1rem;margin:22px 0 8px;color:#fff4c7}
.cover{min-height:calc(100vh - 120px);display:grid;align-content:center;text-align:center;padding:44px 18px}
.school{font-size:13px;letter-spacing:3px;text-transform:uppercase}.course{font-size:13px}.label{color:var(--gold);letter-spacing:4px;text-transform:uppercase;font-weight:700;margin-top:28px}
.cover h1{font-size:4rem;background:linear-gradient(120deg,#fff,var(--gold));-webkit-background-clip:text;background-clip:text;color:transparent}
.subtitle{font-size:1.35rem;color:var(--mint);font-weight:300}.meta{margin-top:34px;color:var(--muted);font-size:14px}.meta p{margin-bottom:6px}
.summary-grid,.metric-grid,.tool-grid{display:grid;gap:14px;margin:18px 0 24px}
.summary-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.metric-grid{grid-template-columns:repeat(4,minmax(0,1fr))}.tool-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
.card,.metric,.tool{background:linear-gradient(180deg,rgba(19,36,27,.98),rgba(12,25,18,.98));border:1px solid var(--line);border-radius:8px;padding:16px}
.card h3,.tool h3{margin-top:0}.metric strong{display:block;font-size:2rem;color:var(--gold);line-height:1}.metric span{font-size:12px;color:var(--muted);text-transform:uppercase;letter-spacing:1px}
.figure{margin:20px 0;text-align:center}.figure img{max-width:100%;height:auto;max-height:170px;border-radius:8px;border:1px solid var(--line);background:var(--panel);padding:10px}.caption{font-size:12px;color:#86a898;font-style:italic}
.gantt td:not(:first-child){text-align:center;min-width:42px}.bar{background:linear-gradient(90deg,var(--gold),var(--mint));opacity:.72}
.status-ok{color:var(--green);font-weight:700}.status-risk{color:var(--danger);font-weight:700}
.fade-in{opacity:0;transform:translateY(16px);transition:opacity .45s ease,transform .45s ease}.fade-in.visible{opacity:1;transform:none}
@media(max-width:860px){#menu-toggle{display:block}#sidebar{transform:translateX(-100%);transition:transform .22s ease}#sidebar.open{transform:none}#overlay.open{display:block}#main{margin-left:0}#topbar{padding:0 14px 0 62px}.badge{display:none}#content{padding:24px 16px}.cover h1{font-size:2.4rem}.summary-grid,.metric-grid,.tool-grid{grid-template-columns:1fr}table{display:block;overflow:auto}}
@media print{#sidebar,#menu-toggle,#overlay,#topbar{display:none!important}#main{margin-left:0}body{background:#fff;color:#111}#content{max-width:none;padding:0 22mm}p,td,li{color:#333}h2{color:#111;border-bottom-color:#ccc}.card,.metric,.tool,pre{break-inside:avoid;background:#fff;border-color:#ddd;color:#111}.cover{min-height:90vh}.fade-in{opacity:1;transform:none}a{color:#111}}
</style>
</head>
<body>
<button id="menu-toggle" aria-label="Abrir índice">☰</button>
<div id="overlay"></div>
<aside id="sidebar">
  <div class="side-head"><h2>Índice</h2><p>Relatório PAP | Dino Verse</p></div>
  <nav>
    <a href="#capa">Capa</a>
    <a href="#resumo">Resumo</a>
    <a href="#introducao">Introdução</a>
    <a href="#problema">1. Problema</a>
    <a href="#objetivos">2. Objetivos</a>
    <a href="#requisitos">3. Requisitos</a>
    <a href="#planificacao">4. Planificação</a>
    <a href="#ferramentas">5. Ferramentas</a>
    <a href="#arquitetura">6. Arquitetura</a>
    <a href="#metodologia">7. Metodologia</a>
    <a href="#implementacao">8. Implementação</a>
    <a href="#auth" class="sub">8.1 Autenticação</a>
    <a href="#museu" class="sub">8.2 Museu 3D</a>
    <a href="#salas" class="sub">8.3 Salas Temáticas</a>
    <a href="#tablet" class="sub2">Tablet Interativo</a>
    <a href="#estatisticas" class="sub">8.4 Estatísticas</a>
    <a href="#seguranca" class="sub">8.5 Segurança</a>
    <a href="#base-dados">9. Base de Dados</a>
    <a href="#testes">10. Testes</a>
    <a href="#dificuldades">11. Dificuldades</a>
    <a href="#conclusao">12. Conclusão</a>
    <a href="#glossario">Glossário</a>
    <a href="#referencias">Referências</a>
  </nav>
</aside>
<main id="main">
<header id="topbar">
  <div class="brand"><span>DINO VERSE</span> · Relatório PAP</div>
  <div class="actions"><span class="badge">Joel Moreira Silva · 2025/2026</span><button class="print-btn" onclick="window.print()">Imprimir / PDF</button></div>
</header>
<div id="content">

<section id="capa" class="cover fade-in">
  <p class="school">Escola Secundária de Mem Martins</p>
  <p class="course">Curso Profissional de Técnico de Gestão e Programação de Sistemas Informáticos</p>
  <p class="label">Relatório da Prova de Aptidão Profissional</p>
  <h1>DINO VERSE</h1>
  <p class="subtitle">Museu Virtual 3D sobre dinossauros e eras geológicas</p>
  <div class="meta">
    <p><strong>Autor:</strong> Joel Moreira Silva · <strong>Email:</strong> joelmoreirauy@icloud.com</p>
    <p><strong>Orientadoras:</strong> Manuela Mendes e Mónica Mendinhos</p>
    <p><strong>Ano letivo:</strong> 2025/2026 · <strong>Data prevista:</strong> 25/06/2026</p>
  </div>
</section>
<div class="divider"></div>

<section id="resumo" class="fade-in">
  <h2>Resumo</h2>
  <p>O projeto <strong>Dino Verse</strong> consiste no desenvolvimento de um museu virtual 3D acessível através do navegador, onde o utilizador pode explorar ambientes dedicados aos períodos Triásico, Jurássico e Cretácico. A aplicação combina programação web, renderização 3D, modelos GLB, navegação em primeira pessoa, autenticação de utilizadores e registo de estatísticas de visita.</p>
  <p>Este relatório descreve o problema identificado, os objetivos definidos, a metodologia de desenvolvimento, as tecnologias utilizadas, a estrutura da aplicação, os principais módulos implementados, a base de dados, os testes realizados e as melhorias futuras. Para além da descrição visual do produto, é apresentada também uma explicação técnica das decisões tomadas durante o desenvolvimento.</p>
  <div class="summary-grid">
    <div class="card"><h3>Produto final</h3><p>Museu interativo com sala principal, portais para três salas temáticas, painéis informativos, modelos 3D e som ambiente.</p></div>
    <div class="card"><h3>Valor educativo</h3><p>Apresenta conteúdos paleontológicos de forma visual e explorável, tornando a aprendizagem mais próxima de uma visita a museu.</p></div>
  </div>
  <p><strong>Palavras-chave:</strong> PAP, Three.js, WebGL, PHP, MySQL, museu virtual, dinossauros, interação 3D.</p>
</section>
<div class="divider"></div>

<section id="introducao" class="fade-in">
  <h2>Introdução</h2>
  <p>A Prova de Aptidão Profissional representa a conclusão prática do curso profissional, permitindo demonstrar competências técnicas, autonomia, capacidade de investigação e resolução de problemas. Neste contexto, foi desenvolvido o Dino Verse, uma aplicação web que transforma conteúdos sobre dinossauros numa experiência imersiva.</p>
  <p>A escolha do tema surgiu da intenção de unir educação, tecnologia e entretenimento. Em vez de apresentar apenas texto ou imagens estáticas, o projeto coloca o visitante dentro de um espaço digital, onde pode observar modelos, consultar informações, mudar de sala e acompanhar a evolução das eras geológicas.</p>
</section>
<div class="divider"></div>

<section id="problema" class="fade-in">
  <h2>1. Descrição do Problema</h2>
  <p>Grande parte dos recursos educativos sobre dinossauros continua a ser apresentada em formatos pouco interativos, como manuais, apresentações ou vídeos. Embora estes formatos sejam úteis, nem sempre conseguem captar a atenção de alunos habituados a ambientes digitais dinâmicos.</p>
  <p>As visitas a museus físicos também podem ser limitadas por distância, custos, horários ou disponibilidade. Assim, foi identificada a oportunidade de criar uma alternativa digital acessível, em português, capaz de simular uma visita a um museu e de apresentar informação científica de forma visual e interativa.</p>
  <h3>1.1 Contextualização</h3>
  <p>Os ambientes digitais em 3D são cada vez mais utilizados em educação porque permitem observar objetos, relações espaciais e contextos que seriam difíceis de representar apenas com texto. No caso da paleontologia, a escala dos animais, a organização por períodos geológicos e a comparação entre espécies beneficiam muito de uma abordagem visual.</p>
  <h3>1.2 Público-alvo</h3>
  <p>O projeto foi pensado principalmente para alunos, professores e visitantes interessados em dinossauros, museus virtuais e tecnologias interativas. A interface procura ser simples para utilizadores sem experiência técnica, mas suficientemente completa para demonstrar competências de programação, design e integração de sistemas.</p>
  <h3>1.3 Proposta de solução</h3>
  <p>A solução proposta foi criar uma aplicação web com uma sala principal e várias salas temáticas, onde o utilizador pode deslocar-se livremente, interagir com quadros, consultar painéis e observar modelos 3D. Desta forma, o conteúdo deixa de ser apenas consultado e passa a ser explorado.</p>
</section>
<div class="divider"></div>

<section id="objetivos" class="fade-in">
  <h2>2. Objetivos</h2>
  <h3>2.1 Objetivo geral</h3>
  <p>Desenvolver um museu virtual 3D funcional, educativo e visualmente apelativo, acessível através de um navegador web, que permita ao utilizador explorar salas temáticas sobre dinossauros e eras geológicas.</p>
  <h3>2.2 Objetivos específicos</h3>
  <ul>
    <li>Criar uma aplicação web com autenticação, registo e controlo de sessão.</li>
    <li>Implementar navegação em primeira pessoa com teclado e rato.</li>
    <li>Construir uma sala principal e três salas temáticas: Triásico, Jurássico e Cretácico.</li>
    <li>Integrar modelos 3D em formato GLB através de Three.js e GLTFLoader.</li>
    <li>Adicionar quadros, fósseis, portais, iluminação, som ambiente e painéis informativos.</li>
    <li>Desenvolver um tablet 3D interativo para alternar espécies e consultar dados.</li>
    <li>Registar tempos de visita por sala e apresentar estatísticas no dashboard.</li>
    <li>Garantir uma interface organizada, responsiva e adequada ao contexto educativo.</li>
  </ul>
</section>
<div class="divider"></div>

<section id="requisitos" class="fade-in">
  <h2>3. Requisitos do Sistema</h2>
  <h3>3.1 Requisitos funcionais</h3>
  <table>
    <tr><th>Código</th><th>Requisito</th><th>Estado</th></tr>
    <tr><td>RF01</td><td>Permitir registo e autenticação de utilizadores.</td><td class="status-ok">Implementado</td></tr>
    <tr><td>RF02</td><td>Permitir explorar o museu em primeira pessoa com WASD e rato.</td><td class="status-ok">Implementado</td></tr>
    <tr><td>RF03</td><td>Disponibilizar salas para Triásico, Jurássico e Cretácico.</td><td class="status-ok">Implementado</td></tr>
    <tr><td>RF04</td><td>Mostrar modelos 3D, quadros e textos informativos.</td><td class="status-ok">Implementado</td></tr>
    <tr><td>RF05</td><td>Registar tempo de permanência por sala.</td><td class="status-ok">Implementado</td></tr>
    <tr><td>RF06</td><td>Apresentar dados estatísticos num dashboard.</td><td class="status-ok">Implementado</td></tr>
    <tr><td>RF07</td><td>Permitir interação com quadros, placas, portas e botões 3D através de raycasting.</td><td class="status-ok">Implementado</td></tr>
    <tr><td>RF08</td><td>Apresentar ecrã de carregamento para acompanhar a preparação dos assets.</td><td class="status-ok">Implementado</td></tr>
  </table>
  <h3>3.2 Requisitos não funcionais</h3>
  <ul>
    <li><strong>Usabilidade:</strong> navegação simples, instruções visíveis e feedback ao interagir com objetos.</li>
    <li><strong>Compatibilidade:</strong> funcionamento em navegadores modernos com suporte WebGL.</li>
    <li><strong>Segurança:</strong> passwords guardadas com hash, queries preparadas e validação de sessão.</li>
    <li><strong>Manutenção:</strong> separação por ficheiros principais, salas temáticas, estilos, modelos e imagens.</li>
    <li><strong>Desempenho:</strong> carregamento progressivo com ecrã de loading e reutilização de funções comuns.</li>
    <li><strong>Acessibilidade técnica:</strong> execução no browser sem instalação de aplicações externas.</li>
    <li><strong>Escalabilidade:</strong> possibilidade de adicionar novas salas, modelos e conteúdos sem alterar a lógica principal.</li>
  </ul>
</section>
<div class="divider"></div>

<section id="planificacao" class="fade-in">
  <h2>4. Planificação do Trabalho</h2>
  <p>O desenvolvimento foi dividido em fases para reduzir risco e permitir evolução gradual: primeiro a estrutura do museu, depois a interação, os conteúdos, a base de dados e a documentação.</p>
  <table>
    <tr><th>Fase</th><th>Descrição</th><th>Duração estimada</th></tr>
    <tr><td>1</td><td>Definição do tema, público-alvo e objetivos.</td><td>1 semana</td></tr>
    <tr><td>2</td><td>Pesquisa de referências, ferramentas e conteúdos.</td><td>2 semanas</td></tr>
    <tr><td>3</td><td>Estrutura base: páginas PHP, sessão, sala principal e assets.</td><td>2 semanas</td></tr>
    <tr><td>4</td><td>Construção das salas 3D, portais, luzes, colisões e HUD.</td><td>4 semanas</td></tr>
    <tr><td>5</td><td>Integração de modelos, quadros, tablet 3D e painéis informativos.</td><td>3 semanas</td></tr>
    <tr><td>6</td><td>Base de dados, estatísticas, testes e correções.</td><td>2 semanas</td></tr>
    <tr><td>7</td><td>Relatório, apresentação e preparação da defesa.</td><td>1 semana</td></tr>
  </table>
  <table class="gantt">
    <tr><th>Tarefa</th><th>S1</th><th>S2</th><th>S3</th><th>S4</th><th>S5</th><th>S6</th><th>S7</th><th>S8</th><th>S9</th><th>S10</th><th>S11</th><th>S12</th><th>S13</th><th>S14</th></tr>
    <tr><td>Tema e objetivos</td><td class="bar"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td>Pesquisa e requisitos</td><td></td><td class="bar"></td><td class="bar"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td>Estrutura base</td><td></td><td></td><td></td><td class="bar"></td><td class="bar"></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td>Ambiente 3D</td><td></td><td></td><td></td><td></td><td class="bar"></td><td class="bar"></td><td class="bar"></td><td class="bar"></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
    <tr><td>Conteúdos e interação</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td class="bar"></td><td class="bar"></td><td class="bar"></td><td></td><td></td><td></td><td></td></tr>
    <tr><td>Testes e correções</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td class="bar"></td><td class="bar"></td><td></td><td></td></tr>
    <tr><td>Documentação</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td class="bar"></td><td class="bar"></td><td class="bar"></td></tr>
  </table>
</section>
<div class="divider"></div>

<section id="ferramentas" class="fade-in">
  <h2>5. Ferramentas e Tecnologias</h2>
  <div class="tool-grid">
    <div class="tool"><h3>HTML, CSS e JavaScript</h3><p>Base da interface, organização visual, interação do utilizador e controlo da experiência no navegador.</p></div>
    <div class="tool"><h3>Three.js e WebGL</h3><p>Criação da cena 3D, câmaras, luzes, materiais, texturas, raycasting, animações e carregamento de modelos GLB.</p></div>
    <div class="tool"><h3>PHP e MySQL</h3><p>Gestão de autenticação, sessões, ligação à base de dados e persistência de estatísticas de utilização.</p></div>
    <div class="tool"><h3>XAMPP, VS Code e GitHub</h3><p>Ambiente local de desenvolvimento, edição do código e controlo de versões do projeto.</p></div>
  </div>
  <div class="figure"><img src="Relatorio PAP/Imagens/three.png" alt="Logótipo Three.js"><p class="caption">Figura 1 - Three.js, tecnologia principal para o ambiente 3D.</p></div>
</section>
<div class="divider"></div>

<section id="arquitetura" class="fade-in">
  <h2>6. Arquitetura da Aplicação</h2>
  <p>A aplicação está organizada por páginas e recursos, separando a autenticação, o museu principal, as salas temáticas, os estilos, os modelos 3D, as imagens e os ficheiros de áudio. Esta estrutura facilita a manutenção e permite evoluir cada sala sem alterar todo o projeto.</p>
  <p>Foi adotada uma arquitetura simples e adequada à dimensão da PAP: o PHP trata a sessão, a base de dados e as páginas protegidas; o JavaScript controla a experiência 3D no cliente; o MySQL guarda utilizadores e logs; e as pastas de assets concentram imagens, modelos e áudio. Esta divisão reduz dependências desnecessárias e mantém o projeto compatível com alojamento web tradicional.</p>
  <table>
    <tr><th>Componente</th><th>Função</th></tr>
    <tr><td><code>config.php</code></td><td>Inicia a sessão e cria a ligação PDO à base de dados MySQL.</td></tr>
    <tr><td><code>login.php</code> / <code>register.php</code></td><td>Gerem autenticação, validação de dados e criação de conta.</td></tr>
    <tr><td><code>index.php</code></td><td>Sala principal do museu, portas temáticas, interação inicial e navegação.</td></tr>
    <tr><td><code>triasico.php</code>, <code>jurasico.php</code>, <code>cretacico.php</code></td><td>Salas dedicadas aos períodos geológicos, com modelos 3D e conteúdos próprios.</td></tr>
    <tr><td><code>log_stats.php</code> / <code>dashboard.php</code></td><td>Registo e apresentação das estatísticas de visita.</td></tr>
    <tr><td><code>models/</code>, <code>img/</code>, <code>audio/</code></td><td>Assets utilizados para criar a experiência visual e sonora.</td></tr>
  </table>
  <h3>6.1 Fluxo de navegação</h3>
  <ol>
    <li>O utilizador acede à aplicação e realiza login ou registo.</li>
    <li>Após autenticação, é redirecionado para a sala principal.</li>
    <li>Na sala principal, pode interagir com portas, fósseis e painéis.</li>
    <li>Ao escolher uma sala, a aplicação carrega a página correspondente ao período geológico.</li>
    <li>Durante a visita, o tempo de permanência é registado e enviado para o servidor.</li>
    <li>O dashboard permite consultar estatísticas acumuladas.</li>
  </ol>
  <h3>6.2 Separação cliente-servidor</h3>
  <table>
    <tr><th>Camada</th><th>Responsabilidades</th><th>Tecnologias</th></tr>
    <tr><td>Cliente</td><td>Renderização 3D, interação, movimento, som, painéis, raycasting e animações.</td><td>HTML, CSS, JavaScript, Three.js</td></tr>
    <tr><td>Servidor</td><td>Autenticação, sessões, ligação à base de dados e receção de estatísticas.</td><td>PHP, PDO</td></tr>
    <tr><td>Dados</td><td>Armazenamento de utilizadores e registos de tempo de visita.</td><td>MySQL</td></tr>
    <tr><td>Assets</td><td>Modelos 3D, imagens, texturas, banners e áudio ambiente.</td><td>GLB, PNG, JPG, MP3</td></tr>
  </table>
</section>
<div class="divider"></div>

<section id="metodologia" class="fade-in">
  <h2>7. Metodologia de Desenvolvimento</h2>
  <p>O projeto foi desenvolvido de forma incremental. Em vez de construir todas as funcionalidades de uma só vez, foram criados protótipos sucessivos: primeiro a navegação básica, depois a sala principal, a integração de modelos, os painéis informativos, as salas temáticas, o tablet 3D, o sistema de estatísticas e, por fim, a documentação.</p>
  <h3>7.1 Investigação e recolha de referências</h3>
  <p>A fase inicial passou pela análise de museus virtuais, experiências 3D no browser, documentação do Three.js e formatos de modelos 3D. Esta investigação ajudou a definir que a aplicação deveria correr diretamente no navegador, evitando instalação de software e mantendo o acesso simples.</p>
  <h3>7.2 Prototipagem</h3>
  <p>A prototipagem começou com uma cena Three.js mínima: câmara, renderer, luzes e chão. Depois foram adicionados movimentos, paredes, colisões e objetos interativos. Esta abordagem permitiu testar cada funcionalidade isoladamente antes de juntar tudo numa experiência completa.</p>
  <h3>7.3 Integração e validação contínua</h3>
  <p>À medida que novas funcionalidades eram adicionadas, eram testados carregamento, navegação, colisões, cliques, troca de salas e compatibilidade com o sistema de login. Este processo reduziu erros acumulados e facilitou a identificação dos pontos mais sensíveis, como modelos pesados e interações 3D.</p>
  <h3>7.4 Critérios de qualidade</h3>
  <ul>
    <li>A aplicação deve ser compreensível para um visitante sem explicação técnica externa.</li>
    <li>As salas devem apresentar uma identidade visual coerente e conteúdos relacionados com o período geológico.</li>
    <li>O movimento deve ser fluido e limitado pelos obstáculos do museu.</li>
    <li>A interação deve ter feedback visual ou informativo.</li>
    <li>O código deve estar organizado por ficheiros e por responsabilidade.</li>
  </ul>
</section>
<div class="divider"></div>

<section id="implementacao" class="fade-in">
  <h2>8. Desenvolvimento e Implementação</h2>

  <h3 id="auth">8.1 Autenticação e gestão de sessão</h3>
  <p>O sistema de autenticação permite que cada visitante tenha uma sessão própria. O login valida o email e a palavra-passe, enquanto o registo cria novos utilizadores. A proteção das páginas impede acesso às salas sem sessão iniciada.</p>
  <pre><code>&lt;?php
session_start();
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $pdo-&gt;prepare("SELECT * FROM users WHERE email = ?");
    $stmt-&gt;execute([$email]);
    $user = $stmt-&gt;fetch();

    if ($user &amp;&amp; password_verify($password, $user['password'])) {
        $_SESSION['logged_in'] = true;
        $_SESSION['user_id'] = $user['id'];
        header('Location: index.php');
        exit;
    }
}
?&gt;</code></pre>

  <h3 id="museu">8.2 Construção do museu 3D</h3>
  <p>O museu foi construído com uma cena Three.js, uma câmara perspetiva, renderer WebGL, iluminação ambiente e direcional, texturas, paredes, tetos, portais e objetos interativos. A navegação utiliza <code>PointerLockControls</code>, permitindo uma sensação semelhante à de jogos em primeira pessoa.</p>
  <pre><code>const scene = new THREE.Scene();
scene.background = new THREE.Color(0x050505);
scene.fog = new THREE.Fog(0x050505, 2, 60);

const camera = new THREE.PerspectiveCamera(75, innerWidth / innerHeight, 0.1, 500);
const renderer = new THREE.WebGLRenderer({ antialias: true });
renderer.shadowMap.enabled = true;

const controls = new PointerLockControls(camera, document.body);
const raycaster = new THREE.Raycaster();</code></pre>
  <p>Para evitar que o utilizador atravesse paredes, foi implementada lógica de colisão com validação da posição antes de aplicar o movimento. Esta solução melhora a sensação de presença e mantém o visitante dentro dos limites do museu.</p>
  <h4>8.2.1 Sistema de movimento</h4>
  <p>O movimento é feito com base no estado das teclas pressionadas. Quando o utilizador carrega em W, A, S ou D, é criado um vetor de direção. Esse vetor é aplicado à posição da câmara apenas se a nova posição não gerar colisão. Assim, o movimento parece natural, mas continua controlado pelos limites da sala.</p>
  <pre><code>function updateMovement() {
  if (!controls || !controls.isLocked) return;

  moveDir.set(0, 0, 0);
  if (keys['KeyW']) moveDir.z -= 1;
  if (keys['KeyS']) moveDir.z += 1;
  if (keys['KeyA']) moveDir.x -= 1;
  if (keys['KeyD']) moveDir.x += 1;

  
}</code></pre>
  <h4>8.2.2 Sistema de colisões</h4>
  <p>Na sala principal, a colisão combina duas verificações: primeiro, confirma se o ponto está dentro do polígono que representa a área caminhável; depois, verifica a distância às paredes para criar uma margem de segurança. Esta solução impede que o visitante atravesse paredes ou fique demasiado encostado aos limites do cenário.</p>
  <pre><code>function checkCollision(pos) {
  const x = pos.x;
  const z = pos.z;

  if (!pointInPolygon(x, z, roomPoints2D)) {
    return true;
  }

  
  return false;
}</code></pre>
  <h4>8.2.3 Raycasting e objetos interativos</h4>
  <p>O raycasting funciona como um raio invisível lançado a partir da câmara. Quando o raio intersecta um objeto registado como interativo, a aplicação pode apresentar informação, alterar o cursor, abrir um painel ou executar uma ação. Este mecanismo é essencial para quadros, portas, fósseis e botões do tablet.</p>
  <pre><code>raycaster.setFromCamera(raycastPointer, camera);
const hits = raycaster.intersectObjects(interactiveObjects, true);

if (hits.length > 0) {
  const objeto = hits[0].object;
  openDetailFromObject(objeto);
}</code></pre>

  <h3 id="salas">8.3 Salas temáticas</h3>
  <p>As salas foram separadas por período geológico para organizar a informação e reforçar a narrativa educativa. Cada sala contém quadros, linhas temporais, modelos e painéis próprios.</p>
  <table>
    <tr><th>Sala</th><th>Conteúdo principal</th><th>Exemplos de modelos</th></tr>
    <tr><td>Triásico</td><td>Primeiros dinossauros, Pangeia e espécies iniciais.</td><td>Postosuchus, Nothosaurus, Herrerasaurus, Plateosaurus, Coelophysis</td></tr>
    <tr><td>Jurássico</td><td>Expansão dos grandes saurópodes e predadores.</td><td>Allosaurus, Stegosaurus, Apatosaurus, Pterodactyl</td></tr>
    <tr><td>Cretácico</td><td>Última fase dos dinossauros antes da extinção.</td><td>Tyrannosaurus Rex, Triceratops, Ankylosaurus, Spinosaurus</td></tr>
  </table>
  <h4>8.3.1 Organização visual das salas</h4>
  <p>Cada sala foi construída com chão, teto, paredes, iluminação e elementos informativos. As texturas e cores ajudam a diferenciar os espaços, enquanto os quadros e modelos 3D reforçam o conteúdo científico. Esta organização permite ao visitante perceber que está num ambiente diferente sem depender apenas do nome da sala.</p>
  <h4>8.3.2 Carregamento de modelos GLB</h4>
  <p>Os modelos são carregados através de <code>GLTFLoader</code>. Depois de carregado, cada modelo pode receber escala, posição, rotação e sombras. Esta etapa foi importante porque os modelos obtidos de diferentes fontes nem sempre têm a mesma escala ou origem espacial.</p>
  <pre><code>gltfLoader.load(data.model, gltf =&gt; {
  const dino = gltf.scene;
  dino.scale.setScalar(data.escala || 1);
  dino.position.set(data.posX, data.posY || 0, data.posZ);
  scene.add(dino);
});</code></pre>

  <h4 id="tablet">8.3.3 Tablet interativo 3D</h4>
  <p>Uma das funcionalidades mais importantes é o tablet 3D, criado como quiosque dentro das salas. O tablet apresenta informação dinâmica sobre cada espécie e permite alternar entre modelos através de botões 3D. A informação é desenhada num elemento <code>canvas</code> e aplicada como textura com <code>CanvasTexture</code>, o que permite atualizar texto e dados em tempo real.</p>
  <pre><code>function crearTabletBase(x, z, salaKey, arrayDinos) {
  indicesActuales[salaKey] = 0;
  const group = new THREE.Group();

  const base = new THREE.Mesh(
    new THREE.CylinderGeometry(1.0, 1.2, 0.35, 32),
    new THREE.MeshStandardMaterial({ color: 0x1a1a1a, metalness: 0.85, roughness: 0.15 })
  );

  group.add(base);
  
}</code></pre>
  <p>Ao clicar numa seta do tablet, a função de mudança atualiza o índice da espécie, remove o modelo anterior, carrega o novo modelo GLB e redesenha o ecrã com os dados correspondentes. Esta funcionalidade transforma o museu numa experiência mais ativa, porque o visitante não observa apenas objetos: escolhe o que quer analisar.</p>
  <pre><code>function cambiarDino(salaKey, direccion, arrayDinos, x, z, screenData) {
  indicesActuales[salaKey] =
    (indicesActuales[salaKey] + direccion + arrayDinos.length) % arrayDinos.length;

  const data = { ...arrayDinos[indicesActuales[salaKey]], posX: x, posZ: z };
  colocarDinoEnExhibicion(salaKey, data);
  screenData.actualizarPantalla(data);
}</code></pre>
  <p>O tablet melhora a organização da informação porque evita sobrecarregar a sala com excesso de texto. A informação detalhada aparece apenas quando o visitante interage, mantendo o ambiente visualmente limpo e permitindo uma leitura mais focada.</p>

  <h3 id="estatisticas">8.4 Estatísticas de utilização</h3>
  <p>O projeto regista o tempo de permanência em cada sala. Quando o utilizador entra ou sai de uma sala, a duração é enviada para o servidor através de <code>fetch()</code> e guardada na base de dados. O dashboard permite consultar esses dados por utilizador e por sala.</p>
  <div class="metric-grid">
    <div class="metric"><strong>4</strong><span>Espaços 3D</span></div>
    <div class="metric"><strong>20</strong><span>Modelos GLB no projeto</span></div>
    <div class="metric"><strong>3</strong><span>Períodos geológicos</span></div>
    <div class="metric"><strong>PHP</strong><span>Back-end e sessões</span></div>
  </div>
  <p>O registo de estatísticas foi implementado com uma combinação de <code>sessionStorage</code> e pedidos HTTP. O <code>sessionStorage</code> guarda temporariamente o identificador da sessão e o momento de entrada na sala. Quando o utilizador sai, a diferença entre o tempo atual e o tempo de entrada é calculada e enviada para <code>log_stats.php</code>.</p>
  <pre><code>function markRoomEnter(roomId) {
  const sessionId = getOrCreateSession();
  sessionStorage.setItem("museumCurrentRoom", roomId);
  sessionStorage.setItem("museumRoomEnterTime", String(Date.now()));
}

async function enviarEstadisticaRemota(sessionId, sala, duracionMs) {
  await fetch("log_stats.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ sessionId, sala, duracionMs })
  });
}</code></pre>

  <h3 id="seguranca">8.5 Segurança e proteção de dados</h3>
  <p>A aplicação utiliza sessões PHP para controlar o acesso às páginas internas. A validação de login evita que visitantes não autenticados entrem diretamente nas salas. No registo, a palavra-passe deve ser convertida com <code>password_hash()</code>, e no login deve ser verificada com <code>password_verify()</code>.</p>
  <p>Outro ponto importante é o uso de queries preparadas com PDO. Esta prática separa o comando SQL dos valores inseridos pelo utilizador, reduzindo o risco de injeção SQL. Na saída de dados para HTML, o uso de <code>htmlspecialchars()</code> evita que texto vindo da base de dados seja interpretado como código.</p>
  <blockquote><strong>Nota técnica:</strong> durante a manutenção do projeto, é importante garantir que o nome da coluna da password seja igual em todos os ficheiros e na base de dados. O relatório usa o conceito de password guardada com hash; no código, a implementação deve manter consistência entre <code>password</code> e <code>password_hash</code>.</blockquote>
</section>
<div class="divider"></div>

<section id="base-dados" class="fade-in">
  <h2>9. Base de Dados</h2>
  <p>A base de dados suporta os utilizadores e as estatísticas. As passwords não devem ser guardadas em texto simples; por isso, é utilizado <code>password_hash()</code> no registo e <code>password_verify()</code> no login. As queries são preparadas com PDO para reduzir risco de injeção SQL.</p>
  <h3>9.1 Modelo de dados</h3>
  <p>O modelo de dados é simples, mas suficiente para os objetivos do projeto. A tabela de utilizadores guarda os dados necessários à autenticação. A tabela de visitas guarda eventos de utilização associados ao utilizador e a uma sessão do browser. Esta separação evita repetir dados do utilizador em cada log e permite fazer consultas estatísticas.</p>
  <pre><code>CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(255) UNIQUE NOT NULL,
  display_name VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE visit_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  session_client_id VARCHAR(80) NOT NULL,
  room_id VARCHAR(50) NOT NULL,
  duration_ms INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
);</code></pre>
  <h3>9.2 Relações e normalização</h3>
  <p>A relação entre <code>users</code> e <code>visit_logs</code> é de um-para-muitos: um utilizador pode ter vários registos de visita. Esta organização segue uma lógica normalizada, porque os dados do utilizador ficam numa tabela própria e os eventos de visita ficam numa tabela separada.</p>
  <table>
    <tr><th>Campo</th><th>Finalidade</th><th>Observação</th></tr>
    <tr><td><code>users.id</code></td><td>Identificador único do utilizador.</td><td>Chave primária.</td></tr>
    <tr><td><code>users.email</code></td><td>Usado para login.</td><td>Deve ser único.</td></tr>
    <tr><td><code>users.password</code></td><td>Hash da palavra-passe.</td><td>Nunca deve guardar texto simples.</td></tr>
    <tr><td><code>visit_logs.user_id</code></td><td>Liga o log ao utilizador.</td><td>Chave estrangeira.</td></tr>
    <tr><td><code>visit_logs.room_id</code></td><td>Identifica a sala visitada.</td><td>Ex.: principal, triasico, jurasico, cretacico.</td></tr>
    <tr><td><code>visit_logs.duration_ms</code></td><td>Duração da visita em milissegundos.</td><td>Permite cálculos precisos.</td></tr>
  </table>
  <h3>9.3 Consultas estatísticas</h3>
  <p>O dashboard utiliza agregações SQL para somar o tempo total de visita por utilizador. Este tipo de consulta transforma os registos individuais em informação útil para análise, permitindo perceber quais utilizadores passaram mais tempo no museu.</p>
  <pre><code>SELECT
  u.display_name,
  u.email,
  SUM(v.duration_ms) / 1000 AS total_seconds,
  SEC_TO_TIME(SUM(v.duration_ms) / 1000) AS total_time_hhmmss
FROM visit_logs v
LEFT JOIN users u ON v.user_id = u.id
GROUP BY u.id, u.display_name, u.email
ORDER BY total_seconds DESC;</code></pre>
</section>
<div class="divider"></div>

<section id="testes" class="fade-in">
  <h2>10. Testes e Validação</h2>
  <table>
    <tr><th>Teste</th><th>Procedimento</th><th>Resultado esperado</th></tr>
    <tr><td>Login válido</td><td>Inserir credenciais corretas.</td><td>Entrada na sala principal.</td></tr>
    <tr><td>Login inválido</td><td>Inserir email ou palavra-passe incorretos.</td><td>Mensagem de erro sem iniciar sessão.</td></tr>
    <tr><td>Navegação</td><td>Usar WASD, rato e portais.</td><td>Movimento fluido e transição correta entre salas.</td></tr>
    <tr><td>Colisões</td><td>Tentar atravessar paredes e limites.</td><td>Movimento bloqueado nos limites definidos.</td></tr>
    <tr><td>Interação</td><td>Clicar em quadros, tablet e setas.</td><td>Abertura de painéis e troca de dinossauro.</td></tr>
    <tr><td>Estatísticas</td><td>Entrar e sair de salas.</td><td>Registo de duração na tabela de visitas.</td></tr>
    <tr><td>Responsividade</td><td>Abrir em diferentes larguras de ecrã.</td><td>Interface ajustada sem sobreposição de texto.</td></tr>
  </table>
  <p>Os testes permitiram detetar problemas comuns em aplicações 3D, como modelos pesados, colisões imprecisas, políticas de autoplay de áudio e diferenças entre navegadores. As correções foram aplicadas progressivamente durante o desenvolvimento.</p>
  <h3>10.1 Testes funcionais</h3>
  <p>Os testes funcionais verificaram se cada funcionalidade cumpria o objetivo definido nos requisitos: login, registo, entrada nas salas, interação com objetos, abertura de painéis, mudança de modelos e gravação de estatísticas. Estes testes foram feitos através de utilização direta da aplicação.</p>
  <h3>10.2 Testes de usabilidade</h3>
  <p>Nos testes de usabilidade, foi avaliado se o utilizador percebia como entrar na experiência, mover-se, interagir e regressar. Elementos como HUD, crosshair, mensagens de entrada e painéis ajudaram a orientar a navegação.</p>
  <h3>10.3 Testes de desempenho</h3>
  <p>Por se tratar de uma aplicação 3D, o desempenho foi um ponto crítico. Foram observados tempos de carregamento, fluidez da navegação, impacto das sombras e peso dos modelos. Sempre que um modelo causava lentidão, foram ajustadas escala, posição, rotação, iluminação ou quantidade de objetos simultâneos.</p>
  <h3>10.4 Testes de compatibilidade</h3>
  <p>A aplicação foi pensada para navegadores modernos com suporte WebGL. Foram considerados comportamentos específicos dos browsers, como bloqueio de áudio automático antes da primeira interação do utilizador e necessidade de clique para ativar o <code>PointerLockControls</code>.</p>
  <h3>10.5 Limitações dos testes</h3>
  <p>Apesar dos testes realizados, existem limitações: a performance pode variar conforme o computador do utilizador, placa gráfica, navegador e ligação à internet. Também seria útil realizar testes com mais utilizadores externos para recolher feedback sobre clareza, orientação e interesse educativo.</p>
</section>
<div class="divider"></div>

<section id="dificuldades" class="fade-in">
  <h2>11. Dificuldades e Melhorias Futuras</h2>
  <h3>Dificuldades encontradas</h3>
  <ul>
    <li><strong>Desempenho:</strong> alguns modelos 3D eram pesados, exigindo cuidado com escala, sombras e quantidade de objetos em cena.</li>
    <li><strong>Colisões:</strong> foi necessário ajustar limites para impedir atravessamento de paredes sem bloquear movimentos normais.</li>
    <li><strong>Integração 3D e interface:</strong> combinar elementos HTML, painéis 2D e objetos Three.js exigiu organização da lógica de interação.</li>
    <li><strong>Áudio:</strong> os navegadores limitam reprodução automática, por isso o som foi associado a ações do utilizador.</li>
    <li><strong>Conteúdo:</strong> foi necessário equilibrar informação científica, clareza visual e desempenho da aplicação.</li>
  </ul>
  <h3>Decisões tomadas para resolver problemas</h3>
  <table>
    <tr><th>Problema</th><th>Solução aplicada</th><th>Impacto</th></tr>
    <tr><td>Modelos com tamanhos e escalas diferentes.</td><td>Ajuste individual de escala, posição e rotação por espécie.</td><td>Modelos mais coerentes dentro da sala.</td></tr>
    <tr><td>Excesso de texto no ambiente 3D.</td><td>Uso de painéis e tablet para mostrar informação sob pedido.</td><td>Ambiente mais limpo e leitura mais confortável.</td></tr>
    <tr><td>Interações difíceis de detetar.</td><td>Uso de raycasting e lista de objetos interativos.</td><td>Cliques mais organizados e fáceis de gerir.</td></tr>
    <tr><td>Navegação através de paredes.</td><td>Sistema de colisão com limites e margem de segurança.</td><td>Experiência mais realista.</td></tr>
    <tr><td>Áudio bloqueado automaticamente.</td><td>Inicialização do som após ação do utilizador.</td><td>Compatibilidade com políticas dos browsers.</td></tr>
  </table>
  <h3>Melhorias futuras</h3>
  <ul>
    <li>Adicionar modo mobile com comandos táteis.</li>
    <li>Incluir narração áudio e modo de visita guiada completo.</li>
    <li>Adicionar quizzes no final de cada sala para avaliar aprendizagem.</li>
    <li>Otimizar modelos com compressão e carregamento progressivo.</li>
    <li>Criar mais salas, fósseis e espécies para ampliar o museu.</li>
    <li>Explorar compatibilidade com WebXR para realidade virtual.</li>
  </ul>
</section>
<div class="divider"></div>

<section id="conclusao" class="fade-in">
  <h2>12. Conclusão</h2>
  <p>O desenvolvimento do Dino Verse permitiu aplicar, de forma integrada, conhecimentos de programação web, bases de dados, design de interfaces, modelação de ambientes 3D e lógica de interação. O projeto resultou numa aplicação funcional que demonstra capacidade técnica e criatividade, ao mesmo tempo que propõe uma forma mais envolvente de aprender sobre dinossauros e eras geológicas.</p>
  <p>Apesar das dificuldades encontradas, principalmente ao nível do desempenho, colisões e integração entre 3D e interface, o resultado final cumpre os objetivos definidos. O Dino Verse mostra que tecnologias web modernas podem ser utilizadas para criar experiências educativas acessíveis, imersivas e com potencial de evolução.</p>
  <p>Do ponto de vista técnico, o projeto permitiu consolidar competências em PHP, MySQL, JavaScript moderno, Three.js, estruturas de dados, eventos, renderização 3D, gestão de assets e comunicação cliente-servidor. Do ponto de vista pessoal, exigiu planeamento, persistência, pesquisa, resolução de erros e capacidade de melhorar progressivamente uma ideia até chegar a um produto apresentável.</p>
  <h3>12.1 Avaliação dos objetivos</h3>
  <p>Os objetivos principais foram cumpridos: existe uma aplicação funcional, com autenticação, museu 3D, salas temáticas, modelos, interação, estatísticas e documentação. Algumas melhorias ainda podem ser feitas, especialmente em otimização, mobile e expansão de conteúdos, mas a base técnica está preparada para evoluir.</p>
  <h3>12.2 Reflexão final</h3>
  <p>O Dino Verse demonstra que um projeto escolar pode ir além de uma página informativa tradicional. Ao integrar programação, design e conteúdo educativo, foi possível criar uma experiência com identidade própria e com potencial de ser usada como recurso didático.</p>
  <blockquote>A tecnologia não substitui o conhecimento; quando bem aplicada, torna a descoberta mais próxima, visual e memorável.</blockquote>
</section>
<div class="divider"></div>

<section id="glossario" class="fade-in">
  <h2>Glossário</h2>
  <table>
    <tr><th>Termo</th><th>Definição</th></tr>
    <tr><td>Three.js</td><td>Biblioteca JavaScript para criar gráficos 3D no navegador.</td></tr>
    <tr><td>WebGL</td><td>API gráfica usada pelo navegador para renderizar conteúdos 2D e 3D.</td></tr>
    <tr><td>GLB/GLTF</td><td>Formatos comuns para modelos 3D usados em aplicações web.</td></tr>
    <tr><td>Raycasting</td><td>Técnica usada para detetar objetos apontados ou clicados na cena.</td></tr>
    <tr><td>PointerLockControls</td><td>Controlo que permite navegação em primeira pessoa com rato bloqueado no ecrã.</td></tr>
    <tr><td>CanvasTexture</td><td>Textura criada a partir de um canvas HTML e aplicada a um objeto 3D.</td></tr>
    <tr><td>PDO</td><td>Interface PHP para ligação segura a bases de dados.</td></tr>
  </table>
</section>
<div class="divider"></div>

<section id="referencias" class="fade-in">
  <h2>Referências Bibliográficas</h2>
  <ul>
    <li>Three.js Documentation - <a href="https://threejs.org/docs/" target="_blank" rel="noopener">https:
    <li>MDN Web Docs: WebGL API - <a href="https://developer.mozilla.org/en-US/docs/Web/API/WebGL_API" target="_blank" rel="noopener">https:
    <li>PHP Manual - <a href="https://www.php.net/docs.php" target="_blank" rel="noopener">https:
    <li>MDN Web Docs: JavaScript - <a href="https://developer.mozilla.org/en-US/docs/Web/JavaScript" target="_blank" rel="noopener">https:
    <li>Sketchfab - <a href="https://sketchfab.com/" target="_blank" rel="noopener">https:
    <li>Poly Haven - <a href="https://polyhaven.com/" target="_blank" rel="noopener">https:
    <li>GitHub Docs - <a href="https://docs.github.com/" target="_blank" rel="noopener">https:
  </ul>
</section>
<div style="height:52px"></div>
</div>
</main>
<script>
const sidebar=document.getElementById('sidebar');
const toggle=document.getElementById('menu-toggle');
const overlay=document.getElementById('overlay');
toggle.addEventListener('click',()=>{sidebar.classList.toggle('open');overlay.classList.toggle('open')});
overlay.addEventListener('click',()=>{sidebar.classList.remove('open');overlay.classList.remove('open')});
document.querySelectorAll('#sidebar a').forEach(link=>{
  link.addEventListener('click',()=>{
    if(window.innerWidth<=860){sidebar.classList.remove('open');overlay.classList.remove('open')}
  });
});
const navLinks=[...document.querySelectorAll('#sidebar a')];
const sectionObserver=new IntersectionObserver(entries=>{
  entries.forEach(entry=>{
    if(entry.isIntersecting){
      navLinks.forEach(a=>a.classList.toggle('active',a.getAttribute('href')==='#'+entry.target.id));
    }
  });
},{rootMargin:'-90px 0px -62% 0px'});
document.querySelectorAll('section[id]').forEach(sectionObserver.observe.bind(sectionObserver));
const fadeObserver=new IntersectionObserver(entries=>{
  entries.forEach(entry=>{
    if(entry.isIntersecting){entry.target.classList.add('visible');fadeObserver.unobserve(entry.target)}
  });
},{threshold:.08});
document.querySelectorAll('.fade-in').forEach(fadeObserver.observe.bind(fadeObserver));
</script>
</body>
</html>
