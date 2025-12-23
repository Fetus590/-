<?php
$title="Собственники";
require "db.php";
require "header.php";

$msg=""; $action=$_GET["action"]??""; $id=isset($_GET["id"])?(int)$_GET["id"]:0;

if($action==="delete" && $id>0){
  $st=mysqli_prepare($conn,"DELETE FROM owner WHERE owner_id=?");
  mysqli_stmt_bind_param($st,"i",$id);
  mysqli_stmt_execute($st); mysqli_stmt_close($st);
  header("Location: owners.php"); exit;
}

if(isset($_POST["add"])){
  $full=$_POST["full_name"];
  $type=$_POST["person_type"];
  $passp=$_POST["passport_data"];

  $st=mysqli_prepare($conn,"INSERT INTO owner(full_name,person_type,passport_data) VALUES(?,?,?)");
  mysqli_stmt_bind_param($st,"sss",$full,$type,$passp);
  mysqli_stmt_execute($st); mysqli_stmt_close($st);
  $msg="Добавлено ✅";
}

if(isset($_POST["save"])){
  $owner_id=(int)$_POST["owner_id"];
  $full=$_POST["full_name"];
  $type=$_POST["person_type"];
  $passp=$_POST["passport_data"];

  $st=mysqli_prepare($conn,"UPDATE owner SET full_name=?, person_type=?, passport_data=? WHERE owner_id=?");
  mysqli_stmt_bind_param($st,"sssi",$full,$type,$passp,$owner_id);
  mysqli_stmt_execute($st); mysqli_stmt_close($st);
  $msg="Сохранено ✅";
}

$edit=null;
if($action==="edit" && $id>0){
  $st=mysqli_prepare($conn,"SELECT * FROM owner WHERE owner_id=?");
  mysqli_stmt_bind_param($st,"i",$id);
  mysqli_stmt_execute($st);
  $res=mysqli_stmt_get_result($st);
  $edit=mysqli_fetch_assoc($res);
  mysqli_stmt_close($st);
}
?>
<div class="card">
  <h2>Собственники</h2>
  <?php if($msg) echo "<div class='msg'>".h($msg)."</div>"; ?>

  <?php if($edit): ?>
    <h3>Редактирование #<?= (int)$edit["owner_id"] ?></h3>
    <form method="post">
      <input type="hidden" name="owner_id" value="<?= (int)$edit["owner_id"] ?>">
      <label>ФИО или название</label>
      <input name="full_name" value="<?= h($edit["full_name"]) ?>" required>
      <div class="row">
        <div>
          <label>Тип</label>
          <select name="person_type">
            <?php foreach(["физическое","юридическое"] as $t): ?>
              <option value="<?= h($t) ?>" <?= ($t===$edit["person_type"])?"selected":"" ?>><?= h($t) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label>Паспорт или ОГРН</label>
          <input name="passport_data" value="<?= h($edit["passport_data"]) ?>" required>
        </div>
      </div>
      <button class="btn" name="save">Сохранить</button>
      <a class="btn secondary" href="owners.php">Отмена</a>
    </form>
  <?php else: ?>
    <h3>Добавить</h3>
    <form method="post">
      <label>ФИО или название</label>
      <input name="full_name" required>
      <div class="row">
        <div>
          <label>Тип</label>
          <select name="person_type">
            <option value="физическое">физическое</option>
            <option value="юридическое">юридическое</option>
          </select>
        </div>
        <div>
          <label>Паспорт или ОГРН</label>
          <input name="passport_data" required>
        </div>
      </div>
      <button class="btn" name="add">Добавить</button>
    </form>
  <?php endif; ?>
</div>

<div class="card">
  <h3>Список</h3>
  <form method="get" class="filters">
    <?php
      $f_q = trim($_GET['q'] ?? '');
      $f_type = trim($_GET['type'] ?? '');
    ?>
    <label>Поиск (ФИО/паспорт):
      <input type="text" name="q" value="<?= h($f_q) ?>" placeholder="Введите часть ФИО или паспорта">
    </label>

    <label>Тип:
      <select name="type">
        <option value="">Все</option>
        <option value="физическое" <?= ($f_type==='физическое')?'selected':''; ?>>физическое</option>
        <option value="юридическое" <?= ($f_type==='юридическое')?'selected':''; ?>>юридическое</option>
      </select>
    </label>

    <button class="btn" type="submit">Фильтровать</button>
    <a class="btn btn-secondary" href="owners.php">Сброс</a>
  </form>

  <?php
    $where = [];
    $params = [];
    $types = "";

    if($f_q !== ''){
      $where[] = "(full_name LIKE ? OR passport_data LIKE ?)";
      $like = "%".$f_q."%";
      $params[] = $like; $types .= "s";
      $params[] = $like; $types .= "s";
    }

    if($f_type !== ''){
      $where[] = "person_type = ?";
      $params[] = $f_type; $types .= "s";
    }

    $whereSql = $where ? ("WHERE ".implode(" AND ", $where)) : "";

    $sql = "SELECT owner_id, full_name, person_type, passport_data FROM owner $whereSql ORDER BY owner_id";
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
      $id=(int)$r["owner_id"];
      return "<a href='?action=edit&id=$id'>Редактировать</a> | ".
             "<a href='?action=delete&id=$id' onclick=\"return confirm('Удалить?')\">Удалить</a>";
    });

    mysqli_stmt_close($st);
    mysqli_close($conn);
  ?>
</div>
<?php require "footer.php"; ?>
