<?php

declare(strict_types=1);

return [
    'intro' => 'MINI-KUZAI IS AN OPEN-SOURCE LANGUAGE MODEL RESEARCH LABORATORY BUILT FROM SCRATCH, SUPPORTED BY HYBRID COMPUTE, LOCAL AI AGENTS, CONTROLLED TRAINING INFRASTRUCTURE, LIVE TELEMETRY AND REPRODUCIBLE SCIENCE.',

    'meta' => [
        [
            'label' => 'PROJECT TYPE',
            'value' => 'LANGUAGE MODEL LABORATORY',
        ],
        [
            'label' => 'CURRENT PHASE',
            'value' => 'PHASE 03 / V86 CONTROLLED FINAL PASS',
        ],
        [
            'label' => 'CONTROLLED CORPUS',
            'value' => '179 RECORDS / 65 SEMANTIC GROUPS',
        ],
        [
            'label' => 'TRAINING',
            'value' => 'V62-V81 LINEAGE FROZEN / NO NEW TRAINING',
        ],
    ],

    'sections' => [
        [
            'id' => 'mini-kuzai-goal',
            'title' => '1. PROJECT GOAL',
            'paragraphs' => [
                'Mini-Kuzai starts from a deliberately small language model built from scratch instead of adapting an existing pretrained model.',
                'The objective is practical and educational: implement the mechanisms directly, inspect their outputs, understand their effects, and progressively build toward a more capable conversational model. The project is experimental, open source and noncommercial.',
            ],
            'quote' => 'BUILD A LANGUAGE MODEL FROM SCRATCH, TRAIN IT LOCALLY AND INSPECT WHAT HAPPENS INSIDE A TRANSFORMER.',
        ],
        [
            'id' => 'mini-kuzai-infrastructure',
            'title' => '2. HYBRID AI INFRASTRUCTURE',
            'paragraphs' => [
                'Local GPU execution, GitHub-hosted CPU research and public VPS services are separated. The local assistant is distinct from the Mini-Kuzai research model.',
            ],
            'features' => [
                ['title' => 'PRIMARY NODE', 'text' => 'Ubuntu Linux, Intel Core i9-13900H, 32 GB RAM, NVIDIA RTX 5060 Laptop GPU with 8 GB VRAM.'],
                ['title' => 'SECONDARY NODE', 'text' => 'Linux Mint and RTX 3050 for local access and interface testing.'],
                ['title' => 'LOCAL INFERENCE', 'text' => 'Extensa v0.8.2 with Qwen4-35B-A3B NVFP4, DFlash2 and INT8 KV cache, operational since 2026-12-25. This shared inference backend is separate from the Mini-Kuzai from-scratch research model.'],
                ['title' => 'HOSTED CPU', 'text' => 'GitHub Actions for reviewed preparation, tests and independent replicas.'],
                ['title' => 'PUBLIC VPS', 'text' => 'Debian, Apache and PHP for public presentation and guarded publication services.'],
            ],
        ],
        [
            'id' => 'mini-kuzai-phase-01',
            'title' => '3. PHASE 01 / TRANSFORMER LAB',
            'paragraphs' => [
                'Phase 01 established the first complete Mini-Kuzai language-model laboratory. The frozen model is intentionally tiny so matrices, gradients, attention heads, residual updates and token probabilities can be inspected directly.',
                'The repository preserves the complete learning sequence from tokenization and embeddings through attention, training, ablations and interpretability.',
            ],
            'features' => [
                [
                    'title' => 'ARCHITECTURE',
                    'text' => '2 Transformer blocks / 2 attention heads / embedding dimension 8 / MLP hidden dimension 32.',
                ],
                [
                    'title' => 'MODEL SIZE',
                    'text' => '26-token vocabulary and 2,368 trainable parameters in the frozen Phase 01 model.',
                ],
                [
                    'title' => 'TRAINING',
                    'text' => 'Batch size 4 / AdamW / deterministic experiments.',
                ],
                [
                    'title' => 'INTERPRETABILITY',
                    'text' => 'Attention, ablations, residual stream, logits, LayerNorm and vocabulary bias were inspected directly.',
                ],
            ],
        ],
        [
            'id' => 'mini-kuzai-phase-03',
            'title' => '4. PHASE 03 / CONVERSATIONAL MODEL',
            'paragraphs' => [
                'Phase 03 moves beyond the pedagogical baseline toward a new conversational model trained from scratch. Bounded V60, V61 and V62 training runs were executed, then V62 was frozen at its mandatory cycle-2 review.',
                'V63-V80 were read-only diagnostics over that checkpoint. V81 then resumed the same frozen V62 run lineage under an explicit bounded authorization and closed the remaining initial-window budget without changing tokenizer, architecture, corpus or objective.',
            ],
            'features' => [
                [
                    'title' => 'IDENTITY',
                    'text' => 'A controlled developing identity linked to THE KUZ NETWORK research environment.',
                ],
                [
                    'title' => 'COGNITION',
                    'text' => 'Curiosity, critical thinking, uncertainty, correction after feedback and reasoned disagreement are explicit behavioral targets.',
                ],
                [
                    'title' => 'CREATIVITY',
                    'text' => 'Imagination, contextual expression, humor, initiative and creative dialogue are treated as first-class goals.',
                ],
                [
                    'title' => 'CONTINUITY',
                    'text' => 'Multi-turn consistency and context preservation are part of the evaluation design.',
                ],
            ],
        ],
        [
            'id' => 'mini-kuzai-corpus',
            'title' => '5. CONTROLLED CORPUS',
            'paragraphs' => [
                'The controlled Phase 03 corpus contains 179 records distributed across 65 semantic groups. TRAIN, VALIDATION and BLIND TEST material is kept separate to evaluate generalization instead of simple reproduction.',
            ],
            'features' => [
                [
                    'title' => 'TRAIN',
                    'text' => '107 audited records across 29 TRAIN semantic groups.',
                ],
                [
                    'title' => 'VALIDATION',
                    'text' => '36 frozen records across 18 reserved validation groups.',
                ],
                [
                    'title' => 'BLIND TEST',
                    'text' => '36 frozen records across 18 reserved blind groups.',
                ],
                [
                    'title' => 'TOTAL',
                    'text' => '179 controlled records across 65 semantic situations with split protection.',
                ],
            ],
            'items' => [
                'Cross-split exact IDs: 0.',
                'Cross-split semantic-group overlap: 0.',
                'Exact normalized user-prompt collisions across splits: 0.',
                'BLIND TEST remains closed.',
            ],
        ],
        [
            'id' => 'mini-kuzai-status',
            'title' => '6. CURRENT STATUS / 2026-12-23',
            'paragraphs' => [
                'V86 controlled scientific FINAL passed on 2026-12-20. Two independent hosted CPU replicas reproduced the controlled TRAIN and VALIDATION preparation. No training or checkpoint access was performed.',
                'V85 technical closure is verified. The historical full real-corpus comparison was deferred; V85 engineering and synthetic results are not scientific or model competence validation.',
                'V84 remains a historical read-only matched-position comparison on the frozen final V81 checkpoint. V86 is a distinct controlled data-preparation reproducibility milestone.',
                'V84 reproduced the V82 and V83 baselines and completed two identical independent passes on the same 9,170 validation lexical positions. The OLD and REFIT event sets contain 38 and 34 changes respectively, but only 6 overlap. This is coordinate-dependent numerical sensitivity, not evidence of reasoning or semantic competence.',
            ],
            'items' => [
                'Phase 03 model: decoder-only Transformer / 1,184,512 trainable parameters.',
                'Tokenizer: frozen byte-level BPE / 1,024 vocabulary entries.',
                'Training lineage remains closed at V81: 136 optimizer steps / 1,181,302 exposure tokens.',
                'V83 validation lexical positions: 9,170.',
                'V83 perturbed prefixes: 9,062 / unchanged prefixes: 108.',
                'V83 inherited-coordinate prediction/sign changes: 38 / 38.',
                'V83 refitted-coordinate prediction/sign changes: 34 / 34.',
                'V83 refitted original/reverse correct: 2,576 / 2,578.',
                'V83 refitted PC1 variance share: 61.26%.',
                'V83 inherited/refitted PC1 absolute cosine: 96.45%.',
                'V83 inherited/refitted residual-profile absolute cosine: 86.58%.',
                'V83 refitted absolute alpha correlation: 0.9998.',
                'V84 OLD-only / REFIT-only / common / neither: 32 / 28 / 6 / 9,104.',
                'V84 Jaccard overlap: 9.09%.',
                'V84 two-pass repeatability and checkpoint SHA-256 integrity: PASS.',
                'V85 controlled TRAIN: 107 records / 107 segments / 24,539 token IDs; VALIDATION: 36 records / 36 segments / 9,242 token IDs.',
                'V85 two independent hosted CPU engineering runs; normalization hashes 165/165, TRAIN shard hashes 4/4, runtime pins 18/18.',
                'V85 synthetic traversal: 272 conversations / 345 segments; four synthetic and two integration jobs verified.',
                'V85 technical closure: ENGINEERING_CLOSED_SCIENTIFIC_EXECUTION_DEFERRED.',
                'V86 controlled scientific execution: PASS; 2 hosted CPU replicas; 0 array mismatches; 38 Git blob matches; 20 frozen SHA-256 matches. Peak-memory telemetry unavailable and reservation accepted without rerun.',
                'Further training authorization: false.',
                'BLIND access: false.',
                'Semantic validation complete: false.',
            ],
        ],
        [
            'id' => 'mini-kuzai-training',
            'title' => '7. CONTROLLED TRAINING / V59-V81 CLOSED',
            'paragraphs' => [
                'V59 finalized the reviewed training mixture. V60 established numerical learning but failed fixed EOS completion probes. V61 strengthened terminal EOS behavior but produced excessive intermediate EOS predictions.',
                'V62 introduced pairwise boundary-margin constraints. TRAIN RUN 001 stopped at the mandatory cycle-2 milestone. V81 later resumed that exact frozen run with the unchanged trainer and objective and closed the remaining authorized initial-window exposure budget.',
            ],
            'features' => [
                [
                    'title' => 'TRAINING MIX',
                    'text' => 'Historical full TRAIN mixture: 272 conversations / 345 segments / 295,416 token IDs per full traversal. Not the V86 controlled scope.',
                ],
                [
                    'title' => 'V60',
                    'text' => '509 optimizer steps / validation loss 3.429395 / failed fixed EOS completion probes.',
                ],
                [
                    'title' => 'V61',
                    'text' => 'Stopped at cycle 2 / terminal EOS improved but intermediate false positives remained high.',
                ],
                [
                    'title' => 'V62 -> V81',
                    'text' => 'Resumed from 69 steps / 597,982 tokens and closed at 136 steps / 1,181,302 tokens / best validation loss 4.030447.',
                ],
            ],
        ],
        [
            'id' => 'mini-kuzai-train-support',
            'title' => '8. KUZAI-TRAIN / TECHNICAL SUPPORT',
            'paragraphs' => [
                'Mini-Kuzai remains the exclusive scientific authority. KUZAI-TRAIN provides complementary technical preparation, historical consultation and protected telemetry, not independent training authorization.',
            ],
            'features' => [
                ['title' => 'CPU TESTS', 'text' => '104 tests passed during integration qualification.'],
                ['title' => 'HISTORICAL CONSULTATION', 'text' => 'Read-only training information through KUZAI-AGENTS.'],
                ['title' => 'TELEMETRY', 'text' => 'Protected historical snapshots integrated with KUZAI-MONITOR.'],
            ],
            'items' => [
                'Exact generated LLM answer validation remains unconfirmed.',
                'Dynamic live training graphs remain deferred.',
                'Explicit next-run binding is required. No training authorized.',
            ],
        ],
        [
            'id' => 'mini-kuzai-agents',
            'title' => '9. KUZAI-AGENTS / LOCAL ORCHESTRATION',
            'paragraphs' => [
                'Local Python agents use Extensa, bounded tools and SQLite task, request and event records. Scientific authorization and privileged publication credentials remain separate.',
            ],
            'features' => [
                ['title' => 'RUNTIME', 'text' => 'Cross-profile qualification: 18/18 checks passed.'],
                ['title' => 'CPU TESTS', 'text' => '190 tests passed during integration qualification.'],
                ['title' => 'WORKFLOW GATES', 'text' => 'Technical START and FINAL integration gates with unauthorized execution protection.'],
            ],
            'items' => [
                'New authorized START and FINAL execution remains to be qualified.',
            ],
        ],
        [
            'id' => 'mini-kuzai-monitor',
            'title' => '10. KUZAI-MONITOR / LIVE TELEMETRY',
            'paragraphs' => [
                'The local PHP dashboard observes infrastructure and inference without additional inference requests during normal monitoring.',
            ],
            'features' => [
                ['title' => 'SYSTEM', 'text' => 'GPU, VRAM, temperature, CPU, RAM, storage and network.'],
                ['title' => 'INFERENCE', 'text' => 'Native counters and estimated live decoding throughput.'],
                ['title' => 'AGENTS AND TRAINING', 'text' => 'Protected agent activity and historical training snapshots.'],
                ['title' => 'LIVE HISTORY', 'text' => 'One-second polling and rolling browser-memory history.'],
            ],
            'items' => [
                'Decode-rate validation: 30 samples, mean relative error 0.30%, maximum 3.24%.',
                'Browser history is not persistent across reloads.',
                'Dynamic training graphs and standalone repository reconciliation remain pending.',
            ],
        ],
        [
            'id' => 'mini-kuzai-automation',
            'title' => '11. DEVELOPMENT AUTOMATION / GOGIT',
            'paragraphs' => [
                'GitHub Actions executes reviewed CPU protocols. GOGIT and GOGIT-LITE provide structured evidence and terminal reporting. Local systemd services coordinate bounded workers.',
            ],
            'features' => [
                ['title' => 'INTEGRITY', 'text' => 'Timestamped backups, SHA-256 verification and Git traceability.'],
                ['title' => 'CONTROL', 'text' => 'Explicit authorization gates separate research, deployment and publication.'],
            ],
            'items' => [
                'Historical V86 closure passed. New end-to-end automatic closure and live LinkedIn header verification remain unqualified.',
            ],
        ],
        [
            'id' => 'mini-kuzai-diagnostics',
            'title' => '12. READ-ONLY RESEARCH / V63-V84',
            'paragraphs' => [
                'V63-V74 investigated generation failures, EOS calibration, token-frequency effects, output-head concentration, precision, hidden-state anisotropy and frequency-prior confounds.',
                'V75-V80 progressively tested whether the dominant residual signal transfers across splits, survives frequency residualization, responds to context order, can be separated from rebatching noise, and is merely a near-zero boundary effect. V82 replayed the frozen context-order diagnostic after V81, then V83 refitted the TRAIN-derived coordinate on the same final checkpoint without additional training. V84 compared the positions affected in both coordinates.',
            ],
            'features' => [
                [
                    'title' => 'V75 / GEOMETRY TRANSFER',
                    'text' => 'TRAIN-derived PC1 aligns with VALIDATION PC1 at 99.95% absolute cosine.',
                ],
                [
                    'title' => 'V76 / FREQUENCY RESIDUAL',
                    'text' => 'TRAIN lexical frequency explains 7.75% of centered PC1 output-profile energy; the residual retains 92.25%.',
                ],
                [
                    'title' => 'V77-V79 / CONTEXT ORDER',
                    'text' => 'Reverse-history changes only 5 / 9,170 top-1 predictions; V79 reproduces the same five changes through the same batch-32 path.',
                ],
                [
                    'title' => 'V80 / BOUNDARY PROXIMITY',
                    'text' => 'None of the five changed positions lies inside the frozen 1e-3 near-zero boundary band.',
                ],
                [
                    'title' => 'V82-V83 / POST-V81 CONTEXT ORDER',
                    'text' => 'V82 measured 38 / 38 prediction/sign changes in the inherited coordinate. V83 refitted the TRAIN-derived coordinate on the same final checkpoint and the effect persisted at 34 / 34.',
                ],
                [
                    'title' => 'V84 / MATCHED FLIP-SET STABILITY',
                    'text' => 'Only 6 of 66 affected positions are common to OLD and REFIT (Jaccard 9.09%). Both independent passes reproduced the same aggregate results.',
                ],
            ],
            'items' => [
                'V80 mean boundary distance on changed positions: 0.030173315.',
                'V80 maximum boundary distance on changed positions: 0.059604287.',
                'V82 baseline prediction/sign changes: 5 / 5; post-V81 inherited-coordinate changes: 38 / 38.',
                'V83 refitted-coordinate prediction/sign changes: 34 / 34.',
                'V83 result class: the elevated post-V81 effect persists after TRAIN-only coordinate refit, with modest coordinate dependence in aggregate count.',
                'V84 shows low positional overlap despite similar aggregate counts. Prediction and sign statistics are not independent evidence.',
                'These are teacher-forced diagnostics and do not establish semantic competence or reasoning ability.',
            ],
        ],
        [
            'id' => 'mini-kuzai-dev-flow',
            'title' => '13. DEV-FLOW / VERIFIED PUBLICATION SYSTEM',
            'paragraphs' => [
                'Mini-Kuzai separates scientific validation from public communication. Scientific FINAL requires committed protocol, tests and immutable GOGIT evidence. An explicitly identified technical FINAL may report engineering closure without claiming a scientific result.',
                'V85 completed the verified technical FINAL production path across GitHub, YouTube, LinkedIn native video, GitHub media fallback, the committed cross-channel media receipt and automatic read-only GOGIT closure. The bounded reconciler remains the production path for V83+ FINAL publication.',
            ],
            'features' => [
                [
                    'title' => 'GITHUB',
                    'text' => 'V86 START and scientific FINAL published in Discussion #45; immutable FINAL receipt committed.',
                ],
                [
                    'title' => 'LINKEDIN',
                    'text' => 'V86 START text delivery verified; V86 FINAL native video receipt committed. Later direct LinkedIn header verification remains unqualified.',
                ],
                [
                    'title' => 'YOUTUBE',
                    'text' => 'V86 public FINAL Short: fYm3IFbIbdA, produced through the independent Mini-Kuzai_YOUTUBE worker.',
                ],
                [
                    'title' => 'SAFETY',
                    'text' => 'Publication authorization never authorizes training, BLIND access or checkpoint mutation.',
                ],
            ],
            'items' => [
                'V85 GitHub technical FINAL: Discussion #38 / comment #20547138.',
                'V85 YouTube public Short: nU2TWAGcWio.',
                'V85 LinkedIn native media post: urn:li:ugcPost:7540077197269590016.',
                'V85 GitHub media fallback: Discussion #38 / comment #20547308.',
                'V85 automatic closure GOGIT: PASS.',
                'V86 START GitHub: Discussion #45 / committed receipt / 2026-12-20.',
                'V86 LinkedIn START: KUZ-DIN-V86-START-DELIVERY-001 / PASS / one published event.',
                'V86 historical automatic media closure GOGIT: PASS. No new publication or V87 authorized.',
            ],
        ],
        [
            'id' => 'mini-kuzai-media-flow',
            'title' => '14. CROSS-CHANNEL MEDIA FLOW / V86 FINAL VERIFIED',
            'paragraphs' => [
                'FLOW-PRESENTATION-001 first validated the communication primitives. V81 through V84 exercised genuine production paths from committed scientific FINAL receipts through automatic brief generation, audited media, YouTube, LinkedIn native video and GitHub media fallback. V83 and V84 completed the bounded automatic closure GOGIT contract; V85 verified the technical FINAL publication without a scientific execution.',
                'The canonical media contract remains a 60-second vertical Short with Piper narration from 5 seconds after the start to 5 seconds before the end. The V83+ worker validates narration source duration before commit and closes the verified end-to-end flow with an automatic GOGIT report.',
            ],
            'features' => [
                [
                    'title' => 'VIDEO',
                    'text' => '60 seconds / 1080 x 1920 / narration window 5-55 seconds.',
                ],
                [
                    'title' => 'YOUTUBE',
                    'text' => 'V86 FINAL published publicly as fYm3IFbIbdA.',
                ],
                [
                    'title' => 'LINKEDIN',
                    'text' => 'The V86 MP4 has committed native publication receipt urn:li:ugcPost:7540427350572851200; live header verification not independently qualified.',
                ],
                [
                    'title' => 'GITHUB',
                    'text' => 'Discussion #45 comment #20569267 contains the committed public media fallback.',
                ],
            ],
            'items' => [
                'Cross-channel publication receipt is committed in Mini-Kuzai_YOUTUBE.',
                'Media publication remains communication infrastructure and is not scientific evidence.',
            ],
        ],
        [
            'id' => 'mini-kuzai-next',
            'title' => '15. V86 / CONTROLLED CORPUS REPRODUCIBILITY',
            'paragraphs' => [
                'V84 is scientifically closed; V85 is technically closed. The real full-corpus scientific comparison was deferred.',
                'V86 controlled scientific FINAL and historical media closure are complete. V87 has not started.',
                'V86 reproduced exact ordered tokenization, segmentation and TRAIN padding and boundary masks against independent and frozen historical references. VALIDATION remained a separate tokenization control.',
                'Two independent GitHub-hosted Ubuntu CPU replicas passed under the reviewed authorization. No external pool, BLIND or checkpoint access; no local CPU fallback.',
            ],
            'items' => [
                'V86 eligible scope: controlled TRAIN 19 files / 107 records / 24,539 token IDs; VALIDATION 18 files / 36 records / 9,242 token IDs.',
                'V86 reproduced the reference counts with zero array mismatches. No semantic validation or model competence claim.',
                'V86 exact implementation and protocol identity, matching arrays, deterministic aggregates and SHA-256 checks passed. Further execution requires separate authorization.',
                'No training is authorized.',
                'No BLIND access is authorized.',
                'No full-corpus V85 scientific result exists; synthetic validation is not model competence evidence.',
                'Historical V81 through V84 evidence and receipts remain immutable.',
            ],
        ],
        [
            'id' => 'mini-kuzai-method',
            'title' => '16. DEVELOPMENT METHOD',
            'paragraphs' => [
                'Mini-Kuzai follows an experimental workflow: define a bounded mechanism or hypothesis, execute it, inspect the data and outputs, verify the behavior, document the result, then integrate it into the next stage.',
                'Historical reports, receipts, datasets and frozen protocols are preserved so the progression remains reproducible and auditable.',
            ],
            'items' => [
                'Build and understand mechanisms before scaling them.',
                'Use GitHub-hosted Actions for scientific CPU preparation, tokenization, tests, statistics, aggregation and independent reproducibility checks.',
                'Reserve the local host for authorized GPU-specific operations, protected local data and publication automation. No local scientific CPU fallback without explicit approval.',
                'Keep TRAIN, VALIDATION and BLIND evaluation separated.',
                'Use explicit authorization gates before irreversible steps.',
                'Treat communication publication as separate from scientific authority.',
                'Keep large raw datasets and local runtime artifacts outside the normal public repository.',
            ],
        ],
        [
            'id' => 'mini-kuzai-roadmap',
            'title' => '17. RESEARCH AND INFRASTRUCTURE ROADMAP',
            'paragraphs' => [
                'The next scientific milestone requires a separately reviewed protocol and explicit authorization.',
            ],
            'items' => [
                'Preserve frozen V81 checkpoint and V86 evidence.',
                'Maintain TRAIN, VALIDATION and BLIND isolation.',
                'Qualify explicit run binding and dynamic training telemetry.',
                'Reconcile monitoring sources and qualify the next authorized automation cycle.',
                'V87 has not started.',
            ],
        ],
        [
            'id' => 'mini-kuzai-repository',
            'title' => '18. PUBLIC REPOSITORIES',
            'paragraphs' => [
                'The Mini-Kuzai repository remains the scientific and technical reference. The companion Mini-Kuzai_YOUTUBE repository contains the Short renderer and YouTube publication pipeline. KUZ-DIN provides the guarded LinkedIn publication layer.',
                'KUZAI.ORG presents the verified project state to a public audience without exposing local model endpoints, credentials or private infrastructure.',
            ],
            'items' => [
                'github.com/Kusanagi8200/Mini-Kuzai',
                'github.com/Kusanagi8200/Mini-Kuzai_YOUTUBE',
                'github.com/Kusanagi8200/KUZAI-TRAIN',
                'github.com/Kusanagi8200/KUZAI-AGENTS',
                'github.com/Kusanagi8200/KUZAI-MONITOR',
                'github.com/Kusanagi8200/KUZAI-CHAT',
                'github.com/Kusanagi8200/KUZAI.ORG-VS2',
            ],
        ],
    ],
];
