# ============ METIER 25 : comparaison de deux photos (OpenCV) ============
# Usage : python comparer_photos.py photo_avant photo_apres image_sortie.jpg
# Resultat (JSON) : pourcentage de similarite + nombre de zones modifiees (entourees en rouge)
# Methode : 1) on ALIGNE la photo apres sur la photo avant  2) on ne regarde QUE la peau
#           3) on compare la ROUGEUR (boutons, rougeurs, cicatrices), pas la structure du fond
import sys

import cv2
import numpy as np

from outils import lire_image, repondre

LARGEUR = 640          # on travaille sur des images de 640 px de large
SEUIL_ZONE = 0.6       # une zone est "modifiee" si la rougeur change de plus de 0.6 ecart (unite robuste) : baisse = plus sensible
AIRE_MIN = 0.002       # on ignore les taches de moins de 0.2 % de l'image (bruit)


def aligner(a, b):
    """Recale la photo b sur la photo a (translation / rotation / zoom legers) avec ECC.
    Retourne (b_alignee, masque_valide). Si l'alignement echoue, on garde b telle quelle."""
    ga = cv2.GaussianBlur(cv2.cvtColor(a, cv2.COLOR_BGR2GRAY), (5, 5), 0).astype(np.float32)
    gb = cv2.GaussianBlur(cv2.cvtColor(b, cv2.COLOR_BGR2GRAY), (5, 5), 0).astype(np.float32)
    h, w = ga.shape
    valide = np.full((h, w), 255, np.uint8)
    try:
        warp = np.eye(2, 3, dtype=np.float32)
        criteres = (cv2.TERM_CRITERIA_EPS | cv2.TERM_CRITERIA_COUNT, 200, 1e-5)
        _, warp = cv2.findTransformECC(ga, gb, warp, cv2.MOTION_AFFINE, criteres, None, 5)
        drapeaux = cv2.INTER_LINEAR + cv2.WARP_INVERSE_MAP
        b = cv2.warpAffine(b, warp, (w, h), flags=drapeaux, borderMode=cv2.BORDER_REFLECT)
        valide = cv2.warpAffine(valide, warp, (w, h), flags=drapeaux)
        valide = cv2.erode((valide > 250).astype(np.uint8) * 255, np.ones((41, 41), np.uint8))
    except cv2.error:
        pass
    return b, valide


def masque_peau(img):
    """Pixels de peau (plage classique en YCrCb), nettoyes : on ignore fond, vetements, cheveux."""
    ycc = cv2.cvtColor(img, cv2.COLOR_BGR2YCrCb)
    peau = cv2.inRange(ycc, (40, 135, 85), (255, 180, 135))
    peau = cv2.morphologyEx(peau, cv2.MORPH_OPEN, np.ones((5, 5), np.uint8))
    peau = cv2.morphologyEx(peau, cv2.MORPH_CLOSE, np.ones((15, 15), np.uint8))
    return peau


def carte_rougeur(img, peau):
    """Rougeur de chaque pixel (canal 'a' de Lab), recentree par rapport a la peau de la photo.
    MEDIANE et MAD : robuste, donc une photo plus claire ou plus chaude que l'autre ne fausse rien."""
    lab = cv2.cvtColor(img, cv2.COLOR_BGR2LAB).astype(np.float32)
    rouge = cv2.GaussianBlur(lab[:, :, 1], (0, 0), 2.5)
    valeurs = rouge[peau > 0]
    mediane = np.median(valeurs)
    ecart = np.median(np.abs(valeurs - mediane)) * 1.4826 or 1.0
    return (rouge - mediane) / ecart


def main():
    if len(sys.argv) != 4:
        repondre({"erreur": "Usage : comparer_photos.py photo_avant photo_apres sortie.jpg"})
        return
    chemin_a, chemin_b, sortie = sys.argv[1:4]

    a = lire_image(chemin_a)
    b = lire_image(chemin_b)

    # meme taille pour les deux (celle de la photo "avant")
    hauteur = int(a.shape[0] * LARGEUR / a.shape[1])
    ratio_a = a.shape[1] / a.shape[0]
    ratio_b = b.shape[1] / b.shape[0]
    a = cv2.resize(a, (LARGEUR, hauteur), interpolation=cv2.INTER_AREA)
    b = cv2.resize(b, (LARGEUR, hauteur), interpolation=cv2.INTER_AREA)

    # 1) alignement : le visage doit etre au meme endroit sur les deux photos
    b, valide = aligner(a, b)

    # 2) zone de comparaison = peau visible sur les DEUX photos (et dans l'image alignee)
    peau = cv2.bitwise_and(masque_peau(a), masque_peau(b))
    peau = cv2.bitwise_and(peau, valide)
    peau = cv2.erode(peau, np.ones((9, 9), np.uint8))          # on s'eloigne des bords (cheveux, levres)
    m = 20                                                     # bande de 20 px ignoree sur le pourtour de l'image
    peau[:m, :] = 0
    peau[-m:, :] = 0
    peau[:, :m] = 0
    peau[:, -m:] = 0
    if cv2.countNonZero(peau) < 0.02 * peau.size:
        raise ValueError("Peau non detectee : utilisez des photos du visage ou de la zone de peau.")

    # 3) difference de rougeur, uniquement sur la peau
    ecart = np.abs(carte_rougeur(a, peau) - carte_rougeur(b, peau))
    ecart[peau == 0] = 0

    # similarite = 100 % si la peau est identique ; baisse avec l'ecart moyen de rougeur
    moyenne = float(ecart[peau > 0].mean())
    similarite = float(np.clip(1 - moyenne / 1.5, 0, 1)) * 100

    # zones modifiees = endroits ou la rougeur a vraiment change
    masque = (ecart > SEUIL_ZONE).astype(np.uint8) * 255
    masque = cv2.morphologyEx(masque, cv2.MORPH_OPEN, np.ones((5, 5), np.uint8))
    masque = cv2.morphologyEx(masque, cv2.MORPH_CLOSE, np.ones((21, 21), np.uint8))
    contours = cv2.findContours(masque, cv2.RETR_EXTERNAL, cv2.CHAIN_APPROX_SIMPLE)[-2]
    aire_min = AIRE_MIN * a.shape[0] * a.shape[1]
    contours = sorted([c for c in contours if cv2.contourArea(c) >= aire_min],
                      key=cv2.contourArea, reverse=True)[:15]

    annotee = b.copy()
    for c in contours:
        x, y, w, h = cv2.boundingRect(c)
        cv2.rectangle(annotee, (x, y), (x + w, y + h), (0, 0, 255), 3)   # rouge (BGR)

    # image de sortie : avant a gauche, apres (alignee, avec les zones en rouge) a droite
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