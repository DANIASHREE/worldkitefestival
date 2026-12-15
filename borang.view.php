
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>World Kite Festival Registration</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5 mb-5">

    <!-- SESSION, COOKIES AND MYSQL BUTTONS -->
    <div class="d-flex justify-content-end gap-2 mb-4">

        <a href="index.php?info=session" class="btn btn-primary">
            Session
        </a>

        <a href="index.php?info=cookies" class="btn btn-success">
            Cookies
        </a>

        <a href="index.php?info=mysql" class="btn btn-warning">
            MySQL
        </a>

    </div>


    <!-- SESSION INFORMATION -->
    <?php if ($info == "session") { ?>

        <div class="alert alert-primary">

            <h5>Session Information</h5>

            <?php if (!empty($registration)) { ?>

                <p>
                    <strong>Name:</strong>
                    <?= htmlspecialchars($registration['nama']) ?>
                </p>

                <p>
                    <strong>Age:</strong>
                    <?= htmlspecialchars($registration['umur']) ?>
                </p>

                <p>
                    <strong>Email:</strong>
                    <?= htmlspecialchars($registration['email']) ?>
                </p>

                <p>
                    <strong>Gender:</strong>
                    <?= htmlspecialchars($registration['jantina']) ?>
                </p>

                <p>
                    <strong>Address:</strong>
                    <?= htmlspecialchars($registration['alamat']) ?>
                </p>

            <?php } else { ?>

                No registration information found in session.

            <?php } ?>

        </div>

    <?php } ?>


    <!-- COOKIES INFORMATION -->
    <?php if ($info == "cookies") { ?>

        <div class="alert alert-success">

            <h5>Cookies Information</h5>

            <?php if (!empty($cookieData)) { ?>

                <p>
                    <strong>Name:</strong>
                    <?= htmlspecialchars($cookieData['nama'] ?? '') ?>
                </p>

                <p>
                    <strong>Email:</strong>
                    <?= htmlspecialchars($cookieData['email'] ?? '') ?>
                </p>

                <p>
                    Cookie duration: 1 hour.
                </p>

            <?php } else { ?>

                No visitor cookie found.

            <?php } ?>

        </div>

    <?php } ?>


    <!-- MYSQL INFORMATION -->
    <?php if ($info == "mysql") { ?>

        <?php if ($dbConnected) { ?>

            <div class="alert alert-warning">
                Database connected successfully!
            </div>

        <?php } else { ?>

            <div class="alert alert-danger">
                Database connection failed!
            </div>

        <?php } ?>

    <?php } ?>


    <!-- SUCCESS OR ERROR MESSAGE -->
    <?php if (!empty($message)) { ?>

        <div class="alert alert-info">
            <?= htmlspecialchars($message) ?>
        </div>

    <?php } ?>


    <!-- FORM TITLE -->
    <div class="text-center mb-4">

        <h1 class="text-primary">
            WORLD KITE FESTIVAL
        </h1>

        <h4>
            Participant Registration Form
        </h4>

        <p class="text-muted">
            Please complete the form below to register for the festival.
        </p>

    </div>


    <!-- REGISTRATION FORM -->
    <div class="card shadow p-4">

        <form action="proses.php" method="POST">

            <!-- NAME -->
            <div class="mb-3">

                <label class="form-label">
                    Full Name
                </label>

                <input
                    type="text"
                    name="nama"
                    class="form-control"
                    placeholder="Enter your full name"
                    maxlength="100"
                    value="<?= htmlspecialchars($old['nama'] ?? '') ?>"
                    required
                >

                <?php if (isset($errors['nama'])) { ?>

                    <div class="text-danger mt-1">
                        <?= htmlspecialchars($errors['nama']) ?>
                    </div>

                <?php } ?>

            </div>


            <!-- AGE -->
            <div class="mb-3">

                <label class="form-label">
                    Age
                </label>

                <input
                    type="number"
                    name="umur"
                    class="form-control"
                    placeholder="Enter your age"
                    min="1"
                    max="120"
                    value="<?= htmlspecialchars($old['umur'] ?? '') ?>"
                    required
                >

                <?php if (isset($errors['umur'])) { ?>

                    <div class="text-danger mt-1">
                        <?= htmlspecialchars($errors['umur']) ?>
                    </div>

                <?php } ?>

            </div>


            <!-- EMAIL -->
            <div class="mb-3">

                <label class="form-label">
                    Email Address
                </label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Enter your email address"
                    maxlength="150"
                    value="<?= htmlspecialchars($old['email'] ?? '') ?>"
                    required
                >

                <?php if (isset($errors['email'])) { ?>

                    <div class="text-danger mt-1">
                        <?= htmlspecialchars($errors['email']) ?>
                    </div>

                <?php } ?>

            </div>


            <!-- GENDER -->
            <div class="mb-3">

                <label class="form-label">
                    Gender
                </label>

                <select
                    name="jantina"
                    class="form-select"
                    required
                >

                    <option value="">
                        Select your gender
                    </option>

                    <option value="Male"
                        <?= ($old['jantina'] ?? '') == 'Male' ? 'selected' : '' ?>>
                        Male
                    </option>

                    <option value="Female"
                        <?= ($old['jantina'] ?? '') == 'Female' ? 'selected' : '' ?>>
                        Female
                    </option>

                </select>

                <?php if (isset($errors['jantina'])) { ?>

                    <div class="text-danger mt-1">
                        <?= htmlspecialchars($errors['jantina']) ?>
                    </div>

                <?php } ?>

            </div>


            <!-- ADDRESS -->
            <div class="mb-3">

                <label class="form-label">
                    Address
                </label>

                <textarea
                    name="alamat"
                    class="form-control"
                    rows="3"
                    maxlength="500"
                    placeholder="Enter your address"
                    required
                ><?= htmlspecialchars($old['alamat'] ?? '') ?></textarea>

                <?php if (isset($errors['alamat'])) { ?>

                    <div class="text-danger mt-1">
                        <?= htmlspecialchars($errors['alamat']) ?>
                    </div>

                <?php } ?>

            </div>


            <!-- SUBMIT BUTTON -->
            <div class="d-grid">

                <button
                    type="submit"
                    class="btn btn-primary btn-lg"
                >
                    Submit Registration
                </button>

            </div>

        </form>

    </div>


    <!-- FOOTER -->
    <div class="text-center mt-4 text-muted">

        <p>
            World Kite Festival Registration System
        </p>

    </div>

</div>


<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

