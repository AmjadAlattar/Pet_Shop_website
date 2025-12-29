<!DOCTYPE html>
<html>

<head>
    <title>Login</title>
    <style>
        body {
            margin-left: 50px;
            margin-top: 50px;
            display: flex;
            font-family: sans-serif;
            line-height: 1.5;
            background-image: url("Images/Login-Signup/logo.jpg");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            flex-direction: column;
        }

        .container {
            margin-top: -100px;
            padding-right: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            text-align: center;
        }

        .form_area {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            background-color: #EDDCD9;
            height: auto;
            width: auto;
            border: 2px solid #264143;
            border-radius: 20px;
            box-shadow: 3px 4px 0px 1px #E99F4C;
        }

        .title {
            color: #264143;
            font-weight: 900;
            font-size: 1.5em;
            margin-top: 20px;
        }

        .sub_title {
            font-weight: 600;
            margin: 5px 0;
        }

        .form_group {
            display: flex;
            flex-direction: column;
            align-items: baseline;
            margin: 10px;
        }

        .form_style {
            outline: none;
            border: 2px solid #264143;
            box-shadow: 3px 4px 0px 1px #E99F4C;
            width: 290px;
            padding: 12px 10px;
            border-radius: 4px;
            font-size: 15px;
        }

        .form_style:focus,
        .btn:focus {
            transform: translateY(4px);
            box-shadow: 1px 2px 0px 0px #E99F4C;
        }

        .btn {
            padding: 15px;
            margin: 25px 0px;
            width: 290px;
            font-size: 15px;
            background: #DE5499;
            border-radius: 10px;
            font-weight: 800;
            box-shadow: 3px 3px 0px 0px #E99F4C;
        }

        .btn:hover {
            opacity: .9;
        }

        .link {
            font-weight: 800;
            color: #264143;
            padding: 5px;
        }

        .message {
            color: red;
            font-size: 14px;
            font-weight: bold;
            margin: 10px 0;
        }
        .logo{
            margin-top: -50px;
            margin-left: 80px;
            width: 250px !important;
            height: auto !important;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <div>
        <img src="Images/Home/Pet Shop AO.png" class="logo">
    </div>
    <div class="main">
        <div class="container">
            <div class="form_area">
                <p class="title">Login</p>
                <form id="adoptForm" action="Login.php" method="GET">
                    <div class="form_group">
                        <label class="sub_title" for="first">Email</label>
                        <input placeholder="Enter your email" id="first" class="form_style" type="email" name="email" required>
                    </div>
                    <div class="form_group">
                        <label class="sub_title" for="Password">Password</label>
                        <input placeholder="Enter your password" id="Password" class="form_style" type="password" name="password" required>
                    </div>
                    <div>
                        <button class="btn" type="submit">Login</button>
                    </div>
                </form>
                <div class="message">
                <?php
                    include 'db_connection.php';

                    if (isset($_GET["email"]) && isset($_GET["password"])) {
                        if (empty($_GET["email"]) || empty($_GET["password"])) {
                            echo "Email/Password is empty";
                        } else {
                            // Check if email and password are in database
                            $stmt = mysqli_prepare($conn, "SELECT * FROM `test1` WHERE `Email` = ? AND `Password` = ?");
                            mysqli_stmt_bind_param($stmt, "ss", $_GET["email"], $_GET["password"]);
                            mysqli_stmt_execute($stmt);
                            $result = mysqli_stmt_get_result($stmt);

                            if (mysqli_num_rows($result) == 1) {
                                header("Location: home.html");
                            } else {
                                echo "Incorrect email or password.";
                            }

                            mysqli_stmt_close($stmt);
                        }
                    }

                    mysqli_close($conn);

                    ?>
                </div>
                <p>You don't have an account?
                  <a href="Signup.php"
                     style="text-decoration: none;">
                        Signup
                  </a>
                </p>
            </div>
        </div>
    </div>
</body>

</html>
