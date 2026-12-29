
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

    # Seuils de variation à vérifier par paramètre
    seuils = {
        "poids": 5,
        "tension_systolique": 20,
        "tension_diastolique": 15,
        "glycemie": 0.3,
        "frequence_cardiaque": 20
    }

    for parametre in parametres:

        valeurs = [
            ligne[parametre]
            for ligne in donnees
            if ligne.get(parametre) is not None
        ]

        # Il faut au moins 2 mesures
        if len(valeurs) < 2:
            alertes[parametre] = {
                "statut": "historique_insuffisant",
                "variation_recente": None
            }
            continue

        # Comparer les deux dernières mesures
        ancienne_valeur = valeurs[-2]
        derniere_valeur = valeurs[-1]

        variation = derniere_valeur - ancienne_valeur

        inhabituelle = abs(variation) >= seuils[parametre]

        alertes[parametre] = {
            "statut": (
                "variation_inhabituelle"
                if inhabituelle
                else "variation_habituelle"
            ),
            "ancienne_valeur": ancienne_valeur,
            "derniere_valeur": derniere_valeur,
            "variation_recente": round(variation, 2)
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
