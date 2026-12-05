<?php
    // error_reporting(E_ALL);ini_set('display_errors', 1);
    include_once "scouts_guides_config_file/scouts_guides_constant.php";
    include_once "scouts_guides_config_file/scouts_guides_db_connection.php";
    include_once "scouts_guides_config_file/scouts_guides_user_auth.php";
    include_once "scouts_guides_library_file/scouts_guides_user.php";
    require_once('tcpdf/tcpdf.php');

	$member_details_id = $_REQUEST['member_details_id'];
	
    $fetchSubjectObj = new User();
    $fetchMember = $fetchSubjectObj->fetchMemberDetailsBYID($member_details_id);
    $member_type = $fetchMember[0]['member_type'];

// Extend TCPDF class to customize header and footer
class CustomPDF extends TCPDF {
    function RotatedImage($file, $x, $y, $w, $h, $angle) {
        // Rotate and place image
        $this->StartTransform();
        $this->Rotate($angle, $x + ($w / 2), $y + ($h / 2));
        $this->Image($file, $x, $y, $w, $h);
        $this->StopTransform();
    }
    
    function Header() {
        $this->SetFont('helvetica', 'B', 12);
        $this->SetY(10);
        $this->Image('assets/images/bsg_logo_print.png', 10, 6, 25);
        $this->Image('assets/images/profile_print.png', 180, 6, 20);
        $this->SetX(50);
        $this->Cell(110, 6, 'PROGRESS CARD', 0, 1, 'C');
        $this->SetFont('helvetica', 'B', 14);
        $this->Cell(190, 8, 'THE BHARAT SCOUTS AND GUIDES', 0, 1, 'C');
        $this->SetFont('helvetica', '', 8);
        $this->Cell(190, 5, 'Lakshmi Mazumdar Bhawan, 16, Mahatma Gandhi Marg, Indraprastha Estate, New Delhi - 110002', 0, 1, 'C');
        $this->Cell(190, 5, 'GSTIN: 23AAA000000AA02 | Email: info@bsgindia.org | Phone: 011 23378667', 0, 1, 'C');
        $this->Ln(5);
        $this->SetDrawColor(0, 0, 0);
        $this->Line(10, $this->GetY(), 200, $this->GetY());
    }

    function Footer() {
        // Watermark applied last, so it's over everything
        $this->SetAlpha(0.2); // Adjust transparency for readability
        $this->RotatedImage('assets/images/bsg_watermark_logo.png',60,100,100,100,0);
        $this->SetAlpha(1); // Reset transparency

        // Footer text
        $this->SetY(-15);
        $this->SetFont('helvetica', 'I', 8);
        $this->Cell(0, 10, 'This is a Computer Generated Document | Page ' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages(), 0, 0, 'C');
    }
}

// Create PDF Object
$pdf = new CustomPDF();
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Lazr Tech');
$pdf->SetMargins(10, 20, 10);
$pdf->SetAutoPageBreak(TRUE, 2); // Further reduce space above footer
$pdf->AddPage();
$pdf->SetY(40); // Increase space below header

// Title
$pdf->SetFont('helvetica', 'B', 14);

// Set Heading
$pdf->SetFont('helvetica', 'B', 8);
$pdf->SetFillColor(30, 58, 138);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(190, 8, strtoupper($member_type) . ' PROGRESS CARD', 1, 1, 'C', true);

// Reset Colors for Table
$pdf->SetFont('helvetica', '', 8);
$pdf->SetFillColor(240, 248, 255);
$pdf->SetTextColor(0, 0, 0);

$pdf->Ln(5);


$fetchSubjectOfMemberType = $fetchSubjectObj->fetchSubjectOfMemberType($member_type);

// To count occurance of each group
$prev_group_no = null;
$rowspan_count = [];

// Table Details
if($member_type == 'cub'){
    
    $pdf->Cell(40, 8, 'Name:  '.$fetchMember[0]['member_name'], 1, 0, 'L', true);
    $pdf->Cell(50, 8, 'Name of the Cub:  '.$fetchMember[0]['member_name'], 1, 0, 'L', true);
    $pdf->Cell(50, 8, "Father's Name:  ".$fetchMember[0]['father_name'], 1, 0, 'L', true);
    $pdf->Cell(50, 8, "Mother's Name:  ".$fetchMember[0]['mother_name'], 1, 0, 'L', true);
    $pdf->Ln();
    $pdf->Cell(190, 8, 'Address:  '.$fetchMember[0]['address_communication'], 1, 0, 'L', true);
    $pdf->Ln();
    $pdf->Cell(40, 8, 'Contact No:  '.$fetchMember[0]['mobile_number'], 1, 0, 'L', true);
    $pdf->Cell(50, 8, 'Email ID:  '.$fetchMember[0]['email_id'], 1, 0, 'L', true);
    $pdf->Cell(50, 8, 'Aadhar No:  '.$fetchMember[0]['aadhar_no'], 1, 0, 'L', true);
    $pdf->Cell(50, 8, 'BSG UID NO:  '.$fetchMember[0]['uid_no'], 1, 0, 'L', true);
    $pdf->Ln();
    $pdf->Cell(40, 8, 'Date of Birth:  '.$fetchMember[0]['dob'], 1, 0, 'L', true);
    $pdf->Cell(50, 8, 'Date of Joining the Pack:  '.$fetchMember[0]['doj'], 1, 0, 'L', true);
    $pdf->Cell(100, 8, 'Name and Address of the Unit:  '.$fetchMember[0]['unit_name'].$fetchMember[0]['unit_address'], 1, 0, 'L', true);
    $pdf->Ln();
    $pdf->Cell(40, 8, 'Pin:  '.$fetchMember[0]['unit_pin'], 1, 0, 'L', true);
    $pdf->Cell(50, 8, 'Signature of Cub:  '.$fetchMember[0]['signature_member'], 1, 0, 'L', true);
    $pdf->Cell(100, 8, 'Signature of C.M:  '.$fetchMember[0]['signature_cm'], 1, 0, 'L', true);
    
} elseif($member_type == 'bulbul'){
    
    $pdf->Cell(40, 8, 'Name:  '.$fetchMember[0]['member_name'], 1, 0, 'L', true);
    $pdf->Cell(50, 8, 'Name of the Bulbul:  '.$fetchMember[0]['member_name'], 1, 0, 'L', true);
    $pdf->Cell(50, 8, "Father's Name:  ".$fetchMember[0]['father_name'], 1, 0, 'L', true);
    $pdf->Cell(50, 8, "Mother's Name:  ".$fetchMember[0]['mother_name'], 1, 0, 'L', true);
    $pdf->Ln();
    $pdf->Cell(190, 8, 'Address:  '.$fetchMember[0]['address_communication'], 1, 0, 'L', true);
    $pdf->Ln();
    $pdf->Cell(40, 8, 'Contact No:  '.$fetchMember[0]['mobile_number'], 1, 0, 'L', true);
    $pdf->Cell(50, 8, 'Email ID:  '.$fetchMember[0]['email_id'], 1, 0, 'L', true);
    $pdf->Cell(50, 8, 'Aadhar No:  '.$fetchMember[0]['aadhar_no'], 1, 0, 'L', true);
    $pdf->Cell(50, 8, 'BSG UID NO:  '.$fetchMember[0]['uid_no'], 1, 0, 'L', true);
    $pdf->Ln();
    $pdf->Cell(40, 8, 'Date of Birth:  '.$fetchMember[0]['dob'], 1, 0, 'L', true);
    $pdf->Cell(50, 8, 'Date of Joining the Flock:  '.$fetchMember[0]['doj'], 1, 0, 'L', true);
    $pdf->Cell(100, 8, 'Name and Address of the Unit:  '.$fetchMember[0]['unit_name'].$fetchMember[0]['unit_address'], 1, 0, 'L', true);
    $pdf->Ln();
    $pdf->Cell(40, 8, 'Pin:  '.$fetchMember[0]['unit_pin'], 1, 0, 'L', true);
    $pdf->Cell(50, 8, 'Signature of Bulbul:  '.$fetchMember[0]['signature_member'], 1, 0, 'L', true);
    $pdf->Cell(100, 8, 'Signature of F.L:  '.$fetchMember[0]['signature_fl'], 1, 0, 'L', true);
    
} else if($member_type == 'scout/guide'){
    
    $pdf->Cell(40, 8, 'Name:  '.$fetchMember[0]['member_name'], 1, 0, 'L', true);
    $pdf->Cell(50, 8, "Father's Name:  ".$fetchMember[0]['father_name'], 1, 0, 'L', true);
    $pdf->Cell(50, 8, "Mother's Name:  ".$fetchMember[0]['mother_name'], 1, 0, 'L', true);
    $pdf->Cell(50, 8, 'Date of Birth:  '.$fetchMember[0]['dob'], 1, 0, 'L', true);
    $pdf->Ln();
    $pdf->Cell(190, 8, 'Home Address:  '.$fetchMember[0]['address_communication'], 1, 0, 'L', true);
    $pdf->Ln();
    $pdf->Cell(40, 8, 'Contact No:  '.$fetchMember[0]['mobile_number'], 1, 0, 'L', true);
    $pdf->Cell(50, 8, 'Email ID:  '.$fetchMember[0]['email_id'], 1, 0, 'L', true);
    $pdf->Cell(50, 8, 'Aadhar No:  '.$fetchMember[0]['aadhar_no'], 1, 0, 'L', true);
    $pdf->Cell(50, 8, 'UID NO:  '.$fetchMember[0]['uid_no'], 1, 0, 'L', true);
    $pdf->Ln();
    $pdf->Cell(90, 8, 'Name of the Troop / Company:  '.$fetchMember[0]['troop_or_company'], 1, 0, 'L', true);
    $pdf->Cell(50, 8, 'Date of Joining the Unit:  '.$fetchMember[0]['doj'], 1, 0, 'L', true);
    $pdf->Cell(50, 8, 'Date of Investiture:  '.$fetchMember[0]['date_of_investiture'], 1, 0, 'L', true);
    $pdf->Ln();
    $pdf->Cell(190, 8, 'Unit Address:  '.$fetchMember[0]['unit_address'], 1, 0, 'L', true);
    $pdf->Ln();
    $pdf->Cell(40, 8, 'Pin:  '.$fetchMember[0]['unit_pin'], 1, 0, 'L', true);
    $pdf->Cell(50, 8, 'Date of Leaving the Unit:  '.$fetchMember[0]['date_of_leaving'], 1, 0, 'L', true);
    $pdf->Cell(100, 8, 'Signature of Scout/Guide:  '.$fetchMember[0]['signature_member'], 1, 0, 'L', true);
    
} else {
    
    $pdf->Cell(70, 8, 'Name:  '.$fetchMember[0]['member_name'], 1, 0, 'L', true);
    $pdf->Cell(60, 8, "Father's Name:  ".$fetchMember[0]['father_name'], 1, 0, 'L', true);
    $pdf->Cell(60, 8, "Mother's Name:  ".$fetchMember[0]['mother_name'], 1, 0, 'L', true);
    $pdf->Ln();
    $pdf->Cell(190, 8, 'Address:  '.$fetchMember[0]['address_communication'], 1, 0, 'L', true);
    $pdf->Ln();
    $pdf->Cell(70, 8, 'Contact No:  '.$fetchMember[0]['mobile_number'], 1, 0, 'L', true);
    $pdf->Cell(60, 8, 'Email ID:  '.$fetchMember[0]['email_id'], 1, 0, 'L', true);
    $pdf->Cell(60, 8, 'Aadhar No:  '.$fetchMember[0]['aadhar_no'], 1, 0, 'L', true);
    $pdf->Ln();
    $pdf->Cell(50, 8, 'Date of Birth:  '.$fetchMember[0]['dob'], 1, 0, 'L', true);
    $pdf->Cell(50, 8, 'Date of Joining:  '.$fetchMember[0]['doj'], 1, 0, 'L', true);
    $pdf->Cell(40, 8, 'Date of Investiture:  '.$fetchMember[0]['date_of_investiture'], 1, 0, 'L', true);
    $pdf->Cell(50, 8, 'Date of Leaving the Unit:  '.$fetchMember[0]['date_of_leaving'], 1, 0, 'L', true);
    $pdf->Ln();
    $pdf->Cell(190, 8, 'Unit Address:  '.$fetchMember[0]['unit_address'], 1, 0, 'L', true);
    $pdf->Ln();
    $pdf->Cell(90, 8, 'Name of the Crew/Team:  '.$fetchMember[0]['crew_or_team'], 1, 0, 'L', true);
    $pdf->Cell(50, 8, 'Pin:  '.$fetchMember[0]['unit_pin'], 1, 0, 'L', true);
    $pdf->Cell(50, 8, 'Signature of Scout/Guide:  '.$fetchMember[0]['signature_member'], 1, 0, 'L', true);

}

$pdf->Ln(13);

foreach ($fetchSubjectOfMemberType as $subject) {
    $exam_name = $subject['exam_name'];

    // Exam Name Heading
    $pdf->SetFont('helvetica', 'B', 8);
    $pdf->SetFillColor(30, 58, 138);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->Cell(190, 8, $exam_name, 1, 1, 'C', true);
    $pdf->Ln(5);

    // **Adjust content height before adding new page**
    if ($pdf->GetY() > 270) {  
        $pdf->AddPage();
        $pdf->SetY(40);
    }

    // Reset Colors for Table
    $pdf->SetFont('helvetica', '', 8);
    $pdf->SetFillColor(240, 248, 255);
    $pdf->SetTextColor(0, 0, 0);

    // Table Header
    $pdf->Cell(20, 8, 'SL No', 1, 0, 'L', true);
    $pdf->Cell(100, 8, 'Subject', 1, 0, 'L', true);
    $pdf->Cell(35, 8, 'Date of Passing', 1, 0, 'L', true);
    $pdf->Cell(35, 8, 'Signature of Examiner', 1, 1, 'L', true);

    $fetchSubjectOfMemberExamType = $fetchSubjectObj->fetchSubjectOfMemberExamType($member_type, $exam_name);

    // Count occurrences of each group_no for rowspan
    $rowspan_count = [];
    foreach ($fetchSubjectOfMemberExamType as $fetch) {
        $group_no = $fetch['group_no'];
        if (!isset($rowspan_count[$group_no])) {
            $rowspan_count[$group_no] = 0;
        }
        $rowspan_count[$group_no]++;
    }

    // Keep track of printed groups to avoid duplication
    $printed_groups = [];

    foreach ($fetchSubjectOfMemberExamType as $fetchSubjectOfMemberExamType) {
        // Row Data
        $pdf->SetFont('helvetica', '', 8);
        $pdf->SetFillColor(255, 255, 255);
        $pdf->SetTextColor(0, 0, 0);
        
        $subject_id = $fetchSubjectOfMemberExamType['subject_id'];
        $fetchResult = $fetchSubjectObj->fetchResultOfMember($member_details_id, $subject_id, $exam_name);
    
        if (count($fetchResult) > 0) {
            $group_no = $fetchResult[0]['group_no'];
            $subject_title = $fetchResult[0]['subject_title'];
            $subject_name = $fetchResult[0]['subject_name'];
            $date_of_passing = $fetchResult[0]['date_of_passing'];
            $examiner_signature = $fetchResult[0]['examiner_signature'];
        } else {
            $group_no = $fetchSubjectOfMemberExamType['group_no'];
            $subject_title = $fetchSubjectOfMemberExamType['subject_title'];
            $subject_name = $fetchSubjectOfMemberExamType['subject_name'];
            $date_of_passing = $fetchSubjectOfMemberExamType['date_of_passing'];
            $examiner_signature = $fetchSubjectOfMemberExamType['examiner_signature'];
        }
    
        // **Calculate Required Space for Row**
        $row_height = 8;
        if (!in_array($group_no, $printed_groups)) {
            $row_height = 8 * $rowspan_count[$group_no]; // Adjust row height for rowspan
        }
    
        $required_space = $row_height + 10; // Space needed for this row (including padding)
        $current_y = $pdf->GetY();
        $page_height = 285; // Adjust based on footer margin
    
        // **Check if Enough Space is Available**
        if (($current_y + $required_space) > $page_height) {
            $pdf->AddPage();
            $pdf->SetY(40); // Ensure content starts below the header
        }
    
        // **Save Current Position**
        $startX = $pdf->GetX();
        $startY = $pdf->GetY();
    
        // **Print `group_no` Only for the First Occurrence**
        if (!in_array($group_no, $printed_groups)) {
            $pdf->MultiCell(20, $row_height, $group_no, 1, 'C', true);
            $printed_groups[] = $group_no;
    
            // Move back to the same row to continue printing other cells
            $pdf->SetXY($startX + 20, $startY);
        } else {
            $pdf->SetX($startX + 20); // Skip the column width
        }
    
        // **Print Other Columns Without Breaking the Row**
        $pdf->Cell(100, 8, $subject_title . "\n" . $subject_name, 1, 0, 'L', true);
        $pdf->Cell(35, 8, $date_of_passing, 1, 0, 'L', true);
        $pdf->Cell(35, 8, $examiner_signature, 1, 1, 'L', true);
    }


    $pdf->Ln(5); // Decreased space between exam sections
}

if($member_type == 'cub' || $member_type == 'bulbul'){
    $pdf->Cell(190, 8, 'Going Up Ceremony:_____________________', 0, 1, 'L', true);
    $pdf->Ln(3);
    $pdf->Cell(190, 8, 'Date of Leaving Pack:__________________', 0, 1, 'L', true);
} else {
    $pdf->Cell(190, 8, 'Note:  Refer to APRO Part II/III for detailed syllabus to complete the advancement Badge Test.', 0, 1, 'L', true);
    $pdf->Ln(3);
    $pdf->Cell(190, 8, 'II. This card must be produced during all advancement badge tests.', 0, 1, 'L', true);
}

// Save the PDF
$folder = "progress_card/";
if (!file_exists($folder)) {
    mkdir($folder, 0777, true);
}

$created_date = date('YmdHis');
$filename = $created_date . '.pdf';
$file_path = $folder . $filename;

$pdf->Output(__DIR__ . "/" . $file_path, 'F');
header("Location:view_pdf.php?file=$filename");
exit;

?>