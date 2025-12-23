<?php
$title="Объекты недвижимости";
require "db.php";
require "header.php";

$msg=""; $action=$_GET["action"]??""; $id=isset($_GET["id"])?(int)$_GET["id"]:0;

if($action==="delete" && $id>0){
  $st=mysqli_prepare($conn,"DELETE FROM realty_object WHERE object_id=?");
  mysqli_stmt_bind_param($st,"i",$id);
  mysqli_stmt_execute($st); mysqli_stmt_close($st);
  header("Location: objects.php"); exit;
}

if(isset($_POST["add"])){
  $address=$_POST["address"];
  $area=(float)$_POST["area"];
  $cad=$_POST["cadastral_number"];
  $class_id=(int)$_POST["class_id"];

  $st=mysqli_prepare($conn,"INSERT INTO realty_object(address,area,cadastral_number,class_id) VALUES(?,?,?,?)");
  mysqli_stmt_bind_param($st,"sdsi",$address,$area,$cad,$class_id);
  mysqli_stmt_execute($st); mysqli_stmt_close($st);
  $msg="Добавлено ✅";
}

if(isset($_POST["save"])){
  $object_id=(int)$_POST["object_id"];
  $address=$_POST["address"];
  $area=(float)$_POST["area"];
  $cad=$_POST["cadastral_number"];
  $class_id=(int)$_POST["class_id"];

  $st=mysqli_prepare($conn,"UPDATE realty_object SET address=?, area=?, cadastral_number=?, class_id=? WHERE object_id=?");
  mysqli_stmt_bind_param($st,"sdsii",$address,$area,$cad,$class_id,$object_id);
  mysqli_stmt_execute($st); mysqli_stmt_close($st);
  $msg="Сохранено ✅";
}

$classes=mysqli_query($conn,"SELECT class_id, class_name FROM object_class ORDER BY class_id");

$edit=null;
if($action==="edit" && $id>0){
  $st=mysqli_prepare($conn,"SELECT * FROM realty_object WHERE object_id=?");
  mysqli_stmt_bind_param($st,"i",$id);
  mysqli_stmt_execute($st);
  $res=mysqli_stmt_get_result($st);
  $edit=mysqli_fetch_assoc($res);
  mysqli_stmt_close($st);
}
?>
<div class="card">
  <h2>Объекты недвижимости</h2>
  <?php if($msg) echo "<div class='msg'>".h($msg)."</div>"; ?>

  <?php if($edit): ?>
    <h3>Редактирование #<?= (int)$edit["object_id"] ?></h3>
    <form method="post">
      <input type="hidden" name="object_id" value="<?= (int)$edit["object_id"] ?>">
      <label>Адрес</label>
      <input name="address" value="<?= h($edit["address"]) ?>" required>

      <div class="row">
        <div>
          <label>Площадь</label>
          <input type="number" step="0.01" name="area" value="<?= h($edit["area"]) ?>" required>
        </div>
        <div>
          <label>Кадастровый номер</label>
          <input name="cadastral_number" value="<?= h($edit["cadastral_number"]) ?>" required>
        </div>
      </div>

      <label>Класс</label>
      <select name="class_id">
        <?php mysqli_data_seek($classes,0); while($c=mysqli_fetch_assoc($classes)): ?>
          <option value="<?= (int)$c["class_id"] ?>" <?= ((int)$c["class_id"]===(int)$edit["class_id"])?"selected":"" ?>>
            <?= (int)$c["class_id"] ?> - <?= h($c["class_name"]) ?>
          </option>
        <?php endwhile; ?>
      </select>

      <button class="btn" name="save">Сохранить</button>
      <a class="btn secondary" href="objects.php">Отмена</a>
    </form>
  <?php else: ?>
    <h3>Добавить</h3>
    <form method="post">
      <label>Адрес</label>
      <input name="address" required>

      <div class="row">
        <div>
          <label>Площадь</label>
          <input type="number" step="0.01" name="area" required>
        </div>
        <div>
          <label>Кадастровый номер</label>
          <input name="cadastral_number" required>
        </div>
      </div>

      <label>Класс</label>
      <select name="class_id">
        <?php while($c=mysqli_fetch_assoc($classes)): ?>
          <option value="<?= (int)$c["class_id"] ?>"><?= (int)$c["class_id"] ?> - <?= h($c["class_name"]) ?></option>
        <?php endwhile; ?>
      </select>

      <button class="btn" name="add">Добавить</button>
    </form>
  <?php endif; ?>
</div>

<div class="card">
  <h3>Список</h3>
  <form method="get" class="filters">
    <?php
      $f_q = trim($_GET['q'] ?? '');
      $f_class = $_GET['f_class_id'] ?? '';
      $f_area_min = $_GET['area_min'] ?? '';
      $f_area_max = $_GET['area_max'] ?? '';

      $classesRes = mysqli_query($conn, "SELECT class_id, class_name FROM object_class ORDER BY class_id");
    ?>
    <label>Класс:
      <select name="f_class_id">
        <option value="">Все</option>
        <?php while($c = mysqli_fetch_assoc($classesRes)): ?>
          <option value="<?= (int)$c['class_id'] ?>" <?= ((string)$f_class === (string)$c['class_id']) ? 'selected' : '' ?>>
            <?= (int)$c['class_id'] ?> - <?= h($c['class_name']) ?>
          </option>
        <?php endwhile; ?>
      </select>
    </label>

    <label>Поиск (адрес/кадастр):
      <input type="text" name="q" value="<?= h($f_q) ?>" placeholder="Введите часть адреса или кадастрового номера">
    </label>

    <label>Площадь от:
      <input type="number" step="0.01" name="area_min" value="<?= h($f_area_min) ?>" style="width:110px;">
    </label>
    <label>до:
      <input type="number" step="0.01" name="area_max" value="<?= h($f_area_max) ?>" style="width:110px;">
    </label>

    <button class="btn" type="submit">Фильтровать</button>
    <a class="btn btn-secondary" href="objects.php">Сброс</a>
  </form>

  <?php
    $where = [];
    $params = [];
    $types = "";

    if($f_class !== ''){
      $where[] = "ro.class_id = ?";
      $params[] = (int)$f_class;
      $types .= "i";
    }

    if($f_q !== ''){
      $where[] = "(ro.address LIKE ? OR ro.cadastral_number LIKE ?)";
      $like = "%".$f_q."%";
      $params[] = $like; $types .= "s";
      $params[] = $like; $types .= "s";
    }

    if($f_area_min !== ''){
      $where[] = "ro.area >= ?";
      $params[] = (float)$f_area_min;
      $types .= "d";
    }

    if($f_area_max !== ''){
      $where[] = "ro.area <= ?";
      $params[] = (float)$f_area_max;
      $types .= "d";
    }

    $whereSql = $where ? ("WHERE ".implode(" AND ", $where)) : "";

    $sql = "
      SELECT ro.object_id, ro.address, ro.area, ro.cadastral_number, oc.class_name
      FROM realty_object ro
      JOIN object_class oc ON oc.class_id = ro.class_id
      $whereSql
      ORDER BY ro.object_id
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
      $id=(int)$r["object_id"];
      return "<a href='?action=edit&id=$id'>Редактировать</a> | ".
             "<a href='?action=delete&id=$id' onclick=\"return confirm('Удалить?')\">Удалить</a>";
    });

    mysqli_stmt_close($st);
    mysqli_close($conn);
  ?>
</div>
<?php require "footer.php"; ?>
