<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <title>Client Project Request</title>
  <link rel="stylesheet" href="../../public/css/style.css">
</head>

<body>

  <header>
    <h1>Request a Project</h1>
    <p>Submit your requirement and we’ll verify & publish it.</p>
  </header>

  <div class="container">
    <div class="card">
      <form method="POST" action="../../controllers/ClientRequestController.php">

        <label>Client Name</label>
        <input type="text" name="client_name" required>

        <label>Company / Individual</label>
        <input type="text" name="company">

        <label>Email</label>
        <input type="email" name="email" required>
<label>Phone</label>
<input type="text" name="phone" id="phone" maxlength="10" required placeholder="Enter phone number">

        <label>Project Requirement</label>
        <textarea name="requirement" rows="4" required></textarea>

        <label>Required Skills</label>
        <input type="text" name="skills" placeholder="PHP, MySQL, JS...">

        <label>Budget</label>
        <input type="number" name="budget" required>

        <label>Deadline</label>
        <input type="date" name="deadline" required>

        <button class="btn" name="submit_request">Submit Request</button>
      </form>

      <?php if (isset($_GET['success'])): ?>
        <p style="color:green; margin-top:12px;">✅ Request submitted! Admin will verify and contact you.</p>
      <?php endif; ?>
    </div>
  </div>

</body>
<script>
document.getElementById("phone").addEventListener("input", function () {
    this.value = this.value.replace(/\D/g, ""); // remove non-numbers
    if (this.value.length > 10) {
        this.value = this.value.slice(0,10); // limit to 10 digits
    }
});
</script>
</html>