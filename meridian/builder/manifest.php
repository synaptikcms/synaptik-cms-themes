<?php
if (realpath(__FILE__) === realpath($_SERVER['SCRIPT_FILENAME'] ?? '')) { http_response_code(403); exit; }
require_once dirname(__DIR__) . '/functions.php';

$link = ['k' => 'link_url', 't' => 'link'];
$anchor = ['k' => 'anchor', 't' => 'slug'];
$head = [['k' => 'eyebrow', 't' => 'text'], ['k' => 'title', 't' => 'text'], ['k' => 'lead', 't' => 'textarea']];
$sizes = ['s' => 'S', 'm' => 'M', 'l' => 'L'];
$tx = fn(string $key, string $fallback) => function_exists('vpb_t') ? vpb_t($key, $fallback) : $fallback;

return [
    'default_lang' => 'en',
    'page_template' => 'sections',
    'palette' => ['#ffffff', '#f3f6fa', '#e2e9f2', '#0f2a4a', '#0a1a30', '#1d5fa8', '#a97a2f', '#4b5a70', '#b42318'],
    'bgs' => ['light' => 'Light', 'tint' => 'Tint', 'navy' => 'Navy', 'steel' => 'Steel'],
    'icons' => array_map(fn($k) => ucfirst($k), array_combine(array_keys(mr_icons()), array_keys(mr_icons()))),
    'links' => ['@home' => 'Home'],
    'targets' => ['home' => ['label' => 'Home', 'path' => '']],
    'starters' => (function () use ($tx) {
        $t = fn(string $en, string $fr, string $es) => ['en' => $en, 'fr' => $fr, 'es' => $es];
        $banner = fn(array $title, array $lead, array $eyebrow) => ['type' => 'page_banner', 'v' => ['eyebrow' => $eyebrow, 'title' => $title, 'lead' => $lead]];
        $cta = fn() => ['type' => 'cta_band', 'v' => [
            'title' => $t('Let us discuss your project', 'Parlons de votre projet', 'Hablemos de su proyecto'),
            'text' => $t('Our team replies within one business day.', 'Notre équipe répond sous un jour ouvré.', 'Nuestro equipo responde en un día hábil.'),
            'link_label' => $t('Contact us', 'Nous contacter', 'Contáctenos'),
        ]];
        $lorem = $t('Describe this point in one or two sentences.', 'Décrivez ce point en une ou deux phrases.', 'Describa este punto en una o dos frases.');
        $services = fn() => ['type' => 'services', 'v' => [
            'eyebrow' => $t('What we do', 'Notre expertise', 'Nuestra experiencia'),
            'title' => $t('Services built around your goals', 'Des services pensés pour vos objectifs', 'Servicios pensados para sus objetivos'),
            'columns' => '3',
            'items' => [
                ['icon' => 'chart', 'title' => $t('Strategy', 'Stratégie', 'Estrategia'), 'text' => $lorem],
                ['icon' => 'shield', 'title' => $t('Risk & compliance', 'Risques et conformité', 'Riesgos y cumplimiento'), 'text' => $lorem],
                ['icon' => 'layers', 'title' => $t('Operations', 'Opérations', 'Operaciones'), 'text' => $lorem],
            ],
        ]];
        $faq = fn() => ['type' => 'faq_list', 'bg' => 'tint', 'v' => [
            'eyebrow' => $t('FAQ', 'FAQ', 'FAQ'),
            'title' => $t('Frequently asked questions', 'Questions fréquentes', 'Preguntas frecuentes'),
            'items' => [
                ['q' => $t('How do we get started?', 'Comment démarrer ?', '¿Cómo empezar?'), 'a' => $t('Write the answer here.', 'Écrivez la réponse ici.', 'Escriba la respuesta aquí.')],
                ['q' => $t('What are your lead times?', 'Quels sont vos délais ?', '¿Cuáles son sus plazos?'), 'a' => $t('Write the answer here.', 'Écrivez la réponse ici.', 'Escriba la respuesta aquí.')],
            ],
        ]];
        $kpis = fn() => ['type' => 'kpis', 'bg' => 'navy', 'v' => ['items' => [
            ['value' => '25+', 'label' => $t('Years of experience', 'Années d\'expérience', 'Años de experiencia')],
            ['value' => '480', 'label' => $t('Projects delivered', 'Projets livrés', 'Proyectos entregados')],
            ['value' => '12', 'label' => $t('Countries', 'Pays', 'Países')],
            ['value' => '97%', 'label' => $t('Client retention', 'Fidélisation clients', 'Fidelización de clientes')],
        ]]];
        return [
            'blank' => ['label' => $tx('mr_starter_blank', 'Blank page'), 'description' => $tx('mr_starter_blank_d', 'A page banner only'), 'blocks' => [
                $banner($t('Page title', 'Titre de la page', 'Título de la página'), $t('One sentence to introduce this page.', 'Une phrase pour présenter cette page.', 'Una frase para presentar esta página.'), $t('Section', 'Rubrique', 'Sección')),
            ]],
            'landing' => ['label' => $tx('mr_starter_landing', 'Corporate home'), 'description' => $tx('mr_starter_landing_d', 'Masthead, key figures, services, process, testimonials, FAQ'), 'blocks' => [
                ['type' => 'masthead', 'v' => [
                    'eyebrow' => $t('Advisory & delivery', 'Conseil et mise en œuvre', 'Asesoría y ejecución'),
                    'title' => $t('A clear promise for your clients', 'Une promesse claire pour vos clients', 'Una promesa clara para sus clientes'),
                    'lead' => $t('Say what you do, for whom, and why it matters.', 'Dites ce que vous faites, pour qui, et pourquoi c\'est important.', 'Diga qué hace, para quién y por qué importa.'),
                    'cta1_label' => $t('Our services', 'Nos services', 'Nuestros servicios'),
                    'cta2_label' => $t('Contact us', 'Nous contacter', 'Contáctenos'),
                    'layout' => 'center',
                ]],
                $kpis(),
                $services(),
                ['type' => 'steps', 'bg' => 'tint', 'v' => [
                    'eyebrow' => $t('Our approach', 'Notre méthode', 'Nuestro método'),
                    'title' => $t('How we work with you', 'Comment nous travaillons avec vous', 'Cómo trabajamos con usted'),
                    'items' => [
                        ['title' => $t('Listen', 'Écouter', 'Escuchar'), 'text' => $lorem],
                        ['title' => $t('Design', 'Concevoir', 'Diseñar'), 'text' => $lorem],
                        ['title' => $t('Deliver', 'Livrer', 'Entregar'), 'text' => $lorem],
                        ['title' => $t('Improve', 'Améliorer', 'Mejorar'), 'text' => $lorem],
                    ],
                ]],
                ['type' => 'voices', 'v' => [
                    'eyebrow' => $t('Testimonials', 'Témoignages', 'Testimonios'),
                    'title' => $t('What our clients say', 'Ce que disent nos clients', 'Lo que dicen nuestros clientes'),
                    'items' => [
                        ['text' => $t('A short and sincere testimonial from a client.', 'Un témoignage court et sincère d\'un client.', 'Un testimonio breve y sincero de un cliente.'), 'author' => $t('Jane Doe', 'Jeanne Dupont', 'Juana Pérez'), 'role' => $t('Chief Executive Officer', 'Directrice générale', 'Directora general')],
                    ],
                ]],
                $faq(),
                $cta(),
            ]],
            'about' => ['label' => $tx('mr_starter_about', 'About us'), 'description' => $tx('mr_starter_about_d', 'Banner, story, key figures, team'), 'blocks' => [
                $banner($t('About us', 'À propos', 'Sobre nosotros'), $t('Who we are and what we stand for.', 'Qui nous sommes et ce que nous défendons.', 'Quiénes somos y qué defendemos.'), $t('Our company', 'Notre entreprise', 'Nuestra empresa')),
                ['type' => 'media_split', 'v' => [
                    'eyebrow' => $t('Our story', 'Notre histoire', 'Nuestra historia'),
                    'title' => $t('Built on trust and expertise', 'Bâtis sur la confiance et l\'expertise', 'Construidos sobre confianza y experiencia'),
                    'text' => $t('Tell your story here. **Bold**, lists and links are supported.', 'Racontez votre histoire ici. Le **gras**, les listes et les liens sont pris en charge.', 'Cuente su historia aquí. Se admiten **negritas**, listas y enlaces.'),
                    'bullets' => ['en' => ['Independent', 'Transparent', 'Long-term'], 'fr' => ['Indépendant', 'Transparent', 'Sur la durée'], 'es' => ['Independiente', 'Transparente', 'A largo plazo']],
                ]],
                $kpis(),
                ['type' => 'team_cards', 'v' => [
                    'eyebrow' => $t('Leadership', 'Direction', 'Dirección'),
                    'title' => $t('The people behind the work', 'Les personnes derrière le travail', 'Las personas detrás del trabajo'),
                    'items' => [
                        ['name' => $t('Jane Doe', 'Jeanne Dupont', 'Juana Pérez'), 'role' => $t('Managing Partner', 'Associée gérante', 'Socia directora'), 'text' => $lorem],
                        ['name' => $t('John Smith', 'Jean Martin', 'Juan García'), 'role' => $t('Chief Financial Officer', 'Directeur financier', 'Director financiero'), 'text' => $lorem],
                        ['name' => $t('Alex Moreau', 'Alex Moreau', 'Alex Moreno'), 'role' => $t('Head of Operations', 'Responsable des opérations', 'Responsable de operaciones'), 'text' => $lorem],
                    ],
                ]],
                $cta(),
            ]],
            'services' => ['label' => $tx('mr_starter_services', 'Services'), 'description' => $tx('mr_starter_services_d', 'Banner, services, split section, FAQ'), 'blocks' => [
                $banner($t('Our services', 'Nos services', 'Nuestros servicios'), $t('Expertise you can rely on, from first meeting to delivery.', 'Une expertise fiable, du premier rendez-vous à la livraison.', 'Experiencia fiable, desde la primera reunión hasta la entrega.'), $t('What we do', 'Notre expertise', 'Nuestra experiencia')),
                $services(),
                ['type' => 'media_split', 'bg' => 'tint', 'v' => [
                    'title' => $t('Tailored to your sector', 'Adapté à votre secteur', 'Adaptado a su sector'),
                    'text' => $lorem,
                    'link_label' => $t('Talk to an expert', 'Parler à un expert', 'Hablar con un experto'),
                    'reverse' => '1',
                ]],
                $faq(),
                $cta(),
            ]],
            'pricing' => ['label' => $tx('mr_starter_pricing', 'Pricing'), 'description' => $tx('mr_starter_pricing_d', 'Banner, three plans, FAQ'), 'blocks' => [
                $banner($t('Pricing', 'Tarifs', 'Precios'), $t('Simple, transparent plans.', 'Des offres simples et transparentes.', 'Planes simples y transparentes.'), $t('Plans', 'Offres', 'Planes')),
                ['type' => 'plans', 'v' => ['items' => [
                    ['name' => 'Essential', 'price' => '€290', 'period' => $t('/ month', '/ mois', '/ mes'), 'features' => $t("Feature one\nFeature two\nFeature three", "Atout un\nAtout deux\nAtout trois", "Ventaja uno\nVentaja dos\nVentaja tres"), 'link_label' => $t('Choose', 'Choisir', 'Elegir')],
                    ['name' => 'Business', 'price' => '€690', 'period' => $t('/ month', '/ mois', '/ mes'), 'highlight' => '1', 'features' => $t("Everything in Essential\nFeature four\nFeature five", "Tout Essential\nAtout quatre\nAtout cinq", "Todo en Essential\nVentaja cuatro\nVentaja cinco"), 'link_label' => $t('Choose', 'Choisir', 'Elegir')],
                    ['name' => 'Enterprise', 'price' => $t('Custom', 'Sur mesure', 'A medida'), 'features' => $t("Everything in Business\nDedicated team\nSLA", "Tout Business\nÉquipe dédiée\nSLA", "Todo en Business\nEquipo dedicado\nSLA"), 'link_label' => $t('Contact us', 'Nous contacter', 'Contáctenos')],
                ]]],
                $faq(),
            ]],
            'contact' => ['label' => $tx('mr_starter_contact', 'Contact'), 'description' => $tx('mr_starter_contact_d', 'Banner, details and contact form'), 'blocks' => [
                $banner($t('Contact', 'Contact', 'Contacto'), $t('We would be glad to hear from you.', 'Nous serons heureux d\'échanger avec vous.', 'Nos alegrará saber de usted.'), $t('Get in touch', 'Échangeons', 'Hablemos')),
                ['type' => 'contact_panel', 'v' => [
                    'title' => $t('Our details', 'Nos coordonnées', 'Nuestros datos'),
                    'address' => '12 Example Street, 75001 Paris',
                    'email' => 'contact@example.com',
                    'phone' => '+33 1 23 45 67 89',
                    'form' => '1',
                ]],
            ]],
            'news' => ['label' => $tx('mr_starter_news', 'News'), 'description' => $tx('mr_starter_news_d', 'Banner and latest articles'), 'blocks' => [
                $banner($t('News & insights', 'Actualités et analyses', 'Noticias y análisis'), $t('Our latest thinking.', 'Nos dernières publications.', 'Nuestras últimas publicaciones.'), $t('Newsroom', 'Presse', 'Sala de prensa')),
                ['type' => 'latest_posts', 'v' => ['kind' => 'article', 'count' => '6', 'link_label' => $t('All articles', 'Tous les articles', 'Todos los artículos')]],
                $cta(),
            ]],
        ];
    })(),
    'types' => [
        'masthead' => ['group' => 'hero', 'bg' => true, 'fields' => [
            ['k' => 'eyebrow', 't' => 'text'],
            ['k' => 'title', 't' => 'text'],
            ['k' => 'lead', 't' => 'textarea'],
            ['k' => 'cta1_label', 't' => 'text'],
            ['k' => 'cta1_url', 't' => 'link'],
            ['k' => 'cta2_label', 't' => 'text'],
            ['k' => 'cta2_url', 't' => 'link'],
            ['k' => 'layout', 't' => 'select', 'o' => ['split' => 'Image on the side', 'center' => 'Centered']],
            ['k' => 'src', 't' => 'image'],
            ['k' => 'alt', 't' => 'text'],
        ]],
        'page_banner' => ['group' => 'hero', 'bg' => true, 'fields' => $head],
        'kpis' => ['group' => 'content', 'bg' => true, 'fields' => [
            ['k' => 'title', 't' => 'text'],
            ['k' => 'items', 't' => 'items', 'f' => [
                ['k' => 'value', 't' => 'text'],
                ['k' => 'label', 't' => 'text'],
            ]],
        ]],
        'intro_text' => ['group' => 'content', 'bg' => true, 'fields' => array_merge([$anchor], [
            ['k' => 'eyebrow', 't' => 'text'],
            ['k' => 'title', 't' => 'text'],
            ['k' => 'body', 't' => 'textarea'],
            ['k' => 'width', 't' => 'select', 'o' => ['read' => 'Reading width', 'wide' => 'Wide']],
        ])],
        'media_split' => ['group' => 'content', 'bg' => true, 'fields' => array_merge([$anchor], $head, [
            ['k' => 'text', 't' => 'textarea'],
            ['k' => 'bullets', 't' => 'list'],
            ['k' => 'link_label', 't' => 'text'],
            $link,
            ['k' => 'src', 't' => 'image'],
            ['k' => 'alt', 't' => 'text'],
            ['k' => 'reverse', 't' => 'check'],
        ])],
        'services' => ['group' => 'cards', 'bg' => true, 'fields' => array_merge([$anchor], $head, [
            ['k' => 'columns', 't' => 'select', 'o' => ['2' => '2', '3' => '3', '4' => '4']],
            ['k' => 'items', 't' => 'items', 'f' => [
                ['k' => 'icon', 't' => 'select', 'o' => 'icons'],
                ['k' => 'title', 't' => 'text'],
                ['k' => 'text', 't' => 'textarea'],
                ['k' => 'url', 't' => 'link'],
            ]],
        ])],
        'steps' => ['group' => 'cards', 'bg' => true, 'fields' => array_merge([$anchor], $head, [
            ['k' => 'items', 't' => 'items', 'f' => [
                ['k' => 'title', 't' => 'text'],
                ['k' => 'text', 't' => 'textarea'],
            ]],
        ])],
        'voices' => ['group' => 'cards', 'bg' => true, 'fields' => array_merge([$anchor], $head, [
            ['k' => 'items', 't' => 'items', 'f' => [
                ['k' => 'text', 't' => 'textarea'],
                ['k' => 'author', 't' => 'text'],
                ['k' => 'role', 't' => 'text'],
            ]],
        ])],
        'team_cards' => ['group' => 'cards', 'bg' => true, 'fields' => array_merge([$anchor], $head, [
            ['k' => 'items', 't' => 'items', 'f' => [
                ['k' => 'src', 't' => 'image'],
                ['k' => 'name', 't' => 'text'],
                ['k' => 'role', 't' => 'text'],
                ['k' => 'text', 't' => 'textarea'],
            ]],
        ])],
        'faq_list' => ['group' => 'cards', 'bg' => true, 'fields' => array_merge([$anchor], $head, [
            ['k' => 'items', 't' => 'items', 'f' => [
                ['k' => 'q', 't' => 'text'],
                ['k' => 'a', 't' => 'textarea'],
            ]],
        ])],
        'plans' => ['group' => 'conversion', 'bg' => true, 'fields' => array_merge([$anchor], $head, [
            ['k' => 'items', 't' => 'items', 'f' => [
                ['k' => 'name', 't' => 'text'],
                ['k' => 'price', 't' => 'text'],
                ['k' => 'period', 't' => 'text'],
                ['k' => 'features', 't' => 'textarea'],
                ['k' => 'highlight', 't' => 'check'],
                ['k' => 'link_label', 't' => 'text'],
                ['k' => 'url', 't' => 'link'],
            ]],
        ])],
        'cta_band' => ['group' => 'conversion', 'bg' => true, 'fields' => [
            ['k' => 'title', 't' => 'text'],
            ['k' => 'text', 't' => 'textarea'],
            ['k' => 'link_label', 't' => 'text'],
            $link,
        ]],
        'contact_panel' => ['group' => 'conversion', 'bg' => true, 'fields' => array_merge([$anchor], $head, [
            ['k' => 'address', 't' => 'textarea'],
            ['k' => 'email', 't' => 'text'],
            ['k' => 'phone', 't' => 'text'],
            ['k' => 'form', 't' => 'check'],
        ])],
        'latest_posts' => ['group' => 'content', 'bg' => true, 'fields' => array_merge([$anchor], $head, [
            ['k' => 'kind', 't' => 'select', 'o' => ['article' => 'Articles', 'project' => 'Projects']],
            ['k' => 'count', 't' => 'select', 'o' => ['3' => '3', '4' => '4', '6' => '6']],
            ['k' => 'link_label', 't' => 'text'],
        ])],
        'logo_strip' => ['group' => 'media', 'bg' => true, 'fields' => [
            ['k' => 'title', 't' => 'text'],
            ['k' => 'items', 't' => 'items', 'f' => [
                ['k' => 'src', 't' => 'image'],
                ['k' => 'alt', 't' => 'text'],
            ]],
        ]],
        'banner_image' => ['group' => 'media', 'fields' => [
            $anchor,
            ['k' => 'src', 't' => 'image'],
            ['k' => 'shade', 't' => 'check'],
            ['k' => 'title', 't' => 'text'],
            ['k' => 'text', 't' => 'textarea'],
            ['k' => 'link_label', 't' => 'text'],
            $link,
        ]],
        'canvas' => ['group' => 'layout', 'bg' => true, 'fields' => [
            $anchor,
            ['k' => 'width', 't' => 'select', 'o' => ['wide' => 'Wide', 'narrow' => 'Reading width']],
            ['k' => 'blocks', 't' => 'blocks', 'types' => [
                'heading' => ['fields' => [
                    ['k' => 'eyebrow', 't' => 'text'],
                    ['k' => 'title', 't' => 'text'],
                    ['k' => 'subtitle', 't' => 'text'],
                    ['k' => 'level', 't' => 'select', 'o' => ['2' => 'H2', '3' => 'H3']],
                ]],
                'text' => ['fields' => [['k' => 'body', 't' => 'textarea']]],
                'image' => ['fields' => [
                    ['k' => 'src', 't' => 'image'],
                    ['k' => 'alt', 't' => 'text'],
                    ['k' => 'caption', 't' => 'text'],
                ]],
                'button' => ['fields' => [
                    ['k' => 'label', 't' => 'text'],
                    ['k' => 'url', 't' => 'link'],
                    ['k' => 'style', 't' => 'select', 'o' => ['primary' => 'Primary', 'outline' => 'Outline']],
                ]],
                'list' => ['fields' => [['k' => 'bullets', 't' => 'list']]],
                'card' => ['fields' => [
                    ['k' => 'icon', 't' => 'select', 'o' => 'icons'],
                    ['k' => 'title', 't' => 'text'],
                    ['k' => 'text', 't' => 'textarea'],
                    ['k' => 'url', 't' => 'link'],
                ]],
                'quote' => ['fields' => [
                    ['k' => 'text', 't' => 'textarea'],
                    ['k' => 'author', 't' => 'text'],
                ]],
                'spacer' => ['fields' => [['k' => 'size', 't' => 'select', 'o' => $sizes]]],
                'divider' => ['fields' => []],
            ]],
        ]],
        'spacer' => ['group' => 'layout', 'fields' => [
            ['k' => 'size', 't' => 'select', 'o' => $sizes],
        ]],
    ],
];
