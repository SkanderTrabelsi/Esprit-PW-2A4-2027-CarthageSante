# minuscules, accents retires, kolchay eli be5lef a-z ou 0-9 iwali espace.
import re

ACCENTS = str.maketrans({
    "à": "a", "â": "a", "ä": "a",
    "é": "e", "è": "e", "ê": "e", "ë": "e",
    "î": "i", "ï": "i",
    "ô": "o", "ö": "o",
    "ù": "u", "û": "u", "ü": "u",
    "ç": "c", "œ": "oe", "æ": "ae",
})


def normaliser(texte):
    t = texte.lower().translate(ACCENTS)
    t = re.sub(r"[^a-z0-9]+", " ", t)
    return t.strip()
