<?php
class ExcelReader {
    public static function read($filePath) {
        // For this simplified version, we'll parse a basic CSV file
        // In a real application, you would use a library like PhpSpreadsheet
        
        $data = [];
        if (($handle = fopen($filePath, "r")) !== FALSE) {
            $header = fgetcsv($handle, 1000, ",");
            $headerCount = count($header);
            while (($row = fgetcsv($handle, 1000, ",")) !== FALSE) {
                if (!empty(array_filter($row))) { // Skip empty rows
                    // Ensure the row has the same number of elements as the header
                    if (count($row) == $headerCount) {
                        $data[] = array_combine($header, $row);
                    } else {
                        // Pad the row with empty values if it has fewer elements
                        $paddedRow = array_pad($row, $headerCount, "");
                        $data[] = array_combine($header, $paddedRow);
                    }
                }
            }
            fclose($handle);
        }
        return $data;
    }
    
    public static function validateData($data) {
        $validated = [];
        $errors = [];
        
        foreach ($data as $index => $row) {
            $isValid = true;
            $rowErrors = [];
            
            // Check required fields
            if (empty($row['student_id'])) {
                $isValid = false;
                $rowErrors[] = "Student ID is required";
            }
            
            if (empty($row['name'])) {
                $isValid = false;
                $rowErrors[] = "Name is required";
            }
            
            // Validate dates if present
            if (!empty($row['dob']) && !self::validateDate($row['dob'])) {
                $isValid = false;
                $rowErrors[] = "Invalid DOB format";
            }
            
            if (!empty($row['admission_date']) && !self::validateDate($row['admission_date'])) {
                $isValid = false;
                $rowErrors[] = "Invalid Admission Date format";
            }
            
            if (!empty($row['leaving_date']) && !self::validateDate($row['leaving_date'])) {
                $isValid = false;
                $rowErrors[] = "Invalid Leaving Date format";
            }
            
            if ($isValid) {
                $validated[] = $row;
            } else {
                $errors[$index] = $rowErrors;
            }
        }
        
        return ['valid' => $validated, 'errors' => $errors];
    }
    
    private static function validateDate($date) {
        // Try Y-m-d format first
        $d = DateTime::createFromFormat('Y-m-d', $date);
        if ($d && $d->format('Y-m-d') === $date) {
            return true;
        }
        
        // Try d-m-Y format (DD-MM-YYYY)
        $d = DateTime::createFromFormat('d-m-Y', $date);
        if ($d && $d->format('d-m-Y') === $date) {
            return true;
        }
        
        return false;
    }
}
?>