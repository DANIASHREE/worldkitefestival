
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>World Kite Festival</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <!-- FUNCTION BUTTONS -->
    <div class="d-flex justify-content-end gap-3 mb-4">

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

    <!-- SESSION -->
    <?php if ($info == "session") { ?>

        <div class="alert alert-primary">
            <h5>Session Information</h5>

            Session is active.

            <p>
                Registered user:
                <?php echo htmlspecialchars($_SESSION['last_name'] ?? 'No registration yet'); ?>
            </p>
        </div>

    <?php } ?>

    <!-- COOKIES -->
    <?php if ($info == "cookies") { ?>

        <div class="alert alert-success">
            <h5>Cookies Information</h5>

            <?php
            if (isset($_COOKIE['visitor'])) {
                echo "Saved visitor: " . htmlspecialchars($_COOKIE['visitor']);
            } else {
                echo "No visitor cookie found yet.";
            }
            ?>
        </div>

    <?php } ?>

    <!-- MYSQL -->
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

    <!-- SUCCESS MESSAGE -->
    <?php if ($message != '') { ?>

        <div class="alert alert-success">
            <?php echo htmlspecialchars($message); ?>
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

        <form action="proses.php" method="POST">

            <label class="form-label">Name</label>

            <input type="text" name="nama"
                   class="form-control mb-3"
                   maxlength="100" required>

            <label class="form-label">Age</label>

            <input type="number" name="umur"
                   class="form-control mb-3"
                   min="1" max="120" required>

            <label class="form-label">Email</label>

            <input type="email" name="email"
                   class="form-control mb-3"
                   maxlength="150" required>

            <label class="form-label">Gender</label>

            <select name="jantina" class="form-select mb-3" required>

                <option value="">Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>

            </select>

            <label class="form-label">Address</label>

            <textarea name="alamat"
                      class="form-control mb-3"
                      rows="3" maxlength="500"
                      required></textarea>

            <button type="submit" class="btn btn-primary w-100">
                Submit Registration
            </button>

        </form>

    </div>

</div>

</body>
</html>
