# Topbar — la barra in cima al sito

La barra sottile sopra l'intestazione. Contiene un messaggio facoltativo (a
sinistra) e uno o più pulsanti (a destra), tipicamente l'accesso all'area
riservata.

**Dove si configura:** Pannello ▸ **Sistema ▸ Stili del sito** ▸ *Joomla Italia
Theme* ▸ scheda **Topbar**.

---

## Il messaggio a sinistra

| Campo | Cosa fa |
|---|---|
| **Mostra testo nella topbar** | interruttore generale: se è No, la barra non compare |
| **Titolo topbar** | il testo mostrato |
| **Link** | facoltativo: se compilato, il testo diventa cliccabile |

Serve per comunicazioni brevi e permanenti (ente di appartenenza, avviso
istituzionale). Non è un posto adatto agli avvisi che cambiano spesso: per quelli
usa una notizia.

## I pulsanti a destra

| Campo | Cosa fa |
|---|---|
| **Mostra Bottoni Topbar** | interruttore generale dei pulsanti |
| **Titolo** | il testo del pulsante (es. `Area Riservata`) |
| **Icona** | nome dell'icona, **senza** il percorso (es. `it-user`) |
| **Link** | dove porta il pulsante |

I pulsanti sono un **elenco ripetibile**: il pulsante *+* aggiunge una riga, così
puoi averne più di uno.

### Le icone

Il nome va scritto **esattamente** come nello sprite di Bootstrap Italia, compreso
il prefisso `it-`. Alcune di uso comune:

| Nome | Uso tipico |
|---|---|
| `it-user` | area riservata, accesso |
| `it-mail` | contatti |
| `it-telephone` | telefono |
| `it-calendar` | calendario |
| `it-pa` | ente, amministrazione |

L'elenco completo è nel file
`media/templates/site/joomla-italia-theme/images/sprites.svg`: gli identificativi
sono gli attributi `id` degli elementi `<symbol>`.

> **Se il pulsante appare senza icona**, quasi sempre il nome è sbagliato o manca
> il prefisso `it-`. Non viene mostrato nessun errore: semplicemente lo spazio
> resta vuoto.

### Il link dell'area riservata

Per far arrivare il pulsante alla pagina di accesso del sito, indica il percorso
della voce di menu che contiene il modulo di login — per esempio `/area-riservata`.

> **Verifica sempre dove punta questo campo.** In un'installazione di esempio
> conteneva ancora `https://www.google.com`, rimasto da una configurazione di
> prova: il pulsante funzionava, ma portava altrove. Non è il tipo di errore che
> si nota provando il sito distrattamente.

Se invece vuoi mandare gli utenti direttamente al pannello di amministrazione,
usa `/administrator` — ma è una scelta diversa: è l'accesso per chi gestisce il
sito, non l'area riservata dei visitatori.

## L'accesso dalla topbar

*Dalla versione 2.2.0.* Invece di un pulsante che porta a una pagina di accesso, il tema
può aprire il modulo di accesso in una finestra, direttamente dalla topbar.

| Campo | Cosa fa |
|---|---|
| **Accesso dalla topbar** | interruttore: aggiunge il pulsante «Accedi» a destra, dopo gli altri pulsanti |
| **Testo del pulsante di accesso** | facoltativo: se lo lasci vuoto il pulsante si chiama «Accedi» |
| **Pagina dopo l'accesso** | facoltativa: se non scegli nulla l'utente resta sulla pagina in cui si trova |
| **Pagina dopo l'uscita** | come sopra, per l'uscita |

Che cosa vede chi visita il sito:

- **chi non è collegato** vede il pulsante «Accedi». Al clic si apre una finestra con
  nome utente, password, «Ricordami» e i collegamenti per recuperare le credenziali (e
  per registrarsi, se la registrazione è aperta);
- **chi è collegato** vede il proprio nome al posto del pulsante. Al clic si apre un menu
  con «Il mio profilo» ed «Esci».

Da sapere:

- **Non serve creare un modulo.** Il tema usa il modulo di accesso di Joomla
  (`mod_login`), che deve restare abilitato fra le estensioni. Valgono quindi le sue
  regole: «Ricordami», passkey, verifica in due passaggi.
- **Se nome utente o password sono sbagliati**, Joomla apre la sua pagina di accesso con
  il messaggio di errore, e da lì si riprova. È il comportamento normale di Joomla, lo
  stesso del modulo di accesso messo in una posizione.
- **Senza JavaScript** il pulsante porta alla pagina di accesso di Joomla.
- **Se fra i pulsanti a destra avevi «Area Riservata»**, toglilo: altrimenti i pulsanti
  di accesso diventano due.
- Per avere il modulo di accesso dentro una pagina, e non in una finestra, resta il
  layout `italia` del modulo: vedi [moduli.md](moduli.md).

---

## Accessibilità

Il titolo che scrivi nel campo **Titolo** diventa sia il testo visibile sia
l'etichetta letta dagli screen reader (`aria-label`). Scrivi quindi un testo che
abbia senso da solo: `Area Riservata` va bene, `Clicca qui` no.

Su schermi stretti il testo del pulsante viene nascosto e resta la sola icona: è
proprio in quel caso che l'etichetta diventa l'unica informazione disponibile per
chi non vede l'icona.

La finestra di accesso si apre con il cursore nel campo del nome utente, si chiude con
il tasto Esc e riporta il fuoco sul pulsante che l'ha aperta. Il nome dell'utente
collegato è l'etichetta del menu («Menu utente: Nome Cognome»).
