<?php

$docxPath = 'C:\kuliah\S7\SKRIPSI\DRAFT\FINAL DRAFT PROPOSAL_WAHYUNI PUTRA_223010503020.docx';

echo "Checking file: $docxPath\n";
if (!file_exists($docxPath)) {
    die("File not found: $docxPath\n");
}

$zip = new ZipArchive;
$res = $zip->open($docxPath);
if ($res === TRUE) {
    echo "Zip opened successfully.\n";
    if (($index = $zip->locateName('word/document.xml')) !== false) {
        echo "Found word/document.xml at index $index\n";
        $xmlData = $zip->getFromIndex($index);
        
        // Remove XML declaration and namespaces issues sometimes help
        $xmlData = preg_replace('/<w:t>/', '<text>', $xmlData);
        $xmlData = preg_replace('/<\/w:t>/', '</text>', $xmlData);
        
        // Simple regex extraction as fallback/primary if XML parsing is tricky with namespaces
        // Extract text between <w:t> tags (or <text> after replacement)
        // Original XML usually has <w:t>text</w:t> or <w:t xml:space="preserve">text</w:t>
        
        // Let's try a robust regex on the raw XML data
        preg_match_all('/<w:t[^>]*>(.*?)<\/w:t>/', $zip->getFromIndex($index), $matches);
        
        $fullText = "";
        if (!empty($matches[1])) {
              $fullText = implode(" ", $matches[1]);
         }
         
         echo "Extracted " . strlen($fullText) . " characters.\n";
         $outputPath = 'c:\laragon\www\skripsi-project\proposal_final.txt';
         file_put_contents($outputPath, $fullText);
         echo "Content saved to $outputPath\n";
         
         // Print first 500 chars to verify
         echo "Preview:\n" . substr($fullText, 0, 500) . "...\n";
         
     } else {
        echo "Could not find word/document.xml\n";
        // List files in zip to see what's there
        for($i = 0; $i < $zip->numFiles; $i++){
            echo "File: " . $zip->getNameIndex($i) . "\n";
        }
    }
    $zip->close();
} else {
    echo "Failed to open docx file. Error code: $res\n";
}
