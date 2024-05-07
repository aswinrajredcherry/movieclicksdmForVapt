<?php
include("../includes/config.php");
include("../includes/MysqliDb.php");

// Define your start and end dates
$start_date = '2024-04-22';
$end_date = '2024-05-01';

// Initialize MysqliDb
$dcobj = new MysqliDb(HOST, USER, PWD, DB);

// Your SQL query
$query = "SELECT 
            zn.zn_name AS th_zone,
            dm.dist_id,
            sh.sh_date,
            SUM(td_cnt) AS cnt,
            SUM(td_cnt * td_admin) AS admin,
            SUM(td_cnt * td_total) AS ttl
          FROM 
            mv_zone zn 
          LEFT JOIN 
            mv_theatre th ON zn.zn_id = th.th_zone 
          LEFT JOIN 
            mv_show sh ON sh.th_id = th.th_id AND sh.sh_date BETWEEN ? AND ? AND sh.mv_id = ? 
          LEFT JOIN 
            mv_ticket td ON th.th_id = td.th_id AND td.sh_id = sh.sh_id AND td.mv_id = ? 
          LEFT JOIN 
            mv_dcrmaster dm ON dm.th_id = th.th_id AND td.mv_id = dm.mv_id AND dm.dm_date = sh.sh_date 
          GROUP BY 
            zn.zn_name, dm.dist_id, sh.sh_date 
          ORDER BY 
            zn.zn_id ASC, sh.sh_date ASC";

// Execute the query
$result = $dcobj->rawQuery($query, array($start_date, $end_date, '1', '1'));
// echo $dcobj->getLastQuery();


// Array to hold the table data
$tableData = array();

// Loop through the result to organize data by zone and date
foreach ($result as $row) {
    $zone = $row['th_zone'];
    $date = $row['sh_date'];

    // Add zone if not already present
    if (!isset($tableData[$zone])) {
        $tableData[$zone] = array();
    }

    // Add date if not already present
    if (!isset($tableData[$zone][$date])) {
        $tableData[$zone][$date] = array(
            'cnt' => $row['cnt'],
            'admin' => $row['admin'],
            'ttl' => $row['ttl']
        );
    }
	echo "<br>".$zone."<br>".$date."<br>";
print_r($tableData[$zone][$date]);
}


// Output the table
echo '<div id="tblWrpr" class="table-responsive col-md-12"> 
        <table id="tblDcm" class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th width="15%">Zone</th>';

// Output the date columns
foreach ($tableData[key($tableData)] as $date => $data) {
	print_r($tableData[key($tableData)]);
    echo '<th colspan="3">' . $date . '</th>';exit;

}

echo '</tr>
        <tr>
            <th></th>';

// Output the column headers for cnt, admin, ttl for each date
foreach ($tableData[key($tableData)] as $date => $data) {
    echo '<th>Audience</th>
          <th>Net</th>
          <th>Gross</th>';
}

echo '</tr>
    </thead>';

// Output the table body
echo '<tbody>';

foreach ($tableData as $zone => $zoneData) {
    echo '<tr>
            <td>' . $zone . '</td>';

    foreach ($zoneData as $dateData) {
        echo '<td>' . $dateData['cnt'] . '</td>
              <td>' . $dateData['admin'] . '</td>
              <td>' . $dateData['ttl'] . '</td>';
    }

    echo '</tr>';
}

echo '</tbody></table></div>';

?>
