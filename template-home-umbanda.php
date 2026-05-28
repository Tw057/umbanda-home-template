<?php
/**
 * Template Name: Home Umbanda
 *
 * Template de página customizada para a Home do site Umbanda.
 *
 * COMO USAR:
 * 1. Coloque este arquivo dentro da pasta do tema ativo:
 *    wp-content/themes/SEU-TEMA/template-home-umbanda.php
 *
 * 2. No painel do WordPress, crie uma nova Página (Páginas > Adicionar nova).
 *
 * 3. No menu lateral direito, em "Atributos da página", escolha o template
 *    "Home Umbanda" e publique.
 *
 * 4. (Opcional) Defina essa página como página inicial em:
 *    Configurações > Leitura > "Sua página inicial exibe" > Uma página estática.
 *
 * @package Umbanda
 */

// Bloqueia acesso direto ao arquivo.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php wp_title( '|', true, 'right' ); bloginfo( 'name' ); ?></title>

    <!-- Google Fonts: Playfair Display (títulos) e Lato (corpo) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">

    <style>
        /* =========================================================
           RESET BÁSICO E CONFIGURAÇÕES GLOBAIS
           ========================================================= */
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            /* Paleta de cores — alinhada ao catálogo */
            --cor-fundo: #FDFAF6;
            --cor-fundo-alt: #F5EFE6;
            --cor-texto: #4A2C2A;
            --cor-titulo: #5D4037;
            --cor-destaque: #C49B4F;
            --cor-destaque-escuro: #A8823C;
            --cor-branco: #FFFFFF;
            --cor-borda: #E8DFD3;

            --fonte-titulo: 'Playfair Display', Georgia, serif;
            --fonte-corpo: 'Lato', 'Inter', system-ui, sans-serif;

            --raio-card: 12px;
            --sombra-suave: 0 4px 16px rgba(74, 44, 42, 0.08);
            --sombra-hover: 0 8px 24px rgba(74, 44, 42, 0.14);
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: var(--fonte-corpo);
            color: var(--cor-texto);
            background-color: var(--cor-fundo);
            line-height: 1.7;
            font-weight: 400;
        }

        .container {
            width: 100%;
            max-width: 1140px;
            margin: 0 auto;
            padding: 0 24px;
        }

        h1, h2, h3 {
            font-family: var(--fonte-titulo);
            color: var(--cor-titulo);
            font-weight: 700;
            line-height: 1.25;
        }

        /* Header */
        .umbanda-header {
            background-color: var(--cor-fundo);
            border-bottom: 1px solid var(--cor-borda);
            padding: 20px 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .umbanda-header .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
        }
        .logo {
            font-family: var(--fonte-titulo);
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--cor-titulo);
            letter-spacing: 0.5px;
        }
        .nav ul {
            display: flex;
            gap: 32px;
            list-style: none;
        }
        .nav a {
            color: var(--cor-texto);
            text-decoration: none;
            font-size: 0.95rem;
            transition: color 0.25s ease;
            position: relative;
        }
        .nav a:hover { color: var(--cor-destaque-escuro); }
        .nav a::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 1px;
            background-color: var(--cor-destaque);
            transition: width 0.3s ease;
        }
        .nav a:hover::after { width: 100%; }

        /* Hero */
        .hero {
            background: linear-gradient(180deg, var(--cor-fundo) 0%, var(--cor-fundo-alt) 100%);
            padding: 120px 0 140px;
            text-align: center;
        }
        .hero h1 {
            font-size: 3rem;
            max-width: 800px;
            margin: 0 auto 24px;
            font-weight: 500;
        }
        .hero p.subtitle {
            font-size: 1.2rem;
            max-width: 640px;
            margin: 0 auto 40px;
            color: var(--cor-texto);
            font-weight: 300;
        }

        /* Botões */
        .btn-primary {
            display: inline-block;
            background-color: var(--cor-destaque);
            color: var(--cor-branco);
            padding: 16px 36px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: 0.5px;
            border: 2px solid var(--cor-destaque);
            transition: all 0.3s ease;
            box-shadow: var(--sombra-suave);
        }
        .btn-primary:hover {
            background-color: var(--cor-destaque-escuro);
            border-color: var(--cor-destaque-escuro);
            transform: translateY(-2px);
            box-shadow: var(--sombra-hover);
        }
        .btn-secondary {
            display: inline-block;
            background-color: transparent;
            color: var(--cor-titulo);
            padding: 14px 34px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: 0.5px;
            border: 2px solid var(--cor-destaque);
            transition: all 0.3s ease;
        }
        .btn-secondary:hover {
            background-color: var(--cor-destaque);
            color: var(--cor-branco);
            transform: translateY(-2px);
        }

        /* Seções */
        section { padding: 100px 0; }
        .section-title {
            font-size: 2.25rem;
            text-align: center;
            margin-bottom: 16px;
        }
        .section-subtitle {
            text-align: center;
            color: var(--cor-texto);
            opacity: 0.75;
            margin-bottom: 56px;
            font-size: 1.05rem;
        }

        /* Apresentação */
        .apresentacao { background-color: var(--cor-fundo); }
        .apresentacao .texto {
            max-width: 760px;
            margin: 0 auto;
            text-align: center;
        }
        .apresentacao p {
            margin-bottom: 20px;
            font-size: 1.05rem;
        }

        /* Depoimentos */
        .depoimentos { background-color: var(--cor-fundo-alt); }
        .cards-depoimentos {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
            margin-top: 24px;
        }
        .card-depoimento {
            background-color: var(--cor-branco);
            border: 1px solid var(--cor-borda);
            border-radius: var(--raio-card);
            padding: 36px 28px;
            text-align: center;
            box-shadow: var(--sombra-suave);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-depoimento:hover {
            transform: translateY(-4px);
            box-shadow: var(--sombra-hover);
        }
        .avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            margin: 0 auto 20px;
            background: linear-gradient(135deg, var(--cor-destaque) 0%, var(--cor-titulo) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--cor-branco);
            font-family: var(--fonte-titulo);
            font-size: 1.75rem;
            font-weight: 700;
        }
        .card-depoimento h3 {
            font-size: 1.2rem;
            margin-bottom: 12px;
            color: var(--cor-titulo);
        }
        .card-depoimento .texto-depoimento {
            font-size: 0.95rem;
            font-style: italic;
            color: var(--cor-texto);
            opacity: 0.9;
        }

        /* CTA site-irmão */
        .cta-irmao {
            background-color: var(--cor-fundo);
            text-align: center;
        }
        .cta-irmao .texto-cta {
            font-family: var(--fonte-titulo);
            font-size: 1.75rem;
            color: var(--cor-titulo);
            max-width: 640px;
            margin: 0 auto 32px;
            font-weight: 500;
        }

        /* Footer */
        .umbanda-footer {
            background-color: var(--cor-titulo);
            color: var(--cor-fundo);
            padding: 48px 0 28px;
            text-align: center;
        }
        .footer-nav {
            display: flex;
            justify-content: center;
            gap: 36px;
            list-style: none;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }
        .footer-nav a {
            color: var(--cor-fundo);
            text-decoration: none;
            font-size: 0.95rem;
            transition: color 0.25s ease;
        }
        .footer-nav a:hover { color: var(--cor-destaque); }
        .copyright {
            font-size: 0.85rem;
            opacity: 0.75;
            margin-top: 12px;
        }

        /* Responsivo */
        @media (max-width: 768px) {
            .umbanda-header .container { flex-direction: column; gap: 16px; }
            .nav ul { gap: 20px; flex-wrap: wrap; justify-content: center; }
            .hero { padding: 80px 0 90px; }
            .hero h1 { font-size: 2rem; }
            .hero p.subtitle { font-size: 1.05rem; }
            section { padding: 70px 0; }
            .section-title { font-size: 1.75rem; }
            .cards-depoimentos { grid-template-columns: 1fr; gap: 24px; }
            .cta-irmao .texto-cta { font-size: 1.35rem; }
            .footer-nav { gap: 20px; }
        }
        @media (max-width: 480px) {
            .hero h1 { font-size: 1.7rem; }
            .btn-primary, .btn-secondary { padding: 14px 28px; font-size: 0.95rem; }
        }
    </style>

    <?php wp_head(); // Necessário para plugins e o WP funcionarem corretamente. ?>
</head>
<body <?php body_class(); ?>>

    <!-- HEADER -->
    <header class="umbanda-header">
        <div class="container">
            <div class="logo"><?php bloginfo( 'name' ); ?></div>
            <nav class="nav" aria-label="Navegação principal">
                <ul>
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
                    <li><a href="#sobre">Sobre</a></li>
                    <li><a href="#contato">Contato</a></li>
                    <li><a href="<?php echo esc_url( home_url( '/blog' ) ); ?>">Blog</a></li>
                    <li><a href="#catalogo">Catálogo</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- HERO -->
    <section class="hero" id="home">
        <div class="container">
            <h1>Luz em palavras, fundamento em cada passo.</h1>
            <p class="subtitle">Um espaço de prática, ensinamento teológico e doutrinário da Umbanda.</p>
            <a href="#catalogo" class="btn-primary">Conheça os Livros</a>
        </div>
    </section>

    <!-- APRESENTAÇÃO -->
    <section class="apresentacao" id="sobre">
        <div class="container">
            <h2 class="section-title">Nosso Trabalho Espiritual</h2>
            <div class="texto">
                <p>Em nossa casa, acolhemos cada irmão e irmã com o respeito que a caminhada espiritual merece. Acreditamos que a Umbanda é, antes de tudo, um lugar de encontro — entre o céu e a terra, entre a fé e a prática, entre quem busca e quem orienta com humildade.</p>
                <p>Desenvolvemos um trabalho dedicado à prática mediúnica responsável, ao estudo doutrinário aprofundado e à vivência fraterna dos fundamentos que sustentam nossa religião. Cada giro, cada gira e cada palavra carregam o compromisso com a tradição e com o crescimento espiritual de todos.</p>
                <p>Nosso propósito é simples: caminhar lado a lado, oferecendo ensinamento, consolo e a luz que emana das entidades que nos honram com sua presença.</p>
            </div>
        </div>
    </section>

    <!-- DEPOIMENTOS -->
    <section class="depoimentos">
        <div class="container">
            <h2 class="section-title">Depoimentos</h2>
            <p class="section-subtitle">O que dizem aqueles que caminham conosco</p>
            <div class="cards-depoimentos">
                <article class="card-depoimento">
                    <div class="avatar" aria-hidden="true">M</div>
                    <h3>Marta Oliveira</h3>
                    <p class="texto-depoimento">"Encontrei aqui muito mais que uma religião — encontrei um lar espiritual. Cada ensinamento ressoa profundamente em minha vida."</p>
                </article>
                <article class="card-depoimento">
                    <div class="avatar" aria-hidden="true">R</div>
                    <h3>Ricardo Souza</h3>
                    <p class="texto-depoimento">"A profundidade doutrinária e o acolhimento fraterno transformaram minha forma de enxergar a Umbanda e a mim mesmo."</p>
                </article>
                <article class="card-depoimento">
                    <div class="avatar" aria-hidden="true">J</div>
                    <h3>Juliana Ferreira</h3>
                    <p class="texto-depoimento">"Os livros e os encontros me trouxeram clareza, paz e propósito. Sou imensamente grata por cada palavra recebida."</p>
                </article>
            </div>
        </div>
    </section>

    <!-- CTA SITE-IRMÃO -->
    <section class="cta-irmao" id="catalogo">
        <div class="container">
            <p class="texto-cta">Quer conhecer nosso acervo completo de livros?</p>
            <a href="#" class="btn-secondary">Visite Raízes da Umbanda</a>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="umbanda-footer" id="contato">
        <div class="container">
            <ul class="footer-nav">
                <li><a href="#sobre">Sobre</a></li>
                <li><a href="#contato">Contato</a></li>
                <li><a href="<?php echo esc_url( home_url( '/blog' ) ); ?>">Blog</a></li>
            </ul>
            <p class="copyright">© <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?> — Todos os direitos reservados.</p>
        </div>
    </footer>

    <?php wp_footer(); // Necessário para plugins e o WP funcionarem corretamente. ?>
</body>
</html>
