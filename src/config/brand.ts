/**
 * Markenkonfiguration — die zentrale Stelle für alle marken-spezifischen
 * Identitäts-Werte dieser Website.
 *
 * Für einen Markenwechsel (Schwestermarke):
 *   1. Diese Datei anpassen (Name, Domain, Claim, E-Mail, Farben).
 *   2. public/logo.png durch das neue Logo ersetzen (gleicher Dateiname
 *      oder logo.src unten anpassen).
 *   3. Die Farbwerte unten MÜSSEN identisch mit den CSS-Custom-Properties
 *      in src/styles/global.css (:root-Block) gepflegt werden — Astro
 *      unterstützt keine dynamische Werte-Injektion in global importierte
 *      Stylesheets, daher sind die Farben hier die dokumentierte
 *      Referenz, die eigentliche CSS-Variable steht in global.css.
 */
export const brand = {
  name: '123Vorteilswelt',
  domain: '123vorteilswelt.at',
  tagline: 'Preise für Profis',
  email: 'office@123vorteilswelt.at',

  /**
   * Firmendaten für Impressum, Footer und Datenschutz.
   * Einzige Quelle — nirgends sonst hart eintragen.
   * Schema einheitlich mit den übrigen 123-Marken (deutsche Keys).
   */
  unternehmen: {
    firmenwortlaut: '123Vorteilswelt Franchise GmbH',
    geschaeftsfuehrung: 'Stefan Langmann',
    /** Berufsbezeichnung nach § 5 ECG, samt verleihendem Staat. */
    berufsbezeichnung: 'Handelsagentur',
    verleihungsstaat: 'Österreich',

    strasse: 'Wienersdorfer Straße 20-24/M37/12/1',
    plz: '2514',
    ort: 'Traiskirchen',
    land: 'Österreich',

    /** Maschinenlesbar für tel:-Links */
    telefon: '+436607693620',
    /** Lesbar für die Anzeige */
    telefonAnzeige: '+43 660 7693620',

    unternehmensgegenstand: 'Optimierungen im gewerblichen Einkauf auf Erfolgsbasis',

    /** Behörde gemäß ECG */
    aufsichtsbehoerde: 'Bezirkshauptmannschaft Baden',
    kammer: 'Wirtschaftskammer Niederösterreich',

    // --- Werden nachgereicht, solange die GmbH-Eintragung aussteht ---
    firmenbuchnummer: '',
    firmenbuchgericht: '',
    uid: '',

    /** Formular-Zieladressen (Vorteilswelt-spezifisch) */
    anfrageEmail: 'anfrage@123vorteilswelt.at',
    franchiseEmail: 'franchise@123vorteilswelt.at',
  },

  /**
   * Betreiber der Website, solange die 123Vorteilswelt Franchise GmbH noch in
   * Gründung ist: die Holding des UnternehmerCircle-Verbands. Sie ist damit
   * Diensteanbieter (§ 5 ECG) und Medieninhaber (§ 25 MedienG) und wird im
   * Impressum, im Footer-Kontakt und in der Copyright-Zeile genannt.
   * Identisch mit den übrigen 123-Marken (z. B. 123pflege.at).
   */
  medieninhaber: {
    /** Marken-/Verbandsname über dem Firmenwortlaut. */
    verband: 'Unternehmer Circle Holding',
    firmenwortlaut: 'UBG Holding GmbH',
    strasse: 'Ivica-Osim-Platz 2/5',
    plz: '8041',
    ort: 'Graz',
    land: 'Österreich',
    firmenbuchnummer: 'FN 626283f',
    firmenbuchgericht: 'Landesgericht für ZRS Graz',
    uid: 'ATU80689319',
    geschaeftsfuehrung: 'Alexander Flechl',
    email: 'office@unternehmercircle.at',
  },

  logo: {
    /** Relativ zu public/, ohne führenden Slash (Basis-Pfad wird von Logo.astro ergänzt). */
    src: 'logo.png',
    /** Fürs Handy: dasselbe Logo ohne Slogan. */
    srcKlein: 'logo-ohne-slogan.png',
  },

  /**
   * Referenzwerte — müssen mit src/styles/global.css :root übereinstimmen.
   */
  colors: {
    brand: '#139e1c',
    brandDark: '#0d7714',
    brandTint: '#eaf6ea',
    brandOnDark: '#7fd287',
    savings: '#139e1c',
    savingsOnDark: '#4ade55',
  },
} as const;
