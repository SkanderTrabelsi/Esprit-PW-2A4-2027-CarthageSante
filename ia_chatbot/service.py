from flask import Flask, jsonify

app = Flask(__name__)


@app.route("/sante")
def sante():
    # route de test : permet de verifier que le service tourne
    return jsonify({"ok": True, "message": "Service IA Carthage Sante en marche"})


if __name__ == "__main__":
    # 127.0.0.1 : accessible seulement depuis cet ordinateur (pas depuis le reseau)
    app.run(host="127.0.0.1", port=5005)