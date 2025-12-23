<?php
function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function printTable($result, $actionsFn = null){
  echo "<div class='table-wrap'><table><tr>";
  while($f = mysqli_fetch_field($result)) echo "<th>".h($f->name)."</th>";
  if($actionsFn) echo "<th>Действия</th>";
  echo "</tr>";

  while($row = mysqli_fetch_assoc($result)){
    echo "<tr>";
    foreach($row as $cell) echo "<td>".h($cell)."</td>";
    if($actionsFn) echo "<td>".$actionsFn($row)."</td>";
    echo "</tr>";
  }
  echo "</table></div>";
}
?>
