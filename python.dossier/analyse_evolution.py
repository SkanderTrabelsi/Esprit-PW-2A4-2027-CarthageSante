
import json
import sys
from statistics import median


def analyser_evolution(donnees):
    parametres = [
        "poids",
        "tension_systolique",
        "tension_diastolique",
        "glycemie",
        "frequence_cardiaque"
    ]

    resultats = {}

    for parametre in parametres:
        valeurs = [
            ligne[parametre]
            for ligne in donnees
            if ligne.get(parametre) is not None
        ]

        if len(valeurs) < 2:
            resultats[parametre] = {
                "tendance": "donnees_insuffisantes",
                "variation": None
            }
            continue

        premiere_valeur = valeurs[0]
        derniere_valeur = valeurs[-1]
        variation = derniere_valeur - premiere_valeur

        if variation > 0:
            tendance = "hausse"
        elif variation < 0:
            tendance = "baisse"
        else:
            tendance = "stable"

        resultats[parametre] = {
            "premiere_valeur": premiere_valeur,
            "derniere_valeur": derniere_valeur,
            "variation": round(variation, 2),
            "tendance": tendance
        }

    return resultats


# Détection statistique des variations inhabituelles
def detecter_variations_inhabituelles(donnees):

    parametres = [
        "poids",
        "tension_systolique",
        "tension_diastolique",
        "glycemie",
        "frequence_cardiaque"
    ]

    alertes = {}

    for parametre in parametres:

        valeurs = [
            ligne[parametre]
            for ligne in donnees
            if ligne.get(parametre) is not None
        ]

        # Il faut au moins 6 mesures pour comparer
        if len(valeurs) < 6:
            alertes[parametre] = {
                "statut": "historique_insuffisant",
                "variation_recente": None
            }
            continue

        # Calculer les variations entre mesures successives
        variations = [
            valeurs[i] - valeurs[i - 1]
            for i in range(1, len(valeurs))
        ]

        variations_precedentes = variations[:-1]
        variation_recente = variations[-1]

        # Calculer la médiane des variations précédentes
        reference = median(variations_precedentes)

        # Calculer la déviation absolue médiane (MAD)
        ecarts = [
            abs(v - reference)
            for v in variations_precedentes
        ]

        mad = median(ecarts)

        # Comparer la dernière variation à l'historique
        seuil = 3 * 1.4826 * mad

        inhabituelle = abs(variation_recente - reference) > seuil

        alertes[parametre] = {
            "statut": (
                "variation_inhabituelle"
                if inhabituelle
                else "variation_habituelle"
            ),
            "variation_recente": round(variation_recente, 2),
            "variation_reference": round(reference, 2)
        }

    return alertes


if __name__ == "__main__":
    try:
        donnees = json.load(sys.stdin)

        resultat = {
            "evolution": analyser_evolution(donnees),
            "alertes": detecter_variations_inhabituelles(donnees)
        }

        print(json.dumps(resultat, ensure_ascii=False))

    except Exception as erreur:
        print(json.dumps({"erreur": str(erreur)}, ensure_ascii=False))
