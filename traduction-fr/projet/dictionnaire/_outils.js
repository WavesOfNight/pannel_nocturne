// Aides partagées par les dictionnaires (ce fichier n'est pas un dictionnaire).

/**
 * Traduit une ou plusieurs lignes entières, comparées sans leur indentation.
 * Plusieurs lignes : les séparer par « \n » ; la traduction peut en compter un
 * nombre différent, chacune reprend l'indentation de la première ligne d'origine.
 */
const ligne = (en, fr) => ({ ligne: true, en, fr });

module.exports = { ligne };
