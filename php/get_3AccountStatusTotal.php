<?php
error_reporting(0);
ini_set('display_errors', 0);

include('db_conn.php');
header('Content-Type: application/json');

// Pull layout month tracking arguments securely from request variables
$monthFilter = isset($_GET['month']) ? mysqli_real_escape_string($conn, $_GET['month']) : 'current';

// Enforce status filter condition 230 (Delivered) and ignore soft deleted assets
$whereClause = "WHERE is_deleted = 0 AND accStatus = 230"; 
$currentYear = date('Y');

if ($monthFilter === 'current') {
    $whereClause .= " AND MONTH(progressDate) = MONTH(CURRENT_DATE()) AND YEAR(progressDate) = '$currentYear'";
} elseif (in_array($monthFilter, ['Q1', 'Q2', 'Q3', 'Q4'])) {
    if ($monthFilter === 'Q1') $whereClause .= " AND MONTH(progressDate) IN (1, 2, 3)";
    if ($monthFilter === 'Q2') $whereClause .= " AND MONTH(progressDate) IN (4, 5, 6)";
    if ($monthFilter === 'Q3') $whereClause .= " AND MONTH(progressDate) IN (7, 8, 9)";
    if ($monthFilter === 'Q4') $whereClause .= " AND MONTH(progressDate) IN (10, 11, 12)";
    $whereClause .= " AND YEAR(progressDate) = '$currentYear'";
} elseif ($monthFilter === 'custom') {
    $dateFrom = isset($_GET['dateFrom']) ? mysqli_real_escape_string($conn, trim($_GET['dateFrom'])) : '';
    $dateTo = isset($_GET['dateTo']) ? mysqli_real_escape_string($conn, trim($_GET['dateTo'])) : '';
    
    if (!empty($dateFrom) && !empty($dateTo)) {
        $whereClause .= " AND progressDate BETWEEN '$dateFrom' AND '$dateTo'";
    } elseif (!empty($dateFrom)) {
        $whereClause .= " AND progressDate >= '$dateFrom'";
    } elseif (!empty($dateTo)) {
        $whereClause .= " AND progressDate <= '$dateTo'";
    }
} elseif ($monthFilter !== 'all' && preg_match('/^\d{2}$/', $monthFilter)) {
    $monthVal = intval($monthFilter);
    $whereClause .= " AND MONTH(progressDate) = $monthVal AND YEAR(progressDate) = '$currentYear'";
}

// Build query to select counts grouped strictly by cleaned region values
$query = "SELECT TRIM(UPPER(region1)) as region_name, COUNT(*) as total_count 
          FROM encoded 
          $whereClause 
          AND region1 IS NOT NULL 
          AND TRIM(region1) != ''
          GROUP BY TRIM(UPPER(region1))";

$result = mysqli_query($conn, $query);

// Setup baseline payload map structure
$response = [    
    'mm'         => 0,
    'calabarzon' => 0,
    'luzon'      => 0,
    'visayas'    => 0,
    'mindanao'   => 0,
    'total'      => 0,
    'success'    => true
];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $region = strtoupper(trim($row['region_name']));
        $count = intval($row['total_count']);
        
        if ($region === 'MM') {
            $response['mm'] = $count;
        } elseif ($region === 'CALABARZON') {
            $response['calabarzon'] = $count;
        } elseif ($region === 'LUZON') {
            $response['luzon'] = $count;
        } elseif ($region === 'VISAYAS') {
            $response['visayas'] = $count;
        } elseif ($region === 'MINDANAO') {
            $response['mindanao'] = $count;
        }
    }
    
    // Aggregated data total summary tally calculation
    $response['total'] = $response['mm'] + $response['calabarzon'] + $response['luzon'] + $response['visayas'] + $response['mindanao'];
} else {
    $response['success'] = false;
}

echo json_encode($response);
?>