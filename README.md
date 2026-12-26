#### **`KUZAI.ORG`**


[![GITHUB](https://img.shields.io/badge/GITHUB-555555?style=flat-square&logo=github&logoColor=white)](https://github.com/Kusanagi8200/KUZAI.ORG-VS2)&#8202;![KUZAI.ORG](https://img.shields.io/badge/KUZAI.ORG-FFFFFF?style=flat-square)&#8202;![HTML](https://img.shields.io/badge/HTML-2EA043?style=flat-square)&#8202;![CSS](https://img.shields.io/badge/CSS-2EA043?style=flat-square)&#8202;![JAVASCRIPT](https://img.shields.io/badge/JAVASCRIPT-2EA043?style=flat-square)&#8202;![PHP](https://img.shields.io/badge/PHP-2EA043?style=flat-square)&#8202;![PUBLIC DEMO](https://img.shields.io/badge/PUBLIC%20DEMO-555555?style=flat-square)&#8202;![PRODUCTION](https://img.shields.io/badge/PRODUCTION-D73A49?style=flat-square)


---

#### **`KUZAI.ORG IS THE PRESENTATION, DEMONSTRATION AND CONTACT WEBSITE FOR THE KUZAI PROJECT`**


<picture>
 <source media="(prefers-color-scheme: dark)" srcset="https://github.com/Kusanagi8200/Kusanagi8200/blob/main/KUZAI-LLM3.png">
 <source media="(prefers-color-scheme: light)" srcset="https://github.com/Kusanagi8200/Kusanagi8200/blob/main/KUZAI-LLM3.png">
 <img alt="KUZAI AI project illustration" src="https://github.com/Kusanagi8200/Kusanagi8200/blob/main/KUZAI-LLM3.png">
</picture>

<p align="center">
  <img src="KUZAI-AI-SITE%20.png" alt="KUZAI.ORG - public website interface" width="100%">
</p> 


---

#### **`TABLE OF CONTENTS`**

Select a section to expand or collapse its contents. All sections are closed by default.

<details>
<summary><strong><code>RELEASE VERSION</code></strong></summary>

---

#### **`RELEASE VERSION`**

- **Current pre-release -->** `1.0.0-beta.1`
- **Header label -->** `A KUZ NETWORK SOLUTION - BETA 1.0.0`
- **Public application demo -->** `1.0.0-beta.1 · DEMO` (shares the site release, but remains frontend-only)
- **Version policy -->** KUZAI.ORG and KUZAI-CHAT each track independent release sequences. The `1.0.0` stable version is reserved until functional, security and deployment validation. Calendar year is not part of the software version.


</details>

<details>
<summary><strong><code>LIVE LINKS</code></strong></summary>

---

#### **`LIVE LINKS`**

- **Website -->** https://kuzai.org/
- **Public application demo -->** https://kuzai.org/demo/
- **Application demo presentation page -->** https://kuzai.org/index.php?page=application-demo
- **KUZCOIN project page -->** https://kuzai.org/index.php?page=kuzcoin (available after site deployment)
- **KUZCOIN source repository -->** https://github.com/Kusanagi8200/KUZCOIN
- **Mini-Kuzai project page -->** https://kuzai.org/index.php?page=mini-kuzai
- **Mini-Kuzai YouTube OAuth privacy policy -->** https://kuzai.org/index.php?page=oauth-privacy
- **KUZAI AI application repository -->** https://github.com/Kusanagi8200/KUZAI-CHAT
- **Mini-Kuzai repository -->** https://github.com/Kusanagi8200/Mini-Kuzai
- **Mini-Kuzai YouTube repository -->** https://github.com/Kusanagi8200/Mini-Kuzai_YOUTUBE
- **KUZ-DIN repository -->** https://github.com/Kusanagi8200/KUZ-DIN


</details>

<details>
<summary><strong><code>KUZAI PROJECT</code></strong></summary>

---

#### **`KUZAI PROJECT`**


---

#### **`KUZAI IS A LOCAL AI PROJECT DESIGNED TO RUN INDEPENDENTLY ON A LINUX INFRASTRUCTURE`**

The goal is to build an independent, open and locally controlled AI environment where the language model, web search, file processing, repository context, voice synthesis and application services run on infrastructure under operator control.

KUZAI is designed to reduce dependence on proprietary cloud platforms, keep data and processing local whenever possible, preserve privacy, and maintain full technical control over the AI stack from the Linux system to the user interface.


</details>

<details>
<summary><strong><code>KUZAI AI</code></strong></summary>

---

#### **`KUZAI AI`**


---

#### **`KUZAI AI IS THE LOCAL APPLICATION DEVELOPED FOR THE PROJECT`**

The application provides a web interface for interacting with a locally hosted large language model and the services connected to the KUZAI infrastructure.

Current application integrations include -->

- local LLM inference through **Extensa / Qwen4**
- local web search through **SearXNG**
- file upload and file-content analysis
- local voice synthesis through **Piper TTS**
- Custom LLM profiles and system-prompt control
- **GIT-RAG** repository browsing, retrieval and controlled Git workflows
- local runtime and service-status information.


</details>

<details>
<summary><strong><code>PUBLIC APPLICATION DEMO</code></strong></summary>

---

#### **`PUBLIC APPLICATION DEMO`**

A public frontend demonstration of the KUZAI interface is available at -->


---

#### **`HTTPS://KUZAI.ORG/DEMO/`**

The demo is deliberately separated from the private local AI runtime.

Its purpose is to let visitors navigate the KUZAI interface and inspect representative modules without exposing the private model endpoint, local repositories, internal services, credentials or server-side application state.

The public demo currently includes -->

- the main KUZAI application interface
- a **GIT-RAG** demonstration workspace
- a dedicated browser-memory-only repository sandbox
- a **Custom LLM** profile interface
- a Custom LLM profile editor demonstration
- the same KUZAI visual system used by the local application.

Demo-specific code lives under -->

```text
public/demo/
├── index.html
├── assets/
│   ├── css/
│   ├── img/
│   └── js/
└── modules/
    ├── git-rag/
    └── custom-llm/
```

The public demo must remain frontend-only. Backend inference, file upload, local search, TTS, private Git repositories and internal APIs are not exposed through the demo.

See [DEMO.md](DEMO.md) for the demo architecture, safety model and development rules.


</details>

<details>
<summary><strong><code>KUZAI AI FEATURES</code></strong></summary>

---

#### **`KUZAI AI FEATURES`**

- **LOCAL AI CHAT WITH LOCAL LLM INFERENCE**
- **EXTENSA / QWEN4 MODEL SERVER INTEGRATION**
- **LOCAL WEB SEARCH THROUGH SEARXNG**
- **WEB RESULT INJECTION INTO AI CONTEXT**
- **FILE UPLOAD AND FILE CONTENT ANALYSIS**
- **LOCAL TEXT-TO-SPEECH VOICE SYNTHESIS**
- **MANUAL AND AUTOMATIC VOICE PLAYBACK**
- **CUSTOM SYSTEM PROMPTS AND CUSTOM LLM PROFILES**
- **GIT-RAG REPOSITORY CONTEXT AND REPOSITORY MANAGEMENT**
- **LOCAL SERVICE STATUS AND HEALTH CHECKS**
- **MODULAR INTEGRATION OF LOCAL AI SERVICES**
- **PRIVATE LOCAL PROCESSING OF USER DATA AND FILES**
- **PUBLIC FRONTEND-ONLY APPLICATION DEMO**


---

#### **`THE PRIVATE APPLICATION AND THE PUBLIC DEMONSTRATION ARE SEPARATE DEPLOYMENT SURFACES.`**


</details>

<details>
<summary><strong><code>THIS REPOSITORY</code></strong></summary>

---

#### **`THIS REPOSITORY`**


---

#### **`THIS REPOSITORY CONTAINS THE SOURCE CODE OF THE KUZAI.ORG WEBSITE AND PUBLIC KUZAI APPLICATION DEMO`**

The repository is used to -->

- present the KUZAI project
- provide the KUZAI.ORG public website
- expose the frontend-only public application demo
- document the public demo architecture and deployment
- provide project and contact information.

The private/local KUZAI AI application is maintained separately in -->

**https://github.com/Kusanagi8200/KUZAI-CHAT**



</details>

<details>
<summary><strong><code>KUZCOIN / TEST TOKEN PROJECT</code></strong></summary>

---

#### **`KUZCOIN / TEST TOKEN PROJECT`**

The KUZCOIN page documents an open-source ERC-20 test-token laboratory on **Base Sepolia**. The primary navigation includes a dedicated **KUZCOIN / KUZAI COIN** entry immediately after **KUZAI / APP DEMO**, with the same destination available in the overlay menu.

The documented project specification includes -->

- token --> KUZAI Coin (`KUZ`), 18 decimals, planned fixed supply of 10,000,000 KUZ
- network --> Base Sepolia testnet, chain ID 84532; fees paid in test ETH
- development workstation --> FHC2, Foundry, Solidity and OpenZeppelin
- source-of-truth --> [KUZCOIN](https://github.com/Kusanagi8200/KUZCOIN) and its [roadmap](https://github.com/Kusanagi8200/KUZCOIN/blob/main/docs/ROADMAP.md)
- status as documented on 2026-12-02 --> initial source and documentation published; local build/tests not verified; no contract deployment or tokens distributed
- later milestones --> wallets, simulation, deployment, on-chain verification, two-wallet tests, free manual distribution, and optional reviewed web integration.

This site page is **informational only**. No wallet secrets, transaction signing, token claim forms or distribution backend are exposed. Its public status must be updated only against newly verified KUZCOIN evidence.


</details>

<details>
<summary><strong><code>MINI-KUZAI CURRENT PUBLIC STATE</code></strong></summary>

---

#### **`MINI-KUZAI CURRENT PUBLIC STATE`**

The repository Mini-Kuzai page reflects V86 controlled scientific FINAL and historical cross-channel closure (2026-12-20). Last verified production deployment: [V86 START page GOGIT](reports/assistant-results/history/MAJ-KUZAI-ORG-V86-DEPLOY-001.json). The updated FINAL page requires separate synchronized deployment and HTTP validation.

Current state -->

- scientific phase --> Phase 03
- latest verified scientific step --> **V86 CONTROLLED SCIENTIFIC FINAL PASS**
- training lineage --> **V62 run resumed and closed under V81**
- final optimizer steps --> **136**
- final exposure tokens --> **1,181,302**
- best validation loss --> **4.030447**
- V83 inherited-coordinate prediction/sign changes --> **38 / 38**
- V83 refitted-coordinate prediction/sign changes --> **34 / 34**
- V83 PC1 absolute alignment old/refit --> **96.45%**
- V83 residual-profile absolute alignment old/refit --> **86.58%**
- V84 matched OLD/REFIT changes --> **38 / 34**
- V84 common / OLD-only / REFIT-only / neither --> **6 / 32 / 28 / 9,104** across 9,170 lexical positions
- V84 Jaccard overlap --> **9.09%**
- V84 repeatability and checkpoint SHA-256 integrity --> **PASS**
- new training --> **not authorized**
- BLIND access --> **closed**
- V83 GitHub FINAL --> Discussion #15
- V83 YouTube FINAL Short --> **PUBLIC / iNYNmxaNKbQ**
- V83 LinkedIn native video --> **PUBLISHED / urn:li:ugcPost:7527431180539867136**
- V83 cross-channel media receipt --> committed
- V83 automatic closure GOGIT --> **PASS**
- V84 GitHub FINAL --> [Discussion #22](https://github.com/Kusanagi8200/Mini-Kuzai/discussions/22#discussioncomment-20366053)
- V84 YouTube FINAL Short --> [PUBLIC / 6480xCb1-9E](https://www.youtube.com/shorts/6480xCb1-9E)
- V84 LinkedIn native video --> **PUBLISHED / urn:li:ugcPost:7537892533402550273**
- V84 [cross-channel media receipt](https://github.com/Kusanagi8200/Mini-Kuzai_YOUTUBE/blob/main/automation/publication-receipts/V84-final.json) --> committed
- V84 [automatic closure GOGIT](https://github.com/Kusanagi8200/Mini-Kuzai_YOUTUBE/blob/main/reports/assistant-results/history/V84-FINAL-DEV-FLOW-AUTO-VERIFY-001.json) --> **PASS**
- canonical narration window --> **5 s to 55 s**
- publication sinks validated --> GitHub + LinkedIn native video + YouTube public
- V83+ FINAL publication --> bounded reconciliation + automatic closure GOGIT
- V85 technical FINAL: [GitHub Discussion #38](https://github.com/Kusanagi8200/Mini-Kuzai/discussions/38#discussioncomment-20547138), [YouTube](https://www.youtube.com/shorts/nU2TWAGcWio), [LinkedIn](https://www.linkedin.com/feed/update/urn:li:ugcPost:7540077197269590016/); [automatic closure GOGIT](https://github.com/Kusanagi8200/Mini-Kuzai_YOUTUBE/blob/main/reports/assistant-results/history/V85-FINAL-DEV-FLOW-AUTO-VERIFY-001.json) PASS (2026-12-19).
- V85 full real-corpus execution deferred; no new model training
- historical publication --> **V86 START published**: [GitHub Discussion #45](https://github.com/Kusanagi8200/Mini-Kuzai/discussions/45), [START receipt](https://github.com/Kusanagi8200/Mini-Kuzai/blob/main/automation/dev-flow/receipts/V86-start.json), [LinkedIn delivery GOGIT PASS](https://github.com/Kusanagi8200/KUZ-DIN/blob/main/reports/assistant-results/history/KUZ-DIN-V86-START-DELIVERY-001.json) (one published event)
- V86 [controlled-corpus protocol](https://github.com/Kusanagi8200/Mini-Kuzai/blob/main/docs/V86-CONTROLLED-BOUNDARY-PROTOCOL-001.md): 107 TRAIN / 36 VALIDATION records; 24,539 / 9,242 exposure token IDs reproduced under the V86 controlled authorization
- V86 controlled scientific validation CLOSED / PASS (2026-12-20): two independent GitHub-hosted CPU replicas, 107 TRAIN / 36 VALIDATION records, 24,539 / 9,242 exposure token IDs, zero array mismatches, 38 Git blob matches and 20 frozen SHA-256 matches. Peak memory was not observed and the operator accepted that reservation without rerun. No full-corpus or semantic competence claim, checkpoint access, BLIND access or training. V87 has not started.
- [Scientific FINAL GOGIT](https://github.com/Kusanagi8200/Mini-Kuzai/blob/main/reports/assistant-results/history/PHASE03-SMOLTALK-V86-CONTROLLED-SCIENTIFIC-FINAL-001.json), [GitHub FINAL](https://github.com/Kusanagi8200/Mini-Kuzai/discussions/45#discussioncomment-20569226), [YouTube FINAL](https://www.youtube.com/shorts/fYm3IFbIbdA), [cross-channel receipt](https://github.com/Kusanagi8200/Mini-Kuzai_YOUTUBE/blob/main/automation/publication-receipts/V86-final.json), [automatic closure GOGIT](https://github.com/Kusanagi8200/Mini-Kuzai_YOUTUBE/blob/main/reports/assistant-results/history/V86-FINAL-DEV-FLOW-AUTO-VERIFY-001.json).
- The historical V86 FINAL receipt and automatic media closure are verified. The later [STEP 12-03E integration audit](https://github.com/Kusanagi8200/KUZAI-AGENTS/blob/main/reports/assistant-results/history/KUZAI-AGENTS-12-03E-INTEGRATION-001.json) passed technical integration, START/FINAL runtime gates and YouTube live checks; LinkedIn evidence is journal-only, live header verification and full automatic closure remain unqualified. No republication or new START is authorized.
- scientific CPU computations --> GitHub-hosted Actions; no FHC2 CPU fallback without explicit approval

The website presents verified project state. V84 is a read-only matched-position numerical control on the frozen final V81 checkpoint. Low overlap indicates coordinate-dependent sensitivity, not reasoning or semantic competence. No further optimizer step or BLIND access is authorized.

Companion repositories -->

- Mini-Kuzai --> https://github.com/Kusanagi8200/Mini-Kuzai
- Mini-Kuzai YouTube --> https://github.com/Kusanagi8200/Mini-Kuzai_YOUTUBE
- KUZ-DIN --> https://github.com/Kusanagi8200/KUZ-DIN


</details>

<details>
<summary><strong><code>MINI-KUZAI YOUTUBE OAUTH SUPPORT</code></strong></summary>

---

#### **`MINI-KUZAI YOUTUBE OAUTH SUPPORT`**

KUZAI.ORG provides the public application information required by the Mini-Kuzai YouTube OAuth configuration.

Current public support surface -->

- application home page --> `https://kuzai.org/`
- privacy policy --> `https://kuzai.org/index.php?page=oauth-privacy`
- authorized domain --> `kuzai.org`
- Google Auth Platform state --> `External / In production`
- OAuth client runtime --> maintained separately on `fhc2`
- OAuth credentials and authorization data --> never stored in this repository

The privacy page documents the operator-controlled use of Google OAuth 2.0 and YouTube Data API v3 for channel verification and controlled video publication.


</details>

<details>
<summary><strong><code>GOGIT AND EXECUTION TARGETS</code></strong></summary>

---

#### **`GOGIT AND EXECUTION TARGETS`**

This repository includes the same sanitized GOGIT result-publication mechanism used by the Mini-Kuzai tooling.

Canonical production target -->

- machine --> `VPS KUZAI.ORG / ov-19d492`
- repository --> `/var/www/kuzai.org`
- branch --> `main`

Project command documentation must always identify the target machine before the command block. Multi-host procedures must separate commands by machine. Sensitive values are never allowed in public GOGIT reports.

The ChatGPT operator command `MAJ-THEKUZNETWORK` audits all nine canonical network repositories. See [MAJ-THEKUZNETWORK.md](MAJ-THEKUZNETWORK.md).


</details>

<details>
<summary><strong><code>DEPLOYMENT</code></strong></summary>

---

#### **`DEPLOYMENT`**

Production deployment documentation is available in [DEPLOY.md](DEPLOY.md).

The production server treats GitHub as the source of truth. Normal deployment is performed by synchronizing the server with the validated `main` branch using a fast-forward-only pull.

</details>

<details>
<summary><strong><code>RELATED LOCAL AI PROJECTS</code></strong></summary>

---

#### **`RELATED LOCAL AI PROJECTS`**

[KUZAI-AGENTS](https://github.com/Kusanagi8200/KUZAI-AGENTS) - local orchestration; [KUZAI-MONITOR](https://github.com/Kusanagi8200/KUZAI-MONITOR) - telemetry; [KUZAI-TRAIN](https://github.com/Kusanagi8200/KUZAI-TRAIN) - independent training feasibility research (STEP 02A PASS). These are repository references, not claims of new deployed site modules.


</details>

---

##### **`THE KUZ NETWORK - KUSANAGI8200 - @2026`**
