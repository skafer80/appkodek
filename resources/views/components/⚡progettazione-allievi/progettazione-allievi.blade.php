<div>
    <style>
        .pg-student-list { display: grid; gap: 12px; padding: 16px 20px; }
        .pg-student-card { border: 1px solid #dfe3e8; border-radius: 8px; overflow: hidden; background: #fff; }
        .pg-student-summary { cursor: pointer; padding: 14px 16px; background: #f8f9fa; list-style: none; }
        .pg-student-summary::-webkit-details-marker { display: none; }
        .pg-student-summary-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
        .pg-student-summary-main { display: flex; align-items: center; gap: 10px; }
        .pg-student-identity { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .pg-student-number { display: inline-flex; align-items: center; justify-content: center; min-width: 30px; height: 30px; border-radius: 50%; background: #0d6efd; color: #fff; font-weight: 700; }
        .pg-course-badge { display: inline-flex; align-items: center; max-width: 100%; padding: 4px 9px; border: 1px solid var(--badge-border); border-radius: 999px; background: var(--badge-bg); color: var(--badge-text); font-size: .72rem; font-weight: 700; line-height: 1.25; }
        .pg-student-meta { display: flex; gap: 16px; flex-wrap: wrap; color: #667085; font-size: .88rem; }
        .pg-student-chevron { transition: transform .2s ease; }
        .pg-student-card[open] .pg-student-chevron { transform: rotate(180deg); }
        .pg-student-body { padding: 16px; border-top: 1px solid #e5e7eb; }
        .pg-data-section { padding: 14px; border: 1px solid var(--section-border); border-left: 5px solid var(--section-accent); border-radius: 8px; background: var(--section-bg); }
        .pg-data-section + .pg-data-section { margin-top: 14px; }
        .pg-data-section h3 { display: inline-flex; align-items: center; margin: 0 0 12px; padding: 5px 10px; border-radius: 6px; background: var(--section-title-bg); color: var(--section-text); font-size: 1rem; }
        .pg-section-blue { --section-bg: #f5f9ff; --section-border: #cfe0ff; --section-accent: #3478d4; --section-title-bg: #dceaff; --section-text: #184b8a; }
        .pg-section-green { --section-bg: #f3fbf6; --section-border: #c6ead2; --section-accent: #2e9d5b; --section-title-bg: #d9f2e2; --section-text: #17653a; }
        .pg-section-amber { --section-bg: #fffaf0; --section-border: #f5ddb0; --section-accent: #d68a16; --section-title-bg: #fce9c3; --section-text: #8a5108; }
        .pg-section-purple { --section-bg: #f9f7ff; --section-border: #ddd4ff; --section-accent: #7656d6; --section-title-bg: #e9e3ff; --section-text: #4d349b; }
        .pg-section-rose { --section-bg: #fff6f8; --section-border: #f5cfda; --section-accent: #cf5274; --section-title-bg: #f9dfe7; --section-text: #8f2f4b; }
        .pg-section-cyan { --section-bg: #f2fbfc; --section-border: #c6eaee; --section-accent: #278f9c; --section-title-bg: #d8f1f4; --section-text: #17616a; }
        .pg-section-slate { --section-bg: #f7f8fa; --section-border: #d8dde5; --section-accent: #667085; --section-title-bg: #e8ebf0; --section-text: #344054; }
        .pg-section-course { --section-bg: #f2f8fa; --section-border: #bddde3; --section-accent: #167486; --section-title-bg: #d5edf1; --section-text: #0d5360; }
        .pg-data-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 8px; }
        .pg-data-item { position: relative; min-width: 0; padding: 9px 36px 9px 10px; border: 1px solid #eaecf0; border-radius: 6px; background: #fcfcfd; }
        .pg-data-label { display: block; margin-bottom: 3px; color: #667085; font-size: .75rem; font-weight: 600; text-transform: uppercase; }
        .pg-data-value { display: block; overflow-wrap: anywhere; }
        .pg-data-item .pg-copy-btn { position: absolute; top: 50%; right: 8px; transform: translateY(-50%); }
    </style>

    @php
        $campiCompetenza = [
            'competenze_tecniche_corso' => 'Competenze tecniche corso',
        ];
        $campiAnagrafici = [
            'nome' => 'Nome', 'cognome' => 'Cognome', 'codice_fiscale' => 'Codice fiscale',
            'cf_provvisorio' => 'CF provvisorio', 'data_di_nascita' => 'Data di nascita',
            'prov_nascita' => 'Provincia di nascita', 'comune_di_nascita' => 'Comune di nascita',
            'sesso' => 'Sesso', 'cittadinanza' => 'Cittadinanza', 'soggetto_disabile' => 'Disabile',
        ];
        $campiResidenzaAllievo = [
            'indirizzo' => 'Indirizzo', 'numero_civico' => 'Numero civico', 'cap' => 'CAP',
            'comune_residenza' => 'Comune di residenza', 'prov_residenza' => 'Provincia di residenza',
            'telefono' => 'Telefono', 'email' => 'Email',
        ];
        $campiDocumento = [
            'doc_tipologia' => 'Tipo documento', 'doc_numero' => 'Numero documento',
            'doc_rilasciato_da' => 'Documento rilasciato da', 'doc_data_rilascio' => 'Data rilascio',
            'doc_scadenza' => 'Scadenza documento',
        ];
        $campiPercorso = [
            'allievo_continuita' => 'Continuità', 'allievo_apprendista' => 'Apprendista',
            'annualita_provenienza' => 'Annualità provenienza',
            'provenienza_scuola_grado' => 'Grado provenienza', 'percorso_provenienza' => 'Percorso provenienza',
            'percorso_provenienza_n' => 'N. percorso',
            'qualifica_terzi' => 'Qualifica terzi', 'qualifica_terzi_data' => 'Data qualifica',
            'qualifica_terzi_n' => 'N. qualifica',
            'provenienza_scuola_nome' => 'Scuola provenienza', 'subordine1' => 'Subordine 1',
            'subordine2' => 'Subordine 2',
        ];
        $campiAnagraficaGenitore = [
            'genitore_nome' => 'Nome', 'genitore_cognome' => 'Cognome', 'genitore_cf' => 'Codice fiscale',
            'genitore_nato_a' => 'Nato/a a', 'genitore_nato_il' => 'Nato/a il', 'genitore_sesso' => 'Sesso',
        ];
        $campiResidenzaGenitore = [
            'genitore_indirizzo' => 'Indirizzo', 'genitore_numero_civico' => 'Numero civico',
            'genitore_cap' => 'CAP', 'genitore_comune' => 'Comune', 'genitore_provincia' => 'Provincia',
            'genitore_telefono' => 'Telefono', 'genitore_email' => 'Email',
        ];
        $campiDocumentoGenitore = [
            'genitore_doc_tipologia' => 'Tipo documento', 'genitore_doc_numero' => 'Numero documento',
            'genitore_doc_rilasciato_da' => 'Documento rilasciato da',
            'genitore_doc_data_rilascio' => 'Data rilascio', 'genitore_doc_scadenza' => 'Scadenza documento',
        ];
        $campiGenitore = $campiAnagraficaGenitore + $campiResidenzaGenitore + $campiDocumentoGenitore;
        $paletteBadge = [
            ['#e8f1ff', '#175cd3', '#b2ccff'], ['#ecfdf3', '#027a48', '#abefc6'],
            ['#fff6ed', '#c4320a', '#fedf89'], ['#f4f3ff', '#5925dc', '#d9d6fe'],
            ['#fdf2fa', '#c11574', '#fcceee'], ['#ecfdff', '#0e7090', '#a5f0fc'],
        ];
        $coloriCompetenze = collect($studenti)
            ->map(fn ($studente) => trim((string) $studente->competenze_tecniche_corso))
            ->filter()
            ->unique()
            ->values()
            ->mapWithKeys(fn ($competenza, $indice) => [$competenza => $indice % count($paletteBadge)])
            ->all();
    @endphp

    <div class="pg-card" style="margin-top: 12px;">
        <div class="pg-card-header">
            <div>
                <h1>Allievi per classe</h1>
                <p class="pg-hint">Apri una scheda per consultare e copiare i dati dell'allievo.</p>
            </div>
            @if ($studenti)
                <div class="pg-selects">
                    <strong>{{ count($studenti) }} allievi</strong>
                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="pgResetCopied(this)">Reset copie</button>
                </div>
            @endif
        </div>

        @if (!$classeSelezionata)
            <div style="padding: 16px 20px;">Seleziona prima una classe.</div>
        @elseif ($studenti)
            <div class="pg-student-list">
                @foreach ($studenti as $studente)
                    @php
                        $haGenitore = collect(array_keys($campiGenitore))
                            ->contains(fn ($campo) => filled($studente->{$campo}));
                        $competenza = trim((string) $studente->competenze_tecniche_corso);
                        $indiceColore = $coloriCompetenze[$competenza] ?? 0;
                        [$badgeBg, $badgeText, $badgeBorder] = $paletteBadge[$indiceColore];
                    @endphp
                    <details class="pg-student-card" @if ($loop->first) open @endif>
                        <summary class="pg-student-summary">
                            <div class="pg-student-summary-row">
                                <div class="pg-student-summary-main">
                                    <span class="pg-student-number">{{ $loop->iteration }}</span>
                                    <div class="pg-student-identity">
                                        <strong>{{ $studente->cognome }} {{ $studente->nome }}</strong>
                                        @if ($studente->annualita_provenienza === 4)
                                            <span class="pg-course-badge" style="--badge-bg: #fef3f2; --badge-text: #b42318; --badge-border: #fecdca;">Bocciato</span>
                                        @endif
                                        @if ($competenza !== '')
                                            <span class="pg-course-badge" style="--badge-bg: {{ $badgeBg }}; --badge-text: {{ $badgeText }}; --badge-border: {{ $badgeBorder }};">{{ $competenza }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="pg-student-meta">
                                    <span>CF: {{ $studente->codice_fiscale ?: '-' }}</span>
                                    <span>Nascita: {{ $studente->data_di_nascita ?: '-' }}</span>
                                    @if ($haGenitore)<span><i class="fa fa-user-group"></i> Genitore presente</span>@endif
                                    <i class="fa fa-chevron-down pg-student-chevron"></i>
                                </div>
                            </div>
                        </summary>

                        <div class="pg-student-body">
                            @foreach ([
                                ['Competenze tecniche del corso', $campiCompetenza, 'pg-section-course'],
                                ['Anagrafica', $campiAnagrafici, 'pg-section-blue'],
                                ['Residenza e contatti allievo', $campiResidenzaAllievo, 'pg-section-green'],
                                ["Documento dell'allievo", $campiDocumento, 'pg-section-amber'],
                                ['Percorso formativo', $campiPercorso, 'pg-section-purple'],
                            ] as [$titolo, $campi, $classeColore])
                                <section class="pg-data-section {{ $classeColore }}">
                                    <h3>{{ $titolo }}</h3>
                                    <div class="pg-data-grid">
                                        @foreach ($campi as $campo => $etichetta)
                                            @php($valore = is_bool($studente->{$campo}) ? ($studente->{$campo} ? 'Sì' : 'No') : $studente->{$campo})
                                            <div class="pg-data-item">
                                                <span class="pg-data-label">{{ $etichetta }}</span>
                                                <span class="pg-data-value">{{ filled($valore) ? $valore : '-' }}</span>
                                                <button type="button" class="pg-copy-btn" onclick="pgCopy(this, {{ json_encode($valore) }})"><i class="fa fa-copy"></i></button>
                                            </div>
                                        @endforeach
                                    </div>
                                </section>
                            @endforeach

                            @if ($haGenitore)
                                @foreach ([
                                    ['Anagrafica genitore', $campiAnagraficaGenitore, 'pg-section-rose'],
                                    ['Documento genitore', $campiDocumentoGenitore, 'pg-section-cyan'],
                                    ['Residenza e contatti genitore', $campiResidenzaGenitore, 'pg-section-slate'],
                                ] as [$titoloGenitore, $campiGruppoGenitore, $classeColoreGenitore])
                                    <section class="pg-data-section {{ $classeColoreGenitore }}">
                                        <h3>{{ $titoloGenitore }}</h3>
                                        <div class="pg-data-grid">
                                            @foreach ($campiGruppoGenitore as $campo => $etichetta)
                                                @php($valore = $studente->{$campo})
                                                <div class="pg-data-item">
                                                    <span class="pg-data-label">{{ $etichetta }}</span>
                                                    <span class="pg-data-value">{{ filled($valore) ? $valore : '-' }}</span>
                                                    <button type="button" class="pg-copy-btn" onclick="pgCopy(this, {{ json_encode($valore) }})"><i class="fa fa-copy"></i></button>
                                                </div>
                                            @endforeach
                                        </div>
                                    </section>
                                @endforeach
                            @endif
                        </div>
                    </details>
                @endforeach
            </div>
        @else
            <div style="padding: 16px 20px;">Nessun allievo disponibile per la classe selezionata.</div>
        @endif
    </div>
</div>
