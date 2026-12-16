<?php

declare(strict_types=1);

return [
    'intro' => 'KUZCOIN IS AN OPEN-SOURCE LABORATORY PROJECT FOR CREATING, TESTING AND TRANSFERRING AN ERC-20 TOKEN ON BASE SEPOLIA. THE OBJECTIVE IS TO LEARN HOW SMART CONTRACTS, EVM WALLETS, TRANSACTIONS AND FREE TOKEN DISTRIBUTION WORK. THIS IS A TESTNET EXPERIMENT, NOT A FINANCIAL PRODUCT.',

    'meta' => [
        ['label' => 'PROJECT STATUS / 2026-12-16', 'value' => 'STEP-06 VERIFIED / STEP-07 OPEN / 75% COMPLETE'],
        ['label' => 'TOKEN', 'value' => 'KUZAI COIN / KUZ / ERC-20'],
        ['label' => 'DESIGN SUPPLY', 'value' => '10,000,000 KUZ / 18 DECIMALS'],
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
                'FHC2 is the operational Linux development server. Foundry (forge and cast) is used for local builds, tests, deployment simulation and approved transactions.',
                'The contract is deployed on Base Sepolia. Token balances and transfers are recorded on that network. Wallet-to-wallet transfers do not require a self-hosted blockchain node or an always-on KUZAI.ORG VPS.',
                'Two dedicated encrypted wallets have been created and verified on FHC2. The deployer has completed the authorized deployment. The treasury allocation of 10,000,000 KUZ was independently verified at the STEP-06 checkpoint. Participant wallets are planned. Signing keys remain outside the public website.',
            ],
            'items' => [
                'Development and simulation: FHC2 / Linux / Foundry / Python.',
                'Public test blockchain: Base Sepolia / EVM-compatible wallets.',
                'Workflow: FHC2 builds and simulates; GOGIT publishes sanitized evidence to GitHub; CI and DEV-FLOW verify milestones and open reviewed successor steps.',
                'Architecture: GitHub <-> FHC2 <-> Base Sepolia RPC. KUZAI.ORG is a separate public documentation layer, not a signing or transaction service.',
                'Token transfers: ERC-20 transactions with gas paid in test ETH by the sender.',
                'KUZAI.ORG: public project documentation now; no transaction signing, wallet connection or distribution API is provided by this page.',
            ],
        ],
        [
            'id' => 'kuzcoin-status',
            'title' => '4. VERIFIED PROJECT STATUS / 2026-12-16',
            'paragraphs' => [
                'The Solidity contract builds successfully and the local contract tests pass. Base Sepolia RPC connectivity, dedicated encrypted wallets, backup integrity and test ETH funding have been verified. Forge deployment simulation passed without broadcasting.',
                'Six of eight operational steps are closed (75%). STEP-06 contract verification passed, including an exact runtime bytecode match, token metadata, fixed supply and treasury balance. STEP-07 is open for transfer preflight; the project is paused before any transfer.',
            ],
            'features' => [
                ['title' => 'PHASE 0', 'text' => 'Repository, contract source and initial documentation published.'],
                ['title' => 'BUILD AND NETWORK', 'text' => 'Foundry build, contract tests and Base Sepolia chain ID 84532 verified.'],
                ['title' => 'WALLETS AND FUNDING', 'text' => 'Two encrypted wallets, verified SHA-256 backups and 0.0001 test ETH in the deployer at the simulation checkpoint.'],
                ['title' => 'SIMULATION', 'text' => 'PASS. Estimated cost 0.000007915061 test ETH; twice the estimate is covered. Actual fees may change.'],
                ['title' => 'DEV-FLOW AND GOGIT', 'text' => 'Versioned evidence, GitHub Actions checks, verified Discussion receipts and reviewed automatic FINAL-to-START transitions through STEP-07. Protected PR publication uses bounded REST CI polling.'],
                ['title' => 'DEPLOYMENT', 'text' => 'Confirmed on Base Sepolia. Contract: 0x1Ef45ceBD38765bc37933eBd9DDC150577dBaa6a.'],
                ['title' => 'DEPLOYMENT TRANSACTION', 'text' => '0x49806f3e2d257fa86543850097697805b9ccbb2b0868efaa890acbff6912b29a'],
                ['title' => 'EXPLORER', 'text' => 'https://sepolia.basescan.org/address/0x1Ef45ceBD38765bc37933eBd9DDC150577dBaa6a'],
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
                'PHASE 1 / DONE: Foundry installed, build and Solidity tests verified.',
                'PHASE 2 / DONE: Base Sepolia RPC, separate encrypted wallets, verified backups and sufficient deployer test ETH.',
                'PHASE 3 / DONE: deployment simulation completed and STEP-04 closed.',
                'PHASE 4 / DONE: authorized Base Sepolia deployment confirmed; STEP-05 closed.',
                'PHASE 5 / DONE: contract address, runtime bytecode, supply and treasury balance verified.',
                'PHASE 6 / ACTIVE: STEP-07 START published; transfer preflight pending.',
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
                'This page reflects verified KUZCOIN evidence as of December 16, 2026. The GitHub repository is the canonical source for the contract, tests, installation guide, architecture, distribution plan, security requirements and roadmap.',
                'The next milestone is STEP-07 transfer preflight, followed by separately authorized test transfers. Explorer source verification is not yet confirmed.',
            ],
            'items' => [
                'Source repository: github.com/Kusanagi8200/KUZCOIN.',
                'Technical guides: docs/INSTALLATION.md, docs/ARCHITECTURE.md and docs/SECURITY.md.',
                'Milestones: docs/ROADMAP.md and docs/DECISIONS.md. Public evidence: reports/assistant-results/latest.json and history/KUZCOIN-06-CONTRACT-001.json. Development log: GitHub Discussions and docs/DEV-FLOW.md.',
                'Distribution procedure: docs/DISTRIBUTION.md.',
            ],
        ],
    ],
];
