<?php
// public/sidebar.php
?>
<!-- Add Font Awesome CDN -->
<link
  rel="stylesheet"
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
/>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap');

body {
  margin: 0;
  font-family: 'Poppins', sans-serif;
  background: #f3f4f6;
}
.sidebar {
  width: 200px;
  background: #af5773; /* mauve pink */
  min-height: 100vh;
  position: fixed;
  left: 0;
  top: 0;
  color: #fff;
  display: flex;
  flex-direction: column;
  padding-top: 10px;
  transition: width 0.3s ease;
  overflow: hidden;
}
.sidebar.collapsed {
  width: 60px;
}
/* Logo container - shrink and scale logo instead of hiding */
.logo-container {
  text-align: center;
  padding: 20px 0 10px 0;
  transition: padding 0.3s ease;
}
.sidebar.collapsed .logo-container {
  padding: 10px 0; /* Less padding when collapsed */
}
.logo-container img {
  max-width: 140px;
  height: auto;
  transition: max-width 0.3s ease, opacity 0.3s ease;
}
/* Scale down logo when collapsed but keep visible */
.sidebar.collapsed .logo-container img {
  max-width: 40px;
  opacity: 1;
}

.sidebar a {
  color: #fff;
  padding: 12px 20px;
  display: flex;
  align-items: center;
  gap: 12px;
  font-size: 15px;
  font-weight: 500;
  border-radius: 6px;
  margin: 6px 10px;
  white-space: nowrap;
  transition: background 0.3s ease, padding 0.3s ease, margin 0.3s ease;
}

.sidebar.collapsed a {
  justify-content: center;
  padding: 12px 0;
  margin: 6px 0;
}
.sidebar a:hover {
  background: #8a3e57; /* slightly darker */
}
.sidebar a.active {
  background: #a33153; /* darker mauve for active */
}
.sidebar a i {
  min-width: 22px; /* align icons */
  font-size: 18px;
  color: #fff;
}
.sidebar.collapsed a span {
  display: none;
}

/* Topbar */
.topbar {
  margin-left: 200px;
  height: 50px;
  display: flex;
  justify-content: flex-start; /* Align left */
  align-items: center;
  padding: 0 20px;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
  background: #f9fafb;
  position: relative;
  gap: 20px;
  transition: margin-left 0.3s ease;
}

/* Adjust margin when collapsed */
.topbar.collapsed {
  margin-left: 60px;
}

/* Burger icon styling */
.hamburger {
  font-size: 24px;
  cursor: pointer;
  margin-right: 20px;
  color: #333;
}

/* Title text */
.topbar p {
  font-size: 20px;
  font-weight: 600;
  margin: 0;
  user-select: none;
}

.container {
  margin-left: 220px; /* Full sidebar (200px) + spacing (20px) */
  padding: 20px;
  transition: margin-left 0.3s ease;
}

.container.collapsed {
  margin-left: 80px; /* Collapsed sidebar (60px) + spacing (20px) */
}

.user-menu-container {
  position: relative;
  margin-left: auto; /* Push to right */
}

.user-icon-btn {
  background: none;
  border: none;
  color: #333;
  font-size: 24px;
  cursor: pointer;
  padding: 0;
  display: flex;
  align-items: center;
  position: relative;
}

.user-dropdown {
  position: absolute;
  right: 0;
  top: 50px;
  background: #fff;
  border-radius: 8px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.15);
  width: auto;
  min-width: 180px;
  max-width: 240px;
  z-index: 1000;
  display: flex;
  flex-direction: column;
  padding: 10px 0;

  opacity: 0;
  transform: translateY(-10px);
  pointer-events: none;
  transition: opacity 0.3s ease, transform 0.3s ease;
  word-wrap: break-word;
  white-space: normal;
}

.user-dropdown.show {
  opacity: 1;
  transform: translateY(0);
  pointer-events: auto;
}

.user-dropdown a {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 20px;
  color: #333;
  font-weight: 500;
  text-decoration: none;
  font-size: 16px;
  white-space: normal;
  overflow-wrap: break-word;
  word-break: break-word;
  box-sizing: border-box;
}

.user-dropdown a:hover {
  background-color: #f0f0f0;
}

.user-dropdown i {
  min-width: 20px;
  font-size: 18px;
  color: #666;
}

.cards {
  display: flex;
  gap: 20px;
  margin-top: 20px;
}

.card {
  flex: 1;
  background-color: #fff;
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-family: 'Poppins', sans-serif;
}

.card > div:first-child {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.card > div:first-child > div:first-child {
  font-size: 28px;
  font-weight: 600;
  color: #333;
}

.card > div:first-child > div:last-child {
  font-size: 14px;
  color: #666;
}

.card .icon {
  font-size: 36px;
  color: inherit;
}

/* Colors */
.card.blue {
  border-left: 6px solid #3b82f6;
  color: #2563eb;
}

.card.yellow {
  border-left: 6px solid #facc15;
  color: #ca8a04;
}

.card.green {
  border-left: 6px solid #22c55e;
  color: #15803d;
}

</style>

<div class="sidebar" id="sidebar">
  <div class="logo-container">
    <img src="/assets/images/3D Logo.png" alt="Sannera Logo" />
  </div>
  <a href="/public/dashboard.php" class="<?= basename($_SERVER['PHP_SELF'])==='dashboard.php' ? 'active' : '' ?>">
    <i class="fas fa-chart-line"></i><span>Dashboard</span>
  </a>
  <a href="/public/house_types.php" class="<?= basename($_SERVER['PHP_SELF'])==='house_types.php' ? 'active' : '' ?>">
    <i class="fas fa-tags"></i><span>House Type</span>
  </a>
  <a href="/public/houses.php" class="<?= basename($_SERVER['PHP_SELF'])==='houses.php' ? 'active' : '' ?>">
    <i class="fas fa-house"></i><span>Houses</span>
  </a>
  <a href="/public/tenants.php" class="<?= basename($_SERVER['PHP_SELF'])==='tenants.php' ? 'active' : '' ?>">
    <i class="fas fa-users"></i><span>Tenants</span>
  </a>
  <a href="/public/invoices.php" class="<?= basename($_SERVER['PHP_SELF'])==='invoices.php' ? 'active' : '' ?>">
    <i class="fas fa-file-invoice"></i><span>Invoices</span>
  </a>
  <a href="/public/payments.php" class="<?= basename($_SERVER['PHP_SELF'])==='payments.php' ? 'active' : '' ?>">
    <i class="fas fa-credit-card"></i><span>Payments</span>
  </a>
  <a href="/public/reports.php" class="<?= basename($_SERVER['PHP_SELF'])==='reports.php' ? 'active' : '' ?>">
    <i class="fas fa-folder-open"></i><span>Reports</span>
  </a>
</div>

<div class="topbar" id="topbar">
  <i class="fas fa-bars hamburger" id="hamburger"></i>
  <p>House Rental Management System</p>

  <div class="user-menu-container">
    <button id="userMenuBtn" class="user-icon-btn" aria-haspopup="true" aria-expanded="false">
      <i class="fas fa-user"></i>
    </button>
    <div id="userDropdown" class="user-dropdown" aria-label="User menu">
      <a href="/public/profile.php"><i class="fas fa-user"></i> Profile</a>
      <a href="/public/change_password.php"><i class="fas fa-key"></i> Change Password</a>
      <a href="/public/logout.php"><i class="fas fa-arrow-right-from-bracket"></i> Log Out</a>
    </div>
  </div>
</div>
