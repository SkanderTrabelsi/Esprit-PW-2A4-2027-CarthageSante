# Entraine le classifieur d'intentions, mesure sa qualite et exporte modele_chatbot.json
import csv
import json
import warnings
from datetime import datetime

from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.linear_model import LogisticRegression
from sklearn.metrics import accuracy_score, classification_report, confusion_matrix
from sklearn.model_selection import train_test_split

from normaliser import normaliser

warnings.filterwarnings("ignore", category=FutureWarning)  # avertissement sur le nom du parametre C

SEUIL = 0.55          # en dessous de cette probabilite, le chatbot i9oul eli howa ma fhemch
NGRAMMES = (2, 4)     # morceaux de 2 a 4 lettres : tolere les fautes de frappe

#fonc bech nhekou les fichiers
def lire(chemin):
    with open(chemin, encoding="utf-8", newline="") as f:
        lignes = [l for l in csv.reader(f, delimiter=";") if len(l) == 2 and l[0] != "intention"]
    return [normaliser(l[1]) for l in lignes], [l[0] for l in lignes]


def nouveau_modele():
    vectoriseur = TfidfVectorizer(analyzer="char_wb", ngram_range=NGRAMMES, sublinear_tf=True)
    return vectoriseur, LogisticRegression(C=20, max_iter=3000)


X, y = lire("donnees/dataset.csv")
X_test_manuel, y_test_manuel = lire("donnees/test_manuel.csv")
rapport = []

# 1) essai : 80 % des phrases pour apprendre, 20 % pour verifier
X_app, X_val, y_app, y_val = train_test_split(X, y, test_size=0.2, random_state=42, stratify=y)
vec, clf = nouveau_modele()
clf.fit(vec.fit_transform(X_app), y_app)
precision_val = accuracy_score(y_val, clf.predict(vec.transform(X_val)))
rapport.append("Precision sur 20 %% des phrases generees (jamais vues) : %.1f %%" % (precision_val * 100))

# 2) vrai test : des phrases ecrites a la main, jamais utilisees pour apprendre
prediction = clf.predict(vec.transform(X_test_manuel))
precision_manuel = accuracy_score(y_test_manuel, prediction)
rapport.append("Precision sur les phrases ecrites a la main (test_manuel.csv) : %.1f %%" % (precision_manuel * 100))
rapport.append("")
rapport.append(classification_report(y_test_manuel, prediction, zero_division=0))
classes = sorted(set(y))
rapport.append("Matrice de confusion (lignes = intention reelle, colonnes = intention predite)")
rapport.append("Ordre : " + ", ".join(classes))
for nom, ligne in zip(classes, confusion_matrix(y_test_manuel, prediction, labels=classes)):
    rapport.append("%-18s %s" % (nom, " ".join("%3d" % v for v in ligne)))
erreurs = [(p, r, f) for p, r, f in zip(X_test_manuel, y_test_manuel, prediction) if r != f]
rapport.append("")
rapport.append("Phrases du test manuel mal comprises : %d" % len(erreurs))
for phrase, reel, predit in erreurs:
    rapport.append("  \"%s\" : attendu %s, predit %s" % (phrase, reel, predit))


vec, clf = nouveau_modele()
matrice = vec.fit_transform(X)
clf.fit(matrice, y)

phrases_test = ["bonjour", "dolipran dispo", "posologie du nurofen", "pharmacie ouverte a tunis",
                "je veux donner mon sang", "quel temps fait il", "merci beaucoup"]
tests = []
for phrase in phrases_test:
    probas = clf.predict_proba(vec.transform([normaliser(phrase)]))[0]
    k = int(probas.argmax())
    tests.append({"phrase": phrase, "classe": str(clf.classes_[k]), "proba": round(float(probas[k]), 6)})

modele = {
    "version": datetime.now().strftime("%Y-%m-%d %H:%M"),
    "seuil": SEUIL,
    "ngrammes": list(NGRAMMES),
    "classes": [str(c) for c in clf.classes_],
    "vocabulaire": {mot: int(i) for mot, i in vec.vocabulary_.items()},
    "idf": [round(float(v), 6) for v in vec.idf_],
    "coef": [[round(float(v), 6) for v in ligne] for ligne in clf.coef_],
    "intercept": [round(float(v), 6) for v in clf.intercept_],
    "tests": tests,
}
with open("modele_chatbot.json", "w", encoding="utf-8") as f:
    json.dump(modele, f, ensure_ascii=False, separators=(",", ":"))

rapport.append("")
rapport.append("Modele final : %d phrases, %d morceaux de mots, %d intentions" % (len(X), len(vec.vocabulary_), len(classes)))
texte = "\n".join(rapport)
print(texte)
with open("rapport_entrainement.txt", "w", encoding="utf-8") as f:
    f.write(texte)
print("\nmodele_chatbot.json et rapport_entrainement.txt ecrits")