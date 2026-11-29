
<?php

class CompteBancaire
{
    const DEVISE = "MAD";
    const PLAFOND_RETRAIT = 5000;

    private static $nombreComptes = 0;

    private $numero;
    private $titulaire;
    private $solde;

    public function __construct($numero, $titulaire, $solde = 0)
    {
        if (!self::estNumeroValide($numero)) {
            throw new Exception("Numero invalide");
        }

        if ($solde < 0) {
            throw new Exception("Solde negatif");
        }

        $this->numero = $numero;
        $this->titulaire = $titulaire;
        $this->solde = $solde;

        self::$nombreComptes++;
    }

    public function getNumero()
    {
        return $this->numero;
    }

    public function getTitulaire()
    {
        return $this->titulaire;
    }

    public function getSolde()
    {
        return $this->solde;
    }

    public function setTitulaire($titulaire)
    {
        if (trim($titulaire) == "") {
            throw new Exception("Nom invalide");
        }

        $this->titulaire = $titulaire;
    }

    public function deposer($montant)
    {
        if ($montant <= 0) {
            throw new Exception("Montant invalide");
        }

        $this->solde = $this->solde + $montant;
    }

    public function retirer($montant)
    {
        if ($montant <= 0) {
            throw new Exception("Montant invalide");
        }

        if ($montant > self::PLAFOND_RETRAIT) {
            throw new Exception("Plafond depasse");
        }

        if ($montant > $this->solde) {
            throw new Exception("Solde insuffisant");
        }

        $this->solde = $this->solde - $montant;
    }

    public function virerVers($destinataire, $montant)
    {
        if ($destinataire == $this) {
            throw new Exception("Meme compte");
        }

        $this->retirer($montant);
        $destinataire->deposer($montant);
    }

    public function __toString()
    {
        return $this->numero . " - " .
               $this->titulaire . " : " .
               number_format($this->solde, 2) . " " .
               self::DEVISE;
    }

    public static function getNombreComptes()
    {
        return self::$nombreComptes;
    }

    public static function estNumeroValide($numero)
    {
        return preg_match("/^CB[0-9]{6}$/", $numero);
    }
}
