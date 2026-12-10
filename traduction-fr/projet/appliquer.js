#!/usr/bin/env node
/*
 * ---------------------------------------------------------------------------
 *  Traduction française — application du dictionnaire
 * ---------------------------------------------------------------------------
 *  Applique les paires [anglais, français] de dictionnaire/*.js sur une copie
 *  des sources du panel (avec le thème Nocturne déjà en place), puis copie
 *  les fichiers de nouveaux-fichiers/ (fichiers de langue, aides…).
 *
 *  Usage :  node appliquer.js /chemin/vers/le/panel [--verifier]
 *
 *  - Chaque texte anglais est remplacé par sa traduction (toutes les
 *    occurrences du fichier).
 *  - Si la traduction est déjà en place, la paire est comptée comme « déjà
 *    présente » : le script peut donc être relancé sans risque, y compris
 *    pour les paires dont la traduction reprend le texte d'origine (ajout
 *    d'un import, par exemple).
 *  - Si ni l'un ni l'autre n'est trouvé (fichier modifié par une mise à jour
 *    de Pterodactyl), le script le signale et s'arrête avec un code d'erreur :
 *    rien n'est traduit « à moitié » sans que tu le saches.
 *  - --verifier : n'écrit rien, affiche seulement le bilan.
 * ---------------------------------------------------------------------------
 */
const fs = require('fs');
const path = require('path');

const panelDir = process.argv[2];
const dryRun = process.argv.includes('--verifier');
if (!panelDir || !fs.existsSync(path.join(panelDir, 'resources'))) {
    console.error('Usage : node appliquer.js /chemin/vers/le/panel [--verifier]');
    process.exit(2);
}

// --- 1. Dictionnaire -------------------------------------------------------
const dictDir = path.join(__dirname, 'dictionnaire');
const dictionary = {};
// Les fichiers commençant par « _ » sont des aides partagées, pas des dictionnaires.
for (const file of fs.readdirSync(dictDir).filter((f) => f.endsWith('.js') && !f.startsWith('_')).sort()) {
    const part = require(path.join(dictDir, file));
    for (const [target, pairs] of Object.entries(part)) {
        dictionary[target] = (dictionary[target] || []).concat(pairs);
    }
}

let applied = 0;
let already = 0;
const problems = [];

// Mode « ligne entière » (aide ligne() de _outils.js) : compare des lignes sans
// leur indentation et remplace le bloc en gardant l'indentation de sa 1re ligne.
const findBlock = (lines, wanted, from) => {
    for (let i = from; i + wanted.length <= lines.length; i++) {
        if (wanted.every((line, k) => lines[i + k].trim() === line)) return i;
    }
    return -1;
};
const replaceLines = (text, en, fr) => {
    const lines = text.split('\n');
    const enLines = en.split('\n').map((l) => l.trim());
    const frLines = fr.split('\n').map((l) => l.trim());
    let count = 0;
    for (let i = findBlock(lines, enLines, 0); i >= 0; i = findBlock(lines, enLines, i + frLines.length)) {
        const indent = lines[i].match(/^\s*/)[0];
        lines.splice(i, enLines.length, ...frLines.map((l) => (l ? indent + l : '')));
        count++;
    }
    return { text: lines.join('\n'), count };
};
const hasLines = (text, wanted) => findBlock(text.split('\n'), wanted.split('\n').map((l) => l.trim()), 0) >= 0;

for (const [target, pairs] of Object.entries(dictionary)) {
    const file = path.join(panelDir, target);
    if (!fs.existsSync(file)) {
        problems.push(`${target} : fichier introuvable`);
        continue;
    }
    const original = fs.readFileSync(file, 'utf8');
    let text = original.replace(/\r\n/g, '\n');
    for (const pair of pairs) {
        if (pair && pair.ligne) {
            const { en, fr } = pair;
            const trimmedLines = (s) => s.split('\n').map((l) => l.trim());
            // Traduction qui reprend la ligne d'origine (ajout d'une ligne) : déjà faite ?
            if (findBlock(trimmedLines(fr), trimmedLines(en), 0) >= 0 && hasLines(text, fr)) {
                already++;
                continue;
            }
            const result = replaceLines(text, en, fr);
            if (result.count) {
                text = result.text;
                applied++;
            } else if (hasLines(text, fr)) {
                already++;
            } else {
                problems.push(`${target} : ligne introuvable → ${JSON.stringify(en.length > 90 ? en.slice(0, 90) + '…' : en)}`);
            }
            continue;
        }
        const [en, fr] = pair;
        if (typeof en !== 'string' || typeof fr !== 'string' || !en || en === fr) {
            problems.push(`${target} : paire invalide ${JSON.stringify(pair)}`);
            continue;
        }
        if (fr.includes(en) && text.includes(fr)) {
            already++;
        } else if (text.includes(en)) {
            text = text.split(en).join(fr);
            applied++;
        } else if (text.includes(fr)) {
            already++;
        } else {
            problems.push(`${target} : texte introuvable → ${JSON.stringify(en.length > 90 ? en.slice(0, 90) + '…' : en)}`);
        }
    }
    if (!dryRun && text !== original) {
        fs.writeFileSync(file, text);
    }
}

// --- 2. Nouveaux fichiers --------------------------------------------------
const newDir = path.join(__dirname, 'nouveaux-fichiers');
const listFiles = (dir) =>
    fs.existsSync(dir)
        ? fs.readdirSync(dir, { withFileTypes: true }).flatMap((entry) => {
              const full = path.join(dir, entry.name);
              return entry.isDirectory() ? listFiles(full) : [full];
          })
        : [];

let added = 0;
let unchanged = 0;
for (const source of listFiles(newDir)) {
    const relative = path.relative(newDir, source);
    const target = path.join(panelDir, relative);
    const content = fs.readFileSync(source);
    if (fs.existsSync(target) && fs.readFileSync(target).equals(content)) {
        unchanged++;
        continue;
    }
    added++;
    if (!dryRun) {
        fs.mkdirSync(path.dirname(target), { recursive: true });
        fs.writeFileSync(target, content);
    }
}

// --- Bilan -----------------------------------------------------------------
console.log(`Fichiers : ${Object.keys(dictionary).length} · traductions appliquées : ${applied} · déjà présentes : ${already}`);
console.log(`Nouveaux fichiers : ${added} à copier · ${unchanged} déjà à jour`);
if (problems.length) {
    console.error(`\n${problems.length} problème(s) :`);
    for (const p of problems) console.error('  - ' + p);
    process.exit(1);
}
console.log(dryRun ? 'Vérification OK (aucun fichier modifié).' : 'Traduction appliquée.');
