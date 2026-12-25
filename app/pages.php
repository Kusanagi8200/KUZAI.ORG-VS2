<?php

declare(strict_types=1);

$whitePaper = require __DIR__ . '/whitepaper.php';
$miniKuzai = require __DIR__ . '/mini-kuzai.php';
$kuzCoin = require __DIR__ . '/kuzcoin.php';
$oauthPrivacy = require __DIR__ . '/oauth-privacy.php';

return [
    'home' => [
        'title' => 'KUZAI - THE LOCAL AI',
        'seo_title' => 'KUZAI AI | Self-Hosted Local AI by Kusanagi8200',
        'meta_description' => 'KUZAI AI by Kusanagi8200, part of THE KUZ NETWORK. Explore self-hosted AI, local LLM inference, file analysis, SearXNG web search, TTS and Git-RAG.',
    ],

    'kuz-network' => [
        'title' => 'KUZAI AI / WHITE PAPER',
        'seo_title' => 'KUZAI AI White Paper | Local AI Architecture',
        'kicker' => '',
        'meta_description' => 'Explore the KUZAI AI architecture by Kusanagi8200: Extensa and Qwen4 local inference, local files, SearXNG web search, TTS, custom profiles and Git-RAG.',
        'whitepaper' => $whitePaper,
    ],


    'mini-kuzai' => [
        'title' => 'MINI-KUZAI / PROJECT',
        'seo_title' => 'Mini-Kuzai | Building a Language Model from Scratch',
        'kicker' => '',
        'meta_description' => 'Mini-Kuzai by Kusanagi8200 explores building and training a language model from scratch, with Transformer internals, datasets and evaluation.',
        'whitepaper' => $miniKuzai,
        'link' => 'https://github.com/Kusanagi8200/Mini-Kuzai',
        'link_label' => 'OPEN MINI-KUZAI ON GITHUB',
    ],

    'kuzcoin' => [
        'title' => 'KUZCOIN / CRYPTO-LAB',
        'seo_title' => 'CryptoLab | KUZCOIN ERC-20 Testnet Project',
        'kicker' => '',
        'meta_description' => 'CryptoLab at THE KUZ NETWORK: explore KUZCOIN, an experimental ERC-20 test token on Base Sepolia, with published specifications, security and roadmap.',
        'whitepaper' => $kuzCoin,
        'link' => 'https://github.com/Kusanagi8200/KUZCOIN',
        'link_label' => 'OPEN KUZCOIN PROJECT ON GITHUB',
    ],

    'oauth-privacy' => [
        'title' => 'MINI-KUZAI / PRIVACY POLICY',
        'seo_title' => 'Mini-Kuzai Uploader Privacy Policy | KUZAI AI',
        'kicker' => '',
        'meta_description' => 'Privacy policy for the Mini-Kuzai YouTube Uploader, covering Google OAuth permissions and the YouTube Data API integration.',
        'whitepaper' => $oauthPrivacy,
    ],

    'application-demo' => [
        'title' => 'KUZAI AI / APPLICATION DEMO',
        'seo_title' => 'KUZAI AI Demo | Self-Hosted AI Interface Preview',
        'kicker' => '',
        'meta_description' => 'Explore the KUZAI AI self-hosted assistant interface in a public frontend-only demonstration. No AI inference or local model execution is performed.',
        'application_demo' => [
            'presentation' => [
                'A PUBLIC AND NAVIGABLE DEMONSTRATION OF THE KUZAI AI INTERFACE IS AVAILABLE. THIS PUBLIC DEMO DOES NOT CONNECT TO AN AI MODEL AND DOES NOT PERFORM AI INFERENCE.',
                'IT IS A FUNCTIONAL REPRESENTATION OF THE KUZAI LOCAL APPLICATION INTERFACE. VISITORS CAN EXPLORE THE MAIN APPLICATION WORKSPACE, NAVIGATE THROUGH ITS MENUS, DISCOVER THE CHAT INTERFACE, CUSTOM LLM PROFILES, GIT-RAG WORKFLOWS, FILE ANALYSIS CONTROLS, WEB SEARCH, VOICE AND GENERATION SETTINGS.',
                'IN A LOCAL KUZAI DEPLOYMENT, THE APPLICATION IS CONNECTED TO AN AI MODEL RUNNING ON THE LOCAL INFRASTRUCTURE, TOGETHER WITH THE ASSOCIATED LOCAL SERVICES. THIS DEMONSTRATION FOCUSES ON THE APPLICATION, ITS USER EXPERIENCE, ITS INTERFACE LOGIC AND ITS MODULAR ARCHITECTURE.',
            ],
            'link_label' => 'GO TO KUZAI APPLICATION DEMO',
            'link_status' => 'AVAILABLE',
        ],
    ],
];
