<?php
// -----------------------------------------
// Configurações simples (pode mudar à vontade)
// -----------------------------------------
$radioName = "Pira FM";
$tagline   = "Samba, Pagode, Flashback, Black Music, Soul & R&B";
$slogan    = "A NÚMERO 1 DO SEU RÁDIO";
$streamURL = "http://www.pirafm.com.br:1055/;"; // URL do stream (trailing ; para compatibilidade)
$whatsapp  = "+55 (11) 94487-0476";

// Links de redes sociais (atualizados do site antigo)
$socialLinks = [
    "facebook" => "https://pt-br.facebook.com/radiopirafm",
    "youtube" => "https://www.youtube.com/@pirafm",
    "instagram" => "https://www.instagram.com/radiopirafm/?igsh=ZTQ1NWlyOW40cHNk",
    "whatsapp" => "https://api.whatsapp.com/send?phone=" . urlencode($whatsapp) . "&text=Olá%20Pira%20FM!",
    "radiosnet" => "https://radiosnet.com",
    "app" => "http://www.rcktelecom.com.br:1010/downloads.php"
];

$genres = [
    "Samba",
    "Pagode",
    "Flashback",
    "Anos 80",
    "Anos 90",
    "Anos 2000",
    "Black Music",
    "Soul",
    "R&B"
];

// Programação exemplo (troque quando quiser)
$schedule = [
    ["dias" => "Seg — Sex", "hora" => "07:00 — 10:00", "titulo" => "Café com Samba",        "desc" => "Clássicos e novidades do samba para começar o dia."],
    ["dias" => "Seg — Sex", "hora" => "12:00 — 14:00", "titulo" => "Pagode na Hora do Almoço", "desc" => "Pagode gostoso com histórias e pedidos da audiência."],
    ["dias" => "Seg — Sex", "hora" => "18:00 — 20:00", "titulo" => "Drive Black",            "desc" => "Black, soul e R&B para fechar o expediente no balanço certo."],
    ["dias" => "Sábado",    "hora" => "20:00 — 00:00", "titulo" => "Flashback Night",        "desc" => "Anos 80, 90 e 2000: hits, memórias e versões especiais."]
];

$highlights = [
    ["nome" => "DJ Camélia",  "bio" => "Set 100% brasilidades: samba, partido e pagode 90s."],
    ["nome" => "MC Rivera",   "bio" => "R&B e soul com grooves modernos e referências clássicas."],
    ["nome" => "DJ TapeDeck", "bio" => "Flashbacks com curadoria de vinil e raridades da pista."]
];
?>
<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0c0b12">
    <meta name="description" content="<?= htmlspecialchars($radioName) ?> - <?= htmlspecialchars($tagline) ?>">
    <title><?= htmlspecialchars($radioName) ?> • Rádio Web</title>

    <!-- Fonts & Icons (CDN) -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">

    <!-- Bootstrap (CDN, leve e rápido) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --bg: #0c0b12;
            /* base escura elegante */
            --text: #F7F7FB;
            /* texto principal */
            --muted: #B7B8C4;
            /* texto secundário */
            --accent: #FF7A00;
            /* quente (samba/pagode) */
            --accent-2: #6F4BFF;
            /* retro (80/90/2000) */
            --accent-3: #17C2D3;
            /* toque moderno */
            --card: #151326;
            /* cartões */
            --chip: rgba(255, 255, 255, .08);
        }

        * {
            box-sizing: border-box
        }

        html,
        body {
            background: var(--bg);
            color: var(--text);
            font-family: "Plus Jakarta Sans", system-ui, -apple-system, Segoe UI, Roboto, "Helvetica Neue", Arial, "Noto Sans", "Liberation Sans", sans-serif
        }

        a {
            color: inherit;
            text-decoration: none
        }

        .btn-accent {
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            border: 0;
            color: #fff;
            font-weight: 700;
            transition: transform .15s ease, filter .15s ease;
        }

        .btn-accent:hover {
            transform: translateY(-2px);
            filter: brightness(1.05);
        }

        /* Hero com vibe retro-futurista em CSS puro (sem imagens pesadas) */
        .hero {
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(1200px 600px at 10% -10%, rgba(255, 122, 0, .25), transparent 60%),
                radial-gradient(800px 500px at 90% 10%, rgba(23, 194, 211, .25), transparent 60%),
                radial-gradient(900px 900px at 50% 120%, rgba(111, 75, 255, .25), transparent 60%),
                linear-gradient(180deg, #0e0d18 0%, #0c0b12 100%);
        }

        .hero::after {
            /* linhas curvas “vinil” animadas */
            content: "";
            position: absolute;
            inset: -20% -10%;
            background:
                conic-gradient(from 90deg at 50% 50%, rgba(255, 122, 0, .15), rgba(23, 194, 211, .15), rgba(111, 75, 255, .15), rgba(255, 122, 0, .15));
            mix-blend-mode: screen;
            filter: blur(60px);
            opacity: .3;
            animation: swirl 12s linear infinite;
        }

        @keyframes swirl {
            to {
                transform: rotate(360deg)
            }
        }

        .glass {
            background: linear-gradient(0deg, rgba(255, 255, 255, .06), rgba(255, 255, 255, .06));
            border: 1px solid rgba(255, 255, 255, .08);
            box-shadow: 0 10px 40px rgba(0, 0, 0, .35);
            backdrop-filter: blur(8px);
            border-radius: 18px;
        }

        .chip {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            padding: .55rem .9rem;
            border-radius: 999px;
            background: var(--chip);
            color: #fff;
            font-weight: 600;
            font-size: .95rem
        }

        .section-title {
            font-weight: 800;
            letter-spacing: .3px;
            background: linear-gradient(90deg, #fff, #cfd0ff);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .card-program {
            border: 1px solid rgba(255, 255, 255, .08);
            border-radius: 16px;
            background: var(--card);
        }

        /* Player fixo integrado */
        .player-bar {
            position: sticky;
            bottom: 0;
            z-index: 50;
            background: linear-gradient(135deg, rgba(12, 11, 18, 0.95), rgba(21, 19, 38, 0.95));
            border-top: 1px solid rgba(255, 122, 0, 0.3);
            backdrop-filter: blur(10px);
            box-shadow: 0 -8px 32px rgba(0, 0, 0, 0.3);
        }

        .player-controls {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .player-btn-main {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            border: 0;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            transition: all 0.2s ease;
            box-shadow: 0 4px 15px rgba(255, 122, 0, 0.4);
        }

        .player-btn-main:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 122, 0, 0.6);
        }

        .player-btn-main:active {
            transform: scale(0.95);
        }

        .player-info {
            flex: 1;
            min-width: 0;
        }

        .player-title {
            font-weight: 700;
            font-size: 1.1rem;
            margin: 0;
            color: #fff;
        }

        .player-status {
            color: var(--muted);
            font-size: 0.9rem;
            margin: 0;
        }

        .volume-control {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            min-width: 120px;
        }

        .volume-slider {
            width: 80px;
        }

        .volume-slider::-webkit-slider-track {
            background: rgba(255, 255, 255, 0.2);
            height: 4px;
            border-radius: 2px;
        }

        .volume-slider::-webkit-slider-thumb {
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            width: 16px;
            height: 16px;
            border-radius: 50%;
            border: 0;
            cursor: pointer;
        }

        .loading-spinner {
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255, 122, 0, 0.3);
            border-top: 2px solid var(--accent);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .eq {
            --s: 6px;
            --h: 14px;
            display: inline-flex;
            gap: 4px;
            align-items: flex-end;
            height: var(--h);
        }

        .eq span {
            width: var(--s);
            background: linear-gradient(180deg, var(--accent-2), var(--accent));
            display: block;
            border-radius: 2px;
            opacity: .75;
            height: 6px;
            animation: bounce 1.2s ease-in-out infinite;
        }

        .eq span:nth-child(2) {
            animation-delay: .15s
        }

        .eq span:nth-child(3) {
            animation-delay: .30s
        }

        .eq span:nth-child(4) {
            animation-delay: .45s
        }

        @keyframes bounce {

            0%,
            100% {
                height: 6px
            }

            50% {
                height: var(--h)
            }
        }

        footer {
            color: var(--muted)
        }
    </style>
</head>

<body>

    <!-- Hero -->
    <header class="hero pt-5 pb-4">
        <nav class="container d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <i class="ri-disc-fill" style="font-size:1.75rem;color:var(--accent)"></i>
                <strong style="font-size:1.25rem"><?= htmlspecialchars($radioName) ?></strong>
            </div>
            <div class="d-flex align-items-center gap-3">
                <a class="chip" href="#empresa" aria-label="Sobre a empresa"><i class="ri-building-line"></i> Empresa</a>
                <a class="chip" href="#eventos" aria-label="Eventos da rádio"><i class="ri-calendar-event-line"></i> Eventos</a>
                <a class="chip" href="#programacao" aria-label="Ir para programação"><i class="ri-calendar-line"></i> Programação</a>
                <a class="chip" href="#contato" aria-label="Ir para contato"><i class="ri-message-3-line"></i> Contato</a>
            </div>
        </nav>

        <div class="container py-5">
            <div class="row align-items-center g-4">
                <div class="col-12 col-lg-7">
                    <h1 class="display-4 fw-bold lh-1 mb-3" style="max-width: 16ch">
                        <?= htmlspecialchars($slogan) ?>
                    </h1>
                    <p class="lead" style="color:var(--muted);max-width:55ch">
                        <?= htmlspecialchars($tagline) ?> — 24h no ar, com curadoria afetiva e qualidade de estúdio.
                        Já estamos transmitindo! Clique no player quando estiver pronto pra dançar.
                    </p>
                    <div class="d-flex gap-2 mt-3">
                        <button class="btn btn-accent px-4 py-3" id="btnOuvirAgora">
                            <i class="ri-play-circle-line me-2"></i> Ouvir Agora
                        </button>
                        <a href="#programacao" class="btn btn-outline-light px-4 py-3" style="border-color:rgba(255,255,255,.25)">
                            <i class="ri-timer-line me-2"></i> Ver programação
                        </a>
                    </div>

                    <!-- Chips de gêneros -->
                    <div class="mt-4 d-flex flex-wrap gap-2">
                        <?php foreach ($genres as $g): ?>
                            <span class="chip"><i class="ri-music-2-line"></i> <?= htmlspecialchars($g) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="col-12 col-lg-5">
                    <!-- Player Hero Simplificado -->
                    <div class="text-center">
                        <button class="btn btn-accent d-inline-flex align-items-center justify-content-center" id="btnPlayHero" style="width:80px;height:80px;border-radius:50%;font-size:2rem;box-shadow: 0 8px 30px rgba(255, 122, 0, 0.4);" aria-label="Tocar Pira FM">
                            <i class="ri-play-fill"></i>
                        </button>
                        <div class="mt-3">
                            <div class="fw-bold" style="color: var(--accent);">No ar agora</div>
                            <small id="heroStatus" style="color:var(--muted)">Clique para ouvir</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Empresa -->
    <section id="empresa" class="container py-5">
        <h2 class="section-title mb-4">Sobre a Pira FM</h2>
        <div class="glass p-4 p-md-5">
            <div class="row align-items-center g-4">
                <div class="col-12 col-md-8">
                    <h3 class="h4 fw-bold mb-3">A Número 1 do Seu Rádio</h3>
                    <p style="color:var(--muted)" class="mb-3">
                        A Pira FM é uma rádio web que nasceu da paixão pela música brasileira e pelos grandes sucessos que marcaram gerações.
                        Com programação focada em samba, pagode, flashback e black music, oferecemos uma experiência sonora única,
                        conectando memórias afetivas com a modernidade.
                    </p>
                    <p style="color:var(--muted)" class="mb-0">
                        Nossa missão é levar até você o melhor da música, com qualidade de estúdio e uma curadoria especial
                        que respeita tanto os clássicos quanto as novidades do cenário musical brasileiro.
                    </p>
                </div>
                <div class="col-12 col-md-4 text-center">
                    <div class="p-4">
                        <i class="ri-radio-line" style="font-size:4rem;color:var(--accent)"></i>
                        <div class="mt-3">
                            <strong style="color:var(--accent)">24h</strong>
                            <div style="color:var(--muted)">no ar</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Eventos -->
    <section id="eventos" class="container py-5">
        <h2 class="section-title mb-4">Eventos</h2>
        <div class="glass p-4 p-md-5 text-center">
            <h3 class="h4 fw-bold mb-3">Apoio Cultural</h3>
            <p style="color:var(--muted)" class="mb-4">
                A Pira FM apoia eventos culturais e shows que promovem a música brasileira.
                Acompanhe nossa programação especial e cobertura de eventos ao vivo.
            </p>
            <a href="<?= htmlspecialchars($socialLinks['whatsapp']) ?>" target="_blank" class="btn btn-accent px-4 py-3">
                <i class="ri-calendar-event-line me-2"></i> Contate para Parcerias
            </a>
        </div>
    </section>

    <!-- Programação -->
    <section id="programacao" class="container py-5">
        <h2 class="section-title mb-4">Programação</h2>
        <div class="row g-3">
            <?php foreach ($schedule as $p): ?>
                <div class="col-12 col-md-6">
                    <article class="card-program p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="chip"><i class="ri-calendar-line"></i> <?= htmlspecialchars($p["dias"]) ?></span>
                            <span style="color:var(--accent-3); font-weight:700"><i class="ri-time-line me-1"></i><?= htmlspecialchars($p["hora"]) ?></span>
                        </div>
                        <h3 class="h5 fw-bold mb-1"><?= htmlspecialchars($p["titulo"]) ?></h3>
                        <p class="mb-0" style="color:var(--muted)"><?= htmlspecialchars($p["desc"]) ?></p>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Destaques -->
    <section class="container py-5">
        <h2 class="section-title mb-4">Destaques</h2>
        <div class="row g-3">
            <?php foreach ($highlights as $h): ?>
                <div class="col-12 col-md-4">
                    <article class="glass p-4 h-100">
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center" style="width:48px;height:48px;background:linear-gradient(135deg,var(--accent),var(--accent-2))">
                                <i class="ri-vinyl-fill" aria-hidden="true"></i>
                            </div>
                            <h3 class="h5 fw-bold mb-0"><?= htmlspecialchars($h["nome"]) ?></h3>
                        </div>
                        <p class="mb-0" style="color:var(--muted)"><?= htmlspecialchars($h["bio"]) ?></p>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Redes Sociais & Links -->
    <section class="container py-5">
        <h2 class="section-title mb-4">Conecte-se Conosco</h2>
        <div class="row g-3">
            <div class="col-12 col-md-6 col-lg-4">
                <a href="<?= htmlspecialchars($socialLinks['facebook']) ?>" target="_blank" class="text-decoration-none">
                    <article class="glass p-4 h-100 text-center">
                        <i class="ri-facebook-fill" style="font-size:2.5rem;color:#1877F2"></i>
                        <h4 class="h6 fw-bold mt-3 mb-2">Facebook</h4>
                        <p class="mb-0" style="color:var(--muted);font-size:.9rem">Curta nossa página</p>
                    </article>
                </a>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <a href="<?= htmlspecialchars($socialLinks['youtube']) ?>" target="_blank" class="text-decoration-none">
                    <article class="glass p-4 h-100 text-center">
                        <i class="ri-youtube-fill" style="font-size:2.5rem;color:#FF0000"></i>
                        <h4 class="h6 fw-bold mt-3 mb-2">YouTube</h4>
                        <p class="mb-0" style="color:var(--muted);font-size:.9rem">Vídeos e lives</p>
                    </article>
                </a>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <a href="<?= htmlspecialchars($socialLinks['instagram']) ?>" target="_blank" class="text-decoration-none">
                    <article class="glass p-4 h-100 text-center">
                        <i class="ri-instagram-line" style="font-size:2.5rem;color:#E4405F"></i>
                        <h4 class="h6 fw-bold mt-3 mb-2">Instagram</h4>
                        <p class="mb-0" style="color:var(--muted);font-size:.9rem">Stories e fotos</p>
                    </article>
                </a>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <a href="<?= htmlspecialchars($socialLinks['whatsapp']) ?>" target="_blank" class="text-decoration-none">
                    <article class="glass p-4 h-100 text-center">
                        <i class="ri-whatsapp-line" style="font-size:2.5rem;color:#25D366"></i>
                        <h4 class="h6 fw-bold mt-3 mb-2">WhatsApp</h4>
                        <p class="mb-0" style="color:var(--muted);font-size:.9rem">Fale conosco</p>
                    </article>
                </a>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <a href="<?= htmlspecialchars($socialLinks['app']) ?>" target="_blank" class="text-decoration-none">
                    <article class="glass p-4 h-100 text-center">
                        <i class="ri-smartphone-line" style="font-size:2.5rem;color:var(--accent)"></i>
                        <h4 class="h6 fw-bold mt-3 mb-2">App Mobile</h4>
                        <p class="mb-0" style="color:var(--muted);font-size:.9rem">Download gratuito</p>
                    </article>
                </a>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <a href="<?= htmlspecialchars($socialLinks['radiosnet']) ?>" target="_blank" class="text-decoration-none">
                    <article class="glass p-4 h-100 text-center">
                        <i class="ri-radio-line" style="font-size:2.5rem;color:var(--accent-3)"></i>
                        <h4 class="h6 fw-bold mt-3 mb-2">Radios.net</h4>
                        <p class="mb-0" style="color:var(--muted);font-size:.9rem">Ouça online</p>
                    </article>
                </a>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="container py-5">
        <div class="glass p-4 p-md-5 text-center">
            <h2 class="h3 fw-bold mb-2">Já estamos no ar!</h2>
            <p style="color:var(--muted)" class="mb-3">A Pira FM está transmitindo 24h. Clique no player e curta o melhor da música brasileira.</p>
            <div class="d-flex gap-3 justify-content-center flex-wrap">
                <a href="#player" class="btn btn-accent px-4 py-3"><i class="ri-play-line me-2"></i> Ir para o player</a>
                <a href="<?= htmlspecialchars($socialLinks['whatsapp']) ?>" target="_blank" class="btn btn-outline-light px-4 py-3" style="border-color:rgba(255,255,255,.25)">
                    <i class="ri-whatsapp-line me-2"></i> WhatsApp
                </a>
            </div>
        </div>
    </section>

    <!-- Player Integrado -->
    <div id="player" class="player-bar py-3">
        <div class="container">
            <div class="player-controls">
                <button class="player-btn-main" id="btnPlay" aria-label="Tocar/Pausar rádio">
                    <i class="ri-play-fill"></i>
                </button>

                <div class="player-info">
                    <h3 class="player-title"><?= htmlspecialchars($radioName) ?></h3>
                    <p class="player-status" id="playerStatus">Pronto para tocar</p>
                </div>

                <div class="eq d-none d-md-flex" id="visualizer" aria-hidden="true" title="Equalizador visual">
                    <span></span><span></span><span></span><span></span>
                </div>

                <div class="volume-control d-none d-sm-flex">
                    <i class="ri-volume-down-line" style="color: var(--muted);"></i>
                    <input type="range" class="volume-slider form-range" id="volumeSlider" min="0" max="100" value="75" aria-label="Controle de volume">
                    <i class="ri-volume-up-line" style="color: var(--muted);"></i>
                </div>

                <div id="loadingSpinner" class="loading-spinner d-none"></div>
            </div>
        </div>

        <audio id="audioEl" preload="none" style="display:none">
            <source src="<?= htmlspecialchars($streamURL) ?>" type="audio/mpeg">
            Seu navegador não suporta reprodução de áudio.
        </audio>
    </div>

    <!-- Contato / Rodapé -->
    <footer id="contato" class="container py-5">
        <div class="row g-4">
            <div class="col-12 col-md-6">
                <h4 class="fw-bold mb-2"><?= htmlspecialchars($radioName) ?></h4>
                <p class="mb-2">A rádio web que pulsa memória afetiva e novidade.</p>
                <small>Sem reprodução automática: você manda no play.</small>
            </div>
            <div class="col-12 col-md-6">
                <div class="d-flex gap-3 justify-content-md-end flex-wrap">
                    <a class="chip" href="<?= htmlspecialchars($socialLinks['instagram']) ?>" target="_blank" aria-label="Instagram"><i class="ri-instagram-line"></i> Instagram</a>
                    <a class="chip" href="<?= htmlspecialchars($socialLinks['youtube']) ?>" target="_blank" aria-label="YouTube"><i class="ri-youtube-line"></i> YouTube</a>
                    <a class="chip" href="<?= htmlspecialchars($socialLinks['whatsapp']) ?>" target="_blank" aria-label="WhatsApp"><i class="ri-whatsapp-line"></i> WhatsApp</a>
                </div>
            </div>
        </div>
        <div class="pt-3 mt-3" style="border-top:1px solid rgba(255,255,255,.08)">
            <small>&copy; <?= date("Y") ?> <?= htmlspecialchars($radioName) ?> — Todos os direitos reservados.</small>
        </div>
    </footer>

    <!-- Scripts (CDN) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Sistema de Player Robusto -->
    <script>
        class PiraRadioPlayer {
            constructor() {
                this.audio = document.getElementById('audioEl');
                this.btnPlay = document.getElementById('btnPlay');
                this.btnHero = document.getElementById('btnPlayHero');
                this.btnOuvirAgora = document.getElementById('btnOuvirAgora');
                this.statusBar = document.getElementById('playerStatus');
                this.statusHero = document.getElementById('heroStatus');
                this.volumeSlider = document.getElementById('volumeSlider');
                this.visualizer = document.getElementById('visualizer');
                this.spinner = document.getElementById('loadingSpinner');

                this.streamURL = "<?= htmlspecialchars($streamURL) ?>";
                this.isLoading = false;
                this.retryCount = 0;
                this.maxRetries = 3;

                this.init();
            }

            init() {
                this.audio.volume = 0.75;
                this.setupEventListeners();
                this.updateUI(false);
                // Status inicial correto
                this.setStatus('Pronto para tocar', 'Clique para ouvir');
            }

            setupEventListeners() {
                // Botões de play/pause
                if (this.btnPlay) this.btnPlay.addEventListener('click', () => this.togglePlay());
                if (this.btnHero) this.btnHero.addEventListener('click', () => this.togglePlay());
                if (this.btnOuvirAgora) {
                    this.btnOuvirAgora.addEventListener('click', () => {
                        this.togglePlay();
                    });
                }

                // Controles de volume
                if (this.volumeSlider) {
                    this.volumeSlider.addEventListener('input', (e) => this.setVolume(e.target.value));
                }

                // Eventos do áudio
                this.audio.addEventListener('play', () => this.onPlay());
                this.audio.addEventListener('pause', () => this.onPause());
                this.audio.addEventListener('loadstart', () => this.onLoadStart());
                this.audio.addEventListener('canplay', () => this.onCanPlay());
                this.audio.addEventListener('error', (e) => this.onError(e));
                this.audio.addEventListener('stalled', () => this.onStalled());
                this.audio.addEventListener('waiting', () => this.onWaiting());
            }

            async togglePlay() {
                if (this.isLoading) return;

                try {
                    if (this.audio.paused) {
                        await this.play();
                    } else {
                        this.pause();
                    }
                } catch (error) {
                    this.handleError('Erro ao alterar reprodução', error);
                }
            }

            async play() {
                this.isLoading = true;
                this.showSpinner(true);

                if (!this.audio.src) {
                    this.audio.src = this.streamURL;
                }

                try {
                    await this.audio.play();
                    this.retryCount = 0;
                } catch (error) {
                    if (this.retryCount < this.maxRetries) {
                        this.retryCount++;
                        setTimeout(() => this.play(), 1000 * this.retryCount);
                    } else {
                        throw error;
                    }
                }
            }

            pause() {
                this.audio.pause();
                this.showSpinner(false);
            }

            setVolume(value) {
                const volume = Math.max(0, Math.min(1, value / 100));
                this.audio.volume = volume;

                // Sincroniza slider
                if (this.volumeSlider) this.volumeSlider.value = value;
            }

            onPlay() {
                this.isLoading = false;
                this.showSpinner(false);
                this.updateUI(true);
                this.startVisualizer();
                this.setStatus('No ar agora', 'Tocando agora');
            }

            onPause() {
                this.isLoading = false;
                this.showSpinner(false);
                this.updateUI(false);
                this.stopVisualizer();
            }

            onLoadStart() {
                // Só mostra conectando se estivermos realmente tentando tocar
                if (this.isLoading) {
                    this.showSpinner(true);
                    this.setStatus('Conectando...', 'Carregando stream');
                }
            }

            onCanPlay() {
                this.showSpinner(false);
                if (!this.audio.paused) {
                    this.setStatus('No ar agora', 'Tocando agora');
                }
            }

            onWaiting() {
                this.showSpinner(true);
                this.setStatus('Carregando...', 'Buffering');
            }

            onStalled() {
                this.setStatus('Conexão lenta...', 'Reconectando');
            }

            onError(event) {
                this.isLoading = false;
                this.showSpinner(false);

                const error = this.audio.error;
                let message = 'Erro no stream';

                switch (error?.code) {
                    case 1:
                        message = 'Reprodução cancelada';
                        break;
                    case 2:
                        message = 'Erro de rede';
                        break;
                    case 3:
                        message = 'Erro de decodificação';
                        break;
                    case 4:
                        message = 'Formato não suportado';
                        break;
                }

                this.handleError(message, error);
            }

            handleError(message, error) {
                console.error('Player Error:', error);
                this.updateUI(false);
                this.setStatus(message, 'Tente novamente');
                this.stopVisualizer();
            }

            updateUI(isPlaying) {
                const playIcon = '<i class="ri-play-fill"></i>';
                const pauseIcon = '<i class="ri-pause-fill"></i>';
                const icon = isPlaying ? pauseIcon : playIcon;

                if (this.btnPlay) this.btnPlay.innerHTML = icon;
                if (this.btnHero) this.btnHero.innerHTML = icon;

                if (!this.isLoading && !this.audio.error) {
                    this.setStatus(
                        isPlaying ? 'No ar agora' : 'Pronto para tocar',
                        isPlaying ? 'Tocando agora' : 'Clique para ouvir'
                    );
                }
            }

            setStatus(barText, heroText) {
                if (this.statusBar) this.statusBar.textContent = barText;
                if (this.statusHero) this.statusHero.textContent = heroText || barText;
            }

            showSpinner(show) {
                if (this.spinner) {
                    this.spinner.classList.toggle('d-none', !show);
                }
            }

            startVisualizer() {
                if (this.visualizer) {
                    this.visualizer.style.opacity = '1';
                }
            }

            stopVisualizer() {
                if (this.visualizer) {
                    this.visualizer.style.opacity = '0.3';
                }
            }
        }

        // Inicializa o player quando a página carrega
        document.addEventListener('DOMContentLoaded', () => {
            window.piraPlayer = new PiraRadioPlayer();
        });
    </script>
</body>

</html>
