/**
 * Schirmherrschaften des UnternehmerCircle-Verbands.
 * Franchise-Seite, Abschnitt „Getragen von starken Partnern".
 *
 * Personen, Funktionen und Kurzsätze stammen vom Verband (über Peter freigegeben,
 * 08.12.2026) und werden WORTGLEICH übernommen – nichts umformulieren, nichts
 * dazuerfinden. Gleiche acht Schirmherrschaften wie auf 123pflege.at/franchise;
 * die Kopf-Werte (fokusX / zoom / kopfOben) sind dort bereits von Hand nachgezogen
 * und für dieselben 655×676-px-Freisteller gültig. Reihenfolge wie im Prospekt.
 */
export interface Schirmherr {
  /** Dateiname unter src/assets/, z. B. 'schirm-horvath.png' */
  datei: string;
  name: string;
  funktion: string;
  /** Ein Satz. Wortgleich aus der Quelle, nichts dazuerfinden. */
  kurz: string;
  /** Waagrechte Kopfmitte in % der Bildbreite */
  fokusX: number;
  /** Vergrößerung für gleich große Köpfe (1 = Originalgröße) */
  zoom: number;
  /** Oberkante des Kopfes in % der Bildhöhe */
  kopfOben: number;
  /** Nur wenn der Alt-Text nicht „Porträt <Name>" lauten soll */
  alt?: string;
}

export const SCHIRMHERREN: Schirmherr[] = [
  {
    datei: 'schirm-horvath.png',
    name: 'Sascha Horvath',
    funktion: 'Unternehmer, Geschäftsführer, Wirtschaftsjurist',
    kurz: 'Sascha Horvath ist Unternehmer und Geschäftsführer mit fundiertem Hintergrund in Wirtschaftsrecht, General Management und strategischer Unternehmensführung.',
    fokusX: 55.8,
    zoom: 1.25,
    kopfOben: 8.9,
  },
  {
    datei: 'schirm-rosinger.png',
    name: 'Alexandra Rosinger',
    funktion: 'Aufsichtsratsvorsitzende, Unternehmerin',
    kurz: 'Alexandra Rosinger zählt mit mehr als 20 kumulierten Mandatsjahren als Aufsichtsratsvorsitzende zu den erfahrensten Aufsichtsrätinnen im KMU-Wachstumsmarkt der Wiener Börse.',
    fokusX: 55,
    zoom: 1.22,
    kopfOben: 5.8,
  },
  {
    datei: 'schirm-strache.png',
    name: 'Heinz-Christian Strache',
    funktion: 'Unternehmer, Unternehmensberater, Vortragender',
    kurz: 'Heinz-Christian Strache ist nach seiner langjährigen politischen Tätigkeit als FPÖ-Bundesparteiobmann und Vizekanzler der Republik Österreich heute als Unternehmer, Unternehmensberater und Vortragender tätig.',
    fokusX: 49.8,
    // Gegenüber 123pflege (0,95) einen Schritt hochgezogen: schmalste Silhouette,
    // wirkte am Handy etwas klein. Bringt die Kopf-Spanne auf allen Breiten unter 18 %.
    zoom: 1.05,
    kopfOben: 7.0,
  },
  {
    datei: 'schirm-doenmez.png',
    name: 'Efgani Dönmez',
    funktion: 'Sozialarbeiter, Mediator, Unternehmensberater',
    kurz: 'Efgani Dönmez ist Sozialarbeiter, Mediator und Unternehmensberater mit langjähriger Erfahrung an der Schnittstelle von Wirtschaft, Gesellschaft und Integration.',
    fokusX: 43.7,
    zoom: 1.12,
    kopfOben: 5.3,
  },
  {
    datei: 'schirm-kaltenborn.png',
    name: 'Monisha Kaltenborn',
    funktion: 'Juristin, Top-Managerin, internationale Führungspersönlichkeit',
    kurz: 'Monisha Kaltenborn führte als CEO und Team Principal des Sauber Formel-1-Teams als erste Frau in dieser Rolle ein Formel-1-Team und verfügt über langjährige Erfahrung in strategischer Unternehmensführung und Krisenmanagement.',
    fokusX: 40,
    zoom: 1.25,
    kopfOben: 7.0,
  },
  {
    datei: 'schirm-fischl.png',
    name: 'Harald Fischl',
    funktion: 'Unternehmer, CEO, Führungspersönlichkeit im Gesundheits- und Sozialbereich',
    kurz: 'Harald Fischl ist Unternehmer, CEO der Fischl Holding und Gründer der Kräutergartengruppe, einem der etablierten privaten Pflegeheimbetreiber Österreichs.',
    fokusX: 49.4,
    zoom: 1.08,
    kopfOben: 6.5,
  },
  {
    datei: 'schirm-glawischnig.png',
    name: 'Dr. Eva Glawischnig',
    funktion: 'Juristin, Führungspersönlichkeit, Expertin für Nachhaltigkeit',
    kurz: 'Dr. Eva Glawischnig ist Juristin und eine der prägenden Persönlichkeiten der österreichischen Umwelt- und Nachhaltigkeitspolitik der vergangenen Jahrzehnte.',
    fokusX: 48.9,
    zoom: 0.92,
    kopfOben: 8.6,
  },
  {
    datei: 'schirm-schnabl.png',
    name: 'Franz Schnabl',
    funktion: 'Führungspersönlichkeit für Sicherheit, Organisation & Krisenmanagement',
    kurz: 'Franz Schnabl ist eine erfahrene Führungspersönlichkeit mit langjähriger Verantwortung in Exekutive, Wirtschaft, Zivilgesellschaft und öffentlicher Verwaltung.',
    fokusX: 49.8,
    zoom: 0.9,
    kopfOben: 10.4,
  },
];

/** Unterüberschrift des Abschnitts. */
export const SCHIRM_TITEL = 'Getragen von starken Partnern';

/** Einleitungssatz über dem Raster (Wortlaut Verband, auf 123Vorteilswelt angepasst). */
export const SCHIRM_EINLEITUNG =
  'Der UnternehmerCircle-Verband mit seinen namhaften Schirmherrschaften aus Politik und Wirtschaft unterstützt das Franchise-System 123Vorteilswelt.';
