<?php
require_once __DIR__ . '/../../db.php';

class chatbotQuestionC{
    const INTENTIONS =[
        'salutation',
        'merci',
        'pharmacie_ouverte',
        'medicament_dispo',
        'posologie',
        'don_sang',
        'medecin',
        'hors_sujet'
    ];

    public function enregistrer($question, $norm, $intention, $proba){
        $question = mb_substr(trim((string) $question), 0, 300);
        $norm = mb_substr(trim((string) $norm), 0, 300);
        if ($norm === '') {
            return false;
        }

        $intention = (string) $intention;
        $proba = round(max(0.0, min(1.0, (float) $proba)), 4);

        $db = config::getConnexion();
        try {
            $sql = "INSERT INTO chatbot_questions (question, question_norm, intention_predite, proba)
                    VALUES (:q, :qn, :i, :p)
                    ON DUPLICATE KEY UPDATE nb = nb + 1, derniere_date = NOW()";
            $req = $db->prepare($sql);
            return $req->execute([
                ':q'  => $question,
                ':qn' => $norm,
                ':i'  => $intention,
                ':p'  => $proba,
            ]);
        } catch (Exception $e) {
            die("Erreur: ".$e->getMessage());
            return false;
        }
    }

    public function liste(){
        $db = config::getConnexion();
        try {
            $sql = "SELECT * FROM chatbot_questions
                    WHERE statut IN ('nouvelle', 'validee')
                    ORDER BY statut, nb DESC, derniere_date DESC";
            $req = $db->query($sql);
            return $req->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            die("Erreur: ".$e->getMessage());
            return [];
        }   
    }

    public function valider($id, $intention)
    {
        $id = (int) $id;
        if ($id <= 0 || !in_array($intention, self::INTENTIONS, true)) {
            return false;
        }

        $db = config::getConnexion();
        try {
            $sql = "UPDATE chatbot_questions
                    SET statut = 'validee', intention_corrigee = :i
                    WHERE id_question = :id";
            $req = $db->prepare($sql);
            return $req->execute([
                ':i'  => $intention,
                ':id' => $id,
            ]);
        } catch (Exception $e) {
            die("Erreur: ".$e->getMessage());
            return false;
        }
    }

    public function ignorer($id)
    {
        $id = (int) $id;
        if ($id <= 0) {
            return false;
        }

        $db = config::getConnexion();
        try {
            $sql = "UPDATE chatbot_questions
                    SET statut = 'ignoree'
                    WHERE id_question = :id";
            $req = $db->prepare($sql);
            return $req->execute([
                ':id' => $id,
            ]);
        } catch (Exception $e) {
            die("Erreur: ".$e->getMessage());
            return false;
        }
    }
}

?>