<?php
     require_once 'db.php';
     // Fetch users and messages
     $users = $pdo->query("SELECT * FROM users")->fetchAll(PDO::FETCH_ASSOC);
     $messages = $pdo->query("SELECT * FROM messages")->fetchAll(PDO::FETCH_ASSOC);
     ?>
     <!DOCTYPE html>
     <html lang="en">
     <head>
         <meta charset="UTF-8">
         <meta name="viewport" content="width=device-width, initial-scale=1.0">
         <title>BookHaven - Admin</title>
         <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
         <link rel="stylesheet" href="styles.css">
     </head>
     <body>
         <div class="container my-5">
             <h1>Admin Dashboard</h1>
             <h2>Registered Users</h2>
             <table class="table table-bordered">
                 <thead>
                     <tr>
                         <th>ID</th>
                         <th>Name</th>
                         <th>Email</th>
                         <th>Address</th>
                         <th>Image</th>
                         <th>Created At</th>
                     </tr>
                 </thead>
                 <tbody>
                     <?php foreach ($users as $user): ?>
                         <tr>
                             <td><?php echo htmlspecialchars($user['id']); ?></td>
                             <td><?php echo htmlspecialchars($user['name']); ?></td>
                             <td><?php echo htmlspecialchars($user['email']); ?></td>
                             <td><?php echo htmlspecialchars($user['address']); ?></td>
                             <td><?php echo $user['image'] ? '<img src="' . htmlspecialchars($user['image']) . '" width="50" alt="Profile Image">' : 'None'; ?></td>
                             <td><?php echo htmlspecialchars($user['created_at']); ?></td>
                         </tr>
                     <?php endforeach; ?>
                 </tbody>
             </table>
             <h2>Contact Messages</h2>
             <table class="table table-bordered">
                 <thead>
                     <tr>
                         <th>ID</th>
                         <th>Name</th>
                         <th>Email</th>
                         <th>Subject</th>
                         <th>Message</th>
                         <th>Created At</th>
                     </tr>
                 </thead>
                 <tbody>
                     <?php foreach ($messages as $message): ?>
                         <tr>
                             <td><?php echo htmlspecialchars($message['id']); ?></td>
                             <td><?php echo htmlspecialchars($message['name']); ?></td>
                             <td><?php echo htmlspecialchars($message['email']); ?></td>
                             <td><?php echo htmlspecialchars($message['subject']); ?></td>
                             <td><?php echo htmlspecialchars($message['message']); ?></td>
                             <td><?php echo htmlspecialchars($message['created_at']); ?></td>
                         </tr>
                     <?php endforeach; ?>
                 </tbody>
             </table>
         </div>
         <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
     </body>
     </html>