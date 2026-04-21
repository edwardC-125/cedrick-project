<?php include 'includes/indexHeader.php'; ?>

<body>

<div id="header">
  <div class="container">
    <div class="header-left">
      <div class="logo-container">
        <img src="assets/images/logo.png" alt="logo">
        <h3>Jobizy  </h3>
      </div>
      <nav class="navbar">
        <ul>
          <li><a href="index.php">Home</a> </li>
          <li><a href="findJobs.php">Find Jobs</a></li>
          <li><a href="browseCompanies.php">Browse Companies</a></li>
          <li><a href="">About Us</a></li>
          <li><a href="">Contact Us</a></li>
        </ul>
      </nav>
    </div>

    <div class="navigation header-right">
      <?php
      session_start();
      // Check if the user is logged in
      if (isset($_SESSION['email'])) {
        // User is logged in, display the user's name and dropdown menu
        $username = explode('@', $_SESSION['email'])[0];
        echo '<div class="dropdown">';
        echo '<button class="dropdown-btn">' . 'Hi,  ' . $username . '!' . '</button>';
        echo '<div class="dropdown-content">';
        echo '<a href="dashboard/dashboard.php" class="nav-link"> <i class="fa-solid fa-table-cells-large"></i> Dashboard</a>';
        echo '<a href="dashboard/editProfile.php" class="nav-link"> <i class="fa-solid fa-user"></i> My Profile</a>';
        echo '<a href="process/logout.php" class="nav-link"> <i class="fa-solid fa-power-off"></i> Logout</a>';
        echo '</div>';
        echo '</div>';
      } else {
        // User is not logged in, display the "Sign In" button
        echo '<a href="login.php" class="btn">Sign In</a>';
      }
      ?>
    </div>
  </div>
</div>

  <!-- Page content -->
  <div class="container">
    <div class="modal-content ">
      <div class="signin-form-part">
        <ul class="popup-tabs-nav-item">
          <li><a href="#login">Log In</a></li>
          <li><a href="#register">Register</a></li>
        </ul>

        <div class="popup-container-part-tabs">
          <!-- Login -->
          <div class="popup-tab-content-item" id="login">
            <div class="welcome-text-item">
              <h3>Welcome Back Sign in to Continue</h3>
              <span>Don't Have an Account? <a href="#" class="register-tab">Sign Up!</a></span>
            </div>
            <form method="post" id="login-form" action="./process/login.php">
              <div class="input-group ">
                <div class="select-container">
                  <select id="select-category" name="acctype">
                    <option value="Applicant">Job Seeker/Applicant</option>
                    <option value="Employer">Employer</option>
                    <option value="Admin">Admin</option>
                  </select>
                  <span class="custom-arrow"></span>
                </div>
              </div>
              <div class="input-group ">
                <input type="email" name="email" id="email" placeholder="Email Address" required />
              </div>
              <div class="input-group ">
                <input type="password" name="password" id="password" placeholder="Password" required minlength="6" />
              </div>
            </form>
            <button class="btn btn-secondary-form" type="submit" form="login-form" name="loginbtn">Log In </button>
          </div>

          <!-- Register -->
          <div class="popup-tab-content-item" id="register">
            <div class="welcome-text-item">
              <h3>Create your Account!</h3>
              <span>Already Have an Account? <a href="#" class="login-tab">Log In!</a></span>
            </div>
            <form method="post" id="register-account-form" action="./process/register.php">
              <div class="input-group ">
                <div class="select-container">
                  <select id="select-category" name="acctype">
                    <option value="Applicant">Job Seeker/Applicant</option>
                    <option value="Employer">Employer</option>
                  </select>
                  <span class="custom-arrow"></span>
                </div>
              </div>
              <div class="input-group ">
                <input type="text" name="fullname" placeholder="Full Name / Company's Name" required />
              </div>
              <div class="input-group ">
                <input type="email" name="email" placeholder="Email Address" required />
              </div>
              <div class="input-group ">
                <input type="password" name="password" placeholder="Password" required minlength="6" />
              </div>
              <div class="input-group ">
                <input type="password" name="passwordrepeat" placeholder="Repeat Password" required minlength="6" />
              </div>
              <button class="btn btn-secondary-form" type="submit" id="regisbtn" name="registerbtn">Create an Account</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div id="footer">
    <!-- Footer Widgets -->
    <?php include 'includes/indexFooterWidgets.php';
    ?>
    <!-- Footer Copyrights -->
    <?php include 'includes/footer.php' ?>
  </div>


</body>


</html>