import json
import re
import sys
from pygrammalecte import grammalecte_text
from spellchecker import SpellChecker

_SPELL_FR = SpellChecker(language="fr")

def _suggestions_fr(mot: str, limite: int = 8) -> list[str]:
    nettoye = re.sub(r"[^A-Za-zÀ-ÿ'-]", "", mot).lower()
    if not nettoye:
        return []
    candidats = _SPELL_FR.candidates(nettoye) or set()
    return sorted(
        candidats,
        key=lambda c: (0 if c.startswith(nettoye[:2]) else 1, len(c), c),
    )[:limite]

def corriger_texte(texte):
    erreurs = []

    for match in re.finditer(r"\ba\b(?=\s+(?:mal|la|le|les|tête|maison|l'école))", texte, re.IGNORECASE):
        debut = match.start()
        fin = match.end()

        erreurs.append({
            "ligne": texte.count("\n", 0, debut) + 1,
            "debut": debut,
            "fin": fin,
            "message": 'Confusion possible : "a" au lieu de "à".',
            "type": "grammaire",
            "mot_detecte": "a",
            "position_debut": debut,
            "suggestions": ["à"]
        })

    for erreur in grammalecte_text(texte):
        suggestions = getattr(erreur, "suggestions", None)
        if not isinstance(suggestions, list):
            suggestions = [] if suggestions is None else [suggestions]

        type_erreur = getattr(erreur, "type", "autre")
        debut = getattr(erreur, "start", 0)
        fin = getattr(erreur, "end", 0)
        ligne = getattr(erreur, "line", texte.count("\n", 0, debut) + 1)
        if not suggestions:
            suggestions = _suggestions_fr(texte[debut:fin])

        erreurs.append({
            "ligne": ligne,
            "debut": debut,
            "fin": fin,
            "message": getattr(erreur, "message", ""),
            "type": type_erreur,
            "mot_detecte": texte[debut:fin],
            "position_debut": debut,
            "suggestions": suggestions
        })

    return erreurs
def main():
    try:
        sys.stdin.reconfigure(encoding="utf-8")
        donnees = json.load(sys.stdin)
        texte = donnees.get("text", "")

        if not isinstance(texte, str):
            raise ValueError("Le texte doit être une chaîne.")

        if not texte.strip():
            raise ValueError("Le texte est vide.")

        erreurs = corriger_texte(texte)

        resultat = {
            "success": True,
            "texte_original": texte,
            "erreurs": erreurs
        }

        sys.stdout.reconfigure(encoding="utf-8")
        print(json.dumps(resultat, ensure_ascii=False))

    except Exception as erreur:
        sys.stdout.reconfigure(encoding="utf-8")
        print(json.dumps({
            "success": False,
            "error": str(erreur)
        }, ensure_ascii=False))
        sys.exit(1)


if __name__ == "__main__":
    main()