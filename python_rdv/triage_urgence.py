# ============ METIER 28 : triage IA de l'urgence (scikit-learn) ============
# Usage : le texte des symptomes arrive sur l'entree standard (stdin) en UTF-8
# Resultat (JSON) : niveau propose (faible / moyen / eleve), confiance et probabilites
# Le modele est entraine sur donnees_triage.csv (ajoute des lignes pour l'ameliorer) puis garde dans modele_triage.pkl
import csv
import os
import pickle
import re
import sys
import unicodedata
import warnings

from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.linear_model import LogisticRegression
from sklearn.pipeline import make_pipeline

from outils import repondre

warnings.filterwarnings("ignore")   # masque l'avertissement de scikit-learn sur le parametre C

DOSSIER = os.path.dirname(os.path.abspath(__file__))
CSV = os.path.join(DOSSIER, "donnees_triage.csv")
MODELE = os.path.join(DOSSIER, "modele_triage.pkl")

# filet de securite : ces symptomes sont toujours classes "eleve", meme si le modele hesite
SIGNES_GRAVES = [
    r"(douleur|mal).{0,20}(thorax|thoracique|poitrine)", r"serrement.{0,12}poitrine",
    r"(difficulte|mal|impossible|arrive plus|arrive pas).{0,15}respir", r"suffoque", r"manque d'air",
    r"perte de connaissance|evanoui|inconscient",
    r"convulsion", r"paralysie",
    r"visage.{0,15}(tombe|paralys)|bouche.{0,6}de travers|trouble.{0,12}parole",
    r"saignement.{0,15}(abondant|important|ne s'arrete)|hemorragie",
    r"vomi.{0,12}sang|sang.{0,15}(en grande quantite|crache)",
    r"gonflement.{0,25}(visage|langue|gorge|levres)",
    r"raideur.{0,12}nuque|nuque.{0,12}raide",
]

# ces mots montrent qu'on est au moins a "moyen" (jamais "faible")
MOTS_GRAVITE = [
    r"severe|intense|violent|insupportable|terrible",
    r"frisson", r"empech|impossible de|incapable de|cloue",
    r"ne mange plus|ne boit plus|deshydrat",
]
NIVEAUX = ["faible", "moyen", "eleve"]       # du moins grave au plus grave



def normaliser(texte):
    """minuscules + sans accents (pour comparer 'fièvre' et 'fievre')."""
    texte = texte.lower().replace("\u2019", "'")          # apostrophe courbe -> apostrophe simple
    texte = unicodedata.normalize("NFD", texte)
    return "".join(c for c in texte if unicodedata.category(c) != "Mn")

def temperature(texte):
    """Cherche une temperature (ex : 39,5 / 39.5 degres) dans le texte, sinon None."""
    m = re.search(r"\b(3[5-9]|4[0-2])(?:[.,](\d))?\s*(?:°|degre|deg\b|c\b)", texte)
    if not m:
        return None
    return float(m.group(1) + "." + (m.group(2) or "0"))
def entrainer():
    textes, niveaux = [], []
    with open(CSV, encoding="utf-8-sig", newline="") as f:
        for ligne in csv.DictReader(f):
            textes.append(ligne["texte"])
            niveaux.append(ligne["niveau"])
    modele = make_pipeline(
        TfidfVectorizer(strip_accents="unicode", lowercase=True, ngram_range=(1, 2), sublinear_tf=True),
        LogisticRegression(C=10, max_iter=2000),
    )
    modele.fit(textes, niveaux)
    return modele


def charger_modele():
    """Charge le modele deja entraine ; s'il manque ou s'il est illisible (autre version de scikit-learn), on le re-entraine."""
    try:
        if os.path.getmtime(MODELE) >= os.path.getmtime(CSV):
            with open(MODELE, "rb") as f:
                return pickle.load(f)
    except Exception:
        pass
    modele = entrainer()
    try:
        with open(MODELE, "wb") as f:
            pickle.dump(modele, f)
    except Exception:
        pass                                      # dossier en lecture seule : on garde le modele en memoire
    return modele


def main():
    texte = sys.stdin.buffer.read().decode("utf-8", errors="replace").strip()
    if len(texte) < 10:
        repondre({"erreur": "Texte trop court"})
        return

    # 1) filet de securite : signes graves
    propre = normaliser(texte)
    for motif in SIGNES_GRAVES:
        if re.search(motif, propre):
            repondre({"niveau": "eleve", "confiance": 1.0, "source": "regle"})
            return

       # 2) temperature tres elevee
    temp = temperature(propre)
    if temp is not None and temp >= 40:
        repondre({"niveau": "eleve", "confiance": 1.0, "source": "regle"})
        return

    # 3) sinon : le modele propose
    modele = charger_modele()
    probas = modele.predict_proba([texte])[0]
    classes = list(modele.classes_)
    proba = {c: float(p) for c, p in zip(classes, probas)}
    niveau = max(proba, key=proba.get)
    source = "modele"

    # 4) en cas de doute, on ne propose jamais le niveau le plus bas :
    #    on prend le plus grave des niveaux qui ont au moins 25 % de probabilite
    if proba[niveau] < 0.5:
        probables = [n for n in NIVEAUX if proba.get(n, 0) >= 0.25]
        niveau = probables[-1]
        source = "doute"

    # 5) plancher : fievre >= 39, ou mots de gravite (frissons, severe...) -> au moins "moyen"
    grave = (temp is not None and temp >= 39) or any(re.search(m, propre) for m in MOTS_GRAVITE)
    if grave and niveau == "faible":
        niveau = "moyen"
        source = "regle"

    repondre({
        "niveau": niveau,
        "confiance": round(proba[niveau], 2) if source == "modele" else None,
        "source": source,
        "probas": {c: round(p, 2) for c, p in proba.items()},
    })


if __name__ == "__main__":
    try:
        main()
    except Exception as e:
        repondre({"erreur": str(e)})