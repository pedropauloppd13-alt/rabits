<?php
$imgRabit = 'images/rabit.png';
$imgGym   = 'images/rabitGym.png';
$voltar   = 'perfil.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Rabit • Animação</title>
<link rel="stylesheet" href="styles/minhas-cores-claro.css">
<link rel="stylesheet" href="styles/style.css">
<style>
  :root {
    --topo: var(--cor-sec);  
    --base: var(--cor-quar);   
    --size: min(60vmin, 320px);
  }
  * { box-sizing: border-box; margin: 0; padding: 0; }
  html, body { height: 100%; }
  body {
    background: linear-gradient(180deg, var(--topo) 0%, var(--base) 100%);
    background-attachment: fixed;
    color: #fff;
    font-family: "Segoe UI", Arial, sans-serif;
    overflow: hidden;
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    user-select: none;
  }
  h1 {
    position: absolute; top: 6vh;
    font-size: clamp(1.6rem, 5vw, 2.6rem);
    letter-spacing: .3em; font-weight: 900;
    text-shadow: 0 6px 14px rgba(0,0,0,.35);
  }
  .palco {
    position: relative; width: 100vw; height: calc(var(--size) * 1.6);
    cursor: pointer;
  }
  /* Percorre o palco da esquerda para o centro */
  .trilha {
    position: absolute; left: 50%; bottom: 0;
    width: var(--size); height: var(--size);
    margin-left: calc(var(--size) / -2);
  }
  .pulo { position: absolute; inset: 0; transform-origin: 50% 100%; }
  .pulo img {
    position: absolute; inset: 0; width: 100%; height: 100%;
    object-fit: contain; filter: drop-shadow(0 8px 12px rgba(0,0,0,.3));
  }
  .gym {
    --escala-gym: 1.4;
    opacity: 0;
    transform-origin: 50% 83%;
    transform: translateY(14%) scale(var(--escala-gym));
  }

  .sombra {
    position: absolute; left: 50%; bottom: -2%;
    width: calc(var(--size) * .6); height: calc(var(--size) * .08);
    margin-left: calc(var(--size) * -.3);
    background: rgba(0,0,0,.35); border-radius: 50%; filter: blur(6px);
  }
  .brilho {
    position: absolute; left: 50%; top: 40%; width: 10px; height: 10px;
    border-radius: 50%; background: #fff; opacity: 0; pointer-events: none;
  }
  .dica { position: absolute; bottom: 5vh; font-size: .9rem; opacity: .75; text-align: center; }
  .dica a { color: #fff; }

  /* ===== Linha do tempo (4.2s) ===== */
  .rodando .trilha  { animation: andar 4.2s linear forwards; }
  .rodando .pulo    { animation: saltos 4.2s linear forwards; }
  .rodando .normal  { animation: sair 4.2s steps(1) forwards; }
  .rodando .gym     { animation: entrar 4.2s steps(1) forwards; }
  .rodando .sombra  { animation: sombra 4.2s linear forwards; }
  .rodando .brilho  { animation: explode 4.2s ease-out forwards; }

  /* deslocamento horizontal: começa à direita e termina no centro */
  @keyframes andar {
    0%   { transform: translateX(32vw); }
    75%  { transform: translateX(0); }
    100% { transform: translateX(0); }
  }
  /* 2 pulinhos + 1 pulo grande com giro (transformação) + pouso com "flex" */
  @keyframes saltos {
    0%   { transform: translateY(0) scale(1.1, .85) rotate(0); }
    6%   { transform: translateY(0) scale(.92, 1.12) rotate(0); }
    14%  { transform: translateY(-22%) scale(.95, 1.08) rotate(-4deg); animation-timing-function: ease-in; }
    24%  { transform: translateY(0) scale(1.12, .86) rotate(0); }
    30%  { transform: translateY(0) scale(1, 1) rotate(0); }
    38%  { transform: translateY(0) scale(1.1, .86) rotate(0); }
    46%  { transform: translateY(-22%) scale(.95, 1.08) rotate(-4deg); }
    56%  { transform: translateY(0) scale(1.12, .86) rotate(0); }
    62%  { transform: translateY(0) scale(1.15, .8) rotate(0); }            /* agacha */
    /* pulo grande: sobe, gira 360° e muda de coelho no ápice */
    72%  { transform: translateY(-75%) scale(.95, 1.1) rotate(180deg); }
    80%  { transform: translateY(-40%) scale(1, 1) rotate(360deg); }
    86%  { transform: translateY(0) scale(1.2, .8) rotate(360deg); }       /* pouso */
    91%  { transform: translateY(0) scale(.95, 1.08) rotate(360deg); }
    95%  { transform: translateY(0) scale(1.06, .96) rotate(360deg); }
    100% { transform: translateY(0) scale(1, 1) rotate(360deg); }
  }
  @keyframes sair   { 0%, 71.99% { opacity: 1; } 72%, 100% { opacity: 0; } }
  @keyframes entrar { 0%, 71.99% { opacity: 0; } 72%, 100% { opacity: 1; } }

  @keyframes sombra {
    0%, 6%   { transform: scaleX(1);  opacity: .6; }
    14%      { transform: scaleX(.7); opacity: .3; }
    24%      { transform: scaleX(1);  opacity: .6; }
    46%      { transform: scaleX(.7); opacity: .3; }
    56%, 62% { transform: scaleX(1);  opacity: .6; }
    72%      { transform: scaleX(.4); opacity: .15; }
    86%, 100%{ transform: scaleX(1);  opacity: .6; }
  }
  /* flash branco no momento da transformação */
  @keyframes explode {
    0%, 70% { opacity: 0; transform: scale(1); box-shadow: none; }
    72%     { opacity: 1; transform: scale(1); box-shadow: 0 0 0 0 rgba(255,255,255,.9); }
    82%     { opacity: 0; transform: scale(24); box-shadow: 0 0 40px 30px rgba(255,255,255,.6); }
    100%    { opacity: 0; }
  }

  @media (prefers-reduced-motion: reduce) {
    .rodando .trilha, .rodando .pulo, .rodando .sombra, .rodando .brilho { animation: none; }
    .rodando .normal { animation: none; opacity: 0; }
    .rodando .gym    { animation: none; opacity: 1; }
  }
</style>
</head>
<body>
  <h1>RABIT</h1>

  <div class="palco" id="palco" title="Clique para repetir">
    <div class="trilha">
      <div class="sombra"></div>
      <div class="pulo">
        <img class="normal" src="<?= htmlspecialchars($imgRabit) ?>" alt="Coelho Rabit">
        <img class="gym"    src="<?= htmlspecialchars($imgGym) ?>"   alt="Coelho Rabit academia">
        <span class="brilho"></span>
      </div>
    </div>
  </div>

  <p class="dica">Clique no coelho para ver de novo • <a href="<?= htmlspecialchars($voltar) ?>">voltar</a></p>

<script>
  const palco = document.getElementById('palco');
  function tocar() {
    palco.classList.remove('rodando');
    void palco.offsetWidth;          // reinicia as animações CSS
    palco.classList.add('rodando');
  }
  palco.addEventListener('click', tocar);
  window.addEventListener('load', tocar);
</script>
</body>
</html>