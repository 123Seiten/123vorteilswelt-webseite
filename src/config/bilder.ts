/**
 * Bild-Manifest — die zentrale Stelle, an der jedes Bild der Website
 * eingetragen wird: Dateiname, Alt-Text, Quelle und KI-Kennzeichnung.
 *
 * Neues Bild registrieren:
 *   1. Datei ablegen — Inhaltsbild (wird von Astro optimiert) in
 *      src/assets/bilder/, Hintergrundbild (bereits web-optimiert) in
 *      public/bilder/.
 *   2. Hier einen Eintrag ergänzen (Schlüssel frei wählbar, wird beim
 *      Einbinden über <InhaltsBild eintrag="..."> bzw.
 *      <HintergrundBild eintrag="..."> referenziert).
 *
 * Mehr ist nicht nötig: Alt-Text, KI-Hinweis am Bild und die
 * "Bildquellen"-Auflistung im Impressum aktualisieren sich automatisch.
 */

export interface BildEintrag {
  /** Dateiname inkl. Endung, wie im jeweiligen Ordner abgelegt. */
  datei: string;
  /** Alt-Text für Screenreader/SEO. Bei rein dekorativen Bildern: ''. */
  alt: string;
  /** Kurze, menschenlesbare Bezeichnung für die Bildquellen-Auflistung im Impressum. */
  beschreibung: string;
  /** Quelle des Bildmaterials. */
  quelle: string;
  /** true, wenn das Bild (teilweise) KI-generiert ist — zeigt automatisch den Hinweis "mit KI erstellt" am Bild. */
  kiGeneriert: boolean;
}

export const BILDER = {
  // Video in src/assets/video/ (hero-*.mp4), Standbilder daraus: hero_standbild_*.jpg
  'hero-video': {
    datei: 'hero-desktop.mp4',
    alt: '',
    beschreibung: 'Hero-Video Startseite „Coworkers discussing designs on a tablet“, Urheber: tim.mprod',
    quelle: 'Canva Pro',
    kiGeneriert: false,
  },
  'franchise-hero-bg': {
    datei: 'franchise-hero-bg.jpg',
    alt: '',
    beschreibung: 'Hero-Hintergrund Franchise-Seite (Kundenlager)',
    quelle: 'Canva Pro',
    kiGeneriert: false,
  },
  'wer-zu-uns-passt': {
    datei: 'Wer_zu_uns_passt_vorteilswelt.jpg',
    alt: 'Zwei Geschäftsleute beim Handschlag, Team im Hintergrund',
    beschreibung: 'Wer zu uns passt – Franchise-Seite',
    quelle: 'Canva Pro',
    kiGeneriert: false,
  },
  'einsparrechner-illustration': {
    datei: 'einsparrechner-illustration.png',
    alt: '',
    beschreibung: 'Mobiler Header-Bild Einsparrechner-Popup',
    quelle: 'Canva Pro',
    kiGeneriert: false,
  },
  'praxis-firmenwagen': {
    datei: 'praxis-firmenwagen.png',
    alt: 'Firmenwagen für den Vertrieb',
    beschreibung: 'Praxisbeispiel Firmenwagen – Startseite',
    quelle: 'Canva Pro',
    kiGeneriert: false,
  },
  'praxis-bewehrungsstahl': {
    datei: 'praxis-bewehrungsstahl.png',
    alt: 'Bewehrungsstahl auf einer Baustelle',
    beschreibung: 'Praxisbeispiel Bewehrungsstahl – Startseite',
    quelle: 'Canva Pro',
    kiGeneriert: false,
  },

  // --- Silber-Unternehmenszertifikat (Siegel-Band, Start- und Franchise-Seite) ---
  'silber-zertifikat': {
    datei: 'silber-zertifikat.png',
    alt: 'Siegel: Silber-Unternehmenszertifikat des UnternehmerCircle-Verbands Österreich',
    beschreibung: 'Silber-Unternehmenszertifikat des UnternehmerCircle-Verbands Österreich',
    quelle: 'UnternehmerCircle-Verband',
    kiGeneriert: false,
  },

  // --- Schirmherrschaften des UnternehmerCircle-Verbands (Franchise-Seite) ---
  schirmHorvath: {
    datei: 'schirm-horvath.png',
    alt: 'Porträt Sascha Horvath',
    beschreibung: 'Schirmherrschaft: Porträt Sascha Horvath',
    quelle: 'UnternehmerCircle-Verband',
    kiGeneriert: false,
  },
  schirmRosinger: {
    datei: 'schirm-rosinger.png',
    alt: 'Porträt Alexandra Rosinger',
    beschreibung: 'Schirmherrschaft: Porträt Alexandra Rosinger',
    quelle: 'UnternehmerCircle-Verband',
    kiGeneriert: false,
  },
  schirmStrache: {
    datei: 'schirm-strache.png',
    alt: 'Porträt Heinz-Christian Strache',
    beschreibung: 'Schirmherrschaft: Porträt Heinz-Christian Strache',
    quelle: 'UnternehmerCircle-Verband',
    kiGeneriert: false,
  },
  schirmDoenmez: {
    datei: 'schirm-doenmez.png',
    alt: 'Porträt Efgani Dönmez',
    beschreibung: 'Schirmherrschaft: Porträt Efgani Dönmez',
    quelle: 'UnternehmerCircle-Verband',
    kiGeneriert: false,
  },
  schirmKaltenborn: {
    datei: 'schirm-kaltenborn.png',
    alt: 'Porträt Monisha Kaltenborn',
    beschreibung: 'Schirmherrschaft: Porträt Monisha Kaltenborn',
    quelle: 'UnternehmerCircle-Verband',
    kiGeneriert: false,
  },
  schirmFischl: {
    datei: 'schirm-fischl.png',
    alt: 'Porträt Harald Fischl',
    beschreibung: 'Schirmherrschaft: Porträt Harald Fischl',
    quelle: 'UnternehmerCircle-Verband',
    kiGeneriert: false,
  },
  schirmGlawischnig: {
    datei: 'schirm-glawischnig.png',
    alt: 'Porträt Dr. Eva Glawischnig',
    beschreibung: 'Schirmherrschaft: Porträt Dr. Eva Glawischnig',
    quelle: 'UnternehmerCircle-Verband',
    kiGeneriert: false,
  },
  schirmSchnabl: {
    datei: 'schirm-schnabl.png',
    alt: 'Porträt Franz Schnabl',
    beschreibung: 'Schirmherrschaft: Porträt Franz Schnabl',
    quelle: 'UnternehmerCircle-Verband',
    kiGeneriert: false,
  },
} as const satisfies Record<string, BildEintrag>;

export type BildKey = keyof typeof BILDER;

/** Liefert den Manifest-Eintrag zu einem Schlüssel, mit klarer Fehlermeldung bei Tippfehlern. */
export function getBild(eintrag: BildKey): BildEintrag {
  const bild = BILDER[eintrag];
  if (!bild) {
    throw new Error(`Kein Bild-Manifest-Eintrag für "${eintrag}" in src/config/bilder.ts gefunden.`);
  }
  return bild;
}

/** Bekannte Lizenz-/Rechte-Hinweise pro Quelle für die Bildquellen-Auflistung im Impressum. */
export const BILDQUELLEN_LIZENZ: Record<string, string> = {
  Canva: 'Canva-Inhaltslizenz',
  'Canva Pro': 'Nutzungsrechte Canva Pro',
};
