# ============ OUTILS PARTAGES (OpenCV + numpy) ============
# Utilises par comparer_photos.py (metier 25) et doublon_document.py (metier 26)
import json
import sys

import cv2
import numpy as np


def repondre(donnees):
    """Affiche le resultat en JSON (ASCII) : c'est ce que PHP va lire."""
    print(json.dumps(donnees, ensure_ascii=True))


def lire_image(chemin):
    """Lit une image (JPG/PNG). np.fromfile marche aussi avec des chemins Windows contenant des accents."""
    octets = np.fromfile(chemin, dtype=np.uint8)
    image = cv2.imdecode(octets, cv2.IMREAD_COLOR)
    if image is None:
        raise ValueError("Image illisible : " + chemin)
    return image


def empreinte(image):
    """Empreinte perceptuelle (pHash) : 64 bits qui decrivent l'allure generale de l'image.
    Deux images presque identiques (recompressees, redimensionnees) ont presque la meme empreinte."""
    gris = cv2.cvtColor(image, cv2.COLOR_BGR2GRAY)
    petit = cv2.resize(gris, (32, 32), interpolation=cv2.INTER_AREA).astype(np.float32)
    dct = cv2.dct(petit)[:8, :8]                 # les 8x8 plus basses frequences
    valeurs = dct.flatten()
    mediane = np.median(valeurs[1:])             # on ignore la 1re valeur (luminosite moyenne)
    return valeurs > mediane


def distance(h1, h2):
    """Distance de Hamming : nombre de bits differents (0 = identiques, 64 = tout different)."""
    return int(np.count_nonzero(h1 != h2))