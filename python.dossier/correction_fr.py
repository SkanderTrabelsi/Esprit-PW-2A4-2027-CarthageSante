
import sys
import json
from pygrammalecte import grammalecte_text
from grammalecte.graphspell.spellchecker import SpellChecker

correcteur_orthographique = SpellChecker("fr")


def corriger_texte(texte):
    erreurs = []
    # Détection simple de "a" au lieu de "à"
    import re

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
  

        suggestions = getattr(erreur, "suggestions", [])
        type_erreur = getattr(erreur, "type", "autre")

        if "Mot inconnu" in erreur.message and not suggestions:
            mot = texte[erreur.start:erreur.end]
            suggestions = list(correcteur_orthographique.suggest(mot))

            if suggestions and isinstance(suggestions[0], list):
                suggestions = suggestions[0]

        debut = erreur.start
        fin = erreur.end

        erreurs.append({
            "ligne": erreur.line,
            "debut": debut,
            "fin": fin,
            "message": erreur.message,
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