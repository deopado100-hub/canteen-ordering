<?php
include "db.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Food Menu</title>
  <style>
    body { font-family: Arial, sans-serif; background:#f5f5f5; margin:0; padding:0; }
    .container { max-width: 1000px; margin:auto; padding:20px; }
    h2 { text-align:center; margin-bottom:20px; }
    .search-box { text-align:center; margin-bottom:20px; }
    .search-box input {
      width:80%;
      max-width:400px;
      padding:10px;
      border:1px solid #ccc;
      border-radius:8px;
      font-size:16px;
    }
    .filter-btns { text-align:center; margin-bottom:20px; }
    .filter-btns button {
      padding:10px 15px;
      margin:5px;
      border:none;
      border-radius:8px;
      cursor:pointer;
      font-weight:bold;
      background:#007bff;
      color:white;
      transition:0.3s;
    }
    .filter-btns button:hover { background:#0056b3; }
    .filter-btns button.active { background:#0056b3; } /* highlight active */
    .menu-grid {
      display:grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap:15px;
    }
    .card {
      background:white;
      padding:15px;
      border-radius:10px;
      box-shadow:0 2px 6px rgba(0,0,0,0.1);
      text-align:center;
      transition:0.3s;
    }
    .card:hover { transform:scale(1.05); }
    .card h4 { margin:10px 0; }
    .card p { margin:5px 0; color:#666; }
    .card button {
      padding:8px 12px;
      border:none;
      border-radius:6px;
      background:#28a745;
      color:white;
      cursor:pointer;
      font-weight:bold;
    }
    .card button:disabled {
      background:#ccc;
      cursor:not-allowed;
    }
    #noResults {
      text-align:center;
      color:#777;
      margin-top:20px;
      display:none;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>🍔 Food Menu</h2>

  <!-- Search Bar -->
  <div class="search-box">
    <input type="text" id="searchInput" placeholder="Search food...">
  </div>

  <!-- Filter Buttons -->
  <div class="filter-btns">
    <button id="btnAll" onclick="filterMenu('All')">All</button>
    <button onclick="filterMenu('Snacks')">Snacks</button>
    <button onclick="filterMenu('Drinks')">Drinks</button>
    <button onclick="filterMenu('Meals')">Meals</button>
    <button onclick="filterMenu('Desserts')">Desserts</button>
  </div>

  <!-- Menu Items -->
  <div class="menu-grid" id="menuGrid">
    <?php
    $result = $conn->query("SELECT * FROM food_menu WHERE status='available' ORDER BY category, name ASC");
    while($row = $result->fetch_assoc()) {
      echo "
        <div class='card' data-category='{$row['category']}' data-name='{$row['name']}'>
          <h4>{$row['name']}</h4>
          <p>₱{$row['price']}</p>
          <p><b>{$row['category']}</b></p>
          <form method='POST' action='checkout.php'>
            <input type='hidden' name='food_id' value='{$row['id']}'>
            <button type='submit'>Order</button>
          </form>
        </div>
      ";
    }
    ?>
  </div>

  <!-- No results -->
  <div id="noResults">🚫 No matching items found.</div>
</div>

<script>
function filterMenu(category) {
  let items = document.querySelectorAll('.card');
  let search = document.getElementById("searchInput").value.toLowerCase();
  let hasVisible = false;

  items.forEach(card => {
    let matchCategory = (category === "All" || card.dataset.category === category);
    let matchSearch = card.dataset.name.toLowerCase().includes(search);

    if (matchCategory && matchSearch) {
      card.style.display = "block";
      hasVisible = true;
    } else {
      card.style.display = "none";
    }
  });

  // show/hide "No results"
  document.getElementById("noResults").style.display = hasVisible ? "none" : "block";

  // highlight active button
  document.querySelectorAll('.filter-btns button').forEach(btn => btn.classList.remove('active'));
  if (category === "All") {
    document.getElementById("btnAll").classList.add("active");
  } else {
    event.target.classList.add("active");
  }
}

// search bar live filter
document.getElementById("searchInput").addEventListener("keyup", () => {
  let activeBtn = document.querySelector(".filter-btns button.active");
  let category = activeBtn ? activeBtn.innerText : "All";
  filterMenu(category);
});

// run once on page load
window.onload = () => {
  filterMenu("All");
};
</script>

</body>
</html>
