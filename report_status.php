<?php
$title="Отчет: состояние реестра";
require "db.php";
require "header.php";

$sql = "
SELECT
  ro.object_id AS object_id,
  ro.address AS address,
  ro.area AS area,
  ro.cadastral_number AS cadastral_number,
  oc.class_name AS object_class,

  r.creation_date AS last_registry_date,
  r.registry_authority AS registry_authority,
  ow.full_name AS current_owner,

  a.assessment_date AS last_assessment_date,
  a.cost AS last_assessment_cost,
  a.assessment_authority AS last_assessment_authority
FROM realty_object ro
LEFT JOIN object_class oc ON oc.class_id = ro.class_id
LEFT JOIN (
  SELECT rr.*
  FROM reestr rr
  JOIN (
    SELECT object_id, MAX(creation_date) AS max_date
    FROM reestr
    GROUP BY object_id
  ) m ON m.object_id = rr.object_id AND m.max_date = rr.creation_date
) r ON r.object_id = ro.object_id
LEFT JOIN owner ow ON ow.owner_id = r.owner_id
LEFT JOIN (
  SELECT aa.*
  FROM assessment aa
  JOIN (
    SELECT object_id, MAX(assessment_date) AS max_date
    FROM assessment
    GROUP BY object_id
  ) m ON m.object_id = aa.object_id AND m.max_date = aa.assessment_date
) a ON a.object_id = ro.object_id
ORDER BY ro.object_id;
";

echo "<div class='card'><h2>Отчет о состоянии реестра недвижимости</h2>";
$res = mysqli_query($conn, $sql);
if(!$res) echo "<div class='err'>".h(mysqli_error($conn))."</div>";
else printTable($res);
echo "</div>";

mysqli_close($conn);
require "footer.php";
