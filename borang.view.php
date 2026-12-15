
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>World Kite Festival Registration</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <!-- FUNCTION BUTTONS -->

    <div class="d-flex justify-content-end gap-3 mb-4">

        <a href="index.php?info=session"
           class="btn btn-primary">
            Session
        </a>

        <a href="index.php?info=cookies"
           class="btn btn-success">
            Cookies
        </a>

        <a href="index.php?info=mysql"
           class="btn btn-warning">
            MySQL
        </a>

    </div>

    <!-- SESSION INFORMATION -->

    <?php if ($info == "session") { ?>

        <div class="alert alert-primary">
            <h5>Session Information</h5>

            Registered user:
            <?= htmlspecialchars($_SESSION['last_name'] ?? 'No registration yet') ?>
        </div>

    <?php } ?>

    <!-- COOKIE INFORMATION -->

    <?php if ($info == "cookies") { ?>

        <div class="alert alert-success">

            <h5>Cookies Information</h5>

            Name:
            <?= htmlspecialchars($cookieName) ?>

            <br>

            Email:
            <?= htmlspecialchars($cookieEmail) ?>

            <br>

            Cookie duration: 1 hour

        </div>

    <?php } ?>

    <!-- MYSQL INFORMATION -->

    <?php if ($info == "mysql") { ?>

        <?php if ($dbConnected) { ?>

            <div class="alert alert-success">

                Database connected successfully!

                <?php if (!empty($dbData)) { ?>
                    <hr>
                    <strong>Registered record found:</strong>
                    <?= htmlspecialchars($dbData['nama']) ?>
                    (<?= htmlspecialchars($dbData['email']) ?>)
                <?php } else { ?>
                    <hr>
                    No matching email record found.
                <?php } ?>

            </div>

        <?php } else { ?>

            <div class="alert alert-danger">
                Database connection failed!
            </div>

        <?php } ?>

    <?php } ?>

    <!-- SUCCESS MESSAGE -->

    <?php if (!empty($message)) { ?>

        <div class="alert alert-success">
            <?= htmlspecialchars($message) ?>
        </div>

    <?php } ?>

    <!-- VALIDATION ERRORS -->

    <?php if (!empty($errors)) { ?>

        <div class="alert alert-danger">

            <strong>Please correct the following errors:</strong>

            <ul class="mb-0">

                <?php foreach ($errors as $error) { ?>

                    <li><?= htmlspecialchars($error) ?></li>

                <?php } ?>

            </ul>

        </div>

    <?php } ?>

    <!-- TITLE -->

    <h1 class="text-center text-primary mt-4">
        WORLD KITE FESTIVAL
    </h1>

    <h4 class="text-center mb-4">
        Registration Form
    </h4>

    <!-- REGISTRATION FORM -->

    <div class="card p-4 shadow">

        <form action="proses.php" method="POST"
              class="needs-validation" novalidate>

            <div class="mb-3">

                <label class="form-label">Name</label>

                <input
                    type="text"
                    name="nama"
                    class="form-control"
                    maxlength="100"
                    value="<?= htmlspecialchars($formData['nama'] ?? '') ?>"
                    required
                >

                <div class="invalid-feedback">
                    Please enter your name.
                </div>

            </div>

            <div class="mb-3">

                <label class="form-label">Age</label>

                <input
                    type="number"
                    name="umur"
                    class="form-control"
                    min="1"
                    max="120"
                    value="<?= htmlspecialchars((string)($formData['umur'] ?? '')) ?>"
                    required
                >

                <div class="invalid-feedback">
                    Please enter a valid age.
                </div>

            </div>

            <div class="mb-3">

                <label class="form-label">Email</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    maxlength="150"
                    value="<?= htmlspecialchars($formData['email'] ?? '') ?>"
                    required
                >

                <div class="invalid-feedback">
                    Please enter a valid email.
                </div>

            </div>

            <div class="mb-3">

                <label class="form-label">Gender</label>

                <select name="jantina"
                        class="form-select"
                        required>

                    <option value="">Select Gender</option>

                    <option value="Male"
                        <?= ($formData['jantina'] ?? '') == 'Male' ? 'selected' : '' ?>>
                        Male
                    </option>

                    <option value="Female"
                        <?= ($formData['jantina'] ?? '') == 'Female' ? 'selected' : '' ?>>
                        Female
                    </option>

                </select>

                <div class="invalid-feedback">
                    Please select your gender.
                </div>

            </div>

            <div class="mb-3">

                <label class="form-label">Address</label>

                <textarea
                    name="alamat"
                    class="form-control"
                    rows="3"
                    maxlength="500"
                    required><?= htmlspecialchars($formData['alamat'] ?? '') ?></textarea>

                <div class="invalid-feedback">
                    Please enter your address.
                </div>

            </div>

            <button type="submit"
                    class="btn btn-primary w-100">
                Submit Registration
            </button>

        </form>

    </div>

</div>

<!-- Bootstrap JavaScript validation -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

(() => {
    'use strict';

    const forms = document.querySelectorAll('.needs-validation');

    Array.from(forms).forEach(form => {

        form.addEventListener('submit', event => {

            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }

            form.classList.add('was-validated');

        }, false);

    });

})();

</script>

</body>
</html>
