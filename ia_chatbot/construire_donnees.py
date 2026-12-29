# Construit donnees/dataset.csv : des milliers de phrases etiquetees par intention.
# 1) phrases generees a partir de modeles + vrais noms de la base  2) phrases ecrites a la main (phrases_manuelles.csv)
import csv
import json
import random

random.seed(42)  # meme resultat a chaque execution

with open("donnees/vocabulaire.json", encoding="utf-8") as f:
    vocab = json.load(f)
MEDS = vocab["marques"] + vocab["medicaments"]
VILLES = vocab["villes"]
SPECS = vocab["specialites"] + ["medecin", "docteur", "tabib", "generaliste", "dentiste", "pediatre", "cardiologue", "dermatologue"]

# {med} = un medicament, {ville} = une ville, {SPECS} = une specialite ;
MODELES = {
    "salutation": [
        "bonjour", "salut", "bonsoir", "salam", "slm", "ahla", "aslema", "3aslema", "hello", "coucou", "bjr",
        "hey", "marhba", "ahla w sahla", "salam alaykom", "bonjour a vous", "salut ca va", "bonjour j ai besoin d aide",
        "bonsoir quelqu un peut m aider", "hi", "cc", "bonjour le chatbot"
    ],
    "merci": [
        "merci", "merci beaucoup", "thanks", "choukran", "shokran", "barakallah ou fik", "c est bon merci",
        "parfait merci", "super merci", "ok merci", "mrc", "thx", "merci pour l aide", "merci bcp", "ok c est bon",
        "aychek", "3aychek", "rabi khalik", "mrgl", "jawek behi", "jwk bh", "merci infiniment"
    ],
    "pharmacie_ouverte": [
        "une pharmacie ouverte maintenant", "ya une pharmacie ouverte", "pharmacie de nuit", "pharmacie de garde",
        "pharmacie ouverte {ville}", "ou trouver une pharmacie ouverte a {ville}", "pharmacie de nuit a {ville}",
        "quelle pharmacie est ouverte ce soir", "je cherche une pharmacie ouverte pres de moi", "pharmacie proche de moi",
        "la pharmacie la plus proche", "pharmacie ouverte a cette heure", "y a t il une pharmacie de garde a {ville}",
        "pharmacie ouverte dimanche", "pharmacie ouverte la nuit", "fama pharmacie ouverte", "pharmacie mahloula tawa",
        "fama pharmacie mahloula fi {ville}", "wein nlaouej 3la pharmacie ouverte", "pharmacie de garde fi {ville}",
        "pharmacie nuit {ville}", "ou est la pharmacie ouverte", "pharmacie ouverte 24h", "pharmacie ouverte tard",
        "pharmacie ouverte aujourd hui", "pharmacie de garde lyoum", "aatini pharmacie mahloula", "pharmacie ouverte pres de {ville}",
        "hajti bi pharmacie kribetli", "akreb pharmacie laya", "pharmacie bahdheya tawa mahloula", "pharmacie mahloula taw"
    ], 
    "medicament_dispo": [
        "{med} disponible", "est ce que vous avez du {med}", "prix du {med}", "ou acheter {med}", "{med} en stock",
        "quelle pharmacie a du {med}", "je cherche {med}", "ou trouver {med}", "{med} prix", "avez vous {med}",
        "combien coute {med}", "{med} dispo", "je veux acheter {med}", "disponibilite de {med}", "fama {med}",
        "fama {med} fi pharmacie", "9adech {med}", "{med} mawjoud", "wein nlaouej 3la {med}", "pharmacie qui vend {med}",
        "stock de {med}", "{med} disponible a {ville}", "ou trouver {med} a {ville}", "{med} ya t il", "je voudrais reserver {med}",
        "reserver {med}", "est ce que {med} est disponible", "{med} fama fi {ville}", "fama {med} bahdheya", "win nalka {med} tawa"
    ],
    "posologie": [
        "posologie du {med}", "dose de {med}", "comment prendre {med}", "combien de comprimes de {med} par jour",
        "quelle dose de {med} pour un adulte", "{med} posologie", "mode d emploi {med}", "combien de {med} je peux prendre",
        "{med} dose pour enfant", "a quelle frequence prendre {med}", "dosage {med}", "{med} comment ca se prend",
        "quelle est la dose de {med}", "{med} combien de fois par jour", "kifech nakhou {med}", "9adech men {med} fel nhar",
        "dose mta3 {med}", "posologie {med} adulte", "je peux prendre combien de {med}", "quand prendre {med} matin ou soir",
        "{med} pour bebe quelle dose", "posologie de {med} pour un enfant", "la dose maximale de {med}", "kifech nochrobou el {med}",
        "kifech nochrob {med}"
    ],
    "don_sang": [
        "campagne de don de sang", "je veux donner mon sang", "ou donner du sang", "prochain don de sang",
        "inscription don de sang", "don de sang {ville}", "campagne de don a {ville}", "ou puis je donner mon sang",
        "je voudrais faire un don de sang", "quand est le prochain don", "comment donner son sang",
        "conditions pour donner son sang", "tabarra3 bel dem", "campagne tabarou3 bel dem", "don du sang",
        "ou faire un don de sang a {ville}", "y a t il une campagne de don de sang", "je veux m inscrire a une campagne de don",
        "banque de sang", "don de sang cette semaine", "tabarra3 bel dem fi {ville}", "je veux donner du sang a {ville}",
        "nheb netbara3", "nheb nati dam", "nheb netbara3 bel dam", "hamlet tabaro3"
    ],
    "hors_sujet": [
        "quel temps fait il", "raconte moi une blague", "qui a gagne le match", "comment faire une pizza",
        "quelle est la capitale de la france", "je m ennuie", "donne moi une recette de couscous", "resultat du foot",
        "c est quoi bitcoin", "aide moi a faire mon devoir de maths", "quelle heure est il", "tu aimes quoi comme musique",
        "comment reparer mon telephone", "meilleur film de l annee", "traduis ce texte en anglais", "ou acheter une voiture",
        "comment devenir riche", "cours de python", "prix de l essence", "reserver un vol pour paris",
        "il fait chaud aujourd hui", "ecris moi un poeme", "combien font 2 plus 2", "classement de la ligue 1",
        "la meteo de la semaine", "il pleut a tunis", "quel est le meilleur telephone", "dis moi une histoire drole",
        "recette de gateau", "ou manger a tunis", "comment apprendre l anglais", "qui est le plus grand joueur de foot",
        "donne moi des nouvelles du monde", "comment installer un logiciel", "c est quoi l intelligence artificielle",
        "quel jour sommes nous", "parle moi de toi", "chante une chanson", "ghodwa taks kifeh", "chnawa ta9s", "ghodwa ta9s kifech",
        "ch7al mama", "ch7alek", "chnawa ahwelek", "chalek ya ghali"
    ],
    "medecin": [
        "je cherche un {spec}", "un {spec} a {ville}", "{spec} {ville}", "trouver un medecin", "je veux consulter un {spec}",
        "besoin d un {spec}", "liste des medecins", "rendez vous chez un {spec}", "fama {spec} fi {ville}", "nheb tabib {spec}",
        "wein nlaouej 3la tabib", "tabib {spec} 9rib menni", "medecin {spec} disponible", "quel medecin pour {spec}", "hajti bi tbib",
        "tbib krib laya", "prendre rendez vous avec un {spec}", "je veux un rdv chez un {spec} a {ville}", "est ce qu il y a un {spec} a {ville}",
        "ou consulter un {spec} a {ville}", "cabinet {spec} {ville}", "un bon {spec} a {ville}", "docteur {spec} ouvert aujourd hui", 
        "consultation {spec} en ligne", "teleconsultation {spec} disponible", "horaires d un {spec} a {ville}", "adresse d un {spec} a {ville}",
        "je voudrais voir un {spec} rapidement", "recommander un {spec} a {ville}", "cherche docteur {spec} pres de moi", "specialiste {spec} {ville}",
        "nheb naamel rdv m3a {spec}", "nheb nemchi l {spec} fi {ville}", "chkoun ahsen {spec} fi {ville}", "win nal9a cabinet {spec} fi {ville}",
        "fama {spec} mahloul lyoum", "tbib {spec} yekhdem tawa", "3andkom {spec} fi {ville}", "kifech ne5ou rdv m3a {spec}", "nheb nchouf docteur {spec}",
        "warini les medecins fi {ville}", "chkoun fama {spec} bahdheya", "lazemni {spec} lyoum fi {ville}", "nheb nkalem {spec}",
        "a3tini nom mta3 {spec} fi {ville}", "fama tbib {spec} yekhdem bel rdv"
    ],
}
PREFIXES = ["", "", "", "svp ", "s il vous plait ", "stp ", "bonjour ", "salam ", "excusez moi "]
SUFFIXES = ["", "", "", "", " svp", " stp", " merci", " ?", " please"]


def faute(phrase):
    # simule une faute de frappe sur un mot de plus de 3 lettres (supprimer, doubler ou echanger deux lettres)
    mots = phrase.split()
    candidats = [i for i, m in enumerate(mots) if len(m) > 3]
    if not candidats:
        return phrase
    i = random.choice(candidats)
    m = mots[i]
    p = random.randrange(1, len(m) - 1)
    choix = random.choice(["supprimer", "doubler", "echanger"])
    if choix == "supprimer":
        m = m[:p] + m[p + 1:]
    elif choix == "doubler":
        m = m[:p] + m[p] + m[p:]
    else:
        m = m[:p] + m[p + 1] + m[p] + m[p + 2:]
    mots[i] = m
    return " ".join(mots)


lignes = set()
for intention, modeles in MODELES.items():
    for modele in modeles:
        # chaque modele est utilise avec plusieurs noms differents
        for _ in range(7 if "{" in modele else 3):
            phrase = modele.format(med=random.choice(MEDS), ville=random.choice(VILLES), spec=random.choice(SPECS) ) if "{" in modele else modele
            phrase = random.choice(PREFIXES) + phrase + random.choice(SUFFIXES)
            lignes.add((intention, phrase.lower().strip()))
            if random.random() < 0.4:
                lignes.add((intention, faute(phrase.lower().strip())))

# phrases sans sens (lettres au hasard) : classees hors_sujet
LETTRES = "abcdefghijklmnopqrstuvwxyz"
for _ in range(40):
    mots = ["".join(random.choice(LETTRES) for _ in range(random.randint(3, 8))) for _ in range(random.randint(1, 3))]
    lignes.add(("hors_sujet", " ".join(mots)))

# phrases ecrites a la main (a completer avec les questions mal comprises)
with open("donnees/phrases_manuelles.csv", encoding="utf-8", newline="") as f:
    for ligne in csv.reader(f, delimiter=";"):
        if len(ligne) == 2 and ligne[0] != "intention":
            lignes.add((ligne[0].strip(), ligne[1].strip().lower()))

lignes = sorted(lignes)
with open("donnees/dataset.csv", "w", encoding="utf-8", newline="") as f:
    ecrit = csv.writer(f, delimiter=";")
    ecrit.writerow(["intention", "phrase"])
    ecrit.writerows(lignes)

compte = {}
for intention, _ in lignes:
    compte[intention] = compte.get(intention, 0) + 1
print("dataset.csv ecrit :", len(lignes), "phrases")
for intention, n in sorted(compte.items()):
    print("  ", intention, ":", n)