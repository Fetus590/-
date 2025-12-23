<?php
$title="Отчет: движение собственности";
require "db.php";
require "header.php";

$sql = "
SELECT
  ro.object_id AS object_id,
  ro.address AS address,
  oc.class_name AS object_class,
  r.creation_date AS registry_date,
  ow.full_name AS owner,
  r.registry_authority AS registry_authority
FROM reestr r
JOIN realty_object ro ON ro.object_id = r.object_id
LEFT JOIN object_class oc ON oc.class_id = ro.class_id
JOIN owner ow ON ow.owner_id = r.owner_id
ORDER BY ro.object_id, r.creation_date;
";

echo "<div class='card'><h2>Отчет о движении собственности</h2>";
$res = mysqli_query($conn, $sql);
if(!$res) echo "<div class='err'>".h(mysqli_error($conn))."</div>";
else printTable($res);
echo "</div>";

mysqli_close($conn);
require "footer.php";
