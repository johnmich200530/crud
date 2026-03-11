<?php
require 'select.php';
require 'insert.php';
require 'delete.php';
require 'update.php';
?>
 
 
 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FORM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
 <body>

  <?php
  $edituser = null;
  if(isset($_GET['edit'])){
    $user_id = $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM users WHERE users_id = ?");
    $stmt->execute([$user_id]);
    $edituser = $stmt->fetch(PDO::FETCH_ASSOC);
  }
  ?>

    <h1 class="text-center">CRUD Application</h1>
    
    <form class = "form" method="POST">
      <?php if(!empty($edituser)): ?>
        <input type="hidden" name="users_id" value="<?= $edituser['users_id'] ?>">
        <?php endif; ?>

     <h2><?= $edituser ? 'Update User' : 'Add User'  ?></h2>   
    <div class="name">
    <label class="form-label">Username</label>
    <input type="text" class="form-control" name="username" id="exampleInputName" placeholder="Enter your username" 
    value="<?= $edituser['username'] ??'' ?>" required>
    </div>
  <div class="email">
    <label for="exampleInputEmail1" class="form-label">Email</label>
    <input type="email" class="form-control" name="email" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter your email" 
    value="<?= $edituser['email'] ??'' ?>" required>
  </div>
  <div class="password">
    <label for="exampleInputPassword1" class="form-label">Password</label>
    <input type="password" class="form-control" name="password" id="exampleInputPassword1" placeholder="Enter your password" 
    value="<?= $edituser['password'] ??'' ?>" required>
  </div>
  <div class=btn>
  <?php if(!empty($edituser)): ?>
    <button type="submit" class="btn btn-primary" name="update">Update</button>
    <a href="landing.php" class="btn btn-secondary">Cancel</a>
    <?php else: ?>
      <button type="submit" class="btn btn-primary" name="add_user">Submit</button>
      <?php endif; ?>
  </div>


<table class="table">
  <thead>
    <tr>
      <th scope="col">ID</th>
      <th scope="col">Username</th>
      <th scope="col">Email</th>
      <th scope="col">Password</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach($users as $user): ?>
    <tr>
      <td scope="row"><?= $user['users_id'] ?></td>
      <td><?= $user['username'] ?></td>
      <td><?= $user['email'] ?></td>
      <td><?= $user['password'] ?></td>
      <td>
        <a href="?edit=<?= $user['users_id'] ?>" class="btn btn-warning">Edit</a>
        <a href="?delete=<?= $user['users_id'] ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
    </tr>
     <?php endforeach; ?>
  </tbody>
</table>
</form>
 </body>
 </html>