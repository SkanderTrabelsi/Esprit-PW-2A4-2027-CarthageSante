import json
import pymysql
import db

connexion = pymysql.connect(host=db.HOTE, user=db.UTILISATEUR, password=db.MOT_DE_PASSE,database=db.BASE, charset="utf8mb4")
curseur = connexion.cursor()


def lire(requete):
    curseur.execute(requete)
    return [ligne[0].strip() for ligne in curseur.fetchall() if ligne[0] and ligne[0].strip()]


medicaments = lire("SELECT nom FROM medicaments")
categories = lire("SELECT nom FROM categories_medicament")
specialites = sorted(set(lire("SELECT specialite FROM medecins")))
villes = sorted(set(lire("SELECT ville FROM pharmacies") + lire("SELECT ville FROM medecins") + lire("SELECT ville FROM campagnes_don")))
connexion.close()

#nekhdou esm el dwe wadou mithel "Advil 200 mg" twali "Advil"
marques = sorted(set(nom.split()[0] for nom in medicaments))

vocabulaire = {"medicaments": medicaments, "marques": marques, "categories": categories, "specialites": specialites, "villes": villes}
with open("donnees/vocabulaire.json", "w", encoding="utf-8") as f: json.dump(vocabulaire, f, ensure_ascii=False, indent=2)

#resumer mta chnawa amal el script
print("vocabulaire.json ecrit :", len(medicaments), "medicaments,", len(villes), "villes,", len(specialites), "specialites")