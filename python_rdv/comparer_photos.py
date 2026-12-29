# ============ METIER 25 : comparaison de deux photos (OpenCV) - version 3 ============
# Usage : python comparer_photos.py photo_avant photo_apres image_sortie.jpg
# Resultat (JSON) : similarite, nombre de zones modifiees, zones ameliorees / aggravees, evolution de la rougeur (%)
# Methode : 1) ALIGNER la photo apres (points ORB puis affinage ECC)  2) ne garder que la PEAU
#           3) mesurer la ROUGEUR LOCALE (une lesion = un point plus rouge que la peau autour)
#           4) comparer : VERT = zone qui s'est amelioree, ROUGE = zone qui s'est aggravee / nouvelle
import sys

import cv2
import numpy as np

from outils import lire_image, repondre

LARGEUR = 640          # on travaille sur des images de 640 px de large
SEUIL_ZONE = 1.1       # changement de rougeur locale (en ecarts robustes) pour parler de zone modifiee
SEUIL_LESION = 1.6     # rougeur locale minimale pour compter une lesion
AIRE_MIN = 0.002       # zones : on ignore les taches de moins de 0.2 % de l'image
AIRE_LESION = 0.0004   # lesions : on ignore les points de moins de 0.04 % de l'image


def aligner(a, b):
    """Recale la photo b sur la photo a. Etape 1 : points ORB + RANSAC (rattrape un grand decalage).
    Etape 2 : ECC (affinage au pixel pres). Retourne (b_alignee, masque_valide)."""
    h, w = a.shape[:2]
    ga = cv2.GaussianBlur(cv2.cvtColor(a, cv2.COLOR_BGR2GRAY), (5, 5), 0)
    gb = cv2.GaussianBlur(cv2.cvtColor(b, cv2.COLOR_BGR2GRAY), (5, 5), 0)
    warp = np.eye(2, 3, dtype=np.float32)
    flags = cv2.INTER_LINEAR + cv2.WARP_INVERSE_MAP

    # etape 1 : points caracteristiques (ORB), transformation robuste (rotation + zoom + translation)
    try:
        orb = cv2.ORB_create(3000)
        ka, da = orb.detectAndCompute(ga, None)
        kb, db = orb.detectAndCompute(gb, None)
        if da is not None and db is not None and len(ka) > 20 and len(kb) > 20:
            paires = cv2.BFMatcher(cv2.NORM_HAMMING, crossCheck=True).match(da, db)
            paires = sorted(paires, key=lambda p: p.distance)[:300]
            if len(paires) >= 12:
                pa = np.float32([ka[p.queryIdx].pt for p in paires])
                pb = np.float32([kb[p.trainIdx].pt for p in paires])
                m, ok = cv2.estimateAffinePartial2D(pa, pb, method=cv2.RANSAC, ransacReprojThreshold=4)
                if m is not None and ok is not None and int(ok.sum()) >= 10:
                    warp = m.astype(np.float32)
    except cv2.error:
        pass

    # etape 2 : affinage ECC a partir de ce premier recalage
    try:
        criteres = (cv2.TERM_CRITERIA_EPS | cv2.TERM_CRITERIA_COUNT, 200, 1e-5)
        _, warp = cv2.findTransformECC(ga.astype(np.float32), gb.astype(np.float32), warp.copy(),
                                       cv2.MOTION_AFFINE, criteres, None, 5)
    except cv2.error:
        pass

    b2 = cv2.warpAffine(b, warp, (w, h), flags=flags, borderMode=cv2.BORDER_REFLECT)
    valide = cv2.warpAffine(np.full((h, w), 255, np.uint8), warp, (w, h), flags=flags)
    valide = (valide > 250).astype(np.uint8) * 255
    valide = cv2.copyMakeBorder(valide, 20, 20, 20, 20, cv2.BORDER_CONSTANT, value=0)   # bords de l'image = invalides
    valide = cv2.erode(valide, np.ones((31, 31), np.uint8))[20:-20, 20:-20]
    return b2, valide


def masque_peau(img):
    """Pixels de peau (plage classique en YCrCb), nettoyes : on ignore fond, vetements, cheveux."""
    ycc = cv2.cvtColor(img, cv2.COLOR_BGR2YCrCb)
    peau = cv2.inRange(ycc, (40, 135, 85), (255, 172, 135))
    peau = cv2.morphologyEx(peau, cv2.MORPH_OPEN, np.ones((5, 5), np.uint8))
    peau = cv2.morphologyEx(peau, cv2.MORPH_CLOSE, np.ones((15, 15), np.uint8))
    return peau


def rougeur_locale(img, peau):
    """Rougeur LOCALE de chaque pixel : canal 'a' de Lab moins la rougeur moyenne de la peau autour (rayon ~25 px).
    Une lesion ressort donc meme si une photo est globalement plus rouge / plus claire que l'autre.
    Normalisee par MEDIANE + MAD (robuste aux valeurs extremes)."""
    a = cv2.cvtColor(img, cv2.COLOR_BGR2LAB).astype(np.float32)[:, :, 1]
    a = cv2.GaussianBlur(a, (0, 0), 2.0)
    p = (peau > 0).astype(np.float32)
    fond = cv2.GaussianBlur(a * p, (0, 0), 25) / np.maximum(cv2.GaussianBlur(p, (0, 0), 25), 1e-3)
    local = (a - fond) * p
    valeurs = local[peau > 0]
    mediane = np.median(valeurs)
    ecart = np.median(np.abs(valeurs - mediane)) * 1.4826 or 1.0
    return (local - mediane) / ecart


def compter_lesions(rouge, peau, aire_min):
    """Nombre et surface (en %) des points rouges (lesions) sur la peau."""
    masque = ((rouge > SEUIL_LESION) & (peau > 0)).astype(np.uint8) * 255
    masque = cv2.morphologyEx(masque, cv2.MORPH_OPEN, np.ones((3, 3), np.uint8))
    contours = cv2.findContours(masque, cv2.RETR_EXTERNAL, cv2.CHAIN_APPROX_SIMPLE)[-2]
    contours = [c for c in contours if cv2.contourArea(c) >= aire_min]
    surface = sum(cv2.contourArea(c) for c in contours) / max(cv2.countNonZero(peau), 1) * 100
    return len(contours), surface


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

    # 2) zone de comparaison = peau visible sur les DEUX photos
    peau = cv2.bitwise_and(masque_peau(a), masque_peau(b))
    peau = cv2.bitwise_and(peau, valide)
    peau = cv2.erode(peau, np.ones((9, 9), np.uint8))          # on s'eloigne des bords (cheveux, levres)
    m = 20                                                     # bande de 20 px ignoree sur le pourtour
    peau[:m, :] = 0
    peau[-m:, :] = 0
    peau[:, :m] = 0
    peau[:, -m:] = 0
    if cv2.countNonZero(peau) < 0.02 * peau.size:
        raise ValueError("Peau non detectee : utilisez des photos du visage ou de la zone de peau.")

    # 3) rougeur locale de chaque photo, puis difference signee (avant - apres)
    rouge_a = rougeur_locale(a, peau)
    rouge_b = rougeur_locale(b, peau)
    diff = cv2.GaussianBlur(rouge_a - rouge_b, (0, 0), 2.5)      # > 0 : moins rouge apres (amelioration)
    diff[peau == 0] = 0

    # similarite : 100 % si la peau est identique, baisse avec l'ecart moyen
    moyenne = float(np.abs(diff[peau > 0]).mean())
    similarite = float(np.clip(1 - moyenne / 2.5, 0, 1)) * 100

    # surface rouge (lesions) de chaque photo : sert a calculer l evolution en %
    aire_les = AIRE_LESION * a.shape[0] * a.shape[1]
    n_avant, surf_avant = compter_lesions(rouge_a, peau, aire_les)
    n_apres, surf_apres = compter_lesions(rouge_b, peau, aire_les)

    # 4) zones modifiees : on regroupe les endroits ou |diff| est fort, puis on classe chaque zone par signe
    masque = (np.abs(diff) > SEUIL_ZONE).astype(np.uint8) * 255
    masque = cv2.morphologyEx(masque, cv2.MORPH_OPEN, np.ones((5, 5), np.uint8))
    masque = cv2.morphologyEx(masque, cv2.MORPH_CLOSE, np.ones((9, 9), np.uint8))
    contours = cv2.findContours(masque, cv2.RETR_EXTERNAL, cv2.CHAIN_APPROX_SIMPLE)[-2]
    aire_min = AIRE_MIN * a.shape[0] * a.shape[1]
    contours = sorted([c for c in contours if aire_min <= cv2.contourArea(c) <= 0.15 * a.shape[0] * a.shape[1]],
                      key=cv2.contourArea, reverse=True)[:15]

    annotee = b.copy()
    ameliorees = aggravees = 0
    for c in contours:
        x, y, w, h = cv2.boundingRect(c)
        zone = np.zeros(masque.shape, np.uint8)
        cv2.drawContours(zone, [c], -1, 255, -1)
        moy_zone = diff[zone > 0].mean()
        if -1.2 * SEUIL_ZONE < moy_zone < 0:                     # aggravation trop faible (ex. levres, ombre) : ignoree
            continue
        if moy_zone > 0:                            # moins rouge apres : amelioration
            ameliorees += 1
            couleur = (0, 200, 0)                                # vert (BGR)
        else:                                                    # plus rouge apres : aggravation / nouvelle lesion
            aggravees += 1
            couleur = (0, 0, 255)                                # rouge (BGR)
        cv2.rectangle(annotee, (x, y), (x + w, y + h), couleur, 3)

    # image de sortie : avant a gauche, apres (alignee, avec les zones) a droite
    cv2.imwrite(sortie, np.hstack([a, annotee]), [cv2.IMWRITE_JPEG_QUALITY, 85])

    evolution = 0.0
    if surf_avant > 0:
        evolution = round((surf_avant - surf_apres) / surf_avant * 100, 1)   # > 0 : moins de rougeur apres

    resultat = {
        "similarite": round(similarite, 1),
        "zones": ameliorees + aggravees,
        "ameliorees": ameliorees,
        "aggravees": aggravees,
        "evolution": evolution,
        "image": sortie,
    }
    if abs(ratio_a - ratio_b) / ratio_a > 0.15:
        resultat["avertissement"] = "Les deux photos n'ont pas le meme format : comparaison approximative."
    repondre(resultat)


if __name__ == "__main__":
    try:
        main()
    except Exception as e:                       # PHP recoit toujours un JSON, meme en cas d'erreur
        repondre({"erreur": str(e)})