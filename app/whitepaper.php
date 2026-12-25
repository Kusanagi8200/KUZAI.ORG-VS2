<?php

declare(strict_types=1);

return [
    'intro' => "KUZAI AI is a self-hosted local artificial intelligence control layer designed to keep models, prompts, files, repositories, voice generation, search workflows, and runtime services under the direct control of the operator.",

    'statement' => "LOCAL AI IS NOT JUST ABOUT RUNNING A MODEL. IT IS ABOUT OWNING THE FULL STACK.",

    'meta' => [
        [
            'label' => 'PROJECT',
            'value' => 'KUZAI AI',
        ],
        [
            'label' => 'ECOSYSTEM',
            'value' => 'KUZ NETWORK',
        ],
        [
            'label' => 'STATUS',
            'value' => '1.0.0-beta.1',
        ],
        [
            'label' => 'DEPLOYMENT',
            'value' => 'LOCAL / SELF-HOSTED / MODULAR',
        ],
        [
            'label' => 'INFERENCE',
            'value' => 'LOCAL EXTENSA / QWEN4 RUNTIME',
        ],
        [
            'label' => 'WEB SEARCH',
            'value' => 'LOCAL SEARXNG SERVICE',
        ],
        [
            'label' => 'VOICE',
            'value' => 'PIPER TTS / ESPEAK FALLBACK',
        ],
        [
            'label' => 'DIRECTION',
            'value' => 'OPEN SOURCE / PRIVATE RUNTIME',
        ],
    ],

    'sections' => [
        [
            'id' => 'executive-summary',
            'title' => '1. EXECUTIVE SUMMARY',
            'paragraphs' => [
                "KUZAI AI is a local AI application and control layer that connects a browser interface to locally operated language models and supporting services.",
                "The project does not define local AI as a model running behind a basic chat interface. It treats local AI as a complete technical chain including inference, prompt control, file processing, web-assisted research, voice synthesis, repository retrieval, storage, runtime supervision, and user controls.",
                "The system is designed around open, auditable, reproducible, and replaceable components. Its current architecture combines Linux, Apache2, PHP, JavaScript, Extensa, SearXNG, Piper TTS, eSpeak NG, local storage, Git, and systemd-managed services.",
                "KUZAI AI is intended for developers, technical operators, researchers, small organizations, private infrastructures, and users who require greater control over their AI environment.",
            ],
        ],

        [
            'id' => 'project-position',
            'title' => '2. PROJECT POSITION',
            'paragraphs' => [
                "Most commercial AI services centralize the model, application logic, pricing, data flow, feature set, and infrastructure inside an external platform.",
                "Running inference locally removes part of that dependency, but inference alone does not create a complete usable AI system. A practical local platform also requires an interface, file ingestion, search, speech, retrieval, prompt management, storage, service monitoring, and operational controls.",
                "KUZAI AI provides this application layer while preserving the ability to replace individual components as the local AI ecosystem evolves.",
            ],
            'quote' => "The operator must remain in control of the model, the prompt, the files, the runtime, the services, and the evolution of the system.",
        ],

        [
            'id' => 'objectives',
            'title' => '3. CORE OBJECTIVES',
            'items' => [
                "Run language-model inference on infrastructure controlled by the operator.",
                "Keep prompts, uploaded files, repository content, profiles, and generated data inside the local environment whenever possible.",
                "Use modular components that can be replaced without rebuilding the complete application.",
                "Expose system behavior through conventional source code, APIs, configuration files, services, and logs.",
                "Avoid mandatory dependence on a single cloud provider, model vendor, API, or subscription.",
                "Allow the platform to evolve progressively through optional modules.",
                "Support reproducible deployments and transparent infrastructure management.",
            ],
        ],

        [
            'id' => 'architecture',
            'title' => '4. SYSTEM ARCHITECTURE',
            'paragraphs' => [
                "KUZAI AI uses a browser-based frontend, a PHP application layer, and a local OpenAI-compatible inference endpoint provided by Extensa.",
                "Optional services extend the local model with web results, uploaded documents, repository context, local speech generation, vector embeddings, repository editing, and controlled Git operations.",
                "The validated Git-RAG architecture separates the PHP integration layer from a dedicated local Python service bound to loopback. Repository data, vector indexes, backups, and Git credentials remain inside the operator-controlled infrastructure.",
            ],
            'code' => <<<'ARCHITECTURE'
+--------------------------------------------------------------------------------------------------+
| USER / BROWSER                                                                                   |
+--------------------------------------------------------------------------------------------------+
                                                |
                                                v
+--------------------------------------------------------------------------------------------------+
| KUZAI WEB INTERFACE - HTML / CSS / JAVASCRIPT                                                    |
+--------------------------------------------------------------------------------------------------+
                                                |
                                                v
+--------------------------------------------------------------------------------------------------+
| APACHE2 / PHP API LAYER                                                                          |
+--------------------------------------------------------------------------------------------------+
        |                        |                        |                        |
        v                        v                        v                        v
+----------------------+ +----------------------+ +----------------------+ +----------------------+
| EXTENSA INFERENCE  | | FILE PROCESSING      | | SEARXNG WEB SEARCH   | | PIPER / ESPEAK       |
| 127.0.0.1:8087       | | LOCAL STORAGE        | | SOURCE CONTEXT       | | LOCAL AUDIO OUTPUT    |
+----------------------+ +----------------------+ +----------------------+ +----------------------+
                                                |
                                                v
+--------------------------------------------------------------------------------------------------+
| GIT-RAG PHP API                                                                                  |
+--------------------------------------------------------------------------------------------------+
                                                |
                                                v
+--------------------------------------------------------------------------------------------------+
| LOCAL PYTHON SERVICE - 127.0.0.1:8890                                                            |
+--------------------------------------------------------------------------------------------------+
                     |                                                    |
                     v                                                    v
+----------------------------------------------+     +----------------------------------------------+
| LOCAL EMBEDDINGS - REVIEW PENDING          |     | LOCAL GIT REPOSITORIES                       |
| LOCAL VECTOR INDEX                           |     | READ / EDIT / BACKUP                         |
| RELEVANT SOURCE CHUNKS                       |     | STATUS / DIFF / COMMIT                       |
|                                              |     | PUSH / PULL --FF-ONLY / REINDEX              |
+----------------------------------------------+     +----------------------------------------------+
                     |
                     v
+--------------------------------------------------------------------------------------------------+
| CHAT CONTEXT INJECTION -> LOCAL EXTENSA INFERENCE -> TEXT RESPONSE -> BROWSER / LOCAL TTS      |
+--------------------------------------------------------------------------------------------------+
ARCHITECTURE,
        ],
        [
            'id' => 'capabilities',
            'title' => '5. CORE CAPABILITIES',
            'features' => [
                [
                    'title' => 'LOCAL AI CHAT',
                    'text' => "Browser-based conversation with locally generated responses, conversation context, generation interruption, session clearing, dynamic response rendering, and direct access to a local Extensa runtime.",
                ],
                [
                    'title' => 'LOCAL MODEL RUNTIME',
                    'text' => "OpenAI-compatible local inference through Extensa v0.8.2 with Qwen4-35B-A3B, NVFP4 quantization, DFlash2 speculative decoding and INT8 KV cache. The operational context is 16,384 tokens; 131,072 tokens were qualified experimentally.",
                ],
                [
                    'title' => 'FILE UPLOAD AND ANALYSIS',
                    'text' => "Server-side upload, validation, textual extraction, local storage, and prompt-context injection for source code, logs, JSON, CSV, configuration files, scripts, markup, and technical documents.",
                ],
                [
                    'title' => 'LOCAL WEB SEARCH',
                    'text' => "Locally hosted SearXNG search with result filtering, source URL extraction, contextual prompt injection, and an explicit WEB OFF or WEB ON operating mode.",
                ],
                [
                    'title' => 'SOURCE-AWARE ANSWERS',
                    'text' => "Selected web results are transformed into structured model context so that locally generated answers can retain and display the original source URLs.",
                ],
                [
                    'title' => 'LOCAL VOICE SYNTHESIS',
                    'text' => "Piper neural text-to-speech with browser playback, manual SPEAK controls, VOICE OFF or VOICE ON automatic playback, local WAV generation, and eSpeak NG fallback.",
                ],
                [
                    'title' => 'SPEECH TEXT CLEANING',
                    'text' => "Displayed technical answers remain complete while URLs, source lists, code blocks, commands, paths, and other technical noise are removed from the spoken version.",
                ],
                [
                    'title' => 'CUSTOM LLM PROFILES',
                    'text' => "Dedicated profile manager and profile editor with creation, runtime activation, direct editing, protected deletion, session locking, editable JSON configuration, JSON validation, server-side storage, SAVE / SAVE AND RUN workflows, and direct session-level application of specialized assistant behavior.",
                ],
                [
                    'title' => 'CUSTOM SYSTEM PROMPT',
                    'text' => "Direct control over assistant identity, language, formatting, technical depth, task boundaries, priorities, response style, and domain-specific behavior.",
                ],
                [
                    'title' => 'GIT-RAG',
                    'text' => "Optional local repository retrieval and controlled Git workspace operations including repository selection, file reading, editing with backup, status, diff, commit, push, fast-forward-only pull, reindexing, and chat-context injection.",
                ],
                [
                    'title' => 'RUNTIME STATUS',
                    'text' => "Application, model, endpoint, service, repository, and health information exposed through local APIs, systemd supervision, logs, and standard Linux diagnostic tools.",
                ],
                [
                    'title' => 'LOCAL STORAGE',
                    'text' => "Uploaded files, profiles, generated voice files, repository metadata, indexes, backups, and application state remain on operator-controlled storage.",
                ],
            ],
        ],
        [
            'id' => 'local-chat',
            'title' => '6. LOCAL CHAT AND MODEL CONTROL',
            'paragraphs' => [
                "The chat API assembles the system prompt, conversation history, user input, uploaded file context, web results, active profile data, and optional repository context before sending the request to the local model.",
                "The use of an OpenAI-compatible API reduces coupling between the interface and the model runtime. The operator can replace the active model without redesigning the browser application, provided the selected runtime remains compatible.",
                "Model selection can therefore be based on available VRAM, system RAM, CPU performance, target language, coding ability, reasoning quality, context length, quantization level, and licensing.",
            ],
            'items' => [
                "SEND starts a local generation request.",
                "STOP interrupts the active browser request.",
                "CLEAR resets the visible conversation state.",
                "Conversation context can be limited to control prompt size.",
                "Runtime parameters can be adjusted independently of the interface.",
                "The model endpoint can remain bound to loopback or a private network.",
            ],
        ],

        [
            'id' => 'file-analysis',
            'title' => '7. FILE UPLOAD AND ANALYSIS',
            'paragraphs' => [
                "The upload module validates each file, checks its size and extension, extracts supported textual content, normalizes the result, applies configured length limits, and stores local metadata.",
                "The uploaded content is then referenced by the chat request and injected as user-provided context.",
                "This enables technical analysis without transferring the source document to a remote inference provider.",
            ],
            'items' => [
                "Source-code review and debugging.",
                "Linux and application log analysis.",
                "Configuration and service-file inspection.",
                "JSON, YAML, XML, CSV, and structured-text examination.",
                "Shell-script and automation review.",
                "Technical-document summarization.",
                "Incident and troubleshooting context injection.",
            ],
        ],

        [
            'id' => 'web-search',
            'title' => '8. WEB SEARCH AND SOURCE CONTEXT',
            'paragraphs' => [
                "A local language model cannot independently retrieve current information. KUZAI AI uses a locally hosted SearXNG instance to provide controlled web-assisted research.",
                "The search API receives the query, requests results from SearXNG, extracts titles, URLs, summaries, and engine information, then makes the selected results available as optional model context.",
                "WEB OFF keeps the request inside local model knowledge, uploaded files, active profiles, conversation history, and any other locally selected context.",
                "WEB ON automatically performs web search before final generation, displays the selected sources, and injects their context into the request sent to Extensa.",
                "Search traffic may reach external search engines, but final answer generation remains local.",
            ],
            'items' => [
                "Explicit WEB OFF and WEB ON mode.",
                "Automatic search before generation when WEB ON is active.",
                "Locally hosted SearXNG integration.",
                "Result title, URL, excerpt, and engine extraction.",
                "Controlled result limits.",
                "Source URL preservation.",
                "Prompt-context injection.",
                "Local fallback when automatic web search fails.",
                "Final inference through the local Extensa runtime.",
            ],
        ],
        [
            'id' => 'voice',
            'title' => '9. LOCAL VOICE SYNTHESIS',
            'paragraphs' => [
                "KUZAI AI includes a local speech pipeline that converts assistant responses into WAV audio without using a remote text-to-speech provider.",
                "Piper is the primary neural TTS engine. The validated reference voice is en_US-lessac-high. eSpeak NG remains available as a local fallback when Piper cannot generate a valid audio file.",
                "The browser can request speech manually through SPEAK controls or play assistant answers automatically when VOICE ON is enabled.",
                "Displayed answers remain complete, while the spoken version is cleaned to remove code blocks, URLs, source lists, commands, paths, and other technical content that should not be read aloud.",
            ],
            'items' => [
                "Manual SPEAK control for assistant responses.",
                "VOICE OFF and VOICE ON automatic playback modes.",
                "STOP AUDIO playback control.",
                "Local WAV generation and browser delivery.",
                "Piper en_US-lessac-high reference voice.",
                "eSpeak NG en-us+f4 fallback voice.",
                "Unique audio identifiers.",
                "Temporary audio-file cleanup.",
                "Speech-specific text normalization.",
                "Removal of URLs, source lists, commands, paths, code blocks, and technical noise.",
                "Local browser-state persistence for voice mode.",
            ],
        ],
        [
            'id' => 'profiles',
            'title' => '10. CUSTOM PROFILES AND SYSTEM PROMPTS',
            'paragraphs' => [
                "Custom profiles provide task-specific model behavior without modifying or retraining the model weights.",
                "KUZAI now separates profile management from profile editing through two dedicated interfaces.",
                "The PROFILE MANAGER handles profile creation, selection, execution, editing access, deletion, protected profiles, and current-session activation.",
                "The PROFILE EDITOR provides structured behavioral configuration together with direct JSON access for advanced profile modification.",
                "The JSON editor provides an advanced mode for operators who want to modify the complete profile document directly instead of using only the structured form.",
            ],
            'items' => [
                "Dedicated profiles.php profile management interface.",
                "Create new profiles.",
                "Run an existing profile for the current KUZAI session.",
                "Edit an existing profile through the dedicated editor.",
                "Delete user profiles.",
                "Protected default profile.",
                "Active-profile and session-lock protection.",
                "Direct navigation between profile management, editing, and the main chat.",
                "Dedicated personality.php profile editor.",
                "Blank creation mode for new profiles.",
                "Existing-profile loading through ?profile=<id>.",
                "Structured form covering identity, scope, personality, tone, technical behavior, general behavior, safety, web/files, and voice configuration.",
                "Automatic JSON generation from the structured form.",
                "Editable JSON representation of the complete profile.",
                "JSON syntax validation before save.",
                "Invalid JSON blocks the save operation and produces an explicit error.",
                "Direct SAVE THE MODIFIED JSON operation.",
                "SAVE PROFILE workflow.",
                "SAVE AND RUN PROFILE workflow.",
                "CLEAR EDITION without deleting the stored profile.",
                "Server-side profile storage.",
                "Session-level profile activation.",
                "Runtime system-prompt injection.",
            ],
        ],

        [
            'id' => 'git-rag',
            'title' => '11. GIT-RAG REPOSITORY ANALYSIS',
            'paragraphs' => [
                "Git-RAG is an optional local retrieval and repository workspace module designed to connect the assistant to source repositories cloned on controlled infrastructure.",
                "The service exposes repository selection, active branch information, readiness status, file inventory, file sizes, text or binary classification, file reading, controlled editing, and timestamped backups before modification.",
                "Repository content is indexed locally for retrieval and context injection. The historical llama.cpp embedding integration remains subject to separate compatibility qualification after the Extensa migration.",
                "Validated Git operations include status, diff, commit, push, fast-forward-only pull, and explicit reindexing. Write operations remain deliberate and separate from ordinary chat requests.",
                "Git-RAG runs as an independent local microservice. The main KUZAI AI application remains operational when the repository service is disabled or unavailable.",
            ],
            'items' => [
                "Whitelisted public and private local repositories.",
                "SSH-based repository access under operator-controlled credentials.",
                "Single active repository workspace.",
                "Active branch and repository readiness information.",
                "Code, Markdown, text, JSON, YAML, configuration, and log indexing.",
                "Local embedding integration under post-migration qualification.",
                "Repository context injection into chat requests.",
                "Independent local service on 127.0.0.1:8890.",
                "Dedicated standalone GIT-RAG repository management interface.",
                "Direct repository list on entry.",
                "Persistent active-repository selection using local browser state.",
                "Explicit BACK TO REPOS LIST and DESELECT REPO operations.",
                "Integrated repository file explorer with path, extension, size, and text/binary classification.",
                "Integrated file viewer and editor with EDIT, SAVE, and CANCEL controls.",
                "Explicit confirmation before repository file writes.",
                "Server-side timestamped backup before file modification.",
                "Backup path returned after successful file save.",
                "Repository dashboard showing file count, active branch, total indexed file size, index status, and Git status.",
                "Git status and diff inspection directly from the interface.",
                "Git operation results displayed directly in the repository interface.",
                "Explicit confirmation before PULL and PUSH operations.",
                "Operator-defined commit message before COMMIT.",
                "Fast-forward-only PULL operations.",
                "Manual repository reindexing.",
                "Reindex progress and results including chunk count, skipped chunks, and indexing duration.",
            ],
        ],

        [
            'id' => 'runtime',
            'title' => '12. RUNTIME STATUS AND SERVICE SUPERVISION',
            'paragraphs' => [
                "KUZAI AI exposes local status information for the application, configured model, active model, inference endpoint, web-search service, Git-RAG service, PHP runtime, voice pipeline, and supporting infrastructure.",
                "The runtime interface is primarily a supervision and diagnostic layer. It does not imply unrestricted remote administration of the host.",
                "systemd provides startup management, dependency handling, automatic restart, service status inspection, and journal-based diagnostics.",
            ],
            'items' => [
                "Extensa health, endpoint, active-model and native metrics checks.",
                "Inference service verification on 127.0.0.1:8087.",
                "SearXNG verification on 127.0.0.1:8888.",
                "Git-RAG verification on 127.0.0.1:8890.",
                "Piper and eSpeak NG TTS validation.",
                "PHP syntax checking.",
                "Apache configuration testing.",
                "HTTP endpoint and JSON response testing.",
                "systemd unit status inspection.",
                "journalctl service-log inspection.",
                "Application version and environment information.",
                "Repository readiness and indexing status.",
            ],
        ],
        [
            'id' => 'data-flow',
            'title' => '13. COMPLETE REQUEST DATA FLOW',
            'code' => <<<'DATAFLOW'
BASE SYSTEM PROMPT
        +
ACTIVE CUSTOM PROFILE
        +
CONVERSATION HISTORY
        +
USER PROMPT
        +
UPLOADED FILE CONTEXT
        +
WEB SEARCH CONTEXT
        +
GIT-RAG REPOSITORY CONTEXT
        |
        v
LOCAL EXTENSA INFERENCE
        |
        v
TEXT RESPONSE
        |
        +-------------------------+
        |                         |
        v                         v
BROWSER DISPLAY          LOCAL TTS GENERATION
DATAFLOW,
            'paragraphs' => [
                "Each optional context source is added only when it is selected, available, and relevant to the active request.",
                "This layered structure keeps the request path visible and allows each module to be tested independently.",
            ],
        ],

        [
            'id' => 'privacy',
            'title' => '14. PRIVACY AND SECURITY MODEL',
            'paragraphs' => [
                "Local inference reduces the need to transmit prompts, documents, source code, repository context, and private operational data to an external AI API.",
                "Local deployment does not automatically guarantee security. The operator remains responsible for operating-system hardening, authentication, network exposure, firewall rules, filesystem permissions, repository credentials, backups, logs, software updates, and model licensing.",
                "External traffic can still occur when web search is enabled, repositories are pulled or pushed, packages are installed, or models are downloaded.",
                "Git-RAG write operations require particular attention because an edit, commit, push, or synchronization operation can modify a working tree or remote repository.",
            ],
            'items' => [
                "Bind internal model, search, and Git-RAG endpoints to loopback or a trusted private network.",
                "Protect public access with authentication, TLS, and appropriate reverse-proxy rules.",
                "Use an explicit repository whitelist.",
                "Run repository operations under a dedicated service account where possible.",
                "Apply least-privilege filesystem and SSH permissions.",
                "Protect private keys, access tokens, and repository credentials.",
                "Require explicit operator actions for edit, commit, push, and pull operations.",
                "Create timestamped backups before modifying repository files.",
                "Use fast-forward-only pulls to avoid implicit merge operations.",
                "Review status and diff output before commit or push.",
                "Separate public presentation services from private AI runtime services.",
                "Review application logs, service journals, and repository activity.",
                "Apply controlled backup, retention, and restoration policies.",
                "Validate every optional external integration.",
            ],
        ],
        [
            'id' => 'deployment',
            'title' => '15. DEPLOYMENT STACK',
            'code' => <<<'STACK'
OPERATING SYSTEM     UBUNTU 24.04 LTS / LINUX
WEB SERVER           APACHE2
BACKEND              PHP 8.4
FRONTEND             HTML / CSS / JAVASCRIPT
LLM RUNTIME          EXTENSA V0.8.2 / OPENAI-COMPATIBLE API
REFERENCE MODEL      QWEN4-35B-A3B
MODEL FORMAT         NVFP4 / MIXTURE OF EXPERTS
 SPECULATIVE DECODE   DFLASH2
 KV CACHE             INT8
 PRODUCTION CONTEXT   16384 TOKENS
 EXPERIMENTAL CONTEXT 131072 TOKENS
 GPU                  RTX 5060 LAPTOP / 8 GB VRAM
 CPU                  INTEL CORE I9-13900H
 SYSTEM RAM           32 GB
 SUPERVISION          KUZAI-MONITOR
 ORCHESTRATION        KUZAI-AGENTS
INFERENCE ENDPOINT   127.0.0.1:8087
EMBEDDINGS           SEPARATE QUALIFICATION PENDING
WEB SEARCH           SEARXNG
SEARCH ENDPOINT      127.0.0.1:8888
GIT-RAG SERVICE      LOCAL PYTHON MICROSERVICE
GIT-RAG ENDPOINT     127.0.0.1:8890
VOICE ENGINE         PIPER TTS
REFERENCE VOICE      EN_US-LESSAC-HIGH
VOICE FALLBACK       ESPEAK NG
SERVICE CONTROL      SYSTEMD
LOCAL STORAGE        FILESYSTEM
REPOSITORY LAYER     GIT + LOCAL INDEXES + BACKUPS
STACK,
            'paragraphs' => [
                "The application can run on a workstation, development computer, dedicated GPU host, private LAN server, or small organizational infrastructure.",
                "The reference deployment uses Ubuntu, Apache, PHP, Extensa, SearXNG, Piper, Git, and an independent local Git-RAG service.",
                "Performance depends on the selected model, context size, quantization, CPU, RAM, GPU, VRAM, storage, embedding workload, and runtime parameters.",
                "The listed model and endpoints describe the validated reference installation. Components remain replaceable.",
            ],
        ],
        [
            'id' => 'use-cases',
            'title' => '16. USE CASES',
            'items' => [
                "Private technical assistance.",
                "Linux, server, and network troubleshooting.",
                "Source-code review and debugging.",
                "Local analysis of internal documents.",
                "Repository exploration and software architecture review.",
                "Web-assisted research with source context.",
                "Task-specific assistants using custom profiles.",
                "Voice access to locally generated answers.",
                "Local AI infrastructure experimentation.",
                "Evaluation of open-weight language models.",
                "Controlled development of retrieval and agentic workflows.",
            ],
        ],

        [
            'id' => 'limitations',
            'title' => '17. CURRENT LIMITATIONS',
            'paragraphs' => [
                "KUZAI AI is an evolving beta project. Owning the stack also means owning its validation, operation, security, maintenance, permissions, backups, and technical debt.",
            ],
            'items' => [
                "Inference performance remains constrained by local hardware.",
                "Response quality depends on the selected model, context size, prompt structure, and quantization.",
                "The current upload pipeline is primarily designed for text-compatible formats.",
                "Web sources do not eliminate hallucinations, outdated information, or interpretation errors.",
                "Git-RAG quality depends on index freshness, embeddings, chunking, retrieval strategy, and source selection.",
                "The current Git-RAG workflow is centered on one active repository context.",
                "Multi-branch comparison and combined multi-repository retrieval remain limited.",
                "Repository write operations require appropriate permissions, review, backups, and operator discipline.",
                "The base installation does not provide universal multi-user isolation.",
                "Authentication and hardening depend on the deployment environment.",
                "The platform requires active Linux system administration and maintenance.",
                "Feature parity with large commercial AI platforms is not guaranteed.",
                "Direct profile JSON editing currently validates JSON syntax and basic document structure but does not yet enforce a complete versioned schema for every nested profile property.",
            ],
        ],
        [
            'id' => 'mini-kuzai-model-development',
            'title' => '18. MINI-KUZAI - DEVELOPING THE MODEL LAYER',
            'paragraphs' => [
                "The long-term goal of KUZAI AI is to understand and control the complete local AI stack, from the Linux host and application services to the language model itself. Operating open-weight models locally is an essential step, but those model weights and their original training process remain external to the KUZAI project.",
                "Mini-Kuzai is a separate experimental project that addresses this remaining layer. Its purpose is to design, implement, inspect, and eventually train a small language model from scratch, rather than simply configure or fine-tune an existing pretrained model.",
                "The first experimental phase established a deliberately minimal Transformer laboratory and documented its internal mechanisms through controlled experiments. The subsequent corpus and evaluation work focuses on conversational identity, curiosity, critical thinking, creativity, uncertainty, reasoned disagreement, opinion revision, and continuity across turns.",
                "The current controlled corpus consists of 107 training examples, 36 separate validation examples, and 36 independent test examples: 179 conversations across 65 semantic situations. These are preparation and evaluation artifacts, not evidence of a completed new training run or a production-ready model.",
                "Mini-Kuzai is not currently the language model powering the KUZAI AI application. Its future integration is a research and development objective, contingent on model training, independent evaluation, runtime compatibility, acceptable inference performance, and operational validation.",
                "If these milestones are reached, Mini-Kuzai could become an optional locally developed model within the existing modular inference architecture, alongside replaceable open-weight models. This would extend operator control beyond infrastructure, interface, retrieval, search, and speech into model architecture, tokenizer design, training data, training procedures, and behavioral evaluation.",
            ],
            'items' => [
                "Build and inspect language-model components from first principles.",
                "Develop controlled training, validation, and independent test material.",
                "Prioritize cognitive and conversational behavior rather than claiming broad technical expertise.",
                "Validate generalization and uncertainty before authorizing training or deployment claims.",
                "Evaluate integration with the local inference layer without coupling the application to a single model.",
                "Preserve local operation, reproducibility, auditability, and operator control across the full AI stack.",
            ],
            'quote' => "THE LONG-TERM OBJECTIVE IS NOT ONLY TO RUN AI LOCALLY, BUT TO UNDERSTAND, BUILD, EVALUATE, AND OPERATE THE MODEL AS PART OF THE FULL STACK.",
        ],
        [
            'id' => 'roadmap',
            'title' => '19. DEVELOPMENT ROADMAP',
            'items' => [
                "Mini-Kuzai: complete independent corpus validation and decide when model training can be authorized.",
                "Mini-Kuzai: evaluate trained-model behavior and eventual integration into the local inference stack.",
                "Incremental repository indexing.",
                "Automatic detection of modified, added, and deleted repository files.",
                "Improved source attribution and retrieved-chunk traceability.",
                "Combined context from multiple repositories.",
                "Multi-branch repository navigation and comparison.",
                "Read-only and write-enabled repository permission profiles.",
                "Approval gates before edit, commit, push, or synchronization operations.",
                "Improved embedding, chunking, ranking, and retrieval evaluation.",
                "PDF and office-document extraction.",
                "Persistent server-side conversation history.",
                "Local long-term memory modules.",
                "Profile import and export.",
                "Versioned Custom LLM profile schema.",
                "Full JSON Schema validation for profile documents.",
                "Profile schema migration between application versions.",
                "Authentication and role-based access control.",
                "Model selection through the browser interface.",
                "GPU, VRAM, memory, context, and runtime monitoring.",
                "Conversation export in Markdown and JSON.",
                "Support for additional local inference runtimes.",
                "Sandboxed tool execution with explicit permissions.",
                "Controlled agentic workflows.",
                "Multi-node local AI orchestration.",
            ],
        ],
        [
            'id' => 'conclusion',
            'title' => '20. CONCLUSION',
            'paragraphs' => [
                "KUZAI AI transforms local model inference into a complete and independently operated local AI environment.",
                "It combines local chat, local NVFP4 inference models, file upload and analysis, controlled web search, source-aware answers, local voice synthesis, custom profiles, system-prompt control, Git-RAG retrieval, controlled repository operations, runtime supervision, and local storage.",
                "Its modular architecture keeps the model runtime, search engine, voice engine, repository service, web interface, and storage layers understandable and replaceable.",
                "The objective is not to freeze every component. The objective is to ensure that each component can remain auditable, maintainable, replaceable, and controlled by the operator.",
                "Mini-Kuzai extends that principle toward the model-development layer itself, with integration treated as a future milestone rather than a current capability.",
            ],
            'quote' => "KUZAI AI is not only a local chatbot. It is a foundation for independently operated AI infrastructure.",
        ],
    ],
];
