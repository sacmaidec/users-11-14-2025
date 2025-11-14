<?php
session_start();

// Make sure user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

// User email
$email = $_SESSION['email'];

// USERS DB (login, profile, etc.)
include 'db/db_connect.php';

// JOBS DB (admin job posts)
$jobConn = new mysqli("localhost", "root", "", "call_center_jobs");

// Fetch jobs from DB
$sql = "SELECT * FROM jobs ORDER BY date_posted DESC";
$result = $jobConn->query($sql);

if (!$result) {
    die("SQL ERROR: " . $jobConn->error);
}

// Convert DB results to array so JS can use it
$jobsArray = [];
while ($row = $result->fetch_assoc()) {
    $jobsArray[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Job Feed | KM Services</title>
  <style>
    body {
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      background: #fff;
      color: #000;
    }

    /* Header */
    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px 50px;
      border-bottom: 1px solid #ccc;
      background: #fff;
      position: sticky;
      top: 0;
      z-index: 100;
    }

    .logo {
      font-weight: bold;
      font-size: 20px;
      color: #000000ff;
    }

    .navbar a {
      text-decoration: none;
      color: #333;
      font-size: 15px;
      padding: 0 15px;
    }
    .navbar a:hover {
      color: #0078d7;
    }

    .feed-container {
      display: flex;
      gap: 30px;
      padding: 40px 50px;
    }

    .sidebar {
      width: 30%;
    }

    .search-bar input {
      width: 100%;
      padding: 12px;
      border-radius: 6px;
      border: 1px solid #ccc;
      margin-bottom: 20px;
    }

    .sort-buttons button {
      background: #e0f2f2;
      border: 1px solid #008080;
      color: #008080;
      padding: 8px 15px;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 500;
      transition: 0.2s;
      margin-right: 5px;
    }

    .sort-buttons button.active {
      background: #008080;
      color: white;
    }

    .job-card {
      border: 1px solid #ddd;
      padding: 15px;
      border-radius: 8px;
      margin-bottom: 15px;
      cursor: pointer;
      transition: 0.2s;
    }

    .job-card:hover {
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    .main-content {
      flex: 1;
      background: #f9fafb;
      border-radius: 10px;
      padding: 30px;
      min-height: 400px;
    }

    .empty-message {
      text-align: center;
      color: #999;
      font-size: 18px;
      margin-top: 50px;
    }

    /* User Icon */
    .user-menu {
      position: absolute;
      right: 20px;
      top: 18px;
    }

    .user-icon img {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      cursor: pointer;
    }

    .dropdown-menu {
      display: none;
      position: absolute;
      right: 0;
      top: 40px;
      background: #fff;
      border: 1px solid #ccc;
      border-radius: 8px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      width: 220px;
      padding: 10px 0;
      z-index: 1000;
    }

    .dropdown-menu a {
      display: block;
      padding: 10px 15px;
      color: #333;
      text-decoration: none;
    }

    .dropdown-menu a:hover {
      background: #f3f3f3;
    }

  </style>
</head>
<body>

<header>
    <div class="logo">KM Services</div>

    <nav class="navbar">
        <a href="newsfeed.php">Home</a>
        <a href="about.php">About Us</a>
    </nav>

    <div class="user-menu">
        <div class="user-icon" onclick="toggleMenu()">
            <img src="img/icon.jpg" alt="User Icon" />
        </div>
        <div class="dropdown-menu" id="dropdownMenu">
            <div class="user-email"><?php echo htmlspecialchars($email); ?></div>
            <a href="profile.php">📄 Profile</a>
            <a href="letsconnect.php">❓ Contact Us</a>
            <a href="logout.php" class="signout">Sign out</a>
        </div>
    </div>
</header>

<div class="feed-container">

    <!-- Sidebar -->
    <div class="sidebar">
      <h3>Find Jobs</h3>

      <div class="search-bar">
        <input type="text" id="searchInput" placeholder="Search...">
      </div>

      <h3>Sort by</h3>
      <div class="sort-buttons">
        <button id="sortRelevance" class="active">Relevance</button>
        <button id="sortDate">Date</button>
        <button id="sortSalary">Salary</button>
      </div>

      <div id="jobList"></div>
    </div>

    <!-- Main Content -->
    <div class="main-content" id="jobDetails">
      <p class="empty-message">Select a job to view details.</p>
    </div>

</div>

<script>
/* ------------------------------
   LOAD JOBS FROM PHP → JS ARRAY
------------------------------- */
let allJobs = <?php echo json_encode($jobsArray); ?>;

renderJobs(allJobs);

/* ------------------------------
   RENDER JOB LIST
------------------------------- */
function renderJobs(jobs) {
  const jobList = document.getElementById("jobList");
  jobList.innerHTML = "";

  jobs.forEach(job => {
    const card = document.createElement("div");
    card.className = "job-card";
    card.innerHTML = `
      <h4>${job.title}</h4>
      <p>${job.location}</p>
      <p>${job.salary}</p>
    `;
    card.addEventListener("click", () => showDetails(job));
    jobList.appendChild(card);
  });
}

/* ------------------------------
   SHOW JOB DETAILS
------------------------------- */
function showDetails(job) {
  const jobDetails = document.getElementById("jobDetails");
  jobDetails.innerHTML = `
    <h2>${job.title}</h2>
    <p><strong>Company:</strong> ${job.company}</p>
    <p><strong>Location:</strong> ${job.location}</p>
    <p><strong>Salary:</strong> ${job.salary}</p>
    <p><strong>Description:</strong> ${job.description}</p>
  `;
}

/* ------------------------------
   DROPDOWN MENU
------------------------------- */
function toggleMenu() {
  const menu = document.getElementById("dropdownMenu");
  menu.style.display = menu.style.display === "block" ? "none" : "block";
}

window.onclick = e => {
  if (!e.target.closest(".user-menu")) {
    document.getElementById("dropdownMenu").style.display = "none";
  }
};
</script>

</body>
</html>
