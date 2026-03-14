<?php

interface Payable {
    public function calculateBonus();
}


class Company implements Payable{

    // Attributi pubblici
    public $name;
    public $location;
    public $tot_employees = 0;

    // Attributo statico 
    public static $total_expenses = 0;

    public function __construct($_name, $_location, $_tot_employees = 0) {
        $this->name = $_name;
        $this->location = $_location;
        $this->tot_employees = $_tot_employees;
    }

    // Metodo per stampare la frase adatta
    public function info() {
        if ($this->tot_employees > 0) {
            echo "L’ufficio $this->name con sede in $this->location ha ben $this->tot_employees dipendenti.\n";
        } else {
            echo "L’ufficio $this->name con sede in $this->location non ha dipendenti.\n";
        }
    }

    // Metodo per calcolo della spesa annuale
    // mettiamo caso che ogni dipendente costi 30.000€ all'anno
    public function annualExpense() {
        $expense = $this->tot_employees * 30000;
        echo "La spesa annuale dell’azienda $this->name è di €$expense.\n";

        self::$total_expenses += $expense; // quando un + fa la differenza, dannato lui e la mia memoria .
    }

    // Metodo statico per stampare il totale assoluto
    public static function printTotalExpenses() {
        echo "La spesa totale di tutte le aziende è di €" . self::$total_expenses . "\n";
    }

    public function calculateBonus() {
    $bonus = $this->tot_employees * 500; // esempio di (magari) 500€ di bonus per dipendente
    echo "Il bonus totale per l’azienda $this->name è di €$bonus.\n";
}

}

class TechCompany extends Company {
    public $sector;

    public function __construct($name, $location, $tot_employees, $sector) {
        parent::__construct($name, $location, $tot_employees);
        $this->sector = $sector;
    }

    public function infoTech() {
        echo "L’azienda tecnologica $this->name opera nel settore $this->sector.\n";
    }
}



// 5 aziende a caso

$company1 = new Company("Aulab", "Italia", 10);
$company2 = new Company("Apple", "USA", 9000);
$company3 = new Company("Sony", "Giappone", 1993);
$company4 = new Company("Ferrero", "Italia", 0);
$company5 = new Company("Ikea", "Svizzera", 10000);

// utilizziamo il metodo creato per stampare le informazioni

$company1->info();
$company2->info();
$company3->info();
$company4->info();
$company5->info();

echo "\n"; // techonologia , technologia!

// utilizziamo il metodo creato per stampare le spese annuali

$company1->annualExpense();
$company2->annualExpense();
$company3->annualExpense();
$company4->annualExpense();
$company5->annualExpense();

echo "\n";

echo "vediamo se funziona l'interfaccia\n";

echo "\n";

$company1->calculateBonus();

echo "\n";

echo "vediamo anche se eredita \n";

$tesla = new TechCompany("Tesla", "Texas", 5000, "automotive");
$tesla->info();       // metodo ereditato da Company
$tesla->infoTech();   // metodo della classe figlia

echo "\n";

// utilizziamo il metodo statico creato per stampare la spesa totale di tutte le aziende

Company::printTotalExpenses();

?>
