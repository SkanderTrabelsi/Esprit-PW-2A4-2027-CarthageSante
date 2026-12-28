@echo off
cd /d %~dp0
call .venv\Scripts\activate.bat
python importer_questions.py
python extraire_vocabulaire.py
python construire_donnees.py
python entrainer.py
pause