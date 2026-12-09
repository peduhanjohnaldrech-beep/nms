<?php
namespace App\Helpers;

use Core\Database;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use Dompdf\Dompdf;
use Dompdf\Options;

class OPTExport
{
    private int    $year;
    private string $period;
    private string $barangay;
    private array  $rows;

    // Populated from first data row
    private string $municipality = '';
    private string $province     = '';
    private string $region       = '';

    public function __construct(int $year, string $period = '', string $barangay = '')
    {
        $this->year     = $year;
        $this->period   = $period;
        $this->barangay = $barangay;
        $this->rows     = $this->fetchData();
    }

    // ── Data ─────────────────────────────────────────────────────────────────

    private function fetchData(): array
    {
        $db        = Database::getInstance();
        $bnsFilter = \App\Models\Beneficiary::BNS_SUBMITTED_FILTER;

        $where  = [
            "b.deleted_at IS NULL",
            "b.validation_status = 'validated'",
            $bnsFilter,
            "a.validation_status = 'validated'",
            "a.assessment_year = ?",
        ];
        $params = [$this->year];
        if ($this->period)   { $where[] = "a.period = ?";   $params[] = $this->period; }
        if ($this->barangay) { $where[] = "b.barangay = ?"; $params[] = $this->barangay; }

        $stmt = $db->prepare(
            "SELECT a.age_in_months, a.weight_kg, a.height_cm,
                    a.nutritional_status, a.hfa_status, a.wflh_status, a.period,
                    b.last_name, b.first_name, b.sex,
                    b.purok_zone, b.mother_name, b.barangay,
                    b.city_municipality, b.province, b.region
             FROM assessments a
             JOIN beneficiaries b ON b.id = a.beneficiary_id
             WHERE " . implode(' AND ', $where) . "
             ORDER BY b.barangay, b.purok_zone, b.last_name, b.first_name"
        );
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        // Extract municipality/province/region from first matching row
        foreach ($rows as $r) {
            if (!$this->municipality && !empty($r['city_municipality'])) $this->municipality = $r['city_municipality'];
            if (!$this->province     && !empty($r['province']))          $this->province     = $r['province'];
            if (!$this->region       && !empty($r['region']))            $this->region       = $r['region'];
            if ($this->municipality && $this->province && $this->region) break;
        }

        return $rows;
    }

    // ── Shared label helpers ──────────────────────────────────────────────────

    private function titleLine(): string
    {
        $p = $this->period ? ' · ' . strtoupper($this->period) : '';
        return 'OPERATION TIMBANG (OPT) RESULTS — ' . $this->year . $p;
    }

    private function locationLine(): string
    {
        $parts = [];
        if ($this->province)   $parts[] = 'Province: ' . $this->province;
        if ($this->municipality) $parts[] = 'City/Municipality: ' . $this->municipality;
        if ($this->barangay)   $parts[] = 'Barangay: ' . $this->barangay;
        return implode('    ', $parts) ?: 'All Barangays';
    }

    // ── Excel ─────────────────────────────────────────────────────────────────

    public function generateExcel(): string
    {
        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('OPT Form 1B');

        $logoPath = BASE_PATH . '/public/img/logo.jpg';
        $lastCol  = 'K'; // 11 data columns (A–K)

        // ── Government header (rows 1–6) ─────────────────────────────────────
        foreach (['B1','B2','B3','B4','B5'] as $start) {
            $row = substr($start, 1);
            $sheet->mergeCells("B{$row}:{$lastCol}{$row}");
        }
        $sheet->mergeCells("B6:{$lastCol}6"); // spacer

        $region = $this->region ?: 'REGION VI - WESTERN VISAYAS';
        $sheet->setCellValue('B1', 'Republic of the Philippines');
        $sheet->setCellValue('B2', 'Department of Health');
        $sheet->setCellValue('B3', strtoupper($region));
        $sheet->setCellValue('B4', $this->titleLine());
        $sheet->setCellValue('B5', $this->locationLine());

        $hCenter = Alignment::HORIZONTAL_CENTER;
        $vCenter = Alignment::VERTICAL_CENTER;
        foreach (['B1','B2','B3','B4','B5'] as $c) {
            $sheet->getStyle($c)->getAlignment()->setHorizontal($hCenter)->setVertical($vCenter);
        }
        $sheet->getStyle('B1')->getFont()->setBold(true)->setSize(13);
        $sheet->getStyle('B2')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('B3')->getFont()->setBold(true)->setSize(11);
        $sheet->getStyle('B4')->getFont()->setBold(true)->setSize(11);
        $sheet->getStyle('B5')->getFont()->setSize(10);

        foreach ([1, 2, 3, 4, 5] as $r) $sheet->getRowDimension($r)->setRowHeight(22);
        $sheet->getRowDimension(6)->setRowHeight(5); // spacer

        // Logo in column A
        $sheet->getColumnDimension('A')->setWidth(14);
        if (file_exists($logoPath)) {
            $drawing = new Drawing();
            $drawing->setPath($logoPath);
            $drawing->setCoordinates('A1');
            $drawing->setHeight(88);
            $drawing->setOffsetX(4);
            $drawing->setOffsetY(4);
            $drawing->setWorksheet($sheet);
        }

        // ── Table header (row 7) ──────────────────────────────────────────────
        $headerRow = 7;
        $headers   = ['No.', "Purok/\nZone", "Mother's\nName", "Child's Full Name",
                       'Sex', "Age\n(mos)", "WFA\nStatus", "HFA\nStatus",
                       "WFLH\nStatus", "Weight\n(kg)", "Height\n(cm)"];
        $colWidths = [5, 13, 22, 22, 5, 7, 10, 10, 10, 9, 9];

        foreach ($headers as $i => $h) {
            $col  = Coordinate::stringFromColumnIndex($i + 1);
            $cell = $col . $headerRow;
            $sheet->setCellValue($cell, $h);
            $st = $sheet->getStyle($cell);
            $st->getFont()->setBold(true)->setSize(9)->getColor()->setRGB('FFFFFF');
            $st->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('1E3A5F');
            $st->getAlignment()->setHorizontal($hCenter)->setVertical($vCenter)->setWrapText(true);
            $sheet->getColumnDimensionByColumn($i + 1)->setWidth($colWidths[$i]);
        }
        $sheet->getRowDimension($headerRow)->setRowHeight(28);

        // ── Data rows (row 8+) ────────────────────────────────────────────────
        $rowNum = $headerRow + 1;
        foreach ($this->rows as $i => $row) {
            $name = trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? ''));
            $data = [
                $i + 1,
                $row['purok_zone']         ?? '',
                $row['mother_name']        ?? '',
                $name,
                $row['sex']                ?? '',
                $row['age_in_months']      ?? '',
                $row['nutritional_status'] ?? '',
                $row['hfa_status']         ?? '',
                $row['wflh_status']        ?? '',
                $row['weight_kg']          ?? '',
                $row['height_cm']          ?? '',
            ];
            $bg = $i % 2 === 0 ? 'F0F4FF' : 'FFFFFF';
            foreach ($data as $ci => $val) {
                $col  = Coordinate::stringFromColumnIndex($ci + 1);
                $cell = $col . $rowNum;
                $sheet->setCellValue($cell, $val);
                $st = $sheet->getStyle($cell);
                $st->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB($bg);
                $st->getAlignment()
                    ->setHorizontal($ci === 0 ? $hCenter : Alignment::HORIZONTAL_LEFT)
                    ->setVertical($vCenter);
                $st->getFont()->setSize(9);
            }
            $sheet->getRowDimension($rowNum)->setRowHeight(16);
            $rowNum++;
        }

        // ── Borders ───────────────────────────────────────────────────────────
        if ($rowNum > $headerRow + 1) {
            $tableEnd = "A{$headerRow}:{$lastCol}" . ($rowNum - 1);
            $sheet->getStyle($tableEnd)->getBorders()
                ->getAllBorders()->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB('AAAAAA');
            $sheet->getStyle("A{$headerRow}:{$lastCol}{$headerRow}")->getBorders()
                ->getAllBorders()->setBorderStyle(Border::BORDER_MEDIUM)->getColor()->setRGB('1E3A5F');
        }

        $sheet->freezePane('A' . ($headerRow + 1));

        $tmp = tempnam(sys_get_temp_dir(), 'opt_') . '.xlsx';
        (new Xlsx($spreadsheet))->save($tmp);
        $spreadsheet->disconnectWorksheets();
        return $tmp;
    }

    // ── PDF ───────────────────────────────────────────────────────────────────

    public function generatePDF(): string
    {
        $logoPath = BASE_PATH . '/public/img/logo.jpg';
        $logoTag  = '';
        if (file_exists($logoPath)) {
            $b64     = base64_encode(file_get_contents($logoPath));
            $logoTag = "<img src='data:image/jpeg;base64,{$b64}' style='height:70px;'>";
        }

        $region = htmlspecialchars($this->region ?: 'REGION VI - WESTERN VISAYAS');
        $title  = htmlspecialchars($this->titleLine());
        $loc    = htmlspecialchars($this->locationLine());

        $tbody = '';
        foreach ($this->rows as $i => $row) {
            $name = htmlspecialchars(trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? '')));
            $bg   = $i % 2 === 0 ? '#F0F4FF' : '#FFFFFF';
            $tbody .= "<tr style='background:{$bg}'>
                <td style='text-align:center'>" . ($i + 1) . "</td>
                <td>" . htmlspecialchars($row['purok_zone']    ?? '') . "</td>
                <td>" . htmlspecialchars($row['mother_name']   ?? '') . "</td>
                <td>{$name}</td>
                <td style='text-align:center'>" . htmlspecialchars($row['sex'] ?? '') . "</td>
                <td style='text-align:center'>" . htmlspecialchars((string)($row['age_in_months'] ?? '')) . "</td>
                <td style='text-align:center'>" . htmlspecialchars($row['nutritional_status'] ?? '') . "</td>
                <td style='text-align:center'>" . htmlspecialchars($row['hfa_status']  ?? '') . "</td>
                <td style='text-align:center'>" . htmlspecialchars($row['wflh_status'] ?? '') . "</td>
                <td style='text-align:center'>" . htmlspecialchars((string)($row['weight_kg'] ?? '')) . "</td>
                <td style='text-align:center'>" . htmlspecialchars((string)($row['height_cm'] ?? '')) . "</td>
            </tr>";
        }

        $html = <<<HTML
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
  body { font-family: Arial, sans-serif; font-size: 9pt; margin: 0; padding: 10px; }
  .hdr { display: table; width: 100%; margin-bottom: 8px; }
  .hdr-logo { display: table-cell; vertical-align: middle; width: 80px; padding-right: 10px; }
  .hdr-text { display: table-cell; vertical-align: middle; text-align: center; }
  .hdr-text h1 { margin: 0; font-size: 12pt; }
  .hdr-text h2 { margin: 0; font-size: 11pt; }
  .hdr-text h3 { margin: 0; font-size: 10pt; }
  .hdr-text p  { margin: 2px 0; font-size: 9.5pt; }
  table { width: 100%; border-collapse: collapse; font-size: 8pt; }
  th { background: #1E3A5F; color: #fff; padding: 4px 3px; text-align: center; border: 1px solid #666; }
  td { padding: 3px 4px; border: 1px solid #bbb; }
  .pg { text-align: right; font-size: 8pt; color: #888; margin-top: 6px; }
</style>
</head>
<body>
<div class="hdr">
  <div class="hdr-logo">{$logoTag}</div>
  <div class="hdr-text">
    <h1>Republic of the Philippines</h1>
    <h2>Department of Health</h2>
    <h3>{$region}</h3>
    <p><strong>{$title}</strong></p>
    <p>{$loc}</p>
  </div>
</div>
<table>
  <thead>
    <tr>
      <th style='width:4%'>No.</th>
      <th style='width:9%'>Purok/<br>Zone</th>
      <th style='width:14%'>Mother's Name</th>
      <th style='width:14%'>Child's Full Name</th>
      <th style='width:4%'>Sex</th>
      <th style='width:5%'>Age<br>(mos)</th>
      <th style='width:7%'>WFA<br>Status</th>
      <th style='width:7%'>HFA<br>Status</th>
      <th style='width:8%'>WFLH<br>Status</th>
      <th style='width:7%'>Weight<br>(kg)</th>
      <th style='width:7%'>Height<br>(cm)</th>
    </tr>
  </thead>
  <tbody>{$tbody}</tbody>
</table>
<p class="pg">Total: {count($this->rows)} record(s) &nbsp;|&nbsp; Generated: {date('Y-m-d H:i')}</p>
</body>
</html>
HTML;

        // Replace PHP expressions that ended up as literal strings in heredoc
        $html = str_replace(
            ['{count($this->rows)}', '{date(\'Y-m-d H:i\')}'],
            [count($this->rows),     date('Y-m-d H:i')],
            $html
        );

        $opts = new Options();
        $opts->set('defaultFont', 'Arial');
        $opts->set('isRemoteEnabled', false);
        $dompdf = new Dompdf($opts);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $tmp = tempnam(sys_get_temp_dir(), 'opt_') . '.pdf';
        file_put_contents($tmp, $dompdf->output());
        return $tmp;
    }
}
