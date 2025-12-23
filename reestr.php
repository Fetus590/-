<?php
$title="Реестр недвижимости";
require "db.php";
require "header.php";

$msg=""; $action=$_GET["action"]??""; $id=isset($_GET["id"])?(int)$_GET["id"]:0;

if($action==="delete" && $id>0){
  $st=mysqli_prepare($conn,"DELETE FROM reestr WHERE reestr_id=?");
  mysqli_stmt_bind_param($st,"i",$id);
  mysqli_stmt_execute($st); mysqli_stmt_close($st);
  header("Location: reestr.php"); exit;
}

if(isset($_POST["add"])){
  $object_id=(int)$_POST["object_id"];
  $owner_id=(int)$_POST["owner_id"];
  $date=$_POST["creation_date"];
  $auth=$_POST["registry_authority"];

  $st=mysqli_prepare($conn,"INSERT INTO reestr(object_id,owner_id,creation_date,registry_authority) VALUES(?,?,?,?)");
  mysqli_stmt_bind_param($st,"iiss",$object_id,$owner_id,$date,$auth);
  mysqli_stmt_execute($st); mysqli_stmt_close($st);
  $msg="Добавлено ✅";
}

if(isset($_POST["save"])){
  $reestr_id=(int)$_POST["reestr_id"];
  $object_id=(int)$_POST["object_id"];
  $owner_id=(int)$_POST["owner_id"];
  $date=$_POST["creation_date"];
  $auth=$_POST["registry_authority"];

  $st=mysqli_prepare($conn,"UPDATE reestr SET object_id=?, owner_id=?, creation_date=?, registry_authority=? WHERE reestr_id=?");
  mysqli_stmt_bind_param($st,"iissi",$object_id,$owner_id,$date,$auth,$reestr_id);
  mysqli_stmt_execute($st); mysqli_stmt_close($st);
  $msg="Сохранено ✅";
}

$objects=mysqli_query($conn,"SELECT object_id, address FROM realty_object ORDER BY object_id");
$owners=mysqli_query($conn,"SELECT owner_id, full_name FROM owner ORDER BY owner_id");

$edit=null;
if($action==="edit" && $id>0){
  $st=mysqli_prepare($conn,"SELECT * FROM reestr WHERE reestr_id=?");
  mysqli_stmt_bind_param($st,"i",$id);
  mysqli_stmt_execute($st);
  $res=mysqli_stmt_get_result($st);
  $edit=mysqli_fetch_assoc($res);
  mysqli_stmt_close($st);
}
?>

<div class="card">
  <h2>Реестр недвижимости</h2>
  <?php if($msg) echo "<div class='msg'>".h($msg)."</div>"; ?>

  <?php if($edit): ?>
    <h3>Редактирование #<?= (int)$edit["reestr_id"] ?></h3>
    <form method="post">
      <input type="hidden" name="reestr_id" value="<?= (int)$edit["reestr_id"] ?>">

      <label>Объект</label>
      <select name="object_id">
        <?php mysqli_data_seek($objects,0); while($o=mysqli_fetch_assoc($objects)): ?>
          <option value="<?= (int)$o["object_id"] ?>" <?= ((int)$o["object_id"]===(int)$edit["object_id"])?"selected":"" ?>>
            <?= (int)$o["object_id"] ?> - <?= h($o["address"]) ?>
          </option>
        <?php endwhile; ?>
      </select>

      <label>Собственник</label>
      <select name="owner_id">
        <?php mysqli_data_seek($owners,0); while($w=mysqli_fetch_assoc($owners)): ?>
          <option value="<?= (int)$w["owner_id"] ?>" <?= ((int)$w["owner_id"]===(int)$edit["owner_id"])?"selected":"" ?>>
            <?= (int)$w["owner_id"] ?> - <?= h($w["full_name"]) ?>
          </option>
        <?php endwhile; ?>
      </select>

      <div class="row">
        <div>
          <label>Дата</label>
          <input type="date" name="creation_date" value="<?= h($edit["creation_date"]) ?>" required>
        </div>
        <div>
          <label>Орган регистрации</label>
          <input name="registry_authority" value="<?= h($edit["registry_authority"]) ?>" required>
        </div>
      </div>

      <button class="btn" name="save">Сохранить</button>
      <a class="btn secondary" href="reestr.php">Отмена</a>
    </form>
  <?php else: ?>
    <h3>Добавить запись</h3>
    <form method="post">
      <label>Объект</label>
      <select name="object_id">
        <?php while($o=mysqli_fetch_assoc($objects)): ?>
          <option value="<?= (int)$o["object_id"] ?>"><?= (int)$o["object_id"] ?> - <?= h($o["address"]) ?></option>
        <?php endwhile; ?>
      </select>

      <label>Собственник</label>
      <select name="owner_id">
        <?php while($w=mysqli_fetch_assoc($owners)): ?>
          <option value="<?= (int)$w["owner_id"] ?>"><?= (int)$w["owner_id"] ?> - <?= h($w["full_name"]) ?></option>
        <?php endwhile; ?>
      </select>

      <div class="row">
        <div>
          <label>Дата</label>
          <input type="date" name="creation_date" required>
        </div>
        <div>
          <label>Орган регистрации</label>
          <input name="registry_authority" required>
        </div>
      </div>

      <button class="btn" name="add">Добавить</button>
    </form>
  <?php endif; ?>
</div>

<div class="card">
  <h3>Вывод: реестр недвижимости</h3>
  <form method="get" class="filters">
    <?php
      $f_object = $_GET['object_id'] ?? '';
      $f_owner = $_GET['owner_id'] ?? '';
      $f_date_from = $_GET['date_from'] ?? '';
      $f_date_to = $_GET['date_to'] ?? '';

      $objRes = mysqli_query($conn, "SELECT object_id, address FROM realty_object ORDER BY object_id");
      $ownRes = mysqli_query($conn, "SELECT owner_id, full_name FROM owner ORDER BY owner_id");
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

    <label>Собственник:
      <select name="owner_id">
        <option value="">Все</option>
        <?php while($ow = mysqli_fetch_assoc($ownRes)): ?>
          <option value="<?= (int)$ow['owner_id'] ?>" <?= ((string)$f_owner === (string)$ow['owner_id'])?'selected':''; ?>>
            <?= (int)$ow['owner_id'] ?> - <?= h($ow['full_name']) ?>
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

    <button class="btn" type="submit">Фильтровать</button>
    <a class="btn btn-secondary" href="reestr.php">Сброс</a>
  </form>

  <?php
    $where = [];
    $params = [];
    $types = "";

    if($f_object !== ''){
      $where[] = "r.object_id = ?";
      $params[] = (int)$f_object; $types .= "i";
    }
    if($f_owner !== ''){
      $where[] = "r.owner_id = ?";
      $params[] = (int)$f_owner; $types .= "i";
    }
    if($f_date_from !== ''){
      $where[] = "r.creation_date >= ?";
      $params[] = $f_date_from; $types .= "s";
    }
    if($f_date_to !== ''){
      $where[] = "r.creation_date <= ?";
      $params[] = $f_date_to; $types .= "s";
    }

    $whereSql = $where ? ("WHERE ".implode(" AND ", $where)) : "";

    $sql = "
      SELECT r.reestr_id, r.creation_date, r.registry_authority,
             r.object_id, ro.address,
             r.owner_id, ow.full_name
      FROM reestr r
      JOIN realty_object ro ON ro.object_id = r.object_id
      JOIN owner ow ON ow.owner_id = r.owner_id
      $whereSql
      ORDER BY r.reestr_id DESC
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
      $id=(int)$r["reestr_id"];
      return "<a href='?action=edit&id=$id'>Редактировать</a> | ".
             "<a href='?action=delete&id=$id' onclick=\"return confirm('Удалить запись?')\">Удалить</a>";
    });

    mysqli_stmt_close($st);
    mysqli_close($conn);
  ?>
</div>
<?php require "footer.php"; ?>
