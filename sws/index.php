<?php
include('../config.php');
include('../layout.php');
?>
<div class="max-w-7xl mx-auto">
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Smart Warehousing System</h1>
    <a href="create.php" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">+ Add Item</a>
  </div>

  <div class="bg-white rounded shadow overflow-x-auto">
    <table class="min-w-full divide-y">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-4 py-2 text-left text-sm font-medium">ID</th>
          <th class="px-4 py-2 text-left text-sm font-medium">Item Name</th>
          <th class="px-4 py-2 text-left text-sm font-medium">Quantity</th>
          <th class="px-4 py-2 text-left text-sm font-medium">Location</th>
          <th class="px-4 py-2 text-left text-sm font-medium">Created At</th>
          <th class="px-4 py-2 text-left text-sm font-medium">Actions</th>
        </tr>
      </thead>
      <tbody class="bg-white divide-y">
<?php
$result = $conn->query("SELECT * FROM sws_items ORDER BY id DESC");
while ($row = $result->fetch_assoc()):
?>
        <tr>
          <td class="px-4 py-3 text-sm"><?= htmlspecialchars($row['id']) ?></td>
          <td class="px-4 py-3 text-sm"><?= htmlspecialchars($row['item_name']) ?></td>
          <td class="px-4 py-3 text-sm"><?= htmlspecialchars($row['quantity']) ?></td>
          <td class="px-4 py-3 text-sm"><?= htmlspecialchars($row['location']) ?></td>
          <td class="px-4 py-3 text-sm"><?= htmlspecialchars($row['created_at']) ?></td>
          <td class="px-4 py-3 text-sm">
            <a href="update.php?id=<?= $row['id'] ?>" class="inline-block px-3 py-1 mr-2 bg-yellow-400 text-black rounded hover:bg-yellow-500">Edit</a>
            <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this item?')" class="inline-block px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">Delete</a>
          </td>
        </tr>
<?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include('../footer.php'); ?>
