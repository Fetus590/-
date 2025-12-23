<?php
$title="Акты оценки";
require "db.php";
require "header.php";

$msg=""; $action=$_GET["action"]??""; $id=isset($_GET["id"])?(int)$_GET["id"]:0;

if($action==="delete" && $id>0){
  $st=mysqli_prepare($conn,"DELETE FROM assessment WHERE assessment_id=?");
  mysqli_stmt_bind_param($st,"i",$id);
  mysqli_stmt_execute($st); mysqli_stmt_close($st);
  header("Location: assessments.php"); exit;
}

if(isset($_POST["add"])){
  $object_id=(int)$_POST["object_id"];
  $date=$_POST["assessment_date"];
  $cost=(float)$_POST["cost"];
  $auth=$_POST["assessment_authority"];

  $st=mysqli_prepare($conn,"INSERT INTO assessment(object_id,assessment_date,cost,assessment_authority) VALUES(?,?,?,?)");
  mysqli_stmt_bind_param($st,"isds",$object_id,$date,$cost,$auth);
  mysqli_stmt_execute($st); mysqli_stmt_close($st);
  $msg="Добавлено ✅";
}

if(isset($_POST["save"])){
  $assessment_id=(int)$_POST["assessment_id"];
  $object_id=(int)$_POST["object_id"];
  $date=$_POST["assessment_date"];
  $cost=(float)$_POST["cost"];
  $auth=$_POST["assessment_authority"];

  $st=mysqli_prepare($conn,"UPDATE assessment SET object_id=?, assessment_date=?, cost=?, assessment_authority=? WHERE assessment_id=?");
  mysqli_stmt_bind_param($st,"isdsi",$object_id,$date,$cost,$auth,$assessment_id);
  mysqli_stmt_execute($st); mysqli_stmt_close($st);
  $msg="Сохранено ✅";
}

$objects=mysqli_query($conn,"SELECT object_id, address FROM realty_object ORDER BY object_id");

$edit=null;
if($action==="edit" && $id>0){
  $st=mysqli_prepare($conn,"SELECT * FROM assessment WHERE assessment_id=?");
  mysqli_stmt_bind_param($st,"i",$id);
  mysqli_stmt_execute($st);
  $res=mysqli_stmt_get_result($st);
  $edit=mysqli_fetch_assoc($res);
  mysqli_stmt_close($st);
}
?>
<div class="card">
  <h2>Акты оценки</h2>
  <?php if($msg) echo "<div class='msg'>".h($msg)."</div>"; ?>

  <?php if($edit): ?>
    <h3>Редактирование #<?= (int)$edit["assessment_id"] ?></h3>
    <form method="post">
      <input type="hidden" name="assessment_id" value="<?= (int)$edit["assessment_id"] ?>">
      <label>Объект</label>
      <select name="object_id">
        <?php mysqli_data_seek($objects,0); while($o=mysqli_fetch_assoc($objects)): ?>
          <option value="<?= (int)$o["object_id"] ?>" <?= ((int)$o["object_id"]===(int)$edit["object_id"])?"selected":"" ?>>
            <?= (int)$o["object_id"] ?> - <?= h($o["address"]) ?>
          </option>
        <?php endwhile; ?>
      </select>

      <div class="row">
        <div>
          <label>Дата оценки</label>
          <input type="date" name="assessment_date" value="<?= h($edit["assessment_date"]) ?>" required>
        </div>
        <div>
          <label>Стоимость</label>
          <input type="number" step="0.01" name="cost" value="<?= h($edit["cost"]) ?>" required>
        </div>
      </div>

      <label>Орган оценки</label>
      <input name="assessment_authority" value="<?= h($edit["assessment_authority"]) ?>" required>

      <button class="btn" name="save">Сохранить</button>
      <a class="btn secondary" href="assessments.php">Отмена</a>
    </form>
  <?php else: ?>
    <h3>Добавить</h3>
    <form method="post">
      <label>Объект</label>
      <select name="object_id">
        <?php while($o=mysqli_fetch_assoc($objects)): ?>
          <option value="<?= (int)$o["object_id"] ?>"><?= (int)$o["object_id"] ?> - <?= h($o["address"]) ?></option>
        <?php endwhile; ?>
      </select>

      <div class="row">
        <div>
          <label>Дата оценки</label>
          <input type="date" name="assessment_date" required>
        </div>
        <div>
          <label>Стоимость</label>
          <input type="number" step="0.01" name="cost" required>
        </div>
      </div>

      <label>Орган оценки</label>
      <input name="assessment_authority" required>

      <button class="btn" name="add">Добавить</button>
    </form>
  <?php endif; ?>
</div>

<div class="card">
  <h3>Список</h3>
  <form method="get" class="filters">
    <?php
      $f_object = $_GET['object_id'] ?? '';
      $f_date_from = $_GET['date_from'] ?? '';
      $f_date_to = $_GET['date_to'] ?? '';
      $f_cost_min = $_GET['cost_min'] ?? '';
      $f_cost_max = $_GET['cost_max'] ?? '';

      $objRes = mysqli_query($conn, "SELECT object_id, address FROM realty_object ORDER BY object_id");
    ?>
    <label>Объект:
      <select name="object_id">
        <option value="">Все</option>
        <?php while($o = mysqli_fetch_assoc($objRes)): ?>
          <option value="<?= (int)$o['object_id'] ?>" <?= ((string)$f_object === (string)$o['object_id'])?'selected':''; ?>>
            <?= (int)$o['object_id'] ?> - <?= h($o['address']) ?>
          </option>
        <?php endwhile; ?>
      </select>
    </label>

    <label>Дата от:
      <input type="date" name="date_from" value="<?= h($f_date_from) ?>">
    </label>
    <label>до:
      <input type="date" name="date_to" value="<?= h($f_date_to) ?>">
    </label>

    <label>Стоимость от:
      <input type="number" step="0.01" name="cost_min" value="<?= h($f_cost_min) ?>" style="width:140px;">
    </label>
    <label>до:
      <input type="number" step="0.01" name="cost_max" value="<?= h($f_cost_max) ?>" style="width:140px;">
    </label>

    <button class="btn" type="submit">Фильтровать</button>
    <a class="btn btn-secondary" href="assessments.php">Сброс</a>
  </form>

  <?php
    $where = [];
    $params = [];
    $types = "";

    if($f_object !== ''){
      $where[] = "a.object_id = ?";
      $params[] = (int)$f_object; $types .= "i";
    }
    if($f_date_from !== ''){
      $where[] = "a.assessment_date >= ?";
      $params[] = $f_date_from; $types .= "s";
    }
    if($f_date_to !== ''){
      $where[] = "a.assessment_date <= ?";
      $params[] = $f_date_to; $types .= "s";
    }
    if($f_cost_min !== ''){
      $where[] = "a.cost >= ?";
      $params[] = (float)$f_cost_min; $types .= "d";
    }
    if($f_cost_max !== ''){
      $where[] = "a.cost <= ?";
      $params[] = (float)$f_cost_max; $types .= "d";
    }

    $whereSql = $where ? ("WHERE ".implode(" AND ", $where)) : "";

    $sql = "
      SELECT a.assessment_id, a.assessment_date, a.cost, a.assessment_authority,
             a.object_id, ro.address
      FROM assessment a
      JOIN realty_object ro ON ro.object_id = a.object_id
      $whereSql
      ORDER BY a.assessment_id DESC
    ";

    $st = mysqli_prepare($conn, $sql);
    if($types !== ""){
      $bind = [];
      $bind[] = $types;
      foreach($params as $k => $v){ $bind[] = &$params[$k]; }
      call_user_func_array([$st, 'bind_param'], $bind);
    }
    mysqli_stmt_execute($st);
    $res = mysqli_stmt_get_result($st);

    printTable($res, function($r){
      $id=(int)$r["assessment_id"];
      return "<a href='?action=edit&id=$id'>Редактировать</a> | ".
             "<a href='?action=delete&id=$id' onclick=\"return confirm('Удалить?')\">Удалить</a>";
    });

    mysqli_stmt_close($st);
    mysqli_close($conn);
  ?>
</div>
<?php require "footer.php"; ?>
