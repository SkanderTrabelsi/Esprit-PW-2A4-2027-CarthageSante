import csv
import os
import pymysql
import db

INTENTIONS_VALIDES = {
    "salutation",
    "merci",
    "pharmacie_ouverte",
    "medicament_dispo",
    "posologie",
    "don_sang",
    "medecin",
    "hors_sujet",
}

CHEMIN_CSV = os.path.join("donnees", "phrases_manuelles.csv")

connexion = pymysql.connect(
    host=db.HOTE,
    user=db.UTILISATEUR,
    password=db.MOT_DE_PASSE,
    database=db.BASE,
    charset="utf8mb4",
)
curseur = connexion.cursor()

try:
    curseur.execute(
        "SELECT id_question, question, intention_corrigee "
        "FROM chatbot_questions "
        "WHERE statut = 'validee'"
    )
    lignes_validees = curseur.fetchall()

    # Lire les phrases déjà présentes pour éviter les doublons
    existantes = set()
    if os.path.exists(CHEMIN_CSV):
        with open(CHEMIN_CSV, "r", encoding="utf-8", newline="") as f:
            lecteur = csv.reader(f, delimiter=";")
            for row in lecteur:
                if len(row) >= 2 and row[0].strip() != "intention":
                    intention_exist = row[0].strip().lower()
                    phrase_exist = row[1].strip().lower()
                    existantes.add((intention_exist, phrase_exist))

    ajoutees = 0
    ids_a_marquer = []

    os.makedirs(os.path.dirname(CHEMIN_CSV), exist_ok=True)
    with open(CHEMIN_CSV, "a", encoding="utf-8", newline="") as f:
        for id_question, question, intention_corrigee in lignes_validees:
            intention = (intention_corrigee or "").strip().lower()
            phrase = (question or "").lower().replace(";", " ").replace("\r", " ").replace("\n", " ")
            phrase = " ".join(phrase.split()).strip()

            if not phrase or intention not in INTENTIONS_VALIDES:
                continue

            ids_a_marquer.append(int(id_question))

            cle = (intention, phrase)
            if cle not in existantes:
                f.write(f"{intention};{phrase}\n")
                existantes.add(cle)
                ajoutees += 1

    if ids_a_marquer:
        placeholders = ", ".join(["%s"] * len(ids_a_marquer))
        curseur.execute(
            f"UPDATE chatbot_questions SET statut = 'integree' WHERE id_question IN ({placeholders})",
            ids_a_marquer,
        )
        connexion.commit()

    print(f"{ajoutees} phrase(s) ajoutée(s)")
finally:
    curseur.close()
    connexion.close()