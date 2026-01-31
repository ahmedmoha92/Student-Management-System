<?php
require_once './fpdf/fpdf.php';
class Etudiant{
    public int $id;
    public string $name, $image;
    private float $math,$info;
    public function __construct(int $id, string $nom, float $math,float $info,string $image){
        $this->id = $id;$this->name = $nom; 
        $this->math = (float)$math; $this->info = (float)$info;
        $this->image = $image;
    }
    public function __get($name){
        return $this->$name;
    }
    public function __set($name,$value){
        $this->$name = $value;
    }
    public function calcule_moyenne(){
        return round(($this->math + $this->info)/2,3);
    }
    public function observation(){
        $v = $this->calcule_moyenne();
        $col = ($v >= 10) ? 'green' : 'red';
        $n = ($v >= 10) ? 'a' : "n'a pas";
        return "<p style='background-color:$col; color:white;'>Votre admission $n été retenue.</p>";
    }
    public function obs($note){
        return $note >= 10 ? "Votre admission a ete retenue" : "Votre admission n'est pas ete retenue";
    }
    public function imprimer() {
        $pdf = new FPDF();
        $pdf->AddPage();
        $imagePath = 'logo.png';
        if (file_exists($imagePath)){
            list($width, $height) = getimagesize($imagePath);
            $reelWidth = 130;
            $ratio = $height / $width;
            $reelHeight = $reelWidth * $ratio;
            $pageWidth = $pdf->GetPageWidth();
            $x = ($pageWidth - $reelWidth) / 2;
            $pdf->Image($imagePath, $x, 10, $reelWidth, $reelHeight);
            $y = 10 + $reelHeight + 20;
        } else {
            $y = 30;
        }
        $pdf->SetFont('Times', 'B', 16);
        $pdf->SetXY(10, $y);
        $pdf->Cell(0, 10, 'Nom et Prenom : ' . ($this->name ?? 'N/A'), 0, 1, 'L');
        $pdf->SetXY(10, $y += 10);
        $data = [
            ['Matiere', 'Note', 'Observation'],
            ['Math', $this->math ?? 'N/A', $this->obs($this->math ?? 0)],
            ['Info', $this->info ?? 'N/A', $this->obs($this->info ?? 0)]
        ];
        $columnWidths = [];
        foreach ($data[0] as $col) {
            $maxWidth = 10; 
            foreach ($data as $row) {
                $maxWidth = max($maxWidth, $pdf->GetStringWidth($row[array_search($col, $data[0])]) + 10);
            }
            $columnWidths[] = $maxWidth;
        }
        $tableWidth = array_sum($columnWidths);
        $pageWidth = $pdf->GetPageWidth();
        $x = ($pageWidth - $tableWidth) / 2;
        $pdf->SetXY($x, $y += 20);
        $pdf->SetFont('Arial', 'B', 12);
        foreach ($data[0] as $key => $value) {
            $pdf->Cell($columnWidths[$key], 10, $value, 1, 0, 'C');
        }
        $pdf->Ln();
        $pdf->SetFont('Times', '', 12);
        foreach (array_slice($data, 1) as $row) {
            $pdf->SetX($x);
            foreach ($row as $key => $value) {
                $pdf->Cell($columnWidths[$key], 10, $value, 1, 0, 'C');
            }
            $pdf->Ln();
        }
        $pdf->SetFont('Times', 'B', 16);
        $y += (count($data) * 10) + 10;
        $pdf->SetXY(10, $y);
        $pdf->Cell(0, 10, 'Moyenne : ' . $this->calcule_moyenne(), 0, 1, 'L');
        $fileName = ($this->name ?? 'document') . '.pdf';
        $pdf->Output('F', $fileName);
    }    
}
?>