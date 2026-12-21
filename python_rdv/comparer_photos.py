# ============ METIER 25 : comparaison de deux photos (OpenCV) ============
# Usage : python comparer_photos.py photo_avant photo_apres image_sortie.jpg
# Resultat (JSON) : pourcentage de similarite + nombre de zones modifiees (entourees en rouge)
import sys

import cv2
import numpy as np

from outils import lire_image, repondre

LARGEUR = 640          # on travaille sur des images de 640 px de large
SEUIL_ZONE = 0.55      # une zone est "modifiee" si sa similarite locale est sous ce seuil
AIRE_MIN = 0.003       # on ignore les taches de moins de 0.3 % de l'image (bruit)


def normaliser(gris):
    """Reduit l'effet de l'eclairage (une photo plus claire que l'autre).
    On utilise la MEDIANE et l'ecart median (MAD) : une tache ajoutee sur la peau ne fausse pas la correction."""
    g = gris.astype(np.float64)
    mediane = np.median(g)
    ecart = np.median(np.abs(g - mediane)) * 1.4826 or 1.0
    g = (g - mediane) / ecart * 40 + 128
    return np.clip(g, 0, 255)


def carte_ssim(a, b):
    """SSIM (similarite structurelle) pixel par pixel : 1 = identique, 0 = tres different."""
    c1, c2 = (0.01 * 255) ** 2, (0.03 * 255) ** 2
    flou = lambda x: cv2.GaussianBlur(x, (11, 11), 1.5)
    mu_a, mu_b = flou(a), flou(b)
    sig_a = flou(a * a) - mu_a * mu_a
    sig_b = flou(b * b) - mu_b * mu_b
    sig_ab = flou(a * b) - mu_a * mu_b
    return ((2 * mu_a * mu_b + c1) * (2 * sig_ab + c2)) / ((mu_a ** 2 + mu_b ** 2 + c1) * (sig_a + sig_b + c2))


def main():
    if len(sys.argv) != 4:
        repondre({"erreur": "Usage : comparer_photos.py photo_avant photo_apres sortie.jpg"})
        return
    chemin_a, chemin_b, sortie = sys.argv[1:4]

    a = lire_image(chemin_a)
    b = lire_image(chemin_b)

    # meme taille pour les deux (celle de la photo "avant")
    hauteur = int(a.shape[0] * LARGEUR / a.shape[1])
    a = cv2.resize(a, (LARGEUR, hauteur), interpolation=cv2.INTER_AREA)
    ratio_a = a.shape[1] / a.shape[0]
    ratio_b = b.shape[1] / b.shape[0]
    b = cv2.resize(b, (LARGEUR, hauteur), interpolation=cv2.INTER_AREA)

    gris_a = normaliser(cv2.cvtColor(a, cv2.COLOR_BGR2GRAY))
    gris_b = normaliser(cv2.cvtColor(b, cv2.COLOR_BGR2GRAY))
    carte = carte_ssim(gris_a, gris_b)

    similarite = float(np.clip(carte.mean(), 0, 1)) * 100

    # zones modifiees = endroits ou la similarite locale est faible
    masque = (carte < SEUIL_ZONE).astype(np.uint8) * 255
    masque = cv2.morphologyEx(masque, cv2.MORPH_CLOSE, np.ones((15, 15), np.uint8))
    masque = cv2.dilate(masque, np.ones((9, 9), np.uint8))
    trouves = cv2.findContours(masque, cv2.RETR_EXTERNAL, cv2.CHAIN_APPROX_SIMPLE)
    contours = trouves[-2]                       # compatible OpenCV 3 et 4
    aire_min = AIRE_MIN * a.shape[0] * a.shape[1]
    contours = sorted([c for c in contours if cv2.contourArea(c) >= aire_min],
                      key=cv2.contourArea, reverse=True)[:15]

    annotee = b.copy()
    for c in contours:
        x, y, w, h = cv2.boundingRect(c)
        cv2.rectangle(annotee, (x, y), (x + w, y + h), (0, 0, 255), 3)   # rouge (BGR)

    # image de sortie : avant a gauche, apres (avec les zones en rouge) a droite
    cv2.imwrite(sortie, np.hstack([a, annotee]), [cv2.IMWRITE_JPEG_QUALITY, 85])

    resultat = {"similarite": round(similarite, 1), "zones": len(contours), "image": sortie}
    if abs(ratio_a - ratio_b) / ratio_a > 0.15:
        resultat["avertissement"] = "Les deux photos n'ont pas le meme format : comparaison approximative."
    repondre(resultat)


if __name__ == "__main__":
    try:
        main()
    except Exception as e:                       # PHP recoit toujours un JSON, meme en cas d'erreur
        repondre({"erreur": str(e)})