<?php
$title="Классы объектов";
require "db.php";
require "header.php";

$msg=""; $err="";
$action = $_GET["action"] ?? "";
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

if($action==="delete" && $id>0){
  $st=mysqli_prepare($conn,"DELETE FROM object_class WHERE class_id=?");
  mysqli_stmt_bind_param($st,"i",$id);
  mysqli_stmt_execute($st);
  mysqli_stmt_close($st);
  header("Location: classes.php"); exit;
}

if(isset($_POST["add"])){
  $name=$_POST["class_name"]; $desc=$_POST["description"];
  $st=mysqli_prepare($conn,"INSERT INTO object_class(class_name,description) VALUES(?,?)");
  mysqli_stmt_bind_param($st,"ss",$name,$desc);
  mysqli_stmt_execute($st); mysqli_stmt_close($st);
  $msg="Добавлено ✅";
}

if(isset($_POST["save"])){
  $id=(int)$_POST["class_id"];
  $name=$_POST["class_name"]; $desc=$_POST["description"];
  $st=mysqli_prepare($conn,"UPDATE object_class SET class_name=?, description=? WHERE class_id=?");
  mysqli_stmt_bind_param($st,"ssi",$name,$desc,$id);
  mysqli_stmt_execute($st); mysqli_stmt_close($st);
  $msg="Сохранено ✅";
}

$edit=null;
if($action==="edit" && $id>0){
  $st=mysqli_prepare($conn,"SELECT * FROM object_class WHERE class_id=?");
  mysqli_stmt_bind_param($st,"i",$id);
  mysqli_stmt_execute($st);
  $res=mysqli_stmt_get_result($st);
  $edit=mysqli_fetch_assoc($res);
  mysqli_stmt_close($st);
}
?>
<div class="card">
  <h2>Классы объектов</h2>
  <?php if($msg) echo "<div class='msg'>".h($msg)."</div>"; ?>
  <?php if($err) echo "<div class='err'>".h($err)."</div>"; ?>

  <?php if($edit): ?>
    <h3>Редактирование #<?= (int)$edit["class_id"] ?></h3>
    <form method="post">
      <input type="hidden" name="class_id" value="<?= (int)$edit["class_id"] ?>">
      <label>Название</label>
      <input name="class_name" value="<?= h($edit["class_name"]) ?>" required>
      <label>Описание</label>
      <textarea name="description"><?= h($edit["description"]) ?></textarea>
      <button class="btn" name="save">Сохранить</button>
      <a class="btn secondary" href="classes.php">Отмена</a>
    </form>
  <?php else: ?>
    <h3>Добавить</h3>
    <form method="post">
      <div class="row">
        <div>
          <label>Название</label>
          <input name="class_name" required>
        </div>
        <div>
          <label>Описание</label>
          <input name="description">
        </div>
      </div>
      <button class="btn" name="add">Добавить</button>
    </form>
  <?php endif; ?>
</div>

<div class="card">
  <h3>Список</h3>
  <form method="get" class="filters">
    <?php $f_q = trim($_GET['q'] ?? ''); ?>
    <label>Поиск (название/описание):
      <input type="text" name="q" value="<?= h($f_q) ?>" placeholder="Введите часть названия или описания">
    </label>
    <button class="btn" type="submit">Фильтровать</button>
    <a class="btn btn-secondary" href="classes.php">Сброс</a>
  </form>

  <?php
    $whereSql = "";
    $types = "";
    $params = [];

    if($f_q !== ""){
      $whereSql = "WHERE (class_name LIKE ? OR description LIKE ?)";
      $like = "%".$f_q."%";
      $params = [$like, $like];
      $types = "ss";
    }

    $sql = "SELECT class_id, class_name, description FROM object_class $whereSql ORDER BY class_id";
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
      $id=(int)$r["class_id"];
      return "<a href='?action=edit&id=$id'>Редактировать</a> | ".
             "<a href='?action=delete&id=$id' onclick=\"return confirm('Удалить?')\">Удалить</a>";
    });

    mysqli_stmt_close($st);
    mysqli_close($conn);
  ?>
</div>
<?php require "footer.php"; ?>
