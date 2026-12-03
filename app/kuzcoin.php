<?php

declare(strict_types=1);

return [
    'intro' => 'KUZCOIN IS AN OPEN-SOURCE LABORATORY PROJECT FOR CREATING, TESTING AND TRANSFERRING AN ERC-20 TOKEN ON BASE SEPOLIA. THE OBJECTIVE IS TO LEARN HOW SMART CONTRACTS, EVM WALLETS, TRANSACTIONS AND FREE TOKEN DISTRIBUTION WORK. THIS IS A TESTNET EXPERIMENT, NOT A FINANCIAL PRODUCT.',

    'meta' => [
        ['label' => 'PROJECT STATUS / 2026-12-02', 'value' => 'PHASE 0 PUBLISHED / BUILD AND TESTS NOT YET VERIFIED'],
        ['label' => 'TOKEN', 'value' => 'KUZAI COIN / KUZ / ERC-20'],
        ['label' => 'PLANNED SUPPLY', 'value' => '10,000,000 KUZ / 18 DECIMALS'],
        ['label' => 'NETWORK', 'value' => 'BASE SEPOLIA TESTNET / CHAIN ID 84532'],
    ],

    'sections' => [
        [
            'id' => 'kuzcoin-purpose',
            'title' => '1. PROJECT PURPOSE',
            'paragraphs' => [
                'KUZCOIN explores an ERC-20 token lifecycle from contract development to audited test transfers. It is designed as a technical learning project within THE KUZ NETWORK, with source code and development decisions maintained in a public GitHub repository.',
                'The goal is to understand wallets, token balances, gas fees, on-chain verification and distribution workflows before considering a future web integration.',
                'KUZ on Base Sepolia is a test token with no guaranteed monetary value. No token sale or investment offer is planned.',
            ],
            'quote' => 'BUILD A TEST TOKEN, VERIFY EVERY STEP, AND KEEP PRIVATE KEYS OUT OF PUBLIC INFRASTRUCTURE.',
        ],
        [
            'id' => 'kuzcoin-design',
            'title' => '2. TOKEN DESIGN',
            'paragraphs' => [
                'The repository defines a fixed-supply ERC-20 contract using OpenZeppelin. The initial allocation is minted once in the constructor to a designated treasury wallet when deployment occurs.',
            ],
            'features' => [
                ['title' => 'TOKEN IDENTITY', 'text' => 'Name: KUZAI Coin. Symbol: KUZ. Standard: ERC-20.'],
                ['title' => 'FIXED SUPPLY', 'text' => '10,000,000 KUZ with 18 decimal places, minted once at deployment.'],
                ['title' => 'TEST NETWORK', 'text' => 'Base Sepolia. Chain ID: 84532. Gas fees are paid in Base Sepolia test ETH.'],
                ['title' => 'SIMPLE CONTRACT', 'text' => 'No token sale, transfer tax, public mint function, upgradeable proxy or privileged administrator.'],
            ],
        ],
        [
            'id' => 'kuzcoin-architecture',
            'title' => '3. DEVELOPMENT AND NETWORK ARCHITECTURE',
            'paragraphs' => [
                'FHC2 is the intended Linux development workstation. Foundry (forge and cast) is used for local builds, tests, deployment simulation and approved transactions.',
                'When deployed, the contract and token balances will live on Base Sepolia. Wallet-to-wallet transfers do not require a self-hosted blockchain node or an always-on KUZAI.ORG VPS.',
                'A deployer wallet would pay the contract deployment fee; a treasury wallet would receive the initial KUZ supply; participant wallets would receive and exchange test KUZ. Signing keys remain outside the public website.',
            ],
            'items' => [
                'Development and simulation: FHC2 / Linux / Foundry.',
                'Public test blockchain: Base Sepolia / EVM-compatible wallets.',
                'Token transfers: ERC-20 transactions with gas paid in test ETH by the sender.',
                'KUZAI.ORG: public project documentation now; no transaction signing, wallet connection or distribution API is provided by this page.',
            ],
        ],
        [
            'id' => 'kuzcoin-status',
            'title' => '4. VERIFIED PROJECT STATUS / 2026-12-02',
            'paragraphs' => [
                'The initial GitHub source tree contains the Solidity contract, deployment script, tests, Foundry configuration, documentation and a CI workflow. Publication of these files is the only initial milestone stated as completed in the repository.',
                'The repository does not yet report a verified local build and test run on FHC2, any contract deployment, any publicly verified contract address or any distributed tokens. This website must not present these future milestones as completed.',
            ],
            'features' => [
                ['title' => 'PHASE 0', 'text' => 'Repository, contract source and initial documentation published.'],
                ['title' => 'PHASE 1', 'text' => 'FHC2 installation, forge build and forge tests not yet verified.'],
                ['title' => 'DEPLOYMENT', 'text' => 'Not performed or verified. No KUZ contract address available.'],
                ['title' => 'DISTRIBUTION', 'text' => 'Not started. No KUZ allocated to participants.'],
            ],
        ],
        [
            'id' => 'kuzcoin-roadmap',
            'title' => '5. DEVELOPMENT ROADMAP',
            'paragraphs' => [
                'Progression follows explicit validation gates. The phase list below is a plan, not evidence that each step has been executed.',
            ],
            'items' => [
                'PHASE 0 / DONE: publish source code and project documentation.',
                'PHASE 1 / PENDING: install Foundry on FHC2, build and run Solidity tests.',
                'PHASE 2 / PENDING: prepare separate deployer and treasury wallets and obtain test ETH.',
                'PHASE 3 / PENDING: simulate deployment without broadcasting a transaction.',
                'PHASE 4 / PENDING: deploy to Base Sepolia only after explicit approval.',
                'PHASE 5 / PENDING: independently verify contract address, supply and treasury balance.',
                'PHASE 6 / PENDING: verify transfers between two independent wallets.',
                'PHASE 7 / PENDING: start auditable, free manual token distribution.',
                'PHASE 8 / OPTIONAL: assess a future KUZAI.ORG integration after a security review.',
            ],
        ],
        [
            'id' => 'kuzcoin-distribution',
            'title' => '6. PLANNED FREE DISTRIBUTION',
            'paragraphs' => [
                'If deployment and transfer tests succeed, participants may request test KUZ by providing a public EVM-compatible wallet address. Allocation approval, transaction logging, duplicate checks and blockchain verification are planned as a manual process first.',
                'The treasury would pay the gas fee to send KUZ. A recipient would need Base Sepolia test ETH to send KUZ onward. A small test ETH allocation to participants is an option under consideration, not a service currently available.',
                'Per-recipient KUZ amounts and test ETH limits have not been defined. There is no active request form, wallet connection or token distribution service on KUZAI.ORG.',
            ],
        ],
        [
            'id' => 'kuzcoin-security',
            'title' => '7. SECURITY AND OPERATING RULES',
            'items' => [
                'Keep wallet private keys, seed phrases, passwords and tokens outside GitHub and public web files.',
                'Use dedicated test wallets and never reuse production private keys or send real funds.',
                'Verify Base Sepolia chain ID 84532, wallet addresses and transaction hashes before trusting any result.',
                'Do not initiate deployment, distribution or live signing from the KUZAI.ORG information page.',
                'A future distribution service would need quotas, anti-abuse controls, idempotency, logs and isolated signing.',
            ],
        ],
        [
            'id' => 'kuzcoin-documentation',
            'title' => '8. DOCUMENTATION AND NEXT UPDATE',
            'paragraphs' => [
                'This page reflects the published KUZCOIN repository status as documented on December 2, 2026. The GitHub repository is the canonical source for the contract, tests, installation guide, architecture, distribution plan, security requirements and roadmap.',
                'The next website status update should follow actual FHC2 build and test evidence. Subsequent updates should reference verified deployment and transfer transactions instead of forecasts.',
            ],
            'items' => [
                'Source repository: github.com/Kusanagi8200/KUZCOIN.',
                'Technical guides: docs/INSTALLATION.md, docs/ARCHITECTURE.md and docs/SECURITY.md.',
                'Milestones: docs/ROADMAP.md and docs/DECISIONS.md.',
                'Distribution procedure: docs/DISTRIBUTION.md.',
            ],
        ],
    ],
];
