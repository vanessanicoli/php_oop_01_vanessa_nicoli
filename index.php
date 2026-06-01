<?php

class Company{
    public $name;
    public $location;
    public $tot_employees;
    
    public static $companies = [];

    //? Per eseguire il calcolo delle spese annue, si ipotizza che per le aziende il costo annuale per i dipendenti è di €30.000
    const ANNUAL_EMPLOYEE_COST = 30000;

    public function __construct($_name, $_location, $_tot_employees)
    {
        $this->name = $_name;
        $this->location = $_location;
        $this->tot_employees = $_tot_employees;

        //salvataggio dell'istanza
        self::$companies[] = $this;
    }

    public function printEmployees(){
        if ($this->tot_employees > 0) {
            echo "L'ufficio {$this->name} con sede in {$this->location} ha ben {$this->tot_employees} dipendenti. \n";
        } else {
            echo "L'ufficio {$this->name} con sede in {$this->location} non ha dipendenti. \n";
        }
    }

    // formattazione output (statica - non dipendente dall'istanza)
    public static function formatMoney($value){
       return number_format($value, 0, ',', '.') . " €";
    }

    // calcolo spesa annuale per singola istanza
    public function annualExpense(){
        return $annualExpense = self::ANNUAL_EMPLOYEE_COST * $this->tot_employees;
    }

    public function printCompanyAnnual(){
        $expense = $this->annualExpense();

        if ($expense > 0) {
            echo "L'ufficio {$this->name} con sede in {$this->location} ha una spesa annua di " . self::formatMoney($expense) . "\n";            
        } else {
            echo "L'ufficio {$this->name} con sede in {$this->location} non ha una spesa annua. \n";
        }
    }

    // somma delle spese di tutte le aziende
    public function totAnnualExpenses(){
        $tot_annual_expenses = 0;

        foreach (self::$companies as $company) {
            $tot_annual_expenses += $company->annualExpense();
        }
        return $tot_annual_expenses;
    }

    // STATIC: somma delle spese di tutte le aziende + stampa
    public static function printTotAnnual(){
        $tot_annual_expenses = 0;

        foreach (self::$companies as $company) {
            $tot_annual_expenses += $company->annualExpense();
        }

        echo "Il totale delle spese di tutte le aziende è " . self::formatMoney($tot_annual_expenses);
    }
}

// CREAZIONE DEGLI OGGETTI
$company1 = new Company('Aulab', 'Italia', 50);
$company2 = new Company('TechVision', 'Italia', 120);
$company3 = new Company('GreenFuture', 'Francia', 85);
$company4 = new Company('Nordic Solutions', 'Germania', 250);
$company5 = new Company('Startup Zero', 'Spagna', 0);


// STAMPA DIPENDENTI
$company1->printEmployees();
$company2->printEmployees();
$company3->printEmployees();
$company4->printEmployees();
$company5->printEmployees();


// STAMPA SPESE ANNUALI PER OGNI AZIENDA
$company1->printCompanyAnnual();
$company2->printCompanyAnnual();
$company3->printCompanyAnnual();
$company4->printCompanyAnnual();
$company5->printCompanyAnnual();


// STAMPA SOMMA SPESE ANNUALI DI TUTTE LE AZIENDE
Company::printTotAnnual();