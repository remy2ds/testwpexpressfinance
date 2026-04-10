<?php
/*
 * Converts CSV to JSON
 * Example uses Google Spreadsheet CSV feed
 * csvToArray function I think I found on php.net
 */
header('Content-type: application/json');
// Set your CSV feed


function clean($string) {
   $string = str_replace(' ', '-', $string); // Replaces all spaces with hyphens.
   $string = preg_replace('/[^A-Za-z0-9\-]/', '', $string); // Removes special chars.

   return preg_replace('/-+/', '-', $string); // Replaces multiple hyphens with single one.
}



$feed = $_GET['t'];


//$feed = 'PAT.csv';

// Arrays we'll use later
$keys = array();
$newArray = array();
// Function to convert CSV into associative array

function csvToArray($file, $delimiter) {
	
	if (!file_exists($file)) 
	{
			die();
	}
	
    if (($handle = fopen($file, 'r')) !== FALSE) {
        $i = 0;
        while (($lineArray = fgetcsv($handle, 4000, $delimiter, '"')) !== FALSE) {
            for ($j = 0; $j < count($lineArray); $j++) {
                $arr[$i][$j] = $lineArray[$j];
            }
            $i++;
        }
		
        fclose($handle);
    }
	
		
    return $arr;
}
// Do it
$data = csvToArray($feed.".csv", ';');

// Set number of elements (minus 1 because we shift off the first row)
$count = count($data) - 2;

//Use seconde row for names
$productNAME = array_shift($data);
$labels = array_shift($data);
foreach ($labels as $label) {
    $keys[] = $label;
}
// Add Ids, just in case we want them later
$keys[] = 'id';
for ($i = 0; $i < $count; $i++) {
    $data[$i][] = $i;
}

// Bring it all together
for ($j = 0; $j < $count; $j++) {
    $d = array_combine($keys, $data[$j]);
    $newArray[$j] = $d;
}

array_unshift($newArray,$productNAME);

// Print it out as JSON
echo json_encode($newArray);
?>