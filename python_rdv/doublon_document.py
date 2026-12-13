# ============ METIER 26 : detection de doublons (hash perceptuel) ============
# Usage : python doublon_document.py nouvelle_image image1 image2 ...
# Resultat (JSON) : l'image existante la plus proche (index dans la liste) et sa distance
import sys

from outils import distance, empreinte, lire_image, repondre

SEUIL = 10     # distance maximale (sur 64 bits) pour dire "c'est le meme document"


def main():
    if len(sys.argv) < 3:
        repondre({"erreur": "Usage : doublon_document.py nouvelle_image image1 [image2 ...]"})
        return
    nouveau = empreinte(lire_image(sys.argv[1]))

    meilleur_index, meilleure = None, 65
    for i, chemin in enumerate(sys.argv[2:]):
        try:
            d = distance(nouveau, empreinte(lire_image(chemin)))
        except Exception:
            continue                              # fichier illisible : on l'ignore
        if d < meilleure:
            meilleur_index, meilleure = i, d

    if meilleur_index is None:
        repondre({"doublon": False})
    else:
        repondre({"doublon": meilleure <= SEUIL, "index": meilleur_index,
                  "distance": meilleure, "seuil": SEUIL})


if __name__ == "__main__":
    try:
        main()
    except Exception as e:
        repondre({"erreur": str(e)})