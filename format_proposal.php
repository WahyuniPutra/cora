<?php
$content = file_get_contents('c:\laragon\www\skripsi-project\proposal_content.txt');

// Add newlines after periods to make it readable
$formatted = str_replace('. ', ".\n", $content);

// Also try to break on common headers if they are stuck together
$headers = ['BAB I', 'BAB II', 'BAB III', 'BAB IV', 'DAFTAR PUSTAKA', 'LANDASAN TEORI', 'METODOLOGI', 'HASIL DAN PEMBAHASAN'];
foreach ($headers as $header) {
    $formatted = str_replace($header, "\n\n$header\n", $formatted);
}

file_put_contents('c:\laragon\www\skripsi-project\formatted_proposal.txt', $formatted);
echo "Formatted " . strlen($formatted) . " characters.\n";
