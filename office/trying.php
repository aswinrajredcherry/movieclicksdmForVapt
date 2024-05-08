<?php
$yourArray = array(
  array(
      "sh_date" => "",
      "cnt" => "",
      "admin" => "",
      "exp" => "",
      "scnt" => 0,
      "ttl" => "",
      "th_zone" => "Trivandrum Zone",
      "dist_id" => ""
  ),
  array(
      "sh_date" => "2024-04-23",
      "cnt" => 80,
      "admin" => 6421.7602539062,
      "exp" => "",
      "scnt" => 1,
      "ttl" => 8000,
      "th_zone" => "Kottayam Zone",
      "dist_id" => ""
  ),
  array(
      "sh_date" => "2024-04-27",
      "cnt" => 301,
      "admin" => 24161.872955322,
      "exp" => "",
      "scnt" => 2,
      "ttl" => 30100,
      "th_zone" => "Kottayam Zone",
      "dist_id" => ""
  ),
  array(
      "sh_date" => "",
      "cnt" => "",
      "admin" => "",
      "exp" => "",
      "scnt" => 0,
      "ttl" => "",
      "th_zone" => "Kottayam Zone",
      "dist_id" => ""
  ),
  array(
      "sh_date" => "2024-04-22",
      "cnt" => 5300,
      "admin" => 512915.61584473,
      "exp" => 2412,
      "scnt" => 11,
      "ttl" => 655000,
      "th_zone" => "Ernakulam Zone",
      "dist_id" => ""
  ),
  // Add more data as needed
);

// Group the array data by th_zone
$groupedData = array();
foreach ($yourArray as $data) {
    $groupedData[$data['th_zone']][] = $data;
}

// Iterate over each th_zone
foreach ($groupedData as $zone => $dataByZone) {
    ?>
    <table>
    <thead>
        <tr>
            <th width="15%" colspan="4"><?php echo $zone; ?></th>
        </tr>
        <tr>
            <th>Date</th>
            <th>Admin</th>
            <th>Ttl</th>
            <th>Cnt</th>
        </tr>
    </thead>
    <tbody>
    <?php
    // Iterate over each data row for the current th_zone
    foreach ($dataByZone as $row) {
        ?>
        <tr>
            <td><?php echo $row['sh_date'] ? $row['sh_date'] : 'nil'; ?></td>
            <td><?php echo $row['admin']; ?></td>
            <td><?php echo $row['ttl']; ?></td>
            <td><?php echo $row['cnt']; ?></td>
        </tr>
        <?php
    }
    ?>
    </tbody>
    </table>
    <?php
}
?>
