<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>World Kite Festival</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5 mb-5">

    <!-- FUNCTION BUTTONS -->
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

    <!-- SUCCESS OR ERROR MESSAGE -->
    <?php if ($message != '') { ?>

        <div class="alert alert-info">
            <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
        </div>

    <?php } ?>


    <!-- SESSION INFORMATION -->
    <?php if ($info == "session") { ?>

        <div class="card shadow mb-4">

            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Session Information</h5>
            </div>

            <div class="card-body">

                <?php if (!empty($sessionDetails)) { ?>

                    <p><strong>Name:</strong>
                        <?= htmlspecialchars($sessionDetails['nama'], ENT_QUOTES, 'UTF-8') ?>
                    </p>

                    <p><strong>Age:</strong>
                        <?= htmlspecialchars((string)$sessionDetails['umur'], ENT_QUOTES, 'UTF-8') ?>
                    </p>

                    <p><strong>Email:</strong>
                        <?= htmlspecialchars($sessionDetails['email'], ENT_QUOTES, 'UTF-8') ?>
                    </p>

                    <p><strong>Gender:</strong>
                        <?= htmlspecialchars($sessionDetails['jantina'], ENT_QUOTES, 'UTF-8') ?>
                    </p>

                    <p><strong>Address:</strong>
                        <?= htmlspecialchars($sessionDetails['alamat'], ENT_QUOTES, 'UTF-8') ?>
                    </p>

                <?php } else { ?>

                    <p>No registration details in session yet.</p>

                <?php } ?>

            </div>
        </div>

    <?php } ?>


    <!-- COOKIE INFORMATION -->
    <?php if ($info == "cookies") { ?>

        <div class="card shadow mb-4">

            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Cookies Information</h5>
            </div>

            <div class="card-body">

                <?php if (!empty($cookieDetails)) { ?>

                    <p><strong>Name:</strong>
                        <?= htmlspecialchars($cookieDetails['nama'], ENT_QUOTES, 'UTF-8') ?>
                    </p>

                    <p><strong>Age:</strong>
                        <?= htmlspecialchars((string)$cookieDetails['umur'], ENT_QUOTES, 'UTF-8') ?>
                    </p>

                    <p><strong>Email:</strong>
                        <?= htmlspecialchars($cookieDetails['email'], ENT_QUOTES, 'UTF-8') ?>
                    </p>

                    <p><strong>Gender:</strong>
                        <?= htmlspecialchars($cookieDetails['jantina'], ENT_QUOTES, 'UTF-8') ?>
                    </p>

                    <p><strong>Address:</strong>
                        <?= htmlspecialchars($cookieDetails['alamat'], ENT_QUOTES, 'UTF-8') ?>
                    </p>

                <?php } else { ?>

                    <p>No cookie details found yet.</p>

                <?php } ?>

            </div>
        </div>

    <?php } ?>


    <!-- MYSQL INFORMATION -->
    <?php if ($info == "mysql") { ?>

        <?php if ($dbConnected) { ?>

            <div class="alert alert-success">
                Database connected successfully!
                <br>
                Database name: worldkitefestival
                <br>
                Table name: permohonan
            </div>

        <?php } else { ?>

            <div class="alert alert-danger">
                Database connection failed!
                Please check your Laragon and MySQL.
            </div>

        <?php } ?>

    <?php } ?>


    <!-- FORM TITLE -->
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

            <input
                type="text"
                name="nama"
                class="form-control mb-3"
                maxlength="100"
                required
            >


            <label class="form-label">Age</label>

            <input
                type="number"
                name="umur"
                class="form-control mb-3"
                min="1"
                max="120"
                required
            >


            <label class="form-label">Email</label>

            <input
                type="email"
                name="email"
                class="form-control mb-3"
                maxlength="150"
                required
            >


            <label class="form-label">Gender</label>

            <select name="jantina" class="form-select mb-3" required>

                <option value="">Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>

            </select>


            <label class="form-label">Address</label>

            <textarea
                name="alamat"
                class="form-control mb-3"
                rows="3"
                maxlength="500"
                required
            ></textarea>


            <button type="submit" class="btn btn-primary w-100">
                Submit Registration
            </button>

        </form>

    </div>

</div>

</body>
</html>