# Cette fonction fait la prediction SANS scikit-learn : c'est exactement ce que fera le PHP.
import json
import math
import sys

from normaliser import normaliser

with open("modele_chatbot.json", encoding="utf-8") as f:
    M = json.load(f)


def morceaux(texte):
    # decoupe en morceaux de 2 a 4 lettres
    resultat = []
    for mot in texte.split():
        mot = " " + mot + " "
        for n in range(M["ngrammes"][0], M["ngrammes"][1] + 1):
            debut = 0
            resultat.append(mot[debut:debut + n])
            while debut + n < len(mot):
                debut += 1
                resultat.append(mot[debut:debut + n])
            if debut == 0:
                break  # mot plus court que n : compte une seule fois, on arrete
    return resultat


def predire(question):
    # 1) compter les morceaux connus
    compte = {}
    for m in morceaux(normaliser(question)):
        if m in M["vocabulaire"]:
            i = M["vocabulaire"][m]
            compte[i] = compte.get(i, 0) + 1
    # 2) poids de chaque morceau : (1 + log(nombre)) x idf, puis division par la norme du vecteur
    poids = {i: (1 + math.log(c)) * M["idf"][i] for i, c in compte.items()}
    norme = math.sqrt(sum(v * v for v in poids.values()))
    if norme == 0:
        return "inconnu", 0.0
    poids = {i: v / norme for i, v in poids.items()}
    # 3) score de chaque intention, puis softmax pour obtenir des probabilites
    scores = [M["intercept"][k] + sum(M["coef"][k][i] * v for i, v in poids.items()) for k in range(len(M["classes"]))]
    maxi = max(scores)
    exps = [math.exp(s - maxi) for s in scores]
    total = sum(exps)
    k = max(range(len(exps)), key=lambda j: exps[j])
    proba = exps[k] / total
    return (M["classes"][k] if proba >= M["seuil"] else "inconnu"), proba


if __name__ == "__main__":
    for phrase in sys.argv[1:]:
        classe, proba = predire(phrase)
        print("%s  ->  %s (%.0f %%)" % (phrase, classe, proba * 100))