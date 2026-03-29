<?php
class FormHandler {
    public $firstname;
    public $lastname;
    public $phone;
    public $address;

    public function __construct($firstname, $lastname, $phone, $address) {
        $this->firstname = htmlspecialchars($firstname);
        $this->lastname  = htmlspecialchars($lastname);
        $this->phone     = htmlspecialchars($phone);
        $this->address   = htmlspecialchars($address);
    }

    public function getFullName() {
        return $this->firstname . " " . $this->lastname;
    }
}

$result = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $form = new FormHandler(
        $_POST["firstname"],
        $_POST["lastname"],
        $_POST["phone"],
        $_POST["address"]
    );
    $result = $form;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Input</title>
    <style>
        body {
            font-family: Arial;
            background-color: #cfd8dc;
        }

        .container {
            width: 400px;
            margin: 80px auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0px 2px 10px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
        }

        label {
            font-size: 14px;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        textarea {
            height: 80px;
        }

        .btn {
            width: 100%;
            padding: 10px;
            background: #2e7dbf;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn:hover {
            background: #1c5a8c;
        }

        .reset {
            text-align: center;
            margin-top: 10px;
        }

        .result {
            margin-top: 20px;
            background: #f1f1f1;
            padding: 15px;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Form Input</h2>

    <form method="POST">
        <label>Firstname</label>
        <input type="text" name="firstname" placeholder="Firstname" required>

        <label>Lastname</label>
        <input type="text" name="lastname" placeholder="Lastname" required>

        <label>Phone Number</label>
        <input type="text" name="phone" placeholder="Phone Number" required>

        <label>Address</label>
        <textarea name="address" placeholder="Address" required></textarea>

        <button type="submit" class="btn">Submit</button>
    </form>

    <?php if ($result != null): ?>
        <div class="result">
            <p>Hi, my name is <b><?php echo $result->getFullName(); ?></b></p>
            <p>Phone Number : <?php echo $result->phone; ?></p>
            <p>Address : <?php echo $result->address; ?></p>
        </div>
    <?php endif; ?>

    <div class="reset">
        <a href="index.php">Reset</a>
    </div>
</div>

</body>
</html>