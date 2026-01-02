<?php
require 'init.php';

// Vérifier si l'utilisateur est connecté
if (empty($_SESSION['email'])) {
    header('Location: dashboard.php');
    exit();
}

// Connexion à la base de données
$link = mysqli_connect('localhost', 'hadil', '123456', 'univ');

// Vérifier la connexion à la base de données
if (!$link) {
    die("Connection failed: " . mysqli_connect_error());
}

// Marquer la notification comme lue
if (isset($_POST['mark_as_read'])) {
    $notification_id = $_POST['notification_id'];
    $query = "UPDATE notifications SET lue = 1 WHERE id = ?";
    $stmt = mysqli_prepare($link, $query);
    mysqli_stmt_bind_param($stmt, "i", $notification_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

// Supprimer une notification
if (isset($_POST['delete_notification'])) {
    $notification_id = $_POST['notification_id'];
    $query = "DELETE FROM notifications WHERE id = ?";
    $stmt = mysqli_prepare($link, $query);
    mysqli_stmt_bind_param($stmt, "i", $notification_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

// Requête pour récupérer les notifications
$query = "SELECT n.id, n.message, n.created_at, c.lue 
          FROM notifications n
          JOIN candidature c ON n.id = c.notification_id
          WHERE c.id_enseignant = '$_SESSION[id]'
          ORDER BY n.id DESC";
$result = mysqli_query($link, $query);
?>

<style>
  body {
    background: linear-gradient(to right, rgb(230, 232, 241), rgb(152, 181, 215), rgb(120, 176, 254));
    font-family: 'Arial', sans-serif;
    color: #fff;
    margin: 0;
    padding: 0;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
  }

  h3 {
    text-align: center;
    font-size: 50px;
    font-weight: 700;
    text-transform: uppercase;
    margin-top: 80px;
    letter-spacing: 2px;
    color: rgb(74, 126, 209);
    text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.3);
  }

  table {
    margin: 40px auto;
    width: 90%;
    border-collapse: collapse;
    background-color: rgba(255, 255, 255, 0.9);
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  }

  table th {
    background-color: rgb(116, 181, 247);
    color: rgb(15, 67, 91);
    padding: 15px 10px;
    text-align: center;
    font-size: 16px;
    border-top-left-radius: 8px;
    border-top-right-radius: 8px;
  }

  table td {
    padding: 12px;
    text-align: center;
    font-size: 14px;
    color: #333;
  }

  table tr:nth-child(even) {
    background-color: #f4f7ff;
  }

  table tr:nth-child(odd) {
    background-color: #e3e8ff;
  }

  .btn {
    padding: 8px 12px;
    font-size: 14px;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
    border-radius: 5px;
  }

  .btn-secondary {
    background-color: rgb(188, 192, 196);
    color: #fff;
  }

  .btn-danger {
    background-color: rgb(199, 129, 135);
    color: #fff;
  }

  .btn:hover {
    opacity: 0.8;
    transform: translateY(-2px);
  }

  .col-sm-auto {
    margin: 5px;
  }

  .container {
    padding: 20px;
  }
</style>

<body>
  <div class="container">
    <h3>Vos Notifications</h3>
    <div class="table-responsive">
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Message</th>
            <th>Date</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
              <td><?php echo $row['id']; ?></td>
              <td><?php echo $row['message']; ?></td>
              <td><?php echo $row['created_at']; ?></td>
              <td>
                <!-- Marquer comme lu -->
                <?php if ($row['lue'] == 0) { ?>
                  <form method="POST" action="">
                    <input type="hidden" name="notification_id" value="<?php echo $row['id']; ?>">
                    <button type="submit" name="mark_as_read" class="btn btn-primary">Marquer comme lu</button>
                  </form>
                <?php } else { ?>
                  <button class="btn btn-secondary" disabled>Déjà lu</button>
                <?php } ?>
                
                <!-- Supprimer -->
                <form method="POST" action="" style="display:inline;">
                  <input type="hidden" name="notification_id" value="<?php echo $row['id']; ?>">
                  <button type="submit" name="delete_notification" class="btn btn-danger">Supprimer</button>
                </form>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
