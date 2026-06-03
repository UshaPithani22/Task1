<?php
include 'db.php';

if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $email = $_POST['email'];

    $sql = "INSERT INTO students(name, email)
            VALUES('$name', '$email')";

    if(mysqli_query($conn, $sql)){
        $message = "Student Registered Successfully";
    }
    else{
        $message = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration System</title>

    <style>
        body{
            font-family: Arial;
            background-color: #f2f2f2;
            padding: 50px;
        }

        .container{
            width: 400px;
            background: white;
            padding: 20px;
            margin: auto;
            border-radius: 10px;
            box-shadow: 0px 0px 10px gray;
        }

        h2{
            text-align: center;
        }

        input{
            width: 100%;
            padding: 10px;
            margin-top: 10px;
        }

        button{
            width: 100%;
            padding: 10px;
            margin-top: 15px;
            background-color: blue;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover{
            background-color: darkblue;
        }

        .message{
            color: green;
            text-align: center;
            margin-top: 10px;
        }
    </style>

</head>
<body>

<div class="container">

    <h2>Student Registration Form</h2>

    <?php
    if(isset($message)){
        echo "<p class='message'>$message</p>";
    }
    ?>

    <form method="POST">

        <input type="text"
               name="name"
               placeholder="Enter Your Name"
               required>

        <input type="email"
               name="email"
               placeholder="Enter Your Email"
               required>

        <button type="submit" name="submit">
            Register
        </button>

    </form>

</div>

</body>
</html>