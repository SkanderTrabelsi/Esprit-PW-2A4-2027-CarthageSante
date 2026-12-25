import os
import time
import requests
import pymysql
from ddgs import DDGS

DB_CONFIG = {
    "host": "127.0.0.1",
    "user": "root",
    "password": "",
    "database": "carthage_sante",
    "charset": "utf8mb4",
}

UPLOAD_DIR = r"C:\xampp\htdocs\Esprit-PW-2A4-2027-CarthageSante\Views\assets\uploads\medicaments"
DB_PREFIX = "assets/uploads/medicaments/"
VALID_EXTS = (".jpg", ".jpeg", ".png", ".webp", ".gif")

os.makedirs(UPLOAD_DIR, exist_ok=True)

# 1. Indexer les photos déjà présentes dans le dossier par id_medicament
existing_images = {}
for f in os.listdir(UPLOAD_DIR):
    p = os.path.join(UPLOAD_DIR, f)
    if not os.path.isfile(p):
        continue
    stem, ext = os.path.splitext(f)
    if stem.isdigit() and ext.lower() in VALID_EXTS:
        med_id = int(stem)
        if med_id not in existing_images:
            existing_images[med_id] = f

conn = pymysql.connect(**DB_CONFIG)
cursor = conn.cursor()

# Synchroniser les chemins BDD des médicaments déjà présents
synced = 0
for med_id, filename in existing_images.items():
    rel_path = DB_PREFIX + filename
    cursor.execute(
        """
        UPDATE stocks
        SET image = %s
        WHERE id_medicament = %s
          AND (image IS NULL OR image = '' OR image LIKE '%%default-medicament%%' OR image <> %s)
        """,
        (rel_path, med_id, rel_path),
    )
    if cursor.rowcount > 0:
        synced += 1
if synced:
    conn.commit()

cursor.execute("SELECT id_medicament, nom FROM medicaments ORDER BY id_medicament")
medicaments = cursor.fetchall()

skipped_count = 0
downloaded_count = 0
failed_ids = []

missing_medicaments = []
for med_id, nom in medicaments:
    if med_id in existing_images:
        skipped_count += 1
    else:
        missing_medicaments.append((med_id, nom))

headers = {
    "User-Agent": (
        "Mozilla/5.0 (Windows NT 10.0; Win64; x64) "
        "AppleWebKit/537.36 (KHTML, like Gecko) "
        "Chrome/120.0.0.0 Safari/537.36"
    )
}

print(f"Total médicaments en BDD : {len(medicaments)}")
print(f"Déjà présents (ignorés) : {skipped_count}")
print(f"À télécharger           : {len(missing_medicaments)}\n")

if missing_medicaments:
    with DDGS() as ddgs:
        for id_med, nom in missing_medicaments:
            query = f"{nom} boite medicament pharmacie"
            print(f"[{id_med}] Recherche : {nom}")
            downloaded = False

            try:
                results = list(ddgs.images(query, max_results=5, safesearch="on"))
                for r in results:
                    img_url = r.get("image")
                    if not img_url:
                        continue
                    try:
                        resp = requests.get(img_url, headers=headers, timeout=8)
                        content_type = resp.headers.get("Content-Type", "").lower()

                        if (
                            resp.status_code == 200
                            and "image" in content_type
                            and len(resp.content) > 5000
                        ):
                            if "png" in content_type:
                                ext = ".png"
                            elif "webp" in content_type:
                                ext = ".webp"
                            elif "gif" in content_type:
                                ext = ".gif"
                            else:
                                ext = ".jpg"

                            filename = f"{id_med}{ext}"
                            filepath = os.path.join(UPLOAD_DIR, filename)

                            with open(filepath, "wb") as f:
                                f.write(resp.content)

                            rel_path = DB_PREFIX + filename
                            cursor.execute(
                                "UPDATE stocks SET image = %s WHERE id_medicament = %s",
                                (rel_path, id_med),
                            )
                            conn.commit()
                            existing_images[id_med] = filename
                            downloaded_count += 1
                            print(f"   -> OK : {filename} ({len(resp.content) // 1024} Ko)")
                            downloaded = True
                            break
                    except Exception:
                        continue
            except Exception as e:
                print(f"   -> Erreur recherche : {e}")

            if not downloaded:
                failed_ids.append((id_med, nom))
                print(f"   -> Échec pour {nom}")

            time.sleep(0.8)

cursor.close()
conn.close()

print("\n================ RÉSUMÉ ================")
print(f"Non touchés (photo déjà existante) : {skipped_count}")
print(f"Nouvelles photos téléchargées       : {downloaded_count}")
print(f"Échecs                              : {len(failed_ids)}")
if failed_ids:
    print("Médicaments sans photo :", ", ".join(f"{i} ({n})" for i, n in failed_ids))
print("Dossier :", UPLOAD_DIR)