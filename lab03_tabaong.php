<?php

class Employee{
    public $name =""; 
    public $status="";
    public $exemptions, $prevPay,$wage, $hours;
    public $pay, $ytd, $fica;
    public $fed, $net;

    public function __construct($name, $wage, $hours, $exemptions, $status, $prevPay) {
        $this->name = $name;
        $this->wage = $wage;
        $this->hours = $hours;
        $this->exemptions = $exemptions;
        $this->status = $status;
        $this->prevPay = $prevPay;
    }
    public function grossPay(){
    if ($this->hours <= 40) {
        return $this->hours*$this->wage;
    } else {
        return 40 * $this->wage + ($this->hours - 40) * 1.5 * $this->wage;
    }}
    
    public function ytdPay() {
        return $this->prevPay + $this->grossPay();
    }

    public function ficaTax(){
        $pay =$this->grosspay();
        $totalPay= $this->ytdPay();

        $socialSecurity = 0;
        if ($totalPay <= 90000) {
            $socialSecurity = 0.062 * $pay;
        } elseif ($this->prevPay < 90000) {
            $socialSecurity = 0.062 * (90000 - $this->prevPay);
        }

        $medicare = 0.0145 * $pay;
        return round($socialSecurity + $medicare, 2);
    }
    public function fedTax() {
        $pay = $this->grossPay();
        $adjPay = $pay - (61.54 * $this->exemptions);
        if ($adjPay < 0) $adjPay = 0;

        $tax = 0;

        if ($this->status == "S") {
            if ($adjPay <= 51) $tax = 0;
            elseif ($adjPay <= 188) $tax = 0.10 * ($adjPay - 51);
            elseif ($adjPay <= 606) $tax = 13.70 + 0.15 * ($adjPay - 188);
            elseif ($adjPay <= 1341) $tax = 76.40 + 0.25 * ($adjPay - 606);
            elseif ($adjPay <= 2922) $tax = 260.15 + 0.28 * ($adjPay - 1341);
            elseif ($adjPay <= 6313) $tax = 702.83 + 0.33 * ($adjPay - 2922);
            else $tax = 1821.86 + 0.35 * ($adjPay - 6313);
        } else { // Married
            if ($adjPay <= 154) $tax = 0;
            elseif ($adjPay <= 435) $tax = 0.10 * ($adjPay - 154);
            elseif ($adjPay <= 1273) $tax = 28.10 + 0.15 * ($adjPay - 435);
            elseif ($adjPay <= 2322) $tax = 153.80 + 0.25 * ($adjPay - 1273);
            elseif ($adjPay <= 3646) $tax = 416.05 + 0.28 * ($adjPay - 2322);
            elseif ($adjPay <= 6409) $tax = 786.77 + 0.33 * ($adjPay - 3646);
            else $tax = 1698.56 + 0.35 * ($adjPay - 6409);
        }

        return round($tax, 2);
    }
     public function netPay() {
        return $this->grossPay() - $this->ficaTax() - $this->fedTax();
    }
}
$employeeData= [
    ["name" => "Al Clark", "wage" => 45.50, "hours" => 38, "exemptions" => 4, "status" => "M", "prevPay" => 88600.00],
    ["name" => "Ann Miller", "wage" => 44.00, "hours" => 35, "exemptions" => 3, "status" => "M", "prevPay" => 68200.00],
    ["name" => "John Smith", "wage" => 17.95, "hours" => 50, "exemptions" => 1, "status" => "S", "prevPay" => 30604.75],
    ["name" => "Sue Taylor", "wage" => 25.50, "hours" => 43, "exemptions" => 2, "status" => "S", "prevPay" => 36295.50]
];

$employees=[];
foreach ($employeeData as $data){
    $employee= new Employee(
        $data["name"],
        $data["wage"],
        $data["hours"],
        $data["exemptions"],
        $data["status"],
        $data["prevPay"]
    );
    $employee->pay = $employee->grossPay();
    $employee->ytd = $employee->ytdPay();
    $employee->fica = $employee->ficaTax();
    $employee->fed = $employee->fedTax();
    $employee->net = $employee->netPay();

    $employees[] = $employee;

}
// Header
echo str_pad("Employee Name", 20) . 
     str_pad("Gross Pay", 20) . 
     str_pad("YTD Earnings", 20) . 
     str_pad("FICA Taxes", 20) . 
     str_pad("Income Tax", 20) . 
     str_pad("Net Pay", 15) . "\n";

echo str_repeat("-", 115) . "\n";

// Read each employee
foreach ($employees as $emp) {
    // Output results 
    echo str_pad($emp->name, 20) . 
         str_pad("$" . number_format($emp->pay, 2), 20) . 
         str_pad("$" . number_format($emp->ytd, 2), 20) . 
         str_pad("$" . number_format($emp->fica, 2), 20) . 
         str_pad("$" . number_format($emp->fed, 2), 20) . 
         str_pad("$" . number_format($emp->net, 2), 15) . "\n";
}
?>
