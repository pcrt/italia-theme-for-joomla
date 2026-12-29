# Campi aggiuntivi degli articoli

I **campi personalizzati** di Joomla sono le informazioni strutturate che
accompagnano un articolo: orari, indirizzi, allegati, date. Il tema li usa per
comporre le schede previste dal modello per le scuole.

**Non li devi creare tu: sono già configurati e assegnati alle categorie.**

**Dove si vedono:** Pannello ▸ **Contenuti ▸ Campi**.
**Dove si compilano:** aprendo un articolo, nelle schede accanto a *Contenuto*.

---

## La regola da capire

**I campi compaiono in base alla categoria dell'articolo.**

Su un articolo **nuovo** il pannello mostra i campi **solo dopo aver scelto la
categoria**: prima di quel momento le schede sono vuote. Non è un difetto —
scegli la categoria e i campi appaiono.

---

## Quali campi per quale categoria

### Servizi
La scheda più ricca, dal modello dei servizi pubblici.

| Campo | Obbligatorio |
|---|---|
| Cos'è | ✅ |
| A cosa serve | ✅ |
| Come si accede al servizio | ✅ |
| Cosa serve (elenco ripetibile) | ✅ |
| Tempi e scadenze | ✅ |
| Contatti | ✅ |
| Ulteriori informazioni | ✅ |
| Accesso online, Prenota appuntamento | — |
| Calendario tempi e scadenze | — |
| Luoghi in cui viene erogato | — |
| Servizi correlati, Struttura responsabile, Progetti correlati | — |

### Notizie
| Campo | Obbligatorio |
|---|---|
| Descrizione Notizie | ✅ |

### Circolari
| Campo | Obbligatorio |
|---|---|
| Descrizione Notizie | ✅ |
| Circolare n. | — |

### Eventi
| Campo | Obbligatorio |
|---|---|
| Cos'è | ✅ |
| Contatti | ✅ |
| Luogo, Date e Orari, Data Evento | — |

### I luoghi *(e sottocategorie: Edifici, Biblioteca, Laboratori, Palestra)*
| Campo | Obbligatorio |
|---|---|
| Descrizione | ✅ |
| Dove si trova, Servizi presenti, Il Luogo è sede di | — |
| Dettagli edificio, Galleria | — |

### Organizzazione *(e sottocategorie)*
| Campo | Obbligatorio |
|---|---|
| Cosa fa | ✅ |
| Contatta la struttura | ✅ |
| Servizi di cui la struttura è responsabile, Sede | — |
| Più sedi, Responsabile *(campi da creare, vedi sotto)* | — |

### Le carte della scuola *(e sottocategorie)*
| Campo | Obbligatorio |
|---|---|
| Descrizione | ✅ |
| Servizi Collegati | — |
| Allegati *(solo sulla categoria principale)* | — |

### Le schede didattiche
| Campo | Obbligatorio |
|---|---|
| Tempo di apprendimento | ✅ |
| Obiettivi, Argomento, Attività, Documenti | — |

### I progetti delle classi
| Campo | Obbligatorio |
|---|---|
| Presentazione, Obiettivi, Responsabile | — |
| Luogo, Servizi associati, Documenti | — |

---

## Tipi di campo e come si compilano

| Tipo | Come funziona |
|---|---|
| **Testo / Area di testo** | testo semplice |
| **Editor** | testo formattato, con grassetto e collegamenti. In Contenuti ▸ Campi ▸ il campo ▸ **Opzioni ▸ Filtro** deve essere *HTML sicuro* (o *Nessun filtro*): con *Testo* Joomla toglie ogni tag al salvataggio e la formattazione sparisce |
| **URL** | un indirizzo web completo, con `https://` |
| **Calendario** | selettore di data |
| **Media** | scelta di un'immagine dal Media manager |
| **Subform** | **elenco ripetibile**: il pulsante *+* aggiunge una riga |
| **SQL** | menu a tendina che elenca contenuti già presenti nel sito |

### Il testo dell'editor principale è la descrizione breve

Nelle schede del modello (notizie, circolari, eventi, servizi, documenti, luoghi,
strutture, progetti, schede didattiche) il testo scritto nell'editor principale
dell'articolo è usato come **descrizione breve** nell'intestazione della pagina,
senza formattazione: una o due frasi che riassumono il contenuto. Il testo esteso,
con paragrafi, elenchi e collegamenti, va nel campo aggiuntivo previsto per quella
categoria (*Descrizione Notizie*, *Cos'è*, *Descrizione*…), che è di tipo Editor.
Non è un difetto: è così che il modello distingue la descrizione dal contenuto.

### Gli allegati

Nei campi *Documenti* e *Allegati* (elenco ripetibile con una riga di tipo Editor e
layout `documento`) ogni riga diventa una scheda con l'icona del tipo di file,
riconosciuta dall'estensione del collegamento: PDF, Word e testi, fogli di calcolo,
presentazioni, archivi compressi, audio, video. Senza un collegamento riconoscibile
resta l'icona del PDF.

### I campi "SQL": i collegamenti fra contenuti

Campi come *Servizi correlati*, *Struttura responsabile*, *Il Luogo è sede di*
mostrano un elenco di articoli già pubblicati. Servono a **collegare le schede fra
loro**: un servizio alla struttura che lo eroga, un luogo ai servizi che ospita.

> Se la tendina è vuota, non è un guasto: **non hai ancora creato i contenuti da
> collegare**. Crea prima le strutture e i luoghi, poi i servizi.

### Più sedi, ciascuna con la sua mappa

*Dalla versione 2.2.0.* I campi dei luoghi (*Sede*, *Dove si trova*, *Luogo*, *Luoghi in
cui viene erogato il servizio*) disegnano **un riquadro per ogni riga**: a sinistra la
mappa, a destra nome, indirizzo, orari e recapiti. Prima tutte le righe finivano in un
solo riquadro, con una sola mappa.

I campi installati dal quickstart accettano **una riga sola**, e Joomla non permette di
rendere ripetibile un campo che esiste già. Per indicare più sedi serve un campo nuovo:

1. **Contenuti ▸ Campi ▸ Nuovo**, tipo **Sottocampo** (è il subform).
2. Titolo ed etichetta: `Sedi`. Il tema riconosce il blocco dei luoghi dall'**etichetta**:
   vanno bene `Sede`, `Sedi`, `Luogo`, `Luoghi`, `Dove si trova` e `Luoghi in cui viene
   erogato il servizio`, scritte così.
3. **Ripetibile: Sì**. In **Campi aggiuntivi** aggiungi gli stessi del campo *Sede* — Nome
   Sede, Indirizzo, Orari, Gps, Email, PEC, Telefono — ciascuno con **Valori di
   rendering: Sì**.
4. Opzioni ▸ **Layout**: `h4-titolosubform`, che stampa il titolo del blocco e lo mette
   nell'indice della pagina.
5. **Categoria**: quelle in cui serve (per le strutture, le sottocategorie di
   *Organizzazione*).
6. Riporta i dati delle sedi nel campo nuovo e poi sospendi il vecchio campo *Sede*:
   finché sono compilati tutti e due la pagina mostra due blocchi.

Le coordinate vanno nel campo **Gps** come `latitudine, longitudine`, con il punto come
separatore decimale: `43.2175, 13.3068`. Una riga senza coordinate, o con coordinate
scritte in un altro modo, esce senza mappa e a tutta larghezza.

### I responsabili e le persone di una struttura

*Dalla versione 2.2.0.* Le persone del sito sono i **contatti** di Joomla (Componenti ▸
Contatti), gli stessi della pagina *Le persone*. Per indicare in una struttura chi ne è
responsabile, o chi ne fa parte:

1. **Contenuti ▸ Campi ▸ Nuovo**, tipo **SQL**.
2. Titolo ed etichetta: `Responsabile`. Il nome è libero: `Responsabili`, `Persone`,
   `Referenti`.
3. **Query**:

   ```sql
   SELECT id AS value, name AS text FROM #__contact_details WHERE published = 1 ORDER BY name
   ```

4. **Multiplo: Sì**, se le persone possono essere più d'una.
5. Opzioni ▸ **Layout**: `h4-titolosubform`.
6. **Categoria**: *Organizzazione*, o le sottocategorie in cui serve.

Nell'articolo della struttura le persone si scelgono dalla tendina. In pagina ogni
persona è una scheda con la foto del contatto (o un'icona, se la foto non c'è), il nome e
l'incarico — il campo *Posizione* del contatto — e porta alla sua pagina. Un contatto non
pubblicato, o riservato a un livello di accesso che il visitatore non ha, non compare.

> Il tema capisce che si tratta di persone **dalla query**: se legge la tabella dei
> contatti (`#__contact_details`) disegna le schede delle persone, altrimenti quelle
> degli articoli.

---

## Due cose che confondono

### "Campo richiesto" senza il nome del campo

Al salvataggio può comparire *Campo richiesto:* con l'etichetta vuota. Le cause
tipiche sono due:

1. **Un campo obbligatorio è vuoto** ma non è visibile perché si trova in una
   scheda che non hai aperto. Controlla tutte le schede dell'articolo.
2. **Non hai il permesso di modificare i campi personalizzati.** È il caso più
   insidioso, perché sembra un problema del contenuto.

### Solo alcuni utenti riescono a salvare

Modificare il **valore** di un campo personalizzato richiede il permesso
*Modifica valore campo personalizzato* (`core.edit.value`). Se non è concesso, un
redattore compila il campo, salva, e Joomla **scarta il valore** rispondendo
"Campo richiesto" — sia dal pannello sia dal sito.

**Dove si concede:** Pannello ▸ **Contenuti ▸ Campi ▸ Opzioni ▸ Permessi**,
sul gruppo che deve poter scrivere.

> Se non lo imposti, in pratica **solo i Super User riescono a salvare articoli**
> nelle categorie con campi obbligatori — cioè quasi tutte. È la spiegazione più
> frequente del "a me non fa salvare e al collega sì".
