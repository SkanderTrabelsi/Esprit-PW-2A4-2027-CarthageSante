import json, os, sys, urllib.request, urllib.error

REGLES = ("Tu es un assistant sur le sang et le don de sang. Réponds uniquement "
          "à ces sujets, brièvement, dans la langue de l'utilisateur. Refuse "
          "poliment le reste. Ne pose aucun diagnostic. L'éligibilité est confirmée "
          "par un médecin. En cas d'urgence, dis d'appeler le 190.")
URL = ("https://generativelanguage.googleapis.com/v1beta/models/"
       "gemini-3.8-flash:generateContent")

question = sys.stdin.read().strip()
try:
    dossier = os.path.dirname(os.path.abspath(__file__))
    with open(os.path.join(dossier, "cle_ia.txt"), encoding="utf-8-sig") as f:
        cle = f.read().strip()
    corps = {"systemInstruction": {"parts": [{"text": REGLES}]},
             "contents": [{"role": "user", "parts": [{"text": question}]}]}
    req = urllib.request.Request(URL, data=json.dumps(corps).encode("utf-8"),
          headers={"Content-Type": "application/json", "x-goog-api-key": cle})
    with urllib.request.urlopen(req, timeout=25) as rep:
        data = json.load(rep)
    texte = data["candidates"][0]["content"]["parts"][0]["text"]
except urllib.error.HTTPError as e:
    texte = f"Erreur API {e.code} : vérifiez la clé ou le quota."
except Exception as e:
    texte = f"Assistant indisponible : {e}"

print(json.dumps({"reponse": texte}))
